<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Firmas de despacho y de recibido en obra, con su fecha para auditoría.
 *
 * Se guardan en la propia tabla y no como archivo porque así se pidió. Van en
 * longText: una firma en base64 ronda las decenas de kilobytes y no cabe en un
 * text (64 KB). Nullable porque toda remisión existente nace sin firmar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('remisiones', function (Blueprint $table) {
            if (! Schema::hasColumn('remisiones', 'firma_transportador')) {
                $table->longText('firma_transportador')->nullable()->after('observaciones');
            }

            if (! Schema::hasColumn('remisiones', 'fecha_firma_transportador')) {
                $table->dateTime('fecha_firma_transportador')->nullable()->after('firma_transportador');
            }

            if (! Schema::hasColumn('remisiones', 'firma_recibe_obra')) {
                $table->longText('firma_recibe_obra')->nullable()->after('fecha_firma_transportador');
            }

            if (! Schema::hasColumn('remisiones', 'fecha_firma_recibe_obra')) {
                $table->dateTime('fecha_firma_recibe_obra')->nullable()->after('firma_recibe_obra');
            }
        });
    }

    public function down(): void
    {
        Schema::table('remisiones', function (Blueprint $table) {
            foreach ([
                'fecha_firma_recibe_obra',
                'firma_recibe_obra',
                'fecha_firma_transportador',
                'firma_transportador',
            ] as $columna) {
                if (Schema::hasColumn('remisiones', $columna)) {
                    $table->dropColumn($columna);
                }
            }
        });
    }
};
