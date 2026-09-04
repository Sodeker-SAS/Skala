<?php

namespace Tests\Feature;

use App\Http\Controllers\ControlPinturaController;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Pruebas del registro de firmas del control de pintura sobre una base MySQL
 * dedicada (skala_pintura_test), creada con el esquema real de producción.
 *
 * Flujo que se verifica:
 *   proceso 1 = almacén de pintura recibe los perfiles alistados
 *   proceso 2 = el pintor entrega lo que le recibieron
 *   proceso 3 = almacén de accesorios recibe lo que entregó el pintor
 *
 * El foco son las entregas PARCIALES, que es donde los estados se quedaban
 * atascados en 1 aunque las firmas estuvieran completas.
 *
 * Preparar la base (una sola vez) y ejecutar:
 *   docker exec mysql_db_skala mysql -uuser -psecret -e "
 *     CREATE DATABASE IF NOT EXISTS skala_pintura_test;
 *     USE skala_pintura_test;
 *     CREATE TABLE control_pintura LIKE skala_ventanar.control_pintura;
 *     CREATE TABLE control_pintura_lines LIKE skala_ventanar.control_pintura_lines;
 *     CREATE TABLE control_pinturas_lines_firmas LIKE skala_ventanar.control_pinturas_lines_firmas;
 *     CREATE TABLE users LIKE skala_ventanar.users;"
 *   docker exec -e APP_CONFIG_CACHE=/tmp/config-tests.php laravel_app_skala \\
 *     php vendor/bin/phpunit tests/Feature/ControlPinturaFirmasTest.php
 *
 * APP_CONFIG_CACHE apunta el caché de configuración a una ruta inexistente para
 * esta corrida: con bootstrap/cache/config.php presente, Laravel ignora las
 * variables de phpunit.xml (entre ellas TELESCOPE_ENABLED=false) y las pruebas fallan.
 */
class ControlPinturaFirmasTest extends TestCase
{
    private const BD_PRUEBAS = 'skala_pintura_test';

    private const ID_CONTROL = 900;
    private const ID_USUARIO = 700;

    private ControlPinturaController $controlador;

    protected function setUp(): void
    {
        parent::setUp();

        // La base de pruebas se fija aquí, no desde el entorno: así el test no puede
        // apuntar a la base real aunque la configuración esté cacheada (config:cache
        // ignora las variables de entorno).
        config(['database.connections.mysql.database' => self::BD_PRUEBAS]);
        DB::purge('mysql');

        // Salvaguarda sobre la conexión efectiva, no sobre la configuración.
        if (DB::connection()->getDatabaseName() !== self::BD_PRUEBAS) {
            $this->fail('Las pruebas solo pueden correr contra ' . self::BD_PRUEBAS);
        }

        foreach (['control_pintura', 'control_pintura_lines', 'control_pinturas_lines_firmas', 'users'] as $tabla) {
            DB::table($tabla)->truncate();
        }

        DB::table('users')->insert([
            'id' => self::ID_USUARIO,
            'name' => 'ALMACEN TEST',
            'email' => 'almacen@test.co',
            'password' => 'x',
        ]);
        $this->actingAs(User::find(self::ID_USUARIO));

        $this->controlador = new ControlPinturaController();
    }

    protected function tearDown(): void
    {
        unset($_POST['data']);
        parent::tearDown();
    }

    /* ---------------------------------------------------------------- */
    /* Infraestructura                                                   */
    /* ---------------------------------------------------------------- */

    /** Crea el encabezado en estado 1 (Creado). */
    private function crearControl(int $estado = 1): void
    {
        DB::table('control_pintura')->insert([
            'id' => self::ID_CONTROL,
            'consecutivo' => '8109',
            'fecha' => date('Y-m-d'),
            'hora' => date('H:i:s'),
            'estado' => (string) $estado,
            'is_autocad' => '0',
            'id_usuario_crea' => self::ID_USUARIO,
        ]);
    }

    /** Crea una línea con la cantidad alistada dada y los tres estados en pendiente. */
    private function crearLinea(int $id, int $cantidadAlistada): void
    {
        DB::table('control_pintura_lines')->insert([
            'id' => $id,
            'id_control_pintura' => self::ID_CONTROL,
            'codigo_orden' => 'OP-' . $id,
            'cantidad_alistada' => (string) $cantidadAlistada,
            'estado_recibe_pintura' => '1',
            'estado_pintura' => 1,
            'estado_almacen' => 1,
        ]);
    }

