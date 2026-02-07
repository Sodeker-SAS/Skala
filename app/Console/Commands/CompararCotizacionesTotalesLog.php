<?php

namespace App\Console\Commands;

use App\Http\Controllers\CotizacionesController;
use App\Models\cotizaciones as Cotizacion;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CompararCotizacionesTotalesLog extends Command
{
    protected $signature = 'cotizaciones:comparar-totales-log
                            {--estado= : Filtrar por estado (ej: 3 para aprobadas). Sin valor = todas}
                            {--tolerancia=0.01 : Tolerancia numérica para considerar diferencia}
                            {--user=1 : ID de usuario para ejecutar la comparación (necesario para el recálculo interno)}';

    protected $description = 'Recorre cotizaciones una a una, compara totales con recálculo y escribe en log id, codigo y diferencia_total (sin saturar)';

    public function handle(CotizacionesController $controller): int
    {
        $estado = $this->option('estado');
        $tolerancia = (float) $this->option('tolerancia');
        $userId = (int) $this->option('user');

        $user = User::find($userId);
        if (! $user) {
            $this->error("Usuario con id {$userId} no encontrado.");
            return 1;
        }
        Auth::login($user);

        $query = Cotizacion::query()->orderBy('id');
        if ($estado !== null && $estado !== '') {
            $query->where('estado', (int) $estado);
        }

        $total = $query->count();
        $this->info("Cotizaciones a procesar: {$total}");
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $procesadas = 0;
        $conDiferencia = 0;

        $query->select('id', 'codigo')->cursor()->each(function ($cotizacion) use ($controller, $tolerancia, &$bar, &$procesadas, &$conDiferencia) {
            $procesadas++;
            $bar->advance();

            try {
                $resultado = $controller->CompararItemsYTotalCotizacionConBaseDatos($cotizacion->id, $tolerancia);
            } catch (\Throwable $e) {
                Log::warning('CompararCotizacionesTotalesLog: error en cotización', [
                    'id' => $cotizacion->id,
                    'codigo' => $cotizacion->codigo ?? null,
                    'error' => $e->getMessage(),
                ]);
                return;
            }

            if (isset($resultado['coinciden']) && $resultado['coinciden'] === false) {
                $conDiferencia++;
                $diferenciaTotal = $resultado['diferencia_total'] ?? null;
                Log::info('Comparación cotización: diferencia detectada', [
                    'id' => $cotizacion->id,
                    'codigo' => $cotizacion->codigo ?? null,
                    'diferencia_total' => $diferenciaTotal,
                ]);
            }
        });

        $bar->finish();
        $this->newLine();
        $this->info("Procesadas: {$procesadas}. Con diferencia: {$conDiferencia}. Revisar storage/logs/laravel.log");

        return 0;
    }
}
