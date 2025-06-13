<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\precios_tipologias;
use App\Models\precios_tipologias_lines;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Illuminate\Support\Facades\Storage;
date_default_timezone_set('America/Bogota');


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
                ->leftJoin('sistemas', 'precios_tipologias.id_sistema', '=', 'sistemas.id')
                ->leftJoin('sistemas_tipologias', 'precios_tipologias.id_tipologia', '=', 'sistemas_tipologias.id')
                ->select(
                    'precios_tipologias.id',
                    'precios_tipologias.id_tipologia',
                    'precios_tipologias.id_sistema',
                    'precios_tipologias.minimo_largo',
                    'precios_tipologias.maximo_largo',
                    'precios_tipologias.minimo_alto',
                    'precios_tipologias.maximo_alto',
                    'sistemas.descripcion as nombre_sistema',
                    'sistemas_tipologias.descripcion as nombre_tipologia',
                )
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

    // public function ImportarPreciosTipologias(Request $request)
    // {
    //     $datos = json_decode($_POST['data']);
    //     $minAlto = (int) $datos->minimo_alto;
    //     $maxAlto  = (int) $datos->maximo_alto;
    //     $minLargo = (int) $datos->minimo_largo;
    //     $maxLargo = (int) $datos->maximo_largo;
    //     $idTipologia = $datos->id_tipologia;
    //     $idSistema = $datos->id_sistema;
    //     try {
    //         $archivoExcel = $request->file('fileDato');
    //         if (!$archivoExcel) {
    //             return response()->json([
    //                 'Titulo' => 'Error',
    //                 'Respuesta' => 'No se encontró el archivo.',
    //                 'Tipo' => 'error'
    //             ], 400);
    //         }

    //         $worksheet = IOFactory::load($archivoExcel->getPathname())->getActiveSheet();
    //         $filaLargosPrecios = $filaLargosPorcentajes = null;
    //         $columnaInicioLargo = $columnaFinLargo = null;
    //         $columnaInicioPorcentajesLargo = $columnaFinPorcentajesLargo = null;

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

    //             if (count($valoresLargosEncontrados) < 3) continue;

    //             $colIndices = array_keys($valoresLargosEncontrados);
    //             sort($colIndices);
    //             [$startCol, $endCol] = [reset($colIndices), end($colIndices)];

    //             if (is_null($filaLargosPrecios) && !$this->esFilaDePorcentajesConSimbolo($worksheet, $startCol, $endCol, $fila)) {
    //                 [$filaLargosPrecios, $columnaInicioLargo, $columnaFinLargo] = [$fila, $startCol, $endCol];
    //             } elseif (is_null($filaLargosPorcentajes) && $this->esFilaDePorcentajesConSimbolo($worksheet, $startCol, $endCol, $fila)) {
    //                 [$filaLargosPorcentajes, $columnaInicioPorcentajesLargo, $columnaFinPorcentajesLargo] = [$fila, $startCol, $endCol];
    //             }

    //             if ($filaLargosPrecios && $filaLargosPorcentajes) break;
    //         }

    //         $highestCol = Coordinate::columnIndexFromString($worksheet->getHighestColumn());
    //         $columnaAltoIdx = null;

    //         for ($c = 1; $c <= $highestCol; $c++) {
    //             $contadorValidos = 0;
    //             foreach ($worksheet->getRowIterator() as $r) {
    //                 $valor = (float) $worksheet->getCellByColumnAndRow($c, $r->getRowIndex())->getCalculatedValue();
    //                 if ($valor >= $minAlto && $valor <= $maxAlto && ++$contadorValidos >= 3) {
    //                     $columnaAltoIdx = $c;
    //                     break 2;
    //                 }
    //             }
    //         }

    //         $letraColumnaAlto = Coordinate::stringFromColumnIndex($columnaAltoIdx);
    //         $filasBloquePreciosAlto = $this->detectarBloqueAlto($worksheet, $columnaAltoIdx, $minAlto, $maxAlto, 'precio');
    //         $filasBloquePorcentajesAlto = $this->detectarBloqueAlto($worksheet, $columnaAltoIdx, $minAlto, $maxAlto, 'porcentaje');

    //         sort($filasBloquePreciosAlto);
    //         sort($filasBloquePorcentajesAlto);

    //         $infoResultado = [
    //             'alto' => [
    //                 'columnaAlto' => $letraColumnaAlto,
    //                 'filaInicioPrecios' => reset($filasBloquePreciosAlto),
    //                 'filaFinPrecios' => end($filasBloquePreciosAlto),
    //                 'filaInicioPorcentajes' => reset($filasBloquePorcentajesAlto),
    //                 'filaFinPorcentajes' => end($filasBloquePorcentajesAlto),
    //             ],
    //             'largo' => [
    //                 'columnaInicioPrecios' => Coordinate::stringFromColumnIndex($columnaInicioLargo),
    //                 'columnaFinPrecios' => Coordinate::stringFromColumnIndex($columnaFinLargo),
    //                 'filaLargosPrecios' => $filaLargosPrecios,
    //                 'columnaInicioPorcentajesLargo' => Coordinate::stringFromColumnIndex($columnaInicioPorcentajesLargo),
    //                 'columnaFinPorcentajesLargo' => Coordinate::stringFromColumnIndex($columnaFinPorcentajesLargo),
    //                 'filaLargosPorcentajes' => $filaLargosPorcentajes,
    //             ]
    //         ];

    //         $registros = [];
    //         $filaInicioPrecios = $infoResultado['alto']['filaInicioPrecios'];
    //         $filaInicioPorcentajes = $infoResultado['alto']['filaInicioPorcentajes'];

    //         for ($filaAlto = $filaInicioPrecios; $filaAlto <= $infoResultado['alto']['filaFinPrecios']; $filaAlto++) {
    //             $valorAlto = $worksheet->getCellByColumnAndRow($columnaAltoIdx, $filaAlto)->getCalculatedValue();
    //             $offsetFila = $filaAlto - $filaInicioPrecios;

    //             for ($colLargo = $columnaInicioLargo; $colLargo <= $columnaFinLargo; $colLargo++) {
    //                 $offsetCol = $colLargo - $columnaInicioLargo;

    //                 $valorLargo = $worksheet->getCellByColumnAndRow($colLargo, $infoResultado['largo']['filaLargosPrecios'])->getCalculatedValue();
    //                 $valorPrecio = $worksheet->getCellByColumnAndRow($colLargo, $filaAlto)->getCalculatedValue();

    //                 $columnaPorcentaje = $columnaInicioPorcentajesLargo + $offsetCol;
    //                 $filaPorcentaje = $filaInicioPorcentajes + $offsetFila;
    //                 $valorPorcentaje = $worksheet->getCellByColumnAndRow($columnaPorcentaje, $filaPorcentaje)->getCalculatedValue();

    //                 $registros[] = [
    //                     'alto' => $valorAlto,
    //                     'largo' => $valorLargo,
    //                     'precio' => $valorPrecio,
    //                     'porcentaje' => round($valorPorcentaje, 2) * 100,
    //                 ];
    //             }
    //         }

    //         // Guardar los registros en la base de datos
    //         $precio_tipologia = new precios_tipologias();
    //         $precio_tipologia->id_tipologia = $idTipologia;
    //         $precio_tipologia->id_sistema = $idSistema;
    //         $precio_tipologia->minimo_largo = $minLargo;
    //         $precio_tipologia->maximo_largo = $maxLargo;
    //         $precio_tipologia->minimo_alto = $minAlto;
    //         $precio_tipologia->maximo_alto = $maxAlto;
    //         $precio_tipologia->id_usuario_crea = auth()->user()->id;
    //         $precio_tipologia->id_usuario_modifica = auth()->user()->id;
    //         $precio_tipologia->estado = 1;
    //         $precio_tipologia->created_at = now();
    //         $precio_tipologia->updated_at = now();
    //         $precio_tipologia->save();

    //         foreach ($registros as $registro) {
    //             $precio_tipologia_line = new precios_tipologias_lines();
    //             $precio_tipologia_line->id_precio_tipologia = $precio_tipologia->id;
    //             $precio_tipologia_line->alto = $registro['alto'];
    //             $precio_tipologia_line->largo = $registro['largo'];
    //             $precio_tipologia_line->precio = $registro['precio'];
    //             $precio_tipologia_line->porcentaje = $registro['porcentaje'];
    //             $precio_tipologia_line->id_usuario_crea = auth()->user()->id;
    //             $precio_tipologia_line->id_usuario_modifica = auth()->user()->id;
    //             $precio_tipologia_line->is_import = 1;
    //             $precio_tipologia_line->created_at = now();
    //             $precio_tipologia_line->updated_at = now();
    //             $precio_tipologia_line->save();
    //         }

    //         $mensaje = [
    //             "Titulo" => "Éxito",
    //             "Respuesta" => "Se importaron los precios tipologias de manera correcta",
    //             "Tipo" => "success"
    //         ];
    //     } catch (\Throwable $th) {
    //         dd($th);
    //         $mensaje = [
    //             "Titulo" => "Error",
    //             "Respuesta" => "Error al importar precios tipologias",
    //             "Tipo" => "error"
    //         ];
    //     }

    //     return json_encode($mensaje);
    // }
    public function ImportarPreciosTipologias(Request $request)
    {
        $datos = json_decode($request->input('data'));

        // $minAlto = (int) $datos->minimo_alto;
        // $maxAlto = (int) $datos->maximo_alto;
        // $minLargo = (int) $datos->minimo_largo;
        // $maxLargo = (int) $datos->maximo_largo;
        $idTipologia = $datos->id_tipologia;
        $idSistema = $datos->id_sistema;

        try {
            $archivoExcel = $request->file('fileDato');
            if (!$archivoExcel) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se encontró el archivo.',
                    'Tipo' => 'error'
                ], 400);
            }

            $sheet = IOFactory::load($archivoExcel->getPathname())->getActiveSheet();

            // Buscar valores min/max alto/largo desde encabezados
            $busquedas = [
                'minimo_alto'   => ['min h','min. h'],
                'maximo_alto'   => ['max h','max. h'],
                'minimo_largo'  => ['min l','min. l'],
                'maximo_largo'  => ['max l','max. l'],
            ];
            $valores = array_fill_keys(array_keys($busquedas), null);

            foreach ($sheet->getRowIterator() as $row) {
                $cells = $row->getCellIterator();
                $cells->setIterateOnlyExistingCells(false);
                foreach ($cells as $cell) {
                    $texto = strtolower(str_replace('.', '', trim($cell->getValue())));
                    foreach ($busquedas as $key => $variantes) {
                        if (in_array($texto, $variantes) && is_null($valores[$key])) {
                            $colSig = chr(ord($cell->getColumn()) + 1);
                            $fila   = $cell->getRow();
                            $valores[$key] = $sheet->getCell($colSig . $fila)->getValue();
                        }
                    }
                }
            }

            $minAlto  = (int) $valores['minimo_alto'] ?? 0;
            $minLargo = (int) $valores['minimo_largo'] ?? 0;
            $maxAlto  = (int) $valores['maximo_alto'] ?? 0;
            $maxLargo = (int) $valores['maximo_largo'] ?? 0;
            if ($minAlto <= 0 || $minLargo <= 0 || $maxAlto <= 0 || $maxLargo <= 0) {
                return response()->json([
                    'Titulo' => 'Alerta',
                    'Respuesta' => 'No se encontraron valores válidos para los encabezados de alto y largo.',
                    'Tipo' => 'warning'
                ], 422);
            }
            // Detectar encabezados de largos y porcentajes
            $filaLargosPrecios = $filaLargosPorcentajes = null;
            $colInicioLargo = $colFinLargo = $colInicioPorcentajes = $colFinPorcentajes = null;

            foreach ($sheet->getRowIterator() as $row) {
                $fila = $row->getRowIndex();
                $largos = [];

                foreach ($row->getCellIterator() as $cell) {
                    $val = (float) $cell->getValue();
                    if ($val >= $minLargo && $val <= $maxLargo) {
                        $idx = Coordinate::columnIndexFromString($cell->getColumn());
                        $largos[$idx] = $val;
                    }
                }

                if (count($largos) < 3) continue;

                $colKeys = array_keys($largos);
                sort($colKeys);
                [$startCol, $endCol] = [reset($colKeys), end($colKeys)];

                if (is_null($filaLargosPrecios) && !$this->esFilaDePorcentajesConSimbolo($sheet, $startCol, $endCol, $fila)) {
                    [$filaLargosPrecios, $colInicioLargo, $colFinLargo] = [$fila, $startCol, $endCol];
                } elseif (is_null($filaLargosPorcentajes) && $this->esFilaDePorcentajesConSimbolo($sheet, $startCol, $endCol, $fila)) {
                    [$filaLargosPorcentajes, $colInicioPorcentajes, $colFinPorcentajes] = [$fila, $startCol, $endCol];
                }

                if ($filaLargosPrecios && $filaLargosPorcentajes) break;
            }

            // Buscar columna de altos
            $highestCol = Coordinate::columnIndexFromString($sheet->getHighestColumn());
            $columnaAltoIdx = null;

            for ($c = 1; $c <= $highestCol; $c++) {
                $validos = 0;
                foreach ($sheet->getRowIterator() as $r) {
                    $valor = (float) $sheet->getCellByColumnAndRow($c, $r->getRowIndex())->getCalculatedValue();
                    if ($valor >= $minAlto && $valor <= $maxAlto && ++$validos >= 3) {
                        $columnaAltoIdx = $c;
                        break 2;
                    }
                }
            }

            if (!$columnaAltoIdx || !$filaLargosPrecios || !$filaLargosPorcentajes) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se detectaron encabezados válidos en el archivo.',
                    'Tipo' => 'error'
                ], 422);
            }

            $columnaAltoLetra = Coordinate::stringFromColumnIndex($columnaAltoIdx);
            $filasPrecios = $this->detectarBloqueAlto($sheet, $columnaAltoIdx, $minAlto, $maxAlto, 'precio');
            $filasPorcentajes = $this->detectarBloqueAlto($sheet, $columnaAltoIdx, $minAlto, $maxAlto, 'porcentaje');

            sort($filasPrecios);
            sort($filasPorcentajes);

            $filaInicioPrecios = reset($filasPrecios);
            $filaInicioPorcentajes = reset($filasPorcentajes);

            $registros = [];

            foreach ($filasPrecios as $index => $filaPrecio) {
                $alto = $sheet->getCellByColumnAndRow($columnaAltoIdx, $filaPrecio)->getCalculatedValue();
                $offsetFila = $filaPrecio - $filaInicioPrecios;

                for ($col = $colInicioLargo; $col <= $colFinLargo; $col++) {
                    $offsetCol = $col - $colInicioLargo;

                    $largo = $sheet->getCellByColumnAndRow($col, $filaLargosPrecios)->getCalculatedValue();
                    $precio = $sheet->getCellByColumnAndRow($col, $filaPrecio)->getCalculatedValue();

                    $colPorcentaje = $colInicioPorcentajes + $offsetCol;
                    $filaPorcentaje = $filaInicioPorcentajes + $offsetFila;
                    $porcentaje = $sheet->getCellByColumnAndRow($colPorcentaje, $filaPorcentaje)->getCalculatedValue();

                    $registros[] = [
                        'alto' => $alto,
                        'largo' => $largo,
                        'precio' => $precio,
                        'porcentaje' => round($porcentaje, 2) * 100,
                    ];
                }
            }

            // Crear el registro de cabecera primero
            $precio_tipologia = precios_tipologias::create([
                'id_tipologia' => $idTipologia,
                'id_sistema' => $idSistema,
                'minimo_largo' => $minLargo,
                'maximo_largo' => $maxLargo,
                'minimo_alto' => $minAlto,
                'maximo_alto' => $maxAlto,
                'id_usuario_crea' => auth()->id(),
                'id_usuario_modifica' => auth()->id(),
                'estado' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Preparar y guardar el archivo Excel en disco
            $nombreCompletoArchivo = $archivoExcel->getClientOriginalName();
            $extension = $archivoExcel->getClientOriginalExtension();
            $nombreLimpio = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
            $nombreLimpio = $this->quitarAcentos($nombreLimpio);
            $nombreArchivoFinal = str_replace(' ', '_', $nombreLimpio) . '-' . rand() . '_' . time() . '.' . $extension;

            $rutaCarpeta = 'documentos/preciosTipologias/PT' . $precio_tipologia->id;

            if (!Storage::exists($rutaCarpeta)) {
                Storage::makeDirectory($rutaCarpeta);
            }

            $path = $archivoExcel->storeAs($rutaCarpeta, $nombreArchivoFinal);
            $urlArchivo = asset('storage/' . $path);

            // Actualizar el registro con nombre y URL del adjunto
            $precio_tipologia->update([
                'nombre_adjunto' => $nombreLimpio,
                'url_adjunto' => $urlArchivo,
            ]);
            // Guardar líneas
            foreach ($registros as $registro) {
                precios_tipologias_lines::create([
                    'id_precio_tipologia' => $precio_tipologia->id,
                    'alto' => $registro['alto'],
                    'largo' => $registro['largo'],
                    'precio' => $registro['precio'],
                    'porcentaje' => $registro['porcentaje'],
                    'id_usuario_crea' => auth()->id(),
                    'id_usuario_modifica' => auth()->id(),
                    'is_import' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            return response()->json([
                'Titulo' => 'Éxito',
                'Respuesta' => 'Se importaron los precios tipologías de manera correcta',
                'Tipo' => 'success'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'Titulo' => 'Error',
                'Respuesta' => 'Error al importar precios tipologías',
                'Tipo' => 'error',
                'Detalle' => $th->getMessage(),
            ], 500);
        }
    }
    private function normalizarNumero($valor)
    {
        if (is_numeric($valor)) {
            return (float) $valor;
        }

        // Eliminar espacios
        $valor = trim($valor);

        // Reemplazar separadores
        $valor = str_replace('.', '', $valor);      // Quitar puntos de miles
        $valor = str_replace(',', '.', $valor);     // Cambiar coma decimal por punto

        return is_numeric($valor) ? (float) $valor : null;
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
    public function MostrarPrecioTipologia(){
        $datos = json_decode($_POST['data']);
        $precio_tipologia = [];
        $precios_tipologias_lines = [];
        try {
            $precio_tipologia = DB::table('precios_tipologias')
                ->leftJoin('sistemas', 'precios_tipologias.id_sistema', '=', 'sistemas.id')
                ->leftJoin('tipologias', 'precios_tipologias.id_tipologia', '=', 'tipologias.id')
                ->select(
                    'precios_tipologias.id',
                    'precios_tipologias.id_tipologia',
                    'precios_tipologias.id_sistema',
                    'precios_tipologias.minimo_largo',
                    'precios_tipologias.maximo_largo',
                    'precios_tipologias.minimo_alto',
                    'precios_tipologias.maximo_alto',
                    'sistemas.descripcion as nombre_sistema',
                    'tipologias.descripcion as nombre_tipologia',
                )
                ->where('precios_tipologias.id', $datos->id)
                ->first();

            $precios_tipologias_lines = DB::table('precios_tipologias_lines')
                ->where('id_precio_tipologia', $datos->id)
                ->get();

            $mensaje = [
                "Titulo"=>"Éxito",
                "Respuesta"=>"Se listo la informacion de manera correcta",
                "Tipo"=>"success",
                "precio_tipologia"=>$precio_tipologia,
                "precios_tipologias_lines"=>$precios_tipologias_lines
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo"=>"Error",
                "Respuesta"=>"Error al listar por precios tipologias",
                "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }
    public function quitarAcentos($texto) {
        $acentos = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'ñ' => 'n', 'Ñ' => 'N','#' => ''
        ];
        return strtr($texto, $acentos);
    }
}
