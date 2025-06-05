<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\operarios;
use  App\Models\Role;
//use App\Models\sucursales;
use Illuminate\Support\Facades\DB;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class OperariosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('operarios.index');
    }
    public function Listar()
    {
        $operarios = "";
        $roles = "";
        try {
            $roles =  DB::table('roles')
                ->select('roles.*')
                ->get();
            $operarios =  DB::table('operarios')
                // ->select('users.*')
                ->selectRaw('operarios.id,operarios.nombre,operarios.identificacion,operarios.estado, roles.description as rol')
                ->join('roles', 'roles.id', '=', 'operarios.rol')
                ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success", "operarios" => $operarios,"roles" => $roles];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "operarios" => $operarios];
        }
        return json_encode($mensaje);
    }

    public function Eliminar()
    {
        $datos = json_decode($_POST['data']);
        // $datos = json_decode($_POST['data']);
        try {
            $operario = operarios::find($datos->id);
            $operario->delete();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se eliminó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function Crear()
    {
        $datos = json_decode($_POST['data']);
        try {
            if (!DB::table('operarios')->where('identificacion', $datos->identificacion)->exists()) {
                DB::table('operarios')->insert([
                    'identificacion' => $datos->identificacion,
                    'nombre' => $datos->nombre,
                    'rol' => $datos->rol,
                    'estado' => $datos->estado,
                ]);
                $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success"];
            } else {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "La identificación ya existe", "Tipo" => "error"];
            }
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta, el correo ya existe en el sistema", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function CrearOperarioConCredenciales()
    {
        $datos = json_decode($_POST['data']);
        dd("entra", $datos);
        try {
            if (!DB::table('operarios')->where('identificacion', $datos->identificacion)->exists()) {
                DB::table('operarios')->insert([
                    'identificacion' => $datos->identificacion,
                    'nombre' => $datos->nombre,
                    'rol' => $datos->rol,
                    'estado' => $datos->estado,
                ]);
                $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success"];
            } else {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "La identificación ya existe", "Tipo" => "error"];
            }
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta, el correo ya existe en el sistema", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        $operario = "";
        try {
            $operario = DB::table('operarios')
                ->select('operarios.id','operarios.nombre', 'operarios.identificacion', 'operarios.estado', 'operarios.rol as rol')
                ->where('id', $datos->id)
                ->first();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success", "operario" => $operario];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta", "Tipo" => "error", "operario" => $operario];
        }
        return json_encode($mensaje);
    }

    public function Actualizar()
    {
        $datos = json_decode($_POST['data']);
        try {
            DB::table('operarios')
                ->where('id', $datos->id)
                ->update([
                    'nombre' => $datos->nombre,
                    'identificacion' => $datos->identificacion,
                    'rol' => $datos->rol,
                    'estado' => $datos->estado,
            ]);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se actualizó el registro de manera correcta", "Tipo" => "error"];
            // dd($e);
        }
        return json_encode($mensaje);
        //para imprimir de en la consola en network
    }
}
