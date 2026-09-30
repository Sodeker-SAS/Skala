<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\ManejaAdjuntosBase64;
use App\Http\Controllers\Api\Concerns\RespondeJson;
use App\Http\Controllers\Controller;
use App\Services\Novedades\ConsultaNovedadesInstalacionService;
use App\Services\Novedades\NovedadInstalacionService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Novedades de instalación sobre órdenes de producción.
 *
 * Son las mismas novedades que registran las áreas de planta desde la web
 * (ordenes_produccion_radicados_novedades), pero del proceso 8, Instalación.
 * La API solo crea, cierra y consulta novedades de ese proceso.
 */
class NovedadesController extends Controller
{
    use ManejaAdjuntosBase64;
    use RespondeJson;

    private const PARAMETROS_LISTADO = ['orden_produccion', 'codigo_remision', 'codigo_obra', 'pieza', 'pagina', 'por_pagina'];

    /** Al listar hay que acotar por al menos uno de estos. */
    private const FILTROS_PRINCIPALES = ['orden_produccion', 'codigo_remision', 'codigo_obra'];

    /** Novedades por lote al pedir adjuntos. */
    private const MAXIMO_NOVEDADES_POR_LOTE = 50;

    /**
     * Formatos de fecha y hora aceptados. Con zona (ISO 8601) se convierte a la
     * de la aplicación; sin zona se toma como hora de Bogotá.
     */
    private const FORMATOS_FECHA = ['Y-m-d H:i:s', 'Y-m-d H:i', 'Y-m-d\TH:i:sP', 'Y-m-d\TH:i:s', 'Y-m-d\TH:iP', 'Y-m-d\TH:i'];

    /** Margen para relojes de celular un poco adelantados. */
    private const TOLERANCIA_FUTURO_MINUTOS = 5;

    public function __construct(
        private readonly NovedadInstalacionService $novedadInstalacion,
        private readonly ConsultaNovedadesInstalacionService $consultaNovedades,
    ) {}

    /**
     * GET /api/v1/novedades/instalacion?orden_produccion=OP-001&pieza=3
     *
     * Novedades de instalación, de la más reciente a la más antigua, por orden
     * de producción, remisión u obra (al menos uno; varios se combinan con Y).
     * Con pieza, las de esa pieza y las de toda la orden.
     */
    public function listarInstalacion(Request $request): JsonResponse
    {
        $parametros = $request->query();

        // Un parámetro mal escrito devolvería otra cosa sin avisar.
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

        if (array_intersect(array_keys($parametros), self::FILTROS_PRINCIPALES) === []) {
            return $this->fail('Error de validación.', 422, [
                'query' => ['Envía al menos uno de estos filtros: '.implode(', ', self::FILTROS_PRINCIPALES).'.'],
            ]);
        }

        $validador = Validator::make($parametros, [
            'orden_produccion' => ['sometimes', 'string', 'max:50'],
            'codigo_remision' => ['sometimes', 'string', 'max:50'],
            'codigo_obra' => ['sometimes', 'string', 'max:50'],
            'pieza' => ['sometimes', 'integer', 'min:1'],
            'pagina' => ['sometimes', 'integer', 'min:1'],
            'por_pagina' => ['sometimes', 'integer', 'min:1', 'max:'.ConsultaNovedadesInstalacionService::POR_PAGINA_MAXIMO],
        ], [
            'orden_produccion.string' => 'El código de la orden de producción debe enviarse una sola vez.',
            'orden_produccion.max' => 'El código de la orden de producción no puede superar los 50 caracteres.',
            'codigo_remision.string' => 'El código de la remisión debe enviarse una sola vez.',
            'codigo_remision.max' => 'El código de la remisión no puede superar los 50 caracteres.',
            'codigo_obra.string' => 'El código de obra debe enviarse una sola vez.',
            'codigo_obra.max' => 'El código de obra no puede superar los 50 caracteres.',
            'pieza.integer' => 'La pieza debe ser un número entero.',
            'pieza.min' => 'La pieza debe ser mayor que 0.',
            'pagina.integer' => 'La página debe ser un número entero.',
            'pagina.min' => 'La página debe ser mayor que 0.',
            'por_pagina.integer' => 'por_pagina debe ser un número entero.',
            'por_pagina.min' => 'por_pagina debe ser mayor que 0.',
            'por_pagina.max' => 'por_pagina no puede ser mayor que '.ConsultaNovedadesInstalacionService::POR_PAGINA_MAXIMO.'.',
        ]);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $resultado = $this->consultaNovedades->consultar($validador->validated());

        return match ($resultado) {
            ConsultaNovedadesInstalacionService::ERROR_ORDEN_NO_EXISTE => $this->fail('No existe una orden de producción con ese código.', 404),
            ConsultaNovedadesInstalacionService::ERROR_REMISION_NO_EXISTE => $this->fail('No existe una remisión con ese código.', 404),
            ConsultaNovedadesInstalacionService::ERROR_OBRA_NO_EXISTE => $this->fail('No existe un contrato con ese código de obra.', 404),
            default => $this->ok($resultado['data'], $resultado['meta']),
        };
    }

