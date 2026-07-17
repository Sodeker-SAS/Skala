<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Migración desactivada: no se ejecuta.
        // Schema::table('personales', function (Blueprint $table) {
        //     if (Schema::hasColumn('personales', 'empresa')) {
        //         $table->dropColumn('empresa');
        //     }
        //     if (!Schema::hasColumn('personales', 'id_empresa')) {
        //         $table->unsignedBigInteger('id_empresa')->nullable()->after('id_cargo');
        //     }
        // });
    }

    public function down(): void
    {
        // Migración desactivada: no se ejecuta.
        // Schema::table('personales', function (Blueprint $table) {
        //     if (Schema::hasColumn('personales', 'id_empresa')) {
        //         $table->dropColumn('id_empresa');
        //     }
        // });
    }
};
