<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginTest extends ApiV1TestCase
{
    private const RUTA = '/api/v1/auth/login';

    public function test_devuelve_el_token_con_credenciales_validas(): void
    {
        $this->crearUsuario([
            'name' => 'Keyner Ortiz',
            'email' => 'keyner@skala.test',
            'password' => Hash::make('secreto123'),
            'identificacion' => '123456789',
            'rol' => 'asesor',
        ]);

        $respuesta = $this->postJson(self::RUTA, [
            'email' => 'keyner@skala.test',
            'password' => 'secreto123',
        ]);

        $respuesta->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure(['success', 'data' => ['token', 'expira_en', 'vigencia_minutos']]);

        $this->assertNotEmpty($respuesta->json('data.token'));
    }

    public function test_no_devuelve_la_identidad_del_usuario(): void
    {
        // Quién es el usuario se pide a GET /api/v1/auth/usuario. El login se
        // queda con lo del token para no crecer con cada dato de perfil que la
        // app necesite.
        $this->crearUsuario([
            'name' => 'Keyner Ortiz',
            'email' => 'keyner@skala.test',
            'password' => Hash::make('secreto123'),
            'identificacion' => '123456789',
            'rol' => 'asesor',
        ]);

        $datos = $this->postJson(self::RUTA, [
            'email' => 'keyner@skala.test',
            'password' => 'secreto123',
        ])->assertOk()->json('data');

        $this->assertSame(['token', 'expira_en', 'vigencia_minutos'], array_keys($datos));
    }

    public function test_el_token_caduca_a_los_quince_minutos(): void
    {
        $this->crearUsuario(['email' => 'keyner@skala.test', 'password' => Hash::make('secreto123')]);

        $this->travelTo('2026-09-02 10:00:00');

        $respuesta = $this->postJson(self::RUTA, [
            'email' => 'keyner@skala.test',
            'password' => 'secreto123',
        ])->assertOk();

        $this->assertSame(15, $respuesta->json('data.vigencia_minutos'));
        $this->assertSame(
            now()->addMinutes(15)->toIso8601String(),
            $respuesta->json('data.expira_en')
        );

        $this->assertSame(
            now()->addMinutes(15)->format('Y-m-d H:i:s'),
            DB::table('personal_access_tokens')->value('expires_at')
        );

        $this->travelBack();
    }

    public function test_el_token_sirve_dentro_de_la_ventana(): void
    {
        $this->assertRespuestaDelEndpointProtegido('2026-09-02 10:14:00', 200);
    }

    public function test_el_token_deja_de_servir_pasados_los_quince_minutos(): void
    {
        $this->assertRespuestaDelEndpointProtegido('2026-09-02 10:16:00', 401);
    }

    /**
     * Autentica a las 10:00, viaja al instante indicado y consulta un endpoint
     * protegido.
     *
     * Cada escenario va en su propia prueba a propósito: RequestGuard cachea el
     * usuario que resolvió, y la aplicación sobrevive entre peticiones del mismo
     * test, así que una segunda llamada reutilizaría la autenticación de la
     * primera y el token caducado seguiría pareciendo válido. En producción cada
     * petición arranca limpia y eso no ocurre.
     */
    private function assertRespuestaDelEndpointProtegido(string $momento, int $codigoEsperado): void
    {
        $this->crearUsuario(['email' => 'keyner@skala.test', 'password' => Hash::make('secreto123')]);

        $this->travelTo('2026-09-02 10:00:00');

        $token = $this->postJson(self::RUTA, [
            'email' => 'keyner@skala.test',
            'password' => 'secreto123',
        ])->json('data.token');

        $this->travelTo($momento);

        $this->getJson('/api/v1/contratos', ['Authorization' => 'Bearer '.$token])
            ->assertStatus($codigoEsperado);

        $this->travelBack();
    }

    public function test_no_expone_la_contrasena_ni_el_hash(): void
    {
        $this->crearUsuario(['email' => 'keyner@skala.test', 'password' => Hash::make('secreto123')]);

        $respuesta = $this->postJson(self::RUTA, [
            'email' => 'keyner@skala.test',
            'password' => 'secreto123',
        ]);

        $this->assertStringNotContainsString('secreto123', $respuesta->getContent());
        $this->assertStringNotContainsString('$2y$', $respuesta->getContent());
    }

    public function test_rechaza_una_contrasena_incorrecta_con_401(): void
    {
        $this->crearUsuario(['email' => 'keyner@skala.test', 'password' => Hash::make('secreto123')]);

        $this->postJson(self::RUTA, ['email' => 'keyner@skala.test', 'password' => 'incorrecta'])
            ->assertStatus(401)
            ->assertJson(['success' => false, 'message' => 'Las credenciales no son correctas.']);
    }

    public function test_usa_el_mismo_mensaje_para_usuario_inexistente(): void
    {
        $this->postJson(self::RUTA, ['email' => 'nadie@skala.test', 'password' => 'secreto123'])
            ->assertStatus(401)
            ->assertJson(['success' => false, 'message' => 'Las credenciales no son correctas.']);
    }

    public function test_bloquea_al_usuario_inactivo_aunque_la_contrasena_sea_correcta(): void
    {
        $this->crearUsuario([
            'email' => 'inactivo@skala.test',
            'password' => Hash::make('secreto123'),
            'estado' => '0',
        ]);

        $this->postJson(self::RUTA, ['email' => 'inactivo@skala.test', 'password' => 'secreto123'])
            ->assertStatus(403)
            ->assertJson(['success' => false]);
    }

    public function test_valida_los_campos_obligatorios(): void
    {
        $this->postJson(self::RUTA, [])
            ->assertStatus(422)
            ->assertJson(['success' => false, 'message' => 'Error de validación.'])
            ->assertJsonStructure(['errors' => ['email', 'password']]);
    }

    public function test_un_conductor_entra_con_su_identificacion(): void
    {
        // Los conductores tienen su identificacion en la columna email, sin
        // dominio: es la credencial con la que entran.
        $this->crearUsuario([
            'name' => 'ANGEL CHINCHILLA',
            'email' => '91498533',
            'password' => Hash::make('91498533'),
            'identificacion' => '91498533',
            'rol' => 'conductor',
        ]);

        $respuesta = $this->postJson(self::RUTA, ['email' => '91498533', 'password' => '91498533'])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertNotEmpty($respuesta->json('data.token'));
    }

    public function test_un_identificador_sin_formato_de_correo_no_es_error_de_validacion(): void
    {
        // La regla es 'string' y no 'email' justamente para no dejar fuera a los
        // conductores: un identificador desconocido llega a comprobar
        // credenciales y responde 401, no 422.
        $this->postJson(self::RUTA, ['email' => 'no-es-un-correo', 'password' => 'secreto123'])
            ->assertStatus(401)
            ->assertJson(['success' => false, 'message' => 'Las credenciales no son correctas.']);
    }
}
