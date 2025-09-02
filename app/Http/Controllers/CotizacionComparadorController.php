<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\cotizaciones_versiones as CotizacionVersion;
use App\Models\cotizaciones as Cotizacion;
use App\Models\cotizaciones_parametros as CotizacionParametro;
use App\Models\cotizaciones_totales as CotizacionTotal;
use App\Models\cotizaciones_items as CotizacionItem;
use App\Models\cotizaciones_items_totales as CotizacionItemTotal;
use App\Models\cotizaciones_items_composiciones as CotizacionComposicion;
use App\Models\cotizaciones_items_composiciones_lines as CotizacionComposicionLine;
use App\Models\cotizaciones_adicionales as CotizacionAdicional;

/**
 * Controlador para comparar versiones de cotizaciones
 * 
 * Este controlador proporciona funcionalidades para:
 * 1. Comparar dos versiones de cotización completas
 * 2. Generar JSONs de versiones si no existen
 * 3. Obtener solo las diferencias entre versiones
 * 
 * LÓGICA DE COMPARACIÓN:
 * - ITEMS Y ADICIONALES: Busca elementos de la nueva versión que NO coincidan con ninguno de la versión anterior
 * - TOTALES Y PARÁMETROS: Comparación directa entre objetos
 * - Si hay diferencias, retorna el elemento COMPLETO de la nueva versión
 * - Excluye automáticamente campos de auditoría y relaciones
 * - Comparación recursiva para estructuras anidadas
 * 
 * Estructura de datos comparados:
 * - totales: información completa de totales si hay diferencias
 * - items: items completos que tengan cualquier diferencia
 * - adicionales: adicionales completos que tengan diferencias
 * - parametros: parámetros completos si hay diferencias
 * 
 * Rutas disponibles:
 * - GET: CompararVersionesCotizacion/{id_version_actual}/{id_version_nueva}
 * - POST: CompararVersionesCotizacionSoloDiferencias
 * - POST: GenerarJsonsVersionesCotizacion
 */
class CotizacionComparadorController extends Controller
{
    /**
     * Campos que deben ser excluidos de la comparación
     */
    private $camposExcluidos = [
        'id_usuario_crea',
        'id_usuario_modifica', 
        'created_at',
        'updated_at',
        // IDs de registro de base de datos (que no se deben comparar)
        'id',                      // ID del item
        'id_cotizacion',
        'id_cotizacion_item',      // ID en totales del item
        'id_composicion',          // ID de la composición y en lines
        'id_parametros',
        'id_totales_cotizacion',
        'id_version_actual',
        'id_version_origen',
        'porcentaje_equivalente_total'
        // NOTA: Los siguientes SÍ se comparan (configuración de negocio):
        // id_articulo, id_unidad_medida, id_precio, id_precio_mo, 
        // id_tipo_iva, id_configuracion_rango, id_configuracion_cotizacion, id_adicional
    ];

