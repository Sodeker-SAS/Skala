<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;

class ListarNovedadesInstalacionTest extends ApiV1TestCase
{
    use CreaTablasNovedades;

    private const RUTA = '/api/v1/novedades/instalacion';

    /** PNG real de 1x1. */
    private const PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->crearTablasNovedades();
    }

    private function agregarImagen(int $idNovedad, string $nombre): void
    {
        Storage::disk('local')->put('documentos/novedades/'.$nombre.'.png', base64_decode(self::PNG_BASE64));
        DB::table('ordenes_produccion_radicados_novedades_adjuntos')->insert([
            'id_novedad' => $idNovedad, 'nombre' => $nombre,
            'url' => 'https://skala.test/storage/documentos/novedades/'.$nombre.'.png',
            'extension' => 'png', 'tamanomb' => 0.01,
        ]);
    }

    /** La respuesta del lote sale en streaming: se decodifica a mano. */
    private function jsonDe(TestResponse $respuesta): array
    {
        return json_decode($respuesta->streamedContent(), true);
    }

    public function test_exige_autenticacion(): void
    {
        $this->getJson(self::RUTA.'?orden_produccion=OP-100')->assertStatus(401);
        $this->getJson(self::RUTA.'/adjuntos?codigo_novedad=1')->assertStatus(401);
    }

    public function test_lista_las_novedades_de_instalacion_de_la_orden(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1, 2], [1, 2]);
        $otraOrden = $this->crearOrdenConPiezas('OP-200', [1], [1]);
        $creador = $this->crearUsuario(['name' => 'Ana Instaladora', 'identificacion' => '1000000001']);
        Sanctum::actingAs($this->crearUsuario());

        $vieja = $this->crearNovedad($idOrden, ['descripcion' => 'Vieja', 'fecha' => '2026-09-18 09:00:00', 'piezas' => '[2]']);
        $nueva = $this->crearNovedad($idOrden, [
            'descripcion' => 'Nueva', 'fecha' => '2026-09-20 15:45:00', 'id_usuario_crea' => $creador->id,
        ]);
        $this->agregarImagen($nueva, 'foto-1');
        $this->agregarImagen($nueva, 'foto-2');

        // De otra área o de otra orden: no salen.
        $this->crearNovedad($idOrden, ['descripcion' => 'De calidad', 'proceso' => '5']);
        $this->crearNovedad($otraOrden, ['descripcion' => 'De otra orden']);

        $this->getJson(self::RUTA.'?orden_produccion=OP-100')
            ->assertOk()
            ->assertJson(['success' => true, 'meta' => ['total' => 2]])
            ->assertJsonPath('data.0.codigo', $nueva)
            ->assertJsonPath('data.0.orden_produccion', 'OP-100')
            ->assertJsonPath('data.0.descripcion', 'Nueva')
            ->assertJsonPath('data.0.fecha', '2026-09-20T15:45:00-05:00')
            ->assertJsonPath('data.0.piezas', [])
            ->assertJsonPath('data.0.toda_la_orden', true)
            ->assertJsonPath('data.0.estado', 1)
            ->assertJsonPath('data.0.nombre_estado', 'Pendiente')
            ->assertJsonPath('data.0.nombre_usuario_crea', 'Ana Instaladora')
            ->assertJsonPath('data.0.cantidad_adjuntos', 2)
            ->assertJsonMissingPath('data.0.adjuntos')
            ->assertJsonMissingPath('data.0.id')
            ->assertJsonPath('data.1.codigo', $vieja)
            ->assertJsonPath('data.1.piezas', [2])
            ->assertJsonPath('data.1.cantidad_adjuntos', 0);
    }

    public function test_por_pieza_trae_las_de_esa_pieza_y_las_de_toda_la_orden(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1, 2, 3], [1, 2, 3]);
        Sanctum::actingAs($this->crearUsuario());

        $this->crearNovedad($idOrden, ['descripcion' => 'Pieza 2', 'piezas' => '[2]', 'fecha' => '2026-09-20 10:00:00']);
        $this->crearNovedad($idOrden, ['descripcion' => 'Piezas 1 y 3', 'piezas' => '[1,3]', 'fecha' => '2026-09-20 11:00:00']);
        $this->crearNovedad($idOrden, ['descripcion' => 'Toda la orden', 'piezas' => '[]', 'fecha' => '2026-09-20 12:00:00']);

        $this->getJson(self::RUTA.'?orden_produccion=OP-100&pieza=3')
            ->assertOk()
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('data.0.descripcion', 'Toda la orden')
            ->assertJsonPath('data.1.descripcion', 'Piezas 1 y 3');
    }

    public function test_pagina_solo_si_se_pide(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1], [1]);
        Sanctum::actingAs($this->crearUsuario());

        foreach (range(1, 3) as $numero) {
            $this->crearNovedad($idOrden, ['descripcion' => 'N'.$numero]);
        }

        $this->getJson(self::RUTA.'?orden_produccion=OP-100')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('meta', ['total' => 3]);

        $this->getJson(self::RUTA.'?orden_produccion=OP-100&por_pagina=2&pagina=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta', ['pagina' => 2, 'por_pagina' => 2, 'total' => 3, 'ultima_pagina' => 2]);
    }

    public function test_valida_los_parametros(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA)
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['orden_produccion']]);

        $this->getJson(self::RUTA.'?orden_produccion=OP-100&pieza=abc&por_pagina=500')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['pieza', 'por_pagina']]);

        $this->getJson(self::RUTA.'?orden_produccion=OP-100&estado=1')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['query']]);

        $this->getJson(self::RUTA.'?orden_produccion=NO-EXISTE')
            ->assertStatus(404)
            ->assertJsonPath('message', 'No existe una orden de producción con ese código.');
    }

    public function test_devuelve_en_base64_los_adjuntos_de_varias_novedades(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1], [1]);
        Sanctum::actingAs($this->crearUsuario());

        $a = $this->crearNovedad($idOrden);
        $b = $this->crearNovedad($idOrden);
        $c = $this->crearNovedad($idOrden);
        $this->agregarImagen($a, 'a1');
        $this->agregarImagen($a, 'a2');
        $this->agregarImagen($b, 'b1');
        $this->agregarImagen($c, 'c1');

        $json = $this->jsonDe($this->getJson(self::RUTA.'/adjuntos?codigo_novedad='.$b.', '.$a)->assertOk());

        $this->assertTrue($json['success']);
        $this->assertSame(['total' => 3], $json['meta']);
        $this->assertSame(['a1', 'a2', 'b1'], array_column($json['data'], 'nombre'));
        $this->assertSame([$a, $a, $b], array_column($json['data'], 'codigo_novedad'));
        $this->assertSame('image/png', $json['data'][0]['tipo_mime']);
        $this->assertSame('data:image/png;base64,'.self::PNG_BASE64, $json['data'][0]['contenido']);
        $this->assertArrayNotHasKey('id', $json['data'][0]);
    }

    public function test_los_adjuntos_solo_son_de_novedades_de_instalacion(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1], [1]);
        Sanctum::actingAs($this->crearUsuario());

        $deCalidad = $this->crearNovedad($idOrden, ['proceso' => '5']);
        $this->agregarImagen($deCalidad, 'calidad');

        $json = $this->jsonDe($this->getJson(self::RUTA.'/adjuntos?codigo_novedad='.$deCalidad.',999')->assertOk());

        $this->assertSame([], $json['data']);
        $this->assertSame(['total' => 0], $json['meta']);
    }

    public function test_un_archivo_que_falta_llega_sin_contenido(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1], [1]);
        Sanctum::actingAs($this->crearUsuario());

        $novedad = $this->crearNovedad($idOrden);
        $this->agregarImagen($novedad, 'borrada');
        $this->agregarImagen($novedad, 'buena');
        Storage::disk('local')->delete('documentos/novedades/borrada.png');

        $json = $this->jsonDe($this->getJson(self::RUTA.'/adjuntos?codigo_novedad='.$novedad)->assertOk());

        $this->assertNull($json['data'][0]['contenido']);
        $this->assertNotNull($json['data'][1]['contenido']);
    }

    public function test_valida_los_codigos_de_novedad(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'/adjuntos')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['codigo_novedad']]);

        $this->getJson(self::RUTA.'/adjuntos?codigo_novedad=1,abc')
            ->assertStatus(422)
            ->assertJsonPath('errors.codigo_novedad.0', 'Códigos no válidos: abc. Deben ser números enteros separados por coma.');

        $this->getJson(self::RUTA.'/adjuntos?codigo_novedad='.implode(',', range(1, 51)))
            ->assertStatus(422)
            ->assertJsonPath('errors.codigo_novedad.0', 'No se pueden pedir más de 50 novedades por lote.');
    }
}
