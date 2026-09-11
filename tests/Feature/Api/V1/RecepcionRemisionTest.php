<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

/**
 * POST /api/v1/remision/{consecutivo}/recepcion
 *
 * Confirma cuánto llegó de cada etiqueta. La app lo usa de dos formas —una
 * etiqueta al leer su QR, o varias al recorrer el listado— y las dos mandan una
 * lista, así que aquí se prueban ambos tamaños contra el mismo contrato.
 */
class RecepcionRemisionTest extends ApiV1TestCase
{
    /** Estado en el que la remisión ya fue firmada por quien la recibe en obra. */
    private const RECIBIDO_OBRA = 5;

    private function ruta(string $consecutivo): string
    {
        return "/api/v1/remision/{$consecutivo}/recepcion";
    }

    /**
     * Remisión ya firmada por bodega con dos etiquetas despachadas.
     */
    private function remisionRecibida(): int
    {
        $idRemision = $this->crearRemision([
            'consecutivo' => 'REM-1',
            'estado' => self::RECIBIDO_OBRA,
        ]);

        $this->crearEtiqueta(['codigo_producto' => 'COD-1', 'cantidad' => 10], $idRemision);
        $this->crearEtiqueta(['codigo_producto' => 'COD-2', 'cantidad' => 4, 'pieza' => 2], $idRemision);

        return $idRemision;
    }

    private function cantidadRecibida(string $codigo): ?int
    {
        $valor = DB::table('remisiones_lines AS RL')
            ->join('ordenes_produccion_detalles AS OPD', 'OPD.id', '=', 'RL.id_orden_produccion_detalle')
            ->where('OPD.codigo_producto', $codigo)
            ->value('RL.cantidad_recibida');

        return $valor === null ? null : (int) $valor;
    }

    public function test_exige_autenticacion(): void
    {
        $this->postJson($this->ruta('REM-1'), ['etiquetas' => []])->assertUnauthorized();
    }

