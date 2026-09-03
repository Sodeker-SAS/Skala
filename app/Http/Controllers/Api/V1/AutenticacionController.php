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
 * integraciones existentes y no se toca. Este endpoint corrige tres cosas de
 * aquel: valida que el usuario esté activo —como ya hace el login web—, devuelve
 * la identidad del usuario y no solo el token, y emite un token con caducidad.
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

        return $this->ok([
            'nombre' => $usuario->name,
            'rol' => $usuario->roles->first()?->name,
            'identificacion' => $usuario->identificacion,
            'token' => $usuario->createToken(self::NOMBRE_TOKEN, ['*'], $expiraEn)->plainTextToken,
            // El consumidor necesita saber cuándo renovar sin tener que
            // codificar los 15 minutos por su cuenta.
            'expira_en' => $expiraEn->toIso8601String(),
            'vigencia_minutos' => self::MINUTOS_VIGENCIA_TOKEN,
        ]);
    }
}
