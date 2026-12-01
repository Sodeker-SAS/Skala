<?php

namespace App\Services\Produccion;

use App\Models\produccion_programacion_semana_historial;
use App\Models\produccion_programacion_semanas;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * Programación semanal de producción: semanas, OP programadas por área y su historial.
 *
 * Reglas (definidas por planta):
 * - Las semanas son ISO, de lunes a domingo, con la fecha de Bogotá; la clave es AAAA-SS.
 * - Solo se edita la última semana abierta. Se puede abrir únicamente la semana siguiente
 *   a la actual; al abrirla, la que estaba abierta queda cerrada y en solo lectura.
 * - Consultar no escribe nada. Si no hay ninguna semana abierta, o la abierta ya terminó, la
 *   semana editable es la actual, pero su registro solo se crea (y la vencida se cierra) al
 *   guardar algo en ella o al abrir la siguiente.
 * - Una OP puede ir a varias áreas la misma semana; si va a Ensamble lleva una línea activa.
 * - Al guardar llegan solo las OP que cambiaron, con sus áreas completas: se comparan contra
 *   lo guardado en ese momento, así dos personas que tocan OP distintas no se pisan.
 *
 * Los errores de negocio salen como DomainException con un mensaje para el usuario.
 */
class ProgramacionSemanalService
{
    private const ZONA = 'America/Bogota';

    public function __construct(private ConsultaOpsProgramacionService $consultaOps)
    {
    }

    /**
     * Semana ISO a "desplazamiento" semanas de la actual.
     */
    public function semana(int $desplazamiento = 0): array
    {
        $lunes = Carbon::now(self::ZONA)->startOfWeek(Carbon::MONDAY)->addWeeks($desplazamiento);

        return [
            'clave' => sprintf('%04d-%02d', $lunes->isoWeekYear, $lunes->isoWeek),
            'fecha_inicio' => $lunes->toDateString(),
            'fecha_fin' => $lunes->copy()->addDays(6)->toDateString(),
        ];
    }

    /**
     * Semanas entre la actual y la de la clave AAAA-SS (negativo = anterior); null si la clave
     * no es una semana ISO válida.
     */
    public function desplazamientoDe(string $clave): ?int
    {
        if (!preg_match('/^(\d{4})-(\d{2})$/', $clave, $partes)) {
            return null;
        }
        $lunes = Carbon::now(self::ZONA)->setISODate((int) $partes[1], (int) $partes[2])->startOfWeek(Carbon::MONDAY)->startOfDay();
        if (sprintf('%04d-%02d', $lunes->isoWeekYear, $lunes->isoWeek) !== $clave) {
            return null;
        }
        $actual = Carbon::now(self::ZONA)->startOfWeek(Carbon::MONDAY)->startOfDay();

        return (int) round($actual->diffInDays($lunes, false) / 7);
    }

    /**
     * La semana pedida con lo programado, y cuál es la semana editable. No escribe nada.
     * En la semana editable también va el arrastre de la semana anterior.
     */
    public function listar(int $desplazamiento): array
    {
        $semana = $this->semana($desplazamiento);
        $editable = $this->claveEditable();
        $registro = DB::table('produccion_programacion_semanas')->where('clave', $semana['clave'])->first();

        return [
            'hoy' => Carbon::now(self::ZONA)->toDateString(),
            'semana' => $semana,
            'semana_actual' => $this->semana(0)['clave'],
            'ultima_abierta' => $editable,
            'existe' => $registro !== null,
            'programadas' => $registro ? $this->programadas($registro->id) : [],
            // Objeto JSON aunque esté vacío: id OP → áreas sin terminar
            'arrastre' => (object) ($semana['clave'] === $editable ? $this->arrastre($this->semana($desplazamiento - 1)['clave']) : []),
        ];
    }

