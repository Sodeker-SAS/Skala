<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\RespondeJson;
use App\Http\Controllers\Controller;
use App\Services\Piezas\ReferenciasObraService;
use Illuminate\Http\JsonResponse;

/**
 * Referencias arquitectónicas de una obra, para instalar por referencia.
 */
class ReferenciasController extends Controller
{
    use RespondeJson;

    public function __construct(private readonly ReferenciasObraService $referencias) {}

    /**
     * GET /api/v1/obras/{codigo_obra}/referencias
     *
     * Una fila por referencia (línea de contrato) con cuántas piezas tiene,
     * cuántas se recibieron en obra y cuántas faltan, van en proceso o están
     * instaladas. «Sin referencia» (id_item_contrato null) va al final.
     */
    public function index(string $codigoObra): JsonResponse
    {
        $codigoObra = trim($codigoObra);

        if ($codigoObra === '' || mb_strlen($codigoObra) > 50) {
            return $this->fail('Error de validación.', 422, ['codigo_obra' => ['El código de obra no es válido.']]);
        }

        $resultado = $this->referencias->listar($codigoObra);

        if ($resultado === ReferenciasObraService::ERROR_OBRA_NO_EXISTE) {
            return $this->fail('No existe un contrato con ese código de obra.', 404);
        }

        return $this->ok($resultado, ['total' => count($resultado)]);
    }
}
