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
                $query->where('updated_at', '>', $desde); // Filtra registros modificados después de la última sincronización
            }

            $query->chunk(500, function ($registros) use (&$insertados, &$actualizados, $desde) {
                foreach ($registros as $registro) {
                    // Obtener ID del radicado
                    $id_radicado = DB::table('radicaciones')
                        ->where('consecutivo', $registro->radicado)
                        ->value('id');

                    // Obtener ID de la categoría de material
                    $id_categoria_material = DB::table('categorias_materiales')
                        ->where('descripcion', $registro->FpTipo)
                        ->value('id');

                    // Insertar nueva categoría si no existe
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

                    // Preparar los datos para el registro
                    $data = $registro->only((new materiales)->getFillable());
                    $data['id_radicado'] = $id_radicado;
                    $data['id_categoria_material'] = $id_categoria_material;
                    $data['updated_at'] = now();
                    $data['id_usuario_crea'] = 2;
                    $data['id_usuario_modifica'] = 2;

                    // Consultar todos los registros de consolidadosMateriales con el mismo radicado y codigo
                    // Excluyendo el registro actual que estamos procesando
                    $registrosExistentes = consolidadosMateriales::where('radicado', $registro->radicado)
                        ->where('codigo', $registro->codigo)
                        ->where('id', '!=', $registro->id) // Excluye el registro actual de la suma
                        ->get();

                    // Si hay más de un registro o el registro actual es el único
                    $registrosExistentes->push($registro); // Incluimos el registro actual en la colección para la suma de cantidades

                    if ($registrosExistentes->isNotEmpty()) {
                        // Sumar las cantidades de todos los registros con el mismo radicado y codigo
                        $cantidadTotal = $registrosExistentes->sum('cantidad');

                        // Verificar si el registro ya existe en materiales usando KeyRiga
                        $material = materiales::where('KeyRiga', $registro->KeyRiga)->first(); // Cambié a KeyRiga para la búsqueda

                        if ($material) {
                            // Si el material ya existe, actualizarlo con la cantidad total sumada
                            $material->fill($data); // Esto actualiza todos los campos
                            $material->cantidad = $cantidadTotal; // Actualizar la cantidad sumada
                            $material->updated_at = now(); // Actualizar la fecha de modificación
                            $material->save();
                            $actualizados++;
                        } else {
                            // Si no existe, crear un nuevo registro en materiales con la cantidad total
                            $data['cantidad'] = $cantidadTotal;
                            $data['created_at'] = now();
                            materiales::create($data);
                            $insertados++;
                        }
                    }
                }
            });

            $this->info("Sincronización completada. Insertados: $insertados | Actualizados: $actualizados");
            Log::info('Comando sync:materiales ejecutado a las ' . now()->toDateTimeString());
        } catch (\Throwable $e) {
            dd($e);
            Log::error("Error en sincronización: " . $e->getMessage(), ['exception' => $e]);
            $this->error("Ocurrió un error en la sincronización. Revise los logs.");
        }
    }


}
