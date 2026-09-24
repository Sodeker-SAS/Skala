<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

class ListarSeguimientosInstalacionTest extends ApiV1TestCase
{
    use CreaTablasSeguimientos;

    private const RUTA = '/api/v1/seguimientos/instalacion';

    /** PNG real de 1x1. */
    private const PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->crearTablasSeguimientos();
    }

    private function crearSeguimiento(int $idContrato, array $atributos = []): int
    {
        return DB::table('chats_seguimientos')->insertGetId(array_merge([
            'descripcion' => 'Seguimiento',
            'tipoSeguimiento' => 1,
            'idRegistro' => $idContrato,
            'modulo' => 'instalacion_obra',
            'fechaCrea' => '2026-09-20',
            'paraCliente' => 0,
            'respondio' => 0,
        ], $atributos));
    }

    public function test_exige_autenticacion(): void
    {
        $this->getJson(self::RUTA)->assertStatus(401);
    }

    public function test_lista_solo_los_seguimientos_de_instalacion(): void
    {
        $idContrato = $this->crearContrato(['consecutivo' => '1020334', 'obra' => 'Torre Verde']);
        $creador = $this->crearUsuario(['name' => 'Ana Instaladora', 'identificacion' => '1000000001']);
        $responsable = $this->crearUsuario(['name' => 'Luis Supervisor', 'identificacion' => '1053800111']);
        Sanctum::actingAs($creador);

        $idSeguimiento = $this->crearSeguimiento($idContrato, [
            'descripcion' => 'Revisar sellos',
            'tipoSeguimiento' => 2,
            'idResponsable' => $responsable->id,
            'idUsuarioCrea' => $creador->id,
        ]);
        Storage::disk('local')->put('documentos/seguimientos/Fachada-1_1.png', base64_decode(self::PNG_BASE64));
        DB::table('chats_seguimientos_adjuntos')->insert([
            'nombre' => 'Fachada', 'url' => 'https://skala.test/storage/documentos/seguimientos/Fachada-1_1.png',
            'extension' => 'png', 'tamanomb' => '0.01', 'idSeguimiento' => $idSeguimiento,
        ]);

        // Mismo contrato, pero creado desde la web: no es de instalación.
        $this->crearSeguimiento($idContrato, ['modulo' => 'contratos', 'descripcion' => 'De la web']);

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJson(['success' => true, 'meta' => ['total' => 1]])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.codigo', $idSeguimiento)
            ->assertJsonPath('data.0.codigo_obra', '1020334')
            ->assertJsonPath('data.0.id_contrato', $idContrato)
            ->assertJsonPath('data.0.nombre_obra', 'Torre Verde')
            ->assertJsonPath('data.0.tipo_seguimiento', 2)
            ->assertJsonPath('data.0.nombre_tipo_seguimiento', 'Compromiso')
            ->assertJsonPath('data.0.identificacion_responsable', '1053800111')
            ->assertJsonPath('data.0.id_responsable', $responsable->id)
            ->assertJsonPath('data.0.nombre_responsable', 'Luis Supervisor')
            ->assertJsonPath('data.0.identificacion_usuario_crea', '1000000001')
            ->assertJsonPath('data.0.nombre_usuario_crea', 'Ana Instaladora')
            ->assertJsonPath('data.0.tareas', null)
            // Los adjuntos se consultan aparte por el código del seguimiento;
            // aquí solo va cuántos tiene.
            ->assertJsonMissingPath('data.0.adjuntos')
            ->assertJsonPath('data.0.cantidad_adjuntos', 1);
    }

    public function test_filtra_por_codigo_de_obra(): void
    {
        $idA = $this->crearContrato(['consecutivo' => '1020334']);
        $idB = $this->crearContrato(['consecutivo' => '102033']);
        Sanctum::actingAs($this->crearUsuario());

        $this->crearSeguimiento($idA, ['descripcion' => 'Obra A']);
        $this->crearSeguimiento($idB, ['descripcion' => 'Obra B']);

        // Igualdad exacta: «102033» no trae la «1020334».
        $this->getJson(self::RUTA.'?codigo_obra=102033')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.descripcion', 'Obra B');
    }

    public function test_el_codigo_de_obra_trae_tambien_los_de_sus_remisiones(): void
    {
        $idRemision = $this->crearRemision(['consecutivo' => '045', 'consecutivo_obra' => '1020334', 'obra' => 'Torre Verde']);
        $idContrato = (int) DB::table('contratos')->where('consecutivo', '1020334')->value('id');
        $idOtraRemision = $this->crearRemision(['consecutivo' => '046', 'consecutivo_obra' => '9999999']);
        Sanctum::actingAs($this->crearUsuario());

        $this->crearSeguimiento($idContrato, ['descripcion' => 'De la obra', 'fechaCrea' => '2026-09-21']);
        $this->crearSeguimiento($idRemision, ['descripcion' => 'De la remisión', 'modulo' => 'instalacion_remision', 'fechaCrea' => '2026-09-22']);
        $this->crearSeguimiento($idOtraRemision, ['descripcion' => 'De otra obra', 'modulo' => 'instalacion_remision']);

        $this->getJson(self::RUTA.'?codigo_obra=1020334')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.descripcion', 'De la remisión')
            ->assertJsonPath('data.0.origen', 'remision')
            ->assertJsonPath('data.0.codigo_remision', '045')
            ->assertJsonPath('data.0.codigo_obra', '1020334')
            ->assertJsonPath('data.0.id_contrato', $idContrato)
            ->assertJsonPath('data.0.nombre_obra', 'Torre Verde')
            ->assertJsonPath('data.1.descripcion', 'De la obra')
            ->assertJsonPath('data.1.origen', 'obra')
            ->assertJsonPath('data.1.codigo_remision', null);

        $this->getJson(self::RUTA.'?codigo_obra=1020334&origen=obra')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.descripcion', 'De la obra');

        $this->getJson(self::RUTA.'?codigo_remision=045')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.descripcion', 'De la remisión');

        $this->getJson(self::RUTA.'?origen=remision')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_no_confunde_un_seguimiento_de_obra_con_uno_de_remision_del_mismo_id(): void
    {
        // idRegistro 1 es el contrato 1 en el de obra y la remisión 1 en el de
        // remisión: el módulo decide a qué tabla apunta.
        $idRemision = $this->crearRemision(['consecutivo' => '045', 'consecutivo_obra' => '1020334']);
        $idContratoDeLaRemision = (int) DB::table('contratos')->where('consecutivo', '1020334')->value('id');
        Sanctum::actingAs($this->crearUsuario());

        $this->assertSame($idRemision, $idContratoDeLaRemision);
        $this->crearSeguimiento($idContratoDeLaRemision, ['descripcion' => 'De la obra']);

        $this->getJson(self::RUTA.'?codigo_remision=045')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_filtra_por_identificacion_del_responsable(): void
    {
        $idContrato = $this->crearContrato();
        $luis = $this->crearUsuario(['identificacion' => '1053800111']);
        $marta = $this->crearUsuario(['identificacion' => '1053800222']);
        Sanctum::actingAs($this->crearUsuario());

        $this->crearSeguimiento($idContrato, ['descripcion' => 'De Luis', 'tipoSeguimiento' => 2, 'idResponsable' => $luis->id]);
        $this->crearSeguimiento($idContrato, ['descripcion' => 'De Marta', 'tipoSeguimiento' => 2, 'idResponsable' => $marta->id]);
        $this->crearSeguimiento($idContrato, ['descripcion' => 'Sin responsable']);

        $this->getJson(self::RUTA.'?identificacion_responsable=1053800111')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.descripcion', 'De Luis');
    }

    public function test_combina_los_dos_filtros(): void
    {
        $idA = $this->crearContrato(['consecutivo' => '1020334']);
        $idB = $this->crearContrato(['consecutivo' => '1020335']);
        $luis = $this->crearUsuario(['identificacion' => '1053800111']);
        Sanctum::actingAs($this->crearUsuario());

        $this->crearSeguimiento($idA, ['descripcion' => 'A de Luis', 'idResponsable' => $luis->id]);
        $this->crearSeguimiento($idA, ['descripcion' => 'A sin responsable']);
        $this->crearSeguimiento($idB, ['descripcion' => 'B de Luis', 'idResponsable' => $luis->id]);

        $this->getJson(self::RUTA.'?codigo_obra=1020334&identificacion_responsable=1053800111')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.descripcion', 'A de Luis');
    }

    public function test_devuelve_lista_vacia_si_nada_coincide(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?codigo_obra=NO-EXISTE')
            ->assertOk()
            ->assertJson(['success' => true, 'data' => [], 'meta' => ['total' => 0]]);
    }

    public function test_ordena_del_mas_reciente_al_mas_antiguo_y_decodifica_las_tareas(): void
    {
        $idContrato = $this->crearContrato();
        Sanctum::actingAs($this->crearUsuario());

        $this->crearSeguimiento($idContrato, ['descripcion' => 'Viejo', 'fechaCrea' => '2026-09-01']);
        $this->crearSeguimiento($idContrato, [
            'descripcion' => 'Nuevo',
            'fechaCrea' => '2026-09-22',
            'tipoSeguimiento' => 3,
            'tareas_seguimiento' => json_encode([['descripcion' => 'Sellar V-12', 'estado' => 1]]),
        ]);

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.0.descripcion', 'Nuevo')
            ->assertJsonPath('data.0.nombre_tipo_seguimiento', 'Tareas')
            ->assertJsonPath('data.0.tareas', [['descripcion' => 'Sellar V-12', 'estado' => 1]])
            ->assertJsonPath('data.0.cantidad_adjuntos', 0)
            ->assertJsonPath('data.1.descripcion', 'Viejo');
    }

    public function test_pagina_solo_si_se_pide(): void
    {
        $idContrato = $this->crearContrato();
        Sanctum::actingAs($this->crearUsuario());

        foreach (range(1, 3) as $numero) {
            $this->crearSeguimiento($idContrato, ['descripcion' => 'S'.$numero]);
        }

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('meta', ['total' => 3]);

        $this->getJson(self::RUTA.'?por_pagina=2&pagina=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta', ['pagina' => 2, 'por_pagina' => 2, 'total' => 3, 'ultima_pagina' => 2]);
    }

    public function test_rechaza_parametros_desconocidos_e_invalidos(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?id_contrato=5')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['query']]);

        $this->getJson(self::RUTA.'?codigo_obra[]=1&por_pagina=500&origen=contrato')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['codigo_obra', 'por_pagina', 'origen']]);
    }
}
