<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cotizaciones as Cotizacion;
use App\Models\terceros as Tercero;


date_default_timezone_set('America/Bogota');

class CotizacionesController extends Controller
{
    public function index()
    {
        return view('cotizaciones.index');
    }

    public function CrearCotizacion() {
        try {

            $cotizacion = new Cotizacion();
            $cotizacion->id_version_actual = 0;
            $cotizacion->estado = 0;
            $cotizacion->id_usuario_crea = auth()->user()->id;
            $cotizacion->created_at = date('Y-m-d H:i:s');
            $cotizacion->updated_at = date('Y-m-d H:i:s');
            $cotizacion->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Cotización creada exitosamente.',
                'id_cotizacion' => $cotizacion->id
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo crear la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerDatosInicialesCotizacion() {
        try {
            $terceros = Tercero::select(
                'id',
                'nombreCompletoBusqueda',
                'identificacion'
            )->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Datos obtenidos exitosamente.',
                'terceros' => $terceros
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo obtener los datos. Error: ' . $th->getMessage()
            ]);
        }
    }
}
