<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Índice de ordenes_produccion_calidad por la orden de producción.
 *
 * Es la única de las cinco tablas de actividades que no lo tenía. El listado de
 * base de órdenes resuelve la columna del revisor de calidad con una subconsulta
 * correlacionada sobre esta tabla, así que la recorría entera (15.000 filas) una
 * vez por cada orden listada (8.900), incluso pidiendo diez registros: MySQL
 * evalúa el SELECT antes del LIMIT por el ORDER BY.
 *
 * Medido en la base de desarrollo: 20,4 s -> 0,08 s.
 */
return new class extends Migration
{
    private const TABLA = 'ordenes_produccion_calidad';

    private const COLUMNA = 'id_orden_produccion';

    private const NOMBRE = 'idx_id_orden_produccion';

    public function up(): void
    {
        // Las pruebas corren en SQLite y arman su esquema aparte; el índice solo
        // importa donde están los datos reales.
        if (DB::getDriverName() !== 'mysql' || $this->yaIndexada()) {
            return;
        }

        DB::statement(sprintf(
            'ALTER TABLE `%s` ADD INDEX `%s` (`%s`)',
            self::TABLA,
            self::NOMBRE,
            self::COLUMNA
        ));
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $existe = DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', self::TABLA)
            ->where('index_name', self::NOMBRE)
            ->exists();

        if ($existe) {
            DB::statement(sprintf('ALTER TABLE `%s` DROP INDEX `%s`', self::TABLA, self::NOMBRE));
        }
    }

    /**
     * Se busca por columna y no por nombre: en esta base las tablas hermanas
     * llevan el mismo índice con nombres distintos, y crear un duplicado solo
     * costaría escrituras.
     */
    private function yaIndexada(): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', self::TABLA)
            ->where('column_name', self::COLUMNA)
            ->where('seq_in_index', 1)
            ->exists();
    }
};