    /**
     * Compara dos versiones de cotización y retorna un array con los cambios
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    // public function compararVersionesCotizacion(Request $request)
    public function compararVersionesCotizacion($idVersionActual, $idVersionNueva)
    {
        try {
            // $datos = json_decode($request->data);
            
            // $idVersionActual = $datos->idVersionActual ?? null;
            // $idVersionNueva = $datos->idVersionNueva ?? null;

            if (!$idVersionActual || !$idVersionNueva) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Se requieren ambas versiones para la comparación.'
                ], 422);
            }

            // Obtener las versiones
            $versionActual = CotizacionVersion::find($idVersionActual);
            $versionNueva = CotizacionVersion::find($idVersionNueva);

            if (!$versionActual || !$versionNueva) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'No se encontró una o ambas versiones especificadas.'
                ], 404);
            }

            // Generar JSONs si no existen
            $datosActuales = $this->obtenerDatosVersion($versionActual);
            $datosNuevos = $this->obtenerDatosVersion($versionNueva);

            // dd($datosActuales, $datosNuevos);

            if (!$datosActuales || !$datosNuevos) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Error al obtener los datos de las versiones.',
                    'datosActuales' => $datosActuales,
                    'datosNuevos' => $datosNuevos
                ], 500);
            }

            // Realizar la comparación
            $cambios = $this->compararDatos($datosActuales, $datosNuevos);

            // if ($cambios['totales'] == null) {
            //     $versionNueva->id_totales_cotizacion = $versionActual->id_totales_cotizacion;
            //     $versionNueva->id_usuario_modifica = auth()->user()->id;
            //     $versionNueva->updated_at = date('Y-m-d H:i:s');
            //     $versionNueva->save();
            // }

            // if ($cambios['items'] == [] || $cambios['items'] == null) {
            //     $versionNueva->ids_items = $versionActual->ids_items;
            //     $versionNueva->id_usuario_modifica = auth()->user()->id;
            //     $versionNueva->updated_at = date('Y-m-d H:i:s');
            //     $versionNueva->save();
            // }

            // if ($cambios['adicionales'] == [] || $cambios['adicionales'] == null) {
            //     $versionNueva->ids_adicionales = $versionActual->ids_adicionales;
            //     $versionNueva->id_usuario_modifica = auth()->user()->id;
            //     $versionNueva->updated_at = date('Y-m-d H:i:s');
            //     $versionNueva->save();
            // }

            // if ($cambios['parametros'] == null) {
            //     $versionNueva->id_parametros = $versionActual->id_parametros;
            //     $versionNueva->id_usuario_modifica = auth()->user()->id;
            //     $versionNueva->updated_at = date('Y-m-d H:i:s');
            //     $versionNueva->save();
            // }

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Comparación realizada exitosamente.',
                'version_actual' => $versionActual->version,
                'version_nueva' => $versionNueva->version,
                'cambios' => $cambios,
                'datos_actuales' => $datosActuales,
                'datos_nuevos' => $datosNuevos
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al comparar las versiones: ' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Obtiene los datos de una versión, generando el JSON si no existe
     * 
     * @param CotizacionVersion $version
     * @return array|null
     */
    private function obtenerDatosVersion($version)
    {
        // Si ya existe el JSON, lo usa
        if (!empty($version->json_cotizacion)) {
            return json_decode($version->json_cotizacion, true);
        }

        // Si no existe, lo genera desde las tablas relacionadas
        $jsonGenerado = $this->generarJsonCotizacionPorVersion($version);
        
        if ($jsonGenerado) {
            // Guardar el JSON generado en la versión para futuras consultas
            $version->json_cotizacion = json_encode($jsonGenerado);
            $version->save();
            
            return $jsonGenerado;
        }

        return null;
    }

