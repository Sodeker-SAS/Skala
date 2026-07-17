<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Migración desactivada: no se ejecuta.
        // Schema::create('empresas', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('descripcion');
        //     $table->unsignedTinyInteger('estado')->default(1);
        //     $table->unsignedBigInteger('id_usuario_crea')->nullable();
        //     $table->unsignedBigInteger('id_usuario_modifica')->nullable();
        //     $table->timestamps();
        // });
    }

    public function down(): void
    {
        // Migración desactivada: no se ejecuta.
        // Schema::dropIfExists('empresas');
    }
};
