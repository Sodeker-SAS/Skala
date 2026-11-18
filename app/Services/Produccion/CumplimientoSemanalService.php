<?php

namespace App\Services\Produccion;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Cumplimiento de la programación semanal de producción.
 *
 * Cada área programada de una OP se evalúa sola, por la posición de la actividad de la OP
 * en el orden de las áreas (Silicona cuenta dentro de Ensamble y Despachado ya pasó todas):
 * - cumplida: la OP ya pasó el área;
 * - no: todavía no la pasa (también en la semana en curso, que se sigue actualizando).
 * Las OP anuladas (actividad 0 en la semana en curso o al corte) no cuentan.
 *
 * Aparte, cada fila lleva cuántas novedades de producción tenía abierta la OP: hoy, en la
 * semana en curso; al terminar el domingo, en una semana terminada (por la fecha y la fecha
 * de cierre de la novedad). Una OP con novedades abiertas se muestra «con novedad».
 *
 * En la semana en curso se usa la actividad de hoy. En una semana terminada se usa la foto
 * que toma el corte (programacion:corte-semanal) al terminar el domingo; si el corte aún no
 * corrió, se usa la actividad de hoy y la respuesta lo indica con corte_pendiente.
 */
class CumplimientoSemanalService
{
    private const ZONA = 'America/Bogota';

    /**
     * Actividad de la OP → área en la que está. Silicona se trabaja en Ensamble.
     */
    private const AREA_DE_ACTIVIDAD = [
        1 => 'PINTURA',
        2 => 'CORTE',
        3 => 'TROQUELADO',
        4 => 'ENSAMBLE',
        7 => 'ENSAMBLE',
        9 => 'CALIDAD',
        6 => 'DESPACHO',
    ];

    private const DESPACHADO = 13;

    private const ANULADO = 0;

    /**
     * Procesos de ordenes_produccion_radicados_novedades que cuentan: los de producción
     * (Corte, Troquelado, Ensamble, Silicona, Calidad y Vidrio). Remisiones (6) e
     * Instalación (8) pasan después del despacho.
     */
    private const PROCESOS_NOVEDAD = ['1', '2', '3', '4', '5', '7'];

    /**
     * Nombres de las actividades que no son áreas, para mostrar dónde quedó la OP.
     */
    private const OTRAS_ACTIVIDADES = [
        0 => 'ANULADO',
        8 => 'VIDRIO',
        10 => 'LAMINAS',
        11 => 'MATERIAL',
        12 => 'INOX',
        13 => 'DESPACHADO',
        14 => 'CONTRATO EXTERNO',
        15 => 'ALUMINIO',
    ];

    public function __construct(
        private ProgramacionSemanalService $programacion,
        private ConsultaOpsProgramacionService $consultaOps
    ) {
    }

    /**
     * Resultado de cada área programada en la semana pedida (0 = actual, negativos = anteriores).
     */
    public function listar(int $desplazamiento): array
    {
        $hoy = Carbon::now(self::ZONA)->toDateString();
        $semana = $this->programacion->semana($desplazamiento);
        $enCurso = $semana['fecha_fin'] >= $hoy;
        $registro = DB::table('produccion_programacion_semanas')->where('clave', $semana['clave'])->first();

        $respuesta = [
            'hoy' => $hoy,
            'semana' => $semana,
            'en_curso' => $enCurso,
            'fecha_corte' => $registro->fecha_corte ?? null,
            'corte_pendiente' => $registro !== null && !$enCurso && $registro->fecha_corte === null,
            'evaluaciones' => [],
        ];
        if (!$registro) {
            return $respuesta;
        }

        $filas = DB::table('produccion_programacion_semana_ops as pso')
            ->join('produccion_areas as pa', 'pa.id', '=', 'pso.id_produccion_area')
            ->leftJoin('produccion_lineas as prl', 'prl.id', '=', 'pso.id_produccion_linea')
            ->where('pso.id_semana', $registro->id)
            ->orderBy('pa.orden')
            ->get(['pso.id_orden_produccion', 'pso.m2', 'pso.actividad_cierre', 'pso.estado_cierre', 'pa.codigo', 'prl.descripcion as linea']);
        if ($filas->isEmpty()) {
            return $respuesta;
        }

        $posiciones = $this->posicionesAreas();
        $idsOp = $filas->pluck('id_orden_produccion')->unique()->all();
        $datos = $this->consultaOps->porIds($idsOp);
        $novedades = $this->novedadesAbiertas($idsOp, $enCurso ? null : $semana['fecha_fin'] . ' 23:59:59');
        $evaluaciones = [];
        foreach ($filas as $fila) {
            $op = $datos[(int) $fila->id_orden_produccion] ?? null;
            if (!$op) {
                continue;
            }
            // Semana terminada con corte: la actividad en la que quedó al terminar el domingo
            $conCorte = !$enCurso && $fila->actividad_cierre !== null;
            $actividad = $conCorte ? (int) $fila->actividad_cierre : $op['codigo_actividad'];
            // Estado del proceso de esa actividad: 0/null sin empezar, 1 en proceso, 2 finalizado, 3 devolución
            $estadoActividad = $conCorte ? ($fila->estado_cierre !== null ? (int) $fila->estado_cierre : null) : $op['estado_actividad'];
            // Una OP anulada no cuenta en el cumplimiento
            if ($actividad === self::ANULADO) {
                continue;
            }
            $evaluaciones[] = [
                'id' => $op['id'],
                'op' => $op['op'],
                'rad' => $op['rad'],
                'obra' => $op['obra'],
                'm2' => (float) $fila->m2,
                'area' => $fila->codigo,
                'linea' => $fila->linea,
                'actividad' => $this->nombreActividad($actividad),
                'estado_actividad' => $estadoActividad,
                'resultado' => $this->resultado($actividad, $fila->codigo, $posiciones),
                'novedades' => $novedades[$op['id']] ?? 0,
            ];
        }
        usort($evaluaciones, fn ($a, $b) => [$a['rad'], $a['op']] <=> [$b['rad'], $b['op']]);
        $respuesta['evaluaciones'] = $evaluaciones;

        return $respuesta;
    }

