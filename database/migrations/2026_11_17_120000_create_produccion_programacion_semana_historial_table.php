<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Historial de la programación semanal de producción.
 *
 * Una fila por cambio: un área que se agrega o se quita a una OP, un cambio de
 * línea de Ensamble, o la apertura y el cierre de una semana (sin OP ni área).
 * orden_produccion guarda el número de la OP en ese momento para que el
 * historial se lea sin cruzar tablas. Todas las filas de un mismo guardado
 * comparten id_lote, igual que produccion_capacidades_historial.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('produccion_programacion_semana_historial')) {
            Schema::create('produccion_programacion_semana_historial', function (Blueprint $table) {
                $table->id();
                $table->uuid('id_lote');
                $table->unsignedBigInteger('id_semana');
                // AGREGAR | QUITAR | CAMBIAR_LINEA | ABRIR_SEMANA | CERRAR_SEMANA
                $table->string('accion', 15);
                // Nulos al abrir o cerrar la semana
                $table->integer('id_orden_produccion')->nullable();
                $table->string('orden_produccion', 50)->nullable();
                $table->unsignedBigInteger('id_produccion_area')->nullable();
                // Línea de Ensamble antes y después (al agregar solo la nueva, al quitar solo la anterior)
                $table->integer('id_linea_anterior')->nullable();
                $table->integer('id_linea_nueva')->nullable();
                $table->unsignedBigInteger('id_usuario_crea')->nullable();
                $table->timestamp('created_at')->nullable();

                $table->index('id_lote', 'idx_prod_prog_hist_lote');
                $table->index(['id_semana', 'id_orden_produccion'], 'idx_prod_prog_hist_op');
                $table->index('created_at', 'idx_prod_prog_hist_fecha');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('produccion_programacion_semana_historial');
    }
};
