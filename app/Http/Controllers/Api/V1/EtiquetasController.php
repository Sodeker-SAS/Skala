<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\RespondeJson;
use App\Http\Controllers\Controller;
use App\Services\Etiquetas\ConsultaEtiquetasService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Consulta de etiquetas de produccion por el codigo que llevan impreso.
 *
 * Es la lectura que hace un lector de codigos: se pasa el codigo y devuelve la
 * etiqueta, de que orden y obra viene, y si ya salio despachada.
 */
class EtiquetasController extends Controller
{
    use RespondeJson;

    public function __construct(private readonly ConsultaEtiquetasService $consultaEtiquetas) {}

    /**
     * GET /api/v1/etiqueta/{codigo}
     *
     * Devuelve la etiqueta que lleva ese codigo impreso.
     */
    public function show(Request $request, string $codigo): JsonResponse
    {
        if ($request->query() !== []) {
            return $this->fail('Error de validación.', 422, [
                'query' => ['Este endpoint no acepta parámetros de consulta.'],
            ]);
        }

        $etiqueta = $this->consultaEtiquetas->buscarPorCodigo($codigo);

        if ($etiqueta === null) {
            return $this->fail('No existe una etiqueta con ese código.', 404);
        }

        return $this->ok($etiqueta);
    }
}
