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
                    'precios_tipologias.observaciones',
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
    public function ImportarPreciosTipologias(Request $request)
    {
        $datos = json_decode($request->input('data'));

        $minAlto = (int) $datos->minimo_alto;
        $maxAlto = (int) $datos->maximo_alto;
        $minLargo = (int) $datos->minimo_largo;
        $maxLargo = (int) $datos->maximo_largo;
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

            if (!$columnaAltoIdx || (!$filaLargosPrecios && !$filaLargosPorcentajes)) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'No se detectaron encabezados válidos en el archivo.',
                    'Tipo' => 'error'
                ], 422);
            }

            $columnaAltoLetra = Coordinate::stringFromColumnIndex($columnaAltoIdx);
            $filasPrecios = $this->detectarBloqueAlto($sheet, $columnaAltoIdx, $minAlto, $maxAlto, 'precio');
            $filasPorcentajes = $this->detectarBloqueAlto($sheet, $columnaAltoIdx, $minAlto, $maxAlto, 'porcentaje');

            if (empty($filasPrecios) && empty($filasPorcentajes)) {
                return response()->json([
                    'Titulo' => 'Alerta',
                    'Respuesta' => 'No se detectaron matrices de precios ni de porcentajes válidas en el archivo.',
                    'Tipo' => 'warning'
                ], 422);
            }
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
                    // $precio = $sheet->getCellByColumnAndRow($col, $filaPrecio)->getCalculatedValue();
                    $valorPrecio = !empty($filaPrecio)
                        ? $sheet->getCellByColumnAndRow($col, $filaPrecio)->getFormattedValue()
                        : null;

                    $precio = $this->normalizarNumero($valorPrecio);

                    // --- Aquí procesamos el porcentaje con chequeo ---
                    $rawPorcentaje = $sheet
                    ->getCellByColumnAndRow($colInicioPorcentajes + $offsetCol, $filaInicioPorcentajes + $offsetFila)
                    ->getFormattedValue();               // e.g. "12,34%" o ""
                    $sinSimbolo    = str_replace('%', '', trim((string)$rawPorcentaje));
                    $sinMiles      = str_replace('.',    '',  $sinSimbolo);
                    $decPoint      = str_replace(',',    '.', $sinMiles);

                    if (is_numeric($decPoint)) {
                        $porcentajeNum = (float)$decPoint;
                        $valorPorc     = round($porcentajeNum, 2);
                    } else {
                        // Opción A: asignar NULL
                        $valorPorc = null;

                        // Opción B: saltar este registro por completo
                        // continue 2; // descomenta para pasar al siguiente $col
                    }

                    $registros[] = [
                        'alto'       => $alto,
                        'largo'      => $largo,
                        'precio'     => $precio,
                        'porcentaje' => $valorPorc,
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
                'observaciones'=> $datos->observaciones ?? null,
                'id_usuario_crea' => auth()->id(),
                'id_usuario_modifica' => auth()->id(),
                'estado' => 1,
                'created_at' => now(),
                'updated_at' => now(),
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
                    'created_at' => now(),
                    'updated_at' => now(),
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
        // public function ImportarPreciosTipologias(Request $request)
        // {
        //     $datos = json_decode($request->input('data'));

    //     $minAlto = (int) $datos->minimo_alto;
    //     $maxAlto = (int) $datos->maximo_alto;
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

    //         $sheet = IOFactory::load($archivoExcel->getPathname())->getActiveSheet();

    //         Detectar encabezados de largos y porcentajes
    //         $filaLargosPrecios = $filaLargosPorcentajes = null;
    //         $colInicioLargo = $colFinLargo = $colInicioPorcentajes = $colFinPorcentajes = null;

    //         foreach ($sheet->getRowIterator() as $row) {
    //             $fila = $row->getRowIndex();
    //             $largos = [];

    //             foreach ($row->getCellIterator() as $cell) {
    //                 $val = (float) $cell->getValue();
    //                 if ($val >= $minLargo && $val <= $maxLargo) {
    //                     $idx = Coordinate::columnIndexFromString($cell->getColumn());
    //                     $largos[$idx] = $val;
    //                 }
    //             }

    //             if (count($largos) < 3) continue;

    //             $colKeys = array_keys($largos);
    //             sort($colKeys);
    //             [$startCol, $endCol] = [reset($colKeys), end($colKeys)];

    //             if (is_null($filaLargosPrecios) && !$this->esFilaDePorcentajesConSimbolo($sheet, $startCol, $endCol, $fila)) {
    //                 [$filaLargosPrecios, $colInicioLargo, $colFinLargo] = [$fila, $startCol, $endCol];
    //             } elseif (is_null($filaLargosPorcentajes) && $this->esFilaDePorcentajesConSimbolo($sheet, $startCol, $endCol, $fila)) {
    //                 [$filaLargosPorcentajes, $colInicioPorcentajes, $colFinPorcentajes] = [$fila, $startCol, $endCol];
    //             }

    //             if ($filaLargosPrecios && $filaLargosPorcentajes) break;
    //         }

    //         Buscar columna de altos
    //         $highestCol = Coordinate::columnIndexFromString($sheet->getHighestColumn());
    //         $columnaAltoIdx = null;

    //         for ($c = 1; $c <= $highestCol; $c++) {
    //             $validos = 0;
    //             foreach ($sheet->getRowIterator() as $r) {
    //                 $valor = (float) $sheet->getCellByColumnAndRow($c, $r->getRowIndex())->getCalculatedValue();
    //                 if ($valor >= $minAlto && $valor <= $maxAlto && ++$validos >= 3) {
    //                     $columnaAltoIdx = $c;
    //                     break 2;
    //                 }
    //             }
    //         }

    //         if (!$columnaAltoIdx || (!$filaLargosPrecios && !$filaLargosPorcentajes)) {
    //             return response()->json([
    //                 'Titulo' => 'Error',
    //                 'Respuesta' => 'No se detectaron encabezados válidos en el archivo.',
    //                 'Tipo' => 'error'
    //             ], 422);
    //         }

    //         $columnaAltoLetra = Coordinate::stringFromColumnIndex($columnaAltoIdx);
    //         $filasPrecios = $this->detectarBloqueAlto($sheet, $columnaAltoIdx, $minAlto, $maxAlto, 'precio');
    //         $filasPorcentajes = $this->detectarBloqueAlto($sheet, $columnaAltoIdx, $minAlto, $maxAlto, 'porcentaje');

    //         if (empty($filasPrecios) && empty($filasPorcentajes)) {
    //             return response()->json([
    //                 'Titulo' => 'Alerta',
    //                 'Respuesta' => 'No se detectaron matrices de precios ni de porcentajes válidas en el archivo.',
    //                 'Tipo' => 'warning'
    //             ], 422);
    //         }

    //         sort($filasPrecios);
    //         sort($filasPorcentajes);

    //         $filaInicioPrecios = reset($filasPrecios) ?: 0;
    //         $filaInicioPorcentajes = reset($filasPorcentajes) ?: 0;

    //         $registros = [];

    //         $filasBase = !empty($filasPrecios) ? $filasPrecios : $filasPorcentajes;

    //         foreach ($filasBase as $index => $filaBase) {
    //             $alto = $sheet->getCellByColumnAndRow($columnaAltoIdx, $filaBase)->getCalculatedValue();
    //             $offsetFilaPrecio = $filaBase - $filaInicioPrecios;
    //             $offsetFilaPorcentaje = $filaBase - $filaInicioPorcentajes;

    //             for ($col = $colInicioLargo; $col <= $colFinLargo; $col++) {
    //                 $offsetCol = $col - $colInicioLargo;

    //                 $largo = $sheet->getCellByColumnAndRow($col, $filaLargosPrecios ?? $filaLargosPorcentajes)->getCalculatedValue();

    //                 $precio = !empty($filasPrecios)
    //                     ? $sheet->getCellByColumnAndRow($col, $filaBase)->getCalculatedValue()
    //                     : null;
    //                 $valorPrecio = !empty($filasPrecios)
    //                     ? $sheet->getCellByColumnAndRow($col, $filaBase)->getFormattedValue()
    //                     : null;

    //                 $precio = $this->normalizarNumero($valorPrecio);


    //                 $colPorcentaje = $colInicioPorcentajes + $offsetCol;
    //                 $filaPorcentaje = $filaInicioPorcentajes + $offsetFilaPorcentaje;

    //                 $porcentaje = !empty($filasPorcentajes)
    //                     ? $sheet->getCellByColumnAndRow($colPorcentaje, $filaPorcentaje)->getCalculatedValue()
    //                     : null;

    //                 $registros[] = [
    //                     'alto' => $alto,
    //                     'largo' => $largo,
    //                     'precio' => $precio,
    //                     'porcentaje' => is_null($porcentaje) ? null : round($porcentaje, 2) * 100,
    //                 ];
    //             }
    //         }

    //         Crear el registro de cabecera primero
    //         $precio_tipologia = precios_tipologias::create([
    //             'id_tipologia' => $idTipologia,
    //             'id_sistema' => $idSistema,
    //             'minimo_largo' => $minLargo,
    //             'maximo_largo' => $maxLargo,
    //             'minimo_alto' => $minAlto,
    //             'maximo_alto' => $maxAlto,
    //             'observaciones'=> $datos->observaciones ?? null,
    //             'id_usuario_crea' => auth()->id(),
    //             'id_usuario_modifica' => auth()->id(),
    //             'estado' => 1,
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);

    //         Guardar archivo
    //         $nombreCompletoArchivo = $archivoExcel->getClientOriginalName();
    //         $extension = $archivoExcel->getClientOriginalExtension();
    //         $nombreLimpio = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
    //         $nombreLimpio = $this->quitarAcentos($nombreLimpio);
    //         $nombreArchivoFinal = str_replace(' ', '_', $nombreLimpio) . '-' . rand() . '_' . time() . '.' . $extension;

    //         $rutaCarpeta = 'documentos/preciosTipologias/PT' . $precio_tipologia->id;

    //         if (!Storage::exists($rutaCarpeta)) {
    //             Storage::makeDirectory($rutaCarpeta);
    //         }

    //         $path = $archivoExcel->storeAs($rutaCarpeta, $nombreArchivoFinal);
    //         $urlArchivo = asset('storage/' . $path);

    //         $precio_tipologia->update([
    //             'nombre_adjunto' => $nombreLimpio,
    //             'url_adjunto' => $urlArchivo,
    //         ]);

    //         Guardar líneas
    //         foreach ($registros as $registro) {
    //             precios_tipologias_lines::create([
    //                 'id_precio_tipologia' => $precio_tipologia->id,
    //                 'alto' => $registro['alto'],
    //                 'largo' => $registro['largo'],
    //                 'precio' => $registro['precio'],
    //                 'porcentaje' => $registro['porcentaje'],
    //                 'id_usuario_crea' => auth()->id(),
    //                 'id_usuario_modifica' => auth()->id(),
    //                 'is_import' => 1,
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ]);
    //         }

    //         return response()->json([
    //             'Titulo' => 'Éxito',
    //             'Respuesta' => 'Se importaron los precios tipologías de manera correcta',
    //             'Tipo' => 'success'
    //         ]);
    //     } catch (\Throwable $th) {
    //         return response()->json([
    //             'Titulo' => 'Error',
    //             'Respuesta' => 'Error al importar los datos. ' . $th->getMessage(),
    //             'Tipo' => 'error'
    //         ], 500);
    //     }
    // }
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
                ->leftJoin('sistemas_tipologias', 'precios_tipologias.id_tipologia', '=', 'sistemas_tipologias.id')
                ->select(
                    'precios_tipologias.id',
                    'precios_tipologias.id_tipologia',
                    'precios_tipologias.id_sistema',
                    'precios_tipologias.minimo_largo',
                    'precios_tipologias.maximo_largo',
                    'precios_tipologias.minimo_alto',
                    'precios_tipologias.maximo_alto',
                    'precios_tipologias.observaciones',
                    'sistemas.descripcion as nombre_sistema',
                    'sistemas_tipologias.descripcion as nombre_tipologia',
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
