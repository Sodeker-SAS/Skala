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
use App\Models\cotizaciones_items_totales as CotizacionItemTotal;
use App\Models\cotizaciones_totales as CotizacionTotal;
use App\Models\tipos_iva as TipoIva;
use App\Models\obras as Obra;
use App\Models\configuraciones_cotizaciones as ConfiguracionCotizacion;
use App\Models\configuraciones_cotizaciones_rangos as ConfiguracionCotizacionRango;
use App\Models\configuraciones_cotizaciones_zonas as ConfiguracionCotizacionZona;
use App\Models\configuraciones_cotizaciones_lines as ConfiguracionCotizacionLine;
use App\Models\configuraciones_cotizaciones_rubros as ConfiguracionCotizacionRubro;
use App\Models\precios_instalaciones_lines as PrecioInstalacionLine;



date_default_timezone_set('America/Bogota');

class CotizacionesController extends Controller {

    public function index() {
        return view('cotizaciones.index');
    }

    public function ListarCotizaciones() {
        try {

            $cotizaciones = DB::table('cotizaciones as c')
                ->join('obras as o',                 'c.id_obra',           '=', 'o.id')
                ->join('terceros as t',              'c.id_tercero',        '=', 't.id')
                ->join('users as u',                 'c.id_usuario_crea',   '=', 'u.id')
                ->leftJoin('cotizaciones_totales as ct', 'c.id',             '=', 'ct.id_cotizacion')
                ->select([
                    'c.id             AS id_cotizacion',
                    'o.nombre         AS obra',
                    't.nombreCompletoBusqueda        AS cliente',
                    'u.name           AS asesor',
                    'ct.total         AS total',
                ])
                ->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Cotizaciones obtenidas exitosamente.',
                'cotizaciones' => $cotizaciones
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener las cotizaciones. Error: ' . $th->getMessage()
            ]);
        }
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

            $tipos_iva =  TipoIva::select(
                'id',
                'codigo',
                'descripcion',
                'porcentaje',
                'aplica_sobre'
            )->where('estado', 1)->get();

            $rangos = ConfiguracionCotizacionRango::select(
                'id',
                'descripcion',
                'minimo',
                'maximo'
            )->where('estado', 1)->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Datos obtenidos exitosamente.',
                'terceros' => $terceros,
                'municipios' => $municipios,
                'tipos_iva' => $tipos_iva,
                'rangos' => $rangos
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
            
            $id_tipo_iva = $datos->idTipoIva;
            $id_rango_valor_estimado = $datos->idRangoValorEstimado;

            $id_municipio = Obra::find($datos->idObra)->idMunicipio ?? 0;
            $id_zona = DB::table('configuraciones_cotizaciones_zonas')
                ->where('estado', 1)
                ->whereJsonContains('ids_municipios', $id_municipio)
                ->first()->id;
            
            $configuracion = ConfiguracionCotizacion::where('id_zona', $id_zona)
                ->where('id_tipo_iva', $id_tipo_iva)
                ->where('id_rango', $id_rango_valor_estimado)
                ->where('estado', 1)
                ->first();
            
            $id_configuracion = $configuracion ? $configuracion->id : 0;

            $porcentaje_iva = TipoIva::where('id', $id_tipo_iva)->value('porcentaje');
            
            $cotizacion_totales = CotizacionTotal::where('id_cotizacion', $datos->idCotizacion)->first();

            if ( $cotizacion_totales ) {
                $cotizacion_totales->id_tipo_iva = $id_tipo_iva;
                $cotizacion_totales->porcentaje_iva = $porcentaje_iva;
                $cotizacion_totales->id_usuario_modifica = auth()->user()->id;
                $cotizacion_totales->updated_at = date('Y-m-d H:i:s');
                $cotizacion_totales->save();
            };

            $cotizacion->id_tipo_iva = $id_tipo_iva;
            $cotizacion->id_configuracion_rango = $id_rango_valor_estimado;
            $cotizacion->id_configuracion_cotizacion = $id_configuracion;

            $cotizacion->notas = $datos->notas;
            $cotizacion->id_usuario_modifica = auth()->user()->id;
            $cotizacion->updated_at = date('Y-m-d H:i:s');
            $cotizacion->save();


            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Información general de la cotización guardada exitosamente.',
                'configuracion' => $configuracion,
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

            $id_item_cotizacion = $datos->idCotizacionItem;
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
                
                $fuera_rango_largo = false;
                $fuera_rango_alto = false;

                if (($diferenciaLargo > 50 || $diferenciaLargo < -50)) {
                    $fuera_rango_largo = true;

                } 

                if (($diferenciaAlto > 50 || $diferenciaAlto < -50)) {
                    $fuera_rango_alto = true;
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
                    'valor_unitario'    => $precioUnitario,
                    'valor_total'        => $valorTotal,
                    'fuera_rango_alto'     => $fuera_rango_alto,
                    'fuera_rango_largo'    => $fuera_rango_largo,
                    'total' => $total_m2,
                    'id_precio' => $filaPrecio->id,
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
                    'valor_unitario' => $accesorio->precio_und,
                    'valor_total' => $valor_total,
                    'total' => $cantidad,
                    'id_precio' => $accesorio->id,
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
                    'valor_unitario' => $perfil->precio_final,
                    'valor_total' => $valor_total,
                    'total' => $total_metros,
                    'id_precio' => $perfil->id,
                ]);
            }
            elseif ($tipo_articulo == 'vidrio') {

                $vidrio = DB::table('vidrios_paneles')
                    ->where('id', $id_articulo)
                    ->first();
                
                $precio_m2 = $vidrio->total_m2 ?? 0;
                $total_m2 = (($largo * $alto) / 1_000_000) * $cantidad; // Convertir mm² a m²
                $valor_total = $precio_m2 * $total_m2;

                return response()->json([
                    'status' => 'success',
                    'titulo' => 'Éxito',
                    'mensaje' => 'Vidrio obtenido exitosamente.',
                    'valor_unitario' => $vidrio->valorM2,
                    'valor_total' => $valor_total,
                    'total' => $total_m2,
                    'id_precio' => $vidrio->id,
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

    public function ObtenerComposicionesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $composiciones = CotizacionItemComposicion::where('id_cotizacion_item', $datos->idItem)->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Artículos obtenidos exitosamente.',
                'composiciones' => $composiciones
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

    public function ObtenerLinesComposicionItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $lines_composicion = CotizacionItemComposicionLine::where('id_composicion', $datos->idComposicion)->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Lines del artículo obtenidos exitosamente.',
                'lines_composicion' => $lines_composicion
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los lines del artículo de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function CrearComposicionLineCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $line_composicion = new CotizacionItemComposicionLine();
            $line_composicion->id_composicion = $datos->idComposicion;
            $line_composicion->id_usuario_crea = auth()->user()->id;
            $line_composicion->created_at = date('Y-m-d H:i:s');
            $line_composicion->id_usuario_modifica = auth()->user()->id;
            $line_composicion->updated_at = date('Y-m-d H:i:s');
            $line_composicion->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Line del artículo creado exitosamente.',
                'line_composicion' => $line_composicion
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
                    ->where('vidrios_paneles.is_cotizador', 1)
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

    public function GuardarComposicionLine(Request $request) {
        try {
            $datos = json_decode($request->data);

            $composicion_line = CotizacionItemComposicionLine::find($datos->idComposicionLine);
            
            if (!$composicion_line) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Line de composición no encontrada.'
                ]);
            }

            if ($datos->tipoArticulo == 'ventaneria') {
                $tipo_articulo = 1;
            }elseif ($datos->tipoArticulo == 'accesorio') {
                $tipo_articulo = 2;
            }elseif ($datos->tipoArticulo == 'perfil') {
                $tipo_articulo = 3;
            }elseif ($datos->tipoArticulo == 'vidrio') {
                $tipo_articulo = 4;
            }

            $composicion_line->tipo = $tipo_articulo;
            $composicion_line->id_articulo = $datos->idArticulo;
            $composicion_line->tipologia = $datos->idTipologia;
            $composicion_line->cantidad = $datos->cantidad;
            $composicion_line->largo = $datos->largo;
            $composicion_line->alto = $datos->alto;
            $composicion_line->id_unidad_medida = $datos->idUnidadMedida;
            $composicion_line->total = $datos->total;
            $composicion_line->suma_m2 = $datos->aplicaSumaM2 ? 1 : 0; // Convertir booleano a entero
            $composicion_line->id_precio = $datos->idPrecio;
            $composicion_line->valor_unit = $datos->valorUnitario;
            $composicion_line->valor_total = $datos->valorTotal;
            $composicion_line->notas = $datos->notas;
            $composicion_line->estado = 1;
            $composicion_line->id_usuario_modifica = auth()->user()->id;
            $composicion_line->updated_at = date('Y-m-d H:i:s');
            $composicion_line->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Line de composición guardada exitosamente.',
                'composicion_line' => $composicion_line
            ]);



        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function CalcularTotalesComposicion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $id_composicion = $datos->idComposicion;

            $total_m2 = CotizacionItemComposicionLine::where('id_composicion', $id_composicion)
                ->where('suma_m2', 1) // Solo ventanería
                ->where('id_unidad_medida', 9)
                ->sum('total');
            
            // Redondea a 2 decimales
            $total_m2 = round($total_m2, 2);
            
            $valor_total = CotizacionItemComposicionLine::where('id_composicion', $id_composicion)
                ->sum('valor_total');
            
            
            $cotizacion_item_composicion = CotizacionItemComposicion::find($id_composicion);
            
            if (!$cotizacion_item_composicion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Composición no encontrada.'
                ]);
            }

            $cotizacion_item_composicion->area_total = $total_m2;
            $cotizacion_item_composicion->valor_total = $valor_total;
            $cotizacion_item_composicion->id_usuario_modifica = auth()->user()->id;
            $cotizacion_item_composicion->updated_at = date('Y-m-d H:i:s');
            $cotizacion_item_composicion->save();
            
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Totales calculados exitosamente.',
                'total_m2' => $total_m2 ? $total_m2 : 0.00,
                'valor_total' => $valor_total ? $valor_total : 0.00
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron calcular los totales de la composición. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function CalcularTotalesItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $id_cotizacion = $datos->idCotizacion;
            $id_cotizacion_item = $datos->idItem;

            // Sumar los totales de las composiciones del item
            $total_m2_unit = CotizacionItemComposicion::where('id_cotizacion_item', $id_cotizacion_item)
            ->sum('area_total');
            
            // Sumar los totales de las composiciones del item
            $valor_total_unit = CotizacionItemComposicion::where('id_cotizacion_item', $id_cotizacion_item)
                ->sum('valor_total');

            $cotizacion_item = CotizacionItem::find($id_cotizacion_item);
            $cotizacion_item->area_composiciones_unit = $total_m2_unit;
            $cotizacion_item->valor_unit = $valor_total_unit;

            $cantidad = $cotizacion_item->cantidad;
            $area_total = $total_m2_unit;
            $valor_total = $valor_total_unit * $cantidad;

            $cotizacion_item->area_composiciones_total = $area_total;
            $cotizacion_item->valor_total = $valor_total;
            // $cotizacion_item->valor_m2 = $valor_total / $area_total;
            $cotizacion_item->valor_m2 = $area_total > 0
                    ? $valor_total / $area_total
                    : 0;
            $cotizacion_item->id_usuario_modifica = auth()->user()->id;
            $cotizacion_item->updated_at = date('Y-m-d H:i:s');
            $cotizacion_item->save();



            // totales item
            $cotizacion = Cotizacion::find($id_cotizacion);
            $id_configuracion_cotizacion = $cotizacion->id_configuracion_cotizacion;

            $configuracion_cotizacion = ConfiguracionCotizacion::find($id_configuracion_cotizacion);
            $id_tipo_iva = $configuracion_cotizacion->id_tipo_iva;

            $tipo_iva = TipoIva::find($id_tipo_iva);
            $porcentaje_iva = $tipo_iva->porcentaje ?? 0;

            $aplica_sobre = $tipo_iva->aplica_sobre;

            if ($aplica_sobre == 'utilidad') {
                $valor_total_unit = $valor_total_unit * (1 + ($porcentaje_iva / 100));
                $valor_total = $valor_total * (1 + ($porcentaje_iva / 100));
            } 




            $totales_item = CotizacionItemTotal::where('id_cotizacion_item', $id_cotizacion_item)->first();

            if (!$totales_item) {
                $totales_item = new CotizacionItemTotal();
                $totales_item->id_cotizacion = $id_cotizacion;
                $totales_item->id_cotizacion_item = $id_cotizacion_item;
                $totales_item->id_usuario_crea = auth()->user()->id;
                $totales_item->created_at = date('Y-m-d H:i:s');
            }
            
            $totales_item->vlr_unitario_materiales = $valor_total_unit;
            $totales_item->vlr_total_materiales = $valor_total;



            $composiciones_lines_ventaneria = DB::table('cotizaciones_items_composiciones_lines AS l')
                ->join('cotizaciones_items_composiciones AS c', 'l.id_composicion', '=', 'c.id')
                ->where('c.id_cotizacion_item', $id_cotizacion_item)
                ->where('l.tipo', 1)
                ->get();
            
                
            if (count($composiciones_lines_ventaneria) > 0) {

                $vlr_unit_mano_obra_ensamble = 0.00;
                $vlr_unit_mano_obra_instalacion = 0.00;
                    
                foreach ($composiciones_lines_ventaneria as $line) {
                    $id_articulo = $line->id_articulo;
                    $area = $line->total;
    
                    //Obtener valores de mano obra instalacion y ensamble
                    $sistema = Sistema::find($id_articulo);
                    $id_item_precio_ensamble = $sistema->id_item_precio_ensamble ?? 0;
                    $id_item_precio_instalacion = $sistema->id_item_precio_instalacion ?? 0;
    
                    $precio_ensamble = PrecioInstalacionLine::find($id_item_precio_ensamble)->valor ?? 0;
                    $precio_instalacion = PrecioInstalacionLine::find($id_item_precio_instalacion)->valor ?? 0;
    
                    $total_ensamble = $precio_ensamble * $area;
                    $total_instalacion = $precio_instalacion * $area;

                    $vlr_unit_mano_obra_ensamble += $total_ensamble;
                    $vlr_unit_mano_obra_instalacion += $total_instalacion;
                }

            } else {
                $vlr_unit_mano_obra_ensamble = 0.00;
                $vlr_unit_mano_obra_instalacion = 0.00;
            }

            $vlr_unit_mano_obra_ensamble = $vlr_unit_mano_obra_ensamble ?? 0.00;
            $vlr_total_mano_obra_ensamble = $vlr_unit_mano_obra_ensamble * $cantidad;
            $vlr_unit_mano_obra_instalacion = $vlr_unit_mano_obra_instalacion ?? 0.00;
            $vlr_total_mano_obra_instalacion = $vlr_unit_mano_obra_instalacion * $cantidad; 

            $totales_item->vlr_unit_mano_obra_ensamble = $vlr_unit_mano_obra_ensamble;
            $totales_item->vlr_total_mano_obra_ensamble = $vlr_total_mano_obra_ensamble;
            $totales_item->vlr_unit_mano_obra_instalacion = $vlr_unit_mano_obra_instalacion;
            $totales_item->vlr_total_mano_obra_instalacion = $vlr_total_mano_obra_instalacion;
            

            $costo_neto_unit = $valor_total_unit + $vlr_unit_mano_obra_ensamble + $vlr_unit_mano_obra_instalacion;
            $costo_neto_total = $valor_total + $vlr_total_mano_obra_ensamble + $vlr_total_mano_obra_instalacion;

            $totales_item->vlr_unit_costo_neto = $costo_neto_unit; // materiales + mano de obra ensamble + mano de obra instalación
            $totales_item->vlr_total_costo_neto = $costo_neto_total; // materiales + mano de obra ensamble + mano de obra instalación
            // dd($totales_item);
            $porcentaje_gastos_generales = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 1) // tipo rubro 1 = gastos generales
                ->sum('line.porcentaje');
            
            $vlr_unit_gastos_generales = $valor_total_unit * ($porcentaje_gastos_generales / 100);
            $vlr_total_gastos_generales = $valor_total * ($porcentaje_gastos_generales / 100);

            $totales_item->vlr_unit_gastos_generales = $vlr_unit_gastos_generales;
            $totales_item->vlr_total_gastos_generales = $vlr_total_gastos_generales;

            $vlr_unit_costo_industrial = $totales_item->vlr_unit_costo_neto + $vlr_unit_gastos_generales;
            $vlr_total_costo_industrial = $totales_item->vlr_total_costo_neto + $vlr_total_gastos_generales;

            $totales_item->vlr_unit_costo_industrial = $vlr_unit_costo_industrial;
            $totales_item->vlr_total_costo_industrial = $vlr_total_costo_industrial;

            $porcentaje_comision = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 2) // tipo rubro 2 = comision
                ->sum('line.porcentaje');
            
            $vlr_unit_comision = $vlr_unit_costo_industrial * ($porcentaje_comision / 100);
            $vlr_total_comision = $vlr_total_costo_industrial * ($porcentaje_comision / 100);

            $totales_item->vlr_unit_comision = $vlr_unit_comision;
            $totales_item->vlr_total_comision = $vlr_total_comision;

            $sub_total_1_unit = $totales_item->vlr_unit_costo_industrial + $totales_item->vlr_unit_comision;
            $sub_total_1_total = $totales_item->vlr_total_costo_industrial + $totales_item->vlr_total_comision;

            $totales_item->sub_total_1_unit = $sub_total_1_unit;
            $totales_item->sub_total_1_total = $sub_total_1_total;

            $porcentaje_aiu = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 3) // tipo rubro 3 = AIU
                ->sum('line.porcentaje');

            $vlr_unit_aiu = $sub_total_1_unit * ($porcentaje_aiu / 100);
            $vlr_total_aiu = $sub_total_1_total * ($porcentaje_aiu / 100);

            $porcentaje_viaticos_fijos = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('line.is_variable', '!=', 1) // Solo si no es variable
                ->where('rubro.tipo', 4) // tipo rubro 4 = viaticos
                ->sum('line.porcentaje');
            
            $has_residente_tiempo_completo = $cotizacion->has_residente_tiempo_completo ?? 0;
            $has_contenedor = $cotizacion->has_contenedor ?? 0;
            $has_viaticos_personal = $cotizacion->has_viaticos_personal ?? 0;

            if ($has_residente_tiempo_completo == 1) {

                $porcentaje_residente_tiempo_completo = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 8) // Rubro 8 = Residente tiempo completo
                    ->value('porcentaje');

                $porcentaje_viaticos_fijos += $porcentaje_residente_tiempo_completo;

            }
            
            if ($has_contenedor == 1) {

                $porcentaje_contenedor = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 9) // Rubro 9 = Contenedor
                    ->value('porcentaje');

                $porcentaje_viaticos_fijos += $porcentaje_contenedor;

            }
            
            if ($has_viaticos_personal == 1) {

                $porcentaje_viaticos_personal = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                    ->where('id_rubro', 10) // Rubro 10 = Viáticos personal
                    ->value('porcentaje');

                $porcentaje_viaticos_fijos += $porcentaje_viaticos_personal;

            }

            $vlr_unit_viaticos = $sub_total_1_unit * ($porcentaje_viaticos_fijos / 100);
            $vlr_total_viaticos = $sub_total_1_total * ($porcentaje_viaticos_fijos / 100);

            $porcentaje_incremento = DB::table('configuraciones_cotizaciones_lines AS line')
                ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
                ->where('line.id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('rubro.tipo', 5) // tipo rubro 5 = incrementos
                ->sum('line.porcentaje');
            
            $vlr_unit_incremento = $sub_total_1_unit * ($porcentaje_incremento / 100);
            $vlr_total_incremento = $sub_total_1_total * ($porcentaje_incremento / 100);

            $totales_item->vlr_unit_aiu = $vlr_unit_aiu;
            $totales_item->vlr_total_aiu = $vlr_total_aiu;
            $totales_item->vlr_unit_viatico = $vlr_unit_viaticos;
            $totales_item->vlr_total_viatico = $vlr_total_viaticos;
            $totales_item->vlr_unit_incremento = $vlr_unit_incremento;
            $totales_item->vlr_total_incremento = $vlr_total_incremento;

            $sub_total_2_unit = $sub_total_1_unit + $vlr_unit_aiu + $vlr_unit_viaticos + $vlr_unit_incremento;
            $sub_total_2_total = $sub_total_1_total + $vlr_total_aiu + $vlr_total_viaticos + $vlr_total_incremento;

            $totales_item->sub_total_2_unit = $sub_total_2_unit;
            $totales_item->sub_total_2_total = $sub_total_2_total;

            if ($aplica_sobre == 'utilidad') {
                $pocentaje_iva = 0.95;
            }else {
                $pocentaje_iva = $porcentaje_iva;
            };

            $vlr_unit_iva = $sub_total_2_unit * ($pocentaje_iva / 100);
            $vlr_total_iva = $sub_total_2_total * ($pocentaje_iva / 100);

            $totales_item->vlr_unit_iva = $vlr_unit_iva;
            $totales_item->vlr_total_iva = $vlr_total_iva;

            $total_unit = $sub_total_2_unit + $vlr_unit_iva;
            $total = $sub_total_2_total + $vlr_total_iva;

            $totales_item->vlr_unit = $total_unit;
            $totales_item->vlr_total = $total;

            $totales_item->estado = 1;

            $totales_item->id_usuario_modifica = auth()->user()->id;
            $totales_item->updated_at = date('Y-m-d H:i:s');
            $totales_item->save();


            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Totales del item de cotización calculados exitosamente.',
                'total_m2_unit' => $total_m2_unit ? $total_m2_unit : 0.00,
                'valor_total_unit' => $totales_item->vlr_unit ? $totales_item->vlr_unit : 0.00,
                'area_total' => $area_total ? $area_total : 0.00,
                'valor_total' => $totales_item->vlr_total ? $totales_item->vlr_total : 0.00
            ]);
            
        } catch (\Throwable $th) {

            dd($th);
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron calcular los totales del item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function DuplicarItemCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            
            $id_cotizadion = $datos->idCotizacion;
            $id_item = $datos->idItem;

            $item = CotizacionItem::find($id_item);

            $nuevo_item = $item->replicate();
            $nuevo_item-> created_at = date('Y-m-d H:i:s');
            $nuevo_item->updated_at = date('Y-m-d H:i:s');
            $nuevo_item->id_usuario_crea = auth()->user()->id;
            $nuevo_item->id_usuario_modifica = auth()->user()->id;
            $nuevo_item->save();

            $composiciones = CotizacionItemComposicion::where('id_cotizacion_item', $id_item)->get();

            foreach ($composiciones as $composicion) {
                $nueva_composicion = $composicion->replicate();
                $nueva_composicion->id_cotizacion_item = $nuevo_item->id;
                $nueva_composicion->created_at = date('Y-m-d H:i:s');
                $nueva_composicion->updated_at = date('Y-m-d H:i:s');
                $nueva_composicion->id_usuario_crea = auth()->user()->id;
                $nueva_composicion->id_usuario_modifica = auth()->user()->id;
                $nueva_composicion->save();

                // Duplicar las líneas de composición
                $lines = CotizacionItemComposicionLine::where('id_composicion', $composicion->id)->get();
                foreach ($lines as $line) {
                    $nueva_line = $line->replicate();
                    $nueva_line->id_composicion = $nueva_composicion->id;
                    $nueva_line->created_at = date('Y-m-d H:i:s');
                    $nueva_line->updated_at = date('Y-m-d H:i:s');
                    $nueva_line->id_usuario_crea = auth()->user()->id;
                    $nueva_line->id_usuario_modifica = auth()->user()->id;
                    $nueva_line->save();
                }
            }

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Item de cotización duplicado exitosamente.',
                'nuevo_item' => $nuevo_item
            ]);
            
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo duplicar el item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ListarItemsCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $id_cotizacion = $datos->idCotizacion;

            $items = CotizacionItem::where('id_cotizacion', $id_cotizacion)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Items de cotización obtenidos exitosamente.',
                'items' => $items
            ]);

        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function EliminarComposicionLine(Request $request) {
        try {
            $datos = json_decode($request->data);

            $id_composicion_line = $datos->idLine;

            $composicion_line = CotizacionItemComposicionLine::find($id_composicion_line);
            if (!$composicion_line) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Line de composición no encontrada.'
                ]);
            }

            $composicion_line->delete();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Line de composición eliminada exitosamente.'
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo eliminar la línea de composición. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function EliminarComposicion(Request $request) {
        try {
            $datos = json_decode($request->data);
            
            $id_composicion = $datos->idComposicion;
            $composicion = CotizacionItemComposicion::find($id_composicion);
            
            if (!$composicion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Composición no encontrada.'
                ]);
            }
            
            // Eliminar todas las líneas de la composición
            CotizacionItemComposicionLine::where('id_composicion', $id_composicion)->delete();
            // Eliminar la composición
            $composicion->delete();
            
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Composición eliminada exitosamente.'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo eliminar la composición. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ActualizarItemCotizacion(Request $request)  {
        try {
            $datos = json_decode($request->data);

            $cotizacionItem = CotizacionItem::find($datos->idItem);

            if (!$cotizacionItem) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Item de cotización no encontrado.'
                ]);
            }
            $cotizacionItem->referencia = $datos->ref;
            $cotizacionItem->ubicacion = $datos->ubicacion;
            $cotizacionItem->cantidad = $datos->cantidad;
            $cotizacionItem->largo = $datos->largo;
            $cotizacionItem->alto = $datos->alto;

            $area_unit = ($datos->largo * $datos->alto) / 1000000; // area de mm a m2
            $area_total = $area_unit * $datos->cantidad;

            $cotizacionItem->area_unit = $area_unit;
            $cotizacionItem->area_total = $area_total;
            $cotizacionItem->notas = $datos->notas;
            $cotizacionItem->id_usuario_modifica = auth()->user()->id;
            $cotizacionItem->updated_at = date('Y-m-d H:i:s');
            $cotizacionItem->save();

            $item = [
                'id_cotizacion' => $cotizacionItem->id_cotizacion,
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
                'mensaje' => 'Item de cotización actualizado exitosamente.',
                'item_actualizado' => $item
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo actualizar el item de cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function CalcularTotalesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $costo_total = CotizacionItemTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->sum('vlr_total');

            $cantidad_items = CotizacionItem::where('id_cotizacion', $id_cotizacion)
                ->count();
            
            if (!$costo_total) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'No se encontraron items en la cotización.'
                ]);
            };

            if ($cantidad_items == 0) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'No se encontraron items en la cotización.'
                ]);
            }

            $totales = CotizacionTotal::where('id_cotizacion', $id_cotizacion)->first();

            if (!$totales) {
                $totales = new CotizacionTotal();
                $totales->id_cotizacion = $id_cotizacion;
                $totales->id_usuario_crea = auth()->user()->id;
                $totales->created_at = date('Y-m-d H:i:s');
            };

            $totales->total = $costo_total;
            $totales->cant_items = $cantidad_items;

            $id_configuracion = Cotizacion::find($id_cotizacion)->id_configuracion_cotizacion;
            $id_tipo_iva = ConfiguracionCotizacion::find($id_configuracion)->id_tipo_iva;
            
            $tipo_iva = TipoIva::find($id_tipo_iva);
            $aplica_sobre = $tipo_iva->aplica_sobre;

            $porcentaje_administracion = $totales->porcentaje_administracion ?? 0;
            $porcentaje_imprevistos = $totales->porcentaje_imprevistos ?? 0;
            $porcentaje_utilidad = $totales->porcentaje_utilidad ?? 0;
            $porcentaje_iva = $totales->porcentaje_iva ?? 0;
            $porcentaje_descuento = $totales->porcentaje_descuento ?? 0;

            if ( $aplica_sobre == 'utilidad' ) {
                $factor = ( 1 + ($porcentaje_administracion / 100) + ($porcentaje_imprevistos / 100) + ( ($porcentaje_utilidad / 100)) * (1 + ($porcentaje_iva / 100)) );
            }elseif ($aplica_sobre == 'total' ) {
                $factor = 1 + ($porcentaje_iva / 100);
            };

            $denominador = (1 - ($porcentaje_descuento / 100)) * $factor;

            // dd($total, $factor, $denominador);
            $costo_directo = $costo_total / $denominador;
            $totales->base = $costo_directo;

            $totales->porcentaje_descuento = $porcentaje_descuento;
            $totales->descuento = $costo_directo * ($porcentaje_descuento / 100);

            $sub_total_1 = $costo_directo - $totales->descuento;
            $totales->sub_total_1 = $sub_total_1;

            $totales->porcentaje_administracion = $porcentaje_administracion;
            $totales->valor_administracion = $sub_total_1 * ($porcentaje_administracion / 100);

            $totales->porcentaje_imprevistos = $porcentaje_imprevistos;
            $totales->valor_imprevistos = $sub_total_1 * ($porcentaje_imprevistos / 100);

            $totales->porcentaje_utilidad = $porcentaje_utilidad;
            $totales->valor_utilidad = $sub_total_1 * ($porcentaje_utilidad / 100);

            $total_aiu = $totales->valor_administracion + $totales->valor_imprevistos + $totales->valor_utilidad;
            $totales->total_aiu = $total_aiu;

            $sub_total_2 = $sub_total_1 + $total_aiu;
            $totales->sub_total_2 = $sub_total_2;

            $porcentaje_iva = $totales->porcentaje_iva ?? 0;
            $id_tipo_iva = $totales->id_tipo_iva;
            $aplica_sobre = TipoIva::find($id_tipo_iva)->aplica_sobre;

            if ($aplica_sobre == 'utilidad') {
                $valor_iva = $totales->valor_utilidad * ($porcentaje_iva / 100);
            } elseif ($aplica_sobre == 'total') {
                $valor_iva = $sub_total_2 * ($porcentaje_iva / 100);
            } else {
                $valor_iva = 0;
            };

            $totales->valor_iva = $valor_iva;

            $total = $sub_total_2 + $valor_iva;
            $totales->total = $total;

            $totales->id_usuario_modifica = auth()->user()->id;
            $totales->updated_at = date('Y-m-d H:i:s');
            $totales->save();

            $this->CalcularItemsEquivalencia($id_cotizacion, $costo_total); 

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Totales de la cotización calculados exitosamente.',
                'base' => $totales->base,
                'descuento' => $totales->descuento,
                'porcentaje_descuento' => $totales->porcentaje_descuento,
                'sub_total_1' => $totales->sub_total_1,
                'valor_administracion' => $totales->valor_administracion,
                'porcentaje_administracion' => $totales->porcentaje_administracion,
                'valor_imprevistos' => $totales->valor_imprevistos,
                'porcentaje_imprevistos' => $totales->porcentaje_imprevistos,
                'valor_utilidad' => $totales->valor_utilidad,
                'porcentaje_utilidad' => $totales->porcentaje_utilidad,
                'total_aiu' => $totales->total_aiu,
                'sub_total_2' => $totales->sub_total_2,
                'valor_iva' => $totales->valor_iva,
                'porcentaje_iva' => $totales->porcentaje_iva,
                'total' => $totales->total,
                'cant_items' => $totales->cant_items,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron calcular los totales de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function CalcularItemsEquivalencia($id_cotizacion, $costo_total) {
        /* 
            Funcion para calcular el total de un item despues de aplicar los parametros finales a los totales
            cada item tiene un porcentaje que corresponde al total de la cotización, este total se divide por el valor base calculado
        */
        try {
            $totales_items = CotizacionItemTotal::where('id_cotizacion', $id_cotizacion)
                ->where('estado', 1)
                ->get();
            
            $totales_cotizacion = CotizacionTotal::where('id_cotizacion', $id_cotizacion)->first();
            $costo_directo = $totales_cotizacion->base ?? 0;

            $costo_total = $costo_total ?? 0;
            
            foreach ($totales_items as $item) {
                $valor_total_item = $item->vlr_total ?? 0;

                if ($valor_total_item > 0) {
                    $porcentaje_equivalencia = ($valor_total_item * 100) / $costo_total;
                    $costo_directo_item = $costo_directo * ($porcentaje_equivalencia / 100);

                    $item->porcentaje_equivalente_total = $porcentaje_equivalencia;
                    $item->costo_directo = $costo_directo_item;
                    
                    $item->id_usuario_modifica = auth()->user()->id;
                    $item->updated_at = date('Y-m-d H:i:s');
                    $item->save();

                } else {
                    $porcentaje_equivalencia = 0;
                }
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function ObtenerInformacionGeneralCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $cotizacion = Cotizacion::find($id_cotizacion);
            if (!$cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Cotización no encontrada.'
                ]);
            }

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Información general de la cotización obtenida exitosamente.',
                'cotizacion' => $cotizacion
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo obtener la información general de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerUrlSistema(Request $request){
        try {
            $datos = json_decode($request->data);
            $id_sistema = $datos->idSistema;

            $sistema = Sistema::find($id_sistema);
            if (!$sistema) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Sistema no encontrado.'
                ]);
            }

            $url = $sistema->url_configuracion ?? '';
            
            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'URL del sistema obtenida exitosamente.',
                'url' => $url
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudo obtener la URL del sistema. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerConfiguracionCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $cotizacion = Cotizacion::find($id_cotizacion);
            if (!$cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Cotización no encontrada.'
                ]);
            }

            // dd($cotizacion);

            $id_configuracion_cotizacion = $cotizacion->id_configuracion_cotizacion;
            // dd($id_configuracion_cotizacion);
            $configuracion = ConfiguracionCotizacion::find($id_configuracion_cotizacion);
            if (!$configuracion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Configuración de cotización no encontrada.'
                ]);
            }

            if (!$id_configuracion_cotizacion || $id_configuracion_cotizacion == 0) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Configuración de cotización no encontrada.'
                ]);
            }

            $id_configuracion = $configuracion->id;
            $descripcion_configuracion = $configuracion->descripcion;
            $codigo_configuracion = $configuracion->codigo;
            $id_tipo_iva = $configuracion->id_tipo_iva;

            $tipo_iva = TipoIva::find($id_tipo_iva);
            $descripcion_tipo_iva = $tipo_iva ? $tipo_iva->descripcion : null;
            $porcentaje_tipo_iva = $tipo_iva ? $tipo_iva->porcentaje : 0;

            $lines_configuracion = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion);
            if (!$lines_configuracion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Detalles de configuración no encontrados.'
                ]);
            }

            $residente_tiempo_completo = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('id_rubro', 8) // Rubro 8 = Residente tiempo completo
                ->first();

            $codigo_residente_tiempo_completo = $residente_tiempo_completo ? $residente_tiempo_completo->codigo : null;
            $porcentaje_residente_tiempo_completo = $residente_tiempo_completo ? $residente_tiempo_completo->porcentaje : 0;

            $contenedor = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('id_rubro', 9) // Rubro 9 = Contenedor
                ->first();

            $codigo_contenedor = $contenedor ? $contenedor->codigo : null;
            $porcentaje_contenedor = $contenedor ? $contenedor->porcentaje : 0;

            $viaticos_personal = ConfiguracionCotizacionLine::where('id_configuracion_cotizacion', $id_configuracion_cotizacion)
                ->where('id_rubro', 10) // Rubro 10 = Viáticos personal
                ->first();

            $codigo_viaticos_personal = $viaticos_personal ? $viaticos_personal->codigo : null;
            $porcentaje_viaticos_personal = $viaticos_personal ? $viaticos_personal->porcentaje : 0;

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Configuración de cotización obtenida exitosamente.',
                'id_configuracion' => $id_configuracion,
                'descripcion_configuracion' => $descripcion_configuracion,
                'codigo_configuracion' => $codigo_configuracion,
                'codigo_residente_tiempo_completo' => $codigo_residente_tiempo_completo,
                'porcentaje_residente_tiempo_completo' => $porcentaje_residente_tiempo_completo,
                'codigo_contenedor' => $codigo_contenedor,
                'porcentaje_contenedor' => $porcentaje_contenedor,
                'codigo_viaticos_personal' => $codigo_viaticos_personal,
                'porcentaje_viaticos_personal' => $porcentaje_viaticos_personal,
                'descripcion_tipo_iva' => $descripcion_tipo_iva,
                'porcentaje_tipo_iva' => $porcentaje_tipo_iva,
            ]);


        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los datos de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerAdicionalesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);

            $id_cotizacion = $datos->idCotizacion;
            
            $cotizacion = Cotizacion::find($id_cotizacion);
            $has_residente_tiempo_completo = $cotizacion->has_residente_tiempo_completo;
            $has_contenedor = $cotizacion->has_contenedor;
            $has_viaticos_personal = $cotizacion->has_viaticos_personal;

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Adicionales de la cotización obtenidos exitosamente.',
                'has_residente_tiempo_completo' => $has_residente_tiempo_completo,
                'has_contenedor' => $has_contenedor,
                'has_viaticos_personal' => $has_viaticos_personal
            ]);


        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los adicionales de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ActualizarAdicionalesCotizacion(Request $request) {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $cotizacion = Cotizacion::find($id_cotizacion);
            if (!$cotizacion) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Cotización no encontrada.'
                ]);
            }

            $cotizacion->has_residente_tiempo_completo = $datos->has_residente_tiempo_completo ? 1 : 0;
            $cotizacion->has_contenedor = $datos->has_contenedor ? 1 : 0;
            $cotizacion->has_viaticos_personal = $datos->has_viaticos_personal ? 1 : 0;
            $cotizacion->id_usuario_modifica = auth()->user()->id;
            $cotizacion->updated_at = date('Y-m-d H:i:s');
            $cotizacion->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Adicionales de la cotización actualizados exitosamente.',
                'cotizacion' => $cotizacion
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron actualizar los adicionales de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function ObtenerParametrosCotizacion(Request $request)  {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;

            $cotizacion_totales = CotizacionTotal::where('id_cotizacion', $id_cotizacion)->first();
            if (!$cotizacion_totales) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Totales de la cotización no encontrados.'
                ]);
            }

            $porcentaje_descuento = $cotizacion_totales->porcentaje_descuento ?? 0;
            $porcentaje_administracion = $cotizacion_totales->porcentaje_administracion ?? 0;
            $porcentaje_imprevistos = $cotizacion_totales->porcentaje_imprevistos ?? 0;
            $porcentaje_utilidad = $cotizacion_totales->porcentaje_utilidad ?? 0;

            $valor_descuento = $cotizacion_totales->descuento ?? 0;
            $valor_administracion = $cotizacion_totales->valor_administracion ?? 0;
            $valor_imprevistos = $cotizacion_totales->valor_imprevistos ?? 0;
            $valor_utilidad = $cotizacion_totales->valor_utilidad ?? 0;
            $valor_aiu = $cotizacion_totales->total_aiu ?? 0;
            $valor_iva = $cotizacion_totales->valor_iva ?? 0;

            $base = $cotizacion_totales->base ?? 0;
            $sub_total_1 = $cotizacion_totales->sub_total_1 ?? 0;
            $sub_total_2 = $cotizacion_totales->sub_total_2 ?? 0;
            $total = $cotizacion_totales->total ?? 0;

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Parámetros de la cotización obtenidos exitosamente.',
                'porcentaje_descuento' => $porcentaje_descuento,
                'porcentaje_administracion' => $porcentaje_administracion,
                'porcentaje_imprevistos' => $porcentaje_imprevistos,
                'porcentaje_utilidad' => $porcentaje_utilidad,
                'valor_descuento' => $valor_descuento,
                'valor_administracion' => $valor_administracion,
                'valor_imprevistos' => $valor_imprevistos,
                'valor_utilidad' => $valor_utilidad,
                'valor_iva' => $valor_iva,
                'valor_aiu' => $valor_aiu,
                'base' => $base,
                'sub_total_1' => $sub_total_1,
                'sub_total_2' => $sub_total_2,
                'total' => $total,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron obtener los parámetros de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }

    public function GuardarParametrosCotizacion(Request $request)  {
        try {
            $datos = json_decode($request->data);
            $id_cotizacion = $datos->idCotizacion;
            $tipo = $datos->tipo;
            $porcentaje_descuento = $datos->porcentajeDescuento;
            $porcentaje_administracion = $datos->porcentajeAdministracion;
            $porcentaje_imprevistos = $datos->porcentajeImprevistos;
            $porcentaje_utilidad = $datos->porcentajeUtilidad; 

            $cotizacion_totales = CotizacionTotal::where('id_cotizacion', $id_cotizacion)->first();

            if (!$cotizacion_totales) {
                return response()->json([
                    'status' => 'error',
                    'titulo' => 'Error',
                    'mensaje' => 'Totales de la cotización no encontrados.'
                ]);
            };

            // $costo_directo = $cotizacion_totales->base ?? 0;

            $cotizacion_totales->porcentaje_descuento = $porcentaje_descuento;
            // $cotizacion_totales->descuento = $costo_directo * ($porcentaje_descuento / 100);

            // $sub_total_1 = $costo_directo - $cotizacion_totales->descuento;
            // $cotizacion_totales->sub_total_1 = $sub_total_1;

            $cotizacion_totales->porcentaje_administracion = $porcentaje_administracion;
            // $cotizacion_totales->valor_administracion = $sub_total_1 * ($porcentaje_administracion / 100);

            $cotizacion_totales->porcentaje_imprevistos = $porcentaje_imprevistos;
            // $cotizacion_totales->valor_imprevistos = $sub_total_1 * ($porcentaje_imprevistos / 100);

            $cotizacion_totales->porcentaje_utilidad = $porcentaje_utilidad;
            // $cotizacion_totales->valor_utilidad = $sub_total_1 * ($porcentaje_utilidad / 100);

            // $total_aiu = $cotizacion_totales->valor_administracion + $cotizacion_totales->valor_imprevistos + $cotizacion_totales->valor_utilidad;
            // $cotizacion_totales->total_aiu = $total_aiu;

            // $sub_total_2 = $sub_total_1 + $total_aiu;

            // $porcentaje_iva = $cotizacion_totales->porcentaje_iva ?? 0;
            // $id_tipo_iva = $cotizacion_totales->id_tipo_iva;
            // $aplica_sobre = TipoIva::find($id_tipo_iva)->aplica_sobre;

            // if ($aplica_sobre == 'utilidad') {
            //     $valor_iva = $cotizacion_totales->valor_utilidad * ($porcentaje_iva / 100);
            // } elseif ($aplica_sobre == 'total') {
            //     $valor_iva = $sub_total_2 * ($porcentaje_iva / 100);
            // } else {
            //     $valor_iva = 0;
            // };

            // $cotizacion_totales->valor_iva = $valor_iva;

            // $total = $sub_total_2 + $valor_iva;
            // $cotizacion_totales->total = $total;

            $cotizacion_totales->id_usuario_modifica = auth()->user()->id;
            $cotizacion_totales->updated_at = date('Y-m-d H:i:s');
            $cotizacion_totales->save();

            return response()->json([
                'status' => 'success',
                'titulo' => 'Éxito',
                'mensaje' => 'Parámetros de la cotización guardados exitosamente.',
                'tipo' => $tipo,
                'porcentaje_descuento' => $porcentaje_descuento,
                'porcentaje_administracion' => $porcentaje_administracion,
                'porcentaje_imprevistos' => $porcentaje_imprevistos,
                'porcentaje_utilidad' => $porcentaje_utilidad,
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'titulo' => 'Error',
                'mensaje' => 'No se pudieron guardar los parámetros de la cotización. Error: ' . $th->getMessage()
            ]);
        }
    }
    
}
