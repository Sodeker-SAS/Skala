<?php

namespace App\Services\Reportes\Sincronizadores;

use App\Services\Reportes\ReporteSincronizador;
use Illuminate\Support\Facades\DB;

/**
 * Reemplaza vw_contratos. Grano: una fila por contratos.id.
 *
 * Este reporte NO depende de ordenes_produccion_radicados: sus cambios llegan
 * por contratos, contratos_lines, contratos_totales, radicaciones, terceros y
 * users. obras/municipios/lineas no tienen updated_at: sus cambios los cubre
 * la corrida --full diaria.
 */
class ReporteContratos extends ReporteSincronizador
{
    public function clave(): string
    {
        return 'contratos';
    }

    public function tabla(): string
    {
        return 'reporte_contratos';
    }

    public function columnaAlcance(): string
    {
        return 'id_contrato';
    }

    public function columnasClave(): array
    {
        return ['id_contrato'];
    }

    public function detectarAfectados(string $desde): array
    {
        $ramas    = [];
        $bindings = [];
        [$ramas[], $b] = $this->ramasCambios('contratos', 'id', ['updated_at', 'created_at', 'fechaCrea'], $desde);
        $bindings = array_merge($bindings, $b);
        foreach (['contratos_lines', 'contratos_totales', 'radicaciones'] as $tabla) {
            [$ramas[], $b] = $this->ramasCambios($tabla, 'idContrato', ['updated_at', 'created_at'], $desde, 'idContrato IS NOT NULL');
            $bindings = array_merge($bindings, $b);
        }
        $ramas[] = 'SELECT c.id FROM contratos c INNER JOIN terceros t ON t.id = c.idCliente WHERE t.updated_at >= ?';
        $ramas[] = 'SELECT c.id FROM contratos c INNER JOIN users u ON u.id = c.idUsuarioCrea WHERE u.updated_at >= ?';
        $bindings[] = $desde;
        $bindings[] = $desde;

        return $this->idsDesde(implode("\nUNION\n", $ramas), $bindings);
    }

    public function alcanceCompleto(): array
    {
        return $this->idsDesde('SELECT id FROM contratos');
    }

    protected function calcular(array $alcance): array
    {
        $in = $this->listaIn($alcance);

        return DB::select("
            SELECT
                c.id AS id_contrato,
                COALESCE(c.consecutivo, 'SIN CODIGO') AS codigo_contrato,
                DATE_FORMAT(c.fechaCrea, '%Y-%m-%d') AS fecha_creacion,
                c.fechaInicio AS fechaInicio,
                c.fechaFin AS fechaFin,
                o.nombre AS nombre_obra,
                m.municipio AS ciudad,
                l.descripcion AS linea_contrato,
                t.identificacion AS identificacion_cliente,
                t.nombreCompletoBusqueda AS nombre_cliente,
                u.name AS asesor,
                COALESCE(cl_agg.total_base, 0) AS total_base,
                COALESCE(cl_agg.total_descuento, 0) AS total_descuento,
                COALESCE(cl_agg.total_base, 0) * COALESCE(ct.porcentaje_administracion, 0) / 100 AS monto_administracion,
                COALESCE(cl_agg.total_base, 0) * COALESCE(ct.porcentaje_imprevistos, 0) / 100 AS monto_imprevistos,
                COALESCE(cl_agg.total_base, 0) * COALESCE(ct.porcentaje_utilidad, 0) / 100 AS monto_utilidad,
                COALESCE(cl_agg.total_base, 0) * COALESCE(ct.porcentaje_iva, 0) / 100 AS monto_iva,
                COALESCE(ct.sub_total_2, 0) AS total_contrato,
                CASE WHEN c.postVenta = 1 THEN 'SI' ELSE 'NO' END AS is_post_venta,
                c.estado AS estado_contrato,
                COALESCE(cl_agg.cantidad_items, 0) AS cantidad_items,
                COALESCE(r_agg.total_radicado, 0) AS total_radicado
            FROM contratos c
            LEFT JOIN obras o ON o.id = c.idObra
            LEFT JOIN municipios m ON m.id_municipio = c.idMunicipio
            LEFT JOIN lineas l ON l.id = c.idLinea
            LEFT JOIN terceros t ON t.id = c.idCliente
            LEFT JOIN users u ON u.id = c.idUsuarioCrea
            LEFT JOIN (
                SELECT cl.idContrato AS idContrato,
                       SUM(cl.campo20) AS total_base,
                       SUM(cl.campo20 * cl.porcentaje_descuento / 100) AS total_descuento,
                       COUNT(*) AS cantidad_items
                FROM contratos_lines cl
                WHERE cl.estado = 1 AND cl.idContrato IN ({$in})
                GROUP BY cl.idContrato
            ) cl_agg ON cl_agg.idContrato = c.id
            LEFT JOIN contratos_totales ct ON ct.idContrato = c.id
            LEFT JOIN (
                SELECT r.idContrato AS idContrato,
                       SUM(r.valor_radicado_total) AS total_radicado
                FROM radicaciones r
                WHERE r.estado <> 6 AND r.idContrato IN ({$in})
                GROUP BY r.idContrato
            ) r_agg ON r_agg.idContrato = c.id
            WHERE c.id IN ({$in})
        ");
    }
}
