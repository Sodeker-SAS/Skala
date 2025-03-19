<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\control_corte;
use App\Models\control_corte_lines;
use Illuminate\Support\Facades\Auth;

class ControlCorteController extends Controller
{
    public function index()
    {
        return view('control_corte.index');
    }

    public function GenerarOrdenCorte(){
        $datos = json_decode($_POST['datos']);
        try {

            $control_pintura = DB::table('control_pintura')
                        ->where('id', $datos->id_control_pintura)
                        ->first();
            

            $control_corte = new control_corte();
            $control_corte->id_control_pintura = $datos->id_control_pintura;
            $control_corte->id_radicado = $datos->id_radicado;
            $control_corte->acabado = $datos->acabado;
            $consecutivo->consecutivo = $datos->consecutivo;
            $control_corte->estado = 1;
            $control_corte->id_usuario_crea = Auth::user()->id;
            $control_corte->id_usuario_modifica = Auth::user()->id;
            $control_corte->created_at = date('Y-m-d H:i:s');
            $control_corte->updated_at = date('Y-m-d H:i:s');
            $control_corte->save();

            $control_corte_line = new control_corte_lines();
            $control_corte_line->id_control_corte = $control_corte->id;
            $control_corte_line->id_control_pintura_line = $datos->id_control_pintura;
            $control_corte_line->cantidad = $datos->cantidad;
            $control_corte_line->medida = $datos->medida;
            $control_corte_line->id_usuario_crea = Auth::user()->id;
            $control_corte_line->id_usuario_modifica = Auth::user()->id;
            $control_corte_line->created_at = date('Y-m-d H:i:s');
            $control_corte_line->updated_at = date('Y-m-d H:i:s');
            $control_corte_line->save();

            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se genero la orden de manera correcta","Tipo"=>"success"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contactese con el administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
}
