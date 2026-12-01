<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Corte del cumplimiento de la programación semanal.
 *
 * Al terminar la semana (el domingo) se guarda la actividad en la que quedó cada
 * OP programada: el cumplimiento de una semana terminada se mide contra esa foto
 * y no contra lo que la OP avance después. fecha_corte marca cuándo se tomó.
 *
 * El corte no es el cierre de la programación: la semana se cierra (solo lectura)
 * cuando se abre la siguiente, lo que puede pasar a mitad de semana, pero sigue
 * corriendo hasta el domingo. Lo hace el comando programacion:corte-semanal.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('produccion_programacion_semana_ops', 'actividad_cierre')) {
            Schema::table('produccion_programacion_semana_ops', function (Blueprint $table) {
                // ordenes_produccion_radicados.actividad al terminar la semana
                $table->tinyInteger('actividad_cierre')->nullable()->after('actividad');
            });
        }
        if (!Schema::hasColumn('produccion_programacion_semanas', 'fecha_corte')) {
            Schema::table('produccion_programacion_semanas', function (Blueprint $table) {
                $table->dateTime('fecha_corte')->nullable()->after('id_usuario_cierra');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('produccion_programacion_semana_ops', 'actividad_cierre')) {
            Schema::table('produccion_programacion_semana_ops', function (Blueprint $table) {
                $table->dropColumn('actividad_cierre');
            });
        }
        if (Schema::hasColumn('produccion_programacion_semanas', 'fecha_corte')) {
            Schema::table('produccion_programacion_semanas', function (Blueprint $table) {
                $table->dropColumn('fecha_corte');
            });
        }
    }
};
