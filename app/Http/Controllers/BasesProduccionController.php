<?php

namespace App\Http\Controllers;

use App\Models\ordenes_produccion_radicados;
use App\Models\ordenes_produccion_pintura;
use App\Models\ordenes_produccion_corte;
use App\Models\ordenes_produccion_troquelado;
use App\Models\ordenes_produccion_ensamble;
use App\Models\radicaciones_items;
use App\Models\ingenierias_adjuntos;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BasesProduccionController extends Controller
// {
//     public function index() {
//         return view('base_ordenes_produccion.index');
//     }

//     public function ListarBaseOrdenesProduccion() {
//         try {

//             $ordenesProduccion = DB::table('ordenes_produccion_radicados as opr')
//             ->join('radicaciones_items as ri', 'opr.id_item_radicado', '=', 'ri.id')
//             ->join('radicaciones as r', 'opr.id_radicado', '=', 'r.id')
//             ->join('contratos as c', 'opr.id_contrato', '=', 'c.id')
//             ->join('obras as o', 'c.idObra', '=', 'o.id')
//             ->join('municipios as m', 'c.idMunicipio', '=', 'm.id_municipio')
//             ->leftJoin('produccion_sistemas as sp', 'opr.id_sistema_produccion', '=', 'sp.id')
//             ->leftJoin('ordenes_produccion_pintura as opp', 'opr.id', '=', 'opp.id_orden_produccion')
//             ->leftJoin('ordenes_produccion_corte as opc', 'opr.id', '=', 'opc.id_orden_produccion')
//             ->leftJoin('ordenes_produccion_troquelado as opt', 'opr.id', '=', 'opt.id_orden_produccion')
//             ->leftJoin('ordenes_produccion_ensamble as ope', 'opr.id', '=', 'ope.id_orden_produccion')
//             ->select([
//                 'opr.id',
//                 'opr.id_item_radicado',
//                 'opr.orden_produccion',
//                 'opr.largo',
//                 'opr.alto',
//                 'opr.area',
//                 'opr.ubicacion',
//                 'opr.cantidad_perfiles',
//                 'opr.cantidad_estructuras',
//                 'opr.descripcion',
//                 'opr.id_sistema_produccion',
//                 'opr.estado',
//                 'opr.id_usuario_crea',
//                 DB::raw('DATE(opr.created_at) as created_at'),
//                 'opr.id_usuario_modifica',
//                 DB::raw('DATE(opr.updated_at) as updated_at'),
//                 'r.consecutivo as consecutivo_radicado',
//                 'o.nombre as nombre_obra',
//                 'm.municipio as nombre_municipio',
//                 DB::raw('COALESCE(sp.descripcion, "Sin definir") as sistema_produccion'),
//                 'opp.estado as estado_pintura',
//                 'opc.estado as estado_corte',
//                 'opt.estado as estado_troquelado',
//                 'ope.estado as estado_ensamble'
//             ])
//             ->where('opr.estado', 2)
//             ->whereNotNull('opr.orden_produccion')
//             ->get()
//             ->map(function ($orden) {
//                 return (array) $orden;
//             })
//             ->toArray();


//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"la informaci&oacuten satisfatoria",
//                 "Tipo"=>"success",
//                 "base_ordenes_produccion"=>$ordenesProduccion
//             ];
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al listar la informaci&oacuten",
//                 "Tipo"=>"error"];

//             dd($th);
//         }

//         return json_encode($mensaje);
//     }


//     public function TraerInformacionOrdenProduccion() {
//         $datos = json_decode($_POST['data']);
//         try {
            
//             $informacionRadicado = [];

//             foreach ($datos->ordenes as $orden) {
//                 $ordenProduccion = DB::table('radicaciones_items as ri')
//                     ->join('radicaciones as r', 'ri.idRadicacion', '=', 'r.id')
//                     ->join('contratos as c', 'r.idContrato', '=', 'c.id')
//                     ->join('obras as o', 'c.idObra', '=', 'o.id')
//                     ->join('municipios as m', 'c.idMunicipio', '=', 'm.id_municipio')
//                     ->where('ri.id', $orden -> id_item_radicado)
//                     ->select(
//                         'r.consecutivo as consecutivo_radicado',
//                         'o.nombre as nombre_obra',
//                         'm.municipio as nombre_municipio'
//                     )
//                     ->first();

