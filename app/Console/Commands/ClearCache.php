<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clear-cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Limpia la caché de rutas, configuración y archivos temporales';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->call('optimize:clear'); // Limpia el caché de optimización
        $this->call('route:clear');    // Limpia el caché de rutas
        $this->call('config:clear');   // Limpia el caché de configuración
        $this->call('cache:clear');    // Limpia el caché general
        $this->call('config:cache');   // Vuelve a crear el caché de configuración

        $this->info('¡La caché se ha limpiado correctamente!');
        return 0; // 0 indica que el comando se ejecutó correctamente
    }
}