    /**
     * Genera el JSON de cotización desde las tablas relacionadas basado en una versión específica
     * 
     * @param CotizacionVersion $version
     * @return array|null
     */
    private function generarJsonCotizacionPorVersion($version)
    {
        try {
            $id_cotizacion = $version->id_cotizacion;

            // 1) Datos principales de la cotización
            $cotizacion = DB::table('cotizaciones')
                ->where('id', $id_cotizacion)
                ->select([
                    'codigo',
                    'id_tercero',
                    'id_obra',
                    'id_clasificacion_cot',
                    'id_clasificacion_obra',
                    'fecha_estimada_contratacion',
                    'fecha_estimada_instalacion',
                    'notas',
                    'estado'
                ])
                ->first();

            if (!$cotizacion) {
                return null;
            }

            // 2) Totales basados en la versión
            $totales = null;
            if ($version->id_totales_cotizacion) {
                $totales = DB::table('cotizaciones_totales')
                    ->where('id', $version->id_totales_cotizacion)
                    ->select([
                        'base',
                        'porcentaje_descuento',
                        'descuento',
                        'sub_total_1',
                        'porcentaje_administracion',
                        'valor_administracion',
                        'porcentaje_imprevistos',
                        'valor_imprevistos',
                        'porcentaje_utilidad',
                        'valor_utilidad',
                        'total_aiu',
                        'sub_total_2',
                        'id_tipo_iva',
                        'porcentaje_iva',
                        'valor_iva',
                        'total'
                    ])
                    ->first();
            }

            // 3) Items basados en los IDs almacenados en la versión
            $items = [];
            if ($version->ids_items) {
                $idsItems = json_decode($version->ids_items, true);
                if (is_array($idsItems) && !empty($idsItems)) {
                    $itemsData = DB::table('cotizaciones_items')
                        ->whereIn('id', $idsItems)
                        ->select([
                            'id',
                            'referencia',
                            'serie',
                            'cantidad',
                            'largo',
                            'alto',
                            'area_unit',
                            'area_total',
                            'area_composiciones_unit',
                            'area_composiciones_total',
                            'ubicacion',
                            'valor_unit',
                            'valor_m2',
                            'valor_total',
                            'notas',
                        ])
                        ->get();

                    foreach ($itemsData as $item) {
                        $itemArray = (array)$item;
                        
                        // Obtener totales del item
                        $itemArray['totales'] = DB::table('cotizaciones_items_totales')
                            ->where('id_cotizacion_item', $item->id)
                            ->select([
                                'id',
                                'id_cotizacion_item',
                                'vlr_unit_ventaneria',
                                'vlr_total_ventaneria',
                                'vlr_unit_perfiles',
                                'vlr_total_perfiles',
                                'vlr_unit_accesorios',
                                'vlr_total_accesorios',
                                'vlr_unit_vidrios',
                                'vlr_total_vidrios',
                                'vlr_unitario_materiales',
                                'vlr_total_materiales',
                                'vlr_unit_mano_obra_ensamble',
                                'vlr_total_mano_obra_ensamble',
                                'vlr_unit_mano_obra_instalacion',
                                'vlr_total_mano_obra_instalacion',
                                'vlr_unit_costo_neto',
                                'vlr_total_costo_neto',
                                'vlr_unit_gastos_generales',
                                'vlr_total_gastos_generales',
                                'vlr_unit_costo_industrial',
                                'vlr_total_costo_industrial',
                                'vlr_unit_comision',
                                'vlr_total_comision',
                                'sub_total_1_unit',
                                'sub_total_1_total',
                                'vlr_unit_aiu',
                                'vlr_total_aiu',
                                'vlr_unit_viatico',
                                'vlr_total_viatico',
                                'vlr_unit_incremento',
                                'vlr_total_incremento',
                                'sub_total_2_unit',
                                'sub_total_2_total',
                                'vlr_unit_iva',
                                'vlr_total_iva',
                                'vlr_unit',
                                'vlr_total',
                                'porcentaje_equivalente_total',
                                'costo_directo',
                            ])
                            ->first();

                        // Obtener composiciones del item
                        $composiciones = DB::table('cotizaciones_items_composiciones')
                            ->where('id_cotizacion_item', $item->id)
                            ->select([
                                'id',
                                'area_total',
                                'valor_total',
                            ])
                            ->get();

                        $composicionesArray = [];
                        foreach ($composiciones as $composicion) {
                            $composicionArray = (array)$composicion;
                            
                            // Obtener lines de la composición
                            $lines = DB::table('cotizaciones_items_composiciones_lines')
                                ->where('id_composicion', $composicion->id)
                                ->select([
                                    'id',
                                    'id_composicion',
                                    'tipo',
                                    'id_articulo',
                                    'tipologia',
                                    'cantidad',
                                    'largo',
                                    'alto',
                                    'id_unidad_medida',
                                    'total',
                                    'suma_m2',
                                    'id_precio',
                                    'valor_unit',
                                    'valor_total',
                                    'id_precio_mo',
                                    'valor_unit_mo',
                                    'valor_total_mo',
                                    'notas',
                                ])
                                ->get()
                                ->toArray();

                            $composicionArray['lines'] = $lines;
                            $composicionesArray[] = $composicionArray;
                        }

                        $itemArray['composiciones'] = $composicionesArray;
                        $items[] = $itemArray;
                    }
                }
            }

            // 4) Adicionales basados en los IDs almacenados en la versión
            $adicionales = [];
            if ($version->ids_adicionales) {
                $idsAdicionales = json_decode($version->ids_adicionales, true);
                if (is_array($idsAdicionales) && !empty($idsAdicionales)) {
                    $adicionales = DB::table('cotizaciones_adicionales')
                        ->whereIn('id', $idsAdicionales)
                        ->select([
                            'id_adicional',
                            'valor_total',
                        ])
                        ->get()
                        ->toArray();
                }
            }

            // 5) Parámetros basados en la versión
            $parametros = null;
            if ($version->id_parametros) {
                $parametros = DB::table('cotizaciones_parametros')
                    ->where('id', $version->id_parametros)
                    ->select([
                        'id_tipo_iva',
                        'id_configuracion_rango',
                        'id_configuracion_cotizacion',
                        'has_residente_tiempo_completo',
                        'has_contenedor',
                        'has_viaticos_personal',
                    ])
                    ->first();
            }

            $version->json_cotizacion = json_encode([
                // 'cotizacion' => $cotizacion,
                'totales' => $totales,
                'items' => $items,
                'adicionales' => $adicionales,
                'parametros' => $parametros
            ]);
            $version->save();

            // Armar estructura final
            return [
                // 'cotizacion' => $cotizacion,
                'totales' => $totales,
                'items' => $items,
                'adicionales' => $adicionales,
                'parametros' => $parametros
            ];

        } catch (\Throwable $th) {
            dd($th);
            return null;
        }
    }

