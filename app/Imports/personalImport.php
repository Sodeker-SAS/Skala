<?php

namespace App\Imports;

use Illuminate\Support\Facades\Auth;
use App\Models\personales;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
//ToCollection, WithChunkReading
class personalImport implements ToCollection
{
    /**
    * @param Collection $collection
    */

    public function collection(Collection $collection)
    {
        $datos = [];
        $errores = [];
        $filasRepetidas = [];
        $idUsuarioCrea = Auth::user()->id;
        $fecha = date('Y-m-d');
        $jsonDatos = [];
        foreach ($collection as $index => $row) {
            // Ignoramos el encabezado (asumimos que está en la primera fila: $index == 0)
            if ($index == 0) {
                continue; // Saltamos a la siguiente iteración para evitar procesar la fila del encabezado
            }
             // Validamos que las columnas obligatorias no estén vacías
            // if (empty($row[0]) && !empty($row[1])|| empty($row[1]) && !empty($row[0])) {
            //     $errores[] = "Fila " . ($index + 1) . ": faltan datos obligatorios.";
            //     continue; // Saltamos esta fila
            // }
            // Validamos que las columnas obligatorias no estén vacías
            // if ((empty($row[0]) && !empty($row[1])) || (empty($row[1]) && !empty($row[0]))) {
            //     // Ingresar la fila si uno está vacío y el otro tiene datos
            //     // Puedes añadir aquí el código para procesar la fila
            //     $errores[] = "Fila " . ($index + 1) . ": faltan datos obligatorios.";
            //     continue; // Saltamos esta fila
            // } else {
            // }
            // Verificamos si la identificación ya existe
            $identificacion = $row[0];
            $existe = personales::where('identificacion', $identificacion)->exists();

            if ($existe) {
                // Si la identificación ya existe, agregamos un error y no procesamos la fila
                $filasRepetidas[] = $index + 1; // Guardamos el número de la fila (con +1 para no tener índice 0)
                continue; // No procesamos esta fila si ya existe
            }
            // Aseguramos que la fila tenga contenido en las columnas necesarias antes de agregarla
            // if (isset($row[0]) && isset($row[1])) {
                    $datos[] = [
                        'identificacion' => $row[0] ?? null , // identificacion
                        'nombre' => $row[1] ?? null, // nombre
                        'tipo' => (isset($row[2]) && preg_match('/^(si|sí)$/iu', trim($row[2]))) ? 1 : 0,    // contratista
                    ];
                // }
            }
            if (count($filasRepetidas) > 0) {
                foreach ($filasRepetidas as $fila) {
                    $errores[] = "La fila $fila no se agregó porque la identificación ya existe en el sistema.";
                }
            }

            if (!empty($datos)) {
                $jsonDatos = json_encode($datos);
            }

            // Para uso posterior, puedes almacenar esto en una variable de sesión o devolverlo
            session([
                'datos_importados' => $jsonDatos,
                'errores_importacion' => json_encode($errores)
            ]);
            // O simplemente devolver el JSON como respuesta
            // return response()->json($datos); // Esto devuelve el array como JSON
        }
    }
