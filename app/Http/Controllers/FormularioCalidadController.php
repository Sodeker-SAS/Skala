<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\formulario_calidad;

class FormularioCalidadController extends Controller
{
    public function index()
    {
        return view('formulario_calidad.index');
    }
    public function ListarFormularioCalidad(){
        $datos = json_decode($_POST['data']);
        $formulario_calidad = [];
        $sistemas = [];
        try {
            $query = DB::table('formulario_calidad');
            if (!isset($datos->modulo) || $datos->modulo != 'formulario-calidad') {
                $query->where('estado', 1);
            }
            $formulario_calidad = $query->get();
            $sistemas = DB::table('produccion_sistemas')
                ->select('id', 'descripcion')
                ->whereRaw("LOWER(TRIM(descripcion)) != 'sin definir'")
                ->orderBy('descripcion')
                ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "formulario_calidad" => $formulario_calidad, "sistemas" => $sistemas
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "formulario_calidad" => $formulario_calidad, "sistemas" => $sistemas
            ];
        }
        return json_encode($mensaje);
    }
    public function GuardarFormularioCalidad(){
        $datos = json_decode($_POST['data']);
        try {
            $formulario_calidad = new formulario_calidad();
            $formulario_calidad->descripcion = $datos->descripcion;
            $formulario_calidad->ids_sistemas_produccion = $datos->ids_sistemas_produccion ?? [];
            $formulario_calidad->estado = $datos->estado;
            $formulario_calidad->id_usuario_crea = Auth::user()->id;
            $formulario_calidad->id_usuario_modifica = Auth::user()->id;
            $formulario_calidad->created_at = date('Y-m-d H:i:s');
            $formulario_calidad->updated_at = date('Y-m-d H:i:s');
            $formulario_calidad->save();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se guardó correctamente", "Tipo" => "success"
            ];
        } catch (\Exception $e) {
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function ActualizarFormularioCalidad(){
        $datos = json_decode($_POST['data']);
        try {
            $formulario_calidad = formulario_calidad::find($datos->id);
            $formulario_calidad->descripcion = $datos->descripcion;
            $formulario_calidad->ids_sistemas_produccion = $datos->ids_sistemas_produccion ?? [];
            $formulario_calidad->estado = $datos->estado;
            $formulario_calidad->id_usuario_modifica = Auth::user()->id;
            $formulario_calidad->updated_at = date('Y-m-d H:i:s');
            $formulario_calidad->save();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se actualizó correctamente", "Tipo" => "success"
            ];
        } catch (\Exception $e) {
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function MostrarFormularioCalidad(){
        $datos = json_decode($_POST['data']);
        try {
            $formulario_calidad = formulario_calidad::find($datos->id);
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se encontró el registro", "Tipo" => "success", "formulario_calidad" => $formulario_calidad
            ];
        } catch (\Exception $e) {
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "No se encontró el registro", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function EliminarFormularioCalidad(){
        $datos = json_decode($_POST['data']);
        try {
            $formulario_calidad = formulario_calidad::find($datos->id);
            $formulario_calidad->delete();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se eliminó correctamente", "Tipo" => "success"
            ];
        } catch (\Exception $e) {
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
}