    /**
     * OP programadas en la semana dada que siguen abiertas y no han pasado de alguna de sus
     * áreas programadas (siguen en ella o aún no llegan): id OP → códigos de esas áreas.
     * Es solo informativo: no se programan solas en la semana nueva.
     */
    private function arrastre(string $clave): array
    {
        $idSemana = DB::table('produccion_programacion_semanas')->where('clave', $clave)->value('id');
        if (!$idSemana) {
            return [];
        }
        $filas = DB::table('produccion_programacion_semana_ops as pso')
            ->join('produccion_areas as pa', 'pa.id', '=', 'pso.id_produccion_area')
            ->where('pso.id_semana', $idSemana)
            ->orderBy('pa.orden')
            ->get(['pso.id_orden_produccion', 'pa.codigo']);
        if ($filas->isEmpty()) {
            return [];
        }

        $areas = $this->areasActivas();
        $abiertas = $this->consultaOps->abiertasPorIds($filas->pluck('id_orden_produccion')->unique()->all());
        $arrastre = [];
        foreach ($filas as $fila) {
            $op = $abiertas[(int) $fila->id_orden_produccion] ?? null;
            if (!$op || !isset($areas[$fila->codigo])) {
                continue;
            }
            if ($this->posicionActividad($op['actividad'], $areas) <= $areas[$fila->codigo]['posicion']) {
                $arrastre[$op['id']][] = $fila->codigo;
            }
        }

        return $arrastre;
    }

    /**
     * Posición de la actividad en el orden de las áreas; Silicona se trabaja en Ensamble.
     */
    private function posicionActividad(?string $actividad, array $areas): int
    {
        $codigo = $actividad == 'SILICONA' ? 'ENSAMBLE' : $actividad;

        return $areas[$codigo]['posicion'] ?? -1;
    }

    /**
     * Guarda las áreas y la línea de las OP que cambiaron en la semana editable.
     * $cambios: [{ id_orden_produccion, areas: [códigos], id_linea }]
     * Devuelve cuántos cambios se registraron. La semana se crea solo si hay algo que guardar.
     */
    public function guardar(string $clave, array $cambios, ?int $idUsuario): int
    {
        if ($this->claveEditable() !== $clave) {
            throw new DomainException('La semana ya no está abierta: recargue la página para ver la semana que se puede programar.');
        }
        $cambios = $this->normalizarCambios($cambios);
        if (empty($cambios)) {
            throw new DomainException('No hay cambios por guardar.');
        }

        $areas = $this->areasActivas();
        $idsOp = array_keys($cambios);
        $abiertas = $this->consultaOps->abiertasPorIds($idsOp);
        $existente = DB::table('produccion_programacion_semanas')->where('clave', $clave)->first();
        $this->validarCambios($cambios, $areas, $abiertas, $existente ? $this->areasGuardadas($existente->id, $idsOp) : []);

        $fecha = Carbon::now(self::ZONA)->format('Y-m-d H:i:s');
        $areasPorId = array_column($areas, null, 'id');

        return DB::transaction(function () use ($clave, $cambios, $areas, $areasPorId, $abiertas, $idsOp, $idUsuario, $fecha) {
            // Bloquea la semana (si ya existe) para que nadie la cierre mientras se guarda
            $semana = DB::table('produccion_programacion_semanas')
                ->where('clave', $clave)
                ->lockForUpdate()
                ->first();
            if ($semana && (int) $semana->estado !== produccion_programacion_semanas::ABIERTA) {
                throw new DomainException('La semana ya no está abierta: recargue la página para ver la semana que se puede programar.');
            }

            // Lo guardado en este momento, que puede haber cambiado desde que se cargó la pantalla
            $actuales = [];
            if ($semana) {
                DB::table('produccion_programacion_semana_ops')
                    ->where('id_semana', $semana->id)
                    ->whereIn('id_orden_produccion', $idsOp)
                    ->lockForUpdate()
                    ->get()
                    ->each(function ($fila) use (&$actuales) {
                        $actuales[(int) $fila->id_orden_produccion][(int) $fila->id_produccion_area] = $fila;
                    });
            }

            // Qué cambia: [accion, id OP, id área, fila guardada, línea nueva]
            $operaciones = [];
            foreach ($cambios as $idOp => $cambio) {
                $guardadas = $actuales[$idOp] ?? [];
                $deseadas = [];
                foreach ($cambio['areas'] as $codigo) {
                    $deseadas[$areas[$codigo]['id']] = $codigo == 'ENSAMBLE' ? $cambio['id_linea'] : null;
                }
                foreach ($guardadas as $idArea => $fila) {
                    if (!array_key_exists($idArea, $deseadas)) {
                        $operaciones[] = ['QUITAR', $idOp, $idArea, $fila, null];
                    }
                }
                foreach ($deseadas as $idArea => $idLinea) {
                    $fila = $guardadas[$idArea] ?? null;
                    if ($fila === null) {
                        $operaciones[] = ['AGREGAR', $idOp, $idArea, null, $idLinea];
                    } elseif ($areasPorId[$idArea]['codigo'] == 'ENSAMBLE' && (int) $fila->id_produccion_linea !== (int) $idLinea) {
                        $operaciones[] = ['CAMBIAR_LINEA', $idOp, $idArea, $fila, $idLinea];
                    }
                }
            }
            if (empty($operaciones)) {
                return 0;
            }

            $historial = [];
            if (!$semana) {
                // Primer guardado de la semana actual: aquí nace su registro
                [$semana, $historial] = $this->abrirSemanaActual($idUsuario, $fecha);
            }

            foreach ($operaciones as [$accion, $idOp, $idArea, $fila, $idLinea]) {
                $op = $abiertas[$idOp];
                $base = ['id_semana' => $semana->id, 'id_orden_produccion' => $idOp, 'orden_produccion' => $op['op'], 'id_produccion_area' => $idArea];
                if ($accion == 'QUITAR') {
                    DB::table('produccion_programacion_semana_ops')->where('id', $fila->id)->delete();
                    $historial[] = $base + ['accion' => 'QUITAR', 'id_linea_anterior' => $fila->id_produccion_linea];
                } elseif ($accion == 'AGREGAR') {
                    // Área nueva: con la foto de la OP al programarla
                    DB::table('produccion_programacion_semana_ops')->insert([
                        'id_semana' => $semana->id,
                        'id_orden_produccion' => $idOp,
                        'id_produccion_area' => $idArea,
                        'id_produccion_linea' => $idLinea,
                        'm2' => $op['m2'],
                        'actividad' => $op['codigo_actividad'],
                        'id_usuario_crea' => $idUsuario,
                        'created_at' => $fecha,
                        'updated_at' => $fecha,
                    ]);
                    $historial[] = $base + ['accion' => 'AGREGAR', 'id_linea_nueva' => $idLinea];
                } else {
                    DB::table('produccion_programacion_semana_ops')->where('id', $fila->id)->update([
                        'id_produccion_linea' => $idLinea,
                        'id_usuario_modifica' => $idUsuario,
                        'updated_at' => $fecha,
                    ]);
                    $historial[] = $base + ['accion' => 'CAMBIAR_LINEA', 'id_linea_anterior' => $fila->id_produccion_linea, 'id_linea_nueva' => $idLinea];
                }
            }

            produccion_programacion_semana_historial::Registrar($historial, $idUsuario, $fecha);

            return count($operaciones);
        });
    }

