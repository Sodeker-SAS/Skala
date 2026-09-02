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
            $idContrato = $this->crearContrato([
                'consecutivo' => $atributos['consecutivo_obra'] ?? '1245235',
                'obra' => $atributos['obra'] ?? 'Universidad de Caldas',
            ]);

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
        ]);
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
