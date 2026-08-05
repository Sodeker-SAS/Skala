<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ciclo productivo al que pertenece cada registro de proceso.
 *
 * Estas tablas ya guardan varias filas por orden (hoy hay órdenes con más de un
 * registro de corte, ensamble o despacho), pero nada indica si esas filas son
 * de la misma pasada o de pasadas distintas.
 *
 * Con el ciclo, la información de cada vuelta queda separada y consultable: al
 * retroceder una orden no se toca ni se borra lo anterior, simplemente los
 * registros nuevos nacen con el ciclo siguiente.
 *
 * Todo lo existente pertenece al ciclo 1.
 */
return new class extends Migration
{
    /** Tablas de detalle por orden, una por proceso. */
    private const TABLAS = [
        'ordenes_produccion_corte',
        'ordenes_produccion_troquelado',
        'ordenes_produccion_ensamble',
        'ordenes_produccion_silicona',
        'ordenes_produccion_calidad',
        'ordenes_produccion_despachos',
    ];

    public function up(): void
    {
        foreach (self::TABLAS as $tabla) {
            if (!Schema::hasTable($tabla) || Schema::hasColumn($tabla, 'ciclo')) {
                continue;
            }

            Schema::table($tabla, function (Blueprint $table) {
                $table->unsignedSmallInteger('ciclo')->default(1)->after('id_orden_produccion');
            });

            // Los registros previos son de la primera pasada
            Schema::table($tabla, function (Blueprint $table) use ($tabla) {
                $table->index(['id_orden_produccion', 'ciclo'], "idx_{$tabla}_orden_ciclo");
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLAS as $tabla) {
            if (!Schema::hasTable($tabla) || !Schema::hasColumn($tabla, 'ciclo')) {
                continue;
            }

            Schema::table($tabla, function (Blueprint $table) use ($tabla) {
                $table->dropIndex("idx_{$tabla}_orden_ciclo");
                $table->dropColumn('ciclo');
            });
        }
    }
};
