<?php

namespace Tests\Feature\Api\V1;

use Laravel\Sanctum\Sanctum;

class ConsultaEtiquetaTest extends ApiV1TestCase
{
    private function ruta(string $codigo): string
    {
        return '/api/v1/etiqueta/'.$codigo;
    }

    public function test_exige_autenticacion(): void
    {
        $this->getJson($this->ruta('ABC123'))->assertStatus(401);
    }

    public function test_devuelve_la_etiqueta_con_su_contexto(): void
    {
        $idRemision = $this->crearRemision([
            'consecutivo' => '001',
            'obra' => 'Universidad de Caldas',
            'consecutivo_radicado' => 'RAD-0012',
        ]);

        $this->agregarLineaRemision($idRemision, [
            'pieza' => 1,
            'codigo_producto' => '600020100003PZA1MAR1',
            'orden_produccion' => 'OP-1001',
            'tipo_etiqueta' => 'MARCO',
            'cantidad' => 4,
            'consecutivo_etiqueta' => 6,
        ]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('600020100003PZA1MAR1'))
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonPath('data.codigo_producto', '600020100003PZA1MAR1')
            ->assertJsonPath('data.pieza', 1)
            ->assertJsonPath('data.orden_produccion', 'OP-1001')
            ->assertJsonPath('data.tipo_etiqueta', 'MARCO')
            ->assertJsonPath('data.cantidad', 4)
            ->assertJsonPath('data.consecutivo_etiqueta', 6)
            ->assertJsonStructure(['data' => [
                'codigo_producto', 'pieza', 'orden_produccion', 'tipo_etiqueta', 'cantidad',
                'consecutivo_etiqueta', 'consecutivo_etiqueta_total', 'estado',
                'consecutivo_radicado', 'nombre_obra', 'consecutivo_remision',
            ]]);
    }

    public function test_dice_en_que_remision_salio_despachada(): void
    {
        $idRemision = $this->crearRemision(['consecutivo' => '077']);
        $this->agregarLineaRemision($idRemision, ['codigo_producto' => 'COD-DESPACHADA']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('COD-DESPACHADA'))
            ->assertOk()
            ->assertJsonPath('data.consecutivo_remision', '077');
    }

    public function test_una_etiqueta_sin_remision_llega_con_la_remision_en_nulo(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-LIBRE']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('COD-LIBRE'))
            ->assertOk()
            ->assertJsonPath('data.consecutivo_remision', null);
    }

    public function test_publica_el_estado_tal_como_esta_en_la_base(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-ANULADA', 'estado' => 3]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('COD-ANULADA'))
            ->assertOk()
            ->assertJsonPath('data.estado', 3);
    }

    public function test_ante_un_codigo_repetido_devuelve_siempre_la_misma(): void
    {
        // Caso historico: el codigo se arma concatenando sin separador, asi que
        // «PZA1» + «11» y «PZA11» + «1» producen el mismo texto. Se devuelve la
        // mas antigua, para que la respuesta no cambie entre dos consultas
        // iguales.
        $this->crearEtiqueta(['codigo_producto' => '508531PZA111', 'pieza' => 1, 'consecutivo_etiqueta' => 11]);
        $this->crearEtiqueta(['codigo_producto' => '508531PZA111', 'pieza' => 11, 'consecutivo_etiqueta' => 1]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('508531PZA111'))
            ->assertOk()
            ->assertJsonPath('data.pieza', 1);

        $this->getJson($this->ruta('508531PZA111'))
            ->assertOk()
            ->assertJsonPath('data.pieza', 1);
    }

    public function test_encuentra_la_etiqueta_por_su_codigo_temporal(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-REAL', 'codigo_producto_temp' => 'COD-TEMP']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('COD-TEMP'))
            ->assertOk()
            ->assertJsonPath('data.codigo_producto', 'COD-REAL');
    }

    public function test_ignora_guiones_y_apostrofos_del_codigo_temporal(): void
    {
        // Misma normalizacion que hace la aplicacion al leer un codigo.
        $this->crearEtiqueta(['codigo_producto' => 'COD-REAL', 'codigo_producto_temp' => 'AB1234']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('AB-12-34'))
            ->assertOk()
            ->assertJsonPath('data.codigo_producto', 'COD-REAL');
    }

    public function test_incluye_el_total_del_juego_de_etiquetas(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-6', 'pieza' => 1, 'consecutivo_etiqueta' => 6]);
        $this->crearEtiqueta(['codigo_producto' => 'COD-13', 'pieza' => 1, 'consecutivo_etiqueta' => 13]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('COD-6'))
            ->assertOk()
            ->assertJsonPath('data.consecutivo_etiqueta', 6)
            ->assertJsonPath('data.consecutivo_etiqueta_total', 13);
    }

    public function test_devuelve_404_cuando_el_codigo_no_existe(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-LIBRE']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('NO-EXISTE'))
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }

    public function test_el_codigo_debe_coincidir_completo(): void
    {
        $this->crearEtiqueta(['codigo_producto' => '600020100003PZA1MAR1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('600020100003'))->assertStatus(404);
    }

    public function test_rechaza_parametros_de_consulta(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-LIBRE']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('COD-LIBRE').'?estado=1')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['query']]);
    }

    public function test_la_cantidad_llega_como_numero_no_como_texto(): void
    {
        // Mismo criterio que en el detalle de la remisión: el tipo publicado no
        // puede depender del driver.
        $this->crearEtiqueta(['codigo_producto' => 'COD-1', 'pieza' => 7, 'cantidad' => '4']);

        Sanctum::actingAs($this->crearUsuario());

        $data = $this->getJson($this->ruta('COD-1'))->assertOk()->json('data');

        $this->assertIsInt($data['pieza']);
        $this->assertIsInt($data['cantidad']);
    }

    public function test_una_etiqueta_sin_contar_devuelve_la_recepcion_en_cero(): void
    {
        $idRemision = $this->crearRemision(['consecutivo' => '001', 'estado' => 5]);
        $this->agregarLineaRemision($idRemision, ['codigo_producto' => 'COD-1', 'cantidad' => '10']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('COD-1'))
            ->assertOk()
            // Cero, no null: ninguna cantidad se publica vacía.
            ->assertJsonPath('data.cantidad_recibida', 0)
            ->assertJsonPath('data.faltante', 10)
            // Que nadie la haya contado se ve en la fecha, no en la cantidad.
            ->assertJsonPath('data.fecha_recepcion', null);
    }

    public function test_al_releer_el_qr_dice_cuanto_se_habia_contado(): void
    {
        $idRemision = $this->crearRemision(['consecutivo' => '001', 'estado' => 5]);
        $this->agregarLineaRemision($idRemision, ['codigo_producto' => 'COD-1', 'cantidad' => '10']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson('/api/v1/remision/001/recepcion', [
            'etiquetas' => [['codigo_producto' => 'COD-1', 'cantidad_recibida' => 8]],
        ])->assertOk();

        $respuesta = $this->getJson($this->ruta('COD-1'))->assertOk();

        // Volver a leer el QR de una etiqueta ya revisada tiene que poder decir
        // «ya la contaste, pusiste 8», en vez de arrancar de cero.
        $respuesta
            ->assertJsonPath('data.cantidad_recibida', 8)
            ->assertJsonPath('data.faltante', 2)
            ->assertJsonStructure(['data' => ['cantidad_recibida', 'faltante', 'fecha_recepcion']]);

        $this->assertNotNull($respuesta->json('data.fecha_recepcion'));
    }
}
