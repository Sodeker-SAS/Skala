<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use App\Models\cristales;

class CristalesController extends Controller
{
    //
    public function index()
    {
        return view('cristales.index');
    }

    public function Listar()
    {
        $cristales = "";
        $mensaje = "";

        try {
            $cristales = DB::table('cristales')
                            ->selectRaw('id, codigo, descripcion, id_unidad')
                            ->get();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "cristales"=>$cristales];

        } catch (\Exception $e) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Algo salio mal contacte con al administrador del sistema.",
                "Tipo"=>"error",
                "cristales"=>$cristales];
        }

        return json_encode($mensaje);
    }

    public function DataImportJson()
    {
        // Ruta al archivo JSON
        $jsonFilePath = public_path('import_data.json');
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

            if (isset($key['Codice'])) {
                $codigo=$key['Codice'];
            } else {
                $codigo=null;
            }
            if (isset($key['DescrBreve'])) {
                $desc=$key['DescrBreve'];
            } else {
                $desc=null;
            }
            if (isset($key['Referencia'])) {
                $ref=$key['Referencia'];
            } else {
                $ref=null;
            }
            if (isset($key['UM'])) {
                $und=$key['UM'];
            } else {
                $und=null;
            }

            cristales::create([
                'codigo'=>$codigo,
                'descripcion'=>$desc,
                'referencia'=>$ref,
                'id_unidad'=>$und,
            ]);

            $contador++;
        }

        return 'Count->'.$contador;
    }
}