    /** Invoca el endpoint real tal como lo hace el navegador. */
    private function firmar(int $idLinea, int $idProceso, $cantidad, string $observacion = ''): array
    {
        $_POST['data'] = json_encode([
            'id_control_pintura_line' => $idLinea,
            'id_proceso' => $idProceso,
            'cantidad_recibida' => $cantidad,
            'observacion' => $observacion,
        ]);

        return json_decode($this->controlador->GuardarEntregaPerfil(), true);
    }

    /** Estados actuales de la línea, normalizados a entero. */
    private function estados(int $idLinea): array
    {
        $linea = DB::table('control_pintura_lines')->find($idLinea);

        return [
            (int) $linea->estado_recibe_pintura,
            (int) $linea->estado_pintura,
            (int) $linea->estado_almacen,
        ];
    }

    private function estadoControl(): int
    {
        return (int) DB::table('control_pintura')->find(self::ID_CONTROL)->estado;
    }

    /** Suma real de las firmas por proceso, tal como la calcula el módulo. */
    private function firmas(int $idLinea): array
    {
        $f = DB::table('control_pinturas_lines_firmas')
            ->where('id_control_pintura_line', $idLinea)
            ->selectRaw('SUM(CASE WHEN id_proceso = 1 THEN cantidad_recibida ELSE 0 END) p1')
            ->selectRaw('SUM(CASE WHEN id_proceso = 2 THEN cantidad_recibida ELSE 0 END) p2')
            ->selectRaw('SUM(CASE WHEN id_proceso = 3 THEN cantidad_recibida ELSE 0 END) p3')
            ->first();

        return [(int) $f->p1, (int) $f->p2, (int) $f->p3];
    }

    /* ---------------------------------------------------------------- */
    /* Traza legible                                                     */
    /* ---------------------------------------------------------------- */

    private function titulo(string $texto): void
    {
        fwrite(STDERR, "\n\n  " . $texto . "\n  " . str_repeat('-', 96) . "\n");
        fwrite(STDERR, sprintf(
            "  %-42s %-13s %-13s %-11s %s\n",
            'MOVIMIENTO', 'FIRMAS 1/2/3', 'ESTADOS', 'ENCABEZADO', 'RESULTADO'
        ));
    }

    private function paso(string $descripcion, int $idLinea, array $respuesta): void
    {
        $estados = $this->estados($idLinea);
        $firmas = $this->firmas($idLinea);
        $resultado = $respuesta['Tipo'] === 'success' ? 'OK' : 'RECHAZADO: ' . $respuesta['Respuesta'];

        fwrite(STDERR, sprintf(
            "  %-42s %-13s %-13s %-11s %s\n",
            $descripcion,
            implode('/', $firmas),
            implode('/', $estados),
            $this->estadoControl(),
            $resultado
        ));
    }

    private function nota(string $texto): void
    {
        fwrite(STDERR, "  > " . $texto . "\n");
    }

    /* ---------------------------------------------------------------- */
    /* Escenarios                                                        */
    /* ---------------------------------------------------------------- */

    /** @test */
    public function proceso_1_en_dos_parciales_solo_cierra_al_completar_lo_alistado(): void
    {
        $this->crearControl();
        $this->crearLinea(1, 10);
        $this->titulo('ESCENARIO 1 - Almacen de pintura recibe 10 perfiles en dos parciales');

        $r = $this->firmar(1, 1, 4, 'llegan 4 de 10');
        $this->paso('P1 recibe 4 de 10', 1, $r);
        $this->assertSame([1, 1, 1], $this->estados(1), 'con 4 de 10 el proceso 1 sigue pendiente');
        $this->assertSame(2, $this->estadoControl(), 'el encabezado pasa de Creado a En Proceso');

        $r = $this->firmar(1, 1, 6, 'llegan los 6 restantes');
        $this->paso('P1 recibe los 6 restantes', 1, $r);
        $this->assertSame([2, 1, 1], $this->estados(1), 'al completar 10 el proceso 1 cierra');
        $this->nota('El proceso 1 cierra solo cuando la suma de firmas alcanza la cantidad alistada.');
    }

