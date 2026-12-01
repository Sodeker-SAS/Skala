<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Historial de cambios del módulo Capacidad instalada.
 *
 * Una fila por cada cambio de un área o una línea de ensamble: creación,
 * eliminación, activación/inactivación o el cambio de un campo con su valor
 * anterior y nuevo. "nombre" guarda cómo se llamaba el área o la línea en ese
 * momento, para que el historial se pueda leer aunque la línea se elimine o
 * cambie de nombre. Todas las filas de un mismo guardado comparten id_lote.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('produccion_capacidades_historial')) {
            Schema::create('produccion_capacidades_historial', function (Blueprint $table) {
                $table->id();
                $table->uuid('id_lote');
                // AREA | LINEA
                $table->string('tipo', 10);
                $table->unsignedInteger('id_registro');
                $table->string('nombre', 100);
                // CREAR | MODIFICAR | ACTIVAR | INACTIVAR | ELIMINAR
                $table->string('accion', 15);
                // nombre | capacidad | porcentaje_alerta; null en las demás acciones
                $table->string('campo', 30)->nullable();
                $table->string('valor_anterior', 100)->nullable();
                $table->string('valor_nuevo', 100)->nullable();
                $table->unsignedInteger('id_usuario_crea')->nullable();
                $table->timestamp('created_at')->nullable();

                $table->index('id_lote', 'idx_prod_cap_hist_lote');
                $table->index(['tipo', 'id_registro'], 'idx_prod_cap_hist_registro');
                $table->index('created_at', 'idx_prod_cap_hist_fecha');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('produccion_capacidades_historial');
    }
};
