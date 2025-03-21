<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Http\Controllers\ControlPinturaController;
date_default_timezone_set('America/Bogota');

class controlPinturaImport implements ToCollection, WithCalculatedFormulas
{
    public $datosImportados = [];
    public function collection(Collection $collection)
{
    $keywords = [
        'ORDEN DE PRODUCCIÓN',
        'RADICADO',
        'OBRA',
        'REFERENCIA',
        'ACABADO INICIAL',
        'ACABADO REQUERIDO',
        'MEDIDA (mm)',
        'CANTIDAD',
        'M2 TOTAL',
        'KG TOTAL',
    ];

    $encabezadoCampos = [
        'FECHA:',
        'HORA:',
        'ELABORÓ:',
        'CONSECUTIVO No:',
    ];

    $columnIndexes = [];
    $headerData = [];
    $startRowIndex = null;

    // Buscar encabezados y obtener los valores
    foreach ($collection as $rowIndex => $row) {
        foreach ($row as $columnIndex => $cell) {
            if (in_array($cell, $encabezadoCampos)) {
                $headerValue = $row[$columnIndex + 1] ?? $row[$columnIndex + 2] ?? null;

                // Convertir "FECHA:" y "HORA:" si es numérico
                if ($cell == 'FECHA:' && is_numeric($headerValue)) {
                    $headerValue = Date::excelToDateTimeObject($headerValue)->format('d/m/y');
                }

                if ($cell == 'HORA:' && is_numeric($headerValue)) {
                    $headerValue = Date::excelToDateTimeObject($headerValue)->format('h:i A');
                }

                $headerData[$cell] = $headerValue;
            }
            $cell2 = trim((string)$cell); // Eliminar espacios extra en los valores
            if (in_array($cell2, array_map('trim', $keywords))) { // Normaliza los keywords
                $columnIndexes[$cell2] = $columnIndex;
                if ($startRowIndex === null) {
                    $startRowIndex = $rowIndex;
                }
            }
        }
    }

    // Verificar si se encontraron las palabras clave
    if ($startRowIndex == null) {
        $this->datosImportados = ["error" => "No se encontraron las palabras clave en el archivo."];
        return;
    }

    $datosTabla = [];
    for ($rowIndex = $startRowIndex + 1; $rowIndex < count($collection); $rowIndex++) {
        $row = $collection[$rowIndex];
        $rowData = [];
        $hasData = false;

        foreach ($columnIndexes as $keyword => $columnIndex) {
            $valorCelda = $row[$columnIndex] ?? null;

            if (!is_null($valorCelda) && trim((string)$valorCelda) != '') {
                $rowData[$keyword] = $valorCelda;
                $hasData = true;
            }
        }

        // Filtrar solo si la fila contiene datos válidos (no nulos)
        if ($hasData) {
            // Si se encuentra la palabra clave "HORA:", asegurarse de tomar solo la primera hora
            if (isset($rowData['HORA:']) && is_array($rowData['HORA:'])) {
                $rowData['HORA:'] = $rowData['HORA:'][0]; // Tomar solo la primera hora
            }

            // Asegurarse de que haya al menos una "ORDEN DE PRODUCCIÓN" válida para procesar la fila
            if (!empty($rowData['ORDEN DE PRODUCCIÓN'])) {
                $datosTabla[] = $rowData;
            }
        }
    }

    // Guardar los datos en la propiedad, sin convertir a JSON
    $this->datosImportados = [
        'encabezado' => $headerData,
        'datos' => $datosTabla,
    ];

    $controlPinturaController = new ControlPinturaController();
    $controlPinturaController->ProcesarDatosImportadosPintura($this->datosImportados);
}


}



