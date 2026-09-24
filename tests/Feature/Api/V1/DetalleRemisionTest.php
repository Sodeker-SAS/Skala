<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

class DetalleRemisionTest extends ApiV1TestCase
{
    /** Una firma real en base64: un PNG de 1x1. */
    private const FIRMA = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    private function ruta(string $consecutivo): string
    {
        return '/api/v1/remision/'.$consecutivo;
    }

    public function test_exige_autenticacion(): void
    {
        $this->getJson($this->ruta('001'))->assertStatus(401);
    }

    public function test_devuelve_el_encabezado_con_los_campos_acordados(): void
    {
        $idTransportadora = DB::table('transportadoras')->insertGetId(['descripcion' => 'Transportes del Café']);
        // El conductor es un usuario con rol conductor.
        $idConductor = $this->crearUsuario(['name' => 'Juan Pérez', 'rol' => 'conductor'])->id;
        $idVehiculo = DB::table('vehiculos')->insertGetId(['descripcion' => 'WGX-123']);

        $this->crearRemision([
            'consecutivo' => '001',
            'id_transportadora' => $idTransportadora,
            'id_conductor' => $idConductor,
            'id_vehiculo' => $idVehiculo,
            'sello_seguridad' => 'SS-9087',
            'valor' => '1500000.50',
            'observaciones' => 'Entregar en portería',
            'direccion_obra' => 'Cra 23 # 58-65',
            'idMunicipioObra' => $this->crearMunicipio('Manizales'),
        ]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonPath('data.encabezado.consecutivo', '001')
            ->assertJsonPath('data.encabezado.direccion_obra', 'Cra 23 # 58-65')
            ->assertJsonPath('data.encabezado.ciudad_obra', 'Manizales')
            ->assertJsonPath('data.encabezado.transportadora', 'Transportes del Café')
            ->assertJsonPath('data.encabezado.conductor', 'Juan Pérez')
            ->assertJsonPath('data.encabezado.placa_vehiculo', 'WGX-123')
            ->assertJsonPath('data.encabezado.sello_seguridad', 'SS-9087')
            ->assertJsonPath('data.encabezado.valor', 1500000.50)
            ->assertJsonPath('data.encabezado.observacion', 'Entregar en portería')
            ->assertJsonStructure(['data' => [
                'encabezado' => [
                    'consecutivo', 'direccion_obra', 'ciudad_obra', 'transportadora', 'conductor', 'placa_vehiculo',
                    'sello_seguridad', 'valor', 'observacion',
                    'firma_transportador', 'fecha_firma_transportador', 'observacion_transportador',
                    'firma_recibe_obra', 'fecha_firma_recibe_obra', 'observacion_recibe_obra',
                ],
                'detalles',
            ]]);
    }

    public function test_una_remision_sin_radicado_llega_con_la_obra_en_nulo(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'con_radicado' => false]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJsonPath('data.encabezado.direccion_obra', null)
            ->assertJsonPath('data.encabezado.ciudad_obra', null);
    }

