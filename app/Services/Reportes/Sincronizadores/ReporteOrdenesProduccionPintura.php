<?php

namespace App\Services\Reportes\Sincronizadores;

use App\Services\Reportes\ReporteSincronizador;
use Illuminate\Support\Facades\DB;

/**
 * Reemplaza vw_ordenes_produccion_pintura.
 * Grano verificado: (id_radicado, acabado_requerido).
 *
 * acabado_requerido no registra valores nulos hoy; si llegara NULL se almacena
 * '' (COALESCE) para que la llave única (id_radicado, acabado) siga operando.
 */
class ReporteOrdenesProduccionPintura extends ReporteSincronizador
{
    public function clave(): string
    {
        return 'pintura';
    }

    public function tabla(): string
    {
        return 'reporte_ordenes_produccion_pintura';
    }

    public function columnaAlcance(): string
    {
        return 'id_radicado';
    }

    public function columnasClave(): array
    {
        return ['id_radicado', 'acabado'];
    }

    public function detectarAfectados(string $desde): array
    {
        return $this->idsDesde("
            SELECT id_radicado FROM control_pintura_lines
            WHERE updated_at >= ? AND id_radicado IS NOT NULL
            UNION
            SELECT id_radicado FROM control_pintura_lines
            WHERE created_at >= ? AND id_radicado IS NOT NULL
            UNION
            SELECT cpl.id_radicado
            FROM control_pintura_lines cpl
            INNER JOIN control_pintura cp ON cp.id = cpl.id_control_pintura
            WHERE cp.updated_at >= ? AND cpl.id_radicado IS NOT NULL
            UNION
            SELECT id_radicado FROM ordenes_produccion_radicados
            WHERE updated_at >= ? AND id_radicado IS NOT NULL
        ", array_fill(0, 4, $desde));
    }

    public function alcanceCompleto(): array
    {
        return $this->idsDesde('
            SELECT DISTINCT id_radicado FROM control_pintura_lines
            WHERE id_radicado IS NOT NULL
        ');
    }

    protected function calcular(array $alcance): array
    {
        $in = $this->listaIn($alcance);

        return DB::select("
            SELECT
                r.id AS id_radicado,
                COALESCE(cpl.acabado_requerido, '') AS acabado,
                r.consecutivo AS consecutivo_radicado,
                o.nombre AS nombre_obra,
                GROUP_CONCAT(DISTINCT cp.consecutivo SEPARATOR ', ') AS orden_pintura,
                SUM(cpl.cantidad_alistada) AS cantidad,
                SUM(cpl.m2_total) AS m2_total,
                CAST(MIN(cpl.created_at) AS DATE) AS fecha_inicio,
                CAST(MAX(cpl.updated_at) AS DATE) AS fecha_fin,
                (
                    SELECT CASE
                        WHEN MAX(opr.estado_pintura) = 1 THEN 'EN PROCESO'
                        WHEN MAX(opr.estado_pintura) = 2 THEN 'FINALIZADO'
                        WHEN MAX(opr.estado_pintura) = 3 THEN 'DEVOLUCIÓN'
                        ELSE 'SIN DEFINIR'
                    END
                    FROM ordenes_produccion_radicados opr
                    WHERE opr.id_radicado = r.id
                ) AS estado_pintura
            FROM control_pintura_lines cpl
            INNER JOIN control_pintura cp ON cpl.id_control_pintura = cp.id
            INNER JOIN radicaciones r ON cpl.id_radicado = r.id
            INNER JOIN contratos c ON r.idContrato = c.id
            INNER JOIN obras o ON c.idObra = o.id
            WHERE cpl.id_radicado IN ({$in})
            GROUP BY r.id, r.consecutivo, o.nombre, COALESCE(cpl.acabado_requerido, '')
        ");
    }
}