//                 $estadosActividades = DB::table('ordenes_produccion_radicados as opr')
//                     ->leftJoin('ordenes_produccion_pintura as opp', 'opr.id', '=', 'opp.id_orden_produccion')
//                     ->leftJoin('ordenes_produccion_corte as opc', 'opr.id', '=', 'opc.id_orden_produccion')
//                     ->leftJoin('ordenes_produccion_troquelado as opt', 'opr.id', '=', 'opt.id_orden_produccion')
//                     ->leftJoin('ordenes_produccion_ensamble as ope', 'opr.id', '=', 'ope.id_orden_produccion')
//                     ->leftJoin('produccion_sistemas as ps', 'opr.id_sistema_produccion', '=', 'ps.id')
//                     ->select(
//                         'opp.estado as estado_pintura',
//                         'opc.estado as estado_corte',
//                         'opt.estado as estado_troquelado',
//                         'ope.estado as estado_ensamble',
//                         'ps.descripcion as sistema_produccion'
//                     )
//                     ->where('opr.id', $orden -> id_orden_produccion)
//                     ->first();

//                 $informacionRadicado[] = [
//                     "id_orden_produccion"=>$orden -> id_orden_produccion,
//                     "consecutivo_radicado"=>$ordenProduccion -> consecutivo_radicado,
//                     "nombre_obra"=>$ordenProduccion -> nombre_obra,
//                     "nombre_municipio"=>$ordenProduccion -> nombre_municipio,
//                     "estado_pintura"=>$estadosActividades -> estado_pintura,
//                     "estado_corte"=>$estadosActividades -> estado_corte,
//                     "estado_troquelado"=>$estadosActividades -> estado_troquelado,
//                     "estado_ensamble"=>$estadosActividades -> estado_ensamble,
//                     "sistema_produccion"=>$estadosActividades -> sistema_produccion
//                 ];
//             }

//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"Orden de producci&oacuten encontrada",
//                 "Tipo"=>"success",
//                 "informacionRadicado"=>$informacionRadicado
//             ];
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al buscar la orden de producci&oacuten",
//                 "Tipo"=>"error"];

//             dd($th);
//         }

//         return json_encode($mensaje);
//     }

//     public function TraerInformacionRegistroPintura() {
//         $datos = json_decode($_POST['data']);
//         try {
//             $registroPintura = ordenes_produccion_pintura::where('id_orden_produccion', $datos->idOrdenProduccion)->first();

//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"Registro encontrado",
//                 "Tipo"=>"success",
//                 "registroPintura"=>$registroPintura
//             ];
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al buscar el registro",
//                 "Tipo"=>"error"];

//             dd($th);
//         }

//         return json_encode($mensaje);
//     }

//     public function GuardarRegistroPintura() {
//         $datos = json_decode($_POST['data']);
//         try {
//             $registroPintura = ordenes_produccion_pintura::where('id_orden_produccion', $datos->idOrdenProduccion)->first();

//             if (!$registroPintura) {
//                 $registroPintura = new ordenes_produccion_pintura;
//                 $registroPintura->id_usuario_crea = Auth::user()->id;
//                 $registroPintura->created_at = date('Y-m-d H:i:s');
//             }else {
//                 $registroPintura->id_usuario_modifica = Auth::user()->id;
//                 $registroPintura->updated_at = date('Y-m-d H:i:s');
//             }

//             $registroPintura->id_orden_produccion = $datos->idOrdenProduccion;
//             $registroPintura->fecha_inicio = $datos->fechaInicio;
//             $registroPintura->fecha_fin = $datos->fechaFin;
//             $registroPintura->cantidad = $datos->cantidad;
//             $registroPintura->observaciones = $datos->observaciones;
//             $registroPintura->estado = ($datos->fechaInicio && $datos->fechaFin && $datos->cantidad) ? 2 : 1;
//             $registroPintura->save();

