<?php

namespace App\Http\Controllers;

use App\Models\ordenes_produccion_radicados;
use App\Models\ordenes_produccion_pintura;
use App\Models\ordenes_produccion_corte;
use App\Models\ordenes_produccion_troquelado;
use App\Models\ordenes_produccion_ensamble;
use App\Models\radicaciones_items;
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
            ->leftJoin('ordenes_produccion_pintura as opp', 'opr.id', '=', 'opp.id_orden_produccion')
            ->leftJoin('ordenes_produccion_corte as opc', 'opr.id', '=', 'opc.id_orden_produccion')
            ->leftJoin('ordenes_produccion_troquelado as opt', 'opr.id', '=', 'opt.id_orden_produccion')
            ->leftJoin('ordenes_produccion_ensamble as ope', 'opr.id', '=', 'ope.id_orden_produccion')
            ->select([   
                'opr.id',
                'opr.id_item_radicado',
                'opr.numero_estructura',
                'opr.orden_produccion',
                'opr.largo',
                'opr.alto',
                'opr.area',
                'opr.ubicacion',
                'opr.cantidad_perfiles_total as cantidad_perfiles',
                'opr.cantidad_estructuras', 
                'opr.descripcion',
                'opr.id_sistema_produccion',
                'opr.estado',
                'cl.color as color_aluminio',
                'opr.id_usuario_crea',
                DB::raw('DATE(opr.created_at) as created_at'),
                'opr.id_usuario_modifica',
                DB::raw('DATE(opr.updated_at) as updated_at'),
                'r.id as id_radicado',
                'r.consecutivo as consecutivo_radicado',
                'r.fechaCrea as fecha_radicado',
                'o.nombre as nombre_obra',
                'm.municipio as nombre_municipio',
                DB::raw('COALESCE(sp.descripcion, "Sin definir") as sistema_produccion'),
                'opp.estado as estado_pintura',
                'opc.estado as estado_corte',
                'opt.estado as estado_troquelado',
                'ope.estado as estado_ensamble',
                'prl.descripcion as linea_produccion'
            ])
            ->where('opr.estado', '!=', 1)
            ->whereNotNull('opr.orden_produccion')
            ->orderBy('opr.updated_at', 'desc')
            ->get()
            ->map(function ($orden) {
                return (array) $orden;
            })
            ->toArray(); 

            $cantidadTotalOrdenesProduccion = DB::table('ordenes_produccion_radicados as opr')->where('opr.estado', '!=', 1)->count();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "base_ordenes_produccion"=>$ordenesProduccion,
                "cantidadTotalOrdenesProduccion"=>$cantidadTotalOrdenesProduccion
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

    public function TraerInformacionRegistroPintura() {
        $datos = json_decode($_POST['data']);
        try {
            $registroPintura = ordenes_produccion_pintura::where('id_orden_produccion', $datos->idOrdenProduccion)->first();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroPintura"=>$registroPintura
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

    public function GuardarRegistroPintura() {
        $datos = json_decode($_POST['data']);
        try {
            $registroPintura = ordenes_produccion_pintura::where('id_orden_produccion', $datos->idOrdenProduccion)->first();

            if (!$registroPintura) {
                $registroPintura = new ordenes_produccion_pintura;
                $registroPintura->id_usuario_crea = Auth::user()->id;
                $registroPintura->created_at = date('Y-m-d H:i:s');
            }else {
                $registroPintura->id_usuario_modifica = Auth::user()->id;
                $registroPintura->updated_at = date('Y-m-d H:i:s');
            }

            $registroPintura->id_orden_produccion = $datos->idOrdenProduccion;
            $registroPintura->fecha_inicio = $datos->fechaInicio;
            $registroPintura->fecha_fin = $datos->fechaFin;
            $registroPintura->cantidad = $datos->cantidad;
            $registroPintura->observaciones = $datos->observaciones;
            $registroPintura->estado = ($datos->fechaInicio && $datos->fechaFin && $datos->cantidad) ? 2 : 1;
            $registroPintura->save();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro guardado correctamente",
                "Tipo"=>"success",
                "estado"=>$registroPintura->estado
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

    public function ActualizarCorte() {
        $datos = json_decode($_POST['data']);
        try {



            $cortadores = implode(',', $datos->idsCortadores);
            $registro = ordenes_produccion_corte::where('id', $datos->id)->first();

            $idOrden = $registro->id_orden_produccion;
            $cantidadDisponible = ordenes_produccion_radicados::where('id', $idOrden)->first()->cantidad_perfiles_total;
            $sumaCantidadInicial = ordenes_produccion_corte::where('id_orden_produccion', $idOrden)->where('id', '!=', $datos->id)->sum('cantidad_perfiles');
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

    public function ActualizarTroquelado() {
        $datos = json_decode($_POST['data']);
        try {
            $registro = ordenes_produccion_troquelado::where('id', $datos->id)->first();
            $registro->fecha_inicio = $datos->fechaInicio;
            $registro->fecha_fin = $datos->fechaFin;
            $registro->total_dias = $datos->cantidadDias;
            $registro->total_piezas = $datos->totalPiezas;
            $registro->observaciones = $datos->observaciones;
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

    public function ActualizarEnsamble() {
        $datos = json_decode($_POST['data']);
        try {
            $ensambladores = implode(',', $datos->idsEnsambladores);
            $registro = ordenes_produccion_ensamble::where('id', $datos->id)->first();
            $registro->fecha_inicio = $datos->fechaInicio;
            $registro->fecha_fin = $datos->fechaFin;
            $registro->total_dias = $datos->cantidadDias;
            $registro->observaciones = $datos->observaciones;
            $registro->ids_ensambladores = $ensambladores;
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

    public function TraerInformacionRegistroCorte() {
        $datos = json_decode($_POST['data']);
        try {
            $registroCorte = ordenes_produccion_corte::where('id_orden_produccion', $datos->idOrdenProduccion)->get();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroCorte"=>$registroCorte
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

    public function TraerInformacionRegistroTroquelado() {
        $datos = json_decode($_POST['data']);
        try {
            $registroTroquelado = ordenes_produccion_troquelado::where('id_orden_produccion', $datos->idOrdenProduccion)->get();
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

    public function TraerInformacionRegistroEnsamble() {
        $datos = json_decode($_POST['data']);
        $ensambladores=[];
        $idsUsuarios=[];
        try {
            $registroEnsamble = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->idOrdenProduccion)->get();  
            if(count($registroEnsamble)>0){
                $registroEnsambleCollection = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->idOrdenProduccion)->get();
                // 1. Obtener todos los usuarios de la base de datos
                $usuarios = User::all();
    
                // 2. Crear un mapa de IDs a nombres
                $idNombreMapa = [];
                foreach ($usuarios as $usuario) {
                    $idNombreMapa[$usuario->id] = $usuario->name; 
                }
                // 3. Inicializar una lista para almacenar los nombres de los ensambladores
                $idsUsuariosConNombre = [];
    
                // 4. Recorrer los registros de ensamblaje y reemplazar IDs con nombres
                foreach ($registroEnsambleCollection as $s) {
                $idsEnsambladores = explode(',', $s->ids_ensambladores);
                
                $resultados[] = [
                    'id' => $s->id,
                    'ids_ensambladores' => $idsEnsambladores
                ];
                
                // // Convertir los IDs en nombres utilizando el mapa
                // $nombresEnsambladores = array_map(function($id) use ($idNombreMapa) {
                // return isset($idNombreMapa[$id]) ? $idNombreMapa[$id] : 'Desconocido'; // 'Desconocido' si el ID no se encuentra en el mapa
                // }, $idsEnsambladores);
        
                // $resultadoConNombres[] = [
                //     'id' => $registro['id'],
                //     'nombres_ensambladores' => $nombresEnsambladores
                // ];
                foreach ($resultados as $registro) {
                    $idsEnsambladores = $registro['ids_ensambladores'];
                    // Mapear los IDs a nombres usando $idNombreMapa
                    $nombresEnsambladores = array_map(function($id) use ($idNombreMapa) {
                        return isset($idNombreMapa[$id]) ? $idNombreMapa[$id] : 'Desconocido'; // 'Desconocido' si el ID no se encuentra en el mapa
                    }, $idsEnsambladores);
                    
                    // Puedes hacer lo que necesites con $nombresEnsambladores, por ejemplo:
                    // Agregar al resultado con el id de registro
                    $nombresEnsambladoresString = implode(', ', $nombresEnsambladores);
                    $resultadoConNombres[] = (object) [
                        'id' => $registro['id'],
                        'nombres_ensambladores' => $nombresEnsambladoresString
                    ];
    
                    
                }
                
                // Ahora $resultadoConNombres contiene el id y los nombres de los ensambladores
                
                }
    
                $resultadosUnicos = array_unique($resultadoConNombres, SORT_REGULAR);
            }else{
                $resultadosUnicos = null;
            };
            
                   
            $usuarios= User::select('users.*')->get();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroEnsamble"=>$registroEnsamble,
                "ensambladores"=>$resultadosUnicos,
                "users"=>$usuarios,
                "idUsuarios"=>$idsUsuarios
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

    public function ListarRegistroCorte() {
        $datos = json_decode($_POST['data']);
        try {
            $registroCorte = ordenes_produccion_corte::where('id', $datos->id)->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "registroCorte"=>$registroCorte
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

    public function ListarRegistroTroquelado() {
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

    public function ListarRegistroEnsamble() {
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

    public function finalizarEstadoCorte() {
        $datos = json_decode($_POST['data']);
        try {
            $actualizados = ordenes_produccion_corte::where('id_orden_produccion', $datos->id)
            ->update(['estado' => 2]);
            $valorFinalizar = 1;
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "valorFinalizar" => $valorFinalizar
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

    public function finalizarEstadoTroquelado() {
        $datos = json_decode($_POST['data']);
        try {
            $actualizados = ordenes_produccion_troquelado::where('id_orden_produccion', $datos->id)
            ->update(['estado' => 2]);
            $valorFinalizar = 1;
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "valorFinalizar" => $valorFinalizar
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

    public function finalizarEstadoEnsamble() {
        $datos = json_decode($_POST['data']);
        try {
            $actualizados = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->id)
            ->update(['estado' => 2]);
            $valorFinalizar = 1;
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Registro encontrado",
                "Tipo"=>"success",
                "valorFinalizar" => $valorFinalizar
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

    public function GuardarRegistroCorte() {
            $datos=json_decode($_POST['data']);
            $idUsuarioCrea = Auth::user()->id;
            $created_at = date('Y-m-d H:i:s');
            try{         

                $cantidadPerfilesOrden = ordenes_produccion_radicados::where('id', $datos->idOrdenProduccion)->first()->cantidad_perfiles_total;
                $cantidadPerfilesTerminados = ordenes_produccion_corte::where('id_orden_produccion', $datos->idOrdenProduccion)->sum('cantidad_perfiles');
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
                    // 'estado' => $datos->fechaInicio && $datos->fechaFin && $datos->cantidadDias && $datos->totalCortes && $datos->numeroPerfiles && $datos->idsCortadores ? 2 : 1,
                    'estado'=> 1,
                    'id_usuario_crea'=> $idUsuarioCrea,
                    'created_at'=> $created_at,
                ]);               
                $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success"]; 
            }catch(\Exception $e){
                dd($e);
                $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
            }
            return json_encode($mensaje);
        
    }

    public function GuardarRegistroTroquelado() {
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try{         
            $registroTroquelado = ordenes_produccion_troquelado::create([              
                'id_orden_produccion' => $datos->idOrdenProduccion,
                'fecha_inicio' => $datos->fechaInicio,
                'fecha_fin' => $datos->fechaFin,
                'total_dias' => $datos->cantidadDias,
                'total_piezas' => $datos->totalPiezas,
                'observaciones' => $datos->observaciones,
                // 'estado' => $datos->fechaInicio && $datos->fechaFin && $datos->cantidadDias && $datos->totalCortes && $datos->numeroPerfiles && $datos->idsCortadores ? 2 : 1,
                'estado'=> 1,
                'id_usuario_crea'=> $idUsuarioCrea,
                'created_at'=> $created_at,
            ]);               
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    
}

    public function GuardarRegistroEnsamble() {
        $datos=json_decode($_POST['data']);
        $idUsuarioCrea = Auth::user()->id;
        $created_at = date('Y-m-d H:i:s');
        try{         
            $cortadores = implode(',', $datos->idsCortadores);
            $registroEnsamble = ordenes_produccion_ensamble::create([              
                'id_orden_produccion' => $datos->idOrdenProduccion,
                'fecha_inicio' => $datos->fechaInicio,
                'fecha_fin' => $datos->fechaFin,
                'total_dias' => $datos->cantidadDias,
                'ids_ensambladores' => $cortadores,
                'observaciones' => $datos->observaciones,
                // 'estado' => $datos->fechaInicio && $datos->fechaFin && $datos->cantidadDias && $datos->totalCortes && $datos->numeroPerfiles && $datos->idsCortadores ? 2 : 1,
                'estado'=> 1,
                'id_usuario_crea'=> $idUsuarioCrea,
                'created_at'=> $created_at,
            ]);               
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }


    public function ListarAdjuntosIngenieriaOrdenProduccion() {
        $datos = json_decode($_POST['data']);

        try {
            
            $idRadicado = radicaciones_items::where('id', $datos->idItemRadicado)->first()->idRadicacion;

            $adjuntosIngenieria = ingenierias_adjuntos::where('id_radicacion', $idRadicado)->get();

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

    public function EliminarCorte(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = ordenes_produccion_corte::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    public function EliminarTroquelado(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = ordenes_produccion_troquelado::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
        }
        return json_encode($mensaje);
    }

    public function EliminarEnsamble(){
        $datos=json_decode($_POST['data']);
        try{
            $flight = ordenes_produccion_ensamble::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"]; 
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"]; 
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
}