    /**
     * POST /api/v1/novedades/instalacion
     *
     * Registra una novedad de instalación sobre una orden de producción, de
     * toda la orden o de algunas de sus piezas, con imágenes opcionales en
     * base64. Nace pendiente.
     */
    public function crearInstalacion(Request $request): JsonResponse
    {
        $entrada = $request->all();

        // El código de la orden es numérico en la práctica y un cliente JSON
        // puede mandarlo como número; se compara siempre como texto.
        if (is_int($entrada['orden_produccion'] ?? null)) {
            $entrada['orden_produccion'] = (string) $entrada['orden_produccion'];
        }

        $validador = Validator::make($entrada, [
            'orden_produccion' => ['required', 'string', 'max:50'],
            'fecha' => ['required', 'string'],
            'descripcion' => ['required', 'string', 'max:5000'],
            'piezas' => ['nullable', 'array', 'max:100'],
            'piezas.*' => ['integer', 'min:1', 'distinct'],
        ] + $this->reglasAdjuntos(), [
            'orden_produccion.required' => 'El código de la orden de producción es obligatorio.',
            'orden_produccion.string' => 'El código de la orden de producción debe ser texto.',
            'orden_produccion.max' => 'El código de la orden de producción no puede superar los 50 caracteres.',
            'fecha.required' => 'La fecha y hora de la novedad es obligatoria.',
            'fecha.string' => 'La fecha debe enviarse como texto, por ejemplo 2026-09-28 14:30.',
            'descripcion.required' => 'La descripción de la novedad es obligatoria.',
            'descripcion.string' => 'La descripción debe ser texto.',
            'descripcion.max' => 'La descripción no puede superar los 5000 caracteres.',
            'piezas.array' => 'Las piezas deben enviarse como lista de números, por ejemplo [3, 12].',
            'piezas.max' => 'No se pueden enviar más de 100 piezas.',
            'piezas.*.integer' => 'Cada pieza debe ser un número entero.',
            'piezas.*.min' => 'Cada pieza debe ser mayor que 0.',
            'piezas.*.distinct' => 'Una pieza está repetida.',
        ] + $this->mensajesAdjuntos());

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $validados = $validador->validated();

        $fecha = $this->fechaDe($validados['fecha']);

        if (is_string($fecha)) {
            return $this->fail('Error de validación.', 422, ['fecha' => [$fecha]]);
        }

        [$adjuntos, $erroresAdjuntos] = $this->decodificarAdjuntos($validados['adjuntos'] ?? []);

        if ($erroresAdjuntos !== []) {
            return $this->fail('Error de validación.', 422, $erroresAdjuntos);
        }

        $piezas = array_map('intval', $validados['piezas'] ?? []);
        sort($piezas);

        $resultado = $this->novedadInstalacion->registrar(
            [
                'orden_produccion' => trim($validados['orden_produccion']),
                'fecha' => $fecha,
                'descripcion' => trim($validados['descripcion']),
                'piezas' => $piezas,
            ],
            $adjuntos,
            $request->user()?->id,
            $request->getSchemeAndHttpHost()
        );

        return match (true) {
            $resultado === NovedadInstalacionService::ERROR_ORDEN_NO_EXISTE => $this->fail('No existe una orden de producción con ese código.', 404),
            $resultado === NovedadInstalacionService::ERROR_ORDEN_AMBIGUA => $this->fail('Hay más de una orden de producción con ese código.', 409),
            isset($resultado['errores']) => $this->fail('Error de validación.', 422, $resultado['errores']),
            default => $this->ok($resultado, null, 201),
        };
    }

