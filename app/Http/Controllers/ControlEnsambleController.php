<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\control_ensamble;
use App\Models\User;
date_default_timezone_set('America/Bogota');    
class ControlEnsambleController extends Controller
{
    public function index()
    {
        return view('control_ensamble.index');
    }
    public function ListarControlEnsamble(){
        $control_ensamble = [];
        try {
            $control_ensamble = DB::table('control_ensamble')
                ->join('radicaciones', 'control_ensamble.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    DB::raw('MIN(control_ensamble.id) as id'), // o MAX si prefieres
                    'control_ensamble.id_radicado',
                    'control_ensamble.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_ensamble.fecha',
                    'control_ensamble.consecutivo'
                )
                ->groupBy('control_ensamble.id_radicado', 'control_ensamble.estado', 'obras.nombre', 'radicaciones.consecutivo')
                ->get();

            $operariosEnsamble = DB::table('users')
                ->select('id', 'name')
                ->whereIn('id', function($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->where('role_id', 43);
                })
                ->orWhereIn('id', function($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->where('role_id', 44);
                })
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control ensamble de manera correcta","Tipo"=>"success","control_ensamble"=>$control_ensamble,"operariosEnsamble"=>$operariosEnsamble];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlEnsamble(){
        $datos = json_decode($_POST['data']);
        try {
            $id_radicado = DB::table('control_ensamble')
                ->select('control_ensamble.id_radicado')
                ->where('control_ensamble.id', $datos->id)
                ->value('id_radicado');

                $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                    ->leftJoin('ordenes_produccion_ensamble', 'ordenes_produccion_radicados.id', '=', 'ordenes_produccion_ensamble.id_orden_produccion')
                    ->select(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.numero_estructura',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_perfiles_total',
                        'ordenes_produccion_radicados.estado_ensamble',
                        DB::raw('GROUP_CONCAT(DISTINCT ordenes_produccion_ensamble.ids_ensambladores SEPARATOR ",") as all_ensambladores'),
                        // 'ordenes_produccion_radicados.ids_ensambladores as ids_ensambladores_radicado',
                        // 'ordenes_produccion_radicados.fecha_inicio_ensamble',
                        'ordenes_produccion_radicados.estado_troquelado',
                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->groupBy(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_perfiles_total'
                    )
                    ->orderByRaw('
                        CASE
                            WHEN ordenes_produccion_radicados.estado_ensamble IS NULL OR ordenes_produccion_radicados.estado_ensamble = 0 THEN 0
                            WHEN ordenes_produccion_radicados.estado_ensamble = 1 THEN 0
                            WHEN ordenes_produccion_radicados.estado_ensamble = 2 THEN 2
                            ELSE 3
                        END,
                        CASE
                            WHEN (ordenes_produccion_radicados.estado_ensamble IS NULL OR ordenes_produccion_radicados.estado_ensamble IN (0, 1)) AND ordenes_produccion_radicados.estado_corte != 2 THEN 0
                            WHEN (ordenes_produccion_radicados.estado_ensamble IS NULL OR ordenes_produccion_radicados.estado_ensamble IN (0, 1)) AND ordenes_produccion_radicados.estado_corte = 2 THEN 1
                            ELSE 2
                        END
                    ')

                    ->get()
                    ->map(function ($item) {
                        $item->seleccionado = false;
                        // Si no viene nada desde ordenes_produccion_corte, usamos el campo directo de radicados
                        $ensambladores_raw =  $item->all_ensambladores ?? null;

                        if (!empty($ensambladores_raw)) {
                            $ids = array_filter(explode(',', $ensambladores_raw));
                            $ids = array_unique(array_map('intval', $ids));
                            $nombres = User::whereIn('id', $ids)->pluck('name')->toArray();
                        } else {
                            $ids = [];
                            $nombres = [];
                        }

                        $item->nuevos_ensamblador = false;
                        $item->ids_ensamblador = $ids;
                        $item->nombre_ensamblador = implode(' - ', $nombres);
                        return $item;
                    });
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
}
