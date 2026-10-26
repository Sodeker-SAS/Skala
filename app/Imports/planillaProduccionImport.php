<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\RegistersEventListeners;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithColumnLimit;
use Maatwebsite\Excel\Concerns\WithLimit;
use Maatwebsite\Excel\Events\BeforeImport;
use Maatwebsite\Excel\Events\BeforeSheet;
use Maatwebsite\Excel\Events\ImportFailed;

class planillaProduccionImport implements ToCollection, WithLimit, WithColumnLimit, SkipsEmptyRows
{
    use RegistersEventListeners;

    public function __construct()
    {
        Log::info('[PlanillaProduccion] Instancia de import creada');
    }

    public function limit(): int
    {
        return 5000;
    }

    public function endColumn(): string
    {
        return 'AZ';
    }

    public function beforeImport(BeforeImport $event): void
    {
        Log::info('[PlanillaProduccion] Evento BeforeImport', [
            'memoria_mb' => round(memory_get_usage(true) / 1048576, 2),
        ]);
    }

    public function beforeSheet(BeforeSheet $event): void
    {
        Log::info('[PlanillaProduccion] Evento BeforeSheet');
    }

    public function importFailed(ImportFailed $event): void
    {
        $e = $event->getException();
        Log::error('[PlanillaProduccion] Evento ImportFailed', [
            'mensaje' => $e->getMessage(),
            'archivo' => $e->getFile(),
            'linea' => $e->getLine(),
            'clase' => get_class($e),
        ]);
    }

    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        Log::info('[PlanillaProduccion] Inicio de lectura del Excel', [
            'total_filas' => $collection->count(),
            'memoria_mb' => round(memory_get_usage(true) / 1048576, 2),
        ]);

        $keywords = [
            'N ° OBRA',
            'ESTRUCTURA',
            'N° OP',
            'ANCHO (mm)',
            'ALTO (mm)',
            'PERFILES',
            'CANTIDAD TOTAL OP DE RADICADO',
            'NOMBRE DE OBRA',
            'DESCRIPCION',
            'SISTEMA',
            'UBICACIÓN',
            'TIPO',
        ];

        $columnIndexes = [];
        $startRowIndex = null;
        $celdasEncabezadoEncontradas = [];

        foreach ($collection as $rowIndex => $row) {
            foreach ($row as $columnIndex => $cell) {
                $valorCelda = is_string($cell) ? trim($cell) : $cell;

                if (in_array($valorCelda, $keywords, true)) {
                    $columnIndexes[$valorCelda] = $columnIndex;
                    $celdasEncabezadoEncontradas[] = [
                        'fila' => $rowIndex,
                        'columna' => $columnIndex,
                        'valor' => $valorCelda,
                    ];

                    if ($startRowIndex === null) {
                        $startRowIndex = $rowIndex;
                    }
                }
            }
        }

        $keywordsFaltantes = array_values(array_diff($keywords, array_keys($columnIndexes)));

        Log::info('[PlanillaProduccion] Resultado búsqueda de encabezados', [
            'fila_encabezado' => $startRowIndex,
            'columnas_encontradas' => $columnIndexes,
            'encabezados_detectados' => $celdasEncabezadoEncontradas,
            'keywords_faltantes' => $keywordsFaltantes,
            'total_keywords_esperados' => count($keywords),
            'total_keywords_encontrados' => count($columnIndexes),
        ]);

        if ($startRowIndex === null) {
            $muestraFilas = $this->muestraPrimerasFilas($collection, 15);
            Log::warning('[PlanillaProduccion] No se encontraron palabras clave en el archivo', [
                'keywords_esperados' => $keywords,
                'muestra_primeras_filas' => $muestraFilas,
                'valores_unicos_no_vacios' => $this->valoresUnicosNoVacios($collection, 30),
            ]);
            session(['datos_importados' => json_encode([])]);
            return;
        }

        if (!empty($keywordsFaltantes)) {
            Log::warning('[PlanillaProduccion] Encabezado incompleto; faltan columnas obligatorias', [
                'keywords_faltantes' => $keywordsFaltantes,
                'fila_encabezado' => $startRowIndex,
            ]);
        }

        if (!isset($columnIndexes['N° OP'])) {
            Log::error('[PlanillaProduccion] Columna "N° OP" no detectada; no se pueden importar filas', [
                'columnas_encontradas' => array_keys($columnIndexes),
            ]);
            session(['datos_importados' => json_encode([])]);
            return;
        }

        $datos = [];
        $filasOmitidasSinOp = 0;
        $filasOmitidasSinDatos = 0;

        for ($rowIndex = $startRowIndex + 1; $rowIndex < $collection->count(); $rowIndex++) {
            $row = $collection[$rowIndex];
            $rowData = [];
            $hasData = false;

            foreach ($columnIndexes as $keyword => $columnIndex) {
                $rowData[$keyword] = $row[$columnIndex] ?? null;

                if (!empty($row[$columnIndex])) {
                    $hasData = true;
                }
            }

            $nOp = $row[$columnIndexes['N° OP']] ?? null;

            // Celdas con solo espacios (pie de la planilla) cuentan como vacias
            if (trim((string) $nOp) === '') {
                $filasOmitidasSinOp++;
                continue;
            }

            if ($hasData) {
                $datos[] = $rowData;
            } else {
                $filasOmitidasSinDatos++;
            }
        }

        Log::info('[PlanillaProduccion] Filas procesadas', [
            'filas_importadas' => count($datos),
            'filas_omitidas_sin_n_op' => $filasOmitidasSinOp,
            'filas_omitidas_sin_datos' => $filasOmitidasSinDatos,
            'fila_inicio_datos' => $startRowIndex + 1,
        ]);

        if (count($datos) === 0) {
            Log::warning('[PlanillaProduccion] No se extrajo ninguna fila válida', [
                'fila_encabezado' => $startRowIndex,
                'muestra_filas_despues_encabezado' => $this->muestraPrimerasFilas(
                    $collection->slice($startRowIndex + 1)->values(),
                    5
                ),
            ]);
        }

        session(['datos_importados' => json_encode($datos)]);
    }

    private function muestraPrimerasFilas(Collection $collection, int $limite): array
    {
        $muestra = [];
        foreach ($collection as $rowIndex => $row) {
            if ($rowIndex >= $limite) {
                break;
            }
            $muestra[$rowIndex] = collect($row)->map(function ($cell) {
                if ($cell === null || $cell === '') {
                    return $cell;
                }
                return is_string($cell) ? trim($cell) : $cell;
            })->filter(fn ($cell) => $cell !== null && $cell !== '')->values()->all();
        }
        return $muestra;
    }

    private function valoresUnicosNoVacios(Collection $collection, int $maxFilas): array
    {
        $valores = [];
        foreach ($collection as $rowIndex => $row) {
            if ($rowIndex >= $maxFilas) {
                break;
            }
            foreach ($row as $cell) {
                if ($cell === null || $cell === '') {
                    continue;
                }
                $valor = is_string($cell) ? trim($cell) : (string) $cell;
                $valores[$valor] = true;
            }
        }
        return array_keys($valores);
    }
}
