<?php

namespace App\Http\Controllers;

use App\Models\ordenes_produccion_radicados;
use App\Models\ordenes_produccion_pintura;
use App\Models\ordenes_produccion_corte;
use App\Models\ordenes_produccion_troquelado;
use App\Models\ordenes_produccion_ensamble;
use App\Models\ordenes_produccion_silicona;
use App\Models\ordenes_produccion_despachos;
use App\Models\radicaciones_items;
use App\Models\radicaciones;
use App\Models\ingenierias_adjuntos;
use App\Models\produccion_lineas;
use App\Models\User;
use App\Models\radicaciones_pintura;
use App\Models\radicaciones_pintura_detalles;
use App\Models\ordenes_produccion_radicados_adjuntos_importados;
use App\Models\ordenes_produccion_calidad;
use App\Models\control_troquelado;
use App\Models\control_ensamble;
//modelo de control_corte
use App\Models\control_corte;
use App\Models\control_vidrio;
use App\Services\Radicaciones\EstadoDespachoRadicado;
use App\Models\control_silicona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Imports\planillaProduccionImport;
use App\Exports\BaseOrdenesProduccionExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
date_default_timezone_set('America/Bogota');

class BaseOrdenesProduccionController extends Controller {
    public function index() {
        return view('base_ordenes_produccion.index');
    }

    /**
     * Primera página del listado, más los datos que llenan los selects de filtro.
     *
     * Los cambios de página y de filtro van por FiltrarOrdenesProduccion; este
     * endpoint es solo la entrada a la pantalla, y por eso es el único que manda
     * obras y sistemas, que no cambian al paginar.
     */
    public function ListarBaseOrdenesProduccion() {
        try {
            $datos = json_decode($_POST['data'] ?? 'null');

            $consulta = $this->consultaBaseOrdenesProduccion()
                ->where('opr.estado', 2);

            $pagina = $this->paginarOrdenesProduccion(
                $consulta,
                $datos->pagina ?? 1,
                $datos->limit ?? self::ORDENES_POR_PAGINA
            );

            //listar obras que tengan ordenes_produccion_radicados
            $obras = DB::table('obras as o')
                ->join('contratos as c', 'o.id', '=', 'c.idObra')
                ->join('radicaciones as r', 'c.id', '=', 'r.idContrato')
                ->join('ordenes_produccion_radicados as opr', 'r.id', '=', 'opr.id_radicado')
                ->where('opr.orden_produccion', '!=', null)
                ->select('o.id', 'o.nombre')
                ->distinct()
                ->get();

            $produccion_sistemas = DB::table('produccion_sistemas')
                ->select('id', 'descripcion')
                ->get();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "base_ordenes_produccion"=>$pagina['ordenes'],
                "cantidadTotalOrdenesProduccion"=>$pagina['total'],
                "areaTotal"=>$pagina['areaTotal'],
                "cantidadTotal"=>$pagina['cantidadTotal'],
                "pagina"=>$pagina['pagina'],
                "totalPaginas"=>$pagina['totalPaginas'],
                "obras"=>$obras,
                "produccion_sistemas"=>$produccion_sistemas
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al listar la informaci&oacuten",
                "Tipo"=>"error"];
        }

