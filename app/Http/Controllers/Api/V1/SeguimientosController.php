<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\RespondeJson;
use App\Http\Controllers\Controller;
use App\Services\Seguimientos\ConsultaSeguimientosInstalacionService;
use App\Services\Seguimientos\ImagenBase64;
use App\Services\Seguimientos\SeguimientoInstalacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Seguimientos creados desde la API.
 *
 * Son los mismos seguimientos que se crean al entrar a un contrato en la web
 * (comentario, compromiso o tareas), pero de los módulos de instalación: de
 * una obra o de una remisión.
 */
class SeguimientosController extends Controller
{
    use RespondeJson;

    private const PARAMETROS_LISTADO = ['codigo_obra', 'codigo_remision', 'origen', 'identificacion_responsable', 'pagina', 'por_pagina'];

    /** Seguimientos por lote al pedir adjuntos. */
    private const MAXIMO_SEGUIMIENTOS_POR_LOTE = 50;

    public function __construct(
        private readonly SeguimientoInstalacionService $seguimientoInstalacion,
        private readonly ConsultaSeguimientosInstalacionService $consultaSeguimientos,
    ) {}

    /**
     * GET /api/v1/seguimientos/instalacion
     *
     * Lista los seguimientos de instalación, del más reciente al más antiguo.
     * Se puede filtrar por código de obra (trae también los de sus remisiones),
     * código de remisión, origen e identificación del responsable; sin filtros
     * trae todos. Los adjuntos no vienen aquí: ver listarAdjuntos.
     */
    public function listarInstalacion(Request $request): JsonResponse
    {
        $parametros = $request->query();

        // Un parámetro mal escrito devolvería el listado completo sin avisar.
        $desconocidos = array_diff(array_keys($parametros), self::PARAMETROS_LISTADO);

        if ($desconocidos !== []) {
            return $this->fail('Error de validación.', 422, [
                'query' => [sprintf(
                    'Parámetros no reconocidos: %s. Permitidos: %s.',
                    implode(', ', $desconocidos),
                    implode(', ', self::PARAMETROS_LISTADO)
                )],
            ]);
        }

        $validador = Validator::make($parametros, [
            'codigo_obra' => ['sometimes', 'string', 'max:50'],
            'codigo_remision' => ['sometimes', 'string', 'max:50'],
            'origen' => ['sometimes', 'string', Rule::in(array_keys(SeguimientoInstalacionService::MODULOS))],
            'identificacion_responsable' => ['sometimes', 'string', 'max:30'],
            'pagina' => ['sometimes', 'integer', 'min:1'],
            'por_pagina' => ['sometimes', 'integer', 'min:1', 'max:'.ConsultaSeguimientosInstalacionService::POR_PAGINA_MAXIMO],
        ], [
            'codigo_obra.string' => 'El código de obra debe enviarse una sola vez.',
            'codigo_obra.max' => 'El código de obra no puede superar los 50 caracteres.',
            'codigo_remision.string' => 'El código de remisión debe enviarse una sola vez.',
            'codigo_remision.max' => 'El código de remisión no puede superar los 50 caracteres.',
            'origen.string' => 'El origen debe enviarse una sola vez.',
            'origen.in' => 'El origen debe ser obra o remision.',
            'identificacion_responsable.string' => 'La identificación del responsable debe enviarse una sola vez.',
            'identificacion_responsable.max' => 'La identificación del responsable no puede superar los 30 caracteres.',
            'pagina.integer' => 'La página debe ser un número entero.',
            'pagina.min' => 'La página debe ser mayor que 0.',
            'por_pagina.integer' => 'por_pagina debe ser un número entero.',
            'por_pagina.min' => 'por_pagina debe ser mayor que 0.',
            'por_pagina.max' => 'por_pagina no puede ser mayor que '.ConsultaSeguimientosInstalacionService::POR_PAGINA_MAXIMO.'.',
        ]);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $resultado = $this->consultaSeguimientos->consultar($validador->validated());

        return $this->ok($resultado['data'], $resultado['meta']);
    }