    /**
     * Genera el JSON para todas las versiones de una cotización que no lo tengan
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function generarJsonsVersionesCotizacion(Request $request)
    {
        try {
            $datos = json_decode($request->data);
            $idCotizacion = $datos->idCotizacion ?? null;

            if (!$idCotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Se requiere el ID de la cotización.'
                ], 422);
            }

            // Obtener todas las versiones sin JSON
            $versionesSinJson = CotizacionVersion::where('id_cotizacion', $idCotizacion)
                ->where(function($query) {
                    $query->whereNull('json_cotizacion')
                          ->orWhere('json_cotizacion', '');
                })
                ->get();

            $procesadas = 0;
            $errores = [];

            foreach ($versionesSinJson as $version) {
                try {
                    $jsonGenerado = $this->generarJsonCotizacionPorVersion($version);
                    
                    if ($jsonGenerado) {
                        $version->json_cotizacion = json_encode($jsonGenerado);
                        $version->save();
                        $procesadas++;
                    } else {
                        $errores[] = "Error generando JSON para versión {$version->version}";
                    }
                } catch (\Throwable $e) {
                    $errores[] = "Error en versión {$version->version}: " . $e->getMessage();
                }
            }

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => "Proceso completado. {$procesadas} versiones procesadas.",
                'versiones_procesadas' => $procesadas,
                'total_versiones' => count($versionesSinJson),
                'errores' => $errores
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al generar JSONs: ' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Compara dos estructuras de datos JSON y retorna las diferencias
     * 
     * @param array $datosActuales
     * @param array $datosNuevos
     * @return array
     */
    private function compararDatos($datosActuales, $datosNuevos)
    {
        $diferencias = [];

        // Comparar totales
        $diferencias['totales'] = $this->compararTotales($datosActuales['totales'] ?? null, $datosNuevos['totales'] ?? null);

        // Comparar items
        $diferencias['items'] = $this->compararItems($datosActuales['items'] ?? [], $datosNuevos['items'] ?? []);

        // Comparar adicionales
        $diferencias['adicionales'] = $this->compararAdicionales($datosActuales['adicionales'] ?? [], $datosNuevos['adicionales'] ?? []);

        // Comparar parametros
        $diferencias['parametros'] = $this->compararParametros($datosActuales['parametros'] ?? null, $datosNuevos['parametros'] ?? null);

        return $diferencias;
    }