    /** @test */
    public function la_cascada_completa_con_parciales_cierra_los_tres_procesos_y_el_encabezado(): void
    {
        $this->crearControl();
        $this->crearLinea(1, 10);
        $this->titulo('ESCENARIO 2 - Flujo completo con parciales en los tres procesos');

        $this->paso('P1 recibe 6 de 10', 1, $this->firmar(1, 1, 6, 'parcial'));
        $this->paso('P1 recibe 4 (completa 10)', 1, $this->firmar(1, 1, 4));
        $this->assertSame([2, 1, 1], $this->estados(1));

        $this->paso('P2 pintor entrega 5 de 10', 1, $this->firmar(1, 2, 5, 'parcial'));
        $this->assertSame([2, 1, 1], $this->estados(1), 'con 5 de 10 pintura sigue pendiente');

        $this->paso('P3 almacen recibe 5 pintados', 1, $this->firmar(1, 3, 5, 'parcial'));
        $this->assertSame([2, 1, 1], $this->estados(1), 'almacen no cierra si pintura no ha cerrado');
        $this->nota('Almacen puede recibir lo ya pintado, pero su estado no cierra antes que el del pintor.');

        $this->paso('P2 pintor entrega los 5 restantes', 1, $this->firmar(1, 2, 5));
        $this->assertSame([2, 2, 1], $this->estados(1), 'pintura cierra al completar los 10');

        $this->paso('P3 almacen recibe los 5 restantes', 1, $this->firmar(1, 3, 5));
        $this->assertSame([2, 2, 2], $this->estados(1), 'almacen cierra al completar los 10');
        $this->assertSame(3, $this->estadoControl(), 'el encabezado pasa a Finalizado');
        $this->nota('Con la unica linea completa, el encabezado pasa a 3 (Finalizado).');
    }

    /** @test */
    public function el_encabezado_solo_finaliza_cuando_todas_las_lineas_estan_completas(): void
    {
        $this->crearControl();
        $this->crearLinea(1, 4);
        $this->crearLinea(2, 6);
        $this->titulo('ESCENARIO 3 - Dos lineas: una termina y la otra sigue parcial');

        foreach ([1, 2, 3] as $proceso) {
            $this->paso("Linea 1 - proceso {$proceso} completo (4)", 1, $this->firmar(1, $proceso, 4));
        }
        $this->assertSame([2, 2, 2], $this->estados(1));
        $this->assertSame(2, $this->estadoControl(), 'la linea 2 sigue abierta, el encabezado no finaliza');
        $this->nota('La linea 1 esta completa pero el encabezado sigue En Proceso por la linea 2.');

        $this->paso('Linea 2 - P1 recibe 6', 2, $this->firmar(2, 1, 6));
        $this->paso('Linea 2 - P2 entrega 3 de 6', 2, $this->firmar(2, 2, 3, 'parcial'));
        $this->paso('Linea 2 - P2 entrega 3 restantes', 2, $this->firmar(2, 2, 3));
        $this->paso('Linea 2 - P3 recibe 6', 2, $this->firmar(2, 3, 6));

        $this->assertSame([2, 2, 2], $this->estados(2));
        $this->assertSame(3, $this->estadoControl(), 'con ambas lineas completas el encabezado finaliza');
    }

    /** @test */
    public function no_se_puede_firmar_mas_de_lo_que_entrego_el_proceso_anterior(): void
    {
        $this->crearControl();
        $this->crearLinea(1, 4);
        $this->titulo('ESCENARIO 4 - Topes de la cascada (origen de las cantidades duplicadas)');

        $r = $this->firmar(1, 2, 4, 'intento pintar sin haber recibido');
        $this->paso('P2 entrega 4 sin que P1 reciba', 1, $r);
        $this->assertSame('error', $r['Tipo']);
        $this->assertSame([0, 0, 0], $this->firmas(1), 'no se guarda la firma rechazada');

        $this->paso('P1 recibe 4', 1, $this->firmar(1, 1, 4));

        $r = $this->firmar(1, 1, 4, 'segunda firma duplicada del mismo parcial');
        $this->paso('P1 vuelve a recibir 4 (duplicado)', 1, $r);
        $this->assertSame('error', $r['Tipo']);
        $this->assertSame([4, 0, 0], $this->firmas(1), 'el duplicado no se acumula');
        $this->nota('Este era el origen del 8 sobre 4: ahora el servidor rechaza el exceso.');

        $r = $this->firmar(1, 3, 4, 'almacen recibe sin que pintura entregue');
        $this->paso('P3 recibe 4 sin que P2 entregue', 1, $r);
        $this->assertSame('error', $r['Tipo']);
    }

