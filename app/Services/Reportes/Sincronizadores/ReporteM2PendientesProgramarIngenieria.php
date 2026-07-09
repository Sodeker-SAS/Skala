<?php

namespace App\Services\Reportes\Sincronizadores;

use App\Services\Reportes\ReporteSincronizador;
use Illuminate\Support\Facades\DB;

/**
 * Reemplaza vw_m2_pendientes_programar_ingenieria.
 * Grano: una fila por línea de ingeniería (la vista solo cubre las líneas 1 y 2).
 *
 * El resultado tiene como máximo 2 filas, así que ante cualquier cambio en
 * radicaciones se recalcula el reporte completo: es más barato y elimina el
 * riesgo de agregaciones parciales.
 */
class ReporteM2PendientesProgramarIngenieria extends ReporteSincronizador
{
    private const LINEAS_INGENIERIA = [1, 2];

    public function clave(): string
    {
        return 'm2_pendientes_programar_ingenieria';
    }

    public function tabla(): string
    {
        return 'reporte_m2_pendientes_programar_ingenieria';
    }

    public function columnaAlcance(): string
    {
        return 'id_linea_ingenieria';
    }

    public function columnasClave(): array
    {
        return ['id_linea_ingenieria'];
    }

    public function detectarAfectados(string $desde): array
    {
        $hayCambios = DB::selectOne(
            'SELECT EXISTS(
                SELECT 1 FROM radicaciones
                WHERE updated_at >= ? OR created_at >= ? OR fecha_hora_programacion >= ?
             ) AS hay',
            [$desde, $desde, $desde]
        );

        return $hayCambios->hay ? self::LINEAS_INGENIERIA : [];
    }

    public function alcanceCompleto(): array
    {
        return self::LINEAS_INGENIERIA;
    }

    protected function calcular(array $alcance): array
    {
        $in = $this->listaIn($alcance);

        return DB::select("
            SELECT
                li.id AS id_linea_ingenieria,
                li.descripcion AS linea_ingenieria,
                COUNT(DISTINCT r.id) AS total_radicados_pendientes_programar_ing,
                ROUND(SUM(r.area_radicado), 2) AS m2_pendientes_programar_ing
            FROM radicaciones r
            INNER JOIN lineas_ingenieria li ON li.id = r.idLineaIng
            WHERE r.idTipo = 1
              AND r.estado = 1
              AND r.enviado = 1
              AND r.fecha_hora_programacion IS NULL
              AND r.idLineaIng IN ({$in})
            GROUP BY li.id, li.codigo, li.descripcion
        ");
    }
}
