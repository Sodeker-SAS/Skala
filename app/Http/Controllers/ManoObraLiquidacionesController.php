<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\CorreoController;
use App\Http\Controllers\pusherController;

use App\Models\contratos;
use App\Models\obras;
use App\Models\terceros;
use App\Models\lineas;
use App\Models\contratos_adjuntos;
use App\Models\seguimientos_contratos;
use App\Models\contratos_lines;
use App\Models\contratos_resumenes;
use App\Models\contratos_participantes;
use App\Models\respuestas_seguimientos;
use App\Models\contratos_totales;
use App\Models\terceros_adjuntos;
use App\Models\respuestas_contratos_adjuntos;
use App\Models\seguimientos_contratos_adjuntos;
use App\Models\kardex_contratos;
use App\Models\User;
use App\Models\produccion_sistemas;
use App\Models\precios_instalaciones;
use App\Models\precios_instalaciones_lines;

use App\Models\mano_obra_liquidaciones;
use App\Models\mano_obra_liquidaciones_lines;

use App\Imports\ProductosImport;
use App\Imports\ProductosApuImport;
use App\Imports\ArketiposImport;
use App\Exports\ContratosExport;
use App\Exports\ContratosLinesExport;
use App\Exports\PreliquidacionExport;

use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\File;
use Spatie\PdfToText\Pdf;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

date_default_timezone_set('America/Bogota');

class ManoObraLiquidacionesController extends Controller {
    // public function index() {
    //     return view('liquidacion_mano_obra.index');
    // }

    // public function ListarLiquidacionesManoObra() {
    //     try {
    //         $liquidaciones = mano_obra_liquidaciones::join('contratos', 'mano_obra_liquidaciones.id_contrato', '=', 'contratos.id')
    //             ->join('obras', 'contratos.idObra', '=', 'obras.id')
    //             ->select('mano_obra_liquidaciones.*', 'obras.nombre as nombre_obra')
    //             ->get();
    //         $mensaje = [
    //             "Titulo"=>"Éxito",
    //             "Respuesta"=>"Se realizó  el cambio de estado a aprobado",
    //             "Tipo"=>"success",
    //             "liquidacionesManoObra"=>$liquidaciones
    //         ];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = [
    //             "Titulo"=>"Error",
    //             "Respuesta"=>"Error al listar las liquidaciones de mano de obra",
    //             "Tipo"=>"error"
    //         ];
    //     }

    //     return json_encode($mensaje);
    // }

    // public function GenerarLiquidacionManoObra() {
    //     $datos = json_decode($_POST['data']);
    //     $id_usuario_crea = Auth::user()->id;
    //     $fecha_crea = date('Y-m-d H:i:s');
    //     try {

    //         $idContrato = $datos[0]->idContrato;

    //         $codigoObra = contratos::find($idContrato)->radicado;
    //         $consecutivo = mano_obra_liquidaciones::where('id_contrato', $idContrato)->max('consecutivo');

    //         $liquidacion = new mano_obra_liquidaciones();
    //         $liquidacion->id_contrato = $idContrato;
    //         $liquidacion->consecutivo = 'L' . $codigoObra . 'N' . str_pad(($consecutivo + 1), 3, '0', STR_PAD_LEFT);
    //         $liquidacion->valor = 0;
    //         $liquidacion->estado = 1;
    //         $liquidacion->created_at = $fecha_crea;
    //         $liquidacion->id_usuario_crea = $id_usuario_crea;
    //         $liquidacion->updated_at = $fecha_crea;
    //         $liquidacion->id_usuario_modifica = $id_usuario_crea;
    //         $liquidacion->save();

    //         foreach ($datos as $key => $value) {

    //             $serieItem = contratos_lines::find($value->idItem)->campo4;

    //             $sistemas_produccion = produccion_sistemas::all();

    //             // $serieItem = contratos_lines::where('id', $idItemContrato)->select('campo4')->first();

    //             $sistemaIdEncontrado = null;
    //             if ($serieItem && !empty($serieItem)) {
    //                 $campo4 = $serieItem;
    //                 $posicionPrimeraCoincidencia = PHP_INT_MAX;

    //                 $sistemasEncontrados = [];
    //                 foreach ($sistemas_produccion as $sistema) {
    //                     $pos = strpos($campo4, $sistema->descripcion);
    //                     if ($pos !== false && $pos < $posicionPrimeraCoincidencia) {
    //                         $posicionPrimeraCoincidencia = $pos;
    //                         $sistemaIdEncontrado = $sistema->id;
    //                     }
    //                 }
    //             }