        return json_encode($mensaje);
    }

    /**
     * Listas de operarios que alimentan los selects de los formularios de actividades.
     *
     * Va aparte de ListarBaseOrdenesProduccion a proposito: esa respuesta pesa
     * varios MB y cuando se queda sin memoria el navegador nunca llega a asignar
     * los operarios, dejando los formularios sin opciones. Son 76 registros que
     * no tienen por que depender de que el listado completo alcance a armarse.
     */
    public function ListarOperariosProduccion() {
        try {
            $mensaje = array_merge([
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se listaron los operarios de manera correcta",
                "Tipo"=>"success"
            ], $this->operariosPorGrupo());
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al listar los operarios",
                "Tipo"=>"error"];
        }

        return json_encode($mensaje);
    }

    public function ListarBaseOrdenesProduccionAgrupado() {
        try {

            $ordenes_pintura = radicaciones_pintura::select(
                    'radicaciones_pintura.*',
                    'radicaciones.consecutivo',
                    'obras.nombre as nombre_obra',
                )
                ->join('radicaciones', 'radicaciones.id', '=', 'radicaciones_pintura.id_radicado')
                ->join('contratos', 'contratos.id', '=', 'radicaciones.idContrato')
                ->join('obras', 'obras.id', '=', 'contratos.idObra')
                ->get();


            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "ordenes_pintura"=>$ordenes_pintura
            ];
        } catch (\Throwable $th) {
            Log::error("Error al listar la información de las ordenes de producción: " . $th->getMessage());
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al listar la informaci&oacuten",
                "Tipo"=>"error"];

            dd($th);
        }

        return json_encode($mensaje);
    }

    // ! CORTE
    // ListarRegistroCorte
    public function MostrarDetalleCorte() {
        $datos = json_decode($_POST['data']);
        try {
            $detalleCorte = ordenes_produccion_corte::where('id', $datos->id)->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroCorte"=>$detalleCorte
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // GuardarRegistroCorte
    // public function GuardarDetalleCorte() {
    //     $datos=json_decode($_POST['data']);
    //     $idUsuarioCrea = Auth::user()->id;
    //     $created_at = date('Y-m-d H:i:s');
    //     try{

    //         $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
    //         $cantidadPerfilesOrden = $ordenProduccion->cantidad_perfiles_total;
    //         $cantidadPerfilesTerminados = ordenes_produccion_corte::where('id_orden_produccion', $datos->idOrdenProduccion)->where('estado', 1)->sum('cantidad_perfiles');
    //         $cantidadPerfiles = (int) $datos->numeroPerfiles + (int) $cantidadPerfilesTerminados;

    //         if ($cantidadPerfiles > $cantidadPerfilesOrden) {
    //             $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"La cantidad de perfiles ingresada supera la cantidad total de perfiles de la orden de producción","Tipo"=>"warning"]; 
    //             return json_encode($mensaje);
    //         }

    //         $estado_corte = $cantidadPerfiles == $cantidadPerfilesOrden ? 2 : 1; // Si la cantidad de perfiles es igual a la cantidad total, el estado_corte es 2, de lo contrario es 1

    //         $cortadores = implode(',', $datos->idsCortadores);
    //         $registroCorte = ordenes_produccion_corte::create([
    //             'id_orden_produccion' => $datos->idOrdenProduccion,
    //             'fecha_inicio' => $datos->fechaInicio,
    //             'fecha_fin' => $datos->fechaFin,
    //             'total_dias' => $datos->cantidadDias,
    //             'total_cortes' => $datos->totalCortes,
    //             'cantidad_perfiles' => $datos->numeroPerfiles,
    //             'ids_cortadores' => $cortadores,
    //             'observaciones' => $datos->observaciones,
    //             'estado'=> 1,
    //             'id_usuario_crea'=> $idUsuarioCrea,
    //             'created_at'=> $created_at,
    //             'id_usuario_modifica'=> $idUsuarioCrea,
    //             'updated_at'=> $created_at,
    //         ]);

    //         $ordenProduccion->estado_corte = $estado_corte;
    //         if (in_array($ordenProduccion->actividad, [1, 2])) {
    //             if ($estado_corte == 1) {
    //                 $ordenProduccion->actividad = 2;
    //             } elseif ($estado_corte == 2) {
    //                 $ordenProduccion->actividad = 3;
    //             }
    //         }
    //         $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
    //         $ordenProduccion->updated_at = $created_at;
    //         $ordenProduccion->save();

    //         //buscar en control_corte por el id_radicado y actualizar el estado
    //         $id_radicado = $ordenProduccion->id_radicado;

    //         $estadosCorte = DB::table('ordenes_produccion_radicados')
    //             ->where('id_radicado', $id_radicado)
    //             ->where('estado', 2)
    //             ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
    //             ->pluck('estado_corte');

    //         // Crear control_corte si no existe
    //         $controlCorteExiste = control_corte::where('id_radicado', $id_radicado)->exists();
    //         if (!$controlCorteExiste) {
    //             $ultimoControl = control_corte::orderBy('id', 'desc')->first();
    //             $consecutivoNuevo = $ultimoControl ? (int)$ultimoControl->consecutivo + 1 : 1;
    //             $consecutivoNuevo = str_pad($consecutivoNuevo, 3, "0", STR_PAD_LEFT);

    //             $estado_corte_nuevo = 1;
    //             if ($estadosCorte->every(fn($estado) => $estado == 2)) {
    //                 $estado_corte_nuevo = 3;
    //             } elseif ($estadosCorte->contains(1) || $estadosCorte->contains(2)) {
    //                 $estado_corte_nuevo = 2;
    //             } elseif ($estadosCorte->every(fn($estado) => is_null($estado))) {
    //                 $estado_corte_nuevo = 1;
    //             }


    //             control_corte::create([
    //                 'consecutivo' => $consecutivoNuevo,
    //                 'fecha' => date('Y-m-d'),
    //                 'id_control_pintura' => null,
    //                 'id_radicado' => $id_radicado,
    //                 'estado' =>  $estado_corte_nuevo,
    //                 'tipo_orden' => null,
    //                 'id_usuario_crea' => $idUsuarioCrea,
    //                 'id_usuario_modifica' => $idUsuarioCrea,
    //                 'created_at' => $created_at,
    //                 'updated_at' => $created_at,
    //             ]);
    //         }

    //         if ($estadosCorte->isNotEmpty()) {
    //             if ($estadosCorte->every(fn($estado) => $estado == 2)) {
    //                 // Todos tienen estado_corte = 2 → estado = 3
    //                 control_corte::where('id_radicado', $id_radicado)
    //                     ->update([
    //                         'estado' => 3,
    //                         'id_usuario_modifica' => Auth::user()->id,
    //                         'updated_at' => date('Y-m-d H:i:s')
    //                     ]);
    //             } elseif ($estadosCorte->contains(1) || $estadosCorte->contains(2)) {
    //                 // Al menos uno tiene estado_corte = 1 → estado = 2
    //                 control_corte::where('id_radicado', $id_radicado)
    //                     ->update([
    //                         'estado' => 2,
    //                         'id_usuario_modifica' => Auth::user()->id,
    //                         'updated_at' => date('Y-m-d H:i:s')
    //                     ]);
    //             }
    //             // Si no todos son 2 y ninguno es 1 → no hacer nada
    //         }

    //         if ($estado_corte == 2) {
    //             //generar la orden de troquelado
    //             $existe = control_troquelado::where('id_radicado', $id_radicado)->exists();
    //             if (!$existe) {
    //                 // Buscar una orden de corte cualquiera con ese id_radicado
    //                 $corte = control_corte::where('id_radicado', $id_radicado)->orderBy('id')->first();
    //                 $control = control_troquelado::orderBy('id', 'desc')->first();
    //                 $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
    //                 $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

    //                 // Verificar estado_troquelado de las órdenes de producción relacionadas
    //                 $radicados = DB::table('ordenes_produccion_radicados')
    //                     ->where('id_radicado', $id_radicado)
    //                     ->whereNotNull('orden_produccion')
    //                     ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
    //                     ->pluck('estado_troquelado');

    //                 $estado_troquelado = 1; // Valor por defecto

    //                 if ($radicados->every(fn($estado) => $estado == 2)) {
    //                     $estado_troquelado = 3;
    //                 } elseif ($radicados->contains(1) || $radicados->contains(2)) {
    //                     $estado_troquelado = 2;
    //                 } elseif ($radicados->every(fn($estado) => is_null($estado))) {
    //                     $estado_troquelado = 1;
    //                 }
    //                 control_troquelado::create([
    //                     'consecutivo'         => $consecutivo,
    //                     'fecha'               => date('y-m-d H:i:s'),
    //                     'id_control_corte'    => $corte ? $corte->id : null,
    //                     'id_radicado'         => $id_radicado,
    //                     'estado'              => $estado_troquelado,
    //                     'id_usuario_crea'     => Auth::user()->id,
    //                     'created_at'          => date('y-m-d H:i:s'),
    //                     'updated_at'          => date('y-m-d H:i:s'),
    //                 ]);
    //             }
    //         }


    //         $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success", "ordenProduccion"=>$ordenProduccion]; 
    //     }catch(\Exception $e){
    //         dd($e);
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
    //     }
    //     return json_encode($mensaje);

    // }
    public function GuardarDetalleCorte() {
        $datos = json_decode($_POST['data']);
        $idUsuario = Auth::id();
        $timestamp = date('Y-m-d H:i:s');
        $fechaHoy = date('Y-m-d');
    
        try {
            $orden = ordenes_produccion_radicados::find($datos->idOrdenProduccion);
            $perfilesOrden = $orden->cantidad_perfiles_total;
            $perfilesCortados = ordenes_produccion_corte::where('id_orden_produccion', $orden->id)
                ->where('estado', 1)
                ->sum('cantidad_perfiles');
    
            $nuevosPerfiles = (int) $datos->numeroPerfiles;
            $totalPerfiles = $nuevosPerfiles + $perfilesCortados;
    
            if ($totalPerfiles > $perfilesOrden) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "La cantidad de perfiles ingresada supera la cantidad total de perfiles de la orden de producción",
                    "Tipo" => "warning"
                ]);
            }
    
            $estadoCorteLocal = ($totalPerfiles == $perfilesOrden) ? 2 : 1;
    
            // Crear registro de corte
            ordenes_produccion_corte::create([
                'id_orden_produccion' => $orden->id,
                'fecha_inicio'        => $datos->fechaInicio,
                'fecha_fin'           => $datos->fechaFin,
                'total_dias'          => $datos->cantidadDias,
                'total_cortes'        => $datos->totalCortes,
                'cantidad_perfiles'   => $datos->numeroPerfiles,
                'ids_cortadores'      => implode(',', $datos->idsCortadores),
                'observaciones'       => $datos->observaciones,
                'estado'              => 1,
                'id_usuario_crea'     => $idUsuario,
                'created_at'          => $timestamp,
                'id_usuario_modifica' => $idUsuario,
                'updated_at'          => $timestamp,
            ]);
    
            // Actualizar orden producción
            $orden->estado_corte = $estadoCorteLocal;
            if (in_array($orden->actividad, [1, 2])) {
                $orden->actividad = ($estadoCorteLocal == 1) ? 2 : 3;
            }
            $orden->id_usuario_modifica = $idUsuario;
            $orden->updated_at = $timestamp;
            $orden->save();
    
            $idRadicado = $orden->id_radicado;
    
            // Obtener estados de corte
            $estadosCorte = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $idRadicado)
                // ->where('estado', 2)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->pluck('estado_corte');
    
            // Crear control_corte si no existe
            if (!control_corte::where('id_radicado', $idRadicado)->exists()) {
                $ultimo = control_corte::orderBy('id', 'desc')->first();
                $nuevoConsecutivo = str_pad(($ultimo ? $ultimo->consecutivo + 1 : 1), 3, '0', STR_PAD_LEFT);
    
                $estadoCorteGeneral = 1;
                if ($estadosCorte->every(fn($e) => $e == 2)) {
                    $estadoCorteGeneral = 3;
                } elseif ($estadosCorte->contains(1) || $estadosCorte->contains(2)) {
                    $estadoCorteGeneral = 2;
                }
    
                control_corte::create([
                    'consecutivo'         => $nuevoConsecutivo,
                    'fecha'               => $fechaHoy,
                    'id_control_pintura'  => null,
                    'id_radicado'         => $idRadicado,
                    'estado'              => $estadoCorteGeneral,
                    'tipo_orden'          => null,
                    'id_usuario_crea'     => $idUsuario,
                    'id_usuario_modifica' => $idUsuario,
                    'created_at'          => $timestamp,
                    'updated_at'          => $timestamp,
                ]);
            }
    
            // Actualizar estado general en control_corte
            if ($estadosCorte->isNotEmpty()) {
                $nuevoEstado = null;
                if ($estadosCorte->every(fn($e) => $e == 2)) {
                    $nuevoEstado = 3;
                } elseif ($estadosCorte->contains(1) || $estadosCorte->contains(2)) {
                    $nuevoEstado = 2;
                }
    
                if ($nuevoEstado !== null) {
                    control_corte::where('id_radicado', $idRadicado)
                        ->update([
                            'estado' => $nuevoEstado,
                            'id_usuario_modifica' => $idUsuario,
                            'updated_at' => $timestamp,
                        ]);
                }
            }
    
            // Generar orden de troquelado si aplica
            if ($estadoCorteLocal == 2 && !control_troquelado::where('id_radicado', $idRadicado)->exists()) {
                $corte = control_corte::where('id_radicado', $idRadicado)->orderBy('id')->first();
                $ultimo = control_troquelado::orderBy('id', 'desc')->first();
                $consecutivo = str_pad(($ultimo ? $ultimo->consecutivo + 1 : 1), 3, "0", STR_PAD_LEFT);
    
                $estadoTroquelado = 1;
                $estadosTroquelado = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $idRadicado)
                    ->whereNotNull('orden_produccion')
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                    ->pluck('estado_troquelado');
    
                if ($estadosTroquelado->every(fn($e) => $e == 2)) {
                    $estadoTroquelado = 3;
                } elseif ($estadosTroquelado->contains(1) || $estadosTroquelado->contains(2)) {
                    $estadoTroquelado = 2;
                }
    
                control_troquelado::create([
                    'consecutivo'        => $consecutivo,
                    'fecha'              => $timestamp,
                    'id_control_corte'   => $corte?->id,
                    'id_radicado'        => $idRadicado,
                    'estado'             => $estadoTroquelado,
                    'id_usuario_crea'    => $idUsuario,
                    'created_at'         => $timestamp,
                    'updated_at'         => $timestamp,
                ]);
            }
    
            return json_encode([
                "Titulo" => "Éxito",
                "Respuesta" => "Se creó el registro de manera correcta",
                "Tipo" => "success",
                "ordenProduccion" => $orden
            ]);
        } catch (\Exception $e) {
            dd($e); // Puedes reemplazar esto por log del error
            return json_encode([
                "Titulo" => "Error",
                "Respuesta" => "No se creó el registro de manera correcta",
                "Tipo" => "error"
            ]);
        }
    }
    

    // ActualizarCorte
    public function ActualizarDetalleCorte() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try {
            $cortadores = implode(',', $datos->idsCortadores);
            $registro = ordenes_produccion_corte::where('id', $datos->id)->first();

            $idOrden = $registro->id_orden_produccion;

            // if ($cantidadDisponible < $sumaCantidad) {
            //     $mensaje = [
            //         "Titulo" => "Alerta",
            //         "Respuesta" => "La cantidad ingresada supera la cantidad disponible",
            //         "Tipo" => "warning"
            //     ];
            //     return json_encode($mensaje);
            // }

            $registro->fecha_inicio = $datos->fechaInicio;
            $registro->fecha_fin = $datos->fechaFin;
            $registro->total_dias = $datos->cantidadDias;
            $registro->total_cortes = $datos->totalCortes;
            $registro->cantidad_perfiles = $datos->numeroPerfiles;
            $registro->observaciones = $datos->observaciones;
            $registro->ids_cortadores = $cortadores;
            $registro->id_usuario_modifica = $idUsuarioCrea;
            $registro->updated_at = $created_at;
            $registro->save();

            // Actualizar estado de orden_produccion
            $estado_corte = $datos->estado;
            $ordenProduccion = ordenes_produccion_radicados::find($idOrden);
            $ordenProduccion->estado_corte = $estado_corte;
            if (in_array($ordenProduccion->actividad, [1, 2])) {
                $ordenProduccion->actividad = $estado_corte == 1 ? 2 : 3;
            }
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $created_at;
            $ordenProduccion->save();

            // Actualizar estado de control_corte
            $id_radicado = $ordenProduccion->id_radicado;
            $estadosCorte = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                // ->where('estado', 2)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->pluck('estado_corte');

            if ($estadosCorte->isNotEmpty()) {
                if ($estadosCorte->every(fn($estado) => $estado == 2)) {
                    control_corte::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => $idUsuarioCrea,
                            'updated_at' => $created_at
                        ]);
                } elseif ($estadosCorte->contains(1) || $estadosCorte->contains(2)) {
                    control_corte::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => $idUsuarioCrea,
                            'updated_at' => $created_at
                        ]);
                }
            } else {
                control_corte::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => $idUsuarioCrea,
                        'updated_at' => $created_at
                    ]);
            }
            // Generar la orden de troquelado si no existe
            if ($estado_corte == 2 && !control_troquelado::where('id_radicado', $id_radicado)->exists()) {
                // Buscar una orden de corte cualquiera con ese id_radicado
                $corte = control_corte::where('id_radicado', $id_radicado)->orderBy('id')->first();
                $ultimoControlTroquelado = control_troquelado::orderBy('id', 'desc')->first();
                $nuevoConsecutivoTroquelado = $ultimoControlTroquelado ? (int)$ultimoControlTroquelado->consecutivo + 1 : 1;
                $nuevoConsecutivoTroquelado = str_pad($nuevoConsecutivoTroquelado, 3, "0", STR_PAD_LEFT);

                // Verificar estado_troquelado de las órdenes de producción relacionadas
                $estadosTroquelado = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                    ->pluck('estado_troquelado');

                $estadoTroqueladoNuevo = 1; // Valor por defecto
                if ($estadosTroquelado->every(fn($estado) => $estado == 2)) {
                    $estadoTroqueladoNuevo = 3;
                } elseif ($estadosTroquelado->contains(1) || $estadosTroquelado->contains(2)) {
                    $estadoTroqueladoNuevo = 2;
                }

                control_troquelado::create([
                    'consecutivo'         => $nuevoConsecutivoTroquelado,
                    'fecha'               => date('Y-m-d'),
                    'id_control_corte'    => $corte ? $corte->id : null,
                    'id_radicado'         => $id_radicado,
                    'estado'              => $estadoTroqueladoNuevo,
                    'id_usuario_crea'     => Auth::user()->id,
                    'created_at'          => date('Y-m-d H:i:s'),
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Registro guardado correctamente",
                "Tipo" => "success",
                "registro" => $registro
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al guardar el registro",
                "Tipo" => "error"
            ];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // EliminarCorte
    public function AnularDetalleCorte(){
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try{
            $detalleCorte = ordenes_produccion_corte::find($datos->id);
            $detalleCorte->estado = 0;
            $detalleCorte->id_usuario_modifica = $idUsuarioCrea;
            $detalleCorte->updated_at = $fechaCrea;
            $detalleCorte->save();

            $cantidadDetalles = ordenes_produccion_corte::where('id_orden_produccion', $detalleCorte->id_orden_produccion)->where('estado', 1)->count();

            $ordenProduccion = ordenes_produccion_radicados::find($detalleCorte->id_orden_produccion);
            if ($cantidadDetalles == 0) {
                $ordenProduccion->estado_corte = 0;
                $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                $ordenProduccion->updated_at = $fechaCrea;
                $ordenProduccion->save();
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success", "ordenProduccion"=>$ordenProduccion]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    // TraerInformacionRegistroCorte
    public function ListarDetallesCorte() {
        $datos = json_decode($_POST['data']);
        try {
            $listaRegistros = ordenes_produccion_corte::where('id_orden_produccion', $datos->idOrdenProduccion)->where('estado', 1)->get();

            // Iterar sobre cada registro para procesar los ids_cortadores
            foreach ($listaRegistros as $registro) {
                // Dividir los ids_cortadores en un array
                $idsCortadores = explode(',', $registro->ids_cortadores);

                // Obtener los usuarios correspondientes a los IDs
                $cortadores = User::whereIn('id', $idsCortadores)->get(['id', 'name']);

                // Agregar el array de cortadores al registro
                $registro->cortadores = $cortadores;
            }

            // Motivo de la devolución (formulario de calidad más reciente de la orden)
            $formulario_calidad = DB::table('ordenes_produccion_calidad_historial')
                ->where('id_orden_produccion', $datos->idOrdenProduccion)
                ->orderByDesc('id')
                ->value('descripcion');

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "listaRegistros"=>$listaRegistros,
                "formulario_calidad"=>$formulario_calidad
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // finalizarEstadoCorte
    public function FinalizarCorte() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id)->first();
            $ordenProduccion->estado_corte = 2;
            if ($ordenProduccion->actividad == 2) {
                $ordenProduccion->actividad = 3;
            }
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $fechaCrea;
            $ordenProduccion->save();

            //buscar en control_corte por el id_radicado y actualizar el estado
            $id_radicado = $ordenProduccion->id_radicado;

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
                    'fecha'               => date('y-m-d H:i:s'),
                    'id_control_corte'    => $corte->id,
                    'id_radicado'         => $id_radicado,
                    'estado'              => $estado_troquelado,
                    'id_usuario_crea'     => Auth::user()->id,
                    'created_at'          => date('y-m-d H:i:s'),
                    'updated_at'          => date('y-m-d H:i:s'),
                ]);
            }

            $estadosCorte = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                // ->where('estado', 2)
                ->pluck('estado_corte');
                // dd($estadosCorte);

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
            }else {
                // Si no hay registros activos, se considera que todos están anulados → estado 3
                control_corte::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
            }

            $estado_corte = $ordenProduccion->estado_corte;
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "ordenProduccion"=>$ordenProduccion,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // ! =========


    // ! TROQUELADO
    // ListarRegistroTroquelado
    public function MostrarDetalleTroquelado() {
        $datos = json_decode($_POST['data']);
        try {
            $registroTroquelado = ordenes_produccion_troquelado::where('id', $datos->id)->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroTroquelado"=>$registroTroquelado
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }
    // GuardarRegistroTroquelado
    public function GuardarDetalleTroquelado() {
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try{
            $troqueladores = implode(',', $datos->idsTroqueladores);
            $registroTroquelado = ordenes_produccion_troquelado::create([
                'id_orden_produccion' => $datos->idOrdenProduccion,
                'fecha_inicio' => $datos->fechaInicio,
                'fecha_fin' => $datos->fechaFin,
                'total_dias' => $datos->cantidadDias,
                'total_piezas' => $datos->totalPiezas,
                'ids_troqueladores' => $troqueladores,
                'observaciones' => $datos->observaciones,
                'estado'=> 1,
                'id_usuario_crea'=> $idUsuarioCrea,
                'created_at'=> $created_at,
                'id_usuario_modifica'=> $idUsuarioCrea,
                'updated_at'=> $created_at,
            ]);

            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
            $ordenProduccion->estado_troquelado = 1;
            if ($ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 1) {
                $ordenProduccion->actividad = 3;
            }
            if ($ordenProduccion->fecha_inicio_troquelado == "" || $ordenProduccion->fecha_inicio_troquelado == null) {
                $ordenProduccion->fecha_inicio_troquelado = $datos->fechaInicio;
            }
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $created_at;
            $ordenProduccion->save();

            //buscar en control_troquelado por el id_radicado y actualizar el estado
            $id_radicado = $ordenProduccion->id_radicado;
            $estadosTroquelado = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->pluck('estado_troquelado');
            // dd($estadosTroquelado);
            if ($estadosTroquelado->isNotEmpty()) {
                if ($estadosTroquelado->every(fn($estado) => $estado == 2)) {
                    // Todos tienen estado_troquelado = 2 → estado = 3
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                } elseif ($estadosTroquelado->contains(1) || $estadosTroquelado->contains(2)) {
                    // Al menos uno tiene estado_troquelado = 1 → estado = 2
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // Si no todos son 2 y ninguno es 1 → no hacer nada
            }
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success", "ordenProduccion"=>$ordenProduccion]; 
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    // ActualizarTroquelado
    public function ActualizarDetalleTroquelado() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try {
            $troqueladores = implode(',', $datos->idsTroqueladores);
            $registro = ordenes_produccion_troquelado::where('id', $datos->id)->first();
            $registro->fecha_inicio = $datos->fechaInicio;
            $registro->fecha_fin = $datos->fechaFin;
            $registro->total_dias = $datos->cantidadDias;
            $registro->total_piezas = $datos->totalPiezas;
            $registro->ids_troqueladores = $troqueladores;
            $registro->observaciones = $datos->observaciones;
            $registro->id_usuario_modifica =  $idUsuarioCrea;
            $registro->updated_at = $created_at;
            $registro->save();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro guardado correctamente",
                "Tipo"=>"success",
                "registro"=>$registro
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // EliminarTroquelado
    public function AnularDetalleTroquelado(){
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try{
            $detalleTroquelado = ordenes_produccion_troquelado::find($datos->id);
            $detalleTroquelado->estado = 0;
            $detalleTroquelado->id_usuario_modifica = $idUsuarioCrea;
            $detalleTroquelado->updated_at = $fechaCrea;
            $detalleTroquelado->save();

            $cantidadDetalles = ordenes_produccion_troquelado::where('id_orden_produccion', $detalleTroquelado->id_orden_produccion)->where('estado', 1)->count();

            $ordenProduccion = ordenes_produccion_radicados::find($detalleTroquelado->id_orden_produccion);
            if ($cantidadDetalles == 0) {
                $ordenProduccion->estado_troquelado = 0;
                $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                $ordenProduccion->updated_at = $fechaCrea;
                $ordenProduccion->save();
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success" , "ordenProduccion"=>$ordenProduccion];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }

    // TraerInformacionRegistroTroquelado
    public function ListarDetallesTroquelado() {
        $datos = json_decode($_POST['data']);
        try {
            $listaRegistros = ordenes_produccion_troquelado::where('id_orden_produccion', $datos->idOrdenProduccion)->where('estado', 1)->get();

            // Iterar sobre cada registro para procesar los ids_cortadores
            foreach ($listaRegistros as $registro) {
                // Dividir los ids_cortadores en un array
                $idsTroqueladores = explode(',', $registro->ids_troqueladores);

                // Obtener los usuarios correspondientes a los IDs
                $troqueladores = User::whereIn('id', $idsTroqueladores)->get(['id', 'name']);

                // Agregar el array de cortadores al registro
                $registro->troqueladores = $troqueladores;
            }

            // Motivo de la devolución (formulario de calidad más reciente de la orden)
            $formulario_calidad = DB::table('ordenes_produccion_calidad_historial')
                ->where('id_orden_produccion', $datos->idOrdenProduccion)
                ->orderByDesc('id')
                ->value('descripcion');

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "listaRegistros"=>$listaRegistros,
                "formulario_calidad"=>$formulario_calidad
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // finalizarEstadoTroquelado
    public function FinalizarTroquelado() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id)->first();
            $ordenProduccion->estado_troquelado = 2;
            if ($ordenProduccion->actividad == 3 || $ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 1) {
                $ordenProduccion->actividad = 4;
            }
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $fechaCrea;
            $ordenProduccion->save();

            $estado_troquelado = $ordenProduccion->estado_troquelado;

            // Verificar y actualizar estado en control_corte
            $id_radicado = $ordenProduccion->id_radicado;

            $estadosTroquelado = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                // ->where('actividad', '!=', 0)
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                // ->where('estado', 2)
                ->pluck('estado_troquelado');
                // dd($estadosCorte);

            if ($estadosTroquelado->isNotEmpty()) {
                if ($estadosTroquelado->every(fn($estado) => $estado == 2)) {
                    // Todos tienen control_troquelado = 2 → estado = 3
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                } elseif ($estadosTroquelado->contains(1) || $estadosTroquelado->contains(2)) {
                    // Al menos uno tiene control_troquelado = 1 → estado = 2
                    control_troquelado::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
                // Si no todos son 2 y ninguno es 1 → no hacer nada
            }else {
                // Si no hay registros activos, se considera que todos están anulados → estado 3
                control_troquelado::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 3,
                        'id_usuario_modifica' => Auth::user()->id,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
            }

            //generar orden de ensamble
            $existe = control_ensamble::where('id_radicado', $id_radicado)->exists();
            if (!$existe) {
                // Buscar una orden de troquelado cualquiera con ese id_radicado
                $troquelado = control_troquelado::where('id_radicado', $id_radicado)->orderBy('id')->first();
                $control = control_ensamble::orderBy('id', 'desc')->first();
                $consecutivo = $control ? (int)$control->consecutivo + 1 : 1;
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

                // Verificar estado_ensamble de las órdenes de producción relacionadas
                $radicados = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    // ->where('actividad', '!=', 0)
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                    ->pluck('estado_ensamble');

                $estado_ensamble = 1; // Valor por defecto

                if ($radicados->every(fn($estado) => $estado == 2)) {
                    $estado_ensamble = 3;
                } elseif ($radicados->contains(1) || $radicados->contains(2)) {
                    $estado_ensamble = 2;
                } elseif ($radicados->every(fn($estado) => is_null($estado))) {
                    $estado_ensamble = 1;
                }
                control_ensamble::create([
                    'consecutivo'         => $consecutivo,
                    'fecha'               => date('y-m-d H:i:s'),
                    'id_control_troquelado'    => $troquelado ? $troquelado->id : null,
                    'id_radicado'         => $id_radicado,
                    'estado'              => $estado_ensamble,
                    'id_usuario_crea'     => Auth::user()->id,
                    'created_at'          => date('y-m-d H:i:s'),
                    'updated_at'          => date('y-m-d H:i:s'),
                ]);
            }
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "ordenProduccion"=>$ordenProduccion,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // ! =========


    // ! ENSAMBLE
    // ListarRegistroEnsamble
    public function MostrarDetalleEnsamble() {
        $datos = json_decode($_POST['data']);
        try {
            $registroEnsamble = ordenes_produccion_ensamble::where('id', $datos->id)->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroCorte"=>$registroEnsamble
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // GuardarRegistroEnsamble
    public function GuardarDetalleEnsamble() {
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try{

            $cortadores = implode(',', $datos->idsCortadores);

            $detallesOrdenesGuardados = '';
            $todosDetalllesOrdenesGuardados = [];

            if (count($datos->ordenes) == 0) {
                $registroEnsamble = ordenes_produccion_ensamble::create([
                    'id_orden_produccion' => $datos->idOrdenProduccion,
                    'fecha_inicio' => $datos->fechaInicio,
                    'fecha_fin' => $datos->fechaFin,
                    'total_dias' => $datos->cantidadDias,
                    'ids_ensambladores' => $cortadores,
                    'observaciones' => $datos->observaciones,
                    'estado'=> 1,
                    'id_usuario_crea'=> $idUsuarioCrea,
                    'created_at'=> $created_at,
                    'id_usuario_modifica'=> $idUsuarioCrea,
                    'updated_at'=> $created_at,
                ]);

                // Obtener todos los registros de ensamblaje de la orden
                $registrosEnsamble = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->idOrdenProduccion)->pluck('ids_ensambladores');

                // Extraer y unificar todos los IDs de ensambladores
                $idsEnsambladores = $registrosEnsamble
                    ->flatMap(fn($ids) => $ids ? explode(',', $ids) : [])
                    ->unique()
                    ->values()
                    ->toArray();

                // Verificar si hay ensambladores antes de consultar las líneas de producción
                $ids_produccion_lineas_ensambladores = !empty($idsEnsambladores)
                    ? User::whereIn('id', $idsEnsambladores)
                        ->pluck('id_produccion_linea')
                        ->unique()
                        ->values()
                        ->toArray()
                    : [];

                // Asegurar unicidad y convertir a cadena separada por comas
                $ids_produccion_lineas = implode(',', $ids_produccion_lineas_ensambladores);

                $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
                $ordenProduccion->estado_ensamble = 1;
                if ($ordenProduccion->actividad == 1 || $ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 3) {
                    $ordenProduccion->actividad = 4;
                }
                $ordenProduccion->ids_produccion_lineas = $ids_produccion_lineas;
                $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                $ordenProduccion->updated_at = $created_at;
                $ordenProduccion->save();

                // Verificar y actualizar estado en control_corte
                $id_radicado = $ordenProduccion->id_radicado;
                control_ensamble::asegurarParaRadicado($id_radicado);

                $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    // ->where('actividad', '!=', 0)
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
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
                                'updated_at' => date('y-m-d H:i:s')
                            ]);
                    } elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                        // Al menos uno es 1 o 2 → estado = 2
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 2,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('y-m-d H:i:s')
                            ]);
                    }
                }else {
                    // Si no hay registros activos, se considera que todos están anulados → estado 3
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }

            }else{
                $numeroRandom = rand(1000, 9999);
                foreach ($datos->ordenes as $orden) {
                    $registroEnsamble = ordenes_produccion_ensamble::create([
                        'id_orden_produccion' => $orden->id,
                        'fecha_inicio' => $datos->fechaInicio,
                        'fecha_fin' => $datos->fechaFin,
                        'total_dias' => $datos->cantidadDias,
                        'ids_ensambladores' => $cortadores,
                        'observaciones' => $datos->observaciones,
                        'estado'=> 1,
                        'id_usuario_crea'=> $idUsuarioCrea,
                        'created_at'=> $created_at,
                        'id_usuario_modifica'=> $idUsuarioCrea,
                        'updated_at'=> $created_at,
                    ]);

                    // Obtener todos los registros de ensamblaje de la orden
                    $registrosEnsamble = ordenes_produccion_ensamble::where('id_orden_produccion', $orden->id)->pluck('ids_ensambladores');

                    // Extraer y unificar todos los IDs de ensambladores
                    $idsEnsambladores = $registrosEnsamble
                        ->flatMap(fn($ids) => $ids ? explode(',', $ids) : [])
                        ->unique()
                        ->values()
                        ->toArray();

                    // Verificar si hay ensambladores antes de consultar las líneas de producción
                    $ids_produccion_lineas_ensambladores = !empty($idsEnsambladores)
                        ? User::whereIn('id', $idsEnsambladores)
                            ->pluck('id_produccion_linea')
                            ->unique()
                            ->values()
                            ->toArray()
                        : [];

                    // Asegurar unicidad y convertir a cadena separada por comas
                    $ids_produccion_lineas = implode(',', $ids_produccion_lineas_ensambladores);
                    $ordenProduccion = ordenes_produccion_radicados::where('id', $orden->id)->first();
                    $ordenProduccion->estado_ensamble = 1;
                    if ($ordenProduccion->actividad == 1 || $ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 3) {
                        $ordenProduccion->actividad = 4;
                    }
                    $ordenProduccion->ids_produccion_lineas = $ids_produccion_lineas;
                    $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                    $ordenProduccion->updated_at = $created_at;
                    $ordenProduccion->save();

                    $registroEnsamble->identificadorLista = $numeroRandom;
                    $todosDetalllesOrdenesGuardados[] = $registroEnsamble;

                    // Verificar y actualizar estado en control_corte
                    $id_radicado = $ordenProduccion->id_radicado;
                    control_ensamble::asegurarParaRadicado($id_radicado);

                    $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                        ->where('id_radicado', $id_radicado)
                        ->whereNotNull('orden_produccion')
                        // ->where('actividad', '!=', 0)
                        ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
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
                                    'updated_at' => date('y-m-d H:i:s')
                                ]);
                        } elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                            // Al menos uno es 1 o 2 → estado = 2
                            control_ensamble::where('id_radicado', $id_radicado)
                                ->update([
                                    'estado' => 2,
                                    'id_usuario_modifica' => Auth::user()->id,
                                    'updated_at' => date('y-m-d H:i:s')
                                ]);
                        }
                    }else {
                        // Si no hay registros activos, se considera que todos están anulados → estado 3
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 3,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    }
                }
                $detallesOrdenesGuardados= $registroEnsamble;
                $idsUsuarios = explode(',', $detallesOrdenesGuardados->ids_ensambladores);
                $ensambladores = User::whereIn('id', $idsUsuarios)->get(['id', 'name']);
                $detallesOrdenesGuardados->ensambladores = $ensambladores;
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success", "ordenProduccion"=>$ordenProduccion, "detallesOrdenesGuardados"=>$detallesOrdenesGuardados, "todosDetalllesOrdenesGuardados"=>$todosDetalllesOrdenesGuardados]; 
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    // ActualizarEnsamble
    public function ActualizarDetalleEnsamble() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try {

            if (count($datos->ordenes) > 0) {
                foreach ($datos->ordenes as $orden) {
                    $ensambladores = implode(',', $datos->idsEnsambladores);
                    $registro = ordenes_produccion_ensamble::where('id', $orden->id)->first();
                    $registro->fecha_inicio = $datos->fechaInicio;
                    $registro->fecha_fin = $datos->fechaFin;
                    $registro->total_dias = $datos->cantidadDias;
                    $registro->observaciones = $datos->observaciones;
                    $registro->ids_ensambladores = $ensambladores;
                    $registro->id_usuario_modifica =  $idUsuarioCrea;
                    $registro->updated_at = $created_at;
                    $registro->save();
                }
            }else {
                $ensambladores = implode(',', $datos->idsEnsambladores);
                $registro = ordenes_produccion_ensamble::where('id', $datos->id)->first();
                $registro->fecha_inicio = $datos->fechaInicio;
                $registro->fecha_fin = $datos->fechaFin;
                $registro->total_dias = $datos->cantidadDias;
                $registro->observaciones = $datos->observaciones;
                $registro->ids_ensambladores = $ensambladores;
                $registro->id_usuario_modifica =  $idUsuarioCrea;
                $registro->updated_at = $created_at;
                $registro->save();
            }

            $idsUsuarios = explode(',', $registro->ids_ensambladores);
            $ensambladores = User::whereIn('id', $idsUsuarios)->get(['id', 'name']);
            // $listaRegistros = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->idOrdenProduccion)->where('estado',1)->get();  
            // foreach ($listaRegistros as $registro) {
            //     $registro->ensambladores = $ensambladores;
            // }
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro guardado correctamente",
                "Tipo"=>"success",
                "registro"=>$registro,
                "ensambladores"=>$ensambladores
            ];

        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // EliminarEnsamble
    public function AnularDetalleEnsamble(){
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try{

            if (count($datos->ordenes) > 0) {
                foreach ($datos->ordenes as $orden) {
                    $detalleEnsamble = ordenes_produccion_ensamble::find($orden->id);
                    $detalleEnsamble->estado = 0;
                    $detalleEnsamble->id_usuario_modifica = $idUsuarioCrea;
                    $detalleEnsamble->updated_at = $fechaCrea;
                    $detalleEnsamble->save();

                    $cantidadDetalles = ordenes_produccion_ensamble::where('id_orden_produccion', $detalleEnsamble->id_orden_produccion)->where('estado', 1)->count();

                    $ordenProduccion = ordenes_produccion_radicados::find($detalleEnsamble->id_orden_produccion);
                    if ($cantidadDetalles == 0) {
                        $ordenProduccion->estado_ensamble = 0;
                        $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                        $ordenProduccion->updated_at = $fechaCrea;
                        $ordenProduccion->save();
                    }
                }
            }else{
                $detalleEnsamble = ordenes_produccion_ensamble::find($datos->id);
                $detalleEnsamble->estado = 0;
                $detalleEnsamble->id_usuario_modifica = $idUsuarioCrea;
                $detalleEnsamble->updated_at = $fechaCrea;
                $detalleEnsamble->save();

                $cantidadDetalles = ordenes_produccion_ensamble::where('id_orden_produccion', $detalleEnsamble->id_orden_produccion)->where('estado', 1)->count();

                $ordenProduccion = ordenes_produccion_radicados::find($detalleEnsamble->id_orden_produccion);
                if ($cantidadDetalles == 0) {
                    $ordenProduccion->estado_ensamble = 0;
                    $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                    $ordenProduccion->updated_at = $fechaCrea;
                    $ordenProduccion->save();
                }
            }


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success", "ordenProduccion"=>$ordenProduccion]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    public function ListarDetallesPorOpesSeleccionadasEnsamble(){
        $datos = json_decode($_POST['data']);
        try {
            $listaRegistrosEmsamble = ordenes_produccion_ensamble::whereIn('id_orden_produccion', $datos->idsOrdenes)->where('estado',1)->get(); // Agrupar por id_orden_produccion
            foreach ($listaRegistrosEmsamble as $registro) {
                $idsUsuarios = explode(',', $registro->ids_ensambladores);
                $ensambladores = User::whereIn('id', $idsUsuarios)->get(['id', 'name']);
                $registro->ensambladores = $ensambladores;
            }
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "listaRegistrosEmsamble"=>$listaRegistrosEmsamble,
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }
    public function GuardarDetallesOpesSeleccionadasEnsamble(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {
            foreach ($datos->idsOrdenes as $idOrden) {
                //crear un registro por cada id en ordenes_produccion_ensamble
                $registroEnsamble = ordenes_produccion_ensamble::create([
                    'id_orden_produccion' => $idOrden,
                    'fecha_inicio' => $datos->fecha_inicio,
                    'fecha_fin' => $datos->fecha_fin,
                    'total_dias' => $datos->total_dias,
                    'ids_ensambladores' => !empty($datos->idsEnsambladores) ? implode(',', $datos->idsEnsambladores) : null,
                    'observaciones' => $datos->observaciones ?? '',
                    'estado'=> 1,
                    'multiple'=> 1,
                    'id_usuario_crea'=> Auth::user()->id,
                    'created_at'=> date('Y-m-d H:i:s'),
                    'id_usuario_modifica'=> Auth::user()->id,
                    'updated_at'=> date('Y-m-d H:i:s'),
                ]);

                // Obtener todos los registros de ensamblaje de la orden
                $registrosEnsamble = ordenes_produccion_ensamble::where('id_orden_produccion', $idOrden)->pluck('ids_ensambladores');

                // Extraer y unificar todos los IDs de ensambladores
                $idsEnsambladores = $registrosEnsamble
                    ->flatMap(fn($ids) => $ids ? explode(',', $ids) : [])
                    ->unique()
                    ->values()
                    ->toArray();

                // Verificar si hay ensambladores antes de consultar las líneas de producción
                $ids_produccion_lineas_ensambladores = !empty($idsEnsambladores)
                    ? User::whereIn('id', $idsEnsambladores)
                        ->pluck('id_produccion_linea')
                        ->unique()
                        ->values()
                        ->toArray()
                    : [];

                // Asegurar unicidad y convertir a cadena separada por comas
                $ids_produccion_lineas = implode(',', $ids_produccion_lineas_ensambladores);

                //buscar en ordenes_produccion_radicados el registro con el id_orden_produccion = $idOrden y actualiar el estado_ensamble a 1 si es igual a null y la actividad pero solo si es actividad == 1 || actividad == 2 || actividad == 3
                $ordenProduccion = ordenes_produccion_radicados::where('id', $idOrden)->first();
                if ($ordenProduccion->estado_ensamble == null) {
                    $ordenProduccion->estado_ensamble = 1;
                }
                if ($ordenProduccion->actividad == 1 || $ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 3) {
                    $ordenProduccion->actividad = 4;
                }
                $ordenProduccion->ids_produccion_lineas = $ids_produccion_lineas;
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();

                // Verificar y actualizar estado en control_corte
                $id_radicado = $ordenProduccion->id_radicado;
                control_ensamble::asegurarParaRadicado($id_radicado);

                $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    // ->where('actividad', '!=', 0)
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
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
                                'updated_at' => date('y-m-d H:i:s')
                            ]);
                    } elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                        // Al menos uno es 1 o 2 → estado = 2
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 2,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('y-m-d H:i:s')
                            ]);
                    }
                }else {
                    // Si no hay registros activos, se considera que todos están anulados → estado 3
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }
            }

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se ha guardo el registro correctamente",
                "Tipo"=>"success",
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar el registro",
                "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }
    public function ActualizarDetallesOpesSeleccionadasEnsamble()
    {
        $datos = json_decode($_POST['data']);
        try {
            // Asegurar que idsEnsambladores sea un string separado por comas
            $idsEnsambladores = !empty($datos->idsEnsambladores) ? implode(',', $datos->idsEnsambladores) : '';

            // Actualizar múltiples registros en una sola consulta
            ordenes_produccion_ensamble::whereIn('id', $datos->idsDetalles)->update([
                'fecha_inicio' => $datos->fecha_inicio,
                'fecha_fin' => $datos->fecha_fin,
                'total_dias' => $datos->total_dias,
                'ids_ensambladores' => $idsEnsambladores,
                'observaciones' => $datos->observaciones ?? '',
                'id_usuario_modifica' => Auth::user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Obtener los ID de órdenes de producción asociadas a los detalles
            $idsOrdenes = ordenes_produccion_ensamble::whereIn('id', $datos->idsDetalles)
                ->pluck('id_orden_produccion')
                ->unique()
                ->toArray();

            // Obtener todos los registros de ensamblaje de esas órdenes
            $registrosEnsamble = ordenes_produccion_ensamble::whereIn('id_orden_produccion', $idsOrdenes)->get();

            // Extraer y unificar todos los IDs de ensambladores
            $idsEnsambladores = $registrosEnsamble->flatMap(fn($registro) =>
            $registro->ids_ensambladores ? explode(',', $registro->ids_ensambladores) : []
            )->unique()->values()->toArray();

            // Consultar las líneas de producción asociadas a los ensambladores si existen
            $ids_produccion_lineas_ensambladores = !empty($idsEnsambladores)
            ? User::whereIn('id', $idsEnsambladores)
                ->pluck('id_produccion_linea')
                ->unique()
                ->values()
                ->toArray()
            : [];

            // Asegurar unicidad y convertir a cadena separada por comas
            $ids_produccion_lineas = implode(',', $ids_produccion_lineas_ensambladores);

            // Actualizar cada orden de producción con los nuevos IDs de líneas de producción
            ordenes_produccion_radicados::whereIn('id', $idsOrdenes)->update([
                'ids_produccion_lineas' => $ids_produccion_lineas,
                'id_usuario_modifica' => Auth::user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);



            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se han actualizado los registros correctamente",
                "Tipo" => "success",
            ];
        } catch (\Throwable $th) {
            // Para debug: error_log($th->getMessage());
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al actualizar los registros",
                "Tipo" => "error",
            ];
        }

        return json_encode($mensaje);
    }

    public function GuardarDetallesOpesSeleccionadasDespacho(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {
            foreach ($datos->idsOrdenes as $idOrden) {
                //crear un registro por cada id en ordenes_produccion_ensamble
                $registroDespacho = ordenes_produccion_despachos::create([
                    'id_orden_produccion' => $idOrden,
                    'fecha' => $datos->fecha,
                    'numero_remision' => $datos->numero_remision,
                    'observaciones' => $datos->observaciones ?? '',
                    'estado'=> 1,
                    'multiple'=> 1,
                    'id_usuario_crea'=> Auth::user()->id,
                    'created_at'=> date('Y-m-d H:i:s'),
                    'id_usuario_modifica'=> Auth::user()->id,
                    'updated_at'=> date('Y-m-d H:i:s'),
                ]);

                //buscar en ordenes_produccion_radicados el registro con el id_orden_produccion = $idOrden y actualiar el estado_despacho a 1 si es igual a null y la actividad pero solo si es actividad == 1 || actividad == 2 || actividad == 3
                $ordenProduccion = ordenes_produccion_radicados::where('id', $idOrden)->first();
                if ($ordenProduccion->estado_despacho == null) {
                    $ordenProduccion->estado_despacho = 1;
                }
                $ordenProduccion->actividad = 6;
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();
                EstadoDespachoRadicado::sincronizar($ordenProduccion->id_radicado);
            }

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se ha guardo el registro correctamente",
                "Tipo"=>"success",
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar el registro",
                "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ActualizarDetallesOpesSeleccionadasDespacho(){
        $datos = json_decode($_POST['data']);
        try {
            // Actualizar múltiples registros en una sola consulta
            ordenes_produccion_despachos::whereIn('id', $datos->idsDetalles)->update([
                'fecha' => $datos->fecha,
                'numero_remision' => $datos->numero_remision,
                'observaciones' => $datos->observaciones ?? '',
                'id_usuario_modifica' => Auth::user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se han actualizado los registros correctamente",
                "Tipo" => "success",
            ];
        } catch (\Throwable $th) {
            // Para debug: error_log($th->getMessage());
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al actualizar los registros",
                "Tipo" => "error",
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarDetallesPorOpesSeleccionadasDespacho(){
        $datos = json_decode($_POST['data']);
        try {
            $listaRegistrosDespacho = ordenes_produccion_despachos::whereIn('id_orden_produccion', $datos->idsOrdenes)->where('estado',1)->get();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "listaRegistrosDespacho"=>$listaRegistrosDespacho
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function FinalizarActividadEnsambleOpesSeleccionadas(){
        $datos = json_decode($_POST['data']);
        try {
            foreach ($datos->idsOrdenes as $idOrden) {
                $ordenProduccion = ordenes_produccion_radicados::where('id', $idOrden)->first();
                $ordenProduccion->estado_ensamble = 2;
                if ($ordenProduccion->actividad == 1 || $ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 3 || $ordenProduccion->actividad == 4) {
                    $ordenProduccion->actividad = 9;
                }
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();
            }

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se ha finalizado la actividad correctamente",
                "Tipo"=>"success",
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al finalizar la actividad",
                "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function FinalizarActividadDespachoOpesSeleccionadas(){
        $datos = json_decode($_POST['data']);
        try {
            $idsRadicados = [];
            foreach ($datos->idsOrdenes as $idOrden) {
                $ordenProduccion = ordenes_produccion_radicados::where('id', $idOrden)->first();
                $idsRadicados[] = $ordenProduccion->id_radicado;
                $ordenProduccion->estado_despacho = 2;
                $ordenProduccion->estado = 3;
                if ($ordenProduccion->actividad == 1 || $ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 3 || $ordenProduccion->actividad == 4 || $ordenProduccion->actividad == 6 || $ordenProduccion->actividad == 9) {
                    $ordenProduccion->actividad = 13;
                }
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();
            }
            foreach (array_unique($idsRadicados) as $idRadicado) {
                EstadoDespachoRadicado::sincronizar($idRadicado);
            }
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se ha finalizado la actividad correctamente",
                "Tipo"=>"success",
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al finalizar la actividad",
                "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function FinalizarActividadCalidadOpesSeleccionadas(){
        $datos = json_decode($_POST['data']);
        try {
            foreach ($datos->idsOrdenes as $idOrden) {
                $ordenProduccion = ordenes_produccion_radicados::where('id', $idOrden)->first();
                $ordenProduccion->estado_calidad = 2;
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();
            }
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se ha finalizado la actividad correctamente",
                "Tipo"=>"success",
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al finalizar la actividad",
                "Tipo"=>"error"
            ];
        } catch (\Throwable $th) {
        }
        return json_encode($mensaje);
    }

    public function GuardarDetallesOpesSeleccionadasCalidad(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {

            foreach ($datos->idsOrdenes as  $idOrden) {

                $registroCalida = ordenes_produccion_calidad::create([
                    'id_orden_produccion' => $idOrden,
                    'fecha' => $datos->fecha,
                    'ids_revisadores' => implode(',', $datos->ids_revisadores),
                    'marca_bodega' => $datos->marca_bodega,
                    'codigo_supervisor' => $datos->codigo_supervisor,
                    'observaciones' => $datos->observaciones ?? '',
                    'ubicacion' => $datos->ubicacion ?? '',
                    'estado'=> 1,
                    'multiple'=> 1,
                    'id_usuario_crea'=> Auth::user()->id,
                    'id_usuario_modifica'=> Auth::user()->id,
                    'created_at'=> date('Y-m-d H:i:s'),
                    'updated_at'=> date('Y-m-d H:i:s'),
                ]);

                $ordenProduccion = ordenes_produccion_radicados::where('id', $idOrden)->first();
                if ($ordenProduccion->estado_calidad == null) {
                    $ordenProduccion->estado_calidad = 1;
                }
                if ($ordenProduccion->actividad == 1 || $ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 3 || $ordenProduccion->actividad == 4 || $ordenProduccion->actividad == 9) {
                    if ($datos->resultado == 1) {
                        $ordenProduccion->actividad = 7;
                    }elseif ($datos->resultado == 2) {
                        $ordenProduccion->actividad = 6;
                    }
                }
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();
            }

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se ha guardo el registro correctamente",
                "Tipo"=>"success",
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar el registro",
                "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }
    public function ActualizarDetallesOpesSeleccionadasCalidad(){
        $datos = json_decode($_POST['data']);
        try {
            // Actualizar múltiples registros en una sola consulta
            ordenes_produccion_calidad::whereIn('id', $datos->idsDetalles)->update([
                'fecha' => $datos->fecha,
                'ids_revisadores' => implode(',', $datos->ids_revisadores),
                'marca_bodega' => $datos->marca_bodega,
                'codigo_supervisor' => $datos->codigo_supervisor,
                'observaciones' => $datos->observaciones ?? '',
                'ubicacion' => $datos->ubicacion ?? '',
                'id_usuario_modifica' => Auth::user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se han actualizado los registros correctamente",
                "Tipo" => "success",
            ];
        } catch (\Throwable $th) {
            dd($th);
            // Para debug: error_log($th->getMessage());
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al actualizar los registros",
                "Tipo" => "error",
            ];
        }
        return json_encode($mensaje);
    }
    public function ListarDetallesPorOpesSeleccionadasCalidad(){
        $datos = json_decode($_POST['data']);
        try {
            $listaRegistrosCalidad = ordenes_produccion_calidad::whereIn('id_orden_produccion', $datos->idsOrdenes)->where('estado',1)->get();
            foreach ($listaRegistrosCalidad as $registro) {
                $registro->marca_bodega = $registro->marca_bodega == 1 ? true : false;
                $idsUsuarios = explode(',', $registro->ids_revisadores);
                $revisadores = User::whereIn('id', $idsUsuarios)->get(['id', 'name']);
                $registro->revisadores = $revisadores;
            }
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "listaRegistrosCalidad"=>$listaRegistrosCalidad
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function AnularRegistroCalidad(){
        $datos = json_decode($_POST['data']);
        try {
            //cambiarle el estado a 0 al registro de ordenes_produccion_calidad
            $registroCalidad = ordenes_produccion_calidad::find($datos->id);
            $registroCalidad->estado = 0;
            $registroCalidad->id_usuario_modifica = Auth::user()->id;
            $registroCalidad->updated_at = date('Y-m-d H:i:s');
            $registroCalidad->save();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se ha eliminado el registro correctamente",
                "Tipo"=>"success",
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al eliminar el registro",
                "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    // TraerInformacionRegistroEnsamble
    public function ListarDetallesEnsamble() {
        $datos = json_decode($_POST['data']);
        $ensambladores=[];
        $idsUsuarios=[];
        try {
            $listaRegistros = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->idOrdenProduccion)->where('estado',1)->get();  
            foreach ($listaRegistros as $registro) {
                $idsUsuarios = explode(',', $registro->ids_ensambladores);
                $ensambladores = User::whereIn('id', $idsUsuarios)->get(['id', 'name']);
                $registro->ensambladores = $ensambladores;
            }

            // Motivo de la devolución (formulario de calidad más reciente de la orden)
            $formulario_calidad = DB::table('ordenes_produccion_calidad_historial')
                ->where('id_orden_produccion', $datos->idOrdenProduccion)
                ->orderByDesc('id')
                ->value('descripcion');

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "listaRegistros"=>$listaRegistros,
                "formulario_calidad"=>$formulario_calidad
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }


    // finalizarEstadoEnsamble
    public function FinalizarEnsamble() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {

            $ordenes = count($datos->ordenes) > 0 ? array_column($datos->ordenes, 'id') : [$datos->id];
            foreach ($ordenes as $orden) {
                $ordenProduccion = ordenes_produccion_radicados::where('id', $orden)->first();
                $ordenProduccion->estado_ensamble = 2;
                if ($ordenProduccion->actividad == 1 || $ordenProduccion->actividad == 2 || $ordenProduccion->actividad == 3 || $ordenProduccion->actividad == 4) {
                    $ordenProduccion->actividad = 9;
                }
                $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                $ordenProduccion->updated_at = $fechaCrea;
                $ordenProduccion->save();

                // Verificar y actualizar estado en control_corte
                $id_radicado = $ordenProduccion->id_radicado;

                $estadosEnsamble = DB::table('ordenes_produccion_radicados')
                    ->where('id_radicado', $id_radicado)
                    ->whereNotNull('orden_produccion')
                    // ->where('actividad', '!=', 0)
                    ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                    ->pluck('estado_ensamble');

                if ($estadosEnsamble->isNotEmpty()) {
                    $estadosEnsamble = $estadosEnsamble->map(fn($estado) => (int) $estado);

                    // 👉 Si alguno tiene estado_ensamble = 3 → actualizar a estado 4
                    if ($estadosEnsamble->contains(3)) {
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 4,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    }
                    // ✅ Todos son 2 → actualizar a estado 3
                    elseif ($estadosEnsamble->every(fn($estado) => $estado === 2)) {
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 3,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    }
                    // 🔁 Si hay mezcla de 1 y 2 → actualizar a estado 2
                    elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
                        control_ensamble::where('id_radicado', $id_radicado)
                            ->update([
                                'estado' => 2,
                                'id_usuario_modifica' => Auth::user()->id,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    }
                } else {
                    // Si no hay registros activos, se considera que todos están anulados → estado 3
                    control_ensamble::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => Auth::user()->id,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                }

            }

            $estado_ensamble = $ordenProduccion->estado_ensamble;
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "ordenProduccion"=>$ordenProduccion,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function ListarAdjuntosIngenieriaOrdenProduccion() {
        $datos = json_decode($_POST['data']);

        try {
            // $idRadicado = radicaciones_items::where('id', $datos->idItemRadicado)->first()->idRadicacion;

            $adjuntosIngenieria = ingenierias_adjuntos::where('id_radicacion', $datos->idRadicado)->get();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Adjuntos encontrados",
                "Tipo"=>"success",
                "adjuntosIngenieria"=>$adjuntosIngenieria
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar los adjuntos",
                "Tipo"=>"error"];

            dd($th);
        }

        return json_encode($mensaje);
    }

    public function EnviarOrdenProduccionDespacho() {
        $datos = json_decode($_POST['data']);
        try {
            $orden = ordenes_produccion_radicados::find($datos->idOrdenProduccion);
            $orden->estado = 3;
            $orden->save();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Orden de producci&oacuten enviada a despacho",
                "Tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al enviar la orden de producci&oacuten a despacho",
                "Tipo"=>"error"];

            dd($th);
        }

        return json_encode($mensaje);
    }

    public function ListarDetallesPintura() {
        $datos = json_decode($_POST['data']);
        try {
            $detallesPintura = radicaciones_pintura_detalles::where('id_radicado_pintura', $datos->idRadicadoPintura)->where('estado', 1)->get();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "detallesPintura"=>$detallesPintura
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function GuardarDetallePintura() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {

            $sumaCantidad = radicaciones_pintura_detalles::where('id_radicado_pintura', $datos->idOrden)->where('estado', 1)->sum('cantidad');
            $cantidadDisponible = radicaciones_pintura::where('id', $datos->idOrden)->first()->cantidad_barras - $sumaCantidad;

            // if ($cantidadDisponible < $datos->cantidad) {
            //     $mensaje = [
            //         "Titulo"=>"Alerta",
            //         "Respuesta"=>"La cantidad ingresada supera la cantidad disponible",
            //         "Tipo"=>"warning"];
            //     return json_encode($mensaje);
            // }

            $registro = radicaciones_pintura_detalles::create([
                'id_radicado_pintura' => $datos->idOrden,
                'fecha_inicio' => $datos->fechaInicio,
                'fecha_fin' => $datos->fechaFin,
                'cantidad' => $datos->cantidad,
                'observaciones' => $datos->observaciones,
                'estado' => 1,
                'id_usuario_crea' => $idUsuarioCrea,
                'created_at' => $fechaCrea,
                'id_usuario_modifica' => $idUsuarioCrea,
                'updated_at' => $fechaCrea,
            ]);

            $radicado_pintura = radicaciones_pintura::find($datos->idOrden);
            $radicado_pintura->cantidad_terminada = $sumaCantidad + $datos->cantidad;
            $radicado_pintura->saldo = $cantidadDisponible - $datos->cantidad;
            $radicado_pintura->updated_at = $fechaCrea;
            $radicado_pintura->id_usuario_modifica = $idUsuarioCrea;
            $radicado_pintura->save();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro guardado correctamente",
                "Tipo"=>"success",
                "registro"=>$registro,
                "cantidad_terminada"=>$radicado_pintura->cantidad_terminada,
                "saldo"=>$radicado_pintura->saldo
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function MostrarDetallePintura() {
        $datos = json_decode($_POST['data']);
        try {
            $detallePintura = radicaciones_pintura_detalles::find($datos->id);
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "detallePintura"=>$detallePintura
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function ActualizarDetallePintura() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        // dd($datos);
        try {

            $detallePintura = radicaciones_pintura_detalles::find($datos->id);

            $idOrden = $detallePintura->id_radicado_pintura; // id de la orden de pintura, se extrae de la busqueda 
            $cantidadDisponible = radicaciones_pintura::where('id', $idOrden)->first()->cantidad_barras; // cantidad disponible de barras
            $sumaCantidadInicial = radicaciones_pintura_detalles::where('id_radicado_pintura', $idOrden)->where('id', '!=', $datos->id)->where('estado', 1)->sum('cantidad'); // suma de la cantidad de barras de los detalles de pintura anteriores
            $sumaCantidad = $sumaCantidadInicial + $datos->cantidad; // suma de la cantidad de barras de los detalles de pintura anteriores + la cantidad de barras del detalle actual

            // if ($cantidadDisponible < $sumaCantidad) {
            //     $mensaje = [
            //         "Titulo"=>"Alerta",
            //         "Respuesta"=>"La cantidad ingresada supera la cantidad disponible",
            //         "Tipo"=>"warning"];
            //     return json_encode($mensaje);
            // }

            $detallePintura->fecha_inicio = $datos->fechaInicio;
            $detallePintura->fecha_fin = $datos->fechaFin;
            $detallePintura->cantidad = $datos->cantidad;
            $detallePintura->observaciones = $datos->observaciones;
            $detallePintura->id_usuario_modifica = $idUsuarioCrea;
            $detallePintura->updated_at = $fechaCrea;
            $detallePintura->save();

            // ? Actualizar la cantidad de barras terminadas y el saldo de la orden de pintura
            $radicado_pintura = radicaciones_pintura::find($idOrden);
            $radicado_pintura->cantidad_terminada = $sumaCantidad;
            $radicado_pintura->saldo = $cantidadDisponible - $sumaCantidad;
            $radicado_pintura->updated_at = $fechaCrea;
            $radicado_pintura->id_usuario_modifica = $idUsuarioCrea;
            $radicado_pintura->save();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro actualizado correctamente",
                "Tipo"=>"success",
                "registro"=>$detallePintura,
                "cantidad_terminada"=>$radicado_pintura->cantidad_terminada,
                "saldo"=>$radicado_pintura->saldo
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al actualizar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function AnularDetallePintura() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {
            $detallePintura = radicaciones_pintura_detalles::find($datos->id);
            $detallePintura->estado = 0;
            $detallePintura->id_usuario_modifica = $idUsuarioCrea;
            $detallePintura->updated_at = $fechaCrea;
            $detallePintura->save();

            // ? Actualizar la cantidad de barras terminadas y el saldo de la orden de pintura
            $idOrden = $detallePintura->id_radicado_pintura; // id de la orden de pintura, se extrae de la busqueda

            $radicadoPintura = radicaciones_pintura::find($idOrden);
            $radicadoPintura->cantidad_terminada -= $detallePintura->cantidad;
            $radicadoPintura->saldo += $detallePintura->cantidad;
            $radicadoPintura->updated_at = $fechaCrea;
            $radicadoPintura->id_usuario_modifica = $idUsuarioCrea;
            $radicadoPintura->save();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro anulado correctamente",
                "Tipo"=>"success",
                "registro"=>$detallePintura
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al anular el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function FinalizarPintura() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {
            $radicadoPintura = radicaciones_pintura::find($datos->id);
            // $radicadoPintura->estado = 2;
            $radicadoPintura->updated_at = $fechaCrea;
            $radicadoPintura->id_usuario_modifica = $idUsuarioCrea;
            $radicadoPintura->save();


            // Buscar órdenes asociadas al id_radicado y actualizar actividad solo si es 1
            ordenes_produccion_radicados::where('id_radicado', $radicadoPintura->id_radicado)
            ->where('actividad', 1) // Solo las que tienen actividad = 1
            ->update([
                'actividad' => 2,
                'updated_at' => $fechaCrea,
                'id_usuario_modifica' => $idUsuarioCrea
            ]);


            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se cambiaron de actividad los radicados de manera correcta",
                "Tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al finalizar la orden de pintura",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }




     // ! SILICONA
    // ListarRegistroCorte
    public function MostrarDetalleSilicona() {
        $datos = json_decode($_POST['data']);
        try {
            $detalleSilicona = ordenes_produccion_silicona::where('id', $datos->id)->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroSilicona"=>$detalleSilicona
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // GuardarRegistroCorte
    public function GuardarDetalleSilicona() {
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        // dd($datos);
        try{

            $registroSilicona = ordenes_produccion_silicona::create([
                'id_orden_produccion' => $datos->idOrdenProduccion,
                'fecha_inicio' => $datos->fechaInicio,
                'fecha_fin' => $datos->fechaFin,
                'total_dias' => $datos->cantidadDias,
                'cantidad' => $datos->cantidad,
                'tipo' => $datos->tipo,
                'observaciones' => $datos->observaciones,
                'estado'=> 1,
                'id_usuario_crea'=> $idUsuarioCrea,
                'created_at'=> $created_at,
                'id_usuario_modifica'=> $idUsuarioCrea,
                'updated_at'=> $created_at,
            ]);
            // dd($registroSilicona);

            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
            $ordenProduccion->estado_silicona = 1;
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $created_at;
            $ordenProduccion->save();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success", "ordenProduccion"=>$ordenProduccion]; 
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    // ActualizarCorte
    public function ActualizarDetalleSilicona() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try {

            $registro = ordenes_produccion_silicona::where('id', $datos->id)->first();
            $registro->fecha_inicio = $datos->fechaInicio;
            $registro->fecha_fin = $datos->fechaFin;
            $registro->total_dias = $datos->cantidadDias;
            $registro->cantidad = $datos->cantidad;
            $registro->tipo = $datos->tipo;
            $registro->observaciones = $datos->observaciones;
            $registro->id_usuario_modifica =  $idUsuarioCrea;
            $registro->updated_at = $created_at;
            $registro->save();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro guardado correctamente",
                "Tipo"=>"success",
                "registro"=>$registro
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // EliminarCorte
    public function AnularDetalleSilicona(){
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try{
            $detalleCorte = ordenes_produccion_silicona::find($datos->id);
            $detalleCorte->estado = 0;
            $detalleCorte->id_usuario_modifica = $idUsuarioCrea;
            $detalleCorte->updated_at = $fechaCrea;
            $detalleCorte->save();

            $cantidadDetalles = ordenes_produccion_silicona::where('id_orden_produccion', $detalleCorte->id_orden_produccion)->where('estado', 1)->count();

            $ordenProduccion = ordenes_produccion_radicados::find($detalleCorte->id_orden_produccion);
            if ($cantidadDetalles == 0) {
                $ordenProduccion->estado_silicona = 0;
                $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                $ordenProduccion->updated_at = $fechaCrea;
                $ordenProduccion->save();
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success", "ordenProduccion"=>$ordenProduccion]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    // TraerInformacionRegistroCorte
    public function ListarDetallesSilicona() {
        $datos = json_decode($_POST['data']);
        try {
            $listaRegistros = ordenes_produccion_silicona::where('id_orden_produccion', $datos->idOrdenProduccion)->where('estado', 1)->get();

            // Motivo de la devolución (formulario de calidad más reciente de la orden)
            $formulario_calidad = DB::table('ordenes_produccion_calidad_historial')
                ->where('id_orden_produccion', $datos->idOrdenProduccion)
                ->orderByDesc('id')
                ->value('descripcion');

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "listaRegistros"=>$listaRegistros,
                "formulario_calidad"=>$formulario_calidad
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // finalizarEstadoCorte
    public function FinalizarSilicona() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {

            $estado_silicona = 2;
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id)->first();
            $ordenProduccion->estado_silicona = $estado_silicona;
            if (in_array($ordenProduccion->actividad, [1, 2, 3, 4, 7]) && $estado_silicona == 2) {
                $ordenProduccion->actividad = 9;
            } else if (in_array($ordenProduccion->actividad, [1, 2, 3, 4]) && $estado_silicona != 2) {
                $ordenProduccion->actividad = 7;
            }
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $fechaCrea;
            $ordenProduccion->save();

            $id_radicado = $ordenProduccion->id_radicado;
            $estadosSilicona = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                ->where('origen', 2)
                ->pluck('estado_silicona');

            if ($estadosSilicona->isNotEmpty()) {
                $estadosSilicona = $estadosSilicona->map(fn($estado) => (int) $estado);

                if ($estadosSilicona->contains(3)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 4,
                            'id_usuario_modifica' => $idUsuarioCrea,
                            'updated_at' => $fechaCrea,
                        ]);
                } elseif ($estadosSilicona->every(fn($estado) => $estado == 2)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 3,
                            'id_usuario_modifica' => $idUsuarioCrea,
                            'updated_at' => $fechaCrea,
                        ]);
                } elseif ($estadosSilicona->contains(1) || $estadosSilicona->contains(2)) {
                    control_silicona::where('id_radicado', $id_radicado)
                        ->update([
                            'estado' => 2,
                            'id_usuario_modifica' => $idUsuarioCrea,
                            'updated_at' => $fechaCrea,
                        ]);
                }
            }
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "ordenProduccion"=>$ordenProduccion,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }
    // ! =========


    // ! LIQUIDACION ENSAMBLE
    public function MostrarLiquidacionEnsamble() {
        $datos = json_decode($_POST['data']);
        try {
            $liquidacion = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroLiquidacion"=>$liquidacion
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function GuardarLiquidacionEnsamble() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try {
            // if ($idUsuarioCrea == 2) {
            //     dd($datos);
            // }
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
            $ordenProduccion->fecha_liquidacion_ensamble = $datos->fecha;
            $ordenProduccion->valor_liquidacion_ensamble = $datos->valor;
            $ordenProduccion->observaciones_liquidacion_ensamble = $datos->observaciones;
            $ordenProduccion->estado_liquidacion_ensamble = 2;
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $created_at;
            $ordenProduccion->save();

            $estado_liquidacion_ensamble = $ordenProduccion->estado_liquidacion_ensamble;

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Liquidación guardada correctamente",
                "Tipo"=>"success",
                "estado_liquidacion_ensamble"=>$estado_liquidacion_ensamble
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar la liquidación",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }
    // ! =========

    public function MostrarCalidad() {
        $datos = json_decode($_POST['data']);
        try {
            // $calidad = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();ç
            $ordenCalidad = DB::table('ordenes_produccion_calidad')
                ->where('id', $datos->id)
                ->first();
            if ($ordenCalidad && !empty($ordenCalidad->ids_revisadores)) {
                // Convertir el string "220,222" en array
                $ids = explode(',', $ordenCalidad->ids_revisadores);
                // Buscar los usuarios en tabla users
                $nombres = DB::table('users')
                    ->whereIn('id', $ids)
                    ->pluck('name')
                    ->toArray();
                // Unir los nombres con guiones
                $ordenCalidad->nombres_revisadores = implode(' - ', $nombres);
            } else {
                $ordenCalidad->nombres_revisadores = '';
            }
            // 1) Último registro (el más reciente) para usar como $formulario_calidad
            $ultimo = DB::table('ordenes_produccion_calidad_historial')
                ->where('id_orden_produccion', $ordenCalidad->id_orden_produccion)
                ->orderByDesc('id')
                ->first(['id', 'descripcion', 'created_at']);

            $formulario_calidad = $ultimo?->descripcion; // JSON string o null

            // 2) Todo el historial EXCEPTO el último, decodificado a arrays
            $historial_formulario = [];

            if ($ultimo) {
            $historial_formulario = DB::table('ordenes_produccion_calidad_historial')
                ->where('id_orden_produccion', $ordenCalidad->id_orden_produccion)
                ->where('id', '<', $ultimo->id)                 // excluye el último
                ->orderByDesc('id')
                ->get(['id', 'descripcion', 'created_at', 'id_usuario_crea'])
                ->map(function ($row) {
                    return [
                        'id'         => $row->id,
                        'fecha'      => $row->created_at,       // opcional, por si quieres mostrar fecha
                        'materiales' => json_decode($row->descripcion, true) ?: [], // <-- array de materiales
                    ];
                })
                ->values()
                ->all();
            }


            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "ordenCalidad"=>$ordenCalidad,
                "formulario_calidad"=>$formulario_calidad,
                "historial_formulario"=>$historial_formulario
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }
    public function GuardarCalidad() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try {

            if (count($datos->ordenes) == 0) {
                $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
                $ordenProduccion->revisado_por_calidad = $datos->revisadoPor;
                $ordenProduccion->fecha_revision_calidad = $datos->fechaRevision;
                $ordenProduccion->codigo_supervisor_calidad = $datos->codigoSupervisor;
                $ordenProduccion->marca_bodega_calidad = $datos->marcaBodega;
                $ordenProduccion->ubicacion_calidad = $datos->ubicacion;
                $ordenProduccion->observaciones_calidad = $datos->observaciones;
                $ordenProduccion->estado_calidad = 2;
                $ordenProduccion->actividad = $datos->actividad;
                $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                $ordenProduccion->updated_at = $created_at;
                $ordenProduccion->save();
            }else {
                foreach ($datos->ordenes as $orden) {
                    $ordenProduccion = ordenes_produccion_radicados::where('id', $orden->id)->first();
                    $ordenProduccion->revisado_por_calidad = $datos->revisadoPor;
                    $ordenProduccion->fecha_revision_calidad = $datos->fechaRevision;
                    $ordenProduccion->codigo_supervisor_calidad = $datos->codigoSupervisor;
                    $ordenProduccion->marca_bodega_calidad = $datos->marcaBodega;
                    $ordenProduccion->ubicacion_calidad = $datos->ubicacion;
                    $ordenProduccion->observaciones_calidad = $datos->observaciones;
                    $ordenProduccion->estado_calidad = 2;
                    $ordenProduccion->actividad = $orden->actividad;
                    $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                    $ordenProduccion->updated_at = $created_at;
                    $ordenProduccion->save();
                }
            }

            $estado_calidad = $ordenProduccion->estado_calidad;

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro guardado correctamente",
                "Tipo"=>"success",
                "estado_calidad"=>$estado_calidad
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }
    // ! =========

    // ! ENSAMBLE
    // ListarRegistroEnsamble
    public function MostrarDetalleDespacho() {
        $datos = json_decode($_POST['data']);
        try {
            $registroDespacho = ordenes_produccion_despachos::where('id', $datos->id)->first();
            // $adjuntosRemision = DB::table('radicaciones_adjuntos')->where('idOrdenProduccion', $registroDespacho->id_orden_produccion)
            //     ->get();
            $idBuscado = (string)$registroDespacho->id_orden_produccion;

            $adjuntosRemision = DB::table('radicaciones_adjuntos')
                ->where(function($query) use ($idBuscado) {
                    $query->where('idOrdenProduccion', $idBuscado) // Caso 1: Valor simple "17351"
                        ->orWhereJsonContains('idOrdenProduccion', $idBuscado); // Caso 2: Dentro de ["17351", "17352"]
                })
                ->get();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroDespacho"=>$registroDespacho,
                "adjuntosRemision"=>$adjuntosRemision,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    } // ! check

    // GuardarRegistroEnsamble
    public function GuardarDetalleDespacho() {
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try{
            $registroDespacho = ordenes_produccion_despachos::create([
                'id_orden_produccion' => $datos->idOrdenProduccion,
                'fecha' => $datos->fecha,
                'numero_remision' => $datos->numeroRemision,
                'observaciones' => $datos->observaciones,
                'estado'=> 1,
                'id_usuario_crea'=> $idUsuarioCrea,
                'created_at'=> $created_at,
                'id_usuario_modifica'=> $idUsuarioCrea,
                'updated_at'=> $created_at,
            ]);
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
            $ordenProduccion->estado_despacho = 1;
            $ordenProduccion->actividad = 6;
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $created_at;
            $ordenProduccion->save();
            EstadoDespachoRadicado::sincronizar($ordenProduccion->id_radicado);

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success", "ordenProduccion"=>$ordenProduccion]; 
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    } // ! check

    // ActualizarEnsamble
    public function ActualizarDetalleDespacho() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try {
            //actualizar ensmable
            $registro = ordenes_produccion_despachos::where('id', $datos->id)->first();
            $registro->fecha = $datos->fecha;
            $registro->numero_remision = $datos->numeroRemision;
            $registro->observaciones = $datos->observaciones;
            $registro->id_usuario_modifica =  $idUsuarioCrea;
            $registro->updated_at = $created_at;
            $registro->save();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro guardado correctamente",
                "Tipo"=>"success",
                "registro"=>$registro
            ];

        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // EliminarEnsamble
    public function AnularDetalleDespacho(){
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try{
            $detalleDespacho = ordenes_produccion_despachos::find($datos->id);
            $detalleDespacho->estado = 0;
            $detalleDespacho->id_usuario_modifica = $idUsuarioCrea;
            $detalleDespacho->updated_at = $fechaCrea;
            $detalleDespacho->save();

            $cantidadDetalles = ordenes_produccion_despachos::where('id_orden_produccion', $detalleDespacho->id_orden_produccion)->where('estado', 1)->count();

            $ordenProduccion = ordenes_produccion_radicados::find($detalleDespacho->id_orden_produccion);
            if ($cantidadDetalles == 0) {
                $ordenProduccion->estado_despacho = 0;
                $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                $ordenProduccion->updated_at = $fechaCrea;
                $ordenProduccion->save();
                EstadoDespachoRadicado::sincronizar($ordenProduccion->id_radicado);
            }

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success", "ordenProduccion"=>$ordenProduccion]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    } // ! check

    // TraerInformacionRegistroEnsamble
    public function ListarDetallesDespacho() {
        $datos = json_decode($_POST['data']);
        try {
            $listaRegistros = ordenes_produccion_despachos::where('id_orden_produccion', $datos->idOrdenProduccion)->where('estado',1)->get();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "listaRegistros"=>$listaRegistros
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    } // ! check

    // finalizarEstadoEnsamble
    public function FinalizarDespacho() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id)->first();
            $ordenProduccion->estado_despacho = 2;
            $ordenProduccion->actividad = 13;
            $ordenProduccion->estado = 3;
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $fechaCrea;
            $ordenProduccion->save();

            EstadoDespachoRadicado::sincronizar($ordenProduccion->id_radicado);

            $estado_despacho = $ordenProduccion->estado_despacho;
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "ordenProduccion"=>$ordenProduccion,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el registro",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function GuardarSaldoInicialBarras() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');

        try {
            $radicadoPintura = radicaciones_pintura::find($datos->idRadicadoPintura);
            $radicadoPintura->cantidad_barras = $datos->cantidad;
            $radicadoPintura->saldo = $datos->cantidad;
            $radicadoPintura->updated_at = $fechaCrea;
            $radicadoPintura->id_usuario_modifica = $idUsuarioCrea;
            $radicadoPintura->save();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Saldo inicial guardado correctamente",
                "Tipo"=>"success",
                "radicadoPintura"=>$radicadoPintura
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al guardar el saldo inicial",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function ObtenerRolUsuario() {
        try {
            $tipoUser = Auth::user()->roles->first()->name;
            $idUsuario = Auth::user()->id;

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Rol encontrado",
                "Tipo"=>"success",
                "tipoUser"=>$tipoUser,
                "idUsuario"=>$idUsuario

            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar el rol",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    public function FiltrarOrdenesProduccion() {
        $datos = json_decode($_POST['data']);
        try {
            $ordenesProduccion = $this->consultaFiltradaOrdenesProduccion($datos);

            $pagina = $this->paginarOrdenesProduccion(
                $ordenesProduccion,
                $datos->pagina ?? 1,
                $datos->limit ?? self::ORDENES_POR_PAGINA,
                false
            );

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registros encontrados",
                "Tipo"=>"success",
                "ordenesProduccion"=>$pagina['ordenes'],
                "total"=>$pagina['total'],
                "areaTotal"=>$pagina['areaTotal'],
                "cantidadTotal"=>$pagina['cantidadTotal'],
                "pagina"=>$pagina['pagina'],
                "totalPaginas"=>$pagina['totalPaginas']
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar los registros",
                "Tipo"=>"error"];
        }

        return json_encode($mensaje);
    }

    /**
     * Excel de todas las órdenes que coinciden con el filtro de la grilla.
     *
     * El filtro corre una sola vez y solo devuelve ids; las órdenes se traen en
     * lotes y el archivo se escribe fila por fila (XlsxEnStreaming), así que la
     * memoria no crece con la cantidad de órdenes.
     */
    public function ExportarOrdenesProduccion() {
        $datos = json_decode($_POST['data'] ?? 'null');
        try {
            // select() explícito: pluck() conserva las columnas que ya trae la
            // consulta base, con sus subconsultas, y solo se necesita el id.
            $ids = $this->consultaFiltradaOrdenesProduccion($datos)
                ->select('opr.id')
                ->reorder()
                ->orderBy('r.fecha_ok_ingenieria', 'asc')
                ->orderBy('opr.id', 'asc')
                ->pluck('opr.id');

            $ruta = (new BaseOrdenesProduccionExport($this->ordenesParaExportar($ids)))->generar();

            return response()
                ->download($ruta, 'Reporte_base_ordenes.xlsx', [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ])
                ->deleteFileAfterSend(true);
        } catch (\Throwable $th) {
            Log::error('ExportarOrdenesProduccion: ' . $th->getMessage());

            return response()->json([
                "Titulo"=>"Error",
                "Respuesta"=>"Error al exportar las órdenes",
                "Tipo"=>"error"], 500);
        }
    }

    /**
     * Órdenes del exportar, de a lotes y en el orden de $ids.
     *
     * Por lote: una consulta con solo las columnas del Excel y otra para los
     * nombres de los operarios. Nunca hay más de un lote en memoria.
     */
    private function ordenesParaExportar($ids): \Generator
    {
        foreach ($ids->chunk(1000) as $lote) {
            $filas = $this->consultaBaseOrdenesProduccion()
                ->select($this->selectColumnsExportarOrdenesProduccion())
                ->whereIn('opr.id', $lote->all())
                ->get()
                ->keyBy('id');

            $ordenadas = $lote->map(fn ($id) => $filas->get($id))->filter()->values();

            yield from $this->enrichOrdenesProduccionWithOperarios($ordenadas, false);
        }
    }

    /**
     * Consulta de órdenes con los filtros de la grilla, sin paginar.
     *
     * La comparten el listado y el exportar para que el Excel traiga exactamente
     * lo que coincide con el filtro que se está viendo.
     */
    private function consultaFiltradaOrdenesProduccion($datos)
    {
        // Extraer filtros del frontend
        $consecutivoRadicado = $datos->codigoRadicado ?? null;
        $ordenProduccion = $datos->numeroOrden ?? null;
        $actividad = $datos->actividad ?? null;
        // Anulado es la actividad "0": empty() y && la toman como vacía, se compara explícito
        $filtraActividad = $actividad !== null && $actividad !== '' && $actividad !== 'todos';
        $fecha = $datos->fecha ?? null;
        $id_obra = $datos->id_obra ?? null;
        $sistema = $datos->sistema ?? null;
        $fechaActividad = $datos->fechaActividad ?? null;
        // Filtro rápido "Semanal": órdenes sin finalizar. Antes se resolvía en
        // el navegador recorriendo el listado completo.
        $soloPendientes = (bool) ($datos->soloPendientes ?? false);
        // dd($fechaActividad);
        // Verificar si todos los filtros están vacíos o en estado neutral
        $sinFiltros = !$soloPendientes &&
                    empty($consecutivoRadicado) &&
                    empty($ordenProduccion) &&
                    empty($fecha) &&
                    (empty($id_obra) || $id_obra == 'todos') &&
                    (empty($sistema) || $sistema == '0') &&
                    !$filtraActividad &&
                    empty($fechaActividad);

        // Base de la consulta
        $ordenesProduccion = $this->consultaBaseOrdenesProduccion();

        // Aplicar filtros dinámicos (si no hay ningún filtro, traer todo pero solo órdenes con estado = 2)
        $ordenesProduccion = $ordenesProduccion
            ->when($soloPendientes, fn($q) => $q->where('opr.estado', '!=', 3))
            ->when($sinFiltros, fn($q) => $q->where('opr.estado', 2))
            ->when($consecutivoRadicado, fn($q) => $q->where('r.consecutivo', 'like', "%$consecutivoRadicado%"))
            ->when($ordenProduccion, fn($q) => $q->where('opr.orden_produccion', 'like', "%$ordenProduccion%"))
            ->when($fecha, function ($q) use ($fecha) {
                if (strpos($fecha, ' to ') != false) {
                    [$desde, $hasta] = explode(' to ', $fecha);
                    // return $q->whereBetween('r.fecha_ok_ingenieria', [$desde, $hasta]);
                    return $q->whereBetween('opr.created_at', [$desde . " 00:00:00", $hasta . " 23:59:59"]);
                } else {
                    // return $q->whereDate('r.fecha_ok_ingenieria', $fecha);
                    return $q->whereBetween('opr.created_at', [$fecha . " 00:00:00", $fecha . " 23:59:59"]);
                }
            })
            ->when($id_obra && $id_obra != 'todos', fn($q) => $q->where('o.id', $id_obra))
            ->when($sistema && $sistema != '0', fn($q) => $q->where('sp.id', $sistema))
            ->when($filtraActividad && empty($fechaActividad), fn($q) =>
                $q->where('opr.actividad', $actividad)
            )
            ->when($fechaActividad && !$filtraActividad, function ($q) use ($fechaActividad) {
                // Actividad "todos" + fecha: órdenes finalizadas en CUALQUIERA de las actividades dentro del rango
                if (strpos($fechaActividad, ' to ') !== false) {
                    [$desde, $hasta] = array_map('trim', explode(' to ', $fechaActividad));
                    $desdeTime = $desde . ' 00:00:00';
                    $hastaTime = $hasta . ' 23:59:59';
                } else {
                    $desdeTime = trim($fechaActividad) . ' 00:00:00';
                    $hastaTime = trim($fechaActividad) . ' 23:59:59';
                }
                $idsOrden = collect();
                // Corte: último registro con fecha_fin en rango y estado_corte=2
                $idsCorte = DB::table('ordenes_produccion_corte as opc')
                    ->join(DB::raw('(SELECT id_orden_produccion, MAX(id) as max_id FROM ordenes_produccion_corte GROUP BY id_orden_produccion) as last_opc'), function ($join) {
                        $join->on('opc.id_orden_produccion', '=', 'last_opc.id_orden_produccion')
                            ->on('opc.id', '=', 'last_opc.max_id');
                    })
                    ->whereBetween('opc.fecha_fin', [$desdeTime, $hastaTime])
                    ->pluck('opc.id_orden_produccion');
                $idsCorte = DB::table('ordenes_produccion_radicados')->whereIn('id', $idsCorte)->where('estado_corte', 2)->pluck('id');
                $idsOrden = $idsOrden->merge($idsCorte);
                // Troquelado
                $idsTroq = DB::table('ordenes_produccion_troquelado as opt')
                    ->join(DB::raw('(SELECT id_orden_produccion, MAX(id) as max_id FROM ordenes_produccion_troquelado GROUP BY id_orden_produccion) as last_opt'), function ($join) {
                        $join->on('opt.id_orden_produccion', '=', 'last_opt.id_orden_produccion')
                            ->on('opt.id', '=', 'last_opt.max_id');
                    })
                    ->whereBetween('opt.fecha_fin', [$desdeTime, $hastaTime])
                    ->pluck('opt.id_orden_produccion');
                $idsTroq = DB::table('ordenes_produccion_radicados')->whereIn('id', $idsTroq)->where('estado_troquelado', 2)->pluck('id');
                $idsOrden = $idsOrden->merge($idsTroq);
                // Ensamble
                $idsEns = DB::table('ordenes_produccion_ensamble as ope')
                    ->join(DB::raw('(SELECT id_orden_produccion, MAX(id) as max_id FROM ordenes_produccion_ensamble GROUP BY id_orden_produccion) as last_ope'), function ($join) {
                        $join->on('ope.id_orden_produccion', '=', 'last_ope.id_orden_produccion')
                            ->on('ope.id', '=', 'last_ope.max_id');
                    })
                    ->whereBetween('ope.fecha_fin', [$desdeTime, $hastaTime])
                    ->pluck('ope.id_orden_produccion');
                $idsEns = DB::table('ordenes_produccion_radicados')->whereIn('id', $idsEns)->where('estado_ensamble', 2)->pluck('id');
                $idsOrden = $idsOrden->merge($idsEns);
                // Calidad
                $idsCal = DB::table('ordenes_produccion_calidad')
                    ->whereBetween('fecha', [$desdeTime, $hastaTime])
                    ->pluck('id_orden_produccion');
                $idsCal = DB::table('ordenes_produccion_radicados')->whereIn('id', $idsCal)->where('estado_calidad', 2)->pluck('id');
                $idsOrden = $idsOrden->merge($idsCal);
                // Despacho
                $idsDesp = DB::table('ordenes_produccion_despachos')
                    ->whereBetween('fecha', [$desdeTime, $hastaTime])
                    ->pluck('id_orden_produccion');
                $idsDesp = DB::table('ordenes_produccion_radicados')->whereIn('id', $idsDesp)->where('estado_despacho', 2)->pluck('id');
                $idsOrden = $idsOrden->merge($idsDesp);
                $idsOrden = $idsOrden->unique()->values();
                $q->whereIn('opr.id', $idsOrden->isEmpty() ? [0] : $idsOrden);
            })
            ->when($fechaActividad && $filtraActividad && in_array((string) $actividad, ['2', '3', '4', '6', '9']), function ($q) use ($fechaActividad, $actividad) {
                // Parsear rango de fechas (formato: "YYYY-MM-DD" o "YYYY-MM-DD to YYYY-MM-DD")
                if (strpos($fechaActividad, ' to ') !== false) {
                    [$desde, $hasta] = array_map('trim', explode(' to ', $fechaActividad));
                    $desdeTime = $desde . ' 00:00:00';
                    $hastaTime = $hasta . ' 23:59:59';
                } else {
                    $desdeTime = trim($fechaActividad) . ' 00:00:00';
                    $hastaTime = trim($fechaActividad) . ' 23:59:59';
                }
                $act = (string) $actividad;

                if ($act === '2') {
                    // Corte: estado_corte=2, último registro en ordenes_produccion_corte con fecha_fin en rango
                    $idsOrden = DB::table('ordenes_produccion_corte as opc')
                        ->join(DB::raw('(SELECT id_orden_produccion, MAX(id) as max_id FROM ordenes_produccion_corte GROUP BY id_orden_produccion) as last_opc'), function ($join) {
                            $join->on('opc.id_orden_produccion', '=', 'last_opc.id_orden_produccion')
                                ->on('opc.id', '=', 'last_opc.max_id');
                        })
                        ->whereBetween('opc.fecha_fin', [$desdeTime, $hastaTime])
                        ->pluck('opc.id_orden_produccion');
                    $q->where('opr.estado_corte', 2)->whereIn('opr.id', $idsOrden->isEmpty() ? [0] : $idsOrden);
                } elseif ($act === '3') {
                    // Troquelado: estado_troquelado=2, último registro en ordenes_produccion_troquelado con fecha_fin en rango
                    $idsOrden = DB::table('ordenes_produccion_troquelado as opt')
                        ->join(DB::raw('(SELECT id_orden_produccion, MAX(id) as max_id FROM ordenes_produccion_troquelado GROUP BY id_orden_produccion) as last_opt'), function ($join) {
                            $join->on('opt.id_orden_produccion', '=', 'last_opt.id_orden_produccion')
                                ->on('opt.id', '=', 'last_opt.max_id');
                        })
                        ->whereBetween('opt.fecha_fin', [$desdeTime, $hastaTime])
                        ->pluck('opt.id_orden_produccion');
                    $q->where('opr.estado_troquelado', 2)->whereIn('opr.id', $idsOrden->isEmpty() ? [0] : $idsOrden);
                } elseif ($act === '4') {
                    // Ensamble: estado_ensamble=2, último registro en ordenes_produccion_ensamble con fecha_fin en rango
                    $idsOrden = DB::table('ordenes_produccion_ensamble as ope')
                        ->join(DB::raw('(SELECT id_orden_produccion, MAX(id) as max_id FROM ordenes_produccion_ensamble GROUP BY id_orden_produccion) as last_ope'), function ($join) {
                            $join->on('ope.id_orden_produccion', '=', 'last_ope.id_orden_produccion')
                                ->on('ope.id', '=', 'last_ope.max_id');
                        })
                        ->whereBetween('ope.fecha_fin', [$desdeTime, $hastaTime])
                        ->pluck('ope.id_orden_produccion');
                    $q->where('opr.estado_ensamble', 2)->whereIn('opr.id', $idsOrden->isEmpty() ? [0] : $idsOrden);
                } elseif ($act === '9') {
                    // Calidad: estado_calidad=2, ordenes_produccion_calidad.fecha en rango
                    $idsOrden = DB::table('ordenes_produccion_calidad')
                        ->whereBetween('fecha', [$desdeTime, $hastaTime])
                        ->pluck('id_orden_produccion');
                    $q->where('opr.estado_calidad', 2)->whereIn('opr.id', $idsOrden->isEmpty() ? [0] : $idsOrden);
                } elseif ($act === '6') {
                    // Despacho: estado_despacho=2, ordenes_produccion_despachos.fecha en rango
                    $idsOrden = DB::table('ordenes_produccion_despachos')
                        ->whereBetween('fecha', [$desdeTime, $hastaTime])
                        ->pluck('id_orden_produccion');
                    $q->where('opr.estado_despacho', 2)->whereIn('opr.id', $idsOrden->isEmpty() ? [0] : $idsOrden);
                }
            });

        return $ordenesProduccion;
    }

    // public function FiltrarOrdenesProduccion() {
    //     $datos = json_decode($_POST['data']);
    //     try {
    //         // Extraer filtros del frontend
    //         $consecutivoRadicado = $datos->codigoRadicado ?? null;
    //         $ordenProduccion = $datos->numeroOrden ?? null;
    //         $actividad = $datos->actividad ?? null;
    //         $fecha = $datos->fecha ?? null;
    //         $id_obra = $datos->id_obra ?? null;
    //         $sistema = $datos->sistema ?? null;
    //         $fechaActividad = $datos->fechaActividad ?? null;
    //         // Verificar si todos los filtros están vacíos o en estado neutral
    //         $sinFiltros = empty($consecutivoRadicado) &&
    //                     empty($ordenProduccion) &&
    //                     empty($fecha) &&
    //                     (empty($id_obra) || $id_obra == 'todos') &&
    //                     (empty($sistema) || $sistema == '0') &&
    //                     (empty($actividad) || $actividad == 'todos') &&
    //                     empty($fechaActividad);

    //         // Base de la consulta
    //         $ordenesProduccion = DB::table('ordenes_produccion_radicados as opr')
    //             ->leftJoin('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
    //             ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
    //             ->join('contratos as c', 'opr.id_contrato', '=', 'c.id')
    //             ->join('obras as o', 'c.idObra', '=', 'o.id')
    //             ->join('municipios as m', 'c.idMunicipio', '=', 'm.id_municipio')
    //             ->leftJoin('contratos_lines as cl', 'ri.idItemContrato', '=', 'cl.id')
    //             ->leftJoin('produccion_lineas as prl', 'opr.id_produccion_linea', '=', 'prl.id')
    //             ->leftJoin('produccion_sistemas as sp', 'opr.id_sistema_produccion', '=', 'sp.id')
    //             ->leftJoin('ordenes_produccion_corte as opc', 'opr.id', '=', 'opc.id_orden_produccion')
    //             ->leftJoin('ordenes_produccion_troquelado as opt', 'opr.id', '=', 'opt.id_orden_produccion')
    //             ->leftJoin('ordenes_produccion_ensamble as ope', 'opr.id', '=', 'ope.id_orden_produccion')
    //             ->leftJoin('ordenes_produccion_despachos as opd', 'opr.id', '=', 'opd.id_orden_produccion')
    //             ->select([
    //                 'opr.id',
    //                 'opr.id_item_radicado',
    //                 'opr.numero_estructura',
    //                 'opr.orden_produccion',
    //                 'opr.largo',
    //                 'opr.alto',
    //                 'opr.area',
    //                 'opr.color_aluminio as color_aluminio_import',
    //                 'opr.ubicacion',
    //                 'opr.cantidad_perfiles_total as cantidad_perfiles',
    //                 'opr.cantidad_estructuras',
    //                 'opr.descripcion',
    //                 'opr.id_sistema_produccion',
    //                 'opr.fecha_despacho',
    //                 'opr.estado',
    //                 'opr.actividad',
    //                 'opr.ids_cortadores',
    //                 'opr.valor_liquidacion_ensamble',
    //                 'opr.origen',
    //                 DB::raw('CASE WHEN opr.estado_pintura = 0 THEN NULL ELSE opr.estado_pintura END as estado_pintura'),
    //                 DB::raw('CASE WHEN opr.estado_corte = 0 THEN NULL ELSE opr.estado_corte END as estado_corte'),
    //                 DB::raw('CASE WHEN opr.estado_troquelado = 0 THEN NULL ELSE opr.estado_troquelado END as estado_troquelado'),
    //                 DB::raw('CASE WHEN opr.estado_ensamble = 0 THEN NULL ELSE opr.estado_ensamble END as estado_ensamble'),
    //                 DB::raw('CASE WHEN opr.estado_liquidacion_ensamble = 0 THEN NULL ELSE opr.estado_liquidacion_ensamble END as estado_liquidacion_ensamble'),
    //                 DB::raw('CASE WHEN opr.estado_silicona = 0 THEN NULL ELSE opr.estado_silicona END as estado_silicona'),
    //                 DB::raw('CASE WHEN opr.estado_calidad = 0 THEN NULL ELSE opr.estado_calidad END as estado_calidad'),
    //                 DB::raw('CASE WHEN opr.estado_despacho = 0 THEN NULL ELSE opr.estado_despacho END as estado_despacho'),
    //                 'cl.color as color_aluminio',
    //                 'opr.id_usuario_crea',
    //                 DB::raw('DATE(opr.created_at) as created_at'),
    //                 'opr.id_usuario_modifica',
    //                 DB::raw('DATE(opr.updated_at) as updated_at'),
    //                 'r.id as id_radicado',
    //                 'r.consecutivo as consecutivo_radicado',
    //                 'r.fechaCrea as fecha_radicado',
    //                 'r.fecha_bajar_planta',
    //                 'r.fecha_ok_ingenieria',
    //                 'o.nombre as nombre_obra',
    //                 'o.id as id_obra',
    //                 'm.municipio as nombre_municipio',
    //                 DB::raw('COALESCE(sp.descripcion, "Sin definir") as sistema_produccion'),
    //                 'prl.descripcion as linea_produccion',
    //                 DB::raw('GROUP_CONCAT(DISTINCT opc.ids_cortadores SEPARATOR ",") as all_cortadores'),
    //                 DB::raw('GROUP_CONCAT(DISTINCT opt.ids_troqueladores SEPARATOR ",") as all_troqueladores'),
    //                 DB::raw('GROUP_CONCAT(DISTINCT ope.ids_ensambladores SEPARATOR ",") as all_ensambladores'),
    //                 DB::raw('GROUP_CONCAT(DISTINCT opd.numero_remision SEPARATOR "-") as all_remisiones')
    //             ])
    //             ->whereNotNull('opr.orden_produccion')
    //             ->orderBy('r.fecha_ok_ingenieria', 'desc')
    //             ->groupBy('opr.id', 'ri.id', 'r.id', 'c.id', 'o.id', 'm.id_municipio', 'cl.id', 'prl.id', 'sp.id');

    //         // Aplicar filtros dinámicos
    //         $ordenesProduccion = $ordenesProduccion
    //             ->when($sinFiltros, fn($q) => $q->where('opr.estado', 2))
    //             ->when($consecutivoRadicado, fn($q) => $q->where('r.consecutivo', 'like', "%$consecutivoRadicado%"))
    //             ->when($ordenProduccion, fn($q) => $q->where('opr.orden_produccion', 'like', "%$ordenProduccion%"))
    //             ->when($fecha, function ($q) use ($fecha) {
    //                 if (strpos($fecha, ' to ') != false) {
    //                     [$desde, $hasta] = explode(' to ', $fecha);
    //                     // return $q->whereBetween('r.fecha_ok_ingenieria', [$desde, $hasta]);
    //                     return $q->whereBetween('opr.created_at', [$desde . " 00:00:00", $hasta . " 23:59:59"]);
    //                 } else {
    //                     // return $q->whereDate('r.fecha_ok_ingenieria', $fecha);
    //                     return $q->whereBetween('opr.created_at', [$fecha . " 00:00:00", $fecha . " 23:59:59"]);
    //                 }
    //             })
    //             ->when($id_obra && $id_obra != 'todos', fn($q) => $q->where('o.id', $id_obra))
    //             ->when($sistema && $sistema != '0', fn($q) => $q->where('sp.id', $sistema))
    //             ->when($actividad && $actividad != 'todos', fn($q) =>
    //                 $q->where('opr.actividad', $actividad)
    //             )
    //             ->get()
    //             ->map(function ($orden) {
    //                 $idsCortadores = array_unique(array_filter(explode(',', $orden->all_cortadores ?? '')));
    //                 $idsTroqueladores = array_unique(array_filter(explode(',', $orden->all_troqueladores ?? '')));
    //                 $idsEnsambladores = array_unique(array_filter(explode(',', $orden->all_ensambladores ?? '')));

    //                 $cortadores = DB::table('users')->whereIn('id', $idsCortadores)->select('id', 'name')->get()->toArray();
    //                 $troqueladores = DB::table('users')->whereIn('id', $idsTroqueladores)->select('id', 'name')->get()->toArray();
    //                 $ensambladores = DB::table('users')->whereIn('id', $idsEnsambladores)->select('id', 'name')->get()->toArray();

    //                 $orden->editar_actividad = false;
    //                 $ordenArray = (array) $orden;
    //                 $ordenArray['cortadores'] = $cortadores;
    //                 $ordenArray['troqueladores'] = $troqueladores;
    //                 $ordenArray['ensambladores'] = $ensambladores;
    //                 return $ordenArray;

    //             })->toArray();

    //         $mensaje = [
    //             "Titulo"=>"Éxito",
    //             "Respuesta"=>"Registros encontrados",
    //             "Tipo"=>"success",
    //             "ordenesProduccion"=>$ordenesProduccion
    //         ];
    //     } catch (\Throwable $th) {
    //         $mensaje = [
    //             "Titulo"=>"Error",
    //             "Respuesta"=>"Error al buscar los registros",
    //             "Tipo"=>"error"];
    //         dd($th);
    //     }

    //     return json_encode($mensaje);
    // }

    public function FiltrarOrdenesXActividad() {
        $datos = json_decode($_POST['data']);
        try {
            $ids_ordenes = $datos->ids_ordenes ?? [];
            $id_obra = $datos->id_obra ?? null;
            $id_sistema_produccion = $datos->id_sistema_produccion ?? null;
            $id_radicado = $datos->id_radicado ?? null;

            // Base de la consulta
            $ordenesProduccion = DB::table('ordenes_produccion_radicados as opr')
                ->leftjoin('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
                ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
                ->join('contratos as c', 'opr.id_contrato', '=', 'c.id')
                ->join('obras as o', 'c.idObra', '=', 'o.id')
                ->join('municipios as m', 'c.idMunicipio', '=', 'm.id_municipio')
                ->leftjoin('contratos_lines as cl', 'ri.idItemContrato', '=', 'cl.id')
                ->leftJoin('produccion_lineas as prl', 'opr.id_produccion_linea', '=', 'prl.id')
                ->leftJoin('produccion_sistemas as sp', 'opr.id_sistema_produccion', '=', 'sp.id')
                ->leftJoin('ordenes_produccion_corte as opc', 'opr.id', '=', 'opc.id_orden_produccion')
                ->leftJoin('ordenes_produccion_troquelado as opt', 'opr.id', '=', 'opt.id_orden_produccion')
                ->leftJoin('ordenes_produccion_ensamble as ope', 'opr.id', '=', 'ope.id_orden_produccion')
                ->leftJoin('ordenes_produccion_despachos as opd', 'opr.id', '=', 'opd.id_orden_produccion')
                ->select([
                    'opr.id',
                    'opr.id_item_radicado',
                    'opr.numero_estructura',
                    'opr.orden_produccion',
                    'opr.largo',
                    'opr.alto',
                    'opr.area',
                    'opr.color_aluminio as color_aluminio_import',
                    'opr.ubicacion',
                    'opr.cantidad_perfiles_total as cantidad_perfiles',
                    'opr.cantidad_estructuras',
                    'opr.descripcion',
                    'opr.id_sistema_produccion',
                    'opr.fecha_despacho',
                    'opr.estado',
                    'opr.actividad',
                    'opr.ids_cortadores',
                    'opr.valor_liquidacion_ensamble',
                    'opr.origen',
                    DB::raw('CASE WHEN opr.estado_pintura = 0 THEN NULL ELSE opr.estado_pintura END as estado_pintura'),
                    DB::raw('CASE WHEN opr.estado_corte = 0 THEN NULL ELSE opr.estado_corte END as estado_corte'),
                    DB::raw('CASE WHEN opr.estado_troquelado = 0 THEN NULL ELSE opr.estado_troquelado END as estado_troquelado'),
                    DB::raw('CASE WHEN opr.estado_ensamble = 0 THEN NULL ELSE opr.estado_ensamble END as estado_ensamble'),
                    DB::raw('CASE WHEN opr.estado_liquidacion_ensamble = 0 THEN NULL ELSE opr.estado_liquidacion_ensamble END as estado_liquidacion_ensamble'),
                    DB::raw('CASE WHEN opr.estado_silicona = 0 THEN NULL ELSE opr.estado_silicona END as estado_silicona'),
                    DB::raw('CASE WHEN opr.estado_calidad = 0 THEN NULL ELSE opr.estado_calidad END as estado_calidad'),
                    DB::raw('CASE WHEN opr.estado_despacho = 0 THEN NULL ELSE opr.estado_despacho END as estado_despacho'),
                    'cl.color as color_aluminio',
                    'opr.id_usuario_crea',
                    DB::raw('DATE(opr.created_at) as created_at'),
                    'opr.id_usuario_modifica',
                    DB::raw('DATE(opr.updated_at) as updated_at'),
                    'r.id as id_radicado',
                    'r.consecutivo as consecutivo_radicado',
                    'r.fechaCrea as fecha_radicado',
                    'r.fecha_bajar_planta',
                    'r.fecha_ok_ingenieria',
                    'o.nombre as nombre_obra',
                    'o.id as id_obra',
                    'm.municipio as nombre_municipio',
                    'c.id as id_contrato',
                    'opr.id_produccion_linea as id_linea_produccion',
                    DB::raw('COALESCE(sp.descripcion, "Sin definir") as sistema_produccion'),
                    'prl.descripcion as linea_produccion',
                    DB::raw('GROUP_CONCAT(DISTINCT opc.ids_cortadores SEPARATOR ",") as all_cortadores'),
                    DB::raw('GROUP_CONCAT(DISTINCT opt.ids_troqueladores SEPARATOR ",") as all_troqueladores'),
                    DB::raw('GROUP_CONCAT(DISTINCT ope.ids_ensambladores SEPARATOR ",") as all_ensambladores'),
                    DB::raw('(SELECT GROUP_CONCAT(DISTINCT opca.ids_revisadores SEPARATOR ",") FROM ordenes_produccion_calidad opca WHERE opca.id_orden_produccion = opr.id AND opca.estado = 1) as all_revisadores'),
                    DB::raw('GROUP_CONCAT(DISTINCT opd.numero_remision SEPARATOR "-") as all_remisiones')
                ])
                ->whereNotNull('opr.orden_produccion')
                ->where('opr.orden_produccion', 'not like', '%Sin Definir%')
                ->when(!empty($ids_ordenes), fn($q) => $q->whereIn('opr.id', $ids_ordenes))
                ->when($id_obra != null, fn($q) => $q->where('o.id', $id_obra))
                ->when($id_radicado != null && $id_radicado != 0, fn($q) => $q->where('r.id', $id_radicado))
                ->when($id_sistema_produccion != null, function($q) use ($id_sistema_produccion) {
                    if ($id_sistema_produccion == 1) {
                        return $q->whereNull('opr.id_sistema_produccion');
                    }
                    return $q->where('opr.id_sistema_produccion', $id_sistema_produccion);
                })
                ->groupBy('opr.id', 'ri.id', 'r.id', 'c.id', 'o.id', 'm.id_municipio', 'cl.id', 'prl.id', 'sp.id')
                ->orderBy('r.fecha_ok_ingenieria', 'asc')
                ->get()
                ->map(function ($orden) {
                    $cortadoresRaw = !empty($orden->all_cortadores) ? $orden->all_cortadores : $orden->ids_cortadores;
                    $idsCortadores = array_unique(array_filter(explode(',', $cortadoresRaw)));
                    $idsTroqueladores = array_unique(array_filter(explode(',', $orden->all_troqueladores ?? '')));
                    $idsEnsambladores = array_unique(array_filter(explode(',', $orden->all_ensambladores ?? '')));
                    $idsRevisadores = array_unique(array_filter(explode(',', $orden->all_revisadores ?? '')));

                    $cortadores = DB::table('users')
                        ->whereIn('id', $idsCortadores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();

                    $troqueladores = DB::table('users')
                        ->whereIn('id', $idsTroqueladores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();

                    $ensambladores = DB::table('users')
                        ->whereIn('id', $idsEnsambladores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();

                    $revisadores = DB::table('users')
                        ->whereIn('id', $idsRevisadores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();

                    $ordenEnsamble = DB::table('ordenes_produccion_ensamble')
                        ->where('id_orden_produccion', $orden->id)
                        ->orderByDesc('id')
                        ->first();

                    $orden->editar_actividad = false;
                    $ordenArray = (array) $orden;
                    $ordenArray['cortadores'] = $cortadores;
                    $ordenArray['troqueladores'] = $troqueladores;
                    $ordenArray['ensambladores'] = $ensambladores;
                    $ordenArray['revisadores'] = $revisadores;
                    $ordenArray['observaciones'] = $ordenEnsamble ? $ordenEnsamble->observaciones : null;

                    return $ordenArray;
                })
                ->toArray();

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Registros encontrados",
                "Tipo" => "success",
                "base_ordenes_produccion" => $ordenesProduccion
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al buscar los registros",
                "Tipo" => "error"
            ];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // ObtenerInformacionRadicadosPorLineaProduccion
    public function ObtenerInformacionContratosPorLineaProduccion() {
        $datos = json_decode($_POST['data']);
        try {
            $fechaInicio = $datos->fechaInicio;
            $fechaFin = $datos->fechaFin;

            $subquery = DB::table('ordenes_produccion_ensamble')
                ->select('id_orden_produccion', DB::raw('MAX(fecha_fin) as fecha_fin'))
                ->whereBetween('fecha_fin', [$fechaInicio, $fechaFin])
                ->groupBy('id_orden_produccion');

            $dataOriginal = DB::table('ordenes_produccion_radicados')
                ->joinSub($subquery, 'ensamble_min_fecha', function ($join) {
                    $join->on('ordenes_produccion_radicados.id', '=', 'ensamble_min_fecha.id_orden_produccion');
                })
                ->join('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    'contratos.id as contrato_id',
                    'contratos.radicado as codigo_obra',
                    'obras.nombre as obra_nombre',
                    'radicaciones.id as radicado_id',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'ordenes_produccion_radicados.id as id_opr',
                    'ordenes_produccion_radicados.ids_produccion_lineas',
                    'ordenes_produccion_radicados.area',
                    'ordenes_produccion_radicados.cantidad_estructuras',
                    'ordenes_produccion_radicados.is_contrato'
                )
                ->where('ordenes_produccion_radicados.estado_ensamble', 2)
                ->whereNotNull('ordenes_produccion_radicados.ids_produccion_lineas')
                ->get();

            // Traer todas las líneas disponibles
            $lineasProduccion = DB::table('produccion_lineas')->pluck('descripcion', 'id')->toArray();

            // Transformamos y desglosamos los datos por línea
            $dataProcesada = collect();

            foreach ($dataOriginal as $item) {
                $lineasIds = array_filter(explode(',', $item->ids_produccion_lineas));
                $totalLineas = count($lineasIds);

                if ($item->is_contrato == 1) {
                    // Caso especial: agregar línea virtual "Contrato"
                    $dataProcesada->push([
                        'contrato_id' => $item->contrato_id,
                        'codigo_obra' => $item->codigo_obra,
                        'obra_nombre' => $item->obra_nombre,
                        'radicado_id' => $item->radicado_id,
                        'consecutivo_radicado' => $item->consecutivo_radicado,
                        'linea_produccion' => 'Contrato',
                        'id_opr' => $item->id_opr,
                        'total_area' => $item->area,
                        'total_cant' => $item->cantidad_estructuras,
                    ]);
                } else {
                    // Dividir entre las líneas asignadas
                    foreach ($lineasIds as $idLinea) {
                        $descripcionLinea = $lineasProduccion[$idLinea] ?? 'Línea Desconocida';

                        $dataProcesada->push([
                            'contrato_id' => $item->contrato_id,
                            'codigo_obra' => $item->codigo_obra,
                            'obra_nombre' => $item->obra_nombre,
                            'radicado_id' => $item->radicado_id,
                            'consecutivo_radicado' => $item->consecutivo_radicado,
                            'linea_produccion' => $descripcionLinea,
                            'id_opr' => $item->id_opr,
                            'total_area' => $item->area / $totalLineas,
                            'total_cant' => $item->cantidad_estructuras / $totalLineas,
                        ]);
                    }
                }
            }

            // Agrupamos por contrato y luego por radicado y línea
            $result = $dataProcesada
                ->groupBy('contrato_id')
                ->map(function ($obraItems, $obraId) {
                    return [
                        'obra' => $obraItems->first()['obra_nombre'],
                        'id_contrato' => $obraId,
                        'codigo_obra' => $obraItems->first()['codigo_obra'],
                        'total_area' => $obraItems->sum('total_area'),
                        'total_cant' => $obraItems->sum('total_cant'),
                        'mostrar_radicados'=> false,
                        'detalles' => $obraItems->groupBy('linea_produccion')->map(function ($lineaItems) {
                            return [
                                'linea' => $lineaItems->first()['linea_produccion'],
                                'm2' => round($lineaItems->sum('total_area'), 2),
                                'cantidad' => round($lineaItems->sum('total_cant'), 2),
                            ];
                        })->values(),
                        'radicados' => $obraItems->groupBy('radicado_id')->map(function ($radItems, $radId) {
                            return [
                                'id_radicado' => $radId,
                                'consecutivo_radicado' => $radItems->first()['consecutivo_radicado'],
                                'total_area' => round($radItems->sum('total_area'), 2),
                                'total_cant' => round($radItems->sum('total_cant'), 2),
                                'lineas' => $radItems->groupBy('linea_produccion')->map(function ($lineaItems) {
                                    return [
                                        'linea' => $lineaItems->first()['linea_produccion'],
                                        'm2' => round($lineaItems->sum('total_area'), 2),
                                        'cantidad' => round($lineaItems->sum('total_cant'), 2),
                                    ];
                                })->values()
                            ];
                        })->values()
                    ];
                })->values();




            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registros encontrados",
                "Tipo"=>"success",
                "radicadosLineasProducion"=>$result
            ];
        } catch (\Throwable $th) {

            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar los registros",
                "Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ActualizarOrdenesIdsProduccionLineas()
    {
        try {
            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                ->select('id')
                ->get();

            foreach ($ordenes_produccion_radicados as $orden) {
                // 1. Traer los registros de ensamble para esta orden
                $ensambles = DB::table('ordenes_produccion_ensamble')
                    ->where('id_orden_produccion', $orden->id)
                    ->pluck('ids_ensambladores');

                $idsUsuarios = [];

                // 2. Extraer los IDs de ensambladores (separados por coma) de todos los registros
                foreach ($ensambles as $grupo) {
                    $ids = array_filter(explode(',', $grupo));
                    $idsUsuarios = array_merge($idsUsuarios, $ids);
                }

                // 3. Eliminar duplicados de IDs de usuarios
                $idsUsuarios = array_unique($idsUsuarios);

                // 4. Obtener las líneas de producción desde users
                $idsLineas = DB::table('users')
                    ->whereIn('id', $idsUsuarios)
                    ->pluck('id_produccion_linea')
                    ->unique()
                    ->filter() // elimina nulls si hay
                    ->values()
                    ->toArray();

                // 5. Convertir a string separado por coma
                $lineasStr = implode(',', $idsLineas);

                // 6. Actualizar el campo en ordenes_produccion_radicados
                DB::table('ordenes_produccion_radicados')
                    ->where('id', $orden->id)
                    ->update(['ids_produccion_lineas' => $lineasStr]);
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Registros actualizados",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al actualizar los registros",
                "Tipo" => "error"
            ];
            dd($th);
        }

        return response()->json($mensaje);
    }

    // public function ObtenerInformacionContratosPorLineaProduccion() {

    //     try {

    //         $data = DB::table('ordenes_produccion_radicados')
    //             ->join('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
    //             ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
    //             ->join('obras', 'contratos.idObra', '=', 'obras.id')
    //             ->join('produccion_lineas', 'ordenes_produccion_radicados.id_produccion_linea', '=', 'produccion_lineas.id')
    //             ->select(
    //                 'contratos.id as contrato_id',
    //                 'contratos.radicado as codigo_obra',
    //                 'obras.nombre as obra_nombre',
    //                 'produccion_lineas.descripcion as linea_produccion',
    //                 DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total_area'),
    //                 DB::raw('SUM(ordenes_produccion_radicados.cantidad_estructuras) as total_cant')
    //             )
    //             ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
    //             ->groupBy('contratos.id', 'obras.nombre', 'produccion_lineas.descripcion')
    //             ->orderBy('contratos.id')
    //             ->get();

    //         $result = collect($data)->groupBy('contrato_id')->map(function ($items, $key) {
    //             return [
    //                 'obra' => $items->first()->obra_nombre,
    //                 'id_contrato' => $key,
    //                 'codigo_obra' => $items->first()->codigo_obra,
    //                 'total_area' => $items->sum('total_area'),
    //                 'total_cant' => $items->sum('total_cant'),
    //                 'detalles' => $items->map(function ($item) {
    //                     return [
    //                         'linea' => $item->linea_produccion,
    //                         'm2' => $item->total_area,
    //                         'cantidad' => $item->total_cant,
    //                     ];
    //                 })->values()
    //             ];
    //         })->values();



    //         $mensaje = [
    //             "Titulo"=>"Éxito",
    //             "Respuesta"=>"Registros encontrados",
    //             "Tipo"=>"success",
    //             "radicadosLineasProducion"=>$result
    //         ];
    //     } catch (\Throwable $th) {

    //         dd($th);
    //         $mensaje = [
    //             "Titulo"=>"Error",
    //             "Respuesta"=>"Error al buscar los registros",
    //             "Tipo"=>"error"];
    //     }
    //     return json_encode($mensaje);
    // }

    public function ObtenerInformacionSistemasPorLineaProduccion() {
        $datos = json_decode($_POST['data']);
        try {

            $fechaInicio = $datos->fechaInicio;
            $fechaFin = $datos->fechaFin;

            // Obtener el nombre del sistema con ID 1 (para cuando venga null)
            $sistemaPorDefecto = DB::table('produccion_sistemas')->where('id', 1)->first();
            $nombreSistemaDefecto = $sistemaPorDefecto ? $sistemaPorDefecto->descripcion : 'Sin Definir';

            // Subconsulta: obtener la fecha más reciente por orden de producción
            $subquery = DB::table('ordenes_produccion_ensamble')
                ->select('id_orden_produccion', DB::raw('MAX(fecha_fin) as fecha_fin'))
                ->whereBetween('fecha_fin', [$fechaInicio, $fechaFin])
                ->groupBy('id_orden_produccion');

            // Consulta base uniendo con la subconsulta
            $dataOriginal = DB::table('ordenes_produccion_radicados')
                ->joinSub($subquery, 'ensamble_max_fecha', function ($join) {
                    $join->on('ordenes_produccion_radicados.id', '=', 'ensamble_max_fecha.id_orden_produccion');
                })
                ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                ->select(
                    DB::raw('IFNULL(produccion_sistemas.id, 1) as sistema_id'),
                    DB::raw('IFNULL(produccion_sistemas.descripcion, "' . $nombreSistemaDefecto . '") as sistema'),
                    'ordenes_produccion_radicados.ids_produccion_lineas',
                    'ordenes_produccion_radicados.area',
                    'ordenes_produccion_radicados.cantidad_estructuras',
                    'ordenes_produccion_radicados.is_contrato'
                )
                ->where('ordenes_produccion_radicados.estado_ensamble', 2)
                ->whereNotNull('ordenes_produccion_radicados.ids_produccion_lineas')
                ->get();

            // Todas las líneas de producción disponibles
            $lineasProduccion = DB::table('produccion_lineas')->pluck('descripcion', 'id')->toArray();

            // Procesamos por sistema y línea
            $dataProcesada = collect();

            foreach ($dataOriginal as $item) {
                $lineasIds = array_filter(explode(',', $item->ids_produccion_lineas));
                $totalLineas = count($lineasIds);

                if ($item->is_contrato == 1) {
                    $dataProcesada->push([
                        'sistema_id' => $item->sistema_id,
                        'sistema' => $item->sistema,
                        'linea_produccion' => 'Contrato',
                        'total_area' => $item->area,
                        'total_cant' => $item->cantidad_estructuras,
                    ]);
                } else {
                    foreach ($lineasIds as $idLinea) {
                        $descripcionLinea = $lineasProduccion[$idLinea] ?? 'Línea Desconocida';

                        $dataProcesada->push([
                            'sistema_id' => $item->sistema_id,
                            'sistema' => $item->sistema,
                            'linea_produccion' => $descripcionLinea,
                            'total_area' => $item->area / $totalLineas,
                            'total_cant' => $item->cantidad_estructuras / $totalLineas,
                        ]);
                    }
                }
            }

            // Agrupar por sistema y luego por línea
            $result = $dataProcesada
                ->groupBy('sistema_id')
                ->map(function ($sistemaItems, $sistemaId) {
                    return [
                        'id_sistema' => $sistemaId,
                        'sistema' => $sistemaItems->first()['sistema'],
                        'total_area' => round($sistemaItems->sum('total_area'), 2),
                        'total_cant' => round($sistemaItems->sum('total_cant'), 2),
                        'detalles' => $sistemaItems->groupBy('linea_produccion')->map(function ($lineaItems) {
                            return [
                                'linea' => $lineaItems->first()['linea_produccion'],
                                'm2' => round($lineaItems->sum('total_area'), 2),
                                'cantidad' => round($lineaItems->sum('total_cant'), 2),
                            ];
                        })->values()
                    ];
                })->values();


            // $data = DB::table('ordenes_produccion_radicados')
            //     ->join('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
            //     ->join('produccion_lineas', 'ordenes_produccion_radicados.id_produccion_linea', '=', 'produccion_lineas.id')
            //     ->select(
            //         'produccion_sistemas.id as produccion_sistema_id',
            //         'produccion_sistemas.descripcion as produccion_sistema',
            //         'produccion_lineas.descripcion as linea_produccion',
            //         DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total_area'),
            //         DB::raw('SUM(ordenes_produccion_radicados.cantidad_estructuras) as total_cant')
            //     )
            //     ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
            //     ->groupBy('produccion_sistemas.id', 'produccion_sistemas.descripcion', 'produccion_lineas.descripcion')
            //     ->orderBy('produccion_sistemas.id')
            //     ->get();

            // $result = collect($data)->groupBy('produccion_sistema_id')->map(function ($items, $key) {
            //     return [
            //         'sistema' => $items->first()->produccion_sistema,
            //         'id_sistema' => $key,
            //         'total_area' => $items->sum('total_area'),
            //         'total_cant' => $items->sum('total_cant'),
            //         'detalles' => $items->map(function ($item) {
            //             return [
            //                 'linea' => $item->linea_produccion,
            //                 'm2' => $item->total_area,
            //                 'cantidad' => $item->total_cant,
            //             ];
            //         })->values()
            //     ];
            // })->values();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registros encontrados",
                "Tipo"=>"success",
                "sistemasLineasProduccion"=>$result
            ];
        } catch (\Throwable $th) {

            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar los registros",
                "Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ObtenerInformacionPorLineaProduccion() {
        $datos = json_decode($_POST['data']);
        try {
            $fechaInicio = $datos->fechaInicio;
            $fechaFin = $datos->fechaFin;

            // Subconsulta: obtener la fecha más reciente por orden de producción
            $subquery = DB::table('ordenes_produccion_ensamble')
                ->select('id_orden_produccion', DB::raw('MAX(fecha_fin) as fecha_fin'))
                ->whereBetween('fecha_fin', [$fechaInicio, $fechaFin])
                ->groupBy('id_orden_produccion');

            $dataOriginal = DB::table('ordenes_produccion_radicados')
                ->joinSub($subquery, 'ensamble_max_fecha', function ($join) {
                    $join->on('ordenes_produccion_radicados.id', '=', 'ensamble_max_fecha.id_orden_produccion');
                })
                ->whereNotNull('ordenes_produccion_radicados.ids_produccion_lineas')
                ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                ->get();

            // Traer todas las líneas disponibles
            $lineasProduccion = DB::table('produccion_lineas')->pluck('descripcion', 'id')->toArray();

            $dataProcesada = collect();

            foreach ($dataOriginal as $item) {
                $lineasIds = array_filter(explode(',', $item->ids_produccion_lineas));
                $totalLineas = count($lineasIds);

                if ($item->is_contrato == 1) {
                    // Caso especial: agregar línea virtual "Contrato"
                    $dataProcesada->push([
                        'id_produccion_linea' => null, // No hay un ID real para "Contrato"
                        'linea_produccion' => 'Contrato',
                        'total_area' => $item->area,
                        'total_cant' => $item->cantidad_estructuras,
                    ]);
                } else {
                    // Dividir equitativamente entre las líneas asignadas
                    foreach ($lineasIds as $idLinea) {
                        $descripcionLinea = $lineasProduccion[$idLinea] ?? 'Sin Definir';

                        $dataProcesada->push([
                            'id_produccion_linea' => $idLinea,
                            'linea_produccion' => $descripcionLinea,
                            'total_area' => $item->area / $totalLineas,
                            'total_cant' => $item->cantidad_estructuras / $totalLineas,
                        ]);
                    }
                }
            }

            // Agrupar por línea de producción, incluyendo el ID
            $result = $dataProcesada->groupBy('id_produccion_linea')
                ->map(function ($items) {
                    return [
                        'id_linea' => $items->first()['id_produccion_linea'],
                        'linea' => $items->first()['linea_produccion'],
                        'total_area' => round($items->sum('total_area'), 2),
                        'total_cant' => round($items->sum('total_cant'), 2),
                    ];
                })->values();




            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registros encontrados",
                "Tipo"=>"success",
                "totalPorLineasProduccion"=>$result
            ];
        } catch (\Throwable $th) {

            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar los registros",
                "Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GenerarReporteSemanalOpe(){
        try {
            // Definir actividades
            $actividades = [
                1 => 'Pintura',
                2 => 'Corte',
                3 => 'Troquelado',
                4 => 'Ensamble',
                9 => 'Calidad',
                7 => 'Silicona',
            ];

            // Una sola consulta para todas las actividades usando whereIn
            $datos = DB::table('ordenes_produccion_radicados')
                ->join('contratos', 'ordenes_produccion_radicados.id_contrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->leftJoin('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                ->leftJoin('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
                ->leftJoin('produccion_lineas', 'ordenes_produccion_radicados.id_produccion_linea', '=', 'produccion_lineas.id')
                ->where('ordenes_produccion_radicados.estado', '=', 2)
                ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                ->where('ordenes_produccion_radicados.orden_produccion', '!=', 'Sin definir')
                ->whereIn('ordenes_produccion_radicados.actividad', array_keys($actividades))
                ->select(
                    'ordenes_produccion_radicados.id as id_orden',
                    'ordenes_produccion_radicados.orden_produccion',
                    'ordenes_produccion_radicados.numero_estructura',
                    'municipios.municipio as nombre_municipio',
                    'ordenes_produccion_radicados.descripcion',
                    'ordenes_produccion_radicados.color_aluminio as color_aluminio',
                    'ordenes_produccion_radicados.cantidad_estructuras',
                    'ordenes_produccion_radicados.largo',
                    'ordenes_produccion_radicados.alto',
                    'ordenes_produccion_radicados.area',
                    'ordenes_produccion_radicados.actividad as actividad_id',
                    'obras.nombre as nombre_obra',
                    'radicaciones.fecha_ok_ingenieria',
                    'obras.id as id_obra',
                    'ordenes_produccion_radicados.id_radicado as id_radicado',
                    DB::raw('COALESCE(radicaciones.consecutivo, "Sin radicado") as consecutivo_radicado'),
                    DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total'),
                    DB::raw('COALESCE(produccion_sistemas.id, 1) as id_sistema'),
                    DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as nombre_sistema'),
                    DB::raw('COALESCE(produccion_lineas.descripcion, "Sin definir") as nombre_linea')
                )
                ->groupBy(
                    'ordenes_produccion_radicados.id',
                    'ordenes_produccion_radicados.actividad',
                    'ordenes_produccion_radicados.descripcion',
                    'ordenes_produccion_radicados.color_aluminio',
                    'ordenes_produccion_radicados.cantidad_estructuras',
                    'ordenes_produccion_radicados.largo',
                    'ordenes_produccion_radicados.alto',
                    'ordenes_produccion_radicados.area',
                    'obras.nombre',
                    'obras.id',
                    'ordenes_produccion_radicados.id_radicado',
                    'radicaciones.consecutivo',
                    'produccion_sistemas.id',
                    'produccion_sistemas.descripcion',
                    'produccion_lineas.descripcion',
                    'radicaciones.fecha_ok_ingenieria'
                )
                ->orderBy('ordenes_produccion_radicados.actividad')
                ->get();

            // Inicializar estructuras de resultados usando arrays asociativos para acceso O(1)
            $resultado = [];
            $resultadoPorRadicado = [];
            $totalGeneral = 0;
            $registrosProcesados = [];

            // Inicializar arrays de resultados por actividad
            foreach ($actividades as $actividadId => $nombreActividad) {
                $resultado[$actividadId] = [
                    'nombre_actividad' => $nombreActividad,
                    'total' => 0,
                    'obras' => [],
                    'ids_ordenes' => []
                ];
                $resultadoPorRadicado[$actividadId] = [
                    'nombre_actividad' => $nombreActividad,
                    'total' => 0,
                    'radicados' => [],
                    'ids_ordenes' => []
                ];
            }

            // Procesar todos los registros en una sola pasada
            foreach ($datos as $registro) {
                if ($registro->total <= 0) {
                    continue;
                }

                $actividadId = $registro->actividad_id;
                
                // Verificar si el registro ya fue procesado
                if (isset($registrosProcesados[$registro->id_orden])) {
                    continue;
                }
                $registrosProcesados[$registro->id_orden] = true;

                // --- Agrupado por OBRA ---
                // Usar arrays asociativos para acceso O(1) en lugar de firstWhere O(n)
                if (!isset($resultado[$actividadId]['obras'][$registro->id_obra])) {
                    $resultado[$actividadId]['obras'][$registro->id_obra] = (object) [
                        'id_obra' => $registro->id_obra,
                        'nombre_obra' => $registro->nombre_obra,
                        'total' => 0,
                        'sistemas' => []
                    ];
                }
                $obra = &$resultado[$actividadId]['obras'][$registro->id_obra];
                $obra->total += $registro->total;
                $resultado[$actividadId]['total'] += $registro->total;

                // Procesar sistemas por obra
                if (!isset($obra->sistemas[$registro->id_sistema])) {
                    $obra->sistemas[$registro->id_sistema] = (object) [
                        'id_sistema' => $registro->id_sistema,
                        'nombre_sistema' => $registro->nombre_sistema,
                        'total' => $registro->total
                    ];
                } else {
                    $obra->sistemas[$registro->id_sistema]->total += $registro->total;
                }
                $resultado[$actividadId]['ids_ordenes'][] = $registro->id_orden;

                // --- Agrupado por RADICADO ---
                $idRadicado = $registro->id_radicado ?? 0;
                $consecutivoRadicado = $registro->consecutivo_radicado ?? 'Sin radicado';

                if (!isset($resultadoPorRadicado[$actividadId]['radicados'][$idRadicado])) {
                    $resultadoPorRadicado[$actividadId]['radicados'][$idRadicado] = (object) [
                        'id_radicado' => $idRadicado,
                        'consecutivo_radicado' => $consecutivoRadicado,
                        'nombre_obra' => $registro->nombre_obra,
                        'total' => 0,
                        'sistemas' => []
                    ];
                }
                $radicado = &$resultadoPorRadicado[$actividadId]['radicados'][$idRadicado];
                $radicado->total += $registro->total;
                $resultadoPorRadicado[$actividadId]['total'] += $registro->total;

                // Procesar sistemas por radicado
                if (!isset($radicado->sistemas[$registro->id_sistema])) {
                    $radicado->sistemas[$registro->id_sistema] = (object) [
                        'id_sistema' => $registro->id_sistema,
                        'nombre_sistema' => $registro->nombre_sistema,
                        'total' => $registro->total
                    ];
                } else {
                    $radicado->sistemas[$registro->id_sistema]->total += $registro->total;
                }
                $resultadoPorRadicado[$actividadId]['ids_ordenes'][] = $registro->id_orden;
            }

            // Convertir arrays asociativos a arrays indexados y calcular total general
            $resultadoFinal = [];
            $resultadoPorRadicadoFinal = [];
            
            foreach ($actividades as $actividadId => $nombreActividad) {
                // Convertir obras de asociativo a indexado
                $resultado[$actividadId]['obras'] = array_values($resultado[$actividadId]['obras']);
                foreach ($resultado[$actividadId]['obras'] as &$obra) {
                    $obra->sistemas = array_values($obra->sistemas);
                }
                unset($obra);

                // Convertir radicados de asociativo a indexado
                $resultadoPorRadicado[$actividadId]['radicados'] = array_values($resultadoPorRadicado[$actividadId]['radicados']);
                foreach ($resultadoPorRadicado[$actividadId]['radicados'] as &$radicado) {
                    $radicado->sistemas = array_values($radicado->sistemas);
                }
                unset($radicado);

                $totalGeneral += $resultado[$actividadId]['total'];
                $resultadoFinal[] = $resultado[$actividadId];
                $resultadoPorRadicadoFinal[] = $resultadoPorRadicado[$actividadId];
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Registros encontrados",
                "Tipo" => "success",
                "reporteSemanalOpeObra" => $resultadoFinal,
                "reporteSemanalOpePorRadicado" => $resultadoPorRadicadoFinal,
                "totalGeneral" => $totalGeneral,
                "ordenes_produccion_radicados" => $datos
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Error al buscar los registros","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    // public function GenerarReporteSemanalOpe(){
    //     $reporteSemanalOpe = [];
    //     $resultado = [];
    //     $totalGeneral = 0;
    //     try {

    //         //nueva conslta para el reporte semanal
    //         $actividades = [
    //             1 => 'Pintura',  // actividad == 1
    //             2 => 'Corte',    // actividad == 2
    //             3 => 'Troquelado', // actividad == 3
    //             4 => 'Ensamble',   // actividad == 4
    //             9 => 'Calidad',   // actividad == 9
    //             7 => 'Silicona',    // actividad == 7
    //         ];

    //         // Variable para el total global
    //         $totalGeneral = 0;
    //         $resultado = [];
    //         $resultadoPorRadicado = [];
    //         $registrosProcesados = [];  // Para llevar un control de los registros procesados

    //         foreach ($actividades as $actividadId => $nombreActividad) {
    //             // Crear la consulta base
    //             $query = DB::table('ordenes_produccion_radicados')
    //                 ->join('contratos', 'ordenes_produccion_radicados.id_contrato', '=', 'contratos.id')
    //                 ->join('obras', 'contratos.idObra', '=', 'obras.id')
    //                 ->leftJoin('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
    //                 ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
    //                 ->where('ordenes_produccion_radicados.estado', '=', 2) // Buscar estado 2
    //                 ->whereNotNull('ordenes_produccion_radicados.orden_produccion') 
    //                 ->where('ordenes_produccion_radicados.actividad', '=', $actividadId) // Buscar por actividad
    //                 ->select(
    //                     'ordenes_produccion_radicados.id as id_orden',
    //                     'obras.nombre as nombre_obra',
    //                     'obras.id as id_obra',
    //                     'ordenes_produccion_radicados.id_radicado as id_radicado',
    //                     DB::raw('COALESCE(radicaciones.consecutivo, "Sin radicado") as consecutivo_radicado'),
    //                     DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total'),
    //                     DB::raw('COALESCE(produccion_sistemas.id, 1) as id_sistema'),
    //                     DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as nombre_sistema')
    //                 )
    //                 ->groupBy(
    //                     'ordenes_produccion_radicados.id',
    //                     'obras.nombre',
    //                     'obras.id',
    //                     'ordenes_produccion_radicados.id_radicado',
    //                     'radicaciones.consecutivo',
    //                     'produccion_sistemas.id',
    //                     'produccion_sistemas.descripcion'
    //                 );

    //             // Ejecutar la consulta y obtener los datos
    //             $datos = $query->get();


    //             // Estructurar los datos por actividad (agrupado por obra)
    //             $actividadResultado = [
    //                 'nombre_actividad' => $nombreActividad,
    //                 'total' => 0,
    //                 'obras' => [], // Inicializar las obras como un array de objetos
    //                 'ids_ordenes' => [] // Inicializar el array de IDs de las órdenes
    //             ];

    //             // Estructurar los datos por actividad (agrupado por radicado)
    //             $actividadResultadoRadicado = [
    //                 'nombre_actividad' => $nombreActividad,
    //                 'total' => 0,
    //                 'radicados' => [],
    //                 'ids_ordenes' => []
    //             ];

    //             // Procesar cada registro de datos
    //             foreach ($datos as $registro) {
    //                 if ($registro->total > 0) {
    //                     // Verificar si el registro ya fue procesado en alguna actividad
    //                     if (!isset($registrosProcesados[$registro->id_orden])) {
    //                         $registrosProcesados[$registro->id_orden] = true;

    //                         // --- Agrupado por OBRA ---
    //                         // Buscar si la obra ya existe en el array de obras
    //                         $obra = collect($actividadResultado['obras'])->firstWhere('id_obra', $registro->id_obra);

    //                         // Si la obra no existe, crearla
    //                         if (!$obra) {
    //                             $actividadResultado['obras'][] = (object) [
    //                                 'id_obra' => $registro->id_obra,
    //                                 'nombre_obra' => $registro->nombre_obra,
    //                                 'total' => 0,
    //                                 'sistemas' => [] // Inicializar los sistemas como un array de objetos
    //                             ];
    //                             // Obtenemos la referencia de la obra recién agregada
    //                             $obra = end($actividadResultado['obras']);
    //                         }

    //                         // Sumar al total de la obra
    //                         $obra->total += $registro->total;

    //                         // Sumar al total global de la actividad
    //                         $actividadResultado['total'] += $registro->total;

    //                         // Agregar los sistemas dentro de cada obra
    //                         $sistema = collect($obra->sistemas)->firstWhere('id_sistema', $registro->id_sistema);

    //                         if (!$sistema) {
    //                             $obra->sistemas[] = (object) [
    //                                 'id_sistema' => $registro->id_sistema,
    //                                 'nombre_sistema' => $registro->nombre_sistema,
    //                                 'total' => $registro->total
    //                             ];
    //                         } else {
    //                             // Si el sistema ya existe, sumamos al total del sistema
    //                             $sistema->total += $registro->total;
    //                         }
    //                         // Agregar el ID de la orden al array de IDs de la actividad
    //                         $actividadResultado['ids_ordenes'][] = $registro->id_orden;

    //                         // --- Agrupado por RADICADO ---
    //                         $idRadicado = $registro->id_radicado ?? 0;
    //                         $consecutivoRadicado = $registro->consecutivo_radicado ?? 'Sin radicado';

    //                         $radicado = collect($actividadResultadoRadicado['radicados'])->firstWhere('id_radicado', $idRadicado);

    //                         if (!$radicado) {
    //                             $actividadResultadoRadicado['radicados'][] = (object) [
    //                                 'id_radicado' => $idRadicado,
    //                                 'consecutivo_radicado' => $consecutivoRadicado,
    //                                 'nombre_obra' => $registro->nombre_obra,
    //                                 'total' => 0,
    //                                 'sistemas' => []
    //                             ];
    //                             $radicado = end($actividadResultadoRadicado['radicados']);
    //                         }

    //                         $radicado->total += $registro->total;
    //                         $actividadResultadoRadicado['total'] += $registro->total;

    //                         $sistemaRad = collect($radicado->sistemas)->firstWhere('id_sistema', $registro->id_sistema);
    //                         if (!$sistemaRad) {
    //                             $radicado->sistemas[] = (object) [
    //                                 'id_sistema' => $registro->id_sistema,
    //                                 'nombre_sistema' => $registro->nombre_sistema,
    //                                 'total' => $registro->total
    //                             ];
    //                         } else {
    //                             $sistemaRad->total += $registro->total;
    //                         }
    //                         $actividadResultadoRadicado['ids_ordenes'][] = $registro->id_orden;
    //                     }
    //                 }
    //             }
    //             // Sumar el total de la actividad al total general
    //             $totalGeneral += $actividadResultado['total'];
    //             // Agregar el resultado de la actividad (por obra y por radicado)
    //             $resultado[] = $actividadResultado;
    //             $resultadoPorRadicado[] = $actividadResultadoRadicado;
    //         }


    //         $mensaje = [
    //             "Titulo" => "Éxito",
    //             "Respuesta" => "Registros encontrados",
    //             "Tipo" => "success",
    //             "reporteSemanalOpeObra" => $resultado,
    //             "reporteSemanalOpePorRadicado" => $resultadoPorRadicado,
    //             "totalGeneral" => $totalGeneral
    //         ];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"Error al buscar los registros","Tipo"=>"error"];
    //     }
    //     return json_encode($mensaje);
    // }
    // public function GenerarReporteSemanalOpe(){
    //     $reporteSemanalOpe = [];
    //     $resultado = [];
    //     $totalGeneral = 0;
    //     try {

    //         //nueva conslta para el reporte semanal
    //         $actividades = [
    //             1 => 'Pintura',  // actividad == 1
    //             2 => 'Corte',    // actividad == 2
    //             3 => 'Troquelado', // actividad == 3
    //             4 => 'Ensamble',   // actividad == 4
    //             9 => 'Calidad',   // actividad == 9
    //             7 => 'Silicona',    // actividad == 7
    //         ];

    //         // Variable para el total global
    //         $totalGeneral = 0;
    //         $resultado = [];
    //         $registrosProcesados = [];  // Para llevar un control de los registros procesados

    //         foreach ($actividades as $actividadId => $nombreActividad) {
    //             // Crear la consulta base
    //             $query = DB::table('ordenes_produccion_radicados')
    //                 ->join('contratos', 'ordenes_produccion_radicados.id_contrato', '=', 'contratos.id')
    //                 ->join('obras', 'contratos.idObra', '=', 'obras.id')
    //                 ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
    //                 ->where('ordenes_produccion_radicados.estado', '=', 2) // Buscar estado 2
    //                 ->whereNotNull('ordenes_produccion_radicados.orden_produccion') 
    //                 ->where('ordenes_produccion_radicados.actividad', '=', $actividadId) // Buscar por actividad
    //                 ->select(
    //                     'ordenes_produccion_radicados.id as id_orden',
    //                     'obras.nombre as nombre_obra',
    //                     'obras.id as id_obra',
    //                     DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total'),
    //                     DB::raw('COALESCE(produccion_sistemas.id, 1) as id_sistema'),
    //                     DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as nombre_sistema')
    //                 )
    //                 ->groupBy(
    //                     'ordenes_produccion_radicados.id',
    //                     'obras.nombre',
    //                     'obras.id',
    //                     'produccion_sistemas.id',
    //                     'produccion_sistemas.descripcion'
    //                 );

    //             // Ejecutar la consulta y obtener los datos
    //             $datos = $query->get();


    //             // Estructurar los datos por actividad
    //             $actividadResultado = [
    //                 'nombre_actividad' => $nombreActividad,
    //                 'total' => 0,
    //                 'obras' => [], // Inicializar las obras como un array de objetos
    //                 'ids_ordenes' => [] // Inicializar el array de IDs de las órdenes
    //             ];

    //             // Procesar cada registro de datos
    //             foreach ($datos as $registro) {
    //                 if ($registro->total > 0) {
    //                     // Verificar si el registro ya fue procesado en alguna actividad
    //                     if (!isset($registrosProcesados[$registro->id_orden])) {
    //                         $registrosProcesados[$registro->id_orden] = true;

    //                         // Buscar si la obra ya existe en el array de obras
    //                         $obra = collect($actividadResultado['obras'])->firstWhere('id_obra', $registro->id_obra);

    //                         // Si la obra no existe, crearla
    //                         if (!$obra) {
    //                             $actividadResultado['obras'][] = (object) [
    //                                 'id_obra' => $registro->id_obra,
    //                                 'nombre_obra' => $registro->nombre_obra,
    //                                 'total' => 0,
    //                                 'sistemas' => [] // Inicializar los sistemas como un array de objetos
    //                             ];
    //                             // Obtenemos la referencia de la obra recién agregada
    //                             $obra = end($actividadResultado['obras']);
    //                         }

    //                         // Sumar al total de la obra
    //                         $obra->total += $registro->total;

    //                         // Sumar al total global de la actividad
    //                         $actividadResultado['total'] += $registro->total;

    //                         // Agregar los sistemas dentro de cada obra
    //                         $sistema = collect($obra->sistemas)->firstWhere('id_sistema', $registro->id_sistema);

    //                         if (!$sistema) {
    //                             $obra->sistemas[] = (object) [
    //                                 'id_sistema' => $registro->id_sistema,
    //                                 'nombre_sistema' => $registro->nombre_sistema,
    //                                 'total' => $registro->total
    //                             ];
    //                         } else {
    //                             // Si el sistema ya existe, sumamos al total del sistema
    //                             $sistema->total += $registro->total;
    //                         }
    //                         // Agregar el ID de la orden al array de IDs de la actividad
    //                         $actividadResultado['ids_ordenes'][] = $registro->id_orden;
    //                     }
    //                 }
    //             }
    //             // Sumar el total de la actividad al total general
    //             $totalGeneral += $actividadResultado['total'];
    //             // Agregar el resultado de la actividad
    //             $resultado[] = $actividadResultado;
    //         }


    //         $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Registros encontrados","Tipo"=>"success","reporteSemanalOpe"=>$resultado, "totalGeneral"=>$totalGeneral];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"Error al buscar los registros","Tipo"=>"error"];
    //     }
    //     return json_encode($mensaje);
    // }
    public function ImportarPlanillaProduccion(Request $request){
        $logFatalPlanilla = function () {
            $error = error_get_last();
            if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
                Log::critical('[PlanillaProduccion] Error fatal PHP al importar', $error);
            }
        };
        register_shutdown_function($logFatalPlanilla);

         try {
            // @ini_set('memory_limit', '512M');
            // @set_time_limit(300);

            $archivoExcel = request()->file('fileDato');
            if (!$archivoExcel) {
                Log::warning('[PlanillaProduccion] Solicitud sin archivo', [
                    'tiene_fileDato' => $request->hasFile('fileDato'),
                    'archivos_recibidos' => array_keys($request->allFiles()),
                ]);
                return response()->json(['Titulo' => 'Error', 'Respuesta' => 'No se encontró el archivo.', 'Tipo' => 'error'], 400);
            }

            $rutaTemporal = $archivoExcel->getRealPath();

            Log::info('[PlanillaProduccion] Archivo recibido', [
                'nombre_original' => $archivoExcel->getClientOriginalName(),
                'extension' => $archivoExcel->getClientOriginalExtension(),
                'mime' => $archivoExcel->getMimeType(),
                'tamanio_bytes' => $archivoExcel->getSize(),
                'error_upload' => $archivoExcel->getError(),
                'ruta_temporal' => $rutaTemporal,
                'memoria_limite' => ini_get('memory_limit'),
                'memoria_usada_mb' => round(memory_get_usage(true) / 1048576, 2),
            ]);

            try {
                $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($rutaTemporal);
                $reader->setReadDataOnly(true);
                $infoHojas = $reader->listWorksheetInfo($rutaTemporal);
                Log::info('[PlanillaProduccion] Metadatos del Excel (sin cargar todas las celdas)', [
                    'hojas' => $infoHojas,
                ]);
            } catch (\Throwable $metaEx) {
                Log::warning('[PlanillaProduccion] No se pudo leer metadatos del Excel', [
                    'mensaje' => $metaEx->getMessage(),
                ]);
            }

            Log::info('[PlanillaProduccion] Iniciando Excel::import');

            try {
                Excel::import(new planillaProduccionImport(), $archivoExcel);
            } catch (\Throwable $excelEx) {
                Log::error('[PlanillaProduccion] Excel::import lanzó excepción', [
                    'mensaje' => $excelEx->getMessage(),
                    'archivo' => $excelEx->getFile(),
                    'linea' => $excelEx->getLine(),
                    'clase' => get_class($excelEx),
                ]);
                throw $excelEx;
            }

            Log::info('[PlanillaProduccion] Excel::import finalizó', [
                'memoria_usada_mb' => round(memory_get_usage(true) / 1048576, 2),
            ]);

            $temporales = session('datos_importados');

            if ($temporales === null) {
                Log::error('[PlanillaProduccion] La sesión datos_importados quedó vacía después del import');
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se pudieron leer los datos del archivo. Revise storage/logs/laravel.log',
                    'Tipo' => 'error',
                    'datos_importados' => [],
                ], 500);
            }

            $datos_importados = json_decode($temporales);

            if (!is_array($datos_importados)) {
                Log::error('[PlanillaProduccion] JSON de datos_importados inválido', [
                    'json_error' => json_last_error_msg(),
                    'preview' => is_string($temporales) ? substr($temporales, 0, 500) : null,
                ]);
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'Error al decodificar los datos importados. Revise storage/logs/laravel.log',
                    'Tipo' => 'error',
                    'datos_importados' => [],
                ], 500);
            }

            if (count($datos_importados) === 0) {
                Log::warning('[PlanillaProduccion] Importación sin filas válidas', [
                    'archivo' => $archivoExcel->getClientOriginalName(),
                ]);
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'El archivo no contiene filas válidas o el encabezado no coincide. Revise storage/logs/laravel.log',
                    'Tipo' => 'error',
                    'datos_importados' => [],
                ], 422);
            }

            Log::info('[PlanillaProduccion] Datos listos para procesar', [
                'total_filas' => count($datos_importados),
            ]);

            $conteoOrdenesProduccion = [];
            foreach ($datos_importados as $fila) {
                $ordenProduccion = trim((string) ($fila->{'N° OP'} ?? ''));
                if ($ordenProduccion !== '') {
                    $conteoOrdenesProduccion[$ordenProduccion] = ($conteoOrdenesProduccion[$ordenProduccion] ?? 0) + 1;
                }
            }

            $resultado = [];

            foreach ($datos_importados as $key) {
                // Inicializar valores de manera separada
                $key->idRadicado = null;
                $key->id_item_radicado = null;
                $key->nombre_tipo = null;
                $key->idContrato = null;
                $key->nombre_obra = null;
                $key->idSistemaProduccion = null;
                $key->idProduccionLinea = null;
                $key->nombre_sistema = null;
                $key->consecutivo_radicado = null;
                $key->area = null;
                $key->alto = $this->aNumero($key->{'ALTO (mm)'} ?? null);
                $key->largo = $this->aNumero($key->{'ANCHO (mm)'} ?? null);
                $key->cantidad_perfiles = $key->{'PERFILES'} ?? null;
                $key->cantidad_estructuras = $key->{'CANTIDAD TOTAL OP DE RADICADO'} ?? null;
                $key->ubicacion = $key->{'UBICACIÓN'} ?? null;
                $key->descripcion = $key->{'DESCRIPCION'} ?? null;
                $key->numero_estructura = $key->{'ESTRUCTURA'} ?? null;
                $key->orden_produccion = $key->{'N° OP'} ?? null;
                $key->n_obra = $key->{'N ° OBRA'} ?? null;
                $key->sistema = $key->{'SISTEMA'} ?? null;
                $key->obra = $key->{'NOMBRE DE OBRA'} ?? null;
                $key->tipo = $key->{'TIPO'} ?? null;
                // Calcular área
                $key->area = ($key->largo * $key->alto) / 1000000;

                // Inicializar variables de estado
                $key->no_encontro_item_radicado = false;
                $key->no_encontro_radicado = false;
                $key->no_encontro_sistema = false;
                $key->orden_ya_existe = false;
                $key->orden_duplicada_excel = false;
                $key->campos_obligatorios_vacios = false;
                $key->mostrarAlerta = false;
                $key->colores = null;

                // Verificar campos obligatorios
                $nObraVacio = trim((string) $key->n_obra) === '';
                if ($nObraVacio || empty($key->orden_produccion) || empty($key->cantidad_estructuras)) {
                    $key->campos_obligatorios_vacios = true;
                }
                // Buscar radicación (sin N° OBRA el LIKE '%' traería el primer radicado de la tabla)
                if (!$key->idRadicado && !$nObraVacio) {
                    $radicacion = DB::table('radicaciones')->where('consecutivo', 'like', "%{$key->n_obra}")->first();
                    if ($radicacion) {
                        $key->idRadicado = $radicacion->id;
                        $key->idContrato = $radicacion->idContrato;
                        $key->consecutivo_radicado = $radicacion->consecutivo;
                        // Obtener nombre de la obra si existe contrato
                        if ($radicacion->idContrato) {
                            $obra = DB::table('obras')
                                ->join('contratos', 'obras.id', '=', 'contratos.idObra')
                                ->where('contratos.id', $radicacion->idContrato)
                                ->select('obras.nombre')
                                ->first();

                                $colores = DB::table('contratos_lines')
                                            ->where('idContrato', $radicacion->idContrato)
                                            ->where('estado', 1)
                                            ->selectRaw('DISTINCT IFNULL(color, "N/A") as color')
                                            ->distinct()
                                            ->get();

                            $key->colores = $colores;                            ;
                            $key->nombre_obra = $obra->nombre ?? null;
                        }
                        if ($key->idRadicado) {
                            // Obtener todos los items de radicaciones asociados al idRadicado
                            $radicacionesItems = DB::table('radicaciones_items')
                                ->join('contratos_lines', 'radicaciones_items.idItemContrato', '=', 'contratos_lines.id')
                                ->where('radicaciones_items.idRadicacion', $key->idRadicado)
                                ->where('radicaciones_items.estadoItem', 1)
                                ->where('contratos_lines.estado', 1)
                                ->select('radicaciones_items.id', 'contratos_lines.campo6')
                                ->get();
                            // Normalizar el tipo de búsqueda (sin espacios y en minúsculas)
                            $tipoNormalizado = strtolower(preg_replace('/\s+/', '', $key->tipo));
                            // Variables para almacenar la mejor coincidencia
                            $mejorItem = null;
                            $mejorSimilitud = 0;
                            $mejorPrefijoItem = null;
                            $mejorPrefijoSimilitud = 0;
                            foreach ($radicacionesItems as $item) {
                                $campo6Normalizado = strtolower(preg_replace('/\s+/', '', $item->campo6));
                                // 1️⃣ **Buscar coincidencia exacta**
                                if ($tipoNormalizado === $campo6Normalizado) {
                                    $mejorItem = $item;
                                    break; // Si hay coincidencia exacta, terminamos la búsqueda
                                }
                            }
                            // 2️⃣ **Si no encontró coincidencia exacta, buscar por prefijo y similitud**
                            if (!$mejorItem) {
                                // Extraer la parte principal (letras y números antes de "-")
                                preg_match('/^[a-zA-Z0-9]+/', $tipoNormalizado, $matches);
                                $partePrincipal = $matches[0] ?? $tipoNormalizado;
                                foreach ($radicacionesItems as $item) {
                                    $campo6Normalizado = strtolower(preg_replace('/\s+/', '', $item->campo6));
                                    // Extraer la parte principal del campo6
                                    preg_match('/^[a-zA-Z0-9]+/', $campo6Normalizado, $matchesCampo);
                                    $partePrincipalCampo6 = $matchesCampo[0] ?? $campo6Normalizado;
                                    // **Comparar prefijo**
                                    if ($partePrincipal === $partePrincipalCampo6) {
                                        similar_text($tipoNormalizado, $campo6Normalizado, $similitudPrefijo);
                                        if ($similitudPrefijo > $mejorPrefijoSimilitud) {
                                            $mejorPrefijoSimilitud = $similitudPrefijo;
                                            $mejorPrefijoItem = $item;
                                        }
                                        continue; // Saltar la comparación general y seguir buscando mejores opciones con el mismo prefijo
                                    }
                                    // **Comparación general si no encontró prefijo**
                                    similar_text($tipoNormalizado, $campo6Normalizado, $porcentajeSimilitud);
                                    if ($porcentajeSimilitud > $mejorSimilitud) {
                                        $mejorSimilitud = $porcentajeSimilitud;
                                        $mejorItem = $item;
                                    }
                                }
                                // **Si hay una coincidencia de prefijo, usarla antes que la similitud general**
                                if ($mejorPrefijoItem) {
                                    $mejorItem = $mejorPrefijoItem;
                                }
                            }
                            // Si encontró el mejor candidato, asignarlo
                            if ($mejorItem) {
                                $key->id_item_radicado = $mejorItem->id;
                                $key->nombre_tipo = $mejorItem->campo6;
                            } else {
                                $key->no_encontro_item_radicado = true;
                            }
                        }
                    }else{
                        $key->no_encontro_radicado = true;
                    }
                }

                // Buscar sistema de producción
                if (!empty($key->sistema)) {
                    $sistemaProduccion = DB::table('produccion_sistemas')
                                        ->whereRaw("REPLACE(descripcion, ' ', '') LIKE ?", ["%" . str_replace(' ', '', $key->sistema) . "%"])
                                        ->first();
                    if ($sistemaProduccion) {
                        $key->idSistemaProduccion = $sistemaProduccion->id;
                        $key->idProduccionLinea = $sistemaProduccion->id_produccion_linea;
                        $key->nombre_sistema = $sistemaProduccion->descripcion;
                    } else {
                        $key->no_encontro_sistema = true;
                    }
                }

                // Verificar existencia de orden de producción
                $ordenProduccionNormalizada = trim((string) ($key->orden_produccion ?? ''));
                $key->orden_ya_existe = $ordenProduccionNormalizada !== '' && DB::table('ordenes_produccion_radicados')
                    ->where('orden_produccion', $ordenProduccionNormalizada)
                    ->exists();
                $key->orden_duplicada_excel = $ordenProduccionNormalizada !== ''
                    && ($conteoOrdenesProduccion[$ordenProduccionNormalizada] ?? 0) > 1;

                // Almacenar resultado
                $resultado[] = [
                    'id' => $this->generarId(),
                    'id_radicado' => $key->idRadicado,
                    'id_contrato' => $key->idContrato,
                    'numero_estructura' => $key->numero_estructura,
                    'orden_produccion' => $key->orden_produccion,
                    'nombre_obra' => $key->nombre_obra,
                    'obra' => $key->obra,
                    'nombre_sistema' => $key->nombre_sistema,
                    'sistema' => $key->sistema,
                    'consecutivo_radicado' => $key->consecutivo_radicado,
                    'n_obra' => $key->n_obra,
                    'largo' => $key->largo,
                    'alto' => $key->alto,
                    'area' => $key->area,
                    'colores' => $key->colores,
                    'ubicacion' => $key->ubicacion,
                    'cantidad_perfiles_unit' => $key->cantidad_perfiles,
                    'cantidad_perfiles_total' => $key->cantidad_perfiles,
                    'cantidad_estructuras' => $key->cantidad_estructuras,
                    'descripcion' => $key->descripcion,
                    'id_sistema_produccion' => $key->idSistemaProduccion,
                    'id_produccion_linea' => $key->idProduccionLinea,
                    'mostrarAlerta' => $key->mostrarAlerta,
                    'no_encontro_radicado' => $key->no_encontro_radicado,
                    'no_encontro_sistema' => $key->no_encontro_sistema,
                    'orden_ya_existe' => $key->orden_ya_existe,
                    'orden_duplicada_excel' => $key->orden_duplicada_excel,
                    'campos_obligatorios_vacios' => $key->campos_obligatorios_vacios,
                    'no_encontro_item_radicado' => $key->no_encontro_item_radicado,
                    'nombre_tipo' => $key->nombre_tipo,
                    'tipo' => $key->tipo,
                    'id_item_radicado' => $key->id_item_radicado
                ];
            }


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Registros importados correctamente","Tipo"=>"success","datos_importados"=>$resultado];
        } catch (\Throwable $th) {
            Log::error('[PlanillaProduccion] Excepción al importar', [
                'mensaje' => $th->getMessage(),
                'archivo' => $th->getFile(),
                'linea' => $th->getLine(),
                'trace' => $th->getTraceAsString(),
            ]);
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al importar los registros: ' . $th->getMessage(),
                'Tipo' => 'error',
                'datos_importados' => [],
            ], 500);
        }
        return response()->json($mensaje);
    }
    //funcion para generar un id de maximo 5 digitos aleatorios
    public function generarId(){
        $id = rand(10000,99999);
        return $id;
    }

    /**
     * Convierte un valor de celda de Excel a número de forma segura.
     * Evita el error "Unsupported operand types: string * string" cuando la
     * celda trae texto, separadores de miles/decimales o valores como "N/A".
     */
    private function aNumero($valor){
        if ($valor === null || is_bool($valor)) {
            return 0.0;
        }
        if (is_int($valor) || is_float($valor)) {
            return (float) $valor;
        }
        $valor = trim((string) $valor);
        if ($valor === '' || !preg_match('/\d/', $valor)) {
            return 0.0;
        }
        // Dejar solo dígitos, separadores y signo
        $limpio = preg_replace('/[^0-9,.\-]/', '', $valor);
        // Formato colombiano: "1.234,56" -> "1234.56"
        if (strpos($limpio, ',') !== false && strpos($limpio, '.') !== false) {
            $limpio = str_replace('.', '', $limpio);
            $limpio = str_replace(',', '.', $limpio);
        } elseif (strpos($limpio, ',') !== false) {
            // Solo coma: se asume separador decimal
            $limpio = str_replace(',', '.', $limpio);
        }
        return is_numeric($limpio) ? (float) $limpio : 0.0;
    }
    // public function GuardarDatosImportados(Request $request){
    //     try {
    //         $request = Request::capture();
    //         $host = $request->getHost();
    //         $hostWithProtocol = $request->getSchemeAndHttpHost();
    //         $string = $request->data;
    //         $datos = json_decode($string);
    //         if ($request->hasFile('fileDato')) {
    //             // dd('entro');
    //             $file = $request->file('fileDato');
    //             $extension = $file->getClientOriginalExtension();
    //             $tamañoEnBytes = $file->getSize();
    //             $tamañoEnMegas = $tamañoEnBytes / 1048576;
    //             $nombreCompletoArchivo = $file->getClientOriginalName();
    //             $nombreDelArchivo = pathinfo($nombreCompletoArchivo, \PATHINFO_FILENAME);
    //             $nombreDelArchivo = $this->quitarAcentos($nombreDelArchivo);
    //             $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;
    //             $IdUsuarioCrea = Auth::user()->id;
    //             $ordenerImportados = new ordenes_produccion_radicados_adjuntos_importados();
    //             $ordenerImportados->nombre = $nombreDelArchivo;

    //             // Primero, guarda el registro en la base de datos para obtener su ID
    //             $ordenerImportados->id_usuario_crea = $IdUsuarioCrea;
    //             $ordenerImportados->created_at = date('Y-m-d H:i:s');
    //             $ordenerImportados->updated_at = date('Y-m-d H:i:s');
    //             $ordenerImportados->save();

    //             // Ahora que tienes el ID del registro, lo puedes incluir en la ruta
    //             $rutaCarpeta = '/documentos/OrdenesProduccionImports/' . 'OPI' . $ordenerImportados->id;

    //             // Verifica si la carpeta existe, si no, la crea
    //             if (!Storage::exists($rutaCarpeta)) {
    //                 Storage::makeDirectory($rutaCarpeta);
    //             }

    //             // Guarda el archivo en la ruta definida
    //             $path = $file->storeAs($rutaCarpeta, $compPic1);

    //             // Genera la URL del archivo
    //             $urlArchivo = $hostWithProtocol . '/storage/' . $path;
    //             // Actualiza el registro con la URL del archivo y otros detalles
    //             $ordenerImportados->url = $urlArchivo;
    //             $ordenerImportados->extension = strtolower($extension);
    //             $ordenerImportados->tamanomb = round($tamañoEnMegas, 2);
    //             $ordenerImportados->save();
    //         }
    //         foreach ($datos->datos_importados as $key) {
    //             $ordenProduccion = new ordenes_produccion_radicados();
    //             $ordenProduccion->id_radicado = $key->id_radicado;
    //             $ordenProduccion->id_contrato = $key->id_contrato;
    //             $ordenProduccion->id_item_radicado = $key->id_item_radicado;
    //             $ordenProduccion->numero_estructura = isset($key->numero_estructura) ? (int) $key->numero_estructura : null;
    //             $ordenProduccion->orden_produccion = $key->orden_produccion;
    //             $ordenProduccion->largo = $key->largo;
    //             $ordenProduccion->alto = $key->alto;
    //             $ordenProduccion->area = $key->area;
    //             $ordenProduccion->color_aluminio = $key->color_aluminio;
    //             $ordenProduccion->ubicacion = $key->ubicacion;
    //             $ordenProduccion->cantidad_perfiles_unit = $key->cantidad_perfiles_unit;
    //             $ordenProduccion->cantidad_perfiles_total = $key->cantidad_perfiles_total;
    //             $ordenProduccion->cantidad_estructuras = $key->cantidad_estructuras;
    //             $ordenProduccion->descripcion = $key->descripcion;
    //             $ordenProduccion->id_sistema_produccion = $key->id_sistema_produccion;
    //             $ordenProduccion->id_produccion_linea = $key->id_produccion_linea;
    //             $ordenProduccion->estado = 2;
    //             $ordenProduccion->actividad = $key->actividad;
    //             $ordenProduccion->import = 1;
    //             $ordenProduccion->id_usuario_crea = Auth::user()->id;
    //             $ordenProduccion->id_usuario_modifica = Auth::user()->id;
    //             $ordenProduccion->created_at = date('Y-m-d H:i:s');
    //             $ordenProduccion->updated_at = date('Y-m-d H:i:s');
    //             $ordenProduccion->save();

    //             // Cargar todos los consolidados sin id_orden_produccion y tipo_orden = 1
    //             $consolidados = DB::table('consolidado_vidrios')
    //                 ->whereNull('id_orden_produccion')
    //                 ->whereNotNull('orden_produccion')
    //                 ->whereNotNull('id_radicado')
    //                 ->get();

    //             foreach ($consolidados as $consolidado) {
    //                 $opConsolidado = $consolidado->orden_produccion;
    //                 $idRadicado = $consolidado->id_radicado;
    //                 $codigo_barras = $consolidado->codigo_barras;
    //                 $coincidenciaEncontrada = false;

    //                 // Buscar si la orden de producción contiene la cadena original
    //                 if (
    //                     DB::table('ordenes_produccion_radicados')
    //                         ->where('id', $ordenProduccion->id)
    //                         ->where('orden_produccion', 'like', '%' . $opConsolidado . '%')
    //                         ->where('id_radicado', $idRadicado)
    //                         ->exists()
    //                 ) {
    //                     $coincidenciaEncontrada = true;
    //                 } else if (preg_match('/\.[A-Za-z]/', $codigo_barras)) {
    //                     // Intentar con versiones recortadas (hasta 3 caracteres menos)
    //                     for ($i = 1; $i <= 3; $i++) {
    //                         if (strlen($opConsolidado) > $i) {
    //                             $opRecortado = substr($opConsolidado, 0, -$i);

    //                             if (
    //                                 DB::table('ordenes_produccion_radicados')
    //                                     ->where('id', $ordenProduccion->id)
    //                                     ->where('id_radicado', $idRadicado)
    //                                     ->where('orden_produccion', 'like', '%' . $opRecortado . '%')
    //                                     ->exists()
    //                             ) {
    //                                 $coincidenciaEncontrada = true;
    //                                 break;
    //                             }
    //                         }
    //                     }
    //                 }
    //                 // Si hubo coincidencia, actualizar el registro
    //                 if ($coincidenciaEncontrada) {
    //                     DB::table('consolidado_vidrios')
    //                         ->where('id', $consolidado->id)
    //                         ->update([
    //                             'id_orden_produccion' => $ordenProduccion->id,
    //                             'id_usuario_modifica' => Auth::user()->id,
    //                             'updated_at' => date('Y-m-d H:i:s')
    //                         ]);
    //                 }
    //             }


    //             $id_radicado = $key->id_radicado;
    //             $yaExisteVidrio = control_vidrio::where('id_radicado', $id_radicado)
    //                 ->exists();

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
    //                 $control_vidrio->id_control_pintura  = null;
    //                 $control_vidrio->id_radicado         = $id_radicado;
    //                 $control_vidrio->consecutivo         = $consecutivoVidrio;
    //                 $control_vidrio->fecha               = date('Y-m-d');
    //                 $control_vidrio->estado              = 1;
    //                 $control_vidrio->id_usuario_crea     = Auth::user()->id;
    //                 $control_vidrio->id_usuario_modifica = Auth::user()->id;
    //                 $control_vidrio->created_at          = date('Y-m-d H:i:s');
    //                 $control_vidrio->updated_at          = date('Y-m-d H:i:s');
    //                 $control_vidrio->save();
    //             }

    //             $registro = radicaciones_pintura::updateOrCreate(
    //                 ['id_radicado' => $key->id_radicado],
    //                 [
    //                     'import' => 1,
    //                     'estado' => 1,
    //                     'id_usuario_crea' => Auth::user()->id,
    //                     'id_usuario_modifica' => Auth::user()->id,
    //                     'updated_at' => date('Y-m-d H:i:s')
    //                 ]
    //             );

    //             //necesito que busque el id_radicado en radicaciones y actualice el campo de estado si es diferente a 9
    //             $radicacion = radicaciones::find($key->id_radicado);
    //             if ($radicacion->estado == 4) {
    //                 $radicacion->estado = 9;
    //                 $radicacion->fecha_bajar_planta = date('y-m-d');
    //                 $radicacion->id_usuario_modifica = Auth::user()->id;
    //                 $radicacion->updated_at = date('Y-m-d H:i:s');
    //                 $radicacion->save();
    //             }
    //         }
    //         $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Registros guardados correctamente","Tipo"=>"success"];
    //     } catch (\Throwable $th) {
    //         // dd($th);
    //         $mensaje = ["Titulo"=>"Error","Respuesta"=>"Error al guardar los registros","Tipo"=>"error"];
    //     }
    //     return json_encode($mensaje);
    // }
    public function GuardarDatosImportados(Request $request)
    {
        DB::beginTransaction();  // Iniciar la transacción de base de datos
        try {
            // Calcular la fecha y hora actual una sola vez
            $fechaActual = date('Y-m-d H:i:s');
            $host = $request->getHost();
            $hostWithProtocol = $request->getSchemeAndHttpHost();
            $string = $request->data;
            $datos = json_decode($string);

            $ordenesProduccionEnLote = [];
            foreach ($datos->datos_importados as $item) {
                $ordenProduccion = trim((string) ($item->orden_produccion ?? ''));
                if ($ordenProduccion === '') {
                    $obra = trim((string) ($item->n_obra ?? ''));
                    return json_encode([
                        'Titulo' => 'Error',
                        'Respuesta' => 'Hay registros sin número de orden de producción' . ($obra !== '' ? " (obra {$obra})" : '') . '. Corrija la planilla e importe de nuevo.',
                        'Tipo' => 'error',
                    ]);
                }
                if (isset($ordenesProduccionEnLote[$ordenProduccion])) {
                    return json_encode([
                        'Titulo' => 'Error',
                        'Respuesta' => "La orden de producción {$ordenProduccion} está duplicada en los datos importados.",
                        'Tipo' => 'error',
                    ]);
                }
                $ordenesProduccionEnLote[$ordenProduccion] = true;
                if (DB::table('ordenes_produccion_radicados')->where('orden_produccion', $ordenProduccion)->exists()) {
                    return json_encode([
                        'Titulo' => 'Error',
                        'Respuesta' => "La orden de producción {$ordenProduccion} ya existe en Skala.",
                        'Tipo' => 'error',
                    ]);
                }
            }

            $usuarioCreaId = Auth::user()->id;

            // Manejo de archivo
            if ($request->hasFile('fileDato')) {
                $file = $request->file('fileDato');
                $extension = $file->getClientOriginalExtension();
                $tamañoEnBytes = $file->getSize();
                $tamañoEnMegas = $tamañoEnBytes / 1048576;
                $nombreCompletoArchivo = $file->getClientOriginalName();
                $nombreDelArchivo = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
                $nombreDelArchivo = $this->quitarAcentos($nombreDelArchivo);
                $compPic1 = str_replace(' ', '_', $nombreDelArchivo) . '-' . rand() . '_' . time() . '.' . $extension;

                // Crear registro en base de datos con lo básico
                $ordenerImportados = ordenes_produccion_radicados_adjuntos_importados::create([
                    'nombre'          => $nombreDelArchivo,
                    'id_usuario_crea' => $usuarioCreaId,
                    'created_at'      => $fechaActual,
                    'updated_at'      => $fechaActual,
                ]);

                $rutaCarpeta = '/documentos/OrdenesProduccionImports/' . 'OPI' . $ordenerImportados->id;

                // Verifica si la carpeta existe, si no, la crea
                if (!Storage::exists($rutaCarpeta)) {
                    Storage::makeDirectory($rutaCarpeta);
                }

                // Guarda el archivo en la ruta definida
                $path = $file->storeAs($rutaCarpeta, $compPic1);

                // Genera la URL del archivo
                $urlArchivo = $hostWithProtocol . '/storage/' . $path;

                // Actualizar solo una vez con URL y datos faltantes
                $ordenerImportados->update([
                    'url'       =>  $urlArchivo,
                    'extension' => strtolower($extension),
                    'tamanomb'  => round($tamañoEnMegas, 2),
                ]);
            }

            // 1. Cargar consolidados solo una vez
            $consolidados = DB::table('consolidado_vidrios')
                ->whereNull('id_orden_produccion')
                ->whereNotNull('orden_produccion')
                ->whereNotNull('id_radicado')
                ->get();

            // 2. Indexar por id_radicado
            $consolidadosPorRadicado = [];
            foreach ($consolidados as $c) {
                $consolidadosPorRadicado[$c->id_radicado][] = $c;
            }

            // 3. Procesar las órdenes nuevas

            // Procesar los datos importados
            foreach ($datos->datos_importados as $key) {
                $ordenProduccion = ordenes_produccion_radicados::create([
                    'id_radicado'           => $key->id_radicado,
                    'id_contrato'           => $key->id_contrato,
                    'id_item_radicado'      => $key->id_item_radicado,
                    'numero_estructura'     => $key->numero_estructura ?? null,
                    'orden_produccion'      => $key->orden_produccion,
                    'largo'                 => $key->largo,
                    'alto'                  => $key->alto,
                    'area'                  => $key->area,
                    'color_aluminio'        => $key->color_aluminio,
                    'ubicacion'             => $key->ubicacion,
                    'cantidad_perfiles_unit'=> $key->cantidad_perfiles_unit,
                    'cantidad_perfiles_total'=> $key->cantidad_perfiles_total,
                    'cantidad_estructuras'  => $key->cantidad_estructuras,
                    'descripcion'           => $key->descripcion,
                    'id_sistema_produccion' => $key->id_sistema_produccion,
                    'id_produccion_linea'   => $key->id_produccion_linea,
                    'estado'                => 2,
                    'actividad'             => $key->actividad,
                    'import'                => 1,
                    'id_usuario_crea'       => $usuarioCreaId,
                    'id_usuario_modifica'   => $usuarioCreaId,
                    'created_at'            => $fechaActual,
                    'updated_at'            => $fechaActual,
                ]);

                // necesito guardar un historial de cambios de la orden para eso insertar un json en la tabla ordenes_produccion_radicados_historial
                DB::table('ordenes_produccion_radicados_historial')->insert([
                    'id_orden_produccion' => $ordenProduccion->id,
                    'descripcion' => json_encode(
                        ($ordenProduccion ? $ordenProduccion->toArray() : null),
                        JSON_UNESCAPED_UNICODE
                    ),
                    'id_usuario_crea' => $usuarioCreaId,
                    'id_usuario_modifica' => $usuarioCreaId,
                    'created_at' => $fechaActual,
                    'updated_at' => $fechaActual,
                ]);
                // 4. Verificar consolidados solo del mismo radicado
                if (isset($consolidadosPorRadicado[$key->id_radicado])) {
                    foreach ($consolidadosPorRadicado[$key->id_radicado] as $consolidado) {
                        $coincidencia = false;

                        if (str_contains($ordenProduccion->orden_produccion, $consolidado->orden_produccion)) {
                            $coincidencia = true;
                        } elseif (preg_match('/\.[A-Za-z]/', $consolidado->codigo_barras)) {
                            for ($i = 1; $i <= 3; $i++) {
                                $opRecortado = substr($consolidado->orden_produccion, 0, -$i);
                                if ($opRecortado && str_contains($ordenProduccion->orden_produccion, $opRecortado)) {
                                    $coincidencia = true;
                                    break;
                                }
                            }
                        }

                        if ($coincidencia) {
                            DB::table('consolidado_vidrios')
                                ->where('id', $consolidado->id)
                                ->update([
                                    'id_orden_produccion' => $ordenProduccion->id,
                                    'id_usuario_modifica' => $usuarioCreaId,
                                    'updated_at'          => $fechaActual
                                ]);
                        }
                    }
                }



                // Verificar y crear en control_vidrio si es necesario
                $id_radicado = $key->id_radicado;
                $yaExisteVidrio = control_vidrio::where('id_radicado', $id_radicado)->exists();

                if (!$yaExisteVidrio) {
                    $controlVidrioAnterior = control_vidrio::where('estado', '!=', 0)
                        ->orderBy('id', 'desc')
                        ->first();
                    $consecutivoVidrio = $controlVidrioAnterior
                        ? ((int)$controlVidrioAnterior->consecutivo + 1)
                        : 1;
                    $consecutivoVidrio = str_pad($consecutivoVidrio, 3, "0", STR_PAD_LEFT);

                    $control_vidrio = control_vidrio::create([
                        'id_control_pintura'  => null,
                        'id_radicado'         => $id_radicado,
                        'consecutivo'         => $consecutivoVidrio,
                        'fecha'               => $fechaActual,
                        'estado'              => 1,
                        'id_usuario_crea'     => $usuarioCreaId,
                        'id_usuario_modifica' => $usuarioCreaId,
                        'created_at'          => $fechaActual,
                        'updated_at'          => $fechaActual,
                    ]);

                }

                // Actualizar o crear registro en radicaciones_pintura
                $registro = radicaciones_pintura::updateOrCreate(
                    ['id_radicado' => $key->id_radicado],
                    [
                        'import' => 1,
                        'estado' => 1,
                        'id_usuario_crea' => $usuarioCreaId,
                        'id_usuario_modifica' => $usuarioCreaId,
                        'updated_at' => $fechaActual
                    ]
                );

                // Actualizar el estado de la radicación si es necesario
                $radicacion = radicaciones::where('id', $key->id_radicado)->value('estado');

                if ($radicacion == 4) {
                    DB::table('radicaciones')
                        ->where('id', $key->id_radicado)
                        ->update([
                            'estado'              => 9,
                            'fecha_bajar_planta'  => date('Y-m-d'),
                            'id_usuario_modifica' => $usuarioCreaId,
                            'updated_at'          => $fechaActual,
                        ]);
                }

            }

            DB::commit();  // Confirmar la transacción
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Registros guardados correctamente", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();  // Revertir la transacción en caso de error
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Error al guardar los registros", "Tipo" => "error"];
        }

        return json_encode($mensaje);
    }


    public function quitarAcentos($texto) {
        $acentos = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'ñ' => 'n', 'Ñ' => 'N','#' => ''
        ];
        return strtr($texto, $acentos);
    }
    public function importarRadicaciones()
    {
        // Obtener los registros con estado = 2
        $ordenes = ordenes_produccion_radicados::where('estado', 2)->get();
        foreach ($ordenes as $orden) {
            $registro = radicaciones_pintura::updateOrCreate(
                ['id_radicado' => $orden->id_radicado],
                [
                    'import' => 1,
                    'estado' => 1,
                    'id_usuario_crea' => Auth::user()->id,
                    'id_usuario_modifica' => Auth::user()->id,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );
        }
    }
    public function ObtenerEInsertarDatosCalidad(){
            // Obtener registros donde revisado_por_calidad no es NULL ni vacío
        $ordenes = ordenes_produccion_radicados::whereNotNull('revisado_por_calidad')
        ->where('revisado_por_calidad', '!=', '')
        ->get();

        foreach ($ordenes as $orden) {
            // Verificar que revisado_por_calidad solo contenga números separados por comas
            if (preg_match('/^(\d+)(,\d+)*$/', $orden->revisado_por_calidad)) {
                // Convertir revisado_por_calidad en un array de IDs
                $idsRevisadores = explode(',', $orden->revisado_por_calidad);

                // Insertar en ordenes_produccion_calidad
                ordenes_produccion_calidad::create([
                    'id_orden_produccion' => $orden->id,
                    'fecha' => $orden->fecha_revision_calidad,
                    'ids_revisadores' => implode(',', $idsRevisadores),
                    'marca_bodega' => $orden->marca_bodega,
                    'codigo_supervisor' => $orden->codigo_supervisor_calidad,
                    'observaciones' => $orden->observaciones_calidad ?? '',
                    'ubicacion' => $orden->ubicacion_calidad ?? '',
                    'estado' => 1,
                    'id_usuario_crea' => Auth::user()->id,
                    'id_usuario_modifica' => Auth::user()->id,
                    'created_at' => date('y-m-d H:i:s'),
                    'updated_at' => date('y-m-d H:i:s'),
                ]);
            }
        }
    }
    /**
     * Motivo por el que una orden anulada no puede volver a la actividad pedida, o null si puede.
     *
     * No se reactiva en un radicado anulado, ni se devuelve a un proceso que la orden ya
     * finalizó (estado 2): con el corte terminado no vuelve a Pintura ni a Corte.
     */
    private function motivoNoReactivable($ordenProduccion, $actividadNueva, $idRadicado) {
        if (!in_array((int) $actividadNueva, [1, 2, 3, 4, 7, 8, 9, 10, 11, 12, 14, 15])) {
            return "no puede pasar de Anulado a esa actividad";
        }
        if ($idRadicado && DB::table('radicaciones')->where('id', $idRadicado)->value('estado') == 6) {
            return "su radicado está anulado";
        }
        if ($ordenProduccion->estado_despacho == 2) {
            return "ya fue despachada";
        }

        // Procesos que, finalizados, impiden volver a cada actividad
        $procesosPosteriores = [
            1 => ['pintura', 'corte', 'troquelado', 'ensamble', 'silicona', 'calidad'],
            2 => ['corte', 'troquelado', 'ensamble', 'silicona', 'calidad'],
            3 => ['troquelado', 'ensamble', 'silicona', 'calidad'],
            4 => ['ensamble', 'silicona', 'calidad'],
            7 => ['silicona'],
            9 => ['calidad'],
            8 => ['vidrio'],
        ];
        foreach ($procesosPosteriores[(int) $actividadNueva] ?? [] as $proceso) {
            if ($ordenProduccion->{"estado_$proceso"} == 2) {
                return "ya finalizó $proceso";
            }
        }
        return null;
    }
    Public function GuardarEdicionOrdenesSeleccionadas(){
        $datos = json_decode($_POST['data']);
        $ordenesPayload = $datos->ordenes ?? [$datos];
        if (!is_array($ordenesPayload) || count($ordenesPayload) == 0) {
            return json_encode([
                "Titulo" => "Error",
                "Respuesta" => "No se recibieron órdenes para actualizar.",
                "Tipo" => "error"
            ]);
        }

        $actualizadas = 0;
        $conErrores = 0;
        $rechazadas = [];
        try {
            DB::beginTransaction();
            foreach ($ordenesPayload as $item) {
                $orden = (object) $item;
                $ordenProduccion = ordenes_produccion_radicados::find($orden->id_orden ?? 0);
                if (!$ordenProduccion) {
                    $conErrores++;
                    continue;
                }

                // En Troquelado, Ensamble, Silicona y Calidad la orden solo se edita o se anula: no cambia de actividad
                if (in_array((int) $ordenProduccion->actividad, [3, 4, 7, 9])
                    && !in_array((int) ($orden->actividad ?? 0), [0, (int) $ordenProduccion->actividad])) {
                    $rechazadas[] = "OP {$ordenProduccion->orden_produccion}: en esa actividad solo se puede anular";
                    $conErrores++;
                    continue;
                }

                if ($ordenProduccion->actividad == 0 && ($orden->actividad ?? 0) != 0) {
                    $motivo = $this->motivoNoReactivable($ordenProduccion, $orden->actividad, $orden->id_radicado ?: $ordenProduccion->id_radicado);
                    if ($motivo) {
                        $rechazadas[] = "OP {$ordenProduccion->orden_produccion}: $motivo";
                        $conErrores++;
                        continue;
                    }
                }

                if($orden->id_radicado && $orden->id_radicado != 0 && $orden->id_radicado != $ordenProduccion->id_radicado) {
                    // buscar el radicado en la tabla radicaciones
                    $radicacion = radicaciones::find($orden->id_radicado);
                    if (!$radicacion) {
                        $conErrores++;
                        continue;
                    }
                    $id_contrato = $radicacion->idContrato;
                    $ordenProduccion->id_contrato = $id_contrato;
                    $ordenProduccion->id_item_radicado = null;
                }

                $actividadAnterior = $ordenProduccion->actividad;

                $ordenProduccion->id_radicado = $orden->id_radicado ?? null;
                $ordenProduccion->actividad = $orden->actividad ?? null;
                $ordenProduccion->id_sistema_produccion = $orden->sistema ?? null;
                $ordenProduccion->descripcion = $orden->descripcion ?? null;
                $ordenProduccion->numero_estructura = $orden->numero_estructura ?? null;
                $ordenProduccion->id_produccion_linea = $orden->id_linea_produccion ?? null;
                $ordenProduccion->color_aluminio = $orden->color_aluminio ?? null;
                $ordenProduccion->orden_produccion = $orden->orden_produccion ?? null;
                $ordenProduccion->cantidad_estructuras = $orden->cantidad_estructuras ?? null;
                $ordenProduccion->cantidad_perfiles_unit = $orden->cantidad_perfiles_unit ?? null;
                $ordenProduccion->cantidad_perfiles_total = $orden->cantidad_perfiles_total ?? null;
                $ordenProduccion->largo = $orden->largo ?? null;
                $ordenProduccion->alto = $orden->alto ?? null;
                $ordenProduccion->area = $orden->area ?? null;
                $ordenProduccion->id_usuario_modifica = Auth::user()->id;
                $ordenProduccion->updated_at = date('Y-m-d H:i:s');
                $ordenProduccion->save();

                $ordenProduccionActualizada = $ordenProduccion->fresh();
                DB::table('ordenes_produccion_radicados_historial')->insert([
                    'id_orden_produccion' => $ordenProduccion->id,
                    'descripcion' => json_encode(
                        ($ordenProduccionActualizada ? $ordenProduccionActualizada->toArray() : $ordenProduccion->toArray()),
                        JSON_UNESCAPED_UNICODE
                    ),
                    'id_usuario_crea' => Auth::id(),
                    'id_usuario_modifica' => Auth::id(),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                $actualizadas++;

                // Pasar la orden a Ensamble sin corte ni troquelado no crea el control de ensamble por esa vía
                if (($orden->actividad ?? null) == 4) {
                    control_ensamble::asegurarParaRadicado($ordenProduccion->id_radicado);
                }

                $id_radicado = $ordenProduccion->id_radicado;
                if ((($orden->actividad ?? null) == 0 || $actividadAnterior == 0) && $id_radicado) {
                    $procesos = ['corte', 'troquelado', 'ensamble', 'silicona', 'vidrio', 'calidad'];
                    foreach ($procesos as $proceso) {
                        $campoEstado = "estado_$proceso";
                        $tablaControl = "control_$proceso";

                        $query = DB::table('ordenes_produccion_radicados')
                            ->where('id_radicado', $id_radicado)
                            ->whereNotNull('orden_produccion')
                            ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15]);
                        if ($proceso == 'silicona') {
                            $query->where('origen', 2);
                        }
                        $estados = $query->pluck($campoEstado);
                        if ($estados->isEmpty()) {
                            DB::table($tablaControl)
                                ->where('id_radicado', $id_radicado)
                                ->update([
                                    'estado' => 3,
                                    'id_usuario_modifica' => Auth::id(),
                                    'updated_at' =>  date('y-m-d H:i:s')
                                ]);
                            continue;
                        }

                        $estados = $estados->map(fn($estado) => (int) $estado);
                        if (in_array($proceso, ['ensamble', 'silicona']) && $estados->contains(3)) {
                            $estadoControl = 4;
                        } elseif ($estados->every(fn($estado) => $estado == 2)) {
                            $estadoControl = 3;
                        } elseif ($estados->contains(1) || $estados->contains(2)) {
                            $estadoControl = 2;
                        } else {
                            $estadoControl = 1;
                        }

                        // Reactivar una orden en un control ya finalizado lo reabre En proceso, no como Creado
                        if ($estadoControl == 1 && $actividadAnterior == 0) {
                            $estadoActualControl = DB::table($tablaControl)->where('id_radicado', $id_radicado)->value('estado');
                            if ($estadoActualControl == 3) {
                                $estadoControl = 2;
                            }
                        }

                        DB::table($tablaControl)->where('id_radicado', $id_radicado)->update(['estado' => $estadoControl, 'id_usuario_modifica' => Auth::id(), 'updated_at' => date('y-m-d H:i:s')]);
                    }
                    // Anular o reactivar la orden también mueve el despacho del radicado (Despachado <-> En planta)
                    EstadoDespachoRadicado::sincronizar($id_radicado);
                }
            }
            DB::commit();
            $tipo = $conErrores > 0 ? "warning" : "success";
            $titulo = $conErrores > 0 ? "Edición parcial" : "Éxito";
            $mensajeTexto = $conErrores > 0
                ? "Se actualizaron {$actualizadas} órdenes y {$conErrores} presentaron error."
                : "Se actualizaron {$actualizadas} órdenes correctamente.";
            if (count($rechazadas) > 0) {
                $mensajeTexto .= " No se actualizaron: " . implode("; ", $rechazadas) . ".";
            }
            $mensaje = ["Titulo" => $titulo, "Respuesta" => $mensajeTexto, "Tipo" => $tipo];
        } catch (\Throwable $th) {
            DB::rollBack();
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal, conctatese con el administrador del sitema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostarResponsablesEnsamble(){
        $datos = json_decode($_POST['data']);
        $id_orden = $datos->id_orden;
        try {
            $ordenes_produccion_radicados_responsables = DB::table('ordenes_produccion_ensamble_responsables')
            ->join('users', 'users.id', '=', 'ordenes_produccion_ensamble_responsables.id_responsable')
            ->select(
                'ordenes_produccion_ensamble_responsables.id',
                'ordenes_produccion_ensamble_responsables.id_responsable',
                'users.name as nombre_responsable',
                'ordenes_produccion_ensamble_responsables.valor_liquidacion',
                'ordenes_produccion_ensamble_responsables.cantidad_unidades',
                'ordenes_produccion_ensamble_responsables.fecha_inicio',
                'ordenes_produccion_ensamble_responsables.fecha_fin',
            )
            ->where('ordenes_produccion_ensamble_responsables.id_orden_produccion', $id_orden)
            ->get()
            ->map(function ($item) use ($id_orden) {
                $item->observaciones = DB::table('ordenes_produccion_ensamble')
                    ->where('id_orden_produccion', $id_orden)
                    ->orderByDesc('id')
                    ->value('observaciones');
                return $item;
            });

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Registros encontrados",
                "Tipo" => "success",
                "ordenes_produccion_radicados_responsables" => $ordenes_produccion_radicados_responsables
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al buscar los registros",
                "Tipo" => "error",
                "ordenes_produccion_radicados_responsables" => []
            ];
        }
        return json_encode($mensaje);
    }
    public function HabilitarSolicitudMaterialEnsamble()
    {
        $datos = json_decode($_POST['data']);
        $id_orden = $datos->id_orden ?? null;

        try {
            if (empty($id_orden)) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "Debe enviar el id de la orden",
                    "Tipo" => "warning",
                ]);
            }

            $ordenProduccion = ordenes_produccion_radicados::where('id', $id_orden)->first();
            if (!$ordenProduccion) {
                return json_encode([
                    "Titulo" => "Error",
                    "Respuesta" => "No se encontró la orden de producción",
                    "Tipo" => "error",
                ]);
            }

            $ordenProduccion->estado_ensamble = 1;
            $ordenProduccion->solicitud_material = 1;
            $ordenProduccion->id_usuario_modifica = Auth::id();
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            $id_radicado = $ordenProduccion->id_radicado;
            control_ensamble::where('id_radicado', $id_radicado)
                ->where('estado', 3)
                ->update([
                    'estado' => 2,
                    'id_usuario_modifica' => Auth::id(),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se habilitó la solicitud de material correctamente",
                "Tipo" => "success",
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al habilitar la solicitud de material",
                "Tipo" => "error",
            ];
        }

        return json_encode($mensaje);
    }
    public function FinalizarSolicitudMaterialEnsamble()
    {
        $datos = json_decode($_POST['data']);
        $id_orden = $datos->id_orden ?? null;

        try {
            if (empty($id_orden)) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "Debe enviar el id de la orden",
                    "Tipo" => "warning",
                ]);
            }

            $ordenProduccion = ordenes_produccion_radicados::where('id', $id_orden)->first();
            if (!$ordenProduccion) {
                return json_encode([
                    "Titulo" => "Error",
                    "Respuesta" => "No se encontró la orden de producción",
                    "Tipo" => "error",
                ]);
            }

            $ordenProduccion->estado_ensamble = 2;
            $ordenProduccion->id_usuario_modifica = Auth::id();
            $ordenProduccion->updated_at = date('Y-m-d H:i:s');
            $ordenProduccion->save();

            $id_radicado = $ordenProduccion->id_radicado;
            $totalOrdenes = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->count();

            $totalFinalizadas = DB::table('ordenes_produccion_radicados')
                ->where('id_radicado', $id_radicado)
                ->whereNotNull('orden_produccion')
                ->where('estado_ensamble', 2)
                ->count();

            if ($totalOrdenes > 0 && $totalOrdenes == $totalFinalizadas) {
                control_ensamble::where('id_radicado', $id_radicado)
                    ->update([
                        'estado' => 2,
                        'id_usuario_modifica' => Auth::id(),
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se finalizó la orden correctamente",
                "Tipo" => "success",
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al finalizar la orden",
                "Tipo" => "error",
            ];
        }

        return json_encode($mensaje);
    }
    public function GenerarReporteOrdenesProduccion()
    {
        $datos = json_decode($_POST['data']);
        $fechaInicio = $datos->fechaInicio ?? null;
        $fechaFin = $datos->fechaFin ?? null;
        try {
            // Neceito las ordenes que se creacron en ese rango de fecha si la fecha fin viene vacia tomar la misma de inicio y traerme la siguiente informacion (consecutivo_radicado, orden_produccion, ancho, alto nombreObra, area)
            $ordenes_produccion = DB::table('ordenes_produccion_radicados')
                ->join('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'ordenes_produccion_radicados.id_contrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    'ordenes_produccion_radicados.id',
                    'ordenes_produccion_radicados.created_at',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'ordenes_produccion_radicados.orden_produccion',
                    'ordenes_produccion_radicados.largo',
                    'ordenes_produccion_radicados.alto',
                    'ordenes_produccion_radicados.color_aluminio',
                    'ordenes_produccion_radicados.descripcion',
                    'ordenes_produccion_radicados.cantidad_perfiles_total',
                    'ordenes_produccion_radicados.cantidad_estructuras',
                    'ordenes_produccion_radicados.area',
                    'obras.nombre as nombreObra',
                    'radicaciones.fecha_ok_ingenieria as fecha_ok_ingenieria',

                    DB::raw('(SELECT descripcion 
                            FROM sistemas 
                            WHERE sistemas.id = ordenes_produccion_radicados.id_sistema_produccion 
                            LIMIT 1) as sistema_descripcion')
                )
                ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                ->whereBetween('radicaciones.fecha_ok_ingenieria', [$fechaInicio . " 00:00:00", $fechaFin . " 23:59:59"])
                ->get();


            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Reporte generado correctamente", "Tipo" => "success", "ordenes_produccion" => $ordenes_produccion];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Error al generar el reporte", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function obtenerDatosInicialesOrdenesProduccion()
    {
        $municipios = [];
        $lineas = [];
        $radicados = [];
        try {
            $municipios = DB::table('municipios')
                    ->Join('departamentos', 'municipios.departamento_id', '=', 'departamentos.id_departamento')
                    ->select('municipios.id_municipio', 'municipios.municipio', 'departamentos.departamento')
                    ->get();
            $lineas = DB::table('produccion_lineas')
                    ->select('id', 'descripcion')
                    ->get();
            $radicados = DB::table('radicaciones')
                    ->Join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                    ->Join('obras', 'contratos.idObra', '=', 'obras.id')
                    ->select('radicaciones.id', 'radicaciones.consecutivo', 'obras.nombre')
                    ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Datos obtenidos correctamente", "Tipo" => "success", "municipios" => $municipios, "lineas" => $lineas, "radicados" => $radicados];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Error al obtener los datos", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    /** Filas por página cuando el navegador no pide otra cosa. */
    private const ORDENES_POR_PAGINA = 10;

    /** Techo de filas por petición: evita que un cliente pida el listado entero. */
    private const MAXIMO_ORDENES_POR_PAGINA = 200;

    /**
     * Consulta base del listado de órdenes, sin filtros ni orden.
     *
     * La comparten el listado inicial y el filtro, porque el listado inicial no es
     * más que el filtro sin criterios. Antes eran dos consultas copiadas que ya se
     * habían separado: una traía id_linea_produccion y la otra no, y una resolvía
     * los operarios con subconsultas mientras la otra usaba JOIN + GROUP BY.
     */
    private function consultaBaseOrdenesProduccion()
    {
        return DB::table('ordenes_produccion_radicados as opr')
            ->leftJoin('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
            ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
            ->join('contratos as c', 'opr.id_contrato', '=', 'c.id')
            ->join('obras as o', 'c.idObra', '=', 'o.id')
            ->join('municipios as m', 'c.idMunicipio', '=', 'm.id_municipio')
            ->leftJoin('contratos_lines as cl', 'ri.idItemContrato', '=', 'cl.id')
            ->leftJoin('produccion_lineas as prl', 'opr.id_produccion_linea', '=', 'prl.id')
            ->leftJoin('produccion_sistemas as sp', 'opr.id_sistema_produccion', '=', 'sp.id')
            ->select($this->selectColumnsBaseOrdenesProduccion())
            ->whereNotNull('opr.orden_produccion')
            ->where('opr.orden_produccion', 'not like', '%Sin Definir%');
    }

    /**
     * Devuelve una página de órdenes junto con los totales de todo el conjunto.
     *
     * El conteo y el área total se calculan en SQL sobre la consulta completa, no
     * sobre la página: el pie de la grilla y el total de área tienen que hablar de
     * todo lo que coincide, no de las diez filas que se alcanzaron a enviar.
     */
    private function paginarOrdenesProduccion($consulta, $pagina, $porPagina, bool $conObservaciones = true): array
    {
        $porPagina = max(1, min((int) $porPagina, self::MAXIMO_ORDENES_POR_PAGINA));
        $pagina = max(1, (int) $pagina);

        $totales = (clone $consulta)
            ->reorder()
            ->select([
                DB::raw('COUNT(*) as total'),
                DB::raw('COALESCE(SUM(opr.area * opr.cantidad_estructuras), 0) as area_total'),
                DB::raw('COALESCE(SUM(opr.cantidad_estructuras), 0) as cantidad_total'),
            ])
            ->first();

        $total = (int) ($totales->total ?? 0);

        // El id desempata: fecha_ok_ingenieria se repite en muchas órdenes y sin
        // un orden total MySQL puede devolver los empates en distinto orden en
        // cada consulta, lo que con OFFSET hace que una orden salga en dos
        // páginas y otra no salga en ninguna.
        $filas = $consulta
            ->orderBy('r.fecha_ok_ingenieria', 'asc')
            ->orderBy('opr.id', 'asc')
            ->forPage($pagina, $porPagina)
            ->get();

        return [
            'ordenes' => $this->enrichOrdenesProduccionWithOperarios($filas, $conObservaciones),
            'total' => $total,
            'areaTotal' => (float) ($totales->area_total ?? 0),
            'cantidadTotal' => (int) ($totales->cantidad_total ?? 0),
            'pagina' => $pagina,
            'porPagina' => $porPagina,
            'totalPaginas' => (int) ceil($total / $porPagina),
        ];
    }

    /**
     * Roles que componen cada grupo de operarios de los formularios de actividades.
     * Solo se listan usuarios activos (estado = 1).
     */
    private const ROLES_OPERARIOS = [
        'operariosCorte' => [39, 40],        // supervisor_corte, cortador
        'operariosTroquelado' => [41, 42],   // supervisor_troquelado, troquelador
        'operariosEnsamble' => [43, 44],     // supervisor_ensamble, ensamblador
        'operariosSupervisores' => [45],     // supervisor_calidad
    ];

    private function operariosPorGrupo(): array
    {
        $operarios = [];

        foreach (self::ROLES_OPERARIOS as $grupo => $roles) {
            $operarios[$grupo] = DB::table('users')
                ->select('id', 'name')
                ->where('estado', 1)
                ->whereIn('id', function ($query) use ($roles) {
                    $query->select('user_id')
                        ->from('role_user')
                        ->whereIn('role_id', $roles);
                })
                ->get();
        }

        return $operarios;
    }

    /**
     * Columnas base para listados de órdenes de producción.
     * Las agregaciones usan subconsultas para evitar JOINs que multiplican filas.
     */
    private function selectColumnsBaseOrdenesProduccion(): array
    {
        return [
            'opr.id',
            'opr.id_item_radicado',
            'opr.numero_estructura',
            'opr.orden_produccion',
            'opr.largo',
            'opr.alto',
            'opr.area',
            'opr.color_aluminio as color_aluminio_import',
            'opr.ubicacion',
            'opr.cantidad_perfiles_total as cantidad_perfiles',
            'opr.cantidad_perfiles_unit',
            'opr.cantidad_perfiles_total',
            'opr.cantidad_estructuras',
            'opr.descripcion',
            'opr.id_sistema_produccion',
            'opr.fecha_despacho',
            'opr.estado',
            'opr.actividad',
            'opr.ids_cortadores',
            'opr.valor_liquidacion_ensamble',
            'opr.origen',
            'opr.solicitud_material',
            DB::raw('CASE WHEN opr.estado_pintura = 0 THEN NULL ELSE opr.estado_pintura END as estado_pintura'),
            DB::raw('CASE WHEN opr.estado_corte = 0 THEN NULL ELSE opr.estado_corte END as estado_corte'),
            DB::raw('CASE WHEN opr.estado_troquelado = 0 THEN NULL ELSE opr.estado_troquelado END as estado_troquelado'),
            DB::raw('CASE WHEN opr.estado_ensamble = 0 THEN NULL ELSE opr.estado_ensamble END as estado_ensamble'),
            DB::raw('CASE WHEN opr.estado_liquidacion_ensamble = 0 THEN NULL ELSE opr.estado_liquidacion_ensamble END as estado_liquidacion_ensamble'),
            DB::raw('CASE WHEN opr.estado_silicona = 0 THEN NULL ELSE opr.estado_silicona END as estado_silicona'),
            DB::raw('CASE WHEN opr.estado_calidad = 0 THEN NULL ELSE opr.estado_calidad END as estado_calidad'),
            DB::raw('CASE WHEN opr.estado_despacho = 0 THEN NULL ELSE opr.estado_despacho END as estado_despacho'),
            'cl.color as color_aluminio',
            'opr.id_usuario_crea',
            DB::raw('DATE(opr.created_at) as created_at'),
            'opr.id_usuario_modifica',
            DB::raw('DATE(opr.updated_at) as updated_at'),
            'r.id as id_radicado',
            'r.consecutivo as consecutivo_radicado',
            'r.fechaCrea as fecha_radicado',
            'r.fecha_bajar_planta',
            'r.fecha_ok_ingenieria',
            'o.nombre as nombre_obra',
            'o.id as id_obra',
            'm.municipio as nombre_municipio',
            'm.id_municipio as id_municipio',
            'c.id as id_contrato',
            'opr.id_produccion_linea as id_linea_produccion',
            DB::raw('COALESCE(sp.descripcion, "Sin definir") as sistema_produccion'),
            'prl.descripcion as linea_produccion',
            DB::raw('(SELECT GROUP_CONCAT(DISTINCT opc.ids_cortadores SEPARATOR ",") FROM ordenes_produccion_corte opc WHERE opc.id_orden_produccion = opr.id) as all_cortadores'),
            DB::raw('(SELECT GROUP_CONCAT(DISTINCT opt.ids_troqueladores SEPARATOR ",") FROM ordenes_produccion_troquelado opt WHERE opt.id_orden_produccion = opr.id) as all_troqueladores'),
            DB::raw('(SELECT GROUP_CONCAT(DISTINCT ope.ids_ensambladores SEPARATOR ",") FROM ordenes_produccion_ensamble ope WHERE ope.id_orden_produccion = opr.id) as all_ensambladores'),
            DB::raw('(SELECT GROUP_CONCAT(DISTINCT opca.ids_revisadores SEPARATOR ",") FROM ordenes_produccion_calidad opca WHERE opca.id_orden_produccion = opr.id AND opca.estado = 1) as all_revisadores'),
            DB::raw('(SELECT GROUP_CONCAT(DISTINCT opd.numero_remision SEPARATOR "-") FROM ordenes_produccion_despachos opd WHERE opd.id_orden_produccion = opr.id) as all_remisiones'),
        ];
    }

    /**
     * Columnas que usa BaseOrdenesProduccionExport.
     */
    private function selectColumnsExportarOrdenesProduccion(): array
    {
        return [
            'opr.id',
            'opr.numero_estructura',
            'opr.orden_produccion',
            'opr.largo',
            'opr.alto',
            'opr.area',
            'opr.color_aluminio as color_aluminio_import',
            'opr.cantidad_estructuras',
            'opr.descripcion',
            'opr.fecha_despacho',
            'opr.ids_cortadores',
            'opr.actividad',
            'cl.color as color_aluminio',
            'r.consecutivo as consecutivo_radicado',
            'r.fecha_ok_ingenieria',
            'o.nombre as nombre_obra',
            'm.municipio as nombre_municipio',
            DB::raw('COALESCE(sp.descripcion, "Sin definir") as sistema_produccion'),
            'prl.descripcion as linea_produccion',
            DB::raw('(SELECT GROUP_CONCAT(DISTINCT opc.ids_cortadores SEPARATOR ",") FROM ordenes_produccion_corte opc WHERE opc.id_orden_produccion = opr.id) as all_cortadores'),
            DB::raw('(SELECT GROUP_CONCAT(DISTINCT ope.ids_ensambladores SEPARATOR ",") FROM ordenes_produccion_ensamble ope WHERE ope.id_orden_produccion = opr.id) as all_ensambladores'),
            DB::raw('(SELECT GROUP_CONCAT(DISTINCT opd.numero_remision SEPARATOR "-") FROM ordenes_produccion_despachos opd WHERE opd.id_orden_produccion = opr.id) as all_remisiones'),
        ];
    }

    /**
     * Enriquece órdenes con operarios y observaciones en consultas por lote (evita N+1).
     */
    private function enrichOrdenesProduccionWithOperarios($ordenes, bool $includeObservaciones = true): array
    {
        if ($ordenes->isEmpty()) {
            return [];
        }

        $allUserIds = [];
        foreach ($ordenes as $orden) {
            $cortadoresRaw = !empty($orden->all_cortadores) ? $orden->all_cortadores : ($orden->ids_cortadores ?? '');
            foreach (array_filter(explode(',', (string) $cortadoresRaw)) as $id) {
                $allUserIds[(int) $id] = true;
            }
            foreach (array_filter(explode(',', (string) ($orden->all_troqueladores ?? ''))) as $id) {
                $allUserIds[(int) $id] = true;
            }
            foreach (array_filter(explode(',', (string) ($orden->all_ensambladores ?? ''))) as $id) {
                $allUserIds[(int) $id] = true;
            }
            foreach (array_filter(explode(',', (string) ($orden->all_revisadores ?? ''))) as $id) {
                $allUserIds[(int) $id] = true;
            }
        }

        $usersById = collect();
        if (!empty($allUserIds)) {
            $usersById = DB::table('users')
                ->whereIn('id', array_keys($allUserIds))
                ->select('id', 'name')
                ->get()
                ->keyBy('id');
        }

        $observacionesByOrden = collect();
        if ($includeObservaciones) {
            $ordenIds = $ordenes->pluck('id')->all();
            $observacionesByOrden = DB::table('ordenes_produccion_ensamble as ope')
                ->join(DB::raw('(SELECT id_orden_produccion, MAX(id) as max_id FROM ordenes_produccion_ensamble GROUP BY id_orden_produccion) as last_ope'), function ($join) {
                    $join->on('ope.id_orden_produccion', '=', 'last_ope.id_orden_produccion')
                        ->on('ope.id', '=', 'last_ope.max_id');
                })
                ->whereIn('ope.id_orden_produccion', $ordenIds)
                ->pluck('ope.observaciones', 'ope.id_orden_produccion');
        }

        $mapUsers = function (array $ids) use ($usersById): array {
            $result = [];
            foreach ($ids as $id) {
                $user = $usersById->get($id);
                if ($user) {
                    $result[] = (object) ['id' => $user->id, 'name' => $user->name];
                }
            }
            return $result;
        };

        return $ordenes->map(function ($orden) use ($mapUsers, $observacionesByOrden, $includeObservaciones) {
            $cortadoresRaw = !empty($orden->all_cortadores) ? $orden->all_cortadores : ($orden->ids_cortadores ?? '');
            $idsCortadores = array_values(array_unique(array_filter(array_map('intval', explode(',', (string) $cortadoresRaw)))));
            $idsTroqueladores = array_values(array_unique(array_filter(array_map('intval', explode(',', (string) ($orden->all_troqueladores ?? ''))))));
            $idsEnsambladores = array_values(array_unique(array_filter(array_map('intval', explode(',', (string) ($orden->all_ensambladores ?? ''))))));
            $idsRevisadores = array_values(array_unique(array_filter(array_map('intval', explode(',', (string) ($orden->all_revisadores ?? ''))))));

            $ordenArray = (array) $orden;
            $ordenArray['editar_actividad'] = false;
            $ordenArray['cortadores'] = $mapUsers($idsCortadores);
            $ordenArray['troqueladores'] = $mapUsers($idsTroqueladores);
            $ordenArray['ensambladores'] = $mapUsers($idsEnsambladores);
            $ordenArray['revisadores'] = $mapUsers($idsRevisadores);
            if ($includeObservaciones) {
                $ordenArray['observaciones'] = $observacionesByOrden->get($orden->id);
            }

            return $ordenArray;
        })->all();
    }
}
