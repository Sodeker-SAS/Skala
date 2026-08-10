<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Piezas revisadas en cada revisión de calidad.
 *
 * Desde que ensamble entrega por parciales, calidad puede recibir 12 piezas hoy
 * y 6 después. Sin una cantidad anotada no hay forma de saber si una revisión
 * cubrió lo que acababa de llegar o el total de la orden, y dos parciales se
 * revisarían como si fueran uno.
 *
 * La cantidad va en el historial y no en ordenes_produccion_calidad porque el
 * encabezado es una sola fila por orden que se reescribe en cada guardado,
 * mientras el historial ya es una fila por revisión.
 *
 * El ciclo se agrega por lo mismo que en las demás tablas de proceso: si la
 * orden retrocede, lo revisado en la vuelta anterior no cuenta como trabajo de
 * la vuelta actual. Las filas existentes quedan en el ciclo 1, que es donde se
 * hicieron.
 *
 * Las revisiones anteriores al cambio quedan con cantidad en null: eran cierres
 * completos y no se les puede atribuir una parcial. Que esas órdenes ya están
 * revisadas lo sigue diciendo estado_calidad = 2.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes_produccion_calidad_historial', function (Blueprint $table) {
            if (!Schema::hasColumn('ordenes_produccion_calidad_historial', 'ciclo')) {
                $table->smallInteger('ciclo')->unsigned()->default(1)->after('id_orden_produccion');
            }
            if (!Schema::hasColumn('ordenes_produccion_calidad_historial', 'cantidad')) {
                $table->integer('cantidad')->nullable()->after('ciclo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ordenes_produccion_calidad_historial', function (Blueprint $table) {
            if (Schema::hasColumn('ordenes_produccion_calidad_historial', 'cantidad')) {
                $table->dropColumn('cantidad');
            }
            if (Schema::hasColumn('ordenes_produccion_calidad_historial', 'ciclo')) {
                $table->dropColumn('ciclo');
            }
        });
    }
};
