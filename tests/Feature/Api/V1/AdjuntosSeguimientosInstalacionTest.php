<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;

class AdjuntosSeguimientosInstalacionTest extends ApiV1TestCase
{
    use CreaTablasSeguimientos;

    private const RUTA = '/api/v1/seguimientos/instalacion/adjuntos';

    /** PNG real de 1x1. */
    private const PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->crearTablasSeguimientos();
    }

    /** La respuesta correcta sale en streaming: se decodifica a mano. */
    private function jsonDe(TestResponse $respuesta): array
    {
        return json_decode($respuesta->streamedContent(), true);
    }

    private function crearSeguimientoConImagenes(string $modulo, array $nombres): int
    {
        $idSeguimiento = DB::table('chats_seguimientos')->insertGetId([
            'descripcion' => 'Seguimiento', 'tipoSeguimiento' => 1, 'idRegistro' => 1, 'modulo' => $modulo,
        ]);

        foreach ($nombres as $nombre) {
            Storage::disk('local')->put('documentos/seguimientos/'.$nombre.'.png', base64_decode(self::PNG_BASE64));
            DB::table('chats_seguimientos_adjuntos')->insert([
                'nombre' => $nombre, 'url' => 'https://skala.test/storage/documentos/seguimientos/'.$nombre.'.png',
                'extension' => 'png', 'tamanomb' => '0.01', 'idSeguimiento' => $idSeguimiento,
            ]);
        }

        return $idSeguimiento;
    }

    public function test_exige_autenticacion(): void
    {
        $this->getJson(self::RUTA.'?codigo_seguimiento=1')->assertStatus(401);
    }

    public function test_devuelve_en_base64_los_adjuntos_de_varios_seguimientos_de_obra_y_remision(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $idA = $this->crearSeguimientoConImagenes('instalacion_obra', ['a1', 'a2']);
        $idB = $this->crearSeguimientoConImagenes('instalacion_remision', ['b1']);
        $this->crearSeguimientoConImagenes('instalacion_obra', ['c1']);

        $respuesta = $this->getJson(self::RUTA.'?codigo_seguimiento='.$idB.', '.$idA)->assertOk();
        $json = $this->jsonDe($respuesta);

        $this->assertTrue($json['success']);
        $this->assertSame(['total' => 3], $json['meta']);
        // Agrupados por seguimiento y en el orden en que se guardaron.
        $this->assertSame(['a1', 'a2', 'b1'], array_column($json['data'], 'nombre'));
        $this->assertSame([$idA, $idA, $idB], array_column($json['data'], 'codigo_seguimiento'));
        $this->assertSame('image/png', $json['data'][0]['tipo_mime']);
        $this->assertSame((int) DB::table('chats_seguimientos_adjuntos')->where('nombre', 'a1')->value('id'), $json['data'][0]['codigo']);
        $this->assertArrayNotHasKey('id', $json['data'][0]);
        $this->assertSame('data:image/png;base64,'.self::PNG_BASE64, $json['data'][0]['contenido']);
    }

    public function test_no_entrega_adjuntos_de_seguimientos_de_la_web(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $idWeb = $this->crearSeguimientoConImagenes('contratos', ['web']);

        $json = $this->jsonDe($this->getJson(self::RUTA.'?codigo_seguimiento='.$idWeb.',999')->assertOk());

        $this->assertSame([], $json['data']);
        $this->assertSame(['total' => 0], $json['meta']);
    }

    public function test_un_archivo_que_falta_llega_sin_contenido(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $id = $this->crearSeguimientoConImagenes('instalacion_obra', ['borrada', 'buena']);
        Storage::disk('local')->delete('documentos/seguimientos/borrada.png');

        $json = $this->jsonDe($this->getJson(self::RUTA.'?codigo_seguimiento='.$id)->assertOk());

        $this->assertNull($json['data'][0]['contenido']);
        $this->assertNull($json['data'][0]['tipo_mime']);
        $this->assertNotNull($json['data'][1]['contenido']);
    }

    public function test_valida_los_ids(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA)
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['codigo_seguimiento']]);

        $this->getJson(self::RUTA.'?codigo_seguimiento=1,abc,-2')
            ->assertStatus(422)
            ->assertJsonPath('errors.codigo_seguimiento.0', 'Códigos no válidos: abc, -2. Deben ser números enteros separados por coma.');

        $this->getJson(self::RUTA.'?codigo_seguimiento='.implode(',', range(1, 51)))
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['codigo_seguimiento']]);

        $this->getJson(self::RUTA.'?codigo_seguimiento[]=1')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['codigo_seguimiento']]);

        $this->getJson(self::RUTA.'?codigo_seguimiento=1&codigo_obra=2')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['query']]);
    }
}
