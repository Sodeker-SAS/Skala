<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\precios_tipologias;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;



class PreciosTipologiasController extends Controller
{
    public function index()
    {
        return view('precios_tipologias.index');
    }
    public function ListarPreciosTipologias(){
        $precios_tipologias = [];
        try {
            $precios_tipologias = DB::table('precios_tipologias')
                ->select('id', 'id_tipologia','id_sistema','minimo_largo','maximo_largo','minimo_alto','maximo_alto')
                ->get();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se listo la informacion de manera correcta",
                "Tipo"=>"success",
                "precios_tipologias"=>$precios_tipologias
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al listar por precios tipologias",
                "Tipo"=>"error"];
            dd($th);
        }
        return json_encode($mensaje);
    }

    // public function ImportarPreciosTipologias(Request $request){
    //     $datos = json_decode($_POST['data']);
    //     $preciosTipologiasImportados = [];
    //     $lineasPreciosTipologiasImportadas = [];
    
    //     // $minAlto  = $datos->minimo_alto;
    //     // $maxAlto  = $datos->maximo_alto;
    //     // $minLargo = $datos->minimo_largo;
    //     // $maxLargo = $datos->maximo_largo;
    //     $minAlto  = 300;
    //     $maxAlto  = 2100;
    //     $minLargo = 500;
    //     $maxLargo = 2400;
    //     // $nombreTipologia = $datos->tipologia; // ← Ahora se toma de los datos directamente
    
    //     try {
    //         $archivoExcel = $request->file('fileDato');
    //         if (! $archivoExcel) {
    //             return response()->json([
    //                 'Titulo'   => 'Error',
    //                 'Respuesta'=> 'No se encontró el archivo.',
    //                 'Tipo'     => 'error'
    //             ], 400);
    //         }
    
    //         $spreadsheet = IOFactory::load($archivoExcel->getPathname());
    //         $worksheet   = $spreadsheet->getActiveSheet();
    
    //         // ... desde aquí sigue exactamente igual ↓↓↓
    
    //         // 6. Identificar la fila que contiene valores de largo (tanto precios como porcentajes)
    //         $filaLargosPrecios = null;
    //         $filaLargosPorcentajes = null;
    //         $columnaInicioLargo = null;
    //         $columnaFinLargo = null;
    //         $columnaInicioPorcentajesLargo = null;
    //         $columnaFinPorcentajesLargo = null;
    
    //         foreach ($worksheet->getRowIterator() as $row) {
    //             $fila = $row->getRowIndex();
    //             $valoresLargosEncontrados = [];
    
    //             foreach ($row->getCellIterator() as $cell) {
    //                 $valor = (float) $cell->getValue();
    //                 if ($valor >= $minLargo && $valor <= $maxLargo) {
    //                     $colIdx = Coordinate::columnIndexFromString($cell->getColumn());
    //                     $valoresLargosEncontrados[$colIdx] = $valor;
    //                 }
    //             }
    
    //             if (count($valoresLargosEncontrados) >= 3) {
    //                 $colIndices = array_keys($valoresLargosEncontrados);
    //                 sort($colIndices);
    //                 $startCol = $colIndices[0];
    //                 $endCol   = end($colIndices);
    
    //                 if (
    //                     is_null($filaLargosPrecios) &&
    //                     !$this->esFilaDePorcentajesConSimbolo($worksheet, $startCol, $endCol, $fila)
    //                 ) {
    //                     $filaLargosPrecios = $fila;
    //                     $columnaInicioLargo = $startCol;
    //                     $columnaFinLargo = $endCol;
    //                 }
    //                 elseif (
    //                     is_null($filaLargosPorcentajes) &&
    //                     $this->esFilaDePorcentajesConSimbolo($worksheet, $startCol, $endCol, $fila)
    //                 ) {
    //                     $filaLargosPorcentajes = $fila;
    //                     $columnaInicioPorcentajesLargo = $startCol;
    //                     $columnaFinPorcentajesLargo = $endCol;
    //                 }
    
    //                 if ($filaLargosPrecios && $filaLargosPorcentajes) break;
    //             }
    //         }
    
    //         // 7. Detectar columna de altura (alto)
    //         $highestCol = Coordinate::columnIndexFromString($worksheet->getHighestColumn());
    //         $columnaAltoIdx = null;
    
    //         for ($c = 1; $c <= $highestCol; $c++) {
    //             $contadorValidos = 0;
    //             foreach ($worksheet->getRowIterator() as $r) {
    //                 $valor = (float)$worksheet->getCellByColumnAndRow($c, $r->getRowIndex())->getCalculatedValue();
    //                 if ($valor >= $minAlto && $valor <= $maxAlto && ++$contadorValidos >= 3) {
    //                     $columnaAltoIdx = $c;
    //                     break 2;
    //                 }
    //             }
    //         }
    
    //         $letraColumnaAlto = Coordinate::stringFromColumnIndex($columnaAltoIdx);
    
    //         // 8. Detectar bloques de altura para precios y porcentajes
    //         $filasBloquePreciosAlto = $this->detectarBloqueAlto($worksheet, $columnaAltoIdx, $minAlto, $maxAlto, 'precio');
    //         $filasBloquePorcentajesAlto = $this->detectarBloqueAlto($worksheet, $columnaAltoIdx, $minAlto, $maxAlto, 'porcentaje');
    
    //         sort($filasBloquePreciosAlto);
    //         sort($filasBloquePorcentajesAlto);
    
    //         $infoResultado = [
    //             'alto' => [
    //                 'columnaAlto' => $letraColumnaAlto,
    //                 'filaInicioPrecios' => reset($filasBloquePreciosAlto),
    //                 'filaFinPrecios'    => end($filasBloquePreciosAlto),
    //                 'filaInicioPorcentajes' => reset($filasBloquePorcentajesAlto),
    //                 'filaFinPorcentajes'    => end($filasBloquePorcentajesAlto),
    //             ],
    //             'largo' => [
    //                 'columnaInicioPrecios' => Coordinate::stringFromColumnIndex($columnaInicioLargo),
    //                 'columnaFinPrecios'    => Coordinate::stringFromColumnIndex($columnaFinLargo),
    //                 'filaLargosPrecios'    => $filaLargosPrecios,
    //                 'columnaInicioPorcentajesLargo' => Coordinate::stringFromColumnIndex($columnaInicioPorcentajesLargo),
    //                 'columnaFinPorcentajesLargo'    => Coordinate::stringFromColumnIndex($columnaFinPorcentajesLargo),
    //                 'filaLargosPorcentajes'    => $filaLargosPorcentajes,
    //             ]
    //         ];
    
    //         $registros = [];
    
    //         for ($filaAlto = $infoResultado['alto']['filaInicioPrecios']; $filaAlto <= $infoResultado['alto']['filaFinPrecios']; $filaAlto++) {
    //             $valorAlto = $worksheet->getCellByColumnAndRow($columnaAltoIdx, $filaAlto)->getCalculatedValue();
    //             $offsetFila = $filaAlto - $infoResultado['alto']['filaInicioPrecios'];
    
    //             for ($colLargo = $columnaInicioLargo; $colLargo <= $columnaFinLargo; $colLargo++) {
    //                 $offsetCol = $colLargo - $columnaInicioLargo;
    
    //                 $valorLargo = $worksheet->getCellByColumnAndRow($colLargo, $infoResultado['largo']['filaLargosPrecios'])->getCalculatedValue();
    //                 $valorPrecio = $worksheet->getCellByColumnAndRow($colLargo, $filaAlto)->getCalculatedValue();
    
    //                 $columnaPorcentaje = $columnaInicioPorcentajesLargo + $offsetCol;
    //                 $filaPorcentaje    = $infoResultado['alto']['filaInicioPorcentajes'] + $offsetFila;
    
    //                 $valorPorcentaje = $worksheet->getCellByColumnAndRow($columnaPorcentaje, $filaPorcentaje)->getCalculatedValue();
    
    //                 $registros[] = [
    //                     'alto'       => $valorAlto,
    //                     'largo'      => $valorLargo,
    //                     'precio'     => $valorPrecio,
    //                     'porcentaje' => round($valorPorcentaje, 2) * 100,
    //                 ];
    //             }
    //         }

    //         dd($registros);
    
    //         $mensaje = [
    //             "Titulo"    => "Éxito",
    //             "Respuesta" => "Se importaron los precios tipologias de manera correcta",
    //             "Tipo"      => "success"
    //         ];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = [
    //             "Titulo"    => "Error",
    //             "Respuesta" => "Error al importar precios tipologias",
    //             "Tipo"      => "error"
    //         ];
    //     }
    
    //     return json_encode($mensaje);
    // }

    public function ImportarPreciosTipologias(Request $request)
    {
        $datos = json_decode($_POST['data']);
        // $minAlto  = $datos->minimo_alto;
        // $maxAlto  = $datos->maximo_alto;
        // $minLargo = $datos->minimo_largo;
        // $maxLargo = $datos->maximo_largo;
        // $nombreTipologia = $datos->tipologia;
        $minAlto  = 400;
        $maxAlto  = 3000;
        $minLargo = 800;
        $maxLargo = 3000;

        try {
            $archivoExcel = $request->file('fileDato');
            if (!$archivoExcel) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró el archivo.',
                    'Tipo' => 'error'
                ], 400);
            }

            $worksheet = IOFactory::load($archivoExcel->getPathname())->getActiveSheet();
            $filaLargosPrecios = $filaLargosPorcentajes = null;
            $columnaInicioLargo = $columnaFinLargo = null;
            $columnaInicioPorcentajesLargo = $columnaFinPorcentajesLargo = null;

            foreach ($worksheet->getRowIterator() as $row) {
                $fila = $row->getRowIndex();
                $valoresLargosEncontrados = [];

                foreach ($row->getCellIterator() as $cell) {
                    $valor = (float) $cell->getValue();
                    if ($valor >= $minLargo && $valor <= $maxLargo) {
                        $colIdx = Coordinate::columnIndexFromString($cell->getColumn());
                        $valoresLargosEncontrados[$colIdx] = $valor;
                    }
                }

                if (count($valoresLargosEncontrados) < 3) continue;

                $colIndices = array_keys($valoresLargosEncontrados);
                sort($colIndices);
                [$startCol, $endCol] = [reset($colIndices), end($colIndices)];

                if (is_null($filaLargosPrecios) && !$this->esFilaDePorcentajesConSimbolo($worksheet, $startCol, $endCol, $fila)) {
                    [$filaLargosPrecios, $columnaInicioLargo, $columnaFinLargo] = [$fila, $startCol, $endCol];
                } elseif (is_null($filaLargosPorcentajes) && $this->esFilaDePorcentajesConSimbolo($worksheet, $startCol, $endCol, $fila)) {
                    [$filaLargosPorcentajes, $columnaInicioPorcentajesLargo, $columnaFinPorcentajesLargo] = [$fila, $startCol, $endCol];
                }

                if ($filaLargosPrecios && $filaLargosPorcentajes) break;
            }

            $highestCol = Coordinate::columnIndexFromString($worksheet->getHighestColumn());
            $columnaAltoIdx = null;

            for ($c = 1; $c <= $highestCol; $c++) {
                $contadorValidos = 0;
                foreach ($worksheet->getRowIterator() as $r) {
                    $valor = (float) $worksheet->getCellByColumnAndRow($c, $r->getRowIndex())->getCalculatedValue();
                    if ($valor >= $minAlto && $valor <= $maxAlto && ++$contadorValidos >= 3) {
                        $columnaAltoIdx = $c;
                        break 2;
                    }
                }
            }

            $letraColumnaAlto = Coordinate::stringFromColumnIndex($columnaAltoIdx);
            $filasBloquePreciosAlto = $this->detectarBloqueAlto($worksheet, $columnaAltoIdx, $minAlto, $maxAlto, 'precio');
            $filasBloquePorcentajesAlto = $this->detectarBloqueAlto($worksheet, $columnaAltoIdx, $minAlto, $maxAlto, 'porcentaje');

            sort($filasBloquePreciosAlto);
            sort($filasBloquePorcentajesAlto);

            $infoResultado = [
                'alto' => [
                    'columnaAlto' => $letraColumnaAlto,
                    'filaInicioPrecios' => reset($filasBloquePreciosAlto),
                    'filaFinPrecios' => end($filasBloquePreciosAlto),
                    'filaInicioPorcentajes' => reset($filasBloquePorcentajesAlto),
                    'filaFinPorcentajes' => end($filasBloquePorcentajesAlto),
                ],
                'largo' => [
                    'columnaInicioPrecios' => Coordinate::stringFromColumnIndex($columnaInicioLargo),
                    'columnaFinPrecios' => Coordinate::stringFromColumnIndex($columnaFinLargo),
                    'filaLargosPrecios' => $filaLargosPrecios,
                    'columnaInicioPorcentajesLargo' => Coordinate::stringFromColumnIndex($columnaInicioPorcentajesLargo),
                    'columnaFinPorcentajesLargo' => Coordinate::stringFromColumnIndex($columnaFinPorcentajesLargo),
                    'filaLargosPorcentajes' => $filaLargosPorcentajes,
                ]
            ];

            $registros = [];
            $filaInicioPrecios = $infoResultado['alto']['filaInicioPrecios'];
            $filaInicioPorcentajes = $infoResultado['alto']['filaInicioPorcentajes'];

            for ($filaAlto = $filaInicioPrecios; $filaAlto <= $infoResultado['alto']['filaFinPrecios']; $filaAlto++) {
                $valorAlto = $worksheet->getCellByColumnAndRow($columnaAltoIdx, $filaAlto)->getCalculatedValue();
                $offsetFila = $filaAlto - $filaInicioPrecios;

                for ($colLargo = $columnaInicioLargo; $colLargo <= $columnaFinLargo; $colLargo++) {
                    $offsetCol = $colLargo - $columnaInicioLargo;

                    $valorLargo = $worksheet->getCellByColumnAndRow($colLargo, $infoResultado['largo']['filaLargosPrecios'])->getCalculatedValue();
                    $valorPrecio = $worksheet->getCellByColumnAndRow($colLargo, $filaAlto)->getCalculatedValue();

                    $columnaPorcentaje = $columnaInicioPorcentajesLargo + $offsetCol;
                    $filaPorcentaje = $filaInicioPorcentajes + $offsetFila;
                    $valorPorcentaje = $worksheet->getCellByColumnAndRow($columnaPorcentaje, $filaPorcentaje)->getCalculatedValue();

                    $registros[] = [
                        'alto' => $valorAlto,
                        'largo' => $valorLargo,
                        'precio' => $valorPrecio,
                        'porcentaje' => round($valorPorcentaje, 2) * 100,
                    ];
                }
            }


            dd($registros);

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se importaron los precios tipologias de manera correcta",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Error al importar precios tipologias",
                "Tipo" => "error"
            ];
        }

        return json_encode($mensaje);
    }

    
    private function detectarBloqueAlto($worksheet, $colAltoIdx, $minAlto, $maxAlto, $tipo = 'precio') {
        $bloques = [];
        $bloqueActual = [];
        $enBloque = false;

        foreach ($worksheet->getRowIterator() as $row) {
            $r = $row->getRowIndex();

            // Obtener el valor de la celda actual (para rango de altura)
            $cell = $worksheet->getCellByColumnAndRow($colAltoIdx, $r);
            $raw  = "";
            $num  = (int)$cell->getCalculatedValue();
            $formatCode = "";

            // Verificar si la celda actual está vacía
            if (trim($raw) == '') {
                // Si está vacía, verifica las celdas adyacentes (izquierda o derecha)
                $valRight = $worksheet->getCellByColumnAndRow($colAltoIdx + 1, $r)->getValue();
                $valLeft = $worksheet->getCellByColumnAndRow($colAltoIdx - 1, $r)->getValue();

                // Si la celda a la derecha tiene valor, verifica el formato de esta celda
                if (trim($valRight) != '') {
                    $cellRight = $worksheet->getCellByColumnAndRow($colAltoIdx + 1, $r);
                    $raw = (string)$cellRight->getValue();
                    $formatCode = $cellRight->getStyle()->getNumberFormat()->getFormatCode();
                }
                // Si la celda a la izquierda tiene valor, verifica el formato de esta celda
                elseif (trim($valLeft) == '') {
                    $cellLeft = $worksheet->getCellByColumnAndRow($colAltoIdx - 1, $r);
                    $raw = (string)$cellLeft->getValue();
                    $formatCode = $cellLeft->getStyle()->getNumberFormat()->getFormatCode();
                }
            }

            // Verificar si el valor es porcentaje
            $isPorcentaje = strpos($raw, '%') != false || strpos($formatCode, '%') != false;

            // // Agrega aquí para ver valores por fila (solo si es porcentaje y fila 72)
            // if ($tipo == 'porcentaje' && $r == 72) {
            //     dd([
            //         'row' => $r,
            //         'raw' => $raw,
            //         'num' => $num,
            //         'formatCode' => $formatCode,
            //         'isPorcentaje' => $isPorcentaje,
            //         'dentroRango' => $num >= $minAlto && $num <= $maxAlto,
            //     ]);
            // }

            // Verifica si el valor está dentro del rango especificado
            if ($num < $minAlto || $num > $maxAlto) {
                if ($enBloque) {
                    if (!empty($bloqueActual)) {
                        $bloques[] = $bloqueActual;
                        $bloqueActual = [];
                    }
                    $enBloque = false;
                }
                continue;
            }

            // Verifica si el tipo no coincide con lo que estamos buscando (porcentaje o precio)
            if (($tipo == 'porcentaje' && !$isPorcentaje) || ($tipo == 'precio' && $isPorcentaje)) {
                if ($enBloque) {
                    if (!empty($bloqueActual)) {
                        $bloques[] = $bloqueActual;
                        $bloqueActual = [];
                    }
                    $enBloque = false;
                }
                continue;
            }

            // Verifica celdas adyacentes (izquierda o derecha) si no están vacías
            $tieneAdyacente = false;
            for ($offset = 1; $offset <= 3; $offset++) {
                // Verifica celda a la derecha
                $valRight = $worksheet->getCellByColumnAndRow($colAltoIdx + $offset, $r)->getValue();
                // Verifica celda a la izquierda
                $valLeft = $worksheet->getCellByColumnAndRow($colAltoIdx - $offset, $r)->getValue();

                // Asegúrate de que al menos una de las celdas adyacentes no esté vacía o nula
                if (trim((string)$valRight) != '' || trim((string)$valLeft) != '') {
                    $tieneAdyacente = true;
                    break;
                }
            }

            // Si tiene celdas adyacentes con valor, comienza un bloque
            if ($tieneAdyacente) {
                $bloqueActual[] = $r;
                $enBloque = true;
            } else {
                // Si está en un bloque y se encuentra con una fila sin adyacente, termina el bloque
                if ($enBloque && !empty($bloqueActual)) {
                    $bloques[] = $bloqueActual;
                    $bloqueActual = [];
                }
                $enBloque = false;
            }
        }

        // En caso de terminar en un bloque, agrégalo a los bloques
        if (!empty($bloqueActual)) {
            $bloques[] = $bloqueActual;
        }

        // // Depura bloques detectados (si es porcentaje)
        // if ($tipo == 'porcentaje') {
        //     dd([
        //         'bloquesDetectados' => $bloques,
        //     ]);
        // }

        // Ordena los bloques por tamaño (puedes cambiar la lógica si quieres el bloque más alejado)
        usort($bloques, fn($a, $b) => count($b) <=> count($a)); // Por tamaño
        return $bloques[0] ?? [];
    }

    private function esFilaDePorcentajesConSimbolo($worksheet, int $colStart, int $colEnd, int $filaInicio): bool {
        $coincidencias = 0;
        $total = 0;

        for ($i = 1; $i <= 2; $i++) { // revisa 2 filas debajo
            $fila = $filaInicio + $i;
            for ($col = $colStart; $col <= $colEnd; $col++) {
                $colLetra = Coordinate::stringFromColumnIndex($col);
                $valor = $worksheet->getCell($colLetra . $fila)->getFormattedValue(); // usa el valor formateado
                if ($valor != null && $valor != '') {
                    $total++;
                    if (strpos($valor, '%') != false) {
                        $coincidencias++;
                    }
                }
            }
        }

        return $total > 0 && ($coincidencias / $total) >= 0.5;
    }
}
