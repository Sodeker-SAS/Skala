<?php

namespace App\Services\Reportes\Sincronizadores;

use App\Services\Reportes\ReporteSincronizador;
use Illuminate\Support\Facades\DB;

/**
 * Reemplaza vw_ordenes_produccion_troquelado.
 * Grano: (id_radicado, orden_produccion, troquelador).
 */
class ReporteOrdenesProduccionTroquelado extends ReporteSincronizador
{
    public function clave(): string
    {
        return 'troquelado';
    }

    public function tabla(): string
    {
        return 'reporte_ordenes_produccion_troquelado';
    }

    public function columnaAlcance(): string
    {
        return 'id_radicado';
    }

    public function columnasClave(): array
    {
        return ['id_radicado', 'orden_produccion', 'id_usuario_troquelador'];
    }

    public function detectarAfectados(string $desde): array
    {
        return $this->idsDesde("
            SELECT opr.id_radicado
            FROM ordenes_produccion_troquelado opt
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = opt.id_orden_produccion
            WHERE opt.updated_at >= ?
            UNION
            SELECT opr.id_radicado
            FROM ordenes_produccion_troquelado opt
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = opt.id_orden_produccion
            WHERE opt.created_at >= ?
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
            FROM ordenes_produccion_troquelado opt
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = opt.id_orden_produccion
            WHERE opr.id_radicado IS NOT NULL
        ');
    }

    protected function calcular(array $alcance): array
    {
        $in = $this->listaIn($alcance);

        return DB::select("
            SELECT
                r.id AS id_radicado,
                opr.orden_produccion AS orden_produccion,
                u.id AS id_usuario_troquelador,
                r.consecutivo AS consecutivo_radicado,
                o.nombre AS nombre_obra,
                u.name AS troquelador,
                SUM(opr.cantidad_perfiles_total) AS cant_perfiles_alistados,
                SUM(
                    opt.total_piezas /
                    (OCTET_LENGTH(opt.ids_troqueladores)
                        - OCTET_LENGTH(REPLACE(opt.ids_troqueladores, ',', '')) + 1)
                ) AS total_piezas_troqueladas,
                SUM(
                    opr.cantidad_estructuras * opr.area /
                    (OCTET_LENGTH(opt.ids_troqueladores)
                        - OCTET_LENGTH(REPLACE(opt.ids_troqueladores, ',', '')) + 1)
                ) AS area,
                CAST(MIN(opt.created_at) AS DATE) AS fecha_inicio,
                CAST(MAX(opt.updated_at) AS DATE) AS fecha_fin,
                CASE
                    WHEN MAX(opr.estado_troquelado) = 1 THEN 'EN PROCESO'
                    WHEN MAX(opr.estado_troquelado) = 2 THEN 'FINALIZADO'
                    WHEN MAX(opr.estado_troquelado) = 3 THEN 'DEVOLUCIÓN'
                    WHEN MAX(opr.estado_troquelado) = 0 OR MAX(opr.estado_troquelado) IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_troquelado
            FROM ordenes_produccion_troquelado opt
            INNER JOIN users u ON FIND_IN_SET(u.id, opt.ids_troqueladores)
            INNER JOIN ordenes_produccion_radicados opr ON opt.id_orden_produccion = opr.id
            INNER JOIN radicaciones r ON opr.id_radicado = r.id
            INNER JOIN contratos c ON r.idContrato = c.id
            INNER JOIN obras o ON c.idObra = o.id
            WHERE opr.id_radicado IN ({$in})
            GROUP BY r.id, opr.orden_produccion, u.id, u.name, r.consecutivo, o.nombre
        ");
    }
}