    /**
     * POST /api/v1/seguimientos/instalacion
     *
     * Crea un seguimiento de instalación sobre una obra (codigo_obra, el
     * consecutivo del contrato) o sobre una remisión (codigo_remision), con
     * imágenes adjuntas opcionales en base64. Valida lo mismo que el formulario de la web: el compromiso
     * exige responsable y las tareas exigen al menos una tarea.
     */
    public function crearInstalacion(Request $request): JsonResponse
    {
        $entrada = $request->all();

        // Los códigos y la identificación son numéricos en la práctica y un
        // cliente JSON puede mandarlos como número; se comparan siempre como texto.
        foreach (['codigo_obra', 'codigo_remision', 'identificacion_responsable'] as $campo) {
            if (is_int($entrada[$campo] ?? null)) {
                $entrada[$campo] = (string) $entrada[$campo];
            }
        }

        $validador = Validator::make($entrada, [
            // Una de las dos: el seguimiento es de una obra o de una remisión.
            'codigo_obra' => ['required_without:codigo_remision', 'prohibits:codigo_remision', 'nullable', 'string', 'max:50'],
            'codigo_remision' => ['required_without:codigo_obra', 'nullable', 'string', 'max:50'],
            'tipo_seguimiento' => ['required', 'integer', Rule::in(SeguimientoInstalacionService::TIPOS)],
            'descripcion' => ['required', 'string', 'max:5000'],
            'identificacion_responsable' => [
                'nullable',
                'string',
                'max:30',
                'required_if:tipo_seguimiento,'.SeguimientoInstalacionService::TIPO_COMPROMISO,
            ],
            'tareas' => ['array', 'required_if:tipo_seguimiento,'.SeguimientoInstalacionService::TIPO_TAREAS],
            'tareas.*' => ['required', 'string', 'max:500'],
            'adjuntos' => ['array', 'max:10'],
            'adjuntos.*' => ['array'],
            'adjuntos.*.nombre' => ['nullable', 'string', 'max:150'],
            'adjuntos.*.contenido' => ['required', 'string'],
        ], [
            'codigo_obra.required_without' => 'Envía el código de obra o el código de remisión.',
            'codigo_obra.prohibits' => 'Envía el código de obra o el de remisión, no los dos.',
            'codigo_obra.string' => 'El código de obra debe ser texto.',
            'codigo_obra.max' => 'El código de obra no puede superar los 50 caracteres.',
            'codigo_remision.required_without' => 'Envía el código de obra o el código de remisión.',
            'codigo_remision.string' => 'El código de remisión debe ser texto.',
            'codigo_remision.max' => 'El código de remisión no puede superar los 50 caracteres.',
            'tipo_seguimiento.required' => 'El tipo de seguimiento es obligatorio.',
            'tipo_seguimiento.integer' => 'El tipo de seguimiento debe ser 1 (comentario), 2 (compromiso) o 3 (tareas).',
            'tipo_seguimiento.in' => 'El tipo de seguimiento debe ser 1 (comentario), 2 (compromiso) o 3 (tareas).',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.string' => 'La descripción debe ser texto.',
            'descripcion.max' => 'La descripción no puede superar los 5000 caracteres.',
            'identificacion_responsable.required_if' => 'El compromiso necesita un responsable.',
            'identificacion_responsable.string' => 'La identificación del responsable debe ser texto.',
            'identificacion_responsable.max' => 'La identificación del responsable no puede superar los 30 caracteres.',
            'tareas.required_if' => 'Un seguimiento de tareas necesita al menos una tarea.',
            'tareas.array' => 'Las tareas deben enviarse como lista.',
            'tareas.*.required' => 'Cada tarea debe tener una descripción.',
            'tareas.*.string' => 'Cada tarea debe ser texto.',
            'tareas.*.max' => 'Cada tarea puede tener como máximo 500 caracteres.',
            'adjuntos.array' => 'Los adjuntos deben enviarse como lista.',
            'adjuntos.max' => 'No se pueden enviar más de 10 adjuntos.',
            'adjuntos.*.array' => 'Cada adjunto debe ser un objeto con nombre y contenido.',
            'adjuntos.*.nombre.string' => 'El nombre del adjunto debe ser texto.',
            'adjuntos.*.nombre.max' => 'El nombre del adjunto no puede superar los 150 caracteres.',
            'adjuntos.*.contenido.required' => 'El contenido del adjunto es obligatorio.',
            'adjuntos.*.contenido.string' => 'El contenido del adjunto debe ser la imagen en base64.',
        ]);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $validados = $validador->validated();
        $tipo = (int) $validados['tipo_seguimiento'];

        // Se decodifican todas antes de guardar nada: una imagen mala rechaza
        // el seguimiento completo.
        $adjuntos = [];
        $erroresAdjuntos = [];

        // validated() reordena la lista (los que traen nombre quedan primero);
        // se devuelve al orden en que llegaron.
        $recibidos = $validados['adjuntos'] ?? [];
        ksort($recibidos);

        foreach ($recibidos as $posicion => $adjunto) {
            $imagen = ImagenBase64::desde($adjunto['contenido']);

            if (is_string($imagen)) {
                $erroresAdjuntos['adjuntos.'.$posicion.'.contenido'] = [$imagen];

                continue;
            }

            $adjuntos[] = ['nombre' => $adjunto['nombre'] ?? null, 'imagen' => $imagen];
        }

        if ($erroresAdjuntos !== []) {
            return $this->fail('Error de validación.', 422, $erroresAdjuntos);
        }

        $resultado = $this->seguimientoInstalacion->registrar(
            [
                'codigo_obra' => isset($validados['codigo_obra']) ? trim($validados['codigo_obra']) : null,
                'codigo_remision' => isset($validados['codigo_remision']) ? trim($validados['codigo_remision']) : null,
                'tipo_seguimiento' => $tipo,
                'descripcion' => trim($validados['descripcion']),
                'identificacion_responsable' => isset($validados['identificacion_responsable'])
                    ? trim($validados['identificacion_responsable'])
                    : null,
                // Las tareas solo cuentan en el tipo 3; en los demás se ignoran.
                'tareas' => $tipo === SeguimientoInstalacionService::TIPO_TAREAS
                    ? array_map('trim', $validados['tareas'])
                    : [],
            ],
            $adjuntos,
            $request->user()?->id,
            $request->getSchemeAndHttpHost()
        );

        if ($resultado === SeguimientoInstalacionService::ERROR_NO_EXISTE) {
            return $this->fail(isset($validados['codigo_remision'])
                ? 'No existe una remisión con ese código.'
                : 'No existe un contrato con ese código de obra.', 404);
        }

        if ($resultado === SeguimientoInstalacionService::ERROR_AMBIGUO) {
            return $this->fail(isset($validados['codigo_remision'])
                ? 'Hay más de una remisión con ese código.'
                : 'Hay más de un contrato con ese código de obra.', 409);
        }

        // Se responde como error de validación del campo, igual que cuando falta.
        if ($resultado === SeguimientoInstalacionService::ERROR_RESPONSABLE_NO_EXISTE) {
            return $this->fail('Error de validación.', 422, [
                'identificacion_responsable' => ['No existe un usuario con esa identificación.'],
            ]);
        }

        if ($resultado === SeguimientoInstalacionService::ERROR_RESPONSABLE_AMBIGUO) {
            return $this->fail('Hay más de un usuario con esa identificación.', 409);
        }

        return $this->ok($resultado, null, 201);
    }

