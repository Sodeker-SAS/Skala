<?php

namespace App\Console\Commands;

use App\Models\control_ensamble;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Crea el control de ensamble de los radicados que tienen órdenes en Ensamble (actividad 4)
 * pero no aparecen en Control Ensamble.
 *
 * Pasaba cuando la orden se llevaba a Ensamble desde Base Órdenes de Producción sin pasar
 * por corte ni troquelado: el control solo se creaba al finalizar troquelado.
 *
 * Uso:
 *   php artisan control-ensamble:crear-faltantes --dry-run
 *   php artisan control-ensamble:crear-faltantes
 */
class CrearControlEnsambleFaltante extends Command
{
    protected $signature = 'control-ensamble:crear-faltantes
                            {--dry-run : Muestra los radicados afectados sin escribir en la base}';

    protected $description = 'Crea el control de ensamble de los radicados con órdenes en Ensamble que no lo tienen.';

    public function handle(): int
    {
        $simulacion = (bool) $this->option('dry-run');

        $radicados = DB::table('ordenes_produccion_radicados as op')
            ->join('radicaciones as r', 'r.id', '=', 'op.id_radicado')
            ->whereNotNull('op.orden_produccion')
            ->where('op.actividad', 4)
            ->where('r.estado', '!=', 6)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('control_ensamble as ce')
                    ->whereColumn('ce.id_radicado', 'op.id_radicado');
            })
            ->select('op.id_radicado', 'r.consecutivo', DB::raw('COUNT(*) as ordenes'))
            ->groupBy('op.id_radicado', 'r.consecutivo')
            ->orderBy('r.consecutivo')
            ->get();

        foreach ($radicados as $radicado) {
            $this->line("Radicado {$radicado->consecutivo}: {$radicado->ordenes} orden(es) en Ensamble");
            if (!$simulacion) {
                control_ensamble::asegurarParaRadicado($radicado->id_radicado);
            }
        }

        if ($simulacion) {
            $this->info("Se crearían: {$radicados->count()} (dry-run, no se escribió nada)");

            return self::SUCCESS;
        }

        $this->info("Creados: {$radicados->count()}");

        return self::SUCCESS;
    }
}
