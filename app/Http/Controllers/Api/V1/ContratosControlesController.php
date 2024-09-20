<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Models\contratos;
use App\Models\contratos_controles;

class ContratosControlesController extends Controller
{
    public function setContratoControl(Request $request) {
        date_default_timezone_set('America/Bogota');

        try {
            // Validar los datos del JSON (opcional pero recomendado)
            $validatedData = $request->validate([
                'idContrato' => 'required',
                'valor_obra' => 'required',
                'valor_radicado' => 'required',
                'porc_avance_obra' => 'required',
                'valor_facturado' => 'required',
                'porc_facturado' => 'required',
                'saldo_cuenta' => 'required',
                'saldo_anticipo_pagar' => 'required',
                'saldo_anticipo_cruzar' => 'required',
            ]);

            // Crear el registro en la base de datos
            $registro = contratos_controles::create($validatedData);

            // Devolver una respuesta
            $response = [
                "Titulo" => "Éxito",
                "Respuesta" => "Consulta realizada de manera correcta",
                "Tipo" => "success"
            ];

        } catch (\Throwable $th) {
            dd($th);
            $response = ["Titulo" => "Error", "Respuesta" => "Error al intentar crear el registro", "Tipo" => "error"];
        }

        return response()->json($response);
    }
}
