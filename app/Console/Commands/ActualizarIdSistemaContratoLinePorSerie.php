<?php

namespace App\Console\Commands;

use App\Services\SistemaContratoLineResolver;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

date_default_timezone_set('America/Bogota');

class ActualizarIdSistemaContratoLinePorSerie extends Command
{
    protected $signature = 'contratos-lines:sync-sistema-serie
                            {--contrato= : Filtrar por idContrato}
                            {--chunk=500 : Tamaño del lote}
                            {--only-empty : Solo filas con id_sistema_contrato_line nulo}
                            {--all-estados : Incluir ítems con estado distinto de 1}
                            {--dry-run : Mostrar conteos sin escribir en BD}';

    protected $description = 'Recalcula id_sistema_contrato_line desde campo4 (serie CSV) usando prioridades de sistemas_contratos_lines';

    public function handle(): int
    {
        SistemaContratoLineResolver::limpiarCacheCatalogo();

        $chunk = max(1, (int) $this->option('chunk'));
        $dry = (bool) $this->option('dry-run');

        $q = DB::table('contratos_lines')
            ->select(['id', 'campo4', 'id_sistema_contrato_line'])
            ->whereNotNull('campo4')
            ->where('campo4', '!=', '');

        if (!$this->option('all-estados')) {
            $q->where('estado', 1);
        }

        if ($this->option('only-empty')) {
            $q->whereNull('id_sistema_contrato_line');
        }

        if ($this->option('contrato')) {
            $q->where('idContrato', (int) $this->option('contrato'));
        }

        $total = (clone $q)->count();
        $this->info("Ítems a procesar: {$total}");

        if ($total === 0) {
            return self::SUCCESS;
        }

        if ($dry) {
            $this->warn('Modo dry-run: no se aplican cambios.');
            $distintos = 0;
            $q->orderBy('id')->chunkById($chunk, function ($rows) use (&$distintos) {
                foreach ($rows as $row) {
                    $nuevo = SistemaContratoLineResolver::resolveIdDesdeSerie((string) $row->campo4);
                    $anterior = $row->id_sistema_contrato_line !== null ? (int) $row->id_sistema_contrato_line : null;
                    if ($anterior !== $nuevo) {
                        $distintos++;
                    }
                }
            }, 'id');
            $this->info("Filas que cambiarían de id_sistema_contrato_line: {$distintos}.");

            return self::SUCCESS;
        }

        $actualizados = 0;
        $cambiados = 0;
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $q->orderBy('id')->chunkById($chunk, function ($rows) use (&$actualizados, &$cambiados, $bar) {
            foreach ($rows as $row) {
                $nuevo = SistemaContratoLineResolver::resolveIdDesdeSerie((string) $row->campo4);
                $anterior = $row->id_sistema_contrato_line !== null ? (int) $row->id_sistema_contrato_line : null;

                DB::table('contratos_lines')
                    ->where('id', $row->id)
                    ->update([
                        'id_sistema_contrato_line' => $nuevo,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                $actualizados++;
                if ($anterior !== $nuevo) {
                    $cambiados++;
                }
                $bar->advance();
            }
        }, 'id');

        $bar->finish();
        $this->newLine(2);
        $this->info("Filas tocadas: {$actualizados}. Valor distinto al anterior: {$cambiados}.");

        return self::SUCCESS;
    }
}
