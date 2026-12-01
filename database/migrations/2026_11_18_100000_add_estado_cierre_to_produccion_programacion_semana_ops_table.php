<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Estado del proceso en que quedó la OP al corte de la semana (junto a actividad_cierre).
 *
 * Es el estado_* de la OP para su actividad de cierre: 0 o null sin empezar, 1 en proceso,
 * 2 finalizado y 3 devolución (el valor que usan los procesos). Pintura no tiene estado y
 * queda en null. No se puede reconstruir después: no hay historial de estados por OP.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('produccion_programacion_semana_ops', 'estado_cierre')) {
            Schema::table('produccion_programacion_semana_ops', function (Blueprint $table) {
                $table->tinyInteger('estado_cierre')->nullable()->after('actividad_cierre');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('produccion_programacion_semana_ops', 'estado_cierre')) {
            Schema::table('produccion_programacion_semana_ops', function (Blueprint $table) {
                $table->dropColumn('estado_cierre');
            });
        }
    }
};
