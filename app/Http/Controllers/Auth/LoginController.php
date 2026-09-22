<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    protected function credentials(Request $request)
    {
        // Añadimos una condición extra para solo autenticar usuarios con estado 1
        return [
            'email' => $request->email,
            'password' => $request->password,
            'estado' => 1,  // Solo usuarios con estado igual a 1
        ];
    }

    protected function attemptLogin(Request $request)
    {
        // El attempt por defecto solo compara la contraseña del primer usuario con
        // ese correo; como el correo no es único, se prueba contra todos.
        $usuario = User::where('email', $request->email)
            ->where('estado', 1)
            ->get()
            ->first(fn ($usuario) => Hash::check($request->password, $usuario->password));

        if (! $usuario) {
            return false;
        }

        $this->guard()->login($usuario, $request->boolean('remember'));

        return true;
    }
}
