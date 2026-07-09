<?php

namespace Tests\Feature;

use App\Services\Reportes\SincronizadorReportes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PDO;
use Tests\TestCase;

/**
 * Pruebas del comando reportes:sincronizar sobre una base de datos MySQL
 * dedicada (skala_reportes_test, ver phpunit.xml). El esquema de las tablas
 * de origen se crea desde tests/fixtures/reportes_tablas_origen.sql (dump
 * real con mysqldump --no-data) y las tablas de reportes desde sus migraciones.
 */
class SincronizarReportesTest extends TestCase
{
    private const BD_PRUEBAS = 'skala_reportes_test';

    private static bool $esquemaCreado = false;

    protected function setUp(): void
    {
        parent::setUp();

        // Salvaguarda: jamás ejecutar contra una base distinta a la de pruebas.
        if (config('database.connections.mysql.database') !== self::BD_PRUEBAS) {
            $this->fail('Las pruebas solo pueden correr contra ' . self::BD_PRUEBAS);
        }

        if (!self::$esquemaCreado) {
            $this->crearEsquema();
            self::$esquemaCreado = true;
        }

        $this->vaciarTablas();
        $this->sembrarDatosBase();
    }

    /* ---------------------------------------------------------------- */
    /* Infraestructura                                                   */
    /* ---------------------------------------------------------------- */

