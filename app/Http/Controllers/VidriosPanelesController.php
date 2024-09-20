<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use App\Models\vidrios_paneles;

class VidriosPanelesController extends Controller
{
    public function index()
    {
        return view('vidrios_paneles.index');
    }

    public function Listar()
    {
        $vidrios_paneles = "";
        $mensaje = "";

        try {
            $vidrios_paneles = DB::table('vidrios_paneles')
                            ->select([
                                'id', 'codigo', 'tratamiento', 'descripcion',
                                DB::raw('
                                    CASE WHEN tipo = 1 THEN "VIDRIOS" ELSE "PANELES" END AS tipo
                                '),
                            ])
                            ->get();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "vidrios_paneles"=>$vidrios_paneles];

        } catch (\Exception $e) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Algo salio mal contacte con al administrador del sistema.",
                "Tipo"=>"error",
                "vidrios_paneles"=>$vidrios_paneles];
        }

        return json_encode($mensaje);
    }

    public function DataImportJson()
    {
        // Ruta al archivo JSON
        $jsonFilePath = public_path('imports/vidrios.json');
        // Leer el contenido del archivo JSON
        $jsonData = file_get_contents($jsonFilePath);
        // Convertir el contenido JSON en un array
        // $data = json_decode($jsonData, true);
        $arrayJson = json_decode($jsonData, true);
        $arrayJson = array_values($arrayJson);
            // dd($arrayJson);
        // echo '<pre>'
        $contador = 0;

        foreach ($arrayJson as $key) {

            $tipo = 1;
            $codigo = isset($key['CODIGO']) ? $key['CODIGO'] : null;
            $tra = isset($key['TRATAMIENTO']) ? $key['TRATAMIENTO'] : null;
            $desc = isset($key['DESCRIPCION']) ? $key['DESCRIPCION'] : null;

            vidrios_paneles::create([
                'codigo'=>$codigo,
                'tratamiento'=>$tra,
                'descripcion'=>$desc,
                'tipo'=>$tipo
            ]);

            $contador++;
        }

        return 'Count->'.$contador;
    }
}
