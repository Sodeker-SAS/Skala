<?php

namespace App\Services\Reportes\Sincronizadores;

use App\Services\Reportes\ReporteSincronizador;
use Illuminate\Support\Facades\DB;

/**
 * Reemplaza vw_ordenes_produccion_novedades.
 * Grano: una fila por novedad (ordenes_produccion_radicados_novedades.id).
 *
 * Las novedades eliminadas físicamente del origen se purgan en la corrida
 * --full (diaria): el incremental no puede "ver" un id que ya no existe.
 */
class ReporteOrdenesProduccionNovedades extends ReporteSincronizador
{
    public function clave(): string
    {
        return 'novedades';
    }

    public function tabla(): string
    {
        return 'vw_ordenes_produccion_novedades';
    }

    public function columnaAlcance(): string
    {
        return 'id_novedad';
    }

    public function columnasClave(): array
    {
        return ['id_novedad'];
    }

    public function detectarAfectados(string $desde): array
    {
        [$ramasNovedad, $bindings] = $this->ramasCambios(
            'ordenes_produccion_radicados_novedades',
            'id',
            ['updated_at', 'created_at', 'fecha', 'fecha_cierre'],
            $desde
        );

        $bindings[] = $desde;

        return $this->idsDesde("
            {$ramasNovedad}
            UNION
            SELECT n.id
            FROM ordenes_produccion_radicados_novedades n
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = n.id_orden_produccion
            WHERE opr.updated_at >= ?
        ", $bindings);
    }

    public function alcanceCompleto(): array
    {
        return $this->idsDesde('SELECT id FROM ordenes_produccion_radicados_novedades');
    }

    protected function calcular(array $alcance): array
    {
        $in = $this->listaIn($alcance);

        return DB::select("
            SELECT
                r.consecutivo AS consecutivo_radicado,
                UCASE(o.nombre) AS nombre_obra,
                UCASE(opr.numero_estructura) AS numero_estructura,
                UCASE(opr.orden_produccion) AS orden_produccion,
                n.fecha AS fecha_creacion,
                CASE n.proceso
                    WHEN 1 THEN 'CORTE'
                    WHEN 2 THEN 'TROQUELADO'
                    WHEN 3 THEN 'ENSAMBLE'
                    WHEN 4 THEN 'SILICONA'
                    WHEN 5 THEN 'CALIDAD'
                    WHEN 6 THEN 'REMISIONES'
                    WHEN 7 THEN 'VIDRIO'
                    WHEN 8 THEN 'INSTALACION'
                    ELSE 'SIN DEFINIR'
                END AS proceso,
                UCASE(n.descripcion) AS novedad,
                CASE n.estado
                    WHEN 1 THEN 'PENDIENTE'
                    WHEN 2 THEN 'FINALIZADO'
                    ELSE 'SIN DEFINIR'
                END AS estado,
                UCASE(uc.name) AS creado_por,
                n.fecha_cierre AS fecha_finalizacion,
                CASE n.proceso_cierre
                    WHEN 1 THEN 'CORTE'
                    WHEN 2 THEN 'TROQUELADO'
                    WHEN 3 THEN 'ENSAMBLE'
                    WHEN 4 THEN 'SILICONA'
                    WHEN 5 THEN 'CALIDAD'
                    WHEN 6 THEN 'REMISIONES'
                    WHEN 7 THEN 'VIDRIO'
                    WHEN 8 THEN 'INSTALACION'
                    ELSE NULL
                END AS proceso_finalizacion,
                UCASE(n.observacion_cierre) AS observacion_finalizacion,
                UCASE(um.name) AS finalizado_por,
                n.id AS id_novedad,
                n.id_orden_produccion AS id_orden_produccion
            FROM ordenes_produccion_radicados_novedades n
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = n.id_orden_produccion
            INNER JOIN radicaciones r ON r.id = opr.id_radicado
            INNER JOIN contratos c ON c.id = opr.id_contrato
            INNER JOIN obras o ON o.id = c.idObra
            LEFT JOIN users uc ON uc.id = n.id_usuario_crea
            LEFT JOIN users um ON um.id = n.id_usuario_modifica
            WHERE n.id IN ({$in})
        ");
    }
}
