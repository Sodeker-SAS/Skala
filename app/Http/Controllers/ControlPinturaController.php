<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\control_pintura;
use App\Models\control_pintura_lines;
use App\Models\control_pinturas_lines_firmas;
date_default_timezone_set('America/Bogota');

class ControlPinturaController extends Controller
{
    //
    public function index(){
        return view('control_pintura.index');
    }

    public function ListarOrdenesProduccionControlPintura(){
        $ordenes_produccion = [];
        try {
            $ordenes_produccion = DB::table('ordenes_produccion_radicados as opr')
                                ->join('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
                                ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
                                ->join('contratos as c', 'opr.id_contrato', '=', 'c.id')
                                ->join('obras as o', 'c.idObra', '=', 'o.id')
                                ->join('contratos_lines as cl', 'ri.idItemContrato', '=', 'cl.id')
                                ->select(
                                    'opr.id as id_ordenes_produccion',
                                    'r.consecutivo as consecutivo_radicado',
                                    'o.nombre as nombre_obra',
                                    'opr.orden_produccion',
                                    'o.id as id_obra',
                                    'opr.id_radicado',
                                    DB::raw('IFNULL(cl.color, IFNULL(opr.color_aluminio, "SIN DEFINIR")) as color_aluminio')
                                )
                                ->where('opr.estado',2)
                                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo las ordenes de manera correcta","Tipo"=>"success","ordenes_produccion"=>$ordenes_produccion];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No listo las ordenes de manera correcta","Tipo"=>"error","ordenes_produccion"=>$ordenes_produccion];
        }
        return json_encode($mensaje);
    }
    public function ListarObrasControlPintura(){
        $obras = [];
        try {
            //necesito que me traiga las obras que tienen ordenes de produccion en estado 2
            $obras = DB::table('ordenes_produccion_radicados as opr')
                    ->join('contratos as c', 'opr.id_contrato', '=', 'c.id')
                    ->join('obras as o', 'c.idObra', '=', 'o.id')
                    ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
                    ->select(
                        'o.id as id_obra',
                        'o.nombre as nombre_obra',
                        'r.consecutivo',
                        'opr.id_radicado',
                        // 'c.id as id_contrato'
                    )
                    ->where('opr.estado', 2)
                    ->distinct()  // Asegura que los resultados sean únicos
                    ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo las obras de manera correcta","Tipo"=>"success","obras"=>$obras];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No listo las obras de manera correcta","Tipo"=>"error","obras"=>$obras];
        }
        return json_encode($mensaje);
    }
    public function ObtenerEncabezadoControlPintura(){
        try {
            $fecha = date('Y-m-d');
            $hora = date('H:i');
            $nombre_usuario = auth()->user()->name;
            //necesito obtener el consecutivo para eso buscar el ultimo registro y sumarle 1 y guardarlo con int y que sea de 3 digitos entonces cuando llegue a 009 y vaya a subir a 10 sea 010 y cuando sea 099 suba a 100 y asi sucesivamente
            $control_pintura = control_pintura::orderBy('id', 'desc')->first();
            if($control_pintura){
                $consecutivo = $control_pintura->consecutivo;
                $consecutivo = (int)$consecutivo + 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
            }else{
                $consecutivo = "001";
            }
            //necesito crear un registro en control_pintura donde se guarde la fecha, hora, estado, id_usuario_crea, id_usuario_modifica, created_at, updated_at
            $control_pintura = new control_pintura();
            $control_pintura->fecha = $fecha;
            $control_pintura->consecutivo = $consecutivo;
            $control_pintura->hora = $hora;
            $control_pintura->estado = 1;
            $control_pintura->id_usuario_crea = auth()->user()->id;
            $control_pintura->id_usuario_modifica = auth()->user()->id;
            $control_pintura->created_at = date('Y-m-d H:i:s');
            $control_pintura->updated_at = date('Y-m-d H:i:s');
            $control_pintura->save();

            $id_control_pintura = $control_pintura->id;
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo las de manera correcta","Tipo"=>"success","fecha"=>$fecha,"hora"=>$hora,"nombre_usuario"=>$nombre_usuario,"consecutivo"=>$consecutivo,"id_control_pintura"=>$id_control_pintura];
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
            // $control_pintura = new control_pintura();
            // $control_pintura->consecutivo = $datos->consecutivo;
            // $control_pintura->fecha = $datos->fecha;
            // $control_pintura->hora = $datos->hora;
            // $control_pintura->estado = $datos->estado;
            // $control_pintura->id_usuario_crea->auth()->user()->id;
            // $control_pintura->id_usuario_modifica->auth()->user()->id;
            // $control_pintura->created_at = date('Y-m-d H:i:s');
            // $control_pintura->updated_at = date('Y-m-d H:i:s');
            // $control_pintura->save();

            //eliminar en lines si existen agun registro y crear los nuevos
            control_pintura_lines::where('id_control_pintura', $datos->id_control_pintura)->delete();

            foreach ($datos->control_pintura_lines as $lines) {
                $control_pintura_lines = new control_pintura_lines();
                $control_pintura_lines->id_control_pintura =  $datos->id_control_pintura;
                $control_pintura_lines->id_orden_produccion = $lines->id_ordenes_produccion;
                $control_pintura_lines->referencia_perfil	= $lines->referencia_perfil;
                $control_pintura_lines->acabado_inicial = $lines->acabado_inicial;
                $control_pintura_lines->medida = $lines->medida;
                $control_pintura_lines->cantidad_alistada = $lines->cantidad_alistada;
                $control_pintura_lines->m2_unidad = $lines->m2_unidad;
                $control_pintura_lines->kg_total = $lines->kg_total;
                $control_pintura_lines->observaciones = $lines->observaciones;
                $control_pintura_lines->estado_pintura = $lines->estado_pintura;
                $control_pintura_lines->estado_almacen = $lines->estado_almacen;
                $control_pintura_lines->id_usuario_crea = auth()->user()->id;
                $control_pintura_lines->id_usuario_modifica = auth()->user()->id;
                $control_pintura_lines->created_at = date('Y-m-d H:i:s');
                $control_pintura_lines->updated_at = date('Y-m-d H:i:s');
                $control_pintura_lines->save();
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
        try {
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
                        ->distinct()
                        ->get();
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
                                        ->join('ordenes_produccion_radicados', 'control_pintura_lines.id_orden_produccion', '=', 'ordenes_produccion_radicados.id')
                                        ->join('radicaciones_items', 'ordenes_produccion_radicados.id_item_radicado', '=', 'radicaciones_items.id')
                                        ->join('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                                        ->join('contratos', 'ordenes_produccion_radicados.id_contrato', '=', 'contratos.id')
                                        ->join('obras', 'contratos.idObra', '=', 'obras.id')
                                        ->join('contratos_lines', 'radicaciones_items.idItemContrato', '=', 'contratos_lines.id')
                                        ->select(
                                            'control_pintura_lines.id',
                                            'control_pintura_lines.id_control_pintura',
                                            'control_pintura_lines.id_orden_produccion',
                                            'control_pintura_lines.referencia_perfil',
                                            'control_pintura_lines.acabado_inicial',
                                            'control_pintura_lines.medida',
                                            'control_pintura_lines.cantidad_alistada',
                                            'control_pintura_lines.m2_unidad',
                                            DB::raw('control_pintura_lines.cantidad_alistada * control_pintura_lines.m2_unidad as m2_total'),
                                            'control_pintura_lines.kg_total',
                                            'control_pintura_lines.observaciones',
                                            'obras.nombre as nombre_obra',
                                            'ordenes_produccion_radicados.orden_produccion',
                                            'radicaciones.consecutivo as consecutivo_radicado',
                                            DB::raw('IFNULL(contratos_lines.color, IFNULL(ordenes_produccion_radicados.color_aluminio, "SIN DEFINIR")) as acabado_requerido'),
                                            'control_pintura_lines.estado_pintura',
                                            'control_pintura_lines.estado_almacen',
                                            DB::raw('(SELECT SUM(cantidad_recibida)
                                                    FROM control_pinturas_lines_firmas
                                                    WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
                                                        AND control_pinturas_lines_firmas.id_proceso = 1) as total_entregado_pintura'),
                                        )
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
                                    ->join('ordenes_produccion_radicados', 'control_pintura_lines.id_orden_produccion', '=', 'ordenes_produccion_radicados.id')
                                    ->join('radicaciones_items', 'ordenes_produccion_radicados.id_item_radicado', '=', 'radicaciones_items.id')
                                    ->join('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                                    ->join('contratos', 'ordenes_produccion_radicados.id_contrato', '=', 'contratos.id')
                                    ->join('obras', 'contratos.idObra', '=', 'obras.id')
                                    ->join('contratos_lines', 'radicaciones_items.idItemContrato', '=', 'contratos_lines.id')
                                    ->select(
                                        'control_pintura_lines.id',
                                        'control_pintura_lines.id_control_pintura',
                                        'control_pintura_lines.id_orden_produccion',
                                        'control_pintura_lines.referencia_perfil',
                                        'control_pintura_lines.acabado_inicial',
                                        'control_pintura_lines.medida',
                                        'control_pintura_lines.cantidad_alistada',
                                        'control_pintura_lines.m2_unidad',
                                        'ordenes_produccion_radicados.id as id_ordenes_produccion',
                                        DB::raw('control_pintura_lines.cantidad_alistada * control_pintura_lines.m2_unidad as m2_total'),
                                        'control_pintura_lines.kg_total',
                                        'control_pintura_lines.observaciones',
                                        'obras.nombre as nombre_obra',
                                        'ordenes_produccion_radicados.orden_produccion',
                                        'radicaciones.consecutivo as consecutivo_radicado',
                                        DB::raw('IFNULL(contratos_lines.color, IFNULL(ordenes_produccion_radicados.color_aluminio, "SIN DEFINIR")) as acabado_requerido'),
                                        'control_pintura_lines.estado_pintura',
                                        'control_pintura_lines.estado_almacen',
                                        DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0)
                                                FROM control_pinturas_lines_firmas
                                                WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
                                                    AND control_pinturas_lines_firmas.id_proceso = 1) as total_entregado_pintura'),
                                        DB::raw('(SELECT COALESCE(SUM(cantidad_recibida), 0)
                                                FROM control_pinturas_lines_firmas
                                                WHERE control_pinturas_lines_firmas.id_control_pintura_line = control_pintura_lines.id
                                                    AND control_pinturas_lines_firmas.id_proceso = 2) as total_entregado_almacen'),
                                    )
                                    ->where('control_pintura_lines.id_control_pintura', $datos->id_control_pintura)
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
            // Eliminar el registro principal en control_pintura
            control_pintura::where('id', $datos->id_control_pintura)->delete();

            // Obtener los IDs de las líneas relacionadas
            $control_pintura_lines_ids = DB::table('control_pintura_lines')
                ->where('id_control_pintura', $datos->id_control_pintura)
                ->pluck('id');

            // Eliminar todas las firmas relacionadas si hay líneas
            if ($control_pintura_lines_ids->isNotEmpty()) {
                control_pinturas_lines_firmas::whereIn('id_control_pintura_line', $control_pintura_lines_ids)->delete();
                control_pintura_lines::whereIn('id', $control_pintura_lines_ids)->delete();
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se elimino de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No elimino de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
}