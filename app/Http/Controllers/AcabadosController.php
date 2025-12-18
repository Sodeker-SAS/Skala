<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\acabados;
use Illuminate\Support\Facades\Auth;

date_default_timezone_set('America/Bogota');

class AcabadosController extends Controller
{
    public function index()
    {
        return view('acabados.index');
    }

    public function Listar()
    {
        try {
            $acabados = acabados::all();

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se listó correctamente",
                "Tipo" => "success",
                "acabados" => $acabados
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salio mal contacte con al administrador del sistema.",
                "Tipo" => "error",
                "error" => $th->getMessage()
            ];
        }
        return json_encode($mensaje);
    }

    public function Guardar()
    {
        $datos = json_decode($_POST['data']);
        try {
            
            $acabados = acabados::create([
                'codigo' => $datos->codigo,
                'descripcion' => $datos->descripcion,
                'tratamiento_fppro' => $datos->tratamiento_fppro,
                'observaciones' => $datos->observaciones,
                'proveedor' => $datos->proveedor,
                'codigo_proveedor' => $datos->codigo_proveedor,
                'tipo' => $datos->tipo,
                'precio_cotizador' => $datos->precio,
                'estado' => $datos->estado,
                'id_usuario_crea' => Auth::user()->id,
                'id_usuario_modifica' => Auth::user()->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se guardó correctamente",
                "Tipo" => "success",
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salio mal contacte con al administrador del sistema.",
                "Tipo" => "error",
                "error" => $th->getMessage()
            ];
        }
        return json_encode($mensaje);
    }

    public function Mostrar() {
        try {
            $datos = json_decode($_POST['data']);
            $acabado = acabados::find($datos->id);
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se mostró correctamente",
                "Tipo" => "success",
                "acabado" => $acabado
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salio mal contacte con al administrador del sistema.",
                "Tipo" => "error",
                "error" => $th->getMessage()
            ];
        }
        return json_encode($mensaje);
        
    }

    public function Actualizar() {
        $datos = json_decode($_POST['data']);
        try {
            $acabado = acabados::find($datos->id);
            $acabado->codigo = $datos->codigo;
            $acabado->descripcion = $datos->descripcion;
            $acabado->tratamiento_fppro = $datos->tratamiento_fppro;
            $acabado->observaciones = $datos->observaciones;
            $acabado->proveedor = $datos->proveedor;
            $acabado->codigo_proveedor = $datos->codigo_proveedor;
            $acabado->tipo = $datos->tipo;
            $acabado->precio_cotizador = $datos->precio;
            $acabado->estado = $datos->estado;
            $acabado->id_usuario_modifica = Auth::user()->id;
            $acabado->updated_at = date('Y-m-d H:i:s');
            $acabado->save();
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se actualizó correctamente",
                "Tipo" => "success",
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salio mal contacte con al administrador del sistema.",
                "Tipo" => "error",
                "error" => $th->getMessage()
            ];
        }
        return json_encode($mensaje);
    }

    public function Eliminar() {
        $datos = json_decode($_POST['data']);
        try {
            $acabado = acabados::find($datos->id);
            $acabado->estado = 0;
            $acabado->id_usuario_modifica = Auth::user()->id;
            $acabado->updated_at = date('Y-m-d H:i:s');
            $acabado->save();

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se eliminó correctamente",
                "Tipo" => "success",
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salio mal contacte con al administrador del sistema.",
                "Tipo" => "error",
                "error" => $th->getMessage()
            ];
        }
        return json_encode($mensaje);
    }
}
