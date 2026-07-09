<?php

namespace App\Services\Reportes\Sincronizadores;

use App\Services\Reportes\ReporteSincronizador;
use Illuminate\Support\Facades\DB;

/**
 * Reemplaza vw_base_ordenes_produccion (definición recuperada con
 * SHOW CREATE VIEW; grano real: una fila por ordenes_produccion_radicados.id).
 *
 * El campo `dias` es dinámico (TO_DAYS(CURDATE()) - fecha_ok_ingenieria): se
 * recalcula aquí en cada fila sincronizada y se refresca para todo el conjunto
 * con la corrida --full programada a diario.
 */
class ReporteBaseOrdenesProduccion extends ReporteSincronizador
{
    public function clave(): string
    {
        return 'base_ordenes_produccion';
    }

    public function tabla(): string
    {
        return 'reporte_base_ordenes_produccion';
    }

    public function columnaAlcance(): string
    {
        return 'id_orden_produccion';
    }

    public function columnasClave(): array
    {
        return ['id_orden_produccion'];
    }

    public function detectarAfectados(string $desde): array
    {
        $ramas    = [];
        $bindings = [];
        [$ramas[], $b] = $this->ramasCambios('ordenes_produccion_radicados', 'id', ['updated_at', 'created_at'], $desde);
        $bindings = array_merge($bindings, $b);
        foreach (['ordenes_produccion_corte', 'ordenes_produccion_troquelado', 'ordenes_produccion_ensamble', 'ordenes_produccion_despachos'] as $tabla) {
            [$ramas[], $b] = $this->ramasCambios($tabla, 'id_orden_produccion', ['updated_at', 'created_at'], $desde, 'id_orden_produccion IS NOT NULL');
            $bindings = array_merge($bindings, $b);
        }
        $ramas[]    = 'SELECT opr.id FROM ordenes_produccion_radicados opr
            INNER JOIN radicaciones r ON r.id = opr.id_radicado
            WHERE r.updated_at >= ?';
        $bindings[] = $desde;

        return $this->idsDesde(implode("\nUNION\n", $ramas), $bindings);
    }

