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

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BaseOrdenesProduccionController extends Controller {
    public function index() {
        return view('base_ordenes_produccion.index');
    }

    public function ListarBaseOrdenesProduccion() {
        try {
            $ordenesProduccion = DB::table('ordenes_produccion_radicados as opr')
                ->join('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
                ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
                ->join('contratos as c', 'opr.id_contrato', '=', 'c.id')
                ->join('obras as o', 'c.idObra', '=', 'o.id')
                ->join('municipios as m', 'c.idMunicipio', '=', 'm.id_municipio')
                ->join('contratos_lines as cl', 'ri.idItemContrato', '=', 'cl.id')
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
                    DB::raw('COALESCE(sp.descripcion, "Sin definir") as sistema_produccion'),
                    'prl.descripcion as linea_produccion',
                    DB::raw('GROUP_CONCAT(DISTINCT opc.ids_cortadores SEPARATOR ",") as all_cortadores'),
                    DB::raw('GROUP_CONCAT(DISTINCT opt.ids_troqueladores SEPARATOR ",") as all_troqueladores'),
                    DB::raw('GROUP_CONCAT(DISTINCT ope.ids_ensambladores SEPARATOR ",") as all_ensambladores'),
                    DB::raw('GROUP_CONCAT(DISTINCT opd.numero_remision SEPARATOR "-") as all_remisiones')
                ])
                // ->where('opr.estado', '!=', 1)
                // ->where('opr.estado', '!=', 3)
                ->where('opr.estado', 2)
                ->whereNotNull('opr.orden_produccion')
                ->groupBy('opr.id') // Agrupamos por el id de la orden para evitar duplicados
                ->orderBy('r.fecha_ok_ingenieria', 'asc')
                ->get()
                ->map(function ($orden) {
                    // Convertimos all_cortadores, all_troqueladores y all_ensambladores en arrays y eliminamos duplicados
                    $idsCortadores = array_unique(explode(',', $orden->all_cortadores ?? ''));
                    $idsTroqueladores = array_unique(explode(',', $orden->all_troqueladores ?? ''));
                    // $idsEnsambladores = array_unique(explode(',', $orden->all_ensambladores));
                    $idsEnsambladores = array_unique(explode(',', $orden->all_ensambladores ?? ''));

                    // Consultamos la información de los cortadores
                    $cortadores = DB::table('users')
                        ->whereIn('id', $idsCortadores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();

                    // Consultamos la información de los troqueladores
                    $troqueladores = DB::table('users')
                        ->whereIn('id', $idsTroqueladores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();

                    // Consultamos la información de los ensambladores
                    $ensambladores = DB::table('users')
                        ->whereIn('id', $idsEnsambladores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();

                    // Convertimos $orden a un array y agregamos los arrays de cortadores, troqueladores y ensambladores
                    $ordenArray = (array) $orden;
                    $ordenArray['cortadores'] = $cortadores;
                    $ordenArray['troqueladores'] = $troqueladores;
                    $ordenArray['ensambladores'] = $ensambladores;

                    return $ordenArray;
                })
                ->toArray();


            // dd($ordenesProduccion[0]);

            $cantidadTotalOrdenesProduccion = DB::table('ordenes_produccion_radicados as opr')
                                                // ->where('opr.estado', '!=', 1)
                                                // ->where('opr.estado', '!=', 3)
                                                ->where('opr.estado', 2)
                                                ->count();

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

            $operariosTroquelado = DB::table('users')
                    ->select('id', 'name')
                    ->whereIn('id', function($query) {
                        $query->select('user_id')
                            ->from('role_user')
                            ->where('role_id', 41);
                    })
                    ->orWhereIn('id', function($query) {
                        $query->select('user_id')
                            ->from('role_user')
                            ->where('role_id', 42);
                    })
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

            $operariosSupervisores = DB::table('users')
                    ->select('id', 'name')
                    ->whereIn('id', function($query) {
                        $query->select('user_id')
                            ->from('role_user')
                            ->where('role_id', 45);
                    })->get();
            
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "base_ordenes_produccion"=>$ordenesProduccion,
                "cantidadTotalOrdenesProduccion"=>$cantidadTotalOrdenesProduccion,
                "operariosCorte"=>$operariosCorte,
                "operariosTroquelado"=>$operariosTroquelado,
                "operariosEnsamble"=>$operariosEnsamble,
                "operariosSupervisores"=>$operariosSupervisores
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al listar la informaci&oacuten",
                "Tipo"=>"error"];

            dd($th);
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
    public function GuardarDetalleCorte() {
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try{         

            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
            $cantidadPerfilesOrden = $ordenProduccion->cantidad_perfiles_total;
            $cantidadPerfilesTerminados = ordenes_produccion_corte::where('id_orden_produccion', $datos->idOrdenProduccion)->where('estado', 1)->sum('cantidad_perfiles');
            $cantidadPerfiles = $datos->numeroPerfiles + $cantidadPerfilesTerminados;

            if ($cantidadPerfiles > $cantidadPerfilesOrden) {
                $mensaje = ["Titulo"=>"Alerta","Respuesta"=>"La cantidad de perfiles ingresada supera la cantidad total de perfiles de la orden de producción","Tipo"=>"warning"]; 
                return json_encode($mensaje);
            }

            $cortadores = implode(',', $datos->idsCortadores);
            $registroCorte = ordenes_produccion_corte::create([              
                'id_orden_produccion' => $datos->idOrdenProduccion,
                'fecha_inicio' => $datos->fechaInicio,
                'fecha_fin' => $datos->fechaFin,
                'total_dias' => $datos->cantidadDias,
                'total_cortes' => $datos->totalCortes,
                'cantidad_perfiles' => $datos->numeroPerfiles,
                'ids_cortadores' => $cortadores,
                'observaciones' => $datos->observaciones,
                'estado'=> 1,
                'id_usuario_crea'=> $idUsuarioCrea,
                'created_at'=> $created_at,
                'id_usuario_modifica'=> $idUsuarioCrea,
                'updated_at'=> $created_at,
            ]);          

            $ordenProduccion->estado_corte = 1;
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
    public function ActualizarDetalleCorte() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try {

            $cortadores = implode(',', $datos->idsCortadores);
            $registro = ordenes_produccion_corte::where('id', $datos->id)->first();

            $idOrden = $registro->id_orden_produccion;
            $cantidadDisponible = ordenes_produccion_radicados::where('id', $idOrden)->first()->cantidad_perfiles_total;
            $sumaCantidadInicial = ordenes_produccion_corte::where('id_orden_produccion', $idOrden)->where('id', '!=', $datos->id)->where('estado', 1)->sum('cantidad_perfiles');
            $sumaCantidad = $sumaCantidadInicial + $datos->numeroPerfiles; // suma de la cantidad de barras de los detalles de pintura anteriores + la cantidad de barras del detalle actual

            if ($cantidadDisponible < $sumaCantidad) {
                $mensaje = [
                    "Titulo"=>"Alerta",
                    "Respuesta"=>"La cantidad ingresada supera la cantidad disponible",
                    "Tipo"=>"warning"];
                return json_encode($mensaje);
            }


            $registro->fecha_inicio = $datos->fechaInicio;
            $registro->fecha_fin = $datos->fechaFin;
            $registro->total_dias = $datos->cantidadDias;
            $registro->total_cortes = $datos->totalCortes;
            $registro->cantidad_perfiles = $datos->numeroPerfiles;
            $registro->observaciones = $datos->observaciones;
            $registro->ids_cortadores = $cortadores;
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
    } 

    // finalizarEstadoCorte
    public function FinalizarCorte() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {

            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id)->first();
            $ordenProduccion->estado_corte = 2;
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $fechaCrea;
            $ordenProduccion->save();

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
    } 

    // finalizarEstadoTroquelado
    public function FinalizarTroquelado() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {
            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id)->first();
            $ordenProduccion->estado_troquelado = 2;
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $fechaCrea;
            $ordenProduccion->save();

            $estado_troquelado = $ordenProduccion->estado_troquelado;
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
                $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
                $ordenProduccion->estado_ensamble = 1;
                $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                $ordenProduccion->updated_at = $created_at;
                $ordenProduccion->save();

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
                    $ordenProduccion = ordenes_produccion_radicados::where('id', $orden->id)->first();
                    $ordenProduccion->estado_ensamble = 1;
                    $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                    $ordenProduccion->updated_at = $created_at;
                    $ordenProduccion->save();

                    $registroEnsamble->identificadorLista = $numeroRandom;
                    $todosDetalllesOrdenesGuardados[] = $registroEnsamble;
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
                $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
                $ordenProduccion->updated_at = $fechaCrea;
                $ordenProduccion->save();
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
            
            if ($cantidadDisponible < $datos->cantidad) {
                $mensaje = [
                    "Titulo"=>"Alerta",
                    "Respuesta"=>"La cantidad ingresada supera la cantidad disponible",
                    "Tipo"=>"warning"];
                return json_encode($mensaje);
            }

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
        try {

            $detallePintura = radicaciones_pintura_detalles::find($datos->id);

            $idOrden = $detallePintura->id_radicado_pintura; // id de la orden de pintura, se extrae de la busqueda 
            $cantidadDisponible = radicaciones_pintura::where('id', $idOrden)->first()->cantidad_barras; // cantidad disponible de barras
            $sumaCantidadInicial = radicaciones_pintura_detalles::where('id_radicado_pintura', $idOrden)->where('id', '!=', $datos->id)->where('estado', 1)->sum('cantidad'); // suma de la cantidad de barras de los detalles de pintura anteriores
            $sumaCantidad = $sumaCantidadInicial + $datos->cantidad; // suma de la cantidad de barras de los detalles de pintura anteriores + la cantidad de barras del detalle actual

            if ($cantidadDisponible < $sumaCantidad) {
                $mensaje = [
                    "Titulo"=>"Alerta",
                    "Respuesta"=>"La cantidad ingresada supera la cantidad disponible",
                    "Tipo"=>"warning"];
                return json_encode($mensaje);
            }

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
            $radicadoPintura->estado = 2;
            $radicadoPintura->updated_at = $fechaCrea;
            $radicadoPintura->id_usuario_modifica = $idUsuarioCrea;
            $radicadoPintura->save();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Orden de pintura finalizada correctamente",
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
    } 

    // finalizarEstadoCorte
    public function FinalizarSilicona() {
        $datos = json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $fechaCrea = date('Y-m-d H:i:s');
        try {

            $ordenProduccion = ordenes_produccion_radicados::where('id', $datos->id)->first();
            $ordenProduccion->estado_silicona = 2;
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $fechaCrea;
            $ordenProduccion->save();

            $estado_silicona = $ordenProduccion->estado_silicona;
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


    // ! CALIDAD 
    public function MostrarCalidad() {
        $datos = json_decode($_POST['data']);
        try {
            $calidad = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroCalidad"=>$calidad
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
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroDespacho"=>$registroDespacho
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
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $created_at;
            $ordenProduccion->save();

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
            $ordenProduccion->id_usuario_modifica = $idUsuarioCrea;
            $ordenProduccion->updated_at = $fechaCrea;
            $ordenProduccion->save();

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
            $ordenesProduccion = DB::table('ordenes_produccion_radicados as opr')
                ->join('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
                ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
                ->join('contratos as c', 'opr.id_contrato', '=', 'c.id')
                ->join('obras as o', 'c.idObra', '=', 'o.id')
                ->join('municipios as m', 'c.idMunicipio', '=', 'm.id_municipio')
                ->join('contratos_lines as cl', 'ri.idItemContrato', '=', 'cl.id')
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
                    'm.municipio as nombre_municipio',
                    DB::raw('COALESCE(sp.descripcion, "Sin definir") as sistema_produccion'),
                    'prl.descripcion as linea_produccion',
                    DB::raw('GROUP_CONCAT(DISTINCT opc.ids_cortadores SEPARATOR ",") as all_cortadores'),
                    DB::raw('GROUP_CONCAT(DISTINCT opt.ids_troqueladores SEPARATOR ",") as all_troqueladores'),
                    DB::raw('GROUP_CONCAT(DISTINCT ope.ids_ensambladores SEPARATOR ",") as all_ensambladores'),
                    DB::raw('GROUP_CONCAT(DISTINCT opd.numero_remision SEPARATOR "-") as all_remisiones')
                ])
                ->whereNotNull('opr.orden_produccion')
                ->orderBy('r.fecha_ok_ingenieria', 'desc')
                ->groupBy('opr.id', 'ri.id', 'r.id', 'c.id', 'o.id', 'm.id_municipio', 'cl.id', 'prl.id', 'sp.id');
            
            $consecutivoRadicado = $datos->codigoRadicado; // Ejemplo de valor para consecutivo
            $ordenProduccion = $datos->numeroOrden; // Ejemplo de valor para orden_produccion
            
            if ($consecutivoRadicado || $ordenProduccion) {
                // dd("entro");
                $ordenesProduccion = $ordenesProduccion->when($consecutivoRadicado, function ($query, $consecutivoRadicado) {
                    return $query->where('r.consecutivo', 'like', "%$consecutivoRadicado%");
                })->when($ordenProduccion, function ($query, $ordenProduccion) {
                    return $query->where('opr.orden_produccion', 'like', "%$ordenProduccion%");
                })->get()->map(function ($orden) {
                    // Convertimos all_cortadores, all_troqueladores y all_ensambladores en arrays y eliminamos duplicados
                    $idsCortadores = array_unique(explode(',', $orden->all_cortadores));
                    $idsTroqueladores = array_unique(explode(',', $orden->all_troqueladores));
                    $idsEnsambladores = array_unique(explode(',', $orden->all_ensambladores));
            
                    // Consultamos la información de los cortadores
                    $cortadores = DB::table('users')
                        ->whereIn('id', $idsCortadores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();
            
                    // Consultamos la información de los troqueladores
                    $troqueladores = DB::table('users')
                        ->whereIn('id', $idsTroqueladores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();
            
                    // Consultamos la información de los ensambladores
                    $ensambladores = DB::table('users')
                        ->whereIn('id', $idsEnsambladores)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();
            
                    // Convertimos $orden a un array y agregamos los arrays de cortadores, troqueladores y ensambladores
                    $ordenArray = (array) $orden;
                    $ordenArray['cortadores'] = $cortadores;
                    $ordenArray['troqueladores'] = $troqueladores;
                    $ordenArray['ensambladores'] = $ensambladores;
            
                    return $ordenArray;
                })->toArray();
            }

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registros encontrados",
                "Tipo"=>"success",
                "ordenesProduccion"=>$ordenesProduccion
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al buscar los registros",
                "Tipo"=>"error"];
            dd($th);
        }

        return json_encode($mensaje);
    }

    // ObtenerInformacionRadicadosPorLineaProduccion
    public function ObtenerInformacionContratosPorLineaProduccion() {

        try {

            $data = DB::table('ordenes_produccion_radicados')
                ->join('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->join('produccion_lineas', 'ordenes_produccion_radicados.id_produccion_linea', '=', 'produccion_lineas.id')
                ->select(
                    'contratos.id as contrato_id',
                    'contratos.radicado as codigo_obra',
                    'obras.nombre as obra_nombre',
                    'produccion_lineas.descripcion as linea_produccion',
                    DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total_area'),
                    DB::raw('SUM(ordenes_produccion_radicados.cantidad_estructuras) as total_cant')
                )
                ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                ->groupBy('contratos.id', 'obras.nombre', 'produccion_lineas.descripcion')
                ->orderBy('contratos.id')
                ->get();

            $result = collect($data)->groupBy('contrato_id')->map(function ($items, $key) {
                return [
                    'obra' => $items->first()->obra_nombre,
                    'id_contrato' => $key,
                    'codigo_obra' => $items->first()->codigo_obra,
                    'total_area' => $items->sum('total_area'),
                    'total_cant' => $items->sum('total_cant'),
                    'detalles' => $items->map(function ($item) {
                        return [
                            'linea' => $item->linea_produccion,
                            'm2' => $item->total_area,
                            'cantidad' => $item->total_cant,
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

    public function ObtenerInformacionSistemasPorLineaProduccion() {

        try {
            $data = DB::table('ordenes_produccion_radicados')
                ->join('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                ->join('produccion_lineas', 'ordenes_produccion_radicados.id_produccion_linea', '=', 'produccion_lineas.id')
                ->select(
                    'produccion_sistemas.id as produccion_sistema_id',
                    'produccion_sistemas.descripcion as produccion_sistema',
                    'produccion_lineas.descripcion as linea_produccion',
                    DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total_area'),
                    DB::raw('SUM(ordenes_produccion_radicados.cantidad_estructuras) as total_cant')
                )
                ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                ->groupBy('produccion_sistemas.id', 'produccion_sistemas.descripcion', 'produccion_lineas.descripcion')
                ->orderBy('produccion_sistemas.id')
                ->get();

            $result = collect($data)->groupBy('produccion_sistema_id')->map(function ($items, $key) {
                return [
                    'sistema' => $items->first()->produccion_sistema,
                    'id_sistema' => $key,
                    'total_area' => $items->sum('total_area'),
                    'total_cant' => $items->sum('total_cant'),
                    'detalles' => $items->map(function ($item) {
                        return [
                            'linea' => $item->linea_produccion,
                            'm2' => $item->total_area,
                            'cantidad' => $item->total_cant,
                        ];
                    })->values()
                ];
            })->values();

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

        try {
            $data = DB::table('ordenes_produccion_radicados')
                    ->join('produccion_lineas', 'ordenes_produccion_radicados.id_produccion_linea', '=', 'produccion_lineas.id')
                    ->select(
                        'produccion_lineas.id as produccion_linea_id',
                        'produccion_lineas.descripcion as linea_produccion',
                        DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total_area'),
                        DB::raw('SUM(ordenes_produccion_radicados.cantidad_estructuras) as total_cant')
                    )
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->groupBy('produccion_lineas.id', 'produccion_lineas.descripcion')
                    ->orderBy('produccion_lineas.id')
                    ->get();

                $result = collect($data)->map(function ($item) {
                    return [
                        'linea' => $item->linea_produccion,
                        'total_area' => $item->total_area,
                        'total_cant' => $item->total_cant,
                    ];
                });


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
        $reporteSemanalOpe = [];
        $resultado = [];
        $totalGeneral = 0;
        try {
            // $actividades = [
            //     'estado_pintura' => 'Pintura',
            //     'estado_corte' => 'Corte',
            //     'estado_troquelado' => 'Troquelado',
            //     'estado_ensamble' => 'Ensamble',
            //     'estado_silicona' => 'Silicona'
            // ];
            // foreach ($actividades as $actividad => $nombreActividad) {
            //     $datos = DB::table('ordenes_produccion_radicados')
            //             ->join('contratos', 'ordenes_produccion_radicados.id_contrato', '=', 'contratos.id')
            //             ->join('obras', 'contratos.idObra', '=', 'obras.id')
            //             ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
            //             ->whereIn('ordenes_produccion_radicados.estado', [2, 3])
            //             ->where("ordenes_produccion_radicados.$actividad", [1, 2])  // Buscar estado 1 o 2
            //             ->whereIn('ordenes_produccion_radicados.id', [10577,10578,10593])
            //             ->select(
            //                 'obras.nombre as nombre_obra',
            //                 DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total'),
            //                 DB::raw('COALESCE(produccion_sistemas.id, 1) as id_sistema'),
            //                 DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as nombre_sistema')
            //             )
            //             ->groupBy('obras.nombre', 'produccion_sistemas.id', 'produccion_sistemas.descripcion')
            //             ->get();

            //     // Estructurar los datos por actividad
            //     $actividadResultado = [
            //         'nombre_actividad' => $nombreActividad, // Usar el nombre amigable
            //         'total' => $datos->sum('total'),
            //         'obras' => $datos->groupBy('nombre_obra')->map(function ($obraDatos, $nombreObra) {
            //             return [
            //                 'nombre_obra' => $nombreObra,
            //                 'total' => $obraDatos->sum('total'),
            //                 'sistemas' => $obraDatos->groupBy('nombre_sistema')->map(function ($sistemaDatos, $nombreSistema) {
            //                     return [
            //                         'nombre_sistema' => $nombreSistema,
            //                         'total' => $sistemaDatos->sum('total')
            //                     ];
            //                 })->values()->all()
            //             ];
            //         })->values()->all()
            //     ];
            //     // Sumar el total de la actividad al total global
            //     $totalGeneral += $actividadResultado['total'];
            //     $resultado[] = $actividadResultado;
            // }
            // $actividades = [
            //     'estado_pintura' => 'Pintura',
            //     'estado_corte' => 'Corte',
            //     'estado_troquelado' => 'Troquelado',
            //     'estado_ensamble' => 'Ensamble',
            //     'estado_silicona' => 'Silicona'
            // ];

            // // Variable para el total global
            // $totalGeneral = 0;
            // $resultado = [];
            // $registrosProcesados = [];  // Para llevar un control de los registros procesados

            // foreach ($actividades as $actividad => $nombreActividad) {
            //     // Crear la consulta base
            //     $query = DB::table('ordenes_produccion_radicados')
            //         ->join('contratos', 'ordenes_produccion_radicados.id_contrato', '=', 'contratos.id')
            //         ->join('obras', 'contratos.idObra', '=', 'obras.id')
            //         ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
            //         ->where('ordenes_produccion_radicados.estado', '=', 2) // Buscar estado 2
            //         ->whereIn("ordenes_produccion_radicados.$actividad", [1, 2]) // Buscar estado 1 o 2
            //         ->select(
            //             'ordenes_produccion_radicados.id as id_orden',
            //             'obras.nombre as nombre_obra',
            //             'obras.id as id_obra',
            //             DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total'),
            //             DB::raw('COALESCE(produccion_sistemas.id, 1) as id_sistema'),
            //             DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as nombre_sistema')
            //         )
            //         ->groupBy(
            //             'ordenes_produccion_radicados.id',
            //             'obras.nombre',
            //             'obras.id',
            //             'produccion_sistemas.id',
            //             'produccion_sistemas.descripcion'
            //         );

            //     // Aplicar condiciones adicionales si no es "estado_silicona"
            //     if ($actividad != 'estado_silicona') {
            //         $query->where("ordenes_produccion_radicados.estado_calidad", null)
            //             ->where("ordenes_produccion_radicados.estado_despacho", null);
            //     }

            //     // Ejecutar la consulta y obtener los datos
            //     $datos = $query->get();

            //     // Estructurar los datos por actividad
            //     $actividadResultado = [
            //         'nombre_actividad' => $nombreActividad,
            //         'total' => 0,
            //         'obras' => [], // Inicializar las obras como un array de objetos
            //         'ids_ordenes' => [] // Inicializar el array de IDs de las órdenes
            //     ];

            //     // Procesar cada registro de datos
            //     foreach ($datos as $registro) {
            //         if ($registro->total > 0) {
            //             // Verificar si el registro ya fue procesado en alguna actividad
            //             if (!isset($registrosProcesados[$registro->id_orden])) {
            //                 $registrosProcesados[$registro->id_orden] = true;

            //                 // Buscar si la obra ya existe en el array de obras
            //                 $obra = collect($actividadResultado['obras'])->firstWhere('id_obra', $registro->id_obra);

            //                 // Si la obra no existe, crearla
            //                 if (!$obra) {
            //                     $actividadResultado['obras'][] = (object) [
            //                         'id_obra' => $registro->id_obra,
            //                         'nombre_obra' => $registro->nombre_obra,
            //                         'total' => 0,
            //                         'sistemas' => [] // Inicializar los sistemas como un array de objetos
            //                     ];
            //                     // Obtenemos la referencia de la obra recién agregada
            //                     $obra = end($actividadResultado['obras']);
            //                 }

            //                 // Sumar al total de la obra
            //                 $obra->total += $registro->total;

            //                 // Sumar al total global de la actividad
            //                 $actividadResultado['total'] += $registro->total;

            //                 // Agregar los sistemas dentro de cada obra
            //                 $sistema = collect($obra->sistemas)->firstWhere('id_sistema', $registro->id_sistema);

            //                 if (!$sistema) {
            //                     $obra->sistemas[] = (object) [
            //                         'id_sistema' => $registro->id_sistema,
            //                         'nombre_sistema' => $registro->nombre_sistema,
            //                         'total' => $registro->total
            //                     ];
            //                 } else {
            //                     // Si el sistema ya existe, sumamos al total del sistema
            //                     $sistema->total += $registro->total;
            //                 }

            //                 // Agregar el ID de la orden al array de IDs de la actividad
            //                 $actividadResultado['ids_ordenes'][] = $registro->id_orden;
            //             }
            //         }
            //     }
            //     // Sumar el total de la actividad al total general
            //     $totalGeneral += $actividadResultado['total'];

            //     // Agregar el resultado de la actividad
            //     $resultado[] = $actividadResultado;
            // }
            $actividades = [
                'estado_pintura' => 'Pintura',
                'estado_corte' => 'Corte',
                'estado_troquelado' => 'Troquelado',
                'estado_ensamble' => 'Ensamble',
                'estado_silicona' => 'Silicona'
            ];
            
            // Variable para el total global
            $totalGeneral = 0;
            $resultado = [];
            $registrosProcesados = [];  // Para llevar un control de los registros procesados
            
            foreach ($actividades as $actividad => $nombreActividad) {
                // Crear la consulta base
                $query = DB::table('ordenes_produccion_radicados')
                    ->join('contratos', 'ordenes_produccion_radicados.id_contrato', '=', 'contratos.id')
                    ->join('obras', 'contratos.idObra', '=', 'obras.id')
                    ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                    ->where('ordenes_produccion_radicados.estado', '=', 2) // Buscar estado 2
                    ->whereIn("ordenes_produccion_radicados.$actividad", [1, 2]) // Buscar estado 1 o 2
                    ->select(
                        'ordenes_produccion_radicados.id as id_orden',
                        'obras.nombre as nombre_obra',
                        'obras.id as id_obra',
                        DB::raw('SUM(ordenes_produccion_radicados.area * ordenes_produccion_radicados.cantidad_estructuras) as total'),
                        DB::raw('COALESCE(produccion_sistemas.id, 1) as id_sistema'),
                        DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as nombre_sistema')
                    )
                    ->groupBy(
                        'ordenes_produccion_radicados.id',
                        'obras.nombre',
                        'obras.id',
                        'produccion_sistemas.id',
                        'produccion_sistemas.descripcion'
                    );
            
                // Aplicar condiciones adicionales específicas para cada actividad
                switch ($actividad) {
                    case 'estado_pintura':
                        $query->whereNull('ordenes_produccion_radicados.estado_corte')
                              ->whereNull('ordenes_produccion_radicados.estado_troquelado')
                              ->whereNull('ordenes_produccion_radicados.estado_ensamble')
                              ->whereNull('ordenes_produccion_radicados.estado_calidad')
                              ->whereNull('ordenes_produccion_radicados.estado_despacho')
                              ->whereNull('ordenes_produccion_radicados.estado_silicona');
                        break;
                    case 'estado_corte':
                        $query->whereNull('ordenes_produccion_radicados.estado_troquelado')
                              ->whereNull('ordenes_produccion_radicados.estado_ensamble')
                              ->whereNull('ordenes_produccion_radicados.estado_calidad')
                              ->whereNull('ordenes_produccion_radicados.estado_despacho')
                              ->whereNull('ordenes_produccion_radicados.estado_silicona');
                        break;
                    case 'estado_troquelado':
                        $query->whereNull('ordenes_produccion_radicados.estado_ensamble')
                              ->whereNull('ordenes_produccion_radicados.estado_calidad')
                              ->whereNull('ordenes_produccion_radicados.estado_despacho')
                              ->whereNull('ordenes_produccion_radicados.estado_silicona');
                        break;
                    case 'estado_ensamble':
                        $query->whereNull('ordenes_produccion_radicados.estado_calidad')
                              ->whereNull('ordenes_produccion_radicados.estado_despacho')
                              ->whereNull('ordenes_produccion_radicados.estado_silicona');
                        break;
                    case 'estado_silicona':
                        // No necesitas aplicar más condiciones, ya que silicona es una actividad final.
                        break;
                }
            
                // Ejecutar la consulta y obtener los datos
                $datos = $query->get();
            
                // Estructurar los datos por actividad
                $actividadResultado = [
                    'nombre_actividad' => $nombreActividad,
                    'total' => 0,
                    'obras' => [], // Inicializar las obras como un array de objetos
                    'ids_ordenes' => [] // Inicializar el array de IDs de las órdenes
                ];
            
                // Procesar cada registro de datos
                foreach ($datos as $registro) {
                    if ($registro->total > 0) {
                        // Verificar si el registro ya fue procesado en alguna actividad
                        if (!isset($registrosProcesados[$registro->id_orden])) {
                            $registrosProcesados[$registro->id_orden] = true;
            
                            // Buscar si la obra ya existe en el array de obras
                            $obra = collect($actividadResultado['obras'])->firstWhere('id_obra', $registro->id_obra);
            
                            // Si la obra no existe, crearla
                            if (!$obra) {
                                $actividadResultado['obras'][] = (object) [
                                    'id_obra' => $registro->id_obra,
                                    'nombre_obra' => $registro->nombre_obra,
                                    'total' => 0,
                                    'sistemas' => [] // Inicializar los sistemas como un array de objetos
                                ];
                                // Obtenemos la referencia de la obra recién agregada
                                $obra = end($actividadResultado['obras']);
                            }
            
                            // Sumar al total de la obra
                            $obra->total += $registro->total;
            
                            // Sumar al total global de la actividad
                            $actividadResultado['total'] += $registro->total;
            
                            // Agregar los sistemas dentro de cada obra
                            $sistema = collect($obra->sistemas)->firstWhere('id_sistema', $registro->id_sistema);
            
                            if (!$sistema) {
                                $obra->sistemas[] = (object) [
                                    'id_sistema' => $registro->id_sistema,
                                    'nombre_sistema' => $registro->nombre_sistema,
                                    'total' => $registro->total
                                ];
                            } else {
                                // Si el sistema ya existe, sumamos al total del sistema
                                $sistema->total += $registro->total;
                            }
            
                            // Agregar el ID de la orden al array de IDs de la actividad
                            $actividadResultado['ids_ordenes'][] = $registro->id_orden;
                        }
                    }
                }
                // Sumar el total de la actividad al total general
                $totalGeneral += $actividadResultado['total'];
            
                // Agregar el resultado de la actividad
                $resultado[] = $actividadResultado;
            }
            


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Registros encontrados","Tipo"=>"success","reporteSemanalOpe"=>$resultado, "totalGeneral"=>$totalGeneral];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Error al buscar los registros","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
}
