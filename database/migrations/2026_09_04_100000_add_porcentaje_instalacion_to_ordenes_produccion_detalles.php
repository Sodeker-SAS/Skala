<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Porcentaje de instalación de cada etiqueta.
 *
 * Va en la propia tabla de etiquetas —igual que las firmas van en remisiones—
 * porque es un solo valor por etiqueta y las dos consultas que lo publican ya
 * leen de aquí, sin joins de más. Se guarda el último valor, no la historia:
 * si más adelante hace falta el avance en el tiempo, habría que mover esto a
 * una tabla de movimientos.
 *
 * decimal(5,2) cubre de 0.00 a 100.00 con dos decimales, para poder repartir
 * avances que no den exactos.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes_produccion_detalles', function (Blueprint $table) {
            if (! Schema::hasColumn('ordenes_produccion_detalles', 'porcentaje_instalacion')) {
                $table->decimal('porcentaje_instalacion', 5, 2)->nullable()->after('cantidad_impresiones');
            }

            if (! Schema::hasColumn('ordenes_produccion_detalles', 'fecha_porcentaje_instalacion')) {
                $table->dateTime('fecha_porcentaje_instalacion')->nullable()->after('porcentaje_instalacion');
            }

            if (! Schema::hasColumn('ordenes_produccion_detalles', 'id_usuario_porcentaje_instalacion')) {
                $table->integer('id_usuario_porcentaje_instalacion')->nullable()->after('fecha_porcentaje_instalacion');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ordenes_produccion_detalles', function (Blueprint $table) {
            foreach ([
                'id_usuario_porcentaje_instalacion',
                'fecha_porcentaje_instalacion',
                'porcentaje_instalacion',
            ] as $columna) {
                if (Schema::hasColumn('ordenes_produccion_detalles', $columna)) {
                    $table->dropColumn($columna);
                }
            }
        });
    }
};
