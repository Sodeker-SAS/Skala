<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Layout;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


use App\Models\User as User;
use App\Models\cotizaciones as Cotizacion;
use App\Models\terceros as Tercero;
use App\Models\cotizaciones_items as CotizacionItem;
use App\Models\sistemas as Sistema;
use App\Models\sistemas_categorias as SistemaCategoria;
use App\Models\sistemas_tipologias as SistemaTipologia;
use App\Models\precios_tipologias as PrecioTipologia;
use App\Models\precios_tipologias_lines as PrecioTipologiaLine;
use App\Models\cotizaciones_items_composiciones as CotizacionItemComposicion;
use App\Models\cotizaciones_items_composiciones_lines as CotizacionItemComposicionLine;
use App\Models\cotizaciones_items_totales as CotizacionItemTotal;
use App\Models\cotizaciones_totales as CotizacionTotal;
use App\Models\tipos_iva as TipoIva;
use App\Models\obras as Obra;
use App\Models\configuraciones_cotizaciones as ConfiguracionCotizacion;
use App\Models\configuraciones_cotizaciones_rangos as ConfiguracionCotizacionRango;
use App\Models\configuraciones_cotizaciones_zonas as ConfiguracionCotizacionZona;
use App\Models\configuraciones_cotizaciones_lines as ConfiguracionCotizacionLine;
use App\Models\configuraciones_cotizaciones_rubros as ConfiguracionCotizacionRubro;
use App\Models\precios_instalaciones_lines as PrecioInstalacionLine;
use App\Models\cotizaciones_adicionales as CotizacionAdicional;
use App\Models\adicionales_cotizaciones as Adicional;
use App\Models\cotizaciones_versiones as CotizacionVersion;
use App\Models\cotizaciones_parametros as CotizacionParametro;
use App\Models\acabados as Acabado;
use App\Models\cotizaciones_participantes as CotizacionParticipante;



date_default_timezone_set('America/Bogota');

class CotizacionesController extends Controller {

    public function index() {
        return view('cotizaciones.index');
    }

    /**
     * Estados en los que una cotización puede editarse: 0 = Borrador, 1 = Creado.
     * Una cotización Aprobada (o en revisión, rechazada, anulada) solo puede trabajarse
     * duplicándola o creando una nueva versión.
     */
    private const ESTADOS_COTIZACION_EDITABLES = [0, 1];

    /**
     * Retorna una respuesta de error si la cotización no está en un estado editable, o null si puede editarse.
     * Se responde con HTTP 200 + status "error" para que los callbacks del front muestren el mensaje.
     */
    private function ValidarCotizacionEditable($id_cotizacion) {
        if (!$id_cotizacion) {
            return null;
        }

        $estado = Cotizacion::where('id', $id_cotizacion)->value('estado');

        if ($estado === null || in_array((int) $estado, self::ESTADOS_COTIZACION_EDITABLES, true)) {
            return null;
        }

        return response()->json([
            'status' => 'error',
            'titulo' => 'Cotización no editable',
            'mensaje' => 'Solo se pueden editar cotizaciones en estado Borrador o Creado. Para trabajar sobre esta cotización utilice la opción Duplicar o Crear nueva versión.',
        ]);
    }

    private function IdCotizacionDesdeItem($id_item) {
        return $id_item ? CotizacionItem::where('id', $id_item)->value('id_cotizacion') : null;
    }

    private function IdCotizacionDesdeComposicion($id_composicion) {
        $id_item = $id_composicion ? CotizacionItemComposicion::where('id', $id_composicion)->value('id_cotizacion_item') : null;
        return $this->IdCotizacionDesdeItem($id_item);
    }

    private function IdCotizacionDesdeComposicionLine($id_line) {
        $id_composicion = $id_line ? CotizacionItemComposicionLine::where('id', $id_line)->value('id_composicion') : null;
        return $this->IdCotizacionDesdeComposicion($id_composicion);
    }

    public function ListarCotizaciones() {
        $datos = json_decode($_POST['data']);

        // Obtener filtros
        $estado = $datos->filtros->estado ?? null;
        $codigo = $datos->filtros->codigo ?? null;
        $fechaCreacionDesde = $datos->filtros->fechaCreacionDesde ?? null;
        $fechaCreacionHasta = $datos->filtros->fechaCreacionHasta ?? null;
        $fechaAprobacionDesde = $datos->filtros->fechaAprobacionDesde ?? null;
        $fechaAprobacionHasta = $datos->filtros->fechaAprobacionHasta ?? null;
        $idCliente = $datos->filtros->idCliente ?? null;
        $idObra = $datos->filtros->idObra ?? null;
        $idCiudad = $datos->filtros->idCiudad ?? null;
        $idCreador = $datos->filtros->idCreador ?? null;
        $idClasificacionCotizacion = $datos->filtros->idClasificacionCotizacion ?? null;
        $idClasificacionObra = $datos->filtros->idClasificacionObra ?? null;
        $idRangoPrecios = $datos->filtros->idRangoPrecios ?? null;
        try {

            $id_usuario = auth()->id();
            $rol_usuario = auth()->user()->roles->first()->name;

            $query = DB::table('cotizaciones as c')
                ->join('obras as o',                 'c.id_obra',           '=', 'o.id')
                ->join('terceros as t',              'c.id_tercero',        '=', 't.id')
                ->join('municipios as m', 'o.idMunicipio', '=', 'm.id_municipio')
                ->join('users as u',                 'c.id_usuario_crea',   '=', 'u.id')
                ->leftJoin('cotizaciones_totales as ct', 'c.id',             '=', 'ct.id_cotizacion')
                ->leftJoin('cotizaciones_versiones as cv', 'c.id_version_actual', '=', 'cv.id')
                ->leftJoin('solicitudes_cotizaciones as sc', 'c.id_solicitud_cotizacion', '=', 'sc.id')
                ->where('ct.estado', 1)
                ->select([
                    'c.id             AS id_cotizacion',
                    'c.codigo         AS codigo',
                    'o.nombre         AS obra',
                    't.nombreCompletoBusqueda        AS cliente',
                    'u.name           AS asesor',
                    'ct.total         AS total',
                    'c.estado         AS estado',
                    'cv.version       AS version_actual',
                    'c.created_at      AS fecha_creacion',
                    'cv.fecha_hora_accion AS fecha_aprobacion',
                    'sc.codigo        AS codigo_solicitud'
                ]);

            $query
            /**
                * Estado (solo si no es null ni 'todos')
            */
            ->when($estado != null && $estado != 'todos', fn($q) =>
                $q->where('c.estado', $estado)
            )

            /**
                * Código (búsqueda parcial)
            */
            ->when($codigo, fn($q, $codigo) =>
                $q->where('c.codigo', 'LIKE', "%{$codigo}%")
            )

            /**
                * Fechas de creación (día completo)
            */
            ->when($fechaCreacionDesde, fn($q, $fechaCreacionDesde) =>
                $q->where('c.created_at', '>=', Carbon::parse($fechaCreacionDesde)->startOfDay())
            )
            ->when($fechaCreacionHasta, fn($q, $fechaCreacionHasta) =>
                $q->where('c.created_at', '<=', Carbon::parse($fechaCreacionHasta)->endOfDay())
            )

            /**
                * Fechas de aprobación (si quieres también cubrir todo el día)
            */
            /**
                * Fechas de aprobación (día completo)
                * Busca en cotizaciones_versiones por estado=1 y accion=1 y filtra por fecha_hora_accion
            */
            ->when($fechaAprobacionDesde, function($q) use ($fechaAprobacionDesde) {
                $q->whereExists(function($subQuery) use ($fechaAprobacionDesde) {
                    $subQuery->select(DB::raw(1))
                        ->from('cotizaciones_versiones as cv_aprob')
                        ->whereRaw('cv_aprob.id_cotizacion = c.id')
                        ->where('cv_aprob.estado', 1)
                        ->where('cv_aprob.accion', 1)
                        ->where('cv_aprob.fecha_hora_accion', '>=', Carbon::parse($fechaAprobacionDesde)->startOfDay());
                });
            })
            ->when($fechaAprobacionHasta, function($q) use ($fechaAprobacionHasta) {
                $q->whereExists(function($subQuery) use ($fechaAprobacionHasta) {
                    $subQuery->select(DB::raw(1))
                        ->from('cotizaciones_versiones as cv_aprob')
                        ->whereRaw('cv_aprob.id_cotizacion = c.id')
                        ->where('cv_aprob.estado', 1)
                        ->where('cv_aprob.accion', 1)
                        ->where('cv_aprob.fecha_hora_accion', '<=', Carbon::parse($fechaAprobacionHasta)->endOfDay());
                });
            })

            /**
                * Relaciones
            */
            ->when($idCliente, fn($q, $idCliente) => $q->where('t.id', $idCliente))
            ->when($idObra, fn($q, $idObra) => $q->where('o.id', $idObra))
            ->when($idCiudad, fn($q, $idCiudad) => $q->where('m.id_municipio', $idCiudad))
            ->when($idCreador, fn($q, $idCreador) => $q->where('u.id', $idCreador))

            /**
                * Clasificaciones
            */
            ->when($idClasificacionCotizacion, fn($q, $idClasificacionCotizacion) =>
                $q->where('c.id_clasificacion_cot', $idClasificacionCotizacion)
            )
            ->when($idClasificacionObra, fn($q, $idClasificacionObra) =>
                $q->where('c.id_clasificacion_obra', $idClasificacionObra)
            )

            /**
                * Rango de precios
            */
            ->when($idRangoPrecios, function($q, $idRangoPrecios) {
                $q->whereExists(function($subQuery) use ($idRangoPrecios) {
                    $subQuery->select(DB::raw(1))
                        ->from('cotizaciones_parametros as cp')
                        ->whereRaw('cp.id_cotizacion = c.id')
                        ->where('cp.id_configuracion_rango', $idRangoPrecios)
                        ->where('cp.estado', 1);
                });
            });


            // Si el usuario no es admin, solo mostrar las cotizaciones donde es participante
            if ($rol_usuario !== 'admin') {
                $query->whereExists(function($subQuery) use ($id_usuario) {
                    $subQuery->select(DB::raw(1))
                        ->from('cotizaciones_participantes as cp')
                        ->whereRaw('cp.id_cotizacion = c.id')
                        ->where('cp.id_usuario', $id_usuario)
                        ->where('cp.estado', 1);
                });
            }

            if ($id_usuario == 71) { // Doctora Silvia aprueba cotizaciones menores a 500 millones + todas en estado 3
                $query->where(function($q) {
                    $q->where(function($subQ) {
                        $subQ->where('ct.estado', 1)
                            ->where('ct.total', '>', 0);
                    })->orWhere('c.estado', 3);
                });
            }
            
            // elseif ($id_usuario == 174) { // Ingeniero Carlos aprueba cotizaciones mayores a 500 millones + todas en estado 3
            //     $query->where(function($q) {
            //         $q->where(function($subQ) {
            //             $subQ->where('ct.estado', 1)
            //                  ->where('ct.total', '>', 500_000_000);
            //         })->orWhere('c.estado', 3);
            //     });
            // }

            $cotizaciones = $query->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Cotizaciones obtenidas exitosamente.',
                'cotizaciones' => $cotizaciones
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener las cotizaciones. Error: ' . $th->getMessage()
            ]);
        }
    }

    
    public function CrearCotizacion()
    {
        try {

            $resultado = DB::transaction(function () {
                // 1) Crear cotización
                $cotizacion = new Cotizacion();
                $cotizacion->estado = 0;
                $cotizacion->id_usuario_crea = auth()->id();
                $cotizacion->created_at = now();
                $cotizacion->updated_at = now();
                $cotizacion->save(); 

                $ultima = CotizacionVersion::where('id_cotizacion', $cotizacion->id)
                    ->lockForUpdate()
                    ->orderByDesc('id')
                    ->first();

                $codigoNuevaVersion = $ultima ? ($ultima->version + 1) : 1;

                // 3) Crear versión
                $version = new CotizacionVersion();
                $version->id_cotizacion = $cotizacion->id;
                $version->version = $codigoNuevaVersion;
                $version->estado = 0;
                $version->id_usuario_crea = auth()->id();
                $version->id_usuario_modifica = auth()->id();
                $version->created_at = now();
                $version->updated_at = now();
                $version->save();

                // 4) Actualizar id_version_actual en la cotización
                $cotizacion->id_version_actual = $version->id;
                $cotizacion->updated_at = now();
                $cotizacion->save();

                // 5) Crear participante
                $participante = new CotizacionParticipante();
                $participante->id_cotizacion = $cotizacion->id;
                $participante->id_usuario = auth()->id();
                $participante->estado = 1;
                $participante->id_usuario_crea = auth()->id();
                $participante->id_usuario_modifica = auth()->id();
                $participante->created_at = now();
                $participante->updated_at = now();
                $participante->save();

                return [$cotizacion, $version, $participante];
            });

            [$cotizacion, $version, $participante] = $resultado;

            return response()->json([
                'status'       => 'success',
                'titulo'       => 'Éxito',
                'mensaje'      => 'Cotización y versión creadas correctamente.',
                'id_cotizacion'=> $cotizacion->id,
                'id_version'   => $version->id,
                'version'      => $version->version,
                'participante' => $participante,
            ]);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'status'  => 'error',
                'titulo'  => 'Error',
                'mensaje' => 'Fallo creando la cotización/versión: '.$th->getMessage(),
            ], 500);
        }
    }

    public function ObtenerDatosInicialesCotizacion() {
        try {
            $terceros = Tercero::select(
                'id',
                'nombreCompletoBusqueda',
                'identificacion',
                'telefono'
            )->get();

            $municipios = DB::table('municipios')
                ->selectRaw('id_municipio as id, municipio as nombre, departamento_id')
                ->get();

            $tipos_iva =  TipoIva::select(
                'id',
                'codigo',
                'descripcion',
                'porcentaje',
                'aplica_sobre'
            )->where('estado', 1)->get();

            $rangos = ConfiguracionCotizacionRango::select(
                'id',
                'descripcion',
                'minimo',
                'maximo'
            )->where('estado', 1)->get();

            $acabados = Acabado::select(
                'id',
                'tratamiento_fppro as nombre_acabado'
            )->where('estado', 1)->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Datos obtenidos exitosamente.',
                'terceros' => $terceros,
                'municipios' => $municipios,
                'tipos_iva' => $tipos_iva,
                'rangos' => $rangos,
                'acabados' => $acabados
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo obtener los datos. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function GuardarInformacionGeneralCotizacion(Request $request)
    {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($datos->idCotizacion ?? null)) {
                return $noEditable;
            }

            // Validación básica
            if (!$datos || empty($datos->idCotizacion)) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Datos inválidos o id de cotización faltante.'
                ], 422);
            }

            $now = now();

            [$configuracion] = DB::transaction(function () use ($datos, $now) {

                // 1) Cargar y bloquear la cotización
                $cotizacion = Cotizacion::where('id', $datos->idCotizacion)
                    ->lockForUpdate()
                    ->first();

                if (!$cotizacion) {
                    throw new \RuntimeException('Cotización no encontrada.');
                }

                // 2) Cargar y bloquear la versión actual (si existe)
                $versionActual = null;
                if (!empty($cotizacion->id_version_actual)) {
                    $versionActual = CotizacionVersion::where('id', $cotizacion->id_version_actual)
                        ->lockForUpdate()
                        ->first();
                }

                if ($cotizacion->codigo == null) {
                    $ultima_cotizacion = Cotizacion::orderBy('id', 'desc')->where('codigo', '!=', null)->first();
                    $ultimo_codigo_cotizacion = $ultima_cotizacion->codigo ?? 5000;
                    $ultimo_codigo_cotizacion = (int)$ultimo_codigo_cotizacion + 1;

                    $cotizacion->codigo                   = $ultimo_codigo_cotizacion;
                }
                
                // 3) Datos base desde request
                $cotizacion->id_tercero               = $datos->idTercero;
                $cotizacion->id_obra                  = $datos->idObra;
                $cotizacion->id_solicitud_cotizacion  = !empty($datos->idSolicitudCotizacion) ? $datos->idSolicitudCotizacion : null;
                $cotizacion->id_clasificacion_cot     = $datos->clasificacionCot;
                $cotizacion->id_clasificacion_obra    = $datos->clasificacionObra;
                $cotizacion->fecha_estimada_contratacion = $datos->fechaContratacion;
                $cotizacion->fecha_estimada_instalacion  = $datos->fechaInstalacion;
                $cotizacion->is_beneficio_tributario   = $datos->isBeneficioTributario;
                $cotizacion->notas                    = $datos->notas ?? null;
                $cotizacion->id_usuario_modifica      = auth()->id();
                $cotizacion->updated_at               = $now;
                $cotizacion->save();

                if (!empty($datos->idSolicitudCotizacion)) {
                    DB::table('solicitudes_cotizaciones')
                        ->where('id', $datos->idSolicitudCotizacion)
                        ->update(['codigo_cotizacion' => $cotizacion->codigo]);
                }

                // 4) Determinar configuración aplicable
                $id_tipo_iva             = (int) ($datos->idTipoIva ?? 0);
                $id_rango_valor_estimado = (int) ($datos->idRangoValorEstimado ?? 0);

                $obra         = Obra::find($datos->idObra);
                $id_municipio = $obra->idMunicipio ?? null;

                // zona por municipio (json array en BD)
                $zonaRow = DB::table('configuraciones_cotizaciones_zonas')
                    ->where('estado', 1)
                    ->when($id_municipio !== null, fn($q) =>
                        $q->whereJsonContains('ids_municipios', (int)$id_municipio)
                    )
                    ->lockForUpdate()
                    ->first();

                $id_zona = $zonaRow->id ?? null;

                // configuración (puede ser null si no hay match)
                $configuracion = ConfiguracionCotizacion::when($id_zona, fn($q) => $q->where('id_zona', $id_zona))
                    ->where('id_tipo_iva', $id_tipo_iva)
                    ->where('id_rango', $id_rango_valor_estimado)
                    ->where('estado', 1)
                    ->lockForUpdate()
                    ->first();

                $id_configuracion = $configuracion->id ?? 0;

                // 5) IVA vigente
                $porcentaje_iva = (float) (TipoIva::where('id', $id_tipo_iva)->value('porcentaje') ?? 0);

                // 6) Upsert totales de cotización
                $cotizacionTotales = CotizacionTotal::where('id_cotizacion', $cotizacion->id)
                    ->where('estado', 1)
                    ->lockForUpdate()
                    ->first();

                if (!$cotizacionTotales) {
                    $cotizacionTotales = new CotizacionTotal();
                    $cotizacionTotales->id_cotizacion      = $cotizacion->id;
                    $cotizacionTotales->estado              = 1;
                    $cotizacionTotales->id_tipo_iva         = $id_tipo_iva;
                    $cotizacionTotales->porcentaje_iva      = $porcentaje_iva;
                    $cotizacionTotales->total               = 0.00;
                    $cotizacionTotales->id_usuario_crea     = auth()->id();
                    $cotizacionTotales->created_at          = $now;
                } else {
                    $cotizacionTotales->id_tipo_iva         = $id_tipo_iva;
                    $cotizacionTotales->porcentaje_iva      = $porcentaje_iva;
                }

                if ($id_tipo_iva == 2) {
                    $porcentaje_administracion = 12;
                    $porcentaje_imprevistos = 2;
                    $porcentaje_utilidad = 6;
                }else {
                    $porcentaje_administracion = 0;
                    $porcentaje_imprevistos = 0;
                    $porcentaje_utilidad = 0;
                }

                $cotizacionTotales->porcentaje_administracion = $porcentaje_administracion;
                $cotizacionTotales->porcentaje_imprevistos = $porcentaje_imprevistos;
                $cotizacionTotales->porcentaje_utilidad = $porcentaje_utilidad;

                $cotizacionTotales->id_usuario_modifica = auth()->id();
                $cotizacionTotales->updated_at          = $now;
                $cotizacionTotales->save();

                // 7) Upsert parámetros de la versión actual
                //    (si la cotización aún no tiene versión actual, protegemos el flujo)
                if (!$versionActual) {
                    // Si no hay versión actual, no podemos colgar parámetros;
                    // podrías decidir crear una versión aquí o lanzar un error.
                    // Aquí lanzo excepción descriptiva:
                    throw new \RuntimeException('La cotización no tiene versión actual para asociar parámetros.');
                }

                $paramId = $versionActual->id_parametros ?? null;

                $param = $paramId
                    ? CotizacionParametro::where('id', $paramId)->lockForUpdate()->first()
                    : null;

                if (!$param) {
                    $param = new CotizacionParametro();
                    $param->id_cotizacion             = $cotizacion->id;
                    $param->estado                    = 1;
                    $param->id_usuario_crea           = auth()->id();
                    $param->created_at                = $now;
                }

                $param->id_tipo_iva                 = $id_tipo_iva;
                $param->id_configuracion_rango      = $id_rango_valor_estimado;
                $param->id_configuracion_cotizacion = $id_configuracion;
                $param->id_acabado_aluminio              = $datos->idAcabadoAluminio;
                $param->id_usuario_modifica         = auth()->id();
                $param->updated_at                  = $now;
                $param->save();

                // 8) Asegurar que la versión apunte a los parámetros
                if ((int)($versionActual->id_parametros ?? 0) !== (int)$param->id) {
                    $versionActual->id_parametros       = $param->id;
                }
                $versionActual->id_totales_cotizacion = $cotizacionTotales->id;
                $versionActual->id_usuario_modifica = auth()->id();
                $versionActual->updated_at          = $now;
                $versionActual->save();

                // Lo que quieras retornar fuera de la transacción:
                return [$configuracion];
            });

            $codigo = Cotizacion::find($datos->idCotizacion)->codigo;

            return response()->json([
                'status'        => 'success',
                'titulo'        => 'Éxito',
                'mensaje'       => 'Información general de la cotización guardada exitosamente.',
                'configuracion' => $configuracion,
                'codigo' => $codigo,
            ]);

        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'status'  => 'error',
                'titulo'  => 'Error',
                'mensaje' => 'No se pudo guardar la información general. Error: ' . $th->getMessage()
            ], 500);
        }
    }

    public function CrearNuevoItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($datos->idCotizacion ?? null)) {
                return $noEditable;
            }

            $cotizacionItem = new CotizacionItem();
            $cotizacionItem->id_cotizacion = $datos->idCotizacion;
            $cotizacionItem->referencia = trim($datos->ref) ?: 'sin definir';
            $cotizacionItem->ubicacion = trim($datos->ubicacion) ?: 'sin definir';
            $cotizacionItem->serie = 'sin definir';
            $cotizacionItem->cantidad = $datos->cantidad;
            $cotizacionItem->largo = $datos->largo;
            $cotizacionItem->alto = $datos->alto;

            $area_unit = ($datos->largo * $datos->alto) / 1000000; // area de mm a m2
            $area_total = $area_unit * $datos->cantidad;
            $area_total = round($area_total, 3);
            $area_unit = round($area_unit, 3);

            $cotizacionItem->area_unit = $area_unit;
            $cotizacionItem->area_total = $area_total;
            $cotizacionItem->valor_unit = 0;
            $cotizacionItem->valor_total = 0;
            $cotizacionItem->notas = $datos->notas;
            $cotizacionItem->estado = 1;
            $cotizacionItem->id_usuario_crea = auth()->user()->id;
            $cotizacionItem->created_at = date('Y-m-d H:i:s');
            $cotizacionItem->id_usuario_modifica = auth()->user()->id;
            $cotizacionItem->updated_at = date('Y-m-d H:i:s');
            $cotizacionItem->save();


            $id_version_cotizacion_actual = Cotizacion::find($datos->idCotizacion)->id_version_actual ?? null;

            $version = CotizacionVersion::find($id_version_cotizacion_actual);
            $ids_items = $version ? json_decode($version->ids_items ?? '[]', true) : [];
            $ids_items[] = $cotizacionItem->id;
            $ids_items = array_values(array_unique($ids_items));
            if ($version) {
                $version->ids_items = json_encode($ids_items);
                $version->id_usuario_modifica = auth()->user()->id;
                $version->updated_at = date('Y-m-d H:i:s');
                $version->save();
            }


            // Preparar el item para la respuesta y usarlo en el JS
            $item = [
                'id' => $cotizacionItem->id,
                'referencia' => $cotizacionItem->referencia,
                'serie' => $cotizacionItem->serie,
                'ubicacion' => $cotizacionItem->ubicacion,
                'cantidad' => $cotizacionItem->cantidad,
                'largo' => $cotizacionItem->largo,
                'alto' => $cotizacionItem->alto,
                'area_unit' => $cotizacionItem->area_unit,
                'area_total' => $cotizacionItem->area_total,
                'valor_unit' => $cotizacionItem->valor_unit,
                'valor_total' => $cotizacionItem->valor_total,
                'notas' => $cotizacionItem->notas,
                'estado' => $cotizacionItem->estado,
            ];



            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Item de cotización creado exitosamente.',
                'item' => $item
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo crear el item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ListarTipologiasPorSistema(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_sistema = $datos->idSistema;

            $tipologias = SistemaTipologia::select(
                'id',
                'id_sistema',
                'descripcion',
            )->where('id_sistema', $id_sistema)->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Tipologías obtenidas exitosamente.',
                'tipologias' => $tipologias
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener las tipologías. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ListarTodosTipologias() {
        try {
            $tipologias = SistemaTipologia::select(
                    'id',
                    'id_sistema',
                    'descripcion',
                )->get();
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Tipologías obtenidas exitosamente.',
                'tipologias' => $tipologias
            ]);
            
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener las tipologías. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function CalcularValoresItemComposicionLinePost(Request $request) {
        $datos = json_decode($request->data);
        
        // Convertir a array para pasarlo a la función interna
        $parametros = [
            'idCotizacion' => $datos->idCotizacion,
            'idCotizacionItem' => $datos->idCotizacionItem,
            'idComposicionLine' => $datos->idComposicionLine,
            'tipoArticulo' => $datos->tipoArticulo,
            'idArticulo' => (int) $datos->idArticulo,
            'idTipologia' => (int) $datos->idTipologia,
            'cantidad' => (float) $datos->cantidad,
            'largo' => (float) $datos->largo,
            'alto' => (float) $datos->alto,
        ];
        
        // Llamar a la función interna
        $resultado = $this->CalcularValoresItemComposicionLine($parametros);
        
        // Retornar respuesta JSON para peticiones HTTP
        return response()->json($resultado);
    }
    
    public function CalcularValoresItemComposicionLine($parametros) {
        try {
            
            $id_cotizacion = $parametros['idCotizacion'];
            $id_item_cotizacion = $parametros['idCotizacionItem'];
            $id_composicion_line = $parametros['idComposicionLine'];
            $tipo_articulo = $parametros['tipoArticulo'];
            $id_articulo = $parametros['idArticulo'];
            $id_tipologia = $parametros['idTipologia'];
            $cantidad = $parametros['cantidad'];
            $largo = $parametros['largo'];
            $alto =  $parametros['alto'];

            // dd([
            //     'id_item_cotizacion' => $id_item_cotizacion,
            //     'tipo_articulo' => $tipo_articulo,
            //     'id_articulo' => $id_articulo,
            //     'id_tipologia' => $id_tipologia,
            //     'cantidad' => $cantidad,
            //     'largo' => $largo,
            //     'alto' => $alto,
            // ]);

            if ($tipo_articulo == 'ventaneria') {
                // dd("entro a ventaneria");
    
                // 2) Obtén la lista de precios padre (ya lo hiciste):
                $lista_precios = PrecioTipologia::where('id_sistema',   $id_articulo)
                    ->where('id_tipologia', $id_tipologia)
                    ->where('estado',       1)
                    ->first();
                
                if (! $lista_precios) {
                    return [
                        'status'  => 'error',
                        'titulo'  => 'No hay lista de precios',
                        'mensaje' => "No se encontró ninguna lista de precios activa para sistema {$id_articulo} y tipología {$id_tipologia}."
                    ];
                }
    
                // 3) Busca la “fila” de precio que más se ajuste a tu alto y tu largo
                // A. Encuentra primero el 'alto' inmediato superior o igual:
                $altoMatch = PrecioTipologiaLine::where('id_precio_tipologia', $lista_precios->id)
                    ->where('alto', '>=', $alto)
                    ->orderBy('alto', 'asc')
                    ->limit(1)
                    ->pluck('alto')
                    ->first();
    
                // Si no hay ningún registro con alto >= $alto, usa el máximo disponible (último):
                if (is_null($altoMatch)) {
                    $altoMatch = PrecioTipologiaLine::where('id_precio_tipologia', $lista_precios->id)
                        ->orderBy('alto', 'desc')
                        ->limit(1)
                        ->pluck('alto')
                        ->first();
                
                }
    
                // B. Haz lo mismo para el 'largo':
                $largoMatch = PrecioTipologiaLine::where('id_precio_tipologia', $lista_precios->id)
                    ->where('largo', '>=', $largo)
                    ->orderBy('largo', 'asc')
                    ->limit(1)
                    ->pluck('largo')
                    ->first();
    
                if (is_null($largoMatch)) {
                    $largoMatch = PrecioTipologiaLine::where('id_precio_tipologia', $lista_precios->id)
                        ->orderBy('largo', 'desc')
                        ->limit(1)
                        ->pluck('largo')
                        ->first();
                }
    
                $diferenciaAlto = $altoMatch - $alto;
                $diferenciaLargo = $largoMatch - $largo;
                
                $fuera_rango_largo = false;
                $fuera_rango_alto = false;
    
                if (($diferenciaLargo > 50 || $diferenciaLargo < -50)) {
                    $fuera_rango_largo = true;
    
                } 
    
                if (($diferenciaAlto > 50 || $diferenciaAlto < -50)) {
                    $fuera_rango_alto = true;
                }

                // dd([
                //     'lista_precios' => $lista_precios,
                //     'altoMatch' => $altoMatch,
                //     'largoMatch' => $largoMatch,
                //     'alto' => $alto,
                //     'largo' => $largo,
                //     'diferenciaLargo' => $diferenciaLargo,
                //     'diferenciaAlto' => $diferenciaAlto,
                //     'fuera_rango_largo' => $fuera_rango_largo,
                //     'fuera_rango_alto' => $fuera_rango_alto,
                // ]);
    
                // C. Ahora, con esas dos medidas (“altoMatch” y “largoMatch”), busca el registro exacto:
                $filaPrecio = PrecioTipologiaLine::where('id_precio_tipologia', $lista_precios->id)
                    ->where('alto',  $altoMatch)
                    ->where('largo', $largoMatch)
                    ->first();
    
                if (! $filaPrecio) {
                    return [
                        'status'  => 'error',
                        'titulo'  => 'Precio no encontrado',
                        'mensaje' => "No se encontró una fila de precio para alto={$altoMatch} y largo={$largoMatch}."
                    ];
                }   

                $precio_en_crudo = $filaPrecio->precio;

                $precio_acabado = DB::table('cotizaciones as c')
                    ->join('cotizaciones_versiones as cv', 'c.id_version_actual', '=', 'cv.id')
                    ->join('cotizaciones_parametros as cp', 'cv.id_parametros', '=', 'cp.id')
                    ->leftJoin('acabados as a', 'cp.id_acabado_aluminio', '=', 'a.id')
                    ->where('c.id', $id_cotizacion)
                    ->value('a.precio_cotizador') ?? 0;

                if ($precio_acabado == 0) {
                    $alerta = $this->CrearAlertaComposicionLine($id_composicion_line, 'Precio no encontrado', "No se encontro precio de acabado aluminio.");
                }

                $alerta = $alerta ?? null;
                
                if ($alerta == null) {
                    $composicion_line = CotizacionItemComposicionLine::find($id_composicion_line);
                    $composicion_line->alerta = $alerta;
                    $composicion_line->id_usuario_modifica = auth()->user()->id;
                    $composicion_line->updated_at = date('Y-m-d H:i:s');
                    $composicion_line->save();
                }
                
                $factor_precio = $filaPrecio->factor_precio;
                $precio_acabado_aluminio = $precio_acabado * $factor_precio;

                
                // 4) Ahora tienes el precio unitario
                $precioUnitario = $precio_en_crudo + $precio_acabado_aluminio;   // o aplica porcentaje, is_import, etc.
    
                // Ejemplo: si el precio es “por metro cuadrado” y quieres multiplicar por área:
                $total_m2 = (($largo * $alto) / 1_000_000) * $cantidad; // Convertir mm² a m²
                // (supongamos que $largo y $alto vienen en mm, de ahí dividir por 1e6 para m²)
                
                $valorTotal = $precioUnitario * $cantidad;

                $composicion_line = CotizacionItemComposicionLine::find($id_composicion_line);
                $composicion_line->fuera_rango_largo = $fuera_rango_largo ? 1 : 0;
                $composicion_line->fuera_rango_alto = $fuera_rango_alto ? 1 : 0;
                $composicion_line->id_usuario_modifica = auth()->user()->id;
                $composicion_line->updated_at = date('Y-m-d H:i:s');
                $composicion_line->save();
    
                return [
                    'status'        => 'success',
                    'alto_seleccionado'  => $altoMatch,
                    'largo_seleccionado' => $largoMatch,
                    'valor_unitario'    => $precioUnitario,
                    'valor_total'        => $valorTotal,
                    'fuera_rango_alto'     => $fuera_rango_alto,
                    'fuera_rango_largo'    => $fuera_rango_largo,
                    'total' => $total_m2,
                    'id_precio' => $filaPrecio->id,
                    'alerta' => $alerta,
                ];
    
                
            }
            elseif ($tipo_articulo == 'accesorio') {
                $accesorio = DB::table('accesorios')
                    ->where('id', $id_articulo)
                    ->first();
                
                $id_unidad_medida = $accesorio->id_unidad ?? 0;
    
                $precio_und = $accesorio->precio_und ?? 0;
    
                if ($id_unidad_medida == 9) { // M2
                    $cantidad = ($largo * $alto) / 1_000_000 * $cantidad; // Convertir mm² a m²
                } elseif ($id_unidad_medida == 17) { // ML
                    $cantidad = $largo / 1000 * $cantidad; // Convertir mm a metros
                } else {
                    // Si no es M2 ni ML, se asume que es una unidad simple
                    $cantidad = $cantidad;
                }
    
                $valor_total = $precio_und * $cantidad;

                if ($cantidad <= 0 || $valor_total <= 0) {
                    $alerta = $this->CrearAlertaComposicionLine($id_composicion_line, 'Precio no encontrado', "No se encontro valor relacionado con las medidas seleccionadas.");
                }

                $alerta = $alerta ?? null;
                
                if ($alerta == null) {
                    $composicion_line = CotizacionItemComposicionLine::find($id_composicion_line);
                    $composicion_line->alerta = $alerta;
                    $composicion_line->id_usuario_modifica = auth()->user()->id;
                    $composicion_line->updated_at = date('Y-m-d H:i:s');
                    $composicion_line->save();
                }
                
                return [
                    'status' => 'success',
                    'titulo' => 'Éxito',
                    'mensaje' => 'Accesorio obtenido exitosamente.',
                    'valor_unitario' => $accesorio->precio_und,
                    'valor_total' => $valor_total,
                    'total' => $cantidad,
                    'id_precio' => $accesorio->id,
                    'alerta' => $alerta,
                ];
            }
            elseif ($tipo_articulo == 'perfil') {
                $perfil = DB::table('perfiles')
                    ->where('id', $id_articulo)
                    ->first();
    
                    
                $precio_final = $perfil->valor_total ?? 0;
                $total_metros = ($largo / 1000) * $cantidad; // Convertir mm a metros
                $valor_total = $precio_final * $total_metros;
                
                if ($total_metros <= 0 || $precio_final <= 0 || $cantidad <= 0 || $valor_total <= 0) {
                    $alerta = $this->CrearAlertaComposicionLine($id_composicion_line, 'Precio no encontrado', "No se encontro valor relacionado con las medidas seleccionadas.");
                }

                $alerta = $alerta ?? null;
                
                if ($alerta == null) {
                    $composicion_line = CotizacionItemComposicionLine::find($id_composicion_line);
                    $composicion_line->alerta = $alerta;
                    $composicion_line->id_usuario_modifica = auth()->user()->id;
                    $composicion_line->updated_at = date('Y-m-d H:i:s');
                    $composicion_line->save();
                }
                
    
                return [
                    'status' => 'success',
                    'titulo' => 'Éxito',
                    'mensaje' => 'Perfil obtenido exitosamente.',
                    'valor_unitario' => $perfil->valor_total,
                    'valor_total' => $valor_total,
                    'total' => $total_metros,
                    'id_precio' => $perfil->id,
                    'alerta' => $alerta,
                ];
            }
            elseif ($tipo_articulo == 'vidrio') {
    
                $vidrio = DB::table('vidrios_paneles')
                    ->where('id', $id_articulo)
                    ->first();
                
                $precio_m2 = $vidrio->total_m2 ?? 0;
                $total_m2 = (($largo * $alto) / 1_000_000) * $cantidad; // Convertir mm² a m²
                $valor_total = $precio_m2 * $total_m2;

                if ($total_m2 <= 0 || $precio_m2 <= 0 || $cantidad <= 0 || $valor_total <= 0) {
                    $alerta = $this->CrearAlertaComposicionLine($id_composicion_line, 'Precio no encontrado', "No se encontro valor relacionado con las medidas seleccionadas.");
                }

                $alerta = $alerta ?? null;
                
                if ($alerta == null) {
                    $composicion_line = CotizacionItemComposicionLine::find($id_composicion_line);
                    $composicion_line->alerta = $alerta;
                    $composicion_line->id_usuario_modifica = auth()->user()->id;
                    $composicion_line->updated_at = date('Y-m-d H:i:s');
                    $composicion_line->save();
                }
    
                return [
                    'status' => 'success',
                    'titulo' => 'Éxito',
                    'mensaje' => 'Vidrio obtenido exitosamente.',
                    'valor_unitario' => $vidrio->valorM2,
                    'valor_total' => $valor_total,
                    'total' => $total_m2,
                    'id_precio' => $vidrio->id,
                    'alerta' => $alerta,
                ];
            }
            elseif ($tipo_articulo == 'servicio') {
                $servicio = DB::table('servicios')
                    ->where('id', $id_articulo)
                    ->first();
                
                $id_unidad_medida = $servicio->id_unidad_medida ?? 0;

                if ($id_unidad_medida != 20) { // si no es 20 (unidad de medida para 1/3 Mano de Obra). se calcula el valor total normalmente

                    $precio_und = $servicio->precio ?? 0;
                    $valor_total = $precio_und * $cantidad;
    
                    if ($cantidad <= 0 || $precio_und <= 0 || $valor_total <= 0) {
                        $alerta = $this->CrearAlertaComposicionLine($id_composicion_line, 'Precio no encontrado', "No se encontro valor relacionado con las medidas seleccionadas.");
                    }
                    
                }else { // si es 20 (unidad de medida para 1/3 Mano de Obra). se calcula el valor total tomando el valor del mano de obra del item y dividiendo por 3.
                    $totales_item = CotizacionItemTotal::where('id_cotizacion_item', $id_item_cotizacion)->where('estado', 1)->first();
                    $valor_mano_obra = $totales_item->vlr_unit_mano_obra_instalacion ?? 0;
                    $valor_total = $valor_mano_obra / 3;
    
                    if ($valor_total <= 0 && $valor_mano_obra <= 0) {
                        $alerta = $this->CrearAlertaComposicionLine($id_composicion_line, 'Precio no encontrado', "El item no tiene valor de mano de obra.");
                    }
                }


                $alerta = $alerta ?? null;

                if ($alerta == null) {
                    $composicion_line = CotizacionItemComposicionLine::find($id_composicion_line);
                    $composicion_line->alerta = $alerta;
                    $composicion_line->id_usuario_modifica = auth()->user()->id;
                    $composicion_line->updated_at = date('Y-m-d H:i:s');
                    $composicion_line->save();
                }

                return [
                    'status' => 'success',
                    'titulo' => 'Éxito',
                    'mensaje' => 'Servicio obtenido exitosamente.',
                    'valor_unitario' => $servicio->precio,
                    'valor_total' => $valor_total,
                    'total' => $cantidad,
                    'id_precio' => $servicio->id,
                    'alerta' => $alerta,
                ];
            }
            
        }
        catch (\Throwable $th) {
            return [
                'status'  => 'error',
                'titulo'  => 'Error',
                'mensaje' => 'Ocurrió un error al calcular el valor total. Error: ' . $th->getMessage()
            ];
        }
    }




    // ============ Artículos de Item de Cotización ============

    public function ObtenerComposicionesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $composiciones = CotizacionItemComposicion::where('id_cotizacion_item', $datos->idItem)->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Artículos obtenidos exitosamente.',
                'composiciones' => $composiciones
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los artículos del item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function CrearArticuloItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($this->IdCotizacionDesdeItem($datos->idItem ?? null))) {
                return $noEditable;
            }

            $articulo = new CotizacionItemComposicion();
            $articulo->id_cotizacion_item = $datos->idItem;
            $articulo->area_total = 0.00;
            $articulo->valor_total = 0.00;
            $articulo->estado = 1;
            $articulo->id_usuario_crea = auth()->user()->id;
            $articulo->created_at = date('Y-m-d H:i:s');
            $articulo->id_usuario_modifica = auth()->user()->id;
            $articulo->updated_at = date('Y-m-d H:i:s');
            $articulo->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Artículo creado exitosamente.',
                'articulo' => $articulo
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo crear el artículo del item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerLinesComposicionItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_composicion = $datos->idComposicion;

            // $lines_composicion = CotizacionItemComposicionLine::where('id_composicion', $datos->idComposicion)->get();
            $lines_composicion = DB::table('cotizaciones_items_composiciones_lines as l')
                    // joins condicionales (LEFT) para cada tipo
                    ->leftJoin('sistemas as s', function($j) {
                        $j->on('s.id', '=', 'l.id_articulo')
                        ->where('l.tipo', 1);
                    })
                    ->leftJoin('sistemas_tipologias as st', function($j) {
                        $j->on('st.id', '=', 'l.tipologia')
                        ->where('l.tipo', 1);
                    })
                    ->leftJoin('accesorios as a', function($j) {
                        $j->on('a.id', '=', 'l.id_articulo')
                        ->where('l.tipo', 2);
                    })
                    ->leftJoin('perfiles as p', function($j) {
                        $j->on('p.id', '=', 'l.id_articulo')
                        ->where('l.tipo', 3);
                    })
                    ->leftJoin('vidrios_paneles as v', function($j) {
                        $j->on('v.id', '=', 'l.id_articulo')
                        ->where('l.tipo', 4);
                    })
                    ->leftJoin('servicios as serv', function($j) {
                        $j->on('serv.id', '=', 'l.id_articulo')
                        ->where('l.tipo', 5);
                    })
                    ->leftJoin('unidades as u', 'u.id', '=', 'l.id_unidad_medida')
                    ->where('l.id_composicion', $id_composicion) // Filtrar por composición específica
                    ->select([
                        'l.*', // Todos los campos de la tabla principal
                        // Nombre del artículo según tipo
                        DB::raw("
                            CASE l.tipo
                                WHEN 1 THEN s.descripcion
                                WHEN 2 THEN a.descripcion
                                WHEN 3 THEN p.descripcion
                                WHEN 4 THEN v.descripcion
                                WHEN 5 THEN serv.descripcion
                                ELSE NULL
                            END AS nombre_articulo
                        "),
                        // Tipología solo aplica para tipo=1
                        DB::raw("
                            CASE 
                                WHEN l.tipo = 1 THEN st.descripcion
                                ELSE NULL
                            END AS nombre_tipologia
                        "),
                        'u.codigo as nombre_unidad_medida'
                    ])
                    ->orderBy('l.id')
                    ->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Lines del artículo obtenidos exitosamente.',
                'lines_composicion' => $lines_composicion
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los lines del artículo de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function CrearComposicionLineCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($this->IdCotizacionDesdeComposicion($datos->idComposicion ?? null))) {
                return $noEditable;
            }

            $line_composicion = new CotizacionItemComposicionLine();
            $line_composicion->id_composicion = $datos->idComposicion;
            $line_composicion->id_usuario_crea = auth()->user()->id;
            $line_composicion->created_at = date('Y-m-d H:i:s');
            $line_composicion->id_usuario_modifica = auth()->user()->id;
            $line_composicion->updated_at = date('Y-m-d H:i:s');
            $line_composicion->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Line del artículo creado exitosamente.',
                'line_composicion' => $line_composicion
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo crear el line del artículo de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ListarArticulosPorTipo(Request $request) {
        try {
            $datos = json_decode($request->data);
            $tipo_articulo = $datos -> tipoArticulo;
            $id_composicion = $datos->idComposicion;

            if ($tipo_articulo == 'ventaneria') {

                // Para ventanería siempre usas la unidad 9
                $articulos = DB::table('sistemas')
                    ->join('sistemas_categorias', 'sistemas.id_sistema_categoria', '=', 'sistemas_categorias.id')
                    // Unimos con unidades filtrando por el id constante
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('9'));
                    })
                    ->select([
                        'sistemas.id as id_articulo',
                        'sistemas.descripcion',
                        'sistemas_categorias.descripcion as categoria',
                        DB::raw('9 as id_unidad_medida'),
                        'u.codigo as unidad_medida',
                    ])
                    ->get();
            
            } elseif ($tipo_articulo == 'accesorio') {
            
                // Aquí ya unes con unidades por el FK real
                $articulos = DB::table('accesorios as a')
                    ->join('accesorios_categorias as c', 'a.id_categoria', '=', 'c.id')
                    ->join('unidades as u',              'a.id_unidad',     '=', 'u.id')
                    ->select([
                        'c.descripcion AS categoria',
                        DB::raw("CONCAT(a.referencia, ' ', a.descripcion) AS descripcion"),
                        'a.id           AS id_articulo',
                        'a.id_unidad    AS id_unidad_medida',
                        'u.codigo       AS unidad_medida',
                    ])
                    ->get();
            
            } elseif ($tipo_articulo == 'perfil') {
            
                // Para perfil usas la unidad 17
                $articulos = DB::table('perfiles')
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('17'));
                    })
                    ->where('perfiles.is_cotizador', 1)
                    ->select([
                        'perfiles.id as id_articulo',  
                        DB::raw('17 as id_unidad_medida'),
                        'u.codigo as unidad_medida',
                        DB::raw("'PERFIL' as categoria"),
                        // califica referencia y descripción:
                        DB::raw("CONCAT(perfiles.referencia, ' ', perfiles.descripcion) AS descripcion"),
                    ])
                    ->get();

            
            } elseif ($tipo_articulo == 'vidrio') {

                // Buscar el articulo de ventaneria asociado a la composición
                $articulo_ventaneria = CotizacionItemComposicionLine::where('id_composicion', $id_composicion)
                    ->where('tipo', 1) // Tipo 4 es ventaneria
                    ->first();
                
                $id_articulo_ventaneria = $articulo_ventaneria ? $articulo_ventaneria->id_articulo : 0;

                $sistema = Sistema::find($id_articulo_ventaneria);
                $grosor_maximo_sistema = $sistema ? $sistema->grosor_maximo : 999; // buscar el grosor maximo permitido por el sistema de ventaneria, en caso de que no haya maximo permitido buscar 999 (todos)
            
                // Para vidrio usas la unidad 9
                $articulos = DB::table('vidrios_paneles')
                    ->where('vidrios_paneles.is_cotizador', 1)
                    ->where('vidrios_paneles.grosor', '<=', $grosor_maximo_sistema)
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('9'));
                    })
                    ->select([
                        'vidrios_paneles.id        AS id_articulo',      // tabla calificada
                        'vidrios_paneles.descripcion',                   // calificado por seguridad aunque no ambigua
                        DB::raw('9 AS id_unidad_medida'),
                        'u.codigo                  AS unidad_medida',
                        DB::raw("'VIDRIO' AS categoria"),
                    ])
                    ->get();

            
            } else {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Tipo de artículo no válido.'
                ]);
            }
            
            
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Artículos obtenidos exitosamente.',
                'articulos' => $articulos
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los artículos. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ListarTodosArticulos() {
        try {

            $articulos_ventaneria = DB::table('sistemas')
                ->join('sistemas_categorias', 'sistemas.id_sistema_categoria', '=', 'sistemas_categorias.id')
                // Unimos con unidades filtrando por el id constante
                ->join('unidades as u', function($join) {
                    $join->on('u.id', '=', DB::raw('9'));
                })
                ->select([
                    'sistemas.id as id_articulo',
                    'sistemas.descripcion',
                    'sistemas_categorias.descripcion as categoria',
                    DB::raw('9 as id_unidad_medida'),
                    'u.codigo as unidad_medida',
                    DB::raw('1 as tipo_articulo'),
                ])
                ->get();

            $articulos_accesorios = DB::table('accesorios as a')
                ->join('accesorios_categorias as c', 'a.id_categoria', '=', 'c.id')
                ->join('unidades as u',              'a.id_unidad',     '=', 'u.id')
                ->select([
                    'c.descripcion AS categoria',
                    DB::raw("CONCAT(a.referencia, ' ', a.descripcion) AS descripcion"),
                    'a.id           AS id_articulo',
                    'a.id_unidad    AS id_unidad_medida',
                    'u.codigo       AS unidad_medida',
                    DB::raw('2 as tipo_articulo'),
                ])
                ->get();

            $articulos_perfiles = DB::table('perfiles')
                ->join('unidades as u', function($join) {
                    $join->on('u.id', '=', DB::raw('17'));
                })
                ->where('perfiles.is_cotizador', 1)
                ->select([
                    'perfiles.id as id_articulo',  
                    DB::raw('17 as id_unidad_medida'),
                    'u.codigo as unidad_medida',
                    DB::raw("'PERFIL' as categoria"),
                    // califica referencia y descripción:
                    DB::raw("CONCAT(perfiles.referencia, ' ', perfiles.descripcion) AS descripcion"),
                    DB::raw('3 as tipo_articulo'),
                ])
                ->get();
            
            // Para vidrio usas la unidad 9
            $articulos_vidrios = DB::table('vidrios_paneles')
                ->where('vidrios_paneles.is_cotizador', 1)
                ->where('vidrios_paneles.grosor', '<=', 999)
                ->join('unidades as u', function($join) {
                    $join->on('u.id', '=', DB::raw('9'));
                })
                ->select([
                    'vidrios_paneles.id        AS id_articulo',      // tabla calificada
                    'vidrios_paneles.descripcion',                   // calificado por seguridad aunque no ambigua
                    DB::raw('9 AS id_unidad_medida'),
                    'u.codigo                  AS unidad_medida',
                    DB::raw("'VIDRIO' AS categoria"),
                    DB::raw('4 as tipo_articulo'),
                ])
                ->get();

            $articulos_servicios = DB::table('servicios as s')
                ->join('unidades as u', 's.id_unidad_medida', '=', 'u.id')
                ->select([
                    's.id as id_articulo',
                    's.id_unidad_medida',
                    'u.codigo as unidad_medida',
                    DB::raw("'SERVICIO' AS categoria"),
                    's.descripcion',
                    DB::raw('5 as tipo_articulo'),
                ])
                ->get();
            
            $todos_articulos = array_merge(
                $articulos_ventaneria->toArray(), 
                $articulos_accesorios->toArray(), 
                $articulos_perfiles->toArray(), 
                $articulos_vidrios->toArray(),
                $articulos_servicios->toArray()
            );

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Artículos obtenidos exitosamente.',
                'articulos' => $todos_articulos
            ]);
            
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los artículos. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function GuardarComposicionLine(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($this->IdCotizacionDesdeComposicionLine($datos->idComposicionLine ?? null))) {
                return $noEditable;
            }

            $composicion_line = CotizacionItemComposicionLine::find($datos->idComposicionLine);
            
            if (!$composicion_line) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Line de composición no encontrada.'
                ]);
            }

            if ($datos->tipoArticulo == 'ventaneria') {
                $tipo_articulo = 1;
            }elseif ($datos->tipoArticulo == 'accesorio') {
                $tipo_articulo = 2;
            }elseif ($datos->tipoArticulo == 'perfil') {
                $tipo_articulo = 3;
            }elseif ($datos->tipoArticulo == 'vidrio') {
                $tipo_articulo = 4;
                $this->ConcatenarVidriosItemCotizacion($datos->idCotizacionItem);
            }elseif ($datos->tipoArticulo == 'servicio') { 
                $tipo_articulo = 5;
            }

            $composicion_line->tipo = $tipo_articulo;
            $composicion_line->id_articulo = $datos->idArticulo;
            $composicion_line->tipologia = $datos->idTipologia;
            $composicion_line->cantidad = $datos->cantidad;
            $composicion_line->largo = $datos->largo;
            $composicion_line->alto = $datos->alto;
            $composicion_line->id_unidad_medida = $datos->idUnidadMedida;
            $composicion_line->total = $datos->total;
            $composicion_line->suma_m2 = $datos->aplicaSumaM2 ? 1 : 0; // Convertir booleano a entero
            $composicion_line->id_precio = $datos->idPrecio;
            $composicion_line->valor_unit = $datos->valorUnitario;
            $composicion_line->valor_total = $datos->valorTotal;
            $composicion_line->notas = $datos->notas;
            $composicion_line->estado = 1;
            $composicion_line->id_usuario_modifica = auth()->user()->id;
            $composicion_line->updated_at = date('Y-m-d H:i:s');
            $composicion_line->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Line de composición guardada exitosamente.',
                'composicion_line' => $composicion_line
            ]);



        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function CalcularTotalesComposicionPost(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_composicion = $datos->idComposicion;

            $resultado = $this->CalcularTotalesComposicion($id_composicion);

            return response()->json($resultado);
        } catch (\Throwable $th) {
            return [
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron calcular los totales de la composición. Error: ' . $th->getMessage()
            ];
        }
    }

    public function CalcularTotalesComposicion($id_composicion) {
        try {
            
            $total_m2 = CotizacionItemComposicionLine::where('id_composicion', $id_composicion)
                ->where('suma_m2', 1) // Solo ventanería
                ->where('id_unidad_medida', 9)
                ->sum('total');
            
            $valor_total = CotizacionItemComposicionLine::where('id_composicion', $id_composicion)
                ->sum('valor_total');
            
            
            $cotizacion_item_composicion = CotizacionItemComposicion::find($id_composicion);
            
            if (!$cotizacion_item_composicion) {
                return [
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Composición no encontrada.'
                ];
            }
            $total_m2 = round($total_m2, 3);
            $cotizacion_item_composicion->area_total = $total_m2;
            $cotizacion_item_composicion->valor_total = $valor_total;
            $cotizacion_item_composicion->id_usuario_modifica = auth()->user()->id;
            $cotizacion_item_composicion->updated_at = date('Y-m-d H:i:s');
            $cotizacion_item_composicion->save();
            
            return [
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Totales calculados exitosamente.',
                'total_m2' => $total_m2 ? $total_m2 : 0.00,
                'valor_total' => $valor_total ? $valor_total : 0.00
            ];

        } catch (\Throwable $th) {
            return [
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron calcular los totales de la composición. Error: ' . $th->getMessage()
            ];
        }
    }

    public function CalcularTotalesItemCotizacionPost(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $id_cotizacion_item = $datos->idItem;
    
            $parametros = [
                'idCotizacion' => $id_cotizacion,
                'idItem' => $id_cotizacion_item,
            ];

            $resultado = $this->CalcularTotalesItemCotizacion($parametros);

            return response()->json($resultado);
        } catch (\Throwable $th) {
            return [
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron calcular los totales del item de cotización. Error: ' . $th->getMessage()
            ];
        }
    }
    
    public function CalcularTotalesItemCotizacion($parametros) {
        try {
            $id_cotizacion = $parametros['idCotizacion'];
            $id_cotizacion_item = $parametros['idItem'];
            // Regla Ventanar: cuando el total de la cotización supera el umbral, la M.O ensamble no se cobra.
            $forzar_ensamble_cero = $parametros['forzarEnsambleCero'] ?? false;

            // Sumar los totales de las composiciones del item
            $total_m2_unit = CotizacionItemComposicion::where('id_cotizacion_item', $id_cotizacion_item)
            ->sum('area_total');
            
            // Sumar los totales de las composiciones del item
            $valor_total_unit = CotizacionItemComposicion::where('id_cotizacion_item', $id_cotizacion_item)
                ->sum('valor_total');
            
            $valor_total_unit_ventaneria = DB::table('cotizaciones_items_composiciones_lines AS l')
                ->join('cotizaciones_items_composiciones AS c', 'l.id_composicion', '=', 'c.id')
                ->where('c.id_cotizacion_item', $id_cotizacion_item)
                ->where('l.tipo', 1)
                ->sum('l.valor_total');
    
            $valor_total_unit_accesorios = DB::table('cotizaciones_items_composiciones_lines AS l')
                ->join('cotizaciones_items_composiciones AS c', 'l.id_composicion', '=', 'c.id')
                ->where('c.id_cotizacion_item', $id_cotizacion_item)
                ->where('l.tipo', 2)
                ->sum('l.valor_total');
            
            $valor_total_unit_perfiles = DB::table('cotizaciones_items_composiciones_lines AS l')
                ->join('cotizaciones_items_composiciones AS c', 'l.id_composicion', '=', 'c.id')
                ->where('c.id_cotizacion_item', $id_cotizacion_item)
                ->where('l.tipo', 3)
                ->sum('l.valor_total');
    
            $valor_total_unit_vidrios = DB::table('cotizaciones_items_composiciones_lines AS l')
                ->join('cotizaciones_items_composiciones AS c', 'l.id_composicion', '=', 'c.id')
                ->where('c.id_cotizacion_item', $id_cotizacion_item)
                ->where('l.tipo', 4)
                ->sum('l.valor_total');
            
            
            $total_m2_unit = round($total_m2_unit, 3);
            $cotizacion_item = CotizacionItem::find($id_cotizacion_item);
            if (!$cotizacion_item) {
                return [
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'No se encontraron composiciones para el ítem de cotización.',
                    'total_m2_unit' => 0.00,
                    'valor_total_unit' => 0.00,
                    'area_total' => 0.00,
                    'valor_total' => 0.00
                ];
            }
            $cotizacion_item->area_composiciones_unit = $total_m2_unit;
            $cotizacion_item->valor_unit = $valor_total_unit;
    
            $cantidad = $cotizacion_item->cantidad;
            $area_total = $total_m2_unit;
            $valor_total = $valor_total_unit * $cantidad;
            $valor_total_ventaneria = $valor_total_unit_ventaneria * $cantidad;
            $valor_total_accesorios = $valor_total_unit_accesorios * $cantidad;
            $valor_total_perfiles = $valor_total_unit_perfiles * $cantidad;
            $valor_total_vidrios = $valor_total_unit_vidrios * $cantidad;
    
            $cotizacion_item->area_composiciones_total = $area_total;
            $cotizacion_item->valor_total = $valor_total;
            // $cotizacion_item->valor_m2 = $valor_total / $area_total;
            $cotizacion_item->valor_m2 = $area_total > 0
                    ? $valor_total / $area_total
                    : 0;
            $cotizacion_item->id_usuario_modifica = auth()->user()->id;
            $cotizacion_item->updated_at = date('Y-m-d H:i:s');
            $cotizacion_item->save();
    
    
    
            // totales item
            $cotizacion = Cotizacion::find($id_cotizacion);
            $id_version = $cotizacion->id_version_actual;
            $version = CotizacionVersion::find($id_version);
    
            $parametros_cotizacion = CotizacionParametro::find($version->id_parametros);
            $id_configuracion_cotizacion = $parametros_cotizacion->id_configuracion_cotizacion;
    
            $configuracion_cotizacion = ConfiguracionCotizacion::find($id_configuracion_cotizacion);
            $id_tipo_iva = $configuracion_cotizacion->id_tipo_iva;
    
            $tipo_iva = TipoIva::find($id_tipo_iva);
            $porcentaje_iva = $tipo_iva->porcentaje ?? 0;
    
            $aplica_sobre = $tipo_iva->aplica_sobre;
    
            if ($aplica_sobre == 'utilidad') {
                $valor_total_unit = $valor_total_unit * (1 + ($porcentaje_iva / 100));
                $valor_total = $valor_total * (1 + ($porcentaje_iva / 100));
    
                $valor_unit_ventaneria = $valor_total_unit_ventaneria * (1 + ($porcentaje_iva / 100));
                $valor_total_ventaneria = $valor_total_ventaneria * (1 + ($porcentaje_iva / 100));
    
                $valor_unit_accesorios = $valor_total_unit_accesorios * (1 + ($porcentaje_iva / 100));
                $valor_total_accesorios = $valor_total_accesorios * (1 + ($porcentaje_iva / 100));
    
                $valor_unit_perfiles = $valor_total_unit_perfiles * (1 + ($porcentaje_iva / 100));
                $valor_total_perfiles = $valor_total_perfiles * (1 + ($porcentaje_iva / 100));
    
                $valor_unit_vidrios = $valor_total_unit_vidrios * (1 + ($porcentaje_iva / 100));
                $valor_total_vidrios = $valor_total_vidrios * (1 + ($porcentaje_iva / 100));
            } else {
                $valor_unit_ventaneria = $valor_total_unit_ventaneria;
                $valor_total_ventaneria = $valor_total_ventaneria;
    
                $valor_unit_accesorios = $valor_total_unit_accesorios;
                $valor_total_accesorios = $valor_total_accesorios;
    
                $valor_unit_perfiles = $valor_total_unit_perfiles;
                $valor_total_perfiles = $valor_total_perfiles;
    
                $valor_unit_vidrios = $valor_total_unit_vidrios;
                $valor_total_vidrios = $valor_total_vidrios;
            }
    
    
    
    
            $totales_item = CotizacionItemTotal::where('id_cotizacion_item', $id_cotizacion_item)->first();
    
            if (!$totales_item) {
                $totales_item = new CotizacionItemTotal();
                $totales_item->id_cotizacion = $id_cotizacion;
                $totales_item->id_cotizacion_item = $id_cotizacion_item;
                $totales_item->estado = 1;
                $totales_item->id_usuario_crea = auth()->user()->id;
                $totales_item->created_at = date('Y-m-d H:i:s');
            }
            
            $totales_item->vlr_unit_ventaneria = $valor_unit_ventaneria;
            $totales_item->vlr_total_ventaneria = $valor_total_ventaneria;
            
            $totales_item->vlr_unit_perfiles = $valor_unit_perfiles;
            $totales_item->vlr_total_perfiles = $valor_total_perfiles;
    
            $totales_item->vlr_unit_accesorios = $valor_unit_accesorios;
            $totales_item->vlr_total_accesorios = $valor_total_accesorios;
    
            $totales_item->vlr_unit_vidrios = $valor_unit_vidrios;
            $totales_item->vlr_total_vidrios = $valor_total_vidrios;
    
            $totales_item->vlr_unitario_materiales = $valor_total_unit;
            $totales_item->vlr_total_materiales = $valor_total;
    
    
    
            $composiciones_lines_ventaneria = DB::table('cotizaciones_items_composiciones_lines AS l')
                ->join('cotizaciones_items_composiciones AS c', 'l.id_composicion', '=', 'c.id')
                ->where('c.id_cotizacion_item', $id_cotizacion_item)
                ->where('l.tipo', 1)
                ->get();
            
            
            if (count($composiciones_lines_ventaneria) > 0) {
    
                $vlr_unit_mano_obra_ensamble = 0.00;
                $vlr_unit_mano_obra_instalacion = 0.00;
                    
                foreach ($composiciones_lines_ventaneria as $line) {
                    
                    $area_unit_item = $cotizacion_item->area_unit; //Area del item principal
                    
                    $suma_m2 = $line->suma_m2 == 1 ? true : false; // Solo estructuras de ventaneria que suman área al item de la cotización se les aplica valor de mano obra instalacion/ensamble
                    $estructura_aplica_area = $suma_m2;
    
                    // si el area total del item es superior a 1.00 calcula mano de obra proporcional al área real.
                    if ($area_unit_item > 0 && $area_unit_item >= 1.00 && $estructura_aplica_area == true) {
    
                        $id_articulo = $line->id_articulo;
                        $area = $line->total;
        
                        //Obtener valores de mano obra instalacion y ensamble
                        $sistema = Sistema::find($id_articulo);
                        $id_item_precio_ensamble = $sistema->id_item_precio_ensamble ?? 0;
                        $id_item_precio_instalacion = $sistema->id_item_precio_instalacion ?? 0;
        
                        $precio_ensamble = PrecioInstalacionLine::find($id_item_precio_ensamble)->valor ?? 0;
                        $precio_instalacion = PrecioInstalacionLine::find($id_item_precio_instalacion)->valor ?? 0;
    
                        $total_ensamble = $precio_ensamble * $area;
                        $total_instalacion = $precio_instalacion * $area;
    
                        $vlr_unit_mano_obra_ensamble += $total_ensamble;
                        $vlr_unit_mano_obra_instalacion += $total_instalacion;
    
    
                    // si el area total del item es inferior a 1.00 calcula mano de obra toma el registro con mayor área y cobra como si fuera 1 m2
                    } elseif ($area_unit_item > 0 && $area_unit_item < 1.00 && $estructura_aplica_area == true) {
    
                        $registro_con_area_mayor = $composiciones_lines_ventaneria->sortByDesc('total')->first();
                        $id_articulo = $registro_con_area_mayor->id_articulo;
                        $sistema = Sistema::find($id_articulo);
                        $id_item_precio_ensamble = $sistema->id_item_precio_ensamble ?? 0;
                        $id_item_precio_instalacion = $sistema->id_item_precio_instalacion ?? 0;
    
                        $precio_ensamble = PrecioInstalacionLine::find($id_item_precio_ensamble)->valor ?? 0;
                        $precio_instalacion = PrecioInstalacionLine::find($id_item_precio_instalacion)->valor ?? 0;
    
                        $total_ensamble = $precio_ensamble * 1;
                        $total_instalacion = $precio_instalacion * 1;
                        
                        $vlr_unit_mano_obra_ensamble += $total_ensamble;
                        $vlr_unit_mano_obra_instalacion += $total_instalacion;
    
                        break; // Salir del bucle ya que solo se necesita un registro para el cálculo de mano de obra (el registro con area mayor)
                    }
                    
                }
    
            } else {
                $vlr_unit_mano_obra_ensamble = 0.00;
                $vlr_unit_mano_obra_instalacion = 0.00;
            }
    
            $vlr_unit_mano_obra_ensamble = $vlr_unit_mano_obra_ensamble ?? 0.00;

            // Regla Ventanar: cotizaciones por encima del umbral no cobran M.O ensamble.
            if ($forzar_ensamble_cero) {
                $vlr_unit_mano_obra_ensamble = 0.00;
            }

            $vlr_total_mano_obra_ensamble = $vlr_unit_mano_obra_ensamble * $cantidad;
            $vlr_unit_mano_obra_instalacion = $vlr_unit_mano_obra_instalacion ?? 0.00;
            $vlr_total_mano_obra_instalacion = $vlr_unit_mano_obra_instalacion * $cantidad; 
    
            $totales_item->vlr_unit_mano_obra_ensamble = $vlr_unit_mano_obra_ensamble;
            $totales_item->vlr_total_mano_obra_ensamble = $vlr_total_mano_obra_ensamble;
            $totales_item->vlr_unit_mano_obra_instalacion = $vlr_unit_mano_obra_instalacion;
            $totales_item->vlr_total_mano_obra_instalacion = $vlr_total_mano_obra_instalacion;
            
    
            $costo_neto_unit = $valor_total_unit + $vlr_unit_mano_obra_ensamble + $vlr_unit_mano_obra_instalacion;
            $costo_neto_total = $valor_total + $vlr_total_mano_obra_ensamble + $vlr_total_mano_obra_instalacion;
    
            $totales_item->vlr_unit_costo_neto = $costo_neto_unit; // materiales + mano de obra ensamble + mano de obra instalación
            $totales_item->vlr_total_costo_neto = $costo_neto_total; // materiales + mano de obra ensamble + mano de obra instalación
            // dd($totales_item);
            $porcentaje_gastos_generales = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 1) // tipo rubro 1 = gastos generales
                ->sum('line.porcentaje');
            
            $vlr_unit_gastos_generales = $valor_total_unit * ($porcentaje_gastos_generales / 100);
            $vlr_total_gastos_generales = $valor_total * ($porcentaje_gastos_generales / 100);
    
            $totales_item->vlr_unit_gastos_generales = $vlr_unit_gastos_generales;
            $totales_item->vlr_total_gastos_generales = $vlr_total_gastos_generales;
    
            $vlr_unit_costo_industrial = $totales_item->vlr_unit_costo_neto + $vlr_unit_gastos_generales;
            $vlr_total_costo_industrial = $totales_item->vlr_total_costo_neto + $vlr_total_gastos_generales;
    
            $totales_item->vlr_unit_costo_industrial = $vlr_unit_costo_industrial;
            $totales_item->vlr_total_costo_industrial = $vlr_total_costo_industrial;
    
            $porcentaje_comision = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 2) // tipo rubro 2 = comision
                ->sum('line.porcentaje');
            
            $vlr_unit_comision = $vlr_unit_costo_industrial * ($porcentaje_comision / 100);
            $vlr_total_comision = $vlr_total_costo_industrial * ($porcentaje_comision / 100);
    
            $totales_item->vlr_unit_comision = $vlr_unit_comision;
            $totales_item->vlr_total_comision = $vlr_total_comision;
    
            $sub_total_1_unit = $totales_item->vlr_unit_costo_industrial + $totales_item->vlr_unit_comision;
            $sub_total_1_total = $totales_item->vlr_total_costo_industrial + $totales_item->vlr_total_comision;
    
            $totales_item->sub_total_1_unit = $sub_total_1_unit;
            $totales_item->sub_total_1_total = $sub_total_1_total;
    
            $porcentaje_aiu = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 3) // tipo rubro 3 = AIU
                ->sum('line.porcentaje');
    
            $vlr_unit_aiu = $sub_total_1_unit * ($porcentaje_aiu / 100);
            $vlr_total_aiu = $sub_total_1_total * ($porcentaje_aiu / 100);
    
            $porcentaje_viaticos_fijos = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('line.is_variable', '!=', 1) // Solo si no es variable
                ->where('rubro.tipo', 4) // tipo rubro 4 = viaticos
                ->sum('line.porcentaje');
            
            $has_residente_tiempo_completo = $parametros_cotizacion->has_residente_tiempo_completo ?? 0;
            $has_contenedor = $parametros_cotizacion->has_contenedor ?? 0;
            $has_viaticos_personal = $parametros_cotizacion->has_viaticos_personal ?? 0;
    
            if ($has_residente_tiempo_completo == 1) {
    
                $porcentaje_residente_tiempo_completo = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 8) // Rubro 8 = Residente tiempo completo
                    ->value('porcentaje');
    
                $porcentaje_viaticos_fijos += $porcentaje_residente_tiempo_completo;
    
            }
            
            if ($has_contenedor == 1) {
    
                $porcentaje_contenedor = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 9) // Rubro 9 = Contenedor
                    ->value('porcentaje');
    
                $porcentaje_viaticos_fijos += $porcentaje_contenedor;
    
            }
            
            if ($has_viaticos_personal == 1) {
    
                $porcentaje_viaticos_personal = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 10) // Rubro 10 = Viáticos personal
                    ->value('porcentaje');
    
                $porcentaje_viaticos_fijos += $porcentaje_viaticos_personal;
    
            }
    
            $vlr_unit_viaticos = $sub_total_1_unit * ($porcentaje_viaticos_fijos / 100);
            $vlr_total_viaticos = $sub_total_1_total * ($porcentaje_viaticos_fijos / 100);
    
            $porcentaje_incremento = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 5) // tipo rubro 5 = incrementos
                ->sum('line.porcentaje');
            
            $vlr_unit_incremento = $sub_total_1_unit * ($porcentaje_incremento / 100);
            $vlr_total_incremento = $sub_total_1_total * ($porcentaje_incremento / 100);
    
            $totales_item->vlr_unit_aiu = $vlr_unit_aiu;
            $totales_item->vlr_total_aiu = $vlr_total_aiu;
            $totales_item->vlr_unit_viatico = $vlr_unit_viaticos;
            $totales_item->vlr_total_viatico = $vlr_total_viaticos;
            $totales_item->vlr_unit_incremento = $vlr_unit_incremento;
            $totales_item->vlr_total_incremento = $vlr_total_incremento;
    
            $sub_total_2_unit = $sub_total_1_unit + $vlr_unit_aiu + $vlr_unit_viaticos + $vlr_unit_incremento;
            $sub_total_2_total = $sub_total_1_total + $vlr_total_aiu + $vlr_total_viaticos + $vlr_total_incremento;
    
            $totales_item->sub_total_2_unit = $sub_total_2_unit;
            $totales_item->sub_total_2_total = $sub_total_2_total;
    
            if ($aplica_sobre == 'utilidad') {
                $pocentaje_iva = 0.95; // CONSTANTE DEFINIDA POR VENTANAR
            }else {
                $pocentaje_iva = $porcentaje_iva;
            };
    
            $vlr_unit_iva = $sub_total_2_unit * ($pocentaje_iva / 100);
            $vlr_total_iva = $sub_total_2_total * ($pocentaje_iva / 100);
    
            $totales_item->vlr_unit_iva = $vlr_unit_iva;
            $totales_item->vlr_total_iva = $vlr_total_iva;
    
            $total_unit = $sub_total_2_unit + $vlr_unit_iva;
            $total = $sub_total_2_total + $vlr_total_iva;
    
            $totales_item->vlr_unit = $total_unit;
            $totales_item->vlr_total = $total;
    
            $totales_item->id_usuario_modifica = auth()->user()->id;
            $totales_item->updated_at = date('Y-m-d H:i:s');
            $totales_item->save();
    
    
            $costo_total = CotizacionItemTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->sum('vlr_total');
            
            
    
    
            $this->CalcularItemsEquivalencia($id_cotizacion, $costo_total);
    
            $item = CotizacionItem::find($id_cotizacion_item);
    
            $valor_total_item = $item->valor_total;
            $valor_m2_item = $item->valor_m2;
            $valor_unit_item = $item->valor_unit;
    
            return [
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Totales del item de cotización calculados exitosamente.',
                'total_m2_unit' => $total_m2_unit ? $total_m2_unit : 0.00,
                'valor_total_unit' => $valor_unit_item ? $valor_unit_item : 0.00,
                'area_total' => $area_total ? $area_total : 0.00,
                'valor_total' => $valor_total_item ? $valor_total_item : 0.00
            ];
            
        } catch (\Throwable $th) {
    
            dd($th);
            return [
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron calcular los totales del item de cotización. Error: ' . $th->getMessage()
            ];
        }
    }

    public function DuplicarItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($datos->idCotizacion ?? $this->IdCotizacionDesdeItem($datos->idItem ?? null))) {
                return $noEditable;
            }
            
            $id_cotizadion = $datos->idCotizacion;
            $id_item = $datos->idItem;

            $item = CotizacionItem::find($id_item);

            $nuevo_item = $item->replicate();
            $nuevo_item-> created_at = date('Y-m-d H:i:s');
            $nuevo_item->updated_at = date('Y-m-d H:i:s');
            $nuevo_item->id_usuario_crea = auth()->user()->id;
            $nuevo_item->id_usuario_modifica = auth()->user()->id;
            $nuevo_item->save();

            $composiciones = CotizacionItemComposicion::where('id_cotizacion_item', $id_item)->get();

            foreach ($composiciones as $composicion) {
                $nueva_composicion = $composicion->replicate();
                $nueva_composicion->id_cotizacion_item = $nuevo_item->id;
                $nueva_composicion->created_at = date('Y-m-d H:i:s');
                $nueva_composicion->updated_at = date('Y-m-d H:i:s');
                $nueva_composicion->id_usuario_crea = auth()->user()->id;
                $nueva_composicion->id_usuario_modifica = auth()->user()->id;
                $nueva_composicion->save();

                // Duplicar las líneas de composición
                $lines = CotizacionItemComposicionLine::where('id_composicion', $composicion->id)->get();
                foreach ($lines as $line) {
                    $nueva_line = $line->replicate();
                    $nueva_line->id_composicion = $nueva_composicion->id;
                    $nueva_line->created_at = date('Y-m-d H:i:s');
                    $nueva_line->updated_at = date('Y-m-d H:i:s');
                    $nueva_line->id_usuario_crea = auth()->user()->id;
                    $nueva_line->id_usuario_modifica = auth()->user()->id;
                    $nueva_line->save();
                }
            }

            $ultima_version = Cotizacion::find($id_cotizadion)->id_version_actual;
            $version_cotizacion = CotizacionVersion::find($ultima_version);
            $ids_items = json_decode($version_cotizacion->ids_items, true);
            array_push($ids_items, $nuevo_item->id);
            $version_cotizacion->ids_items = json_encode($ids_items);
            $version_cotizacion->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Item de cotización duplicado exitosamente.',
                'nuevo_item' => $nuevo_item
            ]);
            
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo duplicar el item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ListarItemsCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $id_cotizacion = $datos->idCotizacion;

            // $items = CotizacionItem::where('id_cotizacion', $id_cotizacion)
            //     ->orderBy('created_at', 'desc')
            //     ->get();

            $items = CotizacionItem::select(
                'cotizaciones_items.*',
                'cotizaciones_items_totales.costo_directo'
            )
                ->leftJoin(
                    'cotizaciones_items_totales',
                    'cotizaciones_items.id',
                    '=',
                    'cotizaciones_items_totales.id_cotizacion_item'
                )
                ->where('cotizaciones_items.id_cotizacion', $id_cotizacion)
                ->where('cotizaciones_items.estado', 1)
                ->orderBy('cotizaciones_items.id', 'asc')
                ->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Items de cotización obtenidos exitosamente.',
                'items' => $items
            ]);

        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function EliminarComposicionLine(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($this->IdCotizacionDesdeComposicionLine($datos->idLine ?? null))) {
                return $noEditable;
            }

            $id_composicion_line = $datos->idLine;

            $composicion_line = CotizacionItemComposicionLine::find($id_composicion_line);
            if (!$composicion_line) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Line de composición no encontrada.'
                ]);
            }

            $composicion_line->delete();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Line de composición eliminada exitosamente.'
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo eliminar la línea de composición. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function EliminarComposicion(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($this->IdCotizacionDesdeComposicion($datos->idComposicion ?? null))) {
                return $noEditable;
            }
            
            $id_composicion = $datos->idComposicion;
            $composicion = CotizacionItemComposicion::find($id_composicion);
            
            if (!$composicion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Composición no encontrada.'
                ]);
            }
            
            // Eliminar todas las líneas de la composición
            CotizacionItemComposicionLine::where('id_composicion', $id_composicion)->delete();
            // Eliminar la composición
            $composicion->delete();
            
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Composición eliminada exitosamente.'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo eliminar la composición. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ActualizarItemCotizacion(Request $request)  {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($this->IdCotizacionDesdeItem($datos->idItem ?? null))) {
                return $noEditable;
            }

            $cotizacionItem = CotizacionItem::find($datos->idItem);

            if (!$cotizacionItem) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Item de cotización no encontrado.'
                ]);
            }
            $altoAnterior = $cotizacionItem->alto;
            $largoAnterior = $cotizacionItem->largo;
            $cotizacionItem->referencia = $datos->ref;
            $cotizacionItem->ubicacion = $datos->ubicacion;
            $cotizacionItem->cantidad = $datos->cantidad;
            $cotizacionItem->largo = $datos->largo;
            $cotizacionItem->alto = $datos->alto;

            $area_unit = ($datos->largo * $datos->alto) / 1000000; // area de mm a m2
            $area_total = $area_unit * $datos->cantidad;
            $area_unit = round($area_unit, 3);
            $area_total = round($area_total, 3);

            $cotizacionItem->area_unit = $area_unit;
            $cotizacionItem->area_total = $area_total;
            $cotizacionItem->notas = $datos->notas;
            $cotizacionItem->id_usuario_modifica = auth()->user()->id;
            $cotizacionItem->updated_at = date('Y-m-d H:i:s');
            $cotizacionItem->save();

            $idsComposiciones = CotizacionItemComposicion::where('id_cotizacion_item', $datos->idItem)
            ->pluck('id');

            foreach ($idsComposiciones as $idComposicion) {
                $lines = CotizacionItemComposicionLine::where('id_composicion', $idComposicion)->get();

                foreach ($lines as $line) {
                    $debeActualizar = false;

                    if ($line->alto == $altoAnterior) {
                        $line->alto = $datos->alto;
                        $debeActualizar = true;
                    }

                    if ($line->largo == $largoAnterior) {
                        $line->largo = $datos->largo;
                        $debeActualizar = true;
                    }

                    if ($debeActualizar) {
                        $line->total = round(($line->alto * $line->largo) / 1000000, 3); // m²
                        $line->save();
                    }
                }
            }

            $item = [
                'id_cotizacion' => $cotizacionItem->id_cotizacion,
                'id' => $cotizacionItem->id,
                'referencia' => $cotizacionItem->referencia,
                'serie' => $cotizacionItem->serie,
                'ubicacion' => $cotizacionItem->ubicacion,
                'cantidad' => $cotizacionItem->cantidad,
                'largo' => $cotizacionItem->largo,
                'alto' => $cotizacionItem->alto,
                'area_unit' => $cotizacionItem->area_unit,
                'area_total' => $cotizacionItem->area_total,
                'valor_unit' => $cotizacionItem->valor_unit,
                'valor_total' => $cotizacionItem->valor_total,
                'notas' => $cotizacionItem->notas,
                'estado' => $cotizacionItem->estado,
                'is_editable' => true,
            ];

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Item de cotización actualizado exitosamente.',
                'item_actualizado' => $item
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo actualizar el item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function EliminarItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($this->IdCotizacionDesdeItem($datos->idItem ?? null))) {
                return $noEditable;
            }
            $id_item = $datos->idItem;

            $item = CotizacionItem::find($id_item);

            $id_cotizacion = $item->id_cotizacion;

            if (!$item) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Item de cotización no encontrado.'
                ]);
            }

            // Eliminar todas las composiciones y líneas asociadas al item
            $composiciones = CotizacionItemComposicion::where('id_cotizacion_item', $id_item)->get();
            foreach ($composiciones as $composicion) {
                $composicion_lines = CotizacionItemComposicionLine::where('id_composicion', $composicion->id)->get();
                foreach ($composicion_lines as $line) {
                    $line->estado = 0; // Cambiar estado a 0 (inactivo)
                    $line->id_usuario_modifica = auth()->user()->id;
                    $line->updated_at = date('Y-m-d H:i:s');
                    $line->save();
                }
                $composicion->estado = 0; // Cambiar estado a 0 (inactivo)
                $composicion->id_usuario_modifica = auth()->user()->id;
                $composicion->updated_at = date('Y-m-d H:i:s');
                $composicion->save();
            }

            // Eliminar los totales asociados al item
            $totales_item = CotizacionItemTotal::where('id_cotizacion_item', $id_item)->first();
            $totales_item->estado = 0; // Cambiar estado a 0 (inactivo)
            $totales_item->id_usuario_modifica = auth()->user()->id;
            $totales_item->updated_at = date('Y-m-d H:i:s');
            $totales_item->save();
            // dd($totales_item);
            // if ($totales_item) {
            // }

            // Eliminar el item
            $item->estado = 0; // Cambiar estado a 0 (inactivo) en lugar de eliminar físicamente
            $item->id_usuario_modifica = auth()->user()->id;
            $item->updated_at = date('Y-m-d H:i:s');
            $item->save();

            $id_version_cotizacion_actual = Cotizacion::find($id_cotizacion)->id_version_actual ?? null;

            $version = CotizacionVersion::find($id_version_cotizacion_actual);
            $ids_items = $version ? json_decode($version->ids_items ?? '[]', true) : [];
            $ids_items = array_filter($ids_items, function($id) use ($id_item) {
                return $id != $id_item;
            });
            $version->ids_items = json_encode(array_values($ids_items));
            $version->id_usuario_modifica = auth()->user()->id;
            $version->updated_at = date('Y-m-d H:i:s');
            $version->save();
            

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Item de cotización eliminado exitosamente.'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo eliminar el item de cotización.'
            ]);
        }
    }

    public function CalcularTotalesCotizacionPost(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $resultado = $this->CalcularTotalesCotizacion($id_cotizacion);

            return response()->json($resultado);
        } catch (\Throwable $th) {
            return [
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron calcular los totales de la cotización. Error: ' . $th->getMessage()
            ];
        }
    }
    
    public function CalcularTotalesCotizacion($id_cotizacion) {
        try {
    
            $costo_total = CotizacionItemTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->sum('vlr_total');
    
            $cantidad_items = CotizacionItem::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->count();
                // Respuesta por defecto con valores en 0
    
    
            $totales = CotizacionTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->first();
    
            if (!$totales) {
                $totales = new CotizacionTotal();
                $totales->id_cotizacion = $id_cotizacion;
                $totales->id_usuario_crea = auth()->user()->id;
                $totales->estado = 1;
                $totales->created_at = date('Y-m-d H:i:s');
            };
    
            $totales->total = $costo_total;
            $totales->cant_items = $cantidad_items;
    
            $id_configuracion = CotizacionParametro::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->first()->id_configuracion_cotizacion;
            $id_tipo_iva = ConfiguracionCotizacion::find($id_configuracion)->id_tipo_iva;
    
            $tipo_iva = TipoIva::find($id_tipo_iva);
            $aplica_sobre = $tipo_iva->aplica_sobre;
    
            $totales->id_tipo_iva = $id_tipo_iva;
    
            $porcentaje_administracion = $totales->porcentaje_administracion ?? 0;
            $porcentaje_imprevistos = $totales->porcentaje_imprevistos ?? 0;
            $porcentaje_utilidad = $totales->porcentaje_utilidad ?? 0;
            $porcentaje_iva = $totales->porcentaje_iva ?? 0;
            $porcentaje_descuento = $totales->porcentaje_descuento ?? 0;
    
            if ( $aplica_sobre == 'utilidad' ) {
                $factor = ( 1 + ($porcentaje_administracion / 100) + ($porcentaje_imprevistos / 100) + ( ($porcentaje_utilidad / 100)) * (1 + ($porcentaje_iva / 100)) );
            }elseif ($aplica_sobre == 'total' ) {
                $porcentaje_administracion = 0;
                $porcentaje_imprevistos = 0;
                $porcentaje_utilidad = 0;
                $factor = 1 + ($porcentaje_iva / 100);
            };
    
            $denominador = (1 - ($porcentaje_descuento / 100)) * $factor;
    
            // dd($total, $factor, $denominador);
            $costo_directo = $costo_total / $denominador;
            $totales->base = $costo_directo;
    
            $totales->porcentaje_descuento = $porcentaje_descuento;
            $totales->descuento = $costo_directo * ($porcentaje_descuento / 100);
    
            $sub_total_1 = $costo_directo - $totales->descuento;
            $totales->sub_total_1 = $sub_total_1;
    
            $totales->porcentaje_administracion = $porcentaje_administracion;
            $totales->valor_administracion = $sub_total_1 * ($porcentaje_administracion / 100);
    
            $totales->porcentaje_imprevistos = $porcentaje_imprevistos;
            $totales->valor_imprevistos = $sub_total_1 * ($porcentaje_imprevistos / 100);
    
            $totales->porcentaje_utilidad = $porcentaje_utilidad;
            $totales->valor_utilidad = $sub_total_1 * ($porcentaje_utilidad / 100);
    
            $total_aiu = $totales->valor_administracion + $totales->valor_imprevistos + $totales->valor_utilidad;
            $totales->total_aiu = $total_aiu;
    
            $sub_total_2 = $sub_total_1 + $total_aiu;
            $totales->sub_total_2 = $sub_total_2;
    
            $porcentaje_iva = $totales->porcentaje_iva ?? 0;
    
            if ($aplica_sobre == 'utilidad') {
                $valor_iva = $totales->valor_utilidad * ($porcentaje_iva / 100);
            } elseif ($aplica_sobre == 'total') {
                $valor_iva = $sub_total_2 * ($porcentaje_iva / 100);
            } else {
                $valor_iva = 0;
            };
    
            $totales->valor_iva = $valor_iva;
    
            $total = $sub_total_2 + $valor_iva;
            $totales->total = $total;
    
            $totales->id_usuario_modifica = auth()->user()->id;
            $totales->updated_at = date('Y-m-d H:i:s');
            $totales->save();

            // Regla Ventanar: si el total de la cotización supera los 300 millones, la M.O ensamble
            // no se cobra. Se ponen todos los ítems en ensamble = 0 y se recalcula la cascada.
            $UMBRAL_ENSAMBLE_CERO = 300000000;
            if ($total > $UMBRAL_ENSAMBLE_CERO) {
                $hay_ensamble = CotizacionItemTotal::where('id_cotizacion', $id_cotizacion)
                    ->where('estado', 1)
                    ->where('vlr_total_mano_obra_ensamble', '>', 0)
                    ->exists();

                if ($hay_ensamble) {
                    $items_cotizacion = CotizacionItem::where('id_cotizacion', $id_cotizacion)
                        ->where('estado', 1)
                        ->get();

                    foreach ($items_cotizacion as $item_cotizacion) {
                        $this->CalcularTotalesItemCotizacion([
                            'idCotizacion'       => $id_cotizacion,
                            'idItem'             => $item_cotizacion->id,
                            'forzarEnsambleCero' => true,
                        ]);
                    }

                    // Re-agregar con el ensamble ya en 0. No re-entra: ya no queda ensamble > 0.
                    return $this->CalcularTotalesCotizacion($id_cotizacion);
                }
            }

            // Guardar id_totales en la version actual
            $id_version_cotizacion_actual = Cotizacion::find($id_cotizacion)->id_version_actual;
    
            $version = CotizacionVersion::find($id_version_cotizacion_actual);
            $version->id_totales_cotizacion = $totales->id;
            $version->id_usuario_modifica = auth()->user()->id;
            $version->updated_at = date('Y-m-d H:i:s');
            $version->save();
    
            $this->CalcularItemsEquivalencia($id_cotizacion, $costo_total); 
    
            return [
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Totales de la cotización calculados exitosamente.',
                'base' => $totales->base,
                'descuento' => $totales->descuento,
                'porcentaje_descuento' => $totales->porcentaje_descuento,
                'sub_total_1' => $totales->sub_total_1,
                'valor_administracion' => $totales->valor_administracion,
                'porcentaje_administracion' => $totales->porcentaje_administracion,
                'valor_imprevistos' => $totales->valor_imprevistos,
                'porcentaje_imprevistos' => $totales->porcentaje_imprevistos,
                'valor_utilidad' => $totales->valor_utilidad,
                'porcentaje_utilidad' => $totales->porcentaje_utilidad,
                'total_aiu' => $totales->total_aiu,
                'sub_total_2' => $totales->sub_total_2,
                'valor_iva' => $totales->valor_iva,
                'porcentaje_iva' => $totales->porcentaje_iva,
                'total' => $totales->total,
                'cant_items' => $totales->cant_items,
                'iva_aplica_sobre' => $aplica_sobre,
            ];
    
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron calcular los totales de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    /**
     * Calcula los totales de la cotización en memoria (misma lógica que CalcularTotalesCotizacion)
     * sin persistir en base de datos. Útil para verificación y comparación.
     *
     * @param int $id_cotizacion
     * @return array{status: string, calculado?: array, error?: string}
     */
    public function CalcularTotalesCotizacionEnMemoria($id_cotizacion)
    {
        try {
            $costo_total = CotizacionItemTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->sum('vlr_total');

            $cantidad_items = CotizacionItem::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->count();

            $totales = CotizacionTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->first();

            if (!$totales) {
                return [
                    'status' => 'error',
                    'error' => 'No existen totales de cotización para comparar.',
                ];
            }

            $parametro = CotizacionParametro::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->first();
            if (!$parametro) {
                return [
                    'status' => 'error',
                    'error' => 'No existe configuración de cotización (parámetros).',
                ];
            }

            $configuracion = ConfiguracionCotizacion::find($parametro->id_configuracion_cotizacion);
            if (!$configuracion) {
                return [
                    'status' => 'error',
                    'error' => 'Configuración de cotización no encontrada.',
                ];
            }

            $id_tipo_iva = $configuracion->id_tipo_iva;
            $tipo_iva = TipoIva::find($id_tipo_iva);
            if (!$tipo_iva) {
                return [
                    'status' => 'error',
                    'error' => 'Tipo de IVA no encontrado.',
                ];
            }

            $aplica_sobre = $tipo_iva->aplica_sobre;
            $porcentaje_administracion = (float) ($totales->porcentaje_administracion ?? 0);
            $porcentaje_imprevistos = (float) ($totales->porcentaje_imprevistos ?? 0);
            $porcentaje_utilidad = (float) ($totales->porcentaje_utilidad ?? 0);
            $porcentaje_iva = (float) ($totales->porcentaje_iva ?? 0);
            $porcentaje_descuento = (float) ($totales->porcentaje_descuento ?? 0);

            if ($aplica_sobre == 'utilidad') {
                $factor = (1 + ($porcentaje_administracion / 100) + ($porcentaje_imprevistos / 100) + (($porcentaje_utilidad / 100)) * (1 + ($porcentaje_iva / 100)));
            } elseif ($aplica_sobre == 'total') {
                $porcentaje_administracion = 0;
                $porcentaje_imprevistos = 0;
                $porcentaje_utilidad = 0;
                $factor = 1 + ($porcentaje_iva / 100);
            } else {
                $factor = 1 + ($porcentaje_administracion / 100) + ($porcentaje_imprevistos / 100) + ($porcentaje_utilidad / 100);
            }

            $denominador = (1 - ($porcentaje_descuento / 100)) * $factor;
            $costo_directo = $denominador != 0 ? $costo_total / $denominador : 0;
            $descuento = $costo_directo * ($porcentaje_descuento / 100);
            $sub_total_1 = $costo_directo - $descuento;
            $valor_administracion = $sub_total_1 * ($porcentaje_administracion / 100);
            $valor_imprevistos = $sub_total_1 * ($porcentaje_imprevistos / 100);
            $valor_utilidad = $sub_total_1 * ($porcentaje_utilidad / 100);
            $total_aiu = $valor_administracion + $valor_imprevistos + $valor_utilidad;
            $sub_total_2 = $sub_total_1 + $total_aiu;

            if ($aplica_sobre == 'utilidad') {
                $valor_iva = $valor_utilidad * ($porcentaje_iva / 100);
            } elseif ($aplica_sobre == 'total') {
                $valor_iva = $sub_total_2 * ($porcentaje_iva / 100);
            } else {
                $valor_iva = 0;
            }

            $total = $sub_total_2 + $valor_iva;

            return [
                'status' => 'success',
                'calculado' => [
                    'cant_items' => (int) $cantidad_items,
                    'base' => round($costo_directo, 2),
                    'porcentaje_descuento' => round($porcentaje_descuento, 2),
                    'descuento' => round($descuento, 2),
                    'sub_total_1' => round($sub_total_1, 2),
                    'porcentaje_administracion' => round($porcentaje_administracion, 2),
                    'valor_administracion' => round($valor_administracion, 2),
                    'porcentaje_imprevistos' => round($porcentaje_imprevistos, 2),
                    'valor_imprevistos' => round($valor_imprevistos, 2),
                    'porcentaje_utilidad' => round($porcentaje_utilidad, 2),
                    'valor_utilidad' => round($valor_utilidad, 2),
                    'total_aiu' => round($total_aiu, 2),
                    'sub_total_2' => round($sub_total_2, 2),
                    'porcentaje_iva' => round($porcentaje_iva, 2),
                    'valor_iva' => round($valor_iva, 2),
                    'total' => round($total, 2),
                ],
            ];
        } catch (\Throwable $th) {
            return [
                'status' => 'error',
                'error' => $th->getMessage(),
            ];
        }
    }

    /**
     * Compara los totales calculados en memoria con los valores almacenados en la base de datos.
     * Útil para detectar inconsistencias (por redondeos, cambios manuales o errores de cálculo).
     *
     * @param int $id_cotizacion
     * @param float $tolerancia Tolerancia para considerar dos valores numéricos iguales (default 0.01)
     * @return array{status: string, coinciden: bool, diferencias: array, calculado: array, en_bd: array, mensaje: string}
     */
    public function CompararTotalesCotizacionConBaseDatos($id_cotizacion, $tolerancia = 0.01)
    {
        $resultado = [
            'status' => 'success',
            'coinciden' => true,
            'diferencias' => [],
            'calculado' => [],
            'en_bd' => [],
            'mensaje' => '',
        ];

        try {
            $calculo = $this->CalcularTotalesCotizacionEnMemoria($id_cotizacion);
            if ($calculo['status'] !== 'success') {
                $resultado['status'] = 'error';
                $resultado['mensaje'] = $calculo['error'] ?? 'Error al calcular totales en memoria.';
                return $resultado;
            }

            $totales_bd = CotizacionTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->first();

            if (!$totales_bd) {
                $resultado['status'] = 'error';
                $resultado['mensaje'] = 'No se encontraron totales de cotización en base de datos.';
                return $resultado;
            }

            $calculado = $calculo['calculado'];
            $campos_numericos = [
                'cant_items', 'base', 'porcentaje_descuento', 'descuento', 'sub_total_1',
                'porcentaje_administracion', 'valor_administracion', 'porcentaje_imprevistos', 'valor_imprevistos',
                'porcentaje_utilidad', 'valor_utilidad', 'total_aiu', 'sub_total_2',
                'porcentaje_iva', 'valor_iva', 'total',
            ];

            foreach ($campos_numericos as $campo) {
                $valor_calc = $calculado[$campo] ?? null;
                $valor_bd = $totales_bd->$campo !== null ? (float) $totales_bd->$campo : null;

                $en_bd_redondeado = $valor_bd !== null ? round($valor_bd, 2) : null;
                $resultado['calculado'][$campo] = $valor_calc;
                $resultado['en_bd'][$campo] = $valor_bd;

                if ($valor_calc === null && $valor_bd === null) {
                    continue;
                }
                if ($valor_calc === null || $valor_bd === null) {
                    $resultado['coinciden'] = false;
                    $resultado['diferencias'][$campo] = [
                        'calculado' => $valor_calc,
                        'en_bd' => $valor_bd,
                        'diferencia' => null,
                    ];
                    continue;
                }

                $diferencia = abs($valor_calc - $valor_bd);
                if ($diferencia > $tolerancia) {
                    $resultado['coinciden'] = false;
                    $resultado['diferencias'][$campo] = [
                        'calculado' => $valor_calc,
                        'en_bd' => $valor_bd,
                        'diferencia' => round($diferencia, 4),
                    ];
                }
            }

            $resultado['mensaje'] = $resultado['coinciden']
                ? 'Los totales calculados coinciden con los valores almacenados en base de datos.'
                : 'Se encontraron diferencias entre los totales calculados y los valores en base de datos.';

            return $resultado;
        } catch (\Throwable $th) {
            $resultado['status'] = 'error';
            $resultado['mensaje'] = 'Error al comparar totales: ' . $th->getMessage();
            return $resultado;
        }
    }

    /**
     * Endpoint para solicitar la comparación de totales vía POST (data JSON con idCotizacion y opcional tolerancia).
     */
    public function CompararTotalesCotizacionConBaseDatosPost(Request $request)
    {
        try {
            $datos = json_decode($request->data ?? $request->getContent());
            $id_cotizacion = $datos->idCotizacion ?? $datos->id_cotizacion ?? null;
            $tolerancia = isset($datos->tolerancia) ? (float) $datos->tolerancia : 0.01;

            if (!$id_cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'Falta el identificador de la cotización (idCotizacion).',
                ], 400);
            }

            $resultado = $this->CompararTotalesCotizacionConBaseDatos($id_cotizacion, $tolerancia);
            return response()->json($resultado);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Error en la solicitud: ' . $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Formato de miles para números (punto miles, coma decimales). Ej: 135508176 → "135.508.176,00"
     */
    private function formatearNumeroMiles($numero, $decimales = 2)
    {
        if ($numero === null || $numero === '') {
            return null;
        }
        return number_format((float) $numero, $decimales, ',', '.');
    }

    /**
     * Toma una foto del estado actual de ítems, totales por ítem y total de cotización.
     */
    private function snapshotItemsYTotalCotizacion($id_cotizacion)
    {
        $items = CotizacionItem::where('id_cotizacion', $id_cotizacion)
            ->where('estado', 1)
            ->get(['id', 'serie', 'referencia', 'valor_total', 'valor_m2', 'valor_unit', 'area_composiciones_total']);

        $totales_items = CotizacionItemTotal::where('id_cotizacion', $id_cotizacion)
            ->where('estado', 1)
            ->get(['id', 'id_cotizacion_item', 'vlr_total', 'vlr_unit', 'vlr_unit_costo_neto', 'vlr_total_costo_neto']);

        $totales_cotizacion = CotizacionTotal::where('id_cotizacion', $id_cotizacion)
            ->where('estado', 1)
            ->first();

        return [
            'items' => $items->keyBy('id'),
            'totales_items' => $totales_items->keyBy('id_cotizacion_item'),
            'total_cotizacion' => $totales_cotizacion ? (float) $totales_cotizacion->total : null,
            'base_cotizacion' => $totales_cotizacion ? (float) $totales_cotizacion->base : null,
        ];
    }

    /**
     * Comparación masiva: procesa todas las cotizaciones en estado 3 (Aprobado)
     * usando chunks para no saturar memoria ni timeout. Solo devuelve las que tienen
     * diferencias entre totales en BD y total recalculado (lógica RecalcularItemsMasivo).
     *
     * Query params opcionales:
     *   - chunk_size: tamaño del lote (default 30)
     *   - tolerancia: tolerancia numérica (default 0.01)
     *   - incluir_detalle_items: 1 para incluir diferencias_items por cotización (default), 0 para solo totales y contar ítems
     */
    public function CompararItemsYTotalCotizacionConBaseDatosCotizacionesAprobadas(Request $request = null)
    {
        $request = $request ?? request();
        set_time_limit(0);
        if (function_exists('gc_enable')) {
            gc_enable();
        }

        $chunkSize = (int) ($request->query('chunk_size', 30));
        $chunkSize = $chunkSize >= 1 && $chunkSize <= 200 ? $chunkSize : 30;
        $tolerancia = (float) ($request->query('tolerancia', 0.01));
        $incluirDetalleParam = $request->query('incluir_detalle_items', '1');
        $incluirDetalleItems = $incluirDetalleParam === '0' || $incluirDetalleParam === 'false' ? false : true;

        $cotizacionesConDiferencias = [];
        $errores = [];
        $totalProcesadas = 0;

        try {
            $query = Cotizacion::where('estado', 3)->orderBy('id');
            if (Schema::hasColumn((new Cotizacion)->getTable(), 'codigo')) {
                $query->select('id', 'codigo');
            } else {
                $query->select('id');
            }

            $query->chunk($chunkSize, function ($cotizaciones) use ($tolerancia, $incluirDetalleItems, &$cotizacionesConDiferencias, &$errores, &$totalProcesadas) {
                foreach ($cotizaciones as $cotizacion) {
                    $totalProcesadas++;
                    try {
                        $comparacion = $this->CompararItemsYTotalCotizacionConBaseDatos($cotizacion->id, $tolerancia);
                    } catch (\Throwable $e) {
                        $errores[] = [
                            'id_cotizacion' => $cotizacion->id,
                            'codigo' => isset($cotizacion->codigo) ? $cotizacion->codigo : null,
                            'mensaje' => $e->getMessage(),
                        ];
                        continue;
                    }

                    if ($comparacion['status'] === 'error') {
                        $errores[] = [
                            'id_cotizacion' => $cotizacion->id,
                            'codigo' => isset($cotizacion->codigo) ? $cotizacion->codigo : null,
                            'mensaje' => $comparacion['mensaje'] ?? '',
                        ];
                    } elseif (isset($comparacion['coinciden']) && $comparacion['coinciden'] === false) {
                        $diferenciasItems = $comparacion['diferencias_items'] ?? [];
                        $cantidadItemsConDiferencias = count($diferenciasItems);
                        $entrada = [
                            'id' => $cotizacion->id,
                            'codigo' => isset($cotizacion->codigo) ? $cotizacion->codigo : null,
                            'total_en_bd' => $this->formatearNumeroMiles($comparacion['en_bd']['total_cotizacion'] ?? null, 2),
                            'total_calculado' => $this->formatearNumeroMiles($comparacion['calculado']['total_cotizacion'] ?? null, 2),
                            'diferencia_total' => $comparacion['diferencia_total'] ?? null,
                            'cantidad_items_con_diferencias' => $cantidadItemsConDiferencias,
                        ];
                        if ($incluirDetalleItems) {
                            $entrada['diferencias_items'] = $diferenciasItems;
                        }
                        $cotizacionesConDiferencias[] = $entrada;
                    }

                    unset($comparacion);
                }
                return true;
            });

            return response()->json([
                'status' => 'success',
                'total_procesadas' => $totalProcesadas,
                'total_con_diferencias' => count($cotizacionesConDiferencias),
                'total_errores' => count($errores),
                'cotizaciones_con_diferencias' => $cotizacionesConDiferencias,
                'errores' => $errores,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Error en comparación masiva: ' . $th->getMessage(),
                'total_procesadas' => $totalProcesadas,
                'cotizaciones_con_diferencias' => $cotizacionesConDiferencias,
                'errores' => $errores,
            ], 500);
        }
    }

    /**
     * Compara valores de ítems y valor total de la cotización aplicando la lógica de RecalcularItemsMasivo.
     * Recalcula todos los ítems en una transacción, toma snapshot del resultado y hace rollback para no modificar datos.
     * Devuelve diferencias entre lo almacenado en BD y lo que quedaría tras el recálculo.
     *
     * @param int $id_cotizacion
     * @param float $tolerancia Tolerancia para considerar dos valores numéricos iguales (default 0.01)
     * @return array{status: string, coinciden: bool, diferencias_items: array, diferencia_total: array|null, en_bd: array, calculado: array, mensaje: string, errores_recálculo: array}
     */
    public function CompararItemsYTotalCotizacionConBaseDatos($id_cotizacion, $tolerancia = 0.01)
    {
        $resultado = [
            'status' => 'success',
            'coinciden' => true,
            'diferencias_items' => [],
            'diferencia_total' => null,
            'en_bd' => [],
            'calculado' => [],
            'mensaje' => '',
            'errores_recalculo' => [],
        ];

        try {
            $cotizacion = Cotizacion::find($id_cotizacion);
            if (!$cotizacion) {
                $resultado['status'] = 'error';
                $resultado['mensaje'] = 'Cotización no encontrada.';
                return $resultado;
            }

            // Snapshot estado actual (lo que está en BD)
            $en_bd = $this->snapshotItemsYTotalCotizacion($id_cotizacion);
            $resultado['en_bd'] = [
                'items' => $en_bd['items']->map(fn ($i) => [
                    'id' => $i->id,
                    'serie' => $i->serie,
                    'referencia' => $i->referencia,
                    'valor_total' => (float) $i->valor_total,
                    'valor_m2' => (float) $i->valor_m2,
                    'valor_unit' => (float) $i->valor_unit,
                ])->values()->all(),
                'total_cotizacion' => $en_bd['total_cotizacion'],
                'base_cotizacion' => $en_bd['base_cotizacion'],
            ];

            $ids_items = CotizacionItem::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->pluck('id');

            if ($ids_items->isEmpty()) {
                $resultado['calculado'] = $resultado['en_bd'];
                $resultado['mensaje'] = 'La cotización no tiene ítems. No hay nada que comparar.';
                return $resultado;
            }

            // Recalcular todos los ítems en una transacción y luego deshacer
            DB::beginTransaction();
            try {
                $errores_recalculo = [];
                foreach ($ids_items as $id_item) {
                    $res = $this->RecalcularValorItemCotizacionInterno($id_cotizacion, $id_item);
                    if ($res['status'] === 'error' && !empty($res['mensaje'])) {
                        $errores_recalculo[] = "Item {$id_item}: {$res['mensaje']}";
                    }
                    if (!empty($res['errores'])) {
                        foreach ($res['errores'] as $e) {
                            $errores_recalculo[] = "Item {$id_item}: {$e}";
                        }
                    }
                }

                $resultado['errores_recalculo'] = $errores_recalculo;

                // Snapshot después del recálculo (valores que quedarían aplicando RecalcularItemsMasivo)
                $calculado = $this->snapshotItemsYTotalCotizacion($id_cotizacion);
                $resultado['calculado'] = [
                    'items' => $calculado['items']->map(fn ($i) => [
                        'id' => $i->id,
                        'serie' => $i->serie,
                        'referencia' => $i->referencia,
                        'valor_total' => (float) $i->valor_total,
                        'valor_m2' => (float) $i->valor_m2,
                        'valor_unit' => (float) $i->valor_unit,
                    ])->values()->all(),
                    'total_cotizacion' => $calculado['total_cotizacion'],
                    'base_cotizacion' => $calculado['base_cotizacion'],
                ];
            } finally {
                DB::rollBack();
            }

            // Comparar ítems: valor_total, valor_m2, valor_unit
            $campos_item = ['valor_total', 'valor_m2', 'valor_unit'];
            foreach ($resultado['calculado']['items'] as $calc_item) {
                $id_item = $calc_item['id'];
                $bd_item = $en_bd['items']->get($id_item);
                if (!$bd_item) {
                    continue;
                }
                $dif_item = [];
                foreach ($campos_item as $campo) {
                    $v_calc = $calc_item[$campo] ?? 0;
                    $v_bd = (float) ($bd_item->$campo ?? 0);
                    $diff = $v_bd - $v_calc; // en_bd - calculado: negativo si calculado > en_bd
                    if (abs($diff) > $tolerancia) {
                        $resultado['coinciden'] = false;
                        $dif_item[$campo] = [
                            'en_bd' => $this->formatearNumeroMiles($v_bd, 2),
                            'calculado' => $this->formatearNumeroMiles($v_calc, 2),
                            'diferencia' => $this->formatearNumeroMiles($diff, 2),
                        ];
                    }
                }
                if (!empty($dif_item)) {
                    $resultado['diferencias_items'][$id_item] = [
                        'id_item' => $id_item,
                        'serie' => $calc_item['serie'],
                        'referencia' => $calc_item['referencia'],
                        'campos' => $dif_item,
                    ];
                }
            }

            // Comparar total de cotización y base
            $total_bd = $en_bd['total_cotizacion'];
            $total_calc = $resultado['calculado']['total_cotizacion'];
            $base_bd = $en_bd['base_cotizacion'];
            $base_calc = $resultado['calculado']['base_cotizacion'];

            if ($total_bd !== null && $total_calc !== null && abs($total_calc - $total_bd) > $tolerancia) {
                $resultado['coinciden'] = false;
                $resultado['diferencia_total'] = [
                    'total' => [
                        'en_bd' => $this->formatearNumeroMiles($total_bd, 2),
                        'calculado' => $this->formatearNumeroMiles($total_calc, 2),
                        'diferencia' => $this->formatearNumeroMiles($total_bd - $total_calc, 2),
                    ],
                ];
            }
            if ($base_bd !== null && $base_calc !== null && abs($base_calc - $base_bd) > $tolerancia) {
                if ($resultado['diferencia_total'] === null) {
                    $resultado['diferencia_total'] = [];
                }
                $resultado['diferencia_total']['base'] = [
                    'en_bd' => $this->formatearNumeroMiles($base_bd, 2),
                    'calculado' => $this->formatearNumeroMiles($base_calc, 2),
                    'diferencia' => $this->formatearNumeroMiles($base_bd - $base_calc, 2),
                ];
            }

            $resultado['mensaje'] = $resultado['coinciden']
                ? 'SIN DIFERENCIAS'
                : 'DIFERENCIAS';

            return $resultado;
        } catch (\Throwable $th) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            $resultado['status'] = 'error';
            $resultado['mensaje'] = 'Error al comparar ítems y total: ' . $th->getMessage();
            return $resultado;
        }
    }

    /**
     * Endpoint POST para comparar ítems y total de cotización con lo que resulta de RecalcularItemsMasivo.
     * Body: { "data": "{\"idCotizacion\": 123, \"tolerancia\": 0.01}" }
     */
    public function CompararItemsYTotalCotizacionConBaseDatosPost(Request $request)
    {
        try {
            $datos = json_decode($request->data ?? $request->getContent());
            $id_cotizacion = $datos->idCotizacion ?? $datos->id_cotizacion ?? null;
            $tolerancia = isset($datos->tolerancia) ? (float) $datos->tolerancia : 0.01;

            if (!$id_cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'mensaje' => 'Falta el identificador de la cotización (idCotizacion).',
                ], 400);
            }

            $resultado = $this->CompararItemsYTotalCotizacionConBaseDatos($id_cotizacion, $tolerancia);
            return response()->json($resultado);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'mensaje' => 'Error en la solicitud: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function CalcularItemsEquivalencia($id_cotizacion, $costo_total) {
        /* 
            Funcion para calcular el total de un item despues de aplicar los parametros finales a los totales
            cada item tiene un porcentaje que corresponde al total de la cotización, este total se divide por el valor base calculado
        */
        try {
            $totales_items = CotizacionItemTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->get();
            
            $totales_cotizacion = CotizacionTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->first();
            
            $costo_directo = $totales_cotizacion->base ?? 0;

            $costo_total = $costo_total ?? 0;
            
            foreach ($totales_items as $totales) {
                $valor_total_item = $totales->vlr_total ?? 0;

                if ($valor_total_item > 0) {
                    $porcentaje_equivalencia = ($valor_total_item * 100) / $costo_total;
                    $costo_directo_item = $costo_directo * ($porcentaje_equivalencia / 100);

                    $totales->porcentaje_equivalente_total = $porcentaje_equivalencia;
                    $totales->costo_directo = $costo_directo_item;

                    $item = CotizacionItem::find($totales->id_cotizacion_item);
                    if ($item) {
                        $item->valor_total = $costo_directo_item;

                        $area_total = $item->area_total ?? 0;
                        $valor_m2 = $costo_directo_item / ($area_total ?? 1);
                        $item->valor_m2 = $valor_m2;


                        $cantidad = $item->cantidad ?? 0;
                        $valor_unit = $costo_directo_item / $cantidad;

                        $item->valor_unit = $valor_unit;
                        $item->id_usuario_modifica = auth()->user()->id;
                        $item->updated_at = date('Y-m-d H:i:s');
                        $item->save();
                    }
                    
                    
                    $totales->id_usuario_modifica = auth()->user()->id;
                    $totales->updated_at = date('Y-m-d H:i:s');
                    $totales->save();

                } else {
                    $porcentaje_equivalencia = 0;
                }
            }

            // $items = CotizacionItem::where('id_cotizacion', $id_cotizacion)
            //     ->select('id', 'valor_total', 'valor_m2', 'valor_unit')
            //     ->get();

            // dd($items);

            // return response()->json([
            //     'status' => 'success',
            //     'titulo' => 'Éxito',
            //     'mensaje' => 'Items de cotización equivalentes calculados exitosamente.',
            //     'costo_total' => $costo_total,
            //     'costo_directo' => $costo_directo
            // ]);
        } catch (\Throwable $th) {
            // return response()->json([
            //     'status' => 'error',
            //     'titulo' => 'Error',
            //     'mensaje' => 'No se pudieron calcular los items equivalentes de la cotización. Error: ' . $th->getMessage()
            // ]);
        }
    }

    public function ObtenerInformacionGeneralCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $cotizacion = Cotizacion::find($id_cotizacion);
            $id_version = $cotizacion->id_version_actual;

            $version = CotizacionVersion::find($id_version);

            $id_parametros_cotizacion = $version->id_parametros;

            $parametros_cotizacion = CotizacionParametro::find($id_parametros_cotizacion);

            if (!$cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Cotización no encontrada.'
                ]);
            }

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Información general de la cotización obtenida exitosamente.',
                'cotizacion' => $cotizacion,
                'parametros_cotizacion' => $parametros_cotizacion
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo obtener la información general de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerUrlSistema(Request $request){
        try {
            $datos = json_decode($request->data);
            $id_sistema = $datos->idSistema;

            $sistema = Sistema::find($id_sistema);
            if (!$sistema) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Sistema no encontrado.'
                ]);
            }

            $url = $sistema->url_adjunto ?? '';
            
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'URL del sistema obtenida exitosamente.',
                'url' => $url
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo obtener la URL del sistema. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function dividirTextoSinCortarPalabras($texto, $maxCaracteres) {
        $partes = [];
        $texto = trim($texto);

        while (strlen($texto) > $maxCaracteres) {
            // Cortamos al límite
            $pos = strrpos(substr($texto, 0, $maxCaracteres), ' ');

            // Si no encuentra un espacio, cortamos duro
            if ($pos === false) $pos = $maxCaracteres;

            $parte = trim(substr($texto, 0, $pos));
            $partes[] = $parte;

            // Cortamos el texto restante
            $texto = trim(substr($texto, $pos));
        }

        if ($texto !== '') {
            $partes[] = $texto;
        }

        return $partes;
    }

    public function ObtenerConfiguracionCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $id_version = $datos->idVersion ?? null;

            $cotizacion = Cotizacion::find($id_cotizacion);
            if (!$id_version) {
                $id_version = $cotizacion->id_version_actual;
            }

            if (!$cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Cotización no encontrada.'
                ]);
            }

            $version = CotizacionVersion::find($id_version);
            if (!$version) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Versión de cotización no encontrada.'
                ]);
            }

            $id_parametros_cotizacion = $version->id_parametros;

            $parametros_cotizacion = CotizacionParametro::find($id_parametros_cotizacion);
            if (!$parametros_cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Parámetros de cotización no encontrados.'
                ]);
            }

            $id_configuracion_cotizacion = $parametros_cotizacion->id_configuracion_cotizacion;
            
            // dd($id_configuracion_cotizacion);
            $configuracion = ConfiguracionCotizacion::find($id_configuracion_cotizacion);
            if (!$configuracion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Configuración de cotización no encontrada.'
                ]);
            }

            if (!$id_configuracion_cotizacion || $id_configuracion_cotizacion == 0) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Configuración de cotización no encontrada.'
                ]);
            }

            $id_configuracion = $configuracion->id;
            $descripcion_configuracion = $configuracion->descripcion;
            $codigo_configuracion = $configuracion->codigo;
            $id_tipo_iva = $configuracion->id_tipo_iva;

            $tipo_iva = TipoIva::find($id_tipo_iva);
            $descripcion_tipo_iva = $tipo_iva ? $tipo_iva->descripcion : null;
            $porcentaje_tipo_iva = $tipo_iva ? $tipo_iva->porcentaje : 0;
            $aplica_sobre = $tipo_iva ? $tipo_iva->aplica_sobre : 0;

            $lines_configuracion = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion);
            if (!$lines_configuracion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Detalles de configuración no encontrados.'
                ]);
            }

            $residente_tiempo_completo = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('id_rubro', 8) // Rubro 8 = Residente tiempo completo
                ->first();

            $codigo_residente_tiempo_completo = $residente_tiempo_completo ? $residente_tiempo_completo->codigo : null;
            $porcentaje_residente_tiempo_completo = $residente_tiempo_completo ? $residente_tiempo_completo->porcentaje : 0;

            $contenedor = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('id_rubro', 9) // Rubro 9 = Contenedor
                ->first();

            $codigo_contenedor = $contenedor ? $contenedor->codigo : null;
            $porcentaje_contenedor = $contenedor ? $contenedor->porcentaje : 0;

            $viaticos_personal = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('id_rubro', 10) // Rubro 10 = Viáticos personal
                ->first();

            $codigo_viaticos_personal = $viaticos_personal ? $viaticos_personal->codigo : null;
            $porcentaje_viaticos_personal = $viaticos_personal ? $viaticos_personal->porcentaje : 0;

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Configuración de cotización obtenida exitosamente.',
                'id_configuracion' => $id_configuracion,
                'descripcion_configuracion' => $descripcion_configuracion,
                'codigo_configuracion' => $codigo_configuracion,
                'codigo_residente_tiempo_completo' => $codigo_residente_tiempo_completo,
                'porcentaje_residente_tiempo_completo' => $porcentaje_residente_tiempo_completo,
                'codigo_contenedor' => $codigo_contenedor,
                'porcentaje_contenedor' => $porcentaje_contenedor,
                'codigo_viaticos_personal' => $codigo_viaticos_personal,
                'porcentaje_viaticos_personal' => $porcentaje_viaticos_personal,
                'descripcion_tipo_iva' => $descripcion_tipo_iva,
                'porcentaje_tipo_iva' => $porcentaje_tipo_iva,
                'iva_aplica_sobre' => $aplica_sobre,
            ]);


        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los datos de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerViaticosCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            
            $id_cotizacion = $datos->idCotizacion;
            $id_version = $datos->idVersion ?? null;

            if (!$id_version) {
                $cotizacion = Cotizacion::find($id_cotizacion);
                $id_version = $cotizacion->id_version_actual;
            }

            $version = CotizacionVersion::find($id_version);

            if (!$version) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Versión de cotización no encontrada.'
                ]);
            }

            $id_parametros_cotizacion = $version->id_parametros;

            $parametros_cotizacion = CotizacionParametro::find($id_parametros_cotizacion);

            // $cotizacion = Cotizacion::find($id_cotizacion);
            $has_residente_tiempo_completo = $parametros_cotizacion->has_residente_tiempo_completo;
            $has_contenedor = $parametros_cotizacion->has_contenedor;
            $has_viaticos_personal = $parametros_cotizacion->has_viaticos_personal;

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Adicionales de la cotización obtenidos exitosamente.',
                'has_residente_tiempo_completo' => $has_residente_tiempo_completo,
                'has_contenedor' => $has_contenedor,
                'has_viaticos_personal' => $has_viaticos_personal
            ]);


        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los adicionales de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ActualizarAdicionalesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($datos->idCotizacion ?? null)) {
                return $noEditable;
            }
            $id_cotizacion = $datos->idCotizacion;

            $cotizacion = Cotizacion::find($id_cotizacion);
            $id_version = $cotizacion->id_version_actual;

            $version = CotizacionVersion::find($id_version);

            $id_parametros_cotizacion = $version->id_parametros;
            
            $parametros_cotizacion = CotizacionParametro::find($id_parametros_cotizacion);
            // $cotizacion = Cotizacion::find($id_cotizacion);
            if (!$parametros_cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Cotización no encontrada.'
                ]);
            }

            $parametros_cotizacion->has_residente_tiempo_completo = $datos->has_residente_tiempo_completo ? 1 : 0;
            $parametros_cotizacion->has_contenedor = $datos->has_contenedor ? 1 : 0;
            $parametros_cotizacion->has_viaticos_personal = $datos->has_viaticos_personal ? 1 : 0;
            $parametros_cotizacion->id_usuario_modifica = auth()->user()->id;
            $parametros_cotizacion->updated_at = date('Y-m-d H:i:s');
            $parametros_cotizacion->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Adicionales de la cotización actualizados exitosamente.',
                'cotizacion' => $parametros_cotizacion
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron actualizar los adicionales de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerTotalesCotizacion(Request $request)  {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $id_version = $datos->idVersion ?? null;

            if (!$id_version) {
                $cotizacion = Cotizacion::find($id_cotizacion);
                $id_version = $cotizacion->id_version_actual;
            }

            $version = CotizacionVersion::find($id_version);
            if (!$version) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Versión de cotización no encontrada.'
                ]);
            }

            $id_totales_cotizacion = $version->id_totales_cotizacion;

            $cotizacion_totales = CotizacionTotal::find($version->id_totales_cotizacion);
            if (!$cotizacion_totales) {
                return response()->json([
                    'status' => 'success',
                    'titulo' => 'Éxito',
                    'mensaje' => 'Totales de la cotización no encontrados.',
                    'porcentaje_descuento' => 0.00,
                    'porcentaje_administracion' => 0.00,
                    'porcentaje_imprevistos' => 0.00,
                    'porcentaje_utilidad' => 0.00,
                    'valor_descuento' => 0.00,
                    'valor_administracion' => 0.00,
                    'valor_imprevistos' => 0.00,
                    'valor_utilidad' => 0.00,
                    'valor_iva' => 0.00,
                    'valor_aiu' => 0.00,
                    'base' => 0.00,
                    'sub_total_1' => 0.00,
                    'sub_total_2' => 0.00,
                    'total' => 0.00,
                ]);
            }

            $porcentaje_descuento = $cotizacion_totales->porcentaje_descuento ?? 0;
            $porcentaje_administracion = $cotizacion_totales->porcentaje_administracion ?? 0;
            $porcentaje_imprevistos = $cotizacion_totales->porcentaje_imprevistos ?? 0;
            $porcentaje_utilidad = $cotizacion_totales->porcentaje_utilidad ?? 0;

            $valor_descuento = $cotizacion_totales->descuento ?? 0;
            $valor_administracion = $cotizacion_totales->valor_administracion ?? 0;
            $valor_imprevistos = $cotizacion_totales->valor_imprevistos ?? 0;
            $valor_utilidad = $cotizacion_totales->valor_utilidad ?? 0;
            $valor_aiu = $cotizacion_totales->total_aiu ?? 0;
            $valor_iva = $cotizacion_totales->valor_iva ?? 0;

            $base = $cotizacion_totales->base ?? 0;
            $sub_total_1 = $cotizacion_totales->sub_total_1 ?? 0;
            $sub_total_2 = $cotizacion_totales->sub_total_2 ?? 0;
            $total = $cotizacion_totales->total ?? 0;

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Parámetros de la cotización obtenidos exitosamente.',
                'porcentaje_descuento' => $porcentaje_descuento,
                'porcentaje_administracion' => $porcentaje_administracion,
                'porcentaje_imprevistos' => $porcentaje_imprevistos,
                'porcentaje_utilidad' => $porcentaje_utilidad,
                'valor_descuento' => $valor_descuento,
                'valor_administracion' => $valor_administracion,
                'valor_imprevistos' => $valor_imprevistos,
                'valor_utilidad' => $valor_utilidad,
                'valor_iva' => $valor_iva,
                'valor_aiu' => $valor_aiu,
                'base' => $base,
                'sub_total_1' => $sub_total_1,
                'sub_total_2' => $sub_total_2,
                'total' => $total,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los parámetros de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function GuardarParametrosCotizacion(Request $request)  {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($datos->idCotizacion ?? null)) {
                return $noEditable;
            }
            $id_cotizacion = $datos->idCotizacion;
            $tipo = $datos->tipo;
            $porcentaje_descuento = $datos->porcentajeDescuento;
            $porcentaje_administracion = $datos->porcentajeAdministracion;
            $porcentaje_imprevistos = $datos->porcentajeImprevistos;
            $porcentaje_utilidad = $datos->porcentajeUtilidad; 

            $cotizacion_totales = CotizacionTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->first();

            if (!$cotizacion_totales) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Totales de la cotización no encontrados.'
                ]);
            };

            // $costo_directo = $cotizacion_totales->base ?? 0;

            $cotizacion_totales->porcentaje_descuento = $porcentaje_descuento;
            // $cotizacion_totales->descuento = $costo_directo * ($porcentaje_descuento / 100);

            // $sub_total_1 = $costo_directo - $cotizacion_totales->descuento;
            // $cotizacion_totales->sub_total_1 = $sub_total_1;

            $cotizacion_totales->porcentaje_administracion = $porcentaje_administracion;
            // $cotizacion_totales->valor_administracion = $sub_total_1 * ($porcentaje_administracion / 100);

            $cotizacion_totales->porcentaje_imprevistos = $porcentaje_imprevistos;
            // $cotizacion_totales->valor_imprevistos = $sub_total_1 * ($porcentaje_imprevistos / 100);

            $cotizacion_totales->porcentaje_utilidad = $porcentaje_utilidad;
            // $cotizacion_totales->valor_utilidad = $sub_total_1 * ($porcentaje_utilidad / 100);

            $cotizacion_totales->id_usuario_modifica = auth()->user()->id;
            $cotizacion_totales->updated_at = date('Y-m-d H:i:s');
            $cotizacion_totales->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Parámetros de la cotización guardados exitosamente.',
                'tipo' => $tipo,
                'porcentaje_descuento' => $porcentaje_descuento,
                'porcentaje_administracion' => $porcentaje_administracion,
                'porcentaje_imprevistos' => $porcentaje_imprevistos,
                'porcentaje_utilidad' => $porcentaje_utilidad,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron guardar los parámetros de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function GenerarSerieItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($this->IdCotizacionDesdeItem($datos->idCotizacionItem ?? null))) {
                return $noEditable;
            }
            $id_cotizacion_item = $datos->idCotizacionItem;

            $ids_composiciones_item = CotizacionItemComposicion::where('id_cotizacion_item', $id_cotizacion_item)->get()->pluck('id')->toArray();

            // Array para almacenar descripciones únicas
            $descripciones_unicas = [];

            foreach ($ids_composiciones_item as $id_composicion_item) {
                $cotizacion_item_composicion_line = CotizacionItemComposicionLine::where('id_composicion', $id_composicion_item)
                    ->where('tipo', 1) // tipo 1 = ventaneria
                    ->first();
                
                if ($cotizacion_item_composicion_line) {
                    $id_articulo = $cotizacion_item_composicion_line->id_articulo;
                    $sistema = Sistema::find($id_articulo);
                    $descripcion = $sistema ? $sistema->descripcion : null;

                    if ($descripcion) {
                        // Limpiar la descripción (trim y convertir a minúsculas para comparación)
                        $descripcion_limpia = strtolower(trim($descripcion));
                        
                        // Solo agregar si no existe ya en el array (evitar duplicados)
                        if (!in_array($descripcion_limpia, array_map('strtolower', $descripciones_unicas))) {
                            $descripciones_unicas[] = $descripcion;
                        }
                    }
                }
            }

            // Generar la serie concatenando las descripciones únicas
            $serie = "";
            if (!empty($descripciones_unicas)) {
                $serie = implode(" , ", $descripciones_unicas);
                // Agregar coma al final si hay elementos
                if (count($descripciones_unicas) > 0) {
                    $serie .= " , ";
                }
            }

            $item_cotizacion = CotizacionItem::find($id_cotizacion_item);
            if (!$item_cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Item de cotización no encontrado.'
                ]);
            }

            $item_cotizacion->serie = $serie;
            $item_cotizacion->id_usuario_modifica = auth()->user()->id;
            $item_cotizacion->updated_at = date('Y-m-d H:i:s');
            $item_cotizacion->save();

            $this->ConcatenarVidriosItemCotizacion($id_cotizacion_item);

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Serie del item de cotización generada exitosamente.',
                'serie' => $serie
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo generar la serie del item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ConcatenarMultipleVidriosItemCotizacion() {
        try {
            $ids_cotizacion_items = CotizacionItem::get()->pluck('id')->toArray();
            foreach ($ids_cotizacion_items as $id_cotizacion_item) {
                $this->ConcatenarVidriosItemCotizacion($id_cotizacion_item);
            }

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Vidrios concatenados exitosamente.',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron concatenar los vidrios del item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ConcatenarVidriosItemCotizacion($id_cotizacion_item) {
        try {
            // Obtener los vidrios únicos del item de cotización
            $vidrios = DB::table('cotizaciones_items_composiciones as cic')
                ->join('cotizaciones_items_composiciones_lines as cicl', 'cic.id', '=', 'cicl.id_composicion')
                ->join('vidrios_paneles as vp', 'cicl.id_articulo', '=', 'vp.id')
                ->where('cic.id_cotizacion_item', $id_cotizacion_item)
                ->where('cicl.tipo', 4) // tipo = 4 corresponde a vidrios
                ->select('vp.descripcion')
                ->distinct()
                ->pluck('descripcion')
                ->toArray();

            // Concatenar los vidrios únicos separados por coma
            $vidriosConcatenados = implode(', ', $vidrios);

            $item_cotizacion = CotizacionItem::find($id_cotizacion_item);
            if (!$item_cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Item de cotización no encontrado.'
                ]);
            }

            $item_cotizacion->vidrio_concat = $vidriosConcatenados;
            $item_cotizacion->id_usuario_modifica = auth()->user()->id;
            $item_cotizacion->updated_at = date('Y-m-d H:i:s');
            $item_cotizacion->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Vidrios concatenados exitosamente.',
                'vidrios_concatenados' => $vidriosConcatenados,
                'cantidad_vidrios' => count($vidrios)
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron concatenar los vidrios del item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function MostrarCotizacion(Request $request)
    {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion         = $datos->idCotizacion ?? null;
            $id_version_cotizacion = $datos->idVersion   ?? null;

            if (!$id_cotizacion) {
                return response()->json([
                    'status'  => 'error',
                    'titulo'  => 'Error',
                    'mensaje' => 'Falta el id de la cotización.',
                ], 422);
            }

            // Si no mandan la versión, usa la versión actual de la cotización
            if (!$id_version_cotizacion) {
                $id_version_cotizacion = DB::table('cotizaciones')
                    ->where('id', $id_cotizacion)
                    ->value('id_version_actual');
            }

            $cotizacion = DB::table('cotizaciones as c')
                // datos de tercero/obra/ubicación
                ->leftJoin('terceros as t',   'c.id_tercero',     '=', 't.id')
                ->leftJoin('obras as o',      'c.id_obra',        '=', 'o.id')
                ->leftJoin('municipios as m', 'o.idMunicipio',    '=', 'm.id_municipio')
                ->leftJoin('departamentos as d','m.departamento_id','=','d.id_departamento')

                // versión solicitada (o la actual)
                ->leftJoin('cotizaciones_versiones as v', function ($join) use ($id_version_cotizacion) {
                    $join->on('v.id_cotizacion', '=', 'c.id');
                    if ($id_version_cotizacion) {
                        $join->where('v.id', '=', $id_version_cotizacion);
                    } else {
                        // si no hay versión, este left join igual no filtrará; quedarán nulos
                    }
                })

                // parámetros tomados desde la versión (clave del requerimiento)
                ->leftJoin('cotizaciones_parametros as p', 'p.id', '=', 'v.id_parametros')

                // descripciones de IVA y rango a partir de p.*
                ->leftJoin('tipos_iva as ti', 'ti.id', '=', 'p.id_tipo_iva')
                ->leftJoin('configuraciones_cotizaciones_rangos as r', 'r.id', '=', 'p.id_configuracion_rango')
                ->leftJoin('acabados as a', 'a.id', '=', 'p.id_acabado_aluminio')
                ->where('c.id', $id_cotizacion)

                ->select([
                    'c.id                             AS id_cotizacion',
                    't.nombreCompletoBusqueda         AS cliente',
                    'o.nombre                         AS obra',
                    DB::raw("CONCAT(UPPER(COALESCE(m.municipio,'')), ', ', UPPER(COALESCE(d.departamento,''))) AS ciudad"),
                    'o.direccion                      AS direccion',
                    DB::raw("
                        CASE c.id_clasificacion_cot
                            WHEN 1 THEN 'PROYECTO NUEVO'
                            WHEN 2 THEN 'RECOTIZACIÓN'
                            WHEN 3 THEN 'ACTUALIZACIÓN'
                            WHEN 4 THEN 'ADICIONAL'
                            WHEN 5 THEN 'LICITACIÓN'
                            ELSE 'DESCONOCIDO'
                        END AS clasificacion_cotizacion
                    "),
                    DB::raw("
                        CASE c.id_clasificacion_obra
                            WHEN 1 THEN 'VIVIENDA'
                            WHEN 2 THEN 'INSTITUCIONAL'
                            ELSE 'DESCONOCIDO'
                        END AS clasificacion_obra
                    "),
                    'c.codigo',
                    'c.fecha_estimada_contratacion',
                    'c.fecha_estimada_instalacion',
                    'c.is_beneficio_tributario',
                    DB::raw('DATE(c.created_at) AS fecha_creacion'),
                    'c.notas',
                    'c.estado',

                    // desde parámetros de la versión:
                    'ti.descripcion as iva_aplicado',
                    'r.descripcion  as valor_estimado',
                    'a.tratamiento_fppro as color_aluminio',
                ])
                ->first();

            if (!$cotizacion) {
                return response()->json([
                    'status'  => 'error',
                    'titulo'  => 'Error',
                    'mensaje' => 'Cotización no encontrada.',
                ], 404);
            }

            // sanea etiquetas si no hubo parámetros/version
            $cotizacion->iva_aplicado  = $cotizacion->iva_aplicado  ?? 'SIN DEFINIR';
            $cotizacion->valor_estimado = $cotizacion->valor_estimado ?? 'SIN DEFINIR';

            $participantes = DB::table('cotizaciones_participantes as cp')
                ->leftJoin('users as u', 'u.id', '=', 'cp.id_usuario')
                ->select([
                    'cp.*',
                    'u.name as nombre_usuario'
                ])
                ->where('cp.id_cotizacion', $id_cotizacion)
                ->where('cp.estado', 1)
                ->get();

            return response()->json([
                'status'     => 'success',
                'titulo'     => 'Éxito',
                'mensaje'    => 'Cotización obtenida exitosamente.',
                'cotizacion' => $cotizacion,
                'participantes' => $participantes,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status'  => 'error',
                'titulo'  => 'Error',
                'mensaje' => 'No se pudo mostrar la cotización. Error: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function ExportarExcelCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $id_cotizacion = $datos->idCotizacion;

            $cotizacion = DB::table('cotizaciones AS c')
                ->join('obras AS o',   'c.id_obra',          '=', 'o.id')
                ->join('terceros AS t','c.id_tercero',       '=', 't.id')
                ->join('municipios AS m','o.idMunicipio',    '=', 'm.id_municipio')
                ->join('departamentos AS d','m.departamento_id','=','d.id_departamento')
                ->join('cotizaciones_totales AS ct','ct.id_cotizacion','=','c.id')
                ->where('c.id', $id_cotizacion)
                ->select([
                    // Fecha de creación (solo fecha)
                    DB::raw('DATE(c.created_at) AS fecha_creacion'),

                    // Datos de obra y cotización
                    'o.nombre                           AS nombre_obra',
                    'c.codigo                           AS codigo_cotizacion',

                    // Datos de cliente
                    't.nombreCompletoBusqueda           AS nombre_cliente',
                    't.telefono                         AS telefono_cliente',
                    't.email                            AS email_cliente',

                    // Dirección y ciudad de la obra
                    'o.direccion                        AS direccion_obra',
                    DB::raw("CONCAT(UPPER(m.municipio), ', ', UPPER(d.departamento)) AS ciudad_obra"),

                    // Porcentajes
                    'ct.porcentaje_administracion       AS porcentaje_administracion',
                    'ct.porcentaje_imprevistos          AS porcentaje_imprevistos',
                    'ct.porcentaje_utilidad             AS porcentaje_utilidad',
                    'ct.porcentaje_iva                  AS porcentaje_iva',

                    // Valores de AIU y totales
                    'ct.base                            AS costo_directo',
                    'ct.valor_administracion            AS valor_administracion',
                    'ct.valor_imprevistos               AS valor_imprevistos',
                    'ct.valor_utilidad                  AS valor_utilidad',
                    'ct.valor_iva                       AS valor_iva',
                    'ct.total                           AS valor_total',

                    // Suma de area_total de los items de la cotización
                    DB::raw("(SELECT SUM(area_total) 
                            FROM cotizaciones_items 
                            WHERE id_cotizacion = c.id
                            ) AS area_total"),
                ])
                ->first();

                
                $items = DB::table('cotizaciones_items AS i')
                    // Primero, un join a las composiciones (sin filtrar)
                    ->leftJoin('cotizaciones_items_composiciones AS c', 'c.id_cotizacion_item', '=', 'i.id')
                    
                    // Luego un único join a composición_lines PERO sólo tipo=4 (los vidrios)
                    ->leftJoin('cotizaciones_items_composiciones_lines AS lv', function($join) {
                        $join->on('lv.id_composicion', '=', 'c.id')
                            ->where('lv.tipo', 4);
                    })
                    
                    // Y de lv sacamos directamente el vidrio y el tipo
                    ->leftJoin('vidrios_paneles AS vp', 'vp.id', '=', 'lv.id_articulo')
                    
                    ->where('i.id_cotizacion', $id_cotizacion)
                    ->where('i.estado', 1)
                    
                    ->select([
                        'i.id            AS id_item',
                        'i.serie',
                        'i.referencia        AS referencia',            // ahora viene sólo de la línea tipo=4
                        'i.ubicacion',
                        'i.largo',
                        'i.alto',
                        'i.area_total',
                        'i.valor_unit',
                        'i.valor_total',
                        'i.valor_m2',
                        // concatena las descripciones de VIDRIO (puede haber varias líneas tipo=4)
                        DB::raw("GROUP_CONCAT(DISTINCT vp.descripcion SEPARATOR ', ') AS vidrio"),
                        'i.notas',
                    ])
                    
                    // Agrupa *únicamente* por los campos de i y por lv.tipo (que ahora es 1-a-1 con i)
                    ->groupBy([
                        'i.id',
                        'i.serie',
                        'i.referencia',
                        'i.ubicacion',
                        'i.largo',
                        'i.alto',
                        'i.area_total',
                        'i.valor_unit',
                        'i.valor_total',
                        'i.valor_m2',
                        'i.notas',
                    ])
                    
                    ->get();

            $this->GenerarExcelCotizacion($cotizacion, $items);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los datos para exportar la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function GenerarExcelCotizacion($id_cotizacion, $id_version, $tipoExportable) {

        $versionCotizacion = DB::table('cotizaciones_versiones')
            ->select('cotizaciones_versiones.id_parametros as parametro',
                'cotizaciones_versiones.ids_items',
                'cotizaciones_versiones.ids_adicionales',
                'cotizaciones_versiones.id_totales_cotizacion')
            ->where('id_cotizacion','=', $id_cotizacion)
            ->where('id', $id_version)
            ->first();
        

        
        $ids = [];
        $ids_adicionales = [];
        $costoDirecto =0;

        if ($versionCotizacion && $versionCotizacion->ids_items) {
            $ids = json_decode($versionCotizacion->ids_items, true);
        }
        if ($versionCotizacion && $versionCotizacion->ids_adicionales) {
            $ids_adicionales = json_decode($versionCotizacion->ids_adicionales, true);
        }


        $parametros = DB::table('cotizaciones_parametros')
            ->select('cotizaciones_parametros.*')
            ->where('id',$versionCotizacion->parametro)
            ->first();

        $costos_totales =DB::table('cotizaciones_totales as ct')
            ->select(        

                // Porcentajes
                'ct.porcentaje_descuento            AS porcentaje_descuento',
                'ct.porcentaje_administracion       AS porcentaje_administracion',
                'ct.porcentaje_imprevistos          AS porcentaje_imprevistos',
                'ct.porcentaje_utilidad             AS porcentaje_utilidad',
                'ct.porcentaje_iva                  AS porcentaje_iva',

                // Valores de AIU y totales
                'ct.base                            AS costo_directo',
                'ct.descuento                       AS valor_descuento',
                'ct.sub_total_1                     AS sub_total_1',
                'ct.sub_total_2                     AS sub_total_2',
                'ct.valor_administracion            AS valor_administracion',
                'ct.valor_imprevistos               AS valor_imprevistos',
                'ct.valor_utilidad                  AS valor_utilidad',
                'ct.valor_iva                       AS valor_iva',
                'ct.total                           AS valor_total',)

            ->where('ct.id', $versionCotizacion->id_totales_cotizacion)
            ->first();
        // dd($costos_totales);


        // INFORMACION DE COTIZACION ENCABEZADO Y TOTALES//
        $informacion_general = DB::table('cotizaciones AS c')
            ->join('obras AS o',   'c.id_obra',          '=', 'o.id')
            ->join('terceros AS t','c.id_tercero',       '=', 't.id')
            ->join('municipios AS m','o.idMunicipio',    '=', 'm.id_municipio')
            ->join('departamentos AS d','m.departamento_id','=','d.id_departamento')
            ->join('cotizaciones_totales AS ct','ct.id_cotizacion','=','c.id')

            ->where('c.id', $parametros->id_cotizacion)
            ->select([
                DB::raw('DATE(c.created_at) AS fecha_creacion'),

                // Datos de obra y cotización
                'o.nombre                           AS nombre_obra',
                'c.codigo                           AS codigo_cotizacion',

                // Datos de cliente
                't.nombreCompletoBusqueda           AS nombre_cliente',
                't.telefono                         AS telefono_cliente',
                't.email                            AS email_cliente',

                // Dirección y ciudad de la obra
                'o.direccion                        AS direccion_obra',
                DB::raw("CONCAT(UPPER(m.municipio), ', ', UPPER(d.departamento)) AS ciudad_obra"),

                // Suma de area_total de los items de la cotización
                DB::raw("(SELECT SUM(area_total) 
                        FROM cotizaciones_items 
                        WHERE id_cotizacion = c.id
                        AND estado = 1
                        ) AS area_total"),
            ])
        ->first();

        // INFORMACION DE LOS ITEMS DE LA COTIZACION//
        $datosItems = DB::table('cotizaciones_items AS i')

            // Primero, un join a las composiciones (sin filtrar)
            ->leftJoin('cotizaciones_items_composiciones AS c', 'c.id_cotizacion_item', '=', 'i.id')
            
            // Luego un único join a composición_lines PERO sólo tipo=4 (los vidrios)
            ->leftJoin('cotizaciones_items_composiciones_lines AS lv', function($join) {
                $join->on('lv.id_composicion', '=', 'c.id')
                    ->where('lv.tipo', 4);
            })
            
            // Y de lv sacamos directamente el vidrio y el tipo
            ->leftJoin('vidrios_paneles AS vp', 'vp.id', '=', 'lv.id_articulo')
            ->whereIn('i.id', $ids)
            ->select([
                'i.id            AS id_item',
                'i.serie',
                'i.referencia        AS tipo',
                'i.ubicacion',
                'i.largo',
                'i.alto',
                'i.cantidad',
                'i.area_total as area',
                'i.valor_unit as precio_unitario',
                'i.valor_total as precio_total',
                'i.valor_m2 as precio_mt2',

                // concatena las descripciones de VIDRIO (puede haber varias líneas tipo=4)
                DB::raw("GROUP_CONCAT(DISTINCT vp.descripcion SEPARATOR ', ') AS vidrio"),
                'i.notas as nota',
                DB::raw("'' AS observacion"),
            ])
            
            // Agrupa *únicamente* por los campos de i y por lv.tipo (que ahora es 1-a-1 con i)
            ->groupBy([
                'i.id',
                'i.serie',
                'i.referencia',
                'i.ubicacion',
                'i.largo',
                'i.alto',
                'i.cantidad',
                'i.area_total',
                'i.valor_unit',
                'i.valor_total',
                'i.valor_m2',
                'i.notas',
            ])
            ->get()

            // mapea las descripciones para agregar saltos de linea y asteriscos al inicio de cada linea
            ->map(function($item) {
                $item = (array) $item;

                // --- Limpieza HTML -> texto plano ---
                $nota = (string) ($item['nota'] ?? '');
                $nota = preg_replace('/<\/p>\s*<p>/i', "\n", $nota);     // p -> salto
                $nota = preg_replace('/<\s*br\s*\/?>/i', "\n", $nota);   // br -> salto
                $nota = strip_tags($nota);
                $nota = html_entity_decode($nota, ENT_QUOTES | ENT_HTML5, 'UTF-8'); // &nbsp; etc.
                $nota = str_replace("\xC2\xA0", ' ', $nota); // NBSP real
                $nota = str_replace('&nbsp;', ' ', $nota);   // NBSP literal
                $nota = preg_replace('/[ \t]+/u', ' ', $nota);
                $nota = preg_replace("/(\r\n|\r|\n){2,}/u", "\n", $nota);
                $nota = trim($nota);

                // --- Detectar si venía como un solo párrafo ---
                $teniaParrafos = (strpos($nota, "\n") !== false);

                // Si NO había párrafos reales, hacer "soft wrap" por longitud
                if (!$teniaParrafos) {
                    // Ajusta 60 según tu ancho de columna aprox.
                    $nota = wordwrap($nota, 120, "\n", false);
                }

                // --- Formateo de líneas ---
                $lineas = array_values(array_filter(array_map('trim', explode("\n", $nota)), fn($l) => $l !== ''));

                // Agregar viñetas solo si originalmente había párrafos reales
                if ($teniaParrafos) {
                    foreach ($lineas as $i => &$linea) {
                        if ($i > 0) {
                            $linea = '* ' . $linea;
                        }
                    }
                }

                $item['nota'] = implode("\n", $lineas);
                return $item;
            })
        ->all(); 

        $datosAdicionales = DB::table('cotizaciones_adicionales')
            ->select('adicionales_cotizaciones.descripcion as descripcion',
                    'adicionales_cotizaciones.precio as precio',
                    'cotizaciones_adicionales.valor_total as total_adicional')
            ->leftJoin('adicionales_cotizaciones','adicionales_cotizaciones.id','cotizaciones_adicionales.id_adicional')
            ->whereIn('cotizaciones_adicionales.id', $ids_adicionales)
        ->get();

        $acabado_aluminio = DB::table('acabados')->where('id', $parametros->id_acabado_aluminio ?? 0)->first()->tratamiento_fppro ?? 'N/A';

        //EJEMPLO DE ARREGLO ESPERADO:
        $total_global_adicionales =0;
        $datosEncabezado = [
            'tipo_iva' => $parametros->id_tipo_iva,
            'codigo_configuracion' => 'ORD123456',
            // 'fecha' => '2025-07-03',
            'fecha' =>  $informacion_general->fecha_creacion,
            // 'nombre_cotizacion_proyecto' => 'CENTRO COMERCIAL CAÑAVERAL TORRE 2',
            'nombre_cotizacion_proyecto' => $informacion_general->nombre_obra,
            // 'numero_cotizacion'=>'28272A',
            'numero_cotizacion' => (empty($informacion_general->codigo_cotizacion) || $informacion_general->codigo_cotizacion == 0 ? 'Sin código' : $informacion_general->codigo_cotizacion),
            // 'cliente'=>'MENSULA',
            'cliente'=> $informacion_general->nombre_cliente,
            // 'movil'=>'3026367717',
            'movil'=> $informacion_general->telefono_cliente,
            // 'email'=>'germanm1853@gmail.com',
            'email'=> $informacion_general->email_cliente,
            // 'telefono'=>'3026367717',
            'telefono'=> $informacion_general->telefono_cliente,
            'numero'=> $informacion_general->telefono_cliente,
            // 'direccion'=>'Calle 123 # 45-67',
            'direccion'=> $informacion_general->direccion_obra,
            // 'ciudad'=>'Bucaramanga',
            'ciudad'=> $informacion_general->ciudad_obra,
            'consolidado'=> $acabado_aluminio,
            'administracion' => $costos_totales->porcentaje_administracion,
            'imprevistos'=> $costos_totales->porcentaje_imprevistos,
            'utilidad'=> $costos_totales->porcentaje_utilidad,
            'iva_sobre_utilidad' => $costos_totales->porcentaje_iva,
            'costo_directo' => $costos_totales->costo_directo,
            'costo_administracion' => $costos_totales->valor_administracion,
            'costo_imprevistos' => $costos_totales->valor_imprevistos,
            'costo_utilidad' => $costos_totales->valor_utilidad,
            'costo_sobre_utilidad' => $costos_totales->valor_iva,
            'costo_total' => $costos_totales->valor_total,
            'total_areas' => $informacion_general->area_total,
            'porcentaje_descuento' => $costos_totales->porcentaje_descuento,
            'descuento' => $costos_totales->valor_descuento,
            'sub_total_1' => $costos_totales->sub_total_1,
            'sub_total_2' => $costos_totales->sub_total_2,
            'porcentaje_iva' => $costos_totales->porcentaje_iva,
            'valor_iva' => $costos_totales->valor_iva,
            'condiciones' =>"CONDICIONES DE VENTA\n\n
            1. PLAZO DE ENTREGA TOTAL: _91_ DIAS_ El programa de montaje se definirá entre las partes de acuerdo con el avance de la obra civil. Los vanos deberán estar correctamente nivelados y plomados. El cumplimiento del plazo dependerá del cumplimiento en el pago del anticipo y cortes parciales de obra. Las obras adicionales generan plazos adicionales, no inferiores a 45 días para producción e instalación.\n\n
            2.    FORMA DE PAGO:  Un anticipo del 60% del valor total antes de IVA pagadero contra cuenta de cobro en un plazo no mayor a 15 días a la fecha de presentación; un 20% mediante facturas de despacho de material a obra; un 20% mediante cortes mensuales de obra instalada debidamente facturados. A cada uno de las facturas se les amortizará proporcionalmente el anticipo recibido.  El fondo de retención en garantía será el 5% del valor total de cada factura antes de IVA, esta suma se retendrá hasta máximo 60 días posterior a la firma del acta de entrega y liquidacion del contrato
            El contratante deberá entregar el acta de liquidación del contrato en un plazo máximo de 30 días después de terminados los trabajos de instalación, a partir del día 31 el contratante facultará a Ventanar para elaborar el acta de liquidación y presentarla para su revisión y aprobación; el Contratante tendrá 10 días para presentar las observaciones a que haya lugar, vencido este término, si no se presentan observaciones, Ventanar quedará facultado para ajustar las pólizas del contrato y concluir el proceso de liquidación.  
            En el contrato deberá establecerse el procedimiento para presentar los cortes mensuales de obra instalada, el cual será el siguiente: Se presentará al representante del contratante en la obra, dentro de los cinco primeros días (1-5) de cada mes, un acta de avance de obra instalada; éste tendrá 10 días calendario para efectuar la revisión, y hacer la devolución o aprobación del corte. Una vez aprobado el corte por el representante del contratante o vencido el término para revisión, no habiéndose presentado observaciones o devolución del corte entregado, se procederá a elaborar y entregar la factura correspondiente. 
            La factura deberá ser pagada a más tardar en los 15 días siguientes a su presentación. Si el contratante ha dispuesto un procedimiento interno para facturación, deberá informarlo por escrito previo a la firma del contrato.Se facturará el valor de la obra efectivamente contratada, multiplicando el área instalada por el valor unitario por m2 del ítem respectivo. En caso de que surjan ítems adicionales, se cobrarán de manera análoga liquidando el área instalada por el valor del m2 del ítem contratado que más se le parezca en diseño y dimensiones.Suspensión de obra y pago de intereses: El incumplimiento en la forma de pago ocasionará la suspensión de la obra y pago de intereses moratorios por el tiempo que exista retraso en los pagos. Los plazos de ejecución serán prorrogados en un tiempo igual al que haya suspensión de actividades (fabricación o instalación) ocasionados por incumplimiento del contratante.\n\n
            3.    VALIDEZ DE LA PROPUESTA Y VIGENCIA DE LOS PRECIOS CONTRATADOS: La validez de la Oferta es de 30 días calendario.  Una vez suscrito el Contrato y pagado el anticipo, los precios se mantendrán firmes siempre y cuando el plazo contractual no sea ampliado a más del doble del original por causas imputables al Contratante, en cuyo caso los precios de los elementos pendientes de pago deberán ser actualizados.\n\n
            4. CONDICIONES DE ENTREGA DE LA OBRA: Los productos ofertados deberán ser evaluados por el Contratante conforme a las normas técnicas NSR 10 y GTC 118. Teniendo en cuenta que los procedimientos de evaluación de calidad, idoneidad, tolerancias, etc. deberán ser los establecidos en la normatividad en comento.\n\n
            5. GARANTÍA: GENERAL: Art. 8º de la Ley 1480 de 2011. Es de un año contado a partir de la fecha de entrega en los términos previstos en el Manual de Garantía de Ventanar, y previo cumplimiento del Manual de Uso y Cuidado del Producto. Los manuales pueden ser consultados en la página www.ventanar.com <http://www.ventanar.com> (<http://ventanar.com/empresa/manuales-de-garantia/>). NOTA 1: Existen garantías especiales para algunos productos las cuales pueden ser consultadas en el mismo link.\n\n
            6.    PERSONAL DE OBRA:
            La presente cotización incluye dentro de sus costos como personal para la administración y desarrollo del proyecto de construcción y montaje de ventaneria, 1 inspector SST de tiempo completo (solo durante los procesos de montaje), 1 residente de proyecto de tiempo completo que se encargará de la dirección del proyecto, asistencia a comités de obra, elaboración de cortes y facturación de proyecto, personal idóneo y suficiente para desarrollar el cronograma de montaje. 
            *En caso de requerir personal administrativo adicional por solicitud del cliente este quedará indicado en cantidad, tiempo máximo de permanencia en obra y costo al final del valor de la presente cotización.
            *En el caso de requerir una mayor permanencia en obra del personal administrativo, por causas aducidas a atrasos por parte del contratante. los valores adicionales a incluir en el otro si de modificación de plazo contractual son:

            RESIDENTE DE OBRA TIEMPO COMPLETO   $5.500.000 POR MES
            SUPERVISOR DE OBRA TIEMPO COMPLETO $4.600.000 POR  MES
            SUPERVISOR SST $4.600.000 POR MES
            La cotización incluye el proceso de montaje (esta actividad será realizada por subcontratistas - personas jurídicas o naturales- de Ventanar quienes cuentan con contratos de tipo civil y comercial amparados con pólizas de cumplimiento y responsabilidad civil extracontractual). Dentro de la cotización NO se tienen contemplados horarios de trabajos en fines de semana u horas extras diferentes a los horarios ordinarios jornadas -diurnas de lunes a viernes de 7:00 am a 5:00 pm y sábados de 7:00am a 12 m.\n\n
            7.    OBSERVACIONES:
            7.1. Cuando se instalan elementos en sistema de empotramiento en placa, losa, muro, viga o poyo, Ventanar colocará el cristal centrado en la ranura, calzado en el fondo con tramos de empaque de sección rectangular o similar. el contratante deberá rellenar la ranura con grouting o mortero fluido plástico.
            7.2. La cotización SI incluye sellos de silicona donde la junta sea INFERIOR< a 6mm. (por una cara)
            7.3. La cotización _SI_ incluye película de protección por _UNA_ cara (externa del vidrio).
            Se aclara que la vida útil de este elemento es de 6 meses para espacios interiores y de 3 meses cuando está expuesta al sol y la lluvia. Después de este tiempo es muy difícil el retiro de la película. El retiro de la película, en cualquier caso, será por cuenta del Contratante salvo en los casos en los que la cotización incluya aseo final de obra.
            7.4 La tornillería cotizada es en acero inox.
            7.5 Una vez aprobada la oferta se deberá firmar un contrato de construcción, en el mismo se deberá indicar que los plazos de ejecución propuestos inician cuando se haya firmado el acta de vanos; documento necesario para garantizar la correcta fabricación de nuestros productos o en su defecto la obra deberá suministrar las medidas de vanos definitivas firmadas por el Cliente. Esta acta de vanos deberá tener medidas unificadas entre las ventanas de la misma ubicación por pisos o entre las ventanas que sean iguales en todo el proyecto, lo cual es una condición para cumplir con el tiempo de suministro propuesto, de lo contrario el tiempo de ejecución será mayor.
            7.6 Los precios de esta cotización estarán vigentes siempre que la TRM no varíe más o menos el 10% del cambio vigente a la fecha de la misma cotización; y hasta máximo 1 año después de firmado el contrato.
            7.7 Los herrajes y accesorios incluidos en la cotización son de línea aprobados por sistema.  Cualquier cambio en los mismos, requiere pruebas de funcionamiento, revisión en costos y tiempos de entrega diferentes a los establecidos en las condiciones\n\n
            8.    NOTAS:
            NO incluye personal para realizar aseo (ambientalista) en obra. En caso de que la obra contractualmente lo requiera, deberá cotizarse como valor adicional.
            Ventanar NO autoriza descuentos por rubros como aseo, vigilancia y prima de pólizas, ni autoriza adherirse a programas de mitigación de riesgo o pólizas matriz.
            El contratante deberá suministrar y/o adecuar un lugar limpio y seco para el almacenamiento de material, equipo, herramienta y  un lugar adecuado para el cambio del personal
            La cotización _NO_ incluye limpieza final de la ventaneria; de llegar a requerirse este servicio será cotizado en forma independiente; Ventanar se encargará de mantener ordenadas y aseadas sus zonas de trabajo y depositar los residuos generados por sus actividades en un sitio que la obra disponga, no mayor a 50 m del lugar de trabajo. La evacuación de dichos residuos estará a cargo del contratante sin que esto implique la autorización para efectuar descuentos por este concepto. 
            Nota: Aseo general de fachadas, ventaneria y puerta NO INCLUIDO, Solo se incluye el retiro de película polymask de vidrio y perfilería y retiro de exceso de silicona.
            .   La presente cotización __NO__  INCLUYE   CONTENEDOR
            .   La presente cotización __NO__  INCLUYE   BAÑO PORTATIL
            .   Incluyen trasiegos horizontales y verticales del material.
            ·    La cotización NO incluye certificado de disposición final de residuos.
            ·    La cotización SI Incluye los andamios para la instalación, NO incluye los anclajes para andamio colgante (de ser necesarios). 
            ·    No se incluye ensayos de materiales, NO se incluyen elementos no especificados en la cotización.

            * Atención!!!:
            Los elementos detallados en esta cotización son de propiedad de VENTANAR S.A.S mientras NO hayan sido pagados en su totalidad.
            Abstenerse de realizar pagos en efectivo directamente al personal de la empresa, éstos deben realizarse únicamente en consignaciones a las cuentas bancarias de la compañía que se estipulan en las cuentas de cobro y/ o facturas.
            En los eventos en que existe invitación a cotizar con pliego de condiciones y/o términos de referencia los términos de garantía serán ajustados dependiendo de cada documento.\n\n"
        ];
        // CREACION DEL EXCEL//

        try {
            $spreadsheet = new Spreadsheet();
            $spreadsheet->removeSheetByIndex(0);
            $sheet = $spreadsheet->createSheet()->setTitle("cotizacion");
    
            //FORMATO DE CELDAS Y ESTILOS//
            $sheet->mergeCells("D2:I2");
            $sheet->mergeCells("D3:I3");
            $sheet->mergeCells("D4:I4");
            $sheet->mergeCells("B2:C3");
            $sheet->mergeCells("B6:K6");
            $sheet->mergeCells("B7:K7");
            $sheet->mergeCells("C8:D8");
            $sheet->mergeCells("F8:I8");
            $sheet->mergeCells("B9:C9");
            $sheet->mergeCells("D9:G9");
            $sheet->mergeCells("I9:K9");
            $sheet->mergeCells("B11:K11");
    
            $sheet->getRowDimension("2")->setRowHeight(25);
            $sheet->getRowDimension("3")->setRowHeight(35);
            $sheet->getRowDimension("4")->setRowHeight(20);
            $sheet->getRowDimension("6")->setRowHeight(25);
            $sheet->getRowDimension("7")->setRowHeight(25);
            $sheet->getRowDimension("8")->setRowHeight(25);
            $sheet->getRowDimension("9")->setRowHeight(25);
            $sheet->getRowDimension("11")->setRowHeight(25);
            $sheet->getRowDimension("13")->setRowHeight(20);
    
            $formatoMoneda = '_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)';
    
            $styleArray = [
                'borders' => [
                    'bottom' => [
                        'borderStyle' => Border::BORDER_DOUBLE,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ]; 
    
            $rango = 'B2:K4';
    
            //CONSTRUCCION DEL EXCEL//
            // imagen 
            // if (app()->environment('local')) {
                $logoPath = public_path('build/images/ventanar_logo_2.png');
            // } else {
            //     file_put_contents(
            //         $logoPath,
            //         file_get_contents('https://skala.sodeker.com/build/images/ventanar_logo_2.png')
            //     );
            // }
            $drawing = new Drawing();
            $drawing->setName('Logo Ventanar');
            $drawing->setDescription('Logo Ventanar');
            $drawing->setPath($logoPath);
            $drawing->setHeight(50);
            $drawing->setWorksheet($sheet);
            $cell = $sheet->getCell('B2');
            $coordinate = $cell->getCoordinate();
            $drawing->setCoordinates($coordinate);
            $drawing->setOffsetX(20); 
            $drawing->setOffsetY(10);
    
            // encabezado y totales
            $sheet->setCellValue("D2", "Ventanar S.A.S.");
            $sheet->setCellValue("B4", "Código:");
            $sheet->setCellValue("C4", $datosEncabezado['numero_cotizacion']);
            $sheet->setCellValue("D4", "PROPUESTA DE PRESUPUESTO");
            $sheet->setCellValue("J4", "Fecha:");
            $sheet->setCellValue("K4", $datosEncabezado['fecha']);
            $sheet->setCellValue("D3", "PLANTA DE PRODUCCION PRINCIPAL - GIRON - Cra 17 No 59-51 Int. 2 PBX (7) 6898007\nOFICINAS DE BOGOTÁ - Av Cra 68 # 75ª-50, Torre Ofiespacios del CC Metropolis, Oficina 427");
            $sheet->setCellValue("B6", "COTIZACIÓN PROYECTO: " . $datosEncabezado['nombre_cotizacion_proyecto']);
            $sheet->setCellValue("B7", "Número Cotización: " . $datosEncabezado['numero_cotizacion']);
            $sheet->setCellValue("B8", "Cliente:");
            $sheet->setCellValue("C8", $datosEncabezado['cliente']);
            $sheet->setCellValue("E8", "Email:");
            $sheet->setCellValue("F8", $datosEncabezado['email']);
            $sheet->setCellValue("J8", "Tel:");
            $sheet->setCellValue("K8", $datosEncabezado['telefono']);
            $sheet->setCellValue("B9", "Dirección:");
            $sheet->setCellValue("D9", $datosEncabezado['direccion']);
            $sheet->setCellValue("H9", "Ciudad:");
            $sheet->setCellValue("I9", $datosEncabezado['ciudad']);
            $sheet->setCellValue("B11", "Consolidado de carpintería en aluminio con acabado: " . $datosEncabezado['consolidado']);
            $row = 13;
            $item =1;
            $costo_directo = 0.00;
            $administracion = floatval($datosEncabezado['administracion']);
            $imprevistos = floatval($datosEncabezado['imprevistos']);
            $utilidad = floatval($datosEncabezado['utilidad']);
            $iva_sobre_utilidad = floatval($datosEncabezado['iva_sobre_utilidad']);
            $total_areas = 0.00;
    
            // items de cotizacion 
            foreach ($datosItems as $dato) {
    
                // ESTILOS 
                $sheet->getRowDimension($row)->setRowHeight(20);
    
                $row_sub1 = $row + 1;
                $row_sub2 = $row + 2;
                $row_sub3 = $row + 3;
                $row_sub4 = $row + 4;
                $row_sub5 = $row + 5;
                $row_sub6 = $row + 6;
    
                $sheet->mergeCells("F". $row . ":H" . $row);
                $sheet->mergeCells("J". $row . ":K" . $row);
                $sheet->mergeCells("B". $row_sub1 . ":C" . $row_sub1);
                $sheet->mergeCells("G". $row_sub1 . ":H" . $row_sub1);
                $sheet->mergeCells("B". $row_sub2 . ":C" . $row_sub2);
                $sheet->mergeCells("G". $row_sub2 . ":H" . $row_sub2);
                $sheet->mergeCells("B". $row_sub3 . ":C" . $row_sub3);
                $sheet->mergeCells("D". $row_sub3 . ":K" . $row_sub3);
                $sheet->mergeCells("B". $row_sub4 . ":K" . $row_sub4);
    
                $sheet->getStyle("B$row_sub5:K$row_sub5")->applyFromArray($styleArray);
    
                // estilos para la fila de notas 
                $lineas = substr_count($dato['nota'], "\n") + 1; 
                $altoBase = 20;
                $sheet->getRowDimension($row_sub4)->setRowHeight($lineas * $altoBase);
                $sheet->getStyle("B" . $row_sub4)
                ->getAlignment()
                ->setWrapText(true)->setVertical(Alignment::VERTICAL_TOP);
                $sheet->getStyle("K" . $row_sub1)
                    ->getNumberFormat()
                    ->setFormatCode('0.00');
    
                $sheet->getRowDimension($row_sub1)->setRowHeight(20);
                $sheet->getRowDimension($row_sub2)->setRowHeight(20);
                $sheet->getRowDimension($row_sub3)->setRowHeight(20); 
    
                $sheet->getStyle("B" . ($row+1) . ":F" . ($row+2))
                ->applyFromArray([
                    'borders' => [
                        'outline' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                    ],
                ]);
    
                $sheet->getStyle("G" . ($row+1) . ":I" . ($row+2))
                ->applyFromArray([
                    'borders' => [
                        'outline' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                    ],
                ]);
    
                $sheet->getStyle("J" . ($row+1) . ":K" . ($row+2))
                ->applyFromArray([
                    'borders' => [
                        'outline' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                    ],
                ]);
    
                foreach (range($row, $row + 4) as $r) {
                    if ($r == $row+1 || $r == $row+2) {
                        continue;
                    }
    
                    foreach (["B","C","D","E","F","G","H","I","J","K"] as $col) {
                        $sheet->getStyle($col . $r)->getBorders()->getAllBorders()
                            ->setBorderStyle(Border::BORDER_THIN);
                        $sheet->getStyle($col . $r)->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    }
                }
    
                $sheet->getStyle("C" . $row . ":D" . $row)->applyFromArray([
                    'borders' => [
                        'outline' => ['borderStyle' => Border::BORDER_THIN],
                        'inside'  => ['borderStyle' => Border::BORDER_NONE],
                    ],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);
    
                $sheet->getStyle("E" . $row . ":H" . $row)->applyFromArray([
                    'borders' => [
                        'outline' => ['borderStyle' => Border::BORDER_THIN],
                        'inside'  => ['borderStyle' => Border::BORDER_NONE],
                    ],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);
    
                $sheet->getStyle("I" . $row . ":J" . $row)->applyFromArray([
                    'borders' => [
                        'outline' => ['borderStyle' => Border::BORDER_THIN],
                        'inside'  => ['borderStyle' => Border::BORDER_NONE],
                    ],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);
    
                $sheet->getStyle("B" . ($row+3) . ":K" . ($row+3))->applyFromArray([
                    'borders' => [
                        'outline' => ['borderStyle' => Border::BORDER_THIN],
                        'inside'  => ['borderStyle' => Border::BORDER_NONE],
                    ],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);
    
                $celdasMoneda = [
                    "D{$row_sub3}",
                    "I{$row_sub1}",
                    "I{$row_sub2}",
                    "K{$row_sub2}",
                ];
    
                foreach ($celdasMoneda as $cell) {
                    $sheet->getStyle($cell)
                    ->getNumberFormat()
                    ->setFormatCode($formatoMoneda);
                }
    
                // VALORES 
                $cantidad = 0;
                $valor_total_unit = 0.00;
                $valor_total = 0.00;
                $cantidad = (int) $dato['cantidad'];
                $precio_unitario = (float) $dato['precio_unitario'];
                $area = (float) str_replace(',', '.', $dato['area']);
                $total_areas += $area;
                $precio_total = $cantidad * $precio_unitario;
                $precio_mt2 = $area > 0 ? $precio_total / $area : 0;
                $costo_directo += $precio_total;
                $valorArea = (float) $dato['area'];
    
                if ($tipoExportable == 'suministros') {
                    $valor_precioM2 = $dato['precio_mt2']*0.9;
                    $sheet->setCellValue("K" . $row_sub2, $valor_precioM2);
                    $valor_precio_total = $valorArea * $valor_precioM2;
                    $sheet->setCellValue("I" . $row_sub2, $valor_precio_total);
                    $costoDirecto += $valor_precio_total;
                    $valor_precio_unitario = $valor_precio_total / $dato['cantidad'];
                    $sheet->setCellValue("I" . $row_sub1, $valor_precio_unitario);
    
                };
                if ($tipoExportable == 'instalacion') {
                    $valor_precioM2 = $dato['precio_mt2']*0.098233449;
                    $sheet->setCellValue("K" . $row_sub2, $valor_precioM2);
                    $valor_precio_total = $valorArea * $valor_precioM2;
                    $sheet->setCellValue("I" . $row_sub2, $valor_precio_total);
                    $costoDirecto += $valor_precio_total;
                    $valor_precio_unitario = $valor_precio_total / $dato['cantidad'];
                    $sheet->setCellValue("I" . $row_sub1, $valor_precio_unitario);
    
                };
                if ($tipoExportable == 'general') {
                    $sheet->setCellValue("K" . $row_sub2, $dato['precio_mt2']);
                    $sheet->setCellValue("I" . $row_sub2, $dato['precio_total']);
                    $sheet->setCellValue("I" . $row_sub1, $dato['precio_unitario']);
    
                }
    
                $sheet->setCellValue("B" . $row, "Item: " . $item);
                $sheet->setCellValue("C" . $row, "Tipo:");
                $sheet->setCellValue("D" . $row, $dato['tipo']);
                $sheet->setCellValue("E" . $row, "Serie:");
                $sheet->setCellValue("F" . $row, $dato['serie']);
                $sheet->setCellValue("I" . $row, "Ubicación:");
                $sheet->setCellValue("J" . $row, $dato['ubicacion']);
                $sheet->setCellValue("B" . $row_sub1, "Largo:");
                $sheet->setCellValue("D" . $row_sub1, $dato['largo']);
                $sheet->setCellValue("E" . $row_sub1, "Alto:");
                $sheet->setCellValue("F" . $row_sub1, $dato['alto']);
                $sheet->setCellValue("G" . $row_sub1, "Precio Unit:");
    
                $sheet->setCellValue("B" . $row_sub2, "Cantidad:");
                $sheet->setCellValue("D" . $row_sub2, $dato['cantidad']);
                $sheet->setCellValue("E" . $row_sub2, "Área:");
                $sheet->setCellValue("F" . $row_sub2, $valorArea);
                $sheet->getStyle("F" . $row_sub2)->getNumberFormat()->setFormatCode('0.00');
                $sheet->setCellValue("G" . $row_sub2, "Precio Total:");
    
                $sheet->setCellValue("J" . $row_sub2, "Precio $/m2:");
    
                $sheet->setCellValue("B" . $row_sub3, "Vidrio:");
                $sheet->setCellValue("D" . $row_sub3, $dato['vidrio']);
                $sheet->setCellValue("B" . $row_sub4, $dato['nota']);
    
                $sheet->getStyle("B$row:K$row")->applyFromArray([
                    "font" => ["bold" => true, "size" => 12,],
                    "alignment" => [
                        "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                    "fill" => [
                        "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        "startColor" => ["rgb" => "D9E1F2"],
                    ],
                ]);
                $sheet->getStyle("B$row_sub1:K$row_sub1")->applyFromArray([
                    "alignment" => [
                        "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);
                $sheet->getStyle("B$row_sub2:K$row_sub2")->applyFromArray([
                    "alignment" => [
                        "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);
                $sheet->getStyle("B$row_sub3:K$row_sub3")->applyFromArray([
                    "alignment" => [
                        "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);
                $sheet->getStyle("B$row_sub5:K$row_sub5")->applyFromArray([
                    "alignment" => [
                        "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);
    
                $sheet->getStyle("B$row:K$row")->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                    "alignment" => [
                        "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                    "fill" => [
                        "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        "startColor" => ["rgb" => "d9d9d9"],
                    ],
                ]);
    
                $sheet->getStyle("B".$row_sub1)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                ]);
                $sheet->getStyle("B".$row_sub2)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                ]);
                $sheet->getStyle("B".$row_sub3)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                ]);
                $sheet->getStyle("E".$row_sub1)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                ]);
                $sheet->getStyle("G".$row_sub1)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                ]);
                $sheet->getStyle("G".$row_sub2)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                ]);
                $sheet->getStyle("J".$row_sub2)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                ]);
                $sheet->getStyle("E".$row_sub2)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                ]);
                $sheet->getStyle("H".$row_sub1)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                ]);
                $sheet->getStyle("J".$row_sub1)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12],
                ]);
            
    
                $row = $row + 6;
                $item ++;
                $row++;
            }
                $valor_administracion = $costo_directo * ($administracion / 100);
                $valor_imprevistos = $costo_directo * ($imprevistos / 100);
                $valor_utilidad = $costo_directo * ($utilidad / 100);
                $valor_iva_utilidad = $valor_utilidad * ($iva_sobre_utilidad / 100);
    
                $total_cotizacion = $costo_directo + $valor_administracion + $valor_imprevistos + $valor_utilidad + $valor_iva_utilidad;
    
    
                $row_sub1 = $row + 1;
                $row_sub2 = $row + 2;
                $row_sub3 = $row + 3;
                $row_sub4 = $row + 4;
                $row_sub5 = $row + 5;
                $row_sub6 = $row + 6;
                $row_sub7 = $row + 7;
                $row_sub8 = $row + 8;
                $row_sub9 = $row + 10;
                $row_sub10 = $row + 12;
                $row_sub11 = $row + 13;
                $row_borde_texto = $row + 8;
                // $row_sub6 = $row + 6;
                
                $sheet->mergeCells("B". $row . ":G" . $row);
                $sheet->mergeCells("J". $row . ":K" . $row);
                $sheet->mergeCells("J". $row_sub1 . ":K" . $row_sub1);
                $sheet->mergeCells("J". $row_sub2 . ":K" . $row_sub2);
                $sheet->mergeCells("B". $row_sub2 . ":C" . $row_sub2);
                $sheet->mergeCells("J". $row_sub3 . ":K" . $row_sub3);
                $sheet->mergeCells("J". $row_sub4 . ":K" . $row_sub4);
                $sheet->mergeCells("J". $row_sub6 . ":K" . $row_sub6);
    
                $sheet->setCellValue("B" . $row, "NOTA: Los precios unitarios NO INCLUYEN AIU ni IVA");
    
                if ($tipoExportable == 'suministros' ) {
                    $sheet->mergeCells("I". $row_sub5 . ":K" . $row_sub5);
    
                    $porcentaje = intval($datosEncabezado['porcentaje_descuento'] ?? 0);
                    $descuento  = $datosEncabezado['descuento'] ?? 0;
                    
                    $sheet->setCellValue("H" . $row, "Costo Directo:");
                        // si la cotizacion trae descuento
                    if ($porcentaje != 0) {
    
                        // se calcula el total del descuento por el porcentaje 
                        $total_descuento = $costoDirecto * ($porcentaje / 100);
                        // se resta con el costo directo para calcular subtotal
                        $subTotal = $costoDirecto - $total_descuento;
    
                        // se calcula el nuevo valor del total iva con el subtotal
                        $valor_iva = $subTotal * 0.19;
    
                        // se calcula el nuevo valor del costo total
                        $costo_total = $subTotal + $valor_iva;
    
                        $sheet->setCellValue("H" . $row_sub1, "Descuento:");
                        $sheet->setCellValue("I" . $row_sub1, $porcentaje . "%");
                        $sheet->setCellValue("J" . $row_sub1, $total_descuento);
    
                        $sheet->setCellValue("H" . $row_sub2, "Sub Total:");
                        $sheet->setCellValue("J" . $row_sub2, $subTotal);
    
                        $sheet->setCellValue("J" . $row, $costoDirecto);
                        $sheet->setCellValue("H" . $row_sub3, "Iva Pleno:");
                        $sheet->setCellValue("I" . $row_sub3, intval($datosEncabezado['porcentaje_iva'] ?? 0) . "%");
                        $sheet->setCellValue("J" . $row_sub3, $valor_iva);
    
                        // se muestra el costo total en la tabla
                        $sheet->setCellValue("H" . $row_sub5, "TOTAL:");
                        $sheet->setCellValue("I" . $row_sub5, $costo_total);
                    }else{
    
                        // se calcula el iva 
                        $valor_iva = $costoDirecto * 0.19;
    
                        // se suma el costo directo con el total iva
                        $costo_total = $costoDirecto + $valor_iva;
    
                        // se muestra el total del iva en la tabla 
                        $sheet->setCellValue("J" . $row, $costoDirecto);
                        $sheet->setCellValue("H" . $row_sub3, "Iva Pleno:");
                        $sheet->setCellValue("I" . $row_sub3, intval($datosEncabezado['porcentaje_iva'] ?? 0) . "%");
                        $sheet->setCellValue("J" . $row_sub3, $valor_iva);
    
                        // se muestra el costo total en la tabla
                        $sheet->setCellValue("H" . $row_sub5, "TOTAL:");
                        $sheet->setCellValue("I" . $row_sub5, $costo_total);
    
                        $sheet->setCellValue("B" . $row_sub2, "Área total de las estructuras:");
                        $sheet->setCellValue("D" . $row_sub2, $datosEncabezado['total_areas']);
                    }
    
                    
                    $sheet->setCellValue("B" . $row_sub2, "Área total de las estructuras:");
                    $sheet->setCellValue("D" . $row_sub2, $datosEncabezado['total_areas']);
    
    
                    if ($datosAdicionales->isEmpty()) {
                        $row_texto = $row_borde_texto;
                    } else {
                        $sheet->mergeCells("J". $row_sub7 . ":K" . $row_sub7);
                        $sheet->mergeCells("B". $row_sub7 . ":G" . $row_sub7);
                        $sheet->mergeCells("H". $row_sub7 . ":I" . $row_sub7);
                        $sheet->setCellValue("B" . $row_sub7, "ADICIONALES OPCIONALES: ");
                        $sheet->setCellValue("H" . $row_sub7, "PRECIO");
                        $sheet->getRowDimension($row_sub7)->setRowHeight(20);
                    
                        $sheet->getStyle("B$row_sub7:K$row_sub7")->applyFromArray([
                        "alignment" => [
                            "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        ],
                        'font' => ['bold' => true, 'size' => 12],
                        ]);
    
                        $sheet
                            ->getStyle("B{$row_sub7}:K{$row_sub7}")
                            ->getBorders()
                            ->getAllBorders()
                            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    
                        $startRow = $row_sub8;
    
                        foreach ($datosAdicionales as $dato) {
                            $sheet->mergeCells("B{$row_sub8}:G{$row_sub8}");
                            $sheet->mergeCells("H{$row_sub8}:I{$row_sub8}");
                            $sheet->mergeCells("J{$row_sub8}:K{$row_sub8}");
    
                            // Valores
                            $sheet->setCellValue("B{$row_sub8}", $dato->descripcion);
                            $sheet->setCellValue("H{$row_sub8}", $dato->precio);
                            $sheet->setCellValue("J{$row_sub8}", $dato->total_adicional);
    
                            // Formatos numéricos
                            $sheet->getStyle("H{$row_sub8}")
                                ->getNumberFormat()
                                ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                            $sheet->getStyle("J{$row_sub8}")
                                ->getNumberFormat()
                                ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                                
    
                            $sheet->getStyle("B$row_sub8:K$row_sub8")->applyFromArray([
                                "alignment" => [
                                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                                ],
                                'font' => ['bold' => true, 'size' => 12],
                                'borders' => [
                                    'outline' => [
                                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                    ],
                                ],
                            ]);
                            $sheet->getRowDimension($row_sub8)->setRowHeight(20);
    
                            $total_global_adicionales += $dato->total_adicional;
                            $row_sub8++; 
                        }
                        $row_texto = $row_sub8 +3;
                        $totalConAdicion = $total_global_adicionales + $datosEncabezado['costo_total'];
                        $endRow = $row_sub8 - 1;
                        if ($endRow >= $startRow) {
                            $outlineThin = [
                                'borders' => [
                                    'outline' => [
                                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                    ],
                                ],
                            ];
    
                            $sheet->getStyle("B{$startRow}:G{$endRow}")->applyFromArray($outlineThin);
                            $sheet->getStyle("H{$startRow}:I{$endRow}")->applyFromArray($outlineThin);
                            $sheet->getStyle("J{$startRow}:K{$endRow}")->applyFromArray($outlineThin);
                        };
    
                        $row_sub12 = $row_sub8;
                        $row_borde = $row_sub12 +1;
                        $sheet->getStyle("B$row_borde:K$row_borde")->applyFromArray($styleArray);
    
                        $row_texto = $row_sub12 +3;
                        $sheet->mergeCells("B{$row_sub12}:G{$row_sub12}");
                        $sheet->mergeCells("H{$row_sub12}:K{$row_sub12}");
                        $sheet->getRowDimension($row_sub8)->setRowHeight(20);
                        $sheet->getRowDimension($row_sub12)->setRowHeight(20);
                        $sheet->setCellValue("B" . $row_sub12, "TOTAL + ADICIONALES:");
                        $sheet->setCellValue("H" . $row_sub12, $totalConAdicion);
                        $sheet->getStyle("H" . $row_sub12)
                        ->getNumberFormat()
                        ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                        $sheet->getStyle("B$row_sub12:K$row_sub12")->applyFromArray([
                            "font" => ["bold" => true, "size" => 12,],
                            "alignment" => [
                                "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                            ],
                            'borders' => [
                                'outline' => [
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                ],
                            ],
                            "fill" => [
                                "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                "startColor" => ["rgb" => "D9E1F2"],
                            ],
                        ]);
                    }
    
                    $sheet->getStyle("D" . $row_sub2)
                    ->getNumberFormat()
                    ->setFormatCode('0.00');
    
                    $sheet->getStyle("I" . $row_sub5)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
    
                    $sheet->getStyle("H$row_sub5:K$row_sub5")->applyFromArray([
                        "font" => ["bold" => true, "size" => 12,],
                        "alignment" => [
                            "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        ],
                        "fill" => [
                            "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            "startColor" => ["rgb" => "D9E1F2"],
                        ],
                        'borders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                    ]);
    
                    $sheet->getStyle("H$row:K$row_sub3")->applyFromArray([
                        "font" => ["bold" => true, "size" => 12,],
                        'borders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                    ]);
    
                    $sheet->getRowDimension($row_sub5)->setRowHeight(20);
    
                }
                if ($datosEncabezado['tipo_iva'] == 1 && $tipoExportable == 'general') {
                    $sheet->mergeCells("I". $row_sub5 . ":K" . $row_sub5);
    
                    $porcentaje = intval($datosEncabezado['porcentaje_descuento'] ?? 0);
                    $descuento  = $datosEncabezado['descuento'] ?? 0;
                    
                    $sheet->setCellValue("H" . $row, "Costo Directo:");
    
                    $sheet->setCellValue("J" . $row, $datosEncabezado['costo_directo']);
                    $sheet->setCellValue("H" . $row_sub3, "Iva Pleno:");
                    $sheet->setCellValue("I" . $row_sub3, intval($datosEncabezado['porcentaje_iva'] ?? 0) . "%");
                    $sheet->setCellValue("J" . $row_sub3, $datosEncabezado['valor_iva'] ?? 0);
    
                    $sheet->setCellValue("H" . $row_sub5, "TOTAL:");
                    $sheet->setCellValue("I" . $row_sub5, $datosEncabezado['costo_total']);
    
                    if ($porcentaje != 0 || $descuento != 0) {
                        $sheet->setCellValue("H" . $row_sub1, "Descuento:");
                        $sheet->setCellValue("I" . $row_sub1, $porcentaje . "%");
                        $sheet->setCellValue("J" . $row_sub1, $descuento);
    
                        $sheet->setCellValue("H" . $row_sub2, "Sub Total:");
                        $sheet->setCellValue("J" . $row_sub2, $datosEncabezado['sub_total_1'] ?? 0);
                    }
    
                    $sheet->setCellValue("B" . $row_sub2, "Área total de las estructuras:");
                    $sheet->setCellValue("D" . $row_sub2, $datosEncabezado['total_areas']);
    
                    if ($datosAdicionales->isEmpty()) {
                        $row_texto = $row_borde_texto;
                    } else {
                        $sheet->mergeCells("J". $row_sub7 . ":K" . $row_sub7);
                        $sheet->mergeCells("B". $row_sub7 . ":G" . $row_sub7);
                        $sheet->mergeCells("H". $row_sub7 . ":I" . $row_sub7);
                        $sheet->setCellValue("B" . $row_sub7, "ADICIONALES OPCIONALES: ");
                        $sheet->setCellValue("H" . $row_sub7, "PRECIO");
                        $sheet->getRowDimension($row_sub7)->setRowHeight(20);
                    
                        $sheet->getStyle("B$row_sub7:K$row_sub7")->applyFromArray([
                        "alignment" => [
                            "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        ],
                        'font' => ['bold' => true, 'size' => 12],
                        ]);
    
                        $sheet
                            ->getStyle("B{$row_sub7}:K{$row_sub7}")
                            ->getBorders()
                            ->getAllBorders()
                            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    
                        $startRow = $row_sub8;
    
                        foreach ($datosAdicionales as $dato) {
                            $sheet->mergeCells("B{$row_sub8}:G{$row_sub8}");
                            $sheet->mergeCells("H{$row_sub8}:I{$row_sub8}");
                            $sheet->mergeCells("J{$row_sub8}:K{$row_sub8}");
    
                            // Valores
                            $sheet->setCellValue("B{$row_sub8}", $dato->descripcion);
                            $sheet->setCellValue("H{$row_sub8}", $dato->precio);
                            $sheet->setCellValue("J{$row_sub8}", $dato->total_adicional);
    
                            // Formatos numéricos
                            $sheet->getStyle("H{$row_sub8}")
                                ->getNumberFormat()
                                ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                            $sheet->getStyle("J{$row_sub8}")
                                ->getNumberFormat()
                                ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                                
    
                            $sheet->getStyle("B$row_sub8:K$row_sub8")->applyFromArray([
                                "alignment" => [
                                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                                ],
                                'font' => ['bold' => true, 'size' => 12],
                                'borders' => [
                                    'outline' => [
                                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                    ],
                                ],
                            ]);
                            $sheet->getRowDimension($row_sub8)->setRowHeight(20);
    
                            $total_global_adicionales += $dato->total_adicional;
                            $row_sub8++; 
                        }
                        $row_texto = $row_sub8 +3;
                        $totalConAdicion = $total_global_adicionales + $datosEncabezado['costo_total'];
                        $endRow = $row_sub8 - 1;
                        if ($endRow >= $startRow) {
                            $outlineThin = [
                                'borders' => [
                                    'outline' => [
                                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                    ],
                                ],
                            ];
    
                            $sheet->getStyle("B{$startRow}:G{$endRow}")->applyFromArray($outlineThin);
                            $sheet->getStyle("H{$startRow}:I{$endRow}")->applyFromArray($outlineThin);
                            $sheet->getStyle("J{$startRow}:K{$endRow}")->applyFromArray($outlineThin);
                        };
    
                        $row_sub12 = $row_sub8;
                        $row_borde = $row_sub12 +1;
                        $sheet->getStyle("B$row_borde:K$row_borde")->applyFromArray($styleArray);
    
                        $row_texto = $row_sub12 +3;
                        $sheet->mergeCells("B{$row_sub12}:G{$row_sub12}");
                        $sheet->mergeCells("H{$row_sub12}:K{$row_sub12}");
                        $sheet->getRowDimension($row_sub8)->setRowHeight(20);
                        $sheet->getRowDimension($row_sub12)->setRowHeight(20);
                        $sheet->setCellValue("B" . $row_sub12, "TOTAL + ADICIONALES:");
                        $sheet->setCellValue("H" . $row_sub12, $totalConAdicion);
                        $sheet->getStyle("H" . $row_sub12)
                        ->getNumberFormat()
                        ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                        $sheet->getStyle("B$row_sub12:K$row_sub12")->applyFromArray([
                            "font" => ["bold" => true, "size" => 12,],
                            "alignment" => [
                                "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                            ],
                            'borders' => [
                                'outline' => [
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                ],
                            ],
                            "fill" => [
                                "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                "startColor" => ["rgb" => "D9E1F2"],
                            ],
                        ]);
                    }
    
                    $sheet->getStyle("D" . $row_sub2)
                    ->getNumberFormat()
                    ->setFormatCode('0.00');
    
                    $sheet->getStyle("I" . $row_sub5)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
    
                    $sheet->getStyle("H$row_sub5:K$row_sub5")->applyFromArray([
                        "font" => ["bold" => true, "size" => 12,],
                        "alignment" => [
                            "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        ],
                        "fill" => [
                            "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            "startColor" => ["rgb" => "D9E1F2"],
                        ],
                        'borders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                    ]);
    
                    $sheet->getStyle("H$row:K$row_sub3")->applyFromArray([
                        "font" => ["bold" => true, "size" => 12,],
                        'borders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                    ]);
    
                    $sheet->getRowDimension($row_sub5)->setRowHeight(20);
                } 
                if ($tipoExportable == 'instalacion' ) { 
                    $sheet->mergeCells("B". $row_sub10 . ":G" . $row_sub10);
                    $sheet->mergeCells("H". $row_sub10 . ":I" . $row_sub10);
                    $sheet->mergeCells("J". $row_sub10 . ":K" . $row_sub10);
                    $sheet->mergeCells("J". $row_sub7 . ":K" . $row_sub7);
                    $sheet->mergeCells("J". $row_sub5 . ":K" . $row_sub5);
                    
                    // Caso tipo IVA 2 -> mostrar todo
                    $sheet->setCellValue("H" . $row, "Costo Directo:");
                    
    
                    $porcentaje = intval($datosEncabezado['porcentaje_descuento'] ?? 0);
                    $descuento  = $datosEncabezado['descuento'] ?? 0;
    
                    if ($porcentaje != 0) {
    
                        // se calcula el total del descuento por el porcentaje 
                        $total_descuento = $costoDirecto * ($porcentaje / 100);
                        // se resta con el costo directo para calcular subtotal
                        $subTotal = $costoDirecto - $total_descuento;
    
                        // se calcula el nuevo valor del costo total
                        $sheet->setCellValue("J" . $row, $costoDirecto);
    
                        $sheet->setCellValue("H" . $row_sub1, "Descuento:");
                        $sheet->setCellValue("I" . $row_sub1, $porcentaje . "%");
                        $sheet->setCellValue("J" . $row_sub1, $total_descuento);
    
                        $sheet->setCellValue("H" . $row_sub2, "Sub Total:");
                        $sheet->setCellValue("J" . $row_sub2, $subTotal);
    
                        $costoAdministracion = $subTotal * (12 / 100);
                        $sheet->setCellValue("I" . $row_sub3, 12 . "%");
                        $sheet->setCellValue("J" . $row_sub3, $costoAdministracion);
    
                        $costoImprevistos = $subTotal * ( 2 / 100);
                        $sheet->setCellValue("I" . $row_sub4, 2 . "%");
                        $sheet->setCellValue("J" . $row_sub4, $costoImprevistos);
    
                        $costoUtilidad = $subTotal * (6 / 100);
                        $sheet->setCellValue("I" . $row_sub5, 6 . "%");
                        $sheet->setCellValue("J" . $row_sub5, $costoUtilidad);
    
    
                        $subTotal2 = $subTotal + $costoAdministracion + $costoImprevistos + $costoUtilidad;
                        $sheet->setCellValue("J" . $row_sub6, $subTotal2); 
    
                        $ivaUtilidad = $costoUtilidad * 0.19;
                        $sheet->setCellValue("J" . $row_sub7, $ivaUtilidad);
    
                        $costo_total = $subTotal2 + $ivaUtilidad;
                        $sheet->setCellValue("I" . $row_sub9, $costo_total);
                    }else{
    
                        $costoAdministracion = $costoDirecto * (12 / 100);
                        $sheet->setCellValue("I" . $row_sub3, 12 . "%");
                        $sheet->setCellValue("J" . $row_sub3, $costoAdministracion);
    
                        $costoImprevistos = $costoDirecto * ( 2 / 100);
                        $sheet->setCellValue("I" . $row_sub4, 2 . "%");
                        $sheet->setCellValue("J" . $row_sub4, $costoImprevistos);
    
                        $costoUtilidad = $costoDirecto * (6 / 100);
                        $sheet->setCellValue("I" . $row_sub5, 6 . "%");
                        $sheet->setCellValue("J" . $row_sub5, $costoUtilidad);
    
                        $sheet->setCellValue("J" . $row, $costoDirecto);
                        $subTotal2 = $costoDirecto + $costoAdministracion + $costoImprevistos + $costoUtilidad;
                        $sheet->setCellValue("J" . $row_sub6, $subTotal2); 
    
                        $ivaUtilidad = $costoUtilidad * 0.19;
                        $sheet->setCellValue("J" . $row_sub7, $ivaUtilidad);
    
                        $costo_total = $subTotal2 + $ivaUtilidad;
                        $sheet->setCellValue("I" . $row_sub9, $costo_total);
                    }
    
                    $sheet->setCellValue("H" . $row_sub3, "Administración:");
    
                    $sheet->setCellValue("H" . $row_sub4, "Imprevistos:");
    
                    $sheet->setCellValue("H" . $row_sub5, "Utilidad:");
    
                    $sheet->setCellValue("H" . $row_sub6, "Subtotal:");
    
                    $sheet->setCellValue("B" . $row_sub2, "Área total de las estructuras:");
                    $sheet->setCellValue("D" . $row_sub2, $datosEncabezado['total_areas']);
    
                    $sheet->getStyle("D" . $row_sub2)
                        ->getNumberFormat()
                        ->setFormatCode('0.00');
    
                    $sheet->setCellValue("H" . $row_sub7, "Iva sobre Utilidad:");
                    $sheet->setCellValue("I" . $row_sub7, intval($datosEncabezado['iva_sobre_utilidad'] ?? 0) . "%");
    
                    $sheet->setCellValue("H" . $row_sub9, "TOTAL:");
    
                    $sheet->getStyle("I{$row_sub9}")
                        ->getNumberFormat()
                        ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
    
                    $sheet->getStyle("H$row:K$row_sub7")->applyFromArray([
                        "font" => ["bold" => true, "size" => 12,],
                        'borders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                    ]);
    
                    if ($datosAdicionales->isEmpty()) {
                        $row_texto = $row + 13;
                    } else{
                        $sheet->setCellValue("B" . $row_sub10, "ADICIONALES OPCIONALES: ");
                        $sheet->setCellValue("H" . $row_sub10, "PRECIO");
                        $sheet->getRowDimension($row_sub10)->setRowHeight(20);
    
                        $sheet->getStyle("B$row_sub10:K$row_sub10")->applyFromArray([
                            "alignment" => [
                                "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                            ],
                            'font' => ['bold' => true, 'size' => 12],
                        ]);
                                        $sheet
                        ->getStyle("B{$row_sub10}:K{$row_sub10}")
                        ->getBorders()
                        ->getAllBorders()
                        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    
                        
    
                        foreach ($datosAdicionales as $dato) {
                            // 2) Merges de esa fila
                        $sheet->mergeCells("B{$row_sub11}:G{$row_sub11}");
                        $sheet->mergeCells("H{$row_sub11}:I{$row_sub11}");
                        $sheet->mergeCells("J{$row_sub11}:K{$row_sub11}");
    
                        // Valores
                        $sheet->setCellValue("B{$row_sub11}", $dato->descripcion);
                        $sheet->setCellValue("H{$row_sub11}", $dato->precio);
                        $sheet->setCellValue("J{$row_sub11}", $dato->total_adicional);
    
                        // Formatos numéricos
                        $sheet->getStyle("H{$row_sub11}")
                            ->getNumberFormat()
                            ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                        $sheet->getStyle("J{$row_sub11}")
                            ->getNumberFormat()
                            ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
    
                        $sheet->getStyle("B$row_sub11:K$row_sub11")->applyFromArray([
                            "alignment" => [
                                "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                            ],
                            'font' => ['bold' => true, 'size' => 12],
                        ]);
                        $sheet->getRowDimension($row_sub11)->setRowHeight(20);
    
                        $total_global_adicionales += $dato->total_adicional;
                        $row_sub11++; 
                    }
                                    $startRow = $row_sub11;
                    $totalConAdicion = $total_global_adicionales + $datosEncabezado['costo_total'];
                    $endRow = $row_sub11 - 1;
                    if ($endRow >= $startRow) {
                        $outlineThin = [
                            'borders' => [
                                'outline' => [
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                ],
                            ],
                        ];
    
                        $sheet->getStyle("B{$startRow}:G{$endRow}")->applyFromArray($outlineThin);
                        $sheet->getStyle("H{$startRow}:I{$endRow}")->applyFromArray($outlineThin);
                        $sheet->getStyle("J{$startRow}:K{$endRow}")->applyFromArray($outlineThin);
                    };
    
                    $row_sub12 = $row_sub11;
                    $row_borde = $row_sub12 +1;
                    $sheet->getStyle("B$row_borde:K$row_borde")->applyFromArray($styleArray);
    
                    $row_texto = $row_sub12 +3;
                    $sheet->mergeCells("B{$row_sub12}:G{$row_sub12}");
                    $sheet->mergeCells("H{$row_sub12}:K{$row_sub12}");
                    $sheet->getRowDimension($row_sub11)->setRowHeight(20);
                    $sheet->getRowDimension($row_sub12)->setRowHeight(20);
                    $sheet->setCellValue("B" . $row_sub12, "TOTAL + ADICIONALES:");
                    $sheet->setCellValue("H" . $row_sub12, $totalConAdicion);
                    $sheet->getStyle("H" . $row_sub12)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                    $sheet->getStyle("B$row_sub12:K$row_sub12")->applyFromArray([
                        "font" => ["bold" => true, "size" => 12,],
                        "alignment" => [
                            "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        ],
                        'borders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                        "fill" => [
                            "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            "startColor" => ["rgb" => "D9E1F2"],
                        ],
                    ]);
                                    $sheet->getStyle("J{$row_sub11}")
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
    
                    $sheet->getStyle("I" . $row_sub12)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                    
    
                    };
    
                    $sheet->mergeCells("I". $row_sub9 . ":K" . $row_sub9);
    
                    $sheet->getStyle("H$row_sub9:K$row_sub9")->applyFromArray([
                        "font" => ["bold" => true, "size" => 12,],
                        "alignment" => [
                            "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        ],
                        "fill" => [
                            "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            "startColor" => ["rgb" => "D9E1F2"],
                        ],
                        'borders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                    
                    ]);
    
                    $sheet->getRowDimension($row_sub9)->setRowHeight(20);
    
                    $row_sub9 = $row_sub9 + 2; // Ajustar fila para el total
                }
                if ($datosEncabezado['tipo_iva'] == 2 && $tipoExportable == 'general') { 
                    $sheet->mergeCells("B". $row_sub10 . ":G" . $row_sub10);
                    $sheet->mergeCells("H". $row_sub10 . ":I" . $row_sub10);
                    $sheet->mergeCells("J". $row_sub10 . ":K" . $row_sub10);
                    $sheet->mergeCells("J". $row_sub7 . ":K" . $row_sub7);
                    $sheet->mergeCells("J". $row_sub5 . ":K" . $row_sub5);
                    
                    // Caso tipo IVA 2 -> mostrar todo
                    $sheet->setCellValue("H" . $row, "Costo Directo:");
                    $sheet->setCellValue("J" . $row, $datosEncabezado['costo_directo']);
                    
    
                    $porcentaje = intval($datosEncabezado['porcentaje_descuento'] ?? 0);
                    $descuento  = $datosEncabezado['descuento'] ?? 0;
    
                    if ($porcentaje != 0 || $descuento != 0) {
                        $sheet->setCellValue("H" . $row_sub1, "Descuento:");
                        $sheet->setCellValue("I" . $row_sub1, $porcentaje . "%");
                        $sheet->setCellValue("J" . $row_sub1, $descuento);
                        $sheet->setCellValue("H" . $row_sub2, "Sub Total:");
                        $sheet->setCellValue("J" . $row_sub2, $datosEncabezado['sub_total_1'] ?? 0);
                    }
    
    
    
                    $sheet->setCellValue("H" . $row_sub3, "Administración:");
                    $sheet->setCellValue("I" . $row_sub3, intval($datosEncabezado['administracion'] ?? 0) . "%");
                    $sheet->setCellValue("J" . $row_sub3, $datosEncabezado['costo_administracion']);
    
                    $sheet->setCellValue("H" . $row_sub4, "Imprevistos:");
                    $sheet->setCellValue("I" . $row_sub4, intval($datosEncabezado['imprevistos'] ?? 0) . "%");
                    $sheet->setCellValue("J" . $row_sub4, $datosEncabezado['costo_imprevistos']);
    
                    $sheet->setCellValue("B" . $row_sub2, "Área total de las estructuras:");
                    $sheet->setCellValue("D" . $row_sub2, $datosEncabezado['total_areas']);
    
                    $sheet->getStyle("D" . $row_sub2)
                        ->getNumberFormat()
                        ->setFormatCode('0.00');
    
                    $sheet->setCellValue("H" . $row_sub5, "Utilidad:");
                    $sheet->setCellValue("I" . $row_sub5, intval($datosEncabezado['utilidad'] ?? 0) . "%");
                    $sheet->setCellValue("J" . $row_sub5, $datosEncabezado['costo_utilidad']);
    
                    $sheet->setCellValue("H" . $row_sub6, "Subtotal:");
                    $sheet->setCellValue("J" . $row_sub6, $datosEncabezado['sub_total_2']); // idem, valida subtotal real
    
                    $sheet->setCellValue("H" . $row_sub7, "Iva sobre Utilidad:");
                    $sheet->setCellValue("I" . $row_sub7, intval($datosEncabezado['iva_sobre_utilidad'] ?? 0) . "%");
                    $sheet->setCellValue("J" . $row_sub7, $datosEncabezado['costo_sobre_utilidad']);
    
                    $sheet->setCellValue("H" . $row_sub9, "TOTAL:");
                    $sheet->setCellValue("I" . $row_sub9, $datosEncabezado['costo_total']);
    
                    $sheet->getStyle("I{$row_sub9}")
                        ->getNumberFormat()
                        ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
    
                    $sheet->getStyle("H$row:K$row_sub7")->applyFromArray([
                        "font" => ["bold" => true, "size" => 12,],
                        'borders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                    ]);
    
                    if ($datosAdicionales->isEmpty()) {
                        $row_texto = $row + 13;
                    } else{
                        $sheet->setCellValue("B" . $row_sub10, "ADICIONALES OPCIONALES: ");
                        $sheet->setCellValue("H" . $row_sub10, "PRECIO");
                        $sheet->getRowDimension($row_sub10)->setRowHeight(20);
    
                        $sheet->getStyle("B$row_sub10:K$row_sub10")->applyFromArray([
                            "alignment" => [
                                "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                            ],
                            'font' => ['bold' => true, 'size' => 12],
                        ]);
                                        $sheet
                        ->getStyle("B{$row_sub10}:K{$row_sub10}")
                        ->getBorders()
                        ->getAllBorders()
                        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    
                        
    
                                            foreach ($datosAdicionales as $dato) {
                            // 2) Merges de esa fila
                        $sheet->mergeCells("B{$row_sub11}:G{$row_sub11}");
                        $sheet->mergeCells("H{$row_sub11}:I{$row_sub11}");
                        $sheet->mergeCells("J{$row_sub11}:K{$row_sub11}");
    
                        // Valores
                        $sheet->setCellValue("B{$row_sub11}", $dato->descripcion);
                        $sheet->setCellValue("H{$row_sub11}", $dato->precio);
                        $sheet->setCellValue("J{$row_sub11}", $dato->total_adicional);
    
                        // Formatos numéricos
                        $sheet->getStyle("H{$row_sub11}")
                            ->getNumberFormat()
                            ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                        $sheet->getStyle("J{$row_sub11}")
                            ->getNumberFormat()
                            ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
    
                        $sheet->getStyle("B$row_sub11:K$row_sub11")->applyFromArray([
                            "alignment" => [
                                "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                            ],
                            'font' => ['bold' => true, 'size' => 12],
                        ]);
                        $sheet->getRowDimension($row_sub11)->setRowHeight(20);
    
                        $total_global_adicionales += $dato->total_adicional;
                        $row_sub11++; 
                    }
                                    $startRow = $row_sub11;
                    $totalConAdicion = $total_global_adicionales + $datosEncabezado['costo_total'];
                    $endRow = $row_sub11 - 1;
                    if ($endRow >= $startRow) {
                        $outlineThin = [
                            'borders' => [
                                'outline' => [
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                ],
                            ],
                        ];
    
                        $sheet->getStyle("B{$startRow}:G{$endRow}")->applyFromArray($outlineThin);
                        $sheet->getStyle("H{$startRow}:I{$endRow}")->applyFromArray($outlineThin);
                        $sheet->getStyle("J{$startRow}:K{$endRow}")->applyFromArray($outlineThin);
                    };
    
                    $row_sub12 = $row_sub11;
                    $row_borde = $row_sub12 +1;
                    $sheet->getStyle("B$row_borde:K$row_borde")->applyFromArray($styleArray);
    
                    $row_texto = $row_sub12 +3;
                    $sheet->mergeCells("B{$row_sub12}:G{$row_sub12}");
                    $sheet->mergeCells("H{$row_sub12}:K{$row_sub12}");
                    $sheet->getRowDimension($row_sub11)->setRowHeight(20);
                    $sheet->getRowDimension($row_sub12)->setRowHeight(20);
                    $sheet->setCellValue("B" . $row_sub12, "TOTAL + ADICIONALES:");
                    $sheet->setCellValue("H" . $row_sub12, $totalConAdicion);
                    $sheet->getStyle("H" . $row_sub12)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                    $sheet->getStyle("B$row_sub12:K$row_sub12")->applyFromArray([
                        "font" => ["bold" => true, "size" => 12,],
                        "alignment" => [
                            "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        ],
                        'borders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                        "fill" => [
                            "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            "startColor" => ["rgb" => "D9E1F2"],
                        ],
                    ]);
                                    $sheet->getStyle("J{$row_sub11}")
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
    
                    $sheet->getStyle("I" . $row_sub12)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                    
    
                    };
    
                    $sheet->mergeCells("I". $row_sub9 . ":K" . $row_sub9);
    
                    $sheet->getStyle("H$row_sub9:K$row_sub9")->applyFromArray([
                        "font" => ["bold" => true, "size" => 12,],
                        "alignment" => [
                            "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        ],
                        "fill" => [
                            "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            "startColor" => ["rgb" => "D9E1F2"],
                        ],
                        'borders' => [
                            'outline' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ],
                    
                    ]);
    
                    $sheet->getRowDimension($row_sub9)->setRowHeight(20);
    
                    $row_sub9 = $row_sub9 + 2; // Ajustar fila para el total
                }
    
                $texto = $datosEncabezado['condiciones'];
    
                $lineasEstimadas = substr_count($texto, "\n") + 2; 
    
                $filaInicio = $row_texto;
                $filaFin = $filaInicio + $lineasEstimadas;
                $sheet->mergeCells("B{$filaInicio}:K{$filaFin}");
                $sheet->setCellValue("B{$filaInicio}", $texto);
    
                // Ajustar texto y alinear arriba
                $sheet->getStyle("B{$filaInicio}")->getAlignment()->setWrapText(true);
                $sheet->getStyle("B{$filaInicio}")->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
                $sheet->getStyle("B{$filaInicio}")->applyFromArray([
                    "font" => ["size" => 9,],
                ]);
    
                // Altura razonable por fila (ajustable según tamaño de fuente)
                $alturaPorFila = 18;
                for ($i = $filaInicio; $i <= $filaFin; $i++) {
                    $sheet->getRowDimension($i)->setRowHeight($alturaPorFila);
                }
    
                $filaFirmas = $filaFin + 2;
                $filaFirmasNombre = $filaFirmas + 1;
                $sheet->mergeCells("C{$filaFirmas}:E{$filaFirmas}");
                $sheet->mergeCells("H{$filaFirmas}:J{$filaFirmas}");
                $sheet->mergeCells("C{$filaFirmasNombre}:E{$filaFirmasNombre}");
                $sheet->mergeCells("H{$filaFirmasNombre}:J{$filaFirmasNombre}");
                $sheet->setCellValue("C{$filaFirmasNombre}","SILVIA NOVOA");
                $sheet->setCellValue("H{$filaFirmasNombre}","FIRMA QUIEN RECIBE");
    
                $sheet->getStyle("C{$filaFirmas}:E{$filaFirmas}")->applyFromArray([
                    'borders' => [
                        'bottom' => [
                            'borderStyle' => Border::BORDER_THIN, // Puedes usar BORDER_MEDIUM, BORDER_THICK, etc.
                        ],
                    ],
                ]);
                $sheet->getStyle("H{$filaFirmas}:I{$filaFirmas}")->applyFromArray([
                    'borders' => [
                        'bottom' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                ]);
                $sheet->getStyle("C{$filaFirmasNombre}")->applyFromArray([
                    "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
                ]);
                $sheet->getStyle("H{$filaFirmasNombre}")->applyFromArray([
                    "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
                ]);
    
                $filaCajaInicio = $filaInicio;
                $filaCajaFin = $filaFirmasNombre +2;
    
                $sheet->getStyle("B{$filaCajaInicio}:K{$filaCajaFin}")->applyFromArray([
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    ],
                ]);
    
                // $sheet->getStyle("B$row_sub9:K$row_sub9")->applyFromArray($styleArray);
    
                $sheet->getStyle("B$row_sub2:D$row_sub2")->applyFromArray([
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);
    
                $sheet->getStyle("B".$row)->applyFromArray([
                    "font" => ["bold" => true , "size" => 12,],
                ]);
    
                $sheet->getStyle("J" . $row)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                $sheet->getStyle("J" . $row_sub1)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                $sheet->getStyle("J" . $row_sub2)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                $sheet->getStyle("J" . $row_sub3)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                $sheet->getStyle("J" . $row_sub4)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                $sheet->getStyle("J" . $row_sub5)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                $sheet->getStyle("J" . $row_sub6)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
                $sheet->getStyle("J" . $row_sub7)
                    ->getNumberFormat()
                    ->setFormatCode('_("$"* #,##0_);_("$"* (#,##0);_("$"* "-"??_);_(@_)');
    
                $sheet->getStyle("H$row:K$row")->applyFromArray([
                    "alignment" => [
                        "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                    "fill" => [
                        "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        "startColor" => ["rgb" => "fef86f"],
                    ],
                ]);
    
                $sheet->getRowDimension($row)->setRowHeight(15);
                
    
            // ESTILOS
            $sheet->getStyle('D3')->getAlignment()->setWrapText(true);
            $sheet->getStyle("B4")->applyFromArray([
                "font" => ["bold" => true,"size" => 12],
                "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,],
            ]);
            $sheet->getStyle("D2")->applyFromArray([
                "font" => ["size" => 10,],
                "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
            ]);
            $sheet->getStyle("B6")->applyFromArray([
                "font" => ["bold" => true, "size" => 12,],
                "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
            ]);
            $sheet->getStyle("B7")->applyFromArray([
                "font" => ["bold" => true, "size" => 12,],
                "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
            ]);
            $sheet->getStyle("B11")->applyFromArray([
                "font" => ["bold" => true, "size" => 12,],
                "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
            ]);
            $sheet->getStyle("C4")->applyFromArray([
                "font" => ["size" => 12,],
                "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,],
            ]);
            $sheet->getStyle("D2")->applyFromArray([
                "font" => ["bold" => true, "size" => 12,],
                "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
            ]);
            $sheet->getStyle("D4")->applyFromArray([
                "font" => ["bold" => true, "size" => 12,],
                "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
            ]);
            $sheet->getStyle("D3")->applyFromArray([
                "font" => ["size" => 10,],
                "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
                //throw $th;
                ]);
                $sheet->getStyle("J4")->applyFromArray([
                    "font" => ["bold" => true, "size" => 12,],
                    "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,],
                ]);
                $sheet->getStyle("K4")->applyFromArray([
                    "font" => ["size" => 12,],
                    "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,],
                ]);
                $sheet->getStyle("8")->applyFromArray([
                    "font" => ["size" => 12,],
                    "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
                ]);
                $sheet->getStyle("9")->applyFromArray([
                    "font" => ["size" => 12,],
                    "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
                ]);
                $sheet->getStyle("B8")->applyFromArray([
                    "font" => ["bold" => true],
                ]);
                $sheet->getStyle("E8")->applyFromArray([
                    "font" => ["bold" => true],
                ]);
                $sheet->getStyle("G8")->applyFromArray([
                    "font" => ["bold" => true],
                ]);
                $sheet->getStyle("J8")->applyFromArray([
                    "font" => ["bold" => true],
                ]);
                $sheet->getStyle("B9")->applyFromArray([
                    "font" => ["bold" => true],
                ]);
                $sheet->getStyle("D9")->applyFromArray([
                    "font" => ["bold" => true],
                ]);
                $sheet->getStyle("H9")->applyFromArray([
                    "font" => ["bold" => true],
                ]);
        
                $sheet->getStyle($rango)->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFFFFF');
        
                $styleArray = [
                    'borders' => [
                        'top' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                        'left' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                        'right' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                        'bottom' => [
                            'borderStyle' => Border::BORDER_DOUBLE,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ];  
                $sheet->getStyle($rango)->applyFromArray($styleArray);
                $sheet
                    ->getStyle("B6:K6")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet
                    ->getStyle("B4:K4")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        
                $sheet->getStyle("B4:K4")->getBorders()->getBottom()
                    ->setBorderStyle(Border::BORDER_DOUBLE);
        
                $sheet->getStyle("B5:K5")->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFFFFF');
        
                $sheet->getStyle("B10:K10")->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFFFFF');
        
                $sheet->getStyle("B12:K12")->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFFFFF');
        
                $sheet
                    ->getStyle("B7:K7")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet
                    ->getStyle("B8:K8")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet
                    ->getStyle("B9:K9")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet
                    ->getStyle("B11:K11")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        
                $sheet->getColumnDimension("A")->setWidth(5);
                $sheet->getColumnDimension("B")->setWidth(13);
                $sheet->getColumnDimension("C")->setWidth(15);
                $sheet->getColumnDimension("D")->setWidth(15);
                $sheet->getColumnDimension("E")->setWidth(10);
                $sheet->getColumnDimension("F")->setWidth(20);
                $sheet->getColumnDimension("G")->setWidth(10);
                $sheet->getColumnDimension("H")->setWidth(20);
                $sheet->getColumnDimension("I")->setWidth(15);
                $sheet->getColumnDimension("J")->setWidth(15);
                $sheet->getColumnDimension("K")->setWidth(18);
                $sheet->getColumnDimension("L")->setWidth(20);
                $sheet->getColumnDimension("M")->setWidth(20);
        
                $row = 5;
                $index =0;
        
                $date = date('Y-m-d');
                // Guardar archivo y descargar
                $writer = new Xlsx($spreadsheet);
                $fileName = !empty($informacion_general->codigo_cotizacion) && $informacion_general->codigo_cotizacion != 0 ? "COT_{$informacion_general->codigo_cotizacion}_{$date}.xlsx" : "COT_{$date}.xlsx";
                $filePath = storage_path("app/public/{$fileName}");
                $writer->save($filePath);
        
                return response()->download($filePath)->deleteFileAfterSend(true);
        } catch (\Throwable $th) {
        }


    }

    public function GenerarExcelCotizacionClientes($id_cotizacion) {

        $informacion_general = DB::table('cotizaciones AS c')
            ->join('obras AS o',   'c.id_obra',          '=', 'o.id')
            ->join('terceros AS t','c.id_tercero',       '=', 't.id')
            ->join('municipios AS m','o.idMunicipio',    '=', 'm.id_municipio')
            ->join('departamentos AS d','m.departamento_id','=','d.id_departamento')
            ->join('cotizaciones_totales AS ct','ct.id_cotizacion','=','c.id')
            ->where('c.id', $id_cotizacion)
            ->select([
                // Fecha de creación (solo fecha)
                DB::raw('DATE(c.created_at) AS fecha_creacion'),

                // Datos de obra y cotización
                'o.nombre                           AS nombre_obra',
                'c.codigo                           AS codigo_cotizacion',

                // Datos de cliente
                't.nombreCompletoBusqueda           AS nombre_cliente',
                't.telefono                         AS telefono_cliente',
                't.email                            AS email_cliente',

                // Dirección y ciudad de la obra
                'o.direccion                        AS direccion_obra',
                DB::raw("CONCAT(UPPER(m.municipio), ', ', UPPER(d.departamento)) AS ciudad_obra"),

                // Porcentajes
                'ct.porcentaje_administracion       AS porcentaje_administracion',
                'ct.porcentaje_imprevistos          AS porcentaje_imprevistos',
                'ct.porcentaje_utilidad             AS porcentaje_utilidad',
                'ct.porcentaje_iva                  AS porcentaje_iva',

                // Valores de AIU y totales
                'ct.base                            AS costo_directo',
                'ct.valor_administracion            AS valor_administracion',
                'ct.valor_imprevistos               AS valor_imprevistos',
                'ct.valor_utilidad                  AS valor_utilidad',
                'ct.valor_iva                       AS valor_iva',
                'ct.total                           AS valor_total',

                // Suma de area_total de los items de la cotización
                DB::raw("(SELECT SUM(area_total) 
                        FROM cotizaciones_items 
                        WHERE id_cotizacion = c.id
                        ) AS area_total"),
            ])
            ->first();

        $datosItems = DB::table('cotizaciones_items AS i')
            // Primero, un join a las composiciones (sin filtrar)
            ->leftJoin('cotizaciones_items_composiciones AS c', 'c.id_cotizacion_item', '=', 'i.id')
            
            // Luego un único join a composición_lines PERO sólo tipo=4 (los vidrios)
            ->leftJoin('cotizaciones_items_composiciones_lines AS lv', function($join) {
                $join->on('lv.id_composicion', '=', 'c.id')
                    ->where('lv.tipo', 4);
            })
            
            // Y de lv sacamos directamente el vidrio y el tipo
            ->leftJoin('vidrios_paneles AS vp', 'vp.id', '=', 'lv.id_articulo')
            
            ->where('i.id_cotizacion', $id_cotizacion)
            
            ->select([
                'i.id            AS id_item',
                'i.serie',
                'i.referencia        AS tipo',        
                'i.ubicacion',
                'i.largo',
                'i.alto',
                'i.cantidad',
                'i.area_total as area',
                'i.valor_unit as precio_unitario',
                'i.valor_total as precio_total',
                'i.valor_m2 as precio_mt2',
                // concatena las descripciones de VIDRIO (puede haber varias líneas tipo=4)
                DB::raw("GROUP_CONCAT(DISTINCT vp.descripcion SEPARATOR ', ') AS vidrio"),
                'i.notas as nota',
                DB::raw("'' AS observacion"),
            ])
            
            ->groupBy([
                'i.id',
                'i.serie',
                'i.referencia',
                'i.ubicacion',
                'i.largo',
                'i.alto',
                'i.cantidad',
                'i.area_total',
                'i.valor_unit',
                'i.valor_total',
                'i.valor_m2',
                'i.notas',
            ])
            
            ->get()
            ->map(function($item){
                return (array) $item;
            })
            ->all();

        //EJEMPLO DE ARREGLO ESPERADO:
        $datosEncabezado = [
            'codigo_configuracion' => 'ORD123456',
            // 'fecha' => '2025-07-03',
            'fecha' =>  $informacion_general->fecha_creacion,
            // 'nombre_cotizacion_proyecto' => 'CENTRO COMERCIAL CAÑAVERAL TORRE 2',
            'nombre_cotizacion_proyecto' => $informacion_general->nombre_obra,
            // 'numero_cotizacion'=>'28272A',
            'numero_cotizacion'=> $informacion_general->codigo_cotizacion,
            // 'cliente'=>'MENSULA',
            'cliente'=> $informacion_general->nombre_cliente,
            // 'movil'=>'3026367717',
            'movil'=> $informacion_general->telefono_cliente,
            // 'email'=>'germanm1853@gmail.com',
            'email'=> $informacion_general->email_cliente,
            // 'telefono'=>'3026367717',
            'telefono'=> $informacion_general->telefono_cliente,
            'numero'=> '123456789',
            // 'direccion'=>'Calle 123 # 45-67',
            'direccion'=> $informacion_general->direccion_obra,
            // 'ciudad'=>'Bucaramanga',
            'ciudad'=> $informacion_general->ciudad_obra,
            'consolidado'=>'POL GRIS ASTRAL MATE',
            'administracion' => $informacion_general->porcentaje_administracion,
            'imprevistos'=> $informacion_general->porcentaje_imprevistos,
            'utilidad'=> $informacion_general->porcentaje_utilidad,
            'iva_sobre_utilidad' => $informacion_general->porcentaje_iva,
            'costo_directo' => $informacion_general->costo_directo,
            'costo_administracion' => $informacion_general->valor_administracion,
            'costo_imprevistos' => $informacion_general->valor_imprevistos,
            'costo_utilidad' => $informacion_general->valor_utilidad,
            'costo_sobre_utilidad' => $informacion_general->valor_iva,
            'costo_total' => $informacion_general->valor_total,
            'total_areas' => $informacion_general->area_total,
            'condiciones' =>"CONDICIONES DE VENTA\n\n
            1. PLAZO DE ENTREGA TOTAL: _91_ DIAS_ El programa de montaje se definirá entre las partes de acuerdo con el avance de la obra civil. Los vanos deberán estar correctamente nivelados y plomados. El cumplimiento del plazo dependerá del cumplimiento en el pago del anticipo y cortes parciales de obra. Las obras adicionales generan plazos adicionales, no inferiores a 45 días para producción e instalación.\n\n
            2.    FORMA DE PAGO:  Un anticipo del 60% del valor total antes de IVA pagadero contra cuenta de cobro en un plazo no mayor a 15 días a la fecha de presentación; un 20% mediante facturas de despacho de material a obra; un 20% mediante cortes mensuales de obra instalada debidamente facturados. A cada uno de las facturas se les amortizará proporcionalmente el anticipo recibido.  El fondo de retención en garantía será el 5% del valor total de cada factura antes de IVA, esta suma se retendrá hasta máximo 60 días posterior a la firma del acta de entrega y liquidacion del contrato
            El contratante deberá entregar el acta de liquidación del contrato en un plazo máximo de 30 días después de terminados los trabajos de instalación, a partir del día 31 el contratante facultará a Ventanar para elaborar el acta de liquidación y presentarla para su revisión y aprobación; el Contratante tendrá 10 días para presentar las observaciones a que haya lugar, vencido este término, si no se presentan observaciones, Ventanar quedará facultado para ajustar las pólizas del contrato y concluir el proceso de liquidación.  
            En el contrato deberá establecerse el procedimiento para presentar los cortes mensuales de obra instalada, el cual será el siguiente: Se presentará al representante del contratante en la obra, dentro de los cinco primeros días (1-5) de cada mes, un acta de avance de obra instalada; éste tendrá 10 días calendario para efectuar la revisión, y hacer la devolución o aprobación del corte. Una vez aprobado el corte por el representante del contratante o vencido el término para revisión, no habiéndose presentado observaciones o devolución del corte entregado, se procederá a elaborar y entregar la factura correspondiente. 
            La factura deberá ser pagada a más tardar en los 15 días siguientes a su presentación. Si el contratante ha dispuesto un procedimiento interno para facturación, deberá informarlo por escrito previo a la firma del contrato.Se facturará el valor de la obra efectivamente contratada, multiplicando el área instalada por el valor unitario por m2 del ítem respectivo. En caso de que surjan ítems adicionales, se cobrarán de manera análoga liquidando el área instalada por el valor del m2 del ítem contratado que más se le parezca en diseño y dimensiones.Suspensión de obra y pago de intereses: El incumplimiento en la forma de pago ocasionará la suspensión de la obra y pago de intereses moratorios por el tiempo que exista retraso en los pagos. Los plazos de ejecución serán prorrogados en un tiempo igual al que haya suspensión de actividades (fabricación o instalación) ocasionados por incumplimiento del contratante.\n\n
            3.    VALIDEZ DE LA PROPUESTA Y VIGENCIA DE LOS PRECIOS CONTRATADOS: La validez de la Oferta es de 30 días calendario.  Una vez suscrito el Contrato y pagado el anticipo, los precios se mantendrán firmes siempre y cuando el plazo contractual no sea ampliado a más del doble del original por causas imputables al Contratante, en cuyo caso los precios de los elementos pendientes de pago deberán ser actualizados.\n\n
            4. CONDICIONES DE ENTREGA DE LA OBRA: Los productos ofertados deberán ser evaluados por el Contratante conforme a las normas técnicas NSR 10 y GTC 118. Teniendo en cuenta que los procedimientos de evaluación de calidad, idoneidad, tolerancias, etc. deberán ser los establecidos en la normatividad en comento.\n\n
            5. GARANTÍA: GENERAL: Art. 8º de la Ley 1480 de 2011. Es de un año contado a partir de la fecha de entrega en los términos previstos en el Manual de Garantía de Ventanar, y previo cumplimiento del Manual de Uso y Cuidado del Producto. Los manuales pueden ser consultados en la página www.ventanar.com <http://www.ventanar.com> (<http://ventanar.com/empresa/manuales-de-garantia/>). NOTA 1: Existen garantías especiales para algunos productos las cuales pueden ser consultadas en el mismo link.\n\n
            6.    PERSONAL DE OBRA:
            La presente cotización incluye dentro de sus costos como personal para la administración y desarrollo del proyecto de construcción y montaje de ventaneria, 1 inspector SST de tiempo completo (solo durante los procesos de montaje), 1 residente de proyecto de tiempo completo que se encargará de la dirección del proyecto, asistencia a comités de obra, elaboración de cortes y facturación de proyecto, personal idóneo y suficiente para desarrollar el cronograma de montaje. 
            *En caso de requerir personal administrativo adicional por solicitud del cliente este quedará indicado en cantidad, tiempo máximo de permanencia en obra y costo al final del valor de la presente cotización.
            *En el caso de requerir una mayor permanencia en obra del personal administrativo, por causas aducidas a atrasos por parte del contratante. los valores adicionales a incluir en el otro si de modificación de plazo contractual son:

            RESIDENTE DE OBRA TIEMPO COMPLETO   $5.500.000 POR MES
            SUPERVISOR DE OBRA TIEMPO COMPLETO $4.600.000 POR  MES
            SUPERVISOR SST $4.600.000 POR MES
            La cotización incluye el proceso de montaje (esta actividad será realizada por subcontratistas - personas jurídicas o naturales- de Ventanar quienes cuentan con contratos de tipo civil y comercial amparados con pólizas de cumplimiento y responsabilidad civil extracontractual). Dentro de la cotización NO se tienen contemplados horarios de trabajos en fines de semana u horas extras diferentes a los horarios ordinarios jornadas -diurnas de lunes a viernes de 7:00 am a 5:00 pm y sábados de 7:00am a 12 m.\n\n
            7.    OBSERVACIONES:
            7.1. Cuando se instalan elementos en sistema de empotramiento en placa, losa, muro, viga o poyo, Ventanar colocará el cristal centrado en la ranura, calzado en el fondo con tramos de empaque de sección rectangular o similar. el contratante deberá rellenar la ranura con grouting o mortero fluido plástico.
            7.2. La cotización SI incluye sellos de silicona donde la junta sea INFERIOR< a 6mm. (por una cara)
            7.3. La cotización _SI_ incluye película de protección por _UNA_ cara (externa del vidrio).
            Se aclara que la vida útil de este elemento es de 6 meses para espacios interiores y de 3 meses cuando está expuesta al sol y la lluvia. Después de este tiempo es muy difícil el retiro de la película. El retiro de la película, en cualquier caso, será por cuenta del Contratante salvo en los casos en los que la cotización incluya aseo final de obra.
            7.4 La tornillería cotizada es en acero inox.
            7.5 Una vez aprobada la oferta se deberá firmar un contrato de construcción, en el mismo se deberá indicar que los plazos de ejecución propuestos inician cuando se haya firmado el acta de vanos; documento necesario para garantizar la correcta fabricación de nuestros productos o en su defecto la obra deberá suministrar las medidas de vanos definitivas firmadas por el Cliente. Esta acta de vanos deberá tener medidas unificadas entre las ventanas de la misma ubicación por pisos o entre las ventanas que sean iguales en todo el proyecto, lo cual es una condición para cumplir con el tiempo de suministro propuesto, de lo contrario el tiempo de ejecución será mayor.
            7.6 Los precios de esta cotización estarán vigentes siempre que la TRM no varíe más o menos el 10% del cambio vigente a la fecha de la misma cotización; y hasta máximo 1 año después de firmado el contrato.
            7.7 Los herrajes y accesorios incluidos en la cotización son de línea aprobados por sistema.  Cualquier cambio en los mismos, requiere pruebas de funcionamiento, revisión en costos y tiempos de entrega diferentes a los establecidos en las condiciones\n\n
            8.    NOTAS:
            NO incluye personal para realizar aseo (ambientalista) en obra. En caso de que la obra contractualmente lo requiera, deberá cotizarse como valor adicional.
            Ventanar NO autoriza descuentos por rubros como aseo, vigilancia y prima de pólizas, ni autoriza adherirse a programas de mitigación de riesgo o pólizas matriz.
            El contratante deberá suministrar y/o adecuar un lugar limpio y seco para el almacenamiento de material, equipo, herramienta y  un lugar adecuado para el cambio del personal
            La cotización _NO_ incluye limpieza final de la ventaneria; de llegar a requerirse este servicio será cotizado en forma independiente; Ventanar se encargará de mantener ordenadas y aseadas sus zonas de trabajo y depositar los residuos generados por sus actividades en un sitio que la obra disponga, no mayor a 50 m del lugar de trabajo. La evacuación de dichos residuos estará a cargo del contratante sin que esto implique la autorización para efectuar descuentos por este concepto. 
            Nota: Aseo general de fachadas, ventaneria y puerta NO INCLUIDO, Solo se incluye el retiro de película polymask de vidrio y perfilería y retiro de exceso de silicona.
            .   La presente cotización __NO__  INCLUYE   CONTENEDOR
            .   La presente cotización __NO__  INCLUYE   BAÑO PORTATIL
            .   Incluyen trasiegos horizontales y verticales del material.
            ·    La cotización NO incluye certificado de disposición final de residuos.
            ·    La cotización SI Incluye los andamios para la instalación, NO incluye los anclajes para andamio colgante (de ser necesarios). 
            ·    No se incluye ensayos de materiales, NO se incluyen elementos no especificados en la cotización.

            * Atención!!!:
            Los elementos detallados en esta cotización son de propiedad de VENTANAR S.A.S mientras NO hayan sido pagados en su totalidad.
            Abstenerse de realizar pagos en efectivo directamente al personal de la empresa, éstos deben realizarse únicamente en consignaciones a las cuentas bancarias de la compañía que se estipulan en las cuentas de cobro y/ o facturas.
            En los eventos en que existe invitación a cotizar con pliego de condiciones y/o términos de referencia los términos de garantía serán ajustados dependiendo de cada documento.\n\n"
        ];

        $datosDetalles = [
            [
                'item' => 3,
                'detalles' => [
                    [
                    'articulo' =>'FIJO 3831',
                    'tipologia' =>'FIJO',
                    'cantidad'=> 1,
                    'largo' => 1280,
                    'alto' => 1000,
                    'total' => '1,28',
                    'unidad' => 'M2',
                    'nota' => 'Nota de ejemplo para el artículo FIJO 3831',
                    ],
                    [
                    'articulo' =>'FIJO 3831',
                    'tipologia' =>'FIJO',
                    'cantidad'=> 1,
                    'largo' => 1280,
                    'alto' => 1000,
                    'total' => '1,28',
                    'unidad' => 'M2',
                    'nota' => 'Nota de ejemplo para el artículo FIJO 3831',
                    ],
                    [
                    'articulo' =>'FIJO 3831',
                    'tipologia' =>'FIJO',
                    'cantidad'=> 1,
                    'largo' => 1280,
                    'alto' => 1000,
                    'total' => '1,28',
                    'unidad' => 'M2',
                    'nota' => 'Nota de ejemplo para el artículo FIJO 3831',
                    ],
                ],
            ],
            [
                'item' => 4,
                'detalles' => [
                    [
                    'articulo' =>'FIJO 3831 444',
                    'tipologia' =>'FIJO',
                    'cantidad'=> 1,
                    'largo' => 1280,
                    'alto' => 1000,
                    'total' => '1,28',
                    'unidad' => 'M2',
                    'nota' => 'Nota de ejemplo para el artículo FIJO 3831',
                    ],
                    [
                    'articulo' =>'FIJO 3831 5555',
                    'tipologia' =>'FIJO',
                    'cantidad'=> 1,
                    'largo' => 1280,
                    'alto' => 1000,
                    'total' => '1,28',
                    'unidad' => 'M2',
                    'nota' => 'Nota de ejemplo para el artículo FIJO 3831',
                    ],
                    [ 
                    'articulo' =>'FIJO 3831 6666',
                    'tipologia' =>'FIJO',
                    'cantidad'=> 1,
                    'largo' => 1280,
                    'alto' => 1000,
                    'total' => '1,28',
                    'unidad' => 'M2',
                    'nota' => 'Nota de ejemplo para el artículo FIJO 3831',
                    ],
                ],
            ],
        ];

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);
        $sheet = $spreadsheet->createSheet()->setTitle("cotizacion");

        $sheet->mergeCells("D2:K2");
        $sheet->mergeCells("D3:K3");
        $sheet->mergeCells("B4:M4");
        $sheet->mergeCells("B6:M6");
        $sheet->mergeCells("B7:M7");
        $sheet->mergeCells("C8:E8");
        $sheet->mergeCells("F8:G8");
        $sheet->mergeCells("J8:K8");
        $sheet->mergeCells("E9:H9");
        $sheet->mergeCells("J9:M9");
        $sheet->mergeCells("B11:M11");

        $sheet->getRowDimension("2")->setRowHeight(25);
        $sheet->getRowDimension("3")->setRowHeight(20);
        $sheet->getRowDimension("4")->setRowHeight(35);
        $sheet->getRowDimension("6")->setRowHeight(25);
        $sheet->getRowDimension("7")->setRowHeight(25);
        $sheet->getRowDimension("8")->setRowHeight(25);
        $sheet->getRowDimension("9")->setRowHeight(25);
        $sheet->getRowDimension("11")->setRowHeight(25);
        $sheet->getRowDimension("13")->setRowHeight(20);
        $rango = 'B3:M4';

        //VALORES
        $sheet->setCellValue("B2", "Codigo:");
        $sheet->setCellValue("C2", $datosEncabezado['codigo_configuracion']);
        $sheet->setCellValue("D2", "PROPUESTA DE PRESUPUESTO");
        $sheet->setCellValue("L2", "Fecha:");
        $sheet->setCellValue("M2", $datosEncabezado['fecha']);
        $sheet->setCellValue("D3", "Ventanar S.A.S.");
        $sheet->setCellValue("B4", "PLANTA DE PRODUCCION PRINCIPAL - GIRON - Cra 17 No 59-51 Int. 2 PBX (7) 6898007\nOFICINAS DE BOGOTÁ - Av Cra 68 # 75ª-50, Torre Ofiespacios del CC Metropolis, Oficina 427");
        $sheet->setCellValue("B6", "COTIZACION PROYECTO: " . $datosEncabezado['nombre_cotizacion_proyecto']);
        $sheet->setCellValue("B7", "Numero Cotizacion: " . $datosEncabezado['numero_cotizacion']);
        $sheet->setCellValue("B8", "Cliente:");
        $sheet->setCellValue("C8", $datosEncabezado['cliente']);
        $sheet->setCellValue("F8", "Movil:");
        $sheet->setCellValue("H8", $datosEncabezado['movil']);
        $sheet->setCellValue("I8", "Email:");
        $sheet->setCellValue("J8", $datosEncabezado['email']);
        $sheet->setCellValue("L8", "Tel:");
        $sheet->setCellValue("M8", $datosEncabezado['telefono']);
        $sheet->setCellValue("B9", "Numero:");
        $sheet->setCellValue("C9", $datosEncabezado['numero']);
        $sheet->setCellValue("D9", "Direccion:");
        $sheet->setCellValue("E9", $datosEncabezado['direccion']);
        $sheet->setCellValue("I9", "Ciudad:");
        $sheet->setCellValue("J9", $datosEncabezado['ciudad']);
        $sheet->setCellValue("B11", "Consolidado de carpinteria en aluminio con acabado: " . $datosEncabezado['consolidado']);
        $row = 13;
        $item =1;
        $costo_directo = 0.00;
        $administracion = floatval($datosEncabezado['administracion']);
        $imprevistos = floatval($datosEncabezado['imprevistos']);
        $utilidad = floatval($datosEncabezado['utilidad']);
        $iva_sobre_utilidad = floatval($datosEncabezado['iva_sobre_utilidad']);
        $total_areas = 0.00;

        foreach ($datosItems as $dato) {
            $idItem = $dato['id_item'];
            $detallesItem = collect($datosDetalles)->firstWhere('item', $idItem);
            $vidrio = $dato['vidrio'] ?: 'No aplica';
            $observacion = $dato['observacion'] ?: 'No aplica';
            $sheet->getRowDimension($row)->setRowHeight(20);
            $cantidad = 0;
            $valor_total_unit = 0.00;
            $valor_total = 0.00;

            $cantidad = (int) $dato['cantidad'];
            $precio_unitario = (float) $dato['precio_unitario'];
            $area = (float) str_replace(',', '.', $dato['area']);
            $total_areas += $area;
            $precio_total = $cantidad * $precio_unitario;
            $precio_mt2 = $area > 0 ? $precio_total / $area : 0;
            $costo_directo += $precio_total;

            $row_sub1 = $row + 1;
            $row_sub2 = $row + 2;

            $sheet->setCellValue("B" . $row, "Item: " . $item);
            $sheet->setCellValue("C" . $row, "Tipo:" . $dato['tipo']);
            $sheet->setCellValue("D" . $row, "Serie:");
            $sheet->setCellValue("F" . $row, $dato['serie']);
    
            $sheet->setCellValue("J" . $row, "Ubicacion:");
            $sheet->setCellValue("L" . $row, $dato['ubicacion']);
            $sheet->setCellValue("B" . $row_sub1, "Largo:");
            $sheet->setCellValue("D" . $row_sub1, $dato['largo']);
            $sheet->setCellValue("E" . $row_sub1, "Alto:");
            $sheet->setCellValue("F" . $row_sub1, $dato['alto']);
            $sheet->setCellValue("I" . $row_sub1, "Cantidad:");
            $sheet->setCellValue("K" . $row_sub1, $dato['cantidad']);
            $sheet->setCellValue("L" . $row_sub1, "Area:");
            $sheet->setCellValue("M" . $row_sub1, $dato['area']);
            $sheet->setCellValue("B" . $row_sub2, "Artículo");
            $sheet->setCellValue("F" . $row_sub2, "Tipologia");
            $sheet->setCellValue("G" . $row_sub2, "Cant");
            $sheet->setCellValue("H" . $row_sub2, "Largo");
            $sheet->setCellValue("I" . $row_sub2, "Alto");
            $sheet->setCellValue("J" . $row_sub2, "Total");
            $sheet->setCellValue("K" . $row_sub2, "Unidad");
            $sheet->setCellValue("L" . $row_sub2, "Nota");

            $sheet->mergeCells("D". $row . ":E" . $row);
            $sheet->mergeCells("F". $row . ":I" . $row);
            $sheet->mergeCells("J". $row . ":K" . $row);
            $sheet->mergeCells("L". $row . ":M" . $row);
            $sheet->mergeCells("B". $row_sub1 . ":C" . $row_sub1);
            $sheet->mergeCells("I". $row_sub1 . ":J" . $row_sub1);
            $sheet->mergeCells("B". $row_sub2 . ":E" . $row_sub2);
            $sheet->mergeCells("L". $row_sub2 . ":M" . $row_sub2);

            $rowTable = $row + 3;

            dd($detallesItem);
            foreach ($detallesItem['detalles'] as $dato) {
                $sheet->setCellValue("B" . $rowTable, $dato['articulo']);
                $sheet->setCellValue("F" . $rowTable, $dato['tipologia']);
                $sheet->setCellValue("G" . $rowTable, $dato['cantidad']);
                $sheet->setCellValue("H" . $rowTable, $dato['largo']);
                $sheet->setCellValue("I" . $rowTable, $dato['alto']);
                $sheet->setCellValue("J" . $rowTable, $dato['total']);
                $sheet->setCellValue("K" . $rowTable, $dato['unidad']);
                $sheet->setCellValue("L" . $rowTable, $dato['nota']);

                $sheet->mergeCells("B". $row_sub2 . ":E" . $row_sub2);
                $sheet->mergeCells("B". $rowTable . ":E" . $rowTable);
                $sheet->mergeCells("L". $rowTable . ":M" . $rowTable);
                $sheet->mergeCells("L". $row_sub2 . ":M" . $row_sub2);

                $rowTable++;
            }

            $row_sub3 = $rowTable;
            $row_sub4 = $rowTable ;
            $row_sub5 = $rowTable + 1;
            $row_sub6 = $rowTable + 2;
            $row_sub7 = $rowTable + 3;

            $sheet->setCellValue("B" . $row_sub4, "Precio Unitario:");
            $sheet->setCellValue("E" . $row_sub4, $precio_unitario);
            $sheet->setCellValue("B" . $row_sub5, "Precio Total:");
            $sheet->setCellValue("E" . $row_sub5, $precio_total);
            $sheet->setCellValue("B" . $row_sub6, "Precio $/M2:");
            $sheet->setCellValue("E" . $row_sub6, $precio_mt2);
            $sheet->setCellValue("B" . $row_sub7, $observacion);

            $sheet->mergeCells("B". $row_sub3 . ":D" . $row_sub3);
            $sheet->mergeCells("E". $row_sub3 . ":M" . $row_sub3);
            $sheet->mergeCells("B". $row_sub4 . ":D" . $row_sub4);
            $sheet->mergeCells("E". $row_sub4 . ":M" . $row_sub4);
            $sheet->mergeCells("B". $row_sub5 . ":D" . $row_sub5);
            $sheet->mergeCells("E". $row_sub5 . ":M" . $row_sub5);
            $sheet->mergeCells("B". $row_sub6 . ":D" . $row_sub6);
            $sheet->mergeCells("E". $row_sub6 . ":M" . $row_sub6);
            $sheet->mergeCells("B". $row_sub7 . ":M" . $row_sub7);

            $sheet->getRowDimension($row_sub7)->setRowHeight(40);
            $sheet->getRowDimension($row_sub7 +1)->setRowHeight(10);

            $styleArray = [
                'borders' => [
                    'bottom' => [
                        'borderStyle' => Border::BORDER_DOUBLE,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ];  

            foreach (range($row, $row + 9) as $r) {
                foreach (["B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M"] as $col) {
                    $sheet->getStyle($col . $r)->getBorders()->getAllBorders()
                        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $sheet->getStyle($col . $r)->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                }
            }

            $sheet->getStyle("E" . $row_sub4)
                ->getNumberFormat()
                ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');

            $sheet->getStyle("E" . $row_sub5)
                ->getNumberFormat()
                ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');

            $sheet->getStyle("E" . $row_sub6)
                ->getNumberFormat()
                ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');

            $sheet->getStyle("B$row:M$row")->applyFromArray([
                "font" => ["bold" => true],
                "alignment" => [
                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
                "fill" => [
                    "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    "startColor" => ["rgb" => "D9E1F2"],
                ],
            ]);
            $sheet->getStyle("B$row_sub1:K$row_sub1")->applyFromArray([
                "alignment" => [
                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]);
            $sheet->getStyle("B$row_sub2:K$row_sub2")->applyFromArray([
                "alignment" => [
                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]);
            $sheet->getStyle("B$row_sub3:K$row_sub3")->applyFromArray([
                "alignment" => [
                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]);
            $sheet->getStyle("B$row_sub4:M$row_sub4")->applyFromArray([
                "font" => ["bold" => true],
                "alignment" => [
                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]);
            $sheet->getStyle("B$row_sub5:M$row_sub5")->applyFromArray([
                "font" => ["bold" => true],
                "alignment" => [
                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]);
            $sheet->getStyle("B$row_sub6:M$row_sub6")->applyFromArray([
                "font" => ["bold" => true],
                "alignment" => [
                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]);
            $sheet->getStyle("B$row_sub7:M$row_sub7")->applyFromArray([
                "alignment" => [
                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP,
                    "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]);

            $sheet->getStyle("B$row_sub2:M$row_sub2")->applyFromArray([
                "font" => ["bold" => true],
                "alignment" => [
                    "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    "horizontal" => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
                "fill" => [
                    "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    "startColor" => ["rgb" => "e3e3e3"],
                ],
            ]);

            $sheet->getStyle("B".$row_sub1)->applyFromArray([
                "font" => ["bold" => true],
            ]);
            $sheet->getStyle("E".$row_sub1)->applyFromArray([
                "font" => ["bold" => true],
            ]);
            $sheet->getStyle("H".$row_sub1)->applyFromArray([
                "font" => ["bold" => true],
            ]);
            $sheet->getStyle("J".$row_sub1)->applyFromArray([
                "font" => ["bold" => true],
            ]);
            $sheet->getStyle("B".$row_sub4)->applyFromArray([
                "font" => ["bold" => true],
            ]);
            $sheet->getStyle($row_sub2)->applyFromArray([
                "font" => ["bold" => true],
            ]);

            $row = $row + 11;
            $item ++;
            $row++;
        }

        $valor_administracion = $costo_directo * ($administracion / 100);
        $valor_imprevistos = $costo_directo * ($imprevistos / 100);
        $valor_utilidad = $costo_directo * ($utilidad / 100);
        $valor_iva_utilidad = $valor_utilidad * ($iva_sobre_utilidad / 100);

        $total_cotizacion = $costo_directo + $valor_administracion + $valor_imprevistos + $valor_utilidad + $valor_iva_utilidad;

        $row_sub1 = $row + 1;
        $row_sub2 = $row + 2;
        $row_sub3 = $row + 3;
        $row_sub4 = $row + 4;
        $row_sub5 = $row + 5;
        $row_sub7 = $row + 7;
        $row_sub8 = $row + 8;
        $row_sub9 = $row + 10; 

        $sheet->mergeCells("B". $row . ":G" . $row);
        $sheet->mergeCells("L". $row . ":M" . $row);
        $sheet->mergeCells("L". $row_sub1 . ":M" . $row_sub1);
        $sheet->mergeCells("L". $row_sub2 . ":M" . $row_sub2);
        $sheet->mergeCells("B". $row_sub2 . ":C" . $row_sub2);
        $sheet->mergeCells("L". $row_sub3 . ":M" . $row_sub3);
        $sheet->mergeCells("L". $row_sub4 . ":M" . $row_sub4);
        $sheet->mergeCells("L". $row_sub5 . ":M" . $row_sub5);
        $sheet->mergeCells("K". $row_sub7 . ":M" . $row_sub7);
        $sheet->mergeCells("B". $row_sub8 . ":M" . $row_sub8);
        $sheet->setCellValue("B" . $row, "NOTA: Los precios unitarios NO INCLUYEN AIU ni IVA");
        $sheet->setCellValue("J" . $row, "Costo Directo:");
        $sheet->setCellValue("L" . $row, $datosEncabezado['costo_directo']);
        $sheet->setCellValue("J" . $row_sub1, "Administración:");
        $sheet->setCellValue("K" . $row_sub1, $datosEncabezado['administracion'] . "%");
        $sheet->setCellValue("L" . $row_sub1, $datosEncabezado['costo_administracion']);
        $sheet->setCellValue("B" . $row_sub2, "Area total de las estructuras:");
        $sheet->setCellValue("D" . $row_sub2, $datosEncabezado['total_areas']);
        $sheet->setCellValue("J" . $row_sub2, "Imprevistos:");
        $sheet->setCellValue("K" . $row_sub2, $datosEncabezado['imprevistos'] . "%");
        $sheet->setCellValue("L" . $row_sub2, $datosEncabezado['costo_imprevistos']);
        $sheet->setCellValue("J" . $row_sub3, "Utilidad:");
        $sheet->setCellValue("K" . $row_sub3, $datosEncabezado['utilidad'] . "%");
        $sheet->setCellValue("L" . $row_sub3, $datosEncabezado['costo_utilidad']);
        $sheet->setCellValue("J" . $row_sub4, "Subtotal:");
        $sheet->setCellValue("M" . $row_sub4, $datosEncabezado['costo_utilidad']);
        $sheet->setCellValue("J" . $row_sub5, "Iva:");
        $sheet->setCellValue("K" . $row_sub5, $datosEncabezado['iva_sobre_utilidad'] . "%");
        $sheet->setCellValue("L" . $row_sub5, $datosEncabezado['costo_sobre_utilidad']);
        $sheet->setCellValue("J" . $row_sub7, "TOTAL:");
        $sheet->setCellValue("K" . $row_sub7, $datosEncabezado['costo_total']);
        $texto = $datosEncabezado['condiciones'];

        // Calcula líneas reales por saltos de línea
        $lineasEstimadas = substr_count($texto, "\n") + 2;

        $filaInicio = $row_sub9;
        $filaFin = $filaInicio + $lineasEstimadas;

        $sheet->mergeCells("B{$filaInicio}:M{$filaFin}");
        $sheet->setCellValue("B{$filaInicio}", $texto);

        // Ajustar texto y alinear arriba
        $sheet->getStyle("B{$filaInicio}")->getAlignment()->setWrapText(true);
        $sheet->getStyle("B{$filaInicio}")->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getStyle("B{$filaInicio}")->applyFromArray([
            "font" => ["size" => 9,],
        ]);

         // Altura razonable por fila (ajustable según tamaño de fuente)
        $alturaPorFila = 16;
        for ($i = $filaInicio; $i <= $filaFin; $i++) {
            $sheet->getRowDimension($i)->setRowHeight($alturaPorFila);
        }

        $filaFirmas = $filaFin + 2;
        $filaFirmasNombre = $filaFirmas + 1;
        $sheet->mergeCells("C{$filaFirmas}:E{$filaFirmas}");
        $sheet->mergeCells("J{$filaFirmas}:L{$filaFirmas}");
        $sheet->mergeCells("C{$filaFirmasNombre}:E{$filaFirmasNombre}");
        $sheet->mergeCells("J{$filaFirmasNombre}:L{$filaFirmasNombre}");
        $sheet->setCellValue("C{$filaFirmasNombre}","SILVIA NOVOA");
        $sheet->setCellValue("J{$filaFirmasNombre}","FIRMA QUIEN RECIBE");

        $sheet->getStyle("C{$filaFirmas}:E{$filaFirmas}")->applyFromArray([
            'borders' => [
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);
        $sheet->getStyle("J{$filaFirmas}:L{$filaFirmas}")->applyFromArray([
            'borders' => [
                'bottom' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);
        $sheet->getStyle("C{$filaFirmasNombre}")->applyFromArray([
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("J{$filaFirmasNombre}")->applyFromArray([
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);

        $filaCajaInicio = $filaInicio;
        $filaCajaFin = $filaFirmasNombre +2;

        $sheet->getStyle("B{$filaCajaInicio}:M{$filaCajaFin}")->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            ],
        ]);

        $sheet->getStyle("J$row:M$row_sub5")->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ]);

        $sheet->getStyle("B$row_sub8:M$row_sub8")->applyFromArray($styleArray);

        $sheet->getStyle("B$row_sub2:D$row_sub2")->applyFromArray([
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ]);

        $sheet->getStyle("B".$row)->applyFromArray([
            "font" => ["bold" => true],
        ]);

        $sheet->getStyle("L" . $row)
            ->getNumberFormat()
            ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');
        $sheet->getStyle("L" . $row_sub1)
            ->getNumberFormat()
            ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');
        $sheet->getStyle("L" . $row_sub2)
            ->getNumberFormat()
            ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');
        $sheet->getStyle("L" . $row_sub3)
            ->getNumberFormat()
            ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');
        $sheet->getStyle("L" . $row_sub4)
            ->getNumberFormat()
            ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');
        $sheet->getStyle("L" . $row_sub5)
            ->getNumberFormat()
            ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');
        $sheet->getStyle("L" . $row_sub6)
            ->getNumberFormat()
            ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');
        $sheet->getStyle("K" . $row_sub7)
            ->getNumberFormat()
            ->setFormatCode('_("$"* #,##0.00_);_("$"* (#,##0.00);_("$"* "-"??_);_(@_)');
        $sheet->getStyle("J$row:M$row")->applyFromArray([
            "alignment" => [
                "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            "fill" => [
                "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                "startColor" => ["rgb" => "fef86f"],
            ],
        ]);

        $sheet->getStyle("J$row_sub7:M$row_sub7")->applyFromArray([
            "font" => ["bold" => true, "size" => 12,],
            "alignment" => [
                "vertical" => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            "fill" => [
                "fillType" => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                "startColor" => ["rgb" => "D9E1F2"],
            ],
            'borders' => [
                'outline' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],    
        ]);

        $sheet->getRowDimension($row)->setRowHeight(15);
        $sheet->getRowDimension($row_sub7)->setRowHeight(20);

        // ESTILOS
        $sheet->getStyle('B4')->getAlignment()->setWrapText(true);
        $sheet->getStyle("B2")->applyFromArray([
            "font" => ["bold" => true, "size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,],
        ]);
        $sheet->getStyle("B4")->applyFromArray([
            "font" => ["size" => 10,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("B6")->applyFromArray([
            "font" => ["bold" => true, "size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("B7")->applyFromArray([
            "font" => ["bold" => true, "size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("B11")->applyFromArray([
            "font" => ["bold" => true, "size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("L2")->applyFromArray([
            "font" => ["bold" => true, "size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("M2")->applyFromArray([
            "font" => ["size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("C2")->applyFromArray([
            "font" => ["size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,],
        ]);
        $sheet->getStyle("D2")->applyFromArray([
            "font" => ["bold" => true, "size" => 12,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("D3")->applyFromArray([
            "font" => ["bold" => true, "size" => 12,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("J2")->applyFromArray([
            "font" => ["bold" => true, "size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,],
        ]);
        $sheet->getStyle("K2")->applyFromArray([
            "font" => ["size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,],
        ]);
        $sheet->getStyle("8")->applyFromArray([
            "font" => ["size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("9")->applyFromArray([
            "font" => ["size" => 11,],
            "alignment" => ["vertical" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, "horizontal" =>\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,],
        ]);
        $sheet->getStyle("B8")->applyFromArray([
            "font" => ["bold" => true],
        ]);
        $sheet->getStyle("F8")->applyFromArray([
            "font" => ["bold" => true],
        ]);
        $sheet->getStyle("I8")->applyFromArray([
            "font" => ["bold" => true],
        ]);
        $sheet->getStyle("L8")->applyFromArray([
            "font" => ["bold" => true],
        ]);
        $sheet->getStyle("B9")->applyFromArray([
            "font" => ["bold" => true],
        ]);
        $sheet->getStyle("D9")->applyFromArray([
            "font" => ["bold" => true],
        ]);
        $sheet->getStyle("I9")->applyFromArray([
            "font" => ["bold" => true],
        ]);
        $sheet
            ->getStyle("B2:M2")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);


        $sheet->getStyle($rango)->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('FFFFFF');

        $styleArray = [
            'borders' => [
                'top' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
                'left' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
                'right' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
                'bottom' => [
                    'borderStyle' => Border::BORDER_DOUBLE,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];  
        $sheet->getStyle($rango)->applyFromArray($styleArray);
        $sheet
            ->getStyle("B6:M6")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet
            ->getStyle("B7:M7")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet
            ->getStyle("B8:M8")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet
            ->getStyle("B9:M9")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet
            ->getStyle("B11:M11")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $sheet->getColumnDimension("A")->setWidth(5);
        $sheet->getColumnDimension("B")->setWidth(13);
        $sheet->getColumnDimension("C")->setWidth(15);
        $sheet->getColumnDimension("D")->setWidth(15);
        $sheet->getColumnDimension("E")->setWidth(10);
        $sheet->getColumnDimension("F")->setWidth(20);
        $sheet->getColumnDimension("G")->setWidth(10);
        $sheet->getColumnDimension("H")->setWidth(20);
        $sheet->getColumnDimension("I")->setWidth(15);
        $sheet->getColumnDimension("J")->setWidth(15);
        $sheet->getColumnDimension("K")->setWidth(18);
        $sheet->getColumnDimension("L")->setWidth(20);
        $sheet->getColumnDimension("M")->setWidth(20);

        $row = 5;
        $index =0;

        $date = date('Y-m-d');
        // Guardar archivo y descargar
        $writer = new Xlsx($spreadsheet);
        $fileName = "cotizacion_clientes{$date}.xlsx";
        $filePath = storage_path("app/public/{$fileName}");
        $writer->save($filePath);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    public function ObtenerTotalesItemCotizacion(Request $request)  {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $id_item = $datos->idItem;

            $item_cotizacion = CotizacionItem::where('id', $id_item)
                ->first();

            if (!$item_cotizacion) {
                return response()->json(['error' => 'Item de cotización no encontrado'], 404);
            };

            $valor_total = $item_cotizacion->valor_total;
            $valor_m2 = $item_cotizacion->valor_m2;
            $valor_unit = $item_cotizacion->valor_unit;

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Datos de cotización obtenida exitosamente.',
                'id_item' => $id_item,
                'item_cotizacion' => $item_cotizacion,
                'valor_total' => $valor_total,
                'valor_m2' => $valor_m2,
                'valor_unit' => $valor_unit,
            ]);

          
          
          
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al obtener los datos de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function RecalcularItemsMasivo(Request $request) {
        try {
            $datos = json_decode($request->data);
            $items = $datos->items;
            foreach (collect($items)->pluck('id_cotizacion')->unique() as $id_cotizacion_item) {
                if ($noEditable = $this->ValidarCotizacionEditable($id_cotizacion_item)) {
                    return $noEditable;
                }
            }

            $items_procesados = 0;
            $items_exitosos = 0;
            $items_con_error = 0;
            $errores = [];

            // Procesar cada item en su propia transacción para asegurar que se completen
            // Si un item falla, los demás pueden seguir procesándose
            foreach ($items as $item) {
                try {
                    $items_procesados++;
                    
                    // Procesar cada item en su propia transacción para asegurar atomicidad
                    DB::transaction(function () use ($item, &$items_exitosos, &$items_con_error, &$errores) {
                        $id_cotizacion = $item->id_cotizacion;
                        $id_item = $item->id_item;
                        
                        // Llamar al método de recálculo
                        $resultado = $this->RecalcularValorItemCotizacionInterno($id_cotizacion, $id_item);
                        
                        if ($resultado['status'] === 'success' || $resultado['status'] === 'warning') {
                            // Éxito o advertencia: guardar los cambios
                            $items_exitosos++;
                            if (!empty($resultado['errores'])) {
                                foreach ($resultado['errores'] as $error) {
                                    $errores[] = "Item ID {$id_item}: {$error}";
                                }
                            }
                        } else {
                            // Error: revertir la transacción de este item
                            $errores[] = "Item ID {$id_item}: {$resultado['mensaje']}";
                            throw new \Exception($resultado['mensaje']);
                        }
                    });
                } catch (\Throwable $th) {
                    $items_con_error++;
                    $errores[] = "Item ID {$item->id_item}: " . $th->getMessage();
                }
            }

            // Construir mensaje de respuesta
            $mensaje = "Recálculo completado. {$items_exitosos} de {$items_procesados} items recalculados exitosamente.";
            if ($items_con_error > 0) {
                $mensaje .= " {$items_con_error} items con errores.";
            }
            if (!empty($errores)) {
                $mensaje .= " Se encontraron " . count($errores) . " errores.";
            }

            return response()->json([
                'status' => $items_con_error === 0 ? 'success' : ($items_exitosos > 0 ? 'warning' : 'error'),
                'titulo' => $items_con_error === 0 ? 'Éxito' : ($items_exitosos > 0 ? 'Advertencia' : 'Error'),
                'mensaje' => $mensaje,
                'items_procesados' => $items_procesados,
                'items_exitosos' => $items_exitosos,
                'items_con_error' => $items_con_error,
                'errores' => $errores,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al recalcular los items: ' . $th->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Método auxiliar que ejecuta la lógica de recálculo sin retornar respuesta HTTP
     * Retorna un array con el resultado en lugar de una respuesta JSON
     */
    private function RecalcularValorItemCotizacionInterno($id_cotizacion, $id_item) {
        try {
            // Validar que el item existe
            $item_cotizacion = CotizacionItem::find($id_item);
            if (!$item_cotizacion) {
                return [
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Item de cotización no encontrado.',
                    'errores' => []
                ];
            }

            // Validar que la cotización existe
            $cotizacion = Cotizacion::find($id_cotizacion);
            if (!$cotizacion) {
                return [
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Cotización no encontrada.',
                    'errores' => []
                ];
            }

            // Obtener todas las composiciones del item
            $composiciones = CotizacionItemComposicion::where('id_cotizacion_item', $id_item)
                ->where('estado', 1)
                ->get();

            if ($composiciones->isEmpty()) {
                return [
                    'status' => 'success',
                    'titulo' => 'Éxito',
                    'mensaje' => 'No hay composiciones para recalcular en este item.',
                    'errores' => []
                ];
            }

            // Mapeo de tipos numéricos a string
            $tipos_articulos = [
                1 => 'ventaneria',
                2 => 'accesorio',
                3 => 'perfil',
                4 => 'vidrio',
                5 => 'servicio'
            ];

            $lineas_recalculadas = 0;
            $errores = [];

            // Procesar cada composición
            foreach ($composiciones as $composicion) {
                // Obtener todas las líneas de la composición
                $lines_composicion = CotizacionItemComposicionLine::where('id_composicion', $composicion->id)
                    ->where('estado', 1)
                    ->get();

                // Recalcular cada línea
                foreach ($lines_composicion as $line) {
                    // Validar que la línea tiene los datos necesarios
                    if (!$line->tipo || !$line->id_articulo) {
                        continue;
                    }

                    // Obtener el tipo de artículo como string
                    $tipo_articulo = $tipos_articulos[$line->tipo] ?? null;
                    if (!$tipo_articulo) {
                        $errores[] = "Línea ID {$line->id}: Tipo de artículo no válido ({$line->tipo})";
                        continue;
                    }

                    // Preparar parámetros para recalcular
                    $parametros = [
                        'idCotizacion' => $id_cotizacion,
                        'idCotizacionItem' => $id_item,
                        'idComposicionLine' => $line->id,
                        'tipoArticulo' => $tipo_articulo,
                        'idArticulo' => $line->id_articulo,
                        'idTipologia' => $line->tipologia ?? 0,
                        'cantidad' => $line->cantidad ?? 0,
                        'largo' => $line->largo ?? 0,
                        'alto' => $line->alto ?? 0,
                    ];

                    // Recalcular valores de la línea
                    $resultado_calculo = $this->CalcularValoresItemComposicionLine($parametros);

                    if ($resultado_calculo['status'] === 'success') {
                        // Actualizar la línea con los nuevos valores
                        $line->valor_unit = $resultado_calculo['valor_unitario'] ?? $line->valor_unit;
                        $line->valor_total = $resultado_calculo['valor_total'] ?? $line->valor_total;
                        $line->total = $resultado_calculo['total'] ?? $line->total;
                        $line->id_precio = $resultado_calculo['id_precio'] ?? $line->id_precio;
                        
                        // Actualizar alertas si existen
                        if (isset($resultado_calculo['alerta'])) {
                            $line->alerta = $resultado_calculo['alerta'];
                        }
                        
                        // Actualizar flags de fuera de rango
                        if (isset($resultado_calculo['fuera_rango_alto'])) {
                            $line->fuera_rango_alto = $resultado_calculo['fuera_rango_alto'] ? 1 : 0;
                        }
                        if (isset($resultado_calculo['fuera_rango_largo'])) {
                            $line->fuera_rango_largo = $resultado_calculo['fuera_rango_largo'] ? 1 : 0;
                        }

                        $line->id_usuario_modifica = auth()->user()->id;
                        $line->updated_at = date('Y-m-d H:i:s');
                        $line->save();

                        $lineas_recalculadas++;
                    } else {
                        $errores[] = "Línea ID {$line->id}: {$resultado_calculo['mensaje']}";
                    }
                }

                // Calcular totales de la composición
                $resultado_composicion = $this->CalcularTotalesComposicion($composicion->id);
                if ($resultado_composicion['status'] !== 'success') {
                    $errores[] = "Composición ID {$composicion->id}: {$resultado_composicion['mensaje']}";
                }
            }

            // Calcular totales del item
            $parametros_item = [
                'idCotizacion' => $id_cotizacion,
                'idItem' => $id_item,
            ];
            $resultado_item = $this->CalcularTotalesItemCotizacion($parametros_item);
            if ($resultado_item['status'] !== 'success') {
                $errores[] = "Item ID {$id_item}: {$resultado_item['mensaje']}";
            }

            // Calcular totales de la cotización
            $resultado_cotizacion = $this->CalcularTotalesCotizacion($id_cotizacion);
            if ($resultado_cotizacion['status'] !== 'success') {
                $errores[] = "Cotización ID {$id_cotizacion}: {$resultado_cotizacion['mensaje']}";
            }

            $mensaje = "Recálculo completado. {$lineas_recalculadas} líneas recalculadas.";
            if (!empty($errores)) {
                $mensaje .= " Se encontraron " . count($errores) . " errores.";
            }

            return [
                'status' => empty($errores) ? 'success' : 'warning',
                'titulo' => empty($errores) ? 'Éxito' : 'Advertencia',
                'mensaje' => $mensaje,
                'lineas_recalculadas' => $lineas_recalculadas,
                'errores' => $errores,
            ];

        } catch (\Throwable $th) {
            return [
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al recalcular el valor del item: ' . $th->getMessage(),
                'errores' => []
            ];
        }
    }

    /**
     * Recalcula el valor de un item de cotización
     * Ejecuta el proceso completo de recálculo: líneas -> composiciones -> item -> cotización
     */
    // public function RecalcularValorItemCotizacion($id_cotizacion, $id_item) {
    //     try {
    //         // $datos = json_decode($request->data);
    //         // $id_cotizacion = 1;
    //         // $id_item = 1;

    //         // Validar que el item existe
    //         $item_cotizacion = CotizacionItem::find($id_item);
    //         if (!$item_cotizacion) {
    //             return response()->json([
    //                 'status' => 'error',
    //                 'titulo' => 'Error',
    //                 'mensaje' => 'Item de cotización no encontrado.'
    //             ], 404);
    //         }

    //         // Validar que la cotización existe
    //         $cotizacion = Cotizacion::find($id_cotizacion);
    //         if (!$cotizacion) {
    //             return response()->json([
    //                 'status' => 'error',
    //                 'titulo' => 'Error',
    //                 'mensaje' => 'Cotización no encontrada.'
    //             ], 404);
    //         }

    //         // Obtener todas las composiciones del item
    //         $composiciones = CotizacionItemComposicion::where('id_cotizacion_item', $id_item)
    //             ->where('estado', 1)
    //             ->get();

    //         if ($composiciones->isEmpty()) {
    //             return response()->json([
    //                 'status' => 'success',
    //                 'titulo' => 'Éxito',
    //                 'mensaje' => 'No hay composiciones para recalcular en este item.',
    //             ]);
    //         }

    //         // Mapeo de tipos numéricos a string
    //         $tipos_articulos = [
    //             1 => 'ventaneria',
    //             2 => 'accesorio',
    //             3 => 'perfil',
    //             4 => 'vidrio',
    //             5 => 'servicio'
    //         ];

    //         $lineas_recalculadas = 0;
    //         $errores = [];

    //         // Procesar cada composición
    //         foreach ($composiciones as $composicion) {
    //             // Obtener todas las líneas de la composición
    //             $lines_composicion = CotizacionItemComposicionLine::where('id_composicion', $composicion->id)
    //                 ->where('estado', 1)
    //                 ->get();

    //             // Recalcular cada línea
    //             foreach ($lines_composicion as $line) {
    //                 // Validar que la línea tiene los datos necesarios
    //                 if (!$line->tipo || !$line->id_articulo) {
    //                     continue;
    //                 }

    //                 // Obtener el tipo de artículo como string
    //                 $tipo_articulo = $tipos_articulos[$line->tipo] ?? null;
    //                 if (!$tipo_articulo) {
    //                     $errores[] = "Línea ID {$line->id}: Tipo de artículo no válido ({$line->tipo})";
    //                     continue;
    //                 }

    //                 // Preparar parámetros para recalcular
    //                 $parametros = [
    //                     'idCotizacion' => $id_cotizacion,
    //                     'idCotizacionItem' => $id_item,
    //                     'idComposicionLine' => $line->id,
    //                     'tipoArticulo' => $tipo_articulo,
    //                     'idArticulo' => $line->id_articulo,
    //                     'idTipologia' => $line->tipologia ?? 0,
    //                     'cantidad' => $line->cantidad ?? 0,
    //                     'largo' => $line->largo ?? 0,
    //                     'alto' => $line->alto ?? 0,
    //                 ];

    //                 // Recalcular valores de la línea
    //                 $resultado_calculo = $this->CalcularValoresItemComposicionLine($parametros);

    //                 if ($resultado_calculo['status'] === 'success') {
    //                     // Actualizar la línea con los nuevos valores
    //                     $line->valor_unit = $resultado_calculo['valor_unitario'] ?? $line->valor_unit;
    //                     $line->valor_total = $resultado_calculo['valor_total'] ?? $line->valor_total;
    //                     $line->total = $resultado_calculo['total'] ?? $line->total;
    //                     $line->id_precio = $resultado_calculo['id_precio'] ?? $line->id_precio;
                        
    //                     // Actualizar alertas si existen
    //                     if (isset($resultado_calculo['alerta'])) {
    //                         $line->alerta = $resultado_calculo['alerta'];
    //                     }
                        
    //                     // Actualizar flags de fuera de rango
    //                     if (isset($resultado_calculo['fuera_rango_alto'])) {
    //                         $line->fuera_rango_alto = $resultado_calculo['fuera_rango_alto'] ? 1 : 0;
    //                     }
    //                     if (isset($resultado_calculo['fuera_rango_largo'])) {
    //                         $line->fuera_rango_largo = $resultado_calculo['fuera_rango_largo'] ? 1 : 0;
    //                     }

    //                     $line->id_usuario_modifica = auth()->user()->id;
    //                     $line->updated_at = date('Y-m-d H:i:s');
    //                     $line->save();

    //                     $lineas_recalculadas++;
    //                 } else {
    //                     $errores[] = "Línea ID {$line->id}: {$resultado_calculo['mensaje']}";
    //                 }
    //             }

    //             // Calcular totales de la composición
    //             $resultado_composicion = $this->CalcularTotalesComposicion($composicion->id);
    //             if ($resultado_composicion['status'] !== 'success') {
    //                 $errores[] = "Composición ID {$composicion->id}: {$resultado_composicion['mensaje']}";
    //             }
    //         }

    //         // Calcular totales del item
    //         $parametros_item = [
    //             'idCotizacion' => $id_cotizacion,
    //             'idItem' => $id_item,
    //         ];
    //         $resultado_item = $this->CalcularTotalesItemCotizacion($parametros_item);
    //         if ($resultado_item['status'] !== 'success') {
    //             $errores[] = "Item ID {$id_item}: {$resultado_item['mensaje']}";
    //         }

    //         // Calcular totales de la cotización
    //         $resultado_cotizacion = $this->CalcularTotalesCotizacion($id_cotizacion);
    //         if ($resultado_cotizacion['status'] !== 'success') {
    //             $errores[] = "Cotización ID {$id_cotizacion}: {$resultado_cotizacion['mensaje']}";
    //         }

    //         // Obtener los totales actualizados del item
    //         $item_actualizado = CotizacionItem::find($id_item);

    //         $mensaje = "Recálculo completado. {$lineas_recalculadas} líneas recalculadas.";
    //         if (!empty($errores)) {
    //             $mensaje .= " Se encontraron " . count($errores) . " errores.";
    //         }

    //         return response()->json([
    //             'status' => empty($errores) ? 'success' : 'warning',
    //             'titulo' => empty($errores) ? 'Éxito' : 'Advertencia',
    //             'mensaje' => $mensaje,
    //             'lineas_recalculadas' => $lineas_recalculadas,
    //             'errores' => $errores,
    //             'item_actualizado' => [
    //                 'id' => $item_actualizado->id,
    //                 'valor_total' => $item_actualizado->valor_total,
    //                 'valor_m2' => $item_actualizado->valor_m2,
    //                 'valor_unit' => $item_actualizado->valor_unit,
    //                 'area_composiciones_total' => $item_actualizado->area_composiciones_total,
    //             ],
    //         ]);

    //     } catch (\Throwable $th) {
    //         return response()->json([
    //             'status' => 'error',
    //             'titulo' => 'Error',
    //             'mensaje' => 'Ocurrió un error al recalcular el valor del item: ' . $th->getMessage(),
    //         ], 500);
    //     }
    // }

    public function GenerarPDFCotizacion(Request $request) {
        $datos = json_decode($request->data);
        $id_cotizacion = $datos->idCotizacion;
        $idVersion = $datos->idVersion;
        $informacion_general ="";
        $datosItems ="";
        $mensaje = "";
        $tipoExportable = $datos->tipoExportable;
        try {

            $versionCotizacion = DB::table('cotizaciones_versiones')
            ->select('cotizaciones_versiones.id_parametros as parametro',
                'cotizaciones_versiones.ids_items',
                'cotizaciones_versiones.ids_adicionales',
                'cotizaciones_versiones.id_totales_cotizacion')
            ->where('id_cotizacion','=', $id_cotizacion)
            ->where('id', $idVersion)
            ->first();
        
            $ids = [];
            $ids_adicionales = [];

            if ($versionCotizacion && $versionCotizacion->ids_items) {
                $ids = json_decode($versionCotizacion->ids_items, true);
            }
            if ($versionCotizacion && $versionCotizacion->ids_adicionales) {
                $ids_adicionales = json_decode($versionCotizacion->ids_adicionales, true);
            }

            $parametros = DB::table('cotizaciones_parametros')
                ->select('cotizaciones_parametros.*')
                ->where('id',$versionCotizacion->parametro)
            ->first();

            $acabado_aluminio = DB::table('acabados')->where('id', $parametros->id_acabado_aluminio ?? 0)->first()->tratamiento_fppro ?? 'N/A';

            $costos_totales =DB::table('cotizaciones_totales as ct')
                ->select(        

                    // Porcentajes
                    'ct.porcentaje_descuento            AS porcentaje_descuento',
                    'ct.porcentaje_administracion       AS porcentaje_administracion',
                    'ct.porcentaje_imprevistos          AS porcentaje_imprevistos',
                    'ct.porcentaje_utilidad             AS porcentaje_utilidad',
                    'ct.porcentaje_iva                  AS porcentaje_iva',

                    // Valores de AIU y totales
                    'ct.base                            AS costo_directo',
                    'ct.descuento                       AS valor_descuento',
                    'ct.sub_total_1                     AS sub_total_1',
                    'ct.sub_total_2                     AS sub_total_2',
                    'ct.valor_administracion            AS valor_administracion',
                    'ct.valor_imprevistos               AS valor_imprevistos',
                    'ct.valor_utilidad                  AS valor_utilidad',
                    'ct.valor_iva                       AS valor_iva',
                    'ct.total                           AS valor_total',)

                ->where('ct.id', $versionCotizacion->id_totales_cotizacion)
            ->first();


            // INFORMACION DE COTIZACION ENCABEZADO Y TOTALES//
            $informacion_general = DB::table('cotizaciones AS c')
                ->join('obras AS o',   'c.id_obra',          '=', 'o.id')
                ->join('terceros AS t','c.id_tercero',       '=', 't.id')
                ->join('municipios AS m','o.idMunicipio',    '=', 'm.id_municipio')
                ->join('departamentos AS d','m.departamento_id','=','d.id_departamento')
                ->join('cotizaciones_totales AS ct','ct.id_cotizacion','=','c.id')

                ->where('c.id', $parametros->id_cotizacion)
                ->select([
                    DB::raw('DATE(c.created_at) AS fecha_creacion'),

                    // Datos de obra y cotización
                    'o.nombre                           AS nombre_obra',
                    'c.codigo                           AS codigo_cotizacion',

                    // Datos de cliente
                    't.nombreCompletoBusqueda           AS nombre_cliente',
                    't.telefono                         AS telefono_cliente',
                    't.email                            AS email_cliente',

                    // Dirección y ciudad de la obra
                    'o.direccion                        AS direccion_obra',
                    DB::raw("CONCAT(UPPER(m.municipio), ', ', UPPER(d.departamento)) AS ciudad_obra"),

                    // Suma de area_total de los items de la cotización
                    DB::raw("(SELECT SUM(area_total) 
                        FROM cotizaciones_items 
                        WHERE id_cotizacion = c.id
                        ) AS area_total"),
                ])
            ->first();  

                
        $datosItems = DB::table('cotizaciones_items AS i')
            // Primero, un join a las composiciones (sin filtrar)
            ->leftJoin('cotizaciones_items_composiciones AS c', 'c.id_cotizacion_item', '=', 'i.id')
            
            // Luego un único join a composición_lines PERO sólo tipo=4 (los vidrios)
            ->leftJoin('cotizaciones_items_composiciones_lines AS lv', function($join) {
                $join->on('lv.id_composicion', '=', 'c.id')
                    ->where('lv.tipo', 4);
            })
            
            // Y de lv sacamos directamente el vidrio y el tipo
            ->leftJoin('vidrios_paneles AS vp', 'vp.id', '=', 'lv.id_articulo')
            
            ->whereIn('i.id', $ids)
            
            ->select([
                'i.id            AS id_item',
                'i.serie',
                'i.referencia        AS tipo',            // ahora viene sólo de la línea tipo=4
                'i.ubicacion',
                'i.largo',
                'i.alto',
                'i.cantidad',
                'i.area_total as area',
                'i.valor_unit as precio_unitario',
                'i.valor_total as precio_total',
                'i.valor_m2 as precio_mt2',
                // concatena las descripciones de VIDRIO (puede haber varias líneas tipo=4)
                DB::raw("GROUP_CONCAT(DISTINCT vp.descripcion SEPARATOR ', ') AS vidrio"),
                'i.notas as nota',
                DB::raw("'' AS observacion"),
            ])
            
            // Agrupa *únicamente* por los campos de i y por lv.tipo (que ahora es 1-a-1 con i)
            ->groupBy([
                'i.id',
                'i.serie',
                'i.referencia',
                'i.ubicacion',
                'i.largo',
                'i.alto',
                'i.cantidad',
                'i.area_total',
                'i.valor_unit',
                'i.valor_total',
                'i.valor_m2',
                'i.notas',
            ])
            
            ->get()
            ->map(function($item){
                return (array) $item;
            })
            ->all();
            
            $costoDirecto = 0;
            if ($tipoExportable == 'suministros' ) {
                $porcentaje = intval($costos_totales->porcentaje_descuento ?? 0);
                foreach ($datosItems as &$item) {
                    $item['precio_mt2'] = $item['precio_mt2'] * 0.9;
                    $item['precio_total'] = $item['precio_mt2'] * $item['area'];
                    $costoDirecto += $item['precio_total'];
                    $item['precio_unitario'] = $item['precio_total'] / $item['cantidad'];
                }
                unset($item);

                if ($porcentaje != 0) {
                    $costos_totales->costo_directo = $costoDirecto;
                    $total_descuento = $costoDirecto * ($porcentaje / 100);
                    $costos_totales->valor_descuento = $total_descuento;
                    $subTotal = $costoDirecto - $total_descuento;
                    $costos_totales->sub_total_1 = $subTotal;
                    $valor_iva = $subTotal * 0.19;
                    $costos_totales->valor_iva = $valor_iva;
                    $costo_total = $subTotal + $valor_iva;
                    $costos_totales->valor_total = $costo_total;
                }else{
                    $costos_totales->costo_directo = $costoDirecto;
                    $valor_iva = $costoDirecto * 0.19;
                    $costos_totales->valor_iva = $valor_iva;
                    $costo_total = $costoDirecto + $valor_iva;
                    $costos_totales->valor_total = $costo_total;
                }
            }

            if ($tipoExportable == 'instalacion' ) {
                
                $porcentaje = intval($costos_totales->porcentaje_descuento ?? 0);
                $porcentajeAdministracion = 12;
                $porcentajeImprevistos = 2;
                $porcentajeUtilidad = 6;

                foreach ($datosItems as &$item) {
                    $item['precio_mt2'] = $item['precio_mt2']*0.098233449;
                    $item['precio_total'] = $item['precio_mt2']*$item['area'];
                    $costoDirecto += $item['precio_total'];
                    $item['precio_unitario'] = $item['precio_total']/$item['cantidad'];
                };
                unset($item);

                if ($porcentaje != 0) {
                    $costos_totales->costo_directo = $costoDirecto;
                    $total_descuento = $costoDirecto * ($porcentaje / 100);
                    $costos_totales->valor_descuento = $total_descuento;
                    $subTotal = $costoDirecto - $total_descuento;
                    $costos_totales->sub_total_1 = $subTotal;

                    $costos_totales->valor_administracion = $subTotal * ($porcentajeAdministracion / 100); 
                    $costos_totales->valor_imprevistos = $subTotal * ($porcentajeImprevistos / 100); 
                    $costos_totales->valor_utilidad= $subTotal * ($porcentajeUtilidad / 100); 

                    $costos_totales->sub_total_2 = $subTotal + $costos_totales->valor_administracion + $costos_totales->valor_imprevistos + $costos_totales->valor_utilidad;
                    $costos_totales->valor_iva = $costos_totales->valor_utilidad * 0.19;
                    $costos_totales->valor_total = $costos_totales->sub_total_2 + $costos_totales->valor_iva;
                }else{
                    $costos_totales->costo_directo = $costoDirecto;

                    $costos_totales->valor_administracion = $costoDirecto * ($porcentajeAdministracion / 100); 
                    $costos_totales->valor_imprevistos = $costoDirecto * ($porcentajeImprevistos / 100); 
                    $costos_totales->valor_utilidad= $costoDirecto * ($porcentajeUtilidad / 100); 

                    $costos_totales->sub_total_2 = $costoDirecto + $costos_totales->valor_administracion + $costos_totales->valor_imprevistos + $costos_totales->valor_utilidad;
                    $costos_totales->valor_iva = $costos_totales->valor_utilidad * 0.19;
                    $costos_totales->valor_total = $costos_totales->sub_total_2 + $costos_totales->valor_iva;
                }
            }



            $datosAdicionales = DB::table('cotizaciones_adicionales')
                ->select('adicionales_cotizaciones.descripcion as descripcion',
                    'adicionales_cotizaciones.precio as precio',
                    'cotizaciones_adicionales.valor_total as total_adicional')
                ->leftJoin('adicionales_cotizaciones','adicionales_cotizaciones.id','cotizaciones_adicionales.id_adicional')
                ->whereIn('cotizaciones_adicionales.id', $ids_adicionales)
            ->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Datos de cotización obtenida exitosamente.',
                'encabezadoCotizacion' => $informacion_general,
                'itemsCotizacion' => $datosItems,
                'adicionales' =>$datosAdicionales,
                'costos_totales' =>$costos_totales,
                'parametros' =>$parametros,
                'acabado_aluminio' =>$acabado_aluminio,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al obtener los datos de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function ObtenerCostosItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion_item = $datos->idItemCotizacion;

            $totales_item = CotizacionItemTotal::where('id_cotizacion_item', $id_cotizacion_item)
                ->first();

            $id_cotizacion = $totales_item->id_cotizacion;
            // $cotizacion = Cotizacion::find($id_cotizacion);
            $parametros_cotizacion = CotizacionParametro::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->first();
            $id_configuracion_cotizacion = $parametros_cotizacion->id_configuracion_cotizacion;
            $id_tipo_iva = $parametros_cotizacion->id_tipo_iva;

            $tipo_iva = TipoIva::find($id_tipo_iva);
            $porcentaje_iva = $tipo_iva->porcentaje ?? 0;

            $aplica_sobre = $tipo_iva->aplica_sobre;

            $vlr_unit_ventaneria = $totales_item->vlr_unit_ventaneria;
            $vlr_total_ventaneria = $totales_item->vlr_total_ventaneria;

            $vlr_unit_perfiles = $totales_item->vlr_unit_perfiles;
            $vlr_total_perfiles = $totales_item->vlr_total_perfiles;

            $vlr_unit_accesorios = $totales_item->vlr_unit_accesorios;
            $vlr_total_accesorios = $totales_item->vlr_total_accesorios;

            $vlr_unit_vidrios = $totales_item->vlr_unit_vidrios;
            $vlr_total_vidrios = $totales_item->vlr_total_vidrios;

            $vlr_unitario_materiales = $totales_item->vlr_unitario_materiales;
            $vlr_total_materiales = $totales_item->vlr_total_materiales;

            $vlr_unit_mano_obra_ensamble = $totales_item->vlr_unit_mano_obra_ensamble;
            $vlr_total_mano_obra_ensamble = $totales_item->vlr_total_mano_obra_ensamble;

            $vlr_unit_mano_obra_instalacion = $totales_item->vlr_unit_mano_obra_instalacion;
            $vlr_total_mano_obra_instalacion = $totales_item->vlr_total_mano_obra_instalacion;

            $vlr_unit_costo_neto = $totales_item->vlr_unit_costo_neto;
            $vlr_total_costo_neto = $totales_item->vlr_total_costo_neto;

            $vlr_unit_gastos_generales = $totales_item->vlr_unit_gastos_generales;
            $vlr_total_gastos_generales = $totales_item->vlr_total_gastos_generales;

            $vlr_unit_costo_industrial = $totales_item->vlr_unit_costo_industrial;
            $vlr_total_costo_industrial = $totales_item->vlr_total_costo_industrial;

            $vlr_unit_comision = $totales_item->vlr_unit_comision;
            $vlr_total_comision = $totales_item->vlr_total_comision;

            $sub_total_1_unit = $totales_item->sub_total_1_unit;
            $sub_total_1_total = $totales_item->sub_total_1_total;

            $vlr_unit_aiu = $totales_item->vlr_unit_aiu;
            $vlr_total_aiu = $totales_item->vlr_total_aiu;

            $vlr_unit_viatico = $totales_item->vlr_unit_viatico;
            $vlr_total_viatico = $totales_item->vlr_total_viatico;

            $vlr_unit_incremento = $totales_item->vlr_unit_incremento;
            $vlr_total_incremento = $totales_item->vlr_total_incremento;

            $sub_total_2_unit = $totales_item->sub_total_2_unit;
            $sub_total_2_total = $totales_item->sub_total_2_total;

            $vlr_unit_iva = $totales_item->vlr_unit_iva;
            $vlr_total_iva = $totales_item->vlr_total_iva;

            $vlr_unit = $totales_item->vlr_unit;
            $vlr_total = $totales_item->vlr_total;

            $porcentaje_gastos_generales = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 1) // tipo rubro 1 = gastos generales
                ->sum('line.porcentaje');

            $porcentaje_comision = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 2) // tipo rubro 2 = comision
                ->sum('line.porcentaje');


            $porcentaje_aiu = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 3) // tipo rubro 3 = AIU
                ->sum('line.porcentaje');


            $porcentaje_viaticos_fijos = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('line.is_variable', '!=', 1) // Solo si no es variable
                ->where('rubro.tipo', 4) // tipo rubro 4 = viaticos
                ->sum('line.porcentaje');
            
            $has_residente_tiempo_completo = $parametros_cotizacion->has_residente_tiempo_completo ?? 0;
            $has_contenedor = $parametros_cotizacion->has_contenedor ?? 0;
            $has_viaticos_personal = $parametros_cotizacion->has_viaticos_personal ?? 0;

            if ($has_residente_tiempo_completo == 1) {

                $porcentaje_residente_tiempo_completo = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 8) // Rubro 8 = Residente tiempo completo
                    ->value('porcentaje');

                $porcentaje_viaticos_fijos += $porcentaje_residente_tiempo_completo;

            }
            
            if ($has_contenedor == 1) {

                $porcentaje_contenedor = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 9) // Rubro 9 = Contenedor
                    ->value('porcentaje');

                $porcentaje_viaticos_fijos += $porcentaje_contenedor;

            }
            
            if ($has_viaticos_personal == 1) {

                $porcentaje_viaticos_personal = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 10) // Rubro 10 = Viáticos personal
                    ->value('porcentaje');

                $porcentaje_viaticos_fijos += $porcentaje_viaticos_personal;

            }


            $porcentaje_incremento = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 5) // tipo rubro 5 = incrementos
                ->sum('line.porcentaje');

            // Calcular porcentajes de materiales sobre el total de materiales
            $porcentaje_ventaneria_materiales = ($vlr_total_materiales > 0) ? ($vlr_total_ventaneria / $vlr_total_materiales * 100) : 0;
            $porcentaje_perfiles_materiales = ($vlr_total_materiales > 0) ? ($vlr_total_perfiles / $vlr_total_materiales * 100) : 0;
            $porcentaje_accesorios_materiales = ($vlr_total_materiales > 0) ? ($vlr_total_accesorios / $vlr_total_materiales * 100) : 0;
            $porcentaje_vidrios_materiales = ($vlr_total_materiales > 0) ? ($vlr_total_vidrios / $vlr_total_materiales * 100) : 0;

            // Calcular porcentajes de mano de obra sobre el costo neto
            $porcentaje_mano_obra_ensamble_costo_neto = ($vlr_total_costo_neto > 0) ? ($vlr_total_mano_obra_ensamble / $vlr_total_costo_neto * 100) : 0;
            $porcentaje_mano_obra_instalacion_costo_neto = ($vlr_total_costo_neto > 0) ? ($vlr_total_mano_obra_instalacion / $vlr_total_costo_neto * 100) : 0;

            
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Datos de costos obtenidos exitosamente.',
                'id_cotizacion' => $id_cotizacion,
                'id_cotizacion_item' => $id_cotizacion_item,
                'vlr_unit_ventaneria' => $vlr_unit_ventaneria,
                'vlr_total_ventaneria' => $vlr_total_ventaneria,
                'vlr_unit_perfiles' => $vlr_unit_perfiles,
                'vlr_total_perfiles' => $vlr_total_perfiles,
                'vlr_unit_accesorios' => $vlr_unit_accesorios,
                'vlr_total_accesorios' => $vlr_total_accesorios,
                'vlr_unit_vidrios' => $vlr_unit_vidrios,
                'vlr_total_vidrios' => $vlr_total_vidrios,
                'vlr_unitario_materiales' => $vlr_unitario_materiales,
                'vlr_total_materiales' => $vlr_total_materiales,
                // Porcentajes de materiales sobre total de materiales
                'porcentaje_ventaneria_materiales' => $porcentaje_ventaneria_materiales,
                'porcentaje_perfiles_materiales' => $porcentaje_perfiles_materiales,
                'porcentaje_accesorios_materiales' => $porcentaje_accesorios_materiales,
                'porcentaje_vidrios_materiales' => $porcentaje_vidrios_materiales,
                'vlr_unit_mano_obra_ensamble' => $vlr_unit_mano_obra_ensamble,
                'vlr_total_mano_obra_ensamble' => $vlr_total_mano_obra_ensamble,
                'vlr_unit_mano_obra_instalacion' => $vlr_unit_mano_obra_instalacion,
                'vlr_total_mano_obra_instalacion' => $vlr_total_mano_obra_instalacion,
                // Porcentajes de mano de obra sobre costo neto
                'porcentaje_mano_obra_ensamble_costo_neto' => $porcentaje_mano_obra_ensamble_costo_neto,
                'porcentaje_mano_obra_instalacion_costo_neto' => $porcentaje_mano_obra_instalacion_costo_neto,
                'vlr_unit_costo_neto' => $vlr_unit_costo_neto,
                'vlr_total_costo_neto' => $vlr_total_costo_neto,
                'porcentaje_gastos_generales' => $porcentaje_gastos_generales,
                'vlr_unit_gastos_generales' => $vlr_unit_gastos_generales,
                'vlr_total_gastos_generales' => $vlr_total_gastos_generales,
                'vlr_unit_costo_industrial' => $vlr_unit_costo_industrial,
                'vlr_total_costo_industrial' => $vlr_total_costo_industrial,
                'porcentaje_comision' => $porcentaje_comision,
                'vlr_unit_comision' => $vlr_unit_comision,
                'vlr_total_comision' => $vlr_total_comision,
                'sub_total_1_unit' => $sub_total_1_unit,
                'sub_total_1_total' => $sub_total_1_total,
                'porcentaje_aiu' => $porcentaje_aiu,
                'vlr_unit_aiu' => $vlr_unit_aiu,
                'vlr_total_aiu' => $vlr_total_aiu,
                'porcentaje_viaticos_fijos' => $porcentaje_viaticos_fijos,
                'vlr_unit_viatico' => $vlr_unit_viatico,
                'vlr_total_viatico' => $vlr_total_viatico,
                'porcentaje_incremento' => $porcentaje_incremento,
                'vlr_unit_incremento' => $vlr_unit_incremento,
                'vlr_total_incremento' => $vlr_total_incremento,
                'sub_total_2_unit' => $sub_total_2_unit,
                'sub_total_2_total' => $sub_total_2_total,
                'porcentaje_iva' => $porcentaje_iva,
                'aplica_sobre' => $aplica_sobre,
                'vlr_unit_iva' => $vlr_unit_iva,
                'vlr_total_iva' => $vlr_total_iva,
                'vlr_unit' => $vlr_unit,
                'vlr_total' => $vlr_total,
            ]);






        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al obtener los costos del item de cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function ObtenerCostosTotalesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            // Obtener la configuración de la cotización
            $parametros_cotizacion = CotizacionParametro::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->first();
            $id_configuracion_cotizacion = $parametros_cotizacion->id_configuracion_cotizacion;
            $id_tipo_iva = $parametros_cotizacion->id_tipo_iva;

            $tipo_iva = TipoIva::find($id_tipo_iva);
            $porcentaje_iva = $tipo_iva->porcentaje ?? 0;
            $aplica_sobre = $tipo_iva->aplica_sobre;

            // Sumar todos los totales de items activos de la cotización
            $totales_cotizacion = DB::table('cotizaciones_items_totales as t')
                ->join('cotizaciones_items as i', 't.id_cotizacion_item', '=', 'i.id')
                ->where('t.id_cotizacion', $id_cotizacion)
                ->where('t.estado', 1)
                ->where('i.estado', 1)
                ->selectRaw('
                    SUM(t.vlr_unit_ventaneria) as vlr_unit_ventaneria,
                    SUM(t.vlr_total_ventaneria) as vlr_total_ventaneria,
                    SUM(t.vlr_unit_perfiles) as vlr_unit_perfiles,
                    SUM(t.vlr_total_perfiles) as vlr_total_perfiles,
                    SUM(t.vlr_unit_accesorios) as vlr_unit_accesorios,
                    SUM(t.vlr_total_accesorios) as vlr_total_accesorios,
                    SUM(t.vlr_unit_vidrios) as vlr_unit_vidrios,
                    SUM(t.vlr_total_vidrios) as vlr_total_vidrios,
                    SUM(t.vlr_unitario_materiales) as vlr_unitario_materiales,
                    SUM(t.vlr_total_materiales) as vlr_total_materiales,
                    SUM(t.vlr_unit_mano_obra_ensamble) as vlr_unit_mano_obra_ensamble,
                    SUM(t.vlr_total_mano_obra_ensamble) as vlr_total_mano_obra_ensamble,
                    SUM(t.vlr_unit_mano_obra_instalacion) as vlr_unit_mano_obra_instalacion,
                    SUM(t.vlr_total_mano_obra_instalacion) as vlr_total_mano_obra_instalacion,
                    SUM(t.vlr_unit_costo_neto) as vlr_unit_costo_neto,
                    SUM(t.vlr_total_costo_neto) as vlr_total_costo_neto,
                    SUM(t.vlr_unit_gastos_generales) as vlr_unit_gastos_generales,
                    SUM(t.vlr_total_gastos_generales) as vlr_total_gastos_generales,
                    SUM(t.vlr_unit_costo_industrial) as vlr_unit_costo_industrial,
                    SUM(t.vlr_total_costo_industrial) as vlr_total_costo_industrial,
                    SUM(t.vlr_unit_comision) as vlr_unit_comision,
                    SUM(t.vlr_total_comision) as vlr_total_comision,
                    SUM(t.sub_total_1_unit) as sub_total_1_unit,
                    SUM(t.sub_total_1_total) as sub_total_1_total,
                    SUM(t.vlr_unit_aiu) as vlr_unit_aiu,
                    SUM(t.vlr_total_aiu) as vlr_total_aiu,
                    SUM(t.vlr_unit_viatico) as vlr_unit_viatico,
                    SUM(t.vlr_total_viatico) as vlr_total_viatico,
                    SUM(t.vlr_unit_incremento) as vlr_unit_incremento,
                    SUM(t.vlr_total_incremento) as vlr_total_incremento,
                    SUM(t.sub_total_2_unit) as sub_total_2_unit,
                    SUM(t.sub_total_2_total) as sub_total_2_total,
                    SUM(t.vlr_unit_iva) as vlr_unit_iva,
                    SUM(t.vlr_total_iva) as vlr_total_iva,
                    SUM(t.vlr_unit) as vlr_unit,
                    SUM(t.vlr_total) as vlr_total,
                    SUM(i.cantidad) as cantidad_total,
                    SUM(i.area_total) as area_total
                ')
                ->first();

            // Extraer valores de la consulta
            $vlr_unit_ventaneria = $totales_cotizacion->vlr_unit_ventaneria ?? 0;
            $vlr_total_ventaneria = $totales_cotizacion->vlr_total_ventaneria ?? 0;
            $vlr_unit_perfiles = $totales_cotizacion->vlr_unit_perfiles ?? 0;
            $vlr_total_perfiles = $totales_cotizacion->vlr_total_perfiles ?? 0;
            $vlr_unit_accesorios = $totales_cotizacion->vlr_unit_accesorios ?? 0;
            $vlr_total_accesorios = $totales_cotizacion->vlr_total_accesorios ?? 0;
            $vlr_unit_vidrios = $totales_cotizacion->vlr_unit_vidrios ?? 0;
            $vlr_total_vidrios = $totales_cotizacion->vlr_total_vidrios ?? 0;
            $vlr_unitario_materiales = $totales_cotizacion->vlr_unitario_materiales ?? 0;
            $vlr_total_materiales = $totales_cotizacion->vlr_total_materiales ?? 0;
            $vlr_unit_mano_obra_ensamble = $totales_cotizacion->vlr_unit_mano_obra_ensamble ?? 0;
            $vlr_total_mano_obra_ensamble = $totales_cotizacion->vlr_total_mano_obra_ensamble ?? 0;
            $vlr_unit_mano_obra_instalacion = $totales_cotizacion->vlr_unit_mano_obra_instalacion ?? 0;
            $vlr_total_mano_obra_instalacion = $totales_cotizacion->vlr_total_mano_obra_instalacion ?? 0;
            $vlr_unit_costo_neto = $totales_cotizacion->vlr_unit_costo_neto ?? 0;
            $vlr_total_costo_neto = $totales_cotizacion->vlr_total_costo_neto ?? 0;
            $vlr_unit_gastos_generales = $totales_cotizacion->vlr_unit_gastos_generales ?? 0;
            $vlr_total_gastos_generales = $totales_cotizacion->vlr_total_gastos_generales ?? 0;
            $vlr_unit_costo_industrial = $totales_cotizacion->vlr_unit_costo_industrial ?? 0;
            $vlr_total_costo_industrial = $totales_cotizacion->vlr_total_costo_industrial ?? 0;
            $vlr_unit_comision = $totales_cotizacion->vlr_unit_comision ?? 0;
            $vlr_total_comision = $totales_cotizacion->vlr_total_comision ?? 0;
            $sub_total_1_unit = $totales_cotizacion->sub_total_1_unit ?? 0;
            $sub_total_1_total = $totales_cotizacion->sub_total_1_total ?? 0;
            $vlr_unit_aiu = $totales_cotizacion->vlr_unit_aiu ?? 0;
            $vlr_total_aiu = $totales_cotizacion->vlr_total_aiu ?? 0;
            $vlr_unit_viatico = $totales_cotizacion->vlr_unit_viatico ?? 0;
            $vlr_total_viatico = $totales_cotizacion->vlr_total_viatico ?? 0;
            $vlr_unit_incremento = $totales_cotizacion->vlr_unit_incremento ?? 0;
            $vlr_total_incremento = $totales_cotizacion->vlr_total_incremento ?? 0;
            $sub_total_2_unit = $totales_cotizacion->sub_total_2_unit ?? 0;
            $sub_total_2_total = $totales_cotizacion->sub_total_2_total ?? 0;
            $vlr_unit_iva = $totales_cotizacion->vlr_unit_iva ?? 0;
            $vlr_total_iva = $totales_cotizacion->vlr_total_iva ?? 0;
            $vlr_unit = $totales_cotizacion->vlr_unit ?? 0;
            $vlr_total = $totales_cotizacion->vlr_total ?? 0;
            $cantidad_total = $totales_cotizacion->cantidad_total ?? 0;
            $area_total = $totales_cotizacion->area_total ?? 0;

            // Obtener porcentajes de configuración (igual que la función individual)
            $porcentaje_gastos_generales = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 1)
                ->sum('line.porcentaje');

            $porcentaje_comision = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 2)
                ->sum('line.porcentaje');

            $porcentaje_aiu = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 3)
                ->sum('line.porcentaje');

            $porcentaje_viaticos_fijos = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('line.is_variable', '!=', 1)
                ->where('rubro.tipo', 4)
                ->sum('line.porcentaje');
            
            $has_residente_tiempo_completo = $parametros_cotizacion->has_residente_tiempo_completo ?? 0;
            $has_contenedor = $parametros_cotizacion->has_contenedor ?? 0;
            $has_viaticos_personal = $parametros_cotizacion->has_viaticos_personal ?? 0;

            if ($has_residente_tiempo_completo == 1) {
                $porcentaje_residente_tiempo_completo = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 8)
                    ->value('porcentaje');
                $porcentaje_viaticos_fijos += $porcentaje_residente_tiempo_completo;
            }
            
            if ($has_contenedor == 1) {
                $porcentaje_contenedor = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 9)
                    ->value('porcentaje');
                $porcentaje_viaticos_fijos += $porcentaje_contenedor;
            }
            
            if ($has_viaticos_personal == 1) {
                $porcentaje_viaticos_personal = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 10)
                    ->value('porcentaje');
                $porcentaje_viaticos_fijos += $porcentaje_viaticos_personal;
            }

            $porcentaje_incremento = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 5)
                ->sum('line.porcentaje');

            // Calcular porcentajes de materiales sobre el total de materiales
            $porcentaje_ventaneria_materiales = ($vlr_total_materiales > 0) ? ($vlr_total_ventaneria / $vlr_total_materiales * 100) : 0;
            $porcentaje_perfiles_materiales = ($vlr_total_materiales > 0) ? ($vlr_total_perfiles / $vlr_total_materiales * 100) : 0;
            $porcentaje_accesorios_materiales = ($vlr_total_materiales > 0) ? ($vlr_total_accesorios / $vlr_total_materiales * 100) : 0;
            $porcentaje_vidrios_materiales = ($vlr_total_materiales > 0) ? ($vlr_total_vidrios / $vlr_total_materiales * 100) : 0;

            // Calcular porcentajes de mano de obra sobre el costo neto
            $porcentaje_mano_obra_ensamble_costo_neto = ($vlr_total_costo_neto > 0) ? ($vlr_total_mano_obra_ensamble / $vlr_total_costo_neto * 100) : 0;
            $porcentaje_mano_obra_instalacion_costo_neto = ($vlr_total_costo_neto > 0) ? ($vlr_total_mano_obra_instalacion / $vlr_total_costo_neto * 100) : 0;

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Totales de costos de cotización obtenidos exitosamente.',
                'id_cotizacion' => $id_cotizacion,
                'cantidad_total' => $cantidad_total,
                'area_total' => $area_total,
                'vlr_unit_ventaneria' => $vlr_unit_ventaneria,
                'vlr_total_ventaneria' => $vlr_total_ventaneria,
                'vlr_unit_perfiles' => $vlr_unit_perfiles,
                'vlr_total_perfiles' => $vlr_total_perfiles,
                'vlr_unit_accesorios' => $vlr_unit_accesorios,
                'vlr_total_accesorios' => $vlr_total_accesorios,
                'vlr_unit_vidrios' => $vlr_unit_vidrios,
                'vlr_total_vidrios' => $vlr_total_vidrios,
                'vlr_unitario_materiales' => $vlr_unitario_materiales,
                'vlr_total_materiales' => $vlr_total_materiales,
                // Porcentajes de materiales sobre total de materiales
                'porcentaje_ventaneria_materiales' => $porcentaje_ventaneria_materiales,
                'porcentaje_perfiles_materiales' => $porcentaje_perfiles_materiales,
                'porcentaje_accesorios_materiales' => $porcentaje_accesorios_materiales,
                'porcentaje_vidrios_materiales' => $porcentaje_vidrios_materiales,
                'vlr_unit_mano_obra_ensamble' => $vlr_unit_mano_obra_ensamble,
                'vlr_total_mano_obra_ensamble' => $vlr_total_mano_obra_ensamble,
                'vlr_unit_mano_obra_instalacion' => $vlr_unit_mano_obra_instalacion,
                'vlr_total_mano_obra_instalacion' => $vlr_total_mano_obra_instalacion,
                // Porcentajes de mano de obra sobre costo neto
                'porcentaje_mano_obra_ensamble_costo_neto' => $porcentaje_mano_obra_ensamble_costo_neto,
                'porcentaje_mano_obra_instalacion_costo_neto' => $porcentaje_mano_obra_instalacion_costo_neto,
                'vlr_unit_costo_neto' => $vlr_unit_costo_neto,
                'vlr_total_costo_neto' => $vlr_total_costo_neto,
                'porcentaje_gastos_generales' => $porcentaje_gastos_generales,
                'vlr_unit_gastos_generales' => $vlr_unit_gastos_generales,
                'vlr_total_gastos_generales' => $vlr_total_gastos_generales,
                'vlr_unit_costo_industrial' => $vlr_unit_costo_industrial,
                'vlr_total_costo_industrial' => $vlr_total_costo_industrial,
                'porcentaje_comision' => $porcentaje_comision,
                'vlr_unit_comision' => $vlr_unit_comision,
                'vlr_total_comision' => $vlr_total_comision,
                'sub_total_1_unit' => $sub_total_1_unit,
                'sub_total_1_total' => $sub_total_1_total,
                'porcentaje_aiu' => $porcentaje_aiu,
                'vlr_unit_aiu' => $vlr_unit_aiu,
                'vlr_total_aiu' => $vlr_total_aiu,
                'porcentaje_viaticos_fijos' => $porcentaje_viaticos_fijos,
                'vlr_unit_viatico' => $vlr_unit_viatico,
                'vlr_total_viatico' => $vlr_total_viatico,
                'porcentaje_incremento' => $porcentaje_incremento,
                'vlr_unit_incremento' => $vlr_unit_incremento,
                'vlr_total_incremento' => $vlr_total_incremento,
                'sub_total_2_unit' => $sub_total_2_unit,
                'sub_total_2_total' => $sub_total_2_total,
                'porcentaje_iva' => $porcentaje_iva,
                'aplica_sobre' => $aplica_sobre,
                'vlr_unit_iva' => $vlr_unit_iva,
                'vlr_total_iva' => $vlr_total_iva,
                'vlr_unit' => $vlr_unit,
                'vlr_total' => $vlr_total,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al obtener los totales de costos de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function GenerarJsonCotizacion(Request $request) {
        $datos = json_decode($request->data);
        $id_cotizacion = $datos->idCotizacion;

        // 1) Cotización encabezado
        $cot = DB::table('cotizaciones')
            ->where('id', $id_cotizacion)
            ->select([
                'id',
                'codigo',
                'id_tercero',
                'id_obra',
                'id_clasificacion_cot',
                'id_clasificacion_obra',
                'fecha_estimada_contratacion',
                'fecha_estimada_instalacion',
                'id_tipo_iva',
                'id_configuracion_rango',
                'id_configuracion_cotizacion',
                'has_residente_tiempo_completo',
                'has_contenedor',
                'has_viaticos_personal',
                'notas',
                'id_version_actual',
                'estado',
                'id_usuario_crea',
                'created_at',
            ])
            ->first();

        if (! $cot) {
            return response()->json(['error'=>'Cotización no encontrada'], 404);
        }

        // 2) Totales generales
        $totales = DB::table('cotizaciones_totales')
            ->where('id_cotizacion', $id_cotizacion)
            ->select([
                'id',
                'id_cotizacion',
                'cant_items',
                'base',
                'porcentaje_descuento',
                'descuento',
                'sub_total_1',
                'porcentaje_administracion',
                'valor_administracion',
                'porcentaje_imprevistos',
                'valor_imprevistos',
                'porcentaje_utilidad',
                'valor_utilidad',
                'total_aiu',
                'sub_total_2',
                'id_tipo_iva',
                'porcentaje_iva',
                'valor_iva',
                'total',
                'estado',
                'id_usuario_crea',
                'created_at',
            ])
            ->first();

        // 3) Items y sus subentidades
        $items = DB::table('cotizaciones_items')
            ->where('id_cotizacion', $id_cotizacion)
            ->select([
                'id',
                'id_cotizacion',
                'referencia',
                'serie',
                'cantidad',
                'largo',
                'alto',
                'area_unit',
                'area_total',
                'area_composiciones_unit',
                'area_composiciones_total',
                'ubicacion',
                'valor_unit',
                'valor_m2',
                'valor_total',
                'notas',
                'estado',
                'id_usuario_crea',
                'created_at',
            ])
            ->get()
            ->map(function($item) {
                // 3.1) Totales por item
                $item->totales = DB::table('cotizaciones_items_totales')
                    ->where('id_cotizacion_item', $item->id)
                    ->select([
                        'id',
                        'id_cotizacion',
                        'id_cotizacion_item',
                        'id_configuracion_cotizacion',
                        'vlr_unit_ventaneria',
                        'vlr_total_ventaneria',
                        'vlr_unit_perfiles',
                        'vlr_total_perfiles',
                        'vlr_unit_accesorios',
                        'vlr_total_accesorios',
                        'vlr_unit_vidrios',
                        'vlr_total_vidrios',
                        'vlr_unitario_materiales',
                        'vlr_total_materiales',
                        'vlr_unit_mano_obra_ensamble',
                        'vlr_total_mano_obra_ensamble',
                        'vlr_unit_mano_obra_instalacion',
                        'vlr_total_mano_obra_instalacion',
                        'vlr_unit_costo_neto',
                        'vlr_total_costo_neto',
                        'vlr_unit_gastos_generales',
                        'vlr_total_gastos_generales',
                        'vlr_unit_costo_industrial',
                        'vlr_total_costo_industrial',
                        'vlr_unit_comision',
                        'vlr_total_comision',
                        'sub_total_1_unit',
                        'sub_total_1_total',
                        'vlr_unit_aiu',
                        'vlr_total_aiu',
                        'vlr_unit_viatico',
                        'vlr_total_viatico',
                        'vlr_unit_incremento',
                        'vlr_total_incremento',
                        'sub_total_2_unit',
                        'sub_total_2_total',
                        'vlr_unit_iva',
                        'vlr_total_iva',
                        'vlr_unit',
                        'vlr_total',
                        'porcentaje_equivalente_total',
                        'costo_directo',
                        'estado',
                        'id_usuario_crea',
                        'created_at',
                    ])
                    ->first();

                // 3.2) Composiciones de cada item
                $item->composiciones = DB::table('cotizaciones_items_composiciones')
                    ->where('id_cotizacion_item', $item->id)
                    ->select([
                        'id',
                        'id_cotizacion_item',
                        'area_total',
                        'valor_total',
                        'estado',
                        'id_usuario_crea',
                        'created_at',
                    ])
                    ->get()
                    ->map(function($compo) {
                        // 3.2.1) Líneas de cada composición
                        $compo->lines = DB::table('cotizaciones_items_composiciones_lines')
                            ->where('id_composicion', $compo->id)
                            ->select([
                                'id',
                                'id_composicion',
                                'tipo',
                                'id_articulo',
                                'tipologia',
                                'cantidad',
                                'largo',
                                'alto',
                                'id_unidad_medida',
                                'total',
                                'suma_m2',
                                'id_precio',
                                'valor_unit',
                                'valor_total',
                                'notas',
                                'estado',
                                'id_usuario_crea',
                                'created_at',
                            ])
                            ->get();
                        return $compo;
                    });

                return $item;
            });

        // 4) Arma el JSON final
        $snapshot = [
            'cotizacion' => $cot,
            'totales'    => $totales,
            'items'      => $items,
        ];

        return response()->json($snapshot);
    }

    public function ActualizarNotasItem(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($this->IdCotizacionDesdeItem($datos->idItem ?? null))) {
                return $noEditable;
            }
            $id_item_cotizacion = $datos->idItem;
            $notas = $datos->notas;

            $item_cotizacion = CotizacionItem::find($id_item_cotizacion);

            if (!$item_cotizacion) {
                return response()->json(['error' => 'Item de cotización no encontrado'], 404);
            }

            $item_cotizacion->notas = $notas;
            $item_cotizacion->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Notas del item de cotización actualizadas exitosamente.',
                'id_item' => $id_item_cotizacion,
                'notas' => $item_cotizacion->notas,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al actualizar las notas del item de cotización: ' . $th->getMessage(),
            ], 500);
        }
    }


    /*
    * Método para mostrar los items de una cotización específica.
    * Este método obtiene los items de la cotización, sus composiciones y las líneas de cada composición. (TODA LA DATA)
    */
    public function MostrarItemsCotizacion(Request $request) {
        try {

            $datos = json_decode($request->data);

            $id_cotizacion = $datos->idCotizacion;
            $id_version = $datos->idVersion ?? null;

            if (!$id_version) {
                $cotizacion = Cotizacion::find($id_cotizacion);
                $id_version = $cotizacion->id_version_actual;
            }

            $version = CotizacionVersion::find($id_version);    

            if (!$version) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Versión de cotización no encontrada.',
                ], 404);
            }

            $ids_items = $version->ids_items;
            if (!$ids_items) {
                $ids_items = [];
            } else {
                $ids_items = json_decode($ids_items, true);
            }

            // 1) ITEMS
            $items = DB::table('cotizaciones_items as i')
                ->where('i.id_cotizacion', $id_cotizacion)
                ->whereIn('i.id', $ids_items)
                ->select([
                    'i.id',
                    'i.id_cotizacion',
                    'i.referencia',
                    'i.serie',
                    'i.cantidad',
                    'i.largo',
                    'i.alto',
                    'i.area_unit',
                    'i.area_total',
                    'i.area_composiciones_unit',
                    'i.area_composiciones_total',
                    'i.ubicacion',
                    'i.valor_unit',
                    'i.valor_m2',
                    'i.valor_total',
                    'i.notas',
                    'i.estado',
                    'i.is_alerta',
                    'i.alerta',
                    'i.id_usuario_crea',
                    'i.created_at',
                    'i.id_usuario_modifica',
                    'i.updated_at',
                ])
                ->orderBy('i.id', 'asc')
                ->get();

            // Si no hay items, devolvemos vacío
            if ($items->isEmpty()) {
                $resultado = collect();
                // return response()->json($resultado); // si lo quieres devolver como JSON
            }

            // 2) COMPOSICIONES por item
            $item_ids = $items->pluck('id');

            $composiciones = DB::table('cotizaciones_items_composiciones as c')
                ->whereIn('c.id_cotizacion_item', $item_ids)
                ->select([
                    'c.id',
                    'c.id_cotizacion_item',
                    'c.area_total',
                    'c.valor_total',
                    'c.estado',
                    'c.id_usuario_crea',
                    'c.created_at',
                    'c.id_usuario_modifica',
                    'c.updated_at',
                    'c.estado'
                ])
                ->orderBy('c.created_at', 'asc')
                ->get();

            // 3) LINES por composición (resolviendo nombre de artículo y tipología)
            $compo_ids = $composiciones->pluck('id');

            $lines = DB::table('cotizaciones_items_composiciones_lines as l')
                // joins condicionales (LEFT) para cada tipo
                ->leftJoin('sistemas as s', function($j) {
                    $j->on('s.id', '=', 'l.id_articulo')
                    ->where('l.tipo', 1);
                })
                ->leftJoin('sistemas_tipologias as st', function($j) {
                    $j->on('st.id', '=', 'l.tipologia')
                    ->where('l.tipo', 1);
                })
                ->leftJoin('accesorios as a', function($j) {
                    $j->on('a.id', '=', 'l.id_articulo')
                    ->where('l.tipo', 2);
                })
                ->leftJoin('perfiles as p', function($j) {
                    $j->on('p.id', '=', 'l.id_articulo')
                    ->where('l.tipo', 3);
                })
                ->leftJoin('vidrios_paneles as v', function($j) {
                    $j->on('v.id', '=', 'l.id_articulo')
                    ->where('l.tipo', 4);
                })
                ->leftJoin('servicios as serv', function($j) {
                    $j->on('serv.id', '=', 'l.id_articulo')
                    ->where('l.tipo', 5);
                })
                ->leftJoin('unidades as u', 'u.id', '=', 'l.id_unidad_medida')
                ->whereIn('l.id_composicion', $compo_ids)
                ->select([
                    'l.id',
                    'l.id_composicion',
                    'l.tipo',
                    'l.id_articulo',
                    'l.tipologia',
                    'l.cantidad',
                    'l.largo',
                    'l.alto',
                    'l.id_unidad_medida',
                    'l.total',
                    DB::raw("
                        CASE 
                            WHEN l.suma_m2 = 1 THEN true
                            ELSE false
                        END AS suma_m2
                    "),
                    'l.id_precio',
                    'l.valor_unit',
                    'l.valor_total',
                    'l.notas',
                    'l.alerta',
                    'l.estado',
                    'l.id_usuario_crea',
                    'l.created_at',
                    'l.id_usuario_modifica',
                    'l.updated_at',
                    // Nombre del artículo según tipo
                    DB::raw("
                        CASE l.tipo
                            WHEN 1 THEN s.descripcion
                            WHEN 2 THEN a.descripcion
                            WHEN 3 THEN p.descripcion
                            WHEN 4 THEN v.descripcion
                            WHEN 5 THEN serv.descripcion
                            ELSE NULL
                        END AS nombre_articulo
                    "),
                    // Tipología solo aplica para tipo=1
                    DB::raw("
                        CASE 
                            WHEN l.tipo = 1 THEN st.descripcion
                            ELSE NULL
                        END AS nombre_tipologia
                    "),
                    'u.codigo as nombre_unidad_medida',
                ])
                ->orderBy('l.id_composicion')
                ->orderBy('l.id')
                ->get();

            // 4) Armar estructura anidada: lines -> composiciones -> items
            $lines_por_compo = $lines->groupBy('id_composicion');

            $composiciones_con_lines = $composiciones->map(function($c) use ($lines_por_compo) {
                $c->lines = ($lines_por_compo->get($c->id) ?? collect())->values();
                return $c;
            });

            $compos_por_item = $composiciones_con_lines->groupBy('id_cotizacion_item');

            $resultado = $items->map(function($i) use ($compos_por_item) {
                $i->composiciones = ($compos_por_item->get($i->id) ?? collect())->values();
                return $i;
            });

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Items de cotización obtenidos exitosamente.',
                'items' => $resultado,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al obtener los items de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function ObtenerDetallesCostosCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $id_version = $datos->idVersion;

            $version = CotizacionVersion::find($id_version);
            if (!$version) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Versión de cotización no encontrada.',
                ], 404);
            }

            $ids_items = $version->ids_items;
            if ($ids_items == '[]' || $ids_items == null || $ids_items == '') {
                $ids_items = [];
            }

            $ids_items = json_decode($ids_items, true);

            $items = DB::table('cotizaciones_items as i')
                ->leftJoin('cotizaciones_items_totales as t', function ($join) {
                    $join->on('t.id_cotizacion_item', '=', 'i.id')
                        ->where('t.estado', 1);
                })
                ->where('i.id_cotizacion', $id_cotizacion)
                // ->where('i.estado', 1)
                ->whereIn('i.id', $ids_items)
                ->select([
                    // Campos del item
                    'i.id',
                    'i.referencia',
                    'i.serie',
                    'i.cantidad',
                    'i.area_total',
                    'i.valor_unit',
                    'i.valor_m2',
                    'i.valor_total',
                    'i.vidrio_concat as vidrio',

                    // Totales de materiales y sus porcentajes
                    't.vlr_total_ventaneria',
                    't.vlr_total_perfiles',
                    't.vlr_total_accesorios',
                    't.vlr_total_vidrios',
                    't.vlr_total_materiales',
                    
                    // Porcentajes de materiales basados en total de materiales
                    DB::raw('CASE WHEN COALESCE(t.vlr_total_materiales,0) > 0 THEN (COALESCE(t.vlr_total_ventaneria,0) / t.vlr_total_materiales * 100) ELSE 0 END AS porcentaje_ventaneria'),
                    DB::raw('CASE WHEN COALESCE(t.vlr_total_materiales,0) > 0 THEN (COALESCE(t.vlr_total_perfiles,0) / t.vlr_total_materiales * 100) ELSE 0 END AS porcentaje_perfiles'),
                    DB::raw('CASE WHEN COALESCE(t.vlr_total_materiales,0) > 0 THEN (COALESCE(t.vlr_total_accesorios,0) / t.vlr_total_materiales * 100) ELSE 0 END AS porcentaje_accesorios'),
                    DB::raw('CASE WHEN COALESCE(t.vlr_total_materiales,0) > 0 THEN (COALESCE(t.vlr_total_vidrios,0) / t.vlr_total_materiales * 100) ELSE 0 END AS porcentaje_vidrios'),

                    // Totales de mano de obra
                    't.vlr_total_mano_obra_ensamble',
                    't.vlr_total_mano_obra_instalacion',
                    't.vlr_total_costo_neto',
                    
                    // Porcentajes de mano de obra basados en costo neto total
                    DB::raw('CASE WHEN COALESCE(t.vlr_total_costo_neto,0) > 0 THEN (COALESCE(t.vlr_total_mano_obra_ensamble,0) / t.vlr_total_costo_neto * 100) ELSE 0 END AS porcentaje_mano_obra_ensamble'),
                    DB::raw('CASE WHEN COALESCE(t.vlr_total_costo_neto,0) > 0 THEN (COALESCE(t.vlr_total_mano_obra_instalacion,0) / t.vlr_total_costo_neto * 100) ELSE 0 END AS porcentaje_mano_obra_instalacion'),

                    // Suma de incrementos
                    DB::raw('COALESCE(t.vlr_total_aiu,0) + COALESCE(t.vlr_total_viatico,0) + COALESCE(t.vlr_total_incremento,0) AS suma_incrementos'),

                    // Costos unitarios y totales
                    't.vlr_unit as costo_unitario',
                    't.vlr_total as costo_total',
                    DB::raw('CASE WHEN COALESCE(i.area_total,0) > 0 THEN (COALESCE(t.vlr_total,0) / i.area_total) ELSE 0 END AS costo_m2'),
                    
                    // Porcentaje equivalente total
                    't.porcentaje_equivalente_total',
                ])
                ->orderBy('i.id', 'asc')
                ->get();

            $totales = [
                'cantidad' => $items->sum('cantidad'),
                'area_total' => $items->sum('area_total'),
                'ventaneria' => $items->sum('vlr_total_ventaneria'),
                'perfiles' => $items->sum('vlr_total_perfiles'),
                'accesorios' => $items->sum('vlr_total_accesorios'),
                'vidrios' => $items->sum('vlr_total_vidrios'),
                'materiales' => $items->sum('vlr_total_materiales'),
                'mano_obra_ensamble' => $items->sum('vlr_total_mano_obra_ensamble'),
                'mano_obra_instalacion' => $items->sum('vlr_total_mano_obra_instalacion'),
                'incrementos' => $items->sum('suma_incrementos'),
                'costo_m2' => $items->sum('costo_m2'),
                'costo_unitario' => $items->sum('costo_unitario'),
                'costo_total' => $items->sum('costo_total'),
                'porcentaje_equivalente' => $items->sum('porcentaje_equivalente_total'),
                'valor_unit' => $items->sum('valor_unit'),
                'valor_m2' => $items->sum('valor_m2'),
                'valor_total' => $items->sum('valor_total'),
            ];
        
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Detalles de costos de la cotización obtenidos exitosamente.',
                'resumen' => $items,
                'totales' => $totales,
            ]);

    
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al obtener los detalles de costos de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function CambiarEstadoCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $estado = $datos->estado;

            $cotizacion = Cotizacion::find($id_cotizacion);
            if (!$cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Cotización no encontrada.',
                ], 404);
            }

            // Validar estado
            $estados_validos = [0, 1, 2, 3, 4, 5]; // Borrador, Creado, En revisión, Aprobado, Rechazado, Anulado
            if (!in_array($estado, $estados_validos)) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Estado inválido.',
                ], 400);
            }

            // Actualizar estado
            $cotizacion->estado = $estado;
            $cotizacion->id_usuario_modifica = auth()->user()->id;
            $cotizacion->save();

            $total_cotizacion = CotizacionTotal::where('id_cotizacion', $id_cotizacion)->first()->total;

            $arrayCorreos=[];

            if ($estado == 1) {
                
                $correosAdministradores = DB::table('users')
                    ->select('email')
                    ->where('id', 71) // id 71 silvia Novoa
                    ->get();

                // if ($total_cotizacion <= 500_000_000) {
                //     $correosAdministradores = DB::table('users')
                //         ->select('email')
                //         ->where('id', 71) // id 71 silvia
                //         ->get();
                // }
    
                // if ($total_cotizacion > 500_000_000) {
                //     $correosAdministradores = DB::table('users')
                //         ->select('email')
                //         ->where('id', 174) // id 174 carlos
                //         ->get();
                // }
    
    
                if (count($correosAdministradores) > 0) {
                    for ($i=0; $i < count($correosAdministradores) ; $i++) {
                        array_push($arrayCorreos, $correosAdministradores[$i]->email);
                    }
                }
            }elseif ($estado == 3) {
                $correoCreador = User::find($cotizacion->id_usuario_crea);
                array_push($arrayCorreos, $correoCreador->email);
            }

            $obra = Obra::find($cotizacion->id_obra);
            $nombre_obra = $obra ? $obra->nombre : 'Obra no encontrada';

            // Si el nuevo estado es "Creado" (1), actualizar estado de la versión actual (version finalizado`)
            $id_version_cotizacion_actual = $cotizacion->id_version_actual;

            if ($estado == 1) {
                $version = CotizacionVersion::find($id_version_cotizacion_actual);
                if ($version) {
                    // QUEMAR ITEMS Y ADICIONALES DE LA NUEVA VERSION
                    $ids_items = CotizacionItem::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->get()->pluck('id');
                    $ids_adicionales = CotizacionAdicional::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->get()->pluck('id');
                    $version->ids_items = json_encode($ids_items);
                    $version->ids_adicionales = json_encode($ids_adicionales);

                    $version->estado = 1; // Cambia estado de versión a "Aprobada"
                    $version->id_usuario_modifica = auth()->user()->id;
                    $version->updated_at = date('Y-m-d H:i:s');
                    $version->save();
                }
            }


            $version = CotizacionVersion::find($id_version_cotizacion_actual);

            if ($version) {
                if ($estado == 3) {
                    $version->accion = 1;
                    $version->id_usuario_accion = auth()->user()->id;
                    $version->fecha_hora_accion = date('Y-m-d H:i:s');
                    $version->save();
                }elseif ($estado == 4) {
                    $version->accion = 2;
                    $version->id_usuario_accion = auth()->user()->id;
                    $version->fecha_hora_accion = date('Y-m-d H:i:s');
                    $version->save();
                }else {
                    $version->accion = 0;
                    $version->save();
                }
            }

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Estado de la cotización actualizado exitosamente.',
                'id_cotizacion' => $id_cotizacion,
                'nuevo_estado' => $estado,
                'obra' => $nombre_obra,
                'correos' => $arrayCorreos,
                'codigo_cotizacion' => $cotizacion->codigo,
            ]);


            
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al cambiar el estado de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function ListarAdicionalesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $id_version_cotizacion_actual = Cotizacion::find($id_cotizacion)->id_version_actual;
            $version = CotizacionVersion::find($id_version_cotizacion_actual);
            $ids_adicionales = $version ? json_decode($version->ids_adicionales ?? '[]', true) : [];

            $adicionales_cotizaciones = CotizacionAdicional::whereIn('id', $ids_adicionales)->pluck('id_adicional');

            $adicionales = Adicional::where('adicionales_cotizaciones.estado', 1)
                ->whereNotIn('adicionales_cotizaciones.id', $adicionales_cotizaciones)
                ->join('unidades', 'unidades.id', '=', 'adicionales_cotizaciones.id_unidad')
                ->select('adicionales_cotizaciones.*', 'unidades.codigo as unidad_codigo')
                ->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Adicionales disponibles obtenidos exitosamente.',
                'adicionales' => $adicionales,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al listar los adicionales de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function GuardarAdicionalesSeleccionadosCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($datos->idCotizacion ?? null)) {
                return $noEditable;
            }
            $id_cotizacion = $datos->idCotizacion;
            $adicionales_seleccionados = $datos->adicionales; // array de ids

            $id_version_cotizacion_actual = Cotizacion::find($id_cotizacion)->id_version_actual;
            
            $version = CotizacionVersion::find($id_version_cotizacion_actual);

            foreach ($adicionales_seleccionados as $adicional) {
                $cotizacion_adicional =  new CotizacionAdicional();
                $cotizacion_adicional->id_cotizacion = $id_cotizacion;
                $cotizacion_adicional->id_adicional = $adicional;
                
                $adicional = Adicional::find($adicional);
                if (!$adicional) {
                    return response()->json([
                        'status' => 'error',
                        'titulo' => 'Error',
                        'mensaje' => 'Adicional no encontrado: ' . $adicional,
                    ], 404);
                }

                $precio_adicional = $adicional->precio;
                $id_unidad = $adicional->id_unidad;

                if ($id_unidad == 9) { // Si la unidad es "m2"
                    $total_area_cotizacion = CotizacionItem::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->sum('area_total');
                    $total_adicional = $total_area_cotizacion * $precio_adicional;
                }elseif ($id_unidad == 2) { // Si la unidad es "UND"
                    $total_cantidad_cotizacion = CotizacionItem::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->sum('cantidad');
                    $total_adicional = $total_cantidad_cotizacion * $precio_adicional; // Valor unitario
                }

                $cotizacion_adicional->valor_total = $total_adicional;
                $cotizacion_adicional->id_usuario_crea = auth()->user()->id;
                $cotizacion_adicional->created_at = date('Y-m-d H:i:s');
                $cotizacion_adicional->id_usuario_modifica = auth()->user()->id;
                $cotizacion_adicional->updated_at = date('Y-m-d H:i:s');
                $cotizacion_adicional->estado = 1; // Activo
                $cotizacion_adicional->save();

                $ids_adicionales = $version ? json_decode($version->ids_adicionales ?? '[]', true) : [];
                $ids_adicionales[] = $cotizacion_adicional->id;
                $ids_adicionales = array_values(array_unique($ids_adicionales));
                if ($version) {
                    $version->ids_adicionales = json_encode($ids_adicionales);
                    $version->id_usuario_modifica = auth()->user()->id;
                    $version->updated_at = date('Y-m-d H:i:s');
                    $version->save();
                }
            }

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Adicionales seleccionados guardados exitosamente en la cotización.',
                'id_cotizacion' => $id_cotizacion,
                'adicionales_seleccionados' => $adicionales_seleccionados,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al guardar los adicionales seleccionados de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function CalcularAdicionalesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $adicionales = CotizacionAdicional::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->get();
            // dd($adicionales);
            foreach ($adicionales as $adicional) {
                $id_adicional_cotizacion = $adicional->id;
                $adicional = Adicional::find($adicional->id_adicional);
                if (!$adicional) {
                    return response()->json([
                        'status' => 'error',
                        'titulo' => 'Error',
                        'mensaje' => 'Adicional no encontrado: ' . $adicional,
                    ], 404);
                }

                $precio_adicional = $adicional->precio;
                $id_unidad = $adicional->id_unidad;

                if ($id_unidad == 9) { // Si la unidad es "m2"
                    $total_area_cotizacion = CotizacionItem::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->sum('area_total');
                    $total_adicional = $total_area_cotizacion * $precio_adicional;
                }elseif ($id_unidad == 2) { // Si la unidad es "UND"
                    $total_cantidad_cotizacion = CotizacionItem::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->sum('cantidad');
                    $total_adicional = $total_cantidad_cotizacion * $precio_adicional; // Valor unitario
                }

                
                $cotizacion_adicional = CotizacionAdicional::find($id_adicional_cotizacion);
                $cotizacion_adicional->valor_total = $total_adicional;
                $cotizacion_adicional->id_usuario_modifica = auth()->user()->id;
                $cotizacion_adicional->updated_at = date('Y-m-d H:i:s');
                $cotizacion_adicional->save();
            }

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Adicionales de la cotización calculados exitosamente.'
            ]);
        }catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al calcular los adicionales de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function MostrarAdicionalesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $id_version = $datos->idVersion ?? null;

            if (!$id_version) {
                $cotizacion = Cotizacion::find($id_cotizacion);
                $id_version = $cotizacion->id_version_actual;
            }

            $version = CotizacionVersion::find($id_version);
            $ids_adicionales = $version ? json_decode($version->ids_adicionales ?? '[]', true) : [];

            $adicionales = DB::table('cotizaciones_adicionales as ca')
                ->join('adicionales_cotizaciones as ac', 'ca.id_adicional', '=', 'ac.id')
                ->join('unidades as u', 'u.id', '=', 'ac.id_unidad')
                ->where('ca.id_cotizacion', $id_cotizacion)
                ->whereIn('ca.id', $ids_adicionales)
                ->select([
                    'ca.id',
                    'ca.id_cotizacion',
                    'ca.id_adicional',
                    'ac.descripcion',
                    'ac.precio',
                    'u.codigo as unidad_codigo',
                    'ca.valor_total',
                    'ca.estado',
                    'ca.id_usuario_crea',
                    'ca.created_at',
                    'ca.id_usuario_modifica',
                    'ca.updated_at',
                ])
                ->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Adicionales de la cotización obtenidos exitosamente.',
                'adicionales' => $adicionales,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al mostrar los adicionales de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function EliminarCotizacionAdicional(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable(CotizacionAdicional::where('id', $datos->idAdicional ?? null)->value('id_cotizacion'))) {
                return $noEditable;
            }
            $id_adicional = $datos->idAdicional;
            $cotizacion_adicional = CotizacionAdicional::find($id_adicional);

            if (!$cotizacion_adicional) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Adicional de cotización no encontrado.',
                ], 404);
            }

            $cotizacion_adicional->estado = 0; // Inactivo
            $cotizacion_adicional->id_usuario_modifica = auth()->user()->id;
            $cotizacion_adicional->updated_at = date('Y-m-d H:i:s');
            $cotizacion_adicional->save();

            $id_cotizacion = $cotizacion_adicional->id_cotizacion;

            $id_version_cotizacion_actual = Cotizacion::find($id_cotizacion)->id_version_actual ?? null;

            $version = CotizacionVersion::find($id_version_cotizacion_actual);
            $ids_adicionales = $version ? json_decode($version->ids_adicionales ?? '[]', true) : [];
            $ids_adicionales = array_filter($ids_adicionales, function($id) use ($id_adicional) {
                return $id != $id_adicional;
            });
            $version->ids_adicionales = json_encode(array_values($ids_adicionales));
            $version->id_usuario_modifica = auth()->user()->id;
            $version->updated_at = date('Y-m-d H:i:s');
            $version->save();
            
            
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Adicional de cotización eliminado exitosamente.',
                'id_adicional' => $id_adicional,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al eliminar el adicional de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    // public function DuplicarCotizacion(Request $request) {
    //     try {
    //         $datos = json_decode($request->data);
    //         $id_cotizacion = $datos->idCotizacion;

    //         $cotizacion_referencia = Cotizacion::find($id_cotizacion);

    //         if (!$cotizacion_referencia) {
    //             return response()->json([
    //                 'status' => 'error',
    //                 'titulo' => 'Error',
    //                 'mensaje' => 'Cotización no encontrada.',
    //             ], 404);
    //         }

    //         $items_cotizacion_ref = CotizacionItem::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->get();

    //         $ultima_cotizacion = Cotizacion::where('codigo', '!=', null)
    //             ->lockForUpdate()
    //             ->orderByDesc('id')
    //             ->first();

    //         $codigo_nueva_cotizacion = $ultima_cotizacion ? ($ultima_cotizacion->codigo + 1) : 1;

    //         // Crear nueva cotización
    //         $nueva_cotizacion = $cotizacion_referencia->replicate();
    //         $nueva_cotizacion->estado = 0;
    //         $nueva_cotizacion->codigo = $codigo_nueva_cotizacion;
    //         $nueva_cotizacion->id_usuario_crea = auth()->user()->id;
    //         $nueva_cotizacion->id_usuario_modifica = auth()->user()->id;
    //         $nueva_cotizacion->created_at = date('Y-m-d H:i:s');
    //         $nueva_cotizacion->updated_at = date('Y-m-d H:i:s');
    //         $nueva_cotizacion->save();
            
    //         foreach ($items_cotizacion_ref as $item) {
    //             $id_item_ref = $item->id;

    //             $nuevo_item = $item->replicate();
    //             $nuevo_item->id_cotizacion = $nueva_cotizacion->id;
    //             $nuevo_item->estado = 1;
    //             $nuevo_item->id_usuario_crea = auth()->user()->id;
    //             $nuevo_item->id_usuario_modifica = auth()->user()->id;
    //             $nuevo_item->created_at = date('Y-m-d H:i:s');
    //             $nuevo_item->updated_at = date('Y-m-d H:i:s');
    //             $nuevo_item->save();

    //             $items_cotizacion_composiciones_ref = CotizacionItemComposicion::where('id_cotizacion_item', $id_item_ref)->get();

    //             foreach ($items_cotizacion_composiciones_ref as $composicion) {
    //                 $nueva_composicion = $composicion->replicate();
    //                 $nueva_composicion->id_cotizacion_item = $nuevo_item->id;
    //                 $nueva_composicion->estado = 1;
    //                 $nueva_composicion->id_usuario_crea = auth()->user()->id;
    //                 $nueva_composicion->id_usuario_modifica = auth()->user()->id;
    //                 $nueva_composicion->created_at = date('Y-m-d H:i:s');
    //                 $nueva_composicion->updated_at = date('Y-m-d H:i:s');
    //                 $nueva_composicion->save();

    //                 $items_cotizacion_lines_ref = CotizacionItemComposicionLine::where('id_composicion', $composicion->id)->get();

    //                 foreach ($items_cotizacion_lines_ref as $line) {
    //                     $nueva_linea = $line->replicate();
    //                     $nueva_linea->id_composicion = $nueva_composicion->id;
    //                     $nueva_linea->estado = 1;
    //                     $nueva_linea->id_usuario_crea = auth()->user()->id;
    //                     $nueva_linea->id_usuario_modifica = auth()->user()->id;
    //                     $nueva_linea->created_at = date('Y-m-d H:i:s');
    //                     $nueva_linea->updated_at = date('Y-m-d H:i:s');
    //                     $nueva_linea->save();
    //                 }

    //             }

    //             $totales_cotizacion_items_ref = CotizacionItemTotal::where('id_cotizacion_item', $id_item_ref)->first();
                
    //             if ($totales_cotizacion_items_ref) {
    //                 $nuevo_total_item = $totales_cotizacion_items_ref->replicate();
    //                 $nuevo_total_item->id_cotizacion = $nueva_cotizacion->id;
    //                 $nuevo_total_item->id_cotizacion_item = $nuevo_item->id;
    //                 $nuevo_total_item->estado = 1;
    //                 $nuevo_total_item->id_usuario_crea = auth()->user()->id;
    //                 $nuevo_total_item->id_usuario_modifica = auth()->user()->id;
    //                 $nuevo_total_item->created_at = date('Y-m-d H:i:s');
    //                 $nuevo_total_item->updated_at = date('Y-m-d H:i:s');
    //                 $nuevo_total_item->save();
    //             }

    //         }

    //         $totales_cotizacion_ref = CotizacionTotal::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->first();

    //         if ($totales_cotizacion_ref) {
    //             $nuevo_total_cotizacion = $totales_cotizacion_ref->replicate();
    //             $nuevo_total_cotizacion->id_cotizacion = $nueva_cotizacion->id;
    //             $nuevo_total_cotizacion->estado = 1;
    //             $nuevo_total_cotizacion->id_usuario_crea = auth()->user()->id;
    //             $nuevo_total_cotizacion->id_usuario_modifica = auth()->user()->id;
    //             $nuevo_total_cotizacion->created_at = date('Y-m-d H:i:s');
    //             $nuevo_total_cotizacion->updated_at = date('Y-m-d H:i:s');
    //             $nuevo_total_cotizacion->save();
    //         }

    //         $adicionales_cotizacion = CotizacionAdicional::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->get();
    //         foreach ($adicionales_cotizacion as $adicional) {
    //             $nuevo_adicional = $adicional->replicate();
    //             $nuevo_adicional->id_cotizacion = $nueva_cotizacion->id;
    //             $nuevo_adicional->estado = 1;
    //             $nuevo_adicional->id_usuario_crea = auth()->user()->id;
    //             $nuevo_adicional->id_usuario_modifica = auth()->user()->id;
    //             $nuevo_adicional->created_at = date('Y-m-d H:i:s');
    //             $nuevo_adicional->updated_at = date('Y-m-d H:i:s');
    //             $nuevo_adicional->save();
    //         }

    //         $parametros_cotizacion_ref = CotizacionParametro::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->first();
    //         if ($parametros_cotizacion_ref) {
    //             $nuevo_parametro = $parametros_cotizacion_ref->replicate();
    //             $nuevo_parametro->id_cotizacion = $nueva_cotizacion->id;
    //             $nuevo_parametro->estado = 1;
    //             $nuevo_parametro->id_usuario_crea = auth()->user()->id;
    //             $nuevo_parametro->id_usuario_modifica = auth()->user()->id;
    //             $nuevo_parametro->created_at = date('Y-m-d H:i:s');
    //             $nuevo_parametro->updated_at = date('Y-m-d H:i:s');
    //             $nuevo_parametro->save();
    //         }

    //         $ultima = CotizacionVersion::where('id_cotizacion', $nueva_cotizacion->id)
    //             ->lockForUpdate()
    //             ->orderByDesc('id')
    //             ->first();

    //         $codigoNuevaVersion = $ultima ? ($ultima->version + 1) : 1;

    //         $ids_items = CotizacionItem::where('id_cotizacion', $nueva_cotizacion->id)->where('estado', 1)->get()->pluck('id');
    //         $ids_adicionales = CotizacionAdicional::where('id_cotizacion', $nueva_cotizacion->id)->where('estado', 1)->get()->pluck('id');
            
    //         // 3) Crear versión
    //         $version = new CotizacionVersion();
    //         $version->id_cotizacion = $nueva_cotizacion->id;
    //         $version->version = $codigoNuevaVersion;
    //         $version->id_parametros = $nuevo_parametro->id;
    //         $version->ids_items = json_encode($ids_items);
    //         $version->id_totales_cotizacion = $nuevo_total_cotizacion->id;
    //         $version->ids_adicionales = json_encode($ids_adicionales);
    //         $version->estado = 0;
    //         $version->id_usuario_crea = auth()->id();
    //         $version->id_usuario_modifica = auth()->id();
    //         $version->created_at = now();
    //         $version->updated_at = now();
    //         $version->save();

    //         // 4) Actualizar id_version_actual en la cotización
    //         $nueva_cotizacion->id_version_actual = $version->id;
    //         $nueva_cotizacion->updated_at = now();
    //         $nueva_cotizacion->save();

    //         return response()->json([
    //             'status' => 'success',
    //             'titulo' => 'Éxito',
    //             'mensaje' => 'Cotización duplicada exitosamente.',
    //             'id_nueva_cotizacion' => $nueva_cotizacion->id,
    //             'codigo_nueva_cotizacion' => $nueva_cotizacion->codigo,
    //         ]);


    //     } catch (\Throwable $th) {
    //         return response()->json([
    //             'status' => 'error',
    //             'titulo' => 'Error',
    //             'mensaje' => 'Ocurrió un error al duplicar la cotización: ' . $th->getMessage(),
    //         ], 500);
    //     }
    // }

    /**
     * Duplicar una cotización completa desde una versión específica
     * Crea una NUEVA cotización basándose en cualquier versión, no solo la actual
     */
    public function DuplicarCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_version = $datos->idVersion;

            // Obtener la versión específica
            $version_referencia = CotizacionVersion::find($id_version);

            if (!$version_referencia) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Versión de cotización no encontrada.',
                ], 404);
            }

            // Obtener la cotización original para copiar los datos base
            $cotizacion_referencia = Cotizacion::find($version_referencia->id_cotizacion);

            if (!$cotizacion_referencia) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Cotización no encontrada.',
                ], 404);
            }

            // Obtener IDs de items, parámetros, totales y adicionales de la versión específica
            $ids_items_referencia = $version_referencia->ids_items 
                ? json_decode($version_referencia->ids_items, true) 
                : [];
            $id_parametros_referencia = $version_referencia->id_parametros;
            $id_totales_referencia = $version_referencia->id_totales_cotizacion;
            $ids_adicionales_referencia = $version_referencia->ids_adicionales 
                ? json_decode($version_referencia->ids_adicionales, true) 
                : [];

            // Generar nuevo código para la cotización
            $ultima_cotizacion = Cotizacion::where('codigo', '!=', null)
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

            $codigo_nueva_cotizacion = $ultima_cotizacion ? ($ultima_cotizacion->codigo + 1) : 1;

            // Crear nueva cotización
            $nueva_cotizacion = $cotizacion_referencia->replicate();
            $nueva_cotizacion->estado = 0; // Borrador
            $nueva_cotizacion->codigo = $codigo_nueva_cotizacion;
            $nueva_cotizacion->id_usuario_crea = auth()->user()->id;
            $nueva_cotizacion->id_usuario_modifica = auth()->user()->id;
            $nueva_cotizacion->created_at = now();
            $nueva_cotizacion->updated_at = now();
            $nueva_cotizacion->save();

            // Duplicar ítems de la versión específica
            $items_referencia = CotizacionItem::whereIn('id', $ids_items_referencia)->get();
            $ids_items_nueva_cotizacion = [];

            foreach ($items_referencia as $item_ref) {
                $id_item_ref = $item_ref->id;

                // Duplicar item
                $nuevo_item = $item_ref->replicate();
                $nuevo_item->id_cotizacion = $nueva_cotizacion->id;
                $nuevo_item->estado = 1;
                $nuevo_item->id_usuario_crea = auth()->user()->id;
                $nuevo_item->id_usuario_modifica = auth()->user()->id;
                $nuevo_item->created_at = now();
                $nuevo_item->updated_at = now();
                $nuevo_item->save();

                $ids_items_nueva_cotizacion[] = $nuevo_item->id;

                // Duplicar composiciones del item
                $composiciones_ref = CotizacionItemComposicion::where('id_cotizacion_item', $id_item_ref)->get();

                foreach ($composiciones_ref as $composicion_ref) {
                    $nueva_composicion = $composicion_ref->replicate();
                    $nueva_composicion->id_cotizacion_item = $nuevo_item->id;
                    $nueva_composicion->estado = 1;
                    $nueva_composicion->id_usuario_crea = auth()->user()->id;
                    $nueva_composicion->id_usuario_modifica = auth()->user()->id;
                    $nueva_composicion->created_at = now();
                    $nueva_composicion->updated_at = now();
                    $nueva_composicion->save();

                    // Duplicar líneas de la composición
                    $lineas_ref = CotizacionItemComposicionLine::where('id_composicion', $composicion_ref->id)->get();

                    foreach ($lineas_ref as $linea_ref) {
                        $nueva_linea = $linea_ref->replicate();
                        $nueva_linea->id_composicion = $nueva_composicion->id;
                        $nueva_linea->estado = 1;
                        $nueva_linea->id_usuario_crea = auth()->user()->id;
                        $nueva_linea->id_usuario_modifica = auth()->user()->id;
                        $nueva_linea->created_at = now();
                        $nueva_linea->updated_at = now();
                        $nueva_linea->save();
                    }
                }

                // Duplicar totales del item
                $totales_item_ref = CotizacionItemTotal::where('id_cotizacion_item', $id_item_ref)->first();
                
                if ($totales_item_ref) {
                    $nuevo_total_item = $totales_item_ref->replicate();
                    $nuevo_total_item->id_cotizacion = $nueva_cotizacion->id;
                    $nuevo_total_item->id_cotizacion_item = $nuevo_item->id;
                    $nuevo_total_item->estado = 1;
                    $nuevo_total_item->id_usuario_crea = auth()->user()->id;
                    $nuevo_total_item->id_usuario_modifica = auth()->user()->id;
                    $nuevo_total_item->created_at = now();
                    $nuevo_total_item->updated_at = now();
                    $nuevo_total_item->save();
                }
            }

            // Duplicar totales de la cotización
            $totales_ref = CotizacionTotal::find($id_totales_referencia);
            $nuevo_total_cotizacion = null;

            if ($totales_ref) {
                $nuevo_total_cotizacion = $totales_ref->replicate();
                $nuevo_total_cotizacion->id_cotizacion = $nueva_cotizacion->id;
                $nuevo_total_cotizacion->estado = 1;
                $nuevo_total_cotizacion->id_usuario_crea = auth()->user()->id;
                $nuevo_total_cotizacion->id_usuario_modifica = auth()->user()->id;
                $nuevo_total_cotizacion->created_at = now();
                $nuevo_total_cotizacion->updated_at = now();
                $nuevo_total_cotizacion->save();
            }

            // Duplicar adicionales
            $adicionales_ref = CotizacionAdicional::whereIn('id', $ids_adicionales_referencia)->get();
            $ids_adicionales_nueva_cotizacion = [];

            foreach ($adicionales_ref as $adicional_ref) {
                $nuevo_adicional = $adicional_ref->replicate();
                $nuevo_adicional->id_cotizacion = $nueva_cotizacion->id;
                $nuevo_adicional->estado = 1;
                $nuevo_adicional->id_usuario_crea = auth()->user()->id;
                $nuevo_adicional->id_usuario_modifica = auth()->user()->id;
                $nuevo_adicional->created_at = now();
                $nuevo_adicional->updated_at = now();
                $nuevo_adicional->save();

                $ids_adicionales_nueva_cotizacion[] = $nuevo_adicional->id;
            }

            // Duplicar parámetros
            $parametros_ref = CotizacionParametro::find($id_parametros_referencia);
            $nuevo_parametro = null;

            if ($parametros_ref) {
                $nuevo_parametro = $parametros_ref->replicate();
                $nuevo_parametro->id_cotizacion = $nueva_cotizacion->id;
                $nuevo_parametro->estado = 1;
                $nuevo_parametro->id_usuario_crea = auth()->user()->id;
                $nuevo_parametro->id_usuario_modifica = auth()->user()->id;
                $nuevo_parametro->created_at = now();
                $nuevo_parametro->updated_at = now();
                $nuevo_parametro->save();
            }

            // Crear primera versión para la nueva cotización
            $nueva_version = new CotizacionVersion();
            $nueva_version->id_cotizacion = $nueva_cotizacion->id;
            $nueva_version->version = 1;
            $nueva_version->id_parametros = $nuevo_parametro ? $nuevo_parametro->id : null;
            $nueva_version->ids_items = json_encode($ids_items_nueva_cotizacion);
            $nueva_version->id_totales_cotizacion = $nuevo_total_cotizacion ? $nuevo_total_cotizacion->id : null;
            $nueva_version->ids_adicionales = json_encode($ids_adicionales_nueva_cotizacion);
            $nueva_version->id_version_origen = $id_version; // Referencia a la versión original
            $nueva_version->estado = 0; // En ejecución
            $nueva_version->id_usuario_crea = auth()->id();
            $nueva_version->id_usuario_modifica = auth()->id();
            $nueva_version->created_at = now();
            $nueva_version->updated_at = now();
            $nueva_version->save();

            // Actualizar id_version_actual en la nueva cotización
            $nueva_cotizacion->id_version_actual = $nueva_version->id;
            $nueva_cotizacion->updated_at = now();
            $nueva_cotizacion->save();

            // Crear participante (usuario que duplica)
            $participante = new CotizacionParticipante();
            $participante->id_cotizacion = $nueva_cotizacion->id;
            $participante->id_usuario = auth()->id();
            $participante->estado = 1;
            $participante->id_usuario_crea = auth()->id();
            $participante->id_usuario_modifica = auth()->id();
            $participante->created_at = now();
            $participante->updated_at = now();
            $participante->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Cotización duplicada exitosamente desde la versión ' . $version_referencia->version,
                'id_nueva_cotizacion' => $nueva_cotizacion->id,
                'codigo_nueva_cotizacion' => $nueva_cotizacion->codigo,
                'version_origen' => $version_referencia->version,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al duplicar la cotización desde la versión: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function ObtenerVersionesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $versiones = DB::table('cotizaciones_versiones as v')
                ->join('users as u', 'v.id_usuario_crea', '=', 'u.id')
                ->leftJoin('cotizaciones_totales as ct', 'v.id_totales_cotizacion', '=', 'ct.id')
                ->leftJoin('users as ua', 'v.id_usuario_accion', '=', 'ua.id')
                ->where('v.id_cotizacion', $id_cotizacion)
                ->select([
                    'v.*',
                    'u.name as nombre_usuario_crea',
                    'ct.total as valor_cotizacion',
                    'ua.name as nombre_usuario_accion',
                ])
                ->orderBy('v.id', 'desc')
                ->get();
            
            $version_actual = Cotizacion::find($id_cotizacion)->id_version_actual;

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Versiones de la cotización obtenidas exitosamente.',
                'versiones' => $versiones,
                'id_version_actual' => $version_actual,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al obtener las versiones de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function DuplicarVersionCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $id_version = $datos->idVersion;

            $version_actual = CotizacionVersion::find($id_version);

            if (!$version_actual) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Versión de cotización no encontrada.',
                ], 404);
            }

            $version_actual->estado = 0; // Inactivo
            $version_actual->id_usuario_modifica = auth()->user()->id;
            $version_actual->updated_at = date('Y-m-d H:i:s');
            $version_actual->save();

            $nueva_version = $version_actual->replicate();
            $nueva_version->id_cotizacion = $id_cotizacion;
            $nueva_version->version = $version_actual->version + 1;
            $nueva_version->estado = 1;
            $nueva_version->id_version_origen = $id_version; // id de la version de la cual se duplico (id_self)
            $nueva_version->accion = 0;
            $nueva_version->id_usuario_accion = null;
            $nueva_version->fecha_hora_accion = null;
            $nueva_version->id_usuario_crea = auth()->user()->id;
            $nueva_version->id_usuario_modifica = auth()->user()->id;
            $nueva_version->created_at = date('Y-m-d H:i:s');
            $nueva_version->updated_at = date('Y-m-d H:i:s');




            $id_parametros_referencia = $version_actual->id_parametros;

            $ids_items_referencia = $version_actual->ids_items;
            if (!$ids_items_referencia) {
                $ids_items_referencia = [];
            } else {
                $ids_items_referencia = json_decode($ids_items_referencia, true);
            }

            $id_totales_cotizacion_referencia = $version_actual->id_totales_cotizacion;

            $ids_adicionales_referencia = $version_actual->ids_adicionales;
            if (!$ids_adicionales_referencia) {
                $ids_adicionales_referencia = [];
            } else {
                $ids_adicionales_referencia = json_decode($ids_adicionales_referencia, true);
            }

            $parametros_version_actual = CotizacionParametro::find($id_parametros_referencia);

            if ($parametros_version_actual) {
                $parametros_version_actual->estado = 0;
                $parametros_version_actual->id_usuario_modifica = auth()->user()->id;
                $parametros_version_actual->updated_at = date('Y-m-d H:i:s');
                $parametros_version_actual->save();

                $parametros_nueva_version = $parametros_version_actual->replicate();
                $parametros_nueva_version->estado = 1;
                $parametros_nueva_version->id_usuario_crea = auth()->user()->id;
                $parametros_nueva_version->id_usuario_modifica = auth()->user()->id;
                $parametros_nueva_version->created_at = date('Y-m-d H:i:s');
                $parametros_nueva_version->updated_at = date('Y-m-d H:i:s');
                $parametros_nueva_version->save();

                $nueva_version->id_parametros = $parametros_nueva_version->id;
            }

            $items_version_actual = CotizacionItem::whereIn('id', $ids_items_referencia)->get();
            
            $ids_items_nueva_version = [];
            foreach ($items_version_actual as $item_version_actual) {
                $item_version_actual->estado = 0;
                $item_version_actual->id_usuario_modifica = auth()->user()->id;
                $item_version_actual->updated_at = date('Y-m-d H:i:s');
                $item_version_actual->save();

                $nuevo_item = $item_version_actual->replicate();
                $nuevo_item->id_cotizacion = $id_cotizacion;
                $nuevo_item->estado = 1;
                $nuevo_item->id_usuario_crea = auth()->user()->id;
                $nuevo_item->id_usuario_modifica = auth()->user()->id;
                $nuevo_item->created_at = date('Y-m-d H:i:s'); 
                $nuevo_item->updated_at = date('Y-m-d H:i:s');
                $nuevo_item->save();

                $composiciones_item_version_actual = CotizacionItemComposicion::where('id_cotizacion_item', $item_version_actual->id)->get();
                foreach ($composiciones_item_version_actual as $composicion_item_version_actual) {
                    $composicion_item_version_actual->estado = 0;
                    $composicion_item_version_actual->id_usuario_modifica = auth()->user()->id;
                    $composicion_item_version_actual->updated_at = date('Y-m-d H:i:s');
                    $composicion_item_version_actual->save();

                    $nuevo_composicion = $composicion_item_version_actual->replicate();
                    $nuevo_composicion->id_cotizacion_item = $nuevo_item->id;
                    $nuevo_composicion->estado = 1;
                    $nuevo_composicion->id_usuario_crea = auth()->user()->id;
                    $nuevo_composicion->id_usuario_modifica = auth()->user()->id;
                    $nuevo_composicion->created_at = date('Y-m-d H:i:s');
                    $nuevo_composicion->updated_at = date('Y-m-d H:i:s');
                    $nuevo_composicion->save();

                    $lines_composicion_item_version_actual = CotizacionItemComposicionLine::where('id_composicion', $composicion_item_version_actual->id)->get();
                    foreach ($lines_composicion_item_version_actual as $line_composicion_item_version_actual) {
                        $line_composicion_item_version_actual->estado = 0;
                        $line_composicion_item_version_actual->id_usuario_modifica = auth()->user()->id;
                        $line_composicion_item_version_actual->updated_at = date('Y-m-d H:i:s');
                        $line_composicion_item_version_actual->save();

                        $nuevo_line = $line_composicion_item_version_actual->replicate();
                        $nuevo_line->id_composicion = $nuevo_composicion->id;
                        $nuevo_line->estado = 1;
                        $nuevo_line->id_usuario_crea = auth()->user()->id;
                        $nuevo_line->id_usuario_modifica = auth()->user()->id;
                        $nuevo_line->created_at = date('Y-m-d H:i:s');
                        $nuevo_line->updated_at = date('Y-m-d H:i:s');
                        $nuevo_line->save();
                    }
                }

                $totales_item_version_actual = CotizacionItemTotal::where('id_cotizacion_item', $item_version_actual->id)->first();

                if ($totales_item_version_actual) {
                    $totales_item_version_actual->estado = 0;
                    $totales_item_version_actual->id_usuario_modifica = auth()->user()->id;
                    $totales_item_version_actual->updated_at = date('Y-m-d H:i:s');
                    $totales_item_version_actual->save();

                    $nuevo_total_item = $totales_item_version_actual->replicate();
                    $nuevo_total_item->id_cotizacion = $id_cotizacion;
                    $nuevo_total_item->id_cotizacion_item = $nuevo_item->id;
                    $nuevo_total_item->estado = 1;
                    $nuevo_total_item->id_usuario_crea = auth()->user()->id;
                    $nuevo_total_item->id_usuario_modifica = auth()->user()->id;
                    $nuevo_total_item->created_at = date('Y-m-d H:i:s');
                    $nuevo_total_item->updated_at = date('Y-m-d H:i:s');
                    $nuevo_total_item->save();
                }



                $ids_items_nueva_version[] = $nuevo_item->id;
            }

            $ids_items_nueva_version = array_values(array_unique($ids_items_nueva_version));
            $nueva_version->ids_items = json_encode($ids_items_nueva_version);

            
            $totales_cotizacion_version_actual = CotizacionTotal::find($id_totales_cotizacion_referencia);

            if ($totales_cotizacion_version_actual) {
                $totales_cotizacion_version_actual->estado = 0;
                $totales_cotizacion_version_actual->id_usuario_modifica = auth()->user()->id;
                $totales_cotizacion_version_actual->updated_at = date('Y-m-d H:i:s');
                $totales_cotizacion_version_actual->save();

                $totales_cotizacion_nueva_version = $totales_cotizacion_version_actual->replicate();
                $totales_cotizacion_nueva_version->id_cotizacion = $id_cotizacion;
                $totales_cotizacion_nueva_version->estado = 1;
                $totales_cotizacion_nueva_version->id_usuario_crea = auth()->user()->id;
                $totales_cotizacion_nueva_version->id_usuario_modifica = auth()->user()->id;
                $totales_cotizacion_nueva_version->created_at = date('Y-m-d H:i:s');
                $totales_cotizacion_nueva_version->updated_at = date('Y-m-d H:i:s');
                $totales_cotizacion_nueva_version->save();
            }

            $nueva_version->id_totales_cotizacion = $totales_cotizacion_nueva_version->id;

            $adicionales_version_actual = CotizacionAdicional::whereIn('id', $ids_adicionales_referencia)->get();
            $ids_adicionales_nueva_version = [];
            foreach ($adicionales_version_actual as $adicional_version_actual) {
                $adicional_version_actual->estado = 0;
                $adicional_version_actual->id_usuario_modifica = auth()->user()->id;
                $adicional_version_actual->updated_at = date('Y-m-d H:i:s');
                $adicional_version_actual->save();

                $nuevo_adicional = $adicional_version_actual->replicate();
                $nuevo_adicional->id_cotizacion = $id_cotizacion;
                $nuevo_adicional->estado = 1;
                $nuevo_adicional->id_usuario_crea = auth()->user()->id;
                $nuevo_adicional->id_usuario_modifica = auth()->user()->id;
                $nuevo_adicional->created_at = date('Y-m-d H:i:s');
                $nuevo_adicional->updated_at = date('Y-m-d H:i:s');
                $nuevo_adicional->save();

                $ids_adicionales_nueva_version[] = $nuevo_adicional->id;
            }

            $ids_adicionales_nueva_version = array_values(array_unique($ids_adicionales_nueva_version));
            $nueva_version->ids_adicionales = json_encode($ids_adicionales_nueva_version);


            $nueva_version->id_usuario_modifica = auth()->user()->id;
            $nueva_version->updated_at = date('Y-m-d H:i:s');
            $nueva_version->save();

            
            
            

            $cotizacion = Cotizacion::find($id_cotizacion);
            $cotizacion->id_version_actual = $nueva_version->id;
            $cotizacion->estado = 0; // Nueva versión: vuelve a Borrador para poder editarse
            $cotizacion->id_usuario_modifica = auth()->user()->id;
            $cotizacion->updated_at = date('Y-m-d H:i:s');
            $cotizacion->save();



            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Versión de cotización duplicada exitosamente.',
                'id_version' => $id_version,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Ocurrió un error al duplicar la versión de la cotización: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function FinalizarNuevaVersion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $cotizacion = Cotizacion::find($id_cotizacion);

            $id_ultima_version = $cotizacion->id_version_actual;
            $version_actual = CotizacionVersion::find($id_ultima_version);

            $id_version_referencia = $version_actual->id_version_origen;
            $version_referencia = CotizacionVersion::find($id_version_referencia);

            $id_parametros_referencia = $version_referencia->id_parametros;
            $ids_items_referencia = $version_referencia->ids_items ? json_decode($version_referencia->ids_items, true) : [];
            $id_totales_cotizacion_referencia = $version_referencia->id_totales_cotizacion;
            $ids_adicionales_referencia = $version_referencia->ids_adicionales ? json_decode($version_referencia->ids_adicionales, true) : [];

            $id_parametros_version_actual = $version_actual->id_parametros;
            $ids_items_version_actual = $version_actual->ids_items ? json_decode($version_actual->ids_items, true) : [];
            $id_totales_cotizacion_version_actual = $version_actual->id_totales_cotizacion;
            $ids_adicionales_version_actual = $version_actual->ids_adicionales ? json_decode($version_actual->ids_adicionales, true) : [];
            

            
            
        } catch (\Throwable $th) {
            //throw $th;
        }
    }


    public function ListarArticulosPorTipoParaCambiosMasivos(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $tipo_articulo = $datos->tipoArticulo;

            $articulos_ids = DB::table('cotizaciones_items_composiciones_lines as cicl')
                ->join('cotizaciones_items_composiciones as cic', 'cicl.id_composicion', '=', 'cic.id')
                ->join('cotizaciones_items as ci', 'cic.id_cotizacion_item', '=', 'ci.id')
                ->where('ci.id_cotizacion', $id_cotizacion)
                ->where('ci.estado', 1)
                ->where('cicl.tipo', $tipo_articulo)
                ->distinct()
                ->pluck('cicl.id_articulo')
                ->toArray();


            if ($tipo_articulo == 1) { // ventaneria

                // Para ventanería siempre usas la unidad 9 (M2)
                $articulos_actual = DB::table('sistemas')
                    ->join('sistemas_categorias', 'sistemas.id_sistema_categoria', '=', 'sistemas_categorias.id')
                    // Unimos con unidades filtrando por el id constante
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('9'));
                    })
                    ->whereIn('sistemas.id', $articulos_ids)
                    ->select([
                        'sistemas.id as id_articulo',
                        'sistemas.descripcion',
                        'sistemas_categorias.descripcion as categoria',
                        DB::raw('9 as id_unidad_medida'),
                        'u.codigo as unidad_medida',
                    ])
                    ->get();
                

                $articulos_todos = DB::table('sistemas')
                    ->join('sistemas_categorias', 'sistemas.id_sistema_categoria', '=', 'sistemas_categorias.id')
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('9'));
                    })
                    ->select([
                        'sistemas.id as id_articulo',
                        'sistemas.descripcion',
                        'sistemas_categorias.descripcion as categoria',
                        DB::raw('9 as id_unidad_medida'),
                        'u.codigo as unidad_medida',
                    ])
                    ->get();
            
            } elseif ($tipo_articulo == 2) { // accesorio
            
                // Aquí ya unes con unidades por el FK real
                $articulos_actual = DB::table('accesorios as a')
                    ->join('accesorios_categorias as c', 'a.id_categoria', '=', 'c.id')
                    ->join('unidades as u',              'a.id_unidad',     '=', 'u.id')
                    ->whereIn('a.id', $articulos_ids)
                    ->select([
                        'c.descripcion AS categoria',
                        DB::raw("CONCAT(a.referencia, ' ', a.descripcion) AS descripcion"),
                        'a.id           AS id_articulo',
                        'a.id_unidad    AS id_unidad_medida',
                        'u.codigo       AS unidad_medida',
                    ])
                    ->get();
                

                $articulos_todos = DB::table('accesorios as a')
                    ->join('accesorios_categorias as c', 'a.id_categoria', '=', 'c.id')
                    ->join('unidades as u',              'a.id_unidad',     '=', 'u.id')
                    ->select([
                        'c.descripcion AS categoria',
                        DB::raw("CONCAT(a.referencia, ' ', a.descripcion) AS descripcion"),
                        'a.id           AS id_articulo',
                        'a.id_unidad    AS id_unidad_medida',
                        'u.codigo       AS unidad_medida',
                    ])
                    ->get();
            
            } elseif ($tipo_articulo == 3) { // perfil
            
                // Para perfil usas la unidad 17
                $articulos_actual = DB::table('perfiles')
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('17'));
                    })
                    ->whereIn('perfiles.id', $articulos_ids)
                    ->select([
                        'perfiles.id as id_articulo',  
                        DB::raw('17 as id_unidad_medida'),
                        'u.codigo as unidad_medida',
                        DB::raw("'PERFIL' as categoria"),
                        // califica referencia y descripción:
                        DB::raw("CONCAT(perfiles.referencia, ' ', perfiles.descripcion) AS descripcion"),
                    ])
                    ->get();
                

                $articulos_todos = DB::table('perfiles')
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('17'));
                    })
                    ->select([
                        'perfiles.id as id_articulo',  
                        DB::raw('17 as id_unidad_medida'),
                        'u.codigo as unidad_medida',
                        DB::raw("'PERFIL' as categoria"),
                        // califica referencia y descripción:
                        DB::raw("CONCAT(perfiles.referencia, ' ', perfiles.descripcion) AS descripcion"),
                    ])
                    ->get();

            
            } elseif ($tipo_articulo == 4) { // vidrio
                // Para vidrio usas la unidad 9
                $articulos_actual = DB::table('vidrios_paneles')
                    ->where('vidrios_paneles.is_cotizador', 1)
                    ->whereIn('vidrios_paneles.id', $articulos_ids)
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('9'));
                    })
                    ->select([
                        'vidrios_paneles.id        AS id_articulo',      // tabla calificada
                        'vidrios_paneles.descripcion',                   // calificado por seguridad aunque no ambigua
                        DB::raw('9 AS id_unidad_medida'),
                        'u.codigo                  AS unidad_medida',
                        DB::raw("'VIDRIO' AS categoria"),
                    ])
                    ->get();

                $articulos_todos = DB::table('vidrios_paneles')
                    ->where('vidrios_paneles.is_cotizador', 1)
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('9'));
                    })
                    ->select([
                        'vidrios_paneles.id        AS id_articulo',      // tabla calificada
                        'vidrios_paneles.descripcion',                   // calificado por seguridad aunque no ambigua
                        DB::raw('9 AS id_unidad_medida'),
                        'u.codigo                  AS unidad_medida',
                        DB::raw("'VIDRIO' AS categoria"),
                    ])
                    ->get();

            
            }

    
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Artículos obtenidos exitosamente.',
                'articulos_actual' => $articulos_actual,
                'articulos_todos' => $articulos_todos,
                // 'items_con_articulos_actual' => $items_con_articulos_actual
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al obtener los artículos: ' . $th->getMessage()
            ]);
        }
    }


    public function ListarItemsPorArticulo(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $id_articulo = $datos->idArticulo;
            $tipo_articulo = $datos->tipoArticulo;

            $items = DB::table('cotizaciones_items_composiciones_lines as cicl')
                ->join('cotizaciones_items_composiciones as cic', 'cicl.id_composicion', '=', 'cic.id')
                ->join('cotizaciones_items as ci', 'cic.id_cotizacion_item', '=', 'ci.id')
                ->where('ci.id_cotizacion', $id_cotizacion)
                ->where('ci.estado', 1)
                ->where('cicl.id_articulo', $id_articulo)
                ->where('cicl.tipo', $tipo_articulo)
                ->select([
                    'ci.id as id_item',
                    'ci.referencia as referencia_item',
                    'ci.serie as serie_item',
                    'ci.cantidad as cantidad_item',
                    'ci.largo as largo_item',
                    'ci.alto as alto_item',
                    'ci.area_unit as area_unit_item',
                    'ci.area_total as area_total_item',
                    'ci.area_composiciones_unit as area_composiciones_unit_item',
                    'cicl.id_articulo'
                ])
                ->get();

                

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Items obtenidos exitosamente.',
                'items' => $items
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al obtener los items por artículo: ' . $th->getMessage()
            ]);
        }
    }

    public function GuardarCambiosMasivos(Request $request) {
        try {
            $datos = json_decode($request->data);
            if ($noEditable = $this->ValidarCotizacionEditable($datos->idCotizacion ?? null)) {
                return $noEditable;
            }
            $id_cotizacion = $datos->idCotizacion;
            $id_articulo_actual = $datos->idArticuloActual;
            $id_articulo_nuevo = $datos->idArticuloNuevo;
            $id_tipologia_nueva = $datos->idTipologiaNueva;
            $items = $datos->items;
            $tipo_articulo = $datos->categoria;

            // dd([
            //     'id_cotizacion' => $id_cotizacion,
            //     'id_articulo_actual' => $id_articulo_actual,
            //     'id_articulo_nuevo' => $id_articulo_nuevo,
            //     'id_tipologia_nueva' => $id_tipologia_nueva,
            //     'items' => $items,
            //     'tipo_articulo' => $tipo_articulo,
            // ]);

            
            foreach ($items as $item) {
                $composiciones = CotizacionItemComposicion::where('id_cotizacion_item', $item->id_item)->get();
                foreach ($composiciones as $composicion) {

                    if ($tipo_articulo == 'ventaneria') {
                        $tipo = 1;
                    }elseif ($tipo_articulo == 'accesorio') {
                        $tipo = 2;
                    }elseif ($tipo_articulo == 'perfil') {
                        $tipo = 3;
                    }elseif ($tipo_articulo == 'vidrio') {
                        $tipo = 4;
                    };

                    $composicion_lines = CotizacionItemComposicionLine::where('id_composicion', $composicion->id)->where('tipo', $tipo)->get();
                    foreach ($composicion_lines as $line) {
                        $line->id_articulo = $id_articulo_nuevo;
                        $line->tipologia = $id_tipologia_nueva;
                        $line->id_usuario_modifica = auth()->user()->id;
                        $line->updated_at = date('Y-m-d H:i:s');
                        $line->save();

                        // dd($line);

                        $parametros = [
                            'idCotizacionItem' => $item->id_item,
                            'tipoArticulo' => $tipo_articulo,
                            'idArticulo' => (int) $line->id_articulo,
                            'idTipologia' => (int) $line->tipologia,
                            'cantidad' => (float) $line->cantidad,
                            'largo' => (float) $line->largo,
                            'alto' => (float) $line->alto,
                        ];

                        // dd($parametros);
                        
                        $response_valores_line = $this->CalcularValoresItemComposicionLine($parametros);
                        // dd($response_valores_line);
                        if ($response_valores_line['status'] == 'success') {
                            $line->valor_unit = $response_valores_line['valor_unitario'];
                            $line->valor_total = $response_valores_line['valor_total'];
                            $line->id_usuario_modifica = auth()->user()->id;
                            $line->updated_at = date('Y-m-d H:i:s');
                            $line->save();
                        }
                    }
                    
                    $response_calcular_totales = $this->CalcularTotalesComposicion($composicion->id);
                }
                
                $response_totales_item = $this->CalcularTotalesItemCotizacion([
                    'idCotizacion' => $id_cotizacion,
                    'idItem' => $item->id_item,
                ]);
            }

            $response_totales_cotizacion = $this->CalcularTotalesCotizacion($id_cotizacion);

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Cambios masivos guardados exitosamente.',
                'response_valores_line' => $response_valores_line,
                'response_calcular_totales' => $response_calcular_totales,
                'response_totales_item' => $response_totales_item,
                'response_totales_cotizacion' => $response_totales_cotizacion,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al guardar los cambios masivos: ' . $th->getMessage()
            ]);
        }
    }

    public function CrearAlertaComposicionLine($id_composicion_line, $titulo, $mensaje){
        try {
            
            $alerta = [
                'titulo' => $titulo,
                'mensaje' => $mensaje
            ];

            $composicion_line = CotizacionItemComposicionLine::find($id_composicion_line);
            $composicion_line->alerta = json_encode($alerta);
            $composicion_line->id_usuario_modifica = auth()->user()->id;
            $composicion_line->updated_at = date('Y-m-d H:i:s');
            $composicion_line->save();

            return [
                'alerta' => $alerta
            ];
        } catch (\Throwable $th) {
            return [
                'alerta' => null
            ];
        }
    }

    public function CrearAlertaItem($id_item, $titulo, $mensaje){
        try {
            
            $alerta = [
                'titulo' => $titulo,
                'mensaje' => $mensaje
            ];

            $item = CotizacionItem::find($id_item);
            $item->alerta = json_encode($alerta);
            $item->id_usuario_modifica = auth()->user()->id;
            $item->updated_at = date('Y-m-d H:i:s');
            $item->save();

            return [
                'alerta' => $alerta
            ];
        } catch (\Throwable $th) {
            return [
                'alerta' => null
            ];
        }
    }

    public function BuscarAlertasItem(Request $request) {
        try {

            $datos = json_decode($request->data);
            $id_item = $datos->idItem;
            $item = CotizacionItem::find($id_item);

            $alertas_lines = [];

            $composiciones = CotizacionItemComposicion::where('id_cotizacion_item', $id_item)->where('estado', 1)->get();
            foreach ($composiciones as $composicion) {
                $composicion_lines = CotizacionItemComposicionLine::where('id_composicion', $composicion->id)->get();
                foreach ($composicion_lines as $line) {
                    $alerta = $this->BuscarAlertasComposicionLine($line->id);
                    if ($alerta != null) {
                        $alerta['id_composicion_line'] = $line->id;
                        $alertas_lines[] = $alerta;
                        $item->is_alerta = 1;
                    }
                }

                $area_ventaneria = $composicion_lines->where('tipo', 1)->sum('total');
                $area_vidrio = $composicion_lines->where('tipo', 4)->sum('total');
                $contiene_ventaneria = $composicion_lines->where('tipo', 1)->count() > 0;

                if ( ($area_vidrio > $area_ventaneria) && $contiene_ventaneria) {
                    $lines_vidrio = $composicion_lines->where('tipo', 4);
                    foreach ($lines_vidrio as $line) {
                        $alerta = $this->CrearAlertaComposicionLine($line->id, 'Area de vidrio mayor', 'El area de vidrio es mayor a la area de ventaneria.');
                        if ($alerta != null) {
                            $alerta['id_composicion_line'] = $line->id;
                            $alertas_lines[] = $alerta;
                            $item->is_alerta = 1;
                        }
                    }
                }

            }

            $area_item = (float) $item->area_unit;
            $area_total_composiciones = (float) $composiciones->sum('area_total');

            // dd($area_item, $area_total_composiciones);

            $alerta_composicion = null;
            if ($area_total_composiciones > $area_item) {
                $alerta_composicion = $this->CrearAlertaItem($id_item, 'Area de composiciones mayor', 'El area de la composición es mayor al area del item.');
                $item->is_alerta = 1;
            }else {
                $item->alerta = null;
                $item->id_usuario_modifica = auth()->user()->id;
                $item->updated_at = date('Y-m-d H:i:s');
            }



            if ($alerta_composicion == null && count($alertas_lines) == 0) {
                $item->is_alerta = 0;
                $item->alerta = null;
                $item->id_usuario_modifica = auth()->user()->id;
                $item->updated_at = date('Y-m-d H:i:s');
            }
            
            $item->save();
            

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Alertas obtenidas exitosamente.',
                'alertas_lines' => $alertas_lines,
                'alerta_composicion' => $alerta_composicion
            ]);
            
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al obtener las alertas: ' . $th->getMessage()
            ]);
        }
        
    }

    public function BuscarAlertasComposicionLine($id_composicion_line) {
        try {
            $composicion_line = CotizacionItemComposicionLine::find($id_composicion_line);
            $fuera_rango_largo = $composicion_line->fuera_rango_largo;
            $fuera_rango_alto = $composicion_line->fuera_rango_alto;
            $valor_total = $composicion_line->valor_total;

            if ($fuera_rango_largo == 1 || $fuera_rango_alto == 1) {
                $alerta = $this->CrearAlertaComposicionLine($id_composicion_line, 'Medidas fuera de rango', 'Las medidas estan por fuera del rango permitido por el sistema.');
            }elseif ($valor_total <= 0) {
                $alerta = $this->CrearAlertaComposicionLine($id_composicion_line, 'Precio no encontrado', "No se encontro valor relacionado con las medidas seleccionadas.");
            }else{
                $alerta = null;
            }

            if ($alerta == null) {
                $composicion_line->alerta = null;
                $composicion_line->id_usuario_modifica = auth()->user()->id;
                $composicion_line->updated_at = date('Y-m-d H:i:s');
                $composicion_line->save();
            }

            return $alerta;


        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al obtener las alertas: ' . $th->getMessage()
            ]);
        }
    }
    

    public function BuscarAlertasCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $items_con_alerta = CotizacionItem::where('id_cotizacion', $id_cotizacion)->where('estado', 1)->where('is_alerta', 1)->get();
            
            if ($items_con_alerta->count() > 0) {
                $contiene_alertas = true;
                $referencias = $items_con_alerta->pluck('referencia');
                $referencias = $referencias->implode(', ');
            }else{
                $contiene_alertas = false;
                $referencias = null;
            }

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Alertas obtenidas exitosamente.',
                'contiene_alertas' => $contiene_alertas,
                'referencias' => $referencias
            ]);
            
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al obtener las alertas: ' . $th->getMessage()
            ]);
        }
    }

    public function ListarParticipantesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $participantes_para_seleccion = DB::table('users as u')
                ->join('role_user as ru', 'u.id', '=', 'ru.user_id')
                ->join('roles as r', 'ru.role_id', '=', 'r.id')
                ->select([
                    'u.id',
                    'u.name as nombre_usuario',
                    'r.description as nombre_rol'
                ])
                ->where('u.estado', 1)
                ->whereIn('r.name', ['presupuestos', 'jefe_desarrollo', 'asesor'])
                ->get();

            $participantes_seleccionados = DB::table('cotizaciones_participantes as cp')
                ->leftJoin('users as u', 'u.id', '=', 'cp.id_usuario')
                ->select([
                    'cp.*',
                    'u.name as nombre_usuario'
                ])
                ->where('cp.id_cotizacion', $id_cotizacion)
                ->where('cp.estado', 1)
                ->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Participantes obtenidos exitosamente.',
                'participantes_seleccionados' => $participantes_seleccionados,
                'participantes_para_seleccion' => $participantes_para_seleccion
            ]);
        }
        catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al obtener los participantes: ' . $th->getMessage()
            ]);
        }
    }

    public function AgregarParticipanteCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $id_usuario = $datos->idUsuario;

            $participante = CotizacionParticipante::where('id_cotizacion', $id_cotizacion)->where('id_usuario', $id_usuario)->where('estado', 1)->first();
            if ($participante) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'El participante ya existe.'
                ]);
            }

            $participante = new CotizacionParticipante();
            $participante->id_cotizacion = $id_cotizacion;
            $participante->id_usuario = $id_usuario;
            $participante->id_usuario_crea = auth()->user()->id;
            $participante->created_at = date('Y-m-d H:i:s');
            $participante->updated_at = date('Y-m-d H:i:s');
            $participante->id_usuario_modifica = auth()->user()->id;
            $participante->estado = 1;
            $participante->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Participante agregado exitosamente.',
                'participante' => $participante
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al agregar el participante: ' . $th->getMessage()
            ]);
        }
    }

    public function EliminarParticipanteCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $id_usuario = $datos->idUsuario;

            // dd($id_cotizacion, $id_usuario);

            $participante = CotizacionParticipante::where('id_cotizacion', $id_cotizacion)->where('id_usuario', $id_usuario)->where('estado', 1)->first();
            // dd($participante);
            if (!$participante) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'El participante no existe.'
                ]);
            }

            $participante->estado = 0;
            $participante->updated_at = date('Y-m-d H:i:s');
            $participante->id_usuario_modifica = auth()->user()->id;
            $participante->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Participante eliminado exitosamente.',
                'participante' => $participante
            ]);
        }catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al eliminar el participante: ' . $th->getMessage()
            ]);
        }
    }
    public function ObtenerDatosFiltrosCotizaciones(){
        $clientes = [];
        $obras = [];
        $ciudades = [];
        $creadores = [];
        $clasificacionesCotizaciones = [];
        $clasificacionesObras = [];
        $rangosPrecios = [];
        try {

            // Consulta Clientes (terceros) que existan en cotizaciones
            $clientes = DB::table('terceros as t')
                ->join('cotizaciones as c', 't.id', '=', 'c.id_tercero')
                ->distinct()
                ->select('t.id', 't.nombreCompletoBusqueda')
                ->orderBy('t.nombreCompletoBusqueda', 'asc')
                ->get();

            // Consulta Obras que existan en cotizaciones
            $obras = DB::table('obras as o')
                ->join('cotizaciones as c', 'o.id', '=', 'c.id_obra')
                ->distinct()
                ->select('o.id', 'o.nombre', 'o.idMunicipio as idCiudad', 'o.idTercero as idCliente')
                ->orderBy('o.nombre', 'asc')
                ->get();

            // Consulta Ciudades que existan en cotizaciones (a través de obras)
            $ciudades = DB::table('municipios as m')
                ->join('obras as o', 'm.id_municipio', '=', 'o.idMunicipio')
                ->join('departamentos as d', 'm.departamento_id', '=', 'd.id_departamento')
                ->join('cotizaciones as c', 'o.id', '=', 'c.id_obra')
                ->distinct()
                ->select('m.id_municipio as id', 'm.municipio', 'd.departamento')
                ->orderBy('d.departamento', 'asc')
                ->get();

            // Consulta Usuarios (creadores) que existan en cotizaciones
            $creadores = DB::table('users as u')
                ->join('cotizaciones as c', 'u.id', '=', 'c.id_usuario_crea')
                ->distinct()
                ->select('u.id', 'u.name')
                ->orderBy('u.name', 'asc')
                ->get();

            // Consulta Clasificacion de Cotizaciones que existan en cotizaciones
            $clasificacionCotizaciones = DB::table('clasificacion_cotizaciones as cc')
                ->join('cotizaciones as c', 'cc.id', '=', 'c.id_clasificacion_cot')
                ->distinct()
                ->select('cc.id', 'cc.nombre')
                ->orderBy('cc.nombre', 'asc')
                ->get();

            // Consulta Clasificaciones de Obras que existan en cotizaciones
            $clasificacionObras = DB::table('clasificacion_obras as co')
                ->join('cotizaciones as c', 'co.id', '=', 'c.id_clasificacion_obra')
                ->distinct()
                ->select('co.id', 'co.nombre')
                ->orderBy('co.nombre', 'asc')
                ->get();

            // Rangos de precios predefinidos que existan en cotizaciones de la tabla (configuraciones_cotizaciones_rangos)
            $rangosPrecios = DB::table('configuraciones_cotizaciones_rangos as ccr')
                ->join('cotizaciones as c', 'ccr.id', '=', 'c.id_configuracion_rango')
                ->distinct()
                ->select('ccr.id', 'ccr.descripcion')
                ->orderBy('ccr.descripcion', 'asc')
                ->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Datos de filtros obtenidos exitosamente.',
                'clientes' => $clientes,
                'obras' => $obras,
                'ciudades' => $ciudades,
                'creadores' => $creadores,
                'clasificacionCotizaciones' => $clasificacionCotizaciones,
                'clasificacionObras' => $clasificacionObras,
                'rangosPrecios' => $rangosPrecios,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al obtener los datos de filtros: ' . $th->getMessage()
            ]);
        }
    }
}
