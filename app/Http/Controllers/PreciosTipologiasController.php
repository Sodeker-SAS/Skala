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

    public function ImportarPreciosTipologias(Request $request){
        $precios_tipologias_importados = [];
        $precios_tipologias_lines_importados = [];

        try {
            // 1. Obtener y validar el archivo
            $archivoExcel = $request->file('fileDato');
            if (! $archivoExcel) {
                return response()->json([
                    'Titulo'   => 'Error',
                    'Respuesta'=> 'No se encontró el archivo.',
                    'Tipo'     => 'error'
                ], 400);
            }

            // 2. Nombre y tipología
            $nombreArchivo = $archivoExcel->getClientOriginalName();
            $tipologia     = pathinfo($nombreArchivo, PATHINFO_FILENAME);

            // 3. Cargar hoja
            $spreadsheet = IOFactory::load($archivoExcel->getPathname());
            $worksheet   = $spreadsheet->getActiveSheet();

            // 4. Encontrar numéricamente los mínimos y máximos
            $busquedas = [
                'minimo_alto'   => ['min h','min. h'],
                'maximo_alto'   => ['max h','max. h'],
                'minimo_largo'  => ['min l','min. l'],
                'maximo_largo'  => ['max l','max. l'],
            ];
            $valores = array_fill_keys(array_keys($busquedas), null);

            foreach ($worksheet->getRowIterator() as $row) {
                $cells = $row->getCellIterator();
                $cells->setIterateOnlyExistingCells(false);
                foreach ($cells as $cell) {
                    $texto = strtolower(str_replace('.', '', trim($cell->getValue())));
                    foreach ($busquedas as $key => $variantes) {
                        if (in_array($texto, $variantes) && is_null($valores[$key])) {
                            $colSig = chr(ord($cell->getColumn()) + 1);
                            $fila   = $cell->getRow();
                            $valores[$key] = $worksheet->getCell($colSig . $fila)->getValue();
                        }
                    }
                }
            }

            $minAlto  = (int) $valores['minimo_alto'];
            $minLargo = (int) $valores['minimo_largo'];
            $maxAlto  = (int) $valores['maximo_alto'];
            $maxLargo = (int) $valores['maximo_largo'];

            // dd(['minAlto'=>$minAlto,'minLargo'=>$minLargo,'maxAlto'=>$maxAlto,'maxLargo'=>$maxLargo]);

            // 5. Buscar la celda que contiene EXACTAMENTE el valor del minimo_largo
            $preciosLargoHeaderRow = null;
            $preciosLargoStartColIdx = null;
            $preciosLargoEndColIdx = null;

            $porcentajeLargoHeaderRow = null;
            $porcentajeLargoStartColIdx = null;
            $porcentajeLargoEndColIdx = null;

            foreach ($worksheet->getRowIterator() as $row) {
                $fila = $row->getRowIndex();
                $encontrados = [];

                foreach ($row->getCellIterator() as $cell) {
                    $valor = (float) $cell->getValue();
                    if ($valor >= $minLargo && $valor <= $maxLargo) {
                        $colIdx = Coordinate::columnIndexFromString($cell->getColumn());
                        $encontrados[$colIdx] = $valor;
                    }
                }

                if (count($encontrados) >= 3) {
                    $colIndices = array_keys($encontrados);
                    sort($colIndices);
                    $startCol = $colIndices[0];
                    $endCol = end($colIndices);

                    if (
                        is_null($preciosLargoHeaderRow) &&
                        !$this->esFilaDePorcentajesConSimbolo($worksheet, $startCol, $endCol, $fila)
                    ) {
                        // Fila de precios
                        $preciosLargoHeaderRow = $fila;
                        $preciosLargoStartColIdx = $startCol;
                        $preciosLargoEndColIdx = $endCol;
                    } elseif (
                        is_null($porcentajeLargoHeaderRow) &&
                        $this->esFilaDePorcentajesConSimbolo($worksheet, $startCol, $endCol, $fila)
                    ) {
                        // Fila de porcentajes
                        $porcentajeLargoHeaderRow = $fila;
                        $porcentajeLargoStartColIdx = $startCol;
                        $porcentajeLargoEndColIdx = $endCol;
                    }

                    // Salir si ya se tienen ambos
                    if ($preciosLargoHeaderRow && $porcentajeLargoHeaderRow) {
                        break;
                    }
                }
            }

            // Detectar la columna “alto” (igual que antes)
            $highestCol = Coordinate::columnIndexFromString($worksheet->getHighestColumn());
            $colAltoIdx = null;

            for ($c = 1; $c <= $highestCol; $c++) {
                $cnt = 0;
                foreach ($worksheet->getRowIterator() as $r) {
                    $v = (float)$worksheet->getCellByColumnAndRow($c, $r->getRowIndex())->getCalculatedValue();
                    if ($v >= $minAlto && $v <= $maxAlto && ++$cnt >= 3) {
                        $colAltoIdx = $c;
                        break 2;
                    }
                }
            }

            if (!$colAltoIdx) {
                throw new \Exception("No se encontró columna de alto.");
            }

            $altoColLetter = Coordinate::stringFromColumnIndex($colAltoIdx);

            // dd([
            //     'colAltoIdx' => $colAltoIdx,
            //     'altoColLetter' => $altoColLetter,
            //     'minAlto' => $minAlto,
            //     'maxAlto' => $maxAlto,
            // ]);


            // Detectar bloques
            $rowsPrecios = $this->detectarBloqueAlto($worksheet, $colAltoIdx, $minAlto, $maxAlto, 'precio');
            $rowsPorcentajes = $this->detectarBloqueAlto($worksheet, $colAltoIdx, $minAlto, $maxAlto, 'porcentaje');

            // Validación
            if (empty($rowsPrecios) && empty($rowsPorcentajes)) {
                throw new \Exception("No se encontraron bloques válidos de alto.");
            }

            // Extraer límites
            sort($rowsPrecios);
            $preciosAltoHeaderRow = $preciosAltoStartRow = reset($rowsPrecios);
            $preciosAltoEndRow    = end($rowsPrecios);

            sort($rowsPorcentajes);
            $porcentajeAltoHeaderRow = $porcentajeAltoStartRow = reset($rowsPorcentajes);
            $porcentajeAltoEndRow    = end($rowsPorcentajes);

            // Resultado
            dd([
                'alto' => [
                    'preciosAltoColumn'       => $altoColLetter,
                    'preciosAltoHeaderRow'    => $preciosAltoHeaderRow,
                    'preciosAltoStartRow'     => $preciosAltoStartRow,
                    'preciosAltoEndRow'       => $preciosAltoEndRow,

                    'porcentajeAltoColumn'    => $altoColLetter,
                    'porcentajeAltoHeaderRow' => $porcentajeAltoHeaderRow,
                    'porcentajeAltoStartRow'  => $porcentajeAltoStartRow,
                    'porcentajeAltoEndRow'    => $porcentajeAltoEndRow,
                ],
            ]);

            // 9. Verificar
            // dd([
            //     'tipologia'   => $tipologia,
            //     'startCell'   => $startPrecioCol . $startPrecioRow,
            //     'numCols'     => $numCols,
            //     'numRows'     => $numRows,
            //     'offsetPct'   => $pctOffsetCols,
            //     'registro'    => $registro,
            // ]);

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se importaron los precios tipologias de manera correcta",
                "Tipo"=>"success",
                "precios_tipologias"=>$precios_tipologias_importados,
                "precios_tipologias_lines"=>$precios_tipologias_lines_importados
            ];
        } catch (\Throwable $th) {
            dd($th);

            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al importar precios tipologias",
                "Tipo"=>"error"];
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
                if (trim((string)$valRight) !== '' || trim((string)$valLeft) !== '') {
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
                if ($valor !== null && $valor !== '') {
                    $total++;
                    if (strpos($valor, '%') !== false) {
                        $coincidencias++;
                    }
                }
            }
        }
    
        return $total > 0 && ($coincidencias / $total) >= 0.5;
    }
}
