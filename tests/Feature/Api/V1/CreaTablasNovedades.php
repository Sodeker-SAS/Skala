<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tablas de novedades de órdenes de producción y sus adjuntos para las pruebas
 * de los endpoints de novedades de instalación, más un armado rápido de una
 * orden con etiquetas despachadas.
 */
trait CreaTablasNovedades
{
    protected function crearTablasNovedades(): void
    {
        Schema::create('ordenes_produccion_radicados_novedades', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->timestamp('fecha')->nullable();
            $tabla->integer('id_orden_produccion')->nullable();
            $tabla->char('proceso', 1)->nullable();
            $tabla->text('descripcion')->nullable();
            $tabla->text('piezas')->nullable();
            $tabla->char('estado', 1)->nullable();
            $tabla->timestamp('fecha_cierre')->nullable();
            $tabla->char('proceso_cierre', 1)->nullable();
            $tabla->text('observacion_cierre')->nullable();
            $tabla->smallInteger('id_usuario_crea')->nullable();
            $tabla->smallInteger('id_usuario_modifica')->nullable();
            $tabla->timestamps();
        });

        Schema::create('ordenes_produccion_radicados_novedades_adjuntos', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->unsignedInteger('id_novedad');
            $tabla->text('nombre')->nullable();
            $tabla->text('url')->nullable();
            $tabla->string('extension', 50)->nullable();
            $tabla->decimal('tamanomb', 8, 2)->nullable();
            $tabla->unsignedInteger('id_usuario_crea')->nullable();
            $tabla->timestamps();
        });
    }

    /**
     * Orden con una etiqueta por pieza. Las piezas de $despachadas quedan en
     * una remisión con el estado indicado; las demás, sin remisión.
     *
     * @param  int[]  $piezas
     * @param  int[]  $despachadas
     */
    protected function crearOrdenConPiezas(string $orden, array $piezas, array $despachadas = [], int $estadoRemision = 2): int
    {
        $idRemision = $despachadas === [] ? null : DB::table('remisiones')->insertGetId([
            'codigo' => 'REM-'.$orden, 'estado' => $estadoRemision,
        ]);

        foreach ($piezas as $pieza) {
            $this->crearEtiqueta([
                'orden_produccion' => $orden,
                'pieza' => $pieza,
                'codigo_producto' => $orden.'-P'.$pieza,
            ], in_array($pieza, $despachadas, true) ? $idRemision : null);
        }

        return (int) DB::table('ordenes_produccion_radicados')->where('orden_produccion', $orden)->value('id');
    }

    protected function crearNovedad(int $idOrden, array $atributos = []): int
    {
        return DB::table('ordenes_produccion_radicados_novedades')->insertGetId(array_merge([
            'fecha' => '2026-09-20 10:00:00',
            'id_orden_produccion' => $idOrden,
            'proceso' => '8',
            'descripcion' => 'Novedad',
            'piezas' => '[]',
            'estado' => '1',
        ], $atributos));
    }
}
