<?php

namespace App\Http\Controllers\api\V1;

use App\Http\Controllers\Api\Concerns\RespondeJson;
use App\Http\Controllers\Controller;
use App\Services\Remisiones\ConsultaRemisionesService;
use App\Services\Remisiones\FirmaRemisionService;
use App\Services\Remisiones\RecepcionRemisionService;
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
        'direccion_obra',
        'ciudad_obra',
        'consecutivo_radicado',
        'transportadora',
        'conductor',
        'identificacion_conductor',
        'placa_vehiculo',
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
        'direccion_obra',
        'ciudad_obra',
        'consecutivo_radicado',
        'transportadora',
        'conductor',
        'identificacion_conductor',
        'placa_vehiculo',
    ];

    /**
     * Tope de valores por filtro. Sin el, una peticion con miles de valores
     * generaria un IN gigantesco.
     */
    private const MAXIMO_VALORES_POR_FILTRO = 50;

    /** Tope de etiquetas por conteo: una remisión no despacha tantas. */
    private const MAXIMO_ETIQUETAS_POR_RECEPCION = 500;

    /**
     * Nombres de los campos del conteo, para que el error no hable de
     * «etiquetas.3.cantidad_recibida», que no le dice nada a quien consume.
     */
    private const NOMBRES_RECEPCION = [
        'etiquetas.*.codigo_producto' => 'código de producto',
        'etiquetas.*.cantidad_recibida' => 'cantidad recibida',
    ];

    /**
     * Tope de la firma en base64. Una firma manuscrita ronda las decenas de
     * kilobytes; un megabyte deja margen de sobra y evita que una imagen a
     * pantalla completa entre por descuido.
     */
    private const MAXIMO_BASE64 = 1048576;

    /**
     * Tope de la observación de una firma. Es una nota de quien firma —«llegó
     * con el sello roto»—, no un informe: mil caracteres sobran y evitan que se
     * use la columna como bitácora.
     */
    private const MAXIMO_OBSERVACION = 1000;

    /**
     * Nombres de los campos de las firmas, para que el error hable de «la
     * observación del transportador» y no de «observacion_transportador».
     */
    private const NOMBRES_FIRMAS = [
        'firma_transportador' => 'firma del transportador',
        'firma_recibe_obra' => 'firma de quien recibe en obra',
        'observacion_transportador' => 'observación del transportador',
        'observacion_recibe_obra' => 'observación de quien recibe en obra',
    ];

    public function __construct(
        private readonly ConsultaRemisionesService $consultaRemisiones,
        private readonly FirmaRemisionService $firmaRemision,
        private readonly RecepcionRemisionService $recepcionRemision,
    ) {}

    /**
     * POST /api/v1/remision/{consecutivo}/recepcion
     *
     * Confirma cuánto llegó de cada etiqueta. Recibe siempre una lista: la
     * lectura de un QR manda una sola etiqueta y el conteo manual manda las que
     * se hayan revisado, pero el contrato es el mismo para las dos.
     *
     * No exige que la remisión esté firmada: se cuenta cuando llega el camión y
     * la firma puede quedar registrada después.
     */
    public function recibir(Request $request, string $consecutivo): JsonResponse
    {
        $validador = Validator::make($request->all(), [
            'etiquetas' => ['required', 'array', 'min:1', 'max:'.self::MAXIMO_ETIQUETAS_POR_RECEPCION],
            'etiquetas.*.codigo_producto' => ['required', 'string', 'max:255'],
            'etiquetas.*.cantidad_recibida' => ['required', 'integer', 'min:0'],
        ], [], self::NOMBRES_RECEPCION);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $resultado = $this->recepcionRemision->registrar(
            $consecutivo,
            $validador->validated()['etiquetas'],
            $request->user()?->id
        );

        if ($resultado === RecepcionRemisionService::ERROR_NO_EXISTE) {
            return $this->fail('No existe una remisión con ese consecutivo.', 404);
        }

        if ($resultado['errores'] !== []) {
            return $this->fail('Error de validación.', 422, $resultado['errores']);
        }

        return $this->ok([
            'consecutivo' => $resultado['consecutivo'],
            'estado' => $resultado['estado'],
            'nombre_estado' => ConsultaRemisionesService::NOMBRES_ESTADO[$resultado['estado']],
            'etiquetas' => $resultado['etiquetas'],
        ]);
    }

    /**
     * POST /api/v1/remision/{consecutivo}/firmas
     *
     * Registra una de las dos firmas del despacho y mueve el estado de la
     * remision: la del transportador la deja En Transito y la de quien recibe
     * en obra, Recibido Obra.
     *
     * Se envia una sola firma por llamada, porque ocurren en momentos
     * distintos, y la del transportador va primero. Con ella puede viajar la
     * observacion de quien firma, que es opcional y se guarda junto a su firma.
     */
    public function firmar(Request $request, string $consecutivo): JsonResponse
    {
        $observacion = ['sometimes', 'nullable', 'string', 'max:'.self::MAXIMO_OBSERVACION];

        $validador = Validator::make($request->all(), [
            FirmaRemisionService::TRANSPORTADOR => ['sometimes', 'string', 'max:'.self::MAXIMO_BASE64],
            FirmaRemisionService::RECIBE_OBRA => ['sometimes', 'string', 'max:'.self::MAXIMO_BASE64],
            FirmaRemisionService::observacionDe(FirmaRemisionService::TRANSPORTADOR) => $observacion,
            FirmaRemisionService::observacionDe(FirmaRemisionService::RECIBE_OBRA) => $observacion,
        ], [], self::NOMBRES_FIRMAS);

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $validador->errors()->toArray());
        }

        $datos = $validador->validated();

        // Las observaciones se apartan antes de contar: la regla de «una sola
        // por petición» es de las firmas, y sumarlas aquí la rompería.
        $firmas = array_values(array_intersect(
            array_keys($datos),
            [FirmaRemisionService::TRANSPORTADOR, FirmaRemisionService::RECIBE_OBRA]
        ));

        if (count($firmas) !== 1) {
            return $this->fail('Error de validación.', 422, [
                'firma' => [sprintf(
                    'Envía exactamente una firma por petición: %s o %s.',
                    FirmaRemisionService::TRANSPORTADOR,
                    FirmaRemisionService::RECIBE_OBRA
                )],
            ]);
        }

        $firma = $firmas[0];
        $contenido = $this->contenidoBase64($datos[$firma]);

        if ($contenido === null) {
            return $this->fail('Error de validación.', 422, [
                $firma => ['La firma debe venir en base64, con o sin prefijo data:image.'],
            ]);
        }

        if ($error = $this->errorDeObservacionAjena($datos, $firma)) {
            return $this->fail('Error de validación.', 422, $error);
        }

        $resultado = $this->firmaRemision->registrar(
            $consecutivo,
            $firma,
            $contenido,
            $this->observacionONula($datos[FirmaRemisionService::observacionDe($firma)] ?? null)
        );

        return match ($resultado) {
            FirmaRemisionService::ERROR_NO_EXISTE => $this->fail('No existe una remisión con ese consecutivo.', 404),
            FirmaRemisionService::ERROR_YA_FIRMADA => $this->fail('Esa firma ya está registrada y no se puede reemplazar.', 409),
            FirmaRemisionService::ERROR_FUERA_DE_ORDEN => $this->fail('Falta la firma del transportador, que se registra primero.', 422),
            default => $this->ok($this->respuestaDeLaFirma($resultado)),
        };
    }

    /**
     * Cuerpo del 200 de firmar.
     *
     * Se compone campo a campo en vez de unir arreglos: asi el orden de la
     * respuesta esta a la vista y no depende de como se armo el resultado.
     *
     * La observacion viaja con su propio nombre —observacion_transportador u
     * observacion_recibe_obra— y no como «observacion» a secas: esa es la de la
     * remision, y una clave igual para dos cosas distintas se confunde.
     *
     * @param  array<string,mixed>  $resultado
     * @return array<string,mixed>
     */
    private function respuestaDeLaFirma(array $resultado): array
    {
        return [
            'consecutivo' => $resultado['consecutivo'],
            'firma' => $resultado['firma'],
            'fecha_firma' => $resultado['fecha_firma'],
            FirmaRemisionService::observacionDe($resultado['firma']) => $resultado['observacion'],
            'estado' => $resultado['estado'],
            'nombre_estado' => ConsultaRemisionesService::NOMBRES_ESTADO[$resultado['estado']],
        ];
    }

    /**
     * La observación es de quien firma: mandar la del otro en la misma petición
     * describiría dos momentos del despacho a la vez, y esa otra firma todavía
     * no se ha registrado.
     *
     * @param  array<string,mixed>  $datos
     * @return array<string,array<string>>|null
     */
    private function errorDeObservacionAjena(array $datos, string $firma): ?array
    {
        $ajena = FirmaRemisionService::observacionDe(
            $firma === FirmaRemisionService::TRANSPORTADOR
                ? FirmaRemisionService::RECIBE_OBRA
                : FirmaRemisionService::TRANSPORTADOR
        );

        if (! array_key_exists($ajena, $datos)) {
            return null;
        }

        return [$ajena => [sprintf(
            'La observación tiene que ser la de la firma que se envía: con %s va %s.',
            $firma,
            FirmaRemisionService::observacionDe($firma)
        )]];
    }

    /**
     * Una observación en blanco no es una observación: se guarda null, igual
     * que hace el detalle al publicarla.
     */
    private function observacionONula(?string $observacion): ?string
    {
        $observacion = trim((string) $observacion);

        return $observacion === '' ? null : $observacion;
    }

    /**
     * Valida la firma y la devuelve tal como llego, o null si no es base64.
     *
     * Se acepta con y sin el prefijo `data:image/...;base64,` porque los lienzos
     * del navegador lo incluyen y las apps moviles no. Se guarda la cadena
     * original: quien la envio espera recuperarla igual.
     */
    private function contenidoBase64(string $firma): ?string
    {
        $firma = trim($firma);

        if ($firma === '') {
            return null;
        }

        $carga = $firma;

        if (preg_match('#^data:image/[a-zA-Z0-9.+-]+;base64,(.*)$#s', $firma, $partes) === 1) {
            $carga = $partes[1];
        }

        // strict: una cadena con caracteres fuera del alfabeto base64 se rechaza
        // en vez de decodificarse a medias.
        return base64_decode($carga, true) === false ? null : $firma;
    }

    /**
     * GET /api/v1/remisiones
     *
     * Consulta de remisiones con filtros opcionales en la query string. No se
     * acota por rol: basta un token valido. Cada campo publicado se puede
     * filtrar por su propio nombre, incluidas la obra a la que pertenece la
     * remision (consecutivo_obra / nombre_obra) y quien la lleva
     * (transportadora, conductor, identificacion_conductor, placa_vehiculo).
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
            'direccion_obra' => $multivalor,
            'direccion_obra.*' => ['required', 'string', 'max:255'],
            'ciudad_obra' => $multivalor,
            'ciudad_obra.*' => ['required', 'string', 'max:255'],
            'consecutivo_radicado' => $multivalor,
            'consecutivo_radicado.*' => ['required', 'string', 'max:50'],
            'transportadora' => $multivalor,
            'transportadora.*' => ['required', 'string', 'max:255'],
            'conductor' => $multivalor,
            'conductor.*' => ['required', 'string', 'max:255'],
            'identificacion_conductor' => $multivalor,
            'identificacion_conductor.*' => ['required', 'string', 'max:50'],
            'placa_vehiculo' => $multivalor,
            'placa_vehiculo.*' => ['required', 'string', 'max:50'],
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
     * GET /api/v1/remision/{consecutivo}
     *
     * Encabezado y detalles de una remision, identificada por el mismo
     * consecutivo que publica el listado.
     *
     * El encabezado trae los datos del despacho —transportadora, conductor,
     * placa, sello, valor y observacion— y las dos firmas con su fecha; los
     * detalles, una linea por etiqueta despachada.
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

    public function getRemisiones(Request $request)
    {
        $estado = $request->query('estado');

        if ($estado === null) {
            return response()->json([
                'status' => 'error',
                'message' => 'El parámetro estado es obligatorio.',
            ], 400);
        }

        $remisiones = DB::table('remisiones as r')
            ->join('users as c', 'r.id_conductor', '=', 'c.id')
            ->join('contratos as ct', 'r.id_contrato', '=', 'ct.id')
            ->join('obras as o', 'ct.idObra', '=', 'o.id')
            ->where('r.estado', $estado)
            ->select(
                'r.id',
                'r.codigo as codigoRemision',
                'c.name as nombreConductor',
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
            'data' => $remisiones,
        ]);
    }

    public function getDetallesRemision($id)
    {

        $remision = DB::table('remisiones as r')
            ->join('users as c', 'r.id_conductor', '=', 'c.id')
            ->join('contratos as ct', 'r.id_contrato', '=', 'ct.id')
            ->join('obras as o', 'ct.idObra', '=', 'o.id')
            ->where('r.id', $id)
            ->select(
                'r.id',
                'r.codigo as codigoRemision',
                'c.name as nombreConductor',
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
            'detalles' => $detalles,
        ]);
    }
}
