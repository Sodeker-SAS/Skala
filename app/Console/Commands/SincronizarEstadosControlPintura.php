<?php

namespace App\Console\Commands;

use App\Services\ControlPintura\EstadosLineaPintura;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Resincroniza los estados del control de pintura a partir de las firmas ya
 * registradas, aplicando la misma regla en cascada del registro de firmas.
 *
 * Corrige las líneas que quedaron atascadas en estado 1 con las firmas completas
 * (firmas duplicadas por doble envío) y los encabezados que por eso no pasaron a 3.
 * No modifica ninguna cantidad ni crea firmas: solo estados.
 *
 * Uso:
 *   php artisan pintura:sincronizar-estados --dry-run
 *   php artisan pintura:sincronizar-estados --control=1228
 *   php artisan pintura:sincronizar-estados
 */
class SincronizarEstadosControlPintura extends Command
{
    protected $signature = 'pintura:sincronizar-estados
                            {--control= : Limita la revisión a un id de control_pintura}
                            {--dry-run : Muestra los cambios sin escribir en la base}';

    protected $description = 'Recalcula estado_recibe_pintura, estado_pintura, estado_almacen y el estado del encabezado a partir de las firmas registradas.';

    public function handle(): int
    {
        $simulacion = (bool) $this->option('dry-run');
        $idControl = $this->option('control');

        $lineas = $this->lineasConFirmas($idControl);
        if ($lineas->isEmpty()) {
            $this->info('No hay líneas con firmas para revisar.');
            return self::SUCCESS;
        }

        [$cambiosLineas, $controlesTocados] = $this->calcularCambiosLineas($lineas);
        $cambiosEncabezados = $this->calcularCambiosEncabezados($idControl, $cambiosLineas);

        $this->reportar($cambiosLineas, $cambiosEncabezados, $lineas->count());

        if (!$cambiosLineas && !$cambiosEncabezados) {
            $this->info('Todo está sincronizado, no hay nada que corregir.');
            return self::SUCCESS;
        }

        if ($simulacion) {
            $this->warn('Modo simulación: no se escribió nada. Repita sin --dry-run para aplicar.');
            return self::SUCCESS;
        }

        $this->aplicar($cambiosLineas, $cambiosEncabezados);
        $this->info('Estados sincronizados.');

        return self::SUCCESS;
    }

    /** Líneas con sus sumas de firmas por proceso. */
    private function lineasConFirmas($idControl)
    {
        $firmas = DB::table('control_pinturas_lines_firmas')
            ->select('id_control_pintura_line')
            ->selectRaw('SUM(CASE WHEN id_proceso = 1 THEN cantidad_recibida ELSE 0 END) as p1')
            ->selectRaw('SUM(CASE WHEN id_proceso = 2 THEN cantidad_recibida ELSE 0 END) as p2')
            ->selectRaw('SUM(CASE WHEN id_proceso = 3 THEN cantidad_recibida ELSE 0 END) as p3')
            ->groupBy('id_control_pintura_line');

        return DB::table('control_pintura_lines as l')
            ->joinSub($firmas, 'f', 'f.id_control_pintura_line', '=', 'l.id')
            ->when($idControl, fn ($q) => $q->where('l.id_control_pintura', $idControl))
            ->select(
                'l.id',
                'l.id_control_pintura',
                'l.cantidad_alistada',
                'l.estado_recibe_pintura',
                'l.estado_pintura',
                'l.estado_almacen',
                'f.p1',
                'f.p2',
                'f.p3'
            )
            ->orderBy('l.id')
            ->get();
    }

    /** @return array{0: array, 1: array} Cambios de líneas y controles con firmas. */
    private function calcularCambiosLineas($lineas): array
    {
        $cambios = [];
        $controles = [];

        foreach ($lineas as $linea) {
            $controles[$linea->id_control_pintura] = true;

            $totales = [1 => (float) $linea->p1, 2 => (float) $linea->p2, 3 => (float) $linea->p3];
            $nuevos = EstadosLineaPintura::calcular((float) $linea->cantidad_alistada, $totales);

            $crudos = [
                1 => $linea->estado_recibe_pintura,
                2 => $linea->estado_pintura,
                3 => $linea->estado_almacen,
            ];

            // Solo se escriben los procesos que realmente cambian. Un estado en NULL
            // ("sin iniciar") no se rellena con 1: el guardado masivo del módulo
            // depende de ese NULL para saber qué líneas faltan por procesar.
            $aplicar = [];
            foreach ([1, 2, 3] as $proceso) {
                if (EstadosLineaPintura::debeActualizar($crudos[$proceso], $nuevos[$proceso])) {
                    $aplicar[$proceso] = $nuevos[$proceso];
                }
            }

            if (!$aplicar) {
                continue;
            }

            $cambios[] = [
                'id' => $linea->id,
                'id_control_pintura' => $linea->id_control_pintura,
                'alistada' => (float) $linea->cantidad_alistada,
                'firmas' => $totales,
                'antes' => array_map(fn ($v) => $v === null ? 'null' : (int) $v, $crudos),
                'despues' => array_replace(
                    array_map(fn ($v) => $v === null ? 'null' : (int) $v, $crudos),
                    $aplicar
                ),
                'aplicar' => $aplicar,
            ];
        }

        return [$cambios, array_keys($controles)];
    }