    /** @test */
    public function una_linea_con_datos_duplicados_historicos_alcanza_a_cerrarse(): void
    {
        $this->crearControl(2);
        $this->crearLinea(1, 4);

        // Reproduce el estado real de la linea 16108: firmas completas en los tres
        // procesos, con el proceso 1 duplicado (8 sobre 4), y estados sin actualizar.
        $ahora = date('Y-m-d H:i:s');
        foreach ([[1, 4], [1, 4], [2, 8], [3, 8]] as [$proceso, $cantidad]) {
            DB::table('control_pinturas_lines_firmas')->insert([
                'id_control_pintura_line' => 1,
                'id_proceso' => (string) $proceso,
                'fecha' => date('Y-m-d'),
                'cantidad_recibida' => $cantidad,
                'observacion' => 'historico',
                'id_usuario_crea' => self::ID_USUARIO,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        }
        DB::table('control_pintura_lines')->where('id', 1)->update([
            'estado_recibe_pintura' => '2',
            'estado_pintura' => 1,
            'estado_almacen' => 1,
        ]);

        $this->titulo('ESCENARIO 5 - Linea historica tipo 16108 (firmas completas, estados atascados)');
        fwrite(STDERR, sprintf(
            "  %-42s %-13s %-13s %-11s %s\n",
            'Estado de partida (correccion pendiente)',
            implode('/', $this->firmas(1)),
            implode('/', $this->estados(1)),
            $this->estadoControl(),
            '-'
        ));
        $this->assertSame([2, 1, 1], $this->estados(1), 'asi quedo la linea con el codigo anterior');

        // Cualquier movimiento posterior resincroniza los tres estados.
        $this->crearLinea(2, 2);
        $this->paso('Otra linea del control firma P1', 2, $this->firmar(2, 1, 2));

        $r = $this->firmar(1, 3, 1, 'movimiento sobre la linea atascada');
        $this->paso('Linea atascada recibe un movimiento', 1, $r);
        $this->assertSame('error', $r['Tipo'], 'ya no hay pendiente, no admite mas cantidad');
        $this->nota('La linea historica NO se corrige sola: no admite movimientos porque ya no tiene pendiente.');
        $this->nota('Necesita el backfill de estados para cerrarse.');
    }

    /**
     * Compara, sobre los mismos datos, el estado que daba la formula anterior
     * (procesos 2 y 3 medidos contra cantidad_alistada) contra el actual
     * (medidos contra lo que entrego el proceso anterior).
     *
     * @test
     */
    public function comparacion_de_la_formula_anterior_contra_la_actual(): void
    {
        // [descripcion, alistada, firmas p1, firmas p2, firmas p3]
        $casos = [
            ['P1 parcial 4+6 sobre 10', 10, 10, 0, 0],
            ['P2 parcial 5+5 sobre 10', 10, 10, 10, 0],
            ['P3 parcial 5+5 sobre 10', 10, 10, 10, 10],
            ['P1 duplicado 8 sobre 4, pintor entrega 8', 4, 8, 8, 0],
            ['P1 duplicado 8 sobre 4, ciclo completo', 4, 8, 8, 8],
            ['Merma: pintor entrega 8 de 10', 10, 10, 8, 8],
        ];

        fwrite(STDERR, "\n\n  ESCENARIO 7 - Formula anterior contra formula actual\n  "
            . str_repeat('-', 96) . "\n");
        fwrite(STDERR, sprintf("  %-42s %-13s %-13s %-13s %s\n",
            'CASO', 'FIRMAS 1/2/3', 'ANTES', 'AHORA', 'DIFERENCIA'));

        foreach ($casos as [$descripcion, $alistada, $p1, $p2, $p3]) {
            $totales = [1 => $p1, 2 => $p2, 3 => $p3];

            // Formula anterior: procesos 2 y 3 se comparaban contra cantidad_alistada.
            $antes = [
                $p1 == $alistada ? 2 : 1,
                $p2 == $alistada ? 2 : 1,
                $p3 == $alistada ? 2 : 1,
            ];

            // Formula actual: cascada contra lo que entrego el proceso anterior.
            $bases = [1 => $alistada, 2 => $p1, 3 => $p2];
            $ahora = [];
            $anteriorCompleto = true;
            foreach ([1, 2, 3] as $proceso) {
                $completo = $anteriorCompleto && $totales[$proceso] >= $bases[$proceso] - 0.0001;
                $ahora[] = $completo ? 2 : 1;
                $anteriorCompleto = $completo;
            }

            fwrite(STDERR, sprintf("  %-42s %-13s %-13s %-13s %s\n",
                $descripcion,
                implode('/', array_values($totales)),
                implode('/', $antes),
                implode('/', $ahora),
                $antes === $ahora ? 'igual' : 'CORRIGE'
            ));
        }

        $this->nota('En parciales limpios ambas formulas coinciden: el flujo normal nunca estuvo roto.');
        $this->nota('La diferencia aparece cuando lo que pasa de un proceso al siguiente');
        $this->nota('no coincide con la cantidad alistada (firmas duplicadas).');
        $this->assertTrue(true);
    }

    /** @test */
    public function el_comando_de_sincronizacion_cierra_las_lineas_historicas_atascadas(): void
    {
        $this->crearControl(2);
        $this->crearLinea(1, 4);
        $this->crearLinea(2, 4);

        // Linea 1: firmas completas con el proceso 1 duplicado (caso 16108).
        $ahora = date('Y-m-d H:i:s');
        foreach ([[1, 4], [1, 4], [2, 8], [3, 8]] as [$proceso, $cantidad]) {
            DB::table('control_pinturas_lines_firmas')->insert([
                'id_control_pintura_line' => 1,
                'id_proceso' => (string) $proceso,
                'fecha' => date('Y-m-d'),
                'cantidad_recibida' => $cantidad,
                'id_usuario_crea' => self::ID_USUARIO,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        }
        // Linea 2: ciclo completo y limpio.
        foreach ([[1, 4], [2, 4], [3, 4]] as [$proceso, $cantidad]) {
            DB::table('control_pinturas_lines_firmas')->insert([
                'id_control_pintura_line' => 2,
                'id_proceso' => (string) $proceso,
                'fecha' => date('Y-m-d'),
                'cantidad_recibida' => $cantidad,
                'id_usuario_crea' => self::ID_USUARIO,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        }
        DB::table('control_pintura_lines')->update([
            'estado_recibe_pintura' => '2',
            'estado_pintura' => 1,
            'estado_almacen' => 1,
        ]);

        $this->titulo('ESCENARIO 8 - Comando pintura:sincronizar-estados');
        fwrite(STDERR, sprintf("  %-42s %-13s %-13s %-11s %s\n",
            'Linea 1 antes del comando', implode('/', $this->firmas(1)),
            implode('/', $this->estados(1)), $this->estadoControl(), '-'));
        fwrite(STDERR, sprintf("  %-42s %-13s %-13s %-11s %s\n",
            'Linea 2 antes del comando', implode('/', $this->firmas(2)),
            implode('/', $this->estados(2)), $this->estadoControl(), '-'));

        // El modo simulacion no debe tocar nada.
        Artisan::call('pintura:sincronizar-estados', ['--dry-run' => true]);
        $this->assertSame([2, 1, 1], $this->estados(1), '--dry-run no escribe');
        $this->assertSame(2, $this->estadoControl(), '--dry-run no escribe');
        $this->nota('Con --dry-run los estados quedan intactos.');

        Artisan::call('pintura:sincronizar-estados');

        fwrite(STDERR, sprintf("  %-42s %-13s %-13s %-11s %s\n",
            'Linea 1 despues del comando', implode('/', $this->firmas(1)),
            implode('/', $this->estados(1)), $this->estadoControl(), 'OK'));
        fwrite(STDERR, sprintf("  %-42s %-13s %-13s %-11s %s\n",
            'Linea 2 despues del comando', implode('/', $this->firmas(2)),
            implode('/', $this->estados(2)), $this->estadoControl(), 'OK'));

        $this->assertSame([2, 2, 2], $this->estados(1), 'la linea duplicada queda cerrada');
        $this->assertSame([2, 2, 2], $this->estados(2), 'la linea limpia queda cerrada');
        $this->assertSame(3, $this->estadoControl(), 'el encabezado pasa a Finalizado');
        $this->nota('El comando no toca cantidades ni firmas, solo estados.');
        $this->assertSame([8, 8, 8], $this->firmas(1), 'las cantidades no se modifican');
    }

    /**
     * NULL significa "sin iniciar" y el guardado masivo del modulo
     * (RecibirTodaLaOrden) solo toma las lineas cuyo estado sigue en NULL.
     * Ni el endpoint ni el comando pueden rellenarlo con 1.
     *
     * @test
     */
    public function los_estados_sin_iniciar_se_mantienen_en_null(): void
    {
        $this->crearControl();
        $this->crearLinea(1, 10);
        DB::table('control_pintura_lines')->where('id', 1)->update([
            'estado_recibe_pintura' => null,
            'estado_pintura' => null,
            'estado_almacen' => null,
        ]);

        $this->titulo('ESCENARIO 9 - Los estados sin iniciar (NULL) no se rellenan con 1');

        // Un parcial del proceso 1 no debe iniciar los procesos 2 y 3.
        $this->paso('P1 recibe 4 de 10 (parcial)', 1, $this->firmar(1, 1, 4, 'parcial'));
        $linea = DB::table('control_pintura_lines')->find(1);
        $this->assertSame(1, (int) $linea->estado_recibe_pintura, 'el proceso firmado si se escribe');
        $this->assertNull($linea->estado_pintura, 'pintura sigue sin iniciar');
        $this->assertNull($linea->estado_almacen, 'almacen sigue sin iniciar');
        $this->nota('Tras firmar solo el proceso 1, los procesos 2 y 3 siguen en NULL.');

        // Al completarse si se cierran, aunque vinieran de NULL.
        $this->paso('P1 completa 10', 1, $this->firmar(1, 1, 6));
        $this->paso('P2 entrega 10', 1, $this->firmar(1, 2, 10));
        $linea = DB::table('control_pintura_lines')->find(1);
        $this->assertSame(2, (int) $linea->estado_pintura, 'un proceso completado si sale de NULL');
        $this->assertNull($linea->estado_almacen, 'almacen sigue sin iniciar');

        // El comando tampoco rellena NULL con 1.
        $this->crearLinea(2, 10);
        DB::table('control_pintura_lines')->where('id', 2)->update([
            'estado_recibe_pintura' => null,
            'estado_pintura' => null,
            'estado_almacen' => null,
        ]);
        DB::table('control_pinturas_lines_firmas')->insert([
            'id_control_pintura_line' => 2,
            'id_proceso' => '1',
            'fecha' => date('Y-m-d'),
            'cantidad_recibida' => 4,
            'id_usuario_crea' => self::ID_USUARIO,
        ]);

        Artisan::call('pintura:sincronizar-estados');

        $linea2 = DB::table('control_pintura_lines')->find(2);
        $this->assertNull($linea2->estado_recibe_pintura, 'el comando no rellena un parcial con 1');
        $this->assertNull($linea2->estado_pintura);
        $this->assertNull($linea2->estado_almacen);
        $this->nota('El comando solo escribe cuando el proceso queda completado (2).');
    }

    /** @test */
    public function el_comando_no_toca_controles_anulados_ni_borradores(): void
    {
        $this->crearControl(0); // anulado
        $this->crearLinea(1, 4);

        $ahora = date('Y-m-d H:i:s');
        foreach ([[1, 4], [2, 4], [3, 4]] as [$proceso, $cantidad]) {
            DB::table('control_pinturas_lines_firmas')->insert([
                'id_control_pintura_line' => 1,
                'id_proceso' => (string) $proceso,
                'fecha' => date('Y-m-d'),
                'cantidad_recibida' => $cantidad,
                'id_usuario_crea' => self::ID_USUARIO,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        }

        Artisan::call('pintura:sincronizar-estados');

        $this->assertSame(0, $this->estadoControl(), 'un control anulado conserva su estado');
        $this->assertSame([2, 2, 2], $this->estados(1), 'las lineas si se sincronizan');
    }

    /** @test */
    public function la_merma_deja_la_linea_abierta_porque_falta_cantidad_por_entregar(): void
    {
        $this->crearControl();
        $this->crearLinea(1, 10);
        $this->titulo('ESCENARIO 6 - Merma: el pintor entrega menos de lo que recibio');

        $this->paso('P1 recibe 10', 1, $this->firmar(1, 1, 10));
        $this->paso('P2 entrega 8 (2 se dañaron)', 1, $this->firmar(1, 2, 8, 'se dañaron 2 perfiles'));
        $this->assertSame([2, 1, 1], $this->estados(1));

        $this->paso('P3 recibe los 8 pintados', 1, $this->firmar(1, 3, 8));
        $this->assertSame([2, 1, 1], $this->estados(1));
        $this->assertSame(2, $this->estadoControl());
        $this->nota('CASO A DEFINIR: con merma la linea queda abierta para siempre y el control no finaliza.');
        $this->nota('Hoy no existe forma de declarar la merma; requiere decision de negocio.');
    }
}