    /**
     * Abre la semana siguiente a la actual y cierra la que estaba abierta (la actual o una vencida).
     * Si la actual nunca se guardó, no se crea: queda sin programación.
     */
    public function abrirSiguiente(string $clave, ?int $idUsuario): void
    {
        $siguiente = $this->semana(1);
        if ($clave !== $siguiente['clave']) {
            throw new DomainException('Solo se puede abrir la semana siguiente a la actual.');
        }

        $fecha = Carbon::now(self::ZONA)->format('Y-m-d H:i:s');

        DB::transaction(function () use ($siguiente, $idUsuario, $fecha) {
            $abiertas = DB::table('produccion_programacion_semanas')
                ->where('estado', produccion_programacion_semanas::ABIERTA)
                ->lockForUpdate()
                ->get();
            if ($abiertas->contains('clave', $siguiente['clave'])) {
                throw new DomainException('La semana siguiente ya está abierta.');
            }

            $historial = [];
            foreach ($abiertas as $abierta) {
                if ($this->cerrar($abierta->id, $idUsuario, $fecha)) {
                    $historial[] = ['id_semana' => $abierta->id, 'accion' => 'CERRAR_SEMANA'];
                }
            }
            $idNueva = $this->crearAbierta($siguiente, $idUsuario, $fecha);
            if ($idNueva === null) {
                throw new DomainException('La semana siguiente ya está abierta.');
            }
            $historial[] = ['id_semana' => $idNueva, 'accion' => 'ABRIR_SEMANA'];

            produccion_programacion_semana_historial::Registrar($historial, $idUsuario, $fecha);
        });
    }

    /**
     * Clave de la semana que se puede editar: la abierta si aún no termina; si no, la actual.
     */
    private function claveEditable(): string
    {
        $abierta = DB::table('produccion_programacion_semanas')
            ->where('estado', produccion_programacion_semanas::ABIERTA)
            ->where('fecha_fin', '>=', Carbon::now(self::ZONA)->toDateString())
            ->orderByDesc('fecha_inicio')
            ->first();

        return $abierta ? $abierta->clave : $this->semana(0)['clave'];
    }