    public function test_guarda_una_sola_etiqueta_como_al_leer_el_qr(): void
    {
        $this->remisionRecibida();
        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [
                ['codigo_producto' => 'COD-1', 'cantidad_recibida' => 8],
            ],
        ]);

        $respuesta->assertOk()
            ->assertJsonPath('data.consecutivo', 'REM-1')
            ->assertJsonPath('data.nombre_estado', 'Recibido Obra')
            ->assertJsonPath('data.etiquetas.0.codigo_producto', 'COD-1')
            ->assertJsonPath('data.etiquetas.0.cantidad_esperada', 10)
            ->assertJsonPath('data.etiquetas.0.cantidad_recibida', 8)
            // Lo que faltó, ya calculado: quien consume no tiene que restar.
            ->assertJsonPath('data.etiquetas.0.faltante', 2)
            ->assertJsonCount(1, 'data.etiquetas');

        $this->assertSame(8, $this->cantidadRecibida('COD-1'));
        $this->assertNull($this->cantidadRecibida('COD-2'));
    }

    public function test_guarda_varias_etiquetas_como_en_el_conteo_manual(): void
    {
        $this->remisionRecibida();
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [
                ['codigo_producto' => 'COD-1', 'cantidad_recibida' => 10],
                ['codigo_producto' => 'COD-2', 'cantidad_recibida' => 3],
            ],
        ])->assertOk()->assertJsonCount(2, 'data.etiquetas');

        $this->assertSame(10, $this->cantidadRecibida('COD-1'));
        $this->assertSame(3, $this->cantidadRecibida('COD-2'));
    }

    public function test_guarda_el_cero_de_una_etiqueta_que_no_llego(): void
    {
        // Cero es un conteo, no un «sin contar»: la etiqueta se revisó y no vino.
        $this->remisionRecibida();
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [['codigo_producto' => 'COD-1', 'cantidad_recibida' => 0]],
        ])->assertOk()->assertJsonPath('data.etiquetas.0.faltante', 10);

        $this->assertSame(0, $this->cantidadRecibida('COD-1'));
    }

    public function test_el_conteo_se_puede_corregir(): void
    {
        $this->remisionRecibida();
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [['codigo_producto' => 'COD-1', 'cantidad_recibida' => 8]],
        ])->assertOk();

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [['codigo_producto' => 'COD-1', 'cantidad_recibida' => 9]],
        ])->assertOk();

        $this->assertSame(9, $this->cantidadRecibida('COD-1'));
    }

    public function test_guarda_quien_recibe_y_cuando(): void
    {
        $this->remisionRecibida();
        $usuario = $this->crearUsuario();
        Sanctum::actingAs($usuario);

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [['codigo_producto' => 'COD-1', 'cantidad_recibida' => 5]],
        ])->assertOk();

        $linea = DB::table('remisiones_lines AS RL')
            ->join('ordenes_produccion_detalles AS OPD', 'OPD.id', '=', 'RL.id_orden_produccion_detalle')
            ->where('OPD.codigo_producto', 'COD-1')
            ->select('RL.id_usuario_recibe', 'RL.fecha_recepcion')
            ->first();

        $this->assertSame($usuario->id, (int) $linea->id_usuario_recibe);
        $this->assertNotNull($linea->fecha_recepcion);
    }

    public function test_rechaza_recibir_mas_de_lo_despachado(): void
    {
        $this->remisionRecibida();
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [['codigo_producto' => 'COD-1', 'cantidad_recibida' => 11]],
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['etiquetas.0.cantidad_recibida']]);

        $this->assertNull($this->cantidadRecibida('COD-1'));
    }

    public function test_rechaza_una_etiqueta_que_no_es_de_la_remision(): void
    {
        $this->remisionRecibida();
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [['codigo_producto' => 'COD-AJENA', 'cantidad_recibida' => 1]],
        ])->assertStatus(422)
            ->assertJsonStructure(['errors' => ['etiquetas.0.codigo_producto']]);
    }

    public function test_no_guarda_nada_si_una_sola_etiqueta_falla(): void
    {
        // Todo o nada: en obra la conexión se cae, y un conteo a medias deja a
        // alguien sin saber qué alcanzó a registrar.
        $this->remisionRecibida();
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [
                ['codigo_producto' => 'COD-1', 'cantidad_recibida' => 10],
                ['codigo_producto' => 'COD-2', 'cantidad_recibida' => 99],
            ],
        ])->assertStatus(422);

        $this->assertNull($this->cantidadRecibida('COD-1'));
        $this->assertNull($this->cantidadRecibida('COD-2'));
    }

    public function test_rechaza_la_misma_etiqueta_repetida(): void
    {
        $this->remisionRecibida();
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [
                ['codigo_producto' => 'COD-1', 'cantidad_recibida' => 4],
                ['codigo_producto' => 'COD-1', 'cantidad_recibida' => 6],
            ],
        ])->assertStatus(422);

        $this->assertNull($this->cantidadRecibida('COD-1'));
    }

    public function test_se_puede_contar_una_remision_que_nadie_ha_firmado(): void
    {
        // En obra se cuenta cuando llega el camión: la firma puede registrarse
        // después, o desde otro dispositivo.
        $idRemision = $this->crearRemision(['consecutivo' => 'REM-2', 'estado' => 2]);
        $this->crearEtiqueta(['codigo_producto' => 'COD-9', 'cantidad' => 3], $idRemision);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('REM-2'), [
            'etiquetas' => [['codigo_producto' => 'COD-9', 'cantidad_recibida' => 2]],
        ])->assertOk()
            ->assertJsonPath('data.etiquetas.0.cantidad_recibida', 2)
            ->assertJsonPath('data.etiquetas.0.faltante', 1);

        $this->assertSame(2, $this->cantidadRecibida('COD-9'));
    }

    public function test_contar_no_mueve_el_estado_de_la_remision(): void
    {
        // El estado lo mueven las firmas; el conteo solo informa cuál es.
        $idRemision = $this->crearRemision(['consecutivo' => 'REM-2', 'estado' => 4]);
        $this->crearEtiqueta(['codigo_producto' => 'COD-9', 'cantidad' => 3], $idRemision);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('REM-2'), [
            'etiquetas' => [['codigo_producto' => 'COD-9', 'cantidad_recibida' => 3]],
        ])->assertOk()
            ->assertJsonPath('data.estado', 4)
            ->assertJsonPath('data.nombre_estado', 'En Tránsito');

        $this->assertSame(4, (int) DB::table('remisiones')->where('id', $idRemision)->value('estado'));
    }

    public function test_responde_404_si_la_remision_no_existe(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('NO-EXISTE'), [
            'etiquetas' => [['codigo_producto' => 'COD-1', 'cantidad_recibida' => 1]],
        ])->assertNotFound();
    }

    public function test_rechaza_una_lista_vacia_o_mal_formada(): void
    {
        $this->remisionRecibida();
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('REM-1'), ['etiquetas' => []])->assertStatus(422);

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [['codigo_producto' => 'COD-1']],
        ])->assertStatus(422);

        $this->postJson($this->ruta('REM-1'), [
            'etiquetas' => [['codigo_producto' => 'COD-1', 'cantidad_recibida' => -1]],
        ])->assertStatus(422);
    }
}
