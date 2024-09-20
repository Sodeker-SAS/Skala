<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\precios_instalaciones_sap_items;
date_default_timezone_set('America/Bogota');

class PreciosIntalacionesSapItemsController extends Controller
{
    public function index()
    {
        return view('precios_intalaciones_sap_items.index');
    }
    public function ListarDatosInicialesItemsSap(){
        $categorias = "";
        $unidades_medidas = "";
        try {

            $categorias = DB::table('precios_instalaciones_categorias')->get();
            $unidades_medidas = DB::table('precios_instalaciones_unidades_medidas')->get();

            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se listo de manera correcta", "Tipo" => "success","categorias" => $categorias,"unidades_medidas" => $unidades_medidas];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error","categorias" => $categorias,"unidades_medidas" => $unidades_medidas];
        }
        return json_encode($mensaje);
    }
    public function GuardarItemsSap(){
        $datos = json_decode($_POST['data']);
        try {
            $items_sap = new precios_instalaciones_sap_items();
            $items_sap->item = $datos->item;
            $items_sap->codigo_sap = $datos->codigo_sap;
            $items_sap->id_categoria = $datos->id_categoria;
            $items_sap->id_unidad_medida = $datos->id_unidad_medida;
            $items_sap->titulo = $datos->titulo;
            $items_sap->descripcion = $datos->descripcion;
            $items_sap->id_usuario_crea = Auth::user()->id;
            $items_sap->id_usuario_modifica = Auth::user()->id;
            $items_sap->created_at = date('Y-m-d H:i:s');
            $items_sap->updated_at = date('Y-m-d H:i:s');
            $items_sap->save();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se guardo de manera correcta", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function ListarItemsSap(){
        $items_sap = "";
        try {
            $items_sap = DB::table('precios_instalaciones_sap_items')
                        ->leftJoin('precios_instalaciones_categorias', 'precios_instalaciones_sap_items.id_categoria', '=', 'precios_instalaciones_categorias.id')
                        ->leftJoin('precios_instalaciones_unidades_medidas', 'precios_instalaciones_sap_items.id_unidad_medida', '=', 'precios_instalaciones_unidades_medidas.id')
                        ->select(
                            'precios_instalaciones_sap_items.*',
                            'precios_instalaciones_categorias.descripcion as categoria',
                            'precios_instalaciones_unidades_medidas.descripcion as unidad_medida'
                        )
                        ->orderBy('precios_instalaciones_sap_items.updated_at', 'desc')
                        ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se listo de manera correcta", "Tipo" => "success","items_sap" => $items_sap];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error","items_sap" => $items_sap];
        }
        return json_encode($mensaje);
    }
    public function ActualizarItemSap(){
        $datos = json_decode($_POST['data']);
        try {
            $items_sap = precios_instalaciones_sap_items::find($datos->id);
            $items_sap->item = $datos->item;
            $items_sap->codigo_sap = $datos->codigo_sap;
            $items_sap->id_categoria = $datos->id_categoria;
            $items_sap->id_unidad_medida = $datos->id_unidad_medida;
            $items_sap->titulo = $datos->titulo;
            $items_sap->descripcion = $datos->descripcion;
            $items_sap->id_usuario_modifica = Auth::user()->id;
            $items_sap->updated_at = date('Y-m-d H:i:s');
            $items_sap->save();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizo de manera correcta", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function AnularItemSap(){
        $datos = json_decode($_POST['data']);
        try {
            $items_sap = precios_instalaciones_sap_items::find($datos->id);
            $items_sap->estado = 0;
            $items_sap->id_usuario_modifica = Auth::user()->id;
            $items_sap->updated_at = date('Y-m-d H:i:s');
            $items_sap->save();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se anulo de manera correcta", "Tipo" => "success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
}
