<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Observación de cada firma del despacho.
 *
 * Van aparte de `observaciones` —la de la remisión, que se escribe al armarla—
 * porque son de quien firma y de su momento: lo que anota el transportador al
 * salir y lo que anota quien recibe en obra al llegar. Una sola columna no
 * podría decir cuál de los dos lo escribió.
 *
 * text y no longText: es una nota, no una imagen. Nullable porque firmar sin
 * anotar nada es lo normal, y las remisiones ya firmadas nacen sin ella.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('remisiones', function (Blueprint $tabla) {
            if (! Schema::hasColumn('remisiones', 'observacion_transportador')) {
                $tabla->text('observacion_transportador')->nullable()->after('fecha_firma_transportador');
            }

            if (! Schema::hasColumn('remisiones', 'observacion_recibe_obra')) {
                $tabla->text('observacion_recibe_obra')->nullable()->after('fecha_firma_recibe_obra');
            }
        });
    }

    public function down(): void
    {
        Schema::table('remisiones', function (Blueprint $tabla) {
            foreach (['observacion_recibe_obra', 'observacion_transportador'] as $columna) {
                if (Schema::hasColumn('remisiones', $columna)) {
                    $tabla->dropColumn($columna);
                }
            }
        });
    }
};
