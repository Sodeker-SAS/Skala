<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Adjuntos de las novedades de órdenes de producción, y el proceso 8.
 *
 * Las novedades que registra instalación (proceso 8) llegan por la API con
 * imágenes en base64; se guardan como archivos en storage y aquí queda su url,
 * igual que chats_seguimientos_adjuntos. Los adjuntos cuelgan de la novedad.
 *
 * El comentario de proceso y proceso_cierre se actualiza porque se quedó en
 * 1–6: Vidrio (7) ya se usaba sin estar documentado y ahora se suma
 * Instalación (8).
 */
return new class extends Migration
{
    private const COMENTARIO_PROCESO = '1:Corte - 2:Troquelado - 3:Ensamble - 4:Silicona - 5:Calidad - 6:Remisiones - 7:Vidrio - 8:Instalacion';

    private const COMENTARIO_ANTERIOR = '1:Corte - 2:Troquelado - 3:Ensamble - 4:Silicona - 5:Calidad - 6:Remisiones';

    public function up(): void
    {
        if (! Schema::hasTable('ordenes_produccion_radicados_novedades_adjuntos')) {
            Schema::create('ordenes_produccion_radicados_novedades_adjuntos', function (Blueprint $tabla) {
                $tabla->id();
                $tabla->unsignedInteger('id_novedad');
                $tabla->text('nombre')->nullable();
                $tabla->text('url')->nullable();
                $tabla->string('extension', 50)->nullable();
                $tabla->decimal('tamanomb', 8, 2)->nullable();
                $tabla->unsignedInteger('id_usuario_crea')->nullable();
                $tabla->timestamps();

                $tabla->index('id_novedad', 'idx_op_novedades_adj_novedad');
            });
        }

        $this->comentarProcesos(self::COMENTARIO_PROCESO);
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_produccion_radicados_novedades_adjuntos');

        $this->comentarProcesos(self::COMENTARIO_ANTERIOR);
    }

    /** Solo MySQL guarda comentarios de columna; se repite la definición actual. */
    private function comentarProcesos(string $comentario): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (['proceso', 'proceso_cierre'] as $columna) {
            DB::statement(sprintf(
                "ALTER TABLE ordenes_produccion_radicados_novedades MODIFY `%s` CHAR(1) COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL COMMENT '%s'",
                $columna,
                $comentario
            ));
        }
    }
};
