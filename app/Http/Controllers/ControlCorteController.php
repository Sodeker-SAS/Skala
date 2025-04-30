<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\control_corte;
use App\Models\ordenes_produccion_corte;
use App\Models\ordenes_produccion_radicados;
use App\Models\control_troquelado;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
date_default_timezone_set('America/Bogota');

class ControlCorteController extends Controller
{
    public function index()
    {
        return view('control_corte.index');
    }

    // public function GenerarOrdenCorte(){
    //     $datos = json_decode($_POST['data']);
    //     dd($datos);
    //     try {

    //         $control_pintura_lines = DB::table('control_pintura_lines')
    //             ->select('control_pintura_lines.*')
    //             ->whereIn('control_pintura_lines.id_control_pintura', $datos->ids_control_pintura)
    //             ->get();

    //         // Agrupar por combinación id_control_pintura - id_radicado
    //         $grupos = $control_pintura_lines->groupBy(function ($item) {
    //             return $item->id_control_pintura . '-' . $item->id_radicado;
    //         });

    //         foreach ($grupos as $grupo) {
    //             $first = $grupo->first();
    //             $id_control_pintura = $first->id_control_pintura;
    //             $id_radicado = $first->id_radicado;

    //             $control = control_corte::where('estado', '!=', 0)->orderBy('id', 'desc')->first();
    //             $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
    //             $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

    //             $fechaActual = date('Y-m-d');
    //             $fechaHoraActual = date('Y-m-d H:i:s');

    //             $control_corte = new control_corte();
    //             $control_corte->id_control_pintura = $id_control_pintura;
    //             $control_corte->id_radicado = $id_radicado;
    //             $control_corte->consecutivo = $consecutivo;
    //             $control_corte->fecha = $fechaActual;
    //             $control_corte->estado = 1;
    //             $control_corte->id_usuario_crea = Auth::user()->id;
    //             $control_corte->id_usuario_modifica = Auth::user()->id;
    //             $control_corte->created_at = $fechaHoraActual;
    //             $control_corte->updated_at = $fechaHoraActual;
    //             $control_corte->save();

    //             $estadosCorte = DB::table('ordenes_produccion_radicados')
    //                 ->where('id_radicado', $id_radicado)
    //                 // ->where('estado', 2)
    //                 ->whereNotNull('orden_produccion')
    //                 ->pluck('estado_corte');

    //             if ($estadosCorte->isNotEmpty()) {
    //                 if ($estadosCorte->every(fn($estado) => $estado == 2)) {
    //                     $nuevoEstado = 3;
    //                 } elseif ($estadosCorte->contains(1) || $estadosCorte->contains(2)) {
    //                     $nuevoEstado = 2;
    //                 } else {
    //                     $nuevoEstado = null;
    //                 }

    //                 if (!is_null($nuevoEstado)) {
    //                     control_corte::where('id_radicado', $id_radicado)
    //                         ->update([
    //                             'estado' => $nuevoEstado,
    //                             'id_usuario_modifica' => Auth::user()->id,
    //                             'updated_at' => $fechaHoraActual
    //                         ]);
    //                 }
    //             }
    //         }



