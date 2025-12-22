<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\conductores;
date_default_timezone_set('America/Bogota');
class ConductoresController extends Controller
{
    public function index()
    {
        return view('conductores.index');
    }

    public function Listar()
    {
        $conductores = "";
        try {
            $conductores =  conductores::all();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success", "conductores" => $conductores];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "conductores" => $conductores];
        }
        return json_encode($mensaje);
    }

    public function Guardar()
    {
        $datos = json_decode($_POST['data']);
        $id_usuario_crea = Auth::user()->id;
        try {
            $conductor = conductores::create([
                'identificacion' => ($datos->identificacion),
                'nombre' => ($datos->nombre),
                'apellido' => ($datos->apellido),
                'id_usuario_crea' => $id_usuario_crea,              
            ]);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "El registro se guardó correctamente", "Tipo" => "success", "conductor" => $conductor];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function Eliminar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $conductores = conductores::find($datos->id);
            $conductores->delete();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se eliminó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        $conductores = "";
        try {
            $conductores = conductores::find($datos->id);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success", "conductores" => $conductores];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta", "Tipo" => "error", "conductores" => $conductores];
        }
        return json_encode($mensaje);
    }

    public function Actualizar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $conductores = conductores::find($datos->id);
            $conductores -> identificacion = ($datos -> identificacion);        
            $conductores -> nombre = ($datos -> nombre);        
            $conductores -> apellido = ($datos -> apellido);        
            $conductores->save();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se actualizó el registro de manera correcta", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
}