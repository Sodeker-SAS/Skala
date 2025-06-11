<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\zonas;
use  App\Models\maquinas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class MaquinasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('maquinas.index');
    }

    public function Listar()
    {
        $maquinas = "";
        try {
            $zonas =  DB::table('zonas')
                ->selectRaw('zonas.*')
                ->get();
            $maquinas =  DB::table('maquinas')
                ->select('maquinas.*','zonas.nombre as nombre_zona')
                ->leftjoin('zonas', 'maquinas.id_zona', '=', 'zonas.id')
                ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success", "zonas" => $zonas, "maquinas" => $maquinas];
        } catch (\Exception $e) {
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "zonas" => $zonas];
        }
        return json_encode($mensaje);
    }

    public function Crear()
    {
        $datos = json_decode($_POST['data']);
        try {
                DB::table('maquinas')->insert([
                    'nombre' => $datos->nombre,
                    'id_zona' => $datos->id_zona,
                ]);
                $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta, el correo ya existe en el sistema", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function Eliminar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $maquina = maquinas::find($datos->id);
            $maquina->delete();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se eliminó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        $maquina = "";
        try {
            $maquina = DB::table('maquinas')
                ->select('maquinas.*','zonas.nombre as nombre_zona')
                ->leftjoin('zonas', 'maquinas.id_zona', '=', 'zonas.id')
                ->where('maquinas.id', $datos->id)
                ->first();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success", "maquina" => $maquina];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta", "Tipo" => "error", "maquina" => $maquina];
        }
        return json_encode($mensaje);
    }

    public function Actualizar()
    {
        $datos = json_decode($_POST['data']);
        try {
            DB::table('maquinas')
                ->where('id', $datos->id)
                ->update([
                    'nombre' => $datos->nombre,
                    'id_zona' => $datos->id_zona,
            ]);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se actualizó el registro de manera correcta", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
}