    /**
     * Guarda la actividad de las OP programadas y el estado de su proceso en las semanas que ya
     * terminaron y no tienen corte. Se puede correr varias veces: cada semana se corta una sola vez.
     * Devuelve cuántas semanas se cortaron.
     */
    public function cortarSemanasTerminadas(): int
    {
        $hoy = Carbon::now(self::ZONA)->toDateString();
        $semanas = DB::table('produccion_programacion_semanas')
            ->where('fecha_fin', '<', $hoy)
            ->whereNull('fecha_corte')
            ->orderBy('fecha_inicio')
            ->pluck('id');

        $cortadas = 0;
        foreach ($semanas as $idSemana) {
            DB::transaction(function () use ($idSemana, &$cortadas) {
                $semana = DB::table('produccion_programacion_semanas')->where('id', $idSemana)->lockForUpdate()->first();
                if ($semana->fecha_corte !== null) {
                    return;
                }
                DB::table('produccion_programacion_semana_ops as pso')
                    ->join('ordenes_produccion_radicados as opr', 'opr.id', '=', 'pso.id_orden_produccion')
                    ->where('pso.id_semana', $idSemana)
                    ->update([
                        'pso.actividad_cierre' => DB::raw('opr.actividad'),
                        'pso.estado_cierre' => DB::raw(ConsultaOpsProgramacionService::ESTADO_ACTIVIDAD_SQL),
                    ]);
                DB::table('produccion_programacion_semanas')->where('id', $idSemana)->update([
                    'fecha_corte' => Carbon::now(self::ZONA)->format('Y-m-d H:i:s'),
                ]);
                $cortadas++;
            });
        }

        return $cortadas;
    }

    /**
     * Posición de cada área en el orden del proceso (también las inactivas, por si una semana
     * vieja tiene programada un área que después se inactivó).
     */
    private function posicionesAreas(): array
    {
        return DB::table('produccion_areas')->orderBy('orden')->pluck('codigo')->flip()->all();
    }

    private function resultado(?int $actividad, string $area, array $posiciones): string
    {
        if ($actividad === self::DESPACHADO) {
            return 'cumplida';
        }
        $areaActual = self::AREA_DE_ACTIVIDAD[$actividad] ?? null;
        $posicionActual = $areaActual !== null ? ($posiciones[$areaActual] ?? -1) : -1;
        $posicionArea = $posiciones[$area] ?? PHP_INT_MAX;

        if ($posicionActual > $posicionArea) {
            return 'cumplida';
        }

        return 'no';
    }

    /**
     * Novedades de producción abiertas por OP: id OP → cantidad. Sin $hasta, las pendientes de
     * hoy; con $hasta (fin del domingo), las creadas hasta ese momento que no se habían cerrado.
     */
    private function novedadesAbiertas(array $idsOp, ?string $hasta): array
    {
        $consulta = DB::table('ordenes_produccion_radicados_novedades')
            ->whereIn('id_orden_produccion', $idsOp)
            ->whereIn('proceso', self::PROCESOS_NOVEDAD);
        if ($hasta === null) {
            $consulta->where('estado', '1');
        } else {
            $consulta->where('fecha', '<=', $hasta)
                ->where(function ($abierta) use ($hasta) {
                    $abierta->where('estado', '1')->orWhere('fecha_cierre', '>', $hasta);
                });
        }

        return $consulta->groupBy('id_orden_produccion')
            ->selectRaw('id_orden_produccion, COUNT(*) as total')
            ->pluck('total', 'id_orden_produccion')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    private function nombreActividad(?int $actividad): ?string
    {
        if ($actividad === null) {
            return null;
        }

        return ConsultaOpsProgramacionService::ACTIVIDADES[$actividad] ?? self::OTRAS_ACTIVIDADES[$actividad] ?? null;
    }
}
