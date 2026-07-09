<?php

namespace App\Providers;

use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->bootSqlDebug();
    }

    /**
     * Instrumentación temporal de SQL para diagnosticar N+1 y consultas lentas.
     *
     * Inerte salvo que SQL_DEBUG=true. Ver config/sql_debug.php.
     *
     * Los bindings NO se registran: correría en producción y expondría datos
     * de clientes en texto plano en disco.
     */
    private function bootSqlDebug(): void
    {
        if (! config('sql_debug.enabled') || $this->app->runningInConsole()) {
            return;
        }

        $slowThresholdMs = (float) config('sql_debug.threshold_ms');
        $countThreshold = (int) config('sql_debug.count_threshold');

        $queryCount = 0;
        $totalTimeMs = 0.0;

        DB::listen(function (QueryExecuted $query) use ($slowThresholdMs, &$queryCount, &$totalTimeMs) {
            $queryCount++;
            $totalTimeMs += $query->time;

            if ($query->time < $slowThresholdMs) {
                return;
            }

            Log::channel('sql_debug')->info('slow_query', [
                'time_ms' => $query->time,
                'sql' => $query->sql,
                'connection' => $query->connectionName,
            ] + $this->sqlDebugRequestContext());
        });

        $this->app->terminating(function () use ($countThreshold, &$queryCount, &$totalTimeMs) {
            if ($queryCount < $countThreshold) {
                return;
            }

            Log::channel('sql_debug')->warning('query_count_exceeded', [
                'query_count' => $queryCount,
                'total_time_ms' => round($totalTimeMs, 2),
            ] + $this->sqlDebugRequestContext());
        });
    }

    /**
     * Identifica la pantalla que originó las consultas. Sin tocar la base de datos.
     */
    private function sqlDebugRequestContext(): array
    {
        $request = $this->app->bound('request') ? $this->app->make('request') : null;

        if (! $request instanceof Request) {
            return ['url' => null, 'method' => null, 'route' => null];
        }

        $route = $request->route();

        return [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'route' => $route ? ($route->getName() ?: $route->uri()) : null,
        ];
    }
}
