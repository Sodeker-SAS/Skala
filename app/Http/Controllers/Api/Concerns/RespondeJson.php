<?php

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Http\JsonResponse;

/**
 * Sobre de respuesta compartido por los endpoints nuevos de la API v1.
 *
 * En api.php conviven tres formatos heredados ({Titulo, Respuesta, Tipo},
 * {status, data} y {token, message}). Los endpoints anteriores se dejan como
 * están para no romper a sus consumidores; los nuevos usan este único formato
 * {success, data, meta} para que un cliente sepa siempre dónde mirar.
 */
trait RespondeJson
{
    /**
     * Respuesta correcta. $meta solo se incluye cuando hay algo que informar
     * (paginación), para no ensuciar las respuestas de un solo recurso.
     */
    protected function ok($data, ?array $meta = null, int $codigo = 200): JsonResponse
    {
        $cuerpo = ['success' => true, 'data' => $data];

        if ($meta !== null) {
            $cuerpo['meta'] = $meta;
        }

        return response()->json($cuerpo, $codigo);
    }

    /**
     * Respuesta de error. $errores lleva el detalle campo por campo en las
     * validaciones (422) y se omite en el resto.
     */
    protected function fail(string $mensaje, int $codigo, ?array $errores = null): JsonResponse
    {
        $cuerpo = ['success' => false, 'message' => $mensaje];

        if ($errores !== null) {
            $cuerpo['errors'] = $errores;
        }

        return response()->json($cuerpo, $codigo);
    }
}