    public function test_devuelve_los_detalles_con_los_campos_acordados(): void
    {
        $idRemision = $this->crearRemision(['consecutivo' => '001']);

        $this->agregarLineaRemision($idRemision, [
            'pieza' => 1,
            'codigo_producto' => 'PRD-4471',
            'orden_produccion' => 'OP-1001',
            'tipo_etiqueta' => 'Marco',
            'cantidad' => 4,
            'consecutivo_etiqueta' => 6,
        ]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJsonCount(1, 'data.detalles')
            ->assertJsonPath('data.detalles.0.pieza', 1)
            ->assertJsonPath('data.detalles.0.codigo_producto', 'PRD-4471')
            ->assertJsonPath('data.detalles.0.orden_produccion', 'OP-1001')
            ->assertJsonPath('data.detalles.0.tipo_etiqueta', 'Marco')
            ->assertJsonPath('data.detalles.0.cantidad', 4)
            ->assertJsonPath('data.detalles.0.consecutivo_etiqueta', 6)
            ->assertJsonStructure(['data' => ['detalles' => [[
                'pieza', 'codigo_producto', 'orden_produccion', 'tipo_etiqueta', 'cantidad',
                'consecutivo_etiqueta', 'consecutivo_etiqueta_total',
            ]]]]);
    }

    public function test_la_etiqueta_dice_cual_es_del_total_del_juego(): void
    {
        $idRemision = $this->crearRemision(['consecutivo' => '001']);

        // El juego de la pieza 1 va del 1 al 13; en la remision se despacho
        // solo la numero 6.
        foreach (range(1, 13) as $numero) {
            if ($numero === 6) {
                continue;
            }

            $this->crearEtiqueta(['pieza' => 1, 'consecutivo_etiqueta' => $numero]);
        }

        $this->agregarLineaRemision($idRemision, ['pieza' => 1, 'consecutivo_etiqueta' => 6]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJsonCount(1, 'data.detalles')
            ->assertJsonPath('data.detalles.0.consecutivo_etiqueta', 6)
            ->assertJsonPath('data.detalles.0.consecutivo_etiqueta_total', 13);
    }

    public function test_el_total_no_baja_cuando_faltan_etiquetas_intermedias(): void
    {
        // El total es el consecutivo mas alto del juego, no cuantas filas hay:
        // si se anula una etiqueta intermedia el juego sigue numerado hasta 13.
        $idRemision = $this->crearRemision(['consecutivo' => '001']);

        $this->crearEtiqueta(['pieza' => 1, 'consecutivo_etiqueta' => 13]);
        $this->agregarLineaRemision($idRemision, ['pieza' => 1, 'consecutivo_etiqueta' => 6]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJsonPath('data.detalles.0.consecutivo_etiqueta_total', 13);
    }

    public function test_cada_pieza_tiene_su_propio_juego_de_etiquetas(): void
    {
        $idRemision = $this->crearRemision(['consecutivo' => '001']);

        $this->crearEtiqueta(['pieza' => 1, 'consecutivo_etiqueta' => 13]);
        $this->crearEtiqueta(['pieza' => 2, 'consecutivo_etiqueta' => 4]);

        $this->agregarLineaRemision($idRemision, ['pieza' => 1, 'consecutivo_etiqueta' => 6]);
        $this->agregarLineaRemision($idRemision, ['pieza' => 2, 'consecutivo_etiqueta' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson($this->ruta('001'))->assertOk();

        $this->assertSame(
            [[1, 6, 13], [2, 2, 4]],
            array_map(
                fn ($d) => [$d['pieza'], $d['consecutivo_etiqueta'], $d['consecutivo_etiqueta_total']],
                $respuesta->json('data.detalles')
            )
        );
    }

    public function test_devuelve_todas_las_lineas_de_la_remision(): void
    {
        $idRemision = $this->crearRemision(['consecutivo' => '001']);

        $this->agregarLineaRemision($idRemision, ['pieza' => 1]);
        $this->agregarLineaRemision($idRemision, ['pieza' => 2]);
        $this->agregarLineaRemision($idRemision, ['pieza' => 3]);

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson($this->ruta('001'))->assertOk();

        $this->assertSame(
            [1, 2, 3],
            array_column($respuesta->json('data.detalles'), 'pieza')
        );
    }

    public function test_no_mezcla_las_lineas_de_otra_remision(): void
    {
        $primera = $this->crearRemision(['consecutivo' => '001']);
        $segunda = $this->crearRemision(['consecutivo' => '002']);

        $this->agregarLineaRemision($primera, ['pieza' => 1]);
        $this->agregarLineaRemision($segunda, ['pieza' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJsonCount(1, 'data.detalles')
            ->assertJsonPath('data.detalles.0.pieza', 1);
    }

    public function test_una_remision_sin_lineas_devuelve_detalles_vacios(): void
    {
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJsonPath('data.detalles', []);
    }

    public function test_el_encabezado_llega_con_nulos_cuando_faltan_los_datos_del_despacho(): void
    {
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJsonPath('data.encabezado.transportadora', null)
            ->assertJsonPath('data.encabezado.conductor', null)
            ->assertJsonPath('data.encabezado.placa_vehiculo', null)
            ->assertJsonPath('data.encabezado.sello_seguridad', null);
    }

    public function test_el_encabezado_trae_las_dos_firmas_del_despacho(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        // Se firma por el endpoint de firmas, que es como llegan en la
        // aplicación: así se comprueba que se publica lo mismo que se guardó.
        $this->postJson('/api/v1/remision/001/firmas', ['firma_transportador' => self::FIRMA])->assertOk();
        $this->postJson('/api/v1/remision/001/firmas', ['firma_recibe_obra' => self::FIRMA])->assertOk();

        $respuesta = $this->getJson($this->ruta('001'))->assertOk();

        $respuesta
            ->assertJsonPath('data.encabezado.firma_transportador', self::FIRMA)
            ->assertJsonPath('data.encabezado.firma_recibe_obra', self::FIRMA);

        $this->assertNotNull($respuesta->json('data.encabezado.fecha_firma_transportador'));
        $this->assertNotNull($respuesta->json('data.encabezado.fecha_firma_recibe_obra'));
    }

    public function test_la_firma_se_publica_tal_como_llego_con_su_prefijo(): void
    {
        // Los lienzos del navegador mandan el prefijo data:image y quien pinta
        // la firma espera recuperarlo para poder usarla en un <img> directo.
        $firma = 'data:image/png;base64,'.self::FIRMA;

        $this->crearRemision(['consecutivo' => '001', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson('/api/v1/remision/001/firmas', ['firma_transportador' => $firma])->assertOk();

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJsonPath('data.encabezado.firma_transportador', $firma);
    }

    public function test_una_remision_sin_firmar_las_publica_nulas(): void
    {
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJsonPath('data.encabezado.firma_transportador', null)
            ->assertJsonPath('data.encabezado.fecha_firma_transportador', null)
            ->assertJsonPath('data.encabezado.firma_recibe_obra', null)
            ->assertJsonPath('data.encabezado.fecha_firma_recibe_obra', null);
    }

    public function test_una_firma_guardada_en_blanco_se_publica_nula(): void
    {
        // Firmar por la API nunca deja una cadena vacía, pero las remisiones
        // heredadas sí la traen: es una remisión sin firmar, y así se publica.
        $this->crearRemision(['consecutivo' => '001']);

        DB::table('remisiones')->where('codigo', '001')->update(['firma_transportador' => '   ']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            ->assertJsonPath('data.encabezado.firma_transportador', null);
    }

    public function test_devuelve_404_cuando_el_consecutivo_no_existe(): void
    {
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('999'))
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }

    public function test_el_consecutivo_debe_coincidir_completo(): void
    {
        $this->crearRemision(['consecutivo' => '1234']);
        $this->crearRemision(['consecutivo' => '123456']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('1234'))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->getJson($this->ruta('12'))
            ->assertStatus(404);
    }

    public function test_rechaza_parametros_de_consulta(): void
    {
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001').'?estado=2')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['query']]);
    }

    public function test_las_cantidades_llegan_como_numeros_no_como_texto(): void
    {
        // pieza, cantidad y valor son numéricos en la base. Sin un cast
        // explícito el tipo publicado dependía del driver —MySQL devolvía
        // enteros y SQLite el texto insertado— y quien consume no podía fiarse
        // de ninguno de los dos.
        $idRemision = $this->crearRemision(['consecutivo' => '001', 'valor' => '1500000.50']);
        $this->agregarLineaRemision($idRemision, ['pieza' => 7, 'cantidad' => '4']);

        Sanctum::actingAs($this->crearUsuario());

        $data = $this->getJson($this->ruta('001'))->assertOk()->json('data');

        $this->assertIsInt($data['detalles'][0]['pieza']);
        $this->assertIsInt($data['detalles'][0]['cantidad']);
        $this->assertIsFloat($data['encabezado']['valor']);
    }

    /**
     * Remisión ya firmada por bodega, que es cuando se puede contar.
     */
    private function remisionRecibida(): int
    {
        return $this->crearRemision(['consecutivo' => '001', 'estado' => 5]);
    }

    public function test_sin_contar_la_cantidad_recibida_es_cero(): void
    {
        $idRemision = $this->remisionRecibida();
        $this->agregarLineaRemision($idRemision, ['codigo_producto' => 'COD-1', 'cantidad' => '10']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('001'))
            ->assertOk()
            // Cero, no null: ninguna cantidad se publica vacía.
            ->assertJsonPath('data.detalles.0.cantidad_recibida', 0)
            // Nada contado es toda la remesa faltante.
            ->assertJsonPath('data.detalles.0.faltante', 10)
            // Que nadie la haya revisado se ve aquí, no en la cantidad.
            ->assertJsonPath('data.detalles.0.fecha_recepcion', null)
            ->assertJsonPath('data.detalles.0.recibido_por', null);
    }

    public function test_devuelve_lo_ya_contado_para_poder_retomar_el_conteo(): void
    {
        $idRemision = $this->remisionRecibida();
        $this->agregarLineaRemision($idRemision, ['codigo_producto' => 'COD-1', 'cantidad' => '10']);
        $this->agregarLineaRemision($idRemision, [
            'codigo_producto' => 'COD-2',
            'cantidad' => 4,
            'pieza' => 2,
        ]);

        Sanctum::actingAs($this->crearUsuario(['name' => 'Ana Bodega']));

        $this->postJson('/api/v1/remision/001/recepcion', [
            'etiquetas' => [['codigo_producto' => 'COD-1', 'cantidad_recibida' => 8]],
        ])->assertOk();

        $respuesta = $this->getJson($this->ruta('001'))->assertOk();

        $respuesta
            ->assertJsonPath('data.detalles.0.codigo_producto', 'COD-1')
            ->assertJsonPath('data.detalles.0.cantidad_recibida', 8)
            ->assertJsonPath('data.detalles.0.faltante', 2)
            // Quién y cuándo: es lo que se necesita para reclamar un faltante.
            ->assertJsonPath('data.detalles.0.recibido_por', 'Ana Bodega')
            // La segunda sigue sin contar: su cantidad es 0 y la fecha, nula.
            ->assertJsonPath('data.detalles.1.codigo_producto', 'COD-2')
            ->assertJsonPath('data.detalles.1.cantidad_recibida', 0)
            ->assertJsonPath('data.detalles.1.fecha_recepcion', null)
            ->assertJsonStructure(['data' => ['detalles' => [[
                'cantidad_recibida', 'faltante', 'fecha_recepcion', 'recibido_por',
            ]]]]);

        $this->assertNotNull($respuesta->json('data.detalles.0.fecha_recepcion'));
    }

    public function test_contado_en_cero_se_distingue_por_la_fecha_de_recepcion(): void
    {
        $idRemision = $this->remisionRecibida();
        $this->agregarLineaRemision($idRemision, ['codigo_producto' => 'COD-1', 'cantidad' => '10']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson('/api/v1/remision/001/recepcion', [
            'etiquetas' => [['codigo_producto' => 'COD-1', 'cantidad_recibida' => 0]],
        ])->assertOk();

        $respuesta = $this->getJson($this->ruta('001'))
            ->assertOk()
            // Se revisó y no llegó nada: cero, y el faltante es la remesa entera.
            ->assertJsonPath('data.detalles.0.cantidad_recibida', 0)
            ->assertJsonPath('data.detalles.0.faltante', 10);

        // Las cantidades son las mismas que sin contar; lo que cambia es que
        // ya hay fecha de recepción.
        $this->assertNotNull($respuesta->json('data.detalles.0.fecha_recepcion'));
    }
}
