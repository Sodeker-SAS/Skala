<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use App\Models\perfiles;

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
                            'perfiles.id',
                            'perfiles.codigo',
                            'perfiles.descripcion',
                            'perfiles.referencia',
                            'series.descripcion AS serie',
                            'perfiles.estado'
                        ])
                        ->leftJoin('series', 'series.id', '=', 'perfiles.id_serie')
                        ->get();
            $vidrios = DB::table('vidrios_paneles')
                        ->select([
                            'id',
                            'codigo',
                            'tratamiento',
                            'descripcion',
                            'estado',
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
                                'U.codigo AS unidad',
                                'A.estado'
                            ])
                            ->leftJoin('series AS S', 'S.id', '=', 'A.id_serie')
                            ->leftJoin('accesorios_categorias AS AC', 'AC.id', '=', 'A.id_categoria')
                            ->leftJoin('unidades AS U', 'U.id', '=', 'A.id_unidad')
                            ->get();
            $acabados = DB::table('acabados')
                        ->select([
                            'id',
                            'codigo',
                            'descripcion',
                            'tratamiento_fppro',
                            'observaciones',
                            'tipo',
                            'estado'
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

    // public function ImportarMateriales(Request $request)
    // {
    //     $mensaje = "";
    //     $registrosNuevosVidrios = [];
    //     $registrosActualizadosVidrios = [];
    //     $registrosNuevosPerfiles = [];
    //     $registrosActualizadosPerfiles = [];
    //     $registrosNuevosAccesorios = [];
    //     $registrosActualizadosAccesorios = [];
    //     $registrosNuevosAcabados = [];
    //     $registrosActualizadosAcabados = [];

    //     try {
    //         $hojasValidas = ['perfiles', 'accesorios', 'acabados', 'vidrios'];

    //         $archivo = $request->file('archivo');
    //         if (!$archivo) {
    //             $mensaje = [
    //                 "Titulo" => "Error",
    //                 "Respuesta" => "No se recibió el archivo.",
    //                 "Tipo" => "error"
    //             ];
    //             return response()->json($mensaje);
    //         }

    //         $file = $request->file('archivo');
    //         $spreadsheet = IOFactory::load($file->getRealPath());
            
    //         $sheetNames = $spreadsheet->getSheetNames();
    //         $checkPerfiles = $request->input('perfiles');
    //         $checkVidrios = $request->input('vidrios');
    //         $checkAccesorios = $request->input('accesorios');
    //         $checkAcabados = $request->input('acabados');
    //         $checkTodos = $request->input('isAllSelected');

    //         foreach ($sheetNames as $fila) {
    //             $nombreLimpio = strtolower(trim($fila));
    //             $sheet = $spreadsheet->getSheetByName($fila);
    //             switch ($nombreLimpio) {
    //                 case 'perfiles':
    //                     if ($checkPerfiles == 1 || ($checkPerfiles == 0 && $checkTodos == 1)) {
    //                         $columnasEsperadas = [
    //                             'serie', 
    //                             'ref_fp_pro',
    //                             'descripcion', 
    //                             'alias_sap',
    //                             'ref_fp_pro2',
    //                             'serie3',
    //                             'kg_m',
    //                             'perimetro_mm',
    //                             'metro_crudo',
    //                             'metro_pintura',
    //                             'metro_alumn_pint',
    //                             'ult_compra',
    //                             'unidad_de_medida',
    //                         ];

    //                         [$encabezados, $mapColIndexToHeader] = $this->leerEncabezadosNormalizados($sheet);

    //                         [$mapFieldToCol, $faltantes, $duplicados, $noMapeados] = $this->construirMapaColumnas($encabezados, $columnasEsperadas);

    //                         if (!empty($faltantes)) {
    //                             $mensaje = [
    //                                 "Titulo" => "Error",
    //                                 "Respuesta" => "Error al importar: faltan columnas obligatorias",
    //                                 'faltantes'  => array_values($faltantes),
    //                                 "Tipo" => "error_faltantes"
    //                             ];
    //                             return response()->json($mensaje);
    //                         }

    //                         $highestRow = $sheet->getHighestRow();
    //                         $registros  = [];

    //                         for ($row = 2; $row <= $highestRow; $row++) {
    //                             $vacio = true;
    //                             $registro = [];

    //                             foreach ($mapFieldToCol as $field => $colIndex) {
    //                                 $cell  = $sheet->getCell($colIndex.$row);

    //                                 try {
    //                                     $valor = $cell->getCalculatedValue();
    //                                 } catch (\Throwable $e) {
    //                                     $valor = $cell->getValue();
    //                                 }

    //                                 if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
    //                                     try {
    //                                         $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
    //                                         $valor = $dt->format('Y-m-d');
    //                                     } catch (\Throwable $e) {
    //                                     }
    //                                 }

    //                                 if (is_string($valor)) {
    //                                     $valor = trim($valor);
    //                                 }

    //                                 if ($valor !== null && $valor !== '') {
    //                                     $vacio = false;
    //                                 }

    //                                 $registro[$field] = $valor;
    //                             }

    //                             if (!$vacio) {
    //                                 $registros[] = $registro;
    //                             }
    //                         }

    //                         if (empty($registros)) {
    //                             $mensaje = [
    //                                 "Titulo" => "Error",
    //                                 "Respuesta" => "No se encontraron filas con datos.",
    //                                 "Tipo" => "error"
    //                             ];
    //                             return response()->json($mensaje);
    //                         }

    //                         DB::transaction(function () use ($registros, &$registrosNuevosPerfiles, &$registrosActualizadosPerfiles) {
    //                             $id_usuario = auth()->user()->id;
    //                             $date = date('y-m-d H:i:s');

    //                             $codigosExcelPerfiles = [];

    //                             foreach ($registros as $r) {

    //                                 // Verificar si el codigo está vacío
    //                                 if (empty($r['alias_sap'])) {
    //                                     continue; 
    //                                 }

    //                                 $codigo = $r['alias_sap'];
    //                                 $codigosExcelPerfiles[] = $codigo;
    //                                 $existente = DB::table('perfiles')->where('codigo', $codigo)->first();

    //                                 $idSerie = DB::table('series')->where('descripcion', $r['serie'])->value('id');
    //                                 if (!$idSerie) {
    //                                     $idSerie = DB::table('series')->insertGetId([
    //                                         'descripcion' => $r['serie'],
    //                                     ]);
    //                                 }

    //                                 $idUnidad = DB::table('unidades')->where('codigo', $r['unidad_de_medida'])->value('id');
    //                                 if (!$idUnidad) {
    //                                     $idUnidad = DB::table('unidades')->insertGetId([
    //                                         'codigo' => $r['unidad_de_medida'],
    //                                     ]);
    //                                 }

    //                                 $nuevo = [
    //                                     'codigo'          => $r['alias_sap'],
    //                                     'descripcion'     => $r['descripcion'],
    //                                     'referencia'      => $r['ref_fp_pro'],
    //                                     'id_serie'        => $idSerie,
    //                                     'id_unidad'       => $idUnidad,
    //                                     'kg'              => $r['kg_m'],
    //                                     'perimetro'       => $r['perimetro_mm'],
    //                                     'precio_crudo'    => $r['metro_crudo'],
    //                                     'precio_final'    => $r['metro_alumn_pint'],
    //                                     'precio_pintura'  => $r['metro_pintura'],
    //                                     'ultima_compra'   => $r['ult_compra'],
    //                                     'is_cotizador'    => 1,
    //                                     'estado'          => 1,
    //                                 ];

    //                                 if (!$existente) {
    //                                     $nuevo['id_usuario_crea'] = $id_usuario;
    //                                     $nuevo['created_at'] = $date;

    //                                     DB::table('perfiles')->insert($nuevo);

    //                                     $nuevo['nombre_serie'] = $r['serie'] ?? null;
    //                                     $nuevo['unidad'] = $r['unidad_de_medida'] ?? null;
    //                                     $registrosNuevosPerfiles[] = $nuevo;
    //                                 } else {
    //                                     $existenteArray = (array)$existente;

    //                                     $camposComparar = [
    //                                         'descripcion',
    //                                         'referencia',
    //                                         'id_serie',
    //                                         'id_unidad',
    //                                         'kg',
    //                                         'perimetro',
    //                                         'precio_crudo',
    //                                         'precio_final',
    //                                         'precio_pintura',
    //                                         'ultima_compra',
    //                                     ];

    //                                     $diferente = false;

    //                                     foreach ($camposComparar as $campo) {
    //                                         $valorExistente = $existenteArray[$campo] ?? null;
    //                                         $valorNuevo = $nuevo[$campo];

    //                                         if (is_numeric($valorExistente) || is_numeric($valorNuevo)) {
    //                                                 $valorExistente = number_format((float) $valorExistente, 2, '.', '');
    //                                                 $valorNuevo     = number_format((float) $valorNuevo, 2, '.', '');       
    //                                             }

    //                                         if ($valorExistente !== $valorNuevo) {
    //                                             $diferente = true;
    //                                             break;
    //                                         }
    //                                     }

    //                                     if ($diferente) {
    //                                         $actualizado = $nuevo;
    //                                         $actualizado['id_usuario_modifica'] = $id_usuario;
    //                                         $actualizado['updated_at'] = $date;
    //                                         $actualizado['is_cotizador'] = 1;
    //                                         DB::table('perfiles')->where('codigo', $codigo)->update($actualizado);

    //                                         $actualizado['nombre_serie'] = $r['serie'] ?? null;
    //                                         $actualizado['unidad'] = $r['unidad_de_medida'] ?? null;
    //                                         $registrosActualizadosPerfiles[] = $actualizado;
    //                                     } else {
    //                                         DB::table('perfiles')->where('codigo', $codigo)->update(['estado' => 1,]);
    //                                     }
    //                                 } 
    //                             }

    //                                 DB::table('perfiles')

                                    
    //                                     ->whereNotIn('codigo', $codigosExcelPerfiles)
    //                                     ->where('estado', 1)
    //                                     ->update([
    //                                         'estado' => 0,
    //                                         'id_usuario_modifica' => $id_usuario,
    //                                         'updated_at' => $date,
    //                                     ]);

    //                                 if (empty($registrosNuevosPerfiles)) {
    //                                     $registrosNuevosPerfiles = 0;
    //                                 }
    //                                 if (empty($registrosActualizadosPerfiles)) {
    //                                     $registrosActualizadosPerfiles = 0;
    //                                 }

    //                             return [$registrosNuevosPerfiles, $registrosActualizadosPerfiles];  
    //                         });
    //                     } else{
    //                         break;
    //                     };  
    //                 case 'accesorios':
    //                     if ($checkAccesorios == 1 || ($checkAccesorios == 0 && $checkTodos == 1)) {
    //                         $columnasEsperadas = [
    //                             'serie',
    //                             'categoria',
    //                             'unidad_medida',
    //                             'sap', 
    //                             'descripcion_cod_sap',
    //                             'codigo', 
    //                             'und',
    //                             'precio_final_para_presupuestos',
    //                             'fecha_ultima_compra',
    //                         ];
    //                         [$encabezados, $mapColIndexToHeader] = $this->leerEncabezadosNormalizados($sheet);
    //                         [$mapFieldToCol, $faltantes, $duplicados, $noMapeados] = $this->construirMapaColumnas($encabezados, $columnasEsperadas);


    //                         if (!empty($faltantes)) {
    //                             $mensaje = [
    //                                 "Titulo" => "Error",
    //                                 "Respuesta" => "Error al importar: faltan columnas obligatorias",
    //                                 'faltantes'  => array_values($faltantes),
    //                                 "Tipo" => "error_faltantes"
    //                             ];
    //                             return response()->json($mensaje);
    //                         }

    //                         $highestRow = $sheet->getHighestRow();
    //                         $registros  = [];

    //                         for ($row = 2; $row <= $highestRow; $row++) {
    //                             $vacio = true;
    //                             $registro = [];

    //                             foreach ($mapFieldToCol as $field => $colIndex) {
    //                                 $cell  = $sheet->getCell($colIndex.$row);

    //                                 try {
    //                                     $valor = $cell->getCalculatedValue();
    //                                 } catch (\Throwable $e) {
    //                                     $valor = $cell->getValue();
    //                                 }

    //                                 if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
    //                                     try {
    //                                         $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
    //                                         $valor = $dt->format('Y-m-d');
    //                                     } catch (\Throwable $e) {
    //                                     }
    //                                 }

    //                                 if (is_string($valor)) {
    //                                     $valor = trim($valor);
    //                                 }

    //                                 if ($valor !== null && $valor !== '') {
    //                                     $vacio = false;
    //                                 }

    //                                 $registro[$field] = $valor;
    //                             }

    //                             if (!$vacio) {
    //                                 $registros[] = $registro;
    //                             }
    //                         }

    //                         if (empty($registros)) {
    //                             $mensaje = [
    //                                 "Titulo" => "Error",
    //                                 "Respuesta" => "No se encontraron filas con datos.",
    //                                 "Tipo" => "error"
    //                             ];
    //                             return response()->json($mensaje);
    //                         }

    //                         DB::transaction(function () use ($registros, &$registrosNuevosAccesorios, &$registrosActualizadosAccesorios) {
    //                             $id_usuario = auth()->user()->id;
    //                             $date = date('y-m-d H:i:s');

    //                             $codigosExcelAccesorios =[];

    //                             foreach ($registros as $r) {

    //                                 if (empty($r['sap'])) {
    //                                     continue; 
    //                                 }

    //                                 $codigo = $r['sap'];
    //                                 $codigosExcelAccesorios[] = $codigo;
    //                                 $existente = DB::table('accesorios')
    //                                     ->where('codigo', $codigo)
    //                                     ->where('referencia', $r['codigo'])
    //                                 ->first();

    //                                 $serie = $r['serie'] ?? 'SIN SERIE';
    //                                 $idSerie = DB::table('series')->where('descripcion', $serie)->value('id');
    //                                 if (!$idSerie) {
    //                                     $idSerie = DB::table('series')->insertGetId([
    //                                         'descripcion' => $serie,
    //                                     ]);
    //                                 }
    //                                 $idUnidad = DB::table('unidades')->where('codigo', $r['unidad_medida'])->value('id');
    //                                 if (!$idUnidad) {
    //                                     $idUnidad = DB::table('unidades')->insertGetId([
    //                                         'codigo' => $r['unidad_medida'],
    //                                     ]);
    //                                 }

    //                                 $idCategoria = DB::table('accesorios_categorias')->where('descripcion', $r['categoria'])->value('id');
    //                                 if (!$idCategoria) {
    //                                     $idCategoria = DB::table('accesorios_categorias')->insertGetId([
    //                                         'descripcion' => $r['categoria'],
    //                                     ]);
    //                                 }

    //                                 $nuevo = [
    //                                     'codigo'          => $r['sap'],
    //                                     'descripcion'     => $r['descripcion_cod_sap'] ?? 'sin descripcion',
    //                                     'referencia'      => $r['codigo'],
    //                                     'id_serie'        => $idSerie,
    //                                     'id_categoria'    => $idCategoria,
    //                                     'id_unidad'       => $idUnidad,
    //                                     'precio_und'       => $r['precio_final_para_presupuestos'] ?? 0.00,
    //                                     'ultima_compra'   => $r['fecha_ultima_compra'],
    //                                     'estado'          => 1,
    //                                 ];

    //                                 if (!$existente) {
    //                                     $nuevo['id_usuario_crea'] = $id_usuario;
    //                                     $nuevo['created_at'] = $date;

    //                                     DB::table('accesorios')->insert($nuevo);
    //                                     $nuevo['nombre_serie'] = $r['serie'] ?? null;
    //                                     $nuevo['unidad'] = $r['unidad_medida'] ?? null;
    //                                     $nuevo['nombre_categoria'] = $r['categoria'] ?? null;
    //                                     $registrosNuevosAccesorios[] = $nuevo;
    //                                 } else {
    //                                     $existenteArray = (array)$existente;

    //                                     $camposComparar = [
    //                                         'codigo',
    //                                         'descripcion',
    //                                         'referencia',
    //                                         'id_serie',
    //                                         'id_categoria',
    //                                         'id_unidad',
    //                                         'precio_und',
    //                                         'ultima_compra',
    //                                     ];

    //                                     $diferente = false;

    //                                     foreach ($camposComparar as $campo) {
    //                                         $valorExistente = $existenteArray[$campo] ?? null;
    //                                         $valorNuevo = $nuevo[$campo];

    //                                         if (is_numeric($valorExistente) || is_numeric($valorNuevo)) {
    //                                                 $valorExistente = number_format((float) $valorExistente, 2, '.', '');
    //                                                 $valorNuevo     = number_format((float) $valorNuevo, 2, '.', '');       
    //                                             }

    //                                         if ($valorExistente !== $valorNuevo) {
    //                                             $diferente = true;
    //                                             break;
    //                                         }
    //                                     }

    //                                     if ($diferente) {
    //                                         $actualizado = $nuevo;
    //                                         $actualizado['id_usuario_modifica'] = $id_usuario;
    //                                         $actualizado['updated_at'] = $date;
    //                                         DB::table('accesorios')->where('codigo', $codigo)->update($actualizado);
    //                                         $actualizado['nombre_serie'] = $r['serie'] ?? null;
    //                                         $actualizado['unidad'] = $r['unidad_medida'] ?? null;
    //                                         $actualizado['nombre_categoria'] = $r['categoria'] ?? null;
    //                                         $registrosActualizadosAccesorios[] = $actualizado;

    //                                     } else {
    //                                         DB::table('accesorios')->where('codigo', $codigo)->update(['estado' => 1]);
    //                                     }
    //                                 } 
    //                                 DB::table('accesorios')
    //                                     ->whereNotIn('codigo', $codigosExcelAccesorios)
    //                                     ->where('estado', 1)
    //                                     ->update([
    //                                         'estado' => 0,
    //                                         'id_usuario_modifica' => $id_usuario,
    //                                         'updated_at' => $date,
    //                                 ]);    
    //                             }
    //                             if (empty($registrosNuevosAccesorios)) {
    //                                 $registrosNuevosAccesorios = 0;
    //                             }
    //                             if (empty($registrosActualizadosAccesorios)) {
    //                                 $registrosActualizadosAccesorios = 0;
    //                             }
    //                         return [$registrosNuevosAccesorios, $registrosActualizadosAccesorios];  
    //                         });
    //                     } else{
    //                         break;
    //                     };  
    //                 case 'acabados':
    //                     if ($checkAcabados == 1 || ($checkAcabados == 0 && $checkTodos == 1)) {
    //                         $columnasEsperadas = [
    //                             'codigo_sap',
    //                             'descripcion_sap',
    //                             'tratamiento_fp_pro',
    //                             'descripcion_opcional', 
    //                             'proveedor',
    //                             'codigo_proveedor', 
    //                             'tipo',
    //                             'valor_m2',
    //                         ];
    //                         [$encabezados, $mapColIndexToHeader] = $this->leerEncabezadosNormalizados($sheet);
    //                         [$mapFieldToCol, $faltantes, $duplicados, $noMapeados] = $this->construirMapaColumnas($encabezados, $columnasEsperadas);
                
    //                         if (!empty($faltantes)) {
    //                             $mensaje = [
    //                                 "Titulo" => "Error",
    //                                 "Respuesta" => "Error al importar: faltan columnas obligatorias",
    //                                 'faltantes'  => array_values($faltantes),
    //                                 "Tipo" => "error_faltantes"
    //                             ];
    //                             return response()->json($mensaje);
    //                         }

    //                         $highestRow = $sheet->getHighestRow();
    //                         $registros  = [];

    //                         for ($row = 2; $row <= $highestRow; $row++) {
    //                             $vacio = true;
    //                             $registro = [];

    //                             foreach ($mapFieldToCol as $field => $colIndex) {
    //                                 $cell  = $sheet->getCell($colIndex.$row);

    //                                 try {
    //                                     $valor = $cell->getCalculatedValue();
    //                                 } catch (\Throwable $e) {
    //                                     $valor = $cell->getValue();
    //                                 }

    //                                 if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
    //                                     try {
    //                                         $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
    //                                         $valor = $dt->format('Y-m-d');
    //                                     } catch (\Throwable $e) {
    //                                     }
    //                                 }

    //                                 if (is_string($valor)) {
    //                                     $valor = trim($valor);
    //                                 }

    //                                 if ($valor !== null && $valor !== '') {
    //                                     $vacio = false;
    //                                 }

    //                                 $registro[$field] = $valor;
    //                             }

    //                             if (!$vacio) {
    //                                 $registros[] = $registro;
    //                             }
    //                         }

    //                         if (empty($registros)) {
    //                             $mensaje = [
    //                                 "Titulo" => "Error",
    //                                 "Respuesta" => "No se encontraron filas con datos.",
    //                                 "Tipo" => "error"
    //                             ];
    //                             return response()->json($mensaje);
    //                         }

    //                         DB::transaction(function () use ($registros, &$registrosNuevosAcabados, &$registrosActualizadosAcabados) {
    //                             $id_usuario = auth()->user()->id;
    //                             $date = date('y-m-d H:i:s');

    //                             $codigosExcelAcabados= [];

    //                             foreach ($registros as $r) {

    //                                 if (empty($r['codigo_sap'])) {
    //                                     continue; 
    //                                 }
    //                                 $codigo = $r['codigo_sap'];
    //                                 $codigosExcelAcabados[] = $codigo;
    //                                 $existente = DB::table('acabados')->where('codigo', $codigo)->first();

    //                                 $nuevo = [
    //                                     'codigo'                => $r['codigo_sap'],
    //                                     'descripcion'           => $r['descripcion_sap'],
    //                                     'tratamiento_fppro'     => $r['tratamiento_fp_pro'],
    //                                     'observaciones'         => $r['descripcion_opcional'],
    //                                     'proveedor'             => $r['proveedor'],
    //                                     'codigo_proveedor'      => $r['codigo_proveedor'],
    //                                     'tipo'                  => $r['tipo'],
    //                                     'estado'                => 1,
    //                                 ];

    //                                 if (!$existente) {
    //                                     $nuevo['id_usuario_crea'] = $id_usuario;
    //                                     $nuevo['created_at'] = $date;

    //                                     DB::table('acabados')->insert($nuevo);
    //                                     $registrosNuevosAcabados[] = $nuevo;
    //                                 } else {
    //                                     $existenteArray = (array)$existente;

    //                                     $camposComparar = [
    //                                         'codigo',
    //                                         'descripcion',
    //                                         'tratamiento_fppro',
    //                                         'observaciones',
    //                                         'proveedor',
    //                                         'codigo_proveedor',
    //                                         'tipo',
    //                                     ];

    //                                     $diferente = false;

    //                                     foreach ($camposComparar as $campo) {
    //                                         $valorExistente = $existenteArray[$campo] ?? null;
    //                                         $valorNuevo = $nuevo[$campo];

    //                                         if (is_numeric($valorExistente) || is_numeric($valorNuevo)) {
    //                                                 $valorExistente = number_format((float) $valorExistente, 2, '.', '');
    //                                                 $valorNuevo     = number_format((float) $valorNuevo, 2, '.', '');       
    //                                             }

    //                                         if ($valorExistente !== $valorNuevo) {
    //                                             $diferente = true;
    //                                             break;
    //                                         }
    //                                     }

    //                                     if ($diferente) {
    //                                         $actualizado = $nuevo;
    //                                         $actualizado['id_usuario_modifica'] = $id_usuario;
    //                                         $actualizado['updated_at'] = $date;
    //                                         DB::table('acabados')->where('codigo', $codigo)->update($actualizado);
    //                                         $registrosActualizadosAcabados[] = $actualizado;
    //                                     } else {
    //                                         DB::table('acabados')->where('codigo', $codigo)->update(['estado' => 1]);
    //                                     }
    //                                 } 
    //                                 DB::table('acabados')
    //                                     ->whereNotIn('codigo', $codigosExcelAcabados)
    //                                     ->where('estado', 1)
    //                                     ->update([
    //                                         'estado' => 0,
    //                                         'id_usuario_modifica' => $id_usuario,
    //                                         'updated_at' => $date,
    //                                 ]);    
    //                             }
    //                                 if (empty($registrosNuevosAcabados)) {
    //                                     $registrosNuevosAcabados = 0;
    //                                 }
    //                                 if (empty($registrosActualizadosAcabados)) {
    //                                     $registrosActualizadosAcabados = 0;
    //                                 }

    //                             return [$registrosNuevosAcabados, $registrosActualizadosAcabados];

    //                         });
    //                     } else{
    //                         break;
    //                     };  
    //                 case 'vidrios':
    //                     if ($checkVidrios == 1 || ($checkVidrios == 0 && $checkTodos == 1)) {
    //                         $columnasEsperadas = [
    //                             'codigo',
    //                             'composicion',
    //                             'color',
    //                             'descripcion', 
    //                             'vr_m2',
    //                             'ruptura', 
    //                             'variacion_lista',
    //                         ];
    //                         [$encabezados, $mapColIndexToHeader] = $this->leerEncabezadosNormalizados($sheet);
    //                         [$mapFieldToCol, $faltantes, $duplicados, $noMapeados] = $this->construirMapaColumnas($encabezados, $columnasEsperadas);
                
    //                         if (!empty($faltantes)) {
    //                             $mensaje = [
    //                                 "Titulo" => "Error",
    //                                 "Respuesta" => "Error al importar: faltan columnas obligatorias",
    //                                 'faltantes'  => array_values($faltantes),
    //                                 "Tipo" => "error_faltantes"
    //                             ];
    //                             return response()->json($mensaje);
    //                         }

    //                         $highestRow = $sheet->getHighestRow();
    //                         $registros  = [];

    //                         for ($row = 2; $row <= $highestRow; $row++) {
    //                             $vacio = true;
    //                             $registro = [];

    //                             foreach ($mapFieldToCol as $field => $colIndex) {
    //                                 $cell  = $sheet->getCell($colIndex.$row);

    //                                 try {
    //                                     $valor = $cell->getCalculatedValue();
    //                                 } catch (\Throwable $e) {
    //                                     $valor = $cell->getValue();
    //                                 }

    //                                 if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
    //                                     try {
    //                                         $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
    //                                         $valor = $dt->format('Y-m-d');
    //                                     } catch (\Throwable $e) {
    //                                     }
    //                                 }

    //                                 if (is_string($valor)) {
    //                                     $valor = trim($valor);
    //                                 }

    //                                 if ($valor !== null && $valor !== '') {
    //                                     $vacio = false;
    //                                 }

    //                                 $registro[$field] = $valor;
    //                             }

    //                             if (!$vacio) {
    //                                 $registros[] = $registro;
    //                             }
    //                         }

    //                         if (empty($registros)) {
    //                             $mensaje = [
    //                                 "Titulo" => "Error",
    //                                 "Respuesta" => "No se encontraron filas con datos.",
    //                                 "Tipo" => "error"
    //                             ];
    //                             return response()->json($mensaje);
    //                         }

    //                         DB::transaction(function () use ($registros, &$registrosNuevosVidrios, &$registrosActualizadosVidrios) {
    //                             $id_usuario = auth()->id();
    //                             $date = Carbon::now()->format('Y-m-d H:i:s');

    //                             $codigosExcelVidrios = [];

    //                             foreach ($registros as $r) {
    //                                 $codigo = $r['codigo'];
    //                                 $codigosExcelVidrios[] = $codigo;
    //                                 // Buscar registro existente
    //                                 $existente = DB::table('vidrios_paneles')->where('codigo', $codigo)->first();
    //                                 // Calcular valores
    //                                 $valorM2   = $r['vr_m2'];
    //                                 $ruptura   = $r['ruptura'] * 100;
    //                                 $variacion = $r['variacion_lista'] * 100;

    //                                 $totalM2 = round($valorM2 * (1 + ($ruptura + $variacion) / 100), 2);

    //                                 $nuevo = [
    //                                     'codigo'               => $r['codigo'],
    //                                     'tratamiento'          => $r['composicion'],
    //                                     'descripcion'          => $r['descripcion'],
    //                                     'color'                => $r['color'],
    //                                     'valorM2'                => $r['vr_m2'],
    //                                     'tipo'                 => 1,
    //                                     'total_m2'             => $totalM2, 
    //                                     'grosor'               => 1,
    //                                     'is_cotizador'         => 1,
    //                                     'porcentaje_ruptura'   => (float) $ruptura,
    //                                     'porcentaje_variacion' => (float) $variacion,
    //                                     'total_m2'             => round($totalM2, 2),
    //                                     'estado'               => 1,
    //                                 ];

    //                                 if (!$existente) {
    //                                     // Nuevo registro
    //                                     $nuevo['id_usuario_crea'] = $id_usuario;
    //                                     $nuevo['created_at'] = $date;

    //                                     DB::table('vidrios_paneles')->insert($nuevo);
    //                                     $registrosNuevosVidrios[] = $nuevo;
    //                                 } else {
    //                                     $existenteArray = (array) $existente;

    //                                     $camposComparar = [
    //                                         'tratamiento','descripcion','color',
    //                                         'valorM2','porcentaje_ruptura',
    //                                         'porcentaje_variacion',
    //                                     ];

    //                                     $diferente = false;
    //                                         foreach ($camposComparar as $campo) {
    //                                             $valorExistente = $existenteArray[$campo] ?? null;
    //                                             $valorNuevo = $nuevo[$campo];

    //                                             // Normalizar
    //                                             if (is_numeric($valorExistente) || is_numeric($valorNuevo)) {
    //                                                 $valorExistente = number_format((float) $valorExistente, 2, '.', '');
    //                                                 $valorNuevo     = number_format((float) $valorNuevo, 2, '.', '');       
    //                                             }

    //                                             if ($valorExistente !== $valorNuevo) {
    //                                                 $diferente = true;
    //                                                 break;
    //                                             }
    //                                         }

    //                                     if ($diferente) {
    //                                         // Actualizar registro
    //                                             $actualizado = $nuevo;
    //                                             $actualizado['id_usuario_modifica'] = $id_usuario;
    //                                             $actualizado['updated_at'] = $date;

    //                                             DB::table('vidrios_paneles')
    //                                                 ->where('codigo', $codigo)
    //                                                 ->update($actualizado);

    //                                             $registrosActualizadosVidrios[] = $actualizado;
    //                                     } else {
    //                                             DB::table('vidrios_paneles')
    //                                                 ->where('codigo', $codigo)
    //                                                 ->update(['estado' => 1]);
    //                                         }
    //                                 }
    //                             }
    //                             DB::table('vidrios_paneles')
    //                                 ->whereNotIn('codigo', $codigosExcelVidrios)
    //                                 ->where('estado', 1)
    //                                 ->update([
    //                                     'estado' => 0,
    //                                     'id_usuario_modifica' => $id_usuario,
    //                                     'updated_at' => $date,
    //                                 ]);
    //                             if (empty($registrosNuevosVidrios)) {
    //                                 $registrosNuevosVidrios = 0;
    //                             }
    //                             if (empty($registrosActualizadosVidrios)) {
    //                                 $registrosActualizadosVidrios = 0;
    //                             }

    //                             return [$registrosNuevosVidrios, $registrosActualizadosVidrios];
    //                         });
    //                     } else{
    //                         break;
    //                     };  
    //                 }
    //             }
    //         $mensaje = [
    //             "Titulo" => "Éxito",
    //             "Respuesta" => "Importación completada.",
    //             "Tipo" => "success",
    //             'nuevos_vidrios'   => $registrosNuevosVidrios,
    //             'actualizados_vidrios'   => $registrosActualizadosVidrios,
    //             'nuevos_perfiles'   => $registrosNuevosPerfiles,
    //             'actualizados_perfiles'   => $registrosActualizadosPerfiles,
    //             'nuevos_accesorios'   => $registrosNuevosAccesorios,
    //             'actualizados_accesorios'   => $registrosActualizadosAccesorios,
    //             'nuevos_acabados'   => $registrosNuevosAcabados,
    //             'actualizados_acabados'   => $registrosActualizadosAcabados,
    //         ];
    //         dd($mensaje);
    //     } catch (\Throwable $e) {
    //         dd($e);
    //         $mensaje = [
    //             "Titulo" => "Error",
    //             "Respuesta" => "Error al importar: ",
    //             "respuesta_error" => $e,
    //             "Tipo" => "error"
    //         ];
    //     }
    //     return response()->json($mensaje);
    // }

    public function ImportarMateriales(Request $request)
    {
        $idUsuario = auth()->user()->id;
        $mensaje = "";

        // Acumuladores globales para la respuesta
        $registrosNuevosVidrios        = [];
        $registrosActualizadosVidrios  = [];
        $erroresVidrios                = [];

        $registrosNuevosPerfiles       = [];
        $registrosActualizadosPerfiles = [];
        $erroresPerfiles               = [];

        $registrosNuevosAccesorios       = [];
        $registrosActualizadosAccesorios = [];
        $erroresAccesorios               = [];

        $registrosNuevosAcabados       = [];
        $registrosActualizadosAcabados = [];
        $erroresAcabados               = [];

        try {
            $archivo = $request->file('archivo');
            if (!$archivo) {
                $mensaje = [
                    "Titulo"    => "Error",
                    "Respuesta" => "No se recibió el archivo.",
                    "Tipo"      => "error"
                ];
                return response()->json($mensaje);
            }

            $file        = $request->file('archivo');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheetNames  = $spreadsheet->getSheetNames();

            $checkPerfiles   = $request->input('perfiles');
            $checkVidrios    = $request->input('vidrios');
            $checkAccesorios = $request->input('accesorios');
            $checkAcabados   = $request->input('acabados');
            $checkTodos      = $request->input('isAllSelected');

            foreach ($sheetNames as $fila) {
                $nombreLimpio = strtolower(trim($fila));
                $sheet        = $spreadsheet->getSheetByName($fila);

                switch ($nombreLimpio) {
                    /*
                    * PERFILES
                    */
                    case 'perfiles':
                        if ($checkPerfiles != 1 && !($checkPerfiles == 0 && $checkTodos == 1)) {
                            break;
                        }

                        $columnasEsperadas = [
                            'serie',
                            'ref_fp_pro',
                            'descripcion',
                            'alias_sap',
                            'ref_fp_pro2',
                            'serie3',
                            'kg_m',
                            'perimetro_mm',
                            'metro_crudo',
                            'metro_pintura',
                            'metro_alumn_pint',
                            'ult_compra',
                            'unidad_de_medida',
                        ];

                        [$encabezados, $mapColIndexToHeader] = $this->leerEncabezadosNormalizados($sheet);
                        [$mapFieldToCol, $faltantes, $duplicados, $noMapeados] = $this->construirMapaColumnas($encabezados, $columnasEsperadas);

                        if (!empty($faltantes)) {
                            return response()->json([
                                "Titulo"    => "Error",
                                "Respuesta" => "Error al importar: faltan columnas obligatorias",
                                'faltantes' => array_values($faltantes),
                                "Tipo"      => "error_faltantes"
                            ]);
                        }

                        $highestRow = $sheet->getHighestRow();
                        $registros  = [];

                        for ($row = 2; $row <= $highestRow; $row++) {
                            $vacio    = true;
                            $registro = [];

                            foreach ($mapFieldToCol as $field => $colIndex) {
                                $cell = $sheet->getCell($colIndex . $row);

                                try {
                                    $valor = $cell->getCalculatedValue();
                                } catch (\Throwable $e) {
                                    $valor = $cell->getValue();
                                }

                                if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
                                    try {
                                        $dt    = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
                                        $valor = $dt->format('Y-m-d');
                                    } catch (\Throwable $e) {
                                    }
                                }

                                if (is_string($valor)) {
                                    $valor = trim($valor);
                                }

                                if ($valor !== null && $valor !== '') {
                                    $vacio = false;
                                }

                                $registro[$field] = $valor;
                            }

                            if (!$vacio) {
                                $registros[] = $registro;
                            }
                        }

                        if (empty($registros)) {
                            return response()->json([
                                "Titulo"    => "Error",
                                "Respuesta" => "No se encontraron filas con datos.",
                                "Tipo"      => "error"
                            ]);
                        }

                        DB::transaction(function () use ($registros, &$registrosNuevosPerfiles, &$registrosActualizadosPerfiles, &$erroresPerfiles) {
                            $id_usuario = auth()->user()->id;
                            $date       = date('Y-m-d H:i:s');

                            $codigosExcelPerfiles = [];

                            foreach ($registros as $r) {
                                try {
                                    if (empty($r['alias_sap'])) {
                                        continue;
                                    }

                                    $codigo               = $r['alias_sap'];
                                    $codigosExcelPerfiles[] = $codigo;
                                    $existente            = DB::table('perfiles')->where('codigo', $codigo)->first();

                                    $idSerie = DB::table('series')->where('descripcion', $r['serie'])->value('id');
                                    if (!$idSerie) {
                                        $idSerie = DB::table('series')->insertGetId([
                                            'descripcion' => $r['serie'],
                                        ]);
                                    }

                                    $idUnidad = DB::table('unidades')->where('codigo', $r['unidad_de_medida'])->value('id');
                                    if (!$idUnidad) {
                                        $idUnidad = DB::table('unidades')->insertGetId([
                                            'codigo' => $r['unidad_de_medida'],
                                        ]);
                                    }

                                    $nuevo = [
                                        'codigo'         => $r['alias_sap'],
                                        'descripcion'    => $r['descripcion'],
                                        'referencia'     => $r['ref_fp_pro'],
                                        'id_serie'       => $idSerie,
                                        'id_unidad'      => $idUnidad,
                                        'kg'             => $r['kg_m'],
                                        'perimetro'      => $r['perimetro_mm'],
                                        'precio_crudo'   => $r['metro_crudo'],
                                        'precio_final'   => $r['metro_alumn_pint'],
                                        'precio_pintura' => $r['metro_pintura'],
                                        'ultima_compra'  => $r['ult_compra'],
                                        'is_cotizador'   => 1,
                                        'estado'         => 1,
                                    ];

                                    if (!$existente) {
                                        $nuevo['id_usuario_crea'] = $id_usuario;
                                        $nuevo['created_at']      = $date;

                                        DB::table('perfiles')->insert($nuevo);

                                        $nuevo['nombre_serie'] = $r['serie'] ?? null;
                                        $nuevo['unidad']       = $r['unidad_de_medida'] ?? null;
                                        $registrosNuevosPerfiles[] = $nuevo;
                                    } else {
                                        $existenteArray = (array) $existente;

                                        // Tipos para normalizar y evitar falsos "actualizados" (mismo archivo = sin cambios)
                                        $tipoPorCampo = [
                                            'descripcion'    => 'string',
                                            'referencia'     => 'string',
                                            'id_serie'       => 'int',
                                            'id_unidad'      => 'int',
                                            'kg'             => 'float',
                                            'perimetro'      => 'float',
                                            'precio_crudo'   => 'float',
                                            'precio_final'   => 'float',
                                            'precio_pintura' => 'float',
                                            'ultima_compra'  => 'fecha',
                                        ];

                                        $diferente = false;
                                        foreach ($tipoPorCampo as $campo => $tipo) {
                                            $valorExistente = $existenteArray[$campo] ?? null;
                                            $valorNuevo     = $nuevo[$campo] ?? null;

                                            $c1 = $this->valorComparable($valorExistente, $tipo);
                                            $c2 = $this->valorComparable($valorNuevo, $tipo);

                                            if ($c1 !== $c2) {
                                                $diferente = true;
                                                break;
                                            }
                                        }

                                        if ($diferente) {
                                            $actualizado                         = $nuevo;
                                            $actualizado['id_usuario_modifica'] = $id_usuario;
                                            $actualizado['updated_at']          = $date;
                                            $actualizado['is_cotizador']        = 1;

                                            DB::table('perfiles')->where('codigo', $codigo)->update($actualizado);

                                            $actualizado['nombre_serie'] = $r['serie'] ?? null;
                                            $actualizado['unidad']       = $r['unidad_de_medida'] ?? null;
                                            $registrosActualizadosPerfiles[] = $actualizado;
                                        } else {
                                            DB::table('perfiles')->where('codigo', $codigo)->update(['estado' => 1]);
                                        }
                                    }
                                } catch (\Throwable $e) {
                                    $erroresPerfiles[] = [
                                        'fila'   => $r,
                                        'codigo' => $r['alias_sap'] ?? null,
                                        'error'  => $e->getMessage(),
                                    ];
                                }
                            }

                            if (!empty($codigosExcelPerfiles)) {
                                DB::table('perfiles')
                                    ->whereNotIn('codigo', $codigosExcelPerfiles)
                                    ->where('estado', 1)
                                    ->update([
                                        'estado'              => 0,
                                        'id_usuario_modifica' => $id_usuario,
                                        'updated_at'          => $date,
                                    ]);
                            }
                        });

                        break;

                    /*
                    * ACCESORIOS
                    */
                    case 'accesorios':
                        if ($checkAccesorios != 1 && !($checkAccesorios == 0 && $checkTodos == 1)) {
                            break;
                        }

                        $columnasEsperadas = [
                            'serie',
                            'categoria',
                            'unidad_medida',
                            'sap',
                            'descripcion_cod_sap',
                            'codigo',
                            'und',
                            'precio_final_para_presupuestos',
                            'fecha_ultima_compra',
                        ];

                        [$encabezados, $mapColIndexToHeader] = $this->leerEncabezadosNormalizados($sheet);
                        [$mapFieldToCol, $faltantes, $duplicados, $noMapeados] = $this->construirMapaColumnas($encabezados, $columnasEsperadas);

                        if (!empty($faltantes)) {
                            return response()->json([
                                "Titulo"    => "Error",
                                "Respuesta" => "Error al importar: faltan columnas obligatorias",
                                'faltantes' => array_values($faltantes),
                                "Tipo"      => "error_faltantes"
                            ]);
                        }

                        $highestRow = $sheet->getHighestRow();
                        $registros  = [];

                        for ($row = 2; $row <= $highestRow; $row++) {
                            $vacio    = true;
                            $registro = [];

                            foreach ($mapFieldToCol as $field => $colIndex) {
                                $cell = $sheet->getCell($colIndex . $row);

                                try {
                                    $valor = $cell->getCalculatedValue();
                                } catch (\Throwable $e) {
                                    $valor = $cell->getValue();
                                }

                                if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
                                    try {
                                        $dt    = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
                                        $valor = $dt->format('Y-m-d');
                                    } catch (\Throwable $e) {
                                    }
                                }

                                if (is_string($valor)) {
                                    $valor = trim($valor);
                                }

                                if ($valor !== null && $valor !== '') {
                                    $vacio = false;
                                }

                                $registro[$field] = $valor;
                            }

                            if (!$vacio) {
                                $registros[] = $registro;
                            }
                        }

                        if (empty($registros)) {
                            return response()->json([
                                "Titulo"    => "Error",
                                "Respuesta" => "No se encontraron filas con datos.",
                                "Tipo"      => "error"
                            ]);
                        }

                        DB::transaction(function () use ($registros, &$registrosNuevosAccesorios, &$registrosActualizadosAccesorios, &$erroresAccesorios) {
                            $id_usuario = auth()->user()->id;
                            $date       = date('Y-m-d H:i:s');

                            $codigosExcelAccesorios = [];

                            foreach ($registros as $r) {
                                try {
                                    if (empty($r['sap'])) {
                                        continue;
                                    }

                                    $codigo                  = $r['sap'];
                                    $codigosExcelAccesorios[] = $codigo;
                                    $existente               = DB::table('accesorios')
                                        ->where('codigo', $codigo)
                                        ->where('referencia', $r['codigo'])
                                        ->first();

                                    $serie  = $r['serie'] ?? 'SIN SERIE';
                                    $idSerie = DB::table('series')->where('descripcion', $serie)->value('id');
                                    if (!$idSerie) {
                                        $idSerie = DB::table('series')->insertGetId([
                                            'descripcion' => $serie,
                                        ]);
                                    }

                                    $idUnidad = DB::table('unidades')->where('codigo', $r['unidad_medida'])->value('id');
                                    if (!$idUnidad) {
                                        $idUnidad = DB::table('unidades')->insertGetId([
                                            'codigo' => $r['unidad_medida'],
                                        ]);
                                    }

                                    $idCategoria = DB::table('accesorios_categorias')->where('descripcion', $r['categoria'])->value('id');
                                    if (!$idCategoria) {
                                        $idCategoria = DB::table('accesorios_categorias')->insertGetId([
                                            'descripcion' => $r['categoria'],
                                        ]);
                                    }

                                    $nuevo = [
                                        'codigo'        => $r['sap'],
                                        'descripcion'   => $r['descripcion_cod_sap'] ?? 'sin descripcion',
                                        'referencia'    => $r['codigo'],
                                        'id_serie'      => $idSerie,
                                        'id_categoria'  => $idCategoria,
                                        'id_unidad'     => $idUnidad,
                                        'precio_und'    => $r['precio_final_para_presupuestos'] ?? 0.00,
                                        'ultima_compra' => $r['fecha_ultima_compra'],
                                        'estado'        => 1,
                                    ];

                                    if (!$existente) {
                                        $nuevo['id_usuario_crea'] = $id_usuario;
                                        $nuevo['created_at']      = $date;

                                        DB::table('accesorios')->insert($nuevo);

                                        $nuevo['nombre_serie']     = $r['serie'] ?? null;
                                        $nuevo['id_unidad']           = $idUnidad ?? null;
                                        $nuevo['unidad']           = $r['unidad_medida'] ?? null;
                                        $nuevo['nombre_categoria'] = $r['categoria'] ?? null;
                                        $registrosNuevosAccesorios[] = $nuevo;
                                    } else {
                                        $existenteArray = (array) $existente;

                                        $tipoPorCampo = [
                                            'codigo'       => 'string',
                                            'descripcion'  => 'string',
                                            'referencia'   => 'string',
                                            'id_serie'     => 'int',
                                            'id_categoria' => 'int',
                                            'id_unidad'    => 'int',
                                            'precio_und'   => 'float',
                                            'ultima_compra'=> 'fecha',
                                        ];

                                        $diferente = false;
                                        foreach ($tipoPorCampo as $campo => $tipo) {
                                            $valorExistente = $existenteArray[$campo] ?? null;
                                            $valorNuevo     = $nuevo[$campo] ?? null;

                                            $c1 = $this->valorComparable($valorExistente, $tipo);
                                            $c2 = $this->valorComparable($valorNuevo, $tipo);

                                            if ($c1 !== $c2) {
                                                $diferente = true;
                                                break;
                                            }
                                        }

                                        if ($diferente) {
                                            $actualizado                         = $nuevo;
                                            $actualizado['id_usuario_modifica'] = $id_usuario;
                                            $actualizado['updated_at']          = $date;

                                            DB::table('accesorios')->where('codigo', $codigo)->update($actualizado);

                                            $actualizado['nombre_serie']     = $r['serie'] ?? null;
                                            $actualizado['unidad']           = $r['unidad_medida'] ?? null;
                                            $actualizado['nombre_categoria'] = $r['categoria'] ?? null;
                                            $registrosActualizadosAccesorios[] = $actualizado;
                                        } else {
                                            DB::table('accesorios')->where('codigo', $codigo)->update(['estado' => 1]);
                                        }
                                    }
                                } catch (\Throwable $e) {
                                    $erroresAccesorios[] = [
                                        'fila'   => $r,
                                        'codigo' => $r['sap'] ?? null,
                                        'error'  => $e->getMessage(),
                                    ];
                                }
                            }

                            if (!empty($codigosExcelAccesorios)) {
                                DB::table('accesorios')
                                    ->whereNotIn('codigo', $codigosExcelAccesorios)
                                    ->where('estado', 1)
                                    ->update([
                                        'estado'              => 0,
                                        'id_usuario_modifica' => $id_usuario,
                                        'updated_at'          => $date,
                                    ]);
                            }
                        });

                        break;

                    /*
                    * ACABADOS
                    */
                    case 'acabados':
                        if ($checkAcabados != 1 && !($checkAcabados == 0 && $checkTodos == 1)) {
                            break;
                        }

                        $columnasEsperadas = [
                            'codigo_sap',
                            'descripcion_sap',
                            'tratamiento_fp_pro',
                            'descripcion_opcional',
                            'proveedor',
                            'codigo_proveedor',
                            'tipo',
                            'valor_m2',
                        ];

                        [$encabezados, $mapColIndexToHeader] = $this->leerEncabezadosNormalizados($sheet);
                        [$mapFieldToCol, $faltantes, $duplicados, $noMapeados] = $this->construirMapaColumnas($encabezados, $columnasEsperadas);

                        if (!empty($faltantes)) {
                            return response()->json([
                                "Titulo"    => "Error",
                                "Respuesta" => "Error al importar: faltan columnas obligatorias",
                                'faltantes' => array_values($faltantes),
                                "Tipo"      => "error_faltantes"
                            ]);
                        }

                        $highestRow = $sheet->getHighestRow();
                        $registros  = [];

                        for ($row = 2; $row <= $highestRow; $row++) {
                            $vacio    = true;
                            $registro = [];

                            foreach ($mapFieldToCol as $field => $colIndex) {
                                $cell = $sheet->getCell($colIndex . $row);

                                try {
                                    $valor = $cell->getCalculatedValue();
                                } catch (\Throwable $e) {
                                    $valor = $cell->getValue();
                                }

                                if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
                                    try {
                                        $dt    = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
                                        $valor = $dt->format('Y-m-d');
                                    } catch (\Throwable $e) {
                                    }
                                }

                                if (is_string($valor)) {
                                    $valor = trim($valor);
                                }

                                if ($valor !== null && $valor !== '') {
                                    $vacio = false;
                                }

                                $registro[$field] = $valor;
                            }

                            if (!$vacio) {
                                $registros[] = $registro;
                            }
                        }

                        if (empty($registros)) {
                            return response()->json([
                                "Titulo"    => "Error",
                                "Respuesta" => "No se encontraron filas con datos.",
                                "Tipo"      => "error"
                            ]);
                        }

                        DB::transaction(function () use ($registros, &$registrosNuevosAcabados, &$registrosActualizadosAcabados, &$erroresAcabados) {
                            $id_usuario = auth()->user()->id;
                            $date       = date('Y-m-d H:i:s');

                            $codigosExcelAcabados = [];

                            foreach ($registros as $r) {
                                try {
                                    if (empty($r['codigo_sap'])) {
                                        continue;
                                    }

                                    $codigo                 = $r['codigo_sap'];
                                    $codigosExcelAcabados[] = $codigo;
                                    $existente              = DB::table('acabados')->where('codigo', $codigo)->first();

                                    $nuevo = [
                                        'codigo'           => $r['codigo_sap'],
                                        'descripcion'      => $r['descripcion_sap'],
                                        'tratamiento_fppro'=> $r['tratamiento_fp_pro'],
                                        'observaciones'    => $r['descripcion_opcional'],
                                        'proveedor'        => $r['proveedor'],
                                        'codigo_proveedor' => $r['codigo_proveedor'],
                                        'tipo'             => $r['tipo'],
                                        'precio_cotizador' => $r['valor_m2'],
                                        'estado'           => 1,
                                    ];

                                    if (!$existente) {
                                        $nuevo['id_usuario_crea'] = $id_usuario;
                                        $nuevo['created_at']      = $date;
                                        DB::table('acabados')->insert($nuevo);
                                        $registrosNuevosAcabados[] = $nuevo;
                                    } else {
                                        $existenteArray = (array) $existente;

                                        // No comparar 'estado' (solo reactivación). precio_cotizador como float para evitar "10.5" !== "10.50"
                                        $tipoPorCampo = [
                                            'codigo'           => 'string',
                                            'descripcion'      => 'string',
                                            'tratamiento_fppro'=> 'string',
                                            'observaciones'    => 'string',
                                            'proveedor'        => 'string',
                                            'codigo_proveedor' => 'string',
                                            'tipo'             => 'string',
                                            'precio_cotizador' => 'float',
                                        ];

                                        $diferente = false;
                                        foreach ($tipoPorCampo as $campo => $tipo) {
                                            $valorExistente = $existenteArray[$campo] ?? null;
                                            $valorNuevo     = $nuevo[$campo] ?? null;

                                            $c1 = $this->valorComparable($valorExistente, $tipo);
                                            $c2 = $this->valorComparable($valorNuevo, $tipo);

                                            if ($c1 !== $c2) {
                                                $diferente = true;
                                                break;
                                            }
                                        }

                                        if ($diferente) {
                                            $actualizado                         = $nuevo;
                                            $actualizado['id_usuario_modifica'] = $id_usuario;
                                            $actualizado['updated_at']          = $date;

                                            DB::table('acabados')->where('codigo', $codigo)->update($actualizado);
                                            $registrosActualizadosAcabados[] = $actualizado;
                                        } else {
                                            DB::table('acabados')->where('codigo', $codigo)->update(['estado' => 1]);
                                        }
                                    }
                                } catch (\Throwable $e) {
                                    $erroresAcabados[] = [
                                        'fila'   => $r,
                                        'codigo' => $r['codigo_sap'] ?? null,
                                        'error'  => $e->getMessage(),
                                    ];
                                }
                            }

                            if (!empty($codigosExcelAcabados)) {
                                DB::table('acabados')
                                    ->whereNotIn('codigo', $codigosExcelAcabados)
                                    ->where('estado', 1)
                                    ->update([
                                        'estado'              => 0,
                                        'id_usuario_modifica' => $id_usuario,
                                        'updated_at'          => $date,
                                    ]);
                            }
                        });

                        break;

                    /*
                    * VIDRIOS
                    */
                    case 'vidrios':
                        if ($checkVidrios != 1 && !($checkVidrios == 0 && $checkTodos == 1)) {
                            break;
                        }

                        $columnasEsperadas = [
                            'codigo',
                            'composicion',
                            'color',
                            'descripcion',
                            'vr_m2',
                            'ruptura',
                            'variacion_lista',
                        ];

                        [$encabezados, $mapColIndexToHeader] = $this->leerEncabezadosNormalizados($sheet);
                        [$mapFieldToCol, $faltantes, $duplicados, $noMapeados] = $this->construirMapaColumnas($encabezados, $columnasEsperadas);

                        if (!empty($faltantes)) {
                            return response()->json([
                                "Titulo"    => "Error",
                                "Respuesta" => "Error al importar: faltan columnas obligatorias",
                                'faltantes' => array_values($faltantes),
                                "Tipo"      => "error_faltantes"
                            ]);
                        }

                        $highestRow = $sheet->getHighestRow();
                        $registros  = [];

                        for ($row = 2; $row <= $highestRow; $row++) {
                            $vacio    = true;
                            $registro = [];

                            foreach ($mapFieldToCol as $field => $colIndex) {
                                $cell = $sheet->getCell($colIndex . $row);

                                try {
                                    $valor = $cell->getCalculatedValue();
                                } catch (\Throwable $e) {
                                    $valor = $cell->getValue();
                                }

                                if (\PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
                                    try {
                                        $dt    = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($valor);
                                        $valor = $dt->format('Y-m-d');
                                    } catch (\Throwable $e) {
                                    }
                                }

                                if (is_string($valor)) {
                                    $valor = trim($valor);
                                }

                                if ($valor !== null && $valor !== '') {
                                    $vacio = false;
                                }

                                $registro[$field] = $valor;
                            }

                            if (!$vacio) {
                                $registros[] = $registro;
                            }
                        }

                        if (empty($registros)) {
                            return response()->json([
                                "Titulo"    => "Error",
                                "Respuesta" => "No se encontraron filas con datos.",
                                "Tipo"      => "error"
                            ]);
                        }

                        DB::transaction(function () use ($registros, &$registrosNuevosVidrios, &$registrosActualizadosVidrios, &$erroresVidrios) {
                            $id_usuario = auth()->id();
                            $date       = Carbon::now()->format('Y-m-d H:i:s');

                            $codigosExcelVidrios = [];

                            foreach ($registros as $r) {
                                try {
                                    if (empty($r['codigo'])) {
                                        continue;
                                    }

                                    $codigo                = $r['codigo'];
                                    $codigosExcelVidrios[] = $codigo;

                                    $existente = DB::table('vidrios_paneles')->where('codigo', $codigo)->first();

                                    $valorM2   = $r['vr_m2'];
                                    $ruptura   = $r['ruptura'] * 100;
                                    $variacion = $r['variacion_lista'] * 100;

                                    $totalM2 = round($valorM2 * (1 + ($ruptura + $variacion) / 100), 2);

                                    $nuevo = [
                                        'codigo'               => $r['codigo'],
                                        'tratamiento'          => $r['composicion'],
                                        'descripcion'          => $r['descripcion'],
                                        'color'                => $r['color'],
                                        'valorM2'              => $r['vr_m2'],
                                        'tipo'                 => 1,
                                        'total_m2'             => $totalM2,
                                        'grosor'               => 1,
                                        'is_cotizador'         => 1,
                                        'porcentaje_ruptura'   => (float)$ruptura,
                                        'porcentaje_variacion' => (float)$variacion,
                                        'estado'               => 1,
                                    ];

                                    if (!$existente) {
                                        $nuevo['id_usuario_crea'] = $id_usuario;
                                        $nuevo['created_at']      = $date;

                                        DB::table('vidrios_paneles')->insert($nuevo);
                                        $registrosNuevosVidrios[] = $nuevo;
                                    } else {
                                        $existenteArray = (array)$existente;

                                        $tipoPorCampo = [
                                            'tratamiento'          => 'string',
                                            'descripcion'          => 'string',
                                            'color'                => 'string',
                                            'valorM2'              => 'float',
                                            'porcentaje_ruptura'    => 'float',
                                            'porcentaje_variacion' => 'float',
                                        ];

                                        $diferente = false;
                                        foreach ($tipoPorCampo as $campo => $tipo) {
                                            $valorExistente = $existenteArray[$campo] ?? null;
                                            $valorNuevo     = $nuevo[$campo] ?? null;

                                            $c1 = $this->valorComparable($valorExistente, $tipo);
                                            $c2 = $this->valorComparable($valorNuevo, $tipo);

                                            if ($c1 !== $c2) {
                                                $diferente = true;
                                                break;
                                            }
                                        }

                                        if ($diferente) {
                                            $actualizado                         = $nuevo;
                                            $actualizado['id_usuario_modifica'] = $id_usuario;
                                            $actualizado['updated_at']          = $date;

                                            DB::table('vidrios_paneles')
                                                ->where('codigo', $codigo)
                                                ->update($actualizado);

                                            $registrosActualizadosVidrios[] = $actualizado;
                                        } else {
                                            DB::table('vidrios_paneles')
                                                ->where('codigo', $codigo)
                                                ->update(['estado' => 1]);
                                        }
                                    }
                                } catch (\Throwable $e) {
                                    $erroresVidrios[] = [
                                        'fila'   => $r,
                                        'codigo' => $r['codigo'] ?? null,
                                        'error'  => $e->getMessage(),
                                    ];
                                }
                            }

                            if (!empty($codigosExcelVidrios)) {
                                DB::table('vidrios_paneles')
                                    ->whereNotIn('codigo', $codigosExcelVidrios)
                                    ->where('estado', 1)
                                    ->update([
                                        'estado'              => 0,
                                        'id_usuario_modifica' => $id_usuario,
                                        'updated_at'          => $date,
                                    ]);
                            }
                        });

                        break;

                    default:
                        // hoja no usada
                        break;
                }
            }

            // Guardar historial solo cuando haya nuevos o actualizados (1=perfiles, 2=accesorios, 3=acabados, 4=vidrios)
            $idUsuario = auth()->id();
            $createdAt = now()->format('Y-m-d H:i:s');

            $tiposConDatos = [
                [1, $registrosNuevosPerfiles, $registrosActualizadosPerfiles],
                [2, $registrosNuevosAccesorios, $registrosActualizadosAccesorios],
                [3, $registrosNuevosAcabados, $registrosActualizadosAcabados],
                [4, $registrosNuevosVidrios, $registrosActualizadosVidrios],
            ];

            foreach ($tiposConDatos as [$tipoMaterial, $nuevos, $actualizados]) {
                $hayNuevos = !empty($nuevos);
                $hayActualizados = !empty($actualizados);
                if ($hayNuevos || $hayActualizados) {
                    DB::table('importacion_materiales_historial')->insert([
                        'id_usuario_crea' => $idUsuario,
                        'tipo_material'   => $tipoMaterial,
                        'historial'       => json_encode([
                            'nuevos'       => $nuevos,
                            'actualizados' => $actualizados,
                            'created_at'   => $createdAt,
                        ]),
                        'created_at'      => $createdAt,
                    ]);
                }
            }

            $mensaje = [
                "Titulo"    => "Éxito",
                "Respuesta" => "Importación completada.",
                "Tipo"      => "success",
                'nuevos_vidrios'          => $registrosNuevosVidrios,
                'actualizados_vidrios'    => $registrosActualizadosVidrios,
                'errores_vidrios'         => $erroresVidrios,
                'nuevos_perfiles'         => $registrosNuevosPerfiles,
                'actualizados_perfiles'   => $registrosActualizadosPerfiles,
                'errores_perfiles'        => $erroresPerfiles,
                'nuevos_accesorios'       => $registrosNuevosAccesorios,
                'actualizados_accesorios' => $registrosActualizadosAccesorios,
                'errores_accesorios'      => $erroresAccesorios,
                'nuevos_acabados'         => $registrosNuevosAcabados,
                'actualizados_acabados'   => $registrosActualizadosAcabados,
                'errores_acabados'        => $erroresAcabados,
            ];
        } catch (\Throwable $e) {
            $mensaje = [
                "Titulo"          => "Error",
                "Respuesta"       => "Error al importar: " . $e->getMessage(),
                "respuesta_error" => $e->getMessage(),
                "Tipo"            => "error"
            ];
        }

        return response()->json($mensaje);
    }

    private function leerEncabezadosNormalizados($sheet): array
    {
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

        $encabezados = [];
        $mapColIndexToHeader = [];

        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
            $raw = $sheet->getCell($colLetter . '1')->getValue();

            if ($raw === null) {
                continue;
            }

            $norm = $this->normalizarEncabezado((string)$raw);

            if ($norm !== '') {
                $encabezados[$colLetter] = $norm;
                $mapColIndexToHeader[$colLetter] = $norm;
            }
        }

        return [$encabezados, $mapColIndexToHeader];
    }

    private function normalizarEncabezado(string $s): string
    {
        $s = (string) $s;
        $s = mb_strtolower($s, 'UTF-8');
        $s = strtr($s, [
            'á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n',
            'Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','Ñ'=>'n',
        ]);
        $s = preg_replace(
            '/(?<!\d)(?:\d{1,2}[\/\-\._]\d{1,2}[\/\-\._]\d{2,4}|\d{4}[\/\-\._]\d{2}[\/\-\._]\d{2})(?!\d)/u',
            '',
            $s
        );

        $s = preg_replace('/[ \-]+/u', '_', $s);

        $s = preg_replace('/[^a-z0-9_]+/u', '_', $s);

        $s = preg_replace('/_+/', '_', $s);
        $s = trim($s, '_');

        return $s;
    }

    private function construirMapaColumnas(array $encabezados, array $esperadas): array
    {
        $mapFieldToCol = [];
        $duplicados = [];
        $noMapeados = [];

        foreach ($encabezados as $colLetter => $hdr) {
            if (in_array($hdr, $esperadas, true)) {
                if (isset($mapFieldToCol[$hdr])) {
                    $duplicados[] = ['field' => $hdr, 'cols' => [$mapFieldToCol[$hdr], $colLetter]];
                } else {
                    $mapFieldToCol[$hdr] = $colLetter;
                }
            } else {
                $noMapeados[] = ['col' => $colLetter, 'header' => $hdr];
            }
        }

        $faltantes = array_diff($esperadas, array_keys($mapFieldToCol));

        return [$mapFieldToCol, $faltantes, $duplicados, $noMapeados];
    }

    /**
     * Normaliza un valor para comparación al re-importar (evita falsos "actualizados" por formato/tipo).
     * Tipos: 'int', 'float', 'fecha', 'string'
     */
    private function valorComparable($valor, string $tipo = 'string')
    {
        $vacio = $valor === null
            || $valor === ''
            || (is_string($valor) && trim($valor) === '')
            || (is_string($valor) && preg_match('/^0000-00-00/', $valor));

        if ($vacio) {
            if ($tipo === 'int') {
                return 0;
            }
            if ($tipo === 'float') {
                return '0.00';
            }
            if ($tipo === 'fecha') {
                return '';
            }
            return '';
        }

        switch ($tipo) {
            case 'int':
                return (int) $valor;
            case 'float':
                return number_format((float) $valor, 2, '.', '');
            case 'fecha':
                $s = trim((string) $valor);
                if (preg_match('/^(\d{4}-\d{2}-\d{2})/', $s, $m)) {
                    return $m[1];
                }
                $ts = strtotime($s);
                return $ts ? date('Y-m-d', $ts) : $s;
            default:
                return trim((string) $valor);
        }
    }

    // public function ImportarMateriales(Request $request)
    // {
    
    //     try {
            

    
    //         foreach ($spreadsheet->getSheetNames() as $nombreHoja) {
    //             $nombreLimpio = strtolower(trim($nombreHoja));
    
    //             if (!in_array($nombreLimpio, $hojasValidas)) {
    //                 continue;
    //             }
    
    //             $hoja = $spreadsheet->getSheetByName($nombreHoja);

    //             $datos = $hoja->toArray(null, true, true, false);
    
    //             $encabezado = $datos[0];
    //             unset($datos[0]);
    
    //             $codigosExcel = [];
    //             $codigosExcelPerfiles = [];
    //             $codigosExcelAcabados  = [];
    //             $codigosExcelAccesorios  = [];
    //             foreach ($datos as $fila) {
    //                 switch ($nombreLimpio) {
    //                     case 'perfiles':
    //                         if ($checkPerfiles == 1 || ($checkPerfiles == 0 && $checkTodos == 1)) {
    //                             $columnasEsperadas = [
    //                                 'serie', 
    //                                 'ref maxcut', 
    //                                 'ref fp-pro', 
    //                                 'descripcion', 
    //                                 'alias sap',
    //                                 'ref fp-pro2',
    //                                 'serie3',
    //                                 'kg/m',
    //                                 'perimetro (mm)',
    //                                 '$/metro crudo',
    //                                 '$/metro pintura',
    //                                 '$/metro alumn + pint',
    //                                 'ult compra',
    //                                 'unidad de medida',
    //                             ];

    //                             foreach ($hoja->getColumnIterator() as $col) {
    //                                 $colIndex = $col->getColumnIndex();
    //                                 $valor = $hoja->getCell($colIndex . '1')->getValue();

    //                                 if ($valor) {

    //                                     $valorNormalizado = preg_replace('/\s+/', ' ', (string)$valor);
    //                                     $valorNormalizado = strtolower(trim($valorNormalizado));
    //                                     $valorNormalizado = preg_replace(
    //                                         '/\s*(?:\d{4}[\/-]\d{1,2}[\/-]\d{1,2}|\d{1,2}[\/-]\d{1,2}(?:[\/-]\d{2,4})?)$/',
    //                                         '',
    //                                         $valorNormalizado
    //                                     );
    //                                     $valorNormalizado = trim($valorNormalizado);
    //                                     $encabezados[] = $valorNormalizado;
    //                                 }
    //                             }
                                
    //                             $faltantes = array_diff($columnasEsperadas, $encabezados);
    //                             if (!empty($faltantes)) {
    //                                 throw new \Exception("Faltan columnas en el archivo: " . implode(", ", $faltantes));
    //                             }
    //                             dd($datos, $fila);

    //                         $codigo = trim($fila[4] ?? '');
    //                         $codigosExcelPerfiles[] = $codigo;

    //                         $descripcion = trim($fila[3] ?? '');
    //                         $referencia = trim($fila[2] ?? '');
    //                         $nombreSerie = trim($fila[0] ?? '');
    //                         $kg = trim($fila[7] ?? '');
    //                         $perimetro = trim($fila[8] ?? '');
    //                         $precio_crudo = limpiarMoneda($fila[9] ?? 0);
    //                         $precio_final = limpiarMoneda($fila[10] ?? 0);
    //                         $precio_pintura = limpiarMoneda($fila[11] ?? 0);
    //                         $ultima_compra = trim($fila[12] ?? '');



    //                         $existente = DB::table('perfiles')->where('codigo', $codigo)->first();

    //                         $nuevo = [
    //                             'codigo' => $codigo,
    //                             'descripcion' => $descripcion,
    //                             'referencia' => $referencia,
    //                             'id_serie' => $idSerie,
    //                             'kg' => $kg,
    //                             'perimetro' => $perimetro,
    //                             'precio_crudo' => $precio_crudo,
    //                             'precio_final' => $precio_final,
    //                             'precio_pintura' => $precio_pintura,
    //                             'ultima_compra' => $ultima_compra,
    //                             'is_cotizador' => 1,
    //                             'estado' => 1,
    //                         ];

    //                         if (!$existente) {
    //                             $nuevo['id_usuario_crea'] = $id_usuario;
    //                             $nuevo['created_at'] = $date;

    //                             DB::table('perfiles')->insert($nuevo);
    //                         } else {
    //                             $existenteArray = (array)$existente;

    //                             $diferente = false;
    //                             foreach ($nuevo as $clave => $valor) {
    //                                 if ($existenteArray[$clave] != $valor) {
    //                                     $diferente = true;
    //                                     break;
    //                                 }
    //                             }

    //                             if ($diferente) {
    //                                 $actualizado = $nuevo;
    //                                 $actualizado['id_usuario_modifica'] = $id_usuario;
    //                                 $actualizado['updated_at'] = $date;
    //                                 $actualizado['is_cotizador'] = 1;

    //                                 DB::table('perfiles')->where('codigo', $codigo)->update($actualizado);
    //                             } else {
    //                                 DB::table('perfiles')->where('codigo', $codigo)->update(['estado' => 1, 'is_cotizador' => 1]);
    //                             }
    //                         } 
    //                         DB::table('perfiles')
    //                             ->whereNotIn('codigo', $codigosExcelPerfiles)
    //                             ->where('estado', 1)
    //                             ->update([
    //                                 'estado' => 0,
    //                                 'id_usuario_modifica' => $id_usuario,
    //                                 'updated_at' => $date,
    //                             ]);    
    //                             break;
    //                         } else {
    //                             continue 2;
    //                         }
    //     case 'accesorios':
    //         if ($checkAccesorios == 1 || ($checkAccesorios == 0 && $checkTodos == 1)) {
    //     try {
    //         $codigo = trim($fila[5] ?? '');
    //         $codigosExcelAccesorios[] = $codigo;

    //         $descripcion = limpiarTexto(trim($fila[3] ?? ''));
    //         $referencia = trim($fila[2] ?? '');
    //         $nombreSerie = trim($fila[0] ?? '');
    //         $nombreCategoria = trim($fila[1] ?? '');
    //         $nombreUnidad = trim($fila[4] ?? '');

    //         $precioRaw = $fila[7] ?? 0;
    //         $precio_und = limpiarMoneda($precioRaw);
    //         if (!is_numeric($precio_und)) {
    //             $precio_und = 0;
    //         }

    //         $ultimaRaw = trim($fila[8] ?? '');
    //         $ultima_compra = limpiarTexto($ultimaRaw);
    //         if (!strtotime($ultima_compra)) {
    //             $ultima_compra = "0";
    //         }

    //         $idSerie = DB::table('series')->where('descripcion', $nombreSerie)->value('id');
    //         if (!$idSerie) {
    //             $idSerie = DB::table('series')->insertGetId(['descripcion' => $nombreSerie]);
    //         }

    //         $idCategoria = DB::table('accesorios_categorias')->where('descripcion', $nombreCategoria)->value('id');
    //         if (!$idCategoria) {
    //             $idCategoria = DB::table('accesorios_categorias')->insertGetId(['descripcion' => $nombreCategoria]);
    //         }

    //         $idUnidad = DB::table('unidades')->where('codigo', $nombreUnidad)->value('id');
    //         if (!$idUnidad) {
    //             $idUnidad = DB::table('unidades')->insertGetId(['codigo' => $nombreUnidad]);
    //         }

    //         $existente = DB::table('accesorios')->where('codigo', $codigo)->first();

    //         $nuevo = [
    //             'codigo' => $codigo,
    //             'descripcion' => $descripcion,
    //             'referencia' => $referencia,
    //             'id_serie' => $idSerie,
    //             'id_categoria' => $idCategoria,
    //             'id_unidad' => $idUnidad,
    //             'precio_und' => $precio_und,
    //             'ultima_compra' => $ultima_compra,
    //             'estado' => 1,
    //         ];

    //         if (!$existente) {
    //             $nuevo['id_usuario_crea'] = $id_usuario;
    //             $nuevo['created_at'] = $date;
    //             DB::table('accesorios')->insert($nuevo);
    //         } else {
    //             $existenteArray = (array)$existente;
    //             $diferente = false;
    //             foreach ($nuevo as $clave => $valor) {
    //                 if ($existenteArray[$clave] != $valor) {
    //                     $diferente = true;
    //                     break;
    //                 }
    //             }

    //             if ($diferente) {
    //                 $actualizado = $nuevo;
    //                 $actualizado['id_usuario_modifica'] = $id_usuario;
    //                 $actualizado['updated_at'] = $date;

    //                 DB::table('accesorios')->where('codigo', $codigo)->update($actualizado);
    //             } else {
    //                 DB::table('accesorios')->where('codigo', $codigo)->update(['estado' => 1]);
    //             }
    //         }

    //     } catch (\Throwable $e) {
    //         throw new \Exception("Error en accesorios con código '$codigo': " . $e->getMessage());
    //     }

    //     break;
    //         } else {
    //     continue 2;
    //         }
    //                     case 'acabados':
    //                         if ($checkAcabados == 1 || ($checkAcabados == 0 && $checkTodos == 1)) {

    //                         $codigo = trim($fila[1] ?? '');
    //                         $codigosExcelAcabados[] = $codigo;

    //                         $descripcion = trim($fila[2] ?? '');
    //                         $tratamiento_fppro = trim($fila[0] ?? '');
    //                         $observaciones = trim($fila[3] ?? '');
    //                         $proveedor = trim($fila[4] ?? '');
    //                         $codigo_proveedor = trim($fila[5] ?? '');
    //                         $tipo = trim($fila[6] ?? '');

    //                         $existente = DB::table('acabados')->where('codigo', $codigo)->first();

    //                         $nuevo = [
    //                             'codigo' => $codigo,
    //                             'descripcion' => $descripcion,
    //                             'tratamiento_fppro' => $tratamiento_fppro,
    //                             'observaciones' => $observaciones,
    //                             'proveedor' => $proveedor,
    //                             'codigo_proveedor' => $codigo_proveedor,
    //                             'tipo' => $tipo,
    //                             'estado' => 1,
    //                         ];

    //                         if (!$existente) {
    //                             $nuevo['id_usuario_crea'] = $id_usuario;
    //                             $nuevo['created_at'] = $date;

    //                             DB::table('acabados')->insert($nuevo);
    //                         } else {
    //                             $existenteArray = (array)$existente;

    //                             $diferente = false;
    //                             foreach ($nuevo as $clave => $valor) {
    //                                 if ($existenteArray[$clave] != $valor) {
    //                                     $diferente = true;
    //                                     break;
    //                                 }
    //                             }

    //                             if ($diferente) {
    //                                 $actualizado = $nuevo;
    //                                 $actualizado['id_usuario_modifica'] = $id_usuario;
    //                                 $actualizado['updated_at'] = $date;

    //                                 DB::table('acabados')->where('codigo', $codigo)->update($actualizado);
    //                             } else {
    //                                 DB::table('acabados')->where('codigo', $codigo)->update(['estado' => 1]);
    //                             }
    //                         }

    //                         DB::table('acabados')
    //                             ->whereNotIn('codigo', $codigosExcelAcabados)
    //                             ->where('estado', 1)
    //                             ->update([
    //                                 'estado' => 0,
    //                                 'id_usuario_modifica' => $id_usuario,
    //                                 'updated_at' => $date,
    //                             ]);

    //                             break;
    //                             } else {
    //                                 continue 2;
    //                             }
    //                     case 'vidrios':
    //                         if ($checkVidrios == 1 || ($checkVidrios == 0 && $checkTodos == 1)) {
    //                         $codigo = trim($fila[0] ?? '');
    //                         $codigosExcel[] = $codigo;
    //                         $tratamiento = trim($fila[1] ?? '');
    //                         $color = trim($fila[2] ?? '');
    //                         $descripcion = trim($fila[3] ?? '');
    //                         $valorM2 = limpiarMoneda($fila[4] ?? 0);
    //                         $ruptura = trim($fila[5] ?? '');
    //                         $variacion = trim($fila[6] ?? '');

    //                         $existente = DB::table('vidrios_paneles')->where('codigo', $codigo)->first();
    //                         $valor_base = floatval($valorM2);
    //                         $porcentaje_ruptura = floatval($ruptura);
    //                         $porcentaje_variacion = floatval($variacion);
    //                         $total_m2 = $valor_base + ($valor_base * $porcentaje_ruptura / 100) + ($valor_base * $porcentaje_variacion / 100);
    //                         $nuevo = [
    //                             'codigo' => $codigo,
    //                             'tratamiento' => $tratamiento,
    //                             'color' => $color,
    //                             'descripcion' => $descripcion,
    //                             'valorM2' => $valorM2,
    //                             'porcentaje_ruptura' => $ruptura,
    //                             'tipo' => 1,
    //                             'porcentaje_variacion' => $variacion,
    //                             'id_usuario_crea' => $id_usuario,
    //                             'created_at' => $date,
    //                             'estado' => 1,
    //                             'is_cotizador' => 1,
    //                             'total_m2' => $total_m2,
    //                         ];

    //                         if (!$existente) {
    //                             DB::table('vidrios_paneles')->insert($nuevo);
    //                         } else {
    //                             $existenteArray = (array)$existente;

    //                             $diferente = false;
    //                             foreach ($nuevo as $clave => $valor) {
    //                                 if (in_array($clave, ['id_usuario_crea', 'created_at'])) {
    //                                     continue;
    //                                 }
    //                                 if ($existenteArray[$clave] != $valor) {
    //                                     $diferente = true;
    //                                     break;
    //                                 }
    //                             }

    //                             if ($diferente) {
    //                                 $actualizado = $nuevo;
    //                                 unset($actualizado['id_usuario_crea'], $actualizado['created_at']); 
    //                                 $actualizado['id_usuario_modifica'] = $id_usuario;
    //                                 $actualizado['updated_at'] = $date;
    //                                 DB::table('vidrios_paneles')->where('codigo', $codigo)->update($actualizado);
    //                             } else{
    //                                 DB::table('vidrios_paneles')->where('codigo', $codigo)->update(['estado' => 1]);
    //                                 DB::table('vidrios_paneles')->where('codigo', $codigo)->update(['id_cotizador' => 1]);
    //                             }
    //                         }

    //                         DB::table('vidrios_paneles')
    //                             ->whereNotIn('codigo', $codigosExcel)
    //                             ->where('estado', 1)
    //                             ->update([
    //                                 'estado' => 0,
    //                                 'is_cotizador' => 0,
    //                                 'id_usuario_modifica' => $id_usuario,
    //                                 'updated_at' => $date,
    //                             ]);

    //                         break;
    //                     } else {
    //                         continue 2;
    //                     }
    //                 }
    //             }
    //             }
    
    //         $mensaje = [
    //             "Titulo" => "Éxito",
    //             "Respuesta" => "Importación completada.",
    //             "Tipo" => "success"
    //         ];
    //     } catch (\Exception $e) {
    //         dd($e);
    //         $mensaje = [
    //             "Titulo" => "Error",
    //             "Respuesta" => "Error al importar: " . $e->getMessage(),
    //             "Tipo" => "error"
    //         ];
    //     }
    
    //     return response()->json($mensaje);
    // }

    public function MostrarPerfil(){
        $datos = json_decode($_POST['data']);
        $perfil = "";
        try {
            $perfil = DB::table('perfiles')
                        ->select('perfiles.*', 'series.descripcion AS serie')
                        ->leftJoin('series', 'series.id', '=', 'perfiles.id_serie')
                        ->where('perfiles.id', $datos)
                        ->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "perfil"=>$perfil,

            ];

        } catch (\Exception $e) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Algo salio mal contacte con al administrador del sistema.",
                "Tipo"=>"error",
                "perfil"=>$perfil,
            ];
        }

        return json_encode($mensaje);
    }

    public function MostrarVidrio(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        $vidrio = "";
        try {
            $vidrio = DB::table('vidrios_paneles')
                        ->select('vidrios_paneles.*')
                        ->where('vidrios_paneles.id', $datos)
                        ->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "vidrio"=>$vidrio,

            ];

        } catch (\Exception $e) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Algo salio mal contacte con al administrador del sistema.",
                "Tipo"=>"error",
                "vidrio"=>$vidrio,
            ];
        }

        return json_encode($mensaje);
    }

    public function MostrarAccesorio(){
        $datos = json_decode($_POST['data']);
        // dd($datos);
        $accesorio = "";
        try {
            $accesorio = DB::table('accesorios')
                        ->select('accesorios.*','series.descripcion as serie','accesorios_categorias.descripcion as categoria','unidades.codigo as unidad')
                        ->leftJoin('series', 'series.id', '=', 'accesorios.id_serie')
                        ->leftJoin('accesorios_categorias', 'accesorios_categorias.id', '=', 'accesorios.id_categoria')
                        ->leftJoin('unidades', 'unidades.id', '=', 'accesorios.id_unidad')
                        ->where('accesorios.id', $datos)
                        ->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "accesorio"=>$accesorio,

            ];

        } catch (\Exception $e) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Algo salio mal contacte con al administrador del sistema.",
                "Tipo"=>"error",
                "accesorio"=>$accesorio,
            ];
        }

        return json_encode($mensaje);
    }

    public function MostrarAcabado(){
        $datos = json_decode($_POST['data']);
        $acabado = "";
        try {
            $acabado = DB::table('acabados')
                        ->select('acabados.*')
                        ->where('acabados.id', $datos)
                        ->first();
            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"la informaci&oacuten satisfatoria",
                "Tipo"=>"success",
                "acabado"=>$acabado,

            ];

        } catch (\Exception $e) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Algo salio mal contacte con al administrador del sistema.",
                "Tipo"=>"error",
                "acabado"=>$acabado,
            ];
        }

        return json_encode($mensaje);
    }
}