    /**
     * Encabezados a corregir. Se evalúan con los estados ya resincronizados,
     * y solo se consideran controles que tengan al menos una firma.
     */
    private function calcularCambiosEncabezados($idControl, array $cambiosLineas): array
    {
        $estadosCorregidos = [];
        foreach ($cambiosLineas as $cambio) {
            $estadosCorregidos[$cambio['id']] = $cambio['aplicar'];
        }

        $controlesConFirmas = DB::table('control_pintura_lines as l')
            ->join('control_pinturas_lines_firmas as f', 'f.id_control_pintura_line', '=', 'l.id')
            ->when($idControl, fn ($q) => $q->where('l.id_control_pintura', $idControl))
            ->distinct()
            ->pluck('l.id_control_pintura');

        if ($controlesConFirmas->isEmpty()) {
            return [];
        }

        $lineasPorControl = DB::table('control_pintura_lines')
            ->whereIn('id_control_pintura', $controlesConFirmas)
            ->select('id', 'id_control_pintura', 'estado_recibe_pintura', 'estado_pintura', 'estado_almacen')
            ->get()
            ->groupBy('id_control_pintura');

        $encabezados = DB::table('control_pintura')
            ->whereIn('id', $controlesConFirmas)
            ->select('id', 'consecutivo', 'estado')
            ->get();

        $cambios = [];
        foreach ($encabezados as $encabezado) {
            $pendientes = 0;
            foreach ($lineasPorControl->get($encabezado->id, collect()) as $linea) {
                $estados = [
                    1 => (int) $linea->estado_recibe_pintura,
                    2 => (int) $linea->estado_pintura,
                    3 => (int) $linea->estado_almacen,
                ];
                foreach ($estadosCorregidos[$linea->id] ?? [] as $proceso => $valor) {
                    $estados[$proceso] = $valor;
                }
                if ($estados !== [1 => 2, 2 => 2, 3 => 2]) {
                    $pendientes++;
                }
            }

            $nuevo = EstadosLineaPintura::estadoEncabezado((int) $encabezado->estado, $pendientes, true);
            if ($nuevo === (int) $encabezado->estado) {
                continue;
            }

            $cambios[] = [
                'id' => $encabezado->id,
                'consecutivo' => $encabezado->consecutivo,
                'antes' => (int) $encabezado->estado,
                'despues' => $nuevo,
                'pendientes' => $pendientes,
            ];
        }

        return $cambios;
    }

    private function reportar(array $cambiosLineas, array $cambiosEncabezados, int $revisadas): void
    {
        $this->line('');
        $this->info("Líneas con firmas revisadas: {$revisadas}");

        if ($cambiosLineas) {
            $this->line('');
            $this->info('Líneas a corregir (' . count($cambiosLineas) . '):');
            $this->table(
                ['Línea', 'Control', 'Alistada', 'Firmas 1/2/3', 'Antes', 'Después'],
                array_map(fn ($c) => [
                    $c['id'],
                    $c['id_control_pintura'],
                    rtrim(rtrim(number_format($c['alistada'], 2, '.', ''), '0'), '.'),
                    implode('/', array_map(fn ($v) => rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.'), $c['firmas'])),
                    implode('/', $c['antes']),
                    implode('/', $c['despues']),
                ], $cambiosLineas)
            );
        }

        if ($cambiosEncabezados) {
            $this->line('');
            $this->info('Encabezados a corregir (' . count($cambiosEncabezados) . '):');
            $this->table(
                ['Control', 'Consecutivo', 'Estado antes', 'Estado después', 'Líneas pendientes'],
                array_map(fn ($c) => [
                    $c['id'],
                    $c['consecutivo'],
                    $c['antes'],
                    $c['despues'],
                    $c['pendientes'],
                ], $cambiosEncabezados)
            );
        }
    }

    private function aplicar(array $cambiosLineas, array $cambiosEncabezados): void
    {
        $now = date('Y-m-d H:i:s');

        DB::transaction(function () use ($cambiosLineas, $cambiosEncabezados, $now) {
            foreach ($cambiosLineas as $cambio) {
                $valores = ['updated_at' => $now];
                foreach ($cambio['aplicar'] as $proceso => $estado) {
                    $valores[EstadosLineaPintura::CAMPOS[$proceso]] = $estado;
                }
                DB::table('control_pintura_lines')->where('id', $cambio['id'])->update($valores);
            }

            foreach ($cambiosEncabezados as $cambio) {
                DB::table('control_pintura')->where('id', $cambio['id'])->update([
                    'estado' => (string) $cambio['despues'],
                    'updated_at' => $now,
                ]);
            }
        });

        $this->line('');
        $this->info('Líneas actualizadas: ' . count($cambiosLineas));
        $this->info('Encabezados actualizados: ' . count($cambiosEncabezados));
    }
}
