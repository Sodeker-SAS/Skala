<?php

namespace App\Http\Controllers\api\V1;

use App\Http\Controllers\Api\Concerns\RespondeJson;
use App\Http\Controllers\Controller;
use App\Services\Remisiones\ConsultaRemisionesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RemisionesController extends Controller {

    use RespondeJson;

    /**
     * Los parametros aceptados por index() se declaran para poder rechazar el
     * resto: un nombre mal escrito devolveria la lista completa y el consumidor
     * creeria haber filtrado.
     */
    private const PARAMETROS_PERMITIDOS = [
        'consecutivo',
        'fecha',
        'fecha_desde',
        'fecha_hasta',
        'estado',
        'nombre_estado',
        'consecutivo_obra',
        'nombre_obra',
        'consecutivo_radicado',
        'ordenar_por',
        'orden',
        'pagina',
        'por_pagina',
    ];

    /**
     * Filtros que aceptan varios valores repitiendo el parametro:
     * `?estado=1&estado=2`. Un valor suelto tambien vale; llegan siempre como
     * arreglo para que la consulta tenga un solo camino.
     */
    private const PARAMETROS_MULTIVALOR = [
        'consecutivo',
        'fecha',
        'estado',
        'nombre_estado',
        'consecutivo_obra',
        'nombre_obra',
        'consecutivo_radicado',
    ];

    /**
     * Tope de valores por filtro. Sin el, una peticion con miles de valores
     * generaria un IN gigantesco.
     */
    private const MAXIMO_VALORES_POR_FILTRO = 50;

    public function __construct(private readonly ConsultaRemisionesService $consultaRemisiones) {}

    /**
     * GET /api/v1/remisiones
     *
     * Consulta de remisiones con filtros opcionales en la query string. No se
     * acota por rol: basta un token valido. Cada campo publicado se puede
     * filtrar por su propio nombre, incluida la obra a la que pertenece la
     * remision (consecutivo_obra / nombre_obra).
     *
     * El estado se puede pedir por numero (estado) o por nombre
     * (nombre_estado), nunca de las dos formas a la vez. La fecha admite dia
     * exacto (fecha) o rango (fecha_desde / fecha_hasta), tampoco ambas. La paginacion solo se aplica si llega
     * pagina o por_pagina.
     *
     * A diferencia de los metodos heredados de este controlador, responde con
     * el sobre {success, data, meta}.
     */
    public function index(Request $request): JsonResponse
    {
        $parametros = $this->parametrosDeLaConsulta($request);

        $desconocidos = array_diff(array_keys($parametros), self::PARAMETROS_PERMITIDOS);

        if ($desconocidos !== []) {
            return $this->fail('Error de validación.', 422, [
                'query' => [sprintf(
                    'Parámetros no reconocidos: %s. Permitidos: %s.',
                    implode(', ', $desconocidos),
                    implode(', ', self::PARAMETROS_PERMITIDOS)
                )],
            ]);
        }

        $parametros = $this->normalizarNombreEstado($parametros);

        $multivalor = ['sometimes', 'array', 'max:'.self::MAXIMO_VALORES_POR_FILTRO];

        $validador = Validator::make($parametros, [
            'consecutivo' => $multivalor,
            'consecutivo.*' => ['required', 'string', 'max:50'],
            'fecha' => $multivalor,
            'fecha.*' => ['required', 'date_format:Y-m-d'],
            'fecha_desde' => ['sometimes', 'date_format:Y-m-d'],
            'fecha_hasta' => ['sometimes', 'date_format:Y-m-d'],
            'estado' => $multivalor,
            'estado.*' => ['required', 'integer', Rule::in(ConsultaRemisionesService::ESTADOS)],
            'nombre_estado' => $multivalor,
            'nombre_estado.*' => ['required', 'string', Rule::in($this->nombresDeEstadoEnMinuscula())],
            'consecutivo_obra' => $multivalor,
            'consecutivo_obra.*' => ['required', 'string', 'max:50'],
            'nombre_obra' => $multivalor,
            'nombre_obra.*' => ['required', 'string', 'max:255'],
            'consecutivo_radicado' => $multivalor,
            'consecutivo_radicado.*' => ['required', 'string', 'max:50'],
            'ordenar_por' => ['sometimes', 'string', Rule::in(array_keys(ConsultaRemisionesService::COLUMNAS_ORDENABLES))],
            'orden' => ['sometimes', 'string', Rule::in(ConsultaRemisionesService::ORDENES)],
            'pagina' => ['sometimes', 'integer', 'min:1'],
            'por_pagina' => ['sometimes', 'integer', 'min:1', 'max:'.ConsultaRemisionesService::POR_PAGINA_MAXIMO],
        ], [], $this->nombresDeAtributos());

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $this->erroresPorCampo($validador->errors()->toArray()));
        }

        $filtros = $validador->validated();

        if ($errores = $this->erroresDeFecha($filtros)) {
            return $this->fail('Error de validación.', 422, $errores);
        }

        $resultado = $this->consultaRemisiones->consultar($filtros);

        return $this->ok($resultado['data'], $resultado['meta']);
    }

    /**
     * GET /api/v1/remisiones/{consecutivo}
     *
     * Encabezado y detalles de una remision, identificada por el mismo
     * consecutivo que publica el listado.
     *
     * El encabezado trae los datos del despacho —transportadora, conductor,
     * placa, sello, valor y observacion—; los detalles, una linea por etiqueta
     * despachada.
     */
    public function show(Request $request, string $consecutivo): JsonResponse
    {
        if ($request->query() !== []) {
            return $this->fail('Error de validación.', 422, [
                'query' => ['Este endpoint no acepta parámetros de consulta.'],
            ]);
        }

        $remision = $this->consultaRemisiones->detalle($consecutivo);

        if ($remision === null) {
            return $this->fail('No existe una remisión con ese consecutivo.', 404);
        }

        return $this->ok($remision);
    }

    /**
     * Lee los parametros de la query string a mano, desde la cadena cruda.
     *
     * PHP descarta los parametros repetidos que no llevan `[]`: ante
     * `?estado=1&estado=2`, `$request->query()` devuelve solo `2`.
     *
     * @return array<string,mixed>
     */
    private function parametrosDeLaConsulta(Request $request): array
    {
        $crudo = (string) $request->server('QUERY_STRING');

        if ($crudo === '') {
            return [];
        }

        $parametros = [];

        foreach (explode('&', $crudo) as $pareja) {
            if ($pareja === '') {
                continue;
            }

            [$clave, $valor] = array_pad(explode('=', $pareja, 2), 2, '');

            // Se sigue admitiendo la sintaxis `campo[]` de quien ya la use.
            $clave = preg_replace('/\[\]$/', '', urldecode($clave));

            $parametros[$clave][] = urldecode($valor);
        }

        // Un filtro de un solo valor se queda con la ultima aparicion, que es lo
        // que habria hecho PHP.
        foreach ($parametros as $clave => $valores) {
            if (! in_array($clave, self::PARAMETROS_MULTIVALOR, true)) {
                $parametros[$clave] = end($valores);
            }
        }

        return $parametros;
    }

    /**
     * Nombra cada elemento de un filtro multivalor como su propio campo, para
     * que el mensaje diga «estado» y no «estado.0».
     *
     * @return array<string,string>
     */
    private function nombresDeAtributos(): array
    {
        $nombres = [];

        foreach (self::PARAMETROS_MULTIVALOR as $parametro) {
            $nombres[$parametro.'.*'] = $parametro;
        }

        return $nombres;
    }

    /**
     * Agrupa los errores bajo el nombre del filtro, sin el indice del elemento.
     *
     * @param  array<string,array<string>>  $errores
     * @return array<string,array<string>>
     */
    private function erroresPorCampo(array $errores): array
    {
        $agrupados = [];

        foreach ($errores as $campo => $mensajes) {
            $base = strtok($campo, '.');
            $agrupados[$base] = array_values(array_unique(array_merge($agrupados[$base] ?? [], $mensajes)));
        }

        return $agrupados;
    }

    /**
     * Los nombres de estado se comparan sin distinguir mayusculas ni espacios
     * sobrantes: quien escribe `despachado` espera lo mismo que `Despachado`.
     *
     * @param  array<string,mixed>  $parametros
     * @return array<string,mixed>
     */
    private function normalizarNombreEstado(array $parametros): array
    {
        if (! isset($parametros['nombre_estado']) || ! is_array($parametros['nombre_estado'])) {
            return $parametros;
        }

        $parametros['nombre_estado'] = array_map(
            fn ($nombre) => mb_strtolower(trim((string) $nombre)),
            $parametros['nombre_estado']
        );

        return $parametros;
    }

    /**
     * @return array<int,string>
     */
    private function nombresDeEstadoEnMinuscula(): array
    {
        return array_map(
            fn (string $nombre) => mb_strtolower($nombre),
            array_values(ConsultaRemisionesService::NOMBRES_ESTADO)
        );
    }

    /**
     * Comprobaciones que cruzan dos parametros, y que por eso no caben en las
     * reglas del validador.
     *
     * @param  array<string,mixed>  $filtros
     * @return array<string,array<string>>
     */
    private function erroresDeFecha(array $filtros): array
    {
        $errores = [];

        // El numero y el nombre son dos formas de pedir el mismo estado.
        // Aceptar ambos devolveria su interseccion, que casi nunca es lo que se
        // quiso pedir.
        if (isset($filtros['estado']) && isset($filtros['nombre_estado'])) {
            $errores['estado'] = [
                'No se puede combinar estado con nombre_estado: usa el número o el nombre, no ambos.',
            ];
        }

        $desde = $filtros['fecha_desde'] ?? null;
        $hasta = $filtros['fecha_hasta'] ?? null;

        // Un dia exacto y un rango son dos formas de responder a la misma
        // pregunta. Aceptar ambos devolveria su interseccion.
        if (isset($filtros['fecha']) && ($desde !== null || $hasta !== null)) {
            $errores['fecha'] = [
                'No se puede combinar fecha con fecha_desde o fecha_hasta: '
                .'usa el día exacto o el rango, no ambos.',
            ];
        }

        if ($desde !== null && $hasta !== null && $hasta < $desde) {
            $errores['fecha_hasta'] = [
                'fecha_hasta no puede ser anterior a fecha_desde.',
            ];
        }

        return $errores;
    }

    public function getRemisiones(Request $request) {
        $estado = $request->query('estado');

        if ($estado === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'El parámetro estado es obligatorio.'
            ], 400);
        }

        $remisiones = DB::table('remisiones as r')
            ->join('conductores as c', 'r.id_conductor', '=', 'c.id')
            ->join('contratos as ct', 'r.id_contrato', '=', 'ct.id')
            ->join('obras as o', 'ct.idObra', '=', 'o.id')
            ->where('r.estado', $estado)
            ->select(
                'r.id',
                'r.codigo as codigoRemision',
                DB::raw("CONCAT(c.nombre, ' ', c.apellido) as nombreConductor"),
                'r.sello_seguridad as selloSeguridad',
                'r.estado',
                'r.observaciones',
                'ct.consecutivo as consecutivoContrato',
                'o.nombre as nombreObra'
            )
            ->orderBy('r.created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $remisiones
        ]);
    }

    public function getDetallesRemision($id) {

        $remision = DB::table('remisiones as r')
            ->join('conductores as c', 'r.id_conductor', '=', 'c.id')
            ->join('contratos as ct', 'r.id_contrato', '=', 'ct.id')
            ->join('obras as o', 'ct.idObra', '=', 'o.id')
            ->where('r.id', $id)
            ->select(
                'r.id',
                'r.codigo as codigoRemision',
                DB::raw("CONCAT(c.nombre, ' ', c.apellido) as nombreConductor"),
                'r.sello_seguridad as selloSeguridad',
                'r.estado',
                'r.observaciones',
                'ct.consecutivo as consecutivoContrato',
                'o.nombre as nombreObra'
            )
            ->orderBy('r.created_at', 'desc')
            ->first();

        $detalles = DB::table('remisiones_lines as rl')
            ->join('ordenes_produccion_radicados as opr', 'rl.id_orden_produccion', '=', 'opr.id')
            ->leftJoin('produccion_sistemas as ps', 'opr.id_sistema_produccion', '=', 'ps.id')
            ->leftJoin('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
            ->leftJoin('contratos_lines as cl', 'ri.idItemContrato', '=', 'cl.id')
            ->where('rl.id_remision', $id)
            ->select(
                'opr.id as idOrdenProduccion',
                'opr.numero_estructura',
                'opr.orden_produccion',
                'opr.color_aluminio',
                'opr.largo',
                'opr.alto',
                'opr.area',
                'opr.ubicacion',
                'opr.descripcion',
                'ps.descripcion as sistema_produccion',
                'opr.cantidad_estructuras',
                'cl.campo6 as referenciaItem'
            )
            ->get();
    
        return response()->json([
            'status' => 'success',
            'remision' => $remision,
            'detalles' => $detalles
        ]);
    }
    
}
