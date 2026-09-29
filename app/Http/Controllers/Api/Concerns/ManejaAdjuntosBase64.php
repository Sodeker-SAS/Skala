<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Services\Adjuntos\ImagenBase64;
use Illuminate\Http\Request;

/**
 * Adjuntos en base64 de la API v1: cómo se validan al recibirlos y cómo se
 * piden por lotes de códigos. Lo comparten seguimientos y novedades.
 */
trait ManejaAdjuntosBase64
{
    /** Imágenes por registro. */
    protected function maximoAdjuntos(): int
    {
        return 10;
    }

    /** Reglas de forma de `adjuntos`: [{nombre?, contenido}]. */
    protected function reglasAdjuntos(): array
    {
        return [
            'adjuntos' => ['array', 'max:'.$this->maximoAdjuntos()],
            'adjuntos.*' => ['array'],
            'adjuntos.*.nombre' => ['nullable', 'string', 'max:150'],
            'adjuntos.*.contenido' => ['required', 'string'],
        ];
    }

    protected function mensajesAdjuntos(): array
    {
        return [
            'adjuntos.array' => 'Los adjuntos deben enviarse como lista.',
            'adjuntos.max' => 'No se pueden enviar más de '.$this->maximoAdjuntos().' adjuntos.',
            'adjuntos.*.array' => 'Cada adjunto debe ser un objeto con nombre y contenido.',
            'adjuntos.*.nombre.string' => 'El nombre del adjunto debe ser texto.',
            'adjuntos.*.nombre.max' => 'El nombre del adjunto no puede superar los 150 caracteres.',
            'adjuntos.*.contenido.required' => 'El contenido del adjunto es obligatorio.',
            'adjuntos.*.contenido.string' => 'El contenido del adjunto debe ser la imagen en base64.',
        ];
    }

    /**
     * Decodifica todas las imágenes antes de guardar nada: una imagen mala
     * rechaza el registro completo. Los errores van por posición
     * (`adjuntos.2.contenido`) para que se sepa cuál falló.
     *
     * @param  array<int,array{nombre?:?string,contenido:string}>  $recibidos
     * @return array{0:array<int,array{nombre:?string,imagen:ImagenBase64}>,1:array<string,string[]>}
     */
    protected function decodificarAdjuntos(array $recibidos): array
    {
        // validated() reordena la lista (los que traen nombre quedan primero);
        // se devuelve al orden en que llegaron.
        ksort($recibidos);

        $adjuntos = [];
        $errores = [];

        foreach ($recibidos as $posicion => $adjunto) {
            $imagen = ImagenBase64::desde($adjunto['contenido']);

            if (is_string($imagen)) {
                $errores['adjuntos.'.$posicion.'.contenido'] = [$imagen];

                continue;
            }

            $adjuntos[] = ['nombre' => $adjunto['nombre'] ?? null, 'imagen' => $imagen];
        }

        return [$adjuntos, $errores];
    }

    /**
     * Lee `?parametro=12,15` como lista de ids. Devuelve los ids, o los errores
     * listos para un 422 si el parámetro falta, trae otro parámetro, un valor
     * no es entero positivo o supera el máximo.
     *
     * @return array{0:int[],1:?array<string,string[]>}
     */
    protected function codigosDeLaConsulta(Request $request, string $parametro, int $maximo, string $singular, string $plural): array
    {
        $desconocidos = array_diff(array_keys($request->query()), [$parametro]);

        if ($desconocidos !== []) {
            return [[], ['query' => [sprintf('Parámetros no reconocidos: %s. Permitido: %s.', implode(', ', $desconocidos), $parametro)]]];
        }

        $crudo = $request->query($parametro);

        if (! is_string($crudo) || trim($crudo) === '') {
            return [[], [$parametro => ['Envía uno o varios códigos de '.$singular.' separados por coma.']]];
        }

        $codigos = array_map('trim', explode(',', $crudo));
        $invalidos = array_filter($codigos, fn (string $codigo) => ! ctype_digit($codigo) || (int) $codigo < 1);

        if ($invalidos !== []) {
            return [[], [$parametro => [sprintf('Códigos no válidos: %s. Deben ser números enteros separados por coma.', implode(', ', $invalidos))]]];
        }

        $ids = array_values(array_unique(array_map('intval', $codigos)));

        if (count($ids) > $maximo) {
            return [[], [$parametro => ['No se pueden pedir más de '.$maximo.' '.$plural.' por lote.']]];
        }

        return [$ids, null];
    }
}
