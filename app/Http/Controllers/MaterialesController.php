<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

// use App\Models\accesorios; 

class MaterialesController extends Controller
{
    // Validacion proporcional mask
    public function index() {
        return view('materiales.index');
    }

    public function ListarMateriales() {
        $perfiles = "";
        $vidrios = "";
        $accesorios = "";
        $acabados = "";
        $mensaje = "";

        try {
            $perfiles = DB::table('perfiles')
                        ->select([
                            'perfiles.codigo',
                            'perfiles.descripcion',
                            'perfiles.referencia',
                            'series.descripcion AS serie',
                        ])
                        ->leftJoin('series', 'series.id', '=', 'perfiles.id_serie')
                        ->get();
            $vidrios = DB::table('vidrios_paneles')
                        ->select([
                            'codigo',
                            'tratamiento',
                            'descripcion',
                            DB::raw("CASE tipo WHEN 1 THEN 'Vidrio' WHEN 2 THEN 'Panel' ELSE 'Desconocido' END as tipo"),
                        ])
                        ->get();
            $accesorios = DB::table('accesorios AS A')
                            ->select([
                                'A.id',
                                'A.codigo',
                                'A.descripcion',
                                'A.referencia',
                                'S.descripcion AS serie',
                                'AC.descripcion AS categoria',
                                'U.codigo AS unidad'
                            ])
                            ->leftJoin('series AS S', 'S.id', '=', 'A.id_serie')
                            ->leftJoin('accesorios_categorias AS AC', 'AC.id', '=', 'A.id_categoria')
                            ->leftJoin('unidades AS U', 'U.id', '=', 'A.id_unidad')
                            ->get();
            $acabados = DB::table('acabados')
                        ->select([
                            'codigo',
                            'descripcion',
                            'tratamiento_fppro',
                            'observaciones',
                            'tipo'
                        ])
                        ->get();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "perfiles"=>$perfiles,
                "vidrios"=>$vidrios,
                "accesorios"=>$accesorios,
                "acabados"=>$acabados,
            ];

        } catch (\Exception $e) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Algo salio mal contacte con al administrador del sistema.",
                "Tipo"=>"error",
                "perfiles"=>$perfiles,
                "vidrios"=>$vidrios,
                "accesorios"=>$accesorios,
                "acabados"=>$acabados,
            ];
        }

        return json_encode($mensaje);
    }

    public function DataImportJson()
    { 
        // Ruta al archivo JSON
        $jsonFilePath = public_path('/imports/accesorios.json');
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
            $cat = isset($key['CATEGORIA']) ? $key['CATEGORIA'] : null;
            $codigo = isset($key['SAP']) ? $key['SAP'] : null;
            $desc = isset($key['DESCRIPCION']) ? $key['DESCRIPCION'] : null;
            $ref = isset($key['CODIGO']) ? $key['CODIGO'] : null;
            $und = isset($key['UNIDAD']) ? $key['UNIDAD'] : null;
            $precio = isset($key['PRECIO']) ? $key['PRECIO'] : 0;
            $fecha = isset($key['FECHA']) ? $key['FECHA'] : null;

            $series = DB::table('series')
                            ->where('descripcion', 'LIKE', '%' . $serie . '%')
                            ->get();
            // dd($series);
            $id_serie = count($series) > 0 ? $series[0]->id : 0;

            $categorias = DB::table('accesorios_categorias')
                            ->where('descripcion', 'LIKE', '%' . $cat . '%')
                            ->get();
            // dd($categorias);
            $id_cat = count($categorias) > 0 ? $categorias[0]->id : 0;

            $unidades = DB::table('unidades')
                            ->where('codigo', 'LIKE', '%' . $und . '%')
                            ->get();
            // dd($unidades);
            $id_unidad = count($unidades) > 0 ? $unidades[0]->id : 0;

            accesorios::updateOrCreate(
                [
                    'codigo'=>$codigo,
                ],
                [
                    'codigo'=>$codigo,
                    'descripcion'=>$desc,
                    'referencia'=>$ref,
                    'id_serie'=>$id_serie,
                    'id_categoria'=>$id_cat,
                    'id_unidad'=>$id_unidad,
                    'precio_und'=>$precio,
                    'ultima_compra'=>$fecha
                ]
            ); 
            
            // accesorios::create([
            //     'codigo'=>$codigo,
            //     'descripcion'=>$desc,
            //     'referencia'=>$ref,
            //     'id_serie'=>$id_serie,
            //     'id_categoria'=>$id_cat,
            //     'id_unidad'=>$id_unidad,
            //     'precio_und'=>$precio
            // ]);

            $contador++;
        }

        return 'Count->'.$contador;
    }
    public function codigoDianDataImportJson()
    {
        // Ruta al archivo JSON
        $jsonFilePath = public_path('/imports/accesorios.json');
        // Leer el contenido del archivo JSON
        $jsonData = file_get_contents($jsonFilePath);
        // Convertir el contenido JSON en un array
        // $data = json_decode($jsonData, true);
        $arrayJson = json_decode($jsonData, true);
        dd($arrayJson);
        $arrayJson = array_values($arrayJson);
            // dd($arrayJson);
        // echo '<pre>'
        $contador = 0;

        
    }

    public function ImportarMateriales(Request $request) {
        dd($request->all());    
    }

    // $mensaje = "";
    // $contador = 0;
    // $file = $request->file('file');
    // if ($file) {
    //     $path = $file->storeAs('imports', 'accesorios.json');
    //     $mensaje = $this->DataImportJson();
    //     // $mensaje = $this->codigoDianDataImportJson();
    // } else {
    //     $mensaje = [
    //         "Titulo"=>"Error",
    //         "Respuesta"=>"No se ha podido importar el archivo.",
    //         "Tipo"=>"error",
    //     ];
    // }
    // return json_encode($mensaje);
}
