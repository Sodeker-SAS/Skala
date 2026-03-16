<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Session\TokenMismatchException;

class VerifyCsrfToken extends Middleware
{
    /**
     * Las URIs que deben ser excluidas de la verificación CSRF.
     */
    protected $except = [
        'WebClientPrintController'
    ];

    /**
     * Sobrescribimos el manejador para capturar el error 419 y limpiar el navegador.
     */
    public function handle($request, Closure $next)
    {
        try {
            return parent::handle($request, $next);
        } catch (TokenMismatchException $e) {
            // Si hay un error de CSRF (419), enviamos la orden de limpieza total
            // Esto obligará al navegador a borrar las cookies de .sodeker.com
            return redirect($request->fullUrl())
                ->withWithContact('error', 'Su sesión ha sido reseteada por seguridad. Por favor, ingrese de nuevo.')
                ->header('Clear-Site-Data', '"cookies", "storage"');
        }
    }
}