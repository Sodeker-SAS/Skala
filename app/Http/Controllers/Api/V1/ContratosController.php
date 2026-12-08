<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\Concerns\RespondeJson;
use App\Http\Controllers\Controller;
use App\Services\Contratos\ConsultaContratosService;
use App\Support\AlcanceContratos;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\contratos;
use App\Models\remisiones_entregas;
use App\Models\remisiones_entregas_lines;
use App\Models\remisiones_lines;
use App\Models\ordenes_produccion_detalles;

class ContratosController extends Controller
{
    use RespondeJson;

    /**
     * Los parámetros aceptados por index() se declaran para poder rechazar el
     * resto: un nombre mal escrito devolvería la lista completa y el consumidor
     * creería haber filtrado.
     */
    private const PARAMETROS_PERMITIDOS = [
        'consecutivo',
        'nombre_obra',
        'direccion',
        'ciudad',
        'fecha_creacion',
        'fecha_creacion_desde',
        'fecha_creacion_hasta',
        'estado',
        'identificacion_participante',
        'ordenar_por',
        'orden',
        'pagina',
        'por_pagina',
    ];

    /**
     * Filtros que aceptan varios valores repitiendo el parámetro:
     * `?estado=CREADO&estado=RADICADO`. Un valor suelto también vale; llegan
     * siempre como arreglo para que la consulta tenga un solo camino.
     *
     * Los extremos del rango de fechas y los parámetros de orden y paginación
     * quedan fuera: no tienen sentido repetidos, y de ellos se toma el último.
     */
    private const PARAMETROS_MULTIVALOR = [
        'consecutivo',
        'nombre_obra',
        'direccion',
        'ciudad',
        'fecha_creacion',
        'estado',
        'identificacion_participante',
    ];

    /**
     * Tope de valores por filtro. Sin él, una petición con miles de valores
     * generaría un IN gigantesco y podría tumbar la consulta.
     */
    private const MAXIMO_VALORES_POR_FILTRO = 50;

    public function __construct(private readonly ConsultaContratosService $consultaContratos) {}

