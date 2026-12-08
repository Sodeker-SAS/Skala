<?php

namespace Tests\Feature\Api\V1;

use Laravel\Sanctum\Sanctum;

class PiezasPorReferenciaTest extends InstalacionPorReferenciaTestCase
{
    private const RUTA = '/api/v1/piezas';

    private int $v1;

    private function escenario(): void
    {
        $this->obra();
        [$this->v1, $itemV1] = $this->referencia('V-1');
        [, $itemV2] = $this->referencia('V-2');

        $a = $this->orden('OP-A', $itemV1, 4, null, ['ubicacion' => ' APTO 101 ', 'alto' => '1200', 'largo' => '850.5']);
        $this->orden('OP-B', $itemV2, 1);
        $this->orden('OP-C', null, 1);

        $this->reporte($a, 1);                  // recibida, pendiente
        $this->reporte($a, 2, 1, 40, 0);        // dato viejo: 0 + 40 % = en proceso
        $this->reporte($a, 3, 1, 100, 2);       // instalada
        // la 4 no tiene reporte: no recibida

        Sanctum::actingAs($this->crearUsuario());
    }

    private function piezas(string $query): array
    {
        return array_map(
            fn ($p) => $p['orden_produccion'].'#'.$p['pieza'],
            $this->getJson(self::RUTA.'?'.$query)->assertOk()->json('data')
        );
    }

    public function test_trae_la_referencia_y_los_datos_de_la_estructura(): void
    {
        $this->escenario();

        $pieza = $this->getJson(self::RUTA.'?orden_produccion=OP-A&pieza=1')->assertOk()->json('data.0');

        $this->assertSame($this->v1, $pieza['id_item_contrato']);
        $this->assertSame('V-1', $pieza['referencia']);
        $this->assertSame('APTO 101', $pieza['ubicacion_obra']);
        $this->assertSame(1200, $pieza['alto']);
        $this->assertSame(850.5, $pieza['largo']);
        $this->assertSame('remision', $pieza['ubicacion']);
    }

    public function test_filtra_por_referencia(): void
    {
        $this->escenario();

        $this->assertSame(['OP-A#1', 'OP-A#2', 'OP-A#3', 'OP-A#4'], $this->piezas('id_item_contrato='.$this->v1));
        $this->assertSame(['OP-A#1', 'OP-A#2', 'OP-A#3', 'OP-A#4'], $this->piezas('codigo_obra=OB-1&id_item_contrato='.$this->v1));
        $this->assertSame([], $this->piezas('id_item_contrato=99999'));
    }

    public function test_filtra_las_sin_referencia_de_la_obra(): void
    {
        $this->escenario();

        $this->assertSame(['OP-C#1'], $this->piezas('codigo_obra=OB-1&sin_referencia=1'));
    }

    public function test_sin_referencia_necesita_obra_y_no_se_combina_con_referencia(): void
    {
        $this->escenario();

        $this->getJson(self::RUTA.'?orden_produccion=OP-A&sin_referencia=1')->assertStatus(422);
        $this->getJson(self::RUTA.'?codigo_obra=OB-1&sin_referencia=1&id_item_contrato='.$this->v1)->assertStatus(422);
    }

    public function test_pendientes_instalar_son_las_recibidas_sin_instalar(): void
    {
        $this->escenario();

        $this->assertSame(['OP-A#1', 'OP-A#2'], $this->piezas('id_item_contrato='.$this->v1.'&pendientes_instalar=1'));
    }

    public function test_filtra_por_estado_leido(): void
    {
        $this->escenario();

        $base = 'id_item_contrato='.$this->v1.'&estado_instalacion=';

        $this->assertSame(['OP-A#1', 'OP-A#4'], $this->piezas($base.'0'));
        $this->assertSame(['OP-A#2'], $this->piezas($base.'1'));
        $this->assertSame(['OP-A#3'], $this->piezas($base.'2'));
    }

    public function test_el_filtro_de_estado_va_antes_de_paginar(): void
    {
        $this->escenario();

        $this->getJson(self::RUTA.'?id_item_contrato='.$this->v1.'&estado_instalacion=0&por_pagina=1&pagina=2')
            ->assertOk()
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('data.0.pieza', 4);
    }

    public function test_rechaza_valores_invalidos(): void
    {
        $this->escenario();

        $this->getJson(self::RUTA.'?id_item_contrato=abc')->assertStatus(422)->assertJsonStructure(['errors' => ['id_item_contrato']]);
        $this->getJson(self::RUTA.'?codigo_obra=OB-1&estado_instalacion=3')->assertStatus(422)->assertJsonStructure(['errors' => ['estado_instalacion']]);
        $this->getJson(self::RUTA.'?codigo_obra=OB-1&pendientes_instalar=si')->assertStatus(422)->assertJsonStructure(['errors' => ['pendientes_instalar']]);
    }
}
