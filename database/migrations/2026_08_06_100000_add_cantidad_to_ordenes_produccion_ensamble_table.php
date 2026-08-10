<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Piezas ensambladas en cada registro de ensamble.
 *
 * Hasta ahora ensamble era todo o nada: la orden se finalizaba completa y no
 * había dónde anotar cuántas piezas se entregaron. Con esta columna cada fila
 * pasa a ser una entrega parcial, y lo ensamblado de la orden es la suma de sus
 * filas activas del ciclo vigente.
 *
 * Es la misma forma que ya tienen corte (total_cortes) y silicona (cantidad).
 *
 * Los registros existentes quedan en null a propósito: son cierres completos de
 * antes del cambio y no se les puede atribuir una cantidad parcial. Lo ya
 * ensamblado de esas órdenes lo sigue diciendo estado_ensamble = 2.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('ordenes_produccion_ensamble', 'cantidad')) {
            return;
        }

        Schema::table('ordenes_produccion_ensamble', function (Blueprint $table) {
            $table->integer('cantidad')->nullable()->after('total_dias');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('ordenes_produccion_ensamble', 'cantidad')) {
            return;
        }

        Schema::table('ordenes_produccion_ensamble', function (Blueprint $table) {
            $table->dropColumn('cantidad');
        });
    }
};
