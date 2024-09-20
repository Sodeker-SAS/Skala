<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\tipos_vehiculos;
date_default_timezone_set('America/Bogota');
class TiposVehiculosController extends Controller
{
    public function index()
    {
        return view('tipos_vehiculos.index');
    }
    public function Listar()
    {
        $lista_tipos_vehiculos = "";
        try {
            $lista_tipos_vehiculos =  tipos_vehiculos::all();
            $tipoUser = Auth::user()->roles->first()->name;
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success", "lista_tipos_vehiculos" => $lista_tipos_vehiculos, "tipoUser" => $tipoUser];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "lista_tipos_vehiculos" => $lista_tipos_vehiculos, "tipoUser" => $tipoUser];
        }
        return json_encode($mensaje);
    }
    public function Guardar()
    {
        $datos = json_decode($_POST['data']);
        $id_usuario_crea = Auth::user()->id;
        try {
            $listavehiculos = tipos_vehiculos::create([
                'descripcion' => strtoupper($datos->descripcion),
                'estado' => $datos->estado,
                'id_usuario_crea' => $id_usuario_crea,              
            ]);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "El registro se guardó correctamente", "Tipo" => "success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function Eliminar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $tipos_vehiculos = tipos_vehiculos::find($datos->id);
            $tipos_vehiculos->delete();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se eliminó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        $tipos_vehiculos = "";
        try {
            $tipos_vehiculos = tipos_vehiculos::find($datos->id);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success", "tipos_vehiculos" => $tipos_vehiculos];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta", "Tipo" => "error", "tipos_vehiculos" => $tipos_vehiculos];
        }
        return json_encode($mensaje);
    }
    public function Actualizar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $tipos_vehiculos = tipos_vehiculos::find($datos->id);
            $tipos_vehiculos -> descripcion = strtoupper($datos -> descripcion);
            $tipos_vehiculos -> estado = $datos -> estado;           
            $tipos_vehiculos->save();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se actualizó el registro de manera correcta", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
}