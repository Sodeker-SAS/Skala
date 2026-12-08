<?php

namespace Tests\Feature\Api\V1;

use App\Services\Piezas\InstalacionPiezaService;
use Illuminate\Support\Facades\DB;

/**
 * Estado de instalación: 0 pendiente, 1 en proceso, 2 instalada.
 *
 * Versiones anteriores de SkalaApp guardaban 1 al 100 % y 0 con avance
 * parcial. Se prueba la lectura de transición y el comando que corrige las
 * filas 1 + 100 %. Corre en SQLite en memoria (ApiV1TestCase).
 */
class EstadoInstalacionTest extends ApiV1TestCase
{
    private function piezaGuardada(int $pieza, ?float $porcentaje, ?int $estado, ?array $historial = null): int
    {
        return DB::table('ordenes_produccion_piezas')->insertGetId([
            'id_orden_produccion' => 1,
            'pieza' => $pieza,
            'porcentaje_instalacion' => $porcentaje,
            'estado_instalacion' => $estado,
            'historial' => $historial === null ? null : json_encode($historial),
        ]);
    }

    public function test_lectura_del_estado_con_datos_nuevos_y_viejos(): void
    {
        $this->assertSame(0, InstalacionPiezaService::estadoLeido(null, null));
        $this->assertSame(0, InstalacionPiezaService::estadoLeido(0, 0));
        $this->assertSame(1, InstalacionPiezaService::estadoLeido(1, 40));
        $this->assertSame(2, InstalacionPiezaService::estadoLeido(2, 100));
        // Filas de versiones anteriores de la app.
        $this->assertSame(1, InstalacionPiezaService::estadoLeido(0, 40));
        $this->assertSame(2, InstalacionPiezaService::estadoLeido(1, 100));
    }

    public function test_sin_aplicar_no_escribe(): void
    {
        $id = $this->piezaGuardada(1, 100, 1);

        $this->artisan('instalacion:corregir-estado-instalada')
            ->expectsOutputToContain('Piezas en proceso (1) con 100 %: 1')
            ->assertSuccessful();

        $this->assertSame(1, (int) DB::table('ordenes_produccion_piezas')->where('id', $id)->value('estado_instalacion'));
    }

    public function test_corrige_solo_las_piezas_en_proceso_al_100(): void
    {
        $alCien = $this->piezaGuardada(1, 100, 1);
        $parcial = $this->piezaGuardada(2, 60, 1);
        $yaInstalada = $this->piezaGuardada(3, 100, 2);
        $pendiente = $this->piezaGuardada(4, 0, 0);

        $this->artisan('instalacion:corregir-estado-instalada', ['--aplicar' => true])
            ->expectsOutputToContain('Piezas corregidas: 1')
            ->assertSuccessful();

        $estado = fn (int $id) => (int) DB::table('ordenes_produccion_piezas')->where('id', $id)->value('estado_instalacion');

        $this->assertSame(2, $estado($alCien));
        $this->assertSame(1, $estado($parcial));
        $this->assertSame(2, $estado($yaInstalada));
        $this->assertSame(0, $estado($pendiente));
    }

    public function test_la_correccion_queda_en_el_historial_sin_perder_lo_anterior(): void
    {
        $previo = ['fecha' => '2026-11-01T10:00:00-05:00', 'accion' => 'instalacion', 'cambios' => []];
        $id = $this->piezaGuardada(1, 100, 1, [$previo]);

        $this->artisan('instalacion:corregir-estado-instalada', ['--aplicar' => true])->assertSuccessful();

        $fila = DB::table('ordenes_produccion_piezas')->where('id', $id)->first();
        $historial = json_decode($fila->historial, true);

        $this->assertCount(2, $historial);
        $this->assertSame('instalacion', $historial[0]['accion']);
        $this->assertSame('correccion_estado', $historial[1]['accion']);
        $this->assertSame(['anterior' => 1, 'nuevo' => 2], $historial[1]['cambios']['estado_instalacion']);
        $this->assertSame(100.0, (float) $fila->porcentaje_instalacion);
    }

    public function test_correr_dos_veces_no_vuelve_a_tocar_nada(): void
    {
        $this->piezaGuardada(1, 100, 1);

        $this->artisan('instalacion:corregir-estado-instalada', ['--aplicar' => true])->assertSuccessful();
        $this->artisan('instalacion:corregir-estado-instalada', ['--aplicar' => true])
            ->expectsOutputToContain('No hay nada que corregir.')
            ->assertSuccessful();
    }
}
