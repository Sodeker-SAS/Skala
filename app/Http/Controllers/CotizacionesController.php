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
use App\Models\cotizaciones_items_lines as CotizacionItemLine;
use App\Models\precios_tipologias as PrecioTipologia;
use App\Models\precios_tipologias_lines as PrecioTipologiaLine;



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

            $cotizacion_item_line = new CotizacionItemLine();
            $cotizacion_item_line->id_item = $cotizacionItem->id;
            $cotizacion_item_line->id_usuario_crea = auth()->user()->id;
            $cotizacion_item_line->created_at = date('Y-m-d H:i:s');
            $cotizacion_item_line->id_usuario_modifica = auth()->user()->id;
            $cotizacion_item_line->updated_at = date('Y-m-d H:i:s');
            $cotizacion_item_line->save();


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
                'detalles' => [
                    $cotizacion_item_line
                ],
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

    public function ListarArticulosCotizacion(Request $request) {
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

    // public function CalcularValorTotalCotizacionLine(Request $request) {
    //     try {
    //         $datos = json_decode($request->data);
    
    //         // Validar que las variables existan y sean > 0
    //         if (
    //             !isset($datos->idSistema)    || !is_numeric($datos->idSistema)    || $datos->idSistema    <= 0 ||
    //             !isset($datos->idTipologia)  || !is_numeric($datos->idTipologia)  || $datos->idTipologia  <= 0 ||
    //             !isset($datos->cantidad)     || !is_numeric($datos->cantidad)     || $datos->cantidad     <= 0 ||
    //             !isset($datos->largo)        || !is_numeric($datos->largo)        || $datos->largo        <= 0 ||
    //             !isset($datos->alto)         || !is_numeric($datos->alto)         || $datos->alto         <= 0
    //         ) {
    //             return response()->json([
    //                 'status'  => 'error',
    //                 'titulo'  => 'Error',
    //                 'mensaje' => 'Todos los valores deben ser numéricos y mayores que cero.'
    //             ]);
    //         }
    
    //         $id_sistema   = (int) $datos->idSistema;
    //         $id_tipologia = (int) $datos->idTipologia;
    //         $cantidad     = (float) $datos->cantidad;
    //         $largo        = (float) $datos->largo;
    //         $alto         = (float) $datos->alto;

    //         $lista_precios = PrecioTipologia::where('id_sistema', $id_sistema)
    //             ->where('id_tipologia', $id_tipologia)
    //             ->where('estado', 1)
    //             ->first();
            
            
    
    //     } catch (\Throwable $th) {
    //         return response()->json([
    //             'status'  => 'error',
    //             'titulo'  => 'Error',
    //             'mensaje' => 'Ocurrió un error al calcular el valor total. Error: ' . $th->getMessage()
    //         ]);
    //     }
    // }

    public function CalcularValorTotalCotizacionLine(Request $request) {
        try {
            $datos = json_decode($request->data);

            // 1) Validación (ya la tienes)...
            if (
                !isset($datos->idSistema)   || !is_numeric($datos->idSistema)   || $datos->idSistema   <= 0 ||
                !isset($datos->idTipologia) || !is_numeric($datos->idTipologia) || $datos->idTipologia <= 0 ||
                !isset($datos->cantidad)    || !is_numeric($datos->cantidad)    || $datos->cantidad    <= 0 ||
                !isset($datos->largo)       || !is_numeric($datos->largo)       || $datos->largo       <= 0 ||
                !isset($datos->alto)        || !is_numeric($datos->alto)        || $datos->alto        <= 0
            ) {
                return response()->json([
                    'status'  => 'error',
                    'titulo'  => 'Error',
                    'mensaje' => 'Todos los valores deben ser numéricos y mayores que cero.'
                ]);
            }

            $id_sistema   = (int) $datos->idSistema;
            $id_tipologia = (int) $datos->idTipologia;
            $cantidad     = (float) $datos->cantidad;
            $largo        = (float) $datos->largo;
            $alto         = (float) $datos->alto;

            // 2) Obtén la lista de precios padre (ya lo hiciste):
            $lista_precios = PrecioTipologia::where('id_sistema',   $id_sistema)
                ->where('id_tipologia', $id_tipologia)
                ->where('estado',       1)
                ->first();

            if (! $lista_precios) {
                return response()->json([
                    'status'  => 'error',
                    'titulo'  => 'No hay lista de precios',
                    'mensaje' => "No se encontró ninguna lista de precios activa para sistema {$id_sistema} y tipología {$id_tipologia}."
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
            $areaEnMetros = ($largo * $alto) / 1_000_000; 
            // (supongamos que $largo y $alto vienen en mm, de ahí dividir por 1e6 para m²)

            $valorTotal = $precioUnitario * $cantidad;

            // dd([
            //     'altoMatch' => $altoMatch,
            //     'largoMatch' => $largoMatch,
            //     'precioUnitario' => $precioUnitario,
            //     'valorTotal' => $valorTotal
            // ]);

            return response()->json([
                'status'        => 'success',
                'alto_seleccionado'  => $altoMatch,
                'largo_seleccionado' => $largoMatch,
                'precio_unitario'    => $precioUnitario,
                'valor_total'        => $valorTotal,
            ]);
        }
        catch (\Throwable $th) {
            return response()->json([
                'status'  => 'error',
                'titulo'  => 'Error',
                'mensaje' => 'Ocurrió un error al calcular el valor total. Error: ' . $th->getMessage()
            ]);
        }
    }

    
}
