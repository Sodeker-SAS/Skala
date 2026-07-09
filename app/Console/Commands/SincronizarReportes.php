<?php

namespace App\Console\Commands;

use App\Services\Reportes\SincronizadorReportes;
use Illuminate\Console\Command;

/**
 * Sincroniza las tablas físicas que reemplazan las vistas pesadas de reportes.
 *
 * Uso:
 *   php artisan reportes:sincronizar                 (incremental)
 *   php artisan reportes:sincronizar --full          (carga completa + purga)
 *   php artisan reportes:sincronizar --only=corte,pintura
 *   php artisan reportes:sincronizar --since="2026-07-08 08:00:00"
 *   php artisan reportes:sincronizar --dry-run
 */
class SincronizarReportes extends Command
{
    protected $signature = 'reportes:sincronizar
                            {--full : Recalcula todos los reportes y purga registros huérfanos}
                            {--only= : Claves de reportes separadas por coma (ej. corte,pintura)}
                            {--since= : Fecha inicial forzada para la detección incremental}
                            {--dry-run : Calcula y muestra métricas sin escribir en las tablas}';

    protected $description = 'Sincroniza las tablas físicas de reportes (reemplazo de las vistas vw_*) de forma incremental o completa.';

    public function handle(SincronizadorReportes $sincronizador): int
    {
        ini_set('memory_limit', '-1');
        set_time_limit(0);

        $solo = array_values(array_filter(array_map('trim', explode(',', (string) $this->option('only')))));

        $clavesValidas = array_map(fn ($r) => $r->clave(), SincronizadorReportes::reportes());
        $desconocidas  = array_diff($solo, $clavesValidas);
        if (!empty($desconocidas)) {
            $this->error('Reportes desconocidos: ' . implode(', ', $desconocidas));
            $this->line('Disponibles: ' . implode(', ', $clavesValidas));

            return self::INVALID;
        }

        $this->info('➡️  Iniciando sincronización de reportes...');

        $resultado = $sincronizador->ejecutar(
            full: (bool) $this->option('full'),
            solo: $solo,
            since: $this->option('since') ?: null,
            dryRun: (bool) $this->option('dry-run'),
            log: fn (string $mensaje) => $this->line($mensaje)
        );

        if (!empty($resultado['bloqueado'])) {
            return self::SUCCESS; // otra ejecución en curso: no es un error
        }

        if ($resultado['fallidos'] > 0) {
            $this->error("❌ Sincronización terminada con {$resultado['fallidos']} reporte(s) fallido(s). Revise los logs.");

            return self::FAILURE;
        }

        $this->info('✅ Sincronización de reportes completada.');

        return self::SUCCESS;
    }
}
