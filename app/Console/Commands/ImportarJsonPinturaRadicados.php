<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportarJsonPinturaRadicados extends Command {
    protected $signature = 'importar:json-pintura-radicados';
    protected $description = 'Importar datos desde un archivo JSON y alimentar la base de datos';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Ruta al archivo JSON
        $jsonFilePath = public_path('imports/excel-import-base-op-2025.json');

        // Verificar si el archivo existe
        if (!file_exists($jsonFilePath)) {
            $this->error('El archivo JSON no existe en la ruta especificada.');
            return;
        }

        // Leer y decodificar el archivo JSON
        $jsonContent = file_get_contents($jsonFilePath);
        $jsonArray = json_decode($jsonContent, true);

        if ($jsonArray === null) {
            $this->error('Error al decodificar el archivo JSON.');
            return;
        }

        // Procesar el JSON
        $this->info('Procesando los datos del archivo JSON...');

        // Agrupar los registros por 'RAD.' y sumar 'CANT.PINTURA'
        $agrupados = [];
        foreach ($jsonArray as $key => $item) {
            // Verificar que las claves necesarias existan
            if (!isset($item['RAD.'], $item['CANT.PINTURA'], $item['ACTIVIDAD'])) {
                $this->error("Registro omitido en posición {$key}: faltan claves necesarias.");
                continue; // Ignorar este registro
            }

            $rad = $item['RAD.'];
            if (!isset($agrupados[$rad])) {
                $agrupados[$rad] = [
                    'RAD.' => $rad,
                    'CANT.PINTURA' => 0,
                    'ACTIVIDAD' => $item['ACTIVIDAD'] // Asumimos que la actividad es la misma para todos los radicados iguales
                ];
            }

            // Sumar el valor de CANT.PINTURA
            $agrupados[$rad]['CANT.PINTURA'] += $item['CANT.PINTURA'];
        }

        // Procesar los datos agrupados en lotes de 500
        foreach (array_chunk($agrupados, 500) as $batch) {
            DB::transaction(function () use ($batch) {
                foreach ($batch as $item) {
                    // Buscar el radicado por consecutivo directamente sin relaciones
                    $radicacion = DB::table('radicaciones')->where('consecutivo', 'like', "%{$item['RAD.']}%")->first();
                    $fechaCrea = date("Y-m-d H:i:s");

                    if ($radicacion) {
                        // Insertar en radicaciones_pintura
                        DB::table('radicaciones_pintura')->insert([
                            'id_radicado' => $radicacion->id,
                            'cantidad_barras' => $item['CANT.PINTURA'],
                            'cantidad_terminada' => $item['CANT.PINTURA'],
                            'saldo' => 0,
                            'import' => 1,
                            'estado' => $item['ACTIVIDAD'] != 'PINTURA' ? 2 : 1,
                            'created_at' => $fechaCrea,
                            'updated_at' => $fechaCrea,
                            'id_usuario_crea' => 2,
                            'id_usuario_modifica' => 2,
                        ]);
                    }
                }
            });

            // Informar que el lote ha sido procesado
            $this->info('Lote encabezado procesado correctamente.');
        }

        foreach (array_chunk($jsonArray, 500) as $batch) {
            DB::transaction(function () use ($batch) {
                foreach ($batch as $item) {
                    // Verificar que las claves necesarias existan
                    if (!isset($item['RAD.'], $item['CANT.PINTURA'], $item['FECHAINICIOPLANTA'], $item['FECHAFINALPINTURA'])) {
                        $this->error("Registro omitido: faltan claves necesarias en detalles.");
                        continue; // Ignorar este registro
                    }

                    // Buscar el radicado por consecutivo directamente sin relaciones
                    $radicacion = DB::table('radicaciones')->where('consecutivo', 'like', "%{$item['RAD.']}%")->first();
                    
                    // Verificar si se encontró el radicado
                    if (!$radicacion) {
                        $this->error("Radicado no encontrado para el consecutivo: {$item['RAD.']}");
                        continue; // Saltar a la siguiente iteración si no se encuentra el radicado
                    }
        
                    // Buscar el radicado de pintura
                    $radicado_pintura = DB::table('radicaciones_pintura')->where('id_radicado', $radicacion->id)->first();
        
                    if (!$radicado_pintura) {
                        $this->error("No se encontró un radicado de pintura para el radicado con consecutivo: {$item['RAD.']}");
                        continue; // Saltar a la siguiente iteración si no se encuentra el radicado de pintura
                    }
        
                    // Depurar para asegurar que radicado_pintura existe y tiene un id
                    if ($radicado_pintura && $radicado_pintura->id && $item['CANT.PINTURA'] > 0) {
                        $fechaCrea = date("Y-m-d H:i:s");
        
                        // Insertar en radicaciones_pintura_detalles
                        DB::table('radicaciones_pintura_detalles')->insert([
                            'id_radicado_pintura' => $radicado_pintura->id,
                            'fecha_inicio' => $item['FECHAINICIOPLANTA'],
                            'fecha_fin' => $item['FECHAFINALPINTURA'],
                            'cantidad' => $item['CANT.PINTURA'],
                            'observaciones' => $item['OBSERVACIONESPINTURA'] ?? NULL,
                            'estado' => 1,
                            'created_at' => $fechaCrea,
                            'updated_at' => $fechaCrea,
                            'id_usuario_crea' => 2,
                            'id_usuario_modifica' => 2,
                        ]);
                    }
                }
            });
        
            // Informar que el lote ha sido procesado
            $this->info('Lote detalles procesado correctamente.');
        }
        
    }
}
