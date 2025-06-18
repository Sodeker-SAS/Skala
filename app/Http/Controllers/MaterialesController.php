<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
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
                            'perfiles.id',
                            'perfiles.codigo',
                            'perfiles.descripcion',
                            'perfiles.referencia',
                            'series.descripcion AS serie',
                        ])
                        ->leftJoin('series', 'series.id', '=', 'perfiles.id_serie')
                        ->get();
            $vidrios = DB::table('vidrios_paneles')
                        ->select([
                            'id',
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
                            'id',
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

    public function ImportarMateriales(Request $request)
    {
        $mensaje = "";

        function limpiarMoneda($valor) {
            $limpio = str_replace(['$', ',', ' '], '', $valor);
            return floatval($limpio);
        }

        function limpiarTexto($texto) {
            return mb_convert_encoding($texto, 'UTF-8', 'UTF-8');
        }
    
        try {
            $archivo = $request->file('archivo');
            $checkPerfiles = $request->input('perfiles');
            $checkVidrios = $request->input('vidrios');
            $checkAccesorios = $request->input('accesorios');
            $checkAcabados = $request->input('acabados');
            $checkTodos = $request->input('todos');

            if (!$archivo) {
                throw new \Exception("No se recibió el archivo.");
            }
    
            $spreadsheet = IOFactory::load($archivo->getRealPath());
            // dd($spreadsheet);
    
            $hojasValidas = ['perfiles', 'accesorios', 'acabados', 'vidrios'];
    
            foreach ($spreadsheet->getSheetNames() as $nombreHoja) {
                $nombreLimpio = strtolower(trim($nombreHoja));
    
                if (!in_array($nombreLimpio, $hojasValidas)) {
                    continue;
                }
    
                $hoja = $spreadsheet->getSheetByName($nombreHoja);
                $datos = $hoja->toArray(null, true, true, false);
                // dd($nombreLimpio, $datos);
    
                // if (count($datos) < 2) continue 2;
    
                $encabezado = $datos[0];
                unset($datos[0]);
                // dd($datos);
    
                foreach ($datos as $fila) {
                    switch ($nombreLimpio) {
                        case 'perfiles':
                            if ($checkPerfiles == 1 || ($checkPerfiles == 0 && $checkTodos == 1)) {
                                $codigo = trim($fila[4] ?? '');
                                $descripcion = trim($fila[3] ?? '');
                                $referencia = trim($fila[2] ?? '');
                                $nombreSerie = trim($fila[0] ?? '');
                                $kg = trim($fila[7] ?? '');
                                $perimetro = trim($fila[8] ?? '');
                                $metro_crudo = limpiarMoneda($fila[9] ?? 0);
                                $precio_und = limpiarMoneda($fila[10] ?? 0);
                                $metro_aluminio = limpiarMoneda($fila[11] ?? 0);
                                $ultima_compra = trim($fila[12] ?? '');
                                // Buscar el id de la serie
                                $idSerie = DB::table('series')->where('descripcion', $nombreSerie)->value('id');
    
                                if (!$idSerie) {
                                    $idSerie = DB::table('series')->insertGetId([
                                        'descripcion' => $nombreSerie,
                                    ]);
                                }
        
                                $existente = DB::table('perfiles')->where('codigo', $codigo)->first();
        
                                $nuevo = [
                                    'codigo' => $codigo,
                                    'descripcion' => $descripcion,
                                    'referencia' => $referencia,
                                    'id_serie' => $idSerie,
                                    'kg' => $kg,
                                    'perimetro' => $perimetro,
                                    'metro_crudo' => $metro_crudo,
                                    'precio_und' => $precio_und,
                                    'metro_aluminio' => $metro_aluminio,
                                    'ultima_compra' => $ultima_compra,
                                ];
    
                                if (!$existente) {
                                    // No existe, insertar
                                    DB::table('perfiles')->insert($nuevo);
                                } else {
                                    // Convertir a array para comparar
                                    $existenteArray = (array)$existente;
                            
                                    // Verificar si hay algún cambio
                                    $diferente = false;
                                    foreach ($nuevo as $clave => $valor) {
                                        if ($existenteArray[$clave] != $valor) {
                                            $diferente = true;
                                            break;
                                        }
                                    }
                            
                                    if ($diferente) {
                                        DB::table('perfiles')->where('codigo', $codigo)->update($nuevo);
                                    }
                                }
                                break;
                            } else{
                                continue 2;
                            }
                            case 'accesorios':
                                if ($checkAccesorios == 1 || ($checkAccesorios == 0 && $checkTodos == 1)) {
                                    $codigo = trim($fila[5] ?? '');
                                    $descripcion = limpiarTexto(trim($fila[3] ?? ''));
                                    $referencia = trim($fila[2] ?? '');
                                    $nombreSerie = trim($fila[0] ?? '');
                                    $nombreCategoria = trim($fila[1] ?? '');
                                    $nombreUnidad = trim($fila[4] ?? '');

                                    // Validar precio: si no es numérico, colocar 0
                                    $precioRaw = $fila[7] ?? 0;
                                    $precio_und = limpiarMoneda($precioRaw);
                                    if (!is_numeric($precio_und)) {
                                    $precio_und = 0;
                                    }

                                    // Validar fecha: si no es fecha válida, colocar "0"
                                    $ultimaRaw = trim($fila[8] ?? '');
                                    $ultima_compra = limpiarTexto($ultimaRaw);
                                    if (!strtotime($ultima_compra)) {
                                        $ultima_compra = "0";
                                    }

                                    // Buscar el id de la serie
                                    $idSerie = DB::table('series')->where('descripcion', $nombreSerie)->value('id');
                                    $idCategoria = DB::table('accesorios_categorias')->where('descripcion', $nombreCategoria)->value('id');
                                    $idUnidad = DB::table('unidades')->where('codigo', $nombreUnidad)->value('id');

                                    if (!$idSerie) {
                                        $idSerie = DB::table('series')->insertGetId([
                                        'descripcion' => $nombreSerie,
                                    ]);
                                    }
                                    if (!$idCategoria) {
                                        $idCategoria = DB::table('accesorios_categorias')->insertGetId([
                                        'descripcion' => $nombreCategoria,
                                        ]);
                                    }
                                    if (!$idUnidad) {
                                        $idUnidad = DB::table('unidades')->insertGetId([
                                        'codigo' => $nombreUnidad,
                                    ]);
                                    }

                                    $existente = DB::table('accesorios')->where('codigo', $codigo)->first();

                                    $nuevo = [
                                        'codigo' => $codigo,
                                        'descripcion' => $descripcion,
                                        'referencia' => $referencia,
                                        'id_serie' => $idSerie,
                                        'id_categoria' => $idCategoria,
                                        'id_unidad' => $idUnidad,
                                        'precio_und' => $precio_und,
                                        'ultima_compra' => $ultima_compra,
                                    ];

                                    if (!$existente) {
                                        DB::table('accesorios')->insert($nuevo);
                                    } else {
                                        $existenteArray = (array)$existente;
                                        $diferente = false;
                                        foreach ($nuevo as $clave => $valor) {
                                            if ($existenteArray[$clave] != $valor) {
                                            $diferente = true;
                                            break;
                                            }
                                        }
                                        if ($diferente) {
                                            DB::table('accesorios')->where('codigo', $codigo)->update($nuevo);
                                        }
                                    }
                                    break;
                                } else {
                                continue 2;
                                }
                        case 'acabados':
                            if ($checkAcabados == 1 || ($checkAcabados == 0 && $checkTodos == 1)) {
                                $codigo = trim($fila[1] ?? '');
                                $descripcion = trim($fila[2] ?? '');
                                $tratamiento_fppro = trim($fila[0] ?? '');
                                $observaciones = trim($fila[3] ?? '');
                                $proveedor = trim($fila[4] ?? '');
                                $codigo_proveedor = trim($fila[5] ?? '');
                                $tipo = trim($fila[6] ?? '');
    
                                $existente = DB::table('acabados')->where('codigo', $codigo)->first();
        
                                $nuevo = [
                                    'codigo' => $codigo,
                                    'descripcion' => $descripcion,
                                    'tratamiento_fppro' => $tratamiento_fppro,
                                    'observaciones' => $observaciones,
                                    'proveedor' => $proveedor,
                                    'codigo_proveedor' => $codigo_proveedor,
                                    'tipo' => $tipo,
                                ];
                                if (!$existente) {
                                    // No existe, insertar
                                    DB::table('acabados')->insert($nuevo);
                                } else {
                                    // Convertir a array para comparar
                                    $existenteArray = (array)$existente;
                            
                                    // Verificar si hay algún cambio
                                    $diferente = false;
                                    foreach ($nuevo as $clave => $valor) {
                                        if ($existenteArray[$clave] != $valor) {
                                            $diferente = true;
                                            break;
                                        }
                                    }
                            
                                    if ($diferente) {
                                        DB::table('acabados')->where('codigo', $codigo)->update($nuevo);
                                    }
                                }
                                break;
                            } else {
                                continue 2;
                            }
                        case 'vidrios':
                            if($checkVidrios == 1 || ($checkVidrios == 0 && $checkTodos == 1)){
                                $codigo = trim($fila[0] ?? '');
                                $tratamiento = trim($fila[1] ?? '');
                                $color = trim($fila[2] ?? '');
                                $descripcion = trim($fila[3] ?? '');
                                // $tipo = trim($fila[3] ?? '');
                                $valorM2 = limpiarMoneda($fila[4] ?? 0);
                                $ruptura = trim($fila[5] ?? '');
                                $variacion = trim($fila[6] ?? '');
    
                                $existente = DB::table('vidrios_paneles')->where('codigo', $codigo)->first();
        
                                $nuevo = [
                                    'codigo' => $codigo,
                                    'tratamiento' => $tratamiento,
                                    'color' => $color,
                                    'descripcion' => $descripcion,
                                    'valorM2' => $valorM2,
                                    'ruptura' => $ruptura,
                                    'variacion' => $variacion,
                                ];
                                if (!$existente) {
                                    // No existe, insertar
                                    DB::table('vidrios_paneles')->insert($nuevo);
                                } else {
                                    // Convertir a array para comparar
                                    $existenteArray = (array)$existente;
                            
                                    // Verificar si hay algún cambio
                                    $diferente = false;
                                    foreach ($nuevo as $clave => $valor) {
                                        if ($existenteArray[$clave] != $valor) {
                                            $diferente = true;
                                            break;
                                        }
                                    }
                            
                                    if ($diferente) {
                                        DB::table('vidrios_paneles')->where('codigo', $codigo)->update($nuevo);
                                    }
                                }
                                // Repite lógica con su propia relación si la hay
                                break;
                            } else{
                                continue 2;
                            }
                    }
                }
            }
    
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Importación completada.",
                "Tipo" => "success"
            ];
        } catch (\Exception $e) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al importar: " . $e->getMessage(),
                "Tipo" => "error"
            ];
        }
    
        return response()->json($mensaje);
    }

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
        // dd($datos);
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
