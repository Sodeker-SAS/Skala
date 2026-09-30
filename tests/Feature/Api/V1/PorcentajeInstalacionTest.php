<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

class PorcentajeInstalacionTest extends ApiV1TestCase
{
    private function ruta(string $orden = 'OP-001', int|string $pieza = 1): string
    {
        return '/api/v1/orden-produccion/'.$orden.'/pieza/'.$pieza.'/porcentaje-instalacion';
    }

    /** Etiqueta despachada en una remisión, que es cuando ya puede reportarse. */
    private function etiquetaRemitida(array $atributos = [], int $estadoRemision = 2, string $remision = '001'): void
    {
        $idRemision = DB::table('remisiones')->where('codigo', $remision)->value('id')
            ?: $this->crearRemision(['consecutivo' => $remision, 'estado' => $estadoRemision]);

        $this->agregarLineaRemision($idRemision, $atributos);
    }

    private function pieza(int $pieza = 1): ?object
    {
        return DB::table('ordenes_produccion_piezas')->where('pieza', $pieza)->first();
    }

    private function cuerpo(float|int|string|null $porcentaje = 50, int|string|null $estado = 1): array
    {
        return ['porcentaje_instalacion' => $porcentaje, 'estado_instalacion' => $estado];
    }

    public function test_exige_autenticacion(): void
    {
        $this->postJson($this->ruta(), $this->cuerpo())->assertStatus(401);
    }

    public function test_guarda_el_porcentaje_y_el_estado_en_la_pieza(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1', 'pieza' => 3]);

        $usuario = $this->crearUsuario(['name' => 'Instalador']);
        Sanctum::actingAs($usuario);

        $respuesta = $this->postJson($this->ruta('OP-001', 3), $this->cuerpo(45.5, 1))
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonPath('data.orden_produccion', 'OP-001')
            ->assertJsonPath('data.pieza', 3)
            ->assertJsonPath('data.porcentaje_instalacion', 45.5)
            ->assertJsonPath('data.estado_instalacion', 1);

        // Ni el historial ni el código de etiqueta: la entrada ya no es una etiqueta.
        $this->assertSame(
            ['orden_produccion', 'pieza', 'porcentaje_instalacion', 'estado_instalacion', 'fecha_instalacion', 'proceso_instalacion'],
            array_keys($respuesta->json('data'))
        );

        $pieza = $this->pieza(3);

        // Se compara como numero: MySQL devuelve «45.50» y SQLite «45.5».
        $this->assertSame(45.5, (float) $pieza->porcentaje_instalacion);
        $this->assertSame(1, (int) $pieza->estado_instalacion);
        $this->assertNotNull($pieza->fecha_instalacion);
        $this->assertSame($usuario->id, (int) $pieza->id_usuario_instalacion);
        $this->assertSame($usuario->id, (int) $pieza->id_usuario_crea);
        // No toca lo de recibido en obra.
        $this->assertNull($pieza->estado_recibe_obra);
        $this->assertNull($pieza->fecha_recibe_obra);
    }

    public function test_guarda_los_procesos_de_la_pieza(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta(), $this->cuerpo(40, 1) + ['proceso_instalacion' => ['anclaje', 'aluminio']])
            ->assertOk()
            ->assertJsonPath('data.proceso_instalacion', ['anclaje', 'aluminio']);

