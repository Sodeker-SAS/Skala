<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

class RecepcionObraPiezaTest extends ApiV1TestCase
{
    private const RUTA = '/api/v1/piezas/recibe-obra';

    /** Etiqueta despachada en una remisión, que es cuando ya puede reportarse. */
    private function etiquetaRemitida(array $atributos = [], int $estadoRemision = 2, string $remision = '001'): void
    {
        $idRemision = DB::table('remisiones')->where('codigo', $remision)->value('id')
            ?: $this->crearRemision(['consecutivo' => $remision, 'estado' => $estadoRemision]);

        $this->agregarLineaRemision($idRemision, $atributos);
    }

    private function pieza(int $pieza = 1, string $orden = 'OP-001'): ?object
    {
        $idOrden = DB::table('ordenes_produccion_radicados')->where('orden_produccion', $orden)->value('id');

        return DB::table('ordenes_produccion_piezas')
            ->where('id_orden_produccion', $idOrden)
            ->where('pieza', $pieza)
            ->first();
    }

    private function lote(array $ordenes): array
    {
        return ['ordenes' => array_map(fn ($orden) => $orden + ['estado_recibe_obra' => 1], $ordenes)];
    }

    public function test_exige_autenticacion(): void
    {
        $this->postJson(self::RUTA, $this->lote([['orden_produccion' => 'OP-001', 'piezas' => [1]]]))
            ->assertStatus(401);
    }

    public function test_marca_una_pieza_como_recibida(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1', 'pieza' => 2]);

        $usuario = $this->crearUsuario(['name' => 'Residente']);
        Sanctum::actingAs($usuario);

        $respuesta = $this->postJson(self::RUTA, $this->lote([['orden_produccion' => 'OP-001', 'piezas' => [2]]]))
            ->assertOk()
            ->assertJsonCount(1, 'data.piezas')
            ->assertJsonPath('data.piezas.0.orden_produccion', 'OP-001')
            ->assertJsonPath('data.piezas.0.pieza', 2)
            ->assertJsonPath('data.piezas.0.estado_recibe_obra', 1);

        // Sin historial en la respuesta: es interno.
        $this->assertSame(
            ['orden_produccion', 'pieza', 'estado_recibe_obra', 'fecha_recibe_obra'],
            array_keys($respuesta->json('data.piezas.0'))
        );

        $pieza = $this->pieza(2);

        $this->assertSame(1, (int) $pieza->estado_recibe_obra);
        $this->assertNotNull($pieza->fecha_recibe_obra);
        $this->assertSame($usuario->id, (int) $pieza->id_usuario_recibe_obra);
        // No toca lo de instalación.
        $this->assertNull($pieza->porcentaje_instalacion);
        $this->assertNull($pieza->estado_instalacion);

        $historial = json_decode($pieza->historial, true);
        $this->assertSame('recibe_obra', $historial[0]['accion']);
        $this->assertSame('Residente', $historial[0]['usuario']);
        $this->assertSame(['estado_recibe_obra' => ['anterior' => null, 'nuevo' => 1]], $historial[0]['cambios']);
    }

