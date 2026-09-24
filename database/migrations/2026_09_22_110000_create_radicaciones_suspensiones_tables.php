<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Suspensiones de un radicado y sus adjuntos.
 *
 * Un radicado puede suspenderse varias veces a lo largo de su vida, pero solo
 * puede tener una suspensión activa a la vez. Mientras está suspendido el
 * radicado queda en estado 10 (Suspendido); por eso se guarda estado_anterior,
 * que es a donde vuelve el radicado si la suspensión se resuelve habilitándolo.
 *
 * Los adjuntos cuelgan de la suspensión —no del radicado— porque se cargan al
 * finalizarla, como soporte de la decisión tomada. Replican las columnas de
 * ingenierias_adjuntos para reutilizar el mismo almacenamiento (storage
 * documentos + url pública).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('radicaciones_suspensiones')) {
            Schema::create('radicaciones_suspensiones', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('id_radicacion');
                $table->timestamp('fecha_inicio')->nullable();
                $table->timestamp('fecha_fin')->nullable();
                $table->text('motivo_suspension')->nullable();
                // Usuario responsable de gestionar la suspensión (asistentecomercial o jefe_desarrollo)
                $table->unsignedInteger('id_responsable')->nullable();
                // 1 = activa | 2 = finalizada habilitando | 3 = finalizada anulando el radicado
                $table->char('estado', 1)->default('1');
                // Estado que tenía el radicado antes de suspenderlo, para poder devolverlo ahí
                $table->unsignedTinyInteger('estado_anterior')->nullable();
                $table->text('decision_tomada')->nullable();
                $table->unsignedInteger('id_usuario_crea')->nullable();
                $table->unsignedInteger('id_usuario_modifica')->nullable();
                $table->timestamps();

                $table->index('id_radicacion', 'idx_rad_susp_radicacion');
                $table->index('estado', 'idx_rad_susp_estado');
            });
        }

        if (!Schema::hasTable('radicaciones_suspensiones_adjuntos')) {
            Schema::create('radicaciones_suspensiones_adjuntos', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_suspension');
                $table->text('nombre')->nullable();
                $table->text('url')->nullable();
                $table->string('extension', 50)->nullable();
                $table->integer('tamanomb')->nullable();
                $table->unsignedInteger('id_usuario_crea')->nullable();
                $table->date('fecha_crea')->nullable();

                $table->index('id_suspension', 'idx_rad_susp_adj_suspension');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('radicaciones_suspensiones_adjuntos');
        Schema::dropIfExists('radicaciones_suspensiones');
    }
};