    /**
     * GET /api/v1/contratos
     *
     * Consulta de contratos con filtros opcionales en la query string. Se acota
     * al usuario del token con la misma regla de la web (AlcanceContratos): los
     * roles de gestion y el rol api ven todos; el resto, solo los que creo o en
     * los que participa. Los filtros buscan dentro de ese alcance.
     *
     * Cada campo publicado se puede filtrar por su propio nombre, y ademas por
     * la identificacion del participante del contrato. La fecha de creacion admite dia exacto
     * (fecha_creacion) o rango (fecha_creacion_desde / fecha_creacion_hasta),
     * nunca las dos formas a la vez.
     *
     * Los filtros de valor aceptan varios a la vez repitiendo el parametro
     * (?estado=CREADO&estado=RADICADO): entre si se combinan con OR, y con los
     * demas filtros, con AND.
     *
     * El orden se elige con ordenar_por y orden; por defecto, fecha de creacion
     * descendente. La paginación solo se aplica si llega pagina o por_pagina.
     *
     * A diferencia de los métodos heredados de este controlador, responde con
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

        $multivalor = ['sometimes', 'array', 'max:'.self::MAXIMO_VALORES_POR_FILTRO];

        $validador = Validator::make($parametros, [
            'consecutivo' => $multivalor,
            'consecutivo.*' => ['required', 'string', 'max:50'],
            'nombre_obra' => $multivalor,
            'nombre_obra.*' => ['required', 'string', 'max:255'],
            'direccion' => $multivalor,
            'direccion.*' => ['required', 'string', 'max:255'],
            'ciudad' => $multivalor,
            'ciudad.*' => ['required', 'string', 'max:255'],
            'fecha_creacion' => $multivalor,
            'fecha_creacion.*' => ['required', 'date_format:Y-m-d'],
            'fecha_creacion_desde' => ['sometimes', 'date_format:Y-m-d'],
            'fecha_creacion_hasta' => ['sometimes', 'date_format:Y-m-d'],
            'identificacion_participante' => $multivalor,
            'identificacion_participante.*' => ['required', 'string', 'max:50'],
            'estado' => $multivalor,
            'estado.*' => ['required', 'string', Rule::in(ConsultaContratosService::ESTADOS)],
            'ordenar_por' => ['sometimes', 'string', Rule::in(array_keys(ConsultaContratosService::COLUMNAS_ORDENABLES))],
            'orden' => ['sometimes', 'string', Rule::in(ConsultaContratosService::ORDENES)],
            'pagina' => ['sometimes', 'integer', 'min:1'],
            'por_pagina' => ['sometimes', 'integer', 'min:1', 'max:'.ConsultaContratosService::POR_PAGINA_MAXIMO],
        ], [], $this->nombresDeAtributos());

        if ($validador->fails()) {
            return $this->fail('Error de validación.', 422, $this->erroresPorCampo($validador->errors()->toArray()));
        }

        $filtros = $validador->validated();

        if ($errores = $this->erroresDeFecha($filtros)) {
            return $this->fail('Error de validación.', 422, $errores);
        }

        $usuario = $request->user();

        $resultado = $this->consultaContratos->consultar(
            $filtros,
            AlcanceContratos::veTodos($usuario) ? null : $usuario->id
        );

        return $this->ok($resultado['data'], $resultado['meta']);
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
     * Agrupa los errores bajo el nombre del filtro, sin el índice del elemento.
     *
     * La normalización a arreglo es un detalle interno: quien envió
     * `?estado=INVENTADO` no debería recibir el error bajo la clave `estado.0`.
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
     * Lee los parámetros de la query string a mano, desde la cadena cruda.
     *
     * PHP descarta los parámetros repetidos que no llevan `[]`: ante
     * `?estado=CREADO&estado=RADICADO`, `$request->query()` devuelve solo
     * `RADICADO`. La cadena original sí los conserva, así que se parsea aquí
     * para poder repetir el nombre sin corchetes.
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

        // Un filtro de un solo valor se queda con la última aparición, que es lo
        // que habría hecho PHP.
        foreach ($parametros as $clave => $valores) {
            if (! in_array($clave, self::PARAMETROS_MULTIVALOR, true)) {
                $parametros[$clave] = end($valores);
            }
        }

        return $parametros;
    }

    /**
     * Comprobaciones que cruzan dos parámetros, y que por eso no caben en las
     * reglas del validador.
     *
     * @param  array<string,mixed>  $filtros
     * @return array<string,array<string>>
     */
    private function erroresDeFecha(array $filtros): array
    {
        $errores = [];

        $desde = $filtros['fecha_creacion_desde'] ?? null;
        $hasta = $filtros['fecha_creacion_hasta'] ?? null;

        // Un día exacto y un rango son dos formas de responder a la misma
        // pregunta. Aceptar ambos devolvería su intersección, que casi nunca es
        // lo que se quiso pedir.
        if (isset($filtros['fecha_creacion']) && ($desde !== null || $hasta !== null)) {
            $errores['fecha_creacion'] = [
                'No se puede combinar fecha_creacion con fecha_creacion_desde o fecha_creacion_hasta: '
                .'usa el día exacto o el rango, no ambos.',
            ];
        }

        if ($desde !== null && $hasta !== null && $hasta < $desde) {
            $errores['fecha_creacion_hasta'] = [
                'fecha_creacion_hasta no puede ser anterior a fecha_creacion_desde.',
            ];
        }

        return $errores;
    }

