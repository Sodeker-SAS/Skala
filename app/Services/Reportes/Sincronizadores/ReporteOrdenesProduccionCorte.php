<?php

namespace App\Services\Reportes\Sincronizadores;

use App\Services\Reportes\ReporteSincronizador;
use Illuminate\Support\Facades\DB;

/**
 * Reemplaza vw_ordenes_produccion_corte.
 *
 * Grano verificado: (id_radicado, orden_produccion, cortador). La vista agrupa
 * por u.name; aquí se agrupa por u.id porque existen usuarios con el mismo
 * nombre que la vista fusionaría. El estado se toma con MAX() porque una misma
 * orden_produccion puede repetirse dentro de un radicado (caso real detectado).
 *
 * La secuencia recursiva conserva el tope de 50 separadores de la vista: el
 * máximo real observado es 3 cortadores por registro.
 */
class ReporteOrdenesProduccionCorte extends ReporteSincronizador
{
    public function clave(): string
    {
        return 'corte';
    }

    public function tabla(): string
    {
        return 'reporte_ordenes_produccion_corte';
    }

    public function columnaAlcance(): string
    {
        return 'id_radicado';
    }

    public function columnasClave(): array
    {
        return ['id_radicado', 'orden_produccion', 'id_usuario_cortador'];
    }

    public function detectarAfectados(string $desde): array
    {
        return $this->idsDesde("
            SELECT opr.id_radicado
            FROM ordenes_produccion_corte opc
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = opc.id_orden_produccion
            WHERE opc.updated_at >= ?
            UNION
            SELECT opr.id_radicado
            FROM ordenes_produccion_corte opc
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = opc.id_orden_produccion
            WHERE opc.created_at >= ?
            UNION
            SELECT id_radicado FROM ordenes_produccion_radicados
            WHERE updated_at >= ? AND id_radicado IS NOT NULL
            UNION
            SELECT id_radicado FROM ordenes_produccion_radicados
            WHERE created_at >= ? AND id_radicado IS NOT NULL
        ", array_fill(0, 4, $desde));
    }

    public function alcanceCompleto(): array
    {
        return $this->idsDesde('
            SELECT DISTINCT opr.id_radicado
            FROM ordenes_produccion_corte opc
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = opc.id_orden_produccion
            WHERE opr.id_radicado IS NOT NULL
        ');
    }

    protected function calcular(array $alcance): array
    {
        $in = $this->listaIn($alcance);

        return DB::select("
            WITH RECURSIVE seq AS (
                SELECT 0 AS n
                UNION ALL
                SELECT seq.n + 1 FROM seq WHERE seq.n < 50
            ),
            cortadores_expandidos AS (
                SELECT
                    opc.id AS id_corte,
                    opc.id_orden_produccion AS id_orden_produccion,
                    opc.total_cortes AS total_cortes,
                    opc.created_at AS created_at,
                    opc.updated_at AS updated_at,
                    TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(opc.ids_cortadores, ',', seq.n + 1), ',', -1)) AS id_usuario,
                    OCTET_LENGTH(opc.ids_cortadores)
                        - OCTET_LENGTH(REPLACE(opc.ids_cortadores, ',', '')) + 1 AS total_personal
                FROM ordenes_produccion_corte opc
                INNER JOIN ordenes_produccion_radicados opr0
                    ON opr0.id = opc.id_orden_produccion AND opr0.id_radicado IN ({$in})
                INNER JOIN seq
                    ON seq.n < OCTET_LENGTH(opc.ids_cortadores)
                        - OCTET_LENGTH(REPLACE(opc.ids_cortadores, ',', '')) + 1
            )
            SELECT
                r.id AS id_radicado,
                opr.orden_produccion AS orden_produccion,
                u.id AS id_usuario_cortador,
                r.consecutivo AS consecutivo_radicado,
                o.nombre AS nombre_obra,
                u.name AS cortador,
                SUM(opr.cantidad_perfiles_total) AS cant_perfiles_alistados,
                SUM(ce.total_cortes / ce.total_personal) AS cant_perfiles_cortados,
                SUM(opr.cantidad_estructuras * opr.area / ce.total_personal) AS area,
                CAST(MIN(ce.created_at) AS DATE) AS fecha_inicio,
                CAST(MAX(ce.updated_at) AS DATE) AS fecha_fin,
                CASE
                    WHEN MAX(opr.estado_corte) = 1 THEN 'EN PROCESO'
                    WHEN MAX(opr.estado_corte) = 2 THEN 'FINALIZADO'
                    WHEN MAX(opr.estado_corte) = 3 THEN 'DEVOLUCIÓN'
                    WHEN MAX(opr.estado_corte) = 0 OR MAX(opr.estado_corte) IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_corte
            FROM cortadores_expandidos ce
            INNER JOIN users u ON ce.id_usuario = u.id
            INNER JOIN ordenes_produccion_radicados opr ON ce.id_orden_produccion = opr.id
            INNER JOIN radicaciones r ON opr.id_radicado = r.id
            INNER JOIN contratos c ON r.idContrato = c.id
            INNER JOIN obras o ON c.idObra = o.id
            GROUP BY r.id, opr.orden_produccion, u.id, u.name, r.consecutivo, o.nombre
        ");
    }
}
