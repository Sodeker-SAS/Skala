<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\remisiones;
use App\Models\contratos;
use App\Models\remisiones_lines;
use App\Models\ordenes_produccion_despachos;
use App\Models\ordenes_produccion_detalles;
use App\Models\ordenes_produccion_radicados;
class remisionesController extends Controller
{
    public function index()
    {
        return view('remisiones.index');
    }
    
    public function ListarRemisiones(){
        try {
            $remisiones = DB::table('remisiones')
                    ->leftJoin('transportadoras', 'remisiones.id_transportadora', 'transportadoras.id')
                    ->leftJoin('users as conductores', 'remisiones.id_conductor', 'conductores.id')
                    ->leftJoin('vehiculos', 'remisiones.id_vehiculo', 'vehiculos.id')
                    ->join('radicaciones', 'remisiones.id_radicado', 'radicaciones.id')
                    ->join('contratos', 'radicaciones.idContrato', 'contratos.id')
                    ->join('obras', 'contratos.idObra', 'obras.id')
                    ->join('municipios', 'obras.idMunicipio', 'municipios.id_municipio')
                    ->join('departamentos', 'municipios.departamento_id', 'departamentos.id_departamento')
                    ->where('remisiones.estado', '!=', 3)
                    ->select(
                        'remisiones.*',
                        'obras.id as id_obra',
                        'obras.nombre as nombre_obra',
                        'radicaciones.consecutivo as consecutivo_radicado',
                        DB::raw("CONCAT(municipios.municipio, ' - ', departamentos.departamento) as ciudad")
                    )
                    // El código se guarda como texto ('001', '002'...), así que ordenarlo
                    // directamente lo compara caracter a caracter y '999' quedaría por
                    // encima de '1000'. Se ordena por su valor numérico.
                    ->orderByRaw('CAST(remisiones.codigo AS UNSIGNED) DESC')
                    ->orderBy('remisiones.id', 'desc')
                    ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron Remisiones de manera correcta", "Tipo"=> "success", "remisiones" => $remisiones
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarControlDespachos(){
        $tipoUser = Auth::user()->roles->first()->name;
        try {
            // Paso 1: Obtener los registros principales
            $control_despachos = DB::table('control_despachos')
                ->join('radicaciones', 'control_despachos.id_radicado', '=', 'radicaciones.id')
                ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                ->join('obras', 'contratos.idObra', '=', 'obras.id')
                ->join('municipios', 'obras.idMunicipio', '=', 'municipios.id_municipio')
                ->join('departamentos', 'municipios.departamento_id', '=', 'departamentos.id_departamento')
                ->select(
                    DB::raw('MIN(control_despachos.id) as id'),
                    'control_despachos.id_radicado',
                    'control_despachos.estado',
                    'obras.id as id_obra',
                    'obras.nombre as nombre_obra',
                    'radicaciones.consecutivo as consecutivo_radicado',
                    'control_despachos.fecha',
                    'control_despachos.consecutivo',
                    'obras.direccion as direccion_obra',
                    DB::raw('CONCAT(municipios.municipio, " - ", departamentos.departamento) as ciudad_obra'),
                )
                ->groupBy(
                    'control_despachos.id_radicado',
                    'control_despachos.estado',
                    'obras.id',
                    'obras.nombre',
                    'radicaciones.consecutivo',
                    'control_despachos.fecha',
                    'control_despachos.consecutivo'
                )
                ->get();

            // Paso 2: Obtener todos los adjuntos de tipo 2 en una sola consulta
            $idsRadicados = $control_despachos->pluck('id_radicado')->unique()->toArray();

            $adjuntos = DB::table('ingenierias_adjuntos')
                ->where('tipo_documento', 2)
                ->whereIn('id_radicacion', $idsRadicados)
                ->get()
                ->groupBy('id_radicacion');

            // Paso 3: Asociar los adjuntos a cada item
            foreach ($control_despachos as $item) {
                $item->adjuntos = $adjuntos[$item->id_radicado] ?? collect(); // colección vacía si no hay
            }

            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listo control despacho de manera correcta", "Tipo"=> "success", "control_despachos" => $control_despachos, "tipoUser" => $tipoUser];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function MostrarControlDespacho(){
        $datos = json_decode($_POST['data']);
        try {
            $id_radicado = DB::table('control_despachos')
                ->select('control_despachos.id_radicado')
                ->where('control_despachos.id', $datos->id)
                ->value('id_radicado');

            // 1. Obtener las órdenes de producción según el radicado y demás condiciones
            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                ->leftJoin('produccion_sistemas', 'ordenes_produccion_radicados.id_sistema_produccion', '=', 'produccion_sistemas.id')
                ->select(
                    'ordenes_produccion_radicados.id',
                    'ordenes_produccion_radicados.numero_estructura',
                    'ordenes_produccion_radicados.orden_produccion',
                    'ordenes_produccion_radicados.cantidad_estructuras',
                    'ordenes_produccion_radicados.estado_despacho',
                    'ordenes_produccion_radicados.estado_calidad',
                    'ordenes_produccion_radicados.actividad',
                    'ordenes_produccion_radicados.created_at',
                    DB::raw('COALESCE(produccion_sistemas.descripcion, "Sin definir") as sistema_produccion')
                )
                ->where('ordenes_produccion_radicados.id_radicado', $id_radicado)
                ->whereNotIn('ordenes_produccion_radicados.actividad', [10, 11, 12, 8, 14, 15])
                ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                ->groupBy(
                    'ordenes_produccion_radicados.id',
                    'ordenes_produccion_radicados.orden_produccion',
                    'ordenes_produccion_radicados.cantidad_estructuras',
                    'ordenes_produccion_radicados.numero_estructura',
                    'ordenes_produccion_radicados.estado_despacho',
                    'ordenes_produccion_radicados.estado_calidad',
                    'ordenes_produccion_radicados.actividad',
                    'ordenes_produccion_radicados.created_at',
                    'produccion_sistemas.descripcion'
                )
                ->orderByRaw("
                    CASE
                        WHEN ordenes_produccion_radicados.actividad = 0 THEN 0
                        WHEN ordenes_produccion_radicados.estado_despacho = 1 THEN 1
                        WHEN ordenes_produccion_radicados.estado_despacho = 2 THEN 2
                        WHEN ordenes_produccion_radicados.estado_calidad = 1 THEN 3
                        ELSE 4
                    END
                ")
                ->get();

            // 2. Para cada orden de producción, contar piezas con al menos una etiqueta en estado = 1
            foreach ($ordenes_produccion_radicados as $op) {
                // Traemos todas las piezas distintas para ese id_orden_produccion
                $piezasConEstado1 = DB::table('ordenes_produccion_detalles')
                    ->where('id_orden_produccion', $op->id)
                    ->where('estado', 1)
                    ->distinct('pieza')
                    ->pluck('pieza');
                // El total de piezas en estado 1 es la cantidad de diferentes piezas que tienen al menos una etiqueta en estado 1
                $op->cantidad_piezas_pendientes = $piezasConEstado1->count();

                // Novedades pendientes de la orden (cualquier proceso) para el badge.
                // Remisiones despacha, por lo que debe ver novedades de todas las áreas.
                $op->novedades_pendientes = $this->contarNovedadesPendientes($op->id);
            }
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron Ordenes de Producción de manera correcta", "Tipo"=> "success", "ordenes_produccion_radicados" => $ordenes_produccion_radicados
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }    
    public function ListarOrdenesProduccionRadicados(){
        $datos = json_decode($_POST['data']);
        // $tipoUser = Auth::user()->roles->first()->id;
        try {
            $radicado = DB::table('radicaciones')->where('consecutivo', $datos->codigo_radicado)->first();
            $ordenes_produccion_radicados = DB::table('ordenes_produccion_radicados')
                            ->join('radicaciones', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                            ->join('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                            ->join('obras', 'contratos.idObra', '=', 'obras.id')
                            // ->join('municipios', 'obras.idMunicipio', 'municipios.id_municipio')
                            ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                            ->whereIn('ordenes_produccion_radicados.actividad', [6, 13])
                            ->where('ordenes_produccion_radicados.id_radicado', $radicado->id)
                            // ->where('ordenes_produccion_radicados.orden_produccion', 421997)
                            ->select(
                                'ordenes_produccion_radicados.id as id',
                                'ordenes_produccion_radicados.orden_produccion as orden_produccion',
                                'ordenes_produccion_radicados.numero_estructura as numero_estructura',
                                'ordenes_produccion_radicados.descripcion as descripcion',
                                'ordenes_produccion_radicados.cantidad_estructuras as cantidad_estructuras',
                                // 'ordenes_produccion_radicados.id_contrato as id_contrato',
                                // 'obras.direccion as direccion_obra',
                                // 'obras.idMunicipio as idMunicipio',
                                // 'ordenes_produccion_radicados.observacion as observacion'
                            )
                            ->get()
                            
                            ->map(function ($item) {
                                // Calcular la cantidad despachada para esta orden de la tabla de ordenes_produccion_despachos
                                // $cantidad_despachada = DB::table('ordenes_produccion_despachos')
                                // ->where('id_orden_produccion', $item->id)
                                // ->sum('cantidad');
                                // Ahora se calcula con remisiones_lines
                                $cantidad_despachada = DB::table('remisiones_lines')
                                ->where('id_orden_produccion', $item->id)
                                ->sum('cantidad');
                                // Calcular el pendiente
                                $item->pendiente = $item->cantidad_estructuras - $cantidad_despachada;
                                $item->entregado =  $cantidad_despachada;
                                $item->observacion = "";
                                $item->cantidad = "";
                                $item->seleccionado = false; // 👈 Booleano real
                                return $item;
                            });
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron OPs de manera correcta", "Tipo"=> "success", "ordenes_produccion_radicados" => $ordenes_produccion_radicados,
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarOrdenesProduccionRadicadosFiltro(){
        try {
            $obras = DB::table('radicaciones')
                    ->leftJoin('contratos', 'radicaciones.idContrato', '=', 'contratos.id')
                    ->leftJoin('obras', 'contratos.idObra', '=', 'obras.id')
                    ->leftJoin('ordenes_produccion_radicados', 'ordenes_produccion_radicados.id_radicado', '=', 'radicaciones.id')
                    ->whereNotNull('ordenes_produccion_radicados.orden_produccion')
                    ->select(
                        'radicaciones.id as id',
                        'radicaciones.id as id_radicado',
                        'obras.id as id_obra',
                        'radicaciones.consecutivo as consecutivo',
                        'obras.nombre as nombre_obra'
                    )
                    ->groupBy('radicaciones.id', 'radicaciones.consecutivo', 'obras.id', 'obras.nombre')
                    ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron Radicados de manera correcta", "Tipo"=> "success", "obras" => $obras,
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Guardar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        $id = $datos->id ?? null;
        // El código de la remisión es propiedad exclusiva del servidor: nunca se toma del request.
        // Tomarlo del formulario permitía que un autoguardado rezagado (estado 0, código vacío)
        // pisara el consecutivo recién generado por la petición de guardado.
        $id_radicado = $datos->id_radicado ?? null;
        $fecha = $datos->fecha ?? null;
        $id_transportadora = $datos->id_transportadora ?? null;
        $id_conductor = $datos->id_conductor ?? null;
        $id_vehiculo = $datos->id_vehiculo ?? null;
        $sello_seguridad = $datos->sello_seguridad ?? null;
        $valor = $datos->valor ?? null;
        $observaciones = $datos->observaciones ?? null;
        $estado = $datos->estado ?? null;
        $estado_anterior = null;
        DB::beginTransaction();
        try {
            if ($id == null) {
                $remision = new remisiones();
            }else{
                $remision = remisiones::find($id);
            }
            $estado_anterior = $remision->estado ?? 0;
            // Se parte del código que ya tiene la remisión en base de datos, no del que envía el formulario.
            $codigo = $remision->codigo ?? null;
            $sin_codigo = ($codigo === null || $codigo === '');

            // El consecutivo se genera una sola vez: cuando la remisión pasa de borrador a guardada
            // y todavía no tiene código. Una remisión que ya lo tiene nunca lo pierde ni lo cambia.
            if ($estado == 1 && $estado_anterior == 0 && $sin_codigo) {
                // El código se guarda como texto, así que hay que buscar el mayor por su
                // valor numérico: comparándolo como texto '999' quedaba por encima de
                // '1000' y todas las remisiones nuevas volvían a recibir el mismo código.
                // Se ignoran los códigos no numéricos y el lockForUpdate impide que dos
                // guardados simultáneos lean el mismo máximo y generen códigos repetidos.
                $ultimoCodigo = DB::table('remisiones')
                    ->whereNotNull('codigo')
                    ->whereRaw("codigo REGEXP '^[0-9]+$'")
                    ->lockForUpdate()
                    ->max(DB::raw('CAST(codigo AS UNSIGNED)'));

                // Si no hay remisiones previas con código numérico, inicia en 001.
                $codigo = str_pad(((int) $ultimoCodigo) + 1, 3, '0', STR_PAD_LEFT);
                $sin_codigo = false;
            }

            // Solo se escribe la columna cuando hay un código real, para no sobreescribir con vacío.
            if (!$sin_codigo) {
                $remision->codigo = $codigo;
            }

            // Un autoguardado rezagado no puede devolver a borrador una remisión ya guardada.
            // Las transiciones legítimas a estado 2 (finalizada) y 3 (anulada) tienen sus propios endpoints.
            if ($estado == 0 && $estado_anterior > 0) {
                $estado = $estado_anterior;
            }
            $remision->id_radicado = $datos->id_radicado;
            $remision->id_transportadora = $id_transportadora;
            $remision->fecha = $fecha;
            $remision->id_conductor = $id_conductor;
            $remision->id_vehiculo = $id_vehiculo;
            $remision->sello_seguridad = $sello_seguridad;
            $remision->observaciones = $observaciones;
            $remision->valor = $valor;
            $remision->estado = $estado;
            $remision->id_usuario_crea = $userId;
            $remision->id_usuario_modifica = $userId;
            $remision->created_at = date('Y-m-d H:i:s');
            $remision->updated_at = date('Y-m-d H:i:s');
            $remision->save();


            if ($estado == 1 && $estado_anterior == 0) {
                // Actualizar todas las remisiones_lines asociadas a la remisión a estado 1
                $remisionesLines = remisiones_lines::where('id_remision', $remision->id)->get();
                foreach ($remisionesLines as $line) {
                    $line->estado = 1;
                    $line->save();

                    // Para cada remision line, buscar el orden de produccion detalle y actualizar su estado a 2
                    if ($line->id_orden_produccion_detalle) {
                        // Primero obtenemos el detalle como objeto (no el update directamente)
                        $detalle = DB::table('ordenes_produccion_detalles')
                            ->where('id', $line->id_orden_produccion_detalle)
                            ->first();

                        if ($detalle) {
                            // Ahora sí actualizamos el estado del detalle
                            DB::table('ordenes_produccion_detalles')
                                ->where('id', $line->id_orden_produccion_detalle)
                                ->update(['estado' => 2, 'id_usuario_modifica' => $userId, 'updated_at' => date('Y-m-d H:i:s')]);

                            // buscar el id_orden_produccion en ordenes_produccion_radicados y actualizar el estado_despacho a 1
                            DB::table('ordenes_produccion_radicados')
                                ->where('id', $detalle->id_orden_produccion)
                                ->update([
                                    'estado_despacho'     => 1,
                                    'id_usuario_modifica' => $userId,
                                    'updated_at'          => date('Y-m-d H:i:s'),
                                ]);

                            $existeOrdenProduccionDespacho = DB::table('ordenes_produccion_despachos')
                                ->where('id_orden_produccion', $detalle->id_orden_produccion)
                                ->where('numero_remision', $remision->codigo)
                                ->first();
                            if (!$existeOrdenProduccionDespacho) {
                                DB::table('ordenes_produccion_despachos')->insert([
                                    'id_orden_produccion' => $detalle->id_orden_produccion,
                                    'fecha' => $remision->fecha,
                                    'numero_remision' => $remision->codigo,
                                    'observaciones' => $remision->observaciones,
                                    'estado' => 1,
                                    'id_usuario_crea' => $userId,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'id_usuario_modifica' => $userId,
                                    'updated_at' => date('Y-m-d H:i:s'),
                                ]);
                            }
                        }
                    }
                }
            }

            $remision = DB::table('remisiones')
                ->leftJoin('transportadoras', 'remisiones.id_transportadora', 'transportadoras.id')
                ->leftJoin('users as conductores', 'remisiones.id_conductor', 'conductores.id')
                ->leftJoin('vehiculos', 'remisiones.id_vehiculo', 'vehiculos.id')
                ->leftJoin('radicaciones', 'remisiones.id_radicado', 'radicaciones.id')
                ->leftJoin('contratos', 'radicaciones.idContrato', 'contratos.id')
                ->leftJoin('obras', 'contratos.idObra', 'obras.id')
                ->leftJoin('municipios', 'obras.idMunicipio', 'municipios.id_municipio')
                ->leftJoin('departamentos', 'municipios.departamento_id', 'departamentos.id_departamento')
                ->leftJoin('users', 'remisiones.id_usuario_crea', 'users.id')
                ->select(
                    'remisiones.*',
                    'transportadoras.descripcion as nombre_transportadora', 
                    'conductores.name as nombre_conductor',
                    DB::raw("'' as apellido_conductor"),
                    'vehiculos.descripcion as placa_vehiculo',
                    'obras.nombre as nombre_obra',
                    'obras.direccion as direccion', 
                    'radicaciones.consecutivo as consecutivo_radicado',
                    DB::raw("CONCAT(municipios.municipio, ' - ', departamentos.departamento) as ciudad"),
                    'users.name as nombre_usuario_crea'
                )
                ->where('remisiones.id', '=', $remision->id)
                ->first();
            DB::commit();

            $mensaje = [
                "Titulo"=>"Éxito", "Respuesta"=>"Se guardó el registro correctamente", "Tipo"=>"success", "remision" => $remision
            ];
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            $mensaje = [
                "Titulo"=>"Error", "Respuesta"=>"No se guardó el registro correctamente", "Tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Mostrar(){
        $datos = json_decode($_POST['data']);
        try {
            // $usuarios = User::find($datos->id);
            $remision = DB::table('remisiones')
                        ->leftJoin('transportadoras', 'remisiones.id_transportadora', 'transportadoras.id')
                        ->leftJoin('users as conductores', 'remisiones.id_conductor', 'conductores.id')
                        ->leftJoin('vehiculos', 'remisiones.id_vehiculo', 'vehiculos.id')
                        ->leftJoin('radicaciones', 'remisiones.id_radicado', 'radicaciones.id')
                        ->leftJoin('contratos', 'radicaciones.idContrato', 'contratos.id')
                        ->leftJoin('obras', 'contratos.idObra', 'obras.id')
                        ->leftJoin('municipios', 'obras.idMunicipio', 'municipios.id_municipio')
                        ->leftJoin('departamentos', 'municipios.departamento_id', 'departamentos.id_departamento')
                        ->leftJoin('users', 'remisiones.id_usuario_crea', 'users.id')
                        ->select(
                            'remisiones.*',
                            'transportadoras.descripcion as nombre_transportadora', 
                            'conductores.name as nombre_conductor',
                            DB::raw("'' as apellido_conductor"),
                            'vehiculos.descripcion as placa_vehiculo',
                            'obras.nombre as nombre_obra',
                            'obras.direccion as direccion', 
                            'radicaciones.consecutivo as consecutivo_radicado',
                            DB::raw("CONCAT(municipios.municipio, ' - ', departamentos.departamento) as ciudad"),
                            'users.name as nombre_usuario_crea'
                        )
                        ->where('remisiones.id', '=', $datos->id)
                        ->first();

            // Consultar las remisiones lines y estructurarlas como en remisiones.js (802-893)
            $remisiones_lines_raw = remisiones_lines::where('id_remision', $remision->id)->get();

            // 1️⃣ Mapear las líneas agrupando por id_orden_produccion
            $encabezados = [];
            foreach ($remisiones_lines_raw as $line) {
                // Se necesita info de orden de producción detalle y orden producción general
                $detalle = DB::table('ordenes_produccion_detalles')
                    ->where('id', $line->id_orden_produccion_detalle)
                    ->first();

                if (!$detalle) continue;


                $tipo_etiqueta = DB::table('tipos_etiquetas')
                    ->where('id', $detalle->id_tipo_etiqueta)
                    ->first();
                
                if (!$tipo_etiqueta) continue;

                $ultima_pieza = DB::table('ordenes_produccion_detalles')
                    ->where('id_orden_produccion', $detalle->id_orden_produccion)
                    ->orderBy('pieza', 'desc')
                    // ->orderBy('consecutivo_etiqueta', 'desc')
                    ->first();

                $ultima_etiqueta = DB::table('ordenes_produccion_detalles')
                    ->where('id_orden_produccion', $detalle->id_orden_produccion)
                    ->where('pieza', $detalle->pieza)
                    ->where('id_tipo_etiqueta', $detalle->id_tipo_etiqueta)
                    ->orderBy('consecutivo_etiqueta', 'desc')
                    ->first();

                if (!$ultima_pieza) continue;

                $cantidad_total_piezas = $ultima_pieza->pieza;
                $consecutivo_etiqueta_total = $ultima_etiqueta->consecutivo_etiqueta;
                $orden_produccion = DB::table('ordenes_produccion_radicados')
                    ->where('id', $detalle->id_orden_produccion)
                    ->first();

                if (!$orden_produccion) continue;

                $id_orden = $detalle->id_orden_produccion;
                // Obtener la cantidad de piezas pendientes (estado 1) para esta orden de producción
                $cantidad_piezas_por_orden = DB::table('ordenes_produccion_detalles')
                    ->where('id_orden_produccion', $id_orden)
                    // ->where('estado', '!=', 0)
                    ->where('estado', 1)
                    ->distinct('pieza')
                    ->count('pieza');



                if (!isset($encabezados[$id_orden])) {
                    $encabezados[$id_orden] = [
                        'id_orden_produccion' => $id_orden,
                        'orden_produccion'    => $orden_produccion->orden_produccion,
                        'descripcion'         => $orden_produccion->descripcion ?? '',
                        'ubicacion'           => $orden_produccion->ubicacion ?? '', // puedes agregar si aplica
                        'observaciones'       => $line->observaciones ?? '',
                        'cantidad_piezas_por_orden' => $cantidad_piezas_por_orden ?? 0,
                        'novedades_pendientes' => $this->contarNovedadesPendientes($id_orden),
                        'piezas'              => []
                    ];
                }

                // Buscar o crear pieza
                $pieza_id = $detalle->pieza ?? '';
                $piezaKey = null;
                foreach ($encabezados[$id_orden]['piezas'] as $k => $pieza) {
                    if ($pieza['pieza'] == $pieza_id) {
                        $piezaKey = $k;
                        break;
                    }
                }
                // Obtener la cantidad de etiquetas pendientes (estado 1) para esta pieza específica
                $cantidad_etiquetas_por_pieza = DB::table('ordenes_produccion_detalles')
                    ->where('id_orden_produccion', $id_orden)
                    ->where('pieza', $pieza_id)
                    // ->where('estado', '!=', 0)
                    ->where('estado', 1)
                    ->count();

                if (is_null($piezaKey)) {
                    $piezaKey = count($encabezados[$id_orden]['piezas']);
                    $encabezados[$id_orden]['piezas'][] = [
                        'pieza' => $pieza_id,
                        'cantidad_total_piezas' => $cantidad_total_piezas ?? 1,
                        'cantidad_etiquetas_por_pieza' => $cantidad_etiquetas_por_pieza ?? 0,
                        'etiquetas' => []
                    ];
                }

                // Etiqueta info: campos que necesita el front
                $encabezados[$id_orden]['piezas'][$piezaKey]['etiquetas'][] = [
                    'id_remision_line'           => $line->id,
                    'id_orden_produccion_detalle'=> $detalle->id,
                    'consecutivo_etiqueta'       => $detalle->consecutivo_etiqueta ?? '',
                    'consecutivo_etiqueta_total' => $consecutivo_etiqueta_total ?? '',
                    'tipo_etiqueta'              => $tipo_etiqueta->descripcion ?? '',
                    'id_tipo_etiqueta'           => $tipo_etiqueta->id ?? '',
                    'codigo_producto'            => $detalle->codigo_producto ?? '',
                    'id_orden_produccion'        => $detalle->id_orden_produccion,
                    'cantidad'                   => $detalle->cantidad ?? '',
                    'observaciones'              => $detalle->observaciones ?? ''
                ];
            }
            // Reindexa los encabezados en array simple
            $remisiones_lines = array_values($encabezados);

            $mensaje = [
                "titulo"=>"Éxito",
                "mensaje"=>"La respuesta ha sido correcta",
                "tipo"=>"success",
                "remision" => $remision,
                "remisiones_lines" => $remisiones_lines
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"La respuesta NO ha sido correcta", "tipo"=>"error", "remision" => $remision
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarContratosRemisiones(){
        try {
            $contratos = DB::table('contratos')->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron Contratos de manera correcta", "Tipo"=> "success", "contratos" => $contratos
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Actualizar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        // dd($datos);
        try {
            // $orden_produccion = ordenes_produccion_radicados::where('orden_produccion', $datos->remisiones_lines->)->first();

            $remision = remisiones::find($datos->id);
            // El código lo asigna el servidor al guardar la remisión; aquí no se toca.
            $remision->id_contrato = $datos->id_contrato;
            $remision->id_transportadora = $datos->id_transportadora;
            $remision->fecha = $datos->fecha;
            $remision->ciudad = $datos->ciudad_obra;
            $remision->id_conductor = $datos->id_conductor;
            $remision->id_placa = $datos->id_vehiculo;
            $remision->sello_seguridad = $datos->sello_seguridad;
            $remision->observaciones = $datos->observaciones;
            $remision->valor = $datos->valor;
            $remision->estado = $datos->estado;
            $remision->direccion = $datos->direccion_obra;
            $remision->id_usuario_modifica = $userId;
            $remision->updated_at = date('Y-m-d H:i:s');
            $remision->save();
            //Actualiza estado del line
            foreach($datos->remisiones_lines as $item){
                $remision_line = remisiones_lines::find($item->id);
                $remision_line->estado = 2;
                $remision_line->save();
            }
            //Crea registro en ordens_produccion_despacho
            foreach ($datos->remisiones_lines as $item) {
                // Buscar si ya existe un despacho con ese id_orden_produccion
                $orden_produccion_despacho = ordenes_produccion_despachos::where('id_orden_produccion', $item->id_orden_produccion)->first();
            
                if ($orden_produccion_despacho) {
                    // Ya existe, actualizar campos necesarios
                    $orden_produccion_despacho->cantidad = $item->cantidad;
                    $orden_produccion_despacho->fecha = $datos->fecha;
                    $orden_produccion_despacho->id_usuario_modifica = $userId;
                    $orden_produccion_despacho->updated_at = date('Y-m-d H:i:s');
                } else {
                    // No existe, crear nuevo
                    $orden_produccion_despacho = new ordenes_produccion_despachos();
                    $orden_produccion_despacho->id_orden_produccion = $item->id_orden_produccion;
                    $orden_produccion_despacho->fecha = $datos->fecha;
                    $orden_produccion_despacho->numero_remision = null;
                    $orden_produccion_despacho->cantidad = $item->cantidad;
                    $orden_produccion_despacho->observaciones = null;
                    $orden_produccion_despacho->estado = 1;
                    $orden_produccion_despacho->multiple = null;
                    $orden_produccion_despacho->id_usuario_crea = $userId;
                    $orden_produccion_despacho->id_usuario_modifica = $userId;
                    $orden_produccion_despacho->created_at = date('Y-m-d H:i:s');
                    $orden_produccion_despacho->updated_at = date('Y-m-d H:i:s');
                }
                $orden_produccion_despacho->save();
            }
            
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se ha actualizado correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se ha actualizado correctamente", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ListarRemisionesLines(){
        $datos = json_decode($_POST['data']);
        try {
            $remisiones_lines = DB::table('remisiones_lines')
                        ->leftJoin('ordenes_produccion_radicados', 'remisiones_lines.id_orden_produccion', 'ordenes_produccion_radicados.id')
                        ->where('remisiones_lines.id_remision', $datos->id_remision)
                        ->select('remisiones_lines.id', 'remisiones_lines.descripcion', 'remisiones_lines.cantidad', 'remisiones_lines.observacion', 'remisiones_lines.estado', 'ordenes_produccion_radicados.orden_produccion as orden_produccion',
                        'remisiones_lines.id_orden_produccion')
                        ->get();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se listaron Remisiones Lines de manera correcta", "Tipo"=> "success", "remisiones_lines" => $remisiones_lines
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function GuardarObservacionesRemisionLine(){
        $datos = json_decode($_POST['data']);
        $id_remision = $datos->id_remision ?? null;
        $id_orden_produccion = $datos->id_orden_produccion ?? null;
        $observaciones = $datos->observaciones ?? null;

        try {
            if (!$id_remision || !$id_orden_produccion) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "Datos incompletos para guardar observaciones.",
                    "Tipo" => "warning"
                ]);
            }

            $idsDetalles = DB::table('ordenes_produccion_detalles')
                ->where('id_orden_produccion', $id_orden_produccion)
                ->pluck('id');

            if ($idsDetalles->isEmpty()) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "No se encontraron detalles para la orden de producción.",
                    "Tipo" => "warning"
                ]);
            }

            remisiones_lines::where('id_remision', $id_remision)
                ->whereIn('id_orden_produccion_detalle', $idsDetalles)
                ->update([
                    'observaciones' => $observaciones,
                    'id_usuario_modifica' => Auth()->id(),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Observaciones guardadas correctamente.",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salio mal contactese con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }

        return json_encode($mensaje);
    }

    public function EliminarRemisionLine(){
        $datos = json_decode($_POST['data']);
        try {
            $remision_line = remisiones_lines::find($datos->id);
            $remision_line->delete();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se eliminó de manera correcta", "Tipo"=> "success", "id_remision" => $remision_line->id_remision
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function BuscarEtiquetaOrdenProduccion(){
        $datos = json_decode($_POST['data']);
        $codigo_producto = $datos->codigo_producto ?? null;
        $id_radicado = $datos->id_radicado ?? null;
        $id_remision = $datos->id_remision ?? null;
        $pieza = null;
        $codigo_producto_normalizado = str_replace(["-", "'"], '', (string) $codigo_producto);
        try {
            //buscar en ordenes_produccion_detalles por el campo codigo_producto
            $pieza = DB::table('ordenes_produccion_detalles as opd')
                ->join('ordenes_produccion_radicados as opr', 'opd.id_orden_produccion', '=', 'opr.id')
                ->join('tipos_etiquetas as te', 'opd.id_tipo_etiqueta', '=', 'te.id')
                ->where(function ($query) use ($codigo_producto, $codigo_producto_normalizado) {
                    $query->where('opd.codigo_producto', $codigo_producto)
                        ->orWhere('opd.codigo_producto_temp', $codigo_producto)
                        ->orWhereRaw("REPLACE(REPLACE(opd.codigo_producto_temp, '-', ''), \"'\", '') = ?", [$codigo_producto_normalizado]);
                })
                ->where('opr.id_radicado', $id_radicado)
                ->whereIn('opd.estado', [1, 0])
                ->select(
                    'opd.id as id_orden_produccion_detalle', 
                    'opr.id as id_orden_produccion', 
                    'opr.orden_produccion', 
                    'opr.descripcion', 
                    'opr.ubicacion', 
                    'opd.pieza',
                    'opd.consecutivo_etiqueta', 
                    'te.descripcion as tipo_etiqueta',
                    'te.id as id_tipo_etiqueta',
                    'opd.estado', 
                    'opd.codigo_producto',
                    'opd.cantidad',
                    'opd.observaciones',
                    'opr.estado_calidad'
                )
                ->orderBy('opd.consecutivo_etiqueta', 'asc')
                ->first();

            if($pieza && $pieza->estado_calidad != 2){
                $id_orden_produccion = $pieza->id_orden_produccion ?? null;
                $pieza_consecutivo = $pieza->pieza ?? null;
                $ordenes_produccion_calidad_historial = DB::table('ordenes_produccion_calidad_historial')
                    ->where('id_orden_produccion', $id_orden_produccion)
                    ->orderBy('id', 'desc')
                    ->first();
                if ($ordenes_produccion_calidad_historial) {
                    $piezas_devolucion = $ordenes_produccion_calidad_historial->piezas_devolucion ?? null;
                    $piezas_devolucion = json_decode($piezas_devolucion, true);
                    if (count($piezas_devolucion) > 0) {
                        if (in_array($pieza_consecutivo, $piezas_devolucion)) {
                            $codigoPieza = $pieza->codigo_producto ?? $codigo_producto ?? '';
                            $mensaje = [
                                "Titulo" => "Alerta",
                                "Respuesta" => "La pieza {$pieza_consecutivo} se encuentra en calidad",
                                "Tipo" => "warning",
                            ];
                            return json_encode($mensaje);
                        }
                    }
                }else{
                    $mensaje = [
                        "Titulo" => "Alerta", "Respuesta"=> "La orden de producción está pendiente en calidad", "Tipo"=> "warning"
                    ];   
                    return json_encode($mensaje);
                }
            }

            if ($pieza) {
                $etiquetaEnOtraRemision = remisiones_lines::where('id_orden_produccion_detalle', $pieza->id_orden_produccion_detalle)
                    ->where('id_remision', '!=', $id_remision)
                    ->first();

                if ($etiquetaEnOtraRemision) {
                    $mensaje = [
                        "Titulo" => "Alerta",
                        "Respuesta" => "La etiqueta ya se encuentra asociada a otra remisión.",
                        "Tipo" => "warning"
                    ];
                    return json_encode($mensaje);
                }
            }

                
            if($pieza && $pieza->estado == 1){
                $ultima_pieza = DB::table('ordenes_produccion_detalles as opd')
                    ->join('ordenes_produccion_radicados as opr', 'opd.id_orden_produccion', '=', 'opr.id')
                    ->where('opd.id_orden_produccion', $pieza->id_orden_produccion ?? null)
                    ->where('opd.id_tipo_etiqueta', $pieza->id_tipo_etiqueta ?? null)
                    ->where('opr.id_radicado', $id_radicado ?? null)
                    // ->where('opd.estado', 1)
                    ->orderBy('opd.pieza', 'desc')
                    // ->orderBy('opd.consecutivo_etiqueta', 'desc')
                    ->first();
                $pieza->cantidad_total_piezas = $ultima_pieza->pieza;

                $ultima_etiqueta = DB::table('ordenes_produccion_detalles as opd')
                    ->join('ordenes_produccion_radicados as opr', 'opd.id_orden_produccion', '=', 'opr.id')
                    ->where('opd.id_orden_produccion', $pieza->id_orden_produccion ?? null)
                    ->where('opd.id_tipo_etiqueta', $pieza->id_tipo_etiqueta ?? null)
                    ->where('opr.id_radicado', $id_radicado ?? null)
                    // ->where('opd.estado', 1)
                    ->orderBy('opd.consecutivo_etiqueta', 'desc')
                    ->first();
                $pieza->consecutivo_etiqueta_total = $ultima_etiqueta->consecutivo_etiqueta;

                // Obtener la cantidad de piezas pendientes (estado 1) para esta orden de producción
                $cantidad_piezas_por_orden = DB::table('ordenes_produccion_detalles')
                    ->where('id_orden_produccion', $pieza->id_orden_produccion)
                    // ->where('estado', '!=', 0)
                    ->where('estado', 1)
                    ->distinct('pieza')
                    ->count('pieza');
                $pieza->cantidad_piezas_por_orden = $cantidad_piezas_por_orden;

                // Obtener la cantidad de etiquetas pendientes (estado 1) para esta pieza específica
                $cantidad_etiquetas_por_pieza = DB::table('ordenes_produccion_detalles')
                    ->where('id_orden_produccion', $pieza->id_orden_produccion)
                    ->where('pieza', $pieza->pieza)
                    // ->where('estado', '!=', 0)
                    ->where('estado', 1)
                    ->count();

                $pieza->cantidad_etiquetas_por_pieza = $cantidad_etiquetas_por_pieza;

                //Guardar una remision line
                //antes de crearla verificar si ya existe por el id_orden_produccion_detalle y id_remision
                $remision_line = remisiones_lines::where('id_orden_produccion_detalle', $pieza->id_orden_produccion_detalle)->where('id_remision', $id_remision)->first();
                if(!$remision_line){
                    $remision_line = remisiones_lines::create([
                        'id_remision' => $id_remision,
                        'id_orden_produccion_detalle' => $pieza->id_orden_produccion_detalle,
                        'estado' => 0,
                        'id_usuario_crea' => Auth()->id(),
                        'id_usuario_modifica' => Auth()->id(),
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                    $pieza->id_remision_line = $remision_line->id;
                }else{
                    $pieza->id_remision_line = $remision_line->id;
                }
            }

            if ($pieza) {
                $pieza->novedades_pendientes = $this->contarNovedadesPendientes($pieza->id_orden_produccion);
                // La pieza se carga igual; solo se advierte si tiene novedades sin finalizar.
                $pieza->novedad_pendiente_pieza = $this->piezaTieneNovedadPendiente(
                    $pieza->id_orden_produccion,
                    $pieza->pieza
                );
            }

            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se encontró la pieza de manera correcta", "Tipo"=> "success", "pieza" => $pieza
            ];

            if ($pieza && $pieza->novedad_pendiente_pieza) {
                $mensaje["alertaNovedad"] = "La pieza {$pieza->pieza} tiene novedades pendientes.";
            }
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta"=> "No se encontró la pieza de manera correcta", "Tipo"=> "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function EliminarRemisionLineEtiqueta(){
        $datos = json_decode($_POST['data']);
        $id_remision_line = $datos->id_remision_line ?? null;
        try {
            $remision_line = remisiones_lines::find($id_remision_line);
            $remision_line->delete();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se eliminó de manera correcta", "Tipo"=> "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function CancelarRemision(){
        $datos = json_decode($_POST['data']);
        try {
            $remision = remisiones::find($datos->id);

            if ($remision) {
                // Eliminar los detalles asociados (remisiones_lines)
                remisiones_lines::where('id_remision', $datos->id)->delete();
                // Eliminar la remisión
                $remision->delete();
            }
            
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se canceló de manera correcta", "Tipo"=> "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function AnularRemision(){
        $datos = json_decode($_POST['data']);
        try {
            $remision = remisiones::find($datos->id);
            $remision->estado = 3;
            $remision->id_usuario_modifica = Auth()->id();
            $remision->updated_at = date('Y-m-d H:i:s');
            $remision->save();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se anuló de manera correcta", "Tipo"=> "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function FinalizarRemision(){
        $datos = json_decode($_POST['data']);
        DB::beginTransaction();
        try {
            $remision = remisiones::find($datos->id);
            $remision->estado = 2;
            $remision->id_usuario_modifica = Auth()->id();
            $remision->updated_at = date('Y-m-d H:i:s');
            $remision->save();

            // actualizar el estado de las remisiones_lines a 2
            $remisiones_lines = remisiones_lines::where('id_remision', $datos->id)->get();
            foreach($remisiones_lines as $item){
                $orden_produccion_detalle = ordenes_produccion_detalles::find($item->id_orden_produccion_detalle);
                if($orden_produccion_detalle){
                    $orden_produccion_detalle->estado = 3;
                    $orden_produccion_detalle->id_usuario_modifica = Auth()->id();
                    $orden_produccion_detalle->updated_at = date('Y-m-d H:i:s');
                    $orden_produccion_detalle->save();

                    $id_orden_produccion = $orden_produccion_detalle->id_orden_produccion;
                    $ordenes_produccion_detalles = ordenes_produccion_detalles::where('id_orden_produccion', $id_orden_produccion)->where('estado', 1)->get();
                    if(count($ordenes_produccion_detalles) == 0){
                        $orden_produccion = ordenes_produccion_radicados::find($id_orden_produccion);
                        $orden_produccion->estado_despacho = 2;
                        $orden_produccion->actividad = 13;
                        $orden_produccion->id_usuario_modifica = Auth()->id();
                        $orden_produccion->updated_at = date('Y-m-d H:i:s');
                        $orden_produccion->save();
                                                                                                                              
                         // Estado despacho a ingresar
                         $radicadosDespacho = DB::table('ordenes_produccion_radicados')
                         ->where('id_radicado', $orden_produccion->id_radicado)
                         ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                         ->whereNotNull('orden_produccion')
                         ->pluck('estado_despacho');
                        $estado_despacho = 1;
                        if ($radicadosDespacho->every(fn($estado) => $estado == 2)) {
                            $estado_despacho = 2;
                        } else {
                            $estado_despacho = 1;
                        }
                        DB::table('control_despachos')->where('id_radicado', $orden_produccion->id_radicado)->update(['estado' => $estado_despacho]);
                    }
                }
                $item->estado = 2;
                $item->save();
            }
            DB::commit();
            $mensaje = [
                "Titulo" => "Éxito", "Respuesta"=> "Se finalizó de manera correcta", "Tipo"=> "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contactese con el administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function GeneraControlDespachosInicial()
    {
        try {
            // Paso 1: Obtener todos los id_orden_produccion únicos de detalles
            $ordenesProduccionIds = DB::table('ordenes_produccion_detalles')
                ->whereNotNull('id_orden_produccion')
                ->distinct()
                ->pluck('id_orden_produccion')
                ->toArray();

            // dd($ordenesProduccionIds);

            // Paso 2: Recorrer cada id_orden_produccion
            foreach ($ordenesProduccionIds as $idOrdenProduccion) {
                // Obtener el radicado asociado a esta orden de producción en la tabla ordenes_produccion_radicados
                $radicado = DB::table('ordenes_produccion_radicados')
                    ->where('id', $idOrdenProduccion)
                    ->first();

                if (!$radicado) continue;

                // Verificar si el estado_calidad está en 2
                if ($radicado->estado_calidad == 2 && $radicado->estado_despacho != 2) {
                    // Verificar si ya existe el control_despachos para este id_radicado
                    $existeControl = DB::table('control_despachos')
                        ->where('id_radicado', $radicado->id_radicado)
                        ->exists();

                    if (!$existeControl) {
                        // Determinar el consecutivo
                        $ultimo = DB::table('control_despachos')->orderBy('id', 'desc')->first();
                        $consecutivo = $ultimo ? (int)$ultimo->consecutivo + 1 : 1;
                        $consecutivo = str_pad($consecutivo, 3, "0", STR_PAD_LEFT);

                        // Estado despacho a ingresar
                        $radicadosDespacho = DB::table('ordenes_produccion_radicados')
                            ->where('id_radicado', $radicado->id_radicado)
                            ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                            ->whereNotNull('orden_produccion')
                            ->pluck('estado_despacho');
                        $estado_despacho = 1;
                        if ($radicadosDespacho->every(fn($estado) => $estado == 2)) {
                            $estado_despacho = 2;
                        } else {
                            $estado_despacho = 1;
                        }

                        // Solo crear SI el estado a ingresar es 1 (el radicado no está finalizado completamente)
                        if ($estado_despacho == 1) {
                            DB::table('control_despachos')->insert([
                                'id_control_calidad' => null, // si tienes esta relación, puedes buscarla como en el ejemplo de file_context_0
                                'id_radicado' => $radicado->id_radicado,
                                'fecha' => date('Y-m-d'),
                                'consecutivo' => $consecutivo,
                                'estado' => $estado_despacho,
                                'id_usuario_crea' => Auth()->id(),
                                'id_usuario_modifica' => Auth()->id(),
                                'created_at' => date('Y-m-d H:i:s'),
                                'updated_at' => date('Y-m-d H:i:s'),
                            ]);
                        }
                    }
                }
            }

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se generaron los controles de despacho correctamente",
                "Tipo" => "success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salio mal durante la generación de controles de despacho.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function ListarEtiquetasOrdenProduccion(){
        $datos = json_decode($_POST['data']);
        $id_orden_produccion = $datos->id_orden_produccion ?? null;
        try {
            // Traer detalles de la orden de producción (id_orden_produccion), solo los que:
            // - su id no existe en remisiones_lines (como id_orden_produccion_detalle)
            // - estado = 1
            // - Agrupar el resultado por pieza, y dentro de cada pieza un array de etiquetas (detalles)

            // Obtener todos los detalles "pendientes" no presentes en remisiones_lines
            $detalles = DB::table('ordenes_produccion_detalles as opd')
                ->join('tipos_etiquetas as te', 'opd.id_tipo_etiqueta', '=', 'te.id')
                ->where('opd.id_orden_produccion', $id_orden_produccion)
                ->where('opd.estado', 1)
                ->whereNotIn('opd.id', function($query){
                    $query->select('id_orden_produccion_detalle')
                        ->from('remisiones_lines');
                })
                ->select('opd.id', 'opd.pieza', 'opd.consecutivo_etiqueta', 'opd.observaciones','opd.id_orden_produccion', 'opd.id_tipo_etiqueta', 'te.descripcion as tipo_etiqueta', 'opd.cantidad', 'opd.observaciones')
                ->orderBy('pieza')
                ->get();

            // Agrupar por pieza y agregar campo check=true a cada etiqueta
            $etiquetasAgrupadas = [];
            foreach ($detalles as $detalle) {
                $pieza = $detalle->pieza ?? 'SIN_PIEZA';
                if (!isset($etiquetasAgrupadas[$pieza])) {
                    $etiquetasAgrupadas[$pieza] = [
                        'pieza' => $pieza,
                        'check' => true,
                        'etiquetas' => []
                    ];
                }
                
                // Obtener el consecutivo_etiqueta_total (última etiqueta para esta pieza y tipo)
                $ultima_etiqueta = DB::table('ordenes_produccion_detalles')
                    ->where('id_orden_produccion', $id_orden_produccion)
                    ->where('pieza', $pieza)
                    ->where('id_tipo_etiqueta', $detalle->id_tipo_etiqueta)
                    ->orderBy('consecutivo_etiqueta', 'desc')
                    ->first();
                
                $consecutivo_etiqueta_total = $ultima_etiqueta->consecutivo_etiqueta ?? null;
                
                // Convertir a array y agregar campo check=true y consecutivo_etiqueta_total
                $detalleArray = (array) $detalle;
                $detalleArray['check'] = true;
                $detalleArray['consecutivo_etiqueta_total'] = $consecutivo_etiqueta_total;
                $etiquetasAgrupadas[$pieza]['etiquetas'][] = $detalleArray;
            }

            // Reindexar el array para evitar claves tipo string
            $resultado = array_values($etiquetasAgrupadas);
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se listaron las etiquetas de manera correcta",
                "Tipo" => "success",
                "etiquetas" => $resultado
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salio mal durante la lista de etiquetas.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function AnularEtiquetasOrdenProduccion(){
        $datos = json_decode($_POST['data']);
        $id_orden_produccion = $datos->id_orden_produccion ?? null;
        $ids_etiquetas = $datos->ids_etiquetas ?? null;
        $id_remision = $datos->id_remision ?? null;
        $remisiones_lines = null;
        try {
            // actualizar el estado de las etiquetas a 0
            $etiquetas = ordenes_produccion_detalles::whereIn('id', $ids_etiquetas)->get();
            foreach($etiquetas as $etiqueta){
                $etiqueta->estado = 0;
                $etiqueta->novedades = $datos->novedades ?? null;
                $etiqueta->id_usuario_modifica = Auth()->id();
                $etiqueta->updated_at = date('Y-m-d H:i:s');
                $etiqueta->save();
            }
            
            // buscar la cantidad de piezas pendientes de la orden de produccion (piezas distintas, no total de etiquetas)
            $cantidad_piezas_pendientes = ordenes_produccion_detalles::where('id_orden_produccion', $id_orden_produccion)
                ->where('estado', 1)
                ->distinct('pieza')
                ->count('pieza');

            // Si no quedan etiquetas activas (estado 1) en la orden, actualizar estado_despacho y actividad, y comprobar control_despachos
            if ($cantidad_piezas_pendientes == 0) {
                $orden_produccion = ordenes_produccion_radicados::find($id_orden_produccion);
                if ($orden_produccion) {
                    $orden_produccion->estado_despacho = 2;
                    $orden_produccion->actividad = 13;
                    $orden_produccion->id_usuario_modifica = Auth()->id();
                    $orden_produccion->updated_at = date('Y-m-d H:i:s');
                    $orden_produccion->save();

                    $radicadosDespacho = DB::table('ordenes_produccion_radicados')
                        ->where('id_radicado', $orden_produccion->id_radicado)
                        ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
                        ->whereNotNull('orden_produccion')
                        ->pluck('estado_despacho');
                    $estado_despacho = 1;
                    if ($radicadosDespacho->every(fn($estado) => $estado == 2)) {
                        $estado_despacho = 2;
                    } else {
                        $estado_despacho = 1;
                    }
                    DB::table('control_despachos')->where('id_radicado', $orden_produccion->id_radicado)->update(['estado' => $estado_despacho]);
                }
            }

            if($id_remision){
                // Consultar las remisiones lines y estructurarlas como en remisiones.js (802-893)
                $remisiones_lines_raw = remisiones_lines::where('id_remision', $id_remision)->get();

                // 1️⃣ Mapear las líneas agrupando por id_orden_produccion
                $encabezados = [];
                foreach ($remisiones_lines_raw as $line) {
                    // Se necesita info de orden de producción detalle y orden producción general
                    $detalle = DB::table('ordenes_produccion_detalles')
                        ->where('id', $line->id_orden_produccion_detalle)
                        ->first();

                    if (!$detalle) continue;


                    $tipo_etiqueta = DB::table('tipos_etiquetas')
                        ->where('id', $detalle->id_tipo_etiqueta)
                        ->first();
                    
                    if (!$tipo_etiqueta) continue;

                    $ultima_pieza = DB::table('ordenes_produccion_detalles')
                        ->where('id_orden_produccion', $detalle->id_orden_produccion)
                        ->orderBy('pieza', 'desc')
                        // ->orderBy('consecutivo_etiqueta', 'desc')
                        ->first();

                    $ultima_etiqueta = DB::table('ordenes_produccion_detalles')
                        ->where('id_orden_produccion', $detalle->id_orden_produccion)
                        ->where('pieza', $detalle->pieza)
                        ->where('id_tipo_etiqueta', $detalle->id_tipo_etiqueta)
                        ->orderBy('consecutivo_etiqueta', 'desc')
                        ->first();

                    if (!$ultima_pieza) continue;

                    $cantidad_total_piezas = $ultima_pieza->pieza;
                    $consecutivo_etiqueta_total = $ultima_etiqueta->consecutivo_etiqueta;
                    $orden_produccion = DB::table('ordenes_produccion_radicados')
                        ->where('id', $detalle->id_orden_produccion)
                        ->first();

                    if (!$orden_produccion) continue;

                    $id_orden = $detalle->id_orden_produccion;
                    // Obtener la cantidad de piezas pendientes (estado 1) para esta orden de producción
                    $cantidad_piezas_por_orden = DB::table('ordenes_produccion_detalles')
                        ->where('id_orden_produccion', $id_orden)
                        // ->where('estado', '!=', 0)
                        ->where('estado', 1)
                        ->distinct('pieza')
                        ->count('pieza');



                    if (!isset($encabezados[$id_orden])) {
                        $encabezados[$id_orden] = [
                            'id_orden_produccion' => $id_orden,
                            'orden_produccion'    => $orden_produccion->orden_produccion,
                            'descripcion'         => $orden_produccion->descripcion ?? '',
                            'ubicacion'           => $orden_produccion->ubicacion ?? '', // puedes agregar si aplica
                            'observaciones'       => $line->observacion ?? '',
                            'cantidad_piezas_por_orden' => $cantidad_piezas_por_orden ?? 0,
                            'novedades_pendientes' => $this->contarNovedadesPendientes($id_orden),
                            'piezas'              => []
                        ];
                    }

                    // Buscar o crear pieza
                    $pieza_id = $detalle->pieza ?? '';
                    $piezaKey = null;
                    foreach ($encabezados[$id_orden]['piezas'] as $k => $pieza) {
                        if ($pieza['pieza'] == $pieza_id) {
                            $piezaKey = $k;
                            break;
                        }
                    }
                    // Obtener la cantidad de etiquetas pendientes (estado 1) para esta pieza específica
                    $cantidad_etiquetas_por_pieza = DB::table('ordenes_produccion_detalles')
                        ->where('id_orden_produccion', $id_orden)
                        ->where('pieza', $pieza_id)
                        // ->where('estado', '!=', 0)
                        ->where('estado', 1)
                        ->count();

                    if (is_null($piezaKey)) {
                        $piezaKey = count($encabezados[$id_orden]['piezas']);
                        $encabezados[$id_orden]['piezas'][] = [
                            'pieza' => $pieza_id,
                            'cantidad_total_piezas' => $cantidad_total_piezas ?? 1,
                            'cantidad_etiquetas_por_pieza' => $cantidad_etiquetas_por_pieza ?? 0,
                            'etiquetas' => []
                        ];
                    }

                    // Etiqueta info: campos que necesita el front
                    $encabezados[$id_orden]['piezas'][$piezaKey]['etiquetas'][] = [
                        'id_remision_line'           => $line->id,
                        'id_orden_produccion_detalle'=> $detalle->id,
                        'consecutivo_etiqueta'       => $detalle->consecutivo_etiqueta ?? '',
                        'consecutivo_etiqueta_total' => $consecutivo_etiqueta_total ?? '',
                        'tipo_etiqueta'              => $tipo_etiqueta->descripcion ?? '',
                        'id_tipo_etiqueta'           => $tipo_etiqueta->id ?? '',
                        'codigo_producto'            => $detalle->codigo_producto ?? '',
                        'id_orden_produccion'        => $detalle->id_orden_produccion,
                        'cantidad'                   => $detalle->cantidad ?? '',
                        'observaciones'              => $detalle->observaciones ?? ''
                    ];
                }
                // Reindexa los encabezados en array simple
                $remisiones_lines = array_values($encabezados);
            }

            //consultar si tiene etiquetas activas en la orden de produccion
            $tiene_etiquetas_activas = DB::table('ordenes_produccion_detalles')
                ->where('id_orden_produccion', $id_orden_produccion)
                ->where('estado', 1)
                ->exists();
            
            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Se anularon las etiquetas de manera correcta",
                "Tipo" => "success",
                "cantidad_piezas_pendientes" => $cantidad_piezas_pendientes,
                "remisiones_lines" => $remisiones_lines,
                "tiene_etiquetas_activas" => $tiene_etiquetas_activas
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salio mal durante la anulación de las etiquetas.",
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    private function contarNovedadesPendientes($idOrdenProduccion)
    {
        // Remisiones despacha la orden, por lo que debe ver TODAS las novedades
        // pendientes de la orden sin importar el proceso/área que las registró.
        return DB::table('ordenes_produccion_radicados_novedades')
            ->where('id_orden_produccion', $idOrdenProduccion)
            ->where('estado', '1')
            ->count();
    }

    /**
     * Indica si una pieza (consecutivo) tiene alguna novedad sin finalizar
     * (estado pendiente) registrada desde cualquier proceso. Una novedad sin
     * piezas específicas se interpreta como novedad de toda la orden y por tanto
     * también aplica a la pieza escaneada.
     */
    private function piezaTieneNovedadPendiente($idOrdenProduccion, $consecutivoPieza): bool
    {
        $consecutivoPieza = (int) $consecutivoPieza;

        $novedades = DB::table('ordenes_produccion_radicados_novedades')
            ->where('id_orden_produccion', $idOrdenProduccion)
            ->where('estado', '1')
            ->pluck('piezas');

        foreach ($novedades as $piezasJson) {
            $piezas = $piezasJson ? json_decode($piezasJson, true) : [];
            if (!is_array($piezas) || count($piezas) === 0) {
                // Novedad general: aplica a toda la orden.
                return true;
            }
            if (in_array($consecutivoPieza, array_map('intval', $piezas), true)) {
                return true;
            }
        }

        return false;
    }
}