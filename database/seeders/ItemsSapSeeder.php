<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ItemsSapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('data/items-sap.json');
        $json = json_decode(file_get_contents($path), true);

        $unidadMap = [
            'm²' => 16,
            'M²' => 16,
            'ML' => 17,
            'UNIDAD' => 22
        ];

        foreach ($json as $item) {
            $unidad = trim(strtoupper($item['unidad'] ?? ''));
            $idUnidadMedida = $unidadMap[$unidad] ?? 16;

            $idItem = DB::table('precios_instalaciones_sap_items')->insertGetId([
                'item' => $item['item'],
                'codigo_sap' => $item['codigo_sap'],
                'id_categoria' => 10,
                'id_unidad_medida' => $idUnidadMedida,
                'titulo' => $item['titulo'],
                'descripcion' => $item['descripcion'],
                'estado' => 1,
                'id_usuario_crea' => 1,
                'id_usuario_modifica' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            DB::table('precios_instalaciones_lines')->insert([
                'id_precios_instalaciones' => 57,
                'id_item_sap' => $idItem,
                'valor' => $item['precio_actual'],
                'id_usuario_crea' => 1,
                'id_usuario_modifica' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
