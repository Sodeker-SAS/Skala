<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\asistencia_obras;
date_default_timezone_set('America/Bogota');

class AsistenciaObrasController extends Controller
{
    public function index(){
        return view('asistencias_obras.index');
    }

    public function ListarAsistenciaObras(){
        try {
            $asistencia_obras = DB::table('asistencia_obras')
                    ->join('personales', 'asistencia_obras.id_personal', '=', 'personales.id')
                    ->join('obras', 'asistencia_obras.id_obra', '=', 'obras.id')
                    ->leftJoin("municipios", "obras.idMunicipio", "=", "municipios.id_municipio")
                    ->leftJoin("departamentos", "municipios.departamento_id", "=", "departamentos.id_departamento")
                    ->leftJoin('contratos', 'asistencia_obras.id_obra', '=', 'contratos.idObra')
                    ->select('asistencia_obras.*', 'personales.nombre as nombre_personal', 'personales.identificacion as identificacion',
                    'personales.tipo as tipo_persona', 'obras.nombre as nombre_obra', 'contratos.consecutivo as codigo_obra', 'municipios.municipio as municipio', 'departamentos.departamento as departamento', 'obras.idMunicipio as id_municipio')
                    ->get();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se listó correctamente", "tipo"=>"success", "asistencia_obras" => $asistencia_obras
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se listó correctamente", "tipo"=>"error", "asistencia_obras" => $asistencia_obras
            ];
        }
        return json_encode($mensaje);
    }
}
