<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DesenlazarItemOtraObraTest extends InstalacionPorReferenciaTestCase
{
    private function item(string $orden): ?int
    {
        $valor = DB::table('ordenes_produccion_radicados')->where('orden_produccion', $orden)->value('id_item_radicado');

        return $valor === null ? null : (int) $valor;
    }

    private function escenario(): array
    {
        $this->obra();
        [, $propio] = $this->referencia('V-1');
        [, $ajeno] = $this->referencia('VA-01', $this->crearContrato(['consecutivo' => 'OTRA']));

        $this->orden('OP-PROPIA', $propio, 1);
        $this->orden('OP-AJENA', $ajeno, 1);
        $this->orden('OP-SIN', null, 1);

        return [$propio, $ajeno];
    }

    public function test_sin_aplicar_no_escribe(): void
    {
        [, $ajeno] = $this->escenario();

        $this->artisan('ordenes-produccion:desenlazar-item-otra-obra')
            ->expectsOutputToContain('Órdenes con ítem de otra obra: 1')
            ->assertSuccessful();

        $this->assertSame($ajeno, $this->item('OP-AJENA'));
    }

    public function test_desenlaza_solo_las_de_otra_obra_y_deja_respaldo(): void
    {
        Storage::fake('local');
        [$propio, $ajeno] = $this->escenario();
        $idAjena = (int) DB::table('ordenes_produccion_radicados')->where('orden_produccion', 'OP-AJENA')->value('id');

        $this->artisan('ordenes-produccion:desenlazar-item-otra-obra', ['--aplicar' => true])
            ->expectsOutputToContain('Órdenes desenlazadas: 1')
            ->assertSuccessful();

        $this->assertNull($this->item('OP-AJENA'));
        $this->assertSame($propio, $this->item('OP-PROPIA'));
        $this->assertNull($this->item('OP-SIN'));

        $archivos = Storage::disk('local')->files('respaldos');
        $this->assertCount(1, $archivos);
        $this->assertSame("id,id_item_radicado\n{$idAjena},{$ajeno}\n", Storage::disk('local')->get($archivos[0]));

        $this->artisan('ordenes-produccion:desenlazar-item-otra-obra', ['--aplicar' => true])
            ->expectsOutputToContain('No hay nada que desenlazar.')
            ->assertSuccessful();
    }
}
