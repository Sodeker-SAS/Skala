<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

class ListarPiezasTest extends ApiV1TestCase
{
    private const RUTA = '/api/v1/piezas';

    /**
     * Orden OP-001 de 3 piezas en la obra 1245235: la 1 y la 2 tienen etiquetas
     * en la remisión 1140 (despachada); la 3 sigue en planta, sin etiquetas.
     */
    private function escenario(): int
    {
        $idRemision = $this->crearRemision(['consecutivo' => '1140', 'estado' => 2, 'consecutivo_obra' => '1245235', 'obra' => 'Torre Nogal']);

        $this->agregarLineaRemision($idRemision, ['codigo_producto' => 'P1-MAR', 'pieza' => 1]);
        $this->agregarLineaRemision($idRemision, ['codigo_producto' => 'P1-HOJ', 'pieza' => 1, 'tipo_etiqueta' => 'Hoja']);
        $this->agregarLineaRemision($idRemision, ['codigo_producto' => 'P2-MAR', 'pieza' => 2]);

        $this->configurarOrden('OP-001', 3, $idRemision);

        return $idRemision;
    }

    /** Cantidad de piezas, descripción y obra (vía el radicado de la remisión). */
    private function configurarOrden(string $orden, ?int $cantidad, ?int $idRemision = null): void
    {
        $datos = ['cantidad_estructuras' => $cantidad, 'descripcion' => 'VENTANA '.$orden];

        if ($idRemision !== null) {
            $datos['id_radicado'] = DB::table('remisiones')->where('id', $idRemision)->value('id_radicado');
        }

        if (! DB::table('ordenes_produccion_radicados')->where('orden_produccion', $orden)->exists()) {
            DB::table('ordenes_produccion_radicados')->insert(['orden_produccion' => $orden]);
        }

        DB::table('ordenes_produccion_radicados')->where('orden_produccion', $orden)->update($datos);
    }

    private function piezas($respuesta): array
    {
        return array_map(fn ($p) => $p['orden_produccion'].'#'.$p['pieza'], $respuesta->json('data'));
    }

    public function test_exige_autenticacion(): void
    {
        $this->getJson(self::RUTA.'?orden_produccion=OP-001')->assertStatus(401);
    }

    public function test_por_defecto_solo_las_piezas_en_remision(): void
    {
        $this->escenario();

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson(self::RUTA.'?orden_produccion=OP-001')
            ->assertOk()
            ->assertJsonPath('meta.total', 2);

        // Una entrada por pieza, no por etiqueta: la 1 tiene dos.
        $this->assertSame(['OP-001#1', 'OP-001#2'], $this->piezas($respuesta));
    }

    public function test_con_incluir_planta_trae_todas_las_piezas_de_la_orden(): void
    {
        $this->escenario();

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson(self::RUTA.'?orden_produccion=OP-001&incluir_planta=1')
            ->assertOk()
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('data.0.ubicacion', 'remision')
            ->assertJsonPath('data.2.ubicacion', 'planta')
            ->assertJsonPath('data.2.remisiones', []);

        $this->assertSame(['OP-001#1', 'OP-001#2', 'OP-001#3'], $this->piezas($respuesta));
    }

    public function test_incluir_planta_0_es_el_valor_por_defecto(): void
    {
        $this->escenario();

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?orden_produccion=OP-001&incluir_planta=0')->assertJsonPath('meta.total', 2);
    }

    public function test_devuelve_los_campos_de_la_pieza(): void
    {
        $this->escenario();

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson(self::RUTA.'?orden_produccion=OP-001&pieza=1')->assertOk();

        $this->assertSame([
            'orden_produccion' => 'OP-001',
            'pieza' => 1,
            'total_piezas' => 3,
            'descripcion' => 'VENTANA OP-001',
            'total_etiquetas' => 2,
            'ubicacion' => 'remision',
            'remisiones' => ['1140'],
            'codigo_obra' => '1245235',
            'nombre_obra' => 'Torre Nogal',
            'id_item_contrato' => null,
            'referencia' => null,
            'ubicacion_obra' => null,
            'alto' => null,
            'largo' => null,
            'estado_recibe_obra' => 0,
            'fecha_recibe_obra' => null,
            'porcentaje_instalacion' => 0,
            'estado_instalacion' => 0,
            'fecha_instalacion' => null,
            'proceso_instalacion' => [],
        ], $respuesta->json('data.0'));
    }