    public function alcanceCompleto(): array
    {
        // Mismos filtros de la vista: lo que no cumpla quedará huérfano y se purga.
        return $this->idsDesde("
            SELECT id FROM ordenes_produccion_radicados
            WHERE estado = 2
              AND orden_produccion IS NOT NULL
              AND orden_produccion NOT LIKE '%Sin Definir%'
        ");
    }

    protected function calcular(array $alcance): array
    {
        $in = $this->listaIn($alcance);

        return DB::select("
            SELECT
                opr.id AS id_orden_produccion,
                opr.id_radicado AS id_radicado,
                opr.id_contrato AS id_contrato,
                r.consecutivo AS consecutivo_radicado,
                o.nombre AS nombre_obra,
                opr.numero_estructura AS numero_estructura,
                opr.orden_produccion AS orden_produccion,
                r.fecha_ok_ingenieria AS fecha_elaboracion,
                TO_DAYS(CURDATE()) - TO_DAYS(r.fecha_ok_ingenieria) AS dias,
                m.municipio AS ciudad,
                COALESCE(sp.descripcion, 'Sin definir') AS sistema_produccion,
                opr.color_aluminio AS color_aluminio,
                opr.descripcion AS descripcion,
                GROUP_CONCAT(DISTINCT opd.numero_remision SEPARATOR '-') AS remisiones,
                opr.cantidad_estructuras AS cantidad_estructuras,
                opr.largo AS largo,
                opr.alto AS alto,
                opr.area AS area,
                opr.area * opr.cantidad_estructuras AS area_total,
                prl.descripcion AS linea_produccion,
                GROUP_CONCAT(DISTINCT opc.ids_cortadores SEPARATOR ',') AS cortadores,
                GROUP_CONCAT(DISTINCT ope.ids_ensambladores SEPARATOR ',') AS ensambladores,
                opr.ubicacion AS ubicacion,
                opr.cantidad_perfiles_total AS cantidad_perfiles,
                opr.fecha_despacho AS fecha_despacho,
                CASE opr.actividad
                    WHEN 0 THEN 'ANULADO'
                    WHEN 1 THEN 'PINTURA'
                    WHEN 2 THEN 'CORTE'
                    WHEN 3 THEN 'TROQUELADO'
                    WHEN 4 THEN 'ENSAMBLE'
                    WHEN 6 THEN 'DESPACHO'
                    WHEN 7 THEN 'SILICONA'
                    WHEN 8 THEN 'VIDRIO'
                    WHEN 9 THEN 'CALIDAD'
                    WHEN 10 THEN 'LAMINAS'
                    WHEN 11 THEN 'MATERIAL'
                    WHEN 12 THEN 'INOX'
                    WHEN 13 THEN 'DESPACHADO'
                    WHEN 14 THEN 'CONTRATO EXTERNO'
                    WHEN 15 THEN 'ALUMINIO'
                    ELSE 'DESCONOCIDO'
                END AS actividad,
                opr.ids_cortadores AS ids_cortadores,
                opr.valor_liquidacion_ensamble AS valor_liquidacion_ensamble,
                opr.origen AS origen,
                CASE
                    WHEN opr.estado_pintura = 1 THEN 'EN PROCESO'
                    WHEN opr.estado_pintura = 2 THEN 'FINALIZADO'
                    WHEN opr.estado_pintura = 3 THEN 'DEVOLUCIÓN'
                    WHEN opr.estado_pintura = 0 OR opr.estado_pintura IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_pintura,
                CASE
                    WHEN opr.estado_corte = 1 THEN 'EN PROCESO'
                    WHEN opr.estado_corte = 2 THEN 'FINALIZADO'
                    WHEN opr.estado_corte = 3 THEN 'DEVOLUCIÓN'
                    WHEN opr.estado_corte = 0 OR opr.estado_corte IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_corte,
                CASE
                    WHEN opr.estado_troquelado = 1 THEN 'EN PROCESO'
                    WHEN opr.estado_troquelado = 2 THEN 'FINALIZADO'
                    WHEN opr.estado_troquelado = 3 THEN 'DEVOLUCIÓN'
                    WHEN opr.estado_troquelado = 0 OR opr.estado_troquelado IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_troquelado,
                CASE
                    WHEN opr.estado_ensamble = 1 THEN 'EN PROCESO'
                    WHEN opr.estado_ensamble = 2 THEN 'FINALIZADO'
                    WHEN opr.estado_ensamble = 3 THEN 'DEVOLUCIÓN'
                    WHEN opr.estado_ensamble = 0 OR opr.estado_ensamble IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_ensamble,
                CASE
                    WHEN opr.estado_liquidacion_ensamble = 1 THEN 'EN PROCESO'
                    WHEN opr.estado_liquidacion_ensamble = 2 THEN 'FINALIZADO'
                    WHEN opr.estado_liquidacion_ensamble = 3 THEN 'DEVOLUCIÓN'
                    WHEN opr.estado_liquidacion_ensamble = 0 OR opr.estado_liquidacion_ensamble IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_liquidacion_ensamble,
                CASE
                    WHEN opr.estado_silicona = 1 THEN 'EN PROCESO'
                    WHEN opr.estado_silicona = 2 THEN 'FINALIZADO'
                    WHEN opr.estado_silicona = 3 THEN 'DEVOLUCIÓN'
                    WHEN opr.estado_silicona = 0 OR opr.estado_silicona IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_silicona,
                CASE
                    WHEN opr.estado_calidad = 1 THEN 'EN PROCESO'
                    WHEN opr.estado_calidad = 2 THEN 'FINALIZADO'
                    WHEN opr.estado_calidad = 3 THEN 'DEVOLUCIÓN'
                    WHEN opr.estado_calidad = 0 OR opr.estado_calidad IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_calidad,
                CASE
                    WHEN opr.estado_despacho = 1 THEN 'EN PROCESO'
                    WHEN opr.estado_despacho = 2 THEN 'FINALIZADO'
                    WHEN opr.estado_despacho = 3 THEN 'DEVOLUCIÓN'
                    WHEN opr.estado_despacho = 0 OR opr.estado_despacho IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_despacho
            FROM ordenes_produccion_radicados opr
            LEFT JOIN radicaciones_items ri ON opr.id_item_radicado = ri.id
            INNER JOIN radicaciones r ON opr.id_radicado = r.id
            INNER JOIN contratos c ON opr.id_contrato = c.id
            INNER JOIN obras o ON c.idObra = o.id
            INNER JOIN municipios m ON c.idMunicipio = m.id_municipio
            LEFT JOIN contratos_lines cl ON ri.idItemContrato = cl.id
            LEFT JOIN produccion_lineas prl ON opr.id_produccion_linea = prl.id
            LEFT JOIN produccion_sistemas sp ON opr.id_sistema_produccion = sp.id
            LEFT JOIN ordenes_produccion_corte opc ON opr.id = opc.id_orden_produccion
            LEFT JOIN ordenes_produccion_troquelado opt ON opr.id = opt.id_orden_produccion
            LEFT JOIN ordenes_produccion_ensamble ope ON opr.id = ope.id_orden_produccion
            LEFT JOIN ordenes_produccion_despachos opd ON opr.id = opd.id_orden_produccion
            WHERE opr.estado = 2
              AND opr.orden_produccion NOT LIKE '%Sin Definir%'
              AND opr.orden_produccion IS NOT NULL
              AND opr.id IN ({$in})
            GROUP BY
                opr.id, opr.id_item_radicado, opr.numero_estructura, opr.orden_produccion,
                opr.largo, opr.alto, opr.area, opr.color_aluminio, opr.ubicacion,
                opr.cantidad_perfiles_total, opr.cantidad_estructuras, opr.descripcion,
                opr.id_sistema_produccion, opr.fecha_despacho, opr.estado, opr.actividad,
                opr.ids_cortadores, opr.valor_liquidacion_ensamble, opr.origen,
                opr.estado_pintura, opr.estado_corte, opr.estado_troquelado,
                opr.estado_ensamble, opr.estado_liquidacion_ensamble, opr.estado_silicona,
                opr.estado_calidad, opr.estado_despacho, cl.color, opr.id_usuario_crea,
                opr.created_at, opr.id_usuario_modifica, opr.updated_at, r.id,
                r.consecutivo, r.fechaCrea, r.fecha_bajar_planta, r.fecha_ok_ingenieria,
                o.nombre, o.id, m.municipio, sp.descripcion, prl.descripcion,
                opr.id_radicado, opr.id_contrato
        ");
    }
}
