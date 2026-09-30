<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Procesos de instalación ya registrados en la pieza.
 *
 * Un arreglo JSON con los procesos que envía la app (["anclaje", "aluminio"]),
 * en un solo campo para que un proceso nuevo no pida una columna nueva. Se
 * reemplaza completo en cada envío: así un proceso marcado por error se quita
 * reenviando la lista sin él. Lo que había antes queda en `historial`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes_produccion_piezas', function (Blueprint $tabla) {
            $tabla->json('proceso_instalacion')->nullable()->after('id_usuario_instalacion');
        });
    }

    public function down(): void
    {
        Schema::table('ordenes_produccion_piezas', function (Blueprint $tabla) {
            $tabla->dropColumn('proceso_instalacion');
        });
    }
};
