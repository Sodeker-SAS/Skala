<?php

namespace App\Services\Produccion;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * OP de la Programación semanal de producción.
 *
 * Una OP está abierta para programar cuando está activa (estado 2), tiene número de
 * orden definido, su radicado está en planta (9) o despachado (11) y su actividad
 * corresponde a un área de producción. Las demás actividades (Vidrio, Láminas,
 * Material, Inox, Contrato externo, Aluminio) no pasan por las áreas; Anulado y
 * Despachado ya no se programan.
 *
 * Las áreas que la OP ya recorrió se deducen del orden de su actividad: en los
 * datos, ningún estado_* queda en 2 en la actividad actual ni después, y
 * estado_pintura no se llena nunca.
 */
class ConsultaOpsProgramacionService
{
    /**
     * Actividad de la OP → código del área en produccion_areas.
     * Silicona se trabaja dentro de Ensamble y conserva su propio código.
     */
    public const ACTIVIDADES = [
        1 => 'PINTURA',
        2 => 'CORTE',
        3 => 'TROQUELADO',
        4 => 'ENSAMBLE',
        7 => 'SILICONA',
        9 => 'CALIDAD',
        6 => 'DESPACHO',
    ];

    /**
     * Estado del proceso de la actividad actual de la OP (alias opr): 0 o null sin empezar,
     * 1 en proceso, 2 finalizado, 3 devolución. Pintura no tiene estado (null). Despachado
     * toma el de despacho. En los datos el estado 1 de un proceso solo aparece con la OP en
     * esa actividad. Lo usan esta consulta y el corte semanal.
     */
    public const ESTADO_ACTIVIDAD_SQL = 'CASE opr.actividad
        WHEN 2 THEN opr.estado_corte
        WHEN 3 THEN opr.estado_troquelado
        WHEN 4 THEN opr.estado_ensamble
        WHEN 7 THEN opr.estado_silicona
        WHEN 9 THEN opr.estado_calidad
        WHEN 6 THEN opr.estado_despacho
        WHEN 13 THEN opr.estado_despacho
        WHEN 8 THEN opr.estado_vidrio
        ELSE NULL END';

    /**
     * Estados del radicado en los que sus OP siguen en planta (ver EstadoDespachoRadicado).
     */
    private const ESTADOS_RADICADO = [9, 11];

    /**
     * Todas las OP abiertas.
     */
    public function listar(): array
    {
        $filas = $this->abiertas($this->consulta())
            ->orderBy('r.consecutivo')
            ->orderBy('opr.orden_produccion')
            ->get();

        return $filas->map(fn ($fila) => $this->formatear($fila))->all();
    }

    /**
     * Las OP abiertas entre los ids dados, por id. Las que no aparecen ya no se pueden programar.
     */
    public function abiertasPorIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        return $this->abiertas($this->consulta())
            ->whereIn('opr.id', $ids)
            ->get()
            ->mapWithKeys(fn ($fila) => [(int) $fila->id => $this->formatear($fila)])
            ->all();
    }

    /**
     * Datos de las OP dadas estén abiertas o no, por id: para mostrar lo que se programó
     * en una semana aunque la OP ya se haya despachado.
     */
    public function porIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        return $this->consulta()
            ->whereIn('opr.id', $ids)
            ->get()
            ->mapWithKeys(fn ($fila) => [(int) $fila->id => $this->formatear($fila)])
            ->all();
    }

    private function consulta(): Builder
    {
        // Días en planta con la fecha de Bogotá: MySQL corre en UTC y CURDATE() se adelanta en la noche
        $hoy = Carbon::now('America/Bogota')->toDateString();

        return DB::table('ordenes_produccion_radicados as opr')
            ->join('radicaciones as r', 'r.id', '=', 'opr.id_radicado')
            ->join('contratos as c', 'c.id', '=', 'opr.id_contrato')
            ->leftJoin('obras as o', 'o.id', '=', 'c.idObra')
            ->leftJoin('municipios as m', 'm.id_municipio', '=', 'c.idMunicipio')
            ->leftJoin('produccion_sistemas as sp', 'sp.id', '=', 'opr.id_sistema_produccion')
            ->leftJoin('produccion_lineas as prl', 'prl.id', '=', 'opr.id_produccion_linea')
            ->select(
                'opr.id',
                'opr.orden_produccion as op',
                'r.consecutivo as rad',
                'o.nombre as obra',
                'm.municipio as ciudad',
                'sp.descripcion as sistema',
                'opr.actividad',
                'opr.id_produccion_linea as id_linea',
                'prl.descripcion as linea'
            )
            ->selectRaw('ROUND(COALESCE(opr.area, 0) * COALESCE(opr.cantidad_estructuras, 0), 2) as m2')
            ->selectRaw('DATEDIFF(?, r.fecha_ok_ingenieria) as dias', [$hoy])
            ->selectRaw(self::ESTADO_ACTIVIDAD_SQL . ' as estado_actividad');
    }

    private function abiertas(Builder $consulta): Builder
    {
        return $consulta
            ->where('opr.estado', 2)
            ->whereNotNull('opr.orden_produccion')
            ->where('opr.orden_produccion', 'not like', '%Sin Definir%')
            ->whereIn('opr.actividad', array_keys(self::ACTIVIDADES))
            ->whereIn('r.estado', self::ESTADOS_RADICADO);
    }

    private function formatear($fila): array
    {
        return [
            'id' => (int) $fila->id,
            'op' => (string) $fila->op,
            'rad' => (string) $fila->rad,
            'obra' => $fila->obra ?? '',
            'ciudad' => $fila->ciudad ?? '',
            'sistema' => $fila->sistema ?? 'Sin definir',
            'm2' => (float) $fila->m2,
            // Una OP cerrada puede estar en una actividad que no es de área
            'actividad' => self::ACTIVIDADES[(int) $fila->actividad] ?? null,
            'codigo_actividad' => $fila->actividad !== null ? (int) $fila->actividad : null,
            'id_linea' => $fila->id_linea !== null ? (int) $fila->id_linea : null,
            'linea' => $fila->linea,
            'dias' => $fila->dias !== null ? (int) $fila->dias : null,
            'estado_actividad' => $fila->estado_actividad !== null ? (int) $fila->estado_actividad : null,
            // El proceso de su actividad actual está en proceso
            'en_proceso' => $fila->estado_actividad !== null && (int) $fila->estado_actividad === 1,
        ];
    }
}
