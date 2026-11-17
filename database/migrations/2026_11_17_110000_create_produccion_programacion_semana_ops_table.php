<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Programación de cada OP en una semana: una fila por OP y área programada.
 *
 * Una OP puede ir a varias áreas la misma semana (por ejemplo Corte y Ensamble:
 * dos filas). La línea solo se llena en la fila de Ensamble. Quitar un área
 * borra su fila; el rastro queda en produccion_programacion_semana_historial.
 *
 * m2 y actividad son la foto de la OP cuando se programó el área: el
 * cumplimiento se mide contra lo programado aunque la OP cambie después, y las
 * semanas cerradas muestran lo que se programó aunque la OP ya esté despachada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('produccion_programacion_semana_ops')) {
            Schema::create('produccion_programacion_semana_ops', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_semana');
                // ordenes_produccion_radicados.id
                $table->integer('id_orden_produccion');
                $table->unsignedBigInteger('id_produccion_area');
                // Solo en Ensamble
                $table->integer('id_produccion_linea')->nullable();
                // Foto al programar: area * cantidad_estructuras y ordenes_produccion_radicados.actividad
                $table->decimal('m2', 12, 2)->default(0);
                $table->tinyInteger('actividad')->nullable();
                $table->unsignedBigInteger('id_usuario_crea')->nullable();
                $table->unsignedBigInteger('id_usuario_modifica')->nullable();
                $table->timestamps();

                $table->unique(['id_semana', 'id_orden_produccion', 'id_produccion_area'], 'uq_prod_prog_sem_ops');
                $table->index('id_orden_produccion', 'idx_prod_prog_sem_ops_op');
                $table->index('id_produccion_linea', 'idx_prod_prog_sem_ops_linea');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('produccion_programacion_semana_ops');
    }
};
