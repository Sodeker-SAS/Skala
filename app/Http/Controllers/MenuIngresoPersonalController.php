<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\asistencia_obras;

date_default_timezone_set('America/Bogota');

class MenuIngresoPersonalController extends Controller
{
    public function index()
    {
        return view('menu_ingreso_personal.index');
    }
    public function GuardarIngresoPersonal(){
        $datos = json_decode($_POST['data']);
        $id_usuario = Auth::user()->id;
        try {
            $asistencia_obra = new asistencia_obras();
            $asistencia_obra->tipo = 1; //tipo 1 para ingresos
            $asistencia_obra->id_obra = $datos->id_obra;
            $asistencia_obra->id_personal = $datos->id_personal;
            $asistencia_obra->fecha_ingreso = $datos->fecha_ingreso;
            $asistencia_obra->hora_ingreso = $datos->hora_ingreso;
            $asistencia_obra->observaciones = $datos->observaciones;
            $asistencia_obra->id_usuario_crea = $id_usuario;
            $asistencia_obra->id_usuario_modifica = $id_usuario;
            $asistencia_obra->created_at = date('Y-m-d H:i:s');
            $asistencia_obra->updated_at = date('Y-m-d H:i:s');
            $asistencia_obra->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo el ingreso correctamente.","Tipo"=>"success"];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarIngresos(){
        $datos = json_decode($_POST['data']);
        try {
            // $asistencia_obras = DB::table('asistencia_obras')
            //                     ->leftJoin('personales', 'asistencia_obras.id_personal', '=', 'personales.id')
            //                     ->select('asistencia_obras.*', 'personales.nombre', 'personales.identificacion')
            //                     ->where('asistencia_obras.id_obra', $datos->id_obra)
            //                     ->get();
            $asistencia_obras = DB::table('asistencia_obras')
                ->leftJoin('personales', 'asistencia_obras.id_personal', '=', 'personales.id')
                ->select('asistencia_obras.*', 'personales.nombre', 'personales.identificacion')
                ->where('asistencia_obras.id_obra', $datos->id_obra)
                ->where(function ($query) {
                    $query->whereDate('asistencia_obras.fecha_ingreso', '=', date('Y-m-d'))
                        ->orWhere(function ($sub) {
                        $sub->whereNull('asistencia_obras.fecha_salida')
                            ->where('asistencia_obras.tipo', '<>', 2);
                    });
                })
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo la información correctamente","Tipo"=>"success", "asistencia_obras" => $asistencia_obras];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ReportarSalida(){
        $datos = json_decode($_POST['data']);
        $id_usuario = Auth::user()->id;
        try {
            $asistencia_obra = asistencia_obras::find($datos->id_asistencia_obra);
            $asistencia_obra->fecha_salida = $datos->fecha_salida;
            $asistencia_obra->hora_salida = $datos->hora_salida;
            $asistencia_obra->id_usuario_modifica = $id_usuario;
            $asistencia_obra->updated_at = date('Y-m-d H:i:s');
            $asistencia_obra->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se reporto la salida correctamente.","Tipo"=>"success"];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarAusenciaPersonal(){
        $datos = json_decode($_POST['data']);
        $id_usuario = Auth::user()->id;
        try {
            $asistencia_obra = new asistencia_obras();
            $asistencia_obra->tipo = 2; //tipo 2 para ausencias
            $asistencia_obra->fecha_ingreso = date('Y-m-d');
            $asistencia_obra->hora_ingreso = date('H:i:s');
            $asistencia_obra->id_obra = $datos->id_obra;
            $asistencia_obra->id_personal = $datos->id_personal;
            $asistencia_obra->novedad = $datos->novedad;
            $asistencia_obra->observaciones = $datos->observaciones;
            $asistencia_obra->id_usuario_crea = $id_usuario;
            $asistencia_obra->id_usuario_modifica = $id_usuario;
            $asistencia_obra->created_at = date('Y-m-d H:i:s');
            $asistencia_obra->updated_at = date('Y-m-d H:i:s');
            $asistencia_obra->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo la ausencia correctamente.","Tipo"=>"success"];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
}
