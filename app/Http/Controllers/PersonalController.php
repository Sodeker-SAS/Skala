<?php

namespace App\Http\Controllers;
use App\Models\personales;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use App\Imports\personalImport;
use Maatwebsite\Excel\Facades\Excel;
date_default_timezone_set('America/Bogota');

use Illuminate\Http\Request;

class PersonalController extends Controller
{
    public function index(){
        return view("personal.index");
    }

    public function Guardar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        try {
            $existe = personales::where('identificacion', $datos->identificacion)->exists();

        if ($existe) {
            // Si ya existe, retornar un mensaje de error
            $mensaje = [
                "titulo" => "Error",
                "mensaje" => "Ya existe una persona con esta identificación.",
                "tipo" => "error"
            ];
        } else {
            $personal = new personales();
            $personal->nombre = $datos->nombre;
            $personal->identificacion = $datos->identificacion;
            $personal->tipo = $datos->tipo;
            $personal->id_usuario_crea = $userId;
            $personal->id_usuario_modifica = $userId;
            $personal->created_at = date('Y-m-d H:i:s');
            $personal->updated_at = date('Y-m-d H:i:s');
            $personal->save();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se guardó el registro correctamente", "tipo"=>"success", "id_personal" => $personal->id
            ];
        }
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo"=>"Warning", "mensaje"=>"No se guardó el registro correctamente", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function GuardarPersonalImport(){
        // Recupera los datos almacenados en la sesión
        $datosImportados = session('datos_importados');
        // dd($datosImportados);
        $userId = Auth()->id();
        try {
            if ($datosImportados) {
                $datosImportados = json_decode($datosImportados);
                foreach ($datosImportados as $datos) {
                    $personal = new personales();
                    $personal->nombre = $datos->nombre;
                    $personal->identificacion = $datos->identificacion;
                    $personal->tipo = $datos->tipo;
                    $personal->id_usuario_crea = $userId;
                    $personal->id_usuario_modifica = $userId;
                    $personal->created_at = date('Y-m-d H:i:s');
                    $personal->updated_at = date('Y-m-d H:i:s');
                    $personal->save();
                }
            }
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se guardó el registro correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se guardó el registro correctamente", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Listar(){
        try {
            $personal = personales::all();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se listó correctamente", "tipo"=>"success", "personal" => $personal
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se listó correctamente", "tipo"=>"error", "personal" => $personal
            ];
        }
        return json_encode($mensaje);
    }

    public function Mostrar(){
        $datos = json_decode($_POST['data']);
        try {
            $personal = personales::find($datos->id);
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"La respuesta ha sido correcta", "tipo"=>"success", "personal" => $personal
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"La respuesta NO ha sido correcta", "tipo"=>"error", "personal" => $personal
            ];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        try {
            $personal = personales::find($datos->id);
            $personal->nombre = $datos->nombre;
            $personal->identificacion = $datos->identificacion;
            $personal->tipo = $datos->tipo;
            $personal->id_usuario_modifica = $userId;
            $personal->updated_at = date('Y-m-d H:i:s');
            $personal->save();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se ha actualizado correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se ha actualizado correctamente", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        try {
            personales::find($datos->id)->delete();
            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "Se ha eliminado correctamente.", "tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ImportarPersonal(Request $request)
    {
        $datos = json_decode($_POST['data']);
        // $datos = json_decode($_POST['data'], true); // Cambia a true para obtener un array asociativo
        try {
            // Validar que el archivo exista
            $archivoExcel = request()->file('fileDato');
            if (!$archivoExcel) {
                return response()->json(['Titulo' => 'Error', 'Respuesta' => 'No se encontró el archivo.', 'Tipo' => 'error'], 400);
            }
            // dd($archivoExcel);
            // Importación de Excel
            Excel::import(new personalImport(), $archivoExcel);
            $temporales = session('datos_importados');
            $errores = session('errores_importacion');
            $mensajeErrores = "";
            if (!empty($errores)) {
                $mensajeErrores = implode("<br>", json_decode($errores, true));
            }
            // Si hay errores, retornar un mensaje de error
            if (!empty($mensajeErrores)) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'Hubo errores en la importación.',
                    'Tipo' => 'error',
                    'errores' => $mensajeErrores
                ]);
            }
            // Mensaje de éxito
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se importó de manera correcta", "Tipo" => "success", "temporales" => json_decode($temporales)];
            // dd($mensaje);
        } catch (\Throwable $th) {
            // Manejo de excepciones
            dd($th);
            return response()->json(["Titulo" => "Error", "Respuesta" => "Algo salió mal: " . $th->getMessage(), "Tipo" => "error"], 500);
        }
        return response()->json($mensaje); // Devuelve el mensaje como respuesta JSON
    }
}
