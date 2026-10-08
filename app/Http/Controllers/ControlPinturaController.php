<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\control_pintura;
use App\Models\control_pintura_lines;
use App\Models\control_pinturas_lines_firmas;
use App\Services\ControlPintura\EstadosLineaPintura;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use App\Imports\controlPinturaImport;
date_default_timezone_set('America/Bogota');
use ZipArchive;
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


class ControlPinturaController extends Controller
{
    //
    public function index(){
        return view('control_pintura.index');
    }

    public function ListarRadicadosControlPintura(){
        // $ordenes_produccion = [];
        $radicados = [];
        try {
            // $ordenes_produccion = DB::table('ordenes_produccion_radicados as opr')
            //                     ->join('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
            //                     ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
            //                     ->join('contratos as c', 'opr.id_contrato', '=', 'c.id')
            //                     ->join('obras as o', 'c.idObra', '=', 'o.id')
            //                     ->join('contratos_lines as cl', 'ri.idItemContrato', '=', 'cl.id')
            //                     ->select(
            //                         'opr.id as id_ordenes_produccion',
            //                         'r.consecutivo as consecutivo_radicado',
            //                         'o.nombre as nombre_obra',
            //                         'opr.codigo_orden',
            //                         'o.id as id_obra',
            //                         'opr.id_radicado',
            //                         DB::raw('IFNULL(cl.color, IFNULL(opr.color_aluminio, "SIN DEFINIR")) as color_aluminio')
            //                     )
            //                     ->where('opr.estado',2)
            //                     ->get();
                                $radicados = DB::table('radicaciones')
                                ->leftJoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                                ->leftJoin('obras', 'contratos.idObra', '=', 'obras.id')
                                ->select('radicaciones.*', 'obras.nombre as nombre_obra')
                                // ->where('radicaciones.estado', 9)
                                ->whereIn('radicaciones.id', function ($query) {
                                    $query->select('id_radicado')->from('requerimiento_aluminio');
                                })
                                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo las ordenes de manera correcta","Tipo"=>"success","radicados"=>$radicados,];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No listo las ordenes de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarDatosInicialesControlPintura(){
        $obras = [];
        $acabados = [];
        try {
            //necesito las obras que esten en radicados y que tengan un requerimiento de aluminio
            $obras = DB::table('radicaciones')
                ->leftJoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->leftJoin('obras', 'contratos.idObra', '=', 'obras.id')
                ->select('radicaciones.id as id_radicado','radicaciones.consecutivo', 'obras.nombre as nombre_obra')
                ->whereIn('radicaciones.estado', [9, 11])
                ->whereIn('radicaciones.id', function ($query) {
                    $query->select('id_radicado')->from('requerimiento_aluminio');
                })
                ->get();

            //listar los acabados sin repetrilos
            $acabados = DB::table('acabados')
                ->select('id', 'tratamiento_fppro as nombre_acabado')
                ->distinct()
                ->orderByRaw("CASE
                                WHEN tratamiento_fppro LIKE '%crudo%' THEN 1
                                ELSE 2
                            END, tratamiento_fppro ASC")
                ->get();


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo las obras de manera correcta","Tipo"=>"success","obras"=>$obras, "acabados"=>$acabados];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No listo las obras de manera correcta","Tipo"=>"error","obras"=>$obras, "acabados"=>$acabados];
        }
        return json_encode($mensaje);
    }
    public function ObtenerEncabezadoControlPintura(){
        try {
            $fecha = date('Y-m-d');
            $hora = date('H:i');
            $nombre_usuario = auth()->user()->name;
            //necesito obtener el consecutivo para eso buscar el ultimo registro y sumarle 1 y guardarlo con int y que sea de 3 digitos entonces cuando llegue a 009 y vaya a subir a 10 sea 010 y cuando sea 099 suba a 100 y asi sucesivamente
            $control_pintura = control_pintura::orderBy('id', 'desc')->where('estado','!=',0)->first();
            if($control_pintura){
                $consecutivo = $control_pintura->consecutivo;
                $consecutivo = (int)$consecutivo + 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
            }else{
                $consecutivo = "6925";
            }
            //necesito crear un registro en control_pintura donde se guarde la fecha, hora, estado, id_usuario_crea, id_usuario_modifica, created_at, updated_at
            // $control_pintura = new control_pintura();
            // $control_pintura->fecha = $fecha;
            // $control_pintura->consecutivo = $consecutivo;
            // $control_pintura->hora = $hora;
            // $control_pintura->estado = 1;
            // $control_pintura->id_usuario_crea = auth()->user()->id;
            // $control_pintura->id_usuario_modifica = auth()->user()->id;
            // $control_pintura->created_at = date('Y-m-d H:i:s');
            // $control_pintura->updated_at = date('Y-m-d H:i:s');
            // $control_pintura->save();

            // $id_control_pintura = $control_pintura->id;
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo las de manera correcta","Tipo"=>"success","fecha"=>$fecha,"hora"=>$hora,"nombre_usuario"=>$nombre_usuario,"consecutivo"=>$consecutivo,"estado"=>1];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No listo las de manera correcta","Tipo"=>"error","fecha"=>"","hora"=>"","nombre_usuario"=>"","consecutivo"=>"","id_control_pintura"=>""];
        }
        return json_encode($mensaje);
    }
    public function GuardarControlPintura(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {
            $fecha = date('Y-m-d');
            $hora = date('H:i');
            $nombre_usuario = auth()->user()->name;
            //necesito obtener el consecutivo para eso buscar el ultimo registro y sumarle 1 y guardarlo con int y que sea de 3 digitos entonces cuando llegue a 009 y vaya a subir a 10 sea 010 y cuando sea 099 suba a 100 y asi sucesivamente
            $control_pintura = control_pintura::orderBy('id', 'desc')->where('estado','!=',0)->where('estado','!=',4)->first();
            if($control_pintura){
                $consecutivo = $control_pintura->consecutivo;
                $consecutivo = (int)$consecutivo + 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
            }else{
                $consecutivo = "6925";
            }

            $control_pintura = new control_pintura();
            $control_pintura->fecha = $fecha;
            $control_pintura->consecutivo = $consecutivo;
            $control_pintura->hora = $hora;
            $control_pintura->estado = 1;
            $control_pintura->is_autocad = 0;
            $control_pintura->id_usuario_crea = auth()->user()->id;
            $control_pintura->id_usuario_modifica = auth()->user()->id;
            $control_pintura->created_at = date('Y-m-d H:i:s');
            $control_pintura->updated_at = date('Y-m-d H:i:s');
            $control_pintura->save();

            $now = date('Y-m-d H:i:s');
            $userId = auth()->user()->id;
            $lineasBatch = [];
            foreach ($datos->control_pintura_lines as $lines) {
                $lineasBatch[] = [
                    'id_control_pintura' => $control_pintura->id,
                    'id_radicado' => $lines->id_radicado,
                    'codigo_orden' => $lines->codigo_orden,
                    'id_requerimiento_aluminio_perfil' => $lines->id_requerimiento_aluminio_perfil,
                    'id_requerimiento_aluminio' => $lines->id_requerimiento_aluminio,
                    'acabado_requerido' => $lines->acabado_requerido,
                    'id_acabado_inicial' => $lines->id_acabado_inicial,
                    'medida' => $lines->medida,
                    'cantidad_alistada' => $lines->cantidad_alistada,
                    'metros_lineales' => $lines->metros_lineales,
                    'm2_total' => $lines->m2_total,
                    'kg_total' => $lines->kg_total,
                    'observaciones' => $lines->observaciones,
                    'codigo_sap' => $lines->codigo_sap,
                    'kg' => $lines->kg,
                    'perimetro' => $lines->perimetro,
                    'longitud' => $lines->longitud,
                    'alias_sap' => $lines->alias_sap,
                    'codigo_acabado' => $lines->codigo_acabado,
                    'estado_recibe_pintura' => $lines->estado_recibe_pintura,
                    'estado_pintura' => $lines->estado_pintura,
                    'estado_almacen' => $lines->estado_almacen,
                    'id_usuario_crea' => $userId,
                    'id_usuario_modifica' => $userId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            foreach (array_chunk($lineasBatch, 500) as $chunk) {
                control_pintura_lines::insert($chunk);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el control de pintura de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se guardo el control de pintura de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ActualizarControlPintura(){
        $datos = json_decode($_POST['data']);
        try {
            if ($datos->estado == 4) {
                //generar el consecutivo
                //necesito obtener el consecutivo para eso buscar el ultimo registro y sumarle 1 y guardarlo con int y que sea de 3 digitos entonces cuando llegue a 009 y vaya a subir a 10 sea 010 y cuando sea 099 suba a 100 y asi sucesivamente
                $control = control_pintura::orderBy('id', 'desc')->where('estado','!=',0)->where('estado','!=',4)->first();
                $fecha = date('Y-m-d');
                $hora = date('H:i');
                if($control){
                    $consecutivo = $control->consecutivo;
                    $consecutivo = (int)$consecutivo + 1;
                    $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
                }else{
                    $consecutivo = "6925";
                }
                $control_pintura = control_pintura::find($datos->id_control_pintura);
                $control_pintura->estado = 1;
                $control_pintura->consecutivo = $consecutivo;
                $control_pintura->fecha = $fecha;
                $control_pintura->hora = $hora;
                $control_pintura->id_usuario_crea = auth()->user()->id;
                $control_pintura->id_usuario_modifica = auth()->user()->id;
                $control_pintura->updated_at = date('Y-m-d H:i:s');
                $control_pintura->save();
            }
            //eliminar el registro anteriores
            control_pintura_lines::where('id_control_pintura', $datos->id_control_pintura)->delete();
            $now = date('Y-m-d H:i:s');
            $userId = auth()->user()->id;
            $lineasBatch = [];
            foreach ($datos->control_pintura_lines as $lines) {
                $lineasBatch[] = [
                    'id_control_pintura' => $datos->id_control_pintura,
                    'id_radicado' => $lines->id_radicado,
                    'codigo_orden' => $lines->codigo_orden,
                    'id_requerimiento_aluminio_perfil' => $lines->id_requerimiento_aluminio_perfil,
                    'id_requerimiento_aluminio' => $lines->id_requerimiento_aluminio,
                    'acabado_requerido' => $lines->acabado_requerido,
                    'id_acabado_inicial' => $lines->id_acabado_inicial,
                    'medida' => $lines->medida,
                    'cantidad_alistada' => $lines->cantidad_alistada,
                    'metros_lineales' => $lines->metros_lineales,
                    'm2_total' => $lines->m2_total,
                    'kg_total' => $lines->kg_total,
                    'observaciones' => $lines->observaciones,
                    'codigo_sap' => $lines->codigo_sap,
                    'kg' => $lines->kg,
                    'perimetro' => $lines->perimetro,
                    'longitud' => $lines->longitud,
                    'alias_sap' => $lines->alias_sap,
                    'codigo_acabado' => $lines->codigo_acabado,
                    'estado_recibe_pintura' => $lines->estado_recibe_pintura,
                    'estado_pintura' => $lines->estado_pintura,
                    'estado_almacen' => $lines->estado_almacen,
                    'id_usuario_crea' => $userId,
                    'id_usuario_modifica' => $userId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            foreach (array_chunk($lineasBatch, 500) as $chunk) {
                control_pintura_lines::insert($chunk);
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el control de pintura de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se guardo el control de pintura de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarControlPinturaAgrupado(){
        $control_pintura_agrupado = [];
        $radicados_en_corte_sin_pintura = [];
        $tipoUser = Auth::user()->roles->first()->name;
        try {
            $control_pintura_agrupado = DB::table('control_pintura')
                ->join('control_pintura_lines', 'control_pintura.id', '=', 'control_pintura_lines.id_control_pintura')
                ->leftJoin('users as uc', 'control_pintura.id_usuario_crea', '=', 'uc.id')
                ->select(
                    'control_pintura.id',
                    'control_pintura.consecutivo',
                    'control_pintura.fecha',
                    'control_pintura.hora',
                    'control_pintura.estado',
                    'uc.name as nombre_elaboro'
                )
                ->where('control_pintura.estado', '!=', 0)
                ->when(in_array($tipoUser, ['supervisor_pintura', 'pintura']), function ($query) use ($tipoUser) {
                    // Si el usuario NO es admin, excluir estado 4
                    return $query->where('control_pintura.estado', '!=', 4);
                })
                ->when(in_array($tipoUser, ['supervisor_pintura', 'pintura']), function ($query) {
                    // Si el usuario es supervisor_pintura o pintura, también excluir estado 4
                    return $query->where('control_pintura.estado', '!=', 4);
                })
                ->distinct()
                ->orderBy('control_pintura.consecutivo', 'desc')
                ->get();

            // Precálculo de orden de corte por control de pintura (elimina el N+1).
            // Se cuenta, por cada control, el total de radicados distintos y cuántos
            // de ellos tienen al menos una orden de corte, en una sola consulta.
            $ordenCortePorControl = DB::table('control_pintura_lines')
                ->leftJoin('control_corte', 'control_corte.id_radicado', '=', 'control_pintura_lines.id_radicado')
                ->whereNotNull('control_pintura_lines.id_radicado')
                ->groupBy('control_pintura_lines.id_control_pintura')
                ->select(
                    'control_pintura_lines.id_control_pintura',
                    DB::raw('COUNT(DISTINCT control_pintura_lines.id_radicado) as total_radicados'),
                    DB::raw('COUNT(DISTINCT control_corte.id_radicado) as radicados_con_corte')
                )
                ->get()
                ->keyBy('id_control_pintura');

            // Precálculo del estado "todos en estado_pintura = 2" solo para roles no admin.
            $pendientesPorControl = collect();
            if (in_array($tipoUser, ['supervisor_pintura', 'pintura'])) {
                $pendientesPorControl = DB::table('control_pintura_lines')
                    ->groupBy('id_control_pintura')
                    ->select(
                        'id_control_pintura',
                        DB::raw('SUM(CASE WHEN estado_pintura != 2 OR estado_pintura IS NULL THEN 1 ELSE 0 END) as pendientes')
                    )
                    ->get()
                    ->keyBy('id_control_pintura');
            }

            $control_pintura_agrupado = $control_pintura_agrupado->map(function ($item) use ($tipoUser, $ordenCortePorControl, $pendientesPorControl) {
                $item->check = false; // Agrega el campo check con valor false

                $corte = $ordenCortePorControl->get($item->id);
                if (!$corte || $corte->total_radicados == 0 || $corte->radicados_con_corte == 0) {
                    $item->orden_corte = null;
                } elseif ($corte->radicados_con_corte < $corte->total_radicados) {
                    $item->orden_corte = 1;
                } else {
                    $item->orden_corte = 2;
                }

                // Lógica adicional de estado para usuarios no admin
                if (in_array($tipoUser, ['supervisor_pintura', 'pintura'])) {
                    $pendientes = $pendientesPorControl->get($item->id);
                    $todosSonEstado2 = $pendientes && $pendientes->pendientes == 0;
                    if ($todosSonEstado2) {
                        $item->estado = 3;
                    }
                }
                return $item;
            });

            // //Busque en control_corte los radicados que id_control_pintura sea null
            // $radicados_en_corte_sin_pintura = DB::table('control_corte')
            //     ->leftJoin('radicaciones', 'control_corte.id_radicado', '=', 'radicaciones.id')
            //     ->leftJoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
            //     ->leftJoin('obras', 'contratos.idObra', '=', 'obras.id')
            //     ->select(
            //         'control_corte.*',
            //         'radicaciones.consecutivo as consecutivo_radicado',
            //         'obras.nombre as nombre_obra'
            //     )
            //     ->whereNull('control_corte.id_control_pintura')
            //     ->get();


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo el control de pintura de manera correcta","Tipo"=>"success","control_pintura_agrupado"=>$control_pintura_agrupado];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se listo el control de pintura de manera correcta","Tipo"=>"error","control_pintura_agrupado"=>$control_pintura_agrupado];
        }
        return json_encode($mensaje);
    }
    public function ListarControlPinturaDetallado(){
        try {
            // Subquery agregada una sola vez: reemplaza las 3 subconsultas correlacionadas
            // que se ejecutaban fila por fila sobre control_pinturas_lines_firmas.
            $firmasSub = DB::table('control_pinturas_lines_firmas')
                ->select(
                    'id_control_pintura_line',
                    DB::raw('SUM(CASE WHEN id_proceso = 1 THEN cantidad_recibida ELSE 0 END) as total_recibe_pintura'),
                    DB::raw('SUM(CASE WHEN id_proceso = 2 THEN cantidad_recibida ELSE 0 END) as total_entregado_pintura'),
                    DB::raw('SUM(CASE WHEN id_proceso = 3 THEN cantidad_recibida ELSE 0 END) as total_entregado_alamacen')
                )
                ->groupBy('id_control_pintura_line');

            $control_pintura_detallado = DB::table('control_pintura_lines')
                ->join('control_pintura', 'control_pintura_lines.id_control_pintura', '=', 'control_pintura.id')
                ->join('radicaciones', 'control_pintura_lines.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->join('requerimiento_aluminio_perfiles', 'control_pintura_lines.id_requerimiento_aluminio_perfil', '=', 'requerimiento_aluminio_perfiles.id')
                ->leftJoin('acabados','control_pintura_lines.id_acabado_inicial','=','acabados.id')
                ->leftJoinSub($firmasSub, 'firmas', 'firmas.id_control_pintura_line', '=', 'control_pintura_lines.id')
                ->whereIn('control_pintura.estado',[1,2])
                ->select(
                    'control_pintura_lines.id',
                    'control_pintura_lines.id_control_pintura',
                    'control_pintura_lines.codigo_orden',
                    'control_pintura_lines.id_radicado',
                    'control_pintura_lines.id_requerimiento_aluminio_perfil',
                    'requerimiento_aluminio_perfiles.codigo as referencia_perfil',
                    'requerimiento_aluminio_perfiles.serie as sistema',
                    'control_pintura_lines.acabado_requerido',
                    'control_pintura_lines.id_acabado_inicial',
                    'acabados.tratamiento_fppro as acabado_inicial',
                    'control_pintura_lines.medida',
                    'control_pintura_lines.cantidad_alistada',
                    'control_pintura_lines.metros_lineales',
                    'control_pintura_lines.m2_total',
                    'control_pintura_lines.kg_total',
                    'control_pintura_lines.observaciones',
                    'control_pintura_lines.codigo_sap',
                    'control_pintura_lines.kg',
                    'control_pintura_lines.perimetro',
                    'control_pintura_lines.longitud',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_pintura_lines.estado_recibe_pintura',
                    'control_pintura_lines.estado_pintura',
                    'control_pintura_lines.estado_almacen',
                    'firmas.total_recibe_pintura',
                    'firmas.total_entregado_pintura',
                    'firmas.total_entregado_alamacen'
                )
                ->where('control_pintura.estado','!=',0)
                ->get();

            // Elimina el N+1: en lugar de un exists() por fila contra control_corte,
            // se consultan una sola vez los radicados que tienen orden de corte.
            $radicadosDetalle = $control_pintura_detallado->pluck('id_radicado')->unique()->filter();
            $radicadosConCorte = DB::table('control_corte')
                ->whereIn('id_radicado', $radicadosDetalle)
                ->distinct()
                ->pluck('id_radicado')
                ->flip();

            $control_pintura_detallado->transform(function ($item) use ($radicadosConCorte) {
                $item->orden_corte = $radicadosConCorte->has($item->id_radicado) ? 2 : null;
                $item->seleccionado = false; // Agrega el campo seleccionado con valor false
                return $item;
            });



            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo el control de pintura de manera correcta","Tipo"=>"success","control_pintura_detallado"=>$control_pintura_detallado];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se listo el control de pintura de manera correcta","Tipo"=>"error","control_pintura_detallado"=>[]];
        }
        return json_encode($mensaje);
    }
    public function ListarControlesPinturasLinesFirmas(){
        $datos = json_decode($_POST['data']);
        try {
            $controles_pinturas_lines_firmas = DB::table('control_pinturas_lines_firmas')
                                            ->select('control_pinturas_lines_firmas.*')
                                            ->where('id_control_pintura_line', $datos->id_control_pintura_line)
                                            ->where('id_proceso', $datos->id_proceso)
                                            ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo de manera correcta","Tipo"=>"success","controles_pinturas_lines_firmas"=>$controles_pinturas_lines_firmas];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No listo de manera correcta","Tipo"=>"error","controles_pinturas_lines_firmas"=>$controles_pinturas_lines_firmas];
        }
        return json_encode($mensaje);
    }
    public function GuardarEntregaPerfil(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {
            $id_proceso = (int) $datos->id_proceso;
            if (!in_array($id_proceso, [1, 2, 3], true)) {
                return json_encode(["Titulo"=>"Error","Respuesta"=>"Proceso no válido","Tipo"=>"error"]);
            }

            $cantidad_recibida = (float) $datos->cantidad_recibida;
            if ($cantidad_recibida <= 0) {
                return json_encode(["Titulo"=>"Error","Respuesta"=>"La cantidad a recibir debe ser mayor a cero","Tipo"=>"error"]);
            }

            $userId = auth()->user()->id;
            $now = date('Y-m-d H:i:s');
            $estados = [];

            DB::transaction(function () use ($datos, $id_proceso, $cantidad_recibida, $userId, $now, &$estados) {
                $id_control_pintura = control_pintura_lines::where('id', $datos->id_control_pintura_line)
                    ->value('id_control_pintura');
                if (!$id_control_pintura) {
                    throw new \DomainException('La línea del control ya no existe, actualice la página');
                }
                $control_pintura = $this->bloquearControlPintura($id_control_pintura);

                // Se bloquea la línea antes de leer los totales: dos envíos simultáneos
                // (doble clic o doble ejecución del guardado masivo) quedan serializados
                // y el segundo ya ve la firma del primero.
                $control_pintura_line = control_pintura_lines::where('id', $datos->id_control_pintura_line)
                    ->lockForUpdate()
                    ->first();
                if (!$control_pintura_line) {
                    throw new \DomainException('La línea del control ya no existe, actualice la página');
                }

                // Cascada del flujo: cada proceso solo puede recibir lo que le entregó el anterior.
                // Proceso 1 (almacén pintura) recibe contra lo alistado en la línea.
                // Proceso 2 (pintor) entrega contra lo que recibió el proceso 1.
                // Proceso 3 (almacén accesorios) recibe contra lo que entregó el proceso 2.
                $totales = $this->totalesFirmasLinea($control_pintura_line->id);
                $base = $this->baseProcesoPintura($control_pintura_line, $totales, $id_proceso);
                $pendiente = $base - $totales[$id_proceso];

                if ($cantidad_recibida > $pendiente + 0.0001) {
                    throw new \DomainException('La cantidad a recibir no puede ser mayor a la cantidad pendiente (' . max(0, $pendiente) . ')');
                }

                $control_pinturas_lines_firmas = new control_pinturas_lines_firmas();
                $control_pinturas_lines_firmas->id_control_pintura_line = $control_pintura_line->id;
                $control_pinturas_lines_firmas->fecha = date('Y-m-d');
                $control_pinturas_lines_firmas->id_proceso = $id_proceso;
                $control_pinturas_lines_firmas->cantidad_recibida = $cantidad_recibida;
                $control_pinturas_lines_firmas->observacion = $datos->observacion;
                $control_pinturas_lines_firmas->id_usuario_crea = $userId;
                $control_pinturas_lines_firmas->id_usuario_modifica = $userId;
                $control_pinturas_lines_firmas->created_at = $now;
                $control_pinturas_lines_firmas->updated_at = $now;
                $control_pinturas_lines_firmas->save();

                // El estado se recalcula en el servidor a partir de las firmas ya guardadas,
                // no se toma el valor que envía el navegador.
                $totales = $this->totalesFirmasLinea($control_pintura_line->id);
                $this->aplicarEstadosLinea($control_pintura_line, $totales, $id_proceso);
                $control_pintura_line->id_usuario_modifica = $userId;
                $control_pintura_line->updated_at = $now;
                $control_pintura_line->save();

                $this->sincronizarEstadoControlPintura($control_pintura, $userId, $now);

                // Se devuelven los estados y totales reales para que la vista no dependa
                // del valor optimista que calculó el navegador.
                $estados = [
                    'id_control_pintura_line' => $control_pintura_line->id,
                    'estado_recibe_pintura' => $control_pintura_line->estado_recibe_pintura,
                    'estado_pintura' => $control_pintura_line->estado_pintura,
                    'estado_almacen' => $control_pintura_line->estado_almacen,
                    'total_recibe_pintura' => $totales[1],
                    'total_entregado_pintura' => $totales[2],
                    'total_entregado_almacen' => $totales[3],
                ];
            });

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo de manera correcta","Tipo"=>"success","estados"=>$estados];
        } catch (\DomainException $e) {
            // Reglas del flujo: el mensaje se muestra tal cual al usuario.
            $mensaje = ["Titulo"=>"Error","Respuesta"=>$e->getMessage(),"Tipo"=>"error"];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No guardo de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }

    /**
     * Guardado masivo del botón "Recibir todo" / "Enviar todo": todas las líneas
     * pendientes de un control en una sola petición y una sola transacción.
     *
     * Antes la vista mandaba un POST por línea. Con órdenes de decenas de perfiles
     * eso son decenas de peticiones en paralelo, cada una con su transacción, y como
     * MySQL trabaja en REPEATABLE READ el conteo de líneas pendientes de
     * sincronizarEstadoControlPintura lee el snapshot del inicio de su transacción:
     * ninguna alcanza a ver las líneas que las otras acaban de cerrar, así que todas
     * concluyen que aún hay pendientes y el encabezado se queda en 2 aunque las líneas
     * terminen todas en 2. Resolviéndolo en una transacción el encabezado se sincroniza
     * una sola vez, al final, con todas las líneas ya escritas.
     *
     * La cantidad la calcula el servidor (lo que quede pendiente en cada línea), que es
     * justo lo que significa el botón, y así una pantalla desactualizada no puede mandar
     * cantidades que ya no corresponden.
     */
    public function GuardarEntregasPerfilesLote(){
        $datos = json_decode($_POST['data']);
        try {
            $id_proceso = (int) ($datos->id_proceso ?? 0);
            if (!in_array($id_proceso, [1, 2, 3], true)) {
                return json_encode(["Titulo"=>"Error","Respuesta"=>"Proceso no válido","Tipo"=>"error"]);
            }

            $id_control_pintura = (int) ($datos->id_control_pintura ?? 0);
            $ids_lineas = array_values(array_unique(array_filter(
                array_map('intval', (array) ($datos->lineas ?? []))
            )));
            if ($id_control_pintura <= 0 || count($ids_lineas) == 0) {
                return json_encode(["Titulo"=>"Error","Respuesta"=>"No se recibieron líneas para guardar","Tipo"=>"error"]);
            }

            $observacion = $datos->observacion ?? '';
            $userId = auth()->user()->id;
            $now = date('Y-m-d H:i:s');
            $estados = [];
            $guardadas = 0;
            $omitidas = 0;
            $estado_control_pintura = null;

            DB::transaction(function () use (
                $id_control_pintura, $ids_lineas, $id_proceso, $observacion, $userId, $now,
                &$estados, &$guardadas, &$omitidas, &$estado_control_pintura
            ) {
                $control_pintura = $this->bloquearControlPintura($id_control_pintura);

                // Ordenadas por id: si dos lotes del mismo control coinciden, toman los
                // bloqueos en la misma secuencia y el segundo espera en vez de trabarse.
                $lineas = control_pintura_lines::where('id_control_pintura', $id_control_pintura)
                    ->whereIn('id', $ids_lineas)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();
                if ($lineas->isEmpty()) {
                    throw new \DomainException('Las líneas del control ya no existen, actualice la página');
                }

                $totalesPorLinea = $this->totalesFirmasLineas($lineas->pluck('id')->all());
                $firmas = [];

                foreach ($lineas as $linea) {
                    $totales = $totalesPorLinea[$linea->id];
                    $base = $this->baseProcesoPintura($linea, $totales, $id_proceso);
                    $pendiente = $base - $totales[$id_proceso];

                    // Sin pendiente no hay nada que firmar: la línea ya la cerró otro
                    // usuario o el proceso anterior todavía no le ha entregado nada.
                    if ($pendiente <= 0.0001) {
                        $omitidas++;
                        continue;
                    }

                    $firmas[] = [
                        'id_control_pintura_line' => $linea->id,
                        'fecha' => date('Y-m-d'),
                        'id_proceso' => $id_proceso,
                        'cantidad_recibida' => $pendiente,
                        'observacion' => $observacion,
                        'id_usuario_crea' => $userId,
                        'id_usuario_modifica' => $userId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];

                    $totales[$id_proceso] += $pendiente;
                    $this->aplicarEstadosLinea($linea, $totales, $id_proceso);
                    $linea->id_usuario_modifica = $userId;
                    $linea->updated_at = $now;
                    $linea->save();
                    $guardadas++;

                    $estados[] = [
                        'id_control_pintura_line' => $linea->id,
                        'estado_recibe_pintura' => $linea->estado_recibe_pintura,
                        'estado_pintura' => $linea->estado_pintura,
                        'estado_almacen' => $linea->estado_almacen,
                        'total_recibe_pintura' => $totales[1],
                        'total_entregado_pintura' => $totales[2],
                        'total_entregado_almacen' => $totales[3],
                    ];
                }

                // Un solo insert para todas las firmas del lote.
                if (count($firmas) > 0) {
                    DB::table('control_pinturas_lines_firmas')->insert($firmas);
                }

                $this->sincronizarEstadoControlPintura($control_pintura, $userId, $now);
                $estado_control_pintura = (int) $control_pintura->estado;
            });

            if ($guardadas == 0) {
                $mensaje = [
                    "Titulo"=>"Sin cambios",
                    "Respuesta"=>"Las líneas seleccionadas ya no tenían cantidades pendientes",
                    "Tipo"=>"warning",
                    "estados"=>$estados,
                    "estado_control_pintura"=>$estado_control_pintura,
                    "guardadas"=>$guardadas,
                    "omitidas"=>$omitidas,
                ];
            } else {
                $mensaje = [
                    "Titulo"=>"Éxito",
                    "Respuesta"=>"Se guardaron {$guardadas} líneas correctamente",
                    "Tipo"=>"success",
                    "estados"=>$estados,
                    "estado_control_pintura"=>$estado_control_pintura,
                    "guardadas"=>$guardadas,
                    "omitidas"=>$omitidas,
                ];
            }
        } catch (\DomainException $e) {
            // Reglas del flujo: el mensaje se muestra tal cual al usuario.
            $mensaje = ["Titulo"=>"Error","Respuesta"=>$e->getMessage(),"Tipo"=>"error"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No guardo de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }

    /**
     * Bloquea el encabezado del control. Todos los guardados —el individual y el del
     * lote— lo toman antes que los de las líneas: ese orden serializa las peticiones
     * que tocan el mismo control y evita que puedan trabarse entre sí.
     */
    private function bloquearControlPintura($id_control_pintura)
    {
        $control_pintura = control_pintura::where('id', $id_control_pintura)
            ->lockForUpdate()
            ->first();
        if (!$control_pintura) {
            throw new \DomainException('El control de pintura ya no existe, actualice la página');
        }

        return $control_pintura;
    }

    /**
     * Escribe en la línea los estados que corresponden a sus totales.
     *
     * El proceso que se acaba de firmar siempre se escribe; los otros dos solo si ya
     * estaban iniciados o si quedan completados, para no convertir en 1 los estados que
     * siguen en NULL (sin iniciar), que es lo que distingue a una línea sin empezar.
     */
    private function aplicarEstadosLinea($control_pintura_line, array $totales, $id_proceso)
    {
        $nuevos = EstadosLineaPintura::calcular((float) $control_pintura_line->cantidad_alistada, $totales);
        foreach (EstadosLineaPintura::CAMPOS as $proceso => $campo) {
            if ($proceso == $id_proceso
                || EstadosLineaPintura::debeActualizar($control_pintura_line->{$campo}, $nuevos[$proceso])) {
                $control_pintura_line->{$campo} = $nuevos[$proceso];
            }
        }
    }

    /**
     * Totales de firmas por proceso para varias líneas, en una sola consulta.
     * Devuelve [id_linea => [1 => float, 2 => float, 3 => float]], con ceros para las
     * líneas que todavía no tienen ninguna firma.
     */
    private function totalesFirmasLineas(array $ids_lineas)
    {
        $filas = DB::table('control_pinturas_lines_firmas')
            ->whereIn('id_control_pintura_line', $ids_lineas)
            ->groupBy('id_control_pintura_line')
            ->select('id_control_pintura_line')
            ->selectRaw('SUM(CASE WHEN id_proceso = 1 THEN cantidad_recibida ELSE 0 END) as p1')
            ->selectRaw('SUM(CASE WHEN id_proceso = 2 THEN cantidad_recibida ELSE 0 END) as p2')
            ->selectRaw('SUM(CASE WHEN id_proceso = 3 THEN cantidad_recibida ELSE 0 END) as p3')
            ->get()
            ->keyBy('id_control_pintura_line');

        $totales = [];
        foreach ($ids_lineas as $id) {
            $fila = $filas->get($id);
            $totales[$id] = [
                1 => (float) ($fila->p1 ?? 0),
                2 => (float) ($fila->p2 ?? 0),
                3 => (float) ($fila->p3 ?? 0),
            ];
        }

        return $totales;
    }

    /**
     * Suma incremental de las firmas de una línea, agrupada por proceso.
     * cantidad_recibida es la cantidad de cada movimiento, por eso se acumula con SUM.
     */
    private function totalesFirmasLinea($id_control_pintura_line)
    {
        $totales = DB::table('control_pinturas_lines_firmas')
            ->where('id_control_pintura_line', $id_control_pintura_line)
            ->selectRaw('SUM(CASE WHEN id_proceso = 1 THEN cantidad_recibida ELSE 0 END) as p1')
            ->selectRaw('SUM(CASE WHEN id_proceso = 2 THEN cantidad_recibida ELSE 0 END) as p2')
            ->selectRaw('SUM(CASE WHEN id_proceso = 3 THEN cantidad_recibida ELSE 0 END) as p3')
            ->first();

        return [
            1 => (float) ($totales->p1 ?? 0),
            2 => (float) ($totales->p2 ?? 0),
            3 => (float) ($totales->p3 ?? 0),
        ];
    }

    /**
     * Cantidad contra la que se cierra cada proceso, siguiendo la cascada del flujo.
     */
    private function baseProcesoPintura($control_pintura_line, array $totales, $id_proceso)
    {
        return EstadosLineaPintura::base((float) $control_pintura_line->cantidad_alistada, $totales, (int) $id_proceso);
    }

    /**
     * Mueve el encabezado: 1 -> 2 al primer movimiento, 2 -> 3 cuando todas las líneas
     * tienen los tres procesos completos. No toca controles anulados (0) ni borradores (4).
     *
     * Recibe el encabezado ya bloqueado por bloquearControlPintura y cuenta las líneas
     * pendientes con sharedLock a propósito: MySQL trabaja en REPEATABLE READ y una
     * lectura normal devolvería el snapshot del inicio de la transacción, sin las líneas
     * que otra petición acabó de cerrar, con lo que el control nunca llegaría a 3. Como
     * todo guardado toma antes el bloqueo del encabezado, aquí nadie más tiene líneas de
     * este control tomadas y la lectura bloqueante no espera a nadie.
     */
    private function sincronizarEstadoControlPintura($control_pintura, $userId, $now)
    {
        if (!$control_pintura) {
            return;
        }

        $pendientes = control_pintura_lines::where('id_control_pintura', $control_pintura->id)
            ->where(function ($query) {
                $query->where('estado_recibe_pintura', '!=', 2)->orWhereNull('estado_recibe_pintura')
                    ->orWhere('estado_pintura', '!=', 2)->orWhereNull('estado_pintura')
                    ->orWhere('estado_almacen', '!=', 2)->orWhereNull('estado_almacen');
            })
            ->sharedLock()
            ->count();

        // Se llega aquí siempre después de registrar una firma, por eso hay movimientos.
        $control_pintura->estado = EstadosLineaPintura::estadoEncabezado(
            (int) $control_pintura->estado,
            $pendientes,
            true
        );

        $control_pintura->id_usuario_modifica = $userId;
        $control_pintura->updated_at = $now;
        $control_pintura->save();
    }
    public function MostrarControlPintura(){
        $datos = json_decode($_POST['data']);
        $control_pintura_lines = [];
        try {
            // Subquery agregada una sola vez: reemplaza las 3 subconsultas correlacionadas.
            $firmasSub = DB::table('control_pinturas_lines_firmas')
                ->select(
                    'id_control_pintura_line',
                    DB::raw('SUM(CASE WHEN id_proceso = 1 THEN cantidad_recibida ELSE 0 END) as total_recibe_pintura'),
                    DB::raw('SUM(CASE WHEN id_proceso = 2 THEN cantidad_recibida ELSE 0 END) as total_entregado_pintura'),
                    DB::raw('SUM(CASE WHEN id_proceso = 3 THEN cantidad_recibida ELSE 0 END) as total_entregado_almacen')
                )
                ->groupBy('id_control_pintura_line');

            $control_pintura_lines = DB::table('control_pintura_lines')
                ->join('control_pintura', 'control_pintura_lines.id_control_pintura', '=', 'control_pintura.id')
                ->join('radicaciones', 'control_pintura_lines.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->join('requerimiento_aluminio_perfiles', 'control_pintura_lines.id_requerimiento_aluminio_perfil', '=', 'requerimiento_aluminio_perfiles.id')
                ->leftJoin('acabados', 'control_pintura_lines.id_acabado_inicial', '=', 'acabados.id')
                ->leftJoinSub($firmasSub, 'firmas', 'firmas.id_control_pintura_line', '=', 'control_pintura_lines.id')
                ->select(
                    'control_pintura_lines.*',
                    'requerimiento_aluminio_perfiles.codigo as referencia_perfil',
                    'requerimiento_aluminio_perfiles.serie as sistema',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'radicaciones.id as id_radicado',
                    'acabados.tratamiento_fppro as acabado_inicial',
                    DB::raw('COALESCE(firmas.total_recibe_pintura, 0) as total_recibe_pintura'),
                    DB::raw('COALESCE(firmas.total_entregado_pintura, 0) as total_entregado_pintura'),
                    DB::raw('COALESCE(firmas.total_entregado_almacen, 0) as total_entregado_almacen')
                )
                ->where('control_pintura_lines.id_control_pintura', $datos->id_control_pintura)
                ->groupBy('control_pintura_lines.id')
                ->get();

            // Obtener referencias solo si algún registro tiene id_requerimiento_aluminio_perfil = 286
            $referencias_perfiles = [];
            if ($control_pintura_lines->contains('id_requerimiento_aluminio_perfil', 286)) {
                $referencias_perfiles = DB::table('requerimiento_aluminio_perfiles')
                    ->select('id', 'codigo')
                    ->orderByRaw("CASE WHEN id = 286 THEN 0 ELSE 1 END") // Prioriza el ID 286
                    ->orderBy('codigo') // Ordena alfabéticamente después del ID 286
                    ->get()
                    ->toArray();
            }

            // Asignar referencias solo a los registros con id_requerimiento_aluminio_perfil = 286
            $control_pintura_lines->transform(function ($item) use ($referencias_perfiles) {
                $item->referencias_perfiles = ($item->id_requerimiento_aluminio_perfil == 286) ? $referencias_perfiles : null;
                $item->seleccionado = false; // Campo adicional por defecto
                return $item;
            });


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo de manera correcta","Tipo"=>"success","control_pintura_lines"=>$control_pintura_lines];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No listo de manera correcta","Tipo"=>"error","control_pintura_lines"=>[]];
        }
        return json_encode($mensaje);
    }
    public function EliminarControlPintura(){
        $datos = json_decode($_POST['data']);
        try {
            // actualizar el estado del registro principal en control_pintura
            $control_pintura = control_pintura::find($datos->id_control_pintura);
            $control_pintura->estado = 0;
            $control_pintura->id_usuario_modifica = auth()->user()->id;
            $control_pintura->updated_at = date('Y-m-d H:i:s');
            $control_pintura->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se elimino de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No elimino de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarRequerimientoAluminioPerfiles(){
        $requerimiento_aluminio_perfiles = [];
        try {
            $requerimiento_aluminio_perfiles = DB::table('requerimiento_aluminio_perfiles')
                                            ->join('requerimiento_aluminio', 'requerimiento_aluminio_perfiles.id', '=', 'requerimiento_aluminio.id_requerimiento_aluminio_perfil')
                                            ->select(
                                                'requerimiento_aluminio_perfiles.id',
                                                'requerimiento_aluminio_perfiles.codigo',
                                                DB::raw('GROUP_CONCAT(DISTINCT requerimiento_aluminio.id_radicado ORDER BY requerimiento_aluminio.id_radicado ASC) as id_radicados')
                                            )
                                            ->groupBy('requerimiento_aluminio_perfiles.id', 'requerimiento_aluminio_perfiles.codigo')
                                            ->get()
                                            ->map(function ($item) {
                                                $item->id_radicados = $item->id_radicados ? explode(',', $item->id_radicados) : [];
                                                return $item;
                                            });

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo de manera correcta","Tipo"=>"success","requerimiento_aluminio_perfiles"=>$requerimiento_aluminio_perfiles];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se listo de manera correcta","Tipo"=>"error","requerimiento_aluminio_perfiles"=>[]];
        }
        return json_encode($mensaje);
    }

    public function ImportarRequerimientoAluminio(Request $request)
    {
        DB::beginTransaction();
        try {
            $archivoExcel = $request->file('fileDato');
            if (!$archivoExcel) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró el archivo.',
                    'Tipo' => 'error'
                ], 400);
            }
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            $extension = $archivoExcel->getClientOriginalExtension();
            $tamañoEnBytes = $archivoExcel->getSize();
            $tamañoEnMegas = $tamañoEnBytes / 1048576;
            $nombreCompletoArchivo = $archivoExcel->getClientOriginalName();
            $nombreDelArchivo = pathinfo($nombreCompletoArchivo, \PATHINFO_FILENAME);
            $nombreDelArchivo = $this->quitarAcentos($nombreDelArchivo);

            $datos = Excel::toArray([], $archivoExcel);
            $filas = $datos[0];
            array_shift($filas); // quitar encabezado

            // Precargar radicaciones una sola vez (evita el full table scan con LIKE '%...'
            // que antes se ejecutaba fila por fila). El match por sufijo se resuelve en memoria.
            $radicaciones = DB::table('radicaciones')->select('id', 'consecutivo')->get();
            $pedidoCache = [];
            $resolverRadicado = function ($pedido) use ($radicaciones, &$pedidoCache) {
                if ($pedido === null || $pedido === '') {
                    return null;
                }
                if (array_key_exists($pedido, $pedidoCache)) {
                    return $pedidoCache[$pedido];
                }
                $match = $radicaciones->first(function ($r) use ($pedido) {
                    return str_ends_with((string) $r->consecutivo, (string) $pedido);
                });
                return $pedidoCache[$pedido] = ($match->id ?? null);
            };

            // Detectar todos los radicados del archivo
            $radicadoIds = [];
            foreach ($filas as $fila) {
                $pedidoCompleto = $fila[5] ?? null;
                $pedido = explode(' - ', $pedidoCompleto, 2)[0] ?? null;

                $idRadicado = $resolverRadicado($pedido);
                if ($idRadicado && !in_array($idRadicado, $radicadoIds)) {
                    $radicadoIds[] = $idRadicado;
                }
            }

            // Eliminar requerimientos anteriores
            if (!empty($radicadoIds)) {
                DB::table('requerimiento_aluminio')
                    ->whereIn('id_radicado', $radicadoIds)
                    ->delete();
            }

            // Insertar registro de actualización
            $id_actualizacion = DB::table('requerimiento_aluminio_actualizacion')->insertGetId([
                'fecha' => now(),
                'nombre' => $nombreDelArchivo,
                'extension' => strtolower($extension),
                'tamanomb' => round($tamañoEnMegas, 2),
                'id_usuario_crea'=> auth()->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Guardar archivo en carpeta con ID
            $rutaCarpeta = '/documentos/RequerimientoAluminioImports/RAI' . $id_actualizacion;
            if (!Storage::exists($rutaCarpeta)) {
                Storage::makeDirectory($rutaCarpeta);
            }
            $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
            $path = $archivoExcel->storeAs($rutaCarpeta, $compPic1);
            $urlArchivo = $hostWithProtocol . '/storage/' . $path;

            // Actualizar registro con la URL real
            DB::table('requerimiento_aluminio_actualizacion')
                ->where('id', $id_actualizacion)
                ->update(['url' => $urlArchivo]);

            // Precargar perfiles existentes una sola vez (evita 1 query por fila).
            $perfilesMap = DB::table('requerimiento_aluminio_perfiles')->get()->keyBy('codigo');

            // Insertar requerimientos
            $now = now();
            $userId = auth()->user()->id;
            $insertBatch = [];
            foreach ($filas as $fila) {
                $codigo = $fila[0];
                $descripcion = $fila[1];
                $alias = $fila[8];
                $serie = $fila[2];
                $pedidoCompleto = $fila[5];
                $cantidad = $fila[9];
                $cantidad_almacen = $fila[11];
                $cantidad_restante = $fila[13];
                $acabado = $fila[19];
                $longitud = $fila[20];

                $pedido = explode(' - ', $pedidoCompleto, 2)[0] ?? null;
                if (!$pedido || !$codigo) continue;

                $id_radicado = $resolverRadicado($pedido);
                if (!$id_radicado) continue;

                $perfil = $perfilesMap->get($codigo);
                if (!$perfil) {
                    $perfilId = DB::table('requerimiento_aluminio_perfiles')->insertGetId([
                        'codigo' => $codigo,
                        'descripcion' => $descripcion,
                        'alias' => $alias,
                        'serie' => $serie,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $perfil = (object) ['id' => $perfilId, 'codigo' => $codigo];
                    $perfilesMap->put($codigo, $perfil); // disponible para las filas siguientes
                }

                $insertBatch[] = [
                    'id_radicado' => $id_radicado,
                    'id_requerimiento_aluminio_perfil' => $perfil->id,
                    'acabado' => $acabado,
                    'cantidad' => $cantidad,
                    'cantidad_almacen' => $cantidad_almacen,
                    'cantidad_restante' => $cantidad_restante,
                    'longitud' => $longitud,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'id_usuario_crea' => $userId,
                    'origen' => 1,
                ];
            }

            // Inserción por lotes (en chunks para no exceder el límite de placeholders)
            foreach (array_chunk($insertBatch, 500) as $chunk) {
                DB::table('requerimiento_aluminio')->insert($chunk);
            }

            DB::commit();

            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Registros importados correctamente", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Error al importar los registros", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function ImportarPlano(Request $request)
    {
        try {
            $archivoExcel = $request->file('fileDato');

            if (!$archivoExcel) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró el archivo.',
                    'Tipo' => 'error'
                ], 400);
            }

            $rutaArchivo = $archivoExcel->getPathname();
            $zip = new ZipArchive;
            $estado = $zip->open($rutaArchivo);
            if ($zip->open($rutaArchivo) == TRUE) {
                $directorioTemporal = storage_path('app/temp_excel');
                // dd($directorioTemporal);
                Storage::deleteDirectory($directorioTemporal);
                Storage::makeDirectory($directorioTemporal);

                $zip->extractTo($directorioTemporal);
                $zip->close();

                // $imagenesGuardadas = [];
                // $rutaImagenes = "$directorioTemporal/xl/media/";

                // if (file_exists($rutaImagenes)) {
                //     $archivos = scandir($rutaImagenes);
                //     foreach ($archivos as $archivo) {
                //         if (preg_match('/\.(jpg|jpeg|png)$/', $archivo)) {
                //             $rutaImagen = 'temp/' . uniqid() . '.' . pathinfo($archivo, PATHINFO_EXTENSION);
                //             Storage::disk('public')->put($rutaImagen, file_get_contents("$rutaImagenes$archivo"));

                //             $imagenesGuardadas[] = [
                //                 'ruta' => asset('storage/' . $rutaImagen),
                //                 'nombre' => $archivo
                //             ];
                //         }
                //     }
                // }
            }

            dd($imagenesGuardadas);
            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Registros importados correctamente',
                'Imagenes' => $imagenesGuardadas,
                'Tipo' => 'success'
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al importar los registros: ' . $th->getMessage(),
                'Tipo' => 'error'
            ], 500);
        }
    }
    public function quitarAcentos($texto) {
        $acentos = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'ñ' => 'n', 'Ñ' => 'N','#' => ''
        ];
        return strtr($texto, $acentos);
    }
    public function ListarInformacionRequerimientosAluminio(){
        $datos = json_decode($_POST['data']);
        $ids = array_map(fn($item) => $item->id, $datos);
        try {
            $requerimiento_aluminio = DB::table('requerimiento_aluminio')
                ->select('requerimiento_aluminio.*',
                        'requerimiento_aluminio_perfiles.codigo as referencia_perfil',
                        'requerimiento_aluminio_perfiles.descripcion as descripcion_perfil',
                        'requerimiento_aluminio_perfiles.alias as alias_perfil',
                        'requerimiento_aluminio_perfiles.serie as serie_perfil',
                        'radicaciones.consecutivo as consecutivo_radicado',
                        'obras.nombre as nombre_obra',
                        'perfiles.kg as kg_perfil',
                        'perfiles.perimetro as perimetro_perfil',
                        'perfiles.codigo as alias_sap',
                        'acabados.codigo as codigo_acabado',
                        )
                ->leftjoin('requerimiento_aluminio_perfiles', 'requerimiento_aluminio.id_requerimiento_aluminio_perfil', '=', 'requerimiento_aluminio_perfiles.id')
                // ->leftjoin('requerimiento_aluminio_perfiles_planos', 'requerimiento_aluminio_perfiles.id', '=', 'requerimiento_aluminio_perfiles_planos.id_requerimiento_aluminio_perfil')
                ->leftjoin('radicaciones', 'radicaciones.id', '=', 'requerimiento_aluminio.id_radicado')
                ->leftjoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
                ->leftjoin('obras', 'obras.id', '=', 'contratos.idObra')
                ->leftjoin('perfiles', 'perfiles.referencia', '=', 'requerimiento_aluminio_perfiles.codigo')
                ->leftJoin('acabados', DB::raw('TRIM(requerimiento_aluminio.acabado)'), '=', 'acabados.tratamiento_fppro')
                ->whereIn('id_radicado', $ids)
                ->get();

            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se obtuvieron los datos correctamente", "Tipo" => "success", "requerimiento_aluminio" => $requerimiento_aluminio,];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Error al obtener los datos", "Tipo" => "error", "requerimiento_aluminio" => [],];
        }
        return json_encode($mensaje);
    }
    public function ObtenerDatosXReferenciaPerfil(){
        $datos = json_decode($_POST['data']);
        try {
            // Consulta con LEFT JOIN para perfiles
            $query = DB::table('requerimiento_aluminio_perfiles')
                ->leftJoin('perfiles', 'perfiles.referencia', '=', 'requerimiento_aluminio_perfiles.codigo')
                ->where('requerimiento_aluminio_perfiles.id', $datos->id_requerimiento_aluminio_perfil)
                ->select(
                    'perfiles.kg as kg_perfil',
                    'perfiles.perimetro as perimetro_perfil',
                    'perfiles.codigo as alias_sap',
                    'requerimiento_aluminio_perfiles.serie as serie_perfil'
                );

            $requerimiento_aluminio_perfiles = $query->first();

            // Buscar el acabado sin JOIN
            $codigo_acabado = "";
            if (!empty($datos->acabado_requerido)) {
            $acabado = DB::table('acabados')
                ->whereRaw("TRIM(tratamiento_fppro) LIKE ?", ["%" . trim($datos->acabado_requerido) . "%"])
                ->select('codigo')
                ->first();
            $codigo_acabado = $acabado->codigo ?? "";
            }

            // Agregar el código de acabado al resultado
            if ($requerimiento_aluminio_perfiles) {
                $requerimiento_aluminio_perfiles->codigo_acabado = $codigo_acabado;
            }


            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se obtuvieron los datos correctamente", "Tipo" => "success", "requerimiento_aluminio_perfiles" => $requerimiento_aluminio_perfiles,];
        } catch (\Throwable $th) {
            // dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Error al obtener los datos", "Tipo" => "error", "requerimiento_aluminio_perfiles" => [],];
        }
        return json_encode($mensaje);
    }
    public function GeneraExcelControlPinturaMultiple()
    {
        // Convertir los IDs de la consulta en un array
        $ids = explode(',', request()->query('ids'));
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0); // Eliminar la hoja vacía por defecto

        foreach ($ids as $id) {
            $control_pintura = DB::table('control_pintura_lines')
                ->join('control_pintura', 'control_pintura_lines.id_control_pintura', '=', 'control_pintura.id')
                ->join('radicaciones', 'control_pintura_lines.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->join('users', 'users.id', '=', 'control_pintura.id_usuario_crea')
                ->join('requerimiento_aluminio_perfiles', 'control_pintura_lines.id_requerimiento_aluminio_perfil', '=', 'requerimiento_aluminio_perfiles.id')
                ->leftJoin('acabados', 'control_pintura_lines.id_acabado_inicial', '=', 'acabados.id')
                ->select(
                    'control_pintura.fecha as fecha_control',
                    'control_pintura.hora as hora_control',
                    'control_pintura.consecutivo as consecutivo',
                    'users.name as nombre_elaboro',
                    'control_pintura_lines.codigo_orden',
                    'requerimiento_aluminio_perfiles.codigo as referencia_perfil',
                    'requerimiento_aluminio_perfiles.serie as sistema',
                    'control_pintura_lines.acabado_requerido',
                    'acabados.tratamiento_fppro as acabado_inicial',
                    'control_pintura_lines.medida',
                    'control_pintura_lines.cantidad_alistada',
                    'control_pintura_lines.metros_lineales',
                    'control_pintura_lines.m2_total',
                    'control_pintura_lines.kg_total',
                    'control_pintura_lines.codigo_sap',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                )
                ->where('control_pintura_lines.id_control_pintura', $id)
                ->get();
                // dd($control_pintura);
            if ($control_pintura->isEmpty()) {
                continue; // Si no hay datos, saltar al siguiente ID
            }

            // Extraer valores de cabecera
            $fecha_control = $control_pintura[0]->fecha_control;
            $hora_control = $control_pintura[0]->hora_control;
            $nombre_elaboro = $control_pintura[0]->nombre_elaboro;
            $codigo = $control_pintura[0]->consecutivo;
            $consecutivo = $control_pintura[0]->consecutivo;
            // dd($control_pintura);

            // Crear una hoja nueva
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle($consecutivo);

            $totalMedida = $control_pintura->sum('medida');
            $totalMedidaFormateado = number_format($totalMedida, 2, ',', '.');
            $totalCantidad= $control_pintura->sum('cantidad_alistada');
            $totalCantidadFormateado = number_format($totalCantidad, 2, ',', '.');
            $totalMetrosLineales = $control_pintura->sum('metros_lineales');
            $totalMetrosLinealesFormateado = number_format($totalMetrosLineales, 2, ',', '.');
            $totalM2Total = $control_pintura->sum(function ($item) {
                return (float) $item->m2_total;
            });
            $totalM2TotalFormateado = number_format($totalM2Total, 2, ',', '.');
            $totalKg = $control_pintura->sum(function ($item) {
                return (float) $item->kg_total ;
            });
            $totalKgFormateado = number_format($totalKg, 2, ',', '.');
            // $spreadsheet = new Spreadsheet();
            // $sheet = $spreadsheet->getActiveSheet();
            // Agregar un título en la primera fila
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('Ventanar Logo');
            $drawing->setPath(public_path('build/images/ventanar_logo_2.png')); // Ruta de la imagen en el servidor
            $drawing->setHeight(60); // Ajusta el tamaño si es necesario
            $drawing->setCoordinates('A1'); // Celda donde se insertará la imagen
            $drawing->setWorksheet($sheet);
            $sheet->mergeCells("A1:B1");
            $sheet->mergeCells("C1:M1");
            $sheet->mergeCells("A2:D2");
            $sheet->mergeCells("E2:G2");
            $sheet->mergeCells("H2:K2");
            $sheet->mergeCells("M2:N2");
            $sheet->mergeCells("A3:N3");
            $sheet->setCellValue(
                "C1",
                "CONTROL PINTURA  "
            );
            $sheet->getStyle("A1")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 16,
                ],
                "alignment" => [
                    "horizontal" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet
                ->getStyle("A1")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet
                ->getStyle("A1")
                ->getFill()
                ->getStartColor()
                ->setRGB("F2F2F2");
            $sheet
                ->getStyle("A1:N1")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );
            $sheet->getStyle("C1")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 16,
                ],
                "alignment" => [
                    "horizontal" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet
                ->getStyle("C1:N1")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet
                ->getStyle("C1:N1")
                ->getFill()
                ->getStartColor()
                ->setRGB("F2F2F2");
            $sheet
                ->getStyle("C1:N1")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );
            // Ajustar altura de la fila del título
            $sheet->getRowDimension("1")->setRowHeight(40);
            $sheet->setCellValue("N1", "CODIGO: F-DES-003\nVERSIÓN: 05\nFECHA: 15-11-2022");
            $sheet->getStyle("N1")->getAlignment()->setWrapText(true);
            $sheet->getStyle("N1")->getFont()->setBold(true)->setSize(9);
            $sheet->getStyle("N1")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            $sheet->setCellValue("A2", "FECHA: $fecha_control");
            $sheet->setCellValue("E2", "HORA: $hora_control");
            $sheet->setCellValue("H2", "ELABORÓ: $nombre_elaboro");
            $sheet->setCellValue("M2", "ORDEN: $codigo");

            $sheet->getStyle("A2")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 12,
                ],
                "alignment" => [
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
            $sheet->getStyle("E2")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 12,
                ],
                "alignment" => [
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
            $sheet->getStyle("H2")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 12,
                ],
                "alignment" => [
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
            $sheet->getStyle("M2")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 12,
                ],
                "alignment" => [
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);
            $sheet
            ->getStyle("A2:N2")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
            );
            $sheet->getRowDimension("2")->setRowHeight(20);

            $sheet->setCellValue(
                "A3",
                "MATERIAL A PROCESAR"
            );

            $sheet->getStyle("A3")->applyFromArray([
                "font" => [
                    "bold" => true,
                    "size" => 12,
                ],
                "alignment" => [
                    "horizontal" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    "vertical" =>
                        \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet
                ->getStyle("A3")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet
                ->getStyle("A3")
                ->getFill()
                ->getStartColor()
                ->setRGB("F2F2F2");
            $sheet
                ->getStyle("A3:N3")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );
            // Ajustar altura de la fila del título
            $sheet->getRowDimension("3")->setRowHeight(25);

            // Establecer los encabezados
            $sheet->setCellValue("A4", "Codigo Orden");
            $sheet->setCellValue("B4", "Radicado");
            $sheet->setCellValue("C4", "Obra");
            $sheet->setCellValue("D4", "Referencia");
            $sheet->setCellValue("E4", "Sistema");
            $sheet->setCellValue("F4", "Acabado Inicial");
            $sheet->setCellValue("G4", "Acabado Requerido");
            $sheet->setCellValue("H4", "Medida (Mm)");
            $sheet->setCellValue("I4", "Cantidad");
            $sheet->setCellValue("J4", "Metros Lineales");
            $sheet->setCellValue("K4", "M2 Total");
            $sheet->setCellValue("L4", "Kg Total");
            $sheet->setCellValue("M4", "Codigo SAP");
            $sheet->setCellValue("N4", "Observaciones");

            $sheet->getColumnDimension("A")->setWidth(20);
            $sheet->getColumnDimension("B")->setWidth(20);
            $sheet->getColumnDimension("C")->setWidth(35);
            $sheet->getColumnDimension("D")->setWidth(15);
            $sheet->getColumnDimension("E")->setWidth(15);
            $sheet->getColumnDimension("F")->setWidth(20);
            $sheet->getColumnDimension("G")->setWidth(30);
            $sheet->getColumnDimension("H")->setWidth(20);
            $sheet->getColumnDimension("I")->setWidth(15);
            $sheet->getColumnDimension("J")->setWidth(20);
            $sheet->getColumnDimension("K")->setWidth(15);
            $sheet->getColumnDimension("L")->setWidth(15);
            $sheet->getColumnDimension("M")->setWidth(20);
            $sheet->getColumnDimension("N")->setWidth(65);

            $sheet
                ->getStyle("A4:N4")
                ->getFont()
                ->setBold(true);
            $sheet
                ->getStyle("A4:N4")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()
                ->setRGB("CCFFCC");
            $sheet
                ->getStyle("A4:N4")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );
            $sheet->getRowDimension(4)->setRowHeight(15);
            $row = 5;
            $index =0;
            $valorEscrito = false;
            foreach ($control_pintura as $dato) {
                $sheet->setCellValue("A" . $row, $dato->codigo_orden);
                $sheet->setCellValue("B" . $row, $dato->consecutivo_radicado);
                $sheet->setCellValue("C" . $row, $dato->nombre_obra);
                $sheet->setCellValue("D" . $row, $dato->referencia_perfil);
                $sheet->setCellValue("E" . $row, $dato->sistema);
                $sheet->setCellValue("F" . $row, $dato->acabado_inicial);
                $sheet->setCellValue("G" . $row, $dato->acabado_requerido);
                $sheet->setCellValue("H" . $row, $dato->medida);
                $sheet->setCellValue("I" . $row, $dato->cantidad_alistada);
                $sheet->setCellValue("J" . $row, $dato->metros_lineales);
                $sheet->setCellValue("K" . $row, $dato->m2_total);
                $sheet->setCellValue("L" . $row, $dato->kg_total);
                $sheet->setCellValueExplicit("M" . $row, $dato->codigo_sap, DataType::TYPE_STRING);
                if (!$valorEscrito) { // Solo escribir si aún no se ha escrito
                    $sheet->setCellValue("N" . $row, "Orden: $codigo/ Radicado: $dato->consecutivo_radicado / Obra: $dato->nombre_obra");
                    $valorEscrito = true; // Marcar como escrito
                }
                // Aplicar bordes y alineación
                foreach (["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N"] as $col) {
                    $sheet->getStyle($col . $row)->getBorders()->getAllBorders()
                        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $sheet->getStyle($col . $row)->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                }
                // Colorear filas alternadas
                if ($index % 2 == 0) {
                    $sheet->getStyle("A" . $row . ":N" . $row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB("F2F2F2");
                } else {
                    $sheet->getStyle("A" . $row . ":N" . $row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB("FFFFFF");
                }

                $row++;
                $index++;
            }

            // Agregar la fila final con datos en H, I, K, L, M
            $sheet->setCellValue("G" . $row, "TOTAL");
            $sheet->setCellValue("H" . $row, $totalMedidaFormateado); // Cambia con el valor deseado
            $sheet->setCellValue("I" . $row, $totalCantidadFormateado);
            $sheet->setCellValue("J" . $row, $totalMetrosLinealesFormateado);
            $sheet->setCellValue("K" . $row, $totalM2TotalFormateado);
            $sheet->setCellValue("L" . $row, $totalKgFormateado);

            // Aplicar bordes y alineación solo en H, I, K, L, M
            foreach (["G","H", "I", "J", "K", "L"] as $col) {
                $sheet->getStyle($col . $row)->getBorders()->getAllBorders()
                ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->getStyle($col . $row)->getAlignment()
                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
            }

            // Aplicar color de fondo solo a H, I, K, L, M
            $sheet->getStyle("G" . $row . ":I" . $row)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB("D9EAD3");

            $sheet->getStyle("J" . $row . ":M" . $row)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB("D9EAD3");
        }
        $date = date('Y-m-d');
        // Guardar archivo y descargar
        $writer = new Xlsx($spreadsheet);
        $fileName = "control_pintura{$date}.xlsx";
        $filePath = storage_path("app/public/{$fileName}");
        $writer->save($filePath);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
    public function ListarDatosExportarControlCorte(){
        $datos = json_decode($_POST['data']);
        try {
            $idsRadicados = array_unique(array_map('intval', $datos->ids_radicados ?? []));

            // OPs activas del radicado (mismo criterio de actividad que el detalle de control corte, sin anuladas)
            $ordenes = DB::table('ordenes_produccion_radicados')
                ->whereIn('id_radicado', $idsRadicados)
                ->whereNotNull('orden_produccion')
                ->whereRaw("LOWER(TRIM(orden_produccion)) != 'sin definir'")
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->select('id', 'id_radicado', 'ids_cortadores')
                ->get();

            $cortadoresPorOrden = DB::table('ordenes_produccion_corte')
                ->whereIn('id_orden_produccion', $ordenes->pluck('id'))
                ->whereNotNull('ids_cortadores')
                ->select('id_orden_produccion', 'ids_cortadores')
                ->get()
                ->groupBy('id_orden_produccion');

            // Igual que MostrarControlCorte: los cortadores de los registros de corte, o en su defecto los asignados a la OP
            $idsCortadoresPorRadicado = [];
            foreach ($ordenes as $orden) {
                $registros = $cortadoresPorOrden[$orden->id] ?? collect();
                $raw = $registros->isNotEmpty() ? $registros->pluck('ids_cortadores')->implode(',') : $orden->ids_cortadores;
                $ids = array_filter(array_map('intval', explode(',', (string) $raw)));
                $idsCortadoresPorRadicado[$orden->id_radicado] = array_merge($idsCortadoresPorRadicado[$orden->id_radicado] ?? [], $ids);
            }

            $nombres = DB::table('users')
                ->whereIn('id', array_unique(array_merge([], ...array_values($idsCortadoresPorRadicado))))
                ->pluck('name', 'id');

            $cantidadPorRadicado = $ordenes->countBy('id_radicado');

            $datos_corte = [];
            foreach ($idsRadicados as $idRadicado) {
                $cortadores = collect(array_unique($idsCortadoresPorRadicado[$idRadicado] ?? []))
                    ->map(fn ($id) => $nombres[$id] ?? null)
                    ->filter()
                    ->sort()
                    ->implode(', ');

                $datos_corte[$idRadicado] = [
                    'cantidad_op' => $cantidadPorRadicado[$idRadicado] ?? 0,
                    'cortadores'  => $cortadores,
                ];
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listaron los datos de manera correcta","Tipo"=>"success","datos_corte"=>$datos_corte];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarFechaUltimaActualizacion(){
        try {
            $fecha_ultima_actualizacion = DB::table('requerimiento_aluminio_actualizacion')
                ->orderBy('id', 'desc')
                ->value('fecha');
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se obtuvo la fecha correctamente", "Tipo" => "success", "fecha_ultima_actualizacion" => $fecha_ultima_actualizacion,];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Error al obtener la fecha", "Tipo" => "error", "fecha_ultima_actualizacion" => [],];
        }
        return json_encode($mensaje);
    }
    public function FiltrarOrdenesPintura(){
        $datos = json_decode($_POST['data']);
        $id_radicado = $datos->id_radicado ?? null;
        $consecutivo_radicado = strtolower(trim($datos->consecutivo_radicado ?? ''));
        $acabado_requerido = strtolower(trim($datos->acabado_requerido ?? ''));
        $tipoUser = Auth::user()->roles->first()->name;
        try {
            $control_pintura_agrupado = DB::table('control_pintura')
                ->join('control_pintura_lines', 'control_pintura.id', '=', 'control_pintura_lines.id_control_pintura')
                ->join('radicaciones', 'control_pintura_lines.id_radicado', '=', 'radicaciones.id')
                ->leftJoin('users as uc', 'control_pintura.id_usuario_crea', '=', 'uc.id')
                ->select(
                    'control_pintura.id',
                    'control_pintura.consecutivo',
                    'control_pintura.fecha',
                    'control_pintura.hora',
                    'control_pintura.estado',
                    'uc.name as nombre_elaboro',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_pintura_lines.acabado_requerido',
                    'control_pintura_lines.id_radicado'
                )
                ->where('control_pintura.estado', '!=', 0)
                ->when(in_array($tipoUser, ['supervisor_pintura', 'pintura']), function ($query) {
                    return $query->where('control_pintura.estado', '!=', 4);
                })
                ->when($id_radicado && $id_radicado != 'todos', function ($query) use ($id_radicado) {
                    return $query->where('control_pintura_lines.id_radicado', $id_radicado);
                })
                ->when($consecutivo_radicado != '', function ($query) use ($consecutivo_radicado) {
                    return $query->whereRaw('LOWER(TRIM(radicaciones.consecutivo)) LIKE ?', ["%$consecutivo_radicado%"]);
                })
                ->when($acabado_requerido != 'todos', function ($query) use ($acabado_requerido) {
                    return $query->whereRaw('LOWER(TRIM(control_pintura_lines.acabado_requerido)) LIKE ?', ["%$acabado_requerido%"]);
                })
                ->orderBy('control_pintura.consecutivo', 'desc')
                ->get()
                // Agrupar por ID único de control_pintura
                ->unique('id')
                ->values()
                ->map(function ($item) use ($tipoUser) {
                    $item->check = false;

                    // Obtener radicados únicos asociados al control de pintura
                    $radicados = DB::table('control_pintura_lines')
                        ->where('id_control_pintura', $item->id)
                        ->whereNotNull('id_radicado')
                        ->pluck('id_radicado')
                        ->unique()
                        ->values();

                    if ($radicados->isEmpty()) {
                        $item->orden_corte = null;
                    } else {
                        $totalRadicados = $radicados->count();

                        $radicadosConOrdenCorte = DB::table('control_corte')
                            ->whereIn('id_radicado', $radicados)
                            // ->where('id_control_pintura', $item->id)
                            ->select('id_radicado')
                            ->distinct()
                            ->pluck('id_radicado')
                            ->unique()
                            ->count();

                        if ($radicadosConOrdenCorte === 0) {
                            $item->orden_corte = null;
                        } elseif ($radicadosConOrdenCorte < $totalRadicados) {
                            $item->orden_corte = 1;
                        } else {
                            $item->orden_corte = 2;
                        }
                    }

                    // Verificación de estado para usuarios supervisores/pintores
                    if (in_array($tipoUser, ['supervisor_pintura', 'pintura'])) {
                        $todosSonEstado2 = !DB::table('control_pintura_lines')
                            ->where('id_control_pintura', $item->id)
                            ->where(function ($query) {
                                $query->where('estado_pintura', '!=', 2)
                                    ->orWhereNull('estado_pintura');
                            })
                            ->exists();

                        if ($todosSonEstado2) {
                            $item->estado = 3;
                        }
                    }

                    return $item;
                });


            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se obtuvieron los datos correctamente", "Tipo" => "success", "control_pintura_agrupado" => $control_pintura_agrupado];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se filtro correctamente","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ObtenerDatosInicialesOrdenCorte(){
        $ordenes_pintura = [];
        $radicados = [];
        try {
            $ordenes_pintura = $this->obtenerOrdenesPinturaParaOrdenCorte();
            $radicados = $this->obtenerRadicadosParaOrdenCorte();

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se obtuvieron los datos correctamente",
                "Tipo" => "success",
                "ordenes_pintura" => $ordenes_pintura,
                "radicados" => $radicados
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al obtener los datos",
                "Tipo" => "error",
                "ordenes_pintura" => [],
                "radicados" => []
            ];
        }

        return json_encode($mensaje);
    }

    /**
     * Órdenes de pintura con radicados elegibles para corte (sin JSON_ARRAYAGG ni joinSub).
     */
    private function obtenerOrdenesPinturaParaOrdenCorte()
    {
        $radicadosValidos = DB::table('control_pintura_lines as cpl')
            ->join('radicaciones as r', 'cpl.id_radicado', '=', 'r.id')
            ->join('contratos as ct', 'r.idContrato', '=', 'ct.id')
            ->join('obras as o', 'ct.idObra', '=', 'o.id')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('control_corte as cc')
                    ->whereColumn('cc.id_radicado', 'cpl.id_radicado');
            })
            ->select(
                'r.id as id_radicado',
                'r.consecutivo as consecutivo_radicado',
                'o.nombre as nombre_obra',
                'cpl.id_control_pintura'
            )
            ->get();

        if ($radicadosValidos->isEmpty()) {
            return collect();
        }

        $idsControlPintura = $radicadosValidos
            ->pluck('id_control_pintura')
            ->unique()
            ->values()
            ->all();

        $ordenesBase = DB::table('control_pintura as cp')
            ->leftJoin('users as uc', 'cp.id_usuario_crea', '=', 'uc.id')
            ->whereIn('cp.id', $idsControlPintura)
            ->whereNotIn('cp.estado', [0, 4])
            ->select(
                'cp.id',
                'cp.consecutivo',
                'cp.fecha',
                'uc.name as nombre_elaboro'
            )
            ->orderBy('cp.consecutivo', 'desc')
            ->get()
            ->keyBy('id');

        $radicadosPorOrden = $radicadosValidos->groupBy('id_control_pintura');

        return $ordenesBase->map(function ($orden) use ($radicadosPorOrden) {
            $radicados = ($radicadosPorOrden->get($orden->id) ?? collect())
                ->unique('id_radicado')
                ->map(function ($radicado) {
                    return [
                        'id' => $radicado->id_radicado,
                        'consecutivo' => $radicado->consecutivo_radicado,
                        'nombre_obra' => $radicado->nombre_obra,
                        'id_control_pintura' => $radicado->id_control_pintura,
                        'seleccionado' => false,
                    ];
                })
                ->values()
                ->all();

            if (empty($radicados)) {
                return null;
            }

            $orden->radicados = $radicados;
            $orden->todos_seleccionados = false;

            return $orden;
        })->filter()->values();
    }

    /**
     * Radicados con OPR válida, sin orden de corte, usando EXISTS en lugar de JOINs que multiplican filas.
     */
    private function obtenerRadicadosParaOrdenCorte()
    {
        return DB::table('radicaciones as r')
            ->join('contratos as ct', 'r.idContrato', '=', 'ct.id')
            ->join('obras as o', 'ct.idObra', '=', 'o.id')
            ->whereIn('r.estado', [4, 9, 11])
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('ordenes_produccion_radicados as opr')
                    ->whereColumn('opr.id_radicado', 'r.id')
                    ->whereNotNull('opr.orden_produccion')
                    ->where('opr.estado', '!=', 3)
                    ->where('opr.actividad', '!=', 0);
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('control_corte as cc')
                    ->whereColumn('cc.id_radicado', 'r.id');
            })
            ->where(function ($query) {
                $query->whereNotExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('control_pintura_lines as cpl')
                        ->whereColumn('cpl.id_radicado', 'r.id');
                })->orWhereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('control_pintura_lines as cpl')
                        ->join('control_pintura as cp', 'cp.id', '=', 'cpl.id_control_pintura')
                        ->whereColumn('cpl.id_radicado', 'r.id')
                        ->whereNotIn('cp.estado', [0, 4]);
                });
            })
            ->select(
                'r.id as id_radicado',
                'r.consecutivo as consecutivo_radicado',
                'o.nombre as nombre_obra',
                DB::raw('EXISTS(
                    SELECT 1
                    FROM control_pintura_lines cpl2
                    INNER JOIN control_pintura cp2 ON cp2.id = cpl2.id_control_pintura
                    WHERE cpl2.id_radicado = r.id AND cp2.estado NOT IN (0, 4)
                ) as existeOrdenPintura')
            )
            ->orderBy('r.consecutivo', 'asc')
            ->get()
            ->map(function ($radicado) {
                $radicado->existeOrdenPintura = (bool) $radicado->existeOrdenPintura;
                $radicado->seleccionado = false;
                return $radicado;
            })
            ->values();
    }
}
