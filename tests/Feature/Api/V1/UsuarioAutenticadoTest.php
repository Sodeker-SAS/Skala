<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

/**
 * GET /api/v1/auth/usuario
 *
 * Dice quién es el dueño del token. Sale del login, que desde ahora solo
 * entrega el token.
 */
class UsuarioAutenticadoTest extends ApiV1TestCase
{
    private const RUTA = '/api/v1/auth/usuario';

    public function test_exige_autenticacion(): void
    {
        $this->getJson(self::RUTA)->assertStatus(401);
    }

    public function test_devuelve_identificacion_nombre_y_rol(): void
    {
        Sanctum::actingAs($this->crearUsuario([
            'name' => 'Keyner Ortiz',
            'identificacion' => '123456789',
            'rol' => 'asesor',
        ]));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'identificacion' => '123456789',
                    'nombre' => 'Keyner Ortiz',
                    'rol' => 'asesor',
                ],
            ])
            ->assertJsonStructure(['success', 'data' => ['identificacion', 'nombre', 'rol']]);
    }

    public function test_el_rol_llega_nulo_cuando_el_usuario_no_tiene(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.rol', null);
    }

    public function test_responde_por_el_dueno_del_token_y_no_por_otro_usuario(): void
    {
        // No recibe parámetros a propósito: con un id en la ruta, un token
        // cualquiera podría leer el perfil de cualquiera.
        $this->crearUsuario(['name' => 'Otro Usuario', 'identificacion' => '999', 'email' => 'otro@skala.test']);

        Sanctum::actingAs($this->crearUsuario([
            'name' => 'Keyner Ortiz',
            'identificacion' => '123456789',
        ]));

        $this->getJson(self::RUTA)
            ->assertOk()
            ->assertJsonPath('data.nombre', 'Keyner Ortiz')
            ->assertJsonPath('data.identificacion', '123456789');
    }

    public function test_no_expone_la_contrasena_ni_el_correo(): void
    {
        Sanctum::actingAs($this->crearUsuario([
            'email' => 'keyner@skala.test',
            'password' => Hash::make('secreto123'),
        ]));

        $respuesta = $this->getJson(self::RUTA)->assertOk();

        $this->assertStringNotContainsString('secreto123', $respuesta->getContent());
        $this->assertStringNotContainsString('$2y$', $respuesta->getContent());
        $this->assertStringNotContainsString('keyner@skala.test', $respuesta->getContent());
    }

    public function test_rechaza_parametros_de_consulta(): void
    {
        Sanctum::actingAs($this->crearUsuario());

        $this->getJson(self::RUTA.'?id=1')
            ->assertStatus(422)
            ->assertJsonStructure(['errors' => ['query']]);
    }

    public function test_el_token_del_login_sirve_para_consultarlo(): void
    {
        $this->crearUsuario([
            'name' => 'ANGEL CHINCHILLA',
            'email' => '91498533',
            'password' => Hash::make('91498533'),
            'identificacion' => '91498533',
            'rol' => 'conductor',
        ]);

        $token = $this->postJson('/api/v1/auth/login', [
            'email' => '91498533',
            'password' => '91498533',
        ])->assertOk()->json('data.token');

        // El recorrido completo tal como lo hará la app: entrar y preguntar
        // quién soy.
        $this->getJson(self::RUTA, ['Authorization' => 'Bearer '.$token])
            ->assertOk()
            ->assertJson(['data' => [
                'identificacion' => '91498533',
                'nombre' => 'ANGEL CHINCHILLA',
                'rol' => 'conductor',
            ]]);
    }
}
