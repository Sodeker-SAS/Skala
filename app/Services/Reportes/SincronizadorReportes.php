<?php

namespace App\Services\Reportes;

use App\Services\Reportes\Sincronizadores\ReporteBaseOrdenesProduccion;
use App\Services\Reportes\Sincronizadores\ReporteContratos;
use App\Services\Reportes\Sincronizadores\ReporteM2PendientesProgramarIngenieria;
use App\Services\Reportes\Sincronizadores\ReporteOrdenesProduccionCorte;
use App\Services\Reportes\Sincronizadores\ReporteOrdenesProduccionEnsamble;
use App\Services\Reportes\Sincronizadores\ReporteOrdenesProduccionNovedades;
use App\Services\Reportes\Sincronizadores\ReporteOrdenesProduccionPintura;
use App\Services\Reportes\Sincronizadores\ReporteOrdenesProduccionTroquelado;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Orquesta la sincronización de todas las tablas físicas de reportes.
 *
 * Estrategia incremental: cada reporte guarda en reporte_sincronizaciones un
 * cursor (ultima_sincronizacion = NOW() de MySQL capturado al iniciar) que solo
 * avanza cuando el reporte termina sin errores. La ventana efectiva es
 * cursor - VENTANA_SOLAPAMIENTO_MINUTOS, de modo que retrasos del scheduler,
 * transacciones largas o fallos no pierdan cambios: reprocesar es idempotente.
 *
 * Un lock de cache impide dos ejecuciones simultáneas (incremental y full
 * comparten el mismo lock).
 */
class SincronizadorReportes
{
    public const LOCK = 'reportes-sincronizar';
    public const LOCK_TTL_SEGUNDOS = 3600;

    /** Minutos que se retrocede el cursor para absorber retrasos y solapamientos. */
    public const VENTANA_SOLAPAMIENTO_MINUTOS = 5;

    /** @var class-string<ReporteSincronizador>[] */
    public const REPORTES = [
        ReporteBaseOrdenesProduccion::class,
        ReporteContratos::class,
        ReporteM2PendientesProgramarIngenieria::class,
        ReporteOrdenesProduccionCorte::class,
        ReporteOrdenesProduccionEnsamble::class,
        ReporteOrdenesProduccionNovedades::class,
        ReporteOrdenesProduccionPintura::class,
        ReporteOrdenesProduccionTroquelado::class,
    ];

    /** @return ReporteSincronizador[] */
    public static function reportes(): array
    {
        return array_map(fn ($clase) => new $clase(), self::REPORTES);
    }

    /**
     * Ejecuta la sincronización.
     *
     * @param bool        $full     recalcular todo y purgar huérfanos
     * @param string[]    $solo     claves de reportes a procesar (vacío = todos)
     * @param string|null $since    fecha inicial forzada para el incremental
     * @param bool        $dryRun   calcular y reportar sin escribir
     * @param callable|null $log     callback de salida (ej. consola)
     * @param callable|null $progreso callback de ciclo de vida por reporte:
     *                                fn(string $clave, 'inicio'|'fin')
     *
     * @return array{bloqueado?:bool, resultados?:array, fallidos?:int}
     */
    public function ejecutar(
        bool $full = false,
        array $solo = [],
        ?string $since = null,
        bool $dryRun = false,
        ?callable $log = null,
        ?callable $progreso = null
    ): array {
        $log      ??= fn () => null;
        $progreso ??= fn () => null;

        $lock = Cache::lock(self::LOCK, self::LOCK_TTL_SEGUNDOS);
        if (!$lock->get()) {
            Log::warning('reportes:sincronizar omitido: ya hay una ejecución en curso.');
            $log('⏭️  Ya hay una sincronización en curso; ejecución omitida.');

            return ['bloqueado' => true];
        }

        try {
            $resultados = [];
            $fallidos   = 0;

            foreach (self::reportes() as $reporte) {
                if (!empty($solo) && !in_array($reporte->clave(), $solo, true)) {
                    continue;
                }
                $progreso($reporte->clave(), 'inicio');
                $resultado = $this->ejecutarReporte($reporte, $full, $since, $dryRun, $log);
                $resultados[$reporte->clave()] = $resultado;
                if ($resultado['estado'] === 'fallido') {
                    $fallidos++;
                }
                $progreso($reporte->clave(), 'fin');
            }

            return ['resultados' => $resultados, 'fallidos' => $fallidos];
        } finally {
            $lock->release();
        }
    }

