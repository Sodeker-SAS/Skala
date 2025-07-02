<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\configuraciones_cotizaciones;
use App\Models\configuraciones_cotizaciones_lines;
date_default_timezone_set('America/Bogota');

class ConfiguracionesCotizacionesController extends Controller
{
    public function index()
    {
        // Aquí puedes implementar la lógica para mostrar las configuraciones de cotizaciones
        return view('configuraciones_cotizaciones.index');
    }
    public function Listar(){
        $configuraciones_cotizaciones = [];
        try {
            $configuraciones_cotizaciones = DB::table('configuraciones_cotizaciones')
                ->leftJoin('configuraciones_cotizaciones_zonas', 'configuraciones_cotizaciones.id_zona', '=', 'configuraciones_cotizaciones_zonas.id')
                ->leftJoin('tipos_iva', 'configuraciones_cotizaciones.id_tipo_iva', '=', 'tipos_iva.id')
                ->leftJoin('configuraciones_cotizaciones_rangos', 'configuraciones_cotizaciones_rangos.id', '=', 'configuraciones_cotizaciones.id_rango')
                ->select(
                    'configuraciones_cotizaciones.id',
                    'configuraciones_cotizaciones.codigo',
                    'configuraciones_cotizaciones.descripcion',
                    'configuraciones_cotizaciones.estado',
                    'configuraciones_cotizaciones.created_at',
                    'configuraciones_cotizaciones_zonas.descripcion as nombre_zona',
                    'tipos_iva.descripcion as nombre_tipo_iva',
                    'configuraciones_cotizaciones_rangos.descripcion as nombre_rango'
                )
                ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "configuraciones_cotizaciones" => $configuraciones_cotizaciones
            ];
        }catch(\Exception $e){
            dd($e);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "configuraciones_cotizaciones" => $configuraciones_cotizaciones
            ];
        }
        return json_encode($mensaje);
    }
    public function ListarDatosInicialesConfiguraciones(){
        $zonas = [];
        $tipos_iva = [];
        $rangos = [];
        try {
            $zonas = DB::table('configuraciones_cotizaciones_zonas')
                ->select('id', 'descripcion')
                ->where('estado', 1)
                ->get();
            $tipos_iva = DB::table('tipos_iva')
                ->select('id', 'descripcion')
                ->where('estado', 1)
                ->get();
            $rangos = DB::table('configuraciones_cotizaciones_rangos')
                ->select('id', 'descripcion')
                ->where('estado', 1)
                ->get();
            $rubros = DB::table('configuraciones_cotizaciones_rubros')
                ->select('id', 'descripcion')
                ->where('estado', 1)
                ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "zonas" => $zonas, "tipos_iva" => $tipos_iva, "rangos" => $rangos, "rubros" => $rubros
            ];
        }catch(\Exception $e){
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "zonas" => $zonas, "tipos_iva" => $tipos_iva, "rangos" => $rangos, "rubros" => $rubros
            ];
        }
        return json_encode($mensaje);
    }
    public function Guardar(){
        $datos = json_decode($_POST['data']);
        try {
            $configuracion_cotizacion = new configuraciones_cotizaciones();
            $configuracion_cotizacion->codigo = $datos->codigo ?? null;
            $configuracion_cotizacion->descripcion = $datos->descripcion ?? null;
            $configuracion_cotizacion->id_rango = $datos->id_rango ?? null;
            $configuracion_cotizacion->id_zona = $datos->id_zona ?? null;
            $configuracion_cotizacion->id_tipo_iva = $datos->id_tipo_iva ?? null;
            $configuracion_cotizacion->estado = $datos->estado;
            $configuracion_cotizacion->created_at = date('Y-m-d H:i:s');
            $configuracion_cotizacion->updated_at = date('Y-m-d H:i:s');
            $configuracion_cotizacion->id_usuario_crea = auth()->user()->id ?? null;
            $configuracion_cotizacion->id_usuario_modifica = auth()->user()->id ?? null;
            $configuracion_cotizacion->save();

            foreach ($datos->configuraciones_cotizaciones_lines as $dato) {
                $configuracion_cotizacion_line = new configuraciones_cotizaciones_lines();
                $configuracion_cotizacion_line->id_configuracion_cotizacion = $configuracion_cotizacion->id;
                $configuracion_cotizacion_line->codigo = $dato->codigo ?? null;
                $configuracion_cotizacion_line->id_rubro = $dato->id_rubro ?? null;
                $configuracion_cotizacion_line->porcentaje = $dato->porcentaje ?? null;
                $configuracion_cotizacion_line->is_variable = $dato->is_variable == true ? 1 : 0;
                $configuracion_cotizacion_line->estado = 1;
                $configuracion_cotizacion_line->created_at = date('Y-m-d H:i:s');
                $configuracion_cotizacion_line->updated_at = date('Y-m-d H:i:s');
                $configuracion_cotizacion_line->id_usuario_crea = auth()->user()->id ?? null;
                $configuracion_cotizacion_line->id_usuario_modifica = auth()->user()->id ?? null;
                $configuracion_cotizacion_line->save();
            }

            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se guardó el registro correctamente", "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function Mostrar(){
        $datos = json_decode($_POST['data']);
        $configuracion_cotizacion = "";
        $configuracion_cotizacion_lines = [];
        try {
            $configuracion_cotizacion = configuraciones_cotizaciones::find($datos->id);
            $configuracion_cotizacion_lines = configuraciones_cotizaciones_lines::where('id_configuracion_cotizacion', $datos->id)->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se listó correctamente", "Tipo" => "success", "configuracion_cotizacion" => $configuracion_cotizacion, "configuracion_cotizacion_lines" => $configuracion_cotizacion_lines
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error", "configuracion_cotizacion" => $configuracion_cotizacion, "configuracion_cotizacion_lines" => $configuracion_cotizacion_lines
            ];
        }
        return json_encode($mensaje);
    }
    public function Actualizar(){
        $datos = json_decode($_POST['data']);
        try {
            $configuracion_cotizacion = configuraciones_cotizaciones::find($datos->id);
            $configuracion_cotizacion->codigo = $datos->codigo ?? null;
            $configuracion_cotizacion->descripcion = $datos->descripcion ?? null;
            $configuracion_cotizacion->id_zona = $datos->id_zona ?? null;
            $configuracion_cotizacion->id_rango = $datos->id_rango ?? null;
            $configuracion_cotizacion->id_tipo_iva = $datos->id_tipo_iva ?? null;
            $configuracion_cotizacion->estado = $datos->estado;
            $configuracion_cotizacion->updated_at = date('Y-m-d H:i:s');
            $configuracion_cotizacion->id_usuario_modifica = auth()->user()->id ?? null;
            $configuracion_cotizacion->save();
            // Eliminar las líneas existentes
            configuraciones_cotizaciones_lines::where('id_configuracion_cotizacion', $datos->id)->delete();
            // Guardar las nuevas líneas
            foreach ($datos->configuraciones_cotizaciones_lines as $dato) {
                $configuracion_cotizacion_line = new configuraciones_cotizaciones_lines();
                $configuracion_cotizacion_line->id_configuracion_cotizacion = $configuracion_cotizacion->id;
                $configuracion_cotizacion_line->codigo = $dato->codigo ?? null;
                $configuracion_cotizacion_line->id_rubro = $dato->id_rubro ?? null;
                $configuracion_cotizacion_line->porcentaje = $dato->porcentaje ?? null;
                $configuracion_cotizacion_line->is_variable = $dato->is_variable == true ? 1 : 0;
                $configuracion_cotizacion_line->estado = 1;
                $configuracion_cotizacion_line->created_at = date('Y-m-d H:i:s');
                $configuracion_cotizacion_line->updated_at = date('Y-m-d H:i:s');
                $configuracion_cotizacion_line->id_usuario_crea = auth()->user()->id ?? null;
                $configuracion_cotizacion_line->id_usuario_modifica = auth()->user()->id ?? null;
                $configuracion_cotizacion_line->save();
            }
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro correctamente", "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function Eliminar(){
        $datos = json_decode($_POST['data']);
        try {
            // Eliminar líneas primero
            configuraciones_cotizaciones_lines::where('id_configuracion_cotizacion', $datos->id)->delete();

            // Luego eliminar la configuración principal
            configuraciones_cotizaciones::where('id', $datos->id)->delete();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta" => "Se eliminó el registro correctamente", "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
}
