<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

class ConsultaContratosTest extends ApiV1TestCase
{
    private const RUTA = '/api/v1/contratos';

    public function test_exige_autenticacion(): void
    {
        $this->getJson(self::RUTA)->assertStatus(401);
    }

    public function test_un_administrador_ve_todos_los_contratos(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-000001', 'obra' => 'Torre Verde']);
        $this->crearContrato(['consecutivo' => 'CT-000002', 'obra' => 'Torre Azul']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.total', 2);
    }

    public function test_devuelve_los_campos_del_contrato_con_el_formato_acordado(): void
    {
        $this->crearContrato([
            'consecutivo' => 'CT-001042',
            'obra' => 'Edificio Torre Verde',
            'direccion' => 'Cra 43A # 1-50',
            'idMunicipioObra' => $this->crearMunicipio('Medellín'),
            'estado' => 'RADICADO',
            'fechaCrea' => '2026-03-14 08:00:00',
        ]);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.0.consecutivo', 'CT-001042')
            ->assertJsonPath('data.0.nombre_obra', 'Edificio Torre Verde')
            ->assertJsonPath('data.0.direccion', 'Cra 43A # 1-50')
            ->assertJsonPath('data.0.ciudad', 'Medellín')
            ->assertJsonPath('data.0.fecha_creacion', '2026-03-14')
            ->assertJsonPath('data.0.estado', 'RADICADO')
            ->assertJsonPath('data.0.total_remisiones', 0)
            ->assertJsonStructure(['data' => [['consecutivo', 'nombre_obra', 'direccion', 'ciudad', 'fecha_creacion', 'estado', 'total_remisiones']]]);
    }

    public function test_cuenta_las_remisiones_de_la_obra(): void
    {
        $idConRemisiones = $this->crearContrato(['consecutivo' => 'CT-A', 'fechaCrea' => '2026-03-02 08:00:00']);
        $this->crearContrato(['consecutivo' => 'CT-B', 'fechaCrea' => '2026-03-01 08:00:00']);

        // Dos radicados del mismo contrato: se suman las remisiones de ambos.
        foreach (['RAD-1' => ['001', '002'], 'RAD-2' => ['003']] as $radicado => $remisiones) {
            $idRadicado = DB::table('radicaciones')->insertGetId(['idContrato' => $idConRemisiones, 'consecutivo' => $radicado]);

            foreach ($remisiones as $codigo) {
                // Todas cuentan, en cualquier estado.
                DB::table('remisiones')->insert(['codigo' => $codigo, 'id_radicado' => $idRadicado, 'estado' => $codigo === '002' ? 3 : 2]);
            }
        }

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.0.consecutivo', 'CT-A')
            ->assertJsonPath('data.0.total_remisiones', 3)
            ->assertJsonPath('data.1.consecutivo', 'CT-B')
            ->assertJsonPath('data.1.total_remisiones', 0);

        $this->getJson(self::RUTA.'?ordenar_por=total_remisiones&orden=asc')
            ->assertOk()
            ->assertJsonPath('data.0.consecutivo', 'CT-B')
            ->assertJsonPath('data.1.consecutivo', 'CT-A');
    }

    public function test_usa_la_ciudad_del_contrato_cuando_la_obra_no_lo_tiene(): void
    {
        $this->crearContrato(['idMunicipioContrato' => $this->crearMunicipio('Rionegro')]);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.0.ciudad', 'Rionegro');
    }

    public function test_prefiere_la_ciudad_de_la_obra_sobre_la_copia_del_contrato(): void
    {
        // contratos.idMunicipio se copia de la obra al crear el contrato y queda
        // vieja si luego editan la obra: manda el de la obra.
        $this->crearContrato([
            'idMunicipioObra' => $this->crearMunicipio('Envigado'),
            'idMunicipioContrato' => $this->crearMunicipio('Medellín'),
        ]);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.0.ciudad', 'Envigado');
    }

    public function test_devuelve_ciudad_nula_cuando_no_hay_ninguna(): void
    {
        $this->crearContrato();

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.0.ciudad', null);
    }

    public function test_filtra_por_identificacion_del_participante(): void
    {
        $participante = $this->crearUsuario(['identificacion' => '123456789', 'rol' => 'asesor']);

        $suyo = $this->crearContrato(['consecutivo' => 'CT-SUYO']);
        $this->agregarParticipante($suyo, $participante->id);
        $this->crearContrato(['consecutivo' => 'CT-AJENO']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?identificacion_participante=123456789')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-SUYO');
    }

    public function test_ignora_al_participante_al_que_se_le_quito_el_contrato(): void
    {
        $participante = $this->crearUsuario(['identificacion' => '123456789', 'rol' => 'asesor']);

        $contrato = $this->crearContrato();
        $this->agregarParticipante($contrato, $participante->id, 2);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?identificacion_participante=123456789')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_cuenta_al_participante_cuyo_estado_quedo_nulo(): void
    {
        // contratos_participantes.estado no está en $fillable: updateOrCreate deja
        // el valor por defecto de la tabla, que puede ser nulo.
        $participante = $this->crearUsuario(['identificacion' => '123456789', 'rol' => 'asesor']);

        $contrato = $this->crearContrato();
        $this->agregarParticipante($contrato, $participante->id, null);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?identificacion_participante=123456789')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_devuelve_coleccion_vacia_cuando_el_participante_no_tiene_contratos(): void
    {
        $this->crearContrato();

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?identificacion_participante=000000000')
            ->assertOk()
            ->assertJson(['success' => true, 'data' => [], 'meta' => ['total' => 0]]);
    }

    public function test_un_rol_sin_vista_total_solo_ve_los_contratos_propios(): void
    {
        $asesor = $this->crearUsuario(['identificacion' => '123456789', 'rol' => 'asesor']);

        $participa = $this->crearContrato(['consecutivo' => 'CT-PARTICIPA']);
        $this->agregarParticipante($participa, $asesor->id);
        $this->crearContrato(['consecutivo' => 'CT-CREADO', 'idUsuarioCrea' => $asesor->id]);
        $this->crearContrato(['consecutivo' => 'CT-AJENO']);

        Sanctum::actingAs($asesor);

        $respuesta = $this->getJson(self::RUTA)->assertOk()->assertJsonPath('meta.total', 2);

        $consecutivos = array_column($respuesta->json('data'), 'consecutivo');
        sort($consecutivos);

        $this->assertSame(['CT-CREADO', 'CT-PARTICIPA'], $consecutivos);
    }

    public function test_no_ve_el_contrato_del_que_lo_quitaron(): void
    {
        $asesor = $this->crearUsuario(['rol' => 'asesor']);

        $this->agregarParticipante($this->crearContrato(['consecutivo' => 'CT-QUITADO']), $asesor->id, 2);
        $this->agregarParticipante($this->crearContrato(['consecutivo' => 'CT-NULO']), $asesor->id, null);

        Sanctum::actingAs($asesor);

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-NULO');
    }

    public function test_no_confunde_el_id_del_cliente_con_el_del_usuario(): void
    {
        // idCliente apunta a terceros: que coincida con el id del usuario no lo
        // hace suyo.
        $asesor = $this->crearUsuario(['rol' => 'asesor']);
        $this->crearContrato(['consecutivo' => 'CT-CLIENTE', 'idCliente' => $asesor->id]);

        Sanctum::actingAs($asesor);

        $this->getJson(self::RUTA)->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_un_usuario_sin_rol_no_ve_contratos_ajenos(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-000001']);

        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJson(['success' => true, 'data' => [], 'meta' => ['total' => 0]]);
    }

    /**
     * @dataProvider rolesQueVenTodo
     */
    public function test_los_roles_de_gestion_y_las_integraciones_ven_todos_los_contratos(string $rol): void
    {
        $this->crearContrato(['consecutivo' => 'CT-000001']);
        $this->crearContrato(['consecutivo' => 'CT-000002']);

        Sanctum::actingAs($this->crearUsuario(['rol' => $rol]));

        $this->getJson(self::RUTA)->assertOk()->assertJsonCount(2, 'data');
    }

    public static function rolesQueVenTodo(): array
    {
        return [
            'admin' => ['admin'],
            'integracion' => ['api'],
            'post-venta' => ['encargado_post_venta'],
        ];
    }

    public function test_con_varios_roles_basta_uno_que_vea_todo(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-000001']);

        $usuario = $this->crearUsuario(['rol' => 'asesor']);
        DB::table('role_user')->insert([
            'role_id' => DB::table('roles')->insertGetId(['name' => 'auditoria']),
            'user_id' => $usuario->id,
        ]);

        Sanctum::actingAs($usuario);

        $this->getJson(self::RUTA)->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_el_filtro_por_participante_no_saca_del_alcance_del_usuario(): void
    {
        $asesor = $this->crearUsuario(['identificacion' => '111111111', 'rol' => 'asesor']);
        $otro = $this->crearUsuario(['identificacion' => '999999999', 'rol' => 'asesor']);

        $compartido = $this->crearContrato(['consecutivo' => 'CT-COMPARTIDO']);
        $this->agregarParticipante($compartido, $asesor->id);
        $this->agregarParticipante($compartido, $otro->id);

        $ajeno = $this->crearContrato(['consecutivo' => 'CT-DEL-OTRO']);
        $this->agregarParticipante($ajeno, $otro->id);

        Sanctum::actingAs($asesor);

        $this->getJson(self::RUTA.'?identificacion_participante=999999999')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-COMPARTIDO');
    }

    public function test_excluye_los_contratos_sin_cliente(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-VALIDO']);
        $this->crearContrato(['consecutivo' => 'CT-BORRADOR', 'idCliente' => null]);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-VALIDO');
    }

    public function test_filtra_por_estado(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-RADICADO', 'estado' => 'RADICADO']);
        $this->crearContrato(['consecutivo' => 'CT-FINALIZADO', 'estado' => 'FINALIZADO']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?estado=FINALIZADO')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-FINALIZADO');
    }

    public function test_sin_parametros_de_paginacion_devuelve_todo_y_meta_solo_trae_el_total(): void
    {
        foreach (range(1, 30) as $numero) {
            $this->crearContrato(['consecutivo' => 'CT-'.$numero]);
        }

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $respuesta = $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonCount(30, 'data')
            ->assertJsonPath('meta.total', 30);

        $this->assertSame(['total'], array_keys($respuesta->json('meta')));
    }

    public function test_basta_por_pagina_para_activar_la_paginacion(): void
    {
        foreach (range(1, 30) as $numero) {
            $this->crearContrato(['consecutivo' => 'CT-'.$numero]);
        }

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?por_pagina=10')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.pagina', 1)
            ->assertJsonPath('meta.por_pagina', 10)
            ->assertJsonPath('meta.total', 30)
            ->assertJsonPath('meta.ultima_pagina', 3);
    }

    public function test_basta_pagina_para_activar_la_paginacion(): void
    {
        foreach (range(1, 30) as $numero) {
            $this->crearContrato(['consecutivo' => 'CT-'.$numero]);
        }

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?pagina=2')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.pagina', 2)
            ->assertJsonPath('meta.por_pagina', 25)
            ->assertJsonPath('meta.total', 30);
    }

    public function test_pagina_los_resultados(): void
    {
        foreach (range(1, 5) as $numero) {
            $this->crearContrato([
                'consecutivo' => 'CT-'.$numero,
                'fechaCrea' => sprintf('2026-03-%02d 08:00:00', $numero),
            ]);
        }

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?por_pagina=2&pagina=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.pagina', 2)
            ->assertJsonPath('meta.por_pagina', 2)
            ->assertJsonPath('meta.total', 5)
            ->assertJsonPath('meta.ultima_pagina', 3);
    }

    public function test_ordena_del_contrato_mas_reciente_al_mas_antiguo(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-VIEJO', 'fechaCrea' => '2026-01-01 08:00:00']);
        $this->crearContrato(['consecutivo' => 'CT-NUEVO', 'fechaCrea' => '2026-06-01 08:00:00']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.0.consecutivo', 'CT-NUEVO')
            ->assertJsonPath('data.1.consecutivo', 'CT-VIEJO');
    }

    public function test_filtra_por_consecutivo_de_forma_exacta(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-001042']);
        $this->crearContrato(['consecutivo' => 'CT-002099']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?consecutivo=CT-001042')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-001042');
    }

    public function test_el_consecutivo_no_coincide_por_fragmento(): void
    {
        // Con coincidencia parcial, pedir 1234 traeria tambien 123456 y no
        // habria forma de pedir solo uno.
        $this->crearContrato(['consecutivo' => '1234']);
        $this->crearContrato(['consecutivo' => '123456']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?consecutivo=1234')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', '1234');
    }

    public function test_la_identificacion_del_participante_no_coincide_por_fragmento(): void
    {
        $corta = $this->crearUsuario(['identificacion' => '1234']);
        $larga = $this->crearUsuario(['identificacion' => '123456']);

        $contratoCorta = $this->crearContrato(['consecutivo' => 'CT-CORTA']);
        $this->agregarParticipante($contratoCorta, $corta->id);

        $contratoLarga = $this->crearContrato(['consecutivo' => 'CT-LARGA']);
        $this->agregarParticipante($contratoLarga, $larga->id);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?identificacion_participante=1234')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-CORTA');
    }

    public function test_filtra_por_nombre_de_obra_sin_distinguir_mayusculas(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-CALDAS', 'obra' => 'Universidad de Caldas']);
        $this->crearContrato(['consecutivo' => 'CT-OTRA', 'obra' => 'Edificio Torre Verde']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?nombre_obra=universidad')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-CALDAS');
    }

    public function test_filtra_por_direccion(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-65', 'direccion' => 'calle 65 # 26-10']);
        $this->crearContrato(['consecutivo' => 'CT-43', 'direccion' => 'Cra 43A # 1-50']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?direccion=calle 65')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-65');
    }

    public function test_filtra_por_ciudad(): void
    {
        $this->crearContrato([
            'consecutivo' => 'CT-MZL',
            'idMunicipioObra' => $this->crearMunicipio('MANIZALES'),
        ]);
        $this->crearContrato([
            'consecutivo' => 'CT-MDE',
            'idMunicipioObra' => $this->crearMunicipio('MEDELLIN'),
        ]);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?ciudad=manizales')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.ciudad', 'MANIZALES');
    }

    public function test_filtra_por_la_ciudad_heredada_del_contrato(): void
    {
        // El filtro usa la misma expresión que se publica, así que también
        // encuentra los contratos cuya ciudad sale de contratos.idMunicipio.
        $this->crearContrato([
            'consecutivo' => 'CT-MZL',
            'idMunicipioContrato' => $this->crearMunicipio('MANIZALES'),
        ]);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?ciudad=MANIZALES')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_filtra_por_fecha_de_creacion_exacta(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-AGO', 'fechaCrea' => '2026-08-11 15:40:00']);
        $this->crearContrato(['consecutivo' => 'CT-MAR', 'fechaCrea' => '2026-03-14 08:00:00']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion=2026-08-11')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-AGO');
    }

