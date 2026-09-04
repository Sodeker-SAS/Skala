<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\RespondeJson;
use App\Http\Controllers\Controller;
use App\Services\Etiquetas\ConsultaEtiquetasService;
use App\Services\Etiquetas\PorcentajeInstalacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Consulta de etiquetas de produccion por el codigo que llevan impreso.
 *
 * Es la lectura que hace un lector de codigos: se pasa el codigo y devuelve la
 * etiqueta, de que orden y obra viene, y si ya salio despachada.
 */
class EtiquetasController extends Controller
{
    use RespondeJson;

    public function __construct(
        private readonly ConsultaEtiquetasService $consultaEtiquetas,
        private readonly PorcentajeInstalacionService $porcentajeInstalacion,
    ) {}

    /**
     * POST /api/v1/etiqueta/{codigo}/porcentaje-instalacion
     *
     * Guarda cuanto lleva instalado esa etiqueta, de 0 a 100.
     *
     * A diferencia de una firma, el valor se reescribe: la instalacion avanza y
     * el porcentaje nuevo reemplaza al anterior. Solo queda el ultimo, con su
     * fecha y el usuario que lo reporto.
     */
    public function registrarPorcentaje(Request $request, string $codigo): JsonResponse
    {
        $validador = Validator::make($request->all(), [
            'porcentaje_instalacion' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'porcentaje_instalacion.required' => 'El porcentaje de instalación es obligatorio.',
            'porcentaje_instalacion.numeric' => 'El porcentaje de instalación debe ser un número.',
            'porcentaje_instalacion.min' => 'El porcentaje de instalación no puede ser menor que 0.',
            'porcentaje_instalacion.max' => 'El porcentaje de instalación no puede ser mayor que 100.',
        ]);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $resultado = $this->porcentajeInstalacion->registrar(
            $codigo,
            (float) $validador->validated()['porcentaje_instalacion'],
            $request->user()?->id
        );

        if ($resultado === PorcentajeInstalacionService::ERROR_NO_EXISTE) {
            return $this->fail('No existe una etiqueta con ese código.', 404);
        }

        return $this->ok($resultado);
    }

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
