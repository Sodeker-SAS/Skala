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
            // La orden de prueba no tiene radicado: sin obra que mostrar.
            ->assertJsonPath('data.0.codigo_obra', null)
            ->assertJsonPath('data.0.nombre_obra', null)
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

        // Sin ningún filtro principal; la pieza sola no alcanza.
        foreach ([self::RUTA, self::RUTA.'?pieza=3'] as $ruta) {
            $this->getJson($ruta)
                ->assertStatus(422)
                ->assertJsonPath('errors.query.0', 'Envía al menos uno de estos filtros: orden_produccion, codigo_remision, codigo_obra.');
        }

        $this->getJson(self::RUTA.'?orden_produccion=OP-100&pieza=abc&por_pagina=500')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['pieza', 'por_pagina']]);

        $this->getJson(self::RUTA.'?orden_produccion=OP-100&estado=1')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['query']]);

        $this->getJson(self::RUTA.'?orden_produccion=NO-EXISTE')
            ->assertStatus(404)
            ->assertJsonPath('message', 'No existe una orden de producción con ese código.');

        $this->getJson(self::RUTA.'?codigo_remision=NO-EXISTE')
            ->assertStatus(404)
            ->assertJsonPath('message', 'No existe una remisión con ese código.');

        $this->getJson(self::RUTA.'?codigo_obra=NO-EXISTE')
            ->assertStatus(404)
            ->assertJsonPath('message', 'No existe un contrato con ese código de obra.');
    }

    /**
     * La orden OP-100 tiene tres piezas repartidas en dos remisiones: la 1 y
     * la 2 van en la 045 y la 3 en la 046.
     */
    private function ordenEnDosRemisiones(): int
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1, 2, 3]);
        $remision045 = DB::table('remisiones')->insertGetId(['codigo' => '045', 'estado' => 2]);
        $remision046 = DB::table('remisiones')->insertGetId(['codigo' => '046', 'estado' => 2]);

        foreach (DB::table('ordenes_produccion_detalles')->where('id_orden_produccion', $idOrden)->get() as $etiqueta) {
            DB::table('remisiones_lines')->insert([
                'id_remision' => $etiqueta->pieza == 3 ? $remision046 : $remision045,
                'id_orden_produccion_detalle' => $etiqueta->id,
                'estado' => 2,
            ]);
        }

        return $idOrden;
    }

    public function test_por_remision_solo_salen_las_novedades_de_sus_piezas(): void
    {
        $idOrden = $this->ordenEnDosRemisiones();
        Sanctum::actingAs($this->crearUsuario());

        $this->crearNovedad($idOrden, ['descripcion' => 'Pieza 1', 'piezas' => '[1]', 'fecha' => '2026-09-20 10:00:00']);
        $this->crearNovedad($idOrden, ['descripcion' => 'Pieza 3', 'piezas' => '[3]', 'fecha' => '2026-09-20 11:00:00']);
        $this->crearNovedad($idOrden, ['descripcion' => 'Piezas 2 y 3', 'piezas' => '[2,3]', 'fecha' => '2026-09-20 12:00:00']);
        $this->crearNovedad($idOrden, ['descripcion' => 'Toda la orden', 'piezas' => '[]', 'fecha' => '2026-09-20 13:00:00']);

        // En la 045 van las piezas 1 y 2.
        $this->assertSame(
            ['Toda la orden', 'Piezas 2 y 3', 'Pieza 1'],
            array_column($this->getJson(self::RUTA.'?codigo_remision=045')->assertOk()->json('data'), 'descripcion')
        );

        // En la 046 va solo la 3.
        $this->assertSame(
            ['Toda la orden', 'Piezas 2 y 3', 'Pieza 3'],
            array_column($this->getJson(self::RUTA.'?codigo_remision=046')->assertOk()->json('data'), 'descripcion')
        );

        // Combinado con la pieza: la 2 en la 045.
        $this->assertSame(
            ['Toda la orden', 'Piezas 2 y 3'],
            array_column($this->getJson(self::RUTA.'?codigo_remision=045&pieza=2')->assertOk()->json('data'), 'descripcion')
        );

        // Cada novedad dice en qué remisiones aplica, con la misma regla.
        $porDescripcion = array_column($this->getJson(self::RUTA.'?orden_produccion=OP-100')->json('data'), 'remisiones', 'descripcion');

        $this->assertSame([
            'Toda la orden' => ['045', '046'],
            'Piezas 2 y 3' => ['045', '046'],
            'Pieza 3' => ['046'],
            'Pieza 1' => ['045'],
        ], $porDescripcion);
    }

    public function test_solo_cuentan_las_remisiones_que_salieron_de_planta(): void
    {
        $idOrden = $this->ordenEnDosRemisiones();
        Sanctum::actingAs($this->crearUsuario());

        // La 046 (pieza 3) se anula; se abre la 047 en borrador con la pieza 1.
        DB::table('remisiones')->where('codigo', '046')->update(['estado' => 3]);
        $borrador = DB::table('remisiones')->insertGetId(['codigo' => '047', 'estado' => 0]);
        DB::table('remisiones_lines')->insert([
            'id_remision' => $borrador,
            'id_orden_produccion_detalle' => DB::table('ordenes_produccion_detalles')->where('id_orden_produccion', $idOrden)->where('pieza', 1)->value('id'),
            'estado' => 0,
        ]);

        $this->crearNovedad($idOrden, ['descripcion' => 'Pieza 3', 'piezas' => '[3]']);
        $this->crearNovedad($idOrden, ['descripcion' => 'Pieza 1', 'piezas' => '[1]']);

        $porDescripcion = array_column($this->getJson(self::RUTA.'?orden_produccion=OP-100')->json('data'), 'remisiones', 'descripcion');

        // Misma fecha: la más reciente por código va primero.
        $this->assertSame(['Pieza 1' => ['045'], 'Pieza 3' => []], $porDescripcion);

        // La remisión existe, pero no salió de planta: lista vacía, no 404.
        foreach (['046', '047'] as $codigo) {
            $this->getJson(self::RUTA.'?codigo_remision='.$codigo)
                ->assertOk()
                ->assertJsonPath('data', []);
        }
    }

    public function test_por_obra_trae_las_de_todas_sus_ordenes(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $idContrato = $this->crearContrato(['consecutivo' => '1020334', 'obra' => 'Torre Verde']);
        $idOtroContrato = $this->crearContrato(['consecutivo' => '9999999']);
        $idRadicado = DB::table('radicaciones')->insertGetId(['idContrato' => $idContrato, 'consecutivo' => 'RAD-1']);
        $idOtroRadicado = DB::table('radicaciones')->insertGetId(['idContrato' => $idOtroContrato, 'consecutivo' => 'RAD-2']);

        $ordenA = $this->crearOrdenConPiezas('OP-A', [1]);
        $ordenB = $this->crearOrdenConPiezas('OP-B', [1]);
        $ordenOtra = $this->crearOrdenConPiezas('OP-OTRA', [1]);
        DB::table('ordenes_produccion_radicados')->whereIn('id', [$ordenA, $ordenB])->update(['id_radicado' => $idRadicado]);
        DB::table('ordenes_produccion_radicados')->where('id', $ordenOtra)->update(['id_radicado' => $idOtroRadicado]);

        $this->crearNovedad($ordenA, ['descripcion' => 'De A', 'fecha' => '2026-09-20 10:00:00']);
        $this->crearNovedad($ordenB, ['descripcion' => 'De B', 'piezas' => '[1]', 'fecha' => '2026-09-20 11:00:00']);
        $this->crearNovedad($ordenOtra, ['descripcion' => 'De otra obra']);

        $this->getJson(self::RUTA.'?codigo_obra=1020334')
            ->assertOk()
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('data.0.descripcion', 'De B')
            ->assertJsonPath('data.0.orden_produccion', 'OP-B')
            ->assertJsonPath('data.0.codigo_obra', '1020334')
            ->assertJsonPath('data.0.nombre_obra', 'Torre Verde')
            ->assertJsonPath('data.1.descripcion', 'De A');

        // Obra y orden a la vez se combinan con Y.
        $this->getJson(self::RUTA.'?codigo_obra=1020334&orden_produccion=OP-A')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.descripcion', 'De A');

        // Una orden que no es de esa obra: ambos existen, pero no coinciden.
        $this->getJson(self::RUTA.'?codigo_obra=1020334&orden_produccion=OP-OTRA')
            ->assertOk()
            ->assertJsonPath('data', [])
            ->assertJsonPath('meta.total', 0);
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
