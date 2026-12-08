<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Base de las pruebas de la API v1.
 *
 * Skala no lleva su esquema en migraciones (viene de un dump heredado), así que
 * cada prueba levanta en SQLite en memoria solo las tablas que tocan estos dos
 * endpoints. Es autocontenido: no necesita el contenedor mysql_db_skala ni deja
 * rastro en ninguna base real.
 */
abstract class ApiV1TestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite_api_pruebas',
            'database.connections.sqlite_api_pruebas' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => false,
            ],
        ]);

        DB::purge();

        $this->crearEsquema();
    }

    private function crearEsquema(): void
    {
        Schema::create('users', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->string('name');
            $tabla->string('email');
            $tabla->string('password');
            $tabla->string('identificacion')->nullable();
            $tabla->string('estado')->nullable();
            $tabla->timestamps();
        });

        Schema::create('roles', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->string('name');
            $tabla->string('description')->nullable();
            $tabla->timestamps();
        });

        Schema::create('role_user', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('role_id');
            $tabla->integer('user_id');
            $tabla->timestamps();
        });

        Schema::create('obras', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->string('nombre')->nullable();
            $tabla->string('direccion')->nullable();
            $tabla->integer('idMunicipio')->nullable();
        });

        Schema::create('municipios', function (Blueprint $tabla) {
            $tabla->increments('id_municipio');
            $tabla->string('municipio');
            $tabla->string('codigo_dian')->nullable();
        });

        Schema::create('contratos', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->string('consecutivo')->nullable();
            $tabla->integer('idCliente')->nullable();
            $tabla->integer('idObra')->nullable();
            $tabla->integer('idUsuarioCrea')->nullable();
            $tabla->integer('idMunicipio')->nullable();
            $tabla->string('estado')->nullable();
            $tabla->timestamp('fechaCrea')->nullable();
            $tabla->tinyInteger('postVenta')->nullable();
            $tabla->timestamps();
        });

        Schema::create('contratos_participantes', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('idContrato');
            $tabla->integer('idUsuario');
            $tabla->integer('estado')->nullable();
        });

        Schema::create('radicaciones', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('idContrato')->nullable();
            $tabla->string('consecutivo')->nullable();
        });

        Schema::create('remisiones', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->string('codigo')->nullable();
            $tabla->integer('id_radicado')->nullable();
            $tabla->date('fecha')->nullable();
            $tabla->integer('estado')->nullable();
            $tabla->integer('id_transportadora')->nullable();
            $tabla->integer('id_conductor')->nullable();
            $tabla->integer('id_vehiculo')->nullable();
            $tabla->string('sello_seguridad')->nullable();
            $tabla->string('valor')->nullable();
            $tabla->text('observaciones')->nullable();
            $tabla->text('firma_transportador')->nullable();
            $tabla->dateTime('fecha_firma_transportador')->nullable();
            $tabla->text('observacion_transportador')->nullable();
            $tabla->text('firma_recibe_obra')->nullable();
            $tabla->dateTime('fecha_firma_recibe_obra')->nullable();
            $tabla->text('observacion_recibe_obra')->nullable();
            $tabla->timestamps();
        });

        Schema::create('transportadoras', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->string('descripcion')->nullable();
        });

        Schema::create('vehiculos', function (Blueprint $tabla) {
            $tabla->increments('id');
            // La placa se guarda en `descripcion`, igual que en produccion.
            $tabla->string('descripcion')->nullable();
        });

        Schema::create('tipos_etiquetas', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->string('descripcion')->nullable();
        });

        Schema::create('ordenes_produccion_radicados', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->string('orden_produccion')->nullable();
            $tabla->integer('id_radicado')->nullable();
            $tabla->string('descripcion')->nullable();
            $tabla->integer('cantidad_estructuras')->nullable();
            $tabla->integer('id_item_radicado')->nullable();
            $tabla->string('ubicacion')->nullable();
            $tabla->string('alto')->nullable();
            $tabla->string('largo')->nullable();
        });

        Schema::create('radicaciones_items', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('idRadicacion')->nullable();
            $tabla->integer('idItemContrato')->nullable();
        });

        Schema::create('contratos_lines', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('idContrato')->nullable();
            $tabla->string('campo4')->nullable();
            $tabla->string('campo6')->nullable();
            $tabla->string('campo8')->nullable();
        });

        Schema::create('ordenes_produccion_detalles', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('id_orden_produccion')->nullable();
            $tabla->integer('id_tipo_etiqueta')->nullable();
            $tabla->integer('pieza')->nullable();
            $tabla->string('codigo_producto')->nullable();
            $tabla->string('codigo_producto_temp')->nullable();
            $tabla->integer('id_usuario_modifica')->nullable();
            $tabla->timestamps();
            $tabla->integer('estado')->nullable();
            $tabla->integer('consecutivo_etiqueta')->nullable();
            $tabla->string('cantidad')->nullable();
        });

        Schema::create('ordenes_produccion_piezas', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('id_orden_produccion');
            $tabla->integer('pieza');
            $tabla->tinyInteger('estado_recibe_obra')->nullable();
            $tabla->dateTime('fecha_recibe_obra')->nullable();
            $tabla->integer('id_usuario_recibe_obra')->nullable();
            $tabla->decimal('porcentaje_instalacion', 5, 2)->nullable();
            $tabla->tinyInteger('estado_instalacion')->nullable();
            $tabla->dateTime('fecha_instalacion')->nullable();
            $tabla->integer('id_usuario_instalacion')->nullable();
            $tabla->json('proceso_instalacion')->nullable();
            $tabla->json('historial')->nullable();
            $tabla->integer('id_usuario_crea')->nullable();
            $tabla->integer('id_usuario_modifica')->nullable();
            $tabla->timestamps();
            $tabla->unique(['id_orden_produccion', 'pieza']);
        });

        Schema::create('remisiones_lines', function (Blueprint $tabla) {
            $tabla->increments('id');
            $tabla->integer('id_remision')->nullable();
            $tabla->integer('id_orden_produccion_detalle')->nullable();
            $tabla->integer('estado')->nullable();
            $tabla->integer('cantidad_recibida')->nullable();
            $tabla->dateTime('fecha_recepcion')->nullable();
            $tabla->integer('id_usuario_recibe')->nullable();
            $tabla->integer('id_usuario_modifica')->nullable();
            $tabla->timestamps();
        });

        Schema::create('personal_access_tokens', function (Blueprint $tabla) {
            $tabla->bigIncrements('id');
            $tabla->morphs('tokenable');
            $tabla->string('name');
            $tabla->string('token', 64)->unique();
            $tabla->text('abilities')->nullable();
            $tabla->timestamp('last_used_at')->nullable();
            $tabla->timestamp('expires_at')->nullable();
            $tabla->timestamps();
        });
    }

    /* ---------------------------------------------------------------- */
    /* Sembrado */
    /* ---------------------------------------------------------------- */

    protected function crearUsuario(array $atributos = []): \App\Models\User
    {
        $atributos = array_merge([
            'name' => 'Usuario de prueba',
            'email' => 'usuario'.uniqid().'@skala.test',
            'password' => Hash::make('secreto123'),
            'identificacion' => '1000000000',
            'estado' => '1',
        ], $atributos);

        $rol = $atributos['rol'] ?? null;
        unset($atributos['rol']);

        $usuario = \App\Models\User::create($atributos);

        if ($rol !== null) {
            $idRol = DB::table('roles')->where('name', $rol)->value('id')
                ?: DB::table('roles')->insertGetId(['name' => $rol]);

            DB::table('role_user')->insert(['role_id' => $idRol, 'user_id' => $usuario->id]);
        }

        return $usuario->fresh();
    }

    protected function crearMunicipio(string $nombre): int
    {
        return DB::table('municipios')->insertGetId(['municipio' => $nombre]);
    }

    protected function crearContrato(array $atributos = []): int
    {
        $idObra = DB::table('obras')->insertGetId([
            'nombre' => $atributos['obra'] ?? 'Edificio Torre Verde',
            'direccion' => $atributos['direccion'] ?? 'Cra 43A # 1-50',
            'idMunicipio' => $atributos['idMunicipioObra'] ?? null,
        ]);

        return DB::table('contratos')->insertGetId([
            'idMunicipio' => $atributos['idMunicipioContrato'] ?? null,
            'consecutivo' => $atributos['consecutivo'] ?? 'CT-000001',
            // array_key_exists y no ??: una prueba necesita pasar null explícito
            // para simular un contrato borrador sin cliente.
            'idCliente' => array_key_exists('idCliente', $atributos) ? $atributos['idCliente'] : 900,
            'idObra' => $idObra,
            'idUsuarioCrea' => $atributos['idUsuarioCrea'] ?? 999,
            'estado' => $atributos['estado'] ?? 'RADICADO',
            'fechaCrea' => $atributos['fechaCrea'] ?? '2026-03-14 08:00:00',
            'postVenta' => $atributos['postVenta'] ?? null,
        ]);
    }

    /**
     * Crea una remisión con toda su cadena hasta la obra:
     * remisión → radicado → contrato → obra.
     */
    protected function crearRemision(array $atributos = []): int
    {
        $idRadicado = null;

        if (($atributos['con_radicado'] ?? true) === true) {
            $idContrato = $this->crearContrato(array_filter([
                'consecutivo' => $atributos['consecutivo_obra'] ?? '1245235',
                'obra' => $atributos['obra'] ?? 'Universidad de Caldas',
                'direccion' => $atributos['direccion_obra'] ?? null,
                'idMunicipioObra' => $atributos['idMunicipioObra'] ?? null,
                'idMunicipioContrato' => $atributos['idMunicipioContrato'] ?? null,
            ], fn ($valor) => $valor !== null));

            $idRadicado = DB::table('radicaciones')->insertGetId([
                'idContrato' => $idContrato,
                'consecutivo' => $atributos['consecutivo_radicado'] ?? 'RAD-001',
            ]);
        }

        return DB::table('remisiones')->insertGetId([
            'codigo' => $atributos['consecutivo'] ?? '001',
            'id_radicado' => $idRadicado,
            'fecha' => $atributos['fecha'] ?? '2026-08-11',
            'estado' => $atributos['estado'] ?? 2,
            'id_transportadora' => $atributos['id_transportadora'] ?? null,
            'id_conductor' => $atributos['id_conductor'] ?? null,
            'id_vehiculo' => $atributos['id_vehiculo'] ?? null,
            'sello_seguridad' => $atributos['sello_seguridad'] ?? null,
            'valor' => $atributos['valor'] ?? null,
            'observaciones' => $atributos['observaciones'] ?? null,
        ]);
    }

    /**
     * Añade a la remisión una línea de despacho, con su etiqueta y su orden de
     * producción.
     */
    protected function agregarLineaRemision(int $idRemision, array $atributos = []): void
    {
        $this->crearEtiqueta($atributos, $idRemision);
    }

    /**
     * Crea una etiqueta (detalle de orden de producción) y, si se indica una
     * remisión, la despacha en ella.
     *
     * La orden y el tipo se reutilizan cuando ya existen con esa descripción,
     * para poder armar un juego de varias etiquetas de la misma pieza.
     */
    protected function crearEtiqueta(array $atributos = [], ?int $idRemision = null): void
    {
        $tipoEtiqueta = $atributos['tipo_etiqueta'] ?? 'Marco';
        $ordenProduccion = $atributos['orden_produccion'] ?? 'OP-001';

        $idTipoEtiqueta = DB::table('tipos_etiquetas')->where('descripcion', $tipoEtiqueta)->value('id')
            ?: DB::table('tipos_etiquetas')->insertGetId(['descripcion' => $tipoEtiqueta]);

        $idOrden = DB::table('ordenes_produccion_radicados')->where('orden_produccion', $ordenProduccion)->value('id')
            ?: DB::table('ordenes_produccion_radicados')->insertGetId(['orden_produccion' => $ordenProduccion]);

        $idDetalle = DB::table('ordenes_produccion_detalles')->insertGetId([
            'id_orden_produccion' => $idOrden,
            'id_tipo_etiqueta' => $idTipoEtiqueta,
            'pieza' => $atributos['pieza'] ?? 1,
            'codigo_producto' => $atributos['codigo_producto'] ?? 'PRD-001',
            'codigo_producto_temp' => $atributos['codigo_producto_temp'] ?? null,
            'consecutivo_etiqueta' => $atributos['consecutivo_etiqueta'] ?? 1,
            'estado' => $atributos['estado'] ?? 1,
            'cantidad' => $atributos['cantidad'] ?? '2',
        ]);

        if ($idRemision !== null) {
            DB::table('remisiones_lines')->insert([
                'id_remision' => $idRemision,
                'id_orden_produccion_detalle' => $idDetalle,
                'estado' => $atributos['estado_linea'] ?? 1,
            ]);
        }
    }

    protected function agregarParticipante(int $idContrato, int $idUsuario, ?int $estado = 1): void
    {
        DB::table('contratos_participantes')->insert([
            'idContrato' => $idContrato,
            'idUsuario' => $idUsuario,
            'estado' => $estado,
        ]);
    }
}
