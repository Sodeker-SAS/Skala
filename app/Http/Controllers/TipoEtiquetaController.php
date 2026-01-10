<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tipos_etiquetas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TipoEtiquetaController extends Controller
{
    public function index()
    {
        return view('tipos_etiquetas.index');
    }

    public function Listar() {
        $tiposEtiquetas = [];
        try{
            $tiposEtiquetas = DB::table('tipos_etiquetas')->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "tiposEtiquetas" => $tiposEtiquetas
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Guardar(){
        try {
            $IdUsuarioCrea = Auth::user()->id;
            $datos = json_decode($_POST['data']);

            $tipo_etiqueta = new tipos_etiquetas();
            $tipo_etiqueta->codigo = $datos->codigo;
            $tipo_etiqueta->descripcion = $datos->descripcion;
            $tipo_etiqueta->estado = $datos->estado;
            $tipo_etiqueta->is_agrupable = $datos->is_agrupable;
            $tipo_etiqueta->id_usuario_crea = $IdUsuarioCrea;
            $tipo_etiqueta->id_usuario_modifica = $IdUsuarioCrea;
            $tipo_etiqueta->created_at = date('Y-m-d H:i:s');
            $tipo_etiqueta->updated_at = date('Y-m-d H:i:s');
            $tipo_etiqueta->save();

            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se guardó correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Mostrar(){
        $datos = json_decode($_POST['data']);
        try {
            $tipo_etiqueta = tipos_etiquetas::find($datos->id);
            $etiquetaUsada = DB::table('ordenes_produccion_detalles')->where('id_tipo_etiqueta', $datos->id)->exists() ? true : false;
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"La respuesta ha sido correcta", "tipo"=>"success", "tipo_etiqueta" => $tipo_etiqueta, "etiquetaUsada" => $etiquetaUsada
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema","tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        try {
            $datos = json_decode($_POST['data']);
            $userId = auth()->id();
            $tipo_etiqueta = tipos_etiquetas::find($datos->id);

            $tipo_etiqueta->codigo = $datos->codigo;
            $tipo_etiqueta->descripcion = $datos->descripcion;
            $tipo_etiqueta->estado = $datos->estado;
            $tipo_etiqueta->is_agrupable = $datos->is_agrupable;
            $tipo_etiqueta->id_usuario_modifica = $userId;
            $tipo_etiqueta->updated_at = date('Y-m-d H:i:s');

            $tipo_etiqueta->save();

            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "Se ha actualizado correctamente", "tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo" => "Error", "mensaje" => "Algo salió mal, contactese con el administrador del sistema", "tipo" => "error"
            ];
        }

        return response()->json($mensaje);
    }

    public function Eliminar(){
        $datos = json_decode($_POST['data']);
        try {
            $tipo_etiqueta = tipos_etiquetas::find($datos->id);
            $tipo_etiqueta->delete();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se ha eliminado correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }
}
