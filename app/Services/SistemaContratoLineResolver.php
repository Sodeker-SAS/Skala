<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class SistemaContratoLineResolver
{
    /** @var list<object>|null */
    private static ?array $catalogoOrdenado = null;

    /**
     * Catálogo global `sistemas_contratos_lines`: entre los sistemas listados en la serie (CSV),
     * devuelve el id del registro activo con menor `prioridad` (mayor prioridad).
     */
    public static function resolveIdDesdeSerie(string $serieCsv): ?int
    {
        $tokens = self::tokensDesdeSerie($serieCsv);
        if ($tokens === []) {
            return null;
        }

        foreach (self::filasCatalogoOrdenadas() as $row) {
            $s = strtoupper(trim((string) $row->sistema));
            if (in_array($s, $tokens, true)) {
                return (int) $row->id;
            }
        }

        return null;
    }

    public static function limpiarCacheCatalogo(): void
    {
        self::$catalogoOrdenado = null;
    }

    /**
     * @return list<string>
     */
    public static function tokensDesdeSerie(string $serieCsv): array
    {
        $tokens = [];
        foreach (explode(',', $serieCsv) as $part) {
            $t = strtoupper(trim((string) $part));
            if ($t !== '') {
                $tokens[] = $t;
            }
        }

        return $tokens;
    }

    /**
     * @return list<object>
     */
    private static function filasCatalogoOrdenadas(): array
    {
        if (self::$catalogoOrdenado === null) {
            self::$catalogoOrdenado = DB::table('sistemas_contratos_lines')
                ->where(function ($q) {
                    $q->whereNull('estado')->orWhere('estado', 1);
                })
                ->orderBy('prioridad', 'asc')
                ->orderBy('id', 'asc')
                ->get()
                ->all();
        }

        return self::$catalogoOrdenado;
    }
}
