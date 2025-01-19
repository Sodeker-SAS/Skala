<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
                                    'c.id as id_contrato',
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
                    ->select(
                        'o.id as id_obra',
                        'o.nombre as nombre_obra',
                        'c.consecutivo',
                        'c.id as id_contrato'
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
}
