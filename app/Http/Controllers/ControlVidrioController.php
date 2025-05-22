<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\control_vidrio;
use App\Models\ordenes_produccion_vidrio;
date_default_timezone_set('America/Bogota');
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

                // 1. Obtener todas las OPEs relacionadas al radicado
                $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                    ->select('id', 'numero_estructura', 'orden_produccion', 'cantidad_perfiles_total')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->get()
                    ->map(function ($item) {
                        $item->todos_seleccionados = false;
                        $item->consolidado_vidrios = [];
                        return $item;
                    });

                    // 2. Obtener todos los consolidados para esas OPEs
                    $consolidados = DB::table('consolidado_vidrios')
                    ->whereIn('id_orden_produccion', $ordenes_produccion_radicados->pluck('id'))
                    ->get()
                    ->map(function ($consolidado) {
                        // 3. Sumar la cantidad de sus registros en ordenes_produccion_vidrio
                        $cantidad_total = DB::table('ordenes_produccion_vidrio')
                            ->where('id_consolidado_vidrio', $consolidado->id)
                            ->sum(DB::raw('IFNULL(cantidad, 0)')); // Sumar cantidades, reemplazar nulls por 0

                        $consolidado->seleccionado = false;
                        $consolidado->total_vidrio = (int) $cantidad_total;

                        return $consolidado;
                    })
                    ->groupBy('id_orden_produccion'); // Agrupar por OPE

                // 4. Asignar a cada OPE su grupo de consolidados
                $ordenes_produccion_radicados->transform(function ($item) use ($consolidados) {
                    $item->consolidado_vidrios = $consolidados[$item->id] ?? collect();
                    return $item;
                });
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarDetalleControlVidrio(){
        $datos = json_decode($_POST['data']);
        try {
            $fechaInicio = $datos->fecha_inicio;
            $fechaFin = date('Y-m-d');
            $totalDias = round((strtotime($fechaFin) - strtotime($fechaInicio)) / (60 * 60 * 24));

            // Guardar registro en ordenes_produccion_vidrio
            $registroTroquelado = ordenes_produccion_vidrio::create([
                'id_consolidado_vidrio' => $datos->id_consolidado_vidrio,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'total_dias' => $totalDias,
                'total_piezas' => $datos->cantidad,
                'observaciones' => null,
                'estado' => 1,
                'id_usuario_crea' => Auth::user()->id,
                'created_at' => now(),
                'id_usuario_modifica' => Auth::user()->id,
                'updated_at' => now(),
            ]);

            // Obtener consolidado antes de actualizar
            $consolidado = DB::table('consolidado_vidrios')
                ->where('id', $datos->id_consolidado_vidrio)
                ->first();

            // Actualizar estado del consolidado
            DB::table('consolidado_vidrios')
                ->where('id', $datos->id_consolidado_vidrio)
                ->update(['estado' => $datos->estado]);

            // Verificar estado de todos los consolidados de la OPE
            $estadoConsolidados = DB::table('consolidado_vidrios')
                ->where('id_orden_produccion', $consolidado->id_orden_produccion)
                ->pluck('estado');

            if ($estadoConsolidados->isNotEmpty()) {
                $estadoConsolidados = $estadoConsolidados->map(fn($estado) => (int) $estado);
                $nuevoEstado = $estadoConsolidados->every(fn($estado) => $estado == 2) ? 2 : 1;

                DB::table('ordenes_produccion_radicados')
                    ->where('id', $consolidado->id_orden_produccion)
                    ->update(['estado_vidrio' => $nuevoEstado]);
            }

            //necesito que busque en ordenes_produccion_radicados donde la actividad sea diferente a 0 y verifique si el estado_vidrio es 2
            $ordenesProduccion = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $consolidado->id_radicado)
                ->whereNotNull('orden_produccion')
                ->where('actividad', '!=', 0)
                ->pluck('estado_vidrio');

            if ($ordenesProduccion->isNotEmpty()) {
                $estadoControlVidrio = $ordenesProduccion->every(fn($estado) => $estado == 2) ? 3 : 2;
                DB::table('control_vidrio')
                    ->where('id_radicado', $consolidado->id_radicado)
                    ->update(['estado' => $estadoControlVidrio]);
            }




            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el control de vidrio correctamente.","Tipo"=>"success"];
        } catch (\Throwable $th) {
            // Log::error($th); // mejor que dd en producción
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }

}