    /**
     * Crea la semana actual abierta y cierra las abiertas vencidas. Va dentro de la transacción
     * del guardado; devuelve la semana y las filas de historial de la apertura y los cierres.
     */
    private function abrirSemanaActual(?int $idUsuario, string $fecha): array
    {
        $actual = $this->semana(0);
        $historial = [];

        $vencidas = DB::table('produccion_programacion_semanas')
            ->where('estado', produccion_programacion_semanas::ABIERTA)
            ->where('fecha_fin', '<', Carbon::now(self::ZONA)->toDateString())
            ->lockForUpdate()
            ->pluck('id');
        foreach ($vencidas as $idVencida) {
            if ($this->cerrar($idVencida, $idUsuario, $fecha)) {
                $historial[] = ['id_semana' => $idVencida, 'accion' => 'CERRAR_SEMANA'];
            }
        }

        $idNueva = $this->crearAbierta($actual, $idUsuario, $fecha);
        if ($idNueva !== null) {
            $historial[] = ['id_semana' => $idNueva, 'accion' => 'ABRIR_SEMANA'];
        }

        $semana = DB::table('produccion_programacion_semanas')->where('clave', $actual['clave'])->lockForUpdate()->first();
        if ((int) $semana->estado !== produccion_programacion_semanas::ABIERTA) {
            throw new DomainException('La semana ya no está abierta: recargue la página para ver la semana que se puede programar.');
        }

        return [$semana, $historial];
    }

    private function cerrar(int $idSemana, ?int $idUsuario, string $fecha): bool
    {
        return DB::table('produccion_programacion_semanas')
            ->where('id', $idSemana)
            ->where('estado', produccion_programacion_semanas::ABIERTA)
            ->update([
                'estado' => produccion_programacion_semanas::CERRADA,
                'fecha_cierre' => $fecha,
                'id_usuario_cierra' => $idUsuario,
                'id_usuario_modifica' => $idUsuario,
                'updated_at' => $fecha,
            ]) > 0;
    }

    /**
     * Crea la semana abierta; devuelve su id o null si otra petición ya la creó.
     */
    private function crearAbierta(array $semana, ?int $idUsuario, string $fecha): ?int
    {
        $creadas = DB::table('produccion_programacion_semanas')->insertOrIgnore([
            'clave' => $semana['clave'],
            'fecha_inicio' => $semana['fecha_inicio'],
            'fecha_fin' => $semana['fecha_fin'],
            'estado' => produccion_programacion_semanas::ABIERTA,
            'fecha_apertura' => $fecha,
            'id_usuario_abre' => $idUsuario,
            'id_usuario_crea' => $idUsuario,
            'created_at' => $fecha,
            'updated_at' => $fecha,
        ]);
        if ($creadas === 0) {
            return null;
        }

        return (int) DB::table('produccion_programacion_semanas')->where('clave', $semana['clave'])->value('id');
    }

    /**
     * OP programadas en la semana con sus áreas y la línea de Ensamble.
     * Los datos de la OP son los actuales, salvo m² y actividad, que son la foto al programar.
     */
    private function programadas(int $idSemana): array
    {
        $filas = DB::table('produccion_programacion_semana_ops as pso')
            ->join('produccion_areas as pa', 'pa.id', '=', 'pso.id_produccion_area')
            ->where('pso.id_semana', $idSemana)
            ->orderBy('pa.orden')
            ->select('pso.id_orden_produccion', 'pso.id_produccion_linea', 'pso.m2', 'pso.actividad', 'pa.codigo')
            ->get();
        if ($filas->isEmpty()) {
            return [];
        }

        $datos = $this->consultaOps->porIds($filas->pluck('id_orden_produccion')->unique()->all());
        $programadas = [];
        foreach ($filas as $fila) {
            $idOp = (int) $fila->id_orden_produccion;
            if (!isset($datos[$idOp])) {
                continue;
            }
            if (!isset($programadas[$idOp])) {
                $programadas[$idOp] = $datos[$idOp];
                $programadas[$idOp]['m2'] = (float) $fila->m2;
                $programadas[$idOp]['actividad'] = ConsultaOpsProgramacionService::ACTIVIDADES[(int) $fila->actividad] ?? $datos[$idOp]['actividad'];
                $programadas[$idOp]['areas'] = [];
                $programadas[$idOp]['id_linea_programada'] = null;
            }
            $programadas[$idOp]['areas'][] = $fila->codigo;
            if ($fila->codigo == 'ENSAMBLE') {
                $programadas[$idOp]['id_linea_programada'] = $fila->id_produccion_linea !== null ? (int) $fila->id_produccion_linea : null;
            }
        }

        return array_values($programadas);
    }

