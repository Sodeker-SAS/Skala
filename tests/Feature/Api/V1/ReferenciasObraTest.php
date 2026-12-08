<?php

namespace Tests\Feature\Api\V1;

use Laravel\Sanctum\Sanctum;

class ReferenciasObraTest extends InstalacionPorReferenciaTestCase
{
    private function ruta(string $obra = 'OB-1'): string
    {
        return '/api/v1/obras/'.$obra.'/referencias';
    }

    public function test_exige_autenticacion(): void
    {
        $this->getJson($this->ruta())->assertStatus(401);
    }

    public function test_devuelve_404_si_la_obra_no_existe(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta('NO-EXISTE'))->assertStatus(404);
    }

    public function test_agrupa_las_piezas_por_referencia_con_sus_conteos(): void
    {
        $this->obra();
        [$v1, $itemV1] = $this->referencia('V-1', null, 'PRACTIKA', 'ALCOBA PRINCIPAL');
        [, $itemV2] = $this->referencia('V-2');

        $a = $this->orden('OP-A', $itemV1, 3);
        $b = $this->orden('OP-B', $itemV1, 2);
        $this->orden('OP-C', $itemV2, 4);

        $this->reporte($a, 1);                         // recibida, sin avance
        $this->reporte($a, 2, 1, 40, 1);               // en proceso
        $this->reporte($a, 3, 1, 100, 2);              // instalada
        $this->reporte($b, 1, 1, 100, 1);              // dato viejo: 1 + 100 % = instalada
        $this->reporte($b, 2, 0);                      // no recibida

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson($this->ruta())->assertOk()->assertJsonPath('meta.total', 2);

        $this->assertSame([
            'id_item_contrato' => $v1,
            'referencia' => 'V-1',
            'serie' => 'PRACTIKA',
            'ubicacion' => 'ALCOBA PRINCIPAL',
            'ordenes' => 2,
            'total' => 5,
            'recibidas' => 4,
            'pendientes_instalar' => 1,
            'en_proceso' => 1,
            'instaladas' => 2,
        ], $respuesta->json('data.0'));

        $this->assertSame('V-2', $respuesta->json('data.1.referencia'));
        $this->assertSame(4, $respuesta->json('data.1.total'));
        $this->assertSame(0, $respuesta->json('data.1.recibidas'));
    }

    public function test_ordena_las_referencias_en_orden_natural(): void
    {
        $this->obra();

        foreach (['V-10', 'PV-1', 'V-2'] as $i => $ref) {
            [, $item] = $this->referencia($ref);
            $this->orden('OP-'.$i, $item, 1);
        }

        Sanctum::actingAs($this->crearUsuario());

        $this->assertSame(
            ['PV-1', 'V-2', 'V-10'],
            array_column($this->getJson($this->ruta())->json('data'), 'referencia')
        );
    }

    public function test_sin_referencia_va_al_final_y_junta_todos_los_casos(): void
    {
        $this->obra();
        [, $itemV1] = $this->referencia('V-1');
        [, $itemVacio] = $this->referencia('  ');

        // Línea de otro contrato (como las órdenes importadas con un ítem fijo).
        $otroContrato = $this->crearContrato(['consecutivo' => 'OTRA']);
        [, $itemOtraObra] = $this->referencia('VA-01', $otroContrato);

        $this->orden('OP-1', $itemV1, 1);
        $this->orden('OP-2', null, 2);          // sin ítem
        $this->orden('OP-3', 99999, 1);         // ítem que no existe
        $this->orden('OP-4', $itemVacio, 1);    // campo6 vacío
        $this->orden('OP-5', $itemOtraObra, 3); // ítem de otra obra

        Sanctum::actingAs($this->crearUsuario());

        $datos = $this->getJson($this->ruta())->assertOk()->json('data');

        $this->assertSame(['V-1', null], array_column($datos, 'referencia'));
        $this->assertNull($datos[1]['id_item_contrato']);
        $this->assertSame(4, $datos[1]['ordenes']);
        $this->assertSame(7, $datos[1]['total']);
    }

    public function test_una_obra_sin_ordenes_da_lista_vacia(): void
    {
        $this->obra();

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson($this->ruta())->assertOk()->assertJsonPath('data', [])->assertJsonPath('meta.total', 0);
    }
}
