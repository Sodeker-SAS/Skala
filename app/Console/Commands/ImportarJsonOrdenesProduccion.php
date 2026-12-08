<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportarJsonOrdenesProduccion extends Command
{
    protected $signature = 'importar:json';
    protected $description = 'Importar datos desde un archivo JSON y alimentar la base de datos';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Ruta al archivo JSON
        // $jsonFilePath = public_path('imports/excel-import-base-op-2025.json');
        $jsonFilePath = public_path('imports/importar-ope-faltante.json');

        // Verificar si el archivo existe
        if (!file_exists($jsonFilePath)) {
            $this->error('El archivo JSON no existe en la ruta especificada.');
            return;
        }

        // Leer y decodificar el archivo JSON
        $jsonContent = file_get_contents($jsonFilePath);
        $jsonArray = json_decode($jsonContent, true);


        if ($jsonArray === null) {
            $this->error('Error al decodificar el archivo JSON.');
            return;
        }

        // Procesar el JSON
        $this->info('Procesando los datos del archivo JSON...');

        foreach (array_chunk($jsonArray, 500) as $batch) {
            DB::transaction(function () use ($batch) {
                foreach ($batch as $item) {
                    try {
                        // Buscar el radicado por consecutivo directamente sin relaciones
                        $radicacion = DB::table('radicaciones')->where('consecutivo', 'like', "%{$item['RAD.']}%")->first();

                        if ($radicacion) {
                            // Procesar fechas usando la función parseDate
                            $createdAt = $item['FECHADEELABORACIÓN'] ?? null;
                            $fechaInicioCorte = $item['FECHAINICIOCORTE'] ?? null;
                            $fechaFinalCorte = $item['FECHAFINALCORTE'] ?? null;
                            $fechaLiquidacion = $item['FECHALIQ.'] ?? null;
                            $fechaDespacho = $item['FECHADESPACHO'] ?? null;
                            $fechaRevisionBodega = $item['FECHAREVISIÓNBODEGA'] ?? null;

                            // Insertar en ordenes_produccion_radicados
                            $ordenProduccionRadicadoId = DB::table('ordenes_produccion_radicados')->insertGetId([
                                'id_radicado' => $radicacion->id,
                                'id_contrato' => $radicacion->idContrato,
                                // Sin ítem: antes se dejaba fijo el 1878, que es de otra obra.
                                'id_item_radicado' => null,
                                'numero_estructura' => $item['No.ESTRUC.'] ?? null,
                                'orden_produccion' => $item['No.O.P.'] ?? null,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'largo' => $item['ANCHO(mm)'] ?? 0,
                                'alto' => $item['ALTO(mm)'] ?? 0,
                                'area' => $item['AREA(m2)'] ?? 0,
                                'cantidad_perfiles_unit' => $this->determineCantidadPerfilesUnit($item['No.O.P.'] ?? '', $item['NÚMERODEPERFILES'] ?? 0, $item['CANT.'] ?? 0),
                                'cantidad_perfiles_total' => $item['NÚMERODEPERFILES'] ?? 0,
                                'cantidad_estructuras' => $item['CANT.'] ?? 0,
                                'descripcion' => $item['DESCRIPCION'] ?? '',
                                'id_sistema_produccion' => $this->determineIdSistemaProduccion($item['SISTEMA'] ?? ''),
                                'id_produccion_linea' => $this->determineLinea($item['LINEA'] ?? ''),
                                'color_aluminio' => $item['COLOR'] ?? '',
                                'estado' => $this->determineEstado($item['ACTIVIDAD'] ?? ''),
                                'estado_despacho' => $this->determineEstadoDespacho($fechaDespacho, $item['No.REMISIÓN'] ?? ''),
                                'estado_ensamble' => $this->determineEstadoEnsamble($item['FECHAINICIALENSAMBLE'] ?? null, $item['FECHAFINALENSAMBLE'] ?? null),
                                'estado_corte' => $this->determineEstadoCorte($fechaInicioCorte, $fechaFinalCorte),
                                'estado_troquelado' => $this->determineEstadoTroquelado($item['FECHAINICIALTROQUELADO'] ?? null, $item['FECHAFINALTROQUELADO'] ?? null),
                                'estado_liquidacion_ensamble' => $this->determineEstadoLiquidacionEnsamble($fechaLiquidacion),
                                'estado_silicona' => $this->determineEstadoSilicona($item['FECHAINICIOSILICONA'] ?? null, $item['FECHAFINALSILICONA'] ?? null),
                                'estado_calidad' => $this->determineEstadoCalidad($item['REVISADOPORBODEGA'] ?? null),
                                'id_usuario_crea' => 2,
                                'id_usuario_modifica' => 2,
                                'import' => 1,
                                'actividad' => $this->determineActividad($item['ACTIVIDAD'] ?? '' ),
                            ]);

                            // Crear registros en ordenes_produccion_corte
                            if (!empty($fechaInicioCorte)) {
                                $cortador = DB::table('users')->where('name', 'like', "%{$item['CORTADOR']}%")->first();
                                $cortadorId = $cortador ? $cortador->id : null;

                                DB::table('ordenes_produccion_corte')->insert([
                                    'id_orden_produccion' => $ordenProduccionRadicadoId,
                                    'fecha_inicio' => $fechaInicioCorte,
                                    'fecha_fin' => $fechaFinalCorte,
                                    'total_dias' => $item['DIASENCORTE'] ?? 0,
                                    'total_cortes' => $item['CORTESTOTALES'] ?? 0,
                                    'cantidad_perfiles' => $item['NÚMERODEPERFILES'] ?? 0,
                                    'ids_cortadores' => $cortadorId,
                                    'estado' => 1,
                                    'id_usuario_crea' => 2,
                                    'id_usuario_modifica' => 2,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);

                                // Actualizar en ordenes_produccion_radicados (liquidación corte)
                                DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccionRadicadoId)->update([
                                    'estado_corte' => 2,
                                ]);
                            }

                            // Crear registros en ordenes_produccion_troquelado
                            if (!empty($item['FECHAINICIALTROQUELADO'] ?? null)) {
                                DB::table('ordenes_produccion_troquelado')->insert([
                                    'id_orden_produccion' => $ordenProduccionRadicadoId,
                                    'fecha_inicio' => $this->parseDate($item['FECHAINICIALTROQUELADO']),
                                    'fecha_fin' => $this->parseDate($item['FECHAFINALTROQUELADO']),
                                    'total_dias' => $item['DIASENTROQUELADO'] ?? 0,
                                    'total_piezas' => $item['PIEZASTOCADASTROQUELADO'] ?? 0,
                                    'estado' => 1,
                                    'id_usuario_crea' => 2,
                                    'id_usuario_modifica' => 2,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);

                                // Actualizar en ordenes_produccion_radicados (liquidación troquelado)
                                DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccionRadicadoId)->update([
                                    'estado_troquelado' => 2,
                                ]);
                            }

                            // Crear registros en ordenes_produccion_ensamble
                            if (!empty($item['FECHAINICIALENSAMBLE'] ?? null)) {
                                if (!$item['FECHAFINALENSAMBLE'] ?? null) {
                                    // Actualizar en ordenes_produccion_radicados (estado ensamblaje)
                                    DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccionRadicadoId)->update([
                                        'estado_ensamble' => 1,
                                    ]);
                                } else {
                                    DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccionRadicadoId)->update([
                                        'estado_ensamble' => 2,
                                    ]);
                                }

                                $ensambladores = [];
                                for ($i = 1; $i <= 3; $i++) {
                                    $ensambladorKey = "ENSAMBLADOR{$i}";
                                    if (!empty($item[$ensambladorKey] ?? null)) {
                                        $ensamblador = DB::table('users')->where('name', 'like', "%{$item[$ensambladorKey]}%")->first();
                                        if ($ensamblador) {
                                            $ensambladores[] = $ensamblador->id;
                                        }
                                    }
                                }
                                $ensambladoresIds = implode(',', $ensambladores);

                                DB::table('ordenes_produccion_ensamble')->insert([
                                    'id_orden_produccion' => $ordenProduccionRadicadoId,
                                    'fecha_inicio' => $this->parseDate($item['FECHAINICIALENSAMBLE']),
                                    'fecha_fin' => $this->parseDate($item['FECHAFINALENSAMBLE']),
                                    'total_dias' => $item['DIASENENSAMBLE'] ?? 0,
                                    'ids_ensambladores' => $ensambladoresIds,
                                    'estado' => 1,
                                    'id_usuario_crea' => 2,
                                    'id_usuario_modifica' => 2,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);

                                // Actualizar en ordenes_produccion_radicados (liquidación ensamblaje)
                                DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccionRadicadoId)->update([
                                    'valor_liquidacion_ensamble' => $item['VALORLIQUIDACIONENSAMBLE'] ?? 0,
                                    'fecha_liquidacion_ensamble' => $fechaLiquidacion,
                                ]);
                            }

                            // Crear registros en ordenes_produccion_calidad
                            if (!empty($item['FECHAREVISIÓNBODEGA'] ?? null)) {
                                //necesito que haga una busqueda like en la tabla users para obtener el id del revisador
                                // Buscar el usuario cuyo nombre contenga el valor de REVISADOPORBODEGA
                                $revisador = DB::table('users')
                                    ->where('name', 'like', "%{$item['REVISADOPORBODEGA']}%")
                                    ->first();

                                $revisadorId = $revisador ? $revisador->id : null;

                                if ($revisador) {
                                    // Obtener el nombre completo del usuario
                                    $nombre = $revisador->name;
                                    // Dividir el nombre en palabras usando el espacio como separador
                                    $palabras = explode(" ", $nombre);

                                    // Cantidad de palabras que se quieren procesar (en este ejemplo, dos)
                                    $cantidadPalabras = 2;
                                    $iniciales = '';

                                    // Tomar las primeras $cantidadPalabras y extraer la primera letra de cada una (convertida a mayúsculas)
                                    foreach (array_slice($palabras, 0, $cantidadPalabras) as $palabra) {
                                        if (!empty($palabra)) {
                                            // Concatenar la primera letra en mayúscula
                                            $iniciales .= mb_strtoupper(mb_substr($palabra, 0, 1));
                                        }
                                    }

                                    // Asignar el resultado a $codigo_supervisor
                                    $codigo_supervisor = $iniciales;
                                } else {
                                    $codigo_supervisor = null;
                                }

                                DB::table('ordenes_produccion_calidad')->insert([
                                    'id_orden_produccion' => $ordenProduccionRadicadoId,
                                    'fecha' => $this->parseDate($item['FECHAREVISIÓNBODEGA']),
                                    'ids_revisadores'=> $revisadorId,
                                    'codigo_supervisor' => $codigo_supervisor,
                                    'marca_bodega' => $item['MARCABODEGA'] == 'X' ? 1 : 0,
                                    'ubicacion' => $item['UBICACIÓNBODEGA'] ?? '',
                                    'estado' => 1,
                                    'id_usuario_crea' => 2,
                                    'id_usuario_modifica' => 2,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);

                                // // Actualizar en ordenes_produccion_radicados (estado calidad)
                                // DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccionRadicadoId)->update([
                                //     'estado_calidad' => 2,
                                // ]);
                            }

                            // Crear registros en ordenes_produccion_silicona
                            if (!empty($item['FECHAINICIOSILICONA'] ?? null)) {
                                DB::table('ordenes_produccion_silicona')->insert([
                                    'id_orden_produccion' => $ordenProduccionRadicadoId,
                                    'fecha_inicio' => $this->parseDate($item['FECHAINICIOSILICONA']),
                                    'fecha_fin' => $this->parseDate($item['FECHAFINALSILICONA']),
                                    'cantidad' => $item['CANT.SILICONA'] ?? 0,
                                    'tipo' => $item['TIPOSILICONA'] ?? '',
                                    'total_dias' => $item['DIASENSILICONA'] == 'SIN LIBERAR' ? 0 : ($item['DIASENSILICONA'] ?? 0),
                                    'estado' => 1,
                                    'id_usuario_crea' => 2,
                                    'id_usuario_modifica' => 2,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);

                                // Actualizar en ordenes_produccion_radicados (estado silicona)
                                DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccionRadicadoId)->update([
                                    'estado_silicona' => 2,
                                ]);
                            }

                            // Crear registros en ordenes_produccion_despachos
                            if (!empty($fechaDespacho)) {
                                DB::table('ordenes_produccion_despachos')->insert([
                                    'id_orden_produccion' => $ordenProduccionRadicadoId,
                                    'fecha' => $fechaDespacho,
                                    'numero_remision' => $item['No.REMISIÓN'] ?? '',
                                    'estado' => 1,
                                    'id_usuario_crea' => 2,
                                    'id_usuario_modifica' => 2,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);

                                // Actualizar en ordenes_produccion_radicados (estado despacho)
                                DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccionRadicadoId)->update([
                                    'estado_despacho' => 2,
                                ]);
                            }

                            if (!empty($item['REVISADOPORBODEGA'] ?? null)) {
                                // Actualizar calidad en ordenes_produccion_radicados
                                DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccionRadicadoId)->update([
                                    'revisado_por_calidad' => $item['REVISADOPORBODEGA'],
                                    'fecha_revision_calidad' => $fechaRevisionBodega,
                                    'codigo_supervisor_calidad' => $item['CÓDIGODESUPERVISORBODEGA'] ?? '',
                                    'marca_bodega_calidad' => $item['MARCABODEGA'] == 'X' ? 1 : 0,
                                    'ubicacion_calidad' => $item['UBICACIÓNBODEGA'] ?? '',
                                ]);

                                // Actualizar en ordenes_produccion_radicados (estado calidad)
                                DB::table('ordenes_produccion_radicados')->where('id', $ordenProduccionRadicadoId)->update([
                                    'estado_calidad' => 2,
                                ]);
                            }
                        }
                    } catch (\Exception $e) {
                        $this->error("Error al procesar el item: " . $e->getMessage());
                        Log::error("Error en el item: " . json_encode($item) . " - " . $e->getMessage());
                    }
                }
            });

            // Informar que el lote ha sido procesado
            $this->info('Lote procesado correctamente.');
        }

        $this->info('Todos los lotes han sido procesados.');
    }

    // Función auxiliar para manejar múltiples formatos de fecha
    private function parseDate($dateString)
    {
        $formats = ['d-M-y', 'd/m/y', 'd/m/Y', 'Y-m-d']; // Agregar los formatos que creas necesarios

        foreach ($formats as $format) {
            try {
                return Carbon::createFromFormat($format, $dateString);
            } catch (InvalidFormatException $e) {
                // No hacer nada, probar el siguiente formato
            }
        }

        // Si no se pudo parsear, retorna la fecha actual como fallback
        return now();
    }

    // Funciones auxiliares para determinar los estados
    private function determineEstado($actividad)
    {
        if ($actividad == 'DESPACHADO') return 3;
        if (in_array($actividad, ['DESPACHO', 'ENSAMBLE', 'PINTURA', 'SILICONA', 'TROQUELADO', 'VIDRIO', 'CORTE'])) return 2;
        if (in_array($actividad, ['INOX', 'LAMINA', 'LAMINAS', 'MATERIAL'])) return 3;
        return null;
    }

    private function determineEstadoDespacho($fechaDespacho, $nroRemision)
    {
        return $fechaDespacho && $nroRemision ? 2 : null;
    }

    private function determineEstadoEnsamble($fechaInicioEnsamble, $fechaFinEnsamble)
    {
        return $fechaInicioEnsamble && $fechaFinEnsamble ? 2 : null;
    }

    private function determineEstadoCorte($fechaInicioCorte, $fechaFinCorte)
    {
        return $fechaInicioCorte && $fechaFinCorte ? 2 : null;
    }

    private function determineEstadoTroquelado($fechaInicioTroquelado, $fechaFinTroquelado)
    {
        return $fechaInicioTroquelado && $fechaFinTroquelado ? 2 : null;
    }

    private function determineEstadoLiquidacionEnsamble($fechaLiquidacion)
    {
        return $fechaLiquidacion ? 2 : null;
    }

    private function determineEstadoSilicona($fechaInicioSilicona, $fechaFinSilicona)
    {
        return $fechaInicioSilicona && $fechaFinSilicona ? 2 : null;
    }

    private function determineEstadoCalidad($revisadoPorBodega)
    {
        return $revisadoPorBodega ? 2 : null;
    }

    private function determineCantidadPerfilesUnit($ordenProduccion, $cantidadPerfiles, $cantidadEstructuras)
    {
        // SI ordenproduccion tiene 6 caracteres multiplicar cantidad perfiles x cantidadEstructuras
        if (strlen($ordenProduccion) == 6) {
            return $cantidadPerfiles / $cantidadEstructuras;
        } else {
            return $cantidadPerfiles;
        }
    }

    private function determineIdSistemaProduccion($sistema)
    {
        // buscar en la tabla produccion_sistemas si $sistema esta dentro del campo descripcion, retornar id
        $sistemaProduccion = DB::table('produccion_sistemas')->where('descripcion', 'like', "%$sistema%")->first();
        return $sistemaProduccion ? $sistemaProduccion->id : null;
    }

    private function determineLinea($linea)
    {
        // buscar en la tabla produccion_lineas si $linea esta dentro del campo descripcion, retornar id
        $lineaProduccion = DB::table('produccion_lineas')->where('descripcion', 'like', "%$linea%")->first();
        return $lineaProduccion ? $lineaProduccion->id : null;
    }

    private function determineActividad($actividad) {
        if (in_array($actividad, ['PINTURA'])) return 1;
        if (in_array($actividad, ['CORTE'])) return 2;
        if (in_array($actividad, ['TROQUELADO'])) return 3;
        if (in_array($actividad, ['ENSAMBLE'])) return 4;
        if (in_array($actividad, ['DESPACHO', 'DESPACHADO'])) return 6;
        if (in_array($actividad, ['SILICONA'])) return 7;
        if (in_array($actividad, ['VIDRIO'])) return 8;
        if (in_array($actividad, ['POR REVISAR'])) return 9;
        if (in_array($actividad, ['LAMINAS', 'LAMINA'])) return 10;
        if (in_array($actividad, ['MATERIAL'])) return 11;
        if (in_array($actividad, ['INOX'])) return 12;
    }
}