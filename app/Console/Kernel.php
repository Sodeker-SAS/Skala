<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Mail;

class Kernel extends ConsoleKernel {
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule) {
        $schedule->command('getMailUps:create')->everySixHours();
        // $schedule->command('email:daily')->dailyAt('15:59');
        $schedule->command('envioArchivosNas')->everyTwoMinutes();
        $schedule->command('sync:materiales')
            ->everyTenMinutes()
            ->between('6:00', '22:00')
            ->timezone('America/Bogota'); // Especifica la zona horaria de Colombia
        $schedule->command('app:enviar-reporte-personas-obra')
            ->dailyAt('16:30')
            ->timezone('America/Bogota');
        $schedule->command('app:cerrar-asistencias-diarias')
            ->dailyAt('23:59')
            ->timezone('America/Bogota');

        // Reportes (tablas físicas que reemplazan las vistas vw_*):
        // incremental cada 5 minutos (ventana de detección de 10 min con
        // solapamiento de 5). withoutOverlapping + lock interno evitan
        // ejecuciones simultáneas.
        $schedule->command('reportes:sincronizar')
            ->everyFiveMinutes()
            ->withoutOverlapping(30)
            ->timezone('America/Bogota');

        // Full diario: refresca el campo dinámico `dias`, los cambios en
        // tablas sin updated_at (obras, municipios, lineas, radicaciones_items)
        // y purga registros de origenes eliminados físicamente.
        $schedule->command('reportes:sincronizar --full')
            ->dailyAt('01:15')
            ->withoutOverlapping(180)
            ->timezone('America/Bogota');

    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands() {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