//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"Registro guardado correctamente",
//                 "Tipo"=>"success",
//                 "estado"=>$registroPintura->estado
//             ];
            
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al guardar el registro",
//                 "Tipo"=>"error"];
//             dd($th);
//         }

//         return json_encode($mensaje);
//     }

//     public function TraerInformacionRegistroCorte() {
//         $datos = json_decode($_POST['data']);
//         try {
//             $registroCorte = ordenes_produccion_corte::where('id_orden_produccion', $datos->idOrdenProduccion)->first();

//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"Registro encontrado",
//                 "Tipo"=>"success",
//                 "registroCorte"=>$registroCorte
//             ];
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al buscar el registro",
//                 "Tipo"=>"error"];

//             dd($th);
//         }

//         return json_encode($mensaje);
//     }

//     public function GuardarRegistroCorte() {
//         $datos = json_decode($_POST['data']);
//         try {
//             $registroCorte = ordenes_produccion_corte::where('id_orden_produccion', $datos->idOrdenProduccion)->first();

//             if (!$registroCorte) {
//                 $registroCorte = new ordenes_produccion_corte;
//                 $registroCorte->id_usuario_crea = Auth::user()->id;
//                 $registroCorte->created_at = date('Y-m-d H:i:s');
//             }else {
//                 $registroCorte->id_usuario_modifica = Auth::user()->id;
//                 $registroCorte->updated_at = date('Y-m-d H:i:s');
//             }

//             $registroCorte->id_orden_produccion = $datos->idOrdenProduccion;
//             $registroCorte->fecha_inicio = $datos->fechaInicio;
//             $registroCorte->fecha_fin = $datos->fechaFin;
//             $registroCorte->total_dias = $datos->cantidadDias;
//             $registroCorte->total_cortes = $datos->totalCortes;
//             $registroCorte->cantidad_perfiles = $datos->numeroPerfiles;
//             $registroCorte->ids_cortadores = implode(',', $datos->idsCortadores);
//             $registroCorte->observaciones = $datos->observaciones;
//             $registroCorte->estado = ($datos->fechaInicio && $datos->fechaFin && $datos->cantidadDias && $datos->totalCortes && $datos->numeroPerfiles && $datos->idsCortadores) ? 2 : 1;
//             $registroCorte->save();

//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"Registro guardado correctamente",
//                 "Tipo"=>"success",
//                 "estado"=>$registroCorte->estado
//             ];
            
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al guardar el registro",
//                 "Tipo"=>"error"];
//             dd($th);
//         }

//         return json_encode($mensaje);
//     }

//     public function TraerInformacionRegistroTroquelado() {
//         $datos = json_decode($_POST['data']);

//         try {
//             $registroTroquelado = ordenes_produccion_troquelado::where('id_orden_produccion', $datos->idOrdenProduccion)->first();

//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"Registro encontrado",
//                 "Tipo"=>"success",
//                 "registroTroquelado"=>$registroTroquelado
//             ];
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al buscar el registro",
//                 "Tipo"=>"error"];

//             dd($th);
//         }

//         return json_encode($mensaje);
//     }

//     public function GuardarRegistroTroquelado() {
//         $datos = json_decode($_POST['data']);
//         try {
//             $registroTroquelado = ordenes_produccion_troquelado::where('id_orden_produccion', $datos->idOrdenProduccion)->first();

//             if (!$registroTroquelado) {
//                 $registroTroquelado = new ordenes_produccion_troquelado;
//                 $registroTroquelado->id_usuario_crea = Auth::user()->id;
//                 $registroTroquelado->created_at = date('Y-m-d H:i:s');
//             }else {
//                 $registroTroquelado->id_usuario_modifica = Auth::user()->id;
//                 $registroTroquelado->updated_at = date('Y-m-d H:i:s');
//             }

