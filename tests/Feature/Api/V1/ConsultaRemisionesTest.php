<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

class ConsultaRemisionesTest extends ApiV1TestCase
{
    private const RUTA = '/api/v1/remisiones';

    public function test_exige_autenticacion(): void
    {
        $this->getJson(self::RUTA)->assertStatus(401);
    }

    public function test_devuelve_los_campos_acordados(): void
    {
        $this->crearRemision($this->despacho([
            'consecutivo' => '001',
            'fecha' => '2026-08-11',
            'estado' => 2,
            'consecutivo_obra' => '1245235',
            'obra' => 'Universidad de Caldas',
            'direccion_obra' => 'Cra 23 # 58-65',
            'idMunicipioObra' => $this->crearMunicipio('Manizales'),
            'consecutivo_radicado' => 'RAD-0012',
        ]));

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonPath('data.0.consecutivo', '001')
            ->assertJsonPath('data.0.fecha', '2026-08-11')
            ->assertJsonPath('data.0.estado', 2)
            ->assertJsonPath('data.0.nombre_estado', 'Despachado')
            ->assertJsonPath('data.0.consecutivo_obra', '1245235')
            ->assertJsonPath('data.0.nombre_obra', 'Universidad de Caldas')
            ->assertJsonPath('data.0.direccion_obra', 'Cra 23 # 58-65')
            ->assertJsonPath('data.0.ciudad_obra', 'Manizales')
            ->assertJsonPath('data.0.consecutivo_radicado', 'RAD-0012')
            ->assertJsonPath('data.0.transportadora', 'Transportes del Café')
            ->assertJsonPath('data.0.conductor', 'Pedro Pérez')
            ->assertJsonPath('data.0.identificacion_conductor', '1098765432')
            ->assertJsonPath('data.0.placa_vehiculo', 'WGX-123')
            ->assertJsonStructure(['data' => [[
                'consecutivo', 'fecha', 'estado', 'nombre_estado',
                'consecutivo_obra', 'nombre_obra', 'direccion_obra', 'ciudad_obra', 'consecutivo_radicado',
                'transportadora', 'conductor', 'identificacion_conductor',
                'placa_vehiculo',
            ]]]);
    }

    /**
     * Completa los atributos de crearRemision() con el despacho: transportadora,
     * conductor —un usuario con rol conductor— y vehículo, cada uno con su fila
     * en su tabla, que es de donde los lee el listado.
     */
    private function despacho(array $atributos = []): array
    {
        $conductor = $this->crearUsuario([
            'name' => $atributos['conductor'] ?? 'Pedro Pérez',
            'identificacion' => $atributos['identificacion_conductor'] ?? '1098765432',
            'rol' => 'conductor',
        ]);

        unset($atributos['conductor'], $atributos['identificacion_conductor']);

        return array_merge($atributos, [
            'id_transportadora' => DB::table('transportadoras')->insertGetId([
                'descripcion' => $atributos['transportadora'] ?? 'Transportes del Café',
            ]),
            'id_conductor' => $conductor->id,
            // En vehiculos la placa se guarda en `descripcion`, igual que en
            // produccion.
            'id_vehiculo' => DB::table('vehiculos')->insertGetId([
                'descripcion' => $atributos['placa_vehiculo'] ?? 'WGX-123',
            ]),
        ]);
    }

