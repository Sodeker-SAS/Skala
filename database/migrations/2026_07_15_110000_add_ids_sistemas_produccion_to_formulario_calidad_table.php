<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('formulario_calidad', function (Blueprint $table) {
            if (!Schema::hasColumn('formulario_calidad', 'ids_sistemas_produccion')) {
                $table->json('ids_sistemas_produccion')->nullable()->after('descripcion');
            }
        });
    }

    public function down(): void
    {
        Schema::table('formulario_calidad', function (Blueprint $table) {
            if (Schema::hasColumn('formulario_calidad', 'ids_sistemas_produccion')) {
                $table->dropColumn('ids_sistemas_produccion');
            }
        });
    }
};
