<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Estado de cada pieza de una orden de producción en obra.
 *
 * Solo la usa Instalación: lo que pasa con la pieza después de despachada
 * (si se recibió en obra y cuánto lleva instalado). Va por pieza y no por
 * etiqueta ni por remisión porque así se instala: una pieza tiene varias
 * etiquetas y puede viajar en varias remisiones, pero se recibe e instala una
 * sola vez. La planta no la toca.
 *
 * La fila no se crea de antemano: nace la primera vez que Instalación reporta
 * algo de la pieza. Que no exista equivale a «no recibida, 0 % instalada».
 *
 * `historial` es JSON con una entrada por cada cambio (quién, cuándo, qué
 * campos y sus valores anterior y nuevo). Es solo interno: la API no lo publica.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes_produccion_piezas', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('id_orden_produccion');
            $tabla->integer('pieza');

            // Nulo o 0: no recibida. 1: recibida.
            $tabla->tinyInteger('estado_recibe_obra')->nullable();
            $tabla->dateTime('fecha_recibe_obra')->nullable();
            $tabla->integer('id_usuario_recibe_obra')->nullable();

            // decimal(5,2): de 0.00 a 100.00, igual que tenía la etiqueta.
            $tabla->decimal('porcentaje_instalacion', 5, 2)->nullable();
            // 0 pendiente, 1 en proceso, 2 instalada. Lo envía la app.
            $tabla->tinyInteger('estado_instalacion')->nullable();
            $tabla->dateTime('fecha_instalacion')->nullable();
            $tabla->integer('id_usuario_instalacion')->nullable();

            $tabla->json('historial')->nullable();

            $tabla->integer('id_usuario_crea')->nullable();
            $tabla->integer('id_usuario_modifica')->nullable();
            $tabla->timestamps();

            // Una sola fila por pieza: es la que se busca al reportar.
            $tabla->unique(['id_orden_produccion', 'pieza']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_produccion_piezas');
    }
};
