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
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('ordenes_produccion_radicados as opr')
                        ->whereColumn('opr.id_radicado', 'control_vidrio.id_radicado')
                        ->whereExists(function ($q2) {
                            $q2->select(DB::raw(1))
                                ->from('consolidado_vidrios as cv')
                                ->where('cv.tipo_orden', 1) // Asegurarse de que sea tipo 1
                                ->whereColumn('cv.id_orden_produccion', 'opr.id');
                        });
                })
                ->select(
                    DB::raw('MIN(control_vidrio.id) as id'),
                    'control_vidrio.id_radicado',
                    'control_vidrio.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_vidrio.fecha',
                    'control_vidrio.consecutivo'
                )
                ->groupBy(
                    'control_vidrio.id_radicado',
                    'control_vidrio.estado',
                    'obras.nombre',
                    'radicaciones.consecutivo',
                    'control_vidrio.fecha',
                    'control_vidrio.consecutivo'
                )
                ->get();
            $operariosVidrio = DB::table('users')
                ->select('id', 'name')
                ->whereIn('id', function($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->where('role_id', 51);
                })
                // ->orWhereIn('id', function($query) {
                //     $query->select('user_id')
                //         ->from('role_user')
                //         ->where('role_id', 44);
                // })
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control vidrio de manera correcta","Tipo"=>"success","control_vidrio"=>$control_vidrio,"operariosVidrio"=>$operariosVidrio];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    // public function MostrarControlVidrio(){
    //     $datos = json_decode($_POST['data']);
    //     try {
    //             $id_radicado = DB::table('control_vidrio')
    //                 ->select('control_vidrio.id_radicado')
    //                 ->where('control_vidrio.id', $datos->id)
    //                 ->value('id_radicado');

    //             // 1. Obtener todas las OPEs relacionadas al radicado
    //             $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
    //                 ->select('id', 'numero_estructura', 'orden_produccion','estado_vidrio')
    //                 ->where('id_radicado', $id_radicado)
    //                 ->whereNotNull('orden_produccion')
    //                 ->get()
    //                 ->map(function ($item) {
    //                     $item->todos_seleccionados = false;
    //                     $item->consolidado_vidrios = [];
    //                     return $item;
    //                 });

    //                 // 2. Obtener todos los consolidados para esas OPEs
    //                 $consolidados = DB::table('consolidado_vidrios')
    //                 ->whereIn('id_orden_produccion', $ordenes_produccion_radicados->pluck('id'))
    //                 ->get()
    //                 ->map(function ($consolidado) {
    //                     // 3. Sumar la cantidad de sus registros en ordenes_produccion_vidrio
    //                     $cantidad_total = DB::table('ordenes_produccion_vidrio')
    //                         ->where('id_consolidado_vidrio', $consolidado->id)
    //                         ->sum(DB::raw('IFNULL(cantidad, 0)')); // Sumar cantidades, reemplazar nulls por 0

    //                     $consolidado->seleccionado = false;
    //                     $consolidado->total_vidrio = (int) $cantidad_total;

    //                     return $consolidado;
    //                 })
    //                 ->groupBy('id_orden_produccion'); // Agrupar por OPE

    //             // 4. Asignar a cada OPE su grupo de consolidados
    //             $ordenes_produccion_radicados->transform(function ($item) use ($consolidados) {
    //                 $item->consolidado_vidrios = $consolidados[$item->id] ?? collect();
    //                 return $item;
    //             });
    //         $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
    //     }
    //     return json_encode($mensaje);
    // }
    public function MostrarControlVidrio()
    {
        $datos = json_decode($_POST['data']);

        try {
            $id_radicado = DB::table('control_vidrio')
                ->where('id', $datos->id)
                ->value('id_radicado');

            // 1. Obtener todas las OPEs relacionadas al radicado
            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                ->select('id', 'numero_estructura', 'orden_produccion', 'estado_vidrio')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->get()
                ->map(function ($item) {
                    $item->todos_seleccionados = false;
                    $item->consolidado_vidrios = [];
                    return $item;
                });

            // // 2. Obtener todos los consolidados para esas OPEs
            // $consolidados = DB::table('consolidado_vidrios')
            // ->whereIn('id_orden_produccion', $ordenes_produccion_radicados->pluck('id'))
            // ->get()
            // ->map(function ($consolidado) {
            //     // 3. Sumar la cantidad de sus registros en ordenes_produccion_vidrio
            //     $cantidad_total = DB::table('ordenes_produccion_vidrio')
            //         ->where('id_consolidado_vidrio', $consolidado->id)
            //         ->sum(DB::raw('IFNULL(cantidad, 0)'));

            //     $consolidado->seleccionado = false;
            //     $consolidado->total_vidrio = (int) $cantidad_total;

            //     // NUEVO: Obtener los nombres de los responsables
            //     if (!empty($consolidado->ids_responsables)) {
            //         $ids_responsables = array_filter(
            //             array_map('trim', explode(',', $consolidado->ids_responsables)),
            //             fn($id) => is_numeric($id)
            //         );

            //         if (!empty($ids_responsables)) {
            //             $nombres_responsables = DB::table('users')
            //                 ->whereIn('id', $ids_responsables)
            //                 ->pluck('name')
            //                 ->toArray();
            //                 $consolidado->nombres_responsables = implode(' - ', $nombres_responsables);
            //         } else {
            //             $consolidado->nombres_responsables = '';
            //         }
            //     } else {
            //         $consolidado->nombres_responsables = '';
            //     }


            //     return $consolidado;
            // })
            // ->groupBy('id_orden_produccion');
            $consolidados = DB::table('consolidado_vidrios')
            ->whereIn('id_orden_produccion', $ordenes_produccion_radicados->pluck('id'))
            ->where('tipo_orden',1)
            ->get()
            ->map(function ($consolidado) {
                // Sumar cantidad total de vidrio
                $cantidad_total = DB::table('ordenes_produccion_vidrio')
                    ->where('id_consolidado_vidrio', $consolidado->id)
                    ->sum(DB::raw('IFNULL(cantidad, 0)'));

                $consolidado->seleccionado = false;
                $consolidado->total_vidrio = (int) $cantidad_total;

                // Convertir ids_responsables a array numérico
                $ids_responsables = [];
                if (!empty($consolidado->ids_responsables)) {
                    $ids_responsables = array_filter(
                        array_map('trim', explode(',', $consolidado->ids_responsables)),
                        fn($id) => is_numeric($id)
                    );
                }

                // Asignar como array
                $consolidado->ids_responsables = $ids_responsables;

                // Obtener nombres si hay IDs válidos
                if (!empty($ids_responsables)) {
                    $nombres_responsables = DB::table('users')
                        ->whereIn('id', $ids_responsables)
                        ->pluck('name')
                        ->toArray();

                    $consolidado->nombres_responsables = implode(' - ', $nombres_responsables);
                } else {
                    $consolidado->nombres_responsables = '';
                }

                return $consolidado;
            })
            ->groupBy('id_orden_produccion');



            // 5. Asignar a cada OPE su grupo de consolidados
            $ordenes_produccion_radicados = $ordenes_produccion_radicados->filter(function ($item) use ($consolidados) {
                return isset($consolidados[$item->id]) && $consolidados[$item->id]->count() > 0;
            })->map(function ($item) use ($consolidados) {
                $item->consolidado_vidrios = $consolidados[$item->id];
                return $item;
            })->values(); // Reindexar colección

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se listó control corte de manera correcta",
                "Tipo" => "success",
                "ordenes_produccion_radicados" => $ordenes_produccion_radicados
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
                'cantidad' => $datos->cantidad,
                'observaciones' => $datos->observaciones ?? null,
                'estado' => 1,
                'id_usuario_crea' => Auth::user()->id,
                'created_at' =>  date('Y-m-d H:i:s'),
                'id_usuario_modifica' => Auth::user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Obtener consolidado antes de actualizar
            $consolidado = DB::table('consolidado_vidrios')
                ->where('id', $datos->id_consolidado_vidrio)
                ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                ->first();

            // Actualizar estado del consolidado
            DB::table('consolidado_vidrios')
                ->where('id', $datos->id_consolidado_vidrio)
                ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                ->update(['estado' => $datos->estado]);

            // Verificar estado de todos los consolidados de la OPE
            $estadoConsolidados = DB::table('consolidado_vidrios')
                ->where('id_orden_produccion', $consolidado->id_orden_produccion)
                ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                ->pluck('estado');

            if ($estadoConsolidados->isNotEmpty()) {
                $estadoConsolidados = $estadoConsolidados->map(fn($estado) => (int) $estado);
                $nuevoEstado = $estadoConsolidados->every(fn($estado) => $estado == 2) ? 2 : 1;

                DB::table('ordenes_produccion_radicados')
                    ->where('id', $consolidado->id_orden_produccion)
                    ->update(['estado_vidrio' => $nuevoEstado]);
            }

            //necesito que busque en ordenes_produccion_radicados donde la actividad sea diferente a 0 y verifique si el estado_vidrio es 2
            $ordenesProduccion = DB::table('ordenes_produccion_radicados as opr')
                ->where('opr.id_radicado', $consolidado->id_radicado)
                ->whereNotNull('opr.orden_produccion')
                ->where('opr.actividad', '!=', 0)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('consolidado_vidrios as cv')
                        ->where('cv.tipo_orden', 1) // Asegurarse de que sea tipo 1
                        ->whereColumn('cv.id_orden_produccion', 'opr.id');
                })
                ->pluck('opr.estado_vidrio');

            if ($ordenesProduccion->isNotEmpty()) {
                $estadoControlVidrio = $ordenesProduccion->every(fn($estado) => $estado == 2) ? 3 : 2;
                DB::table('control_vidrio')
                    ->where('id_radicado', $consolidado->id_radicado)
                    ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                    ->update(['estado' => $estadoControlVidrio]);
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardó el control de vidrio correctamente.","Tipo"=>"success", "nuevoEstado" => $nuevoEstado];
        } catch (\Throwable $th) {
            // Log::error($th); // mejor que dd en producción
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }

    public function ListarDetallesVidrio(){
        $datos = json_decode($_POST['data']);
        $ordenes_produccion_vidrio = [];
        try {
            $ordenes_produccion_vidrio = DB::table('ordenes_produccion_vidrio')
                ->where('id_consolidado_vidrio', $datos->id_consolidado_vidrio)
                ->get();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listaron los detalles de vidrio correctamente.","Tipo"=>"success","ordenes_produccion_vidrio"=>$ordenes_produccion_vidrio];
        } catch (\Throwable $th) {
            // Log::error($th); // mejor que dd en producción
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }
    public function MostrarDetalleVidrio(){
        $datos = json_decode($_POST['data']);
        $registroControl = "";
        try {
            $registroControl = DB::table('ordenes_produccion_vidrio')
                ->where('id', $datos->id)
                ->first();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listaron los detalles de vidrio correctamente.","Tipo"=>"success","registroControl"=>$registroControl];
        } catch (\Throwable $th) {
            // Log::error($th); // mejor que dd en producción
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }
    public function FinalizarVidrioMultiple()
    {
        $datos = json_decode($_POST['data']); // o request()->input('data');

        $ordenesModificadas = []; // Para guardar objetos con id_orden y estado_vidrio

        try {
            foreach ($datos->registros as $registro) {
                $fechaInicio = $registro->fecha_inicio;
                $fechaFin = date('Y-m-d');
                $totalDias = round((strtotime($fechaFin) - strtotime($fechaInicio)) / (60 * 60 * 24));

                // Guardar registro en ordenes_produccion_vidrio
                $registroVidrio = ordenes_produccion_vidrio::create([
                    'id_consolidado_vidrio' => $registro->id_consolidado_vidrio,
                    'fecha_inicio' => $fechaInicio,
                    'fecha_fin' => $fechaFin,
                    'total_dias' => $totalDias,
                    'cantidad' => $registro->cantidad,
                    'observaciones' => $registro->observaciones ?? null,
                    'estado' => $registro->estado,
                    'id_usuario_crea' => Auth::user()->id,
                    'created_at' =>  date('Y-m-d H:i:s'),
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' =>  date('Y-m-d H:i:s'),
                ]);

                // Obtener consolidado antes de actualizar
                $consolidado = DB::table('consolidado_vidrios')
                    ->where('id', $registro->id_consolidado_vidrio)
                    ->first();

                // Actualizar estado del consolidado
                DB::table('consolidado_vidrios')
                    ->where('id', $registro->id_consolidado_vidrio)
                    ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                    ->update(['estado' => $registro->estado]);

                // Verificar estado de todos los consolidados de la OPE
                $estadoConsolidados = DB::table('consolidado_vidrios')
                    ->where('id_orden_produccion', $consolidado->id_orden_produccion)
                    ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                    ->pluck('estado');

                if ($estadoConsolidados->isNotEmpty()) {
                    $estadoConsolidados = $estadoConsolidados->map(fn($estado) => (int) $estado);
                    $nuevoEstado = $estadoConsolidados->every(fn($estado) => $estado == 2) ? 2 : 1;

                    DB::table('ordenes_produccion_radicados')
                        ->where('id', $consolidado->id_orden_produccion)
                        ->update(['estado_vidrio' => $nuevoEstado]);

                    // Buscar si ya existe la orden en el array
                    $yaExiste = false;
                    foreach ($ordenesModificadas as &$orden) {
                        if ($orden['id_orden'] == $consolidado->id_orden_produccion) {
                            $orden['estado_vidrio'] = $nuevoEstado; // actualizar si ya existe
                            $yaExiste = true;
                            break;
                        }
                    }
                    if (!$yaExiste) {
                        $ordenesModificadas[] = [
                            'id_orden' => $consolidado->id_orden_produccion,
                            'estado_vidrio' => $nuevoEstado,
                        ];
                    }
                }

                // Verificar y actualizar estado del control_vidrio
                $ordenesProduccion = DB::table('ordenes_produccion_radicados as opr')
                    ->where('opr.id_radicado', $consolidado->id_radicado)
                    ->whereNotNull('opr.orden_produccion')
                    ->where('opr.actividad', '!=', 0)
                    ->whereExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('consolidado_vidrios as cv')
                            ->where('cv.tipo_orden', 1) // Asegurarse de que sea tipo 1
                            ->whereColumn('cv.id_orden_produccion', 'opr.id');
                    })
                    ->pluck('opr.estado_vidrio');

                if ($ordenesProduccion->isNotEmpty()) {
                    $estadoControlVidrio = $ordenesProduccion->every(fn($estado) => $estado == 2) ? 3 : 2;
                    DB::table('control_vidrio')
                        ->where('id_radicado', $consolidado->id_radicado)
                        ->update(['estado' => $estadoControlVidrio]);
                }
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se finalizó correctamente.",
                "Tipo" => "success",
                "OrdenesModificadas" => $ordenesModificadas
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contacte al administrador.",
                "Tipo" => "error"
            ];
        }

        return response()->json($mensaje);
    }

    public function AsignarResponsableVidrio(){
        $datos = json_decode($_POST['data']);
        try {
            $idsResponsables = implode(',', $datos->ids_responsables);

            DB::table('consolidado_vidrios')
                ->where('id', $datos->id_consolidado_vidrio)
                ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                ->update([
                    'ids_responsables' => $idsResponsables,
                    'id_usuario_modifica' => auth()->id(),   // O el ID del usuario que corresponda
                    'updated_at' =>  date('Y-m-d H:i:s'),
                ]);

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se asignó el responsable correctamente.","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }
    public function AsignarResponsablesMultiplesVidrio(){
        $datos = json_decode($_POST['data']);
        try {
            foreach ($datos->registros as $registro) {
                $idsResponsables = implode(',', $registro->ids_responsables);

                DB::table('consolidado_vidrios')
                    ->where('id', $registro->id_consolidado_vidrio)
                    ->where('tipo_orden', 1) // Asegurarse de que sea tipo 1
                    ->update([
                        'ids_responsables' => $idsResponsables,
                        'id_usuario_modifica' => auth()->id(),   // O el ID del usuario que corresponda
                        'updated_at' =>  date('Y-m-d H:i:s'),
                    ]);
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se asignaron los responsables correctamente.","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salió mal. Contacte al administrador.","Tipo"=>"error"];
        }
        return response()->json($mensaje);
    }

}
