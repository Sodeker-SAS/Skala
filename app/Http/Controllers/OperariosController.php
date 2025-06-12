<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\operarios;
use  App\Models\Role;
use  App\Models\User;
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
        $maquinas = "";
        try {
            $roles =  DB::table('roles')
                ->select('roles.*')
                ->get();
            $operarios =  DB::table('operarios')
                // ->select('users.*')
                ->selectRaw('operarios.id,operarios.nombre,operarios.identificacion,operarios.estado, roles.description as rol')
                ->join('roles', 'roles.id', '=', 'operarios.rol')
                ->get();
            $maquinas =  DB::table('maquinas')
                ->select('maquinas.*')
                ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success", "operarios" => $operarios,"roles" => $roles, "maquinas" => $maquinas];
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
        try {
            $operario = operarios::find($datos->id);
            $user = DB::table('users')
                ->where('identificacion', $operario->identificacion)
                ->first();
            if ($user){
                DB::table('role_user')
                    ->where('user_id', $user->id)
                    ->delete();
                DB::table('users')
                    ->where('id', $user->id)
                    ->delete();
            }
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
        $correo = $datos->correo;
        if ($correo == null || $correo == "") {
            $correo = null;
        }
        try {
            if (!DB::table('operarios')->where('identificacion', $datos->identificacion)->exists() && !DB::table('users')->where('identificacion', $datos->identificacion)->exists()) {
                DB::table('operarios')->insert([
                    'identificacion' => $datos->identificacion,
                    'nombre' => $datos->nombre,
                    'rol' => $datos->rol,
                    'estado' => $datos->estado,
                    'maquina' => $datos->maquina,
                    'correo' => $datos->correo,
                ]);

                if($datos->correo){
                    $password =OperariosController::generatePassword(8);
                    $existe=DB::table('users')
                        ->Where('email','=',$datos->correo)
                        ->get();
                    if (count($existe) > 0) {
                        $mensaje = ["Titulo" => "Alerta", "Respuesta" => "El correo ya existe en el sistema", "Tipo" => "warning"];
                        return json_encode($mensaje);
                    }
                    $user = User::create([
                        'name' => $datos->nombre,
                        'email' => $datos->correo,
                        'password' => bcrypt($password),
                        'identificacion' => $datos->identificacion,
                        'estado' => 1,
                        'bpass' => $datos->identificacion,
                        'bpass' =>$password,
                    ]);
                    $user
                        ->roles()
                        ->attach(Role::where('id', $datos->rol)->first());
                }else {
                    $password = null;
                }
                $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success","user" =>$datos->correo,"correo" => $datos->correo, "password" => $password];
                } else {
                $mensaje = ["Titulo" => "Error", "Respuesta" => "La identificación ya existe", "Tipo" => "error"];
            }
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        $operario = "";
        try {
            $operario = DB::table('operarios')
                ->select('operarios.id','operarios.nombre', 'operarios.identificacion', 'operarios.estado', 'operarios.rol as rol','operarios.maquina as maquina','operarios.correo as correo')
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
            $operario = DB::table('operarios')
                ->where('id', $datos->id)
                ->first();
            $identificacion = $operario->identificacion;
            // dd($identificacion);
          
            DB::table('operarios')
                ->where('id', $datos->id)
                ->update([
                    'nombre' => $datos->nombre,
                    'identificacion' => $datos->identificacion,
                    'rol' => $datos->rol,
                    'estado' => $datos->estado,
                    'maquina' => $datos->maquina,
                    'correo' => $datos->correo,
            ]);
            $user = DB::table('users')
                ->where('identificacion', $identificacion)
                ->first();

            if ($user) {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'name' => $datos->nombre,
                        'identificacion' => $datos->identificacion,
                        'estado' => $datos->estado,
                        'email' => $datos->correo,
                    ]);
                $role = DB::table('role_user')->where('user_id', $user->id)
                    ->update(['role_id' => $datos->rol]);
            }
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se actualizó el registro de manera correcta", "Tipo" => "error"];
            // dd($e);
        }
        return json_encode($mensaje);
        //para imprimir de en la consola en network
    }

    public function generatePassword($length= 8)
    {
        $key = "";
        $pattern = "1234567890abcdefghijklmnopqrstuvwxyz";
        $max = strlen($pattern)-1;
        for($i = 0; $i < $length; $i++){
            $key .= substr($pattern, mt_rand(0,$max), 1);
        }
        return $key;
    }
}
