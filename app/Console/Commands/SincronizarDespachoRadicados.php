<?php

namespace App\Console\Commands;

use App\Services\Radicaciones\EstadoDespachoRadicado;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Pasa a Despachado (11) los radicados En planta (9) que ya tienen todas sus
 * órdenes de producción despachadas, y devuelve a En planta los que están en 11
 * con alguna orden pendiente. Aplica la misma regla que EstadoDespachoRadicado.
 *
 * Los radicados sin órdenes que cuenten (anteriores al sistema de órdenes de
 * producción) no se pueden decidir por sus órdenes: con --antes-de se pasan a
 * Despachado los que estén En planta y se hayan creado antes de esa fecha.
 * Después la regla nunca los devuelve a planta, porque no tienen órdenes.
 *
 * Solo toca radicaciones.estado: control_despachos no se modifica.
 *
 * Uso:
 *   php artisan radicados:sincronizar-despacho --dry-run
 *   php artisan radicados:sincronizar-despacho --radicado=2177
 *   php artisan radicados:sincronizar-despacho --antes-de=2025-01-29 --dry-run
 *   php artisan radicados:sincronizar-despacho
 */
class SincronizarDespachoRadicados extends Command
{
    protected $signature = 'radicados:sincronizar-despacho
                            {--radicado= : Limita la revisión a un id de radicado}
                            {--antes-de= : Pasa también a Despachado los radicados sin órdenes que cuenten creados antes de esta fecha (Y-m-d)}
                            {--dry-run : Muestra los cambios sin escribir en la base}';

    protected $description = 'Recalcula el estado En planta / Despachado de los radicados a partir del despacho de sus órdenes de producción.';

    public function handle(): int
    {
        $simulacion = (bool) $this->option('dry-run');
        $idRadicado = $this->option('radicado');
        $antesDe = $this->option('antes-de');

        if ($antesDe && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $antesDe)) {
            $this->error('--antes-de debe tener el formato Y-m-d, por ejemplo 2025-01-29.');
            return self::FAILURE;
        }

        $ordenes = DB::table('ordenes_produccion_radicados')
            ->select('id_radicado')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN estado_despacho = 2 THEN 1 ELSE 0 END) as despachadas')
            ->whereNotIn('actividad', EstadoDespachoRadicado::ACTIVIDADES_EXCLUIDAS)
            ->whereNotNull('orden_produccion')
            ->groupBy('id_radicado');

        $radicados = DB::table('radicaciones as r')
            ->leftJoinSub($ordenes, 'o', 'o.id_radicado', '=', 'r.id')
            ->whereIn('r.estado', [EstadoDespachoRadicado::EN_PLANTA, EstadoDespachoRadicado::DESPACHADO])
            ->when($idRadicado, fn ($q) => $q->where('r.id', $idRadicado))
            ->select('r.id', 'r.consecutivo', 'r.estado', 'r.fechaCrea', 'o.total', 'o.despachadas')
            ->get();

        $aDespachado = [];
        $aEnPlanta = [];
        $sinOrdenes = [];
        foreach ($radicados as $radicado) {
            // Sin órdenes que cuenten la regla no decide (igual que EstadoDespachoRadicado).
            if (!$radicado->total) {
                if ($antesDe && $radicado->estado == EstadoDespachoRadicado::EN_PLANTA && $radicado->fechaCrea < $antesDe) {
                    $sinOrdenes[] = $radicado;
                }
                continue;
            }

            $despachado = $radicado->total == $radicado->despachadas;

            if ($radicado->estado == EstadoDespachoRadicado::EN_PLANTA && $despachado) {
                $aDespachado[] = $radicado;
            } elseif ($radicado->estado == EstadoDespachoRadicado::DESPACHADO && !$despachado) {
                $aEnPlanta[] = $radicado;
            }
        }

        $this->info("Radicados revisados: {$radicados->count()}");
        $this->line('En planta → Despachado (órdenes despachadas): ' . count($aDespachado));
        if ($antesDe) {
            $this->line("En planta → Despachado (sin órdenes, creados antes de {$antesDe}): " . count($sinOrdenes));
        }
        $this->line('Despachado → En planta: ' . count($aEnPlanta));

        if ($this->output->isVerbose()) {
            $filas = array_merge(
                array_map(fn ($r) => [$r->id, $r->consecutivo, $r->fechaCrea, 'En planta → Despachado', "{$r->despachadas}/{$r->total}"], $aDespachado),
                array_map(fn ($r) => [$r->id, $r->consecutivo, $r->fechaCrea, 'En planta → Despachado', 'sin órdenes'], $sinOrdenes),
                array_map(fn ($r) => [$r->id, $r->consecutivo, $r->fechaCrea, 'Despachado → En planta', "{$r->despachadas}/{$r->total}"], $aEnPlanta)
            );
            $this->table(['id', 'consecutivo', 'creado', 'cambio', 'órdenes despachadas'], $filas);
        }

        $aDespachado = array_merge($aDespachado, $sinOrdenes);

        if (!$aDespachado && !$aEnPlanta) {
            $this->info('Todo está sincronizado, no hay nada que corregir.');
            return self::SUCCESS;
        }

        if ($simulacion) {
            $this->warn('Modo simulación: no se escribió nada. Repita sin --dry-run para aplicar (-v para ver el detalle).');
            return self::SUCCESS;
        }

        DB::transaction(function () use ($aDespachado, $aEnPlanta) {
            $ahora = date('Y-m-d H:i:s');
            foreach (array_chunk(array_column($aDespachado, 'id'), 500) as $ids) {
                DB::table('radicaciones')->whereIn('id', $ids)
                    ->update(['estado' => EstadoDespachoRadicado::DESPACHADO, 'updated_at' => $ahora]);
            }
            foreach (array_chunk(array_column($aEnPlanta, 'id'), 500) as $ids) {
                DB::table('radicaciones')->whereIn('id', $ids)
                    ->update(['estado' => EstadoDespachoRadicado::EN_PLANTA, 'updated_at' => $ahora]);
            }
        });
        $this->info('Estados sincronizados.');

        return self::SUCCESS;
    }
}