    public function test_cuenta_todas_las_etiquetas_de_la_pieza(): void
    {
        $this->escenario();
        // Una etiqueta más de la pieza 2, todavía sin remisión: también cuenta.
        $this->crearEtiqueta(['codigo_producto' => 'P2-VID', 'pieza' => 2, 'tipo_etiqueta' => 'Vidrio']);

        Sanctum::actingAs($this->crearUsuario());

        $piezas = $this->getJson(self::RUTA.'?orden_produccion=OP-001&incluir_planta=1')->json('data');

        $this->assertSame(
            [1 => 2, 2 => 2, 3 => 0],
            array_column($piezas, 'total_etiquetas', 'pieza')
        );
    }

    public function test_trae_lo_reportado_por_instalacion(): void
    {
        $this->escenario();

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson('/api/v1/piezas/recibe-obra', ['ordenes' => [
            ['orden_produccion' => 'OP-001', 'piezas' => [1], 'estado_recibe_obra' => 1],
        ]])->assertOk();
        $this->postJson('/api/v1/orden-produccion/OP-001/pieza/1/porcentaje-instalacion', [
            'porcentaje_instalacion' => 45.5,
            'estado_instalacion' => 1,
        ])->assertOk();

        $this->getJson(self::RUTA.'?orden_produccion=OP-001&pieza=1')
            ->assertJsonPath('data.0.estado_recibe_obra', 1)
            ->assertJsonPath('data.0.porcentaje_instalacion', 45.5)
            ->assertJsonPath('data.0.estado_instalacion', 1)
            ->assertJsonMissingPath('data.0.historial');

        $pieza = $this->getJson(self::RUTA.'?orden_produccion=OP-001&pieza=1')->json('data.0');
        $this->assertNotNull($pieza['fecha_recibe_obra']);
        $this->assertNotNull($pieza['fecha_instalacion']);
    }

    public function test_trae_los_procesos_de_cada_pieza(): void
    {
        $this->escenario();

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson('/api/v1/orden-produccion/OP-001/pieza/1/porcentaje-instalacion', [
            'porcentaje_instalacion' => 60,
            'estado_instalacion' => 1,
            'proceso_instalacion' => ['anclaje', 'aluminio'],
        ])->assertOk();

        $piezas = $this->getJson(self::RUTA.'?orden_produccion=OP-001&incluir_planta=1')->json('data');

        $this->assertSame(['anclaje', 'aluminio'], $piezas[0]['proceso_instalacion']);
        // Sin reporte, o reportada sin procesos: lista vacía, nunca null.
        $this->assertSame([], $piezas[1]['proceso_instalacion']);
        $this->assertSame([], $piezas[2]['proceso_instalacion']);
    }