    private function ejecutarReporte(
        ReporteSincronizador $reporte,
        bool $full,
        ?string $since,
        bool $dryRun,
        callable $log
    ): array {
        $inicio = microtime(true);

        // Marca de agua tomada del reloj de PHP en la zona horaria de la app:
        // es el mismo reloj con el que Laravel escribe los updated_at de las
        // tablas origen (MySQL puede correr en otra zona horaria, ej. UTC).
        $hasta   = now()->format('Y-m-d H:i:s');
        $control = $this->control($reporte->clave());

        // Sin cursor previo no hay incremental confiable: se fuerza carga full.
        $modo  = ($full || ($control->ultima_sincronizacion === null && $since === null)) ? 'full' : 'incremental';
        $desde = null;

        Log::info("reportes:sincronizar [{$reporte->clave()}] inicio", [
            'modo' => $modo, 'dry_run' => $dryRun, 'hasta' => $hasta,
        ]);

        try {
            if ($modo === 'full') {
                $alcance = $reporte->alcanceCompleto();
            } else {
                $desde = $since
                    ? Carbon::parse($since)->format('Y-m-d H:i:s')
                    : Carbon::parse($control->ultima_sincronizacion)
                        ->subMinutes(self::VENTANA_SOLAPAMIENTO_MINUTOS)
                        ->format('Y-m-d H:i:s');
                $alcance = $reporte->detectarAfectados($desde);
            }

            $metricas = $reporte->sincronizar($alcance, $modo === 'full', $dryRun);
            $metricas = array_merge($metricas, [
                'modo'        => $modo,
                'desde'       => $desde,
                'hasta'       => $hasta,
                'duracion_ms' => (int) round((microtime(true) - $inicio) * 1000),
            ]);

            if (!$dryRun) {
                DB::table('reporte_sincronizaciones')->where('id', $control->id)->update([
                    'ultima_sincronizacion' => $hasta,
                    'ultimo_modo'           => $modo,
                    'ultimo_estado'         => 'exitoso',
                    'ultimo_error'          => null,
                    'metricas'              => json_encode($metricas),
                    'iniciado_at'           => date('Y-m-d H:i:s', (int) $inicio),
                    'finalizado_at'         => now()->format('Y-m-d H:i:s'),
                    'updated_at'            => now()->format('Y-m-d H:i:s'),
                ]);
            }

            Log::info("reportes:sincronizar [{$reporte->clave()}] exitoso", $metricas);
            $log(sprintf(
                '  <info>✓</info> %s%s',
                $reporte->clave(),
                $dryRun ? ' <comment>(dry-run)</comment>' : ''
            ));

            return array_merge($metricas, ['estado' => 'exitoso']);
        } catch (Throwable $e) {
            // El cursor NO avanza: la siguiente ejecución retoma los cambios pendientes.
            if (!$dryRun) {
                DB::table('reporte_sincronizaciones')->where('id', $control->id)->update([
                    'ultimo_modo'   => $modo,
                    'ultimo_estado' => 'fallido',
                    'ultimo_error'  => $e->getMessage(),
                    'iniciado_at'   => date('Y-m-d H:i:s', (int) $inicio),
                    'finalizado_at' => now()->format('Y-m-d H:i:s'),
                    'updated_at'    => now()->format('Y-m-d H:i:s'),
                ]);
            }

            Log::error("reportes:sincronizar [{$reporte->clave()}] falló", [
                'modo'  => $modo,
                'desde' => $desde,
                'ids_alcance_muestra' => array_slice($alcance ?? [], 0, 100),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $log("  <error>✗</error> {$reporte->clave()}: {$e->getMessage()}");

            return ['estado' => 'fallido', 'modo' => $modo, 'error' => $e->getMessage()];
        }
    }

    private function control(string $clave): object
    {
        $existente = DB::table('reporte_sincronizaciones')->where('reporte', $clave)->first();
        if ($existente) {
            return $existente;
        }

        $id = DB::table('reporte_sincronizaciones')->insertGetId([
            'reporte'    => $clave,
            'created_at' => now()->format('Y-m-d H:i:s'),
            'updated_at' => now()->format('Y-m-d H:i:s'),
        ]);

        return DB::table('reporte_sincronizaciones')->where('id', $id)->first();
    }
}
