<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

class NovedadInstalacionTest extends ApiV1TestCase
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

    private function datos(array $atributos = []): array
    {
        return array_merge([
            'orden_produccion' => 'OP-100',
            'fecha' => '2026-09-20 14:30',
            'descripcion' => 'Marco rayado en la esquina superior.',
        ], $atributos);
    }

    public function test_exige_autenticacion(): void
    {
        $this->postJson(self::RUTA, [])->assertStatus(401);
        $this->postJson(self::RUTA.'/1/finalizar', [])->assertStatus(401);
    }

    public function test_crea_una_novedad_de_instalacion_sobre_piezas_despachadas(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1, 2, 3], [1, 3]);
        $usuario = $this->crearUsuario(['name' => 'Ana Instaladora', 'identificacion' => '1000000001']);
        Sanctum::actingAs($usuario);

        $this->postJson(self::RUTA, $this->datos(['piezas' => [3, 1], 'descripcion' => '  Marco rayado.  ']))
            ->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.orden_produccion', 'OP-100')
            ->assertJsonPath('data.proceso', 8)
            ->assertJsonPath('data.nombre_proceso', 'Instalación')
            ->assertJsonPath('data.descripcion', 'Marco rayado.')
            // Ordenadas y sin repetir, como las guarda la web.
            ->assertJsonPath('data.piezas', [1, 3])
            ->assertJsonPath('data.toda_la_orden', false)
            // La pieza 1 y la 3 van en la remisión que arma crearOrdenConPiezas.
            ->assertJsonPath('data.remisiones', ['REM-OP-100'])
            ->assertJsonPath('data.codigo_obra', null)
            ->assertJsonPath('data.estado', 1)
            ->assertJsonPath('data.nombre_estado', 'Pendiente')
            ->assertJsonPath('data.fecha', '2026-09-20T14:30:00-05:00')
            ->assertJsonPath('data.fecha_cierre', null)
            ->assertJsonPath('data.identificacion_usuario_crea', '1000000001')
            ->assertJsonPath('data.nombre_usuario_crea', 'Ana Instaladora')
            ->assertJsonPath('data.cantidad_adjuntos', 0)
            ->assertJsonPath('data.adjuntos', [])
            ->assertJsonMissingPath('data.id');

        $novedad = DB::table('ordenes_produccion_radicados_novedades')->first();

        $this->assertSame($idOrden, (int) $novedad->id_orden_produccion);
        $this->assertSame('8', (string) $novedad->proceso);
        $this->assertSame('1', (string) $novedad->estado);
        $this->assertSame('[1,3]', $novedad->piezas);
        // La fecha es la que se envió, no la del servidor.
        $this->assertSame('2026-09-20 14:30:00', (string) $novedad->fecha);
        $this->assertSame($usuario->id, (int) $novedad->id_usuario_crea);
    }

    public function test_sin_piezas_es_de_toda_la_orden(): void
    {
        $this->crearOrdenConPiezas('OP-100', [1, 2], [2]);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, $this->datos())
            ->assertStatus(201)
            ->assertJsonPath('data.piezas', [])
            ->assertJsonPath('data.toda_la_orden', true);

        $this->assertSame('[]', DB::table('ordenes_produccion_radicados_novedades')->value('piezas'));
    }

    public function test_acepta_la_fecha_en_iso_8601_con_zona(): void
    {
        $this->crearOrdenConPiezas('OP-100', [1], [1]);
        Sanctum::actingAs($this->crearUsuario());

        // 19:30 UTC son las 14:30 en Bogotá.
        $this->postJson(self::RUTA, $this->datos(['fecha' => '2026-09-20T19:30:00+00:00']))
            ->assertStatus(201)
            ->assertJsonPath('data.fecha', '2026-09-20T14:30:00-05:00');
    }

    public function test_rechaza_fechas_invalidas_o_futuras(): void
    {
        $this->crearOrdenConPiezas('OP-100', [1], [1]);
        Sanctum::actingAs($this->crearUsuario());

        foreach (['20/09/2026 14:30', '2026-02-31 10:00', 'ayer'] as $fecha) {
            $this->postJson(self::RUTA, $this->datos(['fecha' => $fecha]))
                ->assertStatus(422)
                ->assertJsonStructure(['errors' => ['fecha']]);
        }

        $this->postJson(self::RUTA, $this->datos(['fecha' => now()->addHour()->format('Y-m-d H:i')]))
            ->assertStatus(422)
            ->assertJsonPath('errors.fecha.0', 'La fecha no puede ser futura.');

        $this->assertSame(0, DB::table('ordenes_produccion_radicados_novedades')->count());
    }

    public function test_la_pieza_debe_existir_y_estar_en_una_remision(): void
    {
        $this->crearOrdenConPiezas('OP-100', [1, 2], [1]);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, $this->datos(['piezas' => [1, 2, 9]]))
            ->assertStatus(422)
            ->assertJsonPath('errors.piezas', [
                'La orden no tiene la pieza 9.',
                'La pieza 2 no está en ninguna remisión despachada: solo se reportan novedades de lo que ya salió de planta.',
            ]);

        $this->assertSame(0, DB::table('ordenes_produccion_radicados_novedades')->count());
    }

    public function test_una_remision_anulada_no_cuenta(): void
    {
        $this->crearOrdenConPiezas('OP-100', [1], [1], 3);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, $this->datos(['piezas' => [1]]))
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['piezas']]);

        // De toda la orden tampoco: ninguna etiqueta está en una remisión vigente.
        $this->postJson(self::RUTA, $this->datos())
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['orden_produccion']]);
    }

    public function test_solo_cuentan_las_remisiones_despachadas_en_transito_o_recibidas(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        // Borrador, En Proceso y Anulado: la pieza todavía no salió de planta.
        foreach ([0, 1, 3] as $estado) {
            $this->crearOrdenConPiezas('OP-'.$estado, [1], [1], $estado);

            $this->postJson(self::RUTA, $this->datos(['orden_produccion' => 'OP-'.$estado, 'piezas' => [1]]))
                ->assertStatus(422)
                ->assertJsonStructure(['errors' => ['piezas']]);
        }

        // Despachado, En Tránsito y Recibido Obra.
        foreach ([2, 4, 5] as $estado) {
            $this->crearOrdenConPiezas('OP-'.$estado, [1], [1], $estado);

            $this->postJson(self::RUTA, $this->datos(['orden_produccion' => 'OP-'.$estado, 'piezas' => [1]]))
                ->assertStatus(201);
        }
    }

    public function test_devuelve_404_si_la_orden_no_existe(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, $this->datos(['orden_produccion' => 'NO-EXISTE']))
            ->assertStatus(404)
            ->assertJsonPath('message', 'No existe una orden de producción con ese código.');
    }

    public function test_acepta_el_codigo_de_la_orden_como_numero(): void
    {
        $this->crearOrdenConPiezas('607810200004', [1], [1]);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, $this->datos(['orden_produccion' => 607810200004]))
            ->assertStatus(201)
            ->assertJsonPath('data.orden_produccion', '607810200004');
    }

    public function test_valida_los_campos(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA, [])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['orden_produccion', 'fecha', 'descripcion']]);

        $this->postJson(self::RUTA, $this->datos(['piezas' => [1, 1, 'a', 0]]))
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['piezas.1', 'piezas.2', 'piezas.3']]);
    }

    public function test_guarda_las_imagenes_y_las_devuelve_en_base64(): void
    {
        $this->crearOrdenConPiezas('OP-100', [1], [1]);
        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->postJson(self::RUTA, $this->datos([
            'adjuntos' => [
                ['nombre' => 'Marco rayado.jpg', 'contenido' => 'data:image/png;base64,'.self::PNG_BASE64],
                ['contenido' => self::PNG_BASE64],
            ],
        ]))->assertStatus(201);

        $respuesta
            ->assertJsonPath('data.cantidad_adjuntos', 2)
            ->assertJsonCount(2, 'data.adjuntos')
            ->assertJsonPath('data.adjuntos.0.nombre', 'Marco rayado')
            ->assertJsonPath('data.adjuntos.0.extension', 'png')
            ->assertJsonPath('data.adjuntos.0.tipo_mime', 'image/png')
            ->assertJsonPath('data.adjuntos.0.contenido', 'data:image/png;base64,'.self::PNG_BASE64)
            ->assertJsonPath('data.adjuntos.1.nombre', 'imagen-2')
            ->assertJsonMissingPath('data.adjuntos.0.id');

        $this->assertStringContainsString('/storage/documentos/novedades/Marco_rayado-', $respuesta->json('data.adjuntos.0.url'));
        $this->assertSame(
            DB::table('ordenes_produccion_radicados_novedades_adjuntos')->orderBy('id')->pluck('id')->map(fn ($id) => (int) $id)->all(),
            array_column($respuesta->json('data.adjuntos'), 'codigo')
        );
        $this->assertCount(2, Storage::disk('local')->files('documentos/novedades'));
    }

    public function test_una_imagen_mala_rechaza_toda_la_novedad(): void
    {
        $this->crearOrdenConPiezas('OP-100', [1], [1]);
        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->postJson(self::RUTA, $this->datos([
            'adjuntos' => [
                ['contenido' => self::PNG_BASE64],
                ['contenido' => base64_encode('%PDF-1.4 no es una imagen')],
            ],
        ]))->assertStatus(422);

        $this->assertSame(
            ['adjuntos.1.contenido' => ['El contenido debe ser una imagen JPG, PNG o WebP.']],
            $respuesta->json('errors')
        );
        $this->assertSame(0, DB::table('ordenes_produccion_radicados_novedades')->count());
        $this->assertCount(0, Storage::disk('local')->files('documentos/novedades'));
    }

    public function test_finaliza_una_novedad_pendiente(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1], [1]);
        $idNovedad = $this->crearNovedad($idOrden, ['fecha' => '2026-09-20 10:00:00']);
        $usuario = $this->crearUsuario(['name' => 'Luis Supervisor', 'identificacion' => '1053800111']);
        Sanctum::actingAs($usuario);

        $this->postJson(self::RUTA.'/'.$idNovedad.'/finalizar', [
            'fecha_cierre' => '2026-09-21 08:15',
            'observacion_cierre' => '  Se cambió el marco.  ',
        ])
            ->assertOk()
            ->assertJsonPath('data.codigo', $idNovedad)
            ->assertJsonPath('data.estado', 2)
            ->assertJsonPath('data.nombre_estado', 'Finalizado')
            ->assertJsonPath('data.fecha_cierre', '2026-09-21T08:15:00-05:00')
            ->assertJsonPath('data.proceso_cierre', 8)
            ->assertJsonPath('data.nombre_proceso_cierre', 'Instalación')
            ->assertJsonPath('data.observacion_cierre', 'Se cambió el marco.')
            ->assertJsonPath('data.identificacion_usuario_cierre', '1053800111')
            ->assertJsonPath('data.nombre_usuario_cierre', 'Luis Supervisor');

        $novedad = DB::table('ordenes_produccion_radicados_novedades')->find($idNovedad);

        $this->assertSame('2', (string) $novedad->estado);
        $this->assertSame('8', (string) $novedad->proceso_cierre);
        $this->assertSame('2026-09-21 08:15:00', (string) $novedad->fecha_cierre);
        $this->assertSame($usuario->id, (int) $novedad->id_usuario_modifica);
    }

    public function test_cualquier_usuario_puede_finalizar_y_la_observacion_es_opcional(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1], [1]);
        $creador = $this->crearUsuario();
        $idNovedad = $this->crearNovedad($idOrden, ['id_usuario_crea' => $creador->id]);

        // Otro usuario, sin rol: la API no restringe quién cierra.
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA.'/'.$idNovedad.'/finalizar', ['fecha_cierre' => '2026-09-21 08:15'])
            ->assertOk()
            ->assertJsonPath('data.observacion_cierre', null);
    }

    public function test_no_finaliza_dos_veces(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1], [1]);
        $idNovedad = $this->crearNovedad($idOrden, ['estado' => '2', 'fecha_cierre' => '2026-09-20 12:00:00']);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA.'/'.$idNovedad.'/finalizar', ['fecha_cierre' => '2026-09-21 08:15'])
            ->assertStatus(409)
            ->assertJsonPath('message', 'La novedad ya está finalizada.');
    }

    public function test_el_cierre_no_puede_ser_anterior_a_la_novedad(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1], [1]);
        $idNovedad = $this->crearNovedad($idOrden, ['fecha' => '2026-09-20 10:00:00']);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA.'/'.$idNovedad.'/finalizar', ['fecha_cierre' => '2026-09-19 10:00'])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['fecha_cierre']]);
    }

    public function test_solo_finaliza_novedades_de_instalacion(): void
    {
        $idOrden = $this->crearOrdenConPiezas('OP-100', [1], [1]);
        // Una novedad de Calidad se cierra desde la web, con sus permisos.
        $idCalidad = $this->crearNovedad($idOrden, ['proceso' => '5']);
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson(self::RUTA.'/'.$idCalidad.'/finalizar', ['fecha_cierre' => '2026-09-21 08:15'])->assertStatus(404);
        $this->postJson(self::RUTA.'/999/finalizar', ['fecha_cierre' => '2026-09-21 08:15'])->assertStatus(404);
        $this->postJson(self::RUTA.'/abc/finalizar', ['fecha_cierre' => '2026-09-21 08:15'])->assertStatus(404);

        $this->assertSame('1', (string) DB::table('ordenes_produccion_radicados_novedades')->where('id', $idCalidad)->value('estado'));
    }
}
