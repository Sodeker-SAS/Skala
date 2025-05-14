<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Models\plantillas;

date_default_timezone_set('America/Bogota');

class PlantillaController extends Controller
{
    public function index()
    {
        return view('plantillas.index');
    }
    
    public function Listar() {
        $plantillas = DB::table('plantillas')->get();
        try{
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "plantillas" => $plantillas
            ]; 
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "plantillas" => $plantillas
            ]; 
        }
        return json_encode($mensaje);       
    }

    public function Guardar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth::user()->id;
        // dd($datos);
        try {
            $plantilla = new plantillas();
            $plantilla->responsable = $datos->responsable;
            $plantilla->prefijo = $datos->prefijo;
            $plantilla->condiciones = $datos->condiciones;
            $plantilla->porcentaje_desperdicio = $datos->porcentaje_desperdicio;
            $plantilla->porcentaje_ruptura = $datos->porcentaje_ruptura;
            $plantilla->id_usuario_crea = $userId;
            $plantilla->id_usuario_modifica = $userId;
            $plantilla->created_at = date('Y-m-d H:i:s');
            $plantilla->updated_at = date('Y-m-d H:i:s');
            $plantilla->save();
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
            $plantilla = plantillas::find($datos->id);
            // dd($sistema, $adjuntos);
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"La respuesta ha sido correcta", "tipo"=>"success", "plantilla" => $plantilla
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"La respuesta NO ha sido correcta", "tipo"=>"error", "plantilla" => $plantilla
            ];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos=json_decode($_POST['data']);
        $userId = auth()->id();
        try {
            // dd($datos->id);
            $plantilla = plantillas::find($datos->id);
            $plantilla->responsable = $datos->responsable;
            $plantilla->prefijo = $datos->prefijo;
            $plantilla->condiciones = $datos->condiciones;
            $plantilla->porcentaje_desperdicio = $datos->porcentaje_desperdicio;
            $plantilla->porcentaje_ruptura = $datos->porcentaje_ruptura;
            $plantilla->id_usuario_modifica = $userId;
            $plantilla->updated_at = date('Y-m-d H:i:s');
            $plantilla->save();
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
            $plantilla = plantillas::find($datos->id);
            $plantilla->delete();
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
