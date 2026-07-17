<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Historial de devoluciones de órdenes de producción desde control de calidad.
 *
 * El proceso al que se devuelve una orden hoy solo vive de forma transitoria en
 * ordenes_produccion_radicados.estado_{corte,troquelado,ensamble,silicona} = 3.
 * Cuando el proceso reenvía/gestiona la devolución ese estado vuelve a 2 y se
 * pierde el rastro de a qué proceso estuvo devuelta y quién la gestionó.
 *
 * Esta tabla conserva ese rastro como soporte informativo:
 *  - quién devolvió, a qué proceso y qué piezas.
 *  - quién y cuándo la gestionó (reenvío desde el proceso).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ordenes_produccion_devoluciones')) {
            return;
        }

        Schema::create('ordenes_produccion_devoluciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_orden_produccion');
            $table->unsignedInteger('id_radicado')->nullable();
            // Proceso al que se devolvió: corte | troquelado | ensamble | silicona
            $table->string('proceso', 20);
            // Piezas devueltas (JSON con los consecutivos), igual que en el historial de calidad.
            $table->text('piezas_devolucion')->nullable();
            // Referencia al registro del historial de calidad que originó la devolución (opcional).
            $table->unsignedInteger('id_orden_calidad_historial')->nullable();
            // 1 = pendiente (aún devuelta) | 2 = gestionada (el proceso la reenvió)
            $table->char('estado', 1)->default('1');
            // Trazabilidad de la devolución
            $table->unsignedSmallInteger('id_usuario_devuelve')->nullable();
            $table->timestamp('fecha_devuelve')->nullable();
            // Trazabilidad de la gestión (reenvío desde el proceso)
            $table->unsignedSmallInteger('id_usuario_gestiona')->nullable();
            $table->timestamp('fecha_gestiona')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index('id_orden_produccion', 'idx_opd_orden_produccion');
            $table->index('id_radicado', 'idx_opd_radicado');
            $table->index('estado', 'idx_opd_estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_produccion_devoluciones');
    }
};
