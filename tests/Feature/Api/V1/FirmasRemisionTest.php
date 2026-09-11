<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

class FirmasRemisionTest extends ApiV1TestCase
{
    /** Una firma real en base64: un PNG de 1x1. */
    private const FIRMA = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    private function ruta(string $consecutivo): string
    {
        return '/api/v1/remision/'.$consecutivo.'/firmas';
    }

    public function test_exige_autenticacion(): void
    {
        $this->postJson($this->ruta('001'), ['firma_transportador' => self::FIRMA])
            ->assertStatus(401);
    }

    public function test_la_firma_del_transportador_deja_la_remision_en_transito(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), ['firma_transportador' => self::FIRMA])
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonPath('data.consecutivo', '001')
            ->assertJsonPath('data.firma', 'firma_transportador')
            ->assertJsonPath('data.estado', 4)
            ->assertJsonPath('data.nombre_estado', 'En Tránsito')
            ->assertJsonStructure(['data' => ['consecutivo', 'firma', 'fecha_firma', 'estado', 'nombre_estado']]);

        $remision = DB::table('remisiones')->find($id);

        $this->assertSame(self::FIRMA, $remision->firma_transportador);
        $this->assertNotNull($remision->fecha_firma_transportador);
        $this->assertSame(4, (int) $remision->estado);
    }

    public function test_la_respuesta_conserva_el_orden_de_los_campos(): void
    {
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->postJson($this->ruta('001'), ['firma_transportador' => self::FIRMA])
            ->assertOk();

        $this->assertSame(
            ['consecutivo', 'firma', 'fecha_firma', 'observacion_transportador', 'estado', 'nombre_estado'],
            array_keys($respuesta->json('data'))
        );
    }

    public function test_la_firma_de_obra_deja_la_remision_recibida(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), ['firma_transportador' => self::FIRMA])->assertOk();
        $this->postJson($this->ruta('001'), ['firma_recibe_obra' => self::FIRMA])
            ->assertOk()
            ->assertJsonPath('data.estado', 5)
            ->assertJsonPath('data.nombre_estado', 'Recibido Obra');

        $remision = DB::table('remisiones')->find($id);

        $this->assertSame(self::FIRMA, $remision->firma_recibe_obra);
        $this->assertNotNull($remision->fecha_firma_recibe_obra);
        $this->assertSame(5, (int) $remision->estado);
    }

    public function test_las_lineas_acompanan_al_encabezado_en_cada_firma(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001', 'estado' => 2]);

        $this->agregarLineaRemision($id, ['pieza' => 1]);
        $this->agregarLineaRemision($id, ['pieza' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), ['firma_transportador' => self::FIRMA])->assertOk();

        $this->assertSame(
            [4, 4],
            DB::table('remisiones_lines')->where('id_remision', $id)->pluck('estado')->map(fn ($e) => (int) $e)->all()
        );

        $this->postJson($this->ruta('001'), ['firma_recibe_obra' => self::FIRMA])->assertOk();

        $this->assertSame(
            [5, 5],
            DB::table('remisiones_lines')->where('id_remision', $id)->pluck('estado')->map(fn ($e) => (int) $e)->all()
        );
    }

    public function test_no_toca_las_lineas_de_otra_remision(): void
    {
        $primera = $this->crearRemision(['consecutivo' => '001']);
        $segunda = $this->crearRemision(['consecutivo' => '002']);

        $this->agregarLineaRemision($primera, ['pieza' => 1]);
        $this->agregarLineaRemision($segunda, ['pieza' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), ['firma_transportador' => self::FIRMA])->assertOk();

        $this->assertSame(4, (int) DB::table('remisiones_lines')->where('id_remision', $primera)->value('estado'));
        $this->assertSame(1, (int) DB::table('remisiones_lines')->where('id_remision', $segunda)->value('estado'));
    }

    public function test_una_firma_rechazada_no_mueve_las_lineas(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001']);
        $this->agregarLineaRemision($id, ['pieza' => 1]);

        Sanctum::actingAs($this->crearUsuario());

        // La de obra sin la del transportador se rechaza: nada debe moverse.
        $this->postJson($this->ruta('001'), ['firma_recibe_obra' => self::FIRMA])->assertStatus(422);

        $this->assertSame(1, (int) DB::table('remisiones_lines')->where('id_remision', $id)->value('estado'));
    }

    public function test_guarda_la_fecha_y_hora_de_cada_firma(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->travelTo('2026-09-03 10:15:00');
        $this->postJson($this->ruta('001'), ['firma_transportador' => self::FIRMA])->assertOk();

        $this->travelTo('2026-09-03 16:40:00');
        $this->postJson($this->ruta('001'), ['firma_recibe_obra' => self::FIRMA])->assertOk();

        $remision = DB::table('remisiones')->find($id);

        $this->assertSame('2026-09-03 10:15:00', $remision->fecha_firma_transportador);
        $this->assertSame('2026-09-03 16:40:00', $remision->fecha_firma_recibe_obra);

        $this->travelBack();
    }

    public function test_la_firma_de_obra_sin_la_del_transportador_se_rechaza(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), ['firma_recibe_obra' => self::FIRMA])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $remision = DB::table('remisiones')->find($id);

        $this->assertNull($remision->firma_recibe_obra);
        $this->assertSame(2, (int) $remision->estado);
    }

    public function test_una_firma_ya_registrada_no_se_reemplaza(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), ['firma_transportador' => self::FIRMA])->assertOk();

        $primera = DB::table('remisiones')->find($id)->fecha_firma_transportador;

        $this->postJson($this->ruta('001'), ['firma_transportador' => 'b3RyYSBmaXJtYQ=='])
            ->assertStatus(409)
            ->assertJson(['success' => false]);

        $remision = DB::table('remisiones')->find($id);

        $this->assertSame(self::FIRMA, $remision->firma_transportador);
        $this->assertSame($primera, $remision->fecha_firma_transportador);
    }

    public function test_acepta_la_firma_con_prefijo_data_image(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $conPrefijo = 'data:image/png;base64,'.self::FIRMA;

        $this->postJson($this->ruta('001'), ['firma_transportador' => $conPrefijo])->assertOk();

        // Se guarda tal como llegó: quien la envió espera recuperarla igual.
        $this->assertSame($conPrefijo, DB::table('remisiones')->find($id)->firma_transportador);
    }

    public function test_rechaza_una_firma_que_no_es_base64(): void
    {
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), ['firma_transportador' => 'esto no es base64 %%%'])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['firma_transportador']]);
    }

    public function test_rechaza_las_dos_firmas_en_la_misma_peticion(): void
    {
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), [
            'firma_transportador' => self::FIRMA,
            'firma_recibe_obra' => self::FIRMA,
        ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['firma']]);
    }

    public function test_rechaza_una_peticion_sin_firma(): void
    {
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), [])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['firma']]);
    }

    public function test_devuelve_404_cuando_el_consecutivo_no_existe(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('999'), ['firma_transportador' => self::FIRMA])
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }

    public function test_guarda_la_observacion_de_quien_firma(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), [
            'firma_transportador' => self::FIRMA,
            'observacion_transportador' => 'Sale con el sello 9087 intacto.',
        ])
            ->assertOk()
            // Con su propio nombre: «observacion» a secas es la de la remisión.
            ->assertJsonPath('data.observacion_transportador', 'Sale con el sello 9087 intacto.')
            ->assertJsonMissingPath('data.observacion');

        $this->postJson($this->ruta('001'), [
            'firma_recibe_obra' => self::FIRMA,
            'observacion_recibe_obra' => 'Llegó con un vidrio partido.',
        ])
            ->assertOk()
            ->assertJsonPath('data.observacion_recibe_obra', 'Llegó con un vidrio partido.')
            ->assertJsonMissingPath('data.observacion_transportador');

        $remision = DB::table('remisiones')->find($id);

        // Cada observación queda junto a su firma: ni se pisan ni se mezclan con
        // `observaciones`, que es la de la remisión.
        $this->assertSame('Sale con el sello 9087 intacto.', $remision->observacion_transportador);
        $this->assertSame('Llegó con un vidrio partido.', $remision->observacion_recibe_obra);
    }

    public function test_la_observacion_es_opcional(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), ['firma_transportador' => self::FIRMA])
            ->assertOk()
            // Firmar sin anotar nada es lo normal: null, no cadena vacía.
            ->assertJsonPath('data.observacion_transportador', null);

        $this->assertNull(DB::table('remisiones')->find($id)->observacion_transportador);
    }

    public function test_una_observacion_en_blanco_se_guarda_nula(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), [
            'firma_transportador' => self::FIRMA,
            'observacion_transportador' => '   ',
        ])
            ->assertOk()
            ->assertJsonPath('data.observacion_transportador', null);

        $this->assertNull(DB::table('remisiones')->find($id)->observacion_transportador);
    }

    public function test_rechaza_la_observacion_de_la_otra_firma(): void
    {
        $id = $this->crearRemision(['consecutivo' => '001', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        // La observación es de quien firma: la de obra no puede viajar con la
        // firma del transportador, que es otro momento del despacho.
        $this->postJson($this->ruta('001'), [
            'firma_transportador' => self::FIRMA,
            'observacion_recibe_obra' => 'Llegó completa.',
        ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['observacion_recibe_obra']]);

        $remision = DB::table('remisiones')->find($id);

        $this->assertNull($remision->firma_transportador);
        $this->assertSame(2, (int) $remision->estado);
    }

    public function test_rechaza_una_observacion_demasiado_larga(): void
    {
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), [
            'firma_transportador' => self::FIRMA,
            'observacion_transportador' => str_repeat('a', 1001),
        ])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['observacion_transportador']]);
    }

    public function test_la_observacion_se_lee_en_el_detalle_de_la_remision(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), [
            'firma_transportador' => self::FIRMA,
            'observacion_transportador' => 'Sale con el sello 9087 intacto.',
        ])->assertOk();

        $this->getJson('/api/v1/remision/001')
            ->assertOk()
            ->assertJsonPath('data.encabezado.observacion_transportador', 'Sale con el sello 9087 intacto.')
            // La de obra sigue nula: esa firma todavía no se ha registrado.
            ->assertJsonPath('data.encabezado.observacion_recibe_obra', null);
    }

    public function test_los_estados_nuevos_se_pueden_consultar_en_el_listado(): void
    {
        $this->crearRemision(['consecutivo' => '001']);
        $this->crearRemision(['consecutivo' => '002']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('001'), ['firma_transportador' => self::FIRMA])->assertOk();

        $this->getJson('/api/v1/remisiones?nombre_estado=En Tránsito')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001')
            ->assertJsonPath('data.0.estado', 4);

        $this->getJson('/api/v1/remisiones?estado=4')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }
}
