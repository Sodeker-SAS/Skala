<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UsuariosController extends Controller
{
    public function getUsuarios (Request $request, $id) {
        date_default_timezone_set('America/Bogota');

        try {
            $usuarios = DB::table('users AS U')
                ->select([
                    'U.id',
                    'U.estado',
                    'U.identificacion',
                    'U.name AS nombre',
                    'U.email',
                    'U.telefono',
                    'M.municipio AS nombre_municipio',
                    'M.codigo_dian AS codigo_municipio',
                    'U.created_at AS fecha_creacion',
                    'U.updated_at AS fecha_edicion',
                ])
                // ->LeftJoin('municipios AS M', 'M.id_municipio', '=', 'T.municipio')
                ->LeftJoin('role_user AS RU', 'U.id', '=', 'RU.user_id')
                ->LeftJoin('municipios AS M', 'M.id_municipio', '=', 'U.idMunicipio')
                ->where('U.identificacion', '=', $id)
                // ->where('RU.role_id', '=', '3') // Se comenta para que se muestren todos los usuarios
                ->get();

            $response = [
                "Titulo" => "Éxito",
                "Respuesta" => "Consulta realizada de manera correcta",
                "Tipo" => "success",
                "registros" => count($usuarios),
                "usuarios" => $usuarios
            ];

        } catch (\Throwable $th) {
            dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al consultar la información", "Tipo" => "error"];
        }

        return response()->json($response);
    }
}