    private function crearEsquema(): void
    {
        $config = config('database.connections.mysql');
        $pdo = new PDO(
            "mysql:host={$config['host']};port={$config['port']}",
            $config['username'],
            $config['password']
        );
        $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . self::BD_PRUEBAS
            . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        DB::purge('mysql');

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        foreach (DB::select('SHOW TABLES') as $fila) {
            $tabla = array_values((array) $fila)[0];
            DB::statement("DROP TABLE IF EXISTS `{$tabla}`");
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Tablas de origen (dump real de estructura).
        $sql = file_get_contents(base_path('tests/fixtures/reportes_tablas_origen.sql'));
        foreach (array_filter(array_map('trim', explode(";\n", $sql))) as $sentencia) {
            DB::unprepared($sentencia . ';');
        }

        // Tablas de reportes + índices (mismas migraciones de producción).
        (require base_path('database/migrations/2026_07_09_100000_create_reportes_produccion_tables.php'))->up();
        (require base_path('database/migrations/2026_07_09_100001_add_indexes_for_reportes_produccion.php'))->up();
    }

    private function vaciarTablas(): void
    {
        foreach (DB::select('SHOW TABLES') as $fila) {
            $tabla = array_values((array) $fila)[0];
            DB::table($tabla)->truncate();
        }
    }

    /**
     * Escenario mínimo coherente: un contrato con obra/ciudad/cliente, una
     * radicación pendiente de ingeniería, una orden de producción con corte
     * (2 cortadores), troquelado, ensamble, despacho, una novedad y pintura.
     */
    private function sembrarDatosBase(): void
    {
        $hace1h = now()->subHour()->format('Y-m-d H:i:s');

        DB::table('users')->insert([
            ['id' => 501, 'name' => 'CORTADOR UNO', 'email' => 'u1@test.co', 'password' => 'x', 'created_at' => $hace1h, 'updated_at' => $hace1h],
            ['id' => 502, 'name' => 'CORTADOR DOS', 'email' => 'u2@test.co', 'password' => 'x', 'created_at' => $hace1h, 'updated_at' => $hace1h],
        ]);
        DB::table('obras')->insert(['id' => 11, 'nombre' => 'OBRA TEST']);
        DB::table('municipios')->insert(['id_municipio' => 21, 'municipio' => 'BOGOTA']);
        DB::table('lineas')->insert(['id' => 31, 'descripcion' => 'LINEA TEST']);
        DB::table('lineas_ingenieria')->insert(['id' => 1, 'codigo' => 'V', 'descripcion' => 'VENTANERIA']);
        DB::table('terceros')->insert(['id' => 41, 'identificacion' => '900123', 'nombreCompletoBusqueda' => 'CLIENTE TEST']);
        DB::table('contratos')->insert([
            'id' => 51, 'consecutivo' => 'CT-51', 'idObra' => 11, 'idMunicipio' => 21,
            'idLinea' => 31, 'idCliente' => 41, 'idUsuarioCrea' => 501, 'postVenta' => 0,
            'estado' => '1', 'fechaCrea' => $hace1h, 'fechaInicio' => '2026-01-01',
            'created_at' => $hace1h, 'updated_at' => $hace1h,
        ]);
        DB::table('contratos_lines')->insert([
            'id' => 61, 'idContrato' => 51, 'estado' => 1, 'campo20' => '1000',
            'porcentaje_descuento' => 10, 'created_at' => $hace1h, 'updated_at' => $hace1h,
        ]);
        DB::table('contratos_totales')->insert([
            'id' => 71, 'idContrato' => 51, 'porcentaje_administracion' => 5,
            'porcentaje_imprevistos' => 2, 'porcentaje_utilidad' => 3,
            'porcentaje_iva' => '19', 'sub_total_2' => '1500',
            'created_at' => $hace1h, 'updated_at' => $hace1h,
        ]);
        DB::table('radicaciones')->insert([
            'id' => 81, 'consecutivo' => 'RAD-81', 'idContrato' => 51, 'idTipo' => 1,
            'estado' => 1, 'enviado' => 1, 'idLineaIng' => 1, 'area_radicado' => 12.5,
            'fecha_hora_programacion' => null, 'fecha_ok_ingenieria' => '2026-07-01',
            'valor_radicado_total' => '2000', 'created_at' => $hace1h, 'updated_at' => $hace1h,
        ]);
        DB::table('radicaciones_items')->insert(['id' => 91, 'idRadicacion' => 81, 'idItemContrato' => 61]);
        DB::table('ordenes_produccion_radicados')->insert([
            'id' => 101, 'id_item_radicado' => 91, 'id_radicado' => 81, 'id_contrato' => 51,
            'numero_estructura' => 5, 'orden_produccion' => 'OP-100', 'estado' => '2',
            'actividad' => '13', 'estado_despacho' => '2', 'estado_corte' => '2',
            'estado_ensamble' => '2', 'estado_troquelado' => '1', 'estado_pintura' => '1',
            'area' => '2.5', 'largo' => '1.2', 'alto' => '2.0', 'cantidad_estructuras' => 2,
            'cantidad_perfiles_total' => 40, 'color_aluminio' => 'NEGRO',
            'created_at' => '2026-02-01 10:00:00', 'updated_at' => $hace1h,
        ]);
        DB::table('ordenes_produccion_corte')->insert([
            'id' => 111, 'id_orden_produccion' => 101, 'ids_cortadores' => '501,502',
            'total_cortes' => 100, 'created_at' => '2026-02-02 08:00:00', 'updated_at' => $hace1h,
        ]);
        DB::table('ordenes_produccion_ensamble')->insert([
            'id' => 121, 'id_orden_produccion' => 101, 'ids_ensambladores' => '501',
            'created_at' => '2026-02-03 08:00:00', 'updated_at' => $hace1h,
        ]);
        DB::table('ordenes_produccion_troquelado')->insert([
            'id' => 131, 'id_orden_produccion' => 101, 'ids_troqueladores' => '502',
            'total_piezas' => 50, 'created_at' => '2026-02-04 08:00:00', 'updated_at' => $hace1h,
        ]);
        DB::table('ordenes_produccion_despachos')->insert([
            'id' => 141, 'id_orden_produccion' => 101, 'numero_remision' => 'REM-1',
            'created_at' => $hace1h, 'updated_at' => $hace1h,
        ]);
        DB::table('ordenes_produccion_radicados_novedades')->insert([
            'id' => 151, 'id_orden_produccion' => 101, 'proceso' => '1', 'estado' => '1',
            'descripcion' => 'novedad de prueba', 'fecha' => $hace1h,
            'id_usuario_crea' => 501, 'created_at' => $hace1h, 'updated_at' => $hace1h,
        ]);
        DB::table('control_pintura')->insert([
            'id' => 161, 'consecutivo' => 'CP-161', 'created_at' => $hace1h, 'updated_at' => $hace1h,
        ]);
        DB::table('control_pintura_lines')->insert([
            'id' => 171, 'id_control_pintura' => 161, 'id_radicado' => 81,
            'acabado_requerido' => 'BLANCO', 'cantidad_alistada' => '10', 'm2_total' => '5.5',
            'created_at' => '2026-02-05 08:00:00', 'updated_at' => $hace1h,
        ]);
    }

    private function sincronizar(array $opciones = []): int
    {
        return $this->artisan('reportes:sincronizar', $opciones)->run();
    }

    /* ---------------------------------------------------------------- */
    /* Pruebas                                                           */
    /* ---------------------------------------------------------------- */

    public function test_carga_full_crea_los_registros_de_todos_los_reportes(): void
    {
        $this->assertSame(0, $this->sincronizar(['--full' => true]));

        $this->assertDatabaseCount('reporte_base_ordenes_produccion', 1);
        $this->assertDatabaseCount('reporte_contratos', 1);
        $this->assertDatabaseCount('reporte_m2_pendientes_programar_ingenieria', 1);
        $this->assertDatabaseCount('reporte_ordenes_produccion_corte', 2);
        $this->assertDatabaseCount('reporte_ordenes_produccion_ensamble', 1);
        $this->assertDatabaseCount('reporte_ordenes_produccion_troquelado', 1);
        $this->assertDatabaseCount('reporte_ordenes_produccion_novedades', 1);
        $this->assertDatabaseCount('reporte_ordenes_produccion_pintura', 1);

        $base = DB::table('reporte_base_ordenes_produccion')->first();
        $this->assertSame(101, $base->id_orden_produccion);
        $this->assertSame('OP-100', $base->orden_produccion);
        $this->assertSame('REM-1', $base->remisiones);
        $this->assertSame('DESPACHADO', $base->actividad);
        $this->assertSame('FINALIZADO', $base->estado_corte);
        $this->assertEqualsWithDelta(5.0, $base->area_total, 0.0001); // 2.5 * 2

        $contrato = DB::table('reporte_contratos')->first();
        $this->assertSame(51, $contrato->id_contrato);
        $this->assertEqualsWithDelta(1000.0, $contrato->total_base, 0.01);
        $this->assertEqualsWithDelta(100.0, $contrato->total_descuento, 0.01);   // 1000*10%
        $this->assertEqualsWithDelta(50.0, $contrato->monto_administracion, 0.01); // 1000*5%
        $this->assertEqualsWithDelta(2000.0, $contrato->total_radicado, 0.01);
        $this->assertSame(1, $contrato->cantidad_items);

        $m2 = DB::table('reporte_m2_pendientes_programar_ingenieria')->first();
        $this->assertSame(1, $m2->id_linea_ingenieria);
        $this->assertSame(1, $m2->total_radicados_pendientes_programar_ing);
        $this->assertEqualsWithDelta(12.5, $m2->m2_pendientes_programar_ing, 0.01);

        // Corte: 2 cortadores en la lista '501,502' -> total repartido entre 2.
        $corte = DB::table('reporte_ordenes_produccion_corte')
            ->where('id_usuario_cortador', 501)->first();
        $this->assertSame('CORTADOR UNO', $corte->cortador);
        $this->assertEqualsWithDelta(50.0, $corte->cant_perfiles_cortados, 0.0001); // 100/2
        $this->assertEqualsWithDelta(2.5, $corte->area, 0.0001);                    // 2*2.5/2

        $pintura = DB::table('reporte_ordenes_produccion_pintura')->first();
        $this->assertSame('BLANCO', $pintura->acabado);
        $this->assertSame('EN PROCESO', $pintura->estado_pintura);
    }

    public function test_incremental_detecta_registro_nuevo(): void
    {
        $this->sincronizar(['--full' => true]);

        DB::table('ordenes_produccion_radicados')->insert([
            'id' => 102, 'id_radicado' => 81, 'id_contrato' => 51,
            'orden_produccion' => 'OP-200', 'estado' => '2', 'actividad' => '2',
            'area' => '1.0', 'cantidad_estructuras' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->assertSame(0, $this->sincronizar());

        $this->assertDatabaseHas('reporte_base_ordenes_produccion', [
            'id_orden_produccion' => 102, 'orden_produccion' => 'OP-200', 'actividad' => 'CORTE',
        ]);
        $this->assertDatabaseCount('reporte_base_ordenes_produccion', 2);
    }

    public function test_incremental_actualiza_sin_duplicar_e_idempotente(): void
    {
        $this->sincronizar(['--full' => true]);

        DB::table('ordenes_produccion_radicados')->where('id', 101)
            ->update(['estado_corte' => '3', 'updated_at' => now()]);

        $this->assertSame(0, $this->sincronizar());
        $this->assertSame(0, $this->sincronizar()); // repetida: idempotente

        $this->assertDatabaseCount('reporte_ordenes_produccion_corte', 2);
        $this->assertSame(
            ['DEVOLUCIÓN', 'DEVOLUCIÓN'],
            DB::table('reporte_ordenes_produccion_corte')->pluck('estado_corte')->all()
        );
        $this->assertDatabaseHas('reporte_base_ordenes_produccion', [
            'id_orden_produccion' => 101, 'estado_corte' => 'DEVOLUCIÓN',
        ]);
    }

    public function test_elimina_registro_que_deja_de_cumplir_los_filtros(): void
    {
        $this->sincronizar(['--full' => true]);
        $this->assertDatabaseCount('reporte_base_ordenes_produccion', 1);

        // La vista base exige opr.estado = 2: al anular la orden debe salir del reporte.
        DB::table('ordenes_produccion_radicados')->where('id', 101)
            ->update(['estado' => '0', 'updated_at' => now()]);

        $this->assertSame(0, $this->sincronizar());

        $this->assertDatabaseCount('reporte_base_ordenes_produccion', 0);
    }

    public function test_cambio_de_usuario_elimina_la_fila_del_cortador_retirado(): void
    {
        $this->sincronizar(['--full' => true]);
        $this->assertDatabaseCount('reporte_ordenes_produccion_corte', 2);

        DB::table('ordenes_produccion_corte')->where('id', 111)
            ->update(['ids_cortadores' => '501', 'updated_at' => now()]);

        $this->assertSame(0, $this->sincronizar());

        $this->assertDatabaseCount('reporte_ordenes_produccion_corte', 1);
        $corte = DB::table('reporte_ordenes_produccion_corte')->first();
        $this->assertSame(501, $corte->id_usuario_cortador);
        // Ya no se reparte entre 2: el total de cortes queda completo para 501.
        $this->assertEqualsWithDelta(100.0, $corte->cant_perfiles_cortados, 0.0001);
    }

    public function test_cambio_de_agrupacion_en_pintura_reemplaza_el_acabado(): void
    {
        $this->sincronizar(['--full' => true]);

        DB::table('control_pintura_lines')->where('id', 171)
            ->update(['acabado_requerido' => 'NEGRO MATE', 'updated_at' => now()]);

        $this->assertSame(0, $this->sincronizar());

        $this->assertDatabaseCount('reporte_ordenes_produccion_pintura', 1);
        $this->assertDatabaseHas('reporte_ordenes_produccion_pintura', [
            'id_radicado' => 81, 'acabado' => 'NEGRO MATE',
        ]);
        $this->assertDatabaseMissing('reporte_ordenes_produccion_pintura', ['acabado' => 'BLANCO']);
    }

    public function test_cambio_de_estado_de_radicacion_saca_el_grupo_del_reporte_m2(): void
    {
        $this->sincronizar(['--full' => true]);
        $this->assertDatabaseCount('reporte_m2_pendientes_programar_ingenieria', 1);

        // Al programarse la radicación deja de estar pendiente.
        DB::table('radicaciones')->where('id', 81)
            ->update(['fecha_hora_programacion' => now(), 'updated_at' => now()]);

        $this->assertSame(0, $this->sincronizar());

        $this->assertDatabaseCount('reporte_m2_pendientes_programar_ingenieria', 0);
    }

    public function test_full_purga_registros_de_origenes_eliminados(): void
    {
        $this->sincronizar(['--full' => true]);
        $this->assertDatabaseCount('reporte_ordenes_produccion_novedades', 1);

        DB::table('ordenes_produccion_radicados_novedades')->where('id', 151)->delete();

        // El incremental no puede ver un id que ya no existe en el origen...
        $this->assertSame(0, $this->sincronizar());
        $this->assertDatabaseCount('reporte_ordenes_produccion_novedades', 1);

        // ...la corrida full (programada a diario) es la que purga huérfanos.
        $this->assertSame(0, $this->sincronizar(['--full' => true]));
        $this->assertDatabaseCount('reporte_ordenes_produccion_novedades', 0);
    }

    public function test_dry_run_no_escribe_en_las_tablas(): void
    {
        $this->assertSame(0, $this->sincronizar(['--full' => true, '--dry-run' => true]));

        $this->assertDatabaseCount('reporte_base_ordenes_produccion', 0);
        $this->assertDatabaseCount('reporte_ordenes_produccion_corte', 0);
        $this->assertSame(0, DB::table('reporte_sincronizaciones')
            ->whereNotNull('ultima_sincronizacion')->count());
    }

    public function test_since_fuerza_la_ventana_de_deteccion(): void
    {
        $this->sincronizar(['--full' => true]);

        // Cambio "viejo": updated_at anterior a la ventana del cursor (-5 min).
        DB::table('ordenes_produccion_radicados')->where('id', 101)
            ->update(['estado_corte' => '3', 'updated_at' => now()->subHours(3)]);

        $this->sincronizar();
        $this->assertDatabaseHas('reporte_base_ordenes_produccion', [
            'id_orden_produccion' => 101, 'estado_corte' => 'FINALIZADO', // no detectado
        ]);

        $this->assertSame(0, $this->sincronizar([
            '--since' => now()->subHours(4)->format('Y-m-d H:i:s'),
        ]));
        $this->assertDatabaseHas('reporte_base_ordenes_produccion', [
            'id_orden_produccion' => 101, 'estado_corte' => 'DEVOLUCIÓN',
        ]);
    }

    public function test_lock_impide_ejecuciones_simultaneas(): void
    {
        $lock = Cache::lock(SincronizadorReportes::LOCK, 60);
        $this->assertTrue($lock->get());

        try {
            $this->assertSame(0, $this->sincronizar(['--full' => true]));
            // No se ejecutó nada: el lock estaba tomado.
            $this->assertDatabaseCount('reporte_base_ordenes_produccion', 0);
        } finally {
            $lock->release();
        }

        $this->assertSame(0, $this->sincronizar(['--full' => true]));
        $this->assertDatabaseCount('reporte_base_ordenes_produccion', 1);
    }

    public function test_recuperacion_despues_de_un_fallo(): void
    {
        $this->sincronizar(['--full' => true]);

        // Provocar un fallo real: la tabla destino de corte desaparece.
        Schema::rename('reporte_ordenes_produccion_corte', 'reporte_corte_respaldo');

        DB::table('ordenes_produccion_corte')->where('id', 111)
            ->update(['total_cortes' => 200, 'updated_at' => now()]);

        $this->assertSame(1, $this->sincronizar()); // termina con error
        $control = DB::table('reporte_sincronizaciones')->where('reporte', 'corte')->first();
        $this->assertSame('fallido', $control->ultimo_estado);

        Schema::rename('reporte_corte_respaldo', 'reporte_ordenes_produccion_corte');

        // El cursor no avanzó con el fallo: la siguiente corrida recupera el
        // cambio pendiente y vuelve a quedar en estado exitoso.
        $this->assertSame(0, $this->sincronizar());
        $control = DB::table('reporte_sincronizaciones')->where('reporte', 'corte')->first();
        $this->assertSame('exitoso', $control->ultimo_estado);

        $corte = DB::table('reporte_ordenes_produccion_corte')
            ->where('id_usuario_cortador', 501)->first();
        $this->assertEqualsWithDelta(100.0, $corte->cant_perfiles_cortados, 0.0001); // 200/2
    }
}
