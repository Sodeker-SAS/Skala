<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Agrega las piezas afectadas a las novedades de órdenes de producción.
 *
 * Hasta ahora una novedad aplicaba a la orden completa. Con esta columna cada
 * novedad puede indicar los consecutivos de las piezas a las que afecta (JSON
 * con los consecutivos, igual que ordenes_produccion_devoluciones.piezas_devolucion).
 * Una novedad sin piezas se interpreta como novedad de toda la orden.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('ordenes_produccion_radicados_novedades', 'piezas')) {
            return;
        }

        Schema::table('ordenes_produccion_radicados_novedades', function (Blueprint $table) {
            // JSON con los consecutivos de las piezas afectadas por la novedad.
            $table->text('piezas')->nullable()->after('descripcion');
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('ordenes_produccion_radicados_novedades', 'piezas')) {
            return;
        }

        Schema::table('ordenes_produccion_radicados_novedades', function (Blueprint $table) {
            $table->dropColumn('piezas');
        });
    }
};
