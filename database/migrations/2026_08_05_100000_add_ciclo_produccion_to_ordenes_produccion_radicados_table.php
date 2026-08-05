<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Número de ciclo productivo de la orden.
 *
 * Una orden puede retroceder a un proceso anterior (por ejemplo de calidad a
 * ensamble) y volver a recorrer el flujo. Cada vuelta es un ciclo: la primera
 * pasada es el ciclo 1, y cada retroceso abre el siguiente.
 *
 * Sirve para separar la información de una pasada y otra sin borrar nada: los
 * registros de ordenes_produccion_{corte,troquelado,...} quedan etiquetados con
 * el ciclo en el que se hicieron.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('ordenes_produccion_radicados', 'ciclo_produccion')) {
            return;
        }

        Schema::table('ordenes_produccion_radicados', function (Blueprint $table) {
            $table->unsignedSmallInteger('ciclo_produccion')->default(1)->after('actividad');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('ordenes_produccion_radicados', 'ciclo_produccion')) {
            return;
        }

        Schema::table('ordenes_produccion_radicados', function (Blueprint $table) {
            $table->dropColumn('ciclo_produccion');
        });
    }
};
