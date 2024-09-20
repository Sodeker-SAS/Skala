<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TercerosController extends Controller
{
    public function getTerceros (Request $request, $id) {
        date_default_timezone_set('America/Bogota');

        $identificacion = explode('-', $id);

        try {
            $terceros = DB::table('terceros AS T')
                ->select([
                    'T.id',
                    'T.estado',
                    'T.nombres',
                    'T.apellidos',
                    'TI.descripcion AS tipo_identificacion',
                    // 'T.identificacion',
                    DB::raw('
                        CASE
                            WHEN T.dv IS NOT NULL THEN CONCAT(T.identificacion, "-", T.dv)
                            ELSE T.identificacion
                        END AS identificacion
                    '),
                    'T.telefono',
                    'T.email',
                    'M.municipio AS nombre_municipio',
                    'M.codigo_dian AS codigo_municipio',
                    'T.direccion',
                    'T.razon_social',
                    'T.nombre_contacto',
                    'T.created_at AS fecha_creacion',
                    'T.updated_at AS fecha_edicion',
                ])
                ->LeftJoin('tipo_identificaciones AS TI', 'TI.id', '=', 'T.tipoIdentificacion')
                ->LeftJoin('municipios AS M', 'M.id_municipio', '=', 'T.municipio')
                ->where('T.identificacion', '=', $identificacion[0])
                ->get();

            $response = [
                "Titulo" => "Éxito",
                "Respuesta" => "Consulta realizada de manera correcta",
                "Tipo" => "success",
                "registros" => count($terceros),
                "terceros" => $terceros
            ];

        } catch (\Throwable $th) {
            dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al consultar la información", "Tipo" => "error"];
        }

        return response()->json($response);
    }
}
