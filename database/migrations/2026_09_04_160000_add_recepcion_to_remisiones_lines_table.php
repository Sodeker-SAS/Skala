<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cantidad realmente recibida de cada etiqueta de una remisión.
 *
 * Va en remisiones_lines y no en ordenes_produccion_detalles porque la recepción
 * es de ESTA remisión: si una etiqueta llegara en dos remisiones distintas, cada
 * una tiene su propio conteo. La cantidad esperada sigue saliendo de
 * ordenes_produccion_detalles.cantidad, que no se toca.
 *
 * Se guarda quién y cuándo, para poder auditar un faltante.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('remisiones_lines', function (Blueprint $tabla) {
            // Nula mientras nadie la haya contado: distinto de haber recibido 0,
            // que es una etiqueta que no llegó.
            $tabla->integer('cantidad_recibida')->nullable()->after('estado');
            $tabla->dateTime('fecha_recepcion')->nullable()->after('cantidad_recibida');
            $tabla->integer('id_usuario_recibe')->nullable()->after('fecha_recepcion');
        });
    }

    public function down(): void
    {
        Schema::table('remisiones_lines', function (Blueprint $tabla) {
            $tabla->dropColumn(['cantidad_recibida', 'fecha_recepcion', 'id_usuario_recibe']);
        });
    }
};
