<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\vehiculos;
class VehiculosController extends Controller
{
    public function index()
    {
        return view('vehiculos.index');
    }
    public function Listar()
    {
        $listavehiculos = "";
        try {
            $listavehiculos = DB::table('vehiculos')
                            ->leftJoin('tipos_vehiculos', 'vehiculos.id_tipo_vehiculo', '=', 'tipos_vehiculos.id')
                            ->select('vehiculos.*', 'tipos_vehiculos.descripcion as nombreTipoVehiculo')
                            ->get();
            $tipoUser = Auth::user()->roles->first()->name;
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success", "listavehiculos" => $listavehiculos, "tipoUser" => $tipoUser];
        } catch (\Exception $e) {
            // dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "listavehiculos" => $listavehiculos, "tipoUser" => $tipoUser];
        }
        return json_encode($mensaje);
    }
    public function Guardar()
    {
        $datos = json_decode($_POST['data']);
        // Imprime los datos que llegan.
        $id_usuario_crea = Auth::user()->id;
        $fechaCrea = date('Y-m-d');
        try {
            if ($datos->marca == "undefined" || $datos->marca == "") {
                $datos->marca = null;
            }
            if ($datos->modelo == "undefined" || $datos->modelo == "") {
                $datos->modelo = null;
            }
            // Verificar existencia del vehículo por placa
            $existeRegistro = vehiculos::where('descripcion', $datos->descripcion)->exists();
            if ($existeRegistro) {
                // El registro ya existe, devuelve el mensaje
                $mensaje = ["Titulo" => "Alerta", "Respuesta" => "Ya existe un vehículo con la misma placa", "Tipo" => "warning"];
                return json_encode($mensaje);
            }
            // Resto del código para guardar el vehículo
            // ...
            $listavehiculos = vehiculos::create([
                'descripcion' => strtoupper($datos->descripcion),
                'id_tipo_vehiculo' => $datos->id_tipo_vehiculo ?? null,
                'es_propio' => $datos->es_propio,
                'id_usuario_crea' => $id_usuario_crea,
                'fecha_crea' => $fechaCrea,
                'marca' => strtoupper($datos->marca),
                'modelo' => strtoupper($datos->modelo),
            ]);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "El registro se guardó correctamente", "Tipo" => "success", "vehiculo" => $listavehiculos];
        } catch (\Throwable $th) {
            // Imprime el mensaje de error para identificar la causa
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function Eliminar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $vehiculos = vehiculos::find($datos->id);
            $vehiculos->delete();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se eliminó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        $vehiculos = "";
        try {
            $vehiculos = vehiculos::find($datos->id);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success", "vehiculos" => $vehiculos];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta", "Tipo" => "error", "vehiculos" => $vehiculos];
        }
        return json_encode($mensaje);
    }
    public function Actualizar()
    {
        $datos = json_decode($_POST['data']);
        try {
            if ($datos->marca=="undefined" || $datos->marca=="" ) {
                $datos->marca=null;
            }
            if ($datos->modelo=="undefined" || $datos->modelo=="" ) {
                $datos->modelo=null;
            }
            $vehiculos = vehiculos::find($datos->id);
            $vehiculos->descripcion = strtoupper($datos-> descripcion);
            $vehiculos->id_tipo_vehiculo = $datos -> id_tipo_vehiculo;
            $vehiculos->marca = strtoupper($datos->marca);
            $vehiculos->modelo = strtoupper($datos->modelo);
            $vehiculos->es_propio = $datos->es_propio;
            $vehiculos->save();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            // dd($e->getMessage());
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se actualizó el registro de manera correcta", "Tipo" => "error"];
        }
        return json_encode($mensaje);
        //para imprimir de en la consola en network
        //dd($datos);
    }
}