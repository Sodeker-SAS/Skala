<?php

namespace App\Console\Commands;

use App\Services\Produccion\CumplimientoSemanalService;
use Illuminate\Console\Command;

class CorteProgramacionSemanal extends Command
{
    protected $signature = 'programacion:corte-semanal';

    protected $description = 'Guarda la actividad en la que quedó cada OP programada al terminar su semana, para medir el cumplimiento de la programación semanal.';

    public function handle(CumplimientoSemanalService $cumplimiento)
    {
        $cortadas = $cumplimiento->cortarSemanasTerminadas();
        $this->info($cortadas > 0 ? "Semanas cortadas: {$cortadas}" : 'No hay semanas terminadas sin corte.');

        return self::SUCCESS;
    }
}
