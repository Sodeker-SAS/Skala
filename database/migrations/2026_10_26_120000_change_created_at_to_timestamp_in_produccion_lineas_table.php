<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * created_at de produccion_lineas pasa de int a timestamp.
 *
 * La columna era int y los controllers le escribían una fecha, así que solo se
 * guardaba el año (2024). Ese dato no alcanza para reconstruir la fecha: las
 * filas existentes toman updated_at, que es la fecha más cercana que se tiene.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('produccion_lineas', 'created_at_tmp')) {
            DB::statement('ALTER TABLE produccion_lineas ADD created_at_tmp TIMESTAMP NULL DEFAULT NULL AFTER id_usuario_crea');
        }
        DB::statement('UPDATE produccion_lineas SET created_at_tmp = updated_at');
        DB::statement('ALTER TABLE produccion_lineas DROP COLUMN created_at');
        DB::statement('ALTER TABLE produccion_lineas CHANGE created_at_tmp created_at TIMESTAMP NULL DEFAULT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE produccion_lineas ADD created_at_tmp INT NULL DEFAULT NULL AFTER id_usuario_crea');
        DB::statement('UPDATE produccion_lineas SET created_at_tmp = YEAR(created_at)');
        DB::statement('ALTER TABLE produccion_lineas DROP COLUMN created_at');
        DB::statement('ALTER TABLE produccion_lineas CHANGE created_at_tmp created_at INT NULL DEFAULT NULL');
    }
};
