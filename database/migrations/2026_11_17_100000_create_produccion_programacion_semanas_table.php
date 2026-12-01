<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Semanas de la programación semanal de producción.
 *
 * Una fila por semana ISO (lunes a domingo, fecha de Bogotá) con clave AAAA-SS.
 * Solo se edita la última semana abierta: al abrir la siguiente (solo la +1),
 * la que estaba abierta pasa a cerrada y queda de solo lectura. La primera vez
 * que alguien entra o guarda sin ninguna semana abierta, la semana actual se
 * crea abierta sola.
 *
 * fecha_cierre marca el momento desde el que la programación de la semana ya no
 * cambia: es la línea base contra la que se mide el cumplimiento.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('produccion_programacion_semanas')) {
            Schema::create('produccion_programacion_semanas', function (Blueprint $table) {
                $table->id();
                // AAAA-SS de la semana ISO, por ejemplo 2026-47
                $table->string('clave', 7)->unique();
                // Lunes y domingo de la semana
                $table->date('fecha_inicio');
                $table->date('fecha_fin');
                // 1 = abierta | 2 = cerrada
                $table->tinyInteger('estado')->default(1);
                $table->dateTime('fecha_apertura')->nullable();
                $table->unsignedBigInteger('id_usuario_abre')->nullable();
                $table->dateTime('fecha_cierre')->nullable();
                $table->unsignedBigInteger('id_usuario_cierra')->nullable();
                $table->unsignedBigInteger('id_usuario_crea')->nullable();
                $table->unsignedBigInteger('id_usuario_modifica')->nullable();
                $table->timestamps();

                $table->index('estado', 'idx_prod_prog_sem_estado');
                $table->index('fecha_inicio', 'idx_prod_prog_sem_inicio');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('produccion_programacion_semanas');
    }
};
