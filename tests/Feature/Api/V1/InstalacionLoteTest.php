<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

class InstalacionLoteTest extends InstalacionPorReferenciaTestCase
{
    private const RUTA = '/api/v1/piezas/instalacion';

    private int $a;

    private int $b;

    private function escenario(): void
    {
        $this->obra();
        [, $item] = $this->referencia('V-1');

        $this->a = $this->orden('OP-A', $item, 3);
        $this->b = $this->orden('OP-B', $item, 2, 1);
        // La pieza 2 de OP-B tiene etiqueta pero sigue en planta.
        $this->crearEtiqueta(['orden_produccion' => 'OP-B', 'pieza' => 2, 'codigo_producto' => 'OP-BPZA2']);

        $this->reporte($this->a, 1);
        $this->reporte($this->a, 2, 1, 20, 1, ['anclaje']);
        $this->reporte($this->a, 3, 1, 40, 0);   // dato viejo: 40 % sin pasos
        $this->reporte($this->b, 1, 0);           // no recibida

        Sanctum::actingAs($this->crearUsuario(['name' => 'Instalador']));
    }

    private function fila(int $idOrden, int $pieza): object
    {
        return DB::table('ordenes_produccion_piezas')->where('id_orden_produccion', $idOrden)->where('pieza', $pieza)->first();
    }

    private function enviar(array $piezas, array $pasos)
    {
        return $this->postJson(self::RUTA, [
            'piezas' => array_map(fn ($p) => ['orden_produccion' => $p[0], 'pieza' => $p[1]], $piezas),
            'pasos' => $pasos,
        ]);
    }

    public function test_exige_autenticacion(): void
    {
        $this->postJson(self::RUTA, [])->assertStatus(401);
    }

    public function test_suma_los_pasos_sin_quitar_los_que_ya_tenia(): void
    {
        $this->escenario();

        $respuesta = $this->enviar([['OP-A', 1], ['OP-A', 2]], ['aluminio'])->assertOk();

        $this->assertSame(['aluminio'], json_decode($this->fila($this->a, 1)->proceso_instalacion, true));
        $this->assertSame(20.0, (float) $this->fila($this->a, 1)->porcentaje_instalacion);
        $this->assertSame(1, (int) $this->fila($this->a, 1)->estado_instalacion);

        $this->assertSame(['anclaje', 'aluminio'], json_decode($this->fila($this->a, 2)->proceso_instalacion, true));
        $this->assertSame(40.0, (float) $this->fila($this->a, 2)->porcentaje_instalacion);

        $this->assertSame(['aluminio'], $respuesta->json('data.piezas.1.pasos_agregados'));
        $this->assertSame(['anclaje', 'aluminio'], $respuesta->json('data.piezas.1.proceso_instalacion'));
    }

    public function test_instalacion_completa_deja_la_pieza_en_2(): void
    {
        $this->escenario();

        $this->enviar([['OP-A', 1], ['OP-A', 2], ['OP-A', 3]], ['anclaje', 'aluminio', 'vidrio', 'sellos', 'finalizado'])->assertOk();

        foreach ([1, 2, 3] as $pieza) {
            $this->assertSame(100.0, (float) $this->fila($this->a, $pieza)->porcentaje_instalacion);
            $this->assertSame(2, (int) $this->fila($this->a, $pieza)->estado_instalacion);
        }

        $this->assertSame([], $this->enviar([['OP-A', 2]], ['anclaje'])->assertOk()->json('data.piezas.0.pasos_agregados'));
    }

    public function test_el_porcentaje_nunca_baja(): void
    {
        $this->escenario();

        // Tenía 40 % sin pasos guardados: un paso (20 %) no lo baja.
        $this->enviar([['OP-A', 3]], ['vidrio'])->assertOk();

        $this->assertSame(40.0, (float) $this->fila($this->a, 3)->porcentaje_instalacion);
        $this->assertSame(1, (int) $this->fila($this->a, 3)->estado_instalacion);
        $this->assertSame(['vidrio'], json_decode($this->fila($this->a, 3)->proceso_instalacion, true));
    }

    public function test_deja_historial_con_el_usuario(): void
    {
        $this->escenario();

        $this->enviar([['OP-A', 1]], ['anclaje'])->assertOk();

        $historial = json_decode($this->fila($this->a, 1)->historial, true);

        $this->assertSame('instalacion', end($historial)['accion']);
        $this->assertSame('Instalador', end($historial)['usuario']);
    }

    public function test_es_todo_o_nada_y_reporta_cada_error_con_su_posicion(): void
    {
        $this->escenario();

        $this->enviar([['OP-A', 1], ['OP-B', 1], ['OP-B', 2], ['OP-X', 1], ['OP-A', 9]], ['anclaje'])
            ->assertStatus(422)
            ->assertJsonPath('errors', [
                'piezas.1.pieza' => ['La pieza 1 no está recibida en obra.'],
                'piezas.2.pieza' => ['La pieza 2 no está en ninguna remisión en proceso o despachada.'],
                'piezas.3.orden_produccion' => ['No existe una orden de producción con ese código.'],
                'piezas.4.pieza' => ['La orden de producción no tiene la pieza 9.'],
            ]);

        $this->assertNull($this->fila($this->a, 1)->proceso_instalacion);
    }

    public function test_valida_el_cuerpo(): void
    {
        $this->escenario();

        $this->postJson(self::RUTA, [])->assertStatus(422)->assertJsonStructure(['errors' => ['piezas', 'pasos']]);
        $this->enviar([['OP-A', 1]], ['pintura'])->assertStatus(422)->assertJsonStructure(['errors' => ['pasos.0']]);
        $this->enviar([['OP-A', 1]], ['anclaje', 'anclaje'])->assertStatus(422);
        $this->enviar([['OP-A', 0]], ['anclaje'])->assertStatus(422)->assertJsonStructure(['errors' => ['piezas.0.pieza']]);
        $this->enviar([['OP-A', 1], ['OP-A', 1]], ['anclaje'])->assertStatus(422)->assertJsonStructure(['errors' => ['piezas.1']]);
    }

    public function test_limita_el_tamano_del_lote(): void
    {
        $this->escenario();

        $piezas = array_map(fn ($i) => ['OP-A', $i], range(1, 101));

        $this->enviar($piezas, ['anclaje'])->assertStatus(422)->assertJsonStructure(['errors' => ['piezas']]);
    }

    public function test_acepta_el_codigo_de_orden_como_numero(): void
    {
        $this->escenario();
        DB::table('ordenes_produccion_radicados')->where('id', $this->a)->update(['orden_produccion' => '600020100003']);

        $this->postJson(self::RUTA, [
            'piezas' => [['orden_produccion' => 600020100003, 'pieza' => 1]],
            'pasos' => ['anclaje'],
        ])->assertOk()->assertJsonPath('data.piezas.0.orden_produccion', '600020100003');
    }
}
