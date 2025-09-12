<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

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

    public function ImportarMateriales(Request $request)
    {
        $mensaje = "";
        $id_usuario = auth()->user()->id;
        $date = date('y-m-d H:i:s');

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
            $hoja = $spreadsheet->getActiveSheet();
            $encabezados = [];
            $columnasEsperadas =[];

            $hojasValidas = ['perfiles', 'accesorios', 'acabados', 'vidrios'];

    
            foreach ($spreadsheet->getSheetNames() as $nombreHoja) {
                $nombreLimpio = strtolower(trim($nombreHoja));
    
                if (!in_array($nombreLimpio, $hojasValidas)) {
                    continue;
                }
    
                $hoja = $spreadsheet->getSheetByName($nombreHoja);

                $datos = $hoja->toArray(null, true, true, false);
    
                $encabezado = $datos[0];
                unset($datos[0]);
    
                $codigosExcel = [];
                $codigosExcelPerfiles = [];
                $codigosExcelAcabados  = [];
                $codigosExcelAccesorios  = [];
                foreach ($datos as $fila) {
                    switch ($nombreLimpio) {
                        case 'perfiles':
                            if ($checkPerfiles == 1 || ($checkPerfiles == 0 && $checkTodos == 1)) {
                                $columnasEsperadas = [
                                    'serie', 
                                    'ref maxcut', 
                                    'ref fp-pro', 
                                    'descripcion', 
                                    'alias sap',
                                    'ref fp-pro2',
                                    'serie3',
                                    'kg/m',
                                    'perimetro (mm)',
                                    '$/metro crudo',
                                    '$/metro pintura',
                                    '$/metro alumn + pint',
                                    'ult compra',
                                    'unidad de medida',
                                ];

                                foreach ($hoja->getColumnIterator() as $col) {
                                    $colIndex = $col->getColumnIndex();
                                    $valor = $hoja->getCell($colIndex . '1')->getValue();

                                    if ($valor) {

                                        $valorNormalizado = preg_replace('/\s+/', ' ', (string)$valor);
                                        $valorNormalizado = strtolower(trim($valorNormalizado));
                                        $valorNormalizado = preg_replace(
                                            '/\s*(?:\d{4}[\/-]\d{1,2}[\/-]\d{1,2}|\d{1,2}[\/-]\d{1,2}(?:[\/-]\d{2,4})?)$/',
                                            '',
                                            $valorNormalizado
                                        );
                                        $valorNormalizado = trim($valorNormalizado);
                                        $encabezados[] = $valorNormalizado;
                                    }
                                }
                                
                                $faltantes = array_diff($columnasEsperadas, $encabezados);
                                if (!empty($faltantes)) {
                                    throw new \Exception("Faltan columnas en el archivo: " . implode(", ", $faltantes));
                                }

                                [$columnaAField, $faltantes, $duplicados, $noMapeados] = $this->construirMapaColumnas(
                                    $encabezados,
                                    $columnasEsperadas
                                );

                                dd($columnaAField, $faltantes, $duplicados, $noMapeados);


                            

                            $codigo = trim($fila[4] ?? '');
                            $codigosExcelPerfiles[] = $codigo;

                            $descripcion = trim($fila[3] ?? '');
                            $referencia = trim($fila[2] ?? '');
                            $nombreSerie = trim($fila[0] ?? '');
                            $kg = trim($fila[7] ?? '');
                            $perimetro = trim($fila[8] ?? '');
                            $precio_crudo = limpiarMoneda($fila[9] ?? 0);
                            $precio_final = limpiarMoneda($fila[10] ?? 0);
                            $precio_pintura = limpiarMoneda($fila[11] ?? 0);
                            $ultima_compra = trim($fila[12] ?? '');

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
                                'precio_crudo' => $precio_crudo,
                                'precio_final' => $precio_final,
                                'precio_pintura' => $precio_pintura,
                                'ultima_compra' => $ultima_compra,
                                'is_cotizador' => 1,
                                'estado' => 1,
                            ];

                            if (!$existente) {
                                $nuevo['id_usuario_crea'] = $id_usuario;
                                $nuevo['created_at'] = $date;

                                DB::table('perfiles')->insert($nuevo);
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
                                    $actualizado = $nuevo;
                                    $actualizado['id_usuario_modifica'] = $id_usuario;
                                    $actualizado['updated_at'] = $date;
                                    $actualizado['is_cotizador'] = 1;

                                    DB::table('perfiles')->where('codigo', $codigo)->update($actualizado);
                                } else {
                                    DB::table('perfiles')->where('codigo', $codigo)->update(['estado' => 1, 'is_cotizador' => 1]);
                                }
                            } 
                            DB::table('perfiles')
                                ->whereNotIn('codigo', $codigosExcelPerfiles)
                                ->where('estado', 1)
                                ->update([
                                    'estado' => 0,
                                    'id_usuario_modifica' => $id_usuario,
                                    'updated_at' => $date,
                                ]);    
                                break;
                            } else {
                                continue 2;
                            }
case 'accesorios':
    if ($checkAccesorios == 1 || ($checkAccesorios == 0 && $checkTodos == 1)) {
        try {
            $codigo = trim($fila[5] ?? '');
            $codigosExcelAccesorios[] = $codigo;

            $descripcion = limpiarTexto(trim($fila[3] ?? ''));
            $referencia = trim($fila[2] ?? '');
            $nombreSerie = trim($fila[0] ?? '');
            $nombreCategoria = trim($fila[1] ?? '');
            $nombreUnidad = trim($fila[4] ?? '');

            $precioRaw = $fila[7] ?? 0;
            $precio_und = limpiarMoneda($precioRaw);
            if (!is_numeric($precio_und)) {
                $precio_und = 0;
            }

            $ultimaRaw = trim($fila[8] ?? '');
            $ultima_compra = limpiarTexto($ultimaRaw);
            if (!strtotime($ultima_compra)) {
                $ultima_compra = "0";
            }

            $idSerie = DB::table('series')->where('descripcion', $nombreSerie)->value('id');
            if (!$idSerie) {
                $idSerie = DB::table('series')->insertGetId(['descripcion' => $nombreSerie]);
            }

            $idCategoria = DB::table('accesorios_categorias')->where('descripcion', $nombreCategoria)->value('id');
            if (!$idCategoria) {
                $idCategoria = DB::table('accesorios_categorias')->insertGetId(['descripcion' => $nombreCategoria]);
            }

            $idUnidad = DB::table('unidades')->where('codigo', $nombreUnidad)->value('id');
            if (!$idUnidad) {
                $idUnidad = DB::table('unidades')->insertGetId(['codigo' => $nombreUnidad]);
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
                'estado' => 1,
            ];

            if (!$existente) {
                $nuevo['id_usuario_crea'] = $id_usuario;
                $nuevo['created_at'] = $date;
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
                    $actualizado = $nuevo;
                    $actualizado['id_usuario_modifica'] = $id_usuario;
                    $actualizado['updated_at'] = $date;

                    DB::table('accesorios')->where('codigo', $codigo)->update($actualizado);
                } else {
                    DB::table('accesorios')->where('codigo', $codigo)->update(['estado' => 1]);
                }
            }

        } catch (\Throwable $e) {
            throw new \Exception("Error en accesorios con código '$codigo': " . $e->getMessage());
        }

        break;
    } else {
        continue 2;
    }
                        case 'acabados':
                            if ($checkAcabados == 1 || ($checkAcabados == 0 && $checkTodos == 1)) {

                            $codigo = trim($fila[1] ?? '');
                            $codigosExcelAcabados[] = $codigo;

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
                                'estado' => 1,
                            ];

                            if (!$existente) {
                                $nuevo['id_usuario_crea'] = $id_usuario;
                                $nuevo['created_at'] = $date;

                                DB::table('acabados')->insert($nuevo);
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
                                    $actualizado = $nuevo;
                                    $actualizado['id_usuario_modifica'] = $id_usuario;
                                    $actualizado['updated_at'] = $date;

                                    DB::table('acabados')->where('codigo', $codigo)->update($actualizado);
                                } else {
                                    DB::table('acabados')->where('codigo', $codigo)->update(['estado' => 1]);
                                }
                            }

                            DB::table('acabados')
                                ->whereNotIn('codigo', $codigosExcelAcabados)
                                ->where('estado', 1)
                                ->update([
                                    'estado' => 0,
                                    'id_usuario_modifica' => $id_usuario,
                                    'updated_at' => $date,
                                ]);

                                break;
                                } else {
                                    continue 2;
                                }
                        case 'vidrios':
                            if ($checkVidrios == 1 || ($checkVidrios == 0 && $checkTodos == 1)) {
                            $codigo = trim($fila[0] ?? '');
                            $codigosExcel[] = $codigo;
                            $tratamiento = trim($fila[1] ?? '');
                            $color = trim($fila[2] ?? '');
                            $descripcion = trim($fila[3] ?? '');
                            $valorM2 = limpiarMoneda($fila[4] ?? 0);
                            $ruptura = trim($fila[5] ?? '');
                            $variacion = trim($fila[6] ?? '');

                            $existente = DB::table('vidrios_paneles')->where('codigo', $codigo)->first();
                            $valor_base = floatval($valorM2);
                            $porcentaje_ruptura = floatval($ruptura);
                            $porcentaje_variacion = floatval($variacion);
                            $total_m2 = $valor_base + ($valor_base * $porcentaje_ruptura / 100) + ($valor_base * $porcentaje_variacion / 100);
                            $nuevo = [
                                'codigo' => $codigo,
                                'tratamiento' => $tratamiento,
                                'color' => $color,
                                'descripcion' => $descripcion,
                                'valorM2' => $valorM2,
                                'porcentaje_ruptura' => $ruptura,
                                'tipo' => 1,
                                'porcentaje_variacion' => $variacion,
                                'id_usuario_crea' => $id_usuario,
                                'created_at' => $date,
                                'estado' => 1,
                                'is_cotizador' => 1,
                                'total_m2' => $total_m2,
                            ];

                            if (!$existente) {
                                DB::table('vidrios_paneles')->insert($nuevo);
                            } else {
                                $existenteArray = (array)$existente;

                                $diferente = false;
                                foreach ($nuevo as $clave => $valor) {
                                    if (in_array($clave, ['id_usuario_crea', 'created_at'])) {
                                        continue;
                                    }
                                    if ($existenteArray[$clave] != $valor) {
                                        $diferente = true;
                                        break;
                                    }
                                }

                                if ($diferente) {
                                    $actualizado = $nuevo;
                                    unset($actualizado['id_usuario_crea'], $actualizado['created_at']); 
                                    $actualizado['id_usuario_modifica'] = $id_usuario;
                                    $actualizado['updated_at'] = $date;
                                    DB::table('vidrios_paneles')->where('codigo', $codigo)->update($actualizado);
                                } else{
                                    DB::table('vidrios_paneles')->where('codigo', $codigo)->update(['estado' => 1]);
                                    DB::table('vidrios_paneles')->where('codigo', $codigo)->update(['id_cotizador' => 1]);
                                }
                            }

                            DB::table('vidrios_paneles')
                                ->whereNotIn('codigo', $codigosExcel)
                                ->where('estado', 1)
                                ->update([
                                    'estado' => 0,
                                    'is_cotizador' => 0,
                                    'id_usuario_modifica' => $id_usuario,
                                    'updated_at' => $date,
                                ]);

                            break;
                        } else {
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
            dd($e);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al importar: " . $e->getMessage(),
                "Tipo" => "error"
            ];
        }
    
        return response()->json($mensaje);
    }


    public function importarExcel(Request $request)
{

    $mapaEsperado = [
        'codigo'   => ['codigo', 'c[oó]digo', 'ref(erencia)?', 'sku'],
        'nombre'   => ['nombre', 'descripci[oó]n', 'producto'],
        'unidad'   => ['unidad', 'u/m', 'um', 'unidad de medida'],
        // Ejemplos con $/metro crudo/pintura que pueden venir con saltos de línea:
        'precio_metro_crudo'    => ['(\$\/?|\$)\s*\/?\s*metro\s*crudo', 'precio\s*metro\s*crudo'],
        'precio_metro_pintura'  => ['(\$\/?|\$)\s*\/?\s*metro\s*pintura', 'precio\s*metro\s*pintura', 'alumn\s*\+\s*pint'],
        'ult_compra'            => ['(ult(ima)?|últ(ima)?)\s*compra'],
        // Agrega más campos de acuerdo a tu base:
        // 'precio' => ['precio', 'valor', 'pvp'],
        // 'stock'  => ['stock', 'existencia(s)?'],
    ];

    // 3) Leer y normalizar encabezados de la fila 1
    [$encabezadosNorm, $colLetters] = $this->leerEncabezadosNormalizados($hoja);

    // Validar faltantes requeridos
    $faltantesReq = array_values(array_intersect($requeridos, $faltantes));
    if (!empty($faltantesReq)) {
        return response()->json([
            'ok' => false,
            'msg' => 'Faltan encabezados requeridos',
            'detalles' => [
                'faltantes_requeridos' => $faltantesReq,
                'faltantes_no_requeridos' => array_values(array_diff($faltantes, $faltantesReq)),
                'duplicados' => $duplicados,
                'no_mapeados' => $noMapeados,
                'encabezados_detectados' => $encabezadosNorm,
            ]
        ], 422);
    }

    // 5) Recorrer filas y construir registros
    $highestRow = $hoja->getHighestRow(); // número de la última fila con algo
    $registros = [];
    for ($row = 2; $row <= $highestRow; $row++) {
        $fila = [];
        $estaVacia = true;

        foreach ($columnaAField as $colIdx => $fieldName) {
            $colLetter = $colLetters[$colIdx]; // e.g., "A", "B", ...
            $valor = $hoja->getCell($colLetter . $row)->getCalculatedValue();

            // Limpieza básica (ajústala a tus necesidades):
            if (is_string($valor)) {
                $valor = trim($valor);
            }

            if ($valor !== null && $valor !== '') {
                $estaVacia = false;
            }

            $fila[$fieldName] = $valor;
        }

        // Salta filas totalmente vacías
        if ($estaVacia) continue;

        // Validaciones por fila (ejemplo: codigo y nombre obligatorios)
        if (empty($fila['codigo']) || empty($fila['nombre'])) {
            // Puedes acumular errores por fila si quieres reportarlos;
            // por simplicidad aquí las saltamos
            continue;
        }

        // Normalizaciones específicas (ej.: ult_compra → fecha)
        if (isset($fila['ult_compra'])) {
            $fila['ult_compra'] = $this->parseFechaFlexible($fila['ult_compra']);
        }

        $registros[] = $fila;
    }

    if (empty($registros)) {
        return response()->json([
            'ok' => false,
            'msg' => 'No se encontraron filas con datos válidos.'
        ], 422);
    }

    // 6) Guardar en BD (ejemplo con upsert a tabla 'productos')
    // Ajusta: nombre de tabla, columnas únicas y columnas a actualizar.
    DB::transaction(function() use ($registros) {
        // Clave única por 'codigo'
        $uniqueBy = ['codigo'];
        // Qué actualizar si ya existe:
        $update = array_diff(array_keys($registros[0]), $uniqueBy);
        DB::table('productos')->upsert($registros, $uniqueBy, $update);
    });

    return response()->json([
        'ok' => true,
        'msg' => 'Importación realizada',
        'resumen' => [
            'total_registros' => count($registros),
            'faltantes_no_requeridos' => $faltantes,  // informativo
            'duplicados_encabezado'   => $duplicados, // informativo
            'no_mapeados'             => $noMapeados, // informativo
        ]
    ], 200);
}

