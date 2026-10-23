<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Índices de asistencia_obras: la tabla solo tenía la llave primaria.
 *
 * - fecha_ingreso: el listado de Asistencia Obras filtra siempre por rango de
 *   fechas y recorría la tabla entera (63.000 filas) aunque pidiera un día.
 * - id_personal + fecha_ingreso: la importación del biométrico busca la
 *   asistencia existente de la persona en esa fecha por cada fila del Excel.
 * - id_obra: el menú de ingreso de personal lista las asistencias de una obra.
 */
return new class extends Migration
{
    private const TABLA = 'asistencia_obras';

    /** nombre => columnas */
    private const INDICES = [
        'idx_fecha_ingreso' => ['fecha_ingreso'],
        'idx_id_personal_fecha_ingreso' => ['id_personal', 'fecha_ingreso'],
        'idx_id_obra' => ['id_obra'],
    ];

    public function up(): void
    {
        // Las pruebas corren en SQLite y arman su esquema aparte; los índices solo
        // importan donde están los datos reales.
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (self::INDICES as $nombre => $columnas) {
            if ($this->yaIndexada($columnas)) {
                continue;
            }

            DB::statement(sprintf(
                'ALTER TABLE `%s` ADD INDEX `%s` (`%s`)',
                self::TABLA,
                $nombre,
                implode('`, `', $columnas)
            ));
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (array_keys(self::INDICES) as $nombre) {
            $existe = DB::table('information_schema.statistics')
                ->where('table_schema', DB::getDatabaseName())
                ->where('table_name', self::TABLA)
                ->where('index_name', $nombre)
                ->exists();

            if ($existe) {
                DB::statement(sprintf('ALTER TABLE `%s` DROP INDEX `%s`', self::TABLA, $nombre));
            }
        }
    }

    /**
     * Se busca por columnas y no por nombre: en producción el índice puede
     * existir ya con otro nombre, y un duplicado solo costaría escrituras.
     */
    private function yaIndexada(array $columnas): bool
    {
        $indices = DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', self::TABLA)
            ->orderBy('seq_in_index')
            // Alias explícitos: MySQL 8 devuelve en mayúsculas los nombres de
            // columna de information_schema
            ->selectRaw('index_name as indice, column_name as columna')
            ->get()
            ->groupBy('indice');

        foreach ($indices as $columnasIndice) {
            $prefijo = $columnasIndice->pluck('columna')->take(count($columnas))->all();
            if (array_map('strtolower', $prefijo) === $columnas) {
                return true;
            }
        }

        return false;
    }
};
