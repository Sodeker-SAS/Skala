<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * El porcentaje de instalación deja de ser de la etiqueta.
 *
 * Pasó a ordenes_produccion_piezas, porque se instala por pieza y no por
 * etiqueta. Lo que hubiera en estas columnas no se migra: se empieza de cero.
 */
return new class extends Migration
{
    private const COLUMNAS = [
        'id_usuario_porcentaje_instalacion',
        'fecha_porcentaje_instalacion',
        'porcentaje_instalacion',
    ];

    public function up(): void
    {
        $existentes = array_values(array_filter(
            self::COLUMNAS,
            fn ($columna) => Schema::hasColumn('ordenes_produccion_detalles', $columna)
        ));

        if ($existentes === []) {
            return;
        }

        Schema::table('ordenes_produccion_detalles', function (Blueprint $tabla) use ($existentes) {
            $tabla->dropColumn($existentes);
        });
    }

    public function down(): void
    {
        Schema::table('ordenes_produccion_detalles', function (Blueprint $tabla) {
            if (! Schema::hasColumn('ordenes_produccion_detalles', 'porcentaje_instalacion')) {
                $tabla->decimal('porcentaje_instalacion', 5, 2)->nullable()->after('cantidad_impresiones');
            }

            if (! Schema::hasColumn('ordenes_produccion_detalles', 'fecha_porcentaje_instalacion')) {
                $tabla->dateTime('fecha_porcentaje_instalacion')->nullable()->after('porcentaje_instalacion');
            }

            if (! Schema::hasColumn('ordenes_produccion_detalles', 'id_usuario_porcentaje_instalacion')) {
                $tabla->integer('id_usuario_porcentaje_instalacion')->nullable()->after('fecha_porcentaje_instalacion');
            }
        });
    }
};
