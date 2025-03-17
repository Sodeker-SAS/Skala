<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\control_pintura;
use App\Models\control_pintura_lines;
use App\Models\control_pinturas_lines_firmas;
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
            dd($th);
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
                ->where('radicaciones.estado', 9)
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
            dd($th);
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
            dd($th);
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
            $control_pintura = control_pintura::orderBy('id', 'desc')->where('estado','!=',0)->first();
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

            foreach ($datos->control_pintura_lines as $lines) {
                $control_pintura_line = new control_pintura_lines();
                $control_pintura_line->id_control_pintura =  $control_pintura->id;
                $control_pintura_line->id_radicado = $lines->id_radicado;
                $control_pintura_line->codigo_orden = $lines->codigo_orden;
                $control_pintura_line->id_requerimiento_aluminio_perfil= $lines->id_requerimiento_aluminio_perfil;
                $control_pintura_line->acabado_requerido = $lines->acabado_requerido;
                $control_pintura_line->id_acabado_inicial = $lines->id_acabado_inicial;
                $control_pintura_line->medida = $lines->medida;
                $control_pintura_line->cantidad_alistada = $lines->cantidad_alistada;
                $control_pintura_line->metros_lineales = $lines->metros_lineales;
                $control_pintura_line->m2_total = $lines->m2_total;
                $control_pintura_line->kg_total = $lines->kg_total;
                $control_pintura_line->observaciones = $lines->observaciones;
                $control_pintura_line->codigo_sap = $lines->codigo_sap;
                $control_pintura_line->observaciones_sap = $lines->observaciones_sap;
                $control_pintura_line->kg = $lines->kg;
                $control_pintura_line->perimetro = $lines->perimetro;
                $control_pintura_line->longitud = $lines->longitud;
                $control_pintura_line->alias_sap = $lines->alias_sap;
                $control_pintura_line->codigo_acabado = $lines->codigo_acabado;
                $control_pintura_line->estado_recibe_pintura = $lines->estado_recibe_pintura;
                $control_pintura_line->estado_pintura = $lines->estado_pintura;
                $control_pintura_line->estado_almacen = $lines->estado_almacen;
                $control_pintura_line->id_usuario_crea = auth()->user()->id;
                $control_pintura_line->id_usuario_modifica = auth()->user()->id;
                $control_pintura_line->created_at = date('Y-m-d H:i:s');
                $control_pintura_line->updated_at = date('Y-m-d H:i:s');
                $control_pintura_line->save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el control de pintura de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se guardo el control de pintura de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ActualizarControlPintura(){
        $datos = json_decode($_POST['data']);
        try {
            // dd($datos);
            //eliminar el registro anteriores
            control_pintura_lines::where('id_control_pintura', $datos->id_control_pintura)->delete();
            foreach ($datos->control_pintura_lines as $lines) {
                $control_pintura_line = new control_pintura_lines();
                $control_pintura_line->id_control_pintura = $datos->id_control_pintura;
                $control_pintura_line->id_radicado = $lines->id_radicado;
                $control_pintura_line->codigo_orden = $lines->codigo_orden;
                $control_pintura_line->id_requerimiento_aluminio_perfil= $lines->id_requerimiento_aluminio_perfil;
                $control_pintura_line->acabado_requerido = $lines->acabado_requerido;
                $control_pintura_line->id_acabado_inicial = $lines->id_acabado_inicial;
                $control_pintura_line->medida = $lines->medida;
                $control_pintura_line->cantidad_alistada = $lines->cantidad_alistada;
                $control_pintura_line->metros_lineales = $lines->metros_lineales;
                $control_pintura_line->m2_total = $lines->m2_total;
                $control_pintura_line->kg_total = $lines->kg_total;
                $control_pintura_line->observaciones = $lines->observaciones;
                $control_pintura_line->codigo_sap = $lines->codigo_sap;
                $control_pintura_line->observaciones_sap = $lines->observaciones_sap;
                $control_pintura_line->kg = $lines->kg;
                $control_pintura_line->perimetro = $lines->perimetro;
                $control_pintura_line->longitud = $lines->longitud;
                $control_pintura_line->alias_sap = $lines->alias_sap;
                $control_pintura_line->codigo_acabado = $lines->codigo_acabado;
                $control_pintura_line->estado_recibe_pintura = $lines->estado_recibe_pintura;
                $control_pintura_line->estado_pintura = $lines->estado_pintura;
                $control_pintura_line->estado_almacen = $lines->estado_almacen;
                $control_pintura_line->id_usuario_crea = auth()->user()->id;
                $control_pintura_line->id_usuario_modifica = auth()->user()->id;
                $control_pintura_line->created_at = date('Y-m-d H:i:s');
                $control_pintura_line->updated_at = date('Y-m-d H:i:s');
                $control_pintura_line->save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el control de pintura de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se guardo el control de pintura de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarControlPinturaAgrupado(){
        $control_pintura_agrupado = [];
        $tipoUser = Auth::user()->roles->first()->name;
        try {
                // $control_pintura_agrupado = DB::table('control_pintura')
                //     ->join('control_pintura_lines', 'control_pintura.id', '=', 'control_pintura_lines.id_control_pintura')
                //     ->join('users as uc', 'control_pintura.id_usuario_crea', '=', 'uc.id')
                //     ->select(
                //         'control_pintura.id',
                //         'control_pintura.consecutivo',
                //         'control_pintura.fecha',
                //         'control_pintura.hora',
                //         'control_pintura.estado',
                //         'uc.name as nombre_elaboro'
                //     )
                //     ->where('control_pintura.estado', '!=', 0)
                //     ->distinct()
                //     ->orderBy('control_pintura.consecutivo', 'desc')
                //     ->get()
                //     ->map(function ($item) use ($tipoUser) {
                //         $item->check = false; // Agrega el campo check con valor false
                //         if (in_array($tipoUser, ['supervisor_pintura', 'pintura'])) {
                //             // Verificar si todos los registros en control_pintura_lines para este control tienen estado_pintura = 2
                //             $todosSonEstado2 = DB::table('control_pintura_lines')
                //                 ->where('id_control_pintura', $item->id)
                //                 ->where(function ($query) {
                //                     $query->where('estado_pintura', '!=', 2)
                //                         ->orWhereNull('estado_pintura');
                //                 })
                //                 ->doesntExist(); // Retorna true si NO existen registros con estado_pintura diferente de 2
                //             if ($todosSonEstado2) {
                //                 $item->estado = 3; // Si todos tienen estado_pintura = 2, cambiar estado a 3
                //             }
                //         }

                //         return $item;
                //     });
                $control_pintura_agrupado = DB::table('control_pintura')
                    ->join('control_pintura_lines', 'control_pintura.id', '=', 'control_pintura_lines.id_control_pintura')
                    ->join('users as uc', 'control_pintura.id_usuario_crea', '=', 'uc.id')
                    ->select(
                        'control_pintura.id',
                        'control_pintura.consecutivo',
                        'control_pintura.fecha',
                        'control_pintura.hora',
                        'control_pintura.estado',
                        'uc.name as nombre_elaboro'
                    )
                    ->where('control_pintura.estado', '!=', 0)
                    ->when($tipoUser !== 'admin', function ($query) {
                        return $query->where('control_pintura.estado', '!=', 4);
                    })
                    ->distinct()
                    ->orderBy('control_pintura.consecutivo', 'desc')
                    ->get()
                    ->map(function ($item) use ($tipoUser) {
                        $item->check = false; // Agrega el campo check con valor false
                        if (in_array($tipoUser, ['supervisor_pintura', 'pintura'])) {
                            // Verificar si todos los registros en control_pintura_lines para este control tienen estado_pintura = 2
                            $todosSonEstado2 = !DB::table('control_pintura_lines')
                                ->where('id_control_pintura', $item->id)
                                ->where(function ($query) {
                                    $query->where('estado_pintura', '!=', 2)
                                        ->orWhereNull('estado_pintura');
                                })
                                ->exists(); // Retorna true si NO existen registros con estado_pintura diferente de 2

                            if ($todosSonEstado2) {
                                $item->estado = 3; // Si todos tienen estado_pintura = 2, cambiar estado a 3
                            }
                        }

                        return $item;
                    });


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo el control de pintura de manera correcta","Tipo"=>"success","control_pintura_agrupado"=>$control_pintura_agrupado];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se listo el control de pintura de manera correcta","Tipo"=>"error","control_pintura_agrupado"=>$control_pintura_agrupado];
        }
        return json_encode($mensaje);
    }
    public function ListarControlPinturaDetallado(){
        try {
            $control_pintura_detallado = DB::table('control_pintura_lines')
                                        ->join('control_pintura', 'control_pintura_lines.id_control_pintura', '=', 'control_pintura.id')
                                        ->join('radicaciones', 'control_pintura_lines.id_radicado', '=', 'radicaciones.id')
                                        ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                                        ->join('obras', 'contratos.idObra', '=', 'obras.id')
                                        ->join('requerimiento_aluminio_perfiles', 'control_pintura_lines.id_requerimiento_aluminio_perfil', '=', 'requerimiento_aluminio_perfiles.id')
                                        ->leftJoin('acabados','control_pintura_lines.id_acabado_inicial','=','acabados.id')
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
                                            'control_pintura_lines.observaciones_sap',
                                            'control_pintura_lines.kg',
                                            'control_pintura_lines.perimetro',
                                            'control_pintura_lines.longitud',
                                            'obras.nombre as nombre_obra',
                                            'radicaciones.consecutivo as consecutivo_radicado',
                                            'control_pintura_lines.estado_recibe_pintura',
                                            'control_pintura_lines.estado_pintura',
                                            'control_pintura_lines.estado_almacen',
                                            DB::raw('(SELECT SUM(cantidad_recibida)
                                                    FROM control_pinturas_lines_firmas
                                                    WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
                                                        AND control_pinturas_lines_firmas.id_proceso = 1) as total_recibe_pintura'),
                                            DB::raw('(SELECT SUM(cantidad_recibida)
                                                    FROM control_pinturas_lines_firmas
                                                    WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
                                                        AND control_pinturas_lines_firmas.id_proceso = 2) as total_entregado_pintura'),
                                            DB::raw('(SELECT SUM(cantidad_recibida)
                                                    FROM control_pinturas_lines_firmas
                                                    WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
                                                        AND control_pinturas_lines_firmas.id_proceso = 3) as total_entregado_alamacen'),
                                        )
                                        ->where('control_pintura.estado','!=',0)
                                        ->get();


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo el control de pintura de manera correcta","Tipo"=>"success","control_pintura_detallado"=>$control_pintura_detallado];
        } catch (\Throwable $th) {
            dd($th);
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
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No listo de manera correcta","Tipo"=>"error","controles_pinturas_lines_firmas"=>$controles_pinturas_lines_firmas];
        }
        return json_encode($mensaje);
    }
    public function GuardarEntregaPerfil(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {
            $control_pinturas_lines_firmas = new control_pinturas_lines_firmas();
            $control_pinturas_lines_firmas->id_control_pintura_line = $datos->id_control_pintura_line;
            $control_pinturas_lines_firmas->fecha = date('Y-m-d');
            $control_pinturas_lines_firmas->id_proceso = $datos->id_proceso;
            $control_pinturas_lines_firmas->cantidad_recibida = $datos->cantidad_recibida;
            $control_pinturas_lines_firmas->observacion = $datos->observacion;
            $control_pinturas_lines_firmas->id_usuario_crea = auth()->user()->id;
            $control_pinturas_lines_firmas->id_usuario_modifica = auth()->user()->id;
            $control_pinturas_lines_firmas->created_at = date('Y-m-d H:i:s');
            $control_pinturas_lines_firmas->updated_at = date('Y-m-d H:i:s');
            $control_pinturas_lines_firmas->save();


            $control_pintura_line = control_pintura_lines::find($datos->id_control_pintura_line);
            if ($datos->id_proceso == 1) {
                $control_pintura_line->estado_recibe_pintura = $datos->estado;
            }else if($datos->id_proceso == 2){
                $control_pintura_line->estado_pintura = $datos->estado;
            }else{
                $control_pintura_line->estado_almacen = $datos->estado;
            }
            $control_pintura_line->id_usuario_modifica = auth()->user()->id;
            $control_pintura_line->updated_at = date('Y-m-d H:i:s');
            $control_pintura_line->save();
            $id_control_pintura = $control_pintura_line->id_control_pintura;

            $control_pintura_lines = control_pintura_lines::where('id_control_pintura', $id_control_pintura)->get();
            // Validar si todos los registros tienen estado_almacen en 2
            $all_almacen_valid = $control_pintura_lines->every(function ($line) {
                return $line->estado_almacen == 2 && $line->estado_pintura == 2;
            });
            $control_pintura = control_pintura::find($id_control_pintura);
            if ($control_pintura->estado == 1) {
                $control_pintura->estado = 2; // Cambiar el estado a 2 si todos cumplen con la condición de pintura
            }
            if ($all_almacen_valid) {
                $control_pintura->estado = 3; // Cambiar el estado a 3 si todos cumplen con la condición de almacén
            }
            $control_pintura->id_usuario_modifica = auth()->user()->id;
            $control_pintura->updated_at = date('Y-m-d H:i:s');
            $control_pintura->save();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No guardo de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlPintura(){
        $datos = json_decode($_POST['data']);
        $control_pintura_lines = [];
        try {
            $control_pintura_lines = DB::table('control_pintura_lines')
                                    ->join('control_pintura', 'control_pintura_lines.id_control_pintura', '=', 'control_pintura.id')
                                    ->join('radicaciones', 'control_pintura_lines.id_radicado', '=', 'radicaciones.id')
                                    ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                                    ->join('obras', 'contratos.idObra', '=', 'obras.id')
                                    ->join('requerimiento_aluminio_perfiles', 'control_pintura_lines.id_requerimiento_aluminio_perfil', '=', 'requerimiento_aluminio_perfiles.id')
                                    ->leftJoin('acabados', 'control_pintura_lines.id_acabado_inicial', '=', 'acabados.id')
                                    ->select(
                                        'control_pintura_lines.id',
                                        'control_pintura_lines.id_control_pintura',
                                        'control_pintura_lines.codigo_orden',
                                        'control_pintura_lines.id_requerimiento_aluminio_perfil',
                                        'requerimiento_aluminio_perfiles.codigo as referencia_perfil',
                                        'requerimiento_aluminio_perfiles.serie as sistema',
                                        'control_pintura_lines.acabado_requerido',
                                        'acabados.tratamiento_fppro as acabado_inicial',
                                        'control_pintura_lines.id_acabado_inicial',
                                        'control_pintura_lines.medida',
                                        'control_pintura_lines.cantidad_alistada',
                                        'control_pintura_lines.metros_lineales',
                                        'control_pintura_lines.m2_total',
                                        'control_pintura_lines.kg_total',
                                        'control_pintura_lines.observaciones',
                                        'control_pintura_lines.codigo_sap',
                                        'control_pintura_lines.observaciones_sap',
                                        'control_pintura_lines.kg',
                                        'control_pintura_lines.perimetro',
                                        'control_pintura_lines.longitud',
                                        'obras.nombre as nombre_obra',
                                        'radicaciones.consecutivo as consecutivo_radicado',
                                        'radicaciones.id as id_radicado',
                                        'control_pintura_lines.estado_recibe_pintura',
                                        'control_pintura_lines.estado_pintura',
                                        'control_pintura_lines.estado_almacen',
                                        'control_pintura_lines.codigo_acabado',
                                        'control_pintura_lines.alias_sap',
                                        DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0)
                                                FROM control_pinturas_lines_firmas
                                                WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
                                                    AND control_pinturas_lines_firmas.id_proceso = 1
                                                GROUP BY control_pinturas_lines_firmas.id_control_pintura_line) as total_recibe_pintura'),
                                        DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0)
                                                FROM control_pinturas_lines_firmas
                                                WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
                                                    AND control_pinturas_lines_firmas.id_proceso = 2
                                                GROUP BY control_pinturas_lines_firmas.id_control_pintura_line) as total_entregado_pintura'),
                                        DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0)
                                                FROM control_pinturas_lines_firmas
                                                WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
                                                    AND control_pinturas_lines_firmas.id_proceso = 3
                                                GROUP BY control_pinturas_lines_firmas.id_control_pintura_line) as total_entregado_almacen')
                                    )
                                    ->where('control_pintura_lines.id_control_pintura', $datos->id_control_pintura)
                                    ->groupBy('control_pintura_lines.id') // Agrupar por ID para evitar duplicados
                                    ->get();


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo de manera correcta","Tipo"=>"success","control_pintura_lines"=>$control_pintura_lines];
        } catch (\Throwable $th) {
            dd($th);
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
            dd($th);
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
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se listo de manera correcta","Tipo"=>"error","requerimiento_aluminio_perfiles"=>[]];
        }
        return json_encode($mensaje);
    }

    public function ImportarRequerimientoAluminio(Request $request)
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
            $datos = Excel::toArray([], $archivoExcel);
            $filas = $datos[0];
            array_shift($filas);

            // foreach ($filas as $fila) {
            //     $codigo = $fila[0];
            //     $descripcion = $fila[1];
            //     $alias = $fila[8];
            //     $serie = $fila[2];
            //     $pedidoCompleto = $fila[5];
            //     $cantidad = $fila[9];
            //     $cantidad_almacen = $fila[11];
            //     $cantidad_restante = $fila[13];
            //     $acabado = $fila[19];
            //     $longitud = $fila[20];

            //     $partes = explode(' - ', $pedidoCompleto, 2);
            //     $pedido = trim($partes[0]);

            //     // Verificar si el código ya existe en la base de datos
            //     $radicado = DB::table('radicaciones')
            //     ->select('id')
            //     ->where('consecutivo', 'LIKE', "%$pedido%")
            //     ->first();
            //     $id_radicado = $radicado->id ?? null;
            //     $existe = DB::table('requerimiento_aluminio_perfiles')
            //         ->where('codigo', $codigo)
            //         ->exists();

            //     if (!$existe) {
            //         // Si no existe, se inserta el nuevo registro
            //         DB::table('requerimiento_aluminio_perfiles')->insert([
            //             'codigo' => $codigo,
            //             'descripcion' => $descripcion,
            //             'alias' => $alias,
            //             'serie' => $serie,
            //         ]);
            //     }
            //     $perfil = DB::table('requerimiento_aluminio_perfiles')
            //     ->where('codigo', $codigo)
            //     ->first();
            //     $perfil = $perfil->id;

            //     $existe_radicado = DB::table('requerimiento_aluminio')
            //         ->where('id_radicado', $id_radicado)
            //         ->where('id_requerimiento_aluminio_perfil', $perfil)
            //         ->where('longitud', $longitud)
            //         ->exists();

            //         if (!$existe_radicado) {
            //             DB::table('requerimiento_aluminio')->insert([
            //                 'id_radicado' => $id_radicado,
            //                 'id_requerimiento_aluminio_perfil' => $perfil,
            //                 'cantidad' => $cantidad,
            //                 'cantidad_almacen' => $cantidad_almacen,
            //                 'cantidad_restante' => $cantidad_restante,
            //                 'acabado' => $acabado,
            //                 'longitud' => $longitud,
            //             ]);
            //         }
            // }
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

                $partes = explode(' - ', $pedidoCompleto, 2);
                $pedido = trim($partes[0]);

                // Verificar si el código ya existe en la base de datos
                $radicado = DB::table('radicaciones')
                    ->select('id')
                    ->where('consecutivo', 'LIKE', "%$pedido%")
                    ->first();

                // Si no se encuentra el radicado, se asigna NULL en lugar de generar error
                $id_radicado = $radicado->id ?? null;

                $existe = DB::table('requerimiento_aluminio_perfiles')
                    ->where('codigo', $codigo)
                    ->exists();

                if (!$existe) {
                    // Si no existe, se inserta el nuevo registro
                    DB::table('requerimiento_aluminio_perfiles')->insert([
                        'codigo' => $codigo,
                        'descripcion' => $descripcion,
                        'alias' => $alias,
                        'serie' => $serie,
                    ]);
                }
                $perfil = DB::table('requerimiento_aluminio_perfiles')
                    ->where('codigo', $codigo)
                    ->first();
                // Evita errores en caso de que no se haya encontrado un perfil
                $perfil = $perfil->id ?? null;

                // Si no se encontró el perfil, se omite la inserción
                if ($perfil !== null) {
                    $existe_radicado = DB::table('requerimiento_aluminio')
                        ->where('id_radicado', $id_radicado)
                        ->where('id_requerimiento_aluminio_perfil', $perfil)
                        ->where('longitud', $longitud)
                        ->exists();

                    if (!$existe_radicado) {
                        DB::table('requerimiento_aluminio')->insert([
                            'id_radicado' => $id_radicado,
                            'id_requerimiento_aluminio_perfil' => $perfil,
                            'cantidad' => $cantidad,
                            'cantidad_almacen' => $cantidad_almacen,
                            'cantidad_restante' => $cantidad_restante,
                            'acabado' => $acabado,
                            'longitud' => $longitud,
                        ]);
                    }
                }
            }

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
                ->leftjoin('requerimiento_aluminio_perfiles_planos', 'requerimiento_aluminio_perfiles.id', '=', 'requerimiento_aluminio_perfiles_planos.id_requerimiento_aluminio_perfil')
                ->leftjoin('radicaciones', 'radicaciones.id', '=', 'requerimiento_aluminio.id_radicado')
                ->leftjoin('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
                ->leftjoin('obras', 'obras.id', '=', 'contratos.idObra')
                ->leftjoin('perfiles', 'perfiles.referencia', '=', 'requerimiento_aluminio_perfiles.codigo')
                ->leftJoin('acabados', DB::raw('TRIM(requerimiento_aluminio.acabado)'), '=', 'acabados.tratamiento_fppro')
                ->whereIn('id_radicado', $ids)
                ->get();

            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se obtuvieron los datos correctamente", "Tipo" => "success", "requerimiento_aluminio" => $requerimiento_aluminio,];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Error al obtener los datos", "Tipo" => "error", "requerimiento_aluminio" => [],];
        }
        return json_encode($mensaje);
    }

    // public function GeneraExcelControlPinturaMulltiple($ids)
    // {
    //     $spreadsheet = new Spreadsheet();
    //     $spreadsheet->removeSheetByIndex(0); // Eliminar la hoja inicial vacía
    //     foreach ($ids as $id) {
    //         $control_pintura = DB::table('control_pintura_lines')
    //             ->join('control_pintura', 'control_pintura_lines.id_control_pintura', '=', 'control_pintura.id')
    //             ->join('radicaciones', 'control_pintura_lines.id_radicado', '=', 'radicaciones.id')
    //             ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
    //             ->join('obras', 'contratos.idObra', '=', 'obras.id')
    //             ->join('users', 'users.id', '=', 'control_pintura.id_usuario_crea')
    //             ->join('requerimiento_aluminio_perfiles', 'control_pintura_lines.id_requerimiento_aluminio_perfil', '=', 'requerimiento_aluminio_perfiles.id')
    //             ->leftJoin('acabados', 'control_pintura_lines.id_acabado_inicial', '=', 'acabados.id')
    //             ->select(
    //                 'control_pintura.fecha as fecha_control',
    //                 'control_pintura.hora as hora_control',
    //                 'control_pintura.consecutivo as consecutivo',
    //                 'users.name as nombre_elaboro',
    //                 'control_pintura_lines.id',
    //                 'control_pintura_lines.id_control_pintura',
    //                 'control_pintura_lines.codigo_orden',
    //                 'control_pintura_lines.id_requerimiento_aluminio_perfil',
    //                 'requerimiento_aluminio_perfiles.codigo as referencia_perfil',
    //                 'requerimiento_aluminio_perfiles.serie as sistema',
    //                 'control_pintura_lines.acabado_requerido',
    //                 'acabados.tratamiento_fppro as acabado_inicial',
    //                 'control_pintura_lines.medida',
    //                 'control_pintura_lines.cantidad_alistada',
    //                 'control_pintura_lines.metros_lineales',
    //                 'control_pintura_lines.m2_total',
    //                 'control_pintura_lines.kg_total',
    //                 'control_pintura_lines.observaciones',
    //                 'control_pintura_lines.codigo_sap',
    //                 'control_pintura_lines.observaciones_sap',
    //                 'control_pintura_lines.kg',
    //                 'control_pintura_lines.perimetro',
    //                 'control_pintura_lines.longitud',
    //                 'obras.nombre as nombre_obra',
    //                 'radicaciones.consecutivo as consecutivo_radicado',
    //                 'radicaciones.id as id_radicado',
    //                 'control_pintura_lines.estado_pintura',
    //                 'control_pintura_lines.estado_almacen',
    //                 'control_pintura_lines.codigo_acabado',
    //                 'control_pintura_lines.alias_sap',
    //                 DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0)
    //                         FROM control_pinturas_lines_firmas
    //                         WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
    //                             AND control_pinturas_lines_firmas.id_proceso = 1) as total_entregado_pintura'),
    //                 DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0)
    //                         FROM control_pinturas_lines_firmas
    //                         WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
    //                             AND control_pinturas_lines_firmas.id_proceso = 2) as total_entregado_almacen'),
    //             )
    //             ->where('control_pintura_lines.id_control_pintura', $id)
    //             ->get();
    //         $fecha_control = $control_pintura[0]->fecha_control;
    //         $hora_control = $control_pintura[0]->hora_control;
    //         $nombre_elaboro = $control_pintura[0]->nombre_elaboro;
    //         $consecutivo = $control_pintura[0]->consecutivo;
    //         $totalMedida = $control_pintura->sum('medida');
    //         $totalMedidaFormateado = number_format($totalMedida, 2, ',', '.');
    //         $totalCantidad= $control_pintura->sum('cantidad_alistada');
    //         $totalCantidadFormateado = number_format($totalCantidad, 2, ',', '.');
    //         $totalMetrosLineales = $control_pintura->sum('metros_lineales');
    //         $totalMetrosLinealesFormateado = number_format($totalMetrosLineales, 2, ',', '.');
    //         $totalM2Total = $control_pintura->sum(function ($item) {
    //             return (float) $item->m2_total;
    //         });
    //         $totalM2TotalFormateado = number_format($totalM2Total, 2, ',', '.');
    //         $totalKg = $control_pintura->sum(function ($item) {
    //             return (float) $item->kg_total ;
    //         });
    //         // Crear una nueva hoja para este ID
    //         $sheet = $spreadsheet->createSheet();
    //         $sheet->setTitle($consecutivo);
    //         $totalKgFormateado = number_format($totalKg, 2, ',', '.');
    //         $spreadsheet = new Spreadsheet();
    //         $sheet = $spreadsheet->getActiveSheet();
    //         // Agregar un título en la primera fila
    //         $drawing = new Drawing();
    //         $drawing->setName('Logo');
    //         $drawing->setDescription('Ventanar Logo');
    //         $drawing->setPath(public_path('build/images/ventanar_logo_2.png')); // Ruta de la imagen en el servidor
    //         $drawing->setHeight(60); // Ajusta el tamaño si es necesario
    //         $drawing->setCoordinates('A1'); // Celda donde se insertará la imagen
    //         $drawing->setWorksheet($sheet);
    //         $sheet->mergeCells("A1:B1");
    //         $sheet->mergeCells("C1:M1");
    //         $sheet->mergeCells("A2:E2");
    //         $sheet->mergeCells("F2:I2");
    //         $sheet->mergeCells("J2:N2");
    //         $sheet->mergeCells("A3:N3");
    //         $sheet->setCellValue(
    //             "C1",
    //             "CONTROL PINTURA  "
    //         );
    //         $sheet->getStyle("A1")->applyFromArray([
    //             "font" => [
    //                 "bold" => true,
    //                 "size" => 16,
    //             ],
    //             "alignment" => [
    //                 "horizontal" =>
    //                     \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    //                 "vertical" =>
    //                     \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //             ],
    //         ]);

    //         $sheet
    //             ->getStyle("A1")
    //             ->getFill()
    //             ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
    //         $sheet
    //             ->getStyle("A1")
    //             ->getFill()
    //             ->getStartColor()
    //             ->setRGB("F2F2F2");
    //         $sheet
    //             ->getStyle("A1:N1")
    //             ->getBorders()
    //             ->getAllBorders()
    //             ->setBorderStyle(
    //                 \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
    //             );
    //         $sheet->getStyle("C1")->applyFromArray([
    //             "font" => [
    //                 "bold" => true,
    //                 "size" => 16,
    //             ],
    //             "alignment" => [
    //                 "horizontal" =>
    //                     \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    //                 "vertical" =>
    //                     \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //             ],
    //         ]);

    //         $sheet
    //             ->getStyle("C1:N1")
    //             ->getFill()
    //             ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
    //         $sheet
    //             ->getStyle("C1:N1")
    //             ->getFill()
    //             ->getStartColor()
    //             ->setRGB("F2F2F2");
    //         $sheet
    //             ->getStyle("C1:N1")
    //             ->getBorders()
    //             ->getAllBorders()
    //             ->setBorderStyle(
    //                 \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
    //             );

    //         // Ajustar altura de la fila del título
    //         $sheet->getRowDimension("1")->setRowHeight(40);
    //         $sheet->setCellValue("N1", "CODIGO: F-DES-003\nVERSIÓN: 05\nFECHA: 15-11-2022");
    //         $sheet->getStyle("N1")->getAlignment()->setWrapText(true);
    //         $sheet->getStyle("N1")->getFont()->setBold(true)->setSize(9);
    //         $sheet->getStyle("N1")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
    //         $sheet->setCellValue("A2", "FECHA: $fecha_control");
    //         $sheet->setCellValue("F2", "HORA: $hora_control");
    //         $sheet->setCellValue("J2", "ELABORÓ: $nombre_elaboro");

    //         $sheet->getStyle("A2")->applyFromArray([
    //             "font" => [
    //                 "bold" => true,
    //                 "size" => 12,
    //             ],
    //             "alignment" => [
    //                 "vertical" =>
    //                     \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //             ],
    //         ]);
    //         $sheet->getStyle("F2")->applyFromArray([
    //             "font" => [
    //                 "bold" => true,
    //                 "size" => 12,
    //             ],
    //             "alignment" => [
    //                 "vertical" =>
    //                     \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //             ],
    //         ]);
    //         $sheet->getStyle("J2")->applyFromArray([
    //             "font" => [
    //                 "bold" => true,
    //                 "size" => 12,
    //             ],
    //             "alignment" => [
    //                 "vertical" =>
    //                     \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //             ],
    //         ]);
    //         $sheet
    //         ->getStyle("A2:N2")
    //         ->getBorders()
    //         ->getAllBorders()
    //         ->setBorderStyle(
    //             \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
    //         );
    //         $sheet->getRowDimension("2")->setRowHeight(20);

    //         $sheet->setCellValue(
    //             "A3",
    //             "MATERIAL A PROCESAR"
    //         );

    //         $sheet->getStyle("A3")->applyFromArray([
    //             "font" => [
    //                 "bold" => true,
    //                 "size" => 12,
    //             ],
    //             "alignment" => [
    //                 "horizontal" =>
    //                     \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    //                 "vertical" =>
    //                     \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //             ],
    //         ]);

    //         $sheet
    //             ->getStyle("A3")
    //             ->getFill()
    //             ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
    //         $sheet
    //             ->getStyle("A3")
    //             ->getFill()
    //             ->getStartColor()
    //             ->setRGB("F2F2F2");
    //         $sheet
    //             ->getStyle("A3:N3")
    //             ->getBorders()
    //             ->getAllBorders()
    //             ->setBorderStyle(
    //                 \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
    //             );
    //         // Ajustar altura de la fila del título
    //         $sheet->getRowDimension("3")->setRowHeight(25);

    //         // Establecer los encabezados
    //         $sheet->setCellValue("A4", "Codigo Orden");
    //         $sheet->setCellValue("B4", "Radicado");
    //         $sheet->setCellValue("C4", "Obra");
    //         $sheet->setCellValue("D4", "Referencia");
    //         $sheet->setCellValue("E4", "Sistema");
    //         $sheet->setCellValue("F4", "Acabado Inicial");
    //         $sheet->setCellValue("G4", "Acabado Requerido");
    //         $sheet->setCellValue("H4", "Medida (Mm)");
    //         $sheet->setCellValue("I4", "Cantidad");
    //         // $sheet->setCellValue("J4", "Faltantes");
    //         $sheet->setCellValue("K4", "Metros Lineales");
    //         $sheet->setCellValue("L4", "M2 Total");
    //         $sheet->setCellValue("M4", "Kg Total");
    //         $sheet->setCellValue("N4", "Codigo SAP");

    //         $sheet->getColumnDimension("A")->setWidth(20);
    //         $sheet->getColumnDimension("B")->setWidth(20);
    //         $sheet->getColumnDimension("C")->setWidth(35);
    //         $sheet->getColumnDimension("D")->setWidth(15);
    //         $sheet->getColumnDimension("E")->setWidth(15);
    //         $sheet->getColumnDimension("F")->setWidth(20);
    //         $sheet->getColumnDimension("G")->setWidth(30);
    //         $sheet->getColumnDimension("H")->setWidth(20);
    //         $sheet->getColumnDimension("I")->setWidth(15);
    //         // $sheet->getColumnDimension("J")->setWidth(15);
    //         $sheet->getColumnDimension("K")->setWidth(20);
    //         $sheet->getColumnDimension("L")->setWidth(15);
    //         $sheet->getColumnDimension("M")->setWidth(15);
    //         $sheet->getColumnDimension("N")->setWidth(30);

    //         $sheet
    //             ->getStyle("A4:N4")
    //             ->getFont()
    //             ->setBold(true);
    //         $sheet
    //             ->getStyle("A4:N4")
    //             ->getFill()
    //             ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //             ->getStartColor()
    //             ->setRGB("CCFFCC");
    //         $sheet
    //             ->getStyle("A4:N4")
    //             ->getBorders()
    //             ->getAllBorders()
    //             ->setBorderStyle(
    //                 \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
    //             );
    //         $sheet->getRowDimension(4)->setRowHeight(15);
    //         $row = 5;
    //         $index =0;
    //         foreach ($control_pintura as $dato) {
    //             $sheet->setCellValue("A" . $row, $dato->codigo_orden);
    //             $sheet->setCellValue("B" . $row, $dato->consecutivo_radicado);
    //             $sheet->setCellValue("C" . $row, $dato->nombre_obra);
    //             $sheet->setCellValue("D" . $row, $dato->referencia_perfil);
    //             $sheet->setCellValue("E" . $row, $dato->sistema);
    //             $sheet->setCellValue("F" . $row, $dato->acabado_inicial);
    //             $sheet->setCellValue("G" . $row, $dato->acabado_requerido);
    //             $sheet->setCellValue("H" . $row, $dato->medida);
    //             $sheet->setCellValue("I" . $row, $dato->cantidad_alistada);
    //             // $sheet->setCellValue("J" . $row, "0");
    //             $sheet->setCellValue("K" . $row, $dato->metros_lineales);
    //             $sheet->setCellValue("L" . $row, $dato->m2_total);
    //             $sheet->setCellValue("M" . $row, $dato->kg_total);
    //             $sheet->setCellValueExplicit("N" . $row, $dato->codigo_sap, DataType::TYPE_STRING);

    //             // Aplicar bordes y alineación
    //             foreach (["A", "B", "C", "D", "E", "F", "G", "H", "I", "K", "L", "M", "N"] as $col) {
    //                 $sheet->getStyle($col . $row)->getBorders()->getAllBorders()
    //                     ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    //                 $sheet->getStyle($col . $row)->getAlignment()
    //                     ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
    //             }

    //             // Colorear filas alternadas
    //             if ($index % 2 == 0) {
    //                 $sheet->getStyle("A" . $row . ":N" . $row)->getFill()
    //                     ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //                     ->getStartColor()->setRGB("F2F2F2");
    //             } else {
    //                 $sheet->getStyle("A" . $row . ":N" . $row)->getFill()
    //                     ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //                     ->getStartColor()->setRGB("FFFFFF");
    //             }

    //             $row++;
    //             $index++;
    //         }
    //         // Agregar la fila final con datos en H, I, K, L, M
    //         $sheet->setCellValue("G" . $row, "TOTAL");
    //         $sheet->setCellValue("H" . $row, $totalMedidaFormateado); // Cambia con el valor deseado
    //         $sheet->setCellValue("I" . $row, $totalCantidadFormateado);
    //         $sheet->setCellValue("K" . $row, $totalMetrosLinealesFormateado);
    //         $sheet->setCellValue("L" . $row, $totalM2TotalFormateado);
    //         $sheet->setCellValue("M" . $row, $totalKgFormateado);

    //         // Aplicar bordes y alineación solo en H, I, K, L, M
    //         foreach (["G","H", "I", "K", "L", "M"] as $col) {
    //             $sheet->getStyle($col . $row)->getBorders()->getAllBorders()
    //             ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    //             $sheet->getStyle($col . $row)->getAlignment()
    //             ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
    //         }
    //         // Aplicar color de fondo solo a H, I, K, L, M
    //         $sheet->getStyle("G" . $row . ":I" . $row)->getFill()
    //             ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //             ->getStartColor()->setRGB("D9EAD3");

    //         $sheet->getStyle("K" . $row . ":M" . $row)->getFill()
    //             ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //             ->getStartColor()->setRGB("D9EAD3");
    //     }
    //     // Guardar el archivo Excel
    //     $fileName = 'control_pintura_multiple.xlsx';
    //     $filePath = storage_path("app/public/$fileName");
    //     $writer = new Xlsx($spreadsheet);
    //     $writer->save($filePath);

    //     return response()->download($filePath)->deleteFileAfterSend(true);
    // }
    // use PhpOffice\PhpSpreadsheet\Spreadsheet;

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
            $sheet->mergeCells("C1:L1");
            $sheet->mergeCells("A2:D2");
            $sheet->mergeCells("E2:G2");
            $sheet->mergeCells("H2:K2");
            $sheet->mergeCells("L2:M2");
            $sheet->mergeCells("A3:M3");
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
                ->getStyle("A1:M1")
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
                ->getStyle("C1:M1")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet
                ->getStyle("C1:M1")
                ->getFill()
                ->getStartColor()
                ->setRGB("F2F2F2");
            $sheet
                ->getStyle("C1:M1")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );
            // Ajustar altura de la fila del título
            $sheet->getRowDimension("1")->setRowHeight(40);
            $sheet->setCellValue("M1", "CODIGO: F-DES-003\nVERSIÓN: 05\nFECHA: 15-11-2022");
            $sheet->getStyle("M1")->getAlignment()->setWrapText(true);
            $sheet->getStyle("M1")->getFont()->setBold(true)->setSize(9);
            $sheet->getStyle("M1")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            $sheet->setCellValue("A2", "FECHA: $fecha_control");
            $sheet->setCellValue("E2", "HORA: $hora_control");
            $sheet->setCellValue("H2", "ELABORÓ: $nombre_elaboro");
            $sheet->setCellValue("L2", "ORDEN: $codigo");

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
            $sheet->getStyle("L2")->applyFromArray([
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
            ->getStyle("A2:M2")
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
                ->getStyle("A3:M3")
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

            $sheet
                ->getStyle("A4:M4")
                ->getFont()
                ->setBold(true);
            $sheet
                ->getStyle("A4:M4")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()
                ->setRGB("CCFFCC");
            $sheet
                ->getStyle("A4:M4")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(
                    \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
                );
            $sheet->getRowDimension(4)->setRowHeight(15);
            $row = 5;
            $index =0;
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
                // Aplicar bordes y alineación
                foreach (["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M"] as $col) {
                    $sheet->getStyle($col . $row)->getBorders()->getAllBorders()
                        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    $sheet->getStyle($col . $row)->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                }
                // Colorear filas alternadas
                if ($index % 2 == 0) {
                    $sheet->getStyle("A" . $row . ":M" . $row)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB("F2F2F2");
                } else {
                    $sheet->getStyle("A" . $row . ":M" . $row)->getFill()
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

            $sheet->getStyle("J" . $row . ":L" . $row)->getFill()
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
    // public function GeneraExcelControlPinturaMultiple()
    // {
    //     // Convertir los IDs de la consulta en un array
    //     $ids = explode(',', request()->query('ids'));
    //     $spreadsheet = new Spreadsheet();
    //     $spreadsheet->removeSheetByIndex(0); // Eliminar la hoja vacía por defecto

    //     foreach ($ids as $id) {
    //         $control_pintura = DB::table('control_pintura_lines')
    //             ->join('control_pintura', 'control_pintura_lines.id_control_pintura', '=', 'control_pintura.id')
    //             ->join('radicaciones', 'control_pintura_lines.id_radicado', '=', 'radicaciones.id')
    //             ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
    //             ->join('obras', 'contratos.idObra', '=', 'obras.id')
    //             ->join('users', 'users.id', '=', 'control_pintura.id_usuario_crea')
    //             ->join('requerimiento_aluminio_perfiles', 'control_pintura_lines.id_requerimiento_aluminio_perfil', '=', 'requerimiento_aluminio_perfiles.id')
    //             ->leftJoin('acabados', 'control_pintura_lines.id_acabado_inicial', '=', 'acabados.id')
    //             ->select(
    //                 'control_pintura.fecha as fecha_control',
    //                 'control_pintura.hora as hora_control',
    //                 'control_pintura.consecutivo as consecutivo',
    //                 'users.name as nombre_elaboro',
    //                 'control_pintura_lines.codigo_orden',
    //                 'requerimiento_aluminio_perfiles.codigo as referencia_perfil',
    //                 'requerimiento_aluminio_perfiles.serie as sistema',
    //                 'control_pintura_lines.acabado_requerido',
    //                 'acabados.tratamiento_fppro as acabado_inicial',
    //                 'control_pintura_lines.medida',
    //                 'control_pintura_lines.cantidad_alistada',
    //                 'control_pintura_lines.metros_lineales',
    //                 'control_pintura_lines.m2_total',
    //                 'control_pintura_lines.kg_total',
    //                 'control_pintura_lines.codigo_sap',
    //                 'obras.nombre as nombre_obra',
    //                 'radicaciones.consecutivo as consecutivo_radicado',
    //                 DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0) FROM control_pinturas_lines_firmas WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id AND control_pinturas_lines_firmas.id_proceso = 1) as total_entregado_pintura'),
    //                 DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0) FROM control_pinturas_lines_firmas WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id AND control_pinturas_lines_firmas.id_proceso = 2) as total_entregado_almacen')
    //             )
    //             ->where('control_pintura_lines.id_control_pintura', $id)
    //             ->get();

    //         if ($control_pintura->isEmpty()) {
    //             continue; // Si no hay datos, saltar al siguiente ID
    //         }

    //         // Extraer valores de cabecera
    //         $fecha_control = $control_pintura[0]->fecha_control;
    //         $hora_control = $control_pintura[0]->hora_control;
    //         $nombre_elaboro = $control_pintura[0]->nombre_elaboro;
    //         $consecutivo = $control_pintura[0]->consecutivo;

    //         // Crear una hoja nueva
    //         $sheet = $spreadsheet->createSheet();
    //         $sheet->setTitle($consecutivo);

    //         // Insertar logo
    //         $drawing = new Drawing();
    //         $drawing->setName('Logo');
    //         $drawing->setDescription('Ventanar Logo');
    //         $drawing->setPath(public_path('build/images/ventanar_logo_2.png'));
    //         $drawing->setHeight(60);
    //         $drawing->setCoordinates('A1');
    //         $drawing->setWorksheet($sheet);

    //         // Establecer título y encabezados
    //         $sheet->setCellValue("C1", "CONTROL PINTURA")
    //             ->mergeCells("C1:M1");
    //         $sheet->setCellValue("A2", "FECHA: $fecha_control");
    //         $sheet->setCellValue("F2", "HORA: $hora_control");
    //         $sheet->setCellValue("J2", "ELABORÓ: $nombre_elaboro");

    //         $encabezados = ["Código Orden", "Radicado", "Obra", "Referencia", "Sistema", "Acabado Inicial", "Acabado Requerido", "Medida (mm)", "Cantidad", "Metros Lineales", "M2 Total", "Kg Total", "Código SAP"];
    //         $columnas = range("A", "N");

    //         foreach ($encabezados as $index => $encabezado) {
    //             $col = $columnas[$index];
    //             $sheet->setCellValue("{$col}4", $encabezado)
    //                 ->getColumnDimension($col)->setAutoSize(true);
    //         }

    //         // Establecer estilos
    //         $sheet->getStyle("C1")->applyFromArray([
    //             "font" => ["bold" => true, "size" => 16],
    //             "alignment" => ["horizontal" => Alignment::HORIZONTAL_CENTER]
    //         ]);

    //         // Agregar los datos
    //         $row = 5;
    //         foreach ($control_pintura as $dato) {
    //             $sheet->fromArray([
    //                 $dato->codigo_orden,
    //                 $dato->consecutivo_radicado,
    //                 $dato->nombre_obra,
    //                 $dato->referencia_perfil,
    //                 $dato->sistema,
    //                 $dato->acabado_inicial,
    //                 $dato->acabado_requerido,
    //                 $dato->medida,
    //                 $dato->cantidad_alistada,
    //                 $dato->metros_lineales,
    //                 $dato->m2_total,
    //                 $dato->kg_total,
    //                 $dato->codigo_sap
    //             ], null, "A{$row}");

    //             // Aplicar bordes y alternar colores
    //             $color = ($row % 2 == 0) ? "F2F2F2" : "FFFFFF";
    //             $sheet->getStyle("A{$row}:N{$row}")->applyFromArray([
    //                 "fill" => ["fillType" => Fill::FILL_SOLID, "startColor" => ["rgb" => $color]],
    //                 "borders" => ["allBorders" => ["borderStyle" => Border::BORDER_THIN]]
    //             ]);

    //             $row++;
    //         }
    //     }

    //     // Guardar archivo y descargar
    //     $writer = new Xlsx($spreadsheet);
    //     $fileName = "Control_Pintura_Multiple.xlsx";
    //     $filePath = storage_path("app/public/{$fileName}");
    //     $writer->save($filePath);

    //     return response()->download($filePath)->deleteFileAfterSend(true);
    // }

    // public function generateExcelControlPintura($idPintura)
    // {

    //     $id = $idPintura;
    //     $control_pintura = DB::table('control_pintura_lines')
    //     ->join('control_pintura', 'control_pintura_lines.id_control_pintura', '=', 'control_pintura.id')
    //     ->join('radicaciones', 'control_pintura_lines.id_radicado', '=', 'radicaciones.id')
    //     ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
    //     ->join('obras', 'contratos.idObra', '=', 'obras.id')
    //     ->join('users', 'users.id', '=', 'control_pintura.id_usuario_crea')
    //     ->join('requerimiento_aluminio_perfiles', 'control_pintura_lines.id_requerimiento_aluminio_perfil', '=', 'requerimiento_aluminio_perfiles.id')
    //     ->leftJoin('acabados', 'control_pintura_lines.id_acabado_inicial', '=', 'acabados.id')
    //     ->select(
    //         'control_pintura.fecha as fecha_control',
    //         'control_pintura.hora as hora_control',
    //         'users.name as nombre_elaboro',
    //         'control_pintura_lines.id',
    //         'control_pintura_lines.id_control_pintura',
    //         'control_pintura_lines.codigo_orden',
    //         'control_pintura_lines.id_requerimiento_aluminio_perfil',
    //         'requerimiento_aluminio_perfiles.codigo as referencia_perfil',
    //         'requerimiento_aluminio_perfiles.serie as sistema',
    //         'control_pintura_lines.acabado_requerido',
    //         'acabados.tratamiento_fppro as acabado_inicial',
    //         'control_pintura_lines.medida',
    //         'control_pintura_lines.cantidad_alistada',
    //         'control_pintura_lines.metros_lineales',
    //         'control_pintura_lines.m2_total',
    //         'control_pintura_lines.kg_total',
    //         'control_pintura_lines.observaciones',
    //         'control_pintura_lines.codigo_sap',
    //         'control_pintura_lines.observaciones_sap',
    //         'control_pintura_lines.kg',
    //         'control_pintura_lines.perimetro',
    //         'control_pintura_lines.longitud',
    //         'obras.nombre as nombre_obra',
    //         'radicaciones.consecutivo as consecutivo_radicado',
    //         'radicaciones.id as id_radicado',
    //         'control_pintura_lines.estado_pintura',
    //         'control_pintura_lines.estado_almacen',
    //         'control_pintura_lines.codigo_acabado',
    //         'control_pintura_lines.alias_sap',
    //         DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0)
    //                 FROM control_pinturas_lines_firmas
    //                 WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
    //                     AND control_pinturas_lines_firmas.id_proceso = 1) as total_entregado_pintura'),
    //         DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0)
    //                 FROM control_pinturas_lines_firmas
    //                 WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
    //                     AND control_pinturas_lines_firmas.id_proceso = 2) as total_entregado_almacen'),
    //     )
    //     ->where('control_pintura_lines.id_control_pintura', $id)
    //     ->get();

    //     $fecha_control = $control_pintura[0]->fecha_control;
    //     $hora_control = $control_pintura[0]->hora_control;
    //     $nombre_elaboro = $control_pintura[0]->nombre_elaboro;
    //     $totalMedida = $control_pintura->sum('medida');
    //     $totalMedidaFormateado = number_format($totalMedida, 2, ',', '.');
    //     $totalCantidad= $control_pintura->sum('cantidad_alistada');
    //     $totalCantidadFormateado = number_format($totalCantidad, 2, ',', '.');
    //     $totalMetrosLineales = $control_pintura->sum('metros_lineales');
    //     $totalMetrosLinealesFormateado = number_format($totalMetrosLineales, 2, ',', '.');
    //     $totalM2Total = $control_pintura->sum(function ($item) {
    //         return (float) $item->m2_total;
    //     });
    //     $totalM2TotalFormateado = number_format($totalM2Total, 2, ',', '.');
    //     $totalKg = $control_pintura->sum(function ($item) {
    //         return (float) $item->kg_total ;
    //     });

    //     $totalKgFormateado = number_format($totalKg, 2, ',', '.');
    //     $spreadsheet = new Spreadsheet();
    //     $sheet = $spreadsheet->getActiveSheet();
    //     // Agregar un título en la primera fila
    //     $drawing = new Drawing();
    //     $drawing->setName('Logo');
    //     $drawing->setDescription('Ventanar Logo');
    //     $drawing->setPath(public_path('build/images/ventanar_logo_2.png')); // Ruta de la imagen en el servidor
    //     $drawing->setHeight(60); // Ajusta el tamaño si es necesario
    //     $drawing->setCoordinates('A1'); // Celda donde se insertará la imagen
    //     $drawing->setWorksheet($sheet);
    //     $sheet->mergeCells("A1:B1");
    //     $sheet->mergeCells("C1:M1");
    //     $sheet->mergeCells("A2:E2");
    //     $sheet->mergeCells("F2:I2");
    //     $sheet->mergeCells("J2:N2");
    //     $sheet->mergeCells("A3:N3");
    //     $sheet->setCellValue(
    //         "C1",
    //         "CONTROL PINTURA  "
    //     );
    //     $sheet->getStyle("A1")->applyFromArray([
    //         "font" => [
    //             "bold" => true,
    //             "size" => 16,
    //         ],
    //         "alignment" => [
    //             "horizontal" =>
    //                 \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    //             "vertical" =>
    //                 \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //         ],
    //     ]);

    //     $sheet
    //         ->getStyle("A1")
    //         ->getFill()
    //         ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
    //     $sheet
    //         ->getStyle("A1")
    //         ->getFill()
    //         ->getStartColor()
    //         ->setRGB("F2F2F2");
    //     $sheet
    //         ->getStyle("A1:N1")
    //         ->getBorders()
    //         ->getAllBorders()
    //         ->setBorderStyle(
    //             \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
    //         );
    //     $sheet->getStyle("C1")->applyFromArray([
    //         "font" => [
    //             "bold" => true,
    //             "size" => 16,
    //         ],
    //         "alignment" => [
    //             "horizontal" =>
    //                 \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    //             "vertical" =>
    //                 \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //         ],
    //     ]);

    //     $sheet
    //         ->getStyle("C1:N1")
    //         ->getFill()
    //         ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
    //     $sheet
    //         ->getStyle("C1:N1")
    //         ->getFill()
    //         ->getStartColor()
    //         ->setRGB("F2F2F2");
    //     $sheet
    //         ->getStyle("C1:N1")
    //         ->getBorders()
    //         ->getAllBorders()
    //         ->setBorderStyle(
    //             \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
    //         );

    //     // Ajustar altura de la fila del título
    //     $sheet->getRowDimension("1")->setRowHeight(40);
    //     $sheet->setCellValue("N1", "CODIGO: F-DES-003\nVERSIÓN: 05\nFECHA: 15-11-2022");
    //     $sheet->getStyle("N1")->getAlignment()->setWrapText(true);
    //     $sheet->getStyle("N1")->getFont()->setBold(true)->setSize(9);
    //     $sheet->getStyle("N1")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
    //     $sheet->setCellValue("A2", "FECHA: $fecha_control");
    //     $sheet->setCellValue("F2", "HORA: $hora_control");
    //     $sheet->setCellValue("J2", "ELABORÓ: $nombre_elaboro");

    //     $sheet->getStyle("A2")->applyFromArray([
    //         "font" => [
    //             "bold" => true,
    //             "size" => 12,
    //         ],
    //         "alignment" => [
    //             "vertical" =>
    //                 \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //         ],
    //     ]);
    //     $sheet->getStyle("F2")->applyFromArray([
    //         "font" => [
    //             "bold" => true,
    //             "size" => 12,
    //         ],
    //         "alignment" => [
    //             "vertical" =>
    //                 \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //         ],
    //     ]);
    //     $sheet->getStyle("J2")->applyFromArray([
    //         "font" => [
    //             "bold" => true,
    //             "size" => 12,
    //         ],
    //         "alignment" => [
    //             "vertical" =>
    //                 \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //         ],
    //     ]);
    //     $sheet
    //     ->getStyle("A2:N2")
    //     ->getBorders()
    //     ->getAllBorders()
    //     ->setBorderStyle(
    //         \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
    //     );
    //     $sheet->getRowDimension("2")->setRowHeight(20);

    //     $sheet->setCellValue(
    //         "A3",
    //         "MATERIAL A PROCESAR"
    //     );

    //     $sheet->getStyle("A3")->applyFromArray([
    //         "font" => [
    //             "bold" => true,
    //             "size" => 12,
    //         ],
    //         "alignment" => [
    //             "horizontal" =>
    //                 \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    //             "vertical" =>
    //                 \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
    //         ],
    //     ]);

    //     $sheet
    //         ->getStyle("A3")
    //         ->getFill()
    //         ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
    //     $sheet
    //         ->getStyle("A3")
    //         ->getFill()
    //         ->getStartColor()
    //         ->setRGB("F2F2F2");
    //     $sheet
    //         ->getStyle("A3:N3")
    //         ->getBorders()
    //         ->getAllBorders()
    //         ->setBorderStyle(
    //             \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
    //         );
    //     // Ajustar altura de la fila del título
    //     $sheet->getRowDimension("3")->setRowHeight(25);

    //     // Establecer los encabezados
    //     $sheet->setCellValue("A4", "Codigo Orden");
    //     $sheet->setCellValue("B4", "Radicado");
    //     $sheet->setCellValue("C4", "Obra");
    //     $sheet->setCellValue("D4", "Referencia");
    //     $sheet->setCellValue("E4", "Sistema");
    //     $sheet->setCellValue("F4", "Acabado Inicial");
    //     $sheet->setCellValue("G4", "Acabado Requerido");
    //     $sheet->setCellValue("H4", "Medida (Mm)");
    //     $sheet->setCellValue("I4", "Cantidad");
    //     $sheet->setCellValue("J4", "Faltantes");
    //     $sheet->setCellValue("K4", "Metros Lineales");
    //     $sheet->setCellValue("L4", "M2 Total");
    //     $sheet->setCellValue("M4", "Kg Total");
    //     $sheet->setCellValue("N4", "Codigo SAP");

    //     $sheet->getColumnDimension("A")->setWidth(20);
    //     $sheet->getColumnDimension("B")->setWidth(20);
    //     $sheet->getColumnDimension("C")->setWidth(35);
    //     $sheet->getColumnDimension("D")->setWidth(15);
    //     $sheet->getColumnDimension("E")->setWidth(15);
    //     $sheet->getColumnDimension("F")->setWidth(20);
    //     $sheet->getColumnDimension("G")->setWidth(30);
    //     $sheet->getColumnDimension("H")->setWidth(20);
    //     $sheet->getColumnDimension("I")->setWidth(15);
    //     $sheet->getColumnDimension("J")->setWidth(15);
    //     $sheet->getColumnDimension("K")->setWidth(20);
    //     $sheet->getColumnDimension("L")->setWidth(15);
    //     $sheet->getColumnDimension("M")->setWidth(15);
    //     $sheet->getColumnDimension("N")->setWidth(30);

    //     $sheet
    //         ->getStyle("A4:N4")
    //         ->getFont()
    //         ->setBold(true);
    //     $sheet
    //         ->getStyle("A4:N4")
    //         ->getFill()
    //         ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //         ->getStartColor()
    //         ->setRGB("CCFFCC");
    //     $sheet
    //         ->getStyle("A4:N4")
    //         ->getBorders()
    //         ->getAllBorders()
    //         ->setBorderStyle(
    //             \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
    //         );
    //     $sheet->getRowDimension(4)->setRowHeight(15);
    //     $row = 5;
    //     $index =0;
    //     foreach ($control_pintura as $dato) {
    //         $sheet->setCellValue("A" . $row, $dato->codigo_orden);
    //         $sheet->setCellValue("B" . $row, $dato->consecutivo_radicado);
    //         $sheet->setCellValue("C" . $row, $dato->nombre_obra);
    //         $sheet->setCellValue("D" . $row, $dato->referencia_perfil);
    //         $sheet->setCellValue("E" . $row, $dato->sistema);
    //         $sheet->setCellValue("F" . $row, $dato->acabado_inicial);
    //         $sheet->setCellValue("G" . $row, $dato->acabado_requerido);
    //         $sheet->setCellValue("H" . $row, $dato->medida);
    //         $sheet->setCellValue("I" . $row, $dato->cantidad_alistada);
    //         $sheet->setCellValue("J" . $row, "0");
    //         $sheet->setCellValue("K" . $row, $dato->metros_lineales);
    //         $sheet->setCellValue("L" . $row, $dato->m2_total);
    //         $sheet->setCellValue("M" . $row, $dato->kg_total);
    //         $sheet->setCellValueExplicit("N" . $row, $dato->codigo_sap, DataType::TYPE_STRING);

    //         // Aplicar bordes y alineación
    //         foreach (["A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N"] as $col) {
    //             $sheet->getStyle($col . $row)->getBorders()->getAllBorders()
    //                 ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    //             $sheet->getStyle($col . $row)->getAlignment()
    //                 ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
    //         }

    //         // Colorear filas alternadas
    //         if ($index % 2 == 0) {
    //             $sheet->getStyle("A" . $row . ":N" . $row)->getFill()
    //                 ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //                 ->getStartColor()->setRGB("F2F2F2");
    //         } else {
    //             $sheet->getStyle("A" . $row . ":N" . $row)->getFill()
    //                 ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //                 ->getStartColor()->setRGB("FFFFFF");
    //         }

    //         $row++;
    //         $index++;
    //     }

    //     // Agregar la fila final con datos en H, I, K, L, M
    //     $sheet->setCellValue("G" . $row, "TOTAL");
    //     $sheet->setCellValue("H" . $row, $totalMedidaFormateado); // Cambia con el valor deseado
    //     $sheet->setCellValue("I" . $row, $totalCantidadFormateado);
    //     $sheet->setCellValue("K" . $row, $totalMetrosLinealesFormateado);
    //     $sheet->setCellValue("L" . $row, $totalM2TotalFormateado);
    //     $sheet->setCellValue("M" . $row, $totalKgFormateado);

    //     // Aplicar bordes y alineación solo en H, I, K, L, M
    //     foreach (["G","H", "I", "K", "L", "M"] as $col) {
    //         $sheet->getStyle($col . $row)->getBorders()->getAllBorders()
    //         ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    //         $sheet->getStyle($col . $row)->getAlignment()
    //         ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
    //     }

    //     // Aplicar color de fondo solo a H, I, K, L, M
    //     $sheet->getStyle("G" . $row . ":I" . $row)->getFill()
    //         ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //         ->getStartColor()->setRGB("D9EAD3");

    //     $sheet->getStyle("K" . $row . ":M" . $row)->getFill()
    //         ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
    //         ->getStartColor()->setRGB("D9EAD3");

    //     // Crear el escritor de Excel
    //     $writer = new Xlsx($spreadsheet);

    //     // Definir el nombre del archivo de salida
    //     $fileName = "control_pintura.xlsx";

    //     // Establecer la cabecera para la descarga
    //     header(
    //         "Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
    //     );
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Cache-Control: max-age=0");
    //     $writer->save("php://output");
    //     exit();
    // }
}