    /**
     * POST /api/v1/novedades/instalacion/{codigo}/finalizar
     *
     * Cierra una novedad pendiente de instalación. Cualquier token válido puede
     * cerrarla.
     */
    public function finalizarInstalacion(Request $request, string $codigo): JsonResponse
    {
        if (! ctype_digit($codigo)) {
            return $this->fail('No existe una novedad de instalación con ese código.', 404);
        }

        $validador = Validator::make($request->all(), [
            'fecha_cierre' => ['required', 'string'],
            'observacion_cierre' => ['nullable', 'string', 'max:5000'],
        ], [
            'fecha_cierre.required' => 'La fecha y hora de cierre es obligatoria.',
            'fecha_cierre.string' => 'La fecha de cierre debe enviarse como texto, por ejemplo 2026-09-28 16:00.',
            'observacion_cierre.string' => 'La observación de cierre debe ser texto.',
            'observacion_cierre.max' => 'La observación de cierre no puede superar los 5000 caracteres.',
        ]);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $validados = $validador->validated();
        $fechaCierre = $this->fechaDe($validados['fecha_cierre']);

        if (is_string($fechaCierre)) {
            return $this->fail('Error de validación.', 422, ['fecha_cierre' => [$fechaCierre]]);
        }

        $observacion = trim((string) ($validados['observacion_cierre'] ?? ''));

        $resultado = $this->novedadInstalacion->finalizar(
            (int) $codigo,
            $fechaCierre,
            $observacion === '' ? null : $observacion,
            $request->user()?->id
        );

        return match ($resultado) {
            NovedadInstalacionService::ERROR_NOVEDAD_NO_EXISTE => $this->fail('No existe una novedad de instalación con ese código.', 404),
            NovedadInstalacionService::ERROR_YA_FINALIZADA => $this->fail('La novedad ya está finalizada.', 409),
            NovedadInstalacionService::ERROR_CIERRE_ANTERIOR => $this->fail('Error de validación.', 422, [
                'fecha_cierre' => ['La fecha de cierre no puede ser anterior a la fecha de la novedad.'],
            ]),
            default => $this->ok($resultado),
        };
    }

    /**
     * GET /api/v1/novedades/instalacion/adjuntos?codigo_novedad=12,15
     *
     * Devuelve en base64 los adjuntos de una o varias novedades de instalación.
     * La respuesta se escribe a medida que se lee cada imagen.
     */
    public function listarAdjuntos(Request $request): JsonResponse|StreamedResponse
    {
        [$ids, $errores] = $this->codigosDeLaConsulta(
            $request, 'codigo_novedad', self::MAXIMO_NOVEDADES_POR_LOTE, 'novedad', 'novedades'
        );

        if ($errores !== null) {
            return $this->fail('Error de validación.', 422, $errores);
        }

        return $this->okEnStreaming(
            $this->consultaNovedades->adjuntosDe($ids),
            ['total' => $this->consultaNovedades->contarAdjuntosDe($ids)]
        );
    }

    /**
     * Lee la fecha enviada en uno de los formatos aceptados y la lleva a la hora
     * de Bogotá. Devuelve el mensaje de error si no se entiende o es futura.
     */
    private function fechaDe(string $texto): Carbon|string
    {
        $texto = trim($texto);
        $zona = config('app.timezone');

        foreach (self::FORMATOS_FECHA as $formato) {
            $fecha = \DateTime::createFromFormat('!'.$formato, $texto, new \DateTimeZone($zona));
            $avisos = \DateTime::getLastErrors();

            // createFromFormat acepta fechas desbordadas (31 de febrero); los
            // avisos lo delatan.
            if ($fecha !== false && ($avisos === false || ($avisos['warning_count'] === 0 && $avisos['error_count'] === 0))) {
                $fecha = Carbon::instance($fecha)->setTimezone($zona);

                if ($fecha->gt(now()->addMinutes(self::TOLERANCIA_FUTURO_MINUTOS))) {
                    return 'La fecha no puede ser futura.';
                }

                return $fecha;
            }
        }

        return 'La fecha debe tener el formato AAAA-MM-DD HH:MM, por ejemplo 2026-09-28 14:30.';
    }
}
