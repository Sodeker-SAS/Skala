<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\consolidadosMateriales;
use App\Models\materiales;
use App\Models\MaterialesHistorial;
use Carbon\Carbon;
date_default_timezone_set('America/Bogota');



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
        // --- Control total de memoria y tiempo ---
        ini_set('memory_limit', '-1');
        set_time_limit(0);
    
        try {
            $this->info('➡️ Entrando al comando sync:materiales...');
    
            $insertados = 0;
            $actualizados = 0;
            $revisados = 0;
    
            /**
             * --- 1. LIMPIAR DUPLICADOS POR KeyRiga ---
             */
            $this->info('🧹 Limpiando duplicados por KeyRiga...');
    
            $duplicados = DB::table('materiales')
                ->select('KeyRiga')
                ->whereNotNull('KeyRiga')
                ->where('KeyRiga', '<>', '')
                ->groupBy('KeyRiga')
                ->havingRaw('COUNT(*) > 1')
                ->pluck('KeyRiga');
    
            foreach ($duplicados as $keyRiga) {
                $materiales = DB::table('materiales')
                    ->select('id', 'id_radicado', 'KeyRiga')
                    ->where('KeyRiga', $keyRiga)
                    ->orderBy('id')
                    ->get();
    
                $idConservar = null;
    
                foreach ($materiales as $material) {
                    $enUso = DB::table('solicitudes_materiales_lines')
                        ->where('id_material', $material->id)
                        ->where('id_radicado', $material->id_radicado)
                        ->exists();
    
                    if ($enUso) {
                        $idConservar = $material->id;
                        break;
                    }
                }
    
                if (!$idConservar) {
                    $idConservar = $materiales->min('id');
                }
    
                DB::table('materiales')
                    ->where('KeyRiga', $keyRiga)
                    ->where('id', '<>', $idConservar)
                    ->delete();
            }
    
            $this->info('✅ Limpieza de duplicados completada.');
    
            /**
             * --- 2. PROCESAR CONSOLIDADOS ---
             */
            $this->info('➡️ Iniciando sincronización de consolidados con materiales...');
    
            // Cachear radicados y categorías para evitar miles de consultas repetidas
            $cacheRadicados = DB::table('radicaciones')->pluck('id', 'consecutivo')->toArray();
            $cacheCategorias = DB::table('categorias_materiales')->pluck('id', 'descripcion')->toArray();

            $query = consolidadosMateriales::orderBy('id');

            $desde = null;

            $ultimaSync = materiales::max('updated_at');
            
            if ($ultimaSync) {
                // $desde = $ultimaSync;
                // Restar 10 minutos
                $desde = Carbon::parse($ultimaSync)->subMinutes(10)->format('Y-m-d H:i:s');
                // $desde = '2025-11-11 00:00:00';
            }

            if ($desde) {
                $query->where('updated_at', '>', $desde);
            }
    
            $query->chunk(500, function ($registros) use (&$revisados, &$insertados, &$actualizados, &$cacheRadicados, &$cacheCategorias, &$desde) {
                    foreach ($registros as $registro) {
                        try {
                            $revisados++;
    
                            // --- Obtener ID del radicado desde caché ---
                            $id_radicado = $cacheRadicados[$registro->radicado] ?? null;
    
                            // --- Obtener o crear categoría ---
                            $id_categoria_material = $cacheCategorias[$registro->FpTipo] ?? null;
    
                            if (!$id_categoria_material && $registro->FpTipo) {
                                $id_categoria_material = DB::table('categorias_materiales')->insertGetId([
                                    'descripcion' => $registro->FpTipo,
                                    'estado' => 1,
                                    'id_usuario_crea' => 2,
                                    'id_usuario_modifica' => 2,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'updated_at' => date('Y-m-d H:i:s'),
                                ]);
    
                                // actualizar cache
                                $cacheCategorias[$registro->FpTipo] = $id_categoria_material;
                            }
    
                            // --- Preparar datos ---
                            $data = $registro->only((new materiales)->getFillable());
                            $data['id_radicado'] = $id_radicado;
                            $data['id_categoria_material'] = $id_categoria_material;
                            $data['updated_at'] = date('Y-m-d H:i:s');
                            $data['id_usuario_crea'] = 2;
                            $data['id_usuario_modifica'] = 2;
    
                            // --- Buscar material existente ---
                            $material = materiales::where('KeyRiga', $registro->KeyRiga)->first();
    
                            if ($material) {
                                // Campos clave que se auditan
                                $camposAuditar = ['codigo', 'referencia', 'descripcion', 'cantidad'];

                                // 1️⃣ Snapshot completo ANTES
                                $materialAntes = $material->toArray();

                                // 2️⃣ Snapshot parcial ANTES (solo los campos a comparar)
                                $antesComparar = $material->only($camposAuditar);

                                // 3️⃣ Aplicar los nuevos valores
                                $material->fill($data);
                                $material->cantidad = $registro->cantidad;
                                $material->updated_at = now();

                                // 4️⃣ Snapshot completo DESPUÉS (con todos los campos)
                                $materialDespues = $material->toArray();

                                // 5️⃣ Snapshot parcial DESPUÉS (solo campos auditables)
                                $despuesComparar = $material->only($camposAuditar);

                                // 6️⃣ Comparar solo los campos clave
                                $diferencias = [];
                                foreach ($camposAuditar as $campo) {
                                    $anterior = $antesComparar[$campo] ?? null;
                                    $nuevo    = $despuesComparar[$campo] ?? null;

                                    // Normalizar strings (ignora espacios, mayúsculas)
                                    if (is_string($anterior)) $anterior = trim($anterior);
                                    if (is_string($nuevo)) $nuevo = trim($nuevo);

                                    if ($anterior != $nuevo) {
                                        $diferencias[$campo] = [
                                            'anterior' => $antesComparar[$campo] ?? null,
                                            'nuevo'    => $despuesComparar[$campo] ?? null,
                                        ];
                                    }
                                }
                                // 5️⃣ Si hay diferencias, guardamos historial
                                if (!empty($diferencias)) {
                                    // una variable que teng aun json con el material antes y despues
                                    $material_json = [
                                        'antes' => $materialAntes,
                                        'despues' => $materialDespues,
                                        'diferencias' => $diferencias,
                                    ];
                                    
                                    $registro_historial = new MaterialesHistorial();
                                    $registro_historial->id_material = $material->id;
                                    $registro_historial->descripcion = json_encode($material_json);
                                    $registro_historial->created_at = date('Y-m-d H:i:s');
                                    $registro_historial->updated_at = date('Y-m-d H:i:s');
                                    $registro_historial->id_usuario_crea = 2;
                                    $registro_historial->save();
                                    $this->info("📘 Cambios detectados en material ID: {$material->id}");
                                }

                                // 7) Finalmente guardamos el material (una sola vez)
                                $material->save();

    
                                $actualizados++;
                            } else {
                                $data['cantidad'] = $registro->cantidad;
                                $data['created_at'] = date('Y-m-d H:i:s');
                                $nuevoMaterial = materiales::create($data); // Guardar y obtener el modelo creado
                                 // Agregar el material a la tabla de historial
                                $material_json = [
                                    'antes' => null,
                                    'despues' => $data,
                                    'diferencias' => null,
                                ];

                                $registro_historial = new MaterialesHistorial();
                                $registro_historial->id_material = $nuevoMaterial->id; // Usar el id del material recién creado
                                $registro_historial->descripcion = json_encode($material_json);
                                $registro_historial->created_at = date('Y-m-d H:i:s');
                                $registro_historial->updated_at = date('Y-m-d H:i:s');
                                $registro_historial->id_usuario_crea = 2;
                                $registro_historial->save();
                                $insertados++;
                            }
    
                            // Mostrar progreso cada 5000 registros
                            if ($revisados % 5000 === 0) {
                                $msg = "➡️ Revisados: {$revisados} | Insertados: {$insertados} | Actualizados: {$actualizados}";
                                echo PHP_EOL . $msg;
                                Log::info($msg);
                            }
    
                        } catch (\Throwable $e) {
                            Log::error("Error en registro ID {$registro->id}: " . $e->getMessage());
                            continue;
                        }
                    }
                });
    
            /**
             * --- 3. RESUMEN FINAL ---
             */
            $this->info("✅ Sincronización completada correctamente.");
            $this->info("📊 Revisados: {$revisados}");
            $this->info("📦 Insertados: {$insertados}");
            $this->info("🧾 Actualizados: {$actualizados}");
            Log::info("sync:materiales finalizado — Revisados: {$revisados}, Insertados: {$insertados}, Actualizados: {$actualizados}");
    
        } catch (\Throwable $e) {
            $this->error("❌ Ocurrió un error en la sincronización. Revise los logs.");
            Log::error("Error en sincronización: " . $e->getMessage(), ['exception' => $e]);
            dd($e);
        }
    }
    



}