/**
 * Lee y normaliza encabezados desde la fila 1.
 * Devuelve [encabezadosNormalizados, letrasDeColumna]
 */
private function leerEncabezadosNormalizados($hoja): array
{
    $highestColumn = $hoja->getHighestColumn();
    $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

    $encabezados = [];
    $colLetters  = [];
    for ($col = 1; $col <= $highestColumnIndex; $col++) {
        $letter = Coordinate::stringFromColumnIndex($col);
        $raw = $hoja->getCell($letter . '1')->getValue();

        if ($raw === null) {
            $encabezados[$col] = null;
            $colLetters[$col]  = $letter;
            continue;
        }

        $norm = $this->normalizarEncabezado((string)$raw);
        $encabezados[$col] = $norm ?: null;
        $colLetters[$col]  = $letter;
    }

    return [$encabezados, $colLetters];
}

/**
 * Normaliza: minúsculas, quita acentos, colapsa espacios, reemplaza saltos de línea,
 * conserva símbolos útiles ($, /), elimina fechas al final tipo " 01/02/2024", etc.
 */
private function normalizarEncabezado(string $v): string
{
    // Reemplaza saltos de línea por espacio
    $v = str_replace(["\r\n", "\r", "\n"], ' ', $v);
    // Minusculas
    $v = mb_strtolower($v, 'UTF-8');
    // Quitar acentos
    $v = Str::ascii($v);
    // Quitar dobles espacios
    $v = preg_replace('/\s+/', ' ', $v);
    $v = trim($v);

    // Eliminar fechas al final (dd/mm/yyyy o dd-mm-yyyy)
    $v = preg_replace('/\s*(\d{1,2}[\/\-]\d{1,2}[\/\-]\d{2,4})\s*$/', '', $v);
    // Eliminar palabras "fecha", "del" redundantes si llegan pegadas a una fecha (opcional)
    // $v = preg_replace('/\b(fecha|del|de)\b\s*$/', '', $v);

    return $v;
}