    /**
     * Áreas activas por código, en el orden del proceso.
     */
    private function areasActivas(): array
    {
        $areas = [];
        DB::table('produccion_areas')
            ->where('estado', 1)
            ->orderBy('orden')
            ->get(['id', 'codigo', 'nombre'])
            ->each(function ($area, $posicion) use (&$areas) {
                $areas[$area->codigo] = ['id' => (int) $area->id, 'codigo' => $area->codigo, 'nombre' => $area->nombre, 'posicion' => $posicion];
            });

        return $areas;
    }

    /**
     * Deja un cambio por OP con áreas únicas; descarta lo que no tenga forma válida.
     */
    private function normalizarCambios(array $cambios): array
    {
        $normalizados = [];
        foreach ($cambios as $cambio) {
            $cambio = (array) $cambio;
            $idOp = (int) ($cambio['id_orden_produccion'] ?? 0);
            if ($idOp <= 0 || !isset($cambio['areas']) || !is_array($cambio['areas'])) {
                throw new DomainException('La información enviada no es válida.');
            }
            $normalizados[$idOp] = [
                'areas' => array_values(array_unique(array_map('strval', $cambio['areas']))),
                'id_linea' => isset($cambio['id_linea']) && $cambio['id_linea'] !== null ? (int) $cambio['id_linea'] : null,
            ];
        }

        return $normalizados;
    }

    /**
     * Áreas ya guardadas de las OP en la semana: [id OP => [código => id línea]].
     */
    private function areasGuardadas(int $idSemana, array $idsOp): array
    {
        $guardadas = [];
        DB::table('produccion_programacion_semana_ops as pso')
            ->join('produccion_areas as pa', 'pa.id', '=', 'pso.id_produccion_area')
            ->where('pso.id_semana', $idSemana)
            ->whereIn('pso.id_orden_produccion', $idsOp)
            ->get(['pso.id_orden_produccion', 'pso.id_produccion_linea', 'pa.codigo'])
            ->each(function ($fila) use (&$guardadas) {
                $guardadas[(int) $fila->id_orden_produccion][$fila->codigo] = $fila->id_produccion_linea !== null ? (int) $fila->id_produccion_linea : null;
            });

        return $guardadas;
    }

    /**
     * Las reglas de área recorrida y línea activa solo se aplican a lo que se agrega o cambia:
     * una OP que avanzó durante la semana conserva lo que ya tenía programado.
     */
    private function validarCambios(array $cambios, array $areas, array $abiertas, array $guardadas): void
    {
        $cerradas = array_diff(array_keys($cambios), array_keys($abiertas));
        if (!empty($cerradas)) {
            throw new DomainException('Algunas OP ya no están abiertas para programar. Recargue la página e intente de nuevo.');
        }

        $lineasActivas = DB::table('produccion_lineas')->where('estado', 1)->pluck('id')->map(fn ($id) => (int) $id)->all();
        $sinLinea = [];
        foreach ($cambios as $idOp => $cambio) {
            $op = $abiertas[$idOp];
            $previas = $guardadas[$idOp] ?? [];
            $posicionActividad = $this->posicionActividad($op['actividad'], $areas);

            foreach ($cambio['areas'] as $codigo) {
                if (!isset($areas[$codigo])) {
                    throw new DomainException('El área ' . $codigo . ' no existe o está inactiva.');
                }
                if (!array_key_exists($codigo, $previas) && $posicionActividad > $areas[$codigo]['posicion']) {
                    throw new DomainException('La OP ' . $op['op'] . ' ya pasó por ' . $areas[$codigo]['nombre'] . '.');
                }
            }
            $lineaSinCambio = array_key_exists('ENSAMBLE', $previas) && $previas['ENSAMBLE'] === $cambio['id_linea'];
            if (in_array('ENSAMBLE', $cambio['areas'], true) && !$lineaSinCambio && !in_array($cambio['id_linea'], $lineasActivas, true)) {
                $sinLinea[] = $op['op'];
            }
        }
        if (!empty($sinLinea)) {
            throw new DomainException('Seleccione una línea de ensamble activa para las OP ' . implode(', ', $sinLinea) . '.');
        }
    }
}