    //         $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se genero la orden de manera correcta","Tipo"=>"success"];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
    //     }
    //     return json_encode($mensaje);
    // }
    public function GenerarOrdenCorte()
    {
        $datos = json_decode($_POST['data']);
        try {
            $fechaActual = date('Y-m-d');
            $fechaHoraActual = date('Y-m-d H:i:s');
            $id_usuario = Auth::user()->id;
            $idsControlPinturaCreados = []; // Para seguimiento de los que sí se crearon

            if ($datos->tipo == "todos") {
                $control_pintura_lines = DB::table('control_pintura_lines')
                    ->select('control_pintura_lines.*')
                    ->whereIn('control_pintura_lines.id_control_pintura', $datos->ids_control_pintura)
                    ->get();

                $grupos = $control_pintura_lines->groupBy(function ($item) {
                    return $item->id_control_pintura . '-' . $item->id_radicado;
                });

            } else if ($datos->tipo == "seleccionados") {
                $grupos = collect();

                foreach ($datos->ids_control_pintura as $item) {
                    foreach ($item->radicados as $radicado) {
                        $grupo = new \stdClass();
                        $grupo->id_control_pintura = $item->id_control_pintura;
                        $grupo->id_radicado = $radicado;
                        $grupos->push([$item->id_control_pintura . '-' . $radicado => collect([$grupo])]);
                    }
                }

                $grupos = $grupos->collapse();
            }

            foreach ($grupos as $grupo) {
                $first = $grupo->first();
                $id_control_pintura = $first->id_control_pintura;
                $id_radicado = $first->id_radicado;

                // Verificar si ya existe
                $yaExiste = control_corte::where('id_control_pintura', $id_control_pintura)
                    ->where('id_radicado', $id_radicado)
                    ->exists();

                if ($yaExiste) {
                    continue;
                }

                // Generar consecutivo
                $control = control_corte::where('estado', '!=', 0)->orderBy('id', 'desc')->first();
                $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

                // Crear orden
                $control_corte = new control_corte();
                $control_corte->id_control_pintura = $id_control_pintura;
                $control_corte->id_radicado = $id_radicado;
                $control_corte->consecutivo = $consecutivo;
                $control_corte->fecha = $fechaActual;
                $control_corte->estado = 1;
                $control_corte->id_usuario_crea = $id_usuario;
                $control_corte->id_usuario_modifica = $id_usuario;
                $control_corte->created_at = $fechaHoraActual;
                $control_corte->updated_at = $fechaHoraActual;
                $control_corte->save();

                // Guardar id_control_pintura afectado
                $idsControlPinturaCreados[] = $id_control_pintura;

                // Actualizar estado de corte si aplica
                $estadosCorte = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->pluck('estado_corte');


                if ($estadosCorte->isNotEmpty()) {

                    if ($estadosCorte->contains(2)) {
                        // Generar orden de troquelado si no existe
                        $existe = control_troquelado::where('id_radicado', $id_radicado)->exists();
                        if (!$existe) {
                            // Buscar una orden de corte cualquiera con ese id_radicado
                            $corte = control_corte::where('id_radicado', $id_radicado)->orderBy('id')->first();
                            $control = control_troquelado::orderBy('id', 'desc')->first();
                            $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                            $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

                            // Verificar estado_troquelado de las órdenes de producción relacionadas
                            $radicadosTroquelado = DB::table('ordenes_produccion_radicados')
                                ->where('id_radicado', $id_radicado)
                                ->whereNotNull('orden_produccion')
                                ->pluck('estado_troquelado');

                            $estado_troquelado = 1; // Valor por defecto

                            if ($radicadosTroquelado->every(fn($estado) => $estado == 2)) {
                                $estado_troquelado = 3;
                            } elseif ($radicadosTroquelado->contains(1) || $radicadosTroquelado->contains(2)) {
                                $estado_troquelado = 2;
                            } elseif ($radicadosTroquelado->every(fn($estado) => is_null($estado))) {
                                $estado_troquelado = 1;
                            }
                            control_troquelado::create([
                                'consecutivo'         => $consecutivo,
                                'fecha'               => now(),
                                'id_control_corte'    => $corte->id,
                                'id_radicado'         => $id_radicado,
                                'estado'              => $estado_troquelado,
                                'id_usuario_crea'     => Auth::user()->id,
                                'created_at'          => now(),
                                'updated_at'          => now(),
                            ]);
                        }
                    }



                    if ($estadosCorte->every(fn($estado) => $estado == 2)) {
                        $nuevoEstado = 3;
                    } elseif ($estadosCorte->contains(1) || $estadosCorte->contains(2)) {
                        $nuevoEstado = 2;
                    } else {
                        $nuevoEstado = null;
                    }

                    if (!is_null($nuevoEstado)) {
                        control_corte::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => $nuevoEstado,
                                'id_usuario_modifica' => $id_usuario,
                                'updated_at' => $fechaHoraActual
                            ]);
                    }
                }
            }

            // ------------------------
            // Estado de las órdenes por id_control_pintura
            // ------------------------
            $idsUnicos = array_unique($idsControlPinturaCreados);
            $estadosOrdenCorte = [];

