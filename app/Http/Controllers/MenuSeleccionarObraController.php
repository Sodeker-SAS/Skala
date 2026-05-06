<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class MenuSeleccionarObraController extends Controller
{
    public function index()
    {
        return view('menu_seleccionar_obra.index');
    }
    public function ListarObrasEstadoRadicado(){
        $obras = "";
        try {
            $obras = DB::table('obras')
                ->leftJoin('contratos', 'obras.id', '=', 'contratos.idObra')
                ->where(function($query) {
                    $query->whereIn('obras.id', [1635, 1636, 1692, 2116])
                        ->orWhere(function($q){
                            $q->whereIn('contratos.estado', ['RADICADO', 'FINALIZADO'])
                            ->whereIn('contratos.idLinea', [1,3,5]);
                        });
                })
                // ->where(function($query) {
                //     $query->where('contratos.postVenta', '!=', 1)
                //         ->orWhereNull('contratos.postVenta');
                // })
                ->select('obras.id', 'obras.nombre')
                ->distinct()
                ->get();
                // dd($obras);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"se listo las obras correctamente","Tipo"=>"success","obras"=>$obras];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Error al listar las obras","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
}
