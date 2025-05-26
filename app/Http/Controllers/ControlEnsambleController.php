<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\control_ensamble;
use App\Models\ordenes_produccion_radicados;
use App\Models\ordenes_produccion_ensamble;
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
                        'ordenes_produccion_radicados.actividad',
                        'ordenes_produccion_radicados.valor_liquidacion_ensamble',
                        //necesito la observacion de ordenes_produccion_ensamble
                        'ordenes_produccion_ensamble.observaciones',

                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->groupBy(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_perfiles_total'
                    )
                    ->orderByRaw("
                        CASE
                            WHEN ordenes_produccion_radicados.actividad = 0 THEN 0
                            ELSE 1
                        END,
                        CASE
                            -- 0: ensamblados (null o 1) y troquelado = 2
                            WHEN (ordenes_produccion_radicados.estado_ensamble IS NULL
                                OR ordenes_produccion_radicados.estado_ensamble = 1)
                                AND ordenes_produccion_radicados.estado_troquelado = 2
                            THEN 0

                            -- 1: ensamblados (null o 1) y troquelado != 2
                            WHEN (ordenes_produccion_radicados.estado_ensamble IS NULL
                                OR ordenes_produccion_radicados.estado_ensamble = 1)
                                AND ordenes_produccion_radicados.estado_troquelado <> 2
                            THEN 1

                            -- 2: ensamblado = 2
                            WHEN ordenes_produccion_radicados.estado_ensamble = 2
                            THEN 2

                            -- 3: resto de casos (por si hay otros valores)
                            ELSE 3
                        END
                    ")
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
                        $item->observaciones = $item->observaciones ?? null;
                        return $item;
                    });
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    // public function AsignarEnsambladorMultiple()
    // {
    //     $datos = json_decode($_POST['data']);

    //     try {
    //         // Se procesan varias órdenes de producción
    //         $ordenesProduccion = ordenes_produccion_radicados::whereIn('id', $datos->ids_ordenes)->get();

    //         foreach ($ordenesProduccion as $ordenProduccion) {
    //             $ordenProduccion->estado_ensamble = 1;

    //             if (in_array($ordenProduccion->actividad, [1, 2, 3])) {
    //                 $ordenProduccion->actividad = 4;
    //             }

    //             if ($ordenProduccion->fecha_liquidacion_ensamble == null || $ordenProduccion->fecha_liquidacion_ensamble == '') {
    //                 $ordenProduccion->fecha_liquidacion_ensamble = date('Y-m-d');
    //             }
    //             $ordenProduccion->valor_liquidacion_ensamble = $datos->valor_liquidacion_ensamble;
    //             $ordenProduccion->estado_liquidacion_ensamble = 2;

    //             $ordenProduccion->id_usuario_modifica = Auth::user()->id;
    //             $ordenProduccion->updated_at = date('Y-m-d H:i:s');
    //             $ordenProduccion->save();


    //             $id_radicado = $ordenProduccion->id_radicado;
    //             // Verificar si ya existe un ensamble abierto para esta orden
    //             $ensambleExistente = ordenes_produccion_ensamble::where('id_orden_produccion', $ordenProduccion->id)
    //                 ->whereNotNull('fecha_inicio')
    //                 ->whereNull('fecha_fin')
    //                 ->first();

    //             $ensambladores = implode(',', $datos->ids_ensamblador); // nombre correcto para ensambladores

    //             if ($ensambleExistente) {
    //                 // Ya existe, se actualizan los ensambladores
    //                 $ensambleExistente->ids_ensambladores = $ensambladores;
    //                 $ensambleExistente->id_usuario_modifica = Auth::user()->id;
    //                 $ensambleExistente->updated_at = date('Y-m-d H:i:s');
    //                 $ensambleExistente->save();
    //             } else {
    //                 // No existe, se crea un nuevo registro de ensamble
    //                 ordenes_produccion_ensamble::create([
    //                     'id_orden_produccion' => $ordenProduccion->id,
    //                     'fecha_inicio' => date('Y-m-d'),
    //                     'fecha_fin' => null,
    //                     'total_dias' => 0,
    //                     'total_piezas' => 0,
    //                     'ids_ensambladores' => $ensambladores,
    //                     'estado' => 1,
    //                     'id_usuario_crea' => Auth::user()->id,
    //                     'created_at' => date('Y-m-d H:i:s'),
    //                     'id_usuario_modifica' => Auth::user()->id,
    //                     'updated_at' => date('Y-m-d H:i:s'),
    //                 ]);
    //             }
    //         }
    //         // Se actualiza el estado en control_ensamble si aplica
    //         control_ensamble::where('id_radicado', $id_radicado)
    //         ->where('estado', 1)
    //         ->update([
    //             'estado' => 2,
    //             'id_usuario_modifica' => Auth::user()->id,
    //             'updated_at' => date('Y-m-d H:i:s')
    //         ]);
    //         $mensaje = [
    //             "Titulo" => "Éxito",
    //             "Respuesta" => "Se asignó el/los ensamblador/es de manera correcta.",
    //             "Tipo" => "success"
    //         ];
    //     } catch (\Throwable $th) {
    //         dd($th); // Puedes comentar esto en producción
    //         $mensaje = [
    //             "Titulo" => "Error",
    //             "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
    //             "Tipo" => "error"
    //         ];
    //     }
    //     return json_encode($mensaje);
    // }
    public function AsignarEnsambladorMultiple()
    {
        $datos = json_decode($_POST['data']);

        try {
            // Recorremos cada orden con su respectivo valor de liquidación
            foreach ($datos->ordenes as $ordenData) {
                $ordenProduccion = ordenes_produccion_radicados::find($ordenData->id);

                if (!$ordenProduccion) {
                    continue; // Saltar si no se encuentra la orden
                }

                $ordenProduccion->estado_ensamble = 1;

                if (in_array($ordenProduccion->actividad, [1, 2, 3])) {
                    $ordenProduccion->actividad = 4;
                }

                if (empty($ordenProduccion->fecha_liquidacion_ensamble)) {
                    $ordenProduccion->fecha_liquidacion_ensamble = date('Y-m-d');
                }

                $ordenProduccion->valor_liquidacion_ensamble = $ordenData->valor_liquidacion_ensamble;
                $ordenProduccion->estado_liquidacion_ensamble = 2;

                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();

                $id_radicado = $ordenProduccion->id_radicado;

                // Verificar si ya existe un ensamble abierto para esta orden
                $ensambleExistente = ordenes_produccion_ensamble::where('id_orden_produccion', $ordenProduccion->id)
                    ->whereNotNull('fecha_inicio')
                    ->whereNull('fecha_fin')
                    ->first();

                $ensambladores = implode(',', $datos->ids_ensamblador);

                if ($ensambleExistente) {
                    // Ya existe, se actualizan los ensambladores
                    $ensambleExistente->ids_ensambladores = $ensambladores;
                    $ensambleExistente->id_usuario_modifica = Auth::user()->id;
                    $ensambleExistente->updated_at = date('Y-m-d H:i:s');
                    $ensambleExistente->save();
                } else {
                    // No existe, se crea un nuevo registro de ensamble
                    ordenes_produccion_ensamble::create([
                        'id_orden_produccion' => $ordenProduccion->id,
                        'fecha_inicio' => date('Y-m-d'),
                        'fecha_fin' => null,
                        'total_dias' => 0,
                        'total_piezas' => 0,
                        'ids_ensambladores' => $ensambladores,
                        'estado' => 1,
                        'id_usuario_crea' => Auth::user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // Actualizar estado en control_ensamble (último id_radicado procesado)
            if (isset($id_radicado)) {
                control_ensamble::where('id_radicado', $id_radicado)
                    ->where('estado', 1)
                    ->update([
                        'estado' => 2,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se asignó el/los ensamblador/es de manera correcta.",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            // dd($th); // Puedes descomentar esto para debug
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }

        return json_encode($mensaje);
    }

    public function AsignarEnsamblador()
    {
        $datos = json_decode($_POST['data']);

        // dd($datos);
        try {
            // Obtener la orden de producción
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id_orden)->first();
            $ordenProduccion->estado_ensamble = 1;

            if (in_array($ordenProduccion->actividad, [1, 2, 3])) {
                $ordenProduccion->actividad = 4;
            }
            if ($ordenProduccion->fecha_liquidacion_ensamble == null || $ordenProduccion->fecha_liquidacion_ensamble == '') {
                $ordenProduccion->fecha_liquidacion_ensamble = date('Y-m-d');
            }

            $ordenProduccion->valor_liquidacion_ensamble = $datos->valor_liquidacion_ensamble;
            $ordenProduccion->estado_liquidacion_ensamble = 2;

            $ensambladores = implode(',', $datos->ids_ensamblador);
            $ordenProduccion->id_usuario_modifica = Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            // Actualizar estado en control_ensamble si aplica (puede omitirse si no es relevante en este flujo)
            control_ensamble::where('id_radicado', $ordenProduccion->id_radicado)
                ->where('estado', 1)
                ->update([
                    'estado' => 2,
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

            // Buscar si ya existe un registro de ensamble abierto
            $ensambleExistente = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->id_orden)
                ->whereNotNull('fecha_inicio')
                ->whereNull('fecha_fin')
                ->first();

            if ($ensambleExistente) {
                // Ya existe, actualizar ensambladores
                $ensambleExistente->ids_ensambladores = $ensambladores;
                $ensambleExistente->id_usuario_modifica = Auth::user()->id;
                $ensambleExistente->updated_at = date('Y-m-d H:i:s');
                $ensambleExistente->save();
            } else {
                // No existe, crear nuevo registro
                ordenes_produccion_ensamble::create([
                    'id_orden_produccion' => $datos->id_orden,
                    'fecha_inicio' => date('Y-m-d'),
                    'fecha_fin' => null,
                    'total_dias' => 0,
                    'ids_ensambladores' => $ensambladores,
                    'estado' => 1,
                    'id_usuario_crea' => Auth::user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se asignó el/los ensamblador/es de manera correcta",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }

        return json_encode($mensaje);
    }
    public function FinalizarEnsamble(){
        $datos = json_decode($_POST['data']);
        try {
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id_orden)->first();
            $ordenProduccion->estado_ensamble = 2;
            //cambiar la actividad a 5 solo si es igual a 1 o 2 o 3 o 4
            if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
                $ordenProduccion->actividad = $datos->actividad;
            }
            if ($ordenProduccion->fecha_liquidacion_ensamble == null || $ordenProduccion->fecha_liquidacion_ensamble == '') {
                $ordenProduccion->fecha_liquidacion_ensamble = date('Y-m-d');
            }
            $ordenProduccion->valor_liquidacion_ensamble = $datos->valor_liquidacion_ensamble;
            $ordenProduccion->estado_liquidacion_ensamble = 2;
            $ordenProduccion->id_usuario_modifica = Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            // Actualizar el estado en control_ensamble
            // control_ensamble::where('id_radicado', $ordenProduccion->id_radicado)
            //     ->where('estado', 2)
            //     ->update([
            //         'estado' => 3,
            //         'id_usuario_modifica' => Auth::user()->id,
            //         'updated_at' => date('Y-m-d H:i:s')
            //     ]);

            // Obtener los ensambladores
            $ensambladores = implode(',', $datos->ids_ensamblador);

            // Buscar si ya existe un registro de ensamble abierto
            $ensambleExistente = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->id_orden)
                ->whereNotNull('fecha_inicio')
                ->whereNull('fecha_fin')
                ->first();

            if ($ensambleExistente) {
                // Ya existe, actualizar ensambladores
                $fechaFin = date('Y-m-d');
                $fechaInicio = $ensambleExistente->fecha_inicio;
                $ensambleExistente->total_dias = (strtotime($fechaFin) - strtotime($fechaInicio)) / (60 * 60 * 24);
                $ensambleExistente->fecha_fin = $fechaFin;
                $ensambleExistente->ids_ensambladores = $ensambladores;
                $ensambleExistente->id_usuario_modifica = Auth::user()->id;
                $ensambleExistente->updated_at = date('Y-m-d H:i:s');
                $ensambleExistente->save();
            } else {
                // No existe, crear nuevo registro
                ordenes_produccion_ensamble::create([
                    'id_orden_produccion' => $datos->id_orden,
                    'fecha_inicio' => date('Y-m-d'),
                    'fecha_fin' => null,
                    'total_dias' => 0,
                    'ids_ensambladores' => $ensambladores,
                    'estado' => 1,
                    'id_usuario_crea' => Auth::user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            // Verificar y actualizar estado en control_corte
            $id_radicado = $ordenProduccion->id_radicado;

            $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->where('actividad', '!=', 0)
                ->pluck('estado_ensamble');

            if ($estadosEnsamble->isNotEmpty()) {
                // Convertimos todos los valores a enteros (null será 0)
                $estadosEnsamble = $estadosEnsamble->map(fn($estado) => (int) $estado);
                if ($estadosEnsamble->every(fn($estado) => $estado == 2)) {
                    // Todos son 2 (nulls convertidos a 0 evitarán esta condición)
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                } elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                    // Al menos uno es 1 o 2 → estado = 2
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se finalizó el ensamble de manera correcta",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function GuardarObservacionesControlEnsamble(){
        $datos = json_decode($_POST['data']);
        try {
            $ordenProduccion = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->id_orden)
                ->orderByDesc('id') // o cualquier campo relevante
                ->first();

            if ($ordenProduccion) {
                $ordenProduccion->observaciones = $datos->observaciones;
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el registro de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    // public function FinalizarEnsambleMultiple(){
    //     $datos = json_decode($_POST['data']);
    //     try {
    //         // Se procesan varias órdenes de producción
    //         $ordenesProduccion = ordenes_produccion_radicados::whereIn('id', $datos->ids_ordenes)->get();

    //         foreach ($ordenesProduccion as $ordenProduccion) {
    //             $ordenProduccion->estado_ensamble = 2;

    //             if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
    //                 $ordenProduccion->actividad = 9;
    //             }
    //             if ($ordenProduccion->fecha_liquidacion_ensamble == null || $ordenProduccion->fecha_liquidacion_ensamble == '') {
    //                 $ordenProduccion->fecha_liquidacion_ensamble = date('Y-m-d');
    //             }
    //             $ordenProduccion->valor_liquidacion_ensamble = $datos->valor_liquidacion_ensamble;
    //             $ordenProduccion->estado_liquidacion_ensamble = 2;

    //             $ordenProduccion->id_usuario_modifica = Auth::user()->id;
    //             $ordenProduccion->updated_at = date('Y-m-d H:i:s');
    //             $ordenProduccion->save();
    //             $id_radicado = $ordenProduccion->id_radicado;
    //         }
    //         $estadosEnsamble = DB::table('ordenes_produccion_radicados')
    //             ->where('id_radicado', $id_radicado)
    //             ->whereNotNull('orden_produccion')
    //             ->where('actividad', '!=', 0)
    //             ->pluck('estado_ensamble');

    //         if ($estadosEnsamble->isNotEmpty()) {
    //             // Convertimos todos los valores a enteros (null será 0)
    //             $estadosEnsamble = $estadosEnsamble->map(fn($estado) => (int) $estado);
    //             if ($estadosEnsamble->every(fn($estado) => $estado == 2)) {
    //                 // Todos son 2 (nulls convertidos a 0 evitarán esta condición)
    //                 control_ensamble::where('id_radicado', $id_radicado)
    //                     ->update([
    //                         'estado' => 3,
    //                         'id_usuario_modifica' => Auth::user()->id,
    //                         'updated_at' => date('Y-m-d H:i:s')
    //                     ]);
    //             } elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
    //                 // Al menos uno es 1 o 2 → estado = 2
    //                 control_ensamble::where('id_radicado', $id_radicado)
    //                     ->update([
    //                         'estado' => 2,
    //                         'id_usuario_modifica' => Auth::user()->id,
    //                         'updated_at' => date('Y-m-d H:i:s')
    //                     ]);
    //             }
    //         }
    //         $mensaje = [
    //             "Titulo" => "Éxito",
    //             "Respuesta" => "Se finalizó el ensamble de manera correcta",
    //             "Tipo" => "success"
    //         ];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = [
    //             "Titulo" => "Error",
    //             "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
    //             "Tipo" => "error"
    //         ];
    //     }
    //     return json_encode($mensaje);
    // }
    public function FinalizarEnsambleMultiple()
    {
        $datos = json_decode($_POST['data']);

        try {
            foreach ($datos->ordenes as $ordenData) {
                $ordenProduccion = ordenes_produccion_radicados::find($ordenData->id);

                if (!$ordenProduccion) {
                    continue; // O puedes lanzar un error si prefieres
                }

                $ordenProduccion->estado_ensamble = 2;

                if (in_array($ordenProduccion->actividad, [1, 2, 3, 4])) {
                    $ordenProduccion->actividad = $datos->actividad;
                }

                if (empty($ordenProduccion->fecha_liquidacion_ensamble)) {
                    $ordenProduccion->fecha_liquidacion_ensamble = date('Y-m-d');
                }

                $ordenProduccion->valor_liquidacion_ensamble = $ordenData->valor_liquidacion_ensamble;
                $ordenProduccion->estado_liquidacion_ensamble = 2;
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();

                // Guardamos el último id_radicado para usarlo después
                $id_radicado = $ordenProduccion->id_radicado;
            }

            // Verificar si todas las órdenes asociadas al radicado ya terminaron el ensamble
            if (isset($id_radicado)) {
                $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->where('actividad', '!=', 0)
                    ->pluck('estado_ensamble');

                if ($estadosEnsamble->isNotEmpty()) {
                    $estadosEnsamble = $estadosEnsamble->map(fn($estado) => (int) $estado);

                    if ($estadosEnsamble->every(fn($estado) => $estado === 2)) {
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 3,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    } elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 2,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    }
                }
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se finalizó el ensamble de manera correcta",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th); // Quitar en producción
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }

        return json_encode($mensaje);
    }


}
