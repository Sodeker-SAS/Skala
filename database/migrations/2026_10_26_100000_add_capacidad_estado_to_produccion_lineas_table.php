<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Capacidad instalada y estado de las líneas de ensamble.
 *
 * La capacidad es el tope en m² por semana que usa la programación de
 * producción; la de Ensamble es la suma de sus líneas activas. Una línea que ya
 * aparece en órdenes, sistemas, familias o usuarios no se borra: se inactiva
 * (estado 0) para no dejar esas referencias apuntando a una línea inexistente.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produccion_lineas', function (Blueprint $tabla) {
            $tabla->decimal('capacidad', 10, 2)->default(0)->after('descripcion');
            // 1 = activo | 0 = inactivo
            $tabla->tinyInteger('estado')->default(1)->after('capacidad');
        });
    }

    public function down(): void
    {
        Schema::table('produccion_lineas', function (Blueprint $tabla) {
            $tabla->dropColumn(['capacidad', 'estado']);
        });
    }
};
