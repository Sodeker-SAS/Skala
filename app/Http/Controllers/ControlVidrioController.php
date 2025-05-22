<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\control_vidrio;

class ControlVidrioController extends Controller
{
    public function index()
    {
        return view('control_vidrio.index');
    }
    public function ListarControlVidrio(){
        $control_vidrio = [];
        try {
            $control_vidrio = DB::table('control_vidrio')
                ->join('radicaciones', 'control_vidrio.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    DB::raw('MIN(control_vidrio.id) as id'), // o MAX si prefieres
                    'control_vidrio.id_radicado',
                    'control_vidrio.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_vidrio.fecha',
                    'control_vidrio.consecutivo'
                )
                ->groupBy('control_vidrio.id_radicado', 'control_vidrio.estado', 'obras.nombre', 'radicaciones.consecutivo')
                ->get();

            // $operariosvidrio = DB::table('users')
            //     ->select('id', 'name')
            //     ->whereIn('id', function($query) {
            //         $query->select('user_id')
            //             ->from('role_user')
            //             ->where('role_id', 41);
            //     })
            //     ->orWhereIn('id', function($query) {
            //         $query->select('user_id')
            //             ->from('role_user')
            //             ->where('role_id', 42);
            //     })
            //     ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control vidrio de manera correcta","Tipo"=>"success","control_vidrio"=>$control_vidrio];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlVidrio(){
        $datos = json_decode($_POST['data']);
        try {
            $id_radicado = DB::table('control_vidrio')
                ->select('control_vidrio.id_radicado')
                ->where('control_vidrio.id', $datos->id)
                ->value('id_radicado');

                $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                    // ->leftJoin('ordenes_produccion_vidrio', 'ordenes_produccion_radicados.id', '=', 'ordenes_produccion_vidrio.id_orden_produccion')
                    ->select(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.numero_estructura',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_perfiles_total',
                        // 'ordenes_produccion_radicados.estado_vidrio',
                        // DB::raw('GROUP_CONCAT(DISTINCT ordenes_produccion_vidrio.ids_vidriores SEPARATOR ",") as all_vidriores'),
                        // DB::raw('COALESCE(SUM(ordenes_produccion_vidrio.total_cortes), 0) as total_cortado'),
                        // 'ordenes_produccion_radicados.ids_vidriores as ids_vidriores_radicado',
                        // 'ordenes_produccion_radicados.fecha_inicio_vidrio',
                        // 'ordenes_produccion_radicados.estado_corte',
                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    // ->where('ordenes_produccion_radicados.estado_corte', 2)
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    // ->where('ordenes_produccion_radicados.estado', 2)
                    ->groupBy(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_perfiles_total'
                    )
                    // ->orderByRaw('
                    //     CASE
                    //         WHEN ordenes_produccion_radicados.estado_vidrio IS NULL THEN 0
                    //         WHEN ordenes_produccion_radicados.estado_vidrio = 1 THEN 0
                    //         WHEN ordenes_produccion_radicados.estado_vidrio = 2 THEN 1
                    //         ELSE 2
                    //     END
                    // ')
                    // ->orderByRaw('
                    //     CASE
                    //         WHEN ordenes_produccion_radicados.estado_vidrio IS NULL OR ordenes_produccion_radicados.estado_vidrio = 0 THEN 0
                    //         WHEN ordenes_produccion_radicados.estado_vidrio = 1 THEN 0
                    //         WHEN ordenes_produccion_radicados.estado_vidrio = 2 THEN 2
                    //         ELSE 3
                    //     END,
                    //     CASE
                    //         WHEN (ordenes_produccion_radicados.estado_vidrio IS NULL OR ordenes_produccion_radicados.estado_vidrio IN (0, 1)) AND ordenes_produccion_radicados.estado_corte != 2 THEN 0
                    //         WHEN (ordenes_produccion_radicados.estado_vidrio IS NULL OR ordenes_produccion_radicados.estado_vidrio IN (0, 1)) AND ordenes_produccion_radicados.estado_corte = 2 THEN 1
                    //         ELSE 2
                    //     END
                    // ')

                    ->get()
                    ->map(function ($item) {
                        $item->seleccionado = false;
                        // // Si no viene nada desde ordenes_produccion_corte, usamos el campo directo de radicados
                        // $troqueladores_raw =  !empty($item->ids_troqueladores_radicado) ? $item->ids_troqueladores_radicado : $item->all_troqueladores;

                        // if (!empty($troqueladores_raw)) {
                        //     $ids = array_filter(explode(',', $troqueladores_raw));
                        //     $ids = array_unique(array_map('intval', $ids));
                        //     $nombres = User::whereIn('id', $ids)->pluck('name')->toArray();
                        // } else {
                        //     $ids = [];
                        //     $nombres = [];
                        // }

                        // $item->nuevos_troquelador = false;
                        // $item->ids_troquelador = $ids;
                        // $item->nombre_troquelador = implode(' - ', $nombres);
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