        $this->assertSame(['anclaje', 'aluminio'], json_decode($this->pieza()->proceso_instalacion, true));
    }

    public function test_los_procesos_se_reemplazan_completos(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta(), $this->cuerpo(40, 1) + ['proceso_instalacion' => ['anclaje', 'aluminio']])->assertOk();

        // aluminio se marcó por error: se reenvía la lista sin él.
        $this->postJson($this->ruta(), $this->cuerpo(40, 1) + ['proceso_instalacion' => ['anclaje']])
            ->assertOk()
            ->assertJsonPath('data.proceso_instalacion', ['anclaje']);

        // Una lista vacía los quita todos.
        $this->postJson($this->ruta(), $this->cuerpo(40, 1) + ['proceso_instalacion' => []])
            ->assertOk()
            ->assertJsonPath('data.proceso_instalacion', []);

        $this->assertSame([], json_decode($this->pieza()->proceso_instalacion, true));
    }

    public function test_sin_el_campo_procesos_no_se_tocan(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta(), $this->cuerpo(40, 1) + ['proceso_instalacion' => ['anclaje']])->assertOk();
        $this->postJson($this->ruta(), $this->cuerpo(70, 1))
            ->assertOk()
            ->assertJsonPath('data.proceso_instalacion', ['anclaje']);
    }

    public function test_los_cambios_de_procesos_quedan_en_el_historial(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario(['name' => 'Instalador']));

        $this->postJson($this->ruta(), $this->cuerpo(40, 1) + ['proceso_instalacion' => ['anclaje', 'aluminio']])->assertOk();
        // Solo cambian los procesos: también es un cambio.
        $this->postJson($this->ruta(), $this->cuerpo(40, 1) + ['proceso_instalacion' => ['anclaje']])->assertOk();
        $this->postJson($this->ruta(), $this->cuerpo(40, 1) + ['proceso_instalacion' => ['aluminio', 'anclaje']])->assertOk();
        // La misma lista en otro orden no es un cambio: no deja entrada.
        $this->postJson($this->ruta(), $this->cuerpo(40, 1) + ['proceso_instalacion' => ['anclaje', 'aluminio']])
            ->assertOk()
            ->assertJsonPath('data.proceso_instalacion', ['aluminio', 'anclaje']);

        $historial = json_decode($this->pieza()->historial, true);

        $this->assertCount(3, $historial);
        $this->assertSame(['anterior' => [], 'nuevo' => ['anclaje', 'aluminio']], $historial[0]['cambios']['proceso_instalacion']);
        $this->assertSame(['proceso_instalacion' => ['anterior' => ['anclaje', 'aluminio'], 'nuevo' => ['anclaje']]], $historial[1]['cambios']);
        $this->assertSame(['proceso_instalacion' => ['anterior' => ['anclaje'], 'nuevo' => ['aluminio', 'anclaje']]], $historial[2]['cambios']);
        $this->assertSame('Instalador', $historial[1]['usuario']);
    }

    public function test_rechaza_procesos_invalidos(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $casos = [
            'no es lista' => ['anclaje', 'proceso_instalacion'],
            'nulo' => [null, 'proceso_instalacion'],
            'vacío' => [['anclaje', '  '], 'proceso_instalacion.1'],
            'repetido' => [['anclaje', 'anclaje'], 'proceso_instalacion.1'],
            'no es texto' => [[1], 'proceso_instalacion.0'],
            'muy largo' => [[str_repeat('a', 51)], 'proceso_instalacion.0'],
        ];

        foreach ($casos as $caso => [$procesos, $campo]) {
            $respuesta = $this->postJson($this->ruta(), $this->cuerpo() + ['proceso_instalacion' => $procesos]);

            $this->assertSame(422, $respuesta->status(), $caso);
            $this->assertArrayHasKey($campo, $respuesta->json('errors'), $caso);
        }

        // Todo o nada: tampoco se guardó el porcentaje.
        $this->assertSame(0, DB::table('ordenes_produccion_piezas')->count());
    }

    public function test_el_valor_se_ve_desde_todas_las_etiquetas_de_la_pieza(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1', 'pieza' => 1, 'consecutivo_etiqueta' => 1]);
        $this->etiquetaRemitida(['codigo_producto' => 'COD-2', 'pieza' => 1, 'consecutivo_etiqueta' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta(), $this->cuerpo(30, 1))->assertOk();
        $this->postJson($this->ruta(), $this->cuerpo(100, 2))->assertOk();

        $this->assertSame(1, DB::table('ordenes_produccion_piezas')->count());
        $this->assertSame(100.0, (float) $this->pieza()->porcentaje_instalacion);

        $this->getJson('/api/v1/etiqueta/COD-1')->assertJsonPath('data.porcentaje_instalacion', 100);
        $this->getJson('/api/v1/etiqueta/COD-2')->assertJsonPath('data.estado_instalacion', 2);
    }

    public function test_piezas_distintas_tienen_filas_distintas(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1', 'pieza' => 1]);
        $this->etiquetaRemitida(['codigo_producto' => 'COD-2', 'pieza' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('OP-001', 1), $this->cuerpo(30, 1))->assertOk();

        $this->assertSame(1, DB::table('ordenes_produccion_piezas')->count());
        $this->getJson('/api/v1/etiqueta/COD-2')->assertJsonPath('data.porcentaje_instalacion', 0);
    }

    public function test_la_misma_pieza_de_otra_orden_es_otra_fila(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-A', 'orden_produccion' => 'OP-A', 'pieza' => 1]);
        $this->etiquetaRemitida(['codigo_producto' => 'COD-B', 'orden_produccion' => 'OP-B', 'pieza' => 1]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('OP-A', 1), $this->cuerpo(30, 1))->assertOk();

        $this->getJson('/api/v1/etiqueta/COD-A')->assertJsonPath('data.porcentaje_instalacion', 30);
        $this->getJson('/api/v1/etiqueta/COD-B')->assertJsonPath('data.porcentaje_instalacion', 0);
    }

    public function test_cada_cambio_queda_en_el_historial(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        $usuario = $this->crearUsuario(['name' => 'Instalador']);
        Sanctum::actingAs($usuario);

        $this->postJson($this->ruta(), $this->cuerpo(30, 1))->assertOk();
        $this->postJson($this->ruta(), $this->cuerpo(80, 1))->assertOk();

        $historial = json_decode($this->pieza()->historial, true);

        $this->assertCount(2, $historial);
        $this->assertSame('instalacion', $historial[0]['accion']);
        $this->assertSame($usuario->id, $historial[0]['id_usuario']);
        $this->assertSame('Instalador', $historial[0]['usuario']);
        $this->assertNotEmpty($historial[0]['fecha']);
        // assertEquals y no assertSame: según serialize_precision, 30.0 vuelve
        // del JSON como 30 o como 30.0, y los dos son el mismo porcentaje.
        $this->assertEquals(
            ['porcentaje_instalacion' => ['anterior' => null, 'nuevo' => 30.0], 'estado_instalacion' => ['anterior' => null, 'nuevo' => 1]],
            $historial[0]['cambios']
        );
        // Solo lo que cambió: el estado siguió en 1.
        $this->assertEquals(['porcentaje_instalacion' => ['anterior' => 30.0, 'nuevo' => 80.0]], $historial[1]['cambios']);
    }

    public function test_reenviar_los_mismos_valores_no_agrega_historial(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta(), $this->cuerpo(50, 1))->assertOk();
        $this->postJson($this->ruta(), $this->cuerpo(50.0, 1))
            ->assertOk()
            ->assertJsonPath('data.porcentaje_instalacion', 50);

        $this->assertCount(1, json_decode($this->pieza()->historial, true));
    }

    public function test_acepta_los_extremos_del_rango(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta(), $this->cuerpo(0, 0))->assertOk();
        $this->postJson($this->ruta(), $this->cuerpo(100, 2))->assertOk();
    }

    public function test_rechaza_un_porcentaje_fuera_de_rango_o_que_no_es_numero(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        foreach ([101, -1, 'mitad'] as $porcentaje) {
            $this->postJson($this->ruta(), $this->cuerpo($porcentaje, 1))
                ->assertStatus(422)
                ->assertJsonStructure(['errors' => ['porcentaje_instalacion']]);
        }
    }

    public function test_rechaza_un_estado_de_instalacion_invalido(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        foreach ([3, -1, 'instalada', null] as $estado) {
            $this->postJson($this->ruta(), $this->cuerpo(50, $estado))
                ->assertStatus(422)
                ->assertJsonStructure(['errors' => ['estado_instalacion']]);
        }
    }

    public function test_rechaza_una_peticion_vacia(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta(), [])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['porcentaje_instalacion', 'estado_instalacion']]);
    }

    public function test_rechaza_una_pieza_que_no_es_un_numero_valido(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        foreach (['0', '-1', 'uno', '1.5'] as $pieza) {
            $this->postJson($this->ruta('OP-001', $pieza), $this->cuerpo())
                ->assertStatus(422)
                ->assertJsonStructure(['errors' => ['pieza']]);
        }
    }

    public function test_la_pieza_del_cuerpo_no_reemplaza_la_de_la_ruta(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1', 'pieza' => 1]);
        $this->etiquetaRemitida(['codigo_producto' => 'COD-2', 'pieza' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('OP-001', 1), $this->cuerpo() + ['pieza' => 2])
            ->assertOk()
            ->assertJsonPath('data.pieza', 1);
    }

    public function test_devuelve_404_cuando_la_orden_no_existe(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('NO-EXISTE'), $this->cuerpo())
            ->assertStatus(404)
            ->assertJsonPath('message', 'No existe una orden de producción con ese código.');
    }

    public function test_devuelve_404_cuando_la_orden_no_tiene_esa_pieza(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1', 'pieza' => 1]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('OP-001', 9), $this->cuerpo())
            ->assertStatus(404)
            ->assertJsonPath('message', 'La orden de producción no tiene esa pieza.');

        $this->assertSame(0, DB::table('ordenes_produccion_piezas')->count());
    }

    public function test_devuelve_409_cuando_el_codigo_de_orden_esta_repetido(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);
        DB::table('ordenes_produccion_radicados')->insert(['orden_produccion' => 'OP-001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta(), $this->cuerpo())->assertStatus(409);

        $this->assertSame(0, DB::table('ordenes_produccion_piezas')->count());
    }

    public function test_rechaza_una_pieza_que_no_esta_en_ninguna_remision(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta(), $this->cuerpo())
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['pieza']]);

        $this->assertSame(0, DB::table('ordenes_produccion_piezas')->count());
    }

    public function test_solo_cuentan_remisiones_en_estado_1_2_4_o_5(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        foreach ([0 => 422, 1 => 200, 2 => 200, 3 => 422, 4 => 200, 5 => 200] as $estado => $esperado) {
            $this->etiquetaRemitida(
                ['codigo_producto' => 'COD-E'.$estado, 'pieza' => $estado + 1],
                $estado,
                'REM-'.$estado
            );

            $this->postJson($this->ruta('OP-001', $estado + 1), $this->cuerpo())
                ->assertStatus($esperado);
        }
    }

    public function test_basta_con_que_una_etiqueta_de_la_pieza_este_remitida(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1', 'pieza' => 1, 'consecutivo_etiqueta' => 1]);
        $this->crearEtiqueta(['codigo_producto' => 'COD-2', 'pieza' => 1, 'consecutivo_etiqueta' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta(), $this->cuerpo())->assertOk();
    }

    public function test_acepta_un_codigo_de_orden_numerico(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1', 'orden_produccion' => '600020100003']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('600020100003'), $this->cuerpo())
            ->assertOk()
            ->assertJsonPath('data.orden_produccion', '600020100003');
    }

    public function test_las_rutas_por_etiqueta_ya_no_existen(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson('/api/v1/etiqueta/COD-1/porcentaje-instalacion', $this->cuerpo())->assertStatus(404);
        $this->postJson('/api/v1/etiqueta/COD-1/recibe-obra', ['estado_recibe_obra' => 1])->assertStatus(404);
    }

    public function test_se_consulta_desde_la_api_de_etiqueta(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        // Sin reportar llega 0, no null.
        $this->getJson('/api/v1/etiqueta/COD-1')
            ->assertOk()
            ->assertJsonPath('data.porcentaje_instalacion', 0)
            ->assertJsonPath('data.estado_instalacion', 0);

        $this->postJson($this->ruta(), $this->cuerpo(62.25, 1))->assertOk();

        $this->getJson('/api/v1/etiqueta/COD-1')
            ->assertOk()
            ->assertJsonPath('data.porcentaje_instalacion', 62.25)
            ->assertJsonPath('data.estado_instalacion', 1);
    }

    public function test_se_consulta_desde_el_detalle_de_la_remision(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1', 'pieza' => 1]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson('/api/v1/remision/001')
            ->assertOk()
            ->assertJsonPath('data.detalles.0.porcentaje_instalacion', 0)
            ->assertJsonPath('data.detalles.0.estado_instalacion', 0);

        $this->postJson($this->ruta(), $this->cuerpo(100, 2))->assertOk();

        $this->getJson('/api/v1/remision/001')
            ->assertOk()
            // JSON serializa un decimal sin parte fraccionaria como entero.
            ->assertJsonPath('data.detalles.0.porcentaje_instalacion', 100)
            ->assertJsonPath('data.detalles.0.estado_instalacion', 2);
    }
}