    public function test_una_pieza_en_varias_remisiones_las_lista_todas(): void
    {
        $this->escenario();
        $otra = $this->crearRemision(['consecutivo' => '1141', 'estado' => 5]);
        $this->agregarLineaRemision($otra, ['codigo_producto' => 'P1-VID', 'pieza' => 1, 'tipo_etiqueta' => 'Vidrio']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?orden_produccion=OP-001&pieza=1')
            ->assertJsonPath('data.0.remisiones', ['1140', '1141']);
    }

    public function test_solo_cuentan_remisiones_en_estado_1_2_4_o_5(): void
    {
        foreach ([0, 1, 2, 3, 4, 5] as $estado) {
            $id = $this->crearRemision(['consecutivo' => 'REM-'.$estado, 'estado' => $estado]);
            $this->agregarLineaRemision($id, ['codigo_producto' => 'E'.$estado, 'pieza' => $estado + 1]);
        }

        $this->configurarOrden('OP-001', 6);

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson(self::RUTA.'?orden_produccion=OP-001')->assertOk();

        // Piezas 2, 3, 5 y 6: remisiones en estado 1, 2, 4 y 5.
        $this->assertSame(['OP-001#2', 'OP-001#3', 'OP-001#5', 'OP-001#6'], $this->piezas($respuesta));

        // Con incluir_planta salen todas, y las de borrador o anuladas quedan en planta.
        $todas = $this->getJson(self::RUTA.'?orden_produccion=OP-001&incluir_planta=1')->json('data');
        $this->assertCount(6, $todas);
        $this->assertSame('planta', $todas[0]['ubicacion']);
        $this->assertSame([], $todas[0]['remisiones']);
        $this->assertSame('planta', $todas[3]['ubicacion']);
    }

    public function test_filtra_por_remision(): void
    {
        $this->escenario();
        // Pieza 3 en otra remisión.
        $otra = $this->crearRemision(['consecutivo' => '1141', 'estado' => 2]);
        $this->agregarLineaRemision($otra, ['codigo_producto' => 'P3-MAR', 'pieza' => 3]);

        Sanctum::actingAs($this->crearUsuario());

        $this->assertSame(['OP-001#1', 'OP-001#2'], $this->piezas($this->getJson(self::RUTA.'?codigo_remision=1140')));
        $this->assertSame(['OP-001#3'], $this->piezas($this->getJson(self::RUTA.'?codigo_remision=1141')));

        // incluir_planta no amplía una remisión: solo trae lo que va en ella.
        $this->assertSame(['OP-001#3'], $this->piezas($this->getJson(self::RUTA.'?codigo_remision=1141&incluir_planta=1')));
    }

    public function test_una_remision_que_no_cuenta_da_lista_vacia(): void
    {
        $id = $this->crearRemision(['consecutivo' => 'ANULADA', 'estado' => 3]);
        $this->agregarLineaRemision($id, ['codigo_producto' => 'X-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?codigo_remision=ANULADA')
            ->assertOk()
            ->assertJsonPath('data', [])
            ->assertJsonPath('meta.total', 0);
    }

    public function test_filtra_por_obra(): void
    {
        $this->escenario();

        // Otra orden de otra obra.
        $otraRemision = $this->crearRemision(['consecutivo' => '2000', 'consecutivo_obra' => '999', 'consecutivo_radicado' => 'RAD-2']);
        $this->agregarLineaRemision($otraRemision, ['codigo_producto' => 'Q1', 'orden_produccion' => 'OP-002', 'pieza' => 1]);
        $this->configurarOrden('OP-002', 1, $otraRemision);

        Sanctum::actingAs($this->crearUsuario());

        $this->assertSame(['OP-001#1', 'OP-001#2'], $this->piezas($this->getJson(self::RUTA.'?codigo_obra=1245235')));
        $this->assertSame(['OP-002#1'], $this->piezas($this->getJson(self::RUTA.'?codigo_obra=999')));
        $this->assertSame(
            ['OP-001#1', 'OP-001#2', 'OP-001#3'],
            $this->piezas($this->getJson(self::RUTA.'?codigo_obra=1245235&incluir_planta=1'))
        );
    }

    public function test_combina_los_filtros_con_y(): void
    {
        $this->escenario();

        Sanctum::actingAs($this->crearUsuario());

        $this->assertSame(
            ['OP-001#2'],
            $this->piezas($this->getJson(self::RUTA.'?codigo_obra=1245235&codigo_remision=1140&orden_produccion=OP-001&pieza=2'))
        );

        // Existen, pero no coinciden entre sí: lista vacía, no error.
        $this->crearRemision(['consecutivo' => '3000', 'consecutivo_obra' => '777', 'consecutivo_radicado' => 'RAD-3']);
        $this->getJson(self::RUTA.'?codigo_obra=777&orden_produccion=OP-001')
            ->assertOk()
            ->assertJsonPath('meta.total', 0);
    }

    public function test_filtra_por_pieza(): void
    {
        $this->escenario();

        Sanctum::actingAs($this->crearUsuario());

        $this->assertSame(['OP-001#2'], $this->piezas($this->getJson(self::RUTA.'?orden_produccion=OP-001&pieza=2')));
        // La 3 está en planta: sin incluir_planta no sale.
        $this->getJson(self::RUTA.'?orden_produccion=OP-001&pieza=3')->assertJsonPath('meta.total', 0);
        $this->assertSame(['OP-001#3'], $this->piezas($this->getJson(self::RUTA.'?orden_produccion=OP-001&pieza=3&incluir_planta=1')));
    }

    public function test_una_orden_sin_cantidad_no_inventa_piezas(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'SIN-1', 'orden_produccion' => 'OP-SIN', 'pieza' => 4]);
        $this->configurarOrden('OP-SIN', null);

        Sanctum::actingAs($this->crearUsuario());

        // Sin cantidad_estructuras solo sale la que tiene etiqueta.
        $this->assertSame(['OP-SIN#4'], $this->piezas($this->getJson(self::RUTA.'?orden_produccion=OP-SIN&incluir_planta=1')));
    }

