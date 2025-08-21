<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\adicionales_cotizaciones;
date_default_timezone_set('America/Bogota');

class AdicionalesCotizacionesController extends Controller
{
    public function index()
    {
        return view('adicionales_cotizaciones.index');
    }

    public function Listar() {
        $adicionales_cotizaciones = [];
        $unidades = [];
        try {
            $adicionales_cotizaciones = DB::table('adicionales_cotizaciones')
                ->join('unidades', 'adicionales_cotizaciones.id_unidad', '=', 'unidades.id')
                ->select('adicionales_cotizaciones.id', 'adicionales_cotizaciones.descripcion', 'adicionales_cotizaciones.precio', 'adicionales_cotizaciones.estado', 'unidades.codigo as unidad')
                ->get();
            $unidades = DB::table('unidades')->select('id', 'codigo')->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "adicionales_cotizaciones" => $adicionales_cotizaciones, "unidades" => $unidades
            ];
        } catch (\Exception $e) {
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error", "adicionales_cotizaciones" => $adicionales_cotizaciones, "unidades" => $unidades
            ];
        }
        return json_encode($mensaje);
    }

    public function Guardar() {
        $datos = json_decode($_POST['data']);
        try {
            $adicional = new adicionales_cotizaciones();
            $adicional->descripcion = $datos->descripcion;
            $adicional->precio = $datos->precio;
            $adicional->id_unidad = $datos->id_unidad;
            $adicional->estado = $datos->estado == true ? 1 : 0;
            $adicional->id_usuario_crea = Auth::id();
            $adicional->id_usuario_modifica = Auth::id();
            $adicional->created_at = date('Y-m-d H:i:s');
            $adicional->updated_at = date('Y-m-d H:i:s');
            $adicional->save();
            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "Se guardó el registro correctamente", "tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo" => "Error", "mensaje" => "Algo salió mal, contacte con el administrador del sistema.", "tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Mostrar() {
        $datos = json_decode($_POST['data']);
        try {
            $adicional_cotizacion = DB::table('adicionales_cotizaciones')
                ->where('id', $datos->id)
                ->select('id', 'descripcion', 'precio', 'id_unidad', 'estado')
                ->first();
            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "La respuesta ha sido correcta", "tipo" => "success", "adicional_cotizacion" => $adicional_cotizacion
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo" => "Error", "mensaje" => "Algo salió mal, contacte con el administrador del sistema.", "tipo" => "error", "adicional_cotizacion" => null
            ];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(Request $request) {
        $datos = json_decode($request->data);
        try {
            $adicional = adicionales_cotizaciones::find($datos->id);
            $adicional->descripcion = $datos->descripcion;
            $adicional->precio = $datos->precio;
            $adicional->id_unidad = $datos->id_unidad;
            $adicional->estado = $datos->estado == true ? 1 : 0;
            $adicional->id_usuario_modifica = Auth::id();
            $adicional->updated_at = date('Y-m-d H:i:s');
            $adicional->save();
            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "Se ha actualizado correctamente", "tipo" => "success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo" => "Error", "mensaje" => "Algo salió mal, contacte con el administrador del sistema.", "tipo" => "error"
            ];
        }
        return response()->json($mensaje);
    }

    public function Eliminar() {
        $datos = json_decode($_POST['data']);
        try {
            $adicional = adicionales_cotizaciones::find($datos->id);
            if ($adicional) {
                $adicional->delete();
                $mensaje = [
                    "titulo" => "Éxito", "mensaje" => "Se ha eliminado correctamente", "tipo" => "success"
                ];
            } else {
                $mensaje = [
                    "titulo" => "Error", "mensaje" => "Algo salió mal, contacte con el administrador del sistema.", "tipo" => "error"
                ];
            }
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo" => "Error", "mensaje" => "Algo salió mal, contacte con el administrador del sistema.", "tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function CambiarEstadoAdicionalCotizacion(Request $request) {
        $datos = json_decode($_POST['data']);
        try {
            $adicional = adicionales_cotizaciones::find($datos->id);
            if ($adicional) {
                $adicional->estado = $datos->estado;
                $adicional->id_usuario_modifica = Auth::id();
                $adicional->updated_at = date('Y-m-d H:i:s');
                $adicional->save();
            }
            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "El estado se ha cambiado correctamente", "tipo" => "success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo" => "Error", "mensaje" => "Algo salió mal, contacte con el administrador del sistema.", "tipo" => "error"
            ];
        }
        return response()->json($mensaje);
    }
}