    public function test_marca_varias_piezas_de_varias_ordenes_en_una_llamada(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'A-1', 'orden_produccion' => 'OP-A', 'pieza' => 1]);
        $this->etiquetaRemitida(['codigo_producto' => 'A-2', 'orden_produccion' => 'OP-A', 'pieza' => 2]);
        $this->etiquetaRemitida(['codigo_producto' => 'A-3', 'orden_produccion' => 'OP-A', 'pieza' => 3]);
        $this->etiquetaRemitida(['codigo_producto' => 'B-5', 'orden_produccion' => 'OP-B', 'pieza' => 5]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, ['ordenes' => [
            ['orden_produccion' => 'OP-A', 'piezas' => [1, 2], 'estado_recibe_obra' => 1],
            ['orden_produccion' => 'OP-B', 'piezas' => [5], 'estado_recibe_obra' => 0],
        ]])
            ->assertOk()
            ->assertJsonCount(3, 'data.piezas')
            ->assertJsonPath('data.piezas.0.pieza', 1)
            ->assertJsonPath('data.piezas.1.pieza', 2)
            ->assertJsonPath('data.piezas.2.orden_produccion', 'OP-B')
            ->assertJsonPath('data.piezas.2.estado_recibe_obra', 0);

        $this->assertSame(3, DB::table('ordenes_produccion_piezas')->count());
        $this->assertSame(1, (int) $this->pieza(1, 'OP-A')->estado_recibe_obra);
        $this->assertSame(1, (int) $this->pieza(2, 'OP-A')->estado_recibe_obra);
        $this->assertSame(0, (int) $this->pieza(5, 'OP-B')->estado_recibe_obra);
        // La pieza 3 no venía: no se crea.
        $this->assertNull($this->pieza(3, 'OP-A'));
    }

    public function test_el_mismo_numero_de_pieza_en_dos_ordenes_no_es_repetido(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'A-1', 'orden_produccion' => 'OP-A', 'pieza' => 1]);
        $this->etiquetaRemitida(['codigo_producto' => 'B-1', 'orden_produccion' => 'OP-B', 'pieza' => 1]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, $this->lote([
            ['orden_produccion' => 'OP-A', 'piezas' => [1]],
            ['orden_produccion' => 'OP-B', 'piezas' => [1]],
        ]))
            ->assertOk()
            ->assertJsonCount(2, 'data.piezas');
    }

    public function test_es_todo_o_nada(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'A-1', 'orden_produccion' => 'OP-A', 'pieza' => 1]);
        $this->etiquetaRemitida(['codigo_producto' => 'B-1', 'orden_produccion' => 'OP-B', 'pieza' => 1]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, $this->lote([
            ['orden_produccion' => 'OP-A', 'piezas' => [1]],
            ['orden_produccion' => 'OP-B', 'piezas' => [1, 9]],
        ]))
            ->assertStatus(422)
            ->assertJsonPath('errors', ['ordenes.1.piezas.1' => ['La orden de producción no tiene la pieza 9.']]);

        $this->assertSame(0, DB::table('ordenes_produccion_piezas')->count());
    }

    public function test_reporta_todos_los_errores_con_su_posicion(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'A-1', 'orden_produccion' => 'OP-A', 'pieza' => 1]);
        // Pieza 2 de OP-A: existe pero no ha salido en ninguna remisión.
        $this->crearEtiqueta(['codigo_producto' => 'A-2', 'orden_produccion' => 'OP-A', 'pieza' => 2]);
        // OP-R: código repetido en la base.
        DB::table('ordenes_produccion_radicados')->insert([['orden_produccion' => 'OP-R'], ['orden_produccion' => 'OP-R']]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, $this->lote([
            ['orden_produccion' => 'OP-A', 'piezas' => [1, 2, 7]],
            ['orden_produccion' => 'NO-EXISTE', 'piezas' => [1]],
            ['orden_produccion' => 'OP-R', 'piezas' => [1]],
        ]))
            ->assertStatus(422)
            ->assertJsonPath('errors', [
                'ordenes.0.piezas.1' => ['La pieza 2 no está en ninguna remisión en proceso o despachada.'],
                'ordenes.0.piezas.2' => ['La orden de producción no tiene la pieza 7.'],
                'ordenes.1.orden_produccion' => ['No existe una orden de producción con ese código.'],
                'ordenes.2.orden_produccion' => ['Hay más de una orden de producción con ese código.'],
            ]);

        $this->assertSame(0, DB::table('ordenes_produccion_piezas')->count());
    }

    public function test_solo_cuentan_remisiones_en_estado_1_2_4_o_5(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        foreach ([0 => 422, 1 => 200, 2 => 200, 3 => 422, 4 => 200, 5 => 200] as $estado => $esperado) {
            $this->etiquetaRemitida(['codigo_producto' => 'COD-E'.$estado, 'pieza' => $estado + 1], $estado, 'REM-'.$estado);

            $this->postJson(self::RUTA, $this->lote([['orden_produccion' => 'OP-001', 'piezas' => [$estado + 1]]]))
                ->assertStatus($esperado);
        }
    }

    public function test_se_puede_desmarcar(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, ['ordenes' => [['orden_produccion' => 'OP-001', 'piezas' => [1], 'estado_recibe_obra' => 1]]])->assertOk();
        $this->postJson(self::RUTA, ['ordenes' => [['orden_produccion' => 'OP-001', 'piezas' => [1], 'estado_recibe_obra' => 0]]])
            ->assertOk()
            ->assertJsonPath('data.piezas.0.estado_recibe_obra', 0);

        $historial = json_decode($this->pieza()->historial, true);
        $this->assertCount(2, $historial);
        $this->assertSame(['estado_recibe_obra' => ['anterior' => 1, 'nuevo' => 0]], $historial[1]['cambios']);
    }

    public function test_reenviar_lo_mismo_no_agrega_historial(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $cuerpo = $this->lote([['orden_produccion' => 'OP-001', 'piezas' => [1]]]);

        $this->postJson(self::RUTA, $cuerpo)->assertOk();
        $fecha = $this->pieza()->fecha_recibe_obra;

        $this->postJson(self::RUTA, $cuerpo)->assertOk();

        $this->assertCount(1, json_decode($this->pieza()->historial, true));
        $this->assertSame($fecha, $this->pieza()->fecha_recibe_obra);
    }

    public function test_comparte_la_fila_con_la_instalacion(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, $this->lote([['orden_produccion' => 'OP-001', 'piezas' => [1]]]))->assertOk();
        $this->postJson('/api/v1/orden-produccion/OP-001/pieza/1/porcentaje-instalacion', [
            'porcentaje_instalacion' => 40,
            'estado_instalacion' => 1,
        ])->assertOk();

        $this->assertSame(1, DB::table('ordenes_produccion_piezas')->count());

        $pieza = $this->pieza();
        $this->assertSame(1, (int) $pieza->estado_recibe_obra);
        $this->assertSame(40.0, (float) $pieza->porcentaje_instalacion);
        $this->assertCount(2, json_decode($pieza->historial, true));
    }

    public function test_acepta_el_codigo_de_orden_como_numero(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1', 'orden_produccion' => '600020100003']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, $this->lote([['orden_produccion' => 600020100003, 'piezas' => [1]]]))
            ->assertOk()
            ->assertJsonPath('data.piezas.0.orden_produccion', '600020100003');
    }

    public function test_valida_la_forma_del_lote(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $casos = [
            'sin ordenes' => [[], 'ordenes'],
            'ordenes vacia' => [['ordenes' => []], 'ordenes'],
            'sin orden' => [['ordenes' => [['piezas' => [1], 'estado_recibe_obra' => 1]]], 'ordenes.0.orden_produccion'],
            'sin piezas' => [['ordenes' => [['orden_produccion' => 'OP-001', 'estado_recibe_obra' => 1]]], 'ordenes.0.piezas'],
            'piezas vacia' => [['ordenes' => [['orden_produccion' => 'OP-001', 'piezas' => [], 'estado_recibe_obra' => 1]]], 'ordenes.0.piezas'],
            'pieza cero' => [['ordenes' => [['orden_produccion' => 'OP-001', 'piezas' => [0], 'estado_recibe_obra' => 1]]], 'ordenes.0.piezas.0'],
            'pieza texto' => [['ordenes' => [['orden_produccion' => 'OP-001', 'piezas' => ['uno'], 'estado_recibe_obra' => 1]]], 'ordenes.0.piezas.0'],
            'pieza repetida' => [['ordenes' => [['orden_produccion' => 'OP-001', 'piezas' => [1, 1], 'estado_recibe_obra' => 1]]], 'ordenes.0.piezas.1'],
            'sin estado' => [['ordenes' => [['orden_produccion' => 'OP-001', 'piezas' => [1]]]], 'ordenes.0.estado_recibe_obra'],
            'estado invalido' => [['ordenes' => [['orden_produccion' => 'OP-001', 'piezas' => [1], 'estado_recibe_obra' => 2]]], 'ordenes.0.estado_recibe_obra'],
            'orden repetida' => [['ordenes' => [
                ['orden_produccion' => 'OP-001', 'piezas' => [1], 'estado_recibe_obra' => 1],
                ['orden_produccion' => ' OP-001 ', 'piezas' => [2], 'estado_recibe_obra' => 1],
            ]], 'ordenes.1.orden_produccion'],
        ];

        foreach ($casos as $caso => [$cuerpo, $campo]) {
            $respuesta = $this->postJson(self::RUTA, $cuerpo);

            $this->assertSame(422, $respuesta->status(), $caso);
            $this->assertArrayHasKey($campo, $respuesta->json('errors'), $caso);
        }
    }

    public function test_limita_el_tamano_del_lote(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $muchasOrdenes = array_map(fn ($i) => ['orden_produccion' => 'OP-'.$i, 'piezas' => [1], 'estado_recibe_obra' => 1], range(1, 51));

        $this->postJson(self::RUTA, ['ordenes' => $muchasOrdenes])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['ordenes']]);

        $this->postJson(self::RUTA, ['ordenes' => [['orden_produccion' => 'OP-001', 'piezas' => range(1, 101), 'estado_recibe_obra' => 1]]])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['ordenes.0.piezas']]);
    }

    public function test_la_ruta_de_una_sola_pieza_ya_no_existe(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson('/api/v1/orden-produccion/OP-001/pieza/1/recibe-obra', ['estado_recibe_obra' => 1])
            ->assertStatus(404);
    }

    public function test_se_consulta_desde_la_etiqueta_y_la_remision(): void
    {
        $this->etiquetaRemitida(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson('/api/v1/etiqueta/COD-1')->assertJsonPath('data.estado_recibe_obra', 0);

        $this->postJson(self::RUTA, $this->lote([['orden_produccion' => 'OP-001', 'piezas' => [1]]]))->assertOk();

        $this->getJson('/api/v1/etiqueta/COD-1')->assertJsonPath('data.estado_recibe_obra', 1);
        $this->getJson('/api/v1/remision/001')->assertJsonPath('data.detalles.0.estado_recibe_obra', 1);
    }
}
