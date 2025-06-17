<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\cotizaciones as Cotizacion;
use App\Models\terceros as Tercero;
use App\Models\cotizaciones_items as CotizacionItem;
use App\Models\sistemas as Sistema;
use App\Models\sistemas_categorias as SistemaCategoria;
use App\Models\sistemas_tipologias as SistemaTipologia;
use App\Models\precios_tipologias as PrecioTipologia;
use App\Models\precios_tipologias_lines as PrecioTipologiaLine;
use App\Models\cotizaciones_items_composiciones as CotizacionItemComposicion;
use App\Models\cotizaciones_items_composiciones_lines as CotizacionItemComposicionLine;



date_default_timezone_set('America/Bogota');

class CotizacionesController extends Controller
{

    public function index() {
        return view('cotizaciones.index');
    }

    public function CrearCotizacion() {
        try {

            $cotizacion = new Cotizacion();
            $cotizacion->id_version_actual = 0;
            $cotizacion->estado = 0;
            $cotizacion->id_usuario_crea = auth()->user()->id;
            $cotizacion->created_at = date('Y-m-d H:i:s');
            $cotizacion->updated_at = date('Y-m-d H:i:s');
            $cotizacion->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Cotización creada exitosamente.',
                'id_cotizacion' => $cotizacion->id
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo crear la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerDatosInicialesCotizacion() {
        try {
            $terceros = Tercero::select(
                'id',
                'nombreCompletoBusqueda',
                'identificacion',
                'telefono'
            )->get();

            $municipios = DB::table('municipios')
                ->selectRaw('id_municipio as id, municipio as nombre, departamento_id')
                ->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Datos obtenidos exitosamente.',
                'terceros' => $terceros,
                'municipios' => $municipios
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo obtener los datos. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function GuardarInformacionGeneralCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $cotizacion = Cotizacion::find($datos->idCotizacion);
            
            if (!$cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Cotización no encontrada.'
                ]);
            }

            $cotizacion->id_tercero = $datos->idTercero;
            $cotizacion->id_obra = $datos->idObra;
            $cotizacion->id_clasificacion_cot = $datos->clasificacionCot;
            $cotizacion->id_clasificacion_obra = $datos->clasificacionObra;
            $cotizacion->fecha_estimada_contratacion = $datos->fechaContratacion;
            $cotizacion->fecha_estimada_instalacion = $datos->fechaInstalacion;
            $cotizacion->notas = $datos->notas;
            $cotizacion->id_usuario_modifica = auth()->user()->id;
            $cotizacion->updated_at = date('Y-m-d H:i:s');
            $cotizacion->save();


            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Información general de la cotización guardada exitosamente.'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo guardar la información general. Error: ' . $th->getMessage()
            ]);
        }
        
    }

    public function CrearNuevoItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $cotizacionItem = new CotizacionItem();
            $cotizacionItem->id_cotizacion = $datos->idCotizacion;
            $cotizacionItem->referencia = trim($datos->ref) ?: 'sin definir';
            $cotizacionItem->ubicacion = trim($datos->ubicacion) ?: 'sin definir';
            $cotizacionItem->serie = 'sin definir';
            $cotizacionItem->cantidad = $datos->cantidad;
            $cotizacionItem->largo = $datos->largo;
            $cotizacionItem->alto = $datos->alto;

            $area_unit = ($datos->largo * $datos->alto) / 1000000; // area de mm a m2
            $area_total = $area_unit * $datos->cantidad;

            $cotizacionItem->area_unit = $area_unit;
            $cotizacionItem->area_total = $area_total;
            $cotizacionItem->valor_unit = 0;
            $cotizacionItem->valor_total = 0;
            $cotizacionItem->notas = $datos->notas;
            $cotizacionItem->estado = 0;
            $cotizacionItem->id_usuario_crea = auth()->user()->id;
            $cotizacionItem->created_at = date('Y-m-d H:i:s');
            $cotizacionItem->id_usuario_modifica = auth()->user()->id;
            $cotizacionItem->updated_at = date('Y-m-d H:i:s');
            $cotizacionItem->save();


            // Preparar el item para la respuesta y usarlo en el JS
            $item = [
                'id' => $cotizacionItem->id,
                'referencia' => $cotizacionItem->referencia,
                'serie' => $cotizacionItem->serie,
                'ubicacion' => $cotizacionItem->ubicacion,
                'cantidad' => $cotizacionItem->cantidad,
                'largo' => $cotizacionItem->largo,
                'alto' => $cotizacionItem->alto,
                'area_unit' => $cotizacionItem->area_unit,
                'area_total' => $cotizacionItem->area_total,
                'valor_unit' => $cotizacionItem->valor_unit,
                'valor_total' => $cotizacionItem->valor_total,
                'notas' => $cotizacionItem->notas,
                'estado' => $cotizacionItem->estado,
            ];



            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Item de cotización creado exitosamente.',
                'item' => $item
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo crear el item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ListarCategoriasArticulo(Request $request) {
        try {
            $datos = json_decode($request->data);

            $sistemas = Sistema::select(
                'id',
                'id_sistema_categoria',
                'descripcion',
                'nombre_adjunto',
                'url_adjunto'
            )->get();

            $sistemas_categorias = SistemaCategoria::select(
                'id',
                'descripcion'
            )->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Artículos obtenidos exitosamente.',
                'sistemas' => $sistemas,
                'sistemas_categorias' => $sistemas_categorias
            ]);

            
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los artículos. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ListarTipologiasPorSistema(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_sistema = $datos->idSistema;

            $tipologias = SistemaTipologia::select(
                'id',
                'id_sistema',
                'descripcion',
            )->where('id_sistema', $id_sistema)->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Tipologías obtenidas exitosamente.',
                'tipologias' => $tipologias
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener las tipologías. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function CalcularValoresItemComposicionLine(Request $request) {
        try {
            $datos = json_decode($request->data);

            $tipo_articulo = $datos->tipoArticulo;
            $id_articulo   = (int) $datos->idArticulo;
            $id_tipologia = (int) $datos->idTipologia;
            $cantidad     = (float) $datos->cantidad;
            $largo        = (float) $datos->largo;
            $alto         = (float) $datos->alto;

            if ($tipo_articulo == 'ventaneria') {

                // 2) Obtén la lista de precios padre (ya lo hiciste):
                $lista_precios = PrecioTipologia::where('id_sistema',   $id_articulo)
                    ->where('id_tipologia', $id_tipologia)
                    ->where('estado',       1)
                    ->first();
    
                if (! $lista_precios) {
                    return response()->json([
                        'status'  => 'error',
                        'titulo'  => 'No hay lista de precios',
                        'mensaje' => "No se encontró ninguna lista de precios activa para sistema {$id_articulo} y tipología {$id_tipologia}."
                    ]);
                }
    
                // 3) Busca la “fila” de precio que más se ajuste a tu alto y tu largo
                // A. Encuentra primero el 'alto' inmediato superior o igual:
                $altoMatch = PrecioTipologiaLine::where('id_precio_tipologia', $lista_precios->id)
                    ->where('alto', '>=', $alto)
                    ->orderBy('alto', 'asc')
                    ->limit(1)
                    ->pluck('alto')
                    ->first();
    
                // Si no hay ningún registro con alto >= $alto, usa el máximo disponible (último):
                if (is_null($altoMatch)) {
                    $altoMatch = PrecioTipologiaLine::where('id_precio_tipologia', $lista_precios->id)
                        ->orderBy('alto', 'desc')
                        ->limit(1)
                        ->pluck('alto')
                        ->first();
                
                }
    
                // B. Haz lo mismo para el 'largo':
                $largoMatch = PrecioTipologiaLine::where('id_precio_tipologia', $lista_precios->id)
                    ->where('largo', '>=', $largo)
                    ->orderBy('largo', 'asc')
                    ->limit(1)
                    ->pluck('largo')
                    ->first();
    
                if (is_null($largoMatch)) {
                    $largoMatch = PrecioTipologiaLine::where('id_precio_tipologia', $lista_precios->id)
                        ->orderBy('largo', 'desc')
                        ->limit(1)
                        ->pluck('largo')
                        ->first();
                }
    
                $diferenciaAlto = $altoMatch - $alto;
                $diferenciaLargo = $largoMatch - $largo;
                
                if (($diferenciaLargo > 50 || $diferenciaLargo < -50) || 
                    ($diferenciaAlto > 50 || $diferenciaAlto < -50)) {
                    $fueraDeRango = true;
                } else {
                    $fueraDeRango = false;
                }
    
                // C. Ahora, con esas dos medidas (“altoMatch” y “largoMatch”), busca el registro exacto:
                $filaPrecio = PrecioTipologiaLine::where('id_precio_tipologia', $lista_precios->id)
                    ->where('alto',  $altoMatch)
                    ->where('largo', $largoMatch)
                    ->first();
    
                if (! $filaPrecio) {
                    return response()->json([
                        'status'  => 'error',
                        'titulo'  => 'Precio no encontrado',
                        'mensaje' => "No se encontró una fila de precio para alto={$altoMatch} y largo={$largoMatch}."
                    ]);
                }
    
                // 4) Ahora tienes el precio unitario
                $precioUnitario = $filaPrecio->precio;   // o aplica porcentaje, is_import, etc.
    
                // Ejemplo: si el precio es “por metro cuadrado” y quieres multiplicar por área:
                $total_m2 = (($largo * $alto) / 1_000_000) * $cantidad; // Convertir mm² a m²
                // (supongamos que $largo y $alto vienen en mm, de ahí dividir por 1e6 para m²)
    
                $valorTotal = $precioUnitario * $cantidad;



                return response()->json([
                    'status'        => 'success',
                    'alto_seleccionado'  => $altoMatch,
                    'largo_seleccionado' => $largoMatch,
                    'precio_unitario'    => $precioUnitario,
                    'valor_total'        => $valorTotal,
                    'fuera_de_rango'     => $fueraDeRango,
                    'total' => $total_m2,
                ]);

                
            }
            elseif ($tipo_articulo == 'accesorio') {
                $accesorio = DB::table('accesorios')
                    ->where('id', $id_articulo)
                    ->first();
                
                $id_unidad_medida = $accesorio->id_unidad ?? 0;

                $precio_und = $accesorio->precio_und ?? 0;

                if ($id_unidad_medida == 9) { // M2
                    $cantidad = ($largo * $alto) / 1_000_000 * $cantidad; // Convertir mm² a m²
                } elseif ($id_unidad_medida == 17) { // ML
                    $cantidad = $largo / 1000 * $cantidad; // Convertir mm a metros
                } else {
                    // Si no es M2 ni ML, se asume que es una unidad simple
                    $cantidad = $cantidad;
                }

                $valor_total = $precio_und * $cantidad;
                
                return response()->json([
                    'status' => 'success',
                    'titulo' => 'Éxito',
                    'mensaje' => 'Accesorio obtenido exitosamente.',
                    'precio_uni' => $accesorio->precio_und,
                    'valor_total' => $valor_total,
                    'total' => $cantidad
                ]);
            }
            elseif ($tipo_articulo == 'perfil') {
                $perfil = DB::table('perfiles')
                    ->where('id', $id_articulo)
                    ->first();

                    
                $precio_final = $perfil->precio_final ?? 0;
                $total_metros = ($largo / 1000) * $cantidad; // Convertir mm a metros
                $valor_total = $precio_final * $total_metros;

                return response()->json([
                    'status' => 'success',
                    'titulo' => 'Éxito',
                    'mensaje' => 'Perfil obtenido exitosamente.',
                    'precio_uni' => $perfil->precio_final,
                    'valor_total' => $valor_total,
                    'total' => $total_metros
                ]);
            }
            elseif ($tipo_articulo == 'vidrio') {

                $vidrio = DB::table('vidrios_paneles')
                    ->where('id', $id_articulo)
                    ->first();
                
                $precio_m2 = $vidrio->valorM2 ?? 0;
                $total_m2 = (($largo * $alto) / 1_000_000) * $cantidad; // Convertir mm² a m²
                $valor_total = $precio_m2 * $total_m2;

                return response()->json([
                    'status' => 'success',
                    'titulo' => 'Éxito',
                    'mensaje' => 'Vidrio obtenido exitosamente.',
                    'precio_uni' => $vidrio->valorM2,
                    'valor_total' => $valor_total,
                    'total' => $total_m2
                ]);
            }
            
        }
        catch (\Throwable $th) {
            return response()->json([
                'status'  => 'error',
                'titulo'  => 'Error',
                'mensaje' => 'Ocurrió un error al calcular el valor total. Error: ' . $th->getMessage()
            ]);
        }
    }




    // ============ Artículos de Item de Cotización ============

    public function ObtenerArticulosItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $articulos_item = CotizacionItemComposicion::where('id_cotizacion_item', $datos->idItem)->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Artículos obtenidos exitosamente.',
                'articulos_item' => $articulos_item
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los artículos del item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function CrearArticuloItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $articulo = new CotizacionItemComposicion();
            $articulo->id_cotizacion_item = $datos->idItem;
            $articulo->area_total = 0.00;
            $articulo->valor_total = 0.00;
            $articulo->estado = 1;
            $articulo->id_usuario_crea = auth()->user()->id;
            $articulo->created_at = date('Y-m-d H:i:s');
            $articulo->id_usuario_modifica = auth()->user()->id;
            $articulo->updated_at = date('Y-m-d H:i:s');
            $articulo->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Artículo creado exitosamente.',
                'articulo' => $articulo
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo crear el artículo del item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerLinesArticuloItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $lines_articulo = CotizacionItemComposicionLine::where('id_articulo', $datos->idArticulo)->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Lines del artículo obtenidos exitosamente.',
                'lines_articulo' => $lines_articulo
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los lines del artículo de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function CrearLineArticuloItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $line_articulo = new CotizacionItemComposicionLine();
            $line_articulo->id_articulo = $datos->idArticulo;
            $line_articulo->id_usuario_crea = auth()->user()->id;
            $line_articulo->created_at = date('Y-m-d H:i:s');
            $line_articulo->id_usuario_modifica = auth()->user()->id;
            $line_articulo->updated_at = date('Y-m-d H:i:s');
            $line_articulo->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Line del artículo creado exitosamente.',
                'line_articulo' => $line_articulo
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo crear el line del artículo de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ListarArticulosPorTipo(Request $request) {
        try {
            $datos = json_decode($request->data);
            $tipo_articulo = $datos -> tipoArticulo;

            // if ($tipo_articulo == 'ventaneria') {

            //     $articulos = DB::table('sistemas')
            //         ->join('sistemas_categorias', 'sistemas.id_sistema_categoria', '=', 'sistemas_categorias.id')
            //         ->select([
            //             'sistemas.id as id_articulo',
            //             'sistemas.descripcion',
            //             'sistemas_categorias.descripcion as categoria',
            //             DB::raw('9 as id_unidad_medida'),  // Unidad: M2 de tabla unidades
            //         ])
            //         ->get();

            // } elseif ($tipo_articulo == 'accesorio') {
            //     $articulos = DB::table('accesorios as a')
            //         ->join('accesorios_categorias as c', 'a.id_categoria', '=', 'c.id')
            //         ->join('unidades as u',              'a.id_unidad',     '=', 'u.id')
            //         ->select([
            //             'c.descripcion AS categoria',
            //             DB::raw("CONCAT(a.referencia, ' ', a.descripcion) AS descripcion"),
            //             'a.id           AS id_articulo',
            //             'a.id_unidad    AS id_unidad_medida',
            //         ])
            //         ->get();
                
            // } elseif ($tipo_articulo == 'perfil') {
            //     $articulos = DB::table('perfiles')
            //         ->select(
            //             'id as id_articulo',
            //             DB::raw('17 as id_unidad_medida'), // Unidad: ML de tabla unidades
            //             DB::raw("'PERFIL' as categoria"),
            //             DB::raw("CONCAT( referencia , ' ', descripcion) AS descripcion"),

            //         )->get();
                
            // } elseif ($tipo_articulo == 'vidrio' ) {
                
            //     $articulos = DB::table('vidrios_paneles')
            //         ->select(
            //             'id as id_articulo',
            //             'descripcion',
            //             DB::raw("9 as id_unidad_medida"), // Unidad: M2 de tabla unidades
            //             DB::raw("'VIDRIO' as categoria"), // Unidad: M2 de tabla unidades
            //         )->get();

            // } else {
            //     return response()->json([
            //         'status' => 'error',
            //         'titulo' => 'Error',
            //         'mensaje' => 'Tipo de artículo no válido.'
            //     ]);
            // }

            if ($tipo_articulo == 'ventaneria') {

                // Para ventanería siempre usas la unidad 9
                $articulos = DB::table('sistemas')
                    ->join('sistemas_categorias', 'sistemas.id_sistema_categoria', '=', 'sistemas_categorias.id')
                    // Unimos con unidades filtrando por el id constante
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('9'));
                    })
                    ->select([
                        'sistemas.id as id_articulo',
                        'sistemas.descripcion',
                        'sistemas_categorias.descripcion as categoria',
                        DB::raw('9 as id_unidad_medida'),
                        'u.codigo as unidad_medida',
                    ])
                    ->get();
            
            } elseif ($tipo_articulo == 'accesorio') {
            
                // Aquí ya unes con unidades por el FK real
                $articulos = DB::table('accesorios as a')
                    ->join('accesorios_categorias as c', 'a.id_categoria', '=', 'c.id')
                    ->join('unidades as u',              'a.id_unidad',     '=', 'u.id')
                    ->select([
                        'c.descripcion AS categoria',
                        DB::raw("CONCAT(a.referencia, ' ', a.descripcion) AS descripcion"),
                        'a.id           AS id_articulo',
                        'a.id_unidad    AS id_unidad_medida',
                        'u.codigo       AS unidad_medida',
                    ])
                    ->get();
            
            } elseif ($tipo_articulo == 'perfil') {
            
                // Para perfil usas la unidad 17
                $articulos = DB::table('perfiles')
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('17'));
                    })
                    ->select([
                        'perfiles.id as id_articulo',  
                        DB::raw('17 as id_unidad_medida'),
                        'u.codigo as unidad_medida',
                        DB::raw("'PERFIL' as categoria"),
                        // califica referencia y descripción:
                        DB::raw("CONCAT(perfiles.referencia, ' ', perfiles.descripcion) AS descripcion"),
                    ])
                    ->get();

            
            } elseif ($tipo_articulo == 'vidrio') {
            
                // Para vidrio usas la unidad 9
                $articulos = DB::table('vidrios_paneles')
                    ->join('unidades as u', function($join) {
                        $join->on('u.id', '=', DB::raw('9'));
                    })
                    ->select([
                        'vidrios_paneles.id        AS id_articulo',      // tabla calificada
                        'vidrios_paneles.descripcion',                   // calificado por seguridad aunque no ambigua
                        DB::raw('9 AS id_unidad_medida'),
                        'u.codigo                  AS unidad_medida',
                        DB::raw("'VIDRIO' AS categoria"),
                    ])
                    ->get();

            
            } else {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Tipo de artículo no válido.'
                ]);
            }
            
            
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Artículos obtenidos exitosamente.',
                'articulos' => $articulos
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los artículos. Error: ' . $th->getMessage()
            ]);
        }
    }

    
}
