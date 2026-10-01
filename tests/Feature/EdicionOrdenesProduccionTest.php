<?php

namespace Tests\Feature;

use App\Http\Controllers\BaseOrdenesProduccionController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Edición, anulación y reactivación de órdenes de producción desde
 * base-ordenes-produccion (GuardarEdicionOrdenesSeleccionadas), el rechazo de
 * importaciones sin número de OP y el comando ordenes-produccion:limpiar-sin-orden.
 *
 * Corre sobre una base MySQL dedicada (skala_ordenes_test) creada desde
 * tests/fixtures/ordenes_produccion_edicion_tablas.sql (mysqldump --no-data):
 * el recálculo de controles y el comando de limpieza dependen de MySQL.
 */
class EdicionOrdenesProduccionTest extends TestCase
{
    private const BD_PRUEBAS = 'skala_ordenes_test';

    private const RADICADO = 81;

    private const CONTROLES = ['corte', 'troquelado', 'ensamble', 'silicona', 'vidrio', 'calidad'];

    private static bool $esquemaCreado = false;

    protected function setUp(): void
    {
        parent::setUp();

        $config = config('database.connections.mysql');

        if (!self::$esquemaCreado) {
            $pdo = new PDO("mysql:host={$config['host']};port={$config['port']}", $config['username'], $config['password']);
            $pdo->exec('DROP DATABASE IF EXISTS `' . self::BD_PRUEBAS . '`');
            $pdo->exec('CREATE DATABASE `' . self::BD_PRUEBAS . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        }

        config(['database.connections.mysql.database' => self::BD_PRUEBAS]);
        DB::purge('mysql');

        // Salvaguarda: jamás ejecutar contra una base distinta a la de pruebas.
        if (DB::getDatabaseName() !== self::BD_PRUEBAS) {
            $this->fail('Las pruebas solo pueden correr contra ' . self::BD_PRUEBAS);
        }

        if (!self::$esquemaCreado) {
            $sql = file_get_contents(base_path('tests/fixtures/ordenes_produccion_edicion_tablas.sql'));
            foreach (array_filter(array_map('trim', explode(";\n", $sql))) as $sentencia) {
                DB::unprepared(rtrim($sentencia, ';') . ';');
            }
            self::$esquemaCreado = true;
        }

        foreach (DB::select('SHOW TABLES') as $fila) {
            DB::table(array_values((array) $fila)[0])->truncate();
        }

        DB::table('users')->insert(['id' => 1, 'name' => 'ADMIN', 'email' => 'admin@test.co', 'password' => 'x']);
        $this->actingAs(User::find(1));

        DB::table('radicaciones')->insert(['id' => self::RADICADO, 'consecutivo' => 'RAD-81', 'idLineaIng' => 1, 'estado' => 9]);
        foreach (array_merge(self::CONTROLES, ['despachos']) as $control) {
            DB::table("control_$control")->insert(['id_radicado' => self::RADICADO, 'estado' => 2]);
        }
    }

    protected function tearDown(): void
    {
        unset($_POST['data']);
        parent::tearDown();
    }

    /* ---------------------------------------------------------------- */
    /* Ayudas                                                            */
    /* ---------------------------------------------------------------- */

    private function crearOrden(array $campos = []): int
    {
        static $consecutivo = 1000;
        $consecutivo++;

        return DB::table('ordenes_produccion_radicados')->insertGetId(array_merge([
            'id_radicado' => self::RADICADO,
            'orden_produccion' => "OP$consecutivo",
            'numero_estructura' => 'E1',
            'cantidad_estructuras' => 1,
            'largo' => 1000,
            'alto' => 1000,
            'area' => 1,
            'descripcion' => 'VENTANA',
            'actividad' => 2,
            'estado' => 2,
        ], $campos));
    }

    /** Envía la edición como lo hace el modal: cada orden con todos sus campos, cambiando solo los indicados. */
    private function guardarEdicion(array $cambiosPorOrden): array
    {
        $ordenes = [];
        foreach ($cambiosPorOrden as $id => $cambios) {
            $op = DB::table('ordenes_produccion_radicados')->find($id);
            $ordenes[] = array_merge([
                'id_orden' => $op->id,
                'id_radicado' => $op->id_radicado,
                'actividad' => (string) $op->actividad,
                'sistema' => $op->id_sistema_produccion,
                'descripcion' => $op->descripcion,
                'numero_estructura' => $op->numero_estructura,
                'id_linea_produccion' => $op->id_produccion_linea,
                'color_aluminio' => $op->color_aluminio,
                'orden_produccion' => $op->orden_produccion,
                'cantidad_estructuras' => $op->cantidad_estructuras,
                'cantidad_perfiles_unit' => $op->cantidad_perfiles_unit,
                'cantidad_perfiles_total' => $op->cantidad_perfiles_total,
                'largo' => $op->largo,
                'alto' => $op->alto,
                'area' => $op->area,
            ], $cambios);
        }

        $_POST['data'] = json_encode(['ordenes' => $ordenes]);

        return json_decode(app(BaseOrdenesProduccionController::class)->GuardarEdicionOrdenesSeleccionadas(), true);
    }

    private function orden(int $id): ?object
    {
        return DB::table('ordenes_produccion_radicados')->find($id);
    }

    private function estadoControl(string $proceso): int
    {
        return (int) DB::table("control_$proceso")->where('id_radicado', self::RADICADO)->value('estado');
    }

    private function fijarControl(string $proceso, int $estado): void
    {
        DB::table("control_$proceso")->where('id_radicado', self::RADICADO)->update(['estado' => $estado]);
    }

    /* ---------------------------------------------------------------- */
    /* Anular                                                            */
    /* ---------------------------------------------------------------- */

    public function test_anular_la_unica_op_pendiente_de_corte_finaliza_el_control_de_corte(): void
    {
        $id = $this->crearOrden(['actividad' => 2, 'estado_corte' => null]);

        $respuesta = $this->guardarEdicion([$id => ['actividad' => '0']]);

        $this->assertSame('success', $respuesta['Tipo'], $respuesta['Respuesta']);
        $this->assertSame(0, (int) $this->orden($id)->actividad);
        $this->assertSame(3, $this->estadoControl('corte'));
    }

    public function test_anular_la_ultima_pendiente_con_otras_ya_cortadas_finaliza_el_control(): void
    {
        $this->crearOrden(['actividad' => 3, 'estado_corte' => 2]);
        $this->crearOrden(['actividad' => 4, 'estado_corte' => 2]);
        $pendiente = $this->crearOrden(['actividad' => 2, 'estado_corte' => null]);

        $this->guardarEdicion([$pendiente => ['actividad' => '0']]);

        $this->assertSame(3, $this->estadoControl('corte'));
    }

    public function test_anular_una_op_si_quedan_otras_pendientes_no_finaliza_el_control(): void
    {
        $this->crearOrden(['actividad' => 2, 'estado_corte' => 1]);
        $anulada = $this->crearOrden(['actividad' => 2, 'estado_corte' => null]);

        $this->guardarEdicion([$anulada => ['actividad' => '0']]);

        $this->assertSame(2, $this->estadoControl('corte'));
    }

    #[DataProvider('actividadesDePlanta')]
    public function test_se_puede_anular_desde_troquelado_ensamble_silicona_y_calidad(int $actividad, string $proceso): void
    {
        $this->crearOrden(['actividad' => 9, 'estado_corte' => 2, 'estado_troquelado' => 2, 'estado_ensamble' => 2, 'estado_silicona' => 2, 'estado_calidad' => 2, 'origen' => 2]);
        $id = $this->crearOrden(['actividad' => $actividad, 'estado_corte' => 2, "estado_$proceso" => 1, 'origen' => 2]);

        $respuesta = $this->guardarEdicion([$id => ['actividad' => '0']]);

        $this->assertSame('success', $respuesta['Tipo'], $respuesta['Respuesta']);
        $this->assertSame(0, (int) $this->orden($id)->actividad);
        $this->assertSame(3, $this->estadoControl($proceso), "control_$proceso debe quedar finalizado");
    }

    public static function actividadesDePlanta(): array
    {
        return [
            'troquelado' => [3, 'troquelado'],
            'ensamble' => [4, 'ensamble'],
            'silicona' => [7, 'silicona'],
            'calidad' => [9, 'calidad'],
        ];
    }

    public function test_anular_queda_registrado_en_el_historial(): void
    {
        $id = $this->crearOrden(['actividad' => 4]);

        $this->guardarEdicion([$id => ['actividad' => '0']]);

        $historial = DB::table('ordenes_produccion_radicados_historial')->where('id_orden_produccion', $id)->get();
        $this->assertCount(1, $historial);
        $this->assertSame(0, (int) json_decode($historial[0]->descripcion)->actividad);
    }

    /* ---------------------------------------------------------------- */
    /* Editar sin cambiar de actividad                                   */
    /* ---------------------------------------------------------------- */

    #[DataProvider('actividadesDePlanta')]
    public function test_en_troquelado_ensamble_silicona_y_calidad_se_editan_los_datos(int $actividad): void
    {
        $id = $this->crearOrden(['actividad' => $actividad]);

        $respuesta = $this->guardarEdicion([$id => ['descripcion' => 'VENTANA CORREDIZA', 'orden_produccion' => 'OP-EDITADA', 'largo' => 1500]]);

        $this->assertSame('success', $respuesta['Tipo'], $respuesta['Respuesta']);
        $op = $this->orden($id);
        $this->assertSame('VENTANA CORREDIZA', $op->descripcion);
        $this->assertSame('OP-EDITADA', $op->orden_produccion);
        $this->assertEquals(1500, $op->largo);
        $this->assertSame($actividad, (int) $op->actividad);
    }

    public function test_editar_sin_anular_no_toca_los_controles(): void
    {
        $id = $this->crearOrden(['actividad' => 4, 'estado_corte' => 2]);
        $this->fijarControl('corte', 1);

        $this->guardarEdicion([$id => ['descripcion' => 'OTRA']]);

        $this->assertSame(1, $this->estadoControl('corte'));
    }

    #[DataProvider('cambiosNoPermitidos')]
    public function test_en_troquelado_ensamble_silicona_y_calidad_no_se_cambia_a_otra_actividad(int $actividad, string $destino): void
    {
        $id = $this->crearOrden(['actividad' => $actividad, 'descripcion' => 'ORIGINAL']);

        $respuesta = $this->guardarEdicion([$id => ['actividad' => $destino, 'descripcion' => 'CAMBIADA']]);

        $this->assertSame('warning', $respuesta['Tipo']);
        $this->assertStringContainsString('solo se puede anular', $respuesta['Respuesta']);
        $op = $this->orden($id);
        $this->assertSame($actividad, (int) $op->actividad);
        $this->assertSame('ORIGINAL', $op->descripcion, 'una orden rechazada no guarda ningún cambio');
    }

    public static function cambiosNoPermitidos(): array
    {
        return [
            'troquelado a pintura' => [3, '1'],
            'troquelado a corte' => [3, '2'],
            'ensamble a material' => [4, '11'],
            'ensamble a calidad' => [4, '9'],
            'silicona a inox' => [7, '12'],
            'calidad a despacho' => [9, '6'],
            'calidad a ensamble' => [9, '4'],
        ];
    }

    public function test_en_corte_se_sigue_pudiendo_cambiar_a_material(): void
    {
        $id = $this->crearOrden(['actividad' => 2]);

        $respuesta = $this->guardarEdicion([$id => ['actividad' => '11']]);

        $this->assertSame('success', $respuesta['Tipo'], $respuesta['Respuesta']);
        $this->assertSame(11, (int) $this->orden($id)->actividad);
    }

    /* ---------------------------------------------------------------- */
    /* Reactivar                                                         */
    /* ---------------------------------------------------------------- */

    public function test_reactivar_a_corte_reabre_el_control_finalizado_en_proceso(): void
    {
        $id = $this->crearOrden(['actividad' => 2, 'estado_corte' => null]);
        $this->guardarEdicion([$id => ['actividad' => '0']]);
        $this->assertSame(3, $this->estadoControl('corte'));

        $respuesta = $this->guardarEdicion([$id => ['actividad' => '2']]);

        $this->assertSame('success', $respuesta['Tipo'], $respuesta['Respuesta']);
        $this->assertSame(2, (int) $this->orden($id)->actividad);
        $this->assertSame(2, $this->estadoControl('corte'), 'Finalizado debe volver a En proceso, no a Creado');
    }

    public function test_reactivar_con_otras_ya_cortadas_reabre_en_proceso(): void
    {
        $this->crearOrden(['actividad' => 3, 'estado_corte' => 2]);
        $id = $this->crearOrden(['actividad' => 2, 'estado_corte' => null]);
        $this->guardarEdicion([$id => ['actividad' => '0']]);

        $this->guardarEdicion([$id => ['actividad' => '2']]);

        $this->assertSame(2, $this->estadoControl('corte'));
    }

    public function test_reactivar_en_un_control_que_no_estaba_finalizado_lo_deja_creado(): void
    {
        $this->crearOrden(['actividad' => 2, 'estado_corte' => null]);
        $id = $this->crearOrden(['actividad' => 0, 'estado_corte' => null]);
        $this->fijarControl('corte', 1);

        $this->guardarEdicion([$id => ['actividad' => '2']]);

        $this->assertSame(1, $this->estadoControl('corte'));
    }

    #[DataProvider('actividadesDePlanta')]
    public function test_se_puede_reactivar_a_troquelado_ensamble_silicona_y_calidad(int $actividad, string $proceso): void
    {
        $id = $this->crearOrden(['actividad' => 0, 'estado_corte' => 2, 'origen' => 2]);
        $this->fijarControl($proceso, 3);

        $respuesta = $this->guardarEdicion([$id => ['actividad' => (string) $actividad]]);

        $this->assertSame('success', $respuesta['Tipo'], $respuesta['Respuesta']);
        $this->assertSame($actividad, (int) $this->orden($id)->actividad);
        $this->assertSame(2, $this->estadoControl($proceso));
    }

    public function test_reactivar_a_ensamble_sin_corte_reabre_tambien_el_control_de_corte(): void
    {
        $id = $this->crearOrden(['actividad' => 0, 'estado_corte' => null]);
        $this->fijarControl('corte', 3);

        $this->guardarEdicion([$id => ['actividad' => '4']]);

        $this->assertSame(4, (int) $this->orden($id)->actividad);
        $this->assertSame(2, $this->estadoControl('corte'));
    }

    #[DataProvider('reactivacionesBloqueadas')]
    public function test_no_se_reactiva_a_un_proceso_ya_terminado(string $destino, array $estados, string $motivo): void
    {
        $id = $this->crearOrden(array_merge(['actividad' => 0], $estados));

        $respuesta = $this->guardarEdicion([$id => ['actividad' => $destino]]);

        $this->assertSame('warning', $respuesta['Tipo']);
        $this->assertStringContainsString($motivo, $respuesta['Respuesta']);
        $this->assertSame(0, (int) $this->orden($id)->actividad);
    }

    public static function reactivacionesBloqueadas(): array
    {
        return [
            'corte ya cortado' => ['2', ['estado_corte' => 2], 'ya finalizó corte'],
            'corte con ensamble terminado' => ['2', ['estado_ensamble' => 2], 'ya finalizó ensamble'],
            'troquelado ya troquelado' => ['3', ['estado_corte' => 2, 'estado_troquelado' => 2], 'ya finalizó troquelado'],
            'troquelado con calidad terminada' => ['3', ['estado_calidad' => 2], 'ya finalizó calidad'],
            'ensamble ya ensamblado' => ['4', ['estado_ensamble' => 2], 'ya finalizó ensamble'],
            'ensamble con silicona terminada' => ['4', ['estado_silicona' => 2], 'ya finalizó silicona'],
            'silicona ya terminada' => ['7', ['estado_silicona' => 2], 'ya finalizó silicona'],
            'calidad ya terminada' => ['9', ['estado_calidad' => 2], 'ya finalizó calidad'],
            'despachada' => ['4', ['estado_despacho' => 2], 'ya fue despachada'],
            'a despacho' => ['6', [], 'no puede pasar de Anulado'],
        ];
    }

    public function test_reactivar_si_esta_permitido_cuando_solo_terminaron_procesos_anteriores(): void
    {
        $id = $this->crearOrden(['actividad' => 0, 'estado_corte' => 2, 'estado_troquelado' => 2]);

        $respuesta = $this->guardarEdicion([$id => ['actividad' => '4']]);

        $this->assertSame('success', $respuesta['Tipo'], $respuesta['Respuesta']);
        $this->assertSame(4, (int) $this->orden($id)->actividad);
    }

    public function test_no_se_reactiva_en_un_radicado_anulado(): void
    {
        DB::table('radicaciones')->where('id', self::RADICADO)->update(['estado' => 6]);
        $id = $this->crearOrden(['actividad' => 0]);

        $respuesta = $this->guardarEdicion([$id => ['actividad' => '2']]);

        $this->assertStringContainsString('su radicado está anulado', $respuesta['Respuesta']);
        $this->assertSame(0, (int) $this->orden($id)->actividad);
    }

    public function test_reactivar_en_un_radicado_despachado_lo_devuelve_a_planta(): void
    {
        DB::table('radicaciones')->where('id', self::RADICADO)->update(['estado' => 11]);
        $this->crearOrden(['actividad' => 13, 'estado_despacho' => 2]);
        $id = $this->crearOrden(['actividad' => 0, 'estado_corte' => null]);

        $this->guardarEdicion([$id => ['actividad' => '2']]);

        $this->assertSame(9, (int) DB::table('radicaciones')->where('id', self::RADICADO)->value('estado'));
        $this->assertSame(1, (int) DB::table('control_despachos')->where('id_radicado', self::RADICADO)->value('estado'));
    }

    public function test_anular_la_ultima_pendiente_de_un_radicado_en_planta_lo_despacha(): void
    {
        $this->crearOrden(['actividad' => 13, 'estado_despacho' => 2]);
        $id = $this->crearOrden(['actividad' => 9, 'estado_despacho' => null]);

        $this->guardarEdicion([$id => ['actividad' => '0']]);

        $this->assertSame(11, (int) DB::table('radicaciones')->where('id', self::RADICADO)->value('estado'));
    }

    /* ---------------------------------------------------------------- */
    /* Recálculo de controles                                            */
    /* ---------------------------------------------------------------- */

    public function test_ensamble_con_devolucion_deja_el_control_en_devolucion(): void
    {
        $this->crearOrden(['actividad' => 4, 'estado_ensamble' => 3]);
        $id = $this->crearOrden(['actividad' => 4, 'estado_ensamble' => 1]);

        $this->guardarEdicion([$id => ['actividad' => '0']]);

        $this->assertSame(4, $this->estadoControl('ensamble'));
    }

    public function test_devolucion_en_corte_no_cuenta_como_finalizado(): void
    {
        $this->crearOrden(['actividad' => 2, 'estado_corte' => 3]);
        $id = $this->crearOrden(['actividad' => 2, 'estado_corte' => null]);

        $this->guardarEdicion([$id => ['actividad' => '0']]);

        $this->assertSame(1, $this->estadoControl('corte'));
    }

    public function test_silicona_solo_cuenta_las_ordenes_de_origen_2(): void
    {
        $this->crearOrden(['actividad' => 7, 'estado_silicona' => null, 'origen' => 1]);
        $this->crearOrden(['actividad' => 9, 'estado_silicona' => 2, 'origen' => 2]);
        $id = $this->crearOrden(['actividad' => 7, 'estado_silicona' => 1, 'origen' => 2]);

        $this->guardarEdicion([$id => ['actividad' => '0']]);

        $this->assertSame(3, $this->estadoControl('silicona'));
    }

    public function test_anular_todas_las_ordenes_finaliza_todos_los_controles(): void
    {
        $a = $this->crearOrden(['actividad' => 2]);
        $b = $this->crearOrden(['actividad' => 4]);

        $this->guardarEdicion([$a => ['actividad' => '0'], $b => ['actividad' => '0']]);

        foreach (self::CONTROLES as $proceso) {
            $this->assertSame(3, $this->estadoControl($proceso), "control_$proceso");
        }
    }

    public function test_las_ordenes_sin_numero_no_cuentan_para_el_control(): void
    {
        $this->crearOrden(['actividad' => 2, 'orden_produccion' => null, 'estado_corte' => null]);
        $id = $this->crearOrden(['actividad' => 2, 'estado_corte' => null]);

        $this->guardarEdicion([$id => ['actividad' => '0']]);

        $this->assertSame(3, $this->estadoControl('corte'));
    }

    public function test_un_lote_mixto_guarda_las_validas_y_reporta_las_rechazadas(): void
    {
        $valida = $this->crearOrden(['actividad' => 4]);
        $rechazada = $this->crearOrden(['actividad' => 4, 'orden_produccion' => 'OP-RECHAZADA']);

        $respuesta = $this->guardarEdicion([$valida => ['actividad' => '0'], $rechazada => ['actividad' => '1']]);

        $this->assertSame('warning', $respuesta['Tipo']);
        $this->assertStringContainsString('Se actualizaron 1 órdenes y 1 presentaron error', $respuesta['Respuesta']);
        $this->assertStringContainsString('OP OP-RECHAZADA', $respuesta['Respuesta']);
        $this->assertSame(0, (int) $this->orden($valida)->actividad);
        $this->assertSame(4, (int) $this->orden($rechazada)->actividad);
    }

    /* ---------------------------------------------------------------- */
    /* Importación sin número de OP                                       */
    /* ---------------------------------------------------------------- */

    #[DataProvider('ordenesVacias')]
    public function test_la_importacion_se_rechaza_si_una_fila_no_trae_op($ordenVacia): void
    {
        $datos = ['datos_importados' => [
            ['orden_produccion' => 'OP-BUENA', 'n_obra' => '1234'],
            ['orden_produccion' => $ordenVacia, 'n_obra' => '5678'],
        ]];
        $request = Request::create('/GuardarDatosImportados', 'POST', ['data' => json_encode($datos)]);

        $respuesta = json_decode(app(BaseOrdenesProduccionController::class)->GuardarDatosImportados($request), true);
        DB::rollBack();

        $this->assertSame('error', $respuesta['Tipo']);
        $this->assertStringContainsString('sin número de orden de producción (obra 5678)', $respuesta['Respuesta']);
        $this->assertSame(0, DB::table('ordenes_produccion_radicados')->count());
    }

    public static function ordenesVacias(): array
    {
        return ['null' => [null], 'vacía' => [''], 'solo espacios' => ['   ']];
    }

    /* ---------------------------------------------------------------- */
    /* Comando de limpieza                                                */
    /* ---------------------------------------------------------------- */

    public function test_el_comando_borra_solo_las_ordenes_sin_numero_y_sin_referencias(): void
    {
        $basura = $this->crearOrden(['orden_produccion' => null, 'estado' => 1]);
        $referenciada = $this->crearOrden(['orden_produccion' => null]);
        $enCalidad = $this->crearOrden(['orden_produccion' => null]);
        $buena = $this->crearOrden();
        DB::table('ordenes_produccion_corte')->insert(['id_orden_produccion' => $referenciada]);
        DB::table('ordenes_produccion_calidad')->insert(['id_orden_produccion' => $enCalidad]);

        $codigo = Artisan::call('ordenes-produccion:limpiar-sin-orden');

        $this->assertSame(0, $codigo);
        $this->assertNull($this->orden($basura));
        $this->assertNotNull($this->orden($referenciada));
        $this->assertNotNull($this->orden($enCalidad));
        $this->assertNotNull($this->orden($buena));
        $this->assertStringContainsString('Borradas: 1', Artisan::output());
    }

    public function test_el_comando_ignora_ordenes_produccion_adjuntos_porque_guarda_ids_de_detalles(): void
    {
        $basura = $this->crearOrden(['orden_produccion' => null]);
        // Adjunto general de Ingenierías: su id_orden_produccion es un radicaciones_items_detalles.id que coincide por número
        DB::table('ordenes_produccion_adjuntos')->insert(['id_orden_produccion' => $basura, 'nombre' => 'PLANO']);

        Artisan::call('ordenes-produccion:limpiar-sin-orden');

        $this->assertNull($this->orden($basura));
        $this->assertSame(1, DB::table('ordenes_produccion_adjuntos')->count(), 'el adjunto no se toca');
    }

    public function test_el_comando_en_dry_run_no_borra_nada(): void
    {
        $this->crearOrden(['orden_produccion' => null]);
        $this->crearOrden(['orden_produccion' => null]);

        Artisan::call('ordenes-produccion:limpiar-sin-orden', ['--dry-run' => true]);

        $this->assertSame(2, DB::table('ordenes_produccion_radicados')->count());
        $this->assertStringContainsString('Se borrarían: 2', Artisan::output());
    }

    public function test_el_comando_no_toca_las_ordenes_con_numero_vacio(): void
    {
        $vacia = $this->crearOrden(['orden_produccion' => '']);

        Artisan::call('ordenes-produccion:limpiar-sin-orden');

        $this->assertNotNull($this->orden($vacia));
    }
}
