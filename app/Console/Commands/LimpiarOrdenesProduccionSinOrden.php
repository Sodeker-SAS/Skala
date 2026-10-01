<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Borra las órdenes de producción sin número de orden (orden_produccion NULL).
 *
 * Las creaba la vista OPS de Ingenierías (AgregarOrdenProduccionInicial) al
 * montarse oculta en cada radicado abierto: filas de relleno que nadie llenaba.
 * Se conservan las que alguna otra tabla referencia por id_orden_produccion.
 * El borrado no tiene vuelta atrás.
 *
 * Uso:
 *   php artisan ordenes-produccion:limpiar-sin-orden --dry-run
 *   php artisan ordenes-produccion:limpiar-sin-orden
 */
class LimpiarOrdenesProduccionSinOrden extends Command
{
    protected $signature = 'ordenes-produccion:limpiar-sin-orden
                            {--dry-run : Muestra cuántas se borrarían sin escribir en la base}';

    protected $description = 'Borra las órdenes de producción sin número de orden que ninguna otra tabla referencia.';

    public function handle(): int
    {
        $simulacion = (bool) $this->option('dry-run');

        $tablasQueReferencian = DB::table('information_schema.columns')
            ->selectRaw('table_name as tabla')
            ->where('table_schema', DB::getDatabaseName())
            ->where('column_name', 'id_orden_produccion')
            // ordenes_produccion_adjuntos guarda en id_orden_produccion el id de radicaciones_items_detalles, no el de la orden
            ->whereNotIn('table_name', ['ordenes_produccion_radicados', 'ordenes_produccion_adjuntos'])
            ->whereIn('table_name', function ($query) {
                $query->select('table_name')
                    ->from('information_schema.tables')
                    ->where('table_schema', DB::getDatabaseName())
                    ->where('table_type', 'BASE TABLE');
            })
            ->pluck('tabla');

        $sinOrden = DB::table('ordenes_produccion_radicados')->whereNull('orden_produccion')->count();

        $consulta = DB::table('ordenes_produccion_radicados as opr')->whereNull('opr.orden_produccion');

        foreach ($tablasQueReferencian as $tabla) {
            $consulta->whereNotExists(function ($query) use ($tabla) {
                $query->select(DB::raw(1))
                    ->from($tabla)
                    ->whereColumn("{$tabla}.id_orden_produccion", 'opr.id');
            });
        }

        $borrables = (clone $consulta)->count();

        $this->line("Órdenes sin número de orden: {$sinOrden}");
        $this->line('Referenciadas por otras tablas (se conservan): ' . ($sinOrden - $borrables));

        if ($simulacion) {
            $this->info("Se borrarían: {$borrables} (dry-run, no se escribió nada)");

            return self::SUCCESS;
        }

        $borradas = $consulta->delete();

        $this->info("Borradas: {$borradas}");

        return self::SUCCESS;
    }
}
