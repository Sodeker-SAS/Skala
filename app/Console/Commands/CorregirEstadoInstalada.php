<?php

namespace App\Console\Commands;

use App\Services\Piezas\InstalacionPiezaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Pasa a «instalada» (2) las piezas que quedaron en «en proceso» (1) con el
 * 100 % de instalación.
 *
 * Versiones anteriores de SkalaApp enviaban estado_instalacion = 1 al terminar
 * la pieza, cuando Skala espera 2. Cada fila corregida deja una entrada en su
 * historial con la acción «correccion_estado». No toca el porcentaje, los
 * procesos ni la fecha de instalación.
 *
 * Correrlo solo cuando los instaladores ya tengan la versión de la app que
 * envía 2: la anterior seguiría guardando 1 al llegar al 100 %.
 *
 * Por defecto solo cuenta (no escribe). Para guardar hay que pasar --aplicar.
 *
 * Uso:
 *   php artisan instalacion:corregir-estado-instalada
 *   php artisan instalacion:corregir-estado-instalada --aplicar
 */
class CorregirEstadoInstalada extends Command
{
    protected $signature = 'instalacion:corregir-estado-instalada
                            {--aplicar : Guarda el cambio; sin esta opción solo muestra cuántas piezas se corregirían}';

    protected $description = 'Pasa a instalada (2) las piezas guardadas en proceso (1) con el 100 % de instalación.';

    public function handle(): int
    {
        $aplicar = (bool) $this->option('aplicar');

        $porCorregir = $this->consulta()->count();

        $this->line("Piezas en proceso (1) con 100 %: {$porCorregir}");

        if (! $aplicar) {
            $this->info('Simulación: no se escribió nada. Use --aplicar para guardar.');

            return self::SUCCESS;
        }

        if ($porCorregir === 0) {
            $this->info('No hay nada que corregir.');

            return self::SUCCESS;
        }

        $fecha = now();
        $corregidas = 0;

        DB::transaction(function () use ($fecha, &$corregidas) {
            $this->consulta()
                ->select('id', 'historial')
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->each(function ($pieza) use ($fecha, &$corregidas) {
                    $historial = json_decode((string) ($pieza->historial ?? ''), true) ?: [];
                    $historial[] = [
                        'fecha' => $fecha->toIso8601String(),
                        'id_usuario' => null,
                        'usuario' => null,
                        'accion' => 'correccion_estado',
                        'cambios' => [
                            'estado_instalacion' => [
                                'anterior' => InstalacionPiezaService::INSTALACION_EN_PROCESO,
                                'nuevo' => InstalacionPiezaService::INSTALACION_INSTALADA,
                            ],
                        ],
                    ];

                    $corregidas += DB::table('ordenes_produccion_piezas')
                        ->where('id', $pieza->id)
                        ->where('estado_instalacion', InstalacionPiezaService::INSTALACION_EN_PROCESO)
                        ->update([
                            'estado_instalacion' => InstalacionPiezaService::INSTALACION_INSTALADA,
                            'historial' => json_encode($historial, JSON_UNESCAPED_UNICODE),
                            'updated_at' => $fecha,
                        ]);
                });
        });

        $this->info("Piezas corregidas: {$corregidas}");

        return self::SUCCESS;
    }

    private function consulta()
    {
        return DB::table('ordenes_produccion_piezas')
            ->where('estado_instalacion', InstalacionPiezaService::INSTALACION_EN_PROCESO)
            ->where('porcentaje_instalacion', '>=', 100);
    }
}
