<?php

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

    /**
     * Mismo sobre que ok(), pero escrito elemento a elemento a medida que el
     * iterable los produce. Es para respuestas con imágenes en base64: con un
     * generador, en memoria solo hay un elemento a la vez por grande que sea
     * la respuesta.
     */
    protected function okEnStreaming(iterable $data, array $meta): StreamedResponse
    {
        return response()->stream(function () use ($data, $meta) {
            echo '{"success":true,"data":[';

            $primero = true;

            foreach ($data as $elemento) {
                echo ($primero ? '' : ',').json_encode($elemento);
                $primero = false;
                flush();
            }

            echo '],"meta":'.json_encode($meta).'}';
        }, 200, ['Content-Type' => 'application/json']);
    }
}