    //             $liquidacion_line = new mano_obra_liquidaciones_lines();
    //             $liquidacion_line->id_liquidacion = $liquidacion->id;
    //             $liquidacion_line->id_item_contrato = $value->idItem;
    //             $liquidacion_line->cantidad = $value->cantidadItem;
    //             $liquidacion_line->largo = $value->largoItem;
    //             $liquidacion_line->alto = $value->altoItem;
    //             $liquidacion_line->area = ($value->largoItem * $value -> altoItem) / 1000000;
    //             $liquidacion_line->estado = 1;
    //             $liquidacion_line->created_at = $fecha_crea;
    //             $liquidacion_line->id_usuario_crea = $id_usuario_crea;
    //             $liquidacion_line->updated_at = $fecha_crea;
    //             $liquidacion_line->id_usuario_modifica = $id_usuario_crea;
    //             $liquidacion_line->save();
    //         }    


    //     } catch (\Throwable $th) {
    //         dd($th);
    //     }
    // }

    // public function ListarContratosApiLiquidacion() {

    //     try {
    //         //code...
    //         $IdUsuarioCrea = Auth::user()->id;
    
    //         $contratos = Contratos::where('estado', 'RADICADO')->get();
    
    //         $idsObra = $contratos->pluck('idObra')->toArray();
    
    //         $obras = Obras::whereIn('id', $idsObra)->get();
    
    //         $infoObras = collect(); // Inicializa una colección vacía para almacenar los datos
    
    //         foreach ($obras as $obra) {
    //             // Filtra todos los contratos que pertenecen a la obra actual
    //             $contratosObra = $contratos->where('idObra', $obra->id);
    
    //             // Itera sobre cada contrato de la obra
    //             foreach ($contratosObra as $contrato) {
    //                 // Añade cada contrato a la colección $infoObras
    //                 $infoObras->push([
    //                     'id' => $contrato->id,
    //                     'descripcion' => $contrato->consecutivo . ' - ' . $obra->nombre
    //                 ]);
    //             }
    //         }

    //         $mensaje = [
    //             "Titulo"=>"Éxito","Respuesta"=>"Se realizó  el cambio de estado a aprobado","Tipo"=>"success","contratos"=>$infoObras
    //         ];
    //     } catch (\Throwable $th) {
    //         //throw $th;
    //     }

    //     return json_encode($mensaje);
    // }

    // public function BuscarItemsContrato() {
    //     $datos = json_decode($_POST['data']);
    //     try {
    //         // Buscar los items del contrato
    //         $itemsContrato = contratos_lines::where('idContrato', $datos->idContrato)->where('estado', 1)->get();
    
    //         // Obtener el código de obra y el id del municipio
    //         $contrato = contratos::find($datos->idContrato);
    //         $codigo_obra = $contrato->radicado;
    //         $idMunicipio = $contrato->idMunicipio;
    
    //         // Buscar la lista de precios que contiene el municipio
    //         $listaPrecio = precios_instalaciones::get()->filter(function ($item) use ($idMunicipio) {
    //             $idsMunicipios = json_decode($item->ids_municipios, true);
    //             if (is_array($idsMunicipios)) {
    //                 return in_array($idMunicipio, $idsMunicipios);
    //             }
    //             return false;
    //         })->first();
    
    //         if ($listaPrecio) {
    //             $idListaPrecio = $listaPrecio->id;  
    //             $itemsListaPrecio = precios_instalaciones_lines::where('id_precios_instalaciones', $idListaPrecio)->get();
    //         } else {
    //             $idListaPrecio = null; // Manejar el caso en que no se encuentre una lista de precios
    //         }
    
    //         // Crear la respuesta
    //         $respuesta = [
    //             "Titulo" => "Éxito",
    //             "Respuesta" => "Se realizó el cambio de estado a aprobado",
    //             "Tipo" => "success",
    //             "itemsContrato" => $itemsContrato,
    //             "codigo_obra" => $codigo_obra,
    //             "idListaPrecio" => $idListaPrecio,
    //             "itemsListaPrecio" => $itemsListaPrecio
    //         ];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //     }
    
    //     return json_encode($respuesta);
    // }