    public function getContrato(Request $request, $codigo) {
        date_default_timezone_set('America/Bogota');
        // $datos = json_decode($request->input('data'));

        try {
            $totalRadicado = DB::table('radicaciones')
            ->join('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
            ->where('contratos.radicado', '=', $codigo)
            ->sum('radicaciones.valorRadicado');

            $response = [
                "Titulo" => "Éxito",
                "Respuesta" => "Consulta realizada de manera correcta",
                "Tipo" => "success",
                "TotalRadicado" => $totalRadicado
            ];

        } catch (\Throwable $th) {
            dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al consultar la información", "Tipo" => "error"];
        }

        return response()->json($response);
    }

    // Consulta el contrato por código
    public function getContratosCodigo (Request $request, $codigo) {
        $tipo = 'codigo';
        $response = $this->getContratosList($request, $tipo, $codigo);
        return response()->json($response);
    }

    // Consulta el contrato por fecha
    public function getContratosFecha (Request $request, $fecha, $hora) {
        $tipo = 'fecha';
        $condicion = "$fecha $hora";
        $response = $this->getContratosList($request, $tipo, $condicion);
        return response()->json($response);
    }

    private function getContratosList(Request $request, $tipo, $condicion) {
        date_default_timezone_set('America/Bogota');

        if ($tipo == 'codigo') {
            $campo = 'C.consecutivo';
            // $campo = 'C.radicado';
            $operador = '=';

        } elseif ($tipo == 'fecha') {
            $campo = 'C.updated_at';
            $operador = '>';
        }

        try {
            $contratos = DB::table('contratos AS C')
                ->select([
                    'C.id',
                    DB::raw('RIGHT(C.consecutivo, 6) AS codigo'),
                    'O.nombre AS nombre_obra',
                    'O.direccion AS direccion_obra',
                    'M.municipio AS nombre_municipio',
                    'P.descripcion AS nombre_pais',
                    'M.codigo_dian AS codigo_municipio',
                    'L.codigo AS linea',
                    'L.descripcion AS nombre_linea',
                    DB::raw('
                        CASE
                            WHEN T.dv IS NOT NULL AND T.dv != "" THEN CONCAT(T.identificacion, "-", T.dv)
                            ELSE T.identificacion
                        END AS identificacion
                    '),
                    DB::raw('
                        CASE
                            WHEN T.razon_social IS NULL THEN CONCAT(T.nombres, " ", T.apellidos)
                            ELSE T.razon_social
                        END AS razon_social
                    '),
                    // 'C.asesor_identificacion',
                    'C.created_at AS fecha_creacion',
                    'C.updated_at AS fecha_edicion'
                ])
                ->leftJoin('lineas AS L', 'C.idLinea', '=', 'L.id')
                ->leftJoin('terceros AS T', 'C.idCliente', '=', 'T.id')
                ->leftJoin('obras AS O', 'O.id', '=', 'C.idObra')
                ->leftJoin('municipios AS M', 'M.id_municipio', '=', 'C.idMunicipio')
                ->leftJoin('paises AS P', 'P.id', '=', 'C.id_pais')
                ->where($campo, $operador, $condicion)
                // ->where('C.estado', '=', 'RADICADO')
                ->whereIn('C.estado', ['RADICADO', 'FINALIZADO'])
                ->where('C.idCliente', '!=', 241)
                ->orderBy('C.updated_at', 'asc')
                ->get();

            foreach ($contratos as $key) {
                # Consulta los totales del contrato
                $totales_contrato = DB::table('contratos_totales AS CT')
                        ->latest('CT.id')
                        ->select([
                            'TI.codigo',
                            'TI.porcentaje',
                            'CT.porcentaje_iva',
                            'CT.iva',
                            DB::raw('
                                CASE
                                    WHEN CT.sub_total_2 IS NULL OR CT.sub_total_2 = 0 THEN CT.subTotal
                                    ELSE CT.sub_total_2
                                END AS precio_total
                            ')
                            // 'CT.sub_total_2 AS precio_total'
                        ])
                        ->leftJoin('tipos_iva AS TI', 'TI.id', '=', 'CT.idTipoIva')
                        ->where('CT.idContrato', '=', $key->id)
                        ->first();

                if ($totales_contrato) {
                    $key->tipo_iva = $totales_contrato->codigo;
                    // $key->porcentaje_iva = $totales_contrato->porcentaje;
                    $key->porcentaje_iva = $totales_contrato->porcentaje_iva;
                    $key->valor_iva = $totales_contrato->iva;
                    $key->total_contrato = $totales_contrato->precio_total;

                } else {
                    $key->tipo_iva = "";
                    $key->porcentaje_iva = 0;
                    $key->total_contrato = 0;
                }

                # Consulta los asesores del contrato
                $asesores_contrato = DB::table('contratos_participantes AS CP')
                        ->latest('CP.id')
                        ->select([
                            'U.identificacion',
                            'U.name'
                        ])
                        ->leftJoin('users AS U', 'U.id', '=', 'CP.idUsuario')
                        ->leftJoin('role_user AS RU', 'U.id', '=', 'RU.user_id')
                        ->where('CP.idContrato', '=', $key->id)
                        ->where('RU.role_id', '=', '3')
                        ->first();

                $participantes_contrato = DB::table('contratos_participantes AS CP')
                        ->select([
                            'U.identificacion',
                            'U.name AS usuario',
                            'R.name       AS rol'
                        ])
                        ->leftJoin('users AS U', 'U.id',      '=', 'CP.idUsuario')
                        ->leftJoin('role_user AS RU', 'RU.user_id', '=', 'U.id')
                        ->leftJoin('roles AS R',      'R.id',     '=', 'RU.role_id')
                        ->where('CP.idContrato', $key->id)
                        ->latest('CP.id')
                        ->get();


                if ($asesores_contrato) {
                    $key->asesor_identificacion = $asesores_contrato->identificacion;
                    $key->asesor_nombre = $asesores_contrato->name;
                } else {
                    $key->asesor_identificacion = "";
                    $key->asesor_nombre = "";
                }

                if ($participantes_contrato->isEmpty()) {
                    $key->participantes = [];
                } else {
                    $key->participantes = $participantes_contrato;
                }

                # Consulta los items del contrato
                $items_contrato = DB::table('contratos_lines')
                    ->select([
                        'id',
                        'campo2 AS item',
                        'campo4 AS serie',
                        'campo6 AS tipo',
                        'campo8 AS ubicacion',
                        'campo14 AS cantidad',
                        'campo10 AS largo',
                        'campo12 AS alto',
                        'campo16 AS area',
                        'campo18 AS precio_unitario',
                        'campo20 AS precio_total',
                        'campo22 AS precio_m2',
                        'campo26 AS descripcion',
                        'campo24 AS vidrio',
                        'campo28 AS m2_vidrio',
                        'color',
                        DB::raw('
                            CASE
                                WHEN estado = 1 THEN "ACTIVO"
                                ELSE "INACTIVO"
                            END AS estado
                        ')
                    ])
                    ->where('idContrato', '=', $key->id)
                    ->get();

                $key->cantidad_items = count($items_contrato);
                $key->items = $items_contrato;
            }

            $response = [
                "Titulo" => "Éxito",
                "Respuesta" => "Consulta realizada de manera correcta",
                "Tipo" => "success",
                "registros" => count($contratos),
                "contratos" => $contratos
            ];

        } catch (\Throwable $th) {
            dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al consultar la información", "Tipo" => "error"];
        }

        return response()->json($response);
    }

    // Actualizar el estado del contrato por codigo
    public function setFinalizarContratos(Request $request, $codigo) {
        date_default_timezone_set('America/Bogota');
        // $datos = json_decode($request->input('data'));

        try {
            $contrato = contratos::where('radicado', $codigo)->first();

            if ($contrato) {
                $contrato->estado = 'FINALIZADO';
                $contrato->save();

                $response = [
                    "Titulo" => "Éxito",
                    "Respuesta" => "El contrato ha sido finalizado de forma correcta.",
                    "Tipo" => "success"
                ];

            } else {
                $response = ["Titulo" => "Error", "Respuesta" => "No se encontró el contrato", "Tipo" => "error"];
            }

        } catch (\Throwable $th) {
            dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al consultar la información", "Tipo" => "error"];
        }

        return response()->json($response);
    }


    public function ListarContratosApiPrueba(Request $request){
        try {
            $contratos = contratos::all();

            return response()->json($contratos);
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function CrearRemisionEntregas(Request $request){
        try {
            $validate = $request->validate([
                'id_remision' => 'nullable|integer',
                'fecha_entrega' => 'nullable|date',
                'tipo' => 'nullable|string|max:1',
                'estado' => 'nullable|max:1',
                'created_at' => 'nullable|date',
                'created_by' => 'nullable|integer',
                'updated_at' => 'nullable|date',
                'updated_by' => 'nullable|integer',
            ]);

            $remision = remisiones_entregas::create($validate);

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Remisión de entregas creada correctamente.',
                'Tipo' => 'success',
                'data' => $remision,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al crear la remisión de entregas.',
                'Tipo' => 'error'
            ]);
        }
    }

    public function CrearRemisionEntregasLines(Request $request){
        try {
            $validate = $request->validate([
                'id_remision_entrega' => 'nullable|integer',
                'id_remision_line' => 'nullable|integer',
                'cantidad' => 'nullable|integer',
                'observaciones' => 'nullable|string',
                'estado' => 'nullable|string|max:1',
                'created_at' => 'nullable|date',
                'created_by' => 'nullable|integer',
                'updated_at' => 'nullable|date',
                'updated_by' => 'nullable|integer',
            ]);

            $remisionLine = remisiones_entregas_lines::create($validate);

            $alertas = $this->compararCantidadRemisionLine($validate['id_remision_line'] ?? null, $validate['cantidad'] ?? null);

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Línea de remisión de entregas creada correctamente.',
                'Tipo' => 'success',
                'data' => $remisionLine,
                'alertas' => $alertas,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al crear la línea de remisión de entregas.',
                'Tipo' => 'error'
            ]);
        }
    }

    // Compara la cantidad recibida contra la cantidad esperada de la orden de producción asociada a la línea de remisión.
    private function compararCantidadRemisionLine($idRemisionLine, $cantidadRecibida) {
        $alertas = [];

        if (is_null($idRemisionLine) || is_null($cantidadRecibida)) {
            return $alertas;
        }

        $remisionLine = remisiones_lines::find($idRemisionLine);
        if (!$remisionLine) {
            return $alertas;
        }

        $ordenProduccionDetalle = ordenes_produccion_detalles::find($remisionLine->id_orden_produccion_detalle);
        if (!$ordenProduccionDetalle) {
            return $alertas;
        }

        $diferencia = $cantidadRecibida - $ordenProduccionDetalle->cantidad;

        if ($diferencia < 0) {
            $alertas[] = 'Se recibieron ' . abs($diferencia) . ' menos de lo esperado';
        } elseif ($diferencia > 0) {
            $alertas[] = 'Se recibieron ' . $diferencia . ' más de lo esperado';
        }

        return $alertas;
    }

    public function ListarContratosPorUsuario(Request $request) {
        try {
            $request->validate([
                'identificacion' => 'required',
            ]);

            $contratos = DB::table('users AS U')
                ->join('contratos_participantes AS CP', 'CP.idUsuario', '=', 'U.id')
                ->join('contratos AS C', 'C.id', '=', 'CP.idContrato')
                ->join('obras AS O', 'O.id', '=', 'C.idObra')
                ->where('U.identificacion', '=', $request->input('identificacion'))
                ->where('C.estado', '=', 'RADICADO')
                ->select([
                    'O.nombre',
                    'O.direccion',
                    'C.fechaInicio',
                    'C.estado',
                ])
                ->get();

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Contratos obtenidos correctamente.',
                'Tipo' => 'success',
                'data' => $contratos,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al obtener los contratos.',
                'Tipo' => 'error'
            ]);
        }
    }

    public function ListarRemisionesContrato(Request $request) {
        try {
            $request->validate([
                'consecutivo' => 'required',
            ]);

            $remisiones = DB::table('remisiones AS RE')
                ->join('radicaciones AS RA', 'RA.id', '=', 'RE.id_radicado')
                ->join('contratos AS C', 'C.id', '=', 'RA.idContrato')
                ->where('C.consecutivo', '=', $request->input('consecutivo'))
                ->select([
                    'RE.codigo',
                    'RE.fecha',
                    DB::raw('
                        CASE RE.estado
                            WHEN 0 THEN "Borrador"
                            WHEN 1 THEN "En proceso"
                            WHEN 2 THEN "Despachado"
                        END AS estado
                    '),
                    'RA.consecutivo',
                ])
                ->get();

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Remisiones obtenidas correctamente.',
                'Tipo' => 'success',
                'data' => $remisiones,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al obtener las remisiones.',
                'Tipo' => 'error'
            ]);
        }
    }

