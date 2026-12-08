<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Quita el ítem radicado (id_item_radicado = NULL) a las órdenes de producción
 * cuyo ítem es de una línea de OTRO contrato que el de su radicación.
 *
 * ImportarJsonOrdenesProduccion dejaba fijo el ítem 1878 (VA-01 de otra obra)
 * en todo lo que importaba. Esas órdenes salían con una referencia de otra
 * obra; sin ítem quedan en «Sin referencia» al instalar por referencia.
 *
 * Antes de escribir guarda un respaldo CSV (id, id_item_radicado) en
 * storage/app/respaldos/ para poder devolver el valor si hiciera falta.
 *
 * Por defecto solo cuenta (no escribe). Para guardar hay que pasar --aplicar.
 *
 * Uso:
 *   php artisan ordenes-produccion:desenlazar-item-otra-obra
 *   php artisan ordenes-produccion:desenlazar-item-otra-obra --aplicar
 */
class DesenlazarItemOtraObra extends Command
{
    protected $signature = 'ordenes-produccion:desenlazar-item-otra-obra
                            {--aplicar : Guarda el cambio; sin esta opción solo muestra cuántas órdenes se desenlazarían}';

    protected $description = 'Quita el ítem radicado a las órdenes cuyo ítem es de otra obra, para que queden sin referencia.';

    public function handle(): int
    {
        $ordenes = $this->consulta()->get(['OPR.id', 'OPR.id_item_radicado', 'CL.campo6']);

        $this->line('Órdenes con ítem de otra obra: '.$ordenes->count());

        foreach ($ordenes->groupBy('id_item_radicado') as $item => $grupo) {
            $this->line(sprintf('  ítem %s (%s): %d', $item, trim((string) $grupo->first()->campo6), $grupo->count()));
        }

        if (! $this->option('aplicar')) {
            $this->info('Simulación: no se escribió nada. Use --aplicar para guardar.');

            return self::SUCCESS;
        }

        if ($ordenes->isEmpty()) {
            $this->info('No hay nada que desenlazar.');

            return self::SUCCESS;
        }

        $respaldo = 'respaldos/desenlazar_item_otra_obra_'.now()->format('Ymd_His').'.csv';
        Storage::disk('local')->put(
            $respaldo,
            "id,id_item_radicado\n".$ordenes->map(fn ($o) => $o->id.','.$o->id_item_radicado)->implode("\n")."\n"
        );
        $this->line('Respaldo: storage/app/'.$respaldo);

        $desenlazadas = 0;

        DB::transaction(function () use ($ordenes, &$desenlazadas) {
            foreach ($ordenes->pluck('id')->chunk(500) as $ids) {
                $desenlazadas += DB::table('ordenes_produccion_radicados')
                    ->whereIn('id', $ids->all())
                    ->whereNotNull('id_item_radicado')
                    ->update(['id_item_radicado' => null]);
            }
        });

        $this->info("Órdenes desenlazadas: {$desenlazadas}");

        return self::SUCCESS;
    }

    private function consulta()
    {
        return DB::table('ordenes_produccion_radicados AS OPR')
            ->join('radicaciones AS RD', 'RD.id', '=', 'OPR.id_radicado')
            ->join('radicaciones_items AS RI', 'RI.id', '=', 'OPR.id_item_radicado')
            ->join('contratos_lines AS CL', 'CL.id', '=', 'RI.idItemContrato')
            ->whereColumn('CL.idContrato', '<>', 'RD.idContrato')
            ->orderBy('OPR.id');
    }
}
