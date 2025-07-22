<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\consolidadosMateriales;
use App\Models\materiales;


class SyncMateriales extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:materiales';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sincroniza registros desde consolidados hacia materiales si son nuevos o modificados.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            Log::info('Comando sync:materiales ejecutado a las ' . now()->toDateTimeString());
            $ultimaSync = materiales::max('updated_at');
            $desde = $ultimaSync ?? null;

            $insertados = 0;
            $actualizados = 0;

            $query = consolidadosMateriales::orderBy('id');

            if ($desde) {
                $query->where('updated_at', '>', $desde);
            }

            $query->chunk(500, function ($registros) use (&$insertados, &$actualizados) {
                foreach ($registros as $registro) {
                    $id_radicado = DB::table('radicaciones')
                        ->where('consecutivo', $registro->radicado)
                        ->value('id');

                    $id_categoria_material = DB::table('categorias_materiales')
                        ->where('descripcion', $registro->FpTipo)
                        ->value('id');

                    if (!$id_categoria_material && $registro->FpTipo) {
                        $id_categoria_material = DB::table('categorias_materiales')->insertGetId([
                            'descripcion' => $registro->FpTipo,
                            'estado' => 1,
                            'id_usuario_crea' => 2,
                            'id_usuario_modifica' => 2,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    $data = $registro->only((new materiales)->getFillable());
                    $data['id_radicado'] = $id_radicado;
                    $data['id_categoria_material'] = $id_categoria_material;
                    $data['updated_at'] = now();
                    $data['id_usuario_crea'] = 2;
                    $data['id_usuario_modifica'] = 2;

                    $material = materiales::where('radicado', $registro->radicado)
                        ->where('codigo', $registro->codigo)
                        ->first();

                    if ($material) {
                        $material->update($data);
                        $actualizados++;
                    } else {
                        $data['created_at'] = now();
                        materiales::create($data);
                        $insertados++;
                    }
                }
            });

            $this->info("Sincronización completada. Insertados: $insertados | Actualizados: $actualizados");
            Log::info('Comando sync:materiales ejecutado a las ' . now()->toDateTimeString());
        } catch (\Throwable $e) {
            dd($e);
        }
    }
}