    public function test_filtra_por_rango_de_fechas_con_extremos_inclusivos(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-ANTES', 'fechaCrea' => '2026-07-31 23:59:00']);
        $this->crearContrato(['consecutivo' => 'CT-INICIO', 'fechaCrea' => '2026-08-01 00:10:00']);
        $this->crearContrato(['consecutivo' => 'CT-MEDIO', 'fechaCrea' => '2026-08-11 15:40:00']);
        $this->crearContrato(['consecutivo' => 'CT-FIN', 'fechaCrea' => '2026-08-31 18:00:00']);
        $this->crearContrato(['consecutivo' => 'CT-DESPUES', 'fechaCrea' => '2026-09-01 00:01:00']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $respuesta = $this->getJson(self::RUTA.'?fecha_creacion_desde=2026-08-01&fecha_creacion_hasta=2026-08-31')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $consecutivos = array_column($respuesta->json('data'), 'consecutivo');
        sort($consecutivos);

        $this->assertSame(['CT-FIN', 'CT-INICIO', 'CT-MEDIO'], $consecutivos);
    }

    public function test_solo_desde_deja_el_rango_abierto_por_arriba(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-ANTES', 'fechaCrea' => '2026-07-31 08:00:00']);
        $this->crearContrato(['consecutivo' => 'CT-DESPUES', 'fechaCrea' => '2026-12-25 08:00:00']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion_desde=2026-08-01')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-DESPUES');
    }

    public function test_solo_hasta_deja_el_rango_abierto_por_abajo(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-ANTES', 'fechaCrea' => '2026-07-31 08:00:00']);
        $this->crearContrato(['consecutivo' => 'CT-DESPUES', 'fechaCrea' => '2026-12-25 08:00:00']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion_hasta=2026-08-01')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-ANTES');
    }

    public function test_un_rango_de_un_solo_dia_equivale_a_la_fecha_exacta(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-AGO', 'fechaCrea' => '2026-08-11 15:40:00']);
        $this->crearContrato(['consecutivo' => 'CT-MAR', 'fechaCrea' => '2026-03-14 08:00:00']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion_desde=2026-08-11&fecha_creacion_hasta=2026-08-11')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-AGO');
    }

    public function test_el_rango_se_combina_con_los_demas_filtros(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-SI', 'estado' => 'CREADO', 'fechaCrea' => '2026-08-11 08:00:00']);
        $this->crearContrato(['consecutivo' => 'CT-ESTADO', 'estado' => 'RADICADO', 'fechaCrea' => '2026-08-11 08:00:00']);
        $this->crearContrato(['consecutivo' => 'CT-FECHA', 'estado' => 'CREADO', 'fechaCrea' => '2026-01-05 08:00:00']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion_desde=2026-08-01&fecha_creacion_hasta=2026-08-31&estado=CREADO')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-SI');
    }

    public function test_rechaza_combinar_la_fecha_exacta_con_el_rango(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion=2026-08-11&fecha_creacion_desde=2026-08-01')
            ->assertStatus(422)
            ->assertJson(['success' => false, 'message' => 'Error de validación.'])
            ->assertJsonStructure(['errors' => ['fecha_creacion']]);
    }

    public function test_rechaza_un_rango_invertido(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion_desde=2026-08-31&fecha_creacion_hasta=2026-08-01')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['fecha_creacion_hasta']]);
    }

    public function test_acepta_un_rango_con_ambos_extremos_iguales(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion_desde=2026-08-11&fecha_creacion_hasta=2026-08-11')
            ->assertOk();
    }

    public function test_rechaza_un_extremo_del_rango_con_formato_invalido(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion_desde=01-08-2026')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['fecha_creacion_desde']]);
    }

    public function test_combina_varios_filtros_con_and(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-SI', 'obra' => 'Universidad de Caldas', 'estado' => 'CREADO']);
        $this->crearContrato(['consecutivo' => 'CT-NO', 'obra' => 'Universidad de Caldas', 'estado' => 'RADICADO']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?nombre_obra=Caldas&estado=CREADO')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-SI');
    }

    public function test_no_interpreta_los_comodines_del_valor_buscado(): void
    {
        // Sin escapar, "%" traería cualquier dirección.
        $this->crearContrato(['consecutivo' => 'CT-PORC', 'direccion' => 'Km 5 via 50% norte']);
        $this->crearContrato(['consecutivo' => 'CT-OTRA', 'direccion' => 'Cra 43A # 1-50']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?direccion=50%25')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-PORC');
    }

    public function test_un_filtro_sin_coincidencias_devuelve_coleccion_vacia(): void
    {
        $this->crearContrato(['obra' => 'Universidad de Caldas']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?nombre_obra=inexistente')
            ->assertOk()
            ->assertJson(['success' => true, 'data' => [], 'meta' => ['total' => 0]]);
    }

    public function test_rechaza_una_fecha_con_formato_invalido(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion=11-08-2026')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['fecha_creacion']]);
    }

    public function test_ordena_por_el_campo_pedido(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-B', 'obra' => 'Biblioteca']);
        $this->crearContrato(['consecutivo' => 'CT-A', 'obra' => 'Auditorio']);
        $this->crearContrato(['consecutivo' => 'CT-C', 'obra' => 'Coliseo']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $respuesta = $this->getJson(self::RUTA.'?ordenar_por=nombre_obra&orden=asc')->assertOk();

        $this->assertSame(
            ['Auditorio', 'Biblioteca', 'Coliseo'],
            array_column($respuesta->json('data'), 'nombre_obra')
        );
    }

    public function test_ordena_en_sentido_descendente(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-B', 'obra' => 'Biblioteca']);
        $this->crearContrato(['consecutivo' => 'CT-A', 'obra' => 'Auditorio']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $respuesta = $this->getJson(self::RUTA.'?ordenar_por=nombre_obra&orden=desc')->assertOk();

        $this->assertSame(
            ['Biblioteca', 'Auditorio'],
            array_column($respuesta->json('data'), 'nombre_obra')
        );
    }

    public function test_puede_ordenar_por_cualquier_campo_de_la_respuesta(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        foreach (['consecutivo', 'nombre_obra', 'direccion', 'ciudad', 'fecha_creacion', 'estado', 'total_remisiones'] as $campo) {
            $this->getJson(self::RUTA.'?ordenar_por='.$campo.'&orden=asc')
                ->assertOk();
        }
    }

    public function test_sin_parametros_ordena_por_fecha_de_creacion_descendente(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-VIEJO', 'fechaCrea' => '2026-01-01 08:00:00']);
        $this->crearContrato(['consecutivo' => 'CT-NUEVO', 'fechaCrea' => '2026-06-01 08:00:00']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.0.consecutivo', 'CT-NUEVO')
            ->assertJsonPath('data.1.consecutivo', 'CT-VIEJO');
    }

    public function test_el_orden_se_conserva_al_paginar(): void
    {
        foreach (['D', 'A', 'C', 'B'] as $letra) {
            $this->crearContrato(['consecutivo' => 'CT-'.$letra, 'obra' => 'Obra '.$letra]);
        }

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $primera = $this->getJson(self::RUTA.'?ordenar_por=nombre_obra&orden=asc&por_pagina=2&pagina=1')->assertOk();
        $segunda = $this->getJson(self::RUTA.'?ordenar_por=nombre_obra&orden=asc&por_pagina=2&pagina=2')->assertOk();

        $this->assertSame(['Obra A', 'Obra B'], array_column($primera->json('data'), 'nombre_obra'));
        $this->assertSame(['Obra C', 'Obra D'], array_column($segunda->json('data'), 'nombre_obra'));
    }

    public function test_rechaza_ordenar_por_un_campo_no_publicado(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?ordenar_por=idUsuarioCrea')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['ordenar_por']]);
    }

    public function test_rechaza_un_sentido_de_orden_invalido(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?orden=ascendente')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['orden']]);
    }

    public function test_filtra_por_dos_estados_a_la_vez(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-CREADO', 'estado' => 'CREADO']);
        $this->crearContrato(['consecutivo' => 'CT-RADICADO', 'estado' => 'RADICADO']);
        $this->crearContrato(['consecutivo' => 'CT-ANULADO', 'estado' => 'ANULADO']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $respuesta = $this->getJson(self::RUTA.'?estado=CREADO&estado=RADICADO')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $consecutivos = array_column($respuesta->json('data'), 'consecutivo');
        sort($consecutivos);

        $this->assertSame(['CT-CREADO', 'CT-RADICADO'], $consecutivos);
    }

    public function test_filtra_por_dos_obras_a_la_vez(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-UNI', 'obra' => 'Universidad de Caldas']);
        $this->crearContrato(['consecutivo' => 'CT-COL', 'obra' => 'Colegio San José']);
        $this->crearContrato(['consecutivo' => 'CT-TORRE', 'obra' => 'Torre Verde']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $respuesta = $this->getJson(self::RUTA.'?nombre_obra=universidad&nombre_obra=colegio')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $consecutivos = array_column($respuesta->json('data'), 'consecutivo');
        sort($consecutivos);

        $this->assertSame(['CT-COL', 'CT-UNI'], $consecutivos);
    }

    public function test_filtra_por_varias_ciudades(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-MZL', 'idMunicipioObra' => $this->crearMunicipio('MANIZALES')]);
        $this->crearContrato(['consecutivo' => 'CT-MDE', 'idMunicipioObra' => $this->crearMunicipio('MEDELLIN')]);
        $this->crearContrato(['consecutivo' => 'CT-BOG', 'idMunicipioObra' => $this->crearMunicipio('BOGOTA')]);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?ciudad=manizales&ciudad=bogota')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_filtra_por_varias_identificaciones_de_participante(): void
    {
        $uno = $this->crearUsuario(['identificacion' => '111111111']);
        $dos = $this->crearUsuario(['identificacion' => '222222222']);

        $contratoUno = $this->crearContrato(['consecutivo' => 'CT-UNO']);
        $this->agregarParticipante($contratoUno, $uno->id);

        $contratoDos = $this->crearContrato(['consecutivo' => 'CT-DOS']);
        $this->agregarParticipante($contratoDos, $dos->id);

        $this->crearContrato(['consecutivo' => 'CT-SIN-NADIE']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?identificacion_participante=111111111&identificacion_participante=222222222')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_filtra_por_varios_dias_exactos(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-AGO', 'fechaCrea' => '2026-08-11 15:40:00']);
        $this->crearContrato(['consecutivo' => 'CT-SEP', 'fechaCrea' => '2026-09-01 08:00:00']);
        $this->crearContrato(['consecutivo' => 'CT-MAR', 'fechaCrea' => '2026-03-14 08:00:00']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?fecha_creacion=2026-08-11&fecha_creacion=2026-09-01')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_varios_valores_del_mismo_filtro_van_con_or_y_los_filtros_distintos_con_and(): void
    {
        // (CREADO o RADICADO) Y Manizales: el estado ANULADO de Manizales queda
        // fuera, y el CREADO de Medellín también.
        $mzl = $this->crearMunicipio('MANIZALES');
        $mde = $this->crearMunicipio('MEDELLIN');

        $this->crearContrato(['consecutivo' => 'CT-SI', 'estado' => 'CREADO', 'idMunicipioObra' => $mzl]);
        $this->crearContrato(['consecutivo' => 'CT-SI-2', 'estado' => 'RADICADO', 'idMunicipioObra' => $mzl]);
        $this->crearContrato(['consecutivo' => 'CT-NO-ESTADO', 'estado' => 'ANULADO', 'idMunicipioObra' => $mzl]);
        $this->crearContrato(['consecutivo' => 'CT-NO-CIUDAD', 'estado' => 'CREADO', 'idMunicipioObra' => $mde]);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $respuesta = $this->getJson(self::RUTA.'?estado=CREADO&estado=RADICADO&ciudad=MANIZALES')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $consecutivos = array_column($respuesta->json('data'), 'consecutivo');
        sort($consecutivos);

        $this->assertSame(['CT-SI', 'CT-SI-2'], $consecutivos);
    }

    public function test_un_valor_suelto_sigue_funcionando_igual(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-CREADO', 'estado' => 'CREADO']);
        $this->crearContrato(['consecutivo' => 'CT-RADICADO', 'estado' => 'RADICADO']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?estado=CREADO')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-CREADO');
    }

    public function test_rechaza_un_valor_invalido_dentro_de_la_lista(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?estado=CREADO&estado=INVENTADO')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['estado']]);
    }

    public function test_agrupa_el_error_bajo_el_nombre_del_filtro_sin_el_indice(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $errores = $this->getJson(self::RUTA.'?estado=INVENTADO')
            ->assertStatus(422)
            ->json('errors');

        $this->assertSame(['estado'], array_keys($errores));
    }

    public function test_rechaza_un_valor_vacio_en_la_lista(): void
    {
        // Sin esto, un valor vacío se traduciría en LIKE '%%' y devolvería todo
        // haciendo creer que el filtro se aplicó.
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?nombre_obra=')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['nombre_obra']]);
    }

    public function test_rechaza_mas_valores_de_los_permitidos_en_un_filtro(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $consulta = implode('&', array_map(
            fn ($numero) => 'consecutivo=CT-'.$numero,
            range(1, 51)
        ));

        $this->getJson(self::RUTA.'?'.$consulta)
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['consecutivo']]);
    }

    public function test_sigue_aceptando_la_sintaxis_con_corchetes(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-CREADO', 'estado' => 'CREADO']);
        $this->crearContrato(['consecutivo' => 'CT-RADICADO', 'estado' => 'RADICADO']);
        $this->crearContrato(['consecutivo' => 'CT-ANULADO', 'estado' => 'ANULADO']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?estado[]=CREADO&estado[]=RADICADO')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_un_filtro_de_un_solo_valor_repetido_toma_el_ultimo(): void
    {
        foreach (range(1, 10) as $numero) {
            $this->crearContrato(['consecutivo' => 'CT-'.$numero]);
        }

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?por_pagina=2&por_pagina=5')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.por_pagina', 5);
    }

    public function test_decodifica_los_valores_de_la_query_string(): void
    {
        $this->crearContrato(['consecutivo' => 'CT-CALDAS', 'obra' => 'Universidad de Caldas']);
        $this->crearContrato(['consecutivo' => 'CT-OTRA', 'obra' => 'Torre Verde']);

        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?nombre_obra=universidad%20de%20caldas')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.consecutivo', 'CT-CALDAS');
    }

    public function test_rechaza_un_parametro_desconocido_con_422(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?participante=123456789')
            ->assertStatus(422)
            ->assertJson(['success' => false, 'message' => 'Error de validación.'])
            ->assertJsonStructure(['errors' => ['query']]);
    }

    public function test_rechaza_un_estado_invalido(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?estado=INVENTADO')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['estado']]);
    }

    public function test_rechaza_un_per_page_por_encima_del_maximo(): void
    {
        Sanctum::actingAs($this->crearUsuario(['rol' => 'admin']));

        $this->getJson(self::RUTA.'?por_pagina=500')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['por_pagina']]);
    }
}
