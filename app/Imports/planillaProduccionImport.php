<?php

namespace App\Imports;

use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class planillaProduccionImport implements ToCollection
{
    /**
    * @param array $row
    */
    public function collection(Collection $collection){
        // Definir las palabras clave del encabezado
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
            'TIPO'
        ];

        // Inicializar un array para guardar los índices de las columnas
        $columnIndexes = [];
        $startRowIndex = null; // Variable para saber en qué fila comenzar a leer los datos

        // Buscar las columnas que contienen las palabras clave y detectar la fila de inicio
        foreach ($collection as $rowIndex => $row) {
            foreach ($row as $columnIndex => $cell) {
                // Si la celda contiene una de las palabras clave
                if (in_array($cell, $keywords)) {
                    // Guardar el índice de la columna
                    $columnIndexes[$cell] = $columnIndex;

                    // Si aún no hemos encontrado la fila de inicio, la asignamos
                    if ($startRowIndex == null) {
                        $startRowIndex = $rowIndex;
                    }
                }
            }
        }

        // Verificar si encontramos la fila de inicio
        if ($startRowIndex == null) {
            // Si no encontramos ninguna fila con las palabras clave, podrías manejar el error aquí
            return 'No se encontraron las palabras clave en el archivo.';
        }

        // A partir de la fila donde encontramos las palabras clave, tomar los datos (empezando después del encabezado)
        $datos = [];
        for ($rowIndex = $startRowIndex + 1; $rowIndex < count($collection); $rowIndex++) { // Aquí se suma 1 para empezar después del encabezado
            $row = $collection[$rowIndex];
            $rowData = [];
            $hasData = false; // Variable para verificar si la fila tiene datos válidos

            // Recoger los datos de las columnas encontradas
            foreach ($columnIndexes as $keyword => $columnIndex) {
                // Tomar los datos de la fila actual a partir de las columnas encontradas
                $rowData[$keyword] = $row[$columnIndex];

                // Verificar si al menos uno de los campos clave tiene un valor no nulo
                if (!empty($row[$columnIndex])) {
                    $hasData = true;
                }
            }

            // Verificar si el valor de "N° OP" no es null ni vacío
            if (!empty($row[$columnIndexes['N° OP']])) {
                // Solo agregar la fila si tiene datos válidos y el "N° OP" no es null
                if ($hasData) {
                    $datos[] = $rowData;
                }
            }
        }

        // Ahora $datos contiene todos los datos organizados por palabra clave
        $jsonDatos = json_encode($datos);
        session(['datos_importados' => $jsonDatos]);
    }
}