            foreach ($idsUnicos as $idControl) {
                $radicados = DB::table('control_pintura_lines')
                    ->where('id_control_pintura', $idControl)
                    ->whereNotNull('id_radicado')
                    ->pluck('id_radicado')
                    ->unique()
                    ->values();

                $estado = null;

                if ($radicados->isNotEmpty()) {
                    $total = $radicados->count();

                    $radicadosConOrden = DB::table('control_corte')
                        ->where('id_control_pintura', $idControl)
                        ->whereIn('id_radicado', $radicados)
                        ->select('id_radicado')
                        ->distinct()
                        ->pluck('id_radicado')
                        ->unique()
                        ->count();

                    if ($radicadosConOrden == 0) {
                        $estado = null;
                    } elseif ($radicadosConOrden < $total) {
                        $estado = 1;
                    } else {
                        $estado = 2;
                    }
                }

                $estadosOrdenCorte[] = [
                    'id' => $idControl,
                    'orden_corte' => $estado
                ];
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se generó la orden de manera correcta",
                "Tipo" => "success",
                "control_pintura_estados" => $estadosOrdenCorte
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

    public function ListarControlCorte(){
        $control_corte = [];
        try {
            $control_corte = DB::table('control_corte')
                ->join('radicaciones', 'control_corte.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    DB::raw('MIN(control_corte.id) as id'), // o MAX si prefieres
                    'control_corte.id_radicado',
                    'control_corte.estado',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_corte.fecha',
                    'control_corte.consecutivo'
                )
                ->groupBy('control_corte.id_radicado', 'control_corte.estado', 'obras.nombre', 'radicaciones.consecutivo')
                ->get();

            $operariosCorte = DB::table('users')
                ->select('id', 'name')
                ->whereIn('id', function($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->where('role_id', 39);
                })
                ->orWhereIn('id', function($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->where('role_id', 40);
                })
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","control_corte"=>$control_corte,"operariosCorte"=>$operariosCorte];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlCorte(){
        $datos = json_decode($_POST['data']);
        try {
            $id_radicado = DB::table('control_corte')
                ->select('control_corte.id_radicado')
                ->where('control_corte.id', $datos->id)
                ->value('id_radicado');

                $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                    ->leftJoin('ordenes_produccion_corte', 'ordenes_produccion_radicados.id', '=', 'ordenes_produccion_corte.id_orden_produccion')
                    ->select(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.numero_estructura',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_perfiles_total',
                        'ordenes_produccion_radicados.estado_corte',
                        DB::raw('GROUP_CONCAT(DISTINCT ordenes_produccion_corte.ids_cortadores SEPARATOR ",") as all_cortadores'),
                        DB::raw('COALESCE(SUM(ordenes_produccion_corte.total_cortes), 0) as total_cortado'),
                        'ordenes_produccion_radicados.ids_cortadores as ids_cortadores_radicado',
                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    // ->where('ordenes_produccion_radicados.estado', 2)
                    ->groupBy(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_perfiles_total'
                    )
                    ->orderByRaw('
                        CASE
                            WHEN ordenes_produccion_radicados.estado_corte IS NULL OR ordenes_produccion_radicados.estado_corte = 0 THEN 0
                            WHEN ordenes_produccion_radicados.estado_corte = 1 THEN 0
                            WHEN ordenes_produccion_radicados.estado_corte = 2 THEN 1
                            ELSE 2
                        END
                    ')
                    ->get()
                    ->map(function ($item) {
                        $item->seleccionado = false;

                        // Si no viene nada desde ordenes_produccion_corte, usamos el campo directo de radicados
                        $cortadores_raw = !empty($item->all_cortadores) ? $item->all_cortadores : $item->ids_cortadores_radicado;

                        if (!empty($cortadores_raw)) {
                            $ids = array_filter(explode(',', $cortadores_raw));
                            $ids = array_unique(array_map('intval', $ids));
                            $nombres = User::whereIn('id', $ids)->pluck('name')->toArray();
                        } else {
                            $ids = [];
                            $nombres = [];
                        }

                        $item->ids_cortador = $ids;
                        $item->nombre_cortador = implode(' - ', $nombres);
                        return $item;
                    });
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarDetalleControlCorte(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {
            foreach ($datos->ordenes as $orden) {

                // Obtener la orden de producción correspondiente
                $ordenProduccion = ordenes_produccion_radicados::where('id', $orden->id)->first();

                if (!$ordenProduccion) {
                    continue;
                }

                // Calcular perfiles terminados previamente
                $cantidadPerfilesOrden = $ordenProduccion->cantidad_perfiles_total;
                $cantidadPerfilesTerminados = ordenes_produccion_corte::where('id_orden_produccion', $orden->id)
                    ->where('estado', 1)
                    ->sum('cantidad_perfiles');

                $cantidadPerfiles = $orden->cantidad + $cantidadPerfilesTerminados;

                // Convertir cortadores si viene como array
                $cortadores = isset($orden->ids_cortador) && is_array($orden->ids_cortador)
                    ? implode(',', $orden->ids_cortador)
                    : null;

                // Calcular total de días
                $fechaInicio = $datos->fecha;
                $fechaFin = date('Y-m-d');
                $totalDias = round((strtotime($fechaFin) - strtotime($fechaInicio)) / (60 * 60 * 24));

                // Crear registro de corte
                ordenes_produccion_corte::create([
                    'id_orden_produccion'  => $orden->id,
                    'fecha_inicio'         => $fechaInicio,
                    'fecha_fin'            => $fechaFin,
                    'total_dias'           => $totalDias,
                    'total_cortes'         => $orden->cantidad,
                    'cantidad_perfiles'    => $orden->cantidad,
                    'ids_cortadores'       => $cortadores,
                    'observaciones'        => $orden->observaciones ?? null,
                    'estado'               => 1,
                    'id_usuario_crea'      => Auth::user()->id,
                    'created_at'           => date('Y-m-d H:i:s'),
                    'id_usuario_modifica'  => Auth::user()->id,
                    'updated_at'           => date('Y-m-d H:i:s'),
                ]);

                // Actualizar orden de producción
                $ordenProduccion->estado_corte = $orden->estado_corte;

                // Actualizar actividad según reglas
                if ($ordenProduccion->actividad == 1 && $orden->estado_corte == 1) {
                    $ordenProduccion->actividad = 2;
                } elseif (
                    ($ordenProduccion->actividad == 1 || $ordenProduccion->actividad == 2) &&
                    $orden->estado_corte == 2
                ) {
                    $ordenProduccion->actividad = 3;
                }

                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();


                // Verificar y actualizar estado en control_corte
                $id_radicado = $ordenProduccion->id_radicado;

                if ($orden->estado_corte == 2) {
                    //generar orden de troquelado si no existe
                    $existe = control_troquelado::where('id_radicado', $id_radicado)->exists();
                    if (!$existe) {
                        // Buscar una orden de corte cualquiera con ese id_radicado
                        $corte = control_corte::where('id_radicado', $id_radicado)->orderBy('id')->first();
                        $control = control_troquelado::orderBy('id', 'desc')->first();
                        $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                        $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

                        // Verificar estado_troquelado de las órdenes de producción relacionadas
                        $radicados = DB::table('ordenes_produccion_radicados')
                            ->where('id_radicado', $id_radicado)
                            ->whereNotNull('orden_produccion')
                            ->pluck('estado_troquelado');

                        $estado_troquelado = 1; // Valor por defecto

                        if ($radicados->every(fn($estado) => $estado == 2)) {
                            $estado_troquelado = 3;
                        } elseif ($radicados->contains(1) || $radicados->contains(2)) {
                            $estado_troquelado = 2;
                        } elseif ($radicados->every(fn($estado) => is_null($estado))) {
                            $estado_troquelado = 1;
                        }
                        control_troquelado::create([
                            'consecutivo'         => $consecutivo,
                            'fecha'               => now(),
                            'id_control_corte'    => $corte->id,
                            'id_radicado'         => $id_radicado,
                            'estado'              => $estado_troquelado,
                            'id_usuario_crea'     => Auth::user()->id,
                            'created_at'          => now(),
                            'updated_at'          => now(),
                        ]);
                    }
                }

                $estadosCorte = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    // ->where('estado', 2)
                    ->pluck('estado_corte');

                if ($estadosCorte->isNotEmpty()) {
                    if ($estadosCorte->every(fn($estado) => $estado == 2)) {
                        // Todos tienen estado_corte = 2 → estado = 3
                        control_corte::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 3,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    } elseif ($estadosCorte->contains(1) || $estadosCorte->contains(2)) {
                        // Al menos uno tiene estado_corte = 1 → estado = 2
                        control_corte::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 2,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    }
                    // Si no todos son 2 y ninguno es 1 → no hacer nada
                }

            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el detalle de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarCortadorControlCorte(){
        $datos = json_decode($_POST['data']);
        try {
            //buscar en ordenes_produccion_radicados y actualizar ids_cortadores
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id_orden)->first();
            $ordenProduccion->ids_cortadores = implode(',', $datos->ids_cortador);
            $ordenProduccion->save();
            control_corte::where('id_radicado', $ordenProduccion->id_radicado)
            ->where('estado', 1)
            ->update([
                'estado' => 2,
                'id_usuario_modifica' => Auth::user()->id,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el detalle de manera correcta","Tipo"=>"success","id_radicado"=>$ordenProduccion->id_radicado];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
}