    public function ObtenerInformacionRemision(Request $request) {
        try {
            $request->validate([
                'consecutivo_radicado' => 'required',
                'codigo_remision' => 'required',
            ]);

            $remision = DB::table('remisiones as rem')
                ->select(
                'obras.nombre as obra',
                'contratos.consecutivo as codigo_obra',
                'rem.codigo as codigo_remision',
                'municipios.municipio as ciudad',
                'obras.direccion as direccion',
                'rem.fecha as fecha',
                'transportadoras.descripcion as transportadora',
                'conductores.nombre as conductor_nombre',
                'conductores.apellido as conductor_apellido',
                'vehiculos.descripcion as placa_vehiculo',
                'rem.sello_seguridad as sello_seguridad',
                'rem.observaciones as observaciones',
                'rem.valor as valor',
                'remisiones_entregas.firma_planta as firma_planta',
                'remisiones_entregas.firma_obra as firma_obra',
                )
                ->join('radicaciones', 'rem.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->join('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
                ->join('transportadoras', 'rem.id_transportadora', '=', 'transportadoras.id')
                ->join('conductores', 'rem.id_conductor', '=', 'conductores.id')
                ->join('vehiculos', 'rem.id_vehiculo', '=', 'vehiculos.id')
                ->join('remisiones_entregas', 'rem.id', '=', 'remisiones_entregas.id_remision')
                ->where('rem.codigo', $request->input('codigo_remision'))
                ->where('radicaciones.consecutivo', $request->input('consecutivo_radicado'))
                ->first();

            if ($remision) {
                return response()->json([
                    'Titulo' => 'Éxito',
                    'Respuesta' => 'Información de la remisión obtenida correctamente.',
                    'Tipo' => 'success',
                    'data' => $remision,
                ]);
            } else {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró la remisión.',
                    'Tipo' => 'error'
                ]);
            }
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al obtener la información de la remisión.',
                'Tipo' => 'error'
            ]);
        }
    }

    public function ObtenerDetallesRemision(Request $request) {
        try {
            $request->validate([
                'codigo_remision' => 'required',
                'consecutivo_radicado' => 'required',
            ]);

            $filas = DB::table('remisiones_lines as rl')
            ->select(
                'rl.id as id_remision_line',
                'rl.estado as estado',
                'opd.cantidad as cantidad_por_tipo',
                'te.descripcion as tipo_etiqueta',
                'opr.id as id_orden_produccion',
                'opr.orden_produccion as op',
                'opr.descripcion as descripcion',
                'opr.cantidad_estructuras as cantidad_estructuras',
                'rel.cantidad as cantidad_recibida',
                DB::raw('SUM(opd.cantidad) OVER (PARTITION BY opd.id_orden_produccion) as cantidad_articulos')
            )
            ->join('ordenes_produccion_detalles as opd', 'rl.id_orden_produccion_detalle', '=', 'opd.id')
            ->join('tipos_etiquetas as te', 'opd.id_tipo_etiqueta', '=', 'te.id')
            ->join('ordenes_produccion_radicados as opr', 'opd.id_orden_produccion', '=', 'opr.id')
            ->leftJoin('remisiones_entregas_lines as rel', 'rel.id_remision_line', '=', 'rl.id')
            ->join('remisiones as rem', 'rem.id', '=', 'rl.id_remision')
            ->join('radicaciones as ra', 'ra.id', '=', 'rem.id_radicado')
            ->where('rem.codigo', $request->input('codigo_remision'))
            ->where('ra.consecutivo', $request->input('consecutivo_radicado'))
            ->get();

            $resultado = $filas->groupBy('id_orden_produccion')->map(function ($items) {
                $primero = $items->first();

                $articulos = $items->map(function ($item) {
                    return $item->cantidad_por_tipo . ' ' . strtolower($item->tipo_etiqueta);
                })->join(' - ');

                return [
                    'id_remision_line'    => $primero->id_remision_line,
                    'id_orden_produccion' => $primero->id_orden_produccion,
                    'op'                  => $primero->op,
                    'descripcion'         => $primero->descripcion,
                    'cantidad_estructuras' => $primero->cantidad_estructuras,
                    'cantidad_articulos'  => $primero->cantidad_articulos,
                    'articulos'           => $articulos,
                    'cantidad_recibida'   => $items->sum('cantidad_recibida'),
                    'estado'              => $primero->estado,
                ];
            })->values();

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Detalles de la remisión obtenidos correctamente.',
                'Tipo' => 'success',
                'data' => $resultado,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al obtener los detalles de la remisión.',
                'Tipo' => 'error'
            ]);
        }
    }
    
    
    public function ListarItemsContrato(Request $request) {
        try {
            $request->validate([
                'consecutivo' => 'required',
            ]);

            $contrato = DB::table('contratos')
                ->where('consecutivo', '=', $request->input('consecutivo'))
                ->first();

            if (!$contrato) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró el contrato.',
                    'Tipo' => 'error'
                ]);
            }

            $productos = DB::table('contratos_lines')
                ->leftJoin('kardex_contratos', 'contratos_lines.id', '=', 'kardex_contratos.descripcion')
                ->where('contratos_lines.idContrato', '=', $contrato->id)
                ->whereNotNull('contratos_lines.campo14')
                ->whereNotNull('contratos_lines.campo18')
                ->orderByRaw('contratos_lines.estado = 0')
                ->select(
                    'contratos_lines.*',
                    DB::raw('CASE WHEN kardex_contratos.tipo_movimiento = 4 THEN 1 ELSE 0 END as adicional')
                )
                ->get();

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Se realizó la consulta correctamente.',
                'Tipo' => 'success',
                'data' => $productos,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Algo salió mal, contacte con el administrador del sistema.',
                'Tipo' => 'error'
            ]);
        }
    }

    public function subirFirmaPlanta(Request $request) {
        try {
            $validate = $request->validate([
                'firma_planta' => 'required|string',
                'consecutivo_radicado' => 'required|string',
                'codigo_remision' => 'required|string',
            ]);

            $remision = DB::table('remisiones as rem')
                ->join('radicaciones', 'rem.id_radicado', '=', 'radicaciones.id')
                ->where('rem.codigo', $validate['codigo_remision'])
                ->where('radicaciones.consecutivo', $validate['consecutivo_radicado'])
                ->select('rem.id')
                ->first();

            if (!$remision) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró la remisión.',
                    'Tipo' => 'error'
                ]);
            }

            $remisionEntrega = remisiones_entregas::where('id_remision', $remision->id)->first();

            if (!$remisionEntrega) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró la remisión de entregas.',
                    'Tipo' => 'error'
                ]);
            }

            $remisionEntrega->firma_planta = $validate['firma_planta'];
            $remisionEntrega->save();

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Firma de planta subida correctamente.',
                'Tipo' => 'success',
                'data' => $remisionEntrega,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al subir la firma de planta.',
                'Tipo' => 'error'
            ]);
        }
    }

    public function subirFirmaObra(Request $request) {
        try {
            $validate = $request->validate([
                'firma_obra' => 'required|string',
                'consecutivo_radicado' => 'required|string',
                'codigo_remision' => 'required|string',
            ]);

            $remision = DB::table('remisiones as rem')
                ->join('radicaciones', 'rem.id_radicado', '=', 'radicaciones.id')
                ->where('rem.codigo', $validate['codigo_remision'])
                ->where('radicaciones.consecutivo', $validate['consecutivo_radicado'])
                ->select('rem.id')
                ->first();

            if (!$remision) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró la remisión.',
                    'Tipo' => 'error'
                ]);
            }

            $remisionEntrega = remisiones_entregas::where('id_remision', $remision->id)->first();

            if (!$remisionEntrega) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró la remisión de entregas.',
                    'Tipo' => 'error'
                ]);
            }

            $remisionEntrega->firma_obra = $validate['firma_obra'];
            $remisionEntrega->save();

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Firma de obra subida correctamente.',
                'Tipo' => 'success',
                'data' => $remisionEntrega,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al subir la firma de obra.',
                'Tipo' => 'error'
            ]);
        }
    }

    public function subirCantidadRecibida(Request $request) {
        try {
            $validate = $request->validate([
                'cantidad_recibida' => 'required',
                'orden_produccion' => 'required',
                'id_remision_line' => 'required',
            ]);

            $actualizado = DB::table('remisiones_entregas_lines as rel')
                ->join('remisiones_lines as rl', 'rel.id_remision_line', '=', 'rl.id')
                ->join('ordenes_produccion_detalles as opd', 'rl.id_orden_produccion_detalle', '=', 'opd.id')
                ->join('ordenes_produccion_radicados as opr', 'opd.id_orden_produccion', '=', 'opr.id')
                ->where('rl.id', $validate['id_remision_line'])
                ->where('opr.orden_produccion', $validate['orden_produccion'])
                ->update(['rel.cantidad' => $validate['cantidad_recibida']]);

            if (!$actualizado) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró la línea de remisión de entregas.',
                    'Tipo' => 'error'
                ]);
            }

            $remisionEntrega = remisiones_entregas_lines::where('id_remision_line', $validate['id_remision_line'])->first();

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Cantidad recibida actualizada correctamente.',
                'Tipo' => 'success',
                'data' => $remisionEntrega,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al actualizar la cantidad recibida.',
                'Tipo' => 'error'
            ]);
        }
    }
    

}
