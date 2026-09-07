<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\RespondeJson;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Autenticación de la API v1.
 *
 * Convive con POST /api/get-token (Api\LoginController), que siguen usando las
 * integraciones existentes y no se toca. Este endpoint corrige dos cosas de
 * aquel: valida que el usuario esté activo —como ya hace el login web— y emite
 * un token con caducidad.
 *
 * El login entrega el token y nada más; quién es el usuario se consulta aparte,
 * en GET /api/v1/auth/usuario.
 */
class AutenticacionController extends Controller
{
    use RespondeJson;

    /**
     * Estado de users que habilita el acceso. Auth\LoginController::credentials()
     * aplica la misma condición en el login web.
     */
    private const USUARIO_ACTIVO = 1;

    private const NOMBRE_TOKEN = 'api-v1-login';

    /**
     * Vigencia del token emitido aquí.
     *
     * Se fija por token —tercer argumento de createToken()— y no en
     * config/sanctum.php, porque la caducidad global alcanzaría también a los
     * tokens de POST /api/get-token: la integración de Skala Mobile guarda uno
     * de larga vida y dejaría de funcionar de golpe.
     */
    private const MINUTOS_VIGENCIA_TOKEN = 15;

    public function login(Request $request): JsonResponse
    {
        $validador = Validator::make($request->all(), [
            // 'string' y no 'email': los conductores entran con su identificación
            // pelada en la columna email, y la validación de formato los dejaría
            // fuera antes de llegar a comprobar las credenciales.
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'El correo es obligatorio.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $credenciales = $validador->validated();

        $usuario = User::where('email', $credenciales['email'])->first();

        // Un mensaje genérico para usuario inexistente y contraseña incorrecta:
        // distinguirlos permitiría averiguar qué correos están registrados.
        // Hash::check se ejecuta siempre que haya usuario, así el tiempo de
        // respuesta no delata la existencia de la cuenta.
        if (! $usuario || ! Hash::check($credenciales['password'], $usuario->password)) {
            return $this->fail('Las credenciales no son correctas.', 401);
        }

        if ((int) $usuario->estado !== self::USUARIO_ACTIVO) {
            return $this->fail('La cuenta está inactiva. Contacta al administrador.', 403);
        }

        $expiraEn = now()->addMinutes(self::MINUTOS_VIGENCIA_TOKEN);

        // Solo lo que tiene que ver con el token. Quién es el usuario se pide a
        // usuario(), y así el login no vuelve a crecer cada vez que la app
        // necesita un dato más del perfil.
        return $this->ok([
            'token' => $usuario->createToken(self::NOMBRE_TOKEN, ['*'], $expiraEn)->plainTextToken,
            // El consumidor necesita saber cuándo renovar sin tener que
            // codificar los 15 minutos por su cuenta.
            'expira_en' => $expiraEn->toIso8601String(),
            'vigencia_minutos' => self::MINUTOS_VIGENCIA_TOKEN,
        ]);
    }

    /**
     * GET /api/v1/auth/usuario
     *
     * Quién es el dueño del token. No recibe parámetros: siempre responde por el
     * usuario autenticado, para que un token no pueda consultar el perfil de
     * otro.
     */
    public function usuario(Request $request): JsonResponse
    {
        // Mismo criterio que el resto de la API v1: un parámetro mal escrito se
        // rechaza en vez de ignorarse en silencio.
        if ($request->query() !== []) {
            return $this->fail('Error de validación.', 422, [
                'query' => ['Este endpoint no acepta parámetros de consulta.'],
            ]);
        }

        $usuario = $request->user();

        return $this->ok([
            'identificacion' => $usuario->identificacion,
            'nombre' => $usuario->name,
            // Un usuario puede tener varios roles; se publica el primero, igual
            // que hace la aplicación web al decidir qué menú mostrar.
            'rol' => $usuario->roles->first()?->name,
        ]);
    }
}
