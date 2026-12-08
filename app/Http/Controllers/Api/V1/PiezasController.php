<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\RespondeJson;
use App\Http\Controllers\Controller;
use App\Services\Piezas\ConsultaPiezasService;
use App\Services\Piezas\InstalacionPiezaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Lo que Instalación reporta de una pieza de una orden de producción: si se
 * recibió en obra y cuánto lleva instalado.
 *
 * La pieza se identifica por el código de la orden y su número dentro de ella:
 * en la ruta para el porcentaje, que es de una pieza, y en el cuerpo para
 * recibe-obra, que admite varias piezas de varias órdenes.
 */
class PiezasController extends Controller
{
    use RespondeJson;

    /** Procesos por pieza en el porcentaje de instalación. */
    private const MAXIMO_PROCESOS = 50;

    /** Órdenes por llamada a recibe-obra. */
    private const MAXIMO_ORDENES = 50;

    /** Piezas de una misma orden por llamada a recibe-obra. */
    private const MAXIMO_PIEZAS_POR_ORDEN = 100;

    /** Piezas por llamada a la instalación masiva. */
    private const MAXIMO_PIEZAS_LOTE = 100;

    private const PARAMETROS_LISTADO = [
        'orden_produccion', 'codigo_remision', 'codigo_obra', 'id_item_contrato', 'sin_referencia',
        'pendientes_instalar', 'estado_instalacion', 'pieza', 'incluir_planta', 'pagina', 'por_pagina',
    ];

    /** Al listar hay que acotar por al menos uno de estos. */
    private const FILTROS_PRINCIPALES = ['orden_produccion', 'codigo_remision', 'codigo_obra', 'id_item_contrato'];

    public function __construct(
        private readonly InstalacionPiezaService $instalacionPieza,
        private readonly ConsultaPiezasService $consultaPiezas,
    ) {}

