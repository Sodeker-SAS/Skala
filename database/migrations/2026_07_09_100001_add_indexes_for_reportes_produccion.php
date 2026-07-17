<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Índices en tablas de origen requeridos por la sincronización incremental
 * de reportes (detección por updated_at) y por las consultas consolidadas.
 *
 * Índices revisados y descartados deliberadamente:
 *  - contratos.updated_at            -> ~1.8k filas, el escaneo es trivial.
 *  - radicaciones.idLineaIng         -> ~7.5k filas y el reporte de m2 se
 *                                       recalcula completo (2 filas); no aporta.
 *  - contratos_totales.updated_at    -> ~2k filas.
 *
 * Cada índice se crea solo si la tabla/columna existe y el índice no existe,
 * para que la migración sea segura en entornos parciales (p. ej. pruebas).
 */
return new class extends Migration
{
    private array $indices = [
        ['ordenes_produccion_radicados',           'idx_opr_updated_at',        ['updated_at']],
        ['ordenes_produccion_radicados',           'idx_opr_created_at',        ['created_at']],
        ['ordenes_produccion_radicados',           'idx_opr_id_contrato',       ['id_contrato']],
        ['ordenes_produccion_corte',               'idx_opc_updated_at',        ['updated_at']],
        ['ordenes_produccion_corte',               'idx_opc_created_at',        ['created_at']],
        ['ordenes_produccion_ensamble',            'idx_ope_updated_at',        ['updated_at']],
        ['ordenes_produccion_ensamble',            'idx_ope_created_at',        ['created_at']],
        ['ordenes_produccion_troquelado',          'idx_opt_updated_at',        ['updated_at']],
        ['ordenes_produccion_troquelado',          'idx_opt_created_at',        ['created_at']],
        ['ordenes_produccion_despachos',           'idx_opd_updated_at',        ['updated_at']],
        ['ordenes_produccion_despachos',           'idx_opd_created_at',        ['created_at']],
        ['ordenes_produccion_radicados_novedades', 'idx_oprn_orden_produccion', ['id_orden_produccion']],
        ['ordenes_produccion_radicados_novedades', 'idx_oprn_updated_at',       ['updated_at']],
        ['control_pintura_lines',                  'idx_cpl_control_pintura',   ['id_control_pintura']],
        ['control_pintura_lines',                  'idx_cpl_updated_at',        ['updated_at']],
        ['control_pintura_lines',                  'idx_cpl_created_at',        ['created_at']],
        ['control_pintura',                        'idx_cp_updated_at',         ['updated_at']],
        ['contratos_lines',                        'idx_cl_id_contrato',        ['idContrato']],
        ['contratos_lines',                        'idx_cl_updated_at',         ['updated_at']],
        ['contratos_lines',                        'idx_cl_created_at',         ['created_at']],
        ['contratos_totales',                      'idx_ct_id_contrato',        ['idContrato']],
        ['radicaciones',                           'idx_rad_updated_at',        ['updated_at']],
        ['radicaciones',                           'idx_rad_created_at',        ['created_at']],
    ];

    public function up(): void
    {
        /* Migración desactivada: no se ejecuta.
        foreach ($this->indices as [$tabla, $indice, $columnas]) {
            if (!Schema::hasTable($tabla) || !Schema::hasColumns($tabla, $columnas)) {
                continue;
            }
            if ($this->indiceExiste($tabla, $indice)) {
                continue;
            }
            $cols = implode('`,`', $columnas);
            DB::statement("ALTER TABLE `{$tabla}` ADD INDEX `{$indice}` (`{$cols}`)");
        }
        */
    }

    public function down(): void
    {
        /* Migración desactivada: no se ejecuta.
        foreach ($this->indices as [$tabla, $indice]) {
            if (Schema::hasTable($tabla) && $this->indiceExiste($tabla, $indice)) {
                DB::statement("ALTER TABLE `{$tabla}` DROP INDEX `{$indice}`");
            }
        }
        */
    }

    private function indiceExiste(string $tabla, string $indice): bool
    {
        return !empty(DB::select(
            'SELECT 1 FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [$tabla, $indice]
        ));
    }
};