    /**
     * GET /api/v1/seguimientos/instalacion/adjuntos?codigo_seguimiento=6205,6206
     *
     * Devuelve en base64 los adjuntos de uno o varios seguimientos de
     * instalación. La respuesta se escribe a medida que se lee cada imagen, así
     * un lote con muchas fotos no se arma entero en memoria.
     */
    public function listarAdjuntos(Request $request): JsonResponse|StreamedResponse
    {
        $desconocidos = array_diff(array_keys($request->query()), ['codigo_seguimiento']);

        if ($desconocidos !== []) {
            return $this->fail('Error de validación.', 422, [
                'query' => [sprintf('Parámetros no reconocidos: %s. Permitido: codigo_seguimiento.', implode(', ', $desconocidos))],
            ]);
        }

        $crudo = $request->query('codigo_seguimiento');

        if (! is_string($crudo) || trim($crudo) === '') {
            return $this->fail('Error de validación.', 422, [
                'codigo_seguimiento' => ['Envía uno o varios códigos de seguimiento separados por coma.'],
            ]);
        }

        $ids = array_map('trim', explode(',', $crudo));
        $invalidos = array_filter($ids, fn (string $id) => ! ctype_digit($id) || (int) $id < 1);

        if ($invalidos !== []) {
            return $this->fail('Error de validación.', 422, [
                'codigo_seguimiento' => [sprintf('Códigos no válidos: %s. Deben ser números enteros separados por coma.', implode(', ', $invalidos))],
            ]);
        }

        $ids = array_values(array_unique(array_map('intval', $ids)));

        if (count($ids) > self::MAXIMO_SEGUIMIENTOS_POR_LOTE) {
            return $this->fail('Error de validación.', 422, [
                'codigo_seguimiento' => ['No se pueden pedir más de '.self::MAXIMO_SEGUIMIENTOS_POR_LOTE.' seguimientos por lote.'],
            ]);
        }

        $total = $this->consultaSeguimientos->contarAdjuntosDe($ids);
        $adjuntos = $this->consultaSeguimientos->adjuntosDe($ids);

        // Mismo sobre {success, data, meta} que RespondeJson, escrito por partes.
        return response()->stream(function () use ($adjuntos, $total) {
            echo '{"success":true,"data":[';

            foreach ($adjuntos as $posicion => $adjunto) {
                echo ($posicion > 0 ? ',' : '').json_encode($adjunto);
                flush();
            }

            echo '],"meta":'.json_encode(['total' => $total]).'}';
        }, 200, ['Content-Type' => 'application/json']);
    }
}
