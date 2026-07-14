<?php

namespace App\Services\Reportes;

use Illuminate\Support\Facades\DB;

/**
 * Base de los sincronizadores de reportes.
 *
 * Cada reporte define:
 *  - su tabla física destino y llave única (IDs técnicos, nunca textos visibles),
 *  - una "columna de alcance" (id_radicado, id_contrato, etc.) que delimita el
 *    conjunto de filas que deben recalcularse juntas cuando algo cambia,
 *  - cómo detectar alcances afectados desde una fecha (incremental),
 *  - el alcance completo (carga full),
 *  - la consulta consolidada que recalcula las filas de un alcance.
 *
 * El pipeline por lote es: calcular -> UPSERT masivo -> eliminar dentro del
 * alcance las filas destino que ya no existen en el resultado calculado.
 * En modo full, al final se purgan además las filas cuyo alcance ya no existe.
 */
abstract class ReporteSincronizador
{
    protected int $tamanoLoteAlcance = 300;
    protected int $tamanoLoteUpsert = 500;

    /** Identificador corto usado en --only, control y logs (ej. "corte"). */
    abstract public function clave(): string;

    /** Tabla física destino (ej. "vw_ordenes_produccion_corte"). */
    abstract public function tabla(): string;

    /** Columna de la tabla destino que delimita el alcance de recálculo. */
    abstract public function columnaAlcance(): string;

    /** Columnas de la llave única de la tabla destino. */
    abstract public function columnasClave(): array;

    /** IDs de alcance afectados por cambios en las tablas origen desde $desde. */
    abstract public function detectarAfectados(string $desde): array;

    /** Todos los IDs de alcance vigentes en las tablas origen (modo full). */
    abstract public function alcanceCompleto(): array;

    /** Recalcula las filas del reporte para los IDs de alcance dados. */
    abstract protected function calcular(array $alcance): array;

    /**
     * Sincroniza los alcances dados contra la tabla física.
     * Devuelve métricas: creados, actualizados, sin_cambios, eliminados, etc.
     */
    public function sincronizar(array $alcance, bool $purgarHuerfanos, bool $dryRun): array
    {
        $alcance = array_values(array_unique(array_filter($alcance, fn ($v) => $v !== null && $v !== '')));

        $metricas = [
            'alcances_detectados'  => count($alcance),
            'grupos_recalculados'  => 0,
            'creados'              => 0,
            'actualizados'         => 0,
            'sin_cambios'          => 0,
            'eliminados'           => 0,
        ];

        foreach (array_chunk($alcance, $this->tamanoLoteAlcance) as $lote) {
            $this->procesarLote($lote, $dryRun, $metricas);
        }

        if ($purgarHuerfanos) {
            $metricas['eliminados'] += $this->purgarHuerfanos($alcance, $dryRun);
        }

        return $metricas;
    }

    private function procesarLote(array $lote, bool $dryRun, array &$metricas): void
    {
        $filas = array_map(fn ($f) => (array) $f, $this->calcular($lote));
        $metricas['grupos_recalculados'] += count($filas);

        // Estado actual de la tabla destino dentro del alcance del lote.
        $existentes = DB::table($this->tabla())
            ->whereIn($this->columnaAlcance(), $lote)
            ->get(array_merge(['id'], $this->columnasClave()));

        $clavesCalculadas = [];
        foreach ($filas as $fila) {
            $clavesCalculadas[$this->claveFila($fila)] = true;
        }

        $clavesExistentes = [];
        $idsEliminar      = [];
        foreach ($existentes as $existente) {
            $claveExistente = $this->claveFila((array) $existente);
            $clavesExistentes[$claveExistente] = true;
            if (!isset($clavesCalculadas[$claveExistente])) {
                // La fila destino ya no aparece en el resultado calculado:
                // dejó de cumplir filtros, cambió de agrupación o fue eliminada.
                $idsEliminar[] = $existente->id;
            }
        }

        $creados      = count(array_diff_key($clavesCalculadas, $clavesExistentes));
        $coincidentes = count($clavesCalculadas) - $creados;

        if ($dryRun) {
            $metricas['creados']      += $creados;
            $metricas['actualizados'] += $coincidentes; // cota superior en dry-run
            $metricas['eliminados']   += count($idsEliminar);
            return;
        }

        $afectadas = 0;
        DB::transaction(function () use ($filas, $idsEliminar, &$afectadas) {
            foreach (array_chunk($filas, $this->tamanoLoteUpsert) as $sub) {
                $afectadas += $this->upsertLote($sub);
            }
            foreach (array_chunk($idsEliminar, 1000) as $subIds) {
                DB::table($this->tabla())->whereIn('id', $subIds)->delete();
            }
        });

        // Con ON DUPLICATE KEY UPDATE: insert = 1 fila afectada, update real = 2,
        // fila idéntica = 0. De ahí se derivan los contadores exactos.
        $actualizados = intdiv(max(0, $afectadas - $creados), 2);
        $metricas['creados']      += $creados;
        $metricas['actualizados'] += $actualizados;
        $metricas['sin_cambios']  += max(0, $coincidentes - $actualizados);
        $metricas['eliminados']   += count($idsEliminar);
    }