//             $registroTroquelado->id_orden_produccion = $datos->idOrdenProduccion;
//             $registroTroquelado->fecha_inicio = $datos->fechaInicio;
//             $registroTroquelado->fecha_fin = $datos->fechaFin;
//             $registroTroquelado->total_dias = $datos->cantidadDias;
//             $registroTroquelado->total_piezas = $datos->totalPiezas;
//             $registroTroquelado->observaciones = $datos->observaciones;
//             $registroTroquelado->estado = ($datos->fechaInicio && $datos->fechaFin && $datos->cantidadDias && $datos->totalPiezas) ? 2 : 1;
//             $registroTroquelado->save();

//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"Registro guardado correctamente",
//                 "Tipo"=>"success",
//                 "estado"=>$registroTroquelado->estado
//             ];
            
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al guardar el registro",
//                 "Tipo"=>"error"];
//             dd($th);
//         }

//         return json_encode($mensaje);
//     }

//     public function TraerInformacionRegistroEnsamble() {
//         $datos = json_decode($_POST['data']);

//         try {
//             $registroEnsamble = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->idOrdenProduccion)->first();

//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"Registro encontrado",
//                 "Tipo"=>"success",
//                 "registroEnsamble"=>$registroEnsamble
//             ];
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al buscar el registro",
//                 "Tipo"=>"error"];

//             dd($th);
//         }

//         return json_encode($mensaje);
//     }

//     public function GuardarRegistroEnsamble() {
//         $datos = json_decode($_POST['data']);
//         try {
//             $registroEnsamble = ordenes_produccion_ensamble::where('id_orden_produccion', $datos->idOrdenProduccion)->first();

//             if (!$registroEnsamble) {
//                 $registroEnsamble = new ordenes_produccion_ensamble;
//                 $registroEnsamble->id_usuario_crea = Auth::user()->id;
//                 $registroEnsamble->created_at = date('Y-m-d H:i:s');
//             }else {
//                 $registroEnsamble->id_usuario_modifica = Auth::user()->id;
//                 $registroEnsamble->updated_at = date('Y-m-d H:i:s');
//             }

//             $registroEnsamble->id_orden_produccion = $datos->idOrdenProduccion;
//             $registroEnsamble->fecha_inicio = $datos->fechaInicio;
//             $registroEnsamble->fecha_fin = $datos->fechaFin;
//             $registroEnsamble->total_dias = $datos->cantidadDias;
//             $registroEnsamble->ids_ensambladores = implode(',', $datos->idsEnsambladores);
//             $registroEnsamble->observaciones = $datos->observaciones;
//             $registroEnsamble->estado = ($datos->fechaInicio && $datos->fechaFin && $datos->cantidadDias && $datos->idsEnsambladores) ? 2 : 1;
//             $registroEnsamble->save();

//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"Registro guardado correctamente",
//                 "Tipo"=>"success",
//                 "estado"=>$registroEnsamble->estado
//             ];
            
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al guardar el registro",
//                 "Tipo"=>"error"];
//             dd($th);
//         }

//         return json_encode($mensaje);
//     }

//     public function ListarAdjuntosIngenieriaOrdenProduccion() {
//         $datos = json_decode($_POST['data']);

//         try {
            
//             $idRadicado = radicaciones_items::where('id', $datos->idItemRadicado)->first()->idRadicacion;

//             $adjuntosIngenieria = ingenierias_adjuntos::where('id_radicacion', $idRadicado)->get();

//             $mensaje = [
//                 "Titulo"=>"Éxito",
//                 "Respuesta"=>"Adjuntos encontrados",
//                 "Tipo"=>"success",
//                 "adjuntosIngenieria"=>$adjuntosIngenieria
//             ];
//         } catch (\Throwable $th) {
//             $mensaje = [
//                 "Titulo"=>"Error",
//                 "Respuesta"=>"Error al buscar los adjuntos",
//                 "Tipo"=>"error"];

//             dd($th);
//         }

//         return json_encode($mensaje);
//     }
// }
{}