    public function test_filtra_por_el_codigo_de_la_obra(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'consecutivo_obra' => '1245235']);
        $this->crearRemision(['consecutivo' => '002', 'consecutivo_obra' => '9999999']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?consecutivo_obra=1245235')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');
    }

    public function test_trae_todas_las_remisiones_de_una_obra(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'consecutivo_obra' => '1245235']);
        $this->crearRemision(['consecutivo' => '002', 'consecutivo_obra' => '1245235']);
        $this->crearRemision(['consecutivo' => '003', 'consecutivo_obra' => '9999999']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?consecutivo_obra=1245235')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.total', 2);
    }

    public function test_filtra_por_nombre_de_obra_sin_distinguir_mayusculas(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'obra' => 'Universidad de Caldas']);
        $this->crearRemision(['consecutivo' => '002', 'obra' => 'Torre Verde']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?nombre_obra=universidad')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');
    }

    public function test_filtra_por_direccion_y_ciudad_de_la_obra(): void
    {
        $this->crearRemision([
            'consecutivo' => '001', 'consecutivo_obra' => 'OBRA-1', 'consecutivo_radicado' => 'RAD-1',
            'direccion_obra' => 'Cra 23 # 58-65', 'idMunicipioObra' => $this->crearMunicipio('Manizales'),
        ]);
        $this->crearRemision([
            'consecutivo' => '002', 'consecutivo_obra' => 'OBRA-2', 'consecutivo_radicado' => 'RAD-2',
            'direccion_obra' => 'Calle 10 # 5-20', 'idMunicipioObra' => $this->crearMunicipio('Pereira'),
        ]);

        Sanctum::actingAs($this->crearUsuario());

        // Por fragmento y sin distinguir mayúsculas, como el nombre de la obra.
        $this->getJson(self::RUTA.'?direccion_obra=cra 23')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');

        $this->getJson(self::RUTA.'?ciudad_obra=pere')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '002');
    }

    public function test_la_ciudad_sale_del_contrato_si_la_obra_no_la_tiene(): void
    {
        $this->crearRemision(['idMunicipioContrato' => $this->crearMunicipio('Chinchiná')]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.0.ciudad_obra', 'Chinchiná');
    }

    public function test_filtra_por_consecutivo_y_por_consecutivo_de_radicado(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'consecutivo_radicado' => 'RAD-0012']);
        $this->crearRemision(['consecutivo' => '002', 'consecutivo_radicado' => 'RAD-0099']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?consecutivo=001')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');

        $this->getJson(self::RUTA.'?consecutivo_radicado=RAD-0099')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '002');
    }

    public function test_los_consecutivos_no_coinciden_por_fragmento(): void
    {
        // Con coincidencia parcial, pedir la obra 1234 traeria tambien la 123456.
        $this->crearRemision(['consecutivo' => '12', 'consecutivo_obra' => '1234', 'consecutivo_radicado' => 'RAD-1']);
        $this->crearRemision(['consecutivo' => '123', 'consecutivo_obra' => '123456', 'consecutivo_radicado' => 'RAD-12']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?consecutivo_obra=1234')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo_obra', '1234');

        $this->getJson(self::RUTA.'?consecutivo=12')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '12');

        $this->getJson(self::RUTA.'?consecutivo_radicado=RAD-1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo_radicado', 'RAD-1');
    }

    public function test_el_nombre_de_la_obra_sigue_buscando_por_fragmento(): void
    {
        // Los codigos son exactos, pero los textos descriptivos no: nadie
        // escribe el nombre completo de la obra.
        $this->crearRemision(['consecutivo' => '001', 'obra' => 'Universidad de Caldas']);
        $this->crearRemision(['consecutivo' => '002', 'obra' => 'Torre Verde']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?nombre_obra=caldas')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');
    }

    public function test_filtra_por_estado(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'estado' => 1]);
        $this->crearRemision(['consecutivo' => '002', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?estado=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '002');
    }

    public function test_filtra_por_el_estado_cero(): void
    {
        // El borrador es estado 0: un filtro escrito con empty() lo descartaria.
        $this->crearRemision(['consecutivo' => '001', 'estado' => 0]);
        $this->crearRemision(['consecutivo' => '002', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?estado=0')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');
    }

    public function test_filtra_por_varios_estados_a_la_vez(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'estado' => 1]);
        $this->crearRemision(['consecutivo' => '002', 'estado' => 2]);
        $this->crearRemision(['consecutivo' => '003', 'estado' => 3]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?estado=1&estado=2')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_filtra_por_fecha_exacta_y_por_rango(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'fecha' => '2026-08-01']);
        $this->crearRemision(['consecutivo' => '002', 'fecha' => '2026-08-15']);
        $this->crearRemision(['consecutivo' => '003', 'fecha' => '2026-09-10']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?fecha=2026-08-15')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '002');

        $this->getJson(self::RUTA.'?fecha_desde=2026-08-01&fecha_hasta=2026-08-31')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_combina_los_filtros_con_and(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'consecutivo_obra' => '1245235', 'estado' => 2]);
        $this->crearRemision(['consecutivo' => '002', 'consecutivo_obra' => '1245235', 'estado' => 1]);
        $this->crearRemision(['consecutivo' => '003', 'consecutivo_obra' => '9999999', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?consecutivo_obra=1245235&estado=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');
    }

    public function test_una_remision_sin_radicado_llega_con_la_obra_en_nulo(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'con_radicado' => false]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001')
            ->assertJsonPath('data.0.consecutivo_obra', null)
            ->assertJsonPath('data.0.nombre_obra', null)
            ->assertJsonPath('data.0.consecutivo_radicado', null);
    }

    public function test_ordena_el_consecutivo_por_su_valor_numerico(): void
    {
        // Como texto, '999' quedaria por encima de '1000'.
        $this->crearRemision(['consecutivo' => '999']);
        $this->crearRemision(['consecutivo' => '1000']);
        $this->crearRemision(['consecutivo' => '99']);

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson(self::RUTA.'?ordenar_por=consecutivo&orden=asc')->assertOk();

        $this->assertSame(['99', '999', '1000'], array_column($respuesta->json('data'), 'consecutivo'));
    }

    public function test_sin_parametros_ordena_por_fecha_descendente(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'fecha' => '2026-01-01']);
        $this->crearRemision(['consecutivo' => '002', 'fecha' => '2026-06-01']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.0.consecutivo', '002')
            ->assertJsonPath('data.1.consecutivo', '001');
    }

    public function test_puede_ordenar_por_cualquier_campo_de_la_respuesta(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $campos = [
            'consecutivo', 'fecha', 'estado', 'nombre_estado',
            'consecutivo_obra', 'nombre_obra', 'direccion_obra', 'ciudad_obra', 'consecutivo_radicado',
        ];

        foreach ($campos as $campo) {
            $this->getJson(self::RUTA.'?ordenar_por='.$campo.'&orden=asc')->assertOk();
        }
    }

    public function test_sin_parametros_de_paginacion_devuelve_todo(): void
    {
        foreach (range(1, 30) as $numero) {
            $this->crearRemision(['consecutivo' => (string) $numero]);
        }

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonCount(30, 'data')
            ->assertJsonPath('meta.total', 30);

        $this->assertSame(['total'], array_keys($respuesta->json('meta')));
    }

    public function test_pagina_cuando_se_pide(): void
    {
        foreach (range(1, 30) as $numero) {
            $this->crearRemision(['consecutivo' => (string) $numero]);
        }

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?por_pagina=10&pagina=2')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.pagina', 2)
            ->assertJsonPath('meta.por_pagina', 10)
            ->assertJsonPath('meta.total', 30)
            ->assertJsonPath('meta.ultima_pagina', 3);
    }

    public function test_un_filtro_sin_coincidencias_devuelve_coleccion_vacia(): void
    {
        $this->crearRemision(['consecutivo_obra' => '1245235']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?consecutivo_obra=0000000')
            ->assertOk()
            ->assertJson(['success' => true, 'data' => [], 'meta' => ['total' => 0]]);
    }

    public function test_publica_el_nombre_de_cada_estado(): void
    {
        foreach ([0, 1, 2, 3, 4, 5] as $estado) {
            $this->crearRemision(['consecutivo' => (string) $estado, 'estado' => $estado]);
        }

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson(self::RUTA.'?ordenar_por=estado&orden=asc')->assertOk();

        $this->assertSame(
            ['Borrador', 'En Proceso', 'Despachado', 'Anulado', 'En Tránsito', 'Recibido Obra'],
            array_column($respuesta->json('data'), 'nombre_estado')
        );
    }

    public function test_filtra_por_el_nombre_del_estado(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'estado' => 2]);
        $this->crearRemision(['consecutivo' => '002', 'estado' => 1]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?nombre_estado=Despachado')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');
    }

    public function test_el_nombre_del_estado_no_distingue_mayusculas_ni_espacios(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'estado' => 1]);
        $this->crearRemision(['consecutivo' => '002', 'estado' => 2]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?nombre_estado=%20EN%20proceso%20')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');
    }

    public function test_filtra_por_varios_nombres_de_estado(): void
    {
        $this->crearRemision(['consecutivo' => '001', 'estado' => 0]);
        $this->crearRemision(['consecutivo' => '002', 'estado' => 2]);
        $this->crearRemision(['consecutivo' => '003', 'estado' => 3]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?nombre_estado=borrador&nombre_estado=despachado')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_ordena_por_el_nombre_del_estado_alfabeticamente(): void
    {
        // Los seis estados, para que el CASE del ORDER BY no se quede corto si
        // alguien agrega otro al catalogo y olvida esa expresion.
        foreach ([0, 1, 2, 3, 4, 5] as $estado) {
            $this->crearRemision(['consecutivo' => (string) $estado, 'estado' => $estado]);
        }

        Sanctum::actingAs($this->crearUsuario());

        $respuesta = $this->getJson(self::RUTA.'?ordenar_por=nombre_estado&orden=asc')->assertOk();

        $this->assertSame(
            ['Anulado', 'Borrador', 'Despachado', 'En Proceso', 'En Tránsito', 'Recibido Obra'],
            array_column($respuesta->json('data'), 'nombre_estado')
        );
    }

    public function test_rechaza_un_nombre_de_estado_inexistente(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?nombre_estado=entregado')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['nombre_estado']]);
    }

    public function test_rechaza_combinar_el_numero_con_el_nombre_del_estado(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?estado=2&nombre_estado=despachado')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['estado']]);
    }

    public function test_rechaza_un_parametro_desconocido(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        // codigo_obra fue el nombre anterior del parametro: quien siga usandolo
        // recibe un 422 que lo nombra, en vez del listado completo.
        $this->getJson(self::RUTA.'?codigo_obra=1245235')
            ->assertStatus(422)
            ->assertJson(['success' => false, 'message' => 'Error de validación.'])
            ->assertJsonStructure(['errors' => ['query']]);
    }

    public function test_rechaza_un_estado_fuera_del_rango(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?estado=9')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['estado']]);
    }

    public function test_rechaza_combinar_la_fecha_exacta_con_el_rango(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?fecha=2026-08-11&fecha_desde=2026-08-01')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['fecha']]);
    }

    public function test_rechaza_un_rango_invertido(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?fecha_desde=2026-08-31&fecha_hasta=2026-08-01')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['fecha_hasta']]);
    }

    public function test_filtra_por_la_identificacion_del_conductor(): void
    {
        $this->crearRemision($this->despacho([
            'consecutivo' => '001',
            'identificacion_conductor' => '1098765432',
        ]));
        $this->crearRemision($this->despacho([
            'consecutivo' => '002',
            'identificacion_conductor' => '1055555555',
        ]));

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?identificacion_conductor=1098765432')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_trae_todas_las_remisiones_de_un_conductor(): void
    {
        $this->crearRemision($this->despacho(['consecutivo' => '001', 'identificacion_conductor' => '1098765432']));
        $this->crearRemision($this->despacho(['consecutivo' => '002', 'identificacion_conductor' => '1098765432']));
        $this->crearRemision($this->despacho(['consecutivo' => '003', 'identificacion_conductor' => '1055555555']));

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?identificacion_conductor=1098765432')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.total', 2);
    }

    public function test_filtra_por_varios_conductores_a_la_vez(): void
    {
        $this->crearRemision($this->despacho(['consecutivo' => '001', 'identificacion_conductor' => '1098765432']));
        $this->crearRemision($this->despacho(['consecutivo' => '002', 'identificacion_conductor' => '1055555555']));
        $this->crearRemision($this->despacho(['consecutivo' => '003', 'identificacion_conductor' => '1011111111']));

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?identificacion_conductor=1098765432&identificacion_conductor=1055555555')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.total', 2);
    }

    public function test_la_identificacion_del_conductor_no_coincide_por_fragmento(): void
    {
        // Es un identificador: con coincidencia parcial, pedir la 1055 traeria
        // tambien la 10555555 y no habria forma de pedir solo una.
        $this->crearRemision($this->despacho(['consecutivo' => '001', 'identificacion_conductor' => '1055']));
        $this->crearRemision($this->despacho(['consecutivo' => '002', 'identificacion_conductor' => '1055555555']));

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?identificacion_conductor=1055')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');
    }

    public function test_el_nombre_del_conductor_busca_por_fragmento(): void
    {
        // Al nombre se le aplica el mismo criterio que al de la obra: nadie
        // escribe el nombre completo de una persona.
        $this->crearRemision($this->despacho([
            'consecutivo' => '001',
            'conductor' => 'Pedro Pérez',
            'identificacion_conductor' => '1098765432',
        ]));
        $this->crearRemision($this->despacho([
            'consecutivo' => '002',
            'conductor' => 'Ana Gómez',
            'identificacion_conductor' => '1055555555',
        ]));

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?conductor=pedro')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.conductor', 'Pedro Pérez');
    }

    public function test_filtra_por_la_transportadora(): void
    {
        $this->crearRemision($this->despacho([
            'consecutivo' => '001',
            'transportadora' => 'Transportes del Café',
            'identificacion_conductor' => '1098765432',
        ]));
        $this->crearRemision($this->despacho([
            'consecutivo' => '002',
            'transportadora' => 'Envíos del Norte',
            'identificacion_conductor' => '1055555555',
        ]));

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?transportadora=café')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.transportadora', 'Transportes del Café');
    }

    public function test_filtra_por_la_placa_del_vehiculo(): void
    {
        $this->crearRemision($this->despacho([
            'consecutivo' => '001',
            'placa_vehiculo' => 'WGX-123',
            'identificacion_conductor' => '1098765432',
        ]));
        $this->crearRemision($this->despacho([
            'consecutivo' => '002',
            'placa_vehiculo' => 'TQR-987',
            'identificacion_conductor' => '1055555555',
        ]));

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?placa_vehiculo=WGX-123')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.placa_vehiculo', 'WGX-123');
    }

    public function test_el_conductor_se_combina_con_los_demas_filtros(): void
    {
        $this->crearRemision($this->despacho([
            'consecutivo' => '001',
            'identificacion_conductor' => '1098765432',
            'estado' => 2,
        ]));
        $this->crearRemision($this->despacho([
            'consecutivo' => '002',
            'identificacion_conductor' => '1098765432',
            'estado' => 3,
        ]));

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?identificacion_conductor=1098765432&estado=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');
    }

    public function test_una_remision_sin_despacho_llega_con_esos_campos_en_nulo(): void
    {
        // Una remisión en borrador todavía no tiene a quién la lleva: los cuatro
        // campos llegan en null en vez de desaparecer del listado.
        $this->crearRemision(['consecutivo' => '001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.transportadora', null)
            ->assertJsonPath('data.0.conductor', null)
            ->assertJsonPath('data.0.identificacion_conductor', null)
            ->assertJsonPath('data.0.placa_vehiculo', null);
    }

    public function test_una_remision_sin_conductor_no_aparece_al_filtrar_por_conductor(): void
    {
        $this->crearRemision($this->despacho(['consecutivo' => '001', 'identificacion_conductor' => '1098765432']));
        $this->crearRemision(['consecutivo' => '002', 'id_conductor' => null]);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?identificacion_conductor=1098765432')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '001');
    }

    public function test_ordena_por_los_datos_del_despacho(): void
    {
        $this->crearRemision($this->despacho([
            'consecutivo' => '001',
            'conductor' => 'Pedro Pérez',
            'identificacion_conductor' => '1098765432',
        ]));
        $this->crearRemision($this->despacho([
            'consecutivo' => '002',
            'conductor' => 'Ana Gómez',
            'identificacion_conductor' => '1055555555',
        ]));

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?ordenar_por=conductor&orden=asc')
            ->assertOk()
            ->assertJsonPath('data.0.conductor', 'Ana Gómez')
            ->assertJsonPath('data.1.conductor', 'Pedro Pérez');
    }

    public function test_rechaza_ordenar_por_un_campo_no_publicado(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?ordenar_por=id_conductor')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['ordenar_por']]);
    }
}
