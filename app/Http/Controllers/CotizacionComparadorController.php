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
        // Campos de relación (IDs de foreign keys)
        'id',
        'id_cotizacion',
        'id_cotizacion_item',
        'id_composicion',
        'id_parametros',
        'id_totales_cotizacion',
        'id_version_actual',
        'id_version_origen'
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

            if (!$datosActuales || !$datosNuevos) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Error al obtener los datos de las versiones.'
                ], 500);
            }

            // Realizar la comparación
            // $cambios = $this->compararDatos($datosActuales, $datosNuevos);

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Comparación realizada exitosamente.',
                'version_actual' => $versionActual->version,
                'version_nueva' => $versionNueva->version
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
                    'id',
                    'codigo',
                    'id_tercero',
                    'id_obra',
                    'id_clasificacion_cot',
                    'id_clasificacion_obra',
                    'fecha_estimada_contratacion',
                    'fecha_estimada_instalacion',
                    'id_tipo_iva',
                    'id_configuracion_rango',
                    'id_configuracion_cotizacion',
                    'has_residente_tiempo_completo',
                    'has_contenedor',
                    'has_viaticos_personal',
                    'notas',
                    'id_version_actual',
                    'estado',
                    'id_usuario_crea',
                    'created_at',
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
                        'id',
                        'id_cotizacion',
                        'cant_items',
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
                        'total',
                        'estado',
                        'id_usuario_crea',
                        'created_at',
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
                            'id_cotizacion',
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
                            'estado',
                            'id_usuario_crea',
                            'created_at',
                        ])
                        ->get();

                    foreach ($itemsData as $item) {
                        $itemArray = (array)$item;
                        
                        // Obtener totales del item
                        $itemArray['totales'] = DB::table('cotizaciones_items_totales')
                            ->where('id_cotizacion_item', $item->id)
                            ->select([
                                'id',
                                'id_cotizacion',
                                'id_cotizacion_item',
                                'id_configuracion_cotizacion',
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
                                'estado',
                                'id_usuario_crea',
                                'created_at',
                            ])
                            ->first();

                        // Obtener composiciones del item
                        $composiciones = DB::table('cotizaciones_items_composiciones')
                            ->where('id_cotizacion_item', $item->id)
                            ->select([
                                'id',
                                'id_cotizacion_item',
                                'area_total',
                                'valor_total',
                                'estado',
                                'id_usuario_crea',
                                'created_at',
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
                                    'estado',
                                    'id_usuario_crea',
                                    'created_at',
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
                            'id',
                            'id_cotizacion',
                            'id_adicional',
                            'valor_total',
                            'estado',
                            'id_usuario_crea',
                            'created_at'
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
                        'id',
                        'id_cotizacion',
                        'id_tipo_iva',
                        'id_configuracion_rango',
                        'id_configuracion_cotizacion',
                        'has_residente_tiempo_completo',
                        'has_contenedor',
                        'has_viaticos_personal',
                        'estado',
                        'id_usuario_crea',
                        'created_at'
                    ])
                    ->first();
            }

            $version->json_cotizacion = json_encode([
                'cotizacion' => $cotizacion,
                'totales' => $totales,
                'items' => $items,
                'adicionales' => $adicionales,
                'parametros' => $parametros
            ]);
            $version->save();

            // Armar estructura final
            return [
                'cotizacion' => $cotizacion,
                'totales' => $totales,
                'items' => $items,
                'adicionales' => $adicionales,
                'parametros' => $parametros
            ];

        } catch (\Throwable $th) {
            \Log::error('Error generando JSON de cotización: ' . $th->getMessage());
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
}
