<?php

namespace App\Console\Commands;

use App\Services\Reportes\SincronizadorReportes;
use Illuminate\Console\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\TableSeparator;
use Symfony\Component\Console\Helper\TableStyle;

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

        $modo   = $this->option('full') ? 'full' : 'incremental';
        $ambito = $solo ? implode(', ', $solo) : 'todos';
        $dryRun = (bool) $this->option('dry-run');
        $total  = $solo ? count($solo) : count($clavesValidas);

        $this->newLine();
        $this->line('  <options=bold>⟳  Sincronización de reportes</>');
        $this->line(sprintf(
            '     modo: <comment>%s</comment>    reportes: <comment>%s</comment>%s',
            $modo,
            $ambito,
            $dryRun ? '    <comment>dry-run</comment>' : ''
        ));
        $this->newLine();

        // La barra solo se dibuja en terminal interactiva; en ejecuciones
        // agendadas (sin TTY) se conserva únicamente el checklist en texto plano.
        $decorado = $this->output->isDecorated();
        $barra    = null;

        // Imprime el checklist/errores por encima de la barra sin romper su dibujo.
        $log = function (string $mensaje) use (&$barra) {
            if ($barra !== null) {
                $barra->clear();
                $this->line($mensaje);
                $barra->display();
            } else {
                $this->line($mensaje);
            }
        };

        // Ciclo de vida por reporte: arranca la barra al primer reporte, muestra
        // el que se está procesando y avanza al terminar cada uno.
        $progreso = function (string $clave, string $fase) use (&$barra, $decorado, $total) {
            if (!$decorado) {
                return;
            }
            if ($fase === 'inicio') {
                if ($barra === null) {
                    $barra = $this->crearBarra($total);
                    $barra->start();
                }
                $barra->setMessage($clave, 'reporte');
                $barra->display();
            } elseif ($barra !== null) {
                $barra->advance();
            }
        };

        $inicio    = microtime(true);
        $resultado = $sincronizador->ejecutar(
            full: (bool) $this->option('full'),
            solo: $solo,
            since: $this->option('since') ?: null,
            dryRun: $dryRun,
            log: $log,
            progreso: $progreso,
        );

        if ($barra !== null) {
            $barra->finish();
            $this->newLine();
        }

        if (!empty($resultado['bloqueado'])) {
            return self::SUCCESS; // otra ejecución en curso: no es un error
        }

        $this->newLine();
        $this->renderResumen($resultado['resultados'] ?? []);
        $this->newLine();

        $totalMs = (int) round((microtime(true) - $inicio) * 1000);

        if ($resultado['fallidos'] > 0) {
            $this->line(sprintf(
                '  <error> ✗ </error>  Finalizado con <options=bold>%d</> reporte(s) con error en %s. Revise los logs.',
                $resultado['fallidos'],
                $this->formatoDuracion($totalMs)
            ));

            return self::FAILURE;
        }

        $this->line(sprintf(
            '  <info> ✓ </info>  Sincronización completada en %s.',
            $this->formatoDuracion($totalMs)
        ));

        return self::SUCCESS;
    }

    /** Construye una barra de progreso elegante (una línea de barra + una de detalle). */
    private function crearBarra(int $total): ProgressBar
    {
        $barra = new ProgressBar($this->output, $total);
        $barra->setBarCharacter('<fg=green>━</>');
        $barra->setProgressCharacter('<fg=green>╺</>');
        $barra->setEmptyBarCharacter('<fg=gray>━</>');
        $barra->setBarWidth(32);
        $barra->setFormat(
            "  %bar%  <fg=cyan;options=bold>%percent:3s%%</>\n"
            . "  <fg=gray>%current%/%max%</>  procesando <options=bold>%reporte%</>  <fg=gray>· %elapsed%</>"
        );
        $barra->setMessage('—', 'reporte');

        return $barra;
    }

    /**
     * Renderiza la tabla resumen con una fila por reporte y el total agregado.
     *
     * @param array<string,array<string,mixed>> $resultados
     */
    private function renderResumen(array $resultados): void
    {
        if (empty($resultados)) {
            $this->line('  <comment>Sin reportes para mostrar.</comment>');

            return;
        }

        $table = new Table($this->output);
        $table->setHeaders(['Reporte', 'Modo', 'Alcance', 'Creados', 'Actualizados', 'Sin cambios', 'Eliminados', 'Tiempo']);

        // Alinea a la derecha las columnas numéricas para una lectura más limpia.
        $derecha = (new TableStyle())->setPadType(STR_PAD_LEFT);
        foreach ([2, 3, 4, 5, 6, 7] as $columna) {
            $table->setColumnStyle($columna, $derecha);
        }

        $total = ['alcance' => 0, 'creados' => 0, 'actualizados' => 0, 'sin_cambios' => 0, 'eliminados' => 0, 'ms' => 0];

        foreach ($resultados as $clave => $r) {
            if (($r['estado'] ?? null) === 'fallido') {
                $table->addRow(["<error>✗</error> {$clave}", $r['modo'] ?? '—', '—', '—', '—', '—', '—', '—']);
                continue;
            }

            $total['alcance']      += $r['alcances_detectados'];
            $total['creados']      += $r['creados'];
            $total['actualizados'] += $r['actualizados'];
            $total['sin_cambios']  += $r['sin_cambios'];
            $total['eliminados']   += $r['eliminados'];
            $total['ms']           += $r['duracion_ms'];

            $table->addRow([
                "<info>✓</info> {$clave}",
                $r['modo'],
                number_format($r['alcances_detectados']),
                number_format($r['creados']),
                number_format($r['actualizados']),
                number_format($r['sin_cambios']),
                number_format($r['eliminados']),
                $this->formatoDuracion($r['duracion_ms']),
            ]);
        }

        if (count($resultados) > 1) {
            $table->addRow(new TableSeparator());
            $table->addRow([
                '<options=bold>TOTAL</>',
                '',
                '<options=bold>' . number_format($total['alcance']) . '</>',
                '<options=bold>' . number_format($total['creados']) . '</>',
                '<options=bold>' . number_format($total['actualizados']) . '</>',
                '<options=bold>' . number_format($total['sin_cambios']) . '</>',
                '<options=bold>' . number_format($total['eliminados']) . '</>',
                '<options=bold>' . $this->formatoDuracion($total['ms']) . '</>',
            ]);
        }

        $table->render();
    }

    /** Convierte milisegundos a un texto legible (ms, s o m s). */
    private function formatoDuracion(int $ms): string
    {
        if ($ms < 1000) {
            return "{$ms} ms";
        }

        $segundos = $ms / 1000;
        if ($segundos < 60) {
            return number_format($segundos, 2) . ' s';
        }

        $minutos  = intdiv((int) $segundos, 60);
        $restante = $segundos - ($minutos * 60);

        return sprintf('%dm %04.1fs', $minutos, $restante);
    }
}
