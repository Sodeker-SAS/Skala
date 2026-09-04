<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Índices para buscar una etiqueta por su código.
 *
 * La tabla pasa de 50.000 filas y no tenía más índice que la clave primaria, así
 * que cada búsqueda por código la recorría entera. El endpoint que consulta una
 * etiqueta se llama una vez por lectura de código de barras.
 *
 * Las dos columnas son TEXT, que en MySQL no admite índice sin longitud de
 * prefijo. Se usan 64 caracteres: el código más largo de la base mide 25.
 */
return new class extends Migration
{
    private const PREFIJO = 64;

    private const INDICES = [
        'idx_opd_codigo_producto' => 'codigo_producto',
        'idx_opd_codigo_producto_temp' => 'codigo_producto_temp',
    ];

    public function up(): void
    {
        // SQLite no acepta longitud de prefijo y tampoco la necesita: las
        // pruebas corren ahí y este índice solo importa en producción.
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (self::INDICES as $nombre => $columna) {
            if (! $this->existeIndice($nombre)) {
                DB::statement(sprintf(
                    'ALTER TABLE `ordenes_produccion_detalles` ADD INDEX `%s` (`%s`(%d))',
                    $nombre,
                    $columna,
                    self::PREFIJO
                ));
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (array_keys(self::INDICES) as $nombre) {
            if ($this->existeIndice($nombre)) {
                DB::statement(sprintf(
                    'ALTER TABLE `ordenes_produccion_detalles` DROP INDEX `%s`',
                    $nombre
                ));
            }
        }
    }

    private function existeIndice(string $nombre): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', 'ordenes_produccion_detalles')
            ->where('index_name', $nombre)
            ->exists();
    }
};
