<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Models\tipologias;

date_default_timezone_set('America/Bogota');

class TipologiaController extends Controller
{
    public function index()
    {
        return view('tipologias.index');
    }
    
    public function Listar() {
        $tipologias = DB::table('tipologias')->get();
        try{
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "tipologias" => $tipologias
            ]; 
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "tipologias" => $tipologias
            ]; 
        }
        return json_encode($mensaje);       
    }

    public function Guardar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth::user()->id;
        try {
            $tipologia = new tipologias();
            $tipologia->descripcion = $datos->descripcion;
            $tipologia->id_usuario_crea = $userId;
            $tipologia->id_usuario_modifica = $userId;
            $tipologia->created_at = date('Y-m-d H:i:s');
            $tipologia->updated_at = date('Y-m-d H:i:s');
            $tipologia->save();
            // dd($sistema, $adjuntos);
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"El registro se ha guardado correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"algo salió mal, contacta con el administrador.", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Mostrar(){
        $datos=json_decode($_POST['data']);
        try {
            $tipologia = tipologias::find($datos->id);
            // dd($sistema, $adjuntos);
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"La respuesta ha sido correcta", "tipo"=>"success", "tipologia" => $tipologia
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"La respuesta NO ha sido correcta", "tipo"=>"error", "tipologia" => $tipologia
            ];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos=json_decode($_POST['data']);
        $userId = auth()->id();
        try {
            // dd($datos->id);
            $tipologia = tipologias::find($datos->id);
            $tipologia->descripcion = $datos->descripcion;
            $tipologia->id_usuario_modifica = $userId;
            $tipologia->updated_at = date('Y-m-d H:i:s');
            $tipologia->save();
            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "Se ha actualizado correctamente", "tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo" => "Error", "mensaje" => "No se ha actualizado correctamente", "tipo" => "error"
            ];
        }
        return response()->json($mensaje);
    }

    public function Eliminar(){
        $datos = json_decode($_POST['data']);
        try {
            $tipologia = tipologias::find($datos->id);
            $tipologia->delete();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se ha eliminado correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }
}