    public function test_una_etiqueta_fuera_de_la_cantidad_no_desaparece(): void
    {
        $this->escenario();
        $this->crearEtiqueta(['codigo_producto' => 'P5-MAR', 'pieza' => 5]);

        Sanctum::actingAs($this->crearUsuario());

        $this->assertSame(
            ['OP-001#1', 'OP-001#2', 'OP-001#3', 'OP-001#5'],
            $this->piezas($this->getJson(self::RUTA.'?orden_produccion=OP-001&incluir_planta=1'))
        );
    }

    public function test_pagina_solo_si_se_pide(): void
    {
        $this->escenario();

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?orden_produccion=OP-001&incluir_planta=1')
            ->assertJsonPath('meta', ['total' => 3]);

        $respuesta = $this->getJson(self::RUTA.'?orden_produccion=OP-001&incluir_planta=1&por_pagina=2&pagina=2')
            ->assertJsonPath('meta', ['pagina' => 2, 'por_pagina' => 2, 'total' => 3, 'ultima_pagina' => 2]);

        $this->assertSame(['OP-001#3'], $this->piezas($respuesta));
    }

    public function test_devuelve_404_cuando_un_codigo_no_existe(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?orden_produccion=NO')->assertStatus(404)
            ->assertJsonPath('message', 'No existe una orden de producción con ese código.');
        $this->getJson(self::RUTA.'?codigo_remision=NO')->assertStatus(404)
            ->assertJsonPath('message', 'No existe una remisión con ese código.');
        $this->getJson(self::RUTA.'?codigo_obra=NO')->assertStatus(404)
            ->assertJsonPath('message', 'No existe un contrato con ese código de obra.');
    }

    public function test_exige_al_menos_un_filtro_principal(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA)->assertStatus(422)->assertJsonStructure(['errors' => ['query']]);
        $this->getJson(self::RUTA.'?pieza=1&incluir_planta=1')->assertStatus(422)->assertJsonStructure(['errors' => ['query']]);
    }

    public function test_rechaza_parametros_desconocidos_o_invalidos(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?orden_produccion=OP-001&obra=1')->assertStatus(422)->assertJsonStructure(['errors' => ['query']]);
        $this->getJson(self::RUTA.'?orden_produccion=OP-001&incluir_planta=si')->assertStatus(422)->assertJsonStructure(['errors' => ['incluir_planta']]);
        $this->getJson(self::RUTA.'?orden_produccion=OP-001&pieza=0')->assertStatus(422)->assertJsonStructure(['errors' => ['pieza']]);
        $this->getJson(self::RUTA.'?orden_produccion=OP-001&por_pagina=101')->assertStatus(422)->assertJsonStructure(['errors' => ['por_pagina']]);
    }
}