    /**
     * Compara los totales entre dos versiones
     * 
     * @param object|null $totalesActuales
     * @param object|null $totalesNuevos
     * @return array|null
     */
    private function compararTotales($totalesActuales, $totalesNuevos)
    {
        if (!$totalesNuevos) {
            return null;
        }

        if (!$totalesActuales) {
            return $this->limpiarCamposExcluidos((array) $totalesNuevos);
        }

        // Comparar si son iguales - si hay diferencias, retornar totales completos
        if (!$this->sonIguales((array) $totalesActuales, (array) $totalesNuevos)) {
            return $this->limpiarCamposExcluidos((array) $totalesNuevos);
        }

        return null;
    }

    /**
     * Compara los items entre dos versiones
     * Busca en la nueva versión los items que NO coincidan con ninguno de la versión anterior
     * 
     * @param array $itemsActuales
     * @param array $itemsNuevos
     * @return array
     */
    private function compararItems($itemsActuales, $itemsNuevos)
    {
        $itemsDiferentes = [];

        // Para cada item de la nueva versión, verificar si coincide con alguno de la versión actual
        foreach ($itemsNuevos as $itemNuevo) {
            $coincideConAlguno = false;
            
            // Buscar si este item coincide con alguno de la versión actual
            foreach ($itemsActuales as $itemActual) {
                if ($this->sonIguales($itemActual, $itemNuevo)) {
                    $coincideConAlguno = true;
                    break;
                }
            }
            
            // Si no coincide con ninguno, agregarlo a las diferencias
            if (!$coincideConAlguno) {
                $itemsDiferentes[] = $this->limpiarCamposExcluidos($itemNuevo);
            }
        }

        return $itemsDiferentes;
    }

    /**
     * Compara si dos elementos son iguales excluyendo campos específicos
     * 
     * @param array $elemento1
     * @param array $elemento2
     * @return bool
     */
    private function sonIguales($elemento1, $elemento2)
    {
        // Limpiar campos excluidos de ambos elementos
        $elemento1Limpio = $this->limpiarCamposExcluidosRecursivo($elemento1);
        $elemento2Limpio = $this->limpiarCamposExcluidosRecursivo($elemento2);
        
        // Para debugging temporal - comentar después
        if (isset($elemento1['referencia'])) {
            \Log::info('Comparando item ' . $elemento1['referencia']);
            \Log::info('Elemento1 limpio: ' . json_encode($elemento1Limpio));
            \Log::info('Elemento2 limpio: ' . json_encode($elemento2Limpio));
        }
        
        // Comparar usando serialización para comparación profunda
        return serialize($elemento1Limpio) === serialize($elemento2Limpio);
    }



    /**
     * Compara los adicionales entre dos versiones
     * Busca en la nueva versión los adicionales que NO coincidan con ninguno de la versión anterior
     * 
     * @param array $adicionalesActuales
     * @param array $adicionalesNuevos
     * @return array
     */
    private function compararAdicionales($adicionalesActuales, $adicionalesNuevos)
    {
        $adicionalesDiferentes = [];

        // Para cada adicional de la nueva versión, verificar si coincide con alguno de la versión actual
        foreach ($adicionalesNuevos as $adicionalNuevo) {
            $coincideConAlguno = false;
            
            // Buscar si este adicional coincide con alguno de la versión actual
            foreach ($adicionalesActuales as $adicionalActual) {
                if ($this->sonIguales((array) $adicionalActual, (array) $adicionalNuevo)) {
                    $coincideConAlguno = true;
                    break;
                }
            }
            
            // Si no coincide con ninguno, agregarlo a las diferencias
            if (!$coincideConAlguno) {
                $adicionalesDiferentes[] = (array) $adicionalNuevo;
            }
        }

        return $adicionalesDiferentes;
    }



