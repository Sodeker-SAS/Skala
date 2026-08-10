<?php

namespace App\Services\Reportes\Sincronizadores;

use App\Services\Reportes\ReporteSincronizador;
use Illuminate\Support\Facades\DB;

/**
 * Reemplaza vw_ordenes_produccion_ensamble.
 * Grano: (id_radicado, orden_produccion, ensamblador).
 *
 * La vista original filtra con `opr.created_at LIKE '%2026-%'` (no usa índices);
 * aquí se reemplaza por un rango equivalente sobre el año FILTRO_ANIO.
 * PENDIENTE DE NEGOCIO: confirmar si el año 2026 es una regla permanente o un
 * filtro temporal que debería parametrizarse/eliminarse.
 *
 * El área se reparte por las piezas de cada entrega (ope.cantidad), no por las
 * de la orden completa: ensamble entrega por partes y una orden tiene una fila
 * por entrega, así que multiplicar por el total en cada fila contaría el área
 * tantas veces como entregas hubo. Las filas anteriores a las entregas
 * parciales no tienen cantidad y siguen valiendo la orden completa.
 */
class ReporteOrdenesProduccionEnsamble extends ReporteSincronizador
{
    public const FILTRO_ANIO = 2026;

    public function clave(): string
    {
        return 'ensamble';
    }

    public function tabla(): string
    {
        return 'vw_ordenes_produccion_ensamble';
    }

    public function columnaAlcance(): string
    {
        return 'id_radicado';
    }

    public function columnasClave(): array
    {
        return ['id_radicado', 'orden_produccion', 'id_usuario_ensamblador'];
    }

    public function detectarAfectados(string $desde): array
    {
        return $this->idsDesde("
            SELECT opr.id_radicado
            FROM ordenes_produccion_ensamble ope
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = ope.id_orden_produccion
            WHERE ope.updated_at >= ?
            UNION
            SELECT opr.id_radicado
            FROM ordenes_produccion_ensamble ope
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = ope.id_orden_produccion
            WHERE ope.created_at >= ?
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
            FROM ordenes_produccion_ensamble ope
            INNER JOIN ordenes_produccion_radicados opr ON opr.id = ope.id_orden_produccion
            WHERE opr.id_radicado IS NOT NULL
        ');
    }

    protected function calcular(array $alcance): array
    {
        $in         = $this->listaIn($alcance);
        $anioInicio = self::FILTRO_ANIO . '-01-01 00:00:00';
        $anioFin    = (self::FILTRO_ANIO + 1) . '-01-01 00:00:00';

        return DB::select("
            SELECT
                r.consecutivo AS consecutivo_radicado,
                o.nombre AS nombre_obra,
                opr.orden_produccion AS orden_produccion,
                u.name AS ensamblador,
                SUM(
                    COALESCE(ope.cantidad, opr.cantidad_estructuras) * opr.area /
                    (OCTET_LENGTH(ope.ids_ensambladores)
                        - OCTET_LENGTH(REPLACE(ope.ids_ensambladores, ',', '')) + 1)
                ) AS area,
                CAST(MIN(ope.created_at) AS DATE) AS fecha_inicio,
                CAST(MAX(ope.updated_at) AS DATE) AS fecha_fin,
                CASE
                    WHEN MAX(opr.estado_ensamble) = 1 THEN 'EN PROCESO'
                    WHEN MAX(opr.estado_ensamble) = 2 THEN 'FINALIZADO'
                    WHEN MAX(opr.estado_ensamble) = 3 THEN 'DEVOLUCIÓN'
                    WHEN MAX(opr.estado_ensamble) = 0 OR MAX(opr.estado_ensamble) IS NULL THEN NULL
                    ELSE 'SIN DEFINIR'
                END AS estado_ensamble,
                r.id AS id_radicado,
                u.id AS id_usuario_ensamblador
            FROM ordenes_produccion_ensamble ope
            INNER JOIN users u ON FIND_IN_SET(u.id, ope.ids_ensambladores)
            INNER JOIN ordenes_produccion_radicados opr ON ope.id_orden_produccion = opr.id
            INNER JOIN radicaciones r ON opr.id_radicado = r.id
            INNER JOIN contratos c ON r.idContrato = c.id
            INNER JOIN obras o ON c.idObra = o.id
            WHERE opr.estado_despacho = 2
              AND opr.actividad = 13
              AND opr.created_at >= ? AND opr.created_at < ?
              AND opr.id_radicado IN ({$in})
            GROUP BY r.id, opr.orden_produccion, u.id, u.name, r.consecutivo, o.nombre
        ", [$anioInicio, $anioFin]);
    }
}
