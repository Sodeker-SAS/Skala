<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Áreas de producción con su capacidad instalada.
 *
 * La capacidad es el tope en m² por semana que usa la programación de
 * producción y porcentaje_alerta la carga desde la que se avisa que el área está
 * cerca del tope. Ensamble no guarda capacidad: es la suma de las líneas activas
 * de produccion_lineas. Las capacidades arrancan en 0 para que planta las
 * configure desde el módulo Capacidad instalada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('produccion_areas')) {
            Schema::create('produccion_areas', function (Blueprint $table) {
                $table->id();
                $table->string('codigo', 30)->unique();
                $table->string('nombre', 100);
                $table->string('descripcion', 255)->nullable();
                // Clase de Remix Icon que se muestra en el módulo
                $table->string('icono', 60)->nullable();
                $table->decimal('capacidad', 10, 2)->default(0);
                $table->unsignedTinyInteger('porcentaje_alerta')->default(90);
                $table->unsignedTinyInteger('orden')->default(0);
                // 1 = activo | 0 = inactivo
                $table->tinyInteger('estado')->default(1);
                $table->unsignedInteger('id_usuario_crea')->nullable();
                $table->unsignedInteger('id_usuario_modifica')->nullable();
                $table->timestamps();
            });
        }

        $fecha = date('Y-m-d H:i:s');
        $areas = [
            ['PINTURA', 'Pintura', 'Color y acabados de los perfiles.', 'ri-paint-brush-line'],
            ['CORTE', 'Corte', 'Corte de perfiles a medida.', 'ri-scissors-cut-line'],
            ['TROQUELADO', 'Troquelado', 'Perforación y mecanizado de perfiles.', 'ri-hammer-line'],
            ['ENSAMBLE', 'Ensamble', 'Unión de componentes de la ventana.', 'ri-tools-line'],
            ['CALIDAD', 'Calidad', 'Verificación de acabados y medidas.', 'ri-shield-check-line'],
            ['DESPACHO', 'Despacho', 'Entrega de ventanas terminadas.', 'ri-truck-line'],
        ];

        foreach ($areas as $orden => [$codigo, $nombre, $descripcion, $icono]) {
            if (DB::table('produccion_areas')->where('codigo', $codigo)->exists()) {
                continue;
            }
            DB::table('produccion_areas')->insert([
                'codigo' => $codigo,
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'icono' => $icono,
                'capacidad' => 0,
                'porcentaje_alerta' => 90,
                'orden' => $orden + 1,
                'estado' => 1,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('produccion_areas');
    }
};