    /**
     * Compara los parametros entre dos versiones
     * 
     * @param object|null $parametrosActuales
     * @param object|null $parametrosNuevos
     * @return array|null
     */
    private function compararParametros($parametrosActuales, $parametrosNuevos)
    {
        if (!$parametrosNuevos) {
            return null;
        }

        if (!$parametrosActuales) {
            return $this->limpiarCamposExcluidos((array) $parametrosNuevos);
        }

        // Comparar si son iguales - si hay diferencias, retornar parámetros completos
        if (!$this->sonIguales((array) $parametrosActuales, (array) $parametrosNuevos)) {
            return $this->limpiarCamposExcluidos((array) $parametrosNuevos);
        }

        return null;
    }

    /**
     * Elimina campos excluidos de un array
     * 
     * @param array $datos
     * @return array
     */
    private function limpiarCamposExcluidos($datos)
    {
        $datosLimpios = [];

        foreach ($datos as $campo => $valor) {
            if (!in_array($campo, $this->camposExcluidos)) {
                $datosLimpios[$campo] = $valor;
            }
        }

        return $datosLimpios;
    }

    /**
     * Elimina campos excluidos de un array de forma recursiva
     * 
     * @param mixed $datos
     * @return mixed
     */
    private function limpiarCamposExcluidosRecursivo($datos)
    {
        // Si es un objeto, convertir a array
        if (is_object($datos)) {
            $datos = (array) $datos;
        }
        
        // Si no es array, retornar tal como está
        if (!is_array($datos)) {
            return $datos;
        }

        $datosLimpios = [];

        foreach ($datos as $campo => $valor) {
            if (!in_array($campo, $this->camposExcluidos)) {
                if (is_array($valor) || is_object($valor)) {
                    $datosLimpios[$campo] = $this->limpiarCamposExcluidosRecursivo($valor);
                } else {
                    $datosLimpios[$campo] = $valor;
                }
            }
        }

        return $datosLimpios;
    }

    /**
     * Versión alternativa de comparación que retorna solo las diferencias sin los datos completos
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function compararVersionesCotizacionSoloDiferencias(Request $request)
    {
        try {
            $datos = json_decode($request->data);
            
            $idVersionActual = $datos->idVersionActual ?? null;
            $idVersionNueva = $datos->idVersionNueva ?? null;

            if (!$idVersionActual || !$idVersionNueva) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Se requieren ambas versiones para la comparación.'
                ], 422);
            }

            // Obtener las versiones
            $versionActual = CotizacionVersion::find($idVersionActual);
            $versionNueva = CotizacionVersion::find($idVersionNueva);

            if (!$versionActual || !$versionNueva) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'No se encontró una o ambas versiones especificadas.'
                ], 404);
            }

            // Generar JSONs si no existen
            $datosActuales = $this->obtenerDatosVersion($versionActual);
            $datosNuevos = $this->obtenerDatosVersion($versionNueva);

            if (!$datosActuales || !$datosNuevos) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Error al obtener los datos de las versiones.'
                ], 500);
            }

            // Realizar la comparación
            $cambios = $this->compararDatos($datosActuales, $datosNuevos);

            // Verificar si hay cambios
            $hayCambios = !empty(array_filter($cambios, function($valor) {
                return !empty($valor);
            }));

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => $hayCambios ? 'Se encontraron diferencias entre las versiones.' : 'No se encontraron diferencias entre las versiones.',
                'version_actual' => $versionActual->version,
                'version_nueva' => $versionNueva->version,
                'hay_cambios' => $hayCambios,
                'diferencias' => $cambios
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'Error al comparar las versiones: ' . $th->getMessage()
            ], 500);
        }
    }

    
}