    public function ListarPreciosInstalacionesLiquidacion(){
        $userId = Auth()->id();
        try {
            $precios_instalaciones = precios_instalaciones::where('estado', 1)
                        ->where('tipo', 3) //Tipo: Liquidaciones
                        ->get();
            $mensaje = [
                "Titulo"=>"Éxito", "Respuesta"=>"Se listó correctamente", "Tipo"=>"success", "precios_instalaciones" => $precios_instalaciones
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error", "Respuesta"=>"Error al listar las listas de precios para liquidación", "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarManoObraLiquidaciones(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        try {
            $contrato = DB::table('contratos')
                            ->leftJoin('obras', 'contratos.idObra', '=', 'obras.id')
                            ->leftJoin('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
                            ->where('contratos.id', $datos->idContrato)
                            ->select('contratos.*', 'obras.nombre as nombre_obra', 'municipios.municipio as nombre_municipio')
                            ->first();

            $contratos_lines = contratos_lines::where('idContrato', $datos->idContrato)->where('estado', 1)->get();
            $items_liquidaciones = [];
            foreach ($contratos_lines as $contrato_line) {
                $item_liquidacion = mano_obra_liquidaciones::where('id_item_contrato', $contrato_line->id)->where('id_contrato', $datos->idContrato)->first();
                if ($item_liquidacion == null || $item_liquidacion == '' || !$item_liquidacion) {
                    $nuevo_item_liquidacion = new mano_obra_liquidaciones();
                    $nuevo_item_liquidacion->id_contrato = $datos->idContrato;
                    $nuevo_item_liquidacion->id_item_contrato = $contrato_line->id;
                    $nuevo_item_liquidacion->valor = 0;
                    $nuevo_item_liquidacion->descripcion = $contrato_line->campo26;
                    $nuevo_item_liquidacion->estado = 1;
                    $nuevo_item_liquidacion->id_usuario_crea = $userId;
                    $nuevo_item_liquidacion->id_usuario_modifica = $userId;
                    $nuevo_item_liquidacion->created_at = now();
                    $nuevo_item_liquidacion->updated_at = now();
                    $nuevo_item_liquidacion->save();
                    $items_liquidaciones[] = $contrato_line->id;
                }
            }
            // dd($items_liquidaciones);
            // $precios_instalaciones = precios_instalaciones::where('estado', 1)->where('tipo', 3)->get();
            $liquidaciones = DB::table('mano_obra_liquidaciones')
                            ->leftJoin('contratos_lines', 'mano_obra_liquidaciones.id_item_contrato', '=', 'contratos_lines.id')
                            ->leftJoin('precios_instalaciones_lines', 'mano_obra_liquidaciones.id_precio_sap', '=', 'precios_instalaciones_lines.id')
                            ->leftJoin('precios_instalaciones_sap_items', 'precios_instalaciones_lines.id_item_sap', '=', 'precios_instalaciones_sap_items.id')
                            ->leftJoin('precios_instalaciones', 'precios_instalaciones_lines.id_precios_instalaciones', '=', 'precios_instalaciones.id')
                            ->where('mano_obra_liquidaciones.id_contrato', $datos->idContrato)
                            ->select(
                                'mano_obra_liquidaciones.*',
                                'contratos_lines.campo6 as referencia',
                                'contratos_lines.campo2 as item',
                                'contratos_lines.campo10 as largo',
                                'contratos_lines.campo12 as ancho',
                                'contratos_lines.campo16 as m2_total',
                                'contratos_lines.campo14 as cantidad',
                                'contratos_lines.campo24 as composicion_cristal',
                                'precios_instalaciones_sap_items.item as item_sap',
                                'precios_instalaciones_sap_items.id as id_lista_precio',
                                'precios_instalaciones_sap_items.codigo_sap as codigo_sap',
                                'precios_instalaciones.nombre as nombre_lista_precio',
                                // 'precios_instalaciones_lines.valor as lista_precio',
                                'precios_instalaciones_lines.valor as valor_sap_line',
                                'precios_instalaciones_lines.id_precios_instalaciones as id_precios_instalaciones',
                                'precios_instalaciones_lines.id_item_sap as id_item_sap',
                                // 'precios_instalaciones.id as id_lista_precio_ciudad''
                            )
                            ->get();
            foreach ($liquidaciones as $key => $liquidacion) {
                $radicacionesItems = DB::table('radicaciones_items')
                                        ->where('idItemContrato', $liquidacion->id_item_contrato)
                                        ->get();
                $liquidacion->estado_radicado_item = $radicacionesItems->every(function ($item) { //Si todos los items están en estado_item 0 (No radicado), si hay al menos uno en 1 el item está radicado
                    return $item->estado_item == 0;
                }) ? 0 : 1;
                $contratosLines = contratos_lines::find($liquidacion->id_item_contrato); //un item es un contratos_lines
                $cantidadContratoLine = $contratosLines->campo14 ?? 0; //campo14 es la cantidad
                $cantidadRadicada = $contratosLines->saldoCantidad ?? 0; //campo14 es la cantidad
                $liquidacion->cantidad_radicada = $cantidadContratoLine - $cantidadRadicada;
                $itemsSap = DB::table('precios_instalaciones_lines')
                            ->leftJoin('precios_instalaciones_sap_items', 'precios_instalaciones_lines.id_item_sap', '=', 'precios_instalaciones_sap_items.id')
                            ->where('precios_instalaciones_lines.id_precios_instalaciones', $liquidacion->id_precios_instalaciones)
                            ->get();
                $liquidacion->sap = $itemsSap->values();
                $liquidacion->codigo_obra = $contrato->consecutivo;
                $liquidacion->nombre_obra = $contrato->nombre_obra;
                $liquidacion->seleccionado = false;
            };
            // dd($liquidaciones);
            $mensaje = [
                "Titulo"=>"Éxito", "Respuesta"=>"Se listó correctamente", "Tipo"=>"success", "manoObraLiquidaciones" => $liquidaciones, "contrato" => $contrato
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error", "Respuesta"=>"Error al listar las liquidaciones de mano de obra", "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarItemsSapLiquidacion(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        try {
            $itemsSap = DB::table('precios_instalaciones_sap_items')
                        ->leftJoin('precios_instalaciones_lines', 'precios_instalaciones_sap_items.id', '=', 'precios_instalaciones_lines.id_item_sap')
                        ->where('precios_instalaciones_lines.id_precios_instalaciones', $datos->id_lista_precio)
                        ->select('precios_instalaciones_sap_items.*', 'precios_instalaciones_lines.id as id_precios_instalaciones_lines', 'precios_instalaciones_lines.valor as valor_item')
                        ->get();
            $mensaje = [
                "Titulo"=>"Éxito", "Respuesta"=>"Se listó correctamente", "Tipo"=>"success", "itemsSap" => $itemsSap
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error", "Respuesta"=>"Error al listar los items sap para liquidación", "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        // dd($datos);
        try {
            foreach ($datos->manoObraLiquidacion as $item) {
                $manoObra = mano_obra_liquidaciones::find($item->id);
                if ($manoObra) {
                    $manoObra->id_precio_sap = $item->id_item_sap == 0 ? null : $item->id_item_sap; //Relación entre precios_instalaciones_lines
                    // $manoObra->id_precio_sap = $item->id_precio_sap; //Relación entre precios_instalaciones_lines
                    $manoObra->valor = $item->valor ?? 0;
                    $manoObra->id_usuario_modifica = $userId;
                    $manoObra->updated_at = now();
                    $manoObra->save();
                } else {
                    $nuevoManoObra = new mano_obra_liquidaciones();
                    $nuevoManoObra->id_contrato = $datos->idContrato;
                    $nuevoManoObra->id_item_contrato = $item->id;
                    $nuevoManoObra->id_precio_sap = $item->id_item_sap == 0 ? null : $item->id_item_sap;
                    // $nuevoManoObra->id_precio_sap = $item->id_precio_sap;
                    $nuevoManoObra->valor = $item->valor ?? 0;
                    $nuevoManoObra->estado = 1;
                    $nuevoManoObra->id_usuario_crea = $userId;
                    $nuevoManoObra->created_at = now();
                    $nuevoManoObra->id_usuario_modifica = $userId;
                    $nuevoManoObra->updated_at = now();
                    $nuevoManoObra->save();
                }
            }
            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "Todos los registros se han actualizado correctamente", "tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                "titulo" => "Error", "mensaje" => "Error al actualizar, por favor, contacte con el administrador.", "tipo" => "error"
            ]);
        }
        return response()->json($mensaje);
    }

    public function ActualizarEstadoPago(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        // dd($datos);
        try {
            $manoObra = mano_obra_liquidaciones::find($datos->id_mano_obra);
            $manoObra->estado_pago = 1;
            $manoObra->id_precio_sap = $datos->id_item_sap; //Relación entre precios_instalaciones_lines
            $manoObra->valor = $datos->valor;
            $manoObra->id_usuario_modifica = $userId;
            $manoObra->updated_at = now();
            $manoObra->save();
            $mensaje = [
                "Titulo"=>"Éxito", "Respuesta"=>"Estado de pago actualizado correctamente", "Tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error", "Respuesta"=>"Error actualizar el estado de pago de la liquidación", "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ActualizarMasivoEstadoPago(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        try {
            foreach ($datos->manoObraLiquidaciones as $item) {
                $manoObra = mano_obra_liquidaciones::find($item->id);
                $manoObra->estado_pago = 1;
                $manoObra->id_precio_sap = $item->id_item_sap; //Relación entre precios_instalaciones_lines
                $manoObra->valor = $item->valor;
                $manoObra->id_usuario_modifica = $userId;
                $manoObra->updated_at = now();
                $manoObra->save();
            }
            $mensaje = [
                "Titulo"=>"Éxito", "Respuesta"=>"Estados de pago actualizados correctamente", "Tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error", "Respuesta"=>"Error actualizar los estados de pago de las liquidaciones", "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }
}