    /**
     * GET /api/v1/piezas?orden_produccion=600020100003&incluir_planta=1
     *
     * Piezas por orden de producción, remisión u obra (al menos uno; varios se
     * combinan con Y), con lo que Instalación reportó de cada una. Por defecto
     * solo las que ya están en una remisión; con incluir_planta=1, todas las de
     * la orden aunque sigan en planta.
     *
     * Por referencia: id_item_contrato=123, o sin_referencia=1 (con codigo_obra).
     * pendientes_instalar=1 deja las recibidas en obra que no están instaladas;
     * estado_instalacion=0|1|2 filtra por estado leído.
     */
    public function index(Request $request): JsonResponse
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
            'id_item_contrato' => ['sometimes', 'integer', 'min:1'],
            'sin_referencia' => ['sometimes', 'in:0,1'],
            'pendientes_instalar' => ['sometimes', 'in:0,1'],
            'estado_instalacion' => ['sometimes', 'in:0,1,2'],
            'pieza' => ['sometimes', 'integer', 'min:1'],
            'incluir_planta' => ['sometimes', 'in:0,1'],
            'pagina' => ['sometimes', 'integer', 'min:1'],
            'por_pagina' => ['sometimes', 'integer', 'min:1', 'max:'.ConsultaPiezasService::POR_PAGINA_MAXIMO],
        ], [
            'orden_produccion.string' => 'El código de la orden de producción debe enviarse una sola vez.',
            'orden_produccion.max' => 'El código de la orden de producción no puede superar los 50 caracteres.',
            'codigo_remision.string' => 'El código de la remisión debe enviarse una sola vez.',
            'codigo_remision.max' => 'El código de la remisión no puede superar los 50 caracteres.',
            'codigo_obra.string' => 'El código de obra debe enviarse una sola vez.',
            'codigo_obra.max' => 'El código de obra no puede superar los 50 caracteres.',
            'id_item_contrato.integer' => 'id_item_contrato debe ser un número entero.',
            'id_item_contrato.min' => 'id_item_contrato debe ser mayor que 0.',
            'sin_referencia.in' => 'sin_referencia debe ser 0 o 1.',
            'pendientes_instalar.in' => 'pendientes_instalar debe ser 0 o 1.',
            'estado_instalacion.in' => 'estado_instalacion debe ser 0 (pendiente), 1 (en proceso) o 2 (instalada).',
            'pieza.integer' => 'La pieza debe ser un número entero.',
            'pieza.min' => 'La pieza debe ser mayor que 0.',
            'incluir_planta.in' => 'incluir_planta debe ser 0 o 1.',
            'pagina.integer' => 'La página debe ser un número entero.',
            'pagina.min' => 'La página debe ser mayor que 0.',
            'por_pagina.integer' => 'por_pagina debe ser un número entero.',
            'por_pagina.min' => 'por_pagina debe ser mayor que 0.',
            'por_pagina.max' => 'por_pagina no puede ser mayor que '.ConsultaPiezasService::POR_PAGINA_MAXIMO.'.',
        ]);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $filtros = $validador->validated();
        $filtros['incluir_planta'] = ($filtros['incluir_planta'] ?? '0') === '1';
        $filtros['sin_referencia'] = ($filtros['sin_referencia'] ?? '0') === '1';
        $filtros['pendientes_instalar'] = ($filtros['pendientes_instalar'] ?? '0') === '1';

        if ($filtros['sin_referencia'] && ! isset($filtros['codigo_obra'])) {
            return $this->fail('Error de validación.', 422, [
                'sin_referencia' => ['sin_referencia necesita codigo_obra.'],
            ]);
        }

        if ($filtros['sin_referencia'] && isset($filtros['id_item_contrato'])) {
            return $this->fail('Error de validación.', 422, [
                'sin_referencia' => ['No se puede combinar sin_referencia con id_item_contrato.'],
            ]);
        }

        $resultado = $this->consultaPiezas->consultar($filtros);

        return match ($resultado) {
            ConsultaPiezasService::ERROR_ORDEN_NO_EXISTE => $this->fail('No existe una orden de producción con ese código.', 404),
            ConsultaPiezasService::ERROR_REMISION_NO_EXISTE => $this->fail('No existe una remisión con ese código.', 404),
            ConsultaPiezasService::ERROR_OBRA_NO_EXISTE => $this->fail('No existe un contrato con ese código de obra.', 404),
            default => $this->ok($resultado['data'], $resultado['meta']),
        };
    }

    /**
     * POST /api/v1/orden-produccion/{orden_produccion}/pieza/{pieza}/porcentaje-instalacion
     *
     * Guarda cuánto lleva instalado la pieza (0 a 100) y su estado de
     * instalación, que envía la app. El valor se reescribe al avanzar.
     *
     * `proceso_instalacion`, si llega, es la lista completa de procesos hechos
     * y reemplaza a la guardada; si no llega, la guardada no cambia.
     */
    public function registrarPorcentaje(Request $request, string $ordenProduccion, string $pieza): JsonResponse
    {
        $validador = Validator::make(['pieza' => $pieza] + $request->all(), [
            'pieza' => $this->reglaPieza(),
            'porcentaje_instalacion' => ['required', 'numeric', 'min:0', 'max:100'],
            'estado_instalacion' => ['required', 'integer', Rule::in([
                InstalacionPiezaService::INSTALACION_PENDIENTE,
                InstalacionPiezaService::INSTALACION_EN_PROCESO,
                InstalacionPiezaService::INSTALACION_INSTALADA,
            ])],
            'proceso_instalacion' => ['sometimes', 'array', 'max:'.self::MAXIMO_PROCESOS],
            'proceso_instalacion.*' => ['required', 'string', 'max:50', 'distinct'],
        ], $this->mensajesPieza() + [
            'proceso_instalacion.array' => 'Los procesos deben enviarse como una lista.',
            'proceso_instalacion.max' => 'No se pueden enviar más de '.self::MAXIMO_PROCESOS.' procesos.',
            'proceso_instalacion.*.required' => 'El proceso no puede estar vacío.',
            'proceso_instalacion.*.string' => 'Cada proceso debe ser un texto.',
            'proceso_instalacion.*.max' => 'El proceso no puede superar los 50 caracteres.',
            'proceso_instalacion.*.distinct' => 'El proceso está repetido en la lista.',
            'porcentaje_instalacion.required' => 'El porcentaje de instalación es obligatorio.',
            'porcentaje_instalacion.numeric' => 'El porcentaje de instalación debe ser un número.',
            'porcentaje_instalacion.min' => 'El porcentaje de instalación no puede ser menor que 0.',
            'porcentaje_instalacion.max' => 'El porcentaje de instalación no puede ser mayor que 100.',
            'estado_instalacion.required' => 'El estado de instalación es obligatorio.',
            'estado_instalacion.integer' => 'El estado de instalación debe ser 0 (pendiente), 1 (en proceso) o 2 (instalada).',
            'estado_instalacion.in' => 'El estado de instalación debe ser 0 (pendiente), 1 (en proceso) o 2 (instalada).',
        ]);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $datos = $validador->validated();

        return $this->respuesta($this->instalacionPieza->registrarInstalacion(
            trim($ordenProduccion),
            (int) $datos['pieza'],
            (float) $datos['porcentaje_instalacion'],
            (int) $datos['estado_instalacion'],
            array_key_exists('proceso_instalacion', $datos) ? array_values($datos['proceso_instalacion']) : null,
            $request->user()?->id
        ));
    }

    /**
     * POST /api/v1/piezas/recibe-obra
     *
     * Marca si se recibieron en obra una o varias piezas de una o varias
     * órdenes: 0 no, 1 sí. Cada orden trae sus piezas y el estado para todas
     * ellas. Es todo o nada: si una pieza falla no se guarda ninguna.
     *
     * Independiente del conteo por etiqueta de la remisión y de su firma.
     */
    public function registrarRecepcionObra(Request $request): JsonResponse
    {
        $entrada = $request->all();

        // El código de la orden es numérico en la práctica y un cliente JSON
        // puede mandarlo como número; se compara siempre como texto, recortado,
        // para que «distinct» no deje pasar la misma orden escrita de dos formas.
        if (is_array($entrada['ordenes'] ?? null)) {
            foreach ($entrada['ordenes'] as $i => $orden) {
                $codigo = is_array($orden) ? ($orden['orden_produccion'] ?? null) : null;

                if (is_int($codigo) || is_string($codigo)) {
                    $entrada['ordenes'][$i]['orden_produccion'] = trim((string) $codigo);
                }
            }
        }

        $validador = Validator::make($entrada, [
            'ordenes' => ['required', 'array', 'min:1', 'max:'.self::MAXIMO_ORDENES],
            'ordenes.*' => ['array'],
            'ordenes.*.orden_produccion' => ['required', 'string', 'max:50', 'distinct'],
            'ordenes.*.piezas' => ['required', 'array', 'min:1', 'max:'.self::MAXIMO_PIEZAS_POR_ORDEN],
            // Sin «distinct»: con el comodín compararía las piezas de todas las
            // órdenes juntas, y la pieza 1 de dos órdenes distintas no se repite.
            // Las repetidas se buscan abajo, orden por orden.
            'ordenes.*.piezas.*' => ['integer', 'min:1'],
            'ordenes.*.estado_recibe_obra' => ['required', 'integer', Rule::in([
                InstalacionPiezaService::RECIBE_OBRA_NO,
                InstalacionPiezaService::RECIBE_OBRA_SI,
            ])],
        ], [
            'ordenes.*.orden_produccion.distinct' => 'La orden de producción está repetida en la lista: envíe todas sus piezas en un solo elemento.',
            'ordenes.*.piezas.*.integer' => 'La pieza debe ser un número entero mayor que 0.',
            'ordenes.*.piezas.*.min' => 'La pieza debe ser un número entero mayor que 0.',
            'ordenes.*.estado_recibe_obra.integer' => 'El estado de recibido en obra debe ser 0 (no recibida) o 1 (recibida).',
            'ordenes.*.estado_recibe_obra.in' => 'El estado de recibido en obra debe ser 0 (no recibida) o 1 (recibida).',
        ], [
            'ordenes' => 'órdenes',
            'ordenes.*.orden_produccion' => 'orden de producción',
            'ordenes.*.piezas' => 'piezas',
            'ordenes.*.estado_recibe_obra' => 'estado de recibido en obra',
        ]);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        if ($repetidas = $this->piezasRepetidas($validador->validated()['ordenes'])) {
            return $this->fail('Error de validación.', 422, $repetidas);
        }

        $ordenes = array_map(fn (array $orden) => [
            'orden_produccion' => $orden['orden_produccion'],
            'piezas' => array_map('intval', $orden['piezas']),
            'estado_recibe_obra' => (int) $orden['estado_recibe_obra'],
        ], array_values($validador->validated()['ordenes']));

        $resultado = $this->instalacionPieza->registrarRecepcionObra($ordenes, $request->user()?->id);

        if ($resultado['errores'] !== []) {
            return $this->fail('Error de validación.', 422, $resultado['errores']);
        }

        return $this->ok(['piezas' => $resultado['piezas']]);
    }

    /**
     * POST /api/v1/piezas/instalacion
     *
     * Instalación masiva: suma los mismos pasos a varias piezas.
     * Cuerpo: {"piezas": [{"orden_produccion": "600020100003", "pieza": 1}, ...],
     * "pasos": ["anclaje", "aluminio"]}. Los cinco pasos son la instalación
     * completa. Los pasos se suman a los que ya tenía cada pieza, nunca se
     * quitan. Todo o nada: cada pieza debe estar remitida y recibida en obra.
     */
    public function registrarInstalacionLote(Request $request): JsonResponse
    {
        $entrada = $request->all();

        // Igual que en recibe-obra: el código puede llegar como número.
        if (is_array($entrada['piezas'] ?? null)) {
            foreach ($entrada['piezas'] as $i => $pieza) {
                $codigo = is_array($pieza) ? ($pieza['orden_produccion'] ?? null) : null;

                if (is_int($codigo) || is_string($codigo)) {
                    $entrada['piezas'][$i]['orden_produccion'] = trim((string) $codigo);
                }
            }
        }

        $validador = Validator::make($entrada, [
            'piezas' => ['required', 'array', 'min:1', 'max:'.self::MAXIMO_PIEZAS_LOTE],
            'piezas.*' => ['array'],
            'piezas.*.orden_produccion' => ['required', 'string', 'max:50'],
            'piezas.*.pieza' => ['required', 'integer', 'min:1'],
            'pasos' => ['required', 'array', 'min:1', 'max:'.count(InstalacionPiezaService::PASOS_INSTALACION)],
            'pasos.*' => ['required', 'string', 'distinct', Rule::in(InstalacionPiezaService::PASOS_INSTALACION)],
        ], [
            'piezas.max' => 'No se pueden enviar más de '.self::MAXIMO_PIEZAS_LOTE.' piezas.',
            'piezas.*.pieza.integer' => 'La pieza debe ser un número entero mayor que 0.',
            'piezas.*.pieza.min' => 'La pieza debe ser un número entero mayor que 0.',
            'pasos.*.in' => 'El paso debe ser uno de: '.implode(', ', InstalacionPiezaService::PASOS_INSTALACION).'.',
            'pasos.*.distinct' => 'El paso está repetido en la lista.',
        ], [
            'piezas' => 'piezas',
            'piezas.*.orden_produccion' => 'orden de producción',
            'piezas.*.pieza' => 'pieza',
            'pasos' => 'pasos',
        ]);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $datos = $validador->validated();
        $piezas = [];
        $vistas = [];
        $repetidas = [];

        foreach (array_values($datos['piezas']) as $i => $pieza) {
            $clave = $pieza['orden_produccion'].'#'.(int) $pieza['pieza'];

            if (isset($vistas[$clave])) {
                $repetidas["piezas.$i"] = ['La pieza está repetida en la lista.'];
            }

            $vistas[$clave] = true;
            $piezas[] = ['orden_produccion' => $pieza['orden_produccion'], 'pieza' => (int) $pieza['pieza']];
        }

        if ($repetidas !== []) {
            return $this->fail('Error de validación.', 422, $repetidas);
        }

        $resultado = $this->instalacionPieza->registrarInstalacionLote(
            $piezas,
            array_values($datos['pasos']),
            $request->user()?->id
        );

        if ($resultado['errores'] !== []) {
            return $this->fail('Error de validación.', 422, $resultado['errores']);
        }

        return $this->ok(['piezas' => $resultado['piezas']]);
    }

    /**
     * Piezas que se repiten dentro de una misma orden, con su posición.
     *
     * @param  array<int,array{piezas:array<int,int|string>}>  $ordenes
     * @return array<string,string[]>
     */
    private function piezasRepetidas(array $ordenes): array
    {
        $errores = [];

        foreach (array_values($ordenes) as $i => $orden) {
            $vistas = [];

            foreach (array_values($orden['piezas']) as $j => $pieza) {
                if (isset($vistas[(int) $pieza])) {
                    $errores["ordenes.$i.piezas.$j"] = ['La pieza está repetida en la orden.'];
                }

                $vistas[(int) $pieza] = true;
            }
        }

        return $errores;
    }

    /**
     * La pieza llega en la ruta, así que es texto: se valida que sea un número
     * de pieza antes de buscarla.
     *
     * @return array<int,string>
     */
    private function reglaPieza(): array
    {
        return ['required', 'integer', 'min:1'];
    }

    /**
     * @return array<string,string>
     */
    private function mensajesPieza(): array
    {
        return [
            'pieza.integer' => 'La pieza debe ser un número entero mayor que 0.',
            'pieza.min' => 'La pieza debe ser un número entero mayor que 0.',
        ];
    }

    /**
     * @param  array<string,mixed>|string  $resultado
     */
    private function respuesta(array|string $resultado): JsonResponse
    {
        return match ($resultado) {
            InstalacionPiezaService::ERROR_ORDEN_NO_EXISTE => $this->fail('No existe una orden de producción con ese código.', 404),
            InstalacionPiezaService::ERROR_ORDEN_AMBIGUA => $this->fail('Hay más de una orden de producción con ese código.', 409),
            InstalacionPiezaService::ERROR_PIEZA_NO_EXISTE => $this->fail('La orden de producción no tiene esa pieza.', 404),
            InstalacionPiezaService::ERROR_NO_REMITIDA => $this->fail('Error de validación.', 422, [
                'pieza' => ['La pieza no está en ninguna remisión en proceso o despachada.'],
            ]),
            default => $this->ok($resultado),
        };
    }
}
