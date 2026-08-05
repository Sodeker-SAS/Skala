<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Historial de movimientos de una orden entre procesos.
 *
 * Cuando una orden retrocede a un proceso anterior no se borra nada: los
 * registros del ciclo anterior quedan donde están. Lo que hace falta es dejar
 * constancia del movimiento en sí, para poder responder después qué se movió,
 * cuándo, quién lo hizo y por qué.
 *
 * Es la versión generalizada de ordenes_produccion_devoluciones, que solo cubre
 * las devoluciones que nacen en control de calidad.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ordenes_produccion_movimientos')) {
            return;
        }

        Schema::create('ordenes_produccion_movimientos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_orden_produccion');
            $table->unsignedInteger('id_radicado')->nullable();

            // RETROCESO | AVANCE | REAPERTURA | ANULACION
            $table->string('tipo_movimiento', 20);

            // Nombres de proceso (corte, troquelado, ensamble, silicona, calidad,
            // despacho), no códigos de actividad: sobreviven a cambios de códigos.
            $table->string('proceso_origen', 20)->nullable();
            $table->string('proceso_destino', 20)->nullable();

            // Códigos de actividad, para poder auditar contra la orden
            $table->char('actividad_anterior', 2)->nullable();
            $table->char('actividad_nueva', 2)->nullable();

            // Estado de la orden en el proceso destino, antes y después
            $table->char('estado_orden_anterior', 1)->nullable();
            $table->char('estado_orden_nuevo', 1)->nullable();

            // Estado del tablero del radicado en el proceso destino, antes y después
            $table->char('estado_radicado_anterior', 1)->nullable();
            $table->char('estado_radicado_nuevo', 1)->nullable();

            $table->unsignedSmallInteger('ciclo_anterior')->nullable();
            $table->unsignedSmallInteger('ciclo_nuevo')->nullable();

            // JSON con los procesos afectados y el estado en que quedó cada tablero
            $table->text('procesos_reabiertos')->nullable();

            // Motivo que escribe el usuario y desde dónde se hizo el movimiento
            $table->text('motivo')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('origen_movimiento', 40)->nullable();

            $table->unsignedSmallInteger('id_usuario_crea')->nullable();
            $table->timestamps();

            $table->index('id_orden_produccion', 'idx_opm_orden_produccion');
            $table->index('id_radicado', 'idx_opm_radicado');
            $table->index('tipo_movimiento', 'idx_opm_tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_produccion_movimientos');
    }
};
