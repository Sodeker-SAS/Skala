<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\control_corte;
use App\Models\control_corte_lines;
use App\Models\control_corte_lines_oks;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ControlCorteController extends Controller
{
    public function index()
    {
        return view('control_corte.index');
    }

    public function GenerarOrdenCorte(){
        $datos = json_decode($_POST['data']);
        try {

            $control_pintura_lines = DB::table('control_pintura_lines')
                ->select('control_pintura_lines.*')
                ->where('control_pintura_lines.id_control_pintura', $datos->id_control_pintura)
                ->get();

            // Agrupar por id_radicado y acabado_requerido
            $grupos = $control_pintura_lines->groupBy(function ($item) {
                return $item->id_radicado . '-' . $item->acabado_requerido;
            });

            foreach ($grupos as $key => $grupo) {
                // Extraer el id_radicado y el acabado_requerido del primer elemento del grupo
                $id_radicado = $grupo->first()->id_radicado;
                $acabado_requerido = $grupo->first()->acabado_requerido;

                $control = control_corte::where('estado', '!=', 0)->orderBy('id', 'desc')->first();
                if ($control) {
                    $consecutivo = (int) $control->consecutivo + 1;
                } else {
                    $consecutivo = 1; // Si no hay registros, empezar desde 001
                }
                // Asegurar que el consecutivo tenga 3 dígitos con ceros a la izquierda
                $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);
                // Crear registro en control_corte por cada combinación única de id_radicado y acabado_requerido
                $control_corte = new control_corte();
                $control_corte->id_control_pintura = $datos->id_control_pintura;
                $control_corte->id_radicado = $id_radicado;
                $control_corte->acabado = $acabado_requerido;
                $control_corte->consecutivo = $consecutivo;
                $control_corte->estado = 1;
                $control_corte->id_usuario_crea = Auth::user()->id;
                $control_corte->id_usuario_modifica = Auth::user()->id;
                $control_corte->created_at = date('Y-m-d H:i:s');
                $control_corte->updated_at = date('Y-m-d H:i:s');
                $control_corte->save();

                // Crear los registros en control_corte_lines para cada línea en el grupo
                foreach ($grupo as $line) {
                    $control_corte_line = new control_corte_lines();
                    $control_corte_line->id_control_corte = $control_corte->id;
                    $control_corte_line->id_control_pintura_line = $line->id;
                    $control_corte_line->cantidad = $line->cantidad_alistada;
                    $control_corte_line->metros_lineales = $line->metros_lineales;
                    $control_corte_line->estado_recibe_corte = null;
                    $control_corte_line->estado_cortado = null;
                    $control_corte_line->id_usuario_crea = Auth::user()->id;
                    $control_corte_line->id_usuario_modifica = Auth::user()->id;
                    $control_corte_line->created_at = date('Y-m-d H:i:s');
                    $control_corte_line->updated_at = date('Y-m-d H:i:s');
                    $control_corte_line->save();
                }
            }


            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se genero la orden de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarControlCorte(){
        $control_corte = [];
        try {
            $control_corte = DB::table('control_corte')
                ->join('radicaciones', 'control_corte.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->select(
                    'control_corte.*',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                )
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","control_corte"=>$control_corte];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlCorte(){
        $datos = json_decode($_POST['data']);
        try {
            $control_corte_lines = DB::table('control_corte_lines')
                ->join('control_pintura_lines', 'control_corte_lines.id_control_pintura_line', '=', 'control_pintura_lines.id')
                ->join('requerimiento_aluminio_perfiles', 'control_pintura_lines.id_requerimiento_aluminio_perfil', '=', 'requerimiento_aluminio_perfiles.id')
                ->select(
                    'control_corte_lines.*',
                    'requerimiento_aluminio_perfiles.codigo as referencia_perfil',
                    DB::raw('(SELECT COALESCE(SUM(cantidad), 0)
                                FROM control_corte_lines_oks
                                WHERE control_corte_lines_oks.id_control_corte_line = control_corte_lines.id
                                AND control_corte_lines_oks.proceso = 1) as total_recibe_corte'),
                    DB::raw('(SELECT COALESCE(SUM(cantidad), 0)
                                FROM control_corte_lines_oks
                                WHERE control_corte_lines_oks.id_control_corte_line = control_corte_lines.id
                                AND control_corte_lines_oks.proceso = 2) as total_cortado'),
                )
                ->where('control_corte_lines.id_control_corte', $datos->id)
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","control_corte_lines"=>$control_corte_lines];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarEntregaPerfilCorte(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        try {
            $control_corte_lines_oks = new control_corte_lines_oks();
            $control_corte_lines_oks->id_control_corte_line = $datos->id_control_corte_line;
            $control_corte_lines_oks->fecha = date('Y-m-d');
            $control_corte_lines_oks->proceso = $datos->proceso;
            $control_corte_lines_oks->cantidad = $datos->cantidad;
            $control_corte_lines_oks->observaciones = $datos->observaciones;
            $control_corte_lines_oks->id_usuario_crea = auth()->user()->id;
            $control_corte_lines_oks->id_usuario_modifica = auth()->user()->id;
            $control_corte_lines_oks->created_at = date('Y-m-d H:i:s');
            $control_corte_lines_oks->updated_at = date('Y-m-d H:i:s');
            $control_corte_lines_oks->save();

            $control_corte_line = control_corte_lines::find($datos->id_control_corte_line);
            if ($datos->proceso == 1) {
                $control_corte_line->estado_recibe_corte = $datos->estado;
            }else if($datos->proceso == 2){
                $control_corte_line->estado_cortado = $datos->estado;
            }
            $control_corte_line->id_usuario_modifica = auth()->user()->id;
            $control_corte_line->updated_at = date('Y-m-d H:i:s');
            $control_corte_line->save();

            $id_control_corte = $control_corte_line->id_control_corte;

            $control_corte_lines = control_corte_lines::where('id_control_corte', $id_control_corte)->get();
            // Validar si todos los registros tienen estado_recibe_corte en 2
            $all_estado_valid = $control_corte_lines->every(function ($line) {
                return $line->estado_recibe_corte == 2 && $line->estado_cortado == 2;
            });
            $control_corte = control_corte::find($id_control_corte);
            if ($control_corte->estado == 1) {
                $control_corte->estado = 2; // Cambiar el estado a 2 si todos cumplen con la condición de pintura
            }
            if ($all_estado_valid) {
                $control_corte->estado = 3; // Cambiar el estado a 3 si todos cumplen con la condición de almacén
            }
            $control_corte->id_usuario_modifica = auth()->user()->id;
            $control_corte->updated_at = date('Y-m-d H:i:s');
            $control_corte->save();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se recibio la cantidad de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ListarControlCorteLinesOks(){
        $datos = json_decode($_POST['data']);
        try {
            $control_corte_lines_oks = DB::table('control_corte_lines_oks')
                ->select('control_corte_lines_oks.*')
                ->where('control_corte_lines_oks.id_control_corte_line', $datos->id_control_control_line)
                ->where('control_corte_lines_oks.proceso', $datos->proceso)
                ->get();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se listo control corte de manera correcta","Tipo"=>"success","control_corte_lines_oks"=>$control_corte_lines_oks];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarObservacioneControlCorte(){
        $datos = json_decode($_POST['data']);
        try {
            $control_corte_line = control_corte_lines::find($datos->id);
            $control_corte_line->observaciones = $datos->observaciones;
            $control_corte_line->save();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se guardo la observación de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
}
