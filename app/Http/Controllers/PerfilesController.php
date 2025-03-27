<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

use App\Models\perfiles;

class PerfilesController extends Controller
{
    //
    public function index()
    {
        return view('perfiles.index');
    }

    public function Listar()
    {
        $perfiles = "";
        $mensaje = "";

        try {
            $perfiles = DB::table('perfiles as P')
                            ->select([
                                'P.id',
                                'P.codigo',
                                'P.descripcion',
                                'P.referencia',
                                'S.descripcion AS serie',
                                'U.codigo AS unidad',
                                'P.medida',
                                'P.precio_und'
                            ])
                            ->leftJoin('series AS S', 'S.id', '=', 'P.id_serie')
                            ->leftJoin('unidades AS U', 'U.id', '=', 'P.id_unidad')
                            ->get();
            // dd($perfiles);

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "perfiles"=>$perfiles];

        } catch (\Exception $e) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Algo salio mal contacte con al administrador del sistema.",
                "Tipo"=>"error",
                "perfiles"=>$perfiles];
        }

        return json_encode($mensaje);
    }

    public function DataImportJson()
    { 
        // Ruta al archivo JSON
        $jsonFilePath = public_path('/imports/perfiles.json');
        // $jsonFilePath = public_path('/imports/perfiles.json');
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

            $serie = isset($key['SERIE']) ? $key['SERIE'] : null;
            $codigo = isset($key['SAP']) ? $key['SAP'] : null;
            $desc = isset($key['DESCRIPCION']) ? $key['DESCRIPCION'] : null;
            $ref = isset($key['REFERENCIA']) ? $key['REFERENCIA'] : null;
            // $und = isset($key['Unidad']) ? $key['Unidad'] : null;
            // $med = isset($key['Medida']) ? $key['Medida'] : null;
            $precio = isset($key['PRECIO']) ? $key['PRECIO'] : 0;
            $fecha = "2025-02-13";
            // $fecha = isset($key['FECHA']) ? $key['FECHA'] : null;
            $kg = isset($key['KG']) ? $key['KG'] : 0;
            $perimetro = isset($key['PERIMETRO']) ? $key['PERIMETRO'] : 0;

            // dd($codigo,$kg,$perimetro);

            $series = DB::table('series')
                            ->where('descripcion', 'LIKE', '%' . $serie . '%')
                            ->get();
            // dd($series);
            $id_serie = count($series) > 0 ? $series[0]->id : 0;

            // $unidades = DB::table('unidades')
            //                 ->where('codigo', 'LIKE', '%' . $und . '%')
            //                 ->get();
            // dd($unidades);
            // $id_unidad = count($unidades) > 0 ? $unidades[0]->id : 0;
            
            perfiles::updateOrCreate(
                [
                    'referencia'=>$ref
                ],
                [
                    'codigo'=>$codigo,
                    'descripcion'=>$desc,
                    'referencia'=>$ref,
                    'id_serie'=>$id_serie,
                    'precio_und'=>$precio,
                    'ultima_compra'=>$fecha,
                    'kg'=>$kg,
                    'perimetro'=>$perimetro
                ]
            );

            // perfiles::create([
            //     'codigo'=>$codigo,
            //     'descripcion'=>$desc,
            //     'referencia'=>$ref,
            //     'id_serie'=>$id_serie,
            //     // 'id_unidad'=>$und,
            //     // 'medida'=>$med,
            //     'precio_und'=>$precio,
            // ]);

            $contador++;
        }

        return 'Count->'.$contador;
    }
}
