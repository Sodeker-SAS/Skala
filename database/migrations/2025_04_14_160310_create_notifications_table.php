<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migración desactivada: no se ejecuta.
        // Schema::create('notifications', function (Blueprint $table) {
        //     $table->uuid('id')->primary();
        //     $table->string('type');
        //     $table->morphs('notifiable');
        //     $table->text('data');
        //     $table->timestamp('read_at')->nullable();
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Migración desactivada: no se ejecuta.
        // Schema::dropIfExists('notifications');
    }
};
