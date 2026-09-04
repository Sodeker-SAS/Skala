<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

class PorcentajeInstalacionTest extends ApiV1TestCase
{
    private function ruta(string $codigo): string
    {
        return '/api/v1/etiqueta/'.$codigo.'/porcentaje-instalacion';
    }

    public function test_exige_autenticacion(): void
    {
        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => 50])
            ->assertStatus(401);
    }

    public function test_guarda_el_porcentaje_de_la_etiqueta(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-1']);

        $usuario = $this->crearUsuario();
        Sanctum::actingAs($usuario);

        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => 45.5])
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonPath('data.codigo_producto', 'COD-1')
            ->assertJsonPath('data.porcentaje_instalacion', 45.5)
            ->assertJsonStructure(['data' => ['codigo_producto', 'porcentaje_instalacion', 'fecha_porcentaje_instalacion']]);

        $etiqueta = DB::table('ordenes_produccion_detalles')->where('codigo_producto', 'COD-1')->first();

        // Se compara como numero: MySQL devuelve «45.50» y SQLite «45.5».
        $this->assertSame(45.5, (float) $etiqueta->porcentaje_instalacion);
        $this->assertNotNull($etiqueta->fecha_porcentaje_instalacion);
        $this->assertSame($usuario->id, (int) $etiqueta->id_usuario_porcentaje_instalacion);
    }

    public function test_el_porcentaje_se_reescribe_al_avanzar(): void
    {
        // A diferencia de una firma, la instalación avanza: el valor nuevo
        // reemplaza al anterior sin devolver conflicto.
        $this->crearEtiqueta(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => 30])->assertOk();
        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => 80])->assertOk();

        $this->assertSame(
            80.0,
            (float) DB::table('ordenes_produccion_detalles')->where('codigo_producto', 'COD-1')->value('porcentaje_instalacion')
        );
    }

    public function test_acepta_los_extremos_del_rango(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => 0])->assertOk();
        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => 100])->assertOk();
    }

    public function test_rechaza_un_porcentaje_fuera_de_rango(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => 101])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['porcentaje_instalacion']]);

        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => -1])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['porcentaje_instalacion']]);
    }

    public function test_rechaza_un_porcentaje_que_no_es_numero(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => 'mitad'])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['porcentaje_instalacion']]);
    }

    public function test_rechaza_una_peticion_sin_porcentaje(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('COD-1'), [])
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['porcentaje_instalacion']]);
    }

    public function test_devuelve_404_cuando_el_codigo_no_existe(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('NO-EXISTE'), ['porcentaje_instalacion' => 50])
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }

    public function test_encuentra_la_etiqueta_por_su_codigo_temporal(): void
    {
        // Escribir usa el mismo criterio de busqueda que leer.
        $this->crearEtiqueta(['codigo_producto' => 'COD-REAL', 'codigo_producto_temp' => 'COD-TEMP']);

        Sanctum::actingAs($this->crearUsuario());

        $this->postJson($this->ruta('COD-TEMP'), ['porcentaje_instalacion' => 25])
            ->assertOk()
            ->assertJsonPath('data.codigo_producto', 'COD-REAL');
    }

    public function test_el_porcentaje_se_consulta_desde_la_api_de_etiqueta(): void
    {
        $this->crearEtiqueta(['codigo_producto' => 'COD-1']);

        Sanctum::actingAs($this->crearUsuario());

        // Sin reportar llega 0, no null.
        $this->getJson('/api/v1/etiqueta/COD-1')
            ->assertOk()
            ->assertJsonPath('data.porcentaje_instalacion', 0);

        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => 62.25])->assertOk();

        $this->getJson('/api/v1/etiqueta/COD-1')
            ->assertOk()
            ->assertJsonPath('data.porcentaje_instalacion', 62.25);
    }

    public function test_el_porcentaje_se_consulta_desde_el_detalle_de_la_remision(): void
    {
        $idRemision = $this->crearRemision(['consecutivo' => '001']);
        $this->agregarLineaRemision($idRemision, ['codigo_producto' => 'COD-1', 'pieza' => 'P-01']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson('/api/v1/remision/001')
            ->assertOk()
            ->assertJsonPath('data.detalles.0.porcentaje_instalacion', 0);

        $this->postJson($this->ruta('COD-1'), ['porcentaje_instalacion' => 100])->assertOk();

        $this->getJson('/api/v1/remision/001')
            ->assertOk()
            // JSON serializa un decimal sin parte fraccionaria como entero.
            ->assertJsonPath('data.detalles.0.porcentaje_instalacion', 100);
    }
}
