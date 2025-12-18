<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\precios_tipologias;
use App\Models\precios_tipologias_lines;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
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
                    'precios_tipologias.estado',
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
    //     $datos = json_decode($request->input('data'));
    //     $idTipologia = $datos->id_tipologia ?? null;
    //     $idSistema = $datos->id_sistema ?? null;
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

    //         // Buscar valores min/max alto/largo desde encabezados
    //         $busquedas = [
    //             'minimo_alto'   => ['min h','min. h'],
    //             'maximo_alto'   => ['max h','max. h'],
    //             'minimo_largo'  => ['min l','min. l'],
    //             'maximo_largo'  => ['max l','max. l'],
    //         ];
    //         $valores = array_fill_keys(array_keys($busquedas), null);

    //         foreach ($sheet->getRowIterator() as $row) {
    //             $cells = $row->getCellIterator();
    //             $cells->setIterateOnlyExistingCells(false);
    //             foreach ($cells as $cell) {
    //                 $texto = strtolower(str_replace('.', '', trim($cell->getValue())));
    //                 foreach ($busquedas as $key => $variantes) {
    //                     if (in_array($texto, $variantes) && is_null($valores[$key])) {
    //                         $colSig = chr(ord($cell->getColumn()) + 1);
    //                         $fila   = $cell->getRow();
    //                         $valores[$key] = $sheet->getCell($colSig . $fila)->getValue();
    //                     }
    //                 }
    //             }
    //         }

    //         $minAlto  = (int) $valores['minimo_alto'] ?? 0;
    //         $minLargo = (int) $valores['minimo_largo'] ?? 0;
    //         $maxAlto  = (int) $valores['maximo_alto'] ?? 0;
    //         $maxLargo = (int) $valores['maximo_largo'] ?? 0;
    //         if ($minAlto <= 0 || $minLargo <= 0 || $maxAlto <= 0 || $maxLargo <= 0) {
    //             return response()->json([
    //                 'Titulo' => 'Alerta',
    //                 'Respuesta' => 'No se encontraron valores válidos para los encabezados de alto y largo.',
    //                 'Tipo' => 'warning'
    //             ], 422);
    //         }
    //         // Detectar encabezados de largos y porcentajes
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

    //         // Buscar columna de altos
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

    //         $filaInicioPrecios = reset($filasPrecios);
    //         $filaInicioPorcentajes = reset($filasPorcentajes);

    //         $registros = [];

    //         foreach ($filasPrecios as $index => $filaPrecio) {
    //             $alto = $sheet->getCellByColumnAndRow($columnaAltoIdx, $filaPrecio)->getCalculatedValue();
    //             $offsetFila = $filaPrecio - $filaInicioPrecios;

    //             for ($col = $colInicioLargo; $col <= $colFinLargo; $col++) {
    //                 $offsetCol = $col - $colInicioLargo;

    //                 $largo = $sheet->getCellByColumnAndRow($col, $filaLargosPrecios)->getCalculatedValue();
    //                 // $precio = $sheet->getCellByColumnAndRow($col, $filaPrecio)->getCalculatedValue();
    //                 $valorPrecio = !empty($filaPrecio)
    //                     ? $sheet->getCellByColumnAndRow($col, $filaPrecio)->getValue()
    //                     : null;

    //                 $precio = $this->normalizarNumero($valorPrecio);

    //                 // --- Aquí procesamos el porcentaje con chequeo ---
    //                 $rawPorcentaje = $sheet
    //                 ->getCellByColumnAndRow($colInicioPorcentajes + $offsetCol, $filaInicioPorcentajes + $offsetFila)
    //                 ->getFormattedValue();               // e.g. "12,34%" o ""
    //                 $sinSimbolo    = str_replace('%', '', trim((string)$rawPorcentaje));
    //                 $sinMiles      = str_replace('.',    '',  $sinSimbolo);
    //                 $decPoint      = str_replace(',',    '.', $sinMiles);

    //                 if (is_numeric($decPoint)) {
    //                     $porcentajeNum = (float)$decPoint;
    //                     $valorPorc     = round($porcentajeNum, 2);
    //                 } else {
    //                     // Opción A: asignar NULL
    //                     $valorPorc = null;

    //                     // Opción B: saltar este registro por completo
    //                     // continue 2; // descomenta para pasar al siguiente $col
    //                 }

    //                 $registros[] = [
    //                     'alto'       => $alto,
    //                     'largo'      => $largo,
    //                     'precio'     => $precio,
    //                     'porcentaje' => $valorPorc,
    //                 ];
    //             }
    //         }

    //         // Crear el registro de cabecera primero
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
    //             'created_at' => date('Y-m-d H:i:s'),
    //             'updated_at' => date('Y-m-d H:i:s'),
    //         ]);

    //         // Preparar y guardar el archivo Excel en disco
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

    //         // Actualizar el registro con nombre y URL del adjunto
    //         $precio_tipologia->update([
    //             'nombre_adjunto' => $nombreLimpio,
    //             'url_adjunto' => $urlArchivo,
    //         ]);
    //         // Guardar líneas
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
    //                 'created_at' => date('Y-m-d H:i:s'),
    //                 'updated_at' => date('Y-m-d H:i:s'),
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
    //             'Respuesta' => 'Error al importar precios tipologías',
    //             'Tipo' => 'error',
    //             'Detalle' => $th->getMessage(),
    //         ], 500);
    //     }
    // }
    public function ImportarPreciosTipologias(Request $request)
    {
        $datos      = json_decode($request->input('data'));
        $idTipologia= $datos->id_tipologia ?? null;
        $idSistema  = $datos->id_sistema   ?? null;
        $observaciones  = $datos->observaciones   ?? null;

        try {
            $archivoExcel = $request->file('fileDato');
            if (!$archivoExcel) {
                return response()->json([
                    'Titulo'    => 'Error',
                    'Respuesta' => 'No se encontró el archivo.',
                    'Tipo'      => 'error'
                ], 400);
            }

            // 1) Leer archivo (no guarda nada, solo parsea y valida)
            $resultado = $this->leerArchivo($archivoExcel);

            // Manejo uniforme de alertas/errores de lectura (misma lógica/mensajes)
            if (($resultado['status'] ?? 'ok') != 'ok') {
                return response()->json([
                    'Titulo'    => $resultado['titulo'],
                    'Respuesta' => $resultado['mensaje'],
                    'Tipo'      => $resultado['tipo'],
                ], $resultado['http'] ?? 422);
            }

            // 2) Crear encabezado precios_tipologias (igual a tu lógica)
            $precio_tipologia = precios_tipologias::create([
                'id_tipologia'      => $idTipologia,
                'id_sistema'        => $idSistema,
                'minimo_largo'      => (int) $resultado['minLargo'],
                'maximo_largo'      => (int) $resultado['maxLargo'],
                'minimo_alto'       => (int) $resultado['minAlto'],
                'maximo_alto'       => (int) $resultado['maxAlto'],
                'observaciones'     => $observaciones,
                'id_usuario_crea'   => auth()->id(),
                'id_usuario_modifica'=> auth()->id(),
                'estado'            => 1,
                'created_at'        => date('Y-m-d H:i:s'),
                'updated_at'        => date('Y-m-d H:i:s'),
            ]);

            // 3) Guardar archivo físico y actualizar nombre/url del adjunto
            $adjunto = $this->GuardarArchivo($archivoExcel, $precio_tipologia);
            $precio_tipologia->update([
                'nombre_adjunto' => $adjunto['nombre_limpio'] ?? null,
                'url_adjunto'    => $adjunto['url'] ?? null,
            ]);

            // 4) Crear lines desde los registros retornados por leerArchivo
            foreach ($resultado['registros'] as $registro) {
                precios_tipologias_lines::create([
                    'id_precio_tipologia' => $precio_tipologia->id,
                    'alto'                => $registro['alto'],
                    'largo'               => $registro['largo'],
                    'precio'              => $registro['precio'],
                    'porcentaje'          => $registro['porcentaje'],
                    'id_usuario_crea'     => auth()->id(),
                    'id_usuario_modifica' => auth()->id(),
                    'is_import'           => 1,
                    'created_at'          => date('Y-m-d H:i:s'),
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);
            }

            return response()->json([
                'Titulo'    => 'Éxito',
                'Respuesta' => 'Se importaron los precios tipologías de manera correcta',
                'Tipo'      => 'success'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'Titulo'    => 'Error',
                'Respuesta' => 'Error al importar precios tipologías',
                'Tipo'      => 'error',
            ]);
        }
    }
    /**
         * Lee el Excel y retorna:
         * - min/max alto/largo
         * - registros (alto, largo, precio, porcentaje)
         * - status/títulos de alerta en caso de validaciones fallidas (misma semántica que tu función original)
     */
    protected function leerArchivo(UploadedFile $archivoExcel): array
    {
        $sheet = IOFactory::load($archivoExcel->getPathname())->getActiveSheet();

        // === Buscar valores min/max alto/largo desde encabezados (misma lógica) ===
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

        $minAlto  = (int) ($valores['minimo_alto'] ?? 0);
        $minLargo = (int) ($valores['minimo_largo'] ?? 0);
        $maxAlto  = (int) ($valores['maximo_alto'] ?? 0);
        $maxLargo = (int) ($valores['maximo_largo'] ?? 0);

        if ($minAlto <= 0 || $minLargo <= 0 || $maxAlto <= 0 || $maxLargo <= 0) {
            return [
                'status'  => 'error',
                'titulo'  => 'Alerta',
                'mensaje' => 'No se encontraron valores válidos para los encabezados de alto y largo.',
                'tipo'    => 'warning',
                'http'    => 422,
            ];
        }

        // === Detectar encabezados de largos y porcentajes (misma lógica) ===
        $filaLargosPrecios = $filaLargosPorcentajes = null;
        $colInicioLargo = $colFinLargo = $colInicioPorcentajes = $colFinPorcentajes = null;

        foreach ($sheet->getRowIterator() as $row) {
            $fila   = $row->getRowIndex();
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

        // === Buscar columna de altos (misma lógica) ===
        $highestCol       = Coordinate::columnIndexFromString($sheet->getHighestColumn());
        $columnaAltoIdx   = null;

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
            return [
                'status'  => 'error',
                'titulo'  => 'Error',
                'mensaje' => 'No se detectaron encabezados válidos en el archivo.',
                'tipo'    => 'error',
                'http'    => 422,
            ];
        }

        $filasPrecios     = $this->detectarBloqueAlto($sheet, $columnaAltoIdx, $minAlto, $maxAlto, 'precio');
        $filasPorcentajes = $this->detectarBloqueAlto($sheet, $columnaAltoIdx, $minAlto, $maxAlto, 'porcentaje');

        if (empty($filasPrecios) && empty($filasPorcentajes)) {
            return [
                'status'  => 'error',
                'titulo'  => 'Alerta',
                'mensaje' => 'No se detectaron matrices de precios ni de porcentajes válidas en el archivo.',
                'tipo'    => 'warning',
                'http'    => 422,
            ];
        }
        sort($filasPrecios);
        sort($filasPorcentajes);

        $filaInicioPrecios     = reset($filasPrecios);
        $filaInicioPorcentajes = reset($filasPorcentajes);

        // === Construcción de registros (misma lógica) ===
        $registros        = [];
        $columnaAltoIdx   = (int) $columnaAltoIdx;

        for ($i = 0; $i < count($filasPrecios); $i++) {
            $filaPrecio = $filasPrecios[$i];
            $alto       = $sheet->getCellByColumnAndRow($columnaAltoIdx, $filaPrecio)->getCalculatedValue();
            $offsetFila = $filaPrecio - $filaInicioPrecios;

            for ($col = $colInicioLargo; $col <= $colFinLargo; $col++) {
                $offsetCol = $col - $colInicioLargo;

                $largo  = $sheet->getCellByColumnAndRow($col, $filaLargosPrecios)->getCalculatedValue();

                // Precio normalizado
                $valorPrecio = !empty($filaPrecio)
                    ? $sheet->getCellByColumnAndRow($col, $filaPrecio)->getValue()
                    : null;
                $precio = $this->normalizarNumero($valorPrecio);

                // Porcentaje con chequeo (igual a tu lógica)
                $rawPorcentaje = $sheet
                    ->getCellByColumnAndRow($colInicioPorcentajes + $offsetCol, $filaInicioPorcentajes + $offsetFila)
                    ->getFormattedValue(); // "12,34%" o ""
                $sinSimbolo = str_replace('%', '', trim((string) $rawPorcentaje));
                $sinMiles   = str_replace('.', '',  $sinSimbolo);
                $decPoint   = str_replace(',', '.', $sinMiles);

                if (is_numeric($decPoint)) {
                    $porcentajeNum = (float) $decPoint;
                    $valorPorc     = round($porcentajeNum, 2);
                } else {
                    $valorPorc     = null; // misma opción A de tu código
                    // Opción B: continue 2; (mantengo comentada como en tu lógica)
                }

                $registros[] = [
                    'alto'       => $alto,
                    'largo'      => $largo,
                    'precio'     => $precio,
                    'porcentaje' => $valorPorc,
                ];
            }
        }

        return [
            'status'   => 'ok',
            'minAlto'  => $minAlto,
            'maxAlto'  => $maxAlto,
            'minLargo' => $minLargo,
            'maxLargo' => $maxLargo,
            'registros'=> $registros,
        ];
    }

    /**
         * Guarda el archivo Excel en disco (misma carpeta/nombre que usabas),
         * y retorna nombre/url/path para actualizar el encabezado.
     */
    protected function GuardarArchivo(UploadedFile $archivoExcel, $precioTipologia): array
    {
        $nombreCompletoArchivo = $archivoExcel->getClientOriginalName();
        $extension             = $archivoExcel->getClientOriginalExtension();
        $nombreLimpio          = pathinfo($nombreCompletoArchivo, PATHINFO_FILENAME);
        $nombreLimpio          = $this->quitarAcentos($nombreLimpio);
        $nombreArchivoFinal    = str_replace(' ', '_', $nombreLimpio) . '-' . rand() . '_' . time() . '.' . $extension;

        $rutaCarpeta = 'documentos/preciosTipologias/PT' . $precioTipologia->id;
        if (!Storage::exists($rutaCarpeta)) {
            Storage::makeDirectory($rutaCarpeta);
        }

        $path       = $archivoExcel->storeAs($rutaCarpeta, $nombreArchivoFinal);
        $urlArchivo = asset('storage/' . $path);

        return [
            'nombre_limpio' => $nombreLimpio,
            'url'           => $urlArchivo,
            'path'          => $path,
        ];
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
            // Obtener el registro base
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
                    'precios_tipologias.estado',
                    'sistemas.descripcion as nombre_sistema',
                    'sistemas_tipologias.descripcion as nombre_tipologia',
                )
                ->where('precios_tipologias.id', $datos->id)
                ->first();

            // Bandera: ¿existe otra lista activa con la misma tipología y sistema?
            $existeOtraListaActiva = false;

            if ($precio_tipologia) {
                $existeOtraListaActiva = DB::table('precios_tipologias as p2')
                    ->where('p2.id_sistema',  $precio_tipologia->id_sistema)
                    ->where('p2.id_tipologia', $precio_tipologia->id_tipologia)
                    ->where('p2.estado', 1)
                    ->where('p2.id', '<>', $precio_tipologia->id) // excluir el actual
                    ->exists();
            }

            // Opcional: adjuntar la bandera al objeto o responder en JSON
            if ($precio_tipologia) {
                $precio_tipologia->existeOtraListaActiva = $existeOtraListaActiva;
            }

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
    public function ActualizarPrecioTipologia(Request $request)
    {
        $datos      = json_decode($request->input('data'));
        $id= $datos->id ?? null;
        $observaciones  = $datos->observaciones ?? null;
        // Validar que exista el id
        if (!$id) {
            return response()->json([
                'Titulo'    => 'Error',
                'Respuesta' => 'No se proporcionó el ID de la tipología de precio.',
                'Tipo'      => 'error'
            ], 400);
        }

        try {
            $archivoExcel = $request->file('fileDato');
            if (!$archivoExcel) {
                return response()->json([
                    'Titulo'    => 'Error',
                    'Respuesta' => 'No se encontró el archivo.',
                    'Tipo'      => 'error'
                ], 400);
            }

            // Leer el archivo Excel y obtener los registros
            $resultado = $this->leerArchivo($archivoExcel);

            // Validar si hubo error en la lectura
            if (($resultado['status'] ?? 'ok') != 'ok') {
                return response()->json([
                    'Titulo'    => $resultado['titulo'],
                    'Respuesta' => $resultado['mensaje'],
                    'Tipo'      => $resultado['tipo'],
                ], $resultado['http'] ?? 422);
            }

            // Si no hay registros para actualizar, NO eliminar los lines y retornar mensaje
            if (empty($resultado['registros'])) {
                return response()->json([
                    'Titulo'    => 'Alerta',
                    'Respuesta' => 'No se encontraron registros válidos en el archivo. No se realizaron cambios.',
                    'Tipo'      => 'warning'
                ], 200);
            }
            DB::beginTransaction();
            // Actualizar encabezado de precios_tipologias
            $precio_tipologia = precios_tipologias::find($id);
            if (!$precio_tipologia) {
                return response()->json([
                    'Titulo'    => 'Error',
                    'Respuesta' => 'No se encontró el registro de precio tipología.',
                    'Tipo'      => 'error'
                ], 404);
            }

            $precio_tipologia->update([
                'minimo_largo'      => (int) $resultado['minLargo'],
                'maximo_largo'      => (int) $resultado['maxLargo'],
                'minimo_alto'       => (int) $resultado['minAlto'],
                'maximo_alto'       => (int) $resultado['maxAlto'],
                'observaciones'     => $observaciones,
                'id_usuario_modifica'=> auth()->id(),
                'updated_at'        => date('Y-m-d H:i:s'),
            ]);

            // Guardar archivo físico y actualizar nombre/url del adjunto
            $adjunto = $this->GuardarArchivo($archivoExcel, $precio_tipologia);
            $precio_tipologia->update([
                'nombre_adjunto' => $adjunto['nombre_limpio'] ?? null,
                'url_adjunto'    => $adjunto['url'] ?? null,
            ]);

            // Eliminar los lines existentes
            $precios_tipologias_lines = DB::table('precios_tipologias_lines')
                                ->where('id_precio_tipologia', $id)
                                ->get();
            $historial = [];
            // Por cada línea de precios_tipologias_lines, verificar si está siendo usada en cotizaciones_items_composiciones_lines
            foreach ($precios_tipologias_lines as $line) {
                $existeEnCotizaciones = DB::table('cotizaciones_items_composiciones_lines')
                    ->where('id_precio', $line->id)
                    ->exists();

                if ($existeEnCotizaciones) {
                    // Si existe, agregar al historial antes de eliminar
                    $historial[] = [
                        'id' => $line->id,
                        'id_precio_tipologia'      => $line->id_precio_tipologia,
                        'alto'                     => $line->alto,
                        'largo'                    => $line->largo,
                        'precio'                   => $line->precio,
                        'porcentaje'               => $line->porcentaje,
                        'id_usuario_crea'          => $line->id_usuario_crea,
                        'id_usuario_modifica'      => $line->id_usuario_modifica,
                        'is_import'                => $line->is_import,
                        'created_at'               => $line->created_at,
                        'updated_at'               => $line->updated_at,
                        'deleted_at'               => date('Y-m-d H:i:s'),
                    ];
                }
                // Eliminar el registro de precios_tipologias_lines
                DB::table('precios_tipologias_lines')->where('id', $line->id)->delete();
            }

            if (!empty($historial)) {
                // Insertar un registro en precios_tipologias_historial solo si hay historial
                DB::table('precios_tipologias_historial')->insert([
                    'id_precio_tipologia' => $precio_tipologia->id,
                    'fecha'               => date('Y-m-d'),
                    'descripcion'         => json_encode($historial),
                    'id_usuario_crea'     => auth()->id(),
                    'id_usuario_modifica' => auth()->id(),
                    'created_at'          => date('Y-m-d H:i:s'),
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);
            }

            // Crear los nuevos lines
            foreach ($resultado['registros'] as $registro) {
                precios_tipologias_lines::create([
                    'id_precio_tipologia' => $precio_tipologia->id,
                    'alto'                => $registro['alto'],
                    'largo'               => $registro['largo'],
                    'precio'              => $registro['precio'],
                    'porcentaje'          => $registro['porcentaje'],
                    'id_usuario_crea'     => auth()->id(),
                    'id_usuario_modifica' => auth()->id(),
                    'is_import'           => 1,
                    'created_at'          => date('Y-m-d H:i:s'),
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);
            }
            DB::commit();
            return response()->json([
                'Titulo'    => 'Éxito',
                'Respuesta' => 'Se actualizaron los precios tipologías de manera correcta',
                'Tipo'      => 'success'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'Titulo'    => 'Error',
                'Respuesta' => 'Error al actualizar precios tipologías',
                'Tipo'      => 'error',
            ]);
        }
    }
    public function CambiarEstadoPrecioTipologia()
    {
        $datos = json_decode($_POST['data']);
        $id = $datos->id;
        $estado = $datos->estado;
        try {
            if (!$id) {
                return response()->json([
                    'Titulo'    => 'Error',
                    'Respuesta' => 'ID no proporcionado.',
                    'Tipo'      => 'error',
                ]);
            }

            $precio_tipologia = precios_tipologias::find($id);
            if (!$precio_tipologia) {
                return response()->json([
                    'Titulo'    => 'Error',
                    'Respuesta' => 'No se encontró el registro de precios tipología.',
                    'Tipo'      => 'error',
                ]);
            }

            $precio_tipologia->estado = $estado;
            $precio_tipologia->id_usuario_modifica = auth()->id();
            $precio_tipologia->updated_at = date('Y-m-d H:i:s');
            $precio_tipologia->save();

            return response()->json([
                'Titulo'    => 'Éxito',
                'Respuesta' => 'Se actualizo el registro correctamente.',
                'Tipo'      => 'success',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'Titulo'    => 'Error',
                'Respuesta' => 'Error al actualizar el registro.',
                'Tipo'      => 'error',
            ]);
        }
    }
}