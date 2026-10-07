<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\control_corte;
use App\Models\ordenes_produccion_corte;
use App\Models\ordenes_produccion_radicados;
use App\Services\NotificacionDevolucionService;
use App\Models\control_troquelado;
use App\Models\control_vidrio;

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
    // public function GenerarOrdenCorte()
    // {
    //     $datos = json_decode($_POST['data']);
    //     try {
    //         $fechaActual      = date('Y-m-d');
    //         $fechaHoraActual  = date('Y-m-d H:i:s');
    //         $id_usuario       = Auth::user()->id;
    //         $idsControlPinturaCreados = [];
    //         $radicadosAVerificar = collect();
    //         $grupos = collect();

    //         // Agrupamos por id_control_pintura y id_radicado
    //         foreach ($datos->radicados_seleccionados as $item) {
    //             $grupo = new \stdClass();
    //             $grupo->id_control_pintura = $item->id_control_pintura;
    //             $grupo->id_radicado        = $item->id_radicado;
    //             $grupos->push([
    //                 $item->id_control_pintura . '-' . $item->id_radicado
    //                     => collect([$grupo])
    //             ]);
    //             $radicadosAVerificar->push($item->id_radicado);
    //         }
    //         $grupos = $grupos->collapse();

    //         // 1) Detectar qué radicados YA tienen orden de producción
    //         $radicadosConOrdenProduccion = DB::table('ordenes_produccion_radicados')
    //             ->whereIn('id_radicado', $radicadosAVerificar)
    //             ->pluck('id_radicado')
    //             ->unique();

    //         // 2) Detectar cuáles NO tienen orden de producción
    //         $radicadosSinOrdenProduccion = $radicadosAVerificar->diff($radicadosConOrdenProduccion);

    //         // Variables para separar permitidos (idTipo 2/3) e impedidos
    //         $radicadosPermitir = [];
    //         $radicadosImpedir  = [];
    //         $radicadosGeneradosTipo23 = [];

    //         if ($radicadosSinOrdenProduccion->isNotEmpty()) {
    //             foreach ($radicadosSinOrdenProduccion as $idRad) {
    //                 $registroRad = DB::table('radicaciones')
    //                     ->select('id', 'consecutivo', 'idTipo','idContrato')
    //                     ->where('id', $idRad)
    //                     ->first();

    //                 if (! $registroRad) {
    //                     // No existe el radicado en radicaciones
    //                     $radicadosImpedir[] = "(id $idRad no existe en radicaciones)";
    //                     continue;
    //                 }

    //                 if ($registroRad->idTipo == 2 || $registroRad->idTipo == 3) {
    //                     // 2.a) Creamos automáticamente un registro en ordenes_produccion_radicados
    //                     // DB::table('ordenes_produccion_radicados')->insert([
    //                     //     'id_radicado'       => $registroRad->id,
    //                     //     'id_contrato'       => $registroRad->idContrato,
    //                     //     'orden_produccion'  => 'Sin Definir',
    //                     //     'cantidad_perfiles_unit' => 0,
    //                     //     'cantidad_perfiles_total' => 0,
    //                     //     'actividad'         => 1,
    //                     //     'estado'            => 2, // Estado activo
    //                     //     'id_usuario_crea'   => $id_usuario,
    //                     //     'id_usuario_modifica' => $id_usuario,
    //                     //     'created_at'        => $fechaHoraActual,
    //                     //     'updated_at'        => $fechaHoraActual,
    //                     // ]);
    //                     $radicadosPermitir[] = $idRad;
    //                     $radicadosGeneradosTipo23[] = $idRad;
    //                 } else {
    //                     // 2.b) Si no es tipo 2 ni 3, lo marcamos como impedido
    //                     $radicadosImpedir[] = $registroRad->consecutivo;
    //                 }
    //             }

    //             // 3) Recalculamos radicadosConOrdenProduccion para incluir los recién insertados
    //             $radicadosConOrdenProduccion = DB::table('ordenes_produccion_radicados')
    //                 ->whereIn('id_radicado', $radicadosAVerificar)
    //                 ->pluck('id_radicado')
    //                 ->unique();
    //         }

    //         // 4) Recorremos cada grupo y solo procesamos los radicados que efectivamente ahora tienen orden.
    //         foreach ($grupos as $grupo) {
    //             $first              = $grupo->first();
    //             $id_control_pintura = $first->id_control_pintura;
    //             $id_radicado        = $first->id_radicado;

    //             // Si este radicado NO está en $radicadosConOrdenProduccion, lo saltamos
    //             if (! $radicadosConOrdenProduccion->contains($id_radicado)) {
    //                 continue;
    //             }

    //             // Verificar si ya existe control_corte / control_vidrio
    //             $yaExisteCorte = control_corte::where('id_radicado', $id_radicado)
    //                 ->exists();

    //             $yaExisteVidrio = control_vidrio::where('id_radicado', $id_radicado)
    //                 ->exists();

    //             // 1) Si no existe registro en control_corte, lo creamos siempre
    //             if (!$yaExisteCorte) {
    //                 $control = control_corte::where('estado', '!=', 0)
    //                     ->orderBy('id', 'desc')
    //                     ->first();
    //                 $consecutivo = $control ? ((int)$control->consecutivo + 1) : 1;
    //                 $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

    //                 $control_corte = new control_corte();
    //                 $control_corte->id_control_pintura  = $id_control_pintura;
    //                 $control_corte->id_radicado         = $id_radicado;
    //                 $control_corte->consecutivo         = $consecutivo;
    //                 $control_corte->fecha               = $fechaActual;
    //                 $control_corte->estado              = in_array($id_radicado, $radicadosGeneradosTipo23) ? 3 : 1;
    //                 $control_corte->tipo_orden          = in_array($id_radicado, $radicadosGeneradosTipo23) ? 1 : null;
    //                 $control_corte->id_usuario_crea     = $id_usuario;
    //                 $control_corte->id_usuario_modifica = $id_usuario;
    //                 $control_corte->created_at          = $fechaHoraActual;
    //                 $control_corte->updated_at          = $fechaHoraActual;
    //                 $control_corte->save();
    //             }

    //             // 2) Sólo creamos en control_vidrio si NO es uno de los radicadosGeneradosTipo23
    //             if (!$yaExisteVidrio) {
    //                 $controlVidrioAnterior = control_vidrio::where('estado', '!=', 0)
    //                     ->orderBy('id', 'desc')
    //                     ->first();
    //                 $consecutivoVidrio = $controlVidrioAnterior
    //                     ? ((int)$controlVidrioAnterior->consecutivo + 1)
    //                     : 1;
    //                 $consecutivoVidrio = str_pad($consecutivoVidrio, 3, "0", STR_PAD_LEFT);

    //                 $control_vidrio = new control_vidrio();
    //                 $control_vidrio->id_control_pintura  = $id_control_pintura;
    //                 $control_vidrio->id_radicado         = $id_radicado;
    //                 $control_vidrio->consecutivo         = $consecutivoVidrio;
    //                 $control_vidrio->fecha               = $fechaActual;
    //                 $control_vidrio->estado              = 1;
    //                 $control_vidrio->id_usuario_crea     = $id_usuario;
    //                 $control_vidrio->id_usuario_modifica = $id_usuario;
    //                 $control_vidrio->created_at          = $fechaHoraActual;
    //                 $control_vidrio->updated_at          = $fechaHoraActual;
    //                 $control_vidrio->save();
    //             }

    //             $idsControlPinturaCreados[] = $id_control_pintura;

    //             // Lógica de estados de corte y troquelado
    //             $estadosCorte = DB::table('ordenes_produccion_radicados')
    //                 ->where('id_radicado', $id_radicado)
    //                 ->whereNotNull('orden_produccion')
    //                 // ->where('actividad', '!=', 0)
    //                 ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
    //                 ->pluck('estado_corte');
    //             if ($estadosCorte->isNotEmpty()) {
    //                 if ($estadosCorte->contains(2)) {
    //                     $existe = control_troquelado::where('id_radicado', $id_radicado)->exists();
    //                     if (! $existe) {
    //                         $corte = control_corte::where('id_radicado', $id_radicado)
    //                             ->orderBy('id')
    //                             ->first();
    //                         $control = control_troquelado::orderBy('id', 'desc')->first();
    //                         $consecutivo = $control
    //                             ? ((int)$control->consecutivo + 1)
    //                             : 1;
    //                         $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

    //                         $radicadosTroquelado = DB::table('ordenes_produccion_radicados')
    //                             ->where('id_radicado', $id_radicado)
    //                             ->whereNotNull('orden_produccion')
    //                             // ->where('actividad', '!=', 0)
    //                             ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
    //                             ->pluck('estado_troquelado');

    //                         $estado_troquelado = 1;
    //                         if ($radicadosTroquelado->every(fn($estado) => $estado == 2)) {
    //                             $estado_troquelado = 3;
    //                         } elseif ($radicadosTroquelado->contains(1) || $radicadosTroquelado->contains(2)) {
    //                             $estado_troquelado = 2;
    //                         } elseif ($radicadosTroquelado->every(fn($estado) => is_null($estado))) {
    //                             $estado_troquelado = 1;
    //                         }

    //                         control_troquelado::create([
    //                             'consecutivo'         => $consecutivo,
    //                             'fecha'               => date('Y-m-d'),
    //                             'id_control_corte'    => $corte->id,
    //                             'id_radicado'         => $id_radicado,
    //                             'estado'              => $estado_troquelado,
    //                             'id_usuario_crea'     => $id_usuario,
    //                             'created_at'          => date('Y-m-d H:i:s'),
    //                             'updated_at'          => date('Y-m-d H:i:s'),
    //                         ]);
    //                     }
    //                 }
    //                 if ($estadosCorte->every(fn($estado) => $estado == 2)) {
    //                     $nuevoEstado = 3;
    //                 } elseif ($estadosCorte->contains(1) || $estadosCorte->contains(2)) {
    //                     $nuevoEstado = 2;
    //                 } else {
    //                     $nuevoEstado = null;
    //                 }
    //                 if (! is_null($nuevoEstado)) {
    //                     control_corte::where('id_radicado', $id_radicado)
    //                         ->update([
    //                             'estado'              => $nuevoEstado,
    //                             'id_usuario_modifica' => $id_usuario,
    //                             'updated_at'          => $fechaHoraActual
    //                         ]);
    //                 }

    //                 DB::table('ordenes_produccion_radicados')
    //                     ->where('id_radicado', $id_radicado)
    //                     ->where('actividad', 1)
    //                     ->update([
    //                         'actividad'           => 2,
    //                         'id_usuario_modifica' => $id_usuario,
    //                         'updated_at'          => $fechaHoraActual,
    //                     ]);
    //             }
    //         }

    //         // 5) Calcular el estado de corte para cada control_pintura
    //         $idsUnicos = array_unique($idsControlPinturaCreados);
    //         $estadosOrdenCorte = [];

    //         foreach ($idsUnicos as $idControl) {
    //             $radicados = DB::table('control_pintura_lines')
    //                 ->where('id_control_pintura', $idControl)
    //                 ->whereNotNull('id_radicado')
    //                 ->pluck('id_radicado')
    //                 ->unique()
    //                 ->values();

    //             $estado = null;
    //             if ($radicados->isNotEmpty()) {
    //                 $total = $radicados->count();

    //                 $radicadosConOrden = DB::table('control_corte')
    //                     ->where('id_control_pintura', $idControl)
    //                     ->whereIn('id_radicado', $radicados)
    //                     ->select('id_radicado')
    //                     ->distinct()
    //                     ->pluck('id_radicado')
    //                     ->unique()
    //                     ->count();

    //                 if ($radicadosConOrden == 0) {
    //                     $estado = null;
    //                 } elseif ($radicadosConOrden < $total) {
    //                     $estado = 1;
    //                 } else {
    //                     $estado = 2;
    //                 }
    //             }

    //             $estadosOrdenCorte[] = [
    //                 'id'          => $idControl,
    //                 'orden_corte' => $estado
    //             ];
    //         }

    //         $mensaje = [
    //             "Titulo" => "Éxito",
    //             "Respuesta" => "Se generó la orden de manera correcta",
    //             "Tipo" => "success",
    //             "control_pintura_estados" => $estadosOrdenCorte
    //         ];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = [
    //             "Titulo" => "Error",
    //             "Respuesta" => "Algo salió mal, contáctese con el administrador del sistema.",
    //             "Tipo" => "error"
    //         ];
    //     }

    //     return json_encode($mensaje);
    // }
    public function GenerarOrdenCorte()
    {
        $datos = json_decode($_POST['data']);
        try {
            $fechaActual      = date('Y-m-d');
            $fechaHoraActual  = date('Y-m-d H:i:s');
            $id_usuario       = Auth::id();
            $idsControlPinturaCreados = [];
            $radicadosAVerificar = collect();
            $grupos = collect();

            // Agrupar por id_control_pintura e id_radicado
            foreach ($datos->radicados_seleccionados as $item) {
                $grupo = new \stdClass();
                $grupo->id_control_pintura = $item->id_control_pintura;
                $grupo->id_radicado        = $item->id_radicado;
                $grupos->push([
                    $item->id_control_pintura . '-' . $item->id_radicado
                        => collect([$grupo])
                ]);
                $radicadosAVerificar->push($item->id_radicado);
            }

            $grupos = $grupos->collapse();

            $radicadosConOrdenProduccion = DB::table('ordenes_produccion_radicados')
                ->whereIn('id_radicado', $radicadosAVerificar)
                ->whereNotNull('orden_produccion')
                ->pluck('id_radicado')
                ->unique();

            $radicadosSinOrdenProduccion = $radicadosAVerificar->diff($radicadosConOrdenProduccion);

            $radicadosPermitir = [];
            $radicadosGeneradosTipo23 = [];

            if ($radicadosSinOrdenProduccion->isNotEmpty()) {
                foreach ($radicadosSinOrdenProduccion as $idRad) {
                    $registroRad = DB::table('radicaciones')
                        ->select('id', 'consecutivo', 'idTipo', 'idContrato')
                        ->where('id', $idRad)
                        ->first();

                    if (! $registroRad) {
                        return response()->json([
                            "Titulo" => "Alerta",
                            "Tipo" => "warning",
                            "Respuesta" => "El radicado con ID $idRad no existe."
                        ]);
                    }

                    if ($registroRad->idTipo == 2 || $registroRad->idTipo == 3) {
                        $radicadosPermitir[] = $idRad;
                        $radicadosGeneradosTipo23[] = $idRad;
                    } else {
                        return response()->json([
                            "Titulo" => "Alerta",
                            "Tipo" => "warning",
                            "Respuesta" => "El radicado {$registroRad->consecutivo} no tiene órdenes de producción asignadas."
                        ]);
                    }
                }

                $radicadosConOrdenProduccion = $radicadosConOrdenProduccion->merge($radicadosGeneradosTipo23);
            }

            foreach ($grupos as $grupo) {
                $first              = $grupo->first();
                $id_control_pintura = $first->id_control_pintura;
                $id_radicado        = $first->id_radicado;

                if (! $radicadosConOrdenProduccion->contains($id_radicado)) {
                    continue;
                }

                $yaExisteCorte = control_corte::where('id_radicado', $id_radicado)->exists();
                $yaExisteVidrio = control_vidrio::where('id_radicado', $id_radicado)->exists();

                if (! $yaExisteCorte) {
                    $ultimo = control_corte::where('estado', '!=', 0)->orderBy('id', 'desc')->first();
                    $consecutivo = $ultimo ? str_pad($ultimo->consecutivo + 1, 3, '0', STR_PAD_LEFT) : '001';

                    control_corte::create([
                        'id_control_pintura'  => $id_control_pintura,
                        'id_radicado'         => $id_radicado,
                        'consecutivo'         => $consecutivo,
                        'fecha'               => $fechaActual,
                        'estado'              => in_array($id_radicado, $radicadosGeneradosTipo23) ? 3 : 1,
                        'tipo_orden'          => in_array($id_radicado, $radicadosGeneradosTipo23) ? 1 : null,
                        'id_usuario_crea'     => $id_usuario,
                        'id_usuario_modifica' => $id_usuario,
                        'created_at'          => $fechaHoraActual,
                        'updated_at'          => $fechaHoraActual,
                    ]);
                }

                if (! $yaExisteVidrio) {
                    $ultimo = control_vidrio::where('estado', '!=', 0)->orderBy('id', 'desc')->first();
                    $consecutivo = $ultimo ? str_pad($ultimo->consecutivo + 1, 3, '0', STR_PAD_LEFT) : '001';

                    control_vidrio::create([
                        'id_control_pintura'  => $id_control_pintura,
                        'id_radicado'         => $id_radicado,
                        'consecutivo'         => $consecutivo,
                        'fecha'               => $fechaActual,
                        'estado'              => 1,
                        'id_usuario_crea'     => $id_usuario,
                        'id_usuario_modifica' => $id_usuario,
                        'created_at'          => $fechaHoraActual,
                        'updated_at'          => $fechaHoraActual,
                    ]);
                }

                // Actualizar actividad de 1 a 2 en ordenes_produccion_radicados del radicado (donde orden_produccion no sea null)
                DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->where('actividad', 1)
                    ->update([
                        'actividad' => 2,
                        'id_usuario_modifica' => $id_usuario,
                        'updated_at' => $fechaHoraActual,
                    ]);

                $idsControlPinturaCreados[] = $id_control_pintura;
            }

            // Calcular estado de corte por control_pintura
            $estadosOrdenCorte = [];
            foreach (array_unique($idsControlPinturaCreados) as $idControl) {
                $radicados = DB::table('control_pintura_lines')
                    ->where('id_control_pintura', $idControl)
                    ->whereNotNull('id_radicado')
                    ->pluck('id_radicado')
                    ->unique();

                $conCorte = DB::table('control_corte')
                    ->where('id_control_pintura', $idControl)
                    ->whereIn('id_radicado', $radicados)
                    ->pluck('id_radicado')
                    ->unique()
                    ->count();

                $estado = null;
                if ($conCorte == 0) {
                    $estado = null;
                } elseif ($conCorte < $radicados->count()) {
                    $estado = 1;
                } else {
                    $estado = 2;
                }

                $estadosOrdenCorte[] = [
                    'id'          => $idControl,
                    'orden_corte' => $estado
                ];
            }

            return response()->json([
                "Titulo" => "Éxito",
                "Respuesta" => "Se generó la orden de manera correcta.",
                "Tipo" => "success",
                "control_pintura_estados" => $estadosOrdenCorte
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.",
                "Tipo" => "error"
            ]);
        }
    }



    public function ListarControlCorte(){
        $control_corte = [];
        try {
            // $control_corte = DB::table('control_corte')
            //     ->join('radicaciones', 'control_corte.id_radicado', '=', 'radicaciones.id')
            //     ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
            //     ->join('obras', 'contratos.idObra', '=', 'obras.id')
            //     ->leftJoin('control_pintura', 'control_corte.id_control_pintura', '=', 'control_pintura.id')
            //     ->whereExists(function ($query) {
            //         $query->select(DB::raw(1))
            //             ->from('ordenes_produccion_radicados')
            //             ->whereColumn('ordenes_produccion_radicados.id_radicado', 'control_corte.id_radicado')
            //             ->where('ordenes_produccion_radicados.actividad', '!=', 0)
            //             ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
            //             ->whereRaw("LOWER(TRIM(ordenes_produccion_radicados.orden_produccion)) != 'sin definir'");
            //     })
            //     ->select(
            //         DB::raw('MIN(control_corte.id) as id'),
            //         'control_corte.id_radicado',
            //         'control_corte.estado',
            //         'obras.nombre as nombre_obra',
            //         'radicaciones.consecutivo as consecutivo_radicado',
            //         'control_corte.fecha',
            //         'control_corte.consecutivo',
            //         'control_pintura.consecutivo as orden_pintura',
            //     )
            //     ->groupBy(
            //         'control_corte.id_radicado',
            //         'control_corte.estado',
            //         'obras.nombre',
            //         'radicaciones.consecutivo'
            //     )
            //     ->get();
            $control_corte = DB::table('control_corte')
                ->join('radicaciones', 'control_corte.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('ordenes_produccion_radicados')
                        ->whereColumn('ordenes_produccion_radicados.id_radicado', 'control_corte.id_radicado')
                        ->whereNotIn('ordenes_produccion_radicados.actividad', [0, 10, 11, 12, 8, 14, 15])
                        ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                        ->whereRaw("LOWER(TRIM(ordenes_produccion_radicados.orden_produccion)) != 'sin definir'")
                        ->where(function ($q) {
                            $q->where(function ($q2) {
                                // Corte es NULL o 0
                                $q2->where(function ($x) {
                                    $x->whereNull('ordenes_produccion_radicados.estado_corte')
                                        ->orWhere('ordenes_produccion_radicados.estado_corte', 0);
                                })
                                ->where(function ($y) {
                                    $y->where(function ($s) {
                                        $s->whereNull('ordenes_produccion_radicados.estado_troquelado')
                                            ->orWhereNotIn('ordenes_produccion_radicados.estado_troquelado', [1, 2]);
                                    })
                                    ->where(function ($s) {
                                        $s->whereNull('ordenes_produccion_radicados.estado_ensamble')
                                            ->orWhereNotIn('ordenes_produccion_radicados.estado_ensamble', [1, 2]);
                                    })
                                    ->where(function ($s) {
                                        $s->whereNull('ordenes_produccion_radicados.estado_calidad')
                                            ->orWhereNotIn('ordenes_produccion_radicados.estado_calidad', [1, 2]);
                                    })
                                    ->where(function ($s) {
                                        $s->whereNull('ordenes_produccion_radicados.estado_despacho')
                                            ->orWhereNotIn('ordenes_produccion_radicados.estado_despacho', [1, 2]);
                                    });
                                });
                            })
                            // O el corte ya fue hecho (estado_corte != null y != 0)
                            ->orWhere(function ($q3) {
                                $q3->whereNotNull('ordenes_produccion_radicados.estado_corte')
                                    ->where('ordenes_produccion_radicados.estado_corte', '<>', 0);
                            });
                        });
                })
                ->select(
                    DB::raw('MIN(control_corte.id) as id'),
                    'control_corte.id_radicado',
                    'control_corte.estado',
                    'obras.id as id_obra',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_corte.fecha',
                    'control_corte.consecutivo',
                )
                ->groupBy(
                    'control_corte.id_radicado',
                    'control_corte.estado',
                    'obras.id',
                    'obras.nombre',
                    'radicaciones.consecutivo'
                )
                ->get();

            // Órdenes de pintura del radicado: se toman de control_pintura_lines (no de
            // control_corte.id_control_pintura, que solo guarda la orden con la que se generó el corte)
            $ordenesPinturaPorRadicado = DB::table('control_pintura_lines')
                ->join('control_pintura', 'control_pintura_lines.id_control_pintura', '=', 'control_pintura.id')
                ->whereIn('control_pintura_lines.id_radicado', $control_corte->pluck('id_radicado')->unique())
                ->where('control_pintura.estado', '!=', 0)
                ->select('control_pintura_lines.id_radicado', 'control_pintura.consecutivo')
                ->distinct()
                ->orderByRaw('CAST(control_pintura.consecutivo AS UNSIGNED)')
                ->get()
                ->groupBy('id_radicado');

            foreach ($control_corte as $item) {
                $ordenes = $ordenesPinturaPorRadicado[$item->id_radicado] ?? collect();
                $item->orden_pintura = $ordenes->isNotEmpty() ? $ordenes->pluck('consecutivo')->implode(', ') : null;
            }

            // Paso 2: Obtener todos los adjuntos de tipo 2 en una sola consulta
            $idsRadicados = $control_corte->pluck('id_radicado')->unique()->toArray();

            $adjuntos = DB::table('ingenierias_adjuntos')
                ->where('tipo_documento', 2)
                ->whereIn('id_radicacion', $idsRadicados)
                ->get()
                ->groupBy('id_radicacion');

            // Paso 3: Asociar los adjuntos a cada item
            foreach ($control_corte as $item) {
                $item->adjuntos = $adjuntos[$item->id_radicado] ?? collect(); // colección vacía si no hay
            }

            // Paso 4: Novedades pendientes de corte (proceso = 1) por radicado
            $novedadesPorRadicado = DB::table('ordenes_produccion_radicados_novedades as n')
                ->join('ordenes_produccion_radicados as op', 'n.id_orden_produccion', '=', 'op.id')
                ->whereIn('op.id_radicado', $idsRadicados)
                ->where('n.estado', '1')
                ->where('n.proceso', '1')
                ->select('op.id_radicado', DB::raw('COUNT(n.id) as total'))
                ->groupBy('op.id_radicado')
                ->pluck('total', 'id_radicado');

            foreach ($control_corte as $item) {
                $item->novedades_pendientes = (int) ($novedadesPorRadicado[$item->id_radicado] ?? 0);
            }


            $operariosCorte = DB::table('users')
                ->select('id', 'name')
                ->where('estado', 1)
                ->whereIn('id', function ($query) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->whereIn('role_id', [39, 40]);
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
                        'ordenes_produccion_radicados.actividad'
                    )
                    ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->whereNotIn('ordenes_produccion_radicados.actividad', [10, 11, 12, 8, 14, 15])
                    // ->where('ordenes_produccion_radicados.estado', '!=', 0)
                    // ->where('ordenes_produccion_radicados.estado', 2)
                    ->groupBy(
                        'ordenes_produccion_radicados.id',
                        'ordenes_produccion_radicados.orden_produccion',
                        'ordenes_produccion_radicados.cantidad_perfiles_total'
                    )
                    ->orderByRaw('
                        CASE
                            WHEN ordenes_produccion_radicados.actividad = 0 THEN 0
                            ELSE 1
                        END,
                        CASE
                            WHEN ordenes_produccion_radicados.estado_corte = 3 THEN 0
                            WHEN ordenes_produccion_radicados.estado_corte IS NULL OR ordenes_produccion_radicados.estado_corte = 0 OR ordenes_produccion_radicados.estado_corte = "" THEN 1
                            WHEN ordenes_produccion_radicados.estado_corte = 1 THEN 2
                            WHEN ordenes_produccion_radicados.estado_corte = 2 THEN 3
                            ELSE 4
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

                        // Motivo de la devolución (formulario de calidad más reciente de la orden)
                        $historialCalidad = DB::table('ordenes_produccion_calidad_historial')
                            ->where('id_orden_produccion', $item->id)
                            ->orderByDesc('id')
                            ->first(['descripcion', 'piezas_devolucion']);
                        $item->formulario_calidad = $historialCalidad->descripcion ?? null;
                        // Piezas (consecutivos) que se devolvieron desde calidad.
                        $item->piezas_devolucion = $historialCalidad->piezas_devolucion ?? null;

                        // Novedades pendientes de corte (proceso = 1) para el badge
                        $item->novedades_pendientes = DB::table('ordenes_produccion_radicados_novedades')
                            ->where('id_orden_produccion', $item->id)
                            ->where('estado', '1')
                            ->where('proceso', '1')
                            ->count();
                        return $item;
                    });
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","ordenes_produccion_radicados"=>$ordenes_produccion_radicados];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ReenviarDevoluvionesCorte(){
        $datos = json_decode($_POST['data']);
        try {
            $ordenProduccion = ordenes_produccion_radicados::find($datos->id_orden);
            // Confirmar la devolución: la orden vuelve a quedar finalizada en corte y avanza al siguiente proceso
            $ordenProduccion->estado_corte = 2;
            $ordenProduccion->id_usuario_modifica = Auth::user()->id;
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            // Marcar la devolución pendiente como gestionada (soporte informativo).
            DB::table('ordenes_produccion_devoluciones')
                ->where('id_orden_produccion', $ordenProduccion->id)
                ->where('proceso', 'corte')
                ->where('estado', 1)
                ->update([
                    'estado'              => 2,
                    'id_usuario_gestiona' => Auth::user()->id,
                    'fecha_gestiona'      => date('Y-m-d H:i:s'),
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);

            $id_radicado = $ordenProduccion->id_radicado;

            // Notificar a control de calidad que la devolución ya fue gestionada.
            NotificacionDevolucionService::devolucionGestionada(
                (int) $id_radicado,
                $ordenProduccion->orden_produccion ?? null,
                'corte'
            );

            $estadosCorte = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->pluck('estado_corte');

            if ($estadosCorte->isNotEmpty()) {
                $estadosCorte = $estadosCorte->map(fn($estado) => (int) $estado);

                // 👉 Si alguno tiene estado_corte = 3 → la devolución sigue pendiente → estado 4
                if ($estadosCorte->contains(3)) {
                    control_corte::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 4,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // ✅ Todos son 2 → finalizado → estado 3
                elseif ($estadosCorte->every(fn($estado) => $estado === 2)) {
                    control_corte::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // 🔁 Si hay mezcla de 1 y 2 → en proceso → estado 2
                elseif ($estadosCorte->contains(1) || $estadosCorte->contains(2)) {
                    control_corte::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
            } else {
                // Si no hay registros activos, se consideran todos anulados → estado 3
                control_corte::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se gestionó la devolución de manera correcta.",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal. Contáctese con el administrador del sistema.",
                "Tipo" => "error"
            ];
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

                // if ($orden->estado_corte == 2) {
                    //generar orden de troquelado si no existe
                    $existe = control_troquelado::where('id_radicado', $id_radicado)->exists();
                    if (!$existe) {
                        // Buscar una orden de corte cualquiera con ese id_radicado
                        $corte = control_corte::where('id_radicado', $id_radicado)
                        ->orderBy('id')
                        ->first();

                        // Verificar si tipo_orden es 1, si lo es, omitir creación
                        if ($corte && $corte->tipo_orden == 1) {
                            continue;
                        }
                        $control = control_troquelado::orderBy('id', 'desc')->first();
                        $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                        $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

                        // Verificar estado_troquelado de las órdenes de producción relacionadas
                        $radicados = DB::table('ordenes_produccion_radicados')
                            ->where('id_radicado', $id_radicado)
                            ->whereNotNull('orden_produccion')
                            // ->where('actividad', '!=', 0)
                            ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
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
                            'fecha'               => date('Y-m-d'),
                            'id_control_corte'    => $corte->id,
                            'id_radicado'         => $id_radicado,
                            'estado'              => $estado_troquelado,
                            'id_usuario_crea'     => Auth::user()->id,
                            'created_at'          => date('Y-m-d H:i:s'),
                            'updated_at'          => date('Y-m-d H:i:s'),
                        ]);
                    }
                // }
            }
            $estadosCorte = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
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
            } else {
                // Si no hay registros activos, se considera que todos están anulados → estado 3
                control_corte::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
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
            $ordenProduccion->estado_corte = 1;
            if ($ordenProduccion->actividad == 1) {
                $ordenProduccion->actividad = 2; // Actualizar actividad a 2
            }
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