/**
 * Construye el mapa Columna → Campo usando patrones regex de $mapaEsperado.
 * Devuelve [mapaColumnaAField, faltantes, duplicados, noMapeados]
 */
private function construirMapaColumnas(array $encabezados, array $columnasEsperadas): array
{
    $columnaAField = [];
    $encontradosPorField = [];
    $faltantes = [];
    $duplicados = [];
    $noMapeados = [];

    // Precompilar regex por campo
    $regexPorCampo = [];
    foreach ($columnasEsperadas as $campo => $aliases) {
        // Unir aliases en un solo patrón con alternaciones
        $alternativas = array_map(function($a){
            return '(' . $a . ')';
        }, $aliases);
        $regex = '/' . implode('|', $alternativas) . '/i';
        $regexPorCampo[$campo] = $regex;
    }

    foreach ($encabezados as $colIdx => $head) {
        if (!$head) { $noMapeados[] = ['columna'=>$colIdx,'encabezado'=>null]; continue; }

        $matchCampo = null;
        foreach ($regexPorCampo as $campo => $regex) {
            if (preg_match($regex, $head)) {
                $matchCampo = $campo;
                break;
            }
        }

        if ($matchCampo) {
            // Ver si ya existía una columna para ese campo → duplicado de encabezado
            if (isset($encontradosPorField[$matchCampo])) {
                $duplicados[] = [
                    'campo' => $matchCampo,
                    'columna_existente' => $encontradosPorField[$matchCampo],
                    'columna_duplicada' => $colIdx,
                    'encabezado' => $head
                ];
                // Mantengo el primero y solo reporto el duplicado
                continue;
            }

            $columnaAField[$colIdx] = $matchCampo;
            $encontradosPorField[$matchCampo] = $colIdx;
        } else {
            $noMapeados[] = ['columna'=>$colIdx, 'encabezado'=>$head];
        }
    }

    // Faltantes: los campos del mapaEsperado que no se encontraron
    foreach (array_keys($columnasEsperadas) as $campo) {
        if (!isset($encontradosPorField[$campo])) {
            $faltantes[] = $campo;
        }
    }

    return [$columnaAField, $faltantes, $duplicados, $noMapeados];
}

/**
 * Intenta parsear fechas en distintos formatos.
 * Devuelve 'Y-m-d' o null si no reconoce.
 */
private function parseFechaFlexible($v): ?string
{
    if (!$v) return null;

    // Si viene como número de Excel (fecha serial)
    if (is_numeric($v)) {
        try {
            $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($v);
            return $date->format('Y-m-d');
        } catch (\Throwable $e) {
            // continúa al intento de string
        }
    }

    // Intentos comunes dd/mm/yyyy, dd-mm-yyyy, yyyy-mm-dd, mm/dd/yyyy
    $intentos = [
        'd/m/Y', 'd-m-Y', 'Y-m-d', 'm/d/Y',
        'd/m/y', 'd-m-y', 'y-m-d', 'm/d/y',
    ];

    foreach ($intentos as $fmt) {
        $dt = \DateTime::createFromFormat($fmt, trim((string)$v));
        if ($dt && $dt->format($fmt) === trim((string)$v)) {
            return $dt->format('Y-m-d');
        }
    }

    // Último recurso: strtotime
    $ts = strtotime((string)$v);
    return $ts ? date('Y-m-d', $ts) : null;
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
