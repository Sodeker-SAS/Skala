<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

class SeguimientoInstalacionTest extends ApiV1TestCase
{
    use CreaTablasSeguimientos;

    private const RUTA = '/api/v1/seguimientos/instalacion';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->crearTablasSeguimientos();
    }

    public function test_exige_autenticacion(): void
    {
        $this->postJson(self::RUTA, [])->assertStatus(401);
    }

    public function test_crea_un_comentario_de_instalacion_sobre_el_contrato(): void
    {
        $idContrato = $this->crearContrato(['consecutivo' => '1020334']);
        $usuario = $this->crearUsuario();
        Sanctum::actingAs($usuario);

        $this->postJson(self::RUTA, [
            'codigo_obra' => '1020334',
            'tipo_seguimiento' => 1,
            'descripcion' => '  Se instalaron las ventanas del piso 3.  ',
        ])
            ->assertStatus(201)
            ->assertJson(['success' => true])
            ->assertJsonPath('data.origen', 'obra')
            ->assertJsonPath('data.codigo_remision', null)
            ->assertJsonPath('data.codigo_obra', '1020334')
            ->assertJsonPath('data.id_contrato', $idContrato)
            ->assertJsonPath('data.tipo_seguimiento', 1)
            ->assertJsonPath('data.descripcion', 'Se instalaron las ventanas del piso 3.')
            ->assertJsonPath('data.id_usuario_crea', $usuario->id)
            ->assertJsonPath('data.tareas', null)
            ->assertJsonPath('data.adjuntos', []);

        $seguimiento = DB::table('chats_seguimientos')->first();

        $this->assertSame('instalacion_obra', $seguimiento->modulo);
        $this->assertSame(1, (int) $seguimiento->tipoSeguimiento);
        $this->assertSame($idContrato, (int) $seguimiento->idRegistro);
        $this->assertSame($usuario->id, (int) $seguimiento->idUsuarioCrea);
        $this->assertSame('0', (string) $seguimiento->paraCliente);
    }

    public function test_crea_un_seguimiento_sobre_una_remision(): void
    {
        $idRemision = $this->crearRemision(['consecutivo' => '045', 'consecutivo_obra' => '1020334']);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, [
            'codigo_remision' => '045',
            'tipo_seguimiento' => 1,
            'descripcion' => 'Llegaron dos marcos golpeados.',
        ])
            ->assertStatus(201)
            ->assertJsonPath('data.origen', 'remision')
            ->assertJsonPath('data.codigo_remision', '045')
            // La obra se deduce de la remisión: remisión → radicado → contrato.
            ->assertJsonPath('data.codigo_obra', '1020334');

        $seguimiento = DB::table('chats_seguimientos')->first();

        $this->assertSame('instalacion_remision', $seguimiento->modulo);
        $this->assertSame($idRemision, (int) $seguimiento->idRegistro);
    }

    public function test_el_codigo_de_remision_se_compara_como_texto(): void
    {
        $this->crearRemision(['consecutivo' => '045']);
        Sanctum::actingAs($this->crearUsuario());

        // «45» no es «045»: el código va tal como está impreso.
        $this->postJson(self::RUTA, ['codigo_remision' => 45, 'tipo_seguimiento' => 1, 'descripcion' => 'x'])
            ->assertStatus(404)
            ->assertJsonPath('message', 'No existe una remisión con ese código.');
    }

    public function test_exige_codigo_de_obra_o_de_remision_pero_no_los_dos(): void
    {
        $this->crearRemision(['consecutivo' => '045', 'consecutivo_obra' => '1020334']);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, ['tipo_seguimiento' => 1, 'descripcion' => 'x'])
            ->assertStatus(422)
            ->assertJsonPath('errors.codigo_obra.0', 'Envía el código de obra o el código de remisión.');

        $this->postJson(self::RUTA, [
            'codigo_obra' => '1020334',
            'codigo_remision' => '045',
            'tipo_seguimiento' => 1,
            'descripcion' => 'x',
        ])
            ->assertStatus(422)
            ->assertJsonPath('errors.codigo_obra.0', 'Envía el código de obra o el de remisión, no los dos.');

        $this->assertSame(0, DB::table('chats_seguimientos')->count());
    }

    public function test_el_compromiso_exige_responsable_por_identificacion(): void
    {
        $this->crearContrato();
        $responsable = $this->crearUsuario(['identificacion' => '1053800111']);
        Sanctum::actingAs($this->crearUsuario(['identificacion' => '1000000001']));

        $datos = ['codigo_obra' => 'CT-000001', 'tipo_seguimiento' => 2, 'descripcion' => 'Revisar sellos.'];

        $this->postJson(self::RUTA, $datos)
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['identificacion_responsable']]);

        $this->postJson(self::RUTA, $datos + ['identificacion_responsable' => '999'])
            ->assertStatus(422)
            ->assertJsonPath('errors.identificacion_responsable.0', 'No existe un usuario con esa identificación.');

        // Llega como número desde un cliente JSON.
        $this->postJson(self::RUTA, $datos + ['identificacion_responsable' => 1053800111])
            ->assertStatus(201)
            ->assertJsonPath('data.identificacion_responsable', '1053800111')
            ->assertJsonPath('data.id_responsable', $responsable->id);

        $this->assertSame(1, DB::table('chats_seguimientos')->where('idResponsable', $responsable->id)->count());
    }

    public function test_devuelve_409_si_la_identificacion_del_responsable_esta_repetida(): void
    {
        $this->crearContrato();
        $this->crearUsuario(['identificacion' => '91498533']);
        $this->crearUsuario(['identificacion' => '91498533']);
        Sanctum::actingAs($this->crearUsuario(['identificacion' => '1000000001']));

        $this->postJson(self::RUTA, [
            'codigo_obra' => 'CT-000001',
            'tipo_seguimiento' => 2,
            'descripcion' => 'x',
            'identificacion_responsable' => '91498533',
        ])->assertStatus(409);

        $this->assertSame(0, DB::table('chats_seguimientos')->count());
    }

    public function test_las_tareas_se_guardan_como_en_la_web(): void
    {
        $idContrato = $this->crearContrato();
        Sanctum::actingAs($this->crearUsuario());

        $datos = ['codigo_obra' => 'CT-000001', 'tipo_seguimiento' => 3, 'descripcion' => 'Pendientes de obra.'];

        $this->postJson(self::RUTA, $datos)
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['tareas']]);

        $this->postJson(self::RUTA, $datos + ['tareas' => ['Silicona piso 2', 'Ajustar manijas']])
            ->assertStatus(201)
            ->assertJsonPath('data.tareas.0', ['descripcion' => 'Silicona piso 2', 'estado' => 0]);

        $this->assertSame(
            [['descripcion' => 'Silicona piso 2', 'estado' => 0], ['descripcion' => 'Ajustar manijas', 'estado' => 0]],
            json_decode(DB::table('chats_seguimientos')->value('tareas_seguimiento'), true)
        );
    }

    /** PNG real de 1x1, para que la detección por contenido lo reconozca. */
    private const PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    public function test_guarda_las_imagenes_en_base64_como_archivos(): void
    {
        $this->crearContrato();
        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->postJson(self::RUTA, [
            'codigo_obra' => 'CT-000001',
            'tipo_seguimiento' => 1,
            'descripcion' => 'Fotos de la instalación.',
            'adjuntos' => [
                // Con prefijo data URI y con un nombre que dice .jpg: manda el contenido.
                ['nombre' => 'Fachada Norte.jpg', 'contenido' => 'data:image/png;base64,'.self::PNG_BASE64],
                // Base64 solo y sin nombre.
                ['contenido' => self::PNG_BASE64],
            ],
        ]);

        $respuesta->assertStatus(201)
            ->assertJsonCount(2, 'data.adjuntos')
            ->assertJsonPath('data.adjuntos.0.nombre', 'Fachada Norte')
            ->assertJsonPath('data.adjuntos.0.extension', 'png')
            ->assertJsonPath('data.adjuntos.0.tipo_mime', 'image/png')
            ->assertJsonMissingPath('data.adjuntos.0.id')
            ->assertJsonPath('data.adjuntos.0.contenido', 'data:image/png;base64,'.self::PNG_BASE64)
            ->assertJsonPath('data.adjuntos.1.nombre', 'imagen-2');

        $this->assertStringContainsString('/storage/documentos/seguimientos/Fachada_Norte-', $respuesta->json('data.adjuntos.0.url'));
        $this->assertStringEndsWith('.png', $respuesta->json('data.adjuntos.0.url'));
        $this->assertSame(2, DB::table('chats_seguimientos_adjuntos')->where('idSeguimiento', $respuesta->json('data.codigo'))->count());
        $this->assertSame(
            DB::table('chats_seguimientos_adjuntos')->orderBy('id')->pluck('id')->map(fn ($id) => (int) $id)->all(),
            array_column($respuesta->json('data.adjuntos'), 'codigo')
        );

        $archivos = Storage::disk('local')->files('documentos/seguimientos');
        $this->assertCount(2, $archivos);
        $this->assertSame(base64_decode(self::PNG_BASE64), Storage::disk('local')->get($archivos[0]));
    }

    public function test_rechaza_adjuntos_que_no_son_imagenes_validas(): void
    {
        $this->crearContrato();
        Sanctum::actingAs($this->crearUsuario());

        $pdf = base64_encode("%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n%%EOF");
        // 5 MB y un byte, con cabecera PNG para que el tipo no sea lo que falle.
        $grande = base64_encode(base64_decode(self::PNG_BASE64).str_repeat('0', 5 * 1024 * 1024));

        // Sin contenido falla en la validación de forma, antes de decodificar.
        $sinContenido = $this->postJson(self::RUTA, [
            'codigo_obra' => 'CT-000001',
            'tipo_seguimiento' => 1,
            'descripcion' => 'x',
            'adjuntos' => [['contenido' => self::PNG_BASE64], ['nombre' => 'sin contenido']],
        ])->assertStatus(422);

        $this->assertSame(
            ['adjuntos.1.contenido' => ['El contenido del adjunto es obligatorio.']],
            $sinContenido->json('errors')
        );

        $respuesta = $this->postJson(self::RUTA, [
            'codigo_obra' => 'CT-000001',
            'tipo_seguimiento' => 1,
            'descripcion' => 'x',
            'adjuntos' => [
                ['contenido' => self::PNG_BASE64],
                ['contenido' => 'esto no es base64!!'],
                ['nombre' => 'acta.jpg', 'contenido' => $pdf],
                ['contenido' => $grande],
            ],
        ])->assertStatus(422);

        $this->assertSame(
            [
                'adjuntos.1.contenido' => ['El contenido no es un base64 válido.'],
                'adjuntos.2.contenido' => ['El contenido debe ser una imagen JPG, PNG o WebP.'],
                'adjuntos.3.contenido' => ['La imagen no puede pesar más de 5 MB.'],
            ],
            $respuesta->json('errors')
        );

        // Una imagen mala rechaza todo: ni seguimiento ni archivos.
        $this->assertSame(0, DB::table('chats_seguimientos')->count());
        $this->assertCount(0, Storage::disk('local')->files('documentos/seguimientos'));
    }

    public function test_acepta_el_codigo_como_numero(): void
    {
        $this->crearContrato(['consecutivo' => '1020334']);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, ['codigo_obra' => 1020334, 'tipo_seguimiento' => 1, 'descripcion' => 'x'])
            ->assertStatus(201)
            ->assertJsonPath('data.codigo_obra', '1020334');
    }

    public function test_devuelve_409_si_el_codigo_esta_repetido(): void
    {
        // Hay contratos heredados que comparten consecutivo: no se elige uno a ciegas.
        $this->crearContrato(['consecutivo' => '0000015']);
        $this->crearContrato(['consecutivo' => '0000015']);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, ['codigo_obra' => '0000015', 'tipo_seguimiento' => 1, 'descripcion' => 'x'])
            ->assertStatus(409)
            ->assertJson(['success' => false]);

        $this->assertSame(0, DB::table('chats_seguimientos')->count());
    }

    public function test_devuelve_404_si_el_contrato_no_existe(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, [
            'codigo_obra' => 'NO-EXISTE',
            'tipo_seguimiento' => 1,
            'descripcion' => 'No existe.',
        ])
            ->assertStatus(404)
            ->assertJson(['success' => false]);

        $this->assertSame(0, DB::table('chats_seguimientos')->count());
    }

    public function test_valida_los_campos(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, [])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['codigo_obra', 'tipo_seguimiento', 'descripcion']]);

        $this->postJson(self::RUTA, ['codigo_obra' => ['CT-1'], 'tipo_seguimiento' => 4, 'descripcion' => 'x'])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['codigo_obra', 'tipo_seguimiento']]);
    }

    public function test_no_aparece_en_el_listado_de_seguimientos_del_contrato(): void
    {
        $idContrato = $this->crearContrato();
        Sanctum::actingAs($this->crearUsuario());

        DB::table('chats_seguimientos')->insert([
            'descripcion' => 'Comentario de la web', 'tipoSeguimiento' => 1, 'idRegistro' => $idContrato, 'modulo' => 'contratos',
        ]);

        $this->postJson(self::RUTA, [
            'codigo_obra' => 'CT-000001',
            'tipo_seguimiento' => 1,
            'descripcion' => 'Comentario de instalación',
        ])->assertStatus(201);

        // Tablas que el listado consulta por cada seguimiento que encuentra.
        Schema::create('chats_respuestas', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('id_seguimiento')->nullable();
            $tabla->integer('idUsuarioCrea')->nullable();
        });
        Schema::create('chats_respuestas_adjuntos', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('idRespuesta')->nullable();
        });
        Schema::create('pruebas_chats_seguimientos', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->text('descripcion')->nullable();
        });

        // El listado de la web lee $_POST directamente, no el Request.
        $_POST['data'] = json_encode(['idregistro' => $idContrato, 'modulo' => 'contratos']);

        $respuesta = json_decode((new \App\Http\Controllers\chatsController())->ListarSeguimientosChats(), true);

        unset($_POST['data']);

        $this->assertSame('success', $respuesta['Tipo'], $respuesta['Respuesta'] ?? '');
        $this->assertSame(['Comentario de la web'], array_column($respuesta['seguimientos'], 'descripcion'));
    }
}
