<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ActualizarFactoresPrecio extends Command
{
    protected $signature = 'precios:update-factores {archivo}';
    protected $description = 'Actualiza factor_precio desde un CSV usando id_precio_tipologia, alto y largo';

    public function handle()
    {
        ini_set('memory_limit', '1G');
        $path = $this->argument('archivo');
        
        $this->info("Cargando JSON en memoria...");
        $data = json_decode(file_get_contents(base_path($path)), true);
        
        if (!$data) {
            $this->error("No se pudo leer el JSON.");
            return;
        }

        $this->info("Creando tabla temporal de alto rendimiento...");
        DB::statement("CREATE TEMPORARY TABLE temp_update_factores (
            id_tip INT, 
            alto_val DECIMAL(10,2), 
            largo_val DECIMAL(10,2), 
            factor_val DECIMAL(10,4),
            INDEX idx_lookup (id_tip, alto_val, largo_val)
        )");

        $this->info("Insertando datos en la tabla temporal...");
        $chunks = array_chunk($data, 5000); // Lotes grandes para velocidad
        $bar = $this->output->createProgressBar(count($chunks));

        foreach ($chunks as $chunk) {
            $insertData = [];
            foreach ($chunk as $item) {
                $insertData[] = [
                    'id_tip'     => $item['id_precio_tipologia'],
                    'alto_val'   => $item['alto'],
                    'largo_val'  => $item['largo'],
                    'factor_val' => $item['factor_precio']
                ];
            }
            DB::table('temp_update_factores')->insert($insertData);
            $bar->advance();
        }

        $this->newLine();
        $this->info("Ejecutando actualización masiva indexada...");

        // Esta es la consulta mágica que actualiza 300k registros en segundos
        $afectados = DB::update("
            UPDATE precios_tipologias_lines p
            INNER JOIN temp_update_factores t ON 
                p.id_precio_tipologia = t.id_tip AND 
                p.alto = t.alto_val AND 
                p.largo = t.largo_val
            SET p.factor_precio = t.factor_val, 
                p.updated_at = NOW()
        ");

        $this->info("¡Éxito! Se actualizaron $afectados registros.");
    }
}