    /**
     * UPSERT masivo (INSERT ... ON DUPLICATE KEY UPDATE).
     * updated_at solo se modifica cuando algún dato realmente cambió, para que
     * las filas idénticas no cuenten como actualizadas ni pierdan su marca real.
     */
    private function upsertLote(array $filas): int
    {
        if (empty($filas)) {
            return 0;
        }

        $ahora    = now()->format('Y-m-d H:i:s');
        $columnas = array_keys($filas[0]);
        $columnas[] = 'created_at';
        $columnas[] = 'updated_at';

        $bindings = [];
        $tuplas   = [];
        $marcador = '(' . implode(',', array_fill(0, count($columnas), '?')) . ')';
        foreach ($filas as $fila) {
            foreach (array_keys($filas[0]) as $col) {
                $bindings[] = $fila[$col] ?? null;
            }
            $bindings[] = $ahora;
            $bindings[] = $ahora;
            $tuplas[]   = $marcador;
        }

        $tabla        = $this->tabla();
        $datos        = array_diff(array_keys($filas[0]), $this->columnasClave());
        // Se usa la función VALUES(`col`) en lugar del alias de fila
        // (`... AS nuevo ... nuevo.`col``): esta última sintaxis solo existe en
        // MySQL 8.0.19+, pero MariaDB (producción) no la soporta y lanza el
        // error 1064 "near 'AS nuevo ...'". VALUES(`col`) es compatible con
        // ambos motores.
        $condiciones  = array_map(
            fn ($col) => "NOT (`{$tabla}`.`{$col}` <=> VALUES(`{$col}`))",
            $datos
        );
        $hayCambio = implode(' OR ', $condiciones) ?: 'FALSE';

        // updated_at debe asignarse PRIMERO: MySQL aplica las asignaciones en
        // orden y la condición debe evaluar los valores previos de la fila.
        $asignaciones   = ["`updated_at` = IF({$hayCambio}, VALUES(`updated_at`), `{$tabla}`.`updated_at`)"];
        foreach ($datos as $col) {
            $asignaciones[] = "`{$col}` = VALUES(`{$col}`)";
        }

        $sql = sprintf(
            'INSERT INTO `%s` (`%s`) VALUES %s ON DUPLICATE KEY UPDATE %s',
            $tabla,
            implode('`,`', $columnas),
            implode(',', $tuplas),
            implode(', ', $asignaciones)
        );

        return DB::affectingStatement($sql, $bindings);
    }

    /**
     * Modo full: elimina filas destino cuyo alcance ya no existe en el origen
     * (por ejemplo, registros eliminados físicamente de las tablas fuente).
     */
    private function purgarHuerfanos(array $alcanceVigente, bool $dryRun): int
    {
        $vigentes = array_flip(array_map('strval', $alcanceVigente));

        $huerfanos = [];
        foreach (DB::table($this->tabla())->pluck($this->columnaAlcance(), 'id') as $id => $alcance) {
            if (!isset($vigentes[(string) $alcance])) {
                $huerfanos[] = $id;
            }
        }

        if (!$dryRun) {
            foreach (array_chunk($huerfanos, 1000) as $subIds) {
                DB::table($this->tabla())->whereIn('id', $subIds)->delete();
            }
        }

        return count($huerfanos);
    }

    /**
     * Llave normalizada de una fila para comparar calculado vs existente.
     * Se normaliza a mayúsculas y sin espacios finales porque la collation de
     * MySQL (utf8mb4 *_ci) compara así en la llave única.
     */
    private function claveFila(array $fila): string
    {
        $partes = [];
        foreach ($this->columnasClave() as $col) {
            $partes[] = mb_strtoupper(rtrim((string) ($fila[$col] ?? '')));
        }

        return implode("\x1F", $partes);
    }

    /** Ayudante para las detecciones: ejecuta un SELECT y devuelve la primera columna. */
    protected function idsDesde(string $sql, array $bindings = []): array
    {
        $ids = [];
        foreach (DB::select($sql, $bindings) as $fila) {
            $valores = array_values((array) $fila);
            if ($valores[0] !== null) {
                $ids[] = $valores[0];
            }
        }

        return $ids;
    }

    /** Ayudante: lista segura de enteros para incrustar en IN (...). */
    protected function listaIn(array $ids): string
    {
        return implode(',', array_map('intval', $ids)) ?: 'NULL';
    }

    /**
     * Ayudante para las detecciones: genera ramas UNION "SELECT columnaId FROM
     * tabla WHERE columnaFecha >= ?" (una por columna de fecha). Se usa UNION
     * en lugar de OR para que cada rama aproveche su propio índice.
     * Devuelve [$sql, $bindings].
     */
    protected function ramasCambios(string $tabla, string $columnaId, array $columnasFecha, string $desde, string $condicionExtra = ''): array
    {
        $ramas    = [];
        $bindings = [];
        foreach ($columnasFecha as $columna) {
            $ramas[]    = "SELECT {$columnaId} FROM {$tabla} WHERE {$columna} >= ?" . ($condicionExtra ? " AND {$condicionExtra}" : '');
            $bindings[] = $desde;
        }

        return [implode("\nUNION\n", $ramas), $bindings];
    }
}
