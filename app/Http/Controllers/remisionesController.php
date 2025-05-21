<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\remisiones;
use App\Models\contratos;
use App\Models\remisiones_lines;
class remisionesController extends Controller
{
    public function index()
    {
        return view('remisiones.index');
    }
    public function Listar()
    {
        dd($_POST);

        $datos = json_decode($_POST['data']);
        // dd($datos);
        $fechaInicio = isset($datos->fechaInicio) ? $datos->fechaInicio . ' 00:00:00' : null;
        $fechaFin = isset($datos->fechaFin) ? $datos->fechaFin . ' 23:59:59' : null;
        $remisiones = "";
        $contratos = "";
        $ciudades = "";
        $conductores = "";
        $vehiculos = "";
        $tipos_vehiculos = "";
        try {
            $query = DB::table('remisiones')
                    ->leftJoin('ciudades_dian', 'remisiones.ciudad', '=', 'ciudades_dian.id')
                    ->leftJoin('contratos', 'contratos.id', '=', 'remisiones.id_contrato')
                    ->leftJoin('municipios','municipios.id_municipio','=','contratos.idMunicipio')
                    ->leftJoin('departamentos','departamentos.id_departamento','=','municipios.departamento_id')
                    ->leftJoin('obras', 'obras.id', '=', 'contratos.idObra')
                    ->select('remisiones.*','ciudades_dian.nombre_depto as departamento','obras.nombre as obra','contratos.id as contrato','municipios.municipio as municipio','departamentos.departamento as departamento');
                    if ($fechaInicio && $fechaFin) {
                        $query->whereBetween('movimientos.fecha', [$fechaInicio, $fechaFin]);
                    }
            $query->get();
            $remisiones = $query;

            $contratos = DB::table('contratos')->get();
            $ciudades = DB::table('ciudades_dian') ->get();
            $conductores = DB::table('conductores')->get();
            $vehiculos = DB::table('vehiculos')->get();
            $tipos_vehiculos = DB::table('tipos_vehiculos')->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success", "remisiones" => $remisiones,"contratos" => $contratos,"ciudades" => $ciudades,"conductores" => $conductores,"vehiculos" => $vehiculos,"tipos_vehiculos" => $tipos_vehiculos];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "remisiones" => $remisiones,"contratos" => $contratos,"ciudades" => $ciudades,"conductores" => $conductores,"vehiculos" => $vehiculos,"tipos_vehiculos" => $tipos_vehiculos];
        }
        return json_encode($mensaje);
    }

    public function ListarCiudades()
    {
        $ciudades = "";
        try {
            $ciudades = DB::table('ciudades_dian')
                            ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success","ciudades" => $ciudades];
        } catch (\Exception $e) {
            // dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error","ciudades" => $ciudades];
        }
        return json_encode($mensaje);
    }

    public function GuardarId()
    {
        $datos = json_decode($_POST['data']);
        $id_usuario_crea = Auth::user()->id;
        $fechaCrea = date('Y-m-d');
        try {
            $remisiones = remisiones::create([
                'id_usuario_crea' => $id_usuario_crea,
                'created_at' => $fechaCrea,
            ]);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "El registro se guardó correctamente", "Tipo" => "success","remisiones" => $remisiones];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function EliminarVacio()
    {
        $id_usuario_crea = Auth::user()->id;
        $fechaCrea = date('Y-m-d');
    
        try {
            // Buscar todas las remisiones que cumplan con las condiciones
            $remisiones = remisiones::whereNull('codigo')
                ->whereNull('id_contrato')
                ->get();
    
            if ($remisiones->isEmpty()) {
                // Si no hay remisiones que cumplan con las condiciones
                $mensaje = [
                    "Titulo" => "Aviso",
                    "Respuesta" => "No se encontraron remisiones que cumplan con los criterios para ser eliminadas.",
                    "Tipo" => "warning"
                ];
            } else {
                // Eliminar todas las remisiones encontradas
                foreach ($remisiones as $remision) {
                    $remision->delete();
                }
    
                $mensaje = [
                    "Titulo" => "Éxito",
                    "Respuesta" => "Se eliminaron todas las remisiones que cumplían con los criterios.",
                    "Tipo" => "success"
                ];
            }
        } catch (\Throwable $th) {
            // Manejo de errores
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.",
                "Tipo" => "error"
            ];
        }
    
        return json_encode($mensaje);
    }

    public function Guardar()
    {
        $datos = json_decode($_POST['data']);
        $id_usuario_crea = Auth::user()->id;
        $fechaCrea = date('Y-m-d');
        try {
            $remision = remisiones::find($datos->id);
    
            if ($remision) {
                $remision->update([
                    'id_usuario_modifica' => $id_usuario_crea,
                    'updated_at' => $fechaCrea,
                    'codigo' => $datos->codigo,
                    'id_contrato' => $datos->id_contrato,
                    'id_transportadora' => $datos->id_transportadora,
                    'fecha' => $datos->fecha,
                    'ciudad' => $datos->ciudad,
                    'direccion' => $datos->direccion,
                    'id_conductor' => $datos->id_conductor,
                    'id_placa' => $datos->id_placa,
                    'sello_seguridad' => $datos->sello_seguridad,
                    'observaciones' => $datos->observaciones,
                    'valor' => $datos->valor,
                    'estado' => $datos->estado,
                ]);
    
                foreach ($datos->lines as $line) {
                    remisiones_lines::create([
                        'id_remision' => $remision->id,
                        'id_orden_produccion' => $line->orden_produccion,
                        'descripcion' => $line->descripcion,
                        'cantidad' => $line->cantidad,
                        'observacion' => $line->observacion,
                        'id_usuario_crea' => $id_usuario_crea,
                        'created_at' => $fechaCrea,
                    ]);
                }
    
                $mensaje = [
                    "Titulo" => "Éxito",
                    "Respuesta" => "El registro se actualizó correctamente y las líneas se agregaron.",
                    "Tipo" => "success",
                    "remision" => $remision
                ];
            } else {
                // Si no se encuentra la remisión
                $mensaje = [
                    "Titulo" => "Error",
                    "Respuesta" => "No se encontró una remisión con el ID proporcionado.",
                    "Tipo" => "error"
                ];
            }
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.",
                "Tipo" => "error",
            ];
        }
    
        return json_encode($mensaje);
    }

    public function Eliminar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $remisiones = remisiones::find($datos->id);
            $remisiones->delete();

            $remisiones_lines = remisiones_lines::where('id_remision', $datos->id);
            $remisiones_lines->delete();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se eliminó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        $remisiones = "";
        $remisiones_lines = "";
        try {
            $remisiones = DB::table('remisiones')
                            ->select('remisiones.*','contratos.consecutivo as contrato','transportadoras.descripcion as transportadora','conductores.nombre as nombreConductor','conductores.apellido as apellidoConductor','conductores.identificacion as identificacionConductor','vehiculos.descripcion as placa')
                            ->leftjoin('contratos', 'remisiones.id_contrato', '=', 'contratos.id')
                            ->leftjoin('transportadoras', 'remisiones.id_transportadora', '=', 'transportadoras.id')
                            ->leftjoin('ciudades_dian', 'remisiones.ciudad', '=', 'ciudades_dian.id')
                            ->leftjoin('conductores', 'remisiones.id_conductor', '=', 'conductores.id')
                            ->leftjoin('vehiculos', 'remisiones.id_placa', '=', 'vehiculos.id')
                            ->where('remisiones.id', $datos)
                            ->get();    

            $remisiones_lines = DB::table('remisiones_lines')
                            ->select('remisiones_lines.*','ordenes_produccion_radicados.orden_produccion as ordenes')
                            ->leftJoin('ordenes_produccion_radicados', 'remisiones_lines.id_orden_produccion', '=', 'ordenes_produccion_radicados.id')
                            ->where('remisiones_lines.id_remision', $datos)
                            ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success", "remisiones" => $remisiones, "remisiones_lines" => $remisiones_lines];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta", "Tipo" => "error", "remisiones" => $remisiones];
        }
        return json_encode($mensaje);
    }

    public function Actualizar()
    {
        $id_usuario_modifica = Auth::user()->id;
        $fechaModifica = date('Y-m-d');
        $datos = json_decode($_POST['data']); 
        try {
            $remisiones = remisiones::find($datos->id);
            if (!empty($datos->codigo)) $remisiones->codigo = (int)$datos->codigo;
            if (!empty($datos->id_contrato)) $remisiones->id_contrato = $datos->id_contrato;
            if (!empty($datos->id_transportadora)) $remisiones->id_transportadora = $datos->id_transportadora;
            if (!empty($datos->fecha)) $remisiones->fecha = $datos->fecha;
            if (!empty($datos->ciudad)) $remisiones->ciudad = $datos->ciudad;
            if (!empty($datos->sello_seguridad)) $remisiones->sello_seguridad = $datos->sello_seguridad;
            if (!empty($datos->observaciones)) $remisiones->observaciones = $datos->observaciones;
            if (!empty($datos->valor)) $remisiones->valor = $datos->valor;
            if (!empty($datos->estado)) $remisiones->estado = $datos->estado;
            $remisiones->id_usuario_modifica = $id_usuario_modifica;
            $remisiones->updated_at = $fechaModifica;
            $remisiones->save();

            $lineasActuales = remisiones_lines::where('id_remision', $datos->id)->get();
            $idsEnviados = array_filter(array_map(fn($line) => $line->id ?? null, $datos->lines));

            foreach ($lineasActuales as $lineaActual) {
                if (!in_array($lineaActual->id, $idsEnviados)) {
                    $lineaActual->delete();
                }
            }

            foreach ($datos->lines as $line) {
                if (isset($line->id)) {
                    // Actualizar registros existentes
                    $linea = remisiones_lines::find($line->id);
                    if ($linea) {
                        if (!empty($line->id_orden_produccion)) $linea->id_orden_produccion = $line->id_orden_produccion;
                        if (!empty($line->descripcion)) $linea->descripcion = $line->descripcion;
                        if (!empty($line->cantidad)) $linea->cantidad = $line->cantidad;
                        if (!empty($line->observacion)) $linea->observacion = $line->observacion;
                        if (!empty($line->estado)) $linea->estado = $line->estado;
    
                        $linea->id_usuario_modifica = $id_usuario_modifica;
                        $linea->updated_at = $fechaModifica;
                        $linea->save();
                    }
                } else {
                    // Crear nuevos registros
                    remisiones_lines::create([
                        'id_remision' => $datos->id,
                        'id_orden_produccion' => $line->orden_produccion ?? null,
                        'descripcion' => $line->descripcion ?? null,
                        'cantidad' => $line->cantidad ?? null,
                        'observacion' => $line->observacion ?? null,
                        'id_usuario_crea' => $id_usuario_modifica,
                        'created_at' => $fechaModifica,
                        'updated_at' => $fechaModifica,
                    ]);
                }
            }

            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se actualizó el registro de manera correcta", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function filtrarOrdenesProduccion()
    {
        $datos = json_decode($_POST['data']);
        $ordenes = "";
        try {
            $ordenes = DB::table('ordenes_produccion_radicados')
                            ->where('id_contrato', $datos)
                            ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success","ordenes" => $ordenes];
        } catch (\Exception $e) {
            // dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error","ciudades" => $ciudades];
        }
        return json_encode($mensaje);
    }

    public function obtenerCiudadDireccion()
    {
        $datos = json_decode($_POST['data']);

        $contrato = "";
        try {
            $contrato = DB::table('contratos')
                            ->select('contratos.id','obras.direccion as direccion','obras.idMunicipio as idMunicipio','ciudades_dian.nombre_depto as departamento','ciudades_dian.nombre_ciudad as ciudad','municipios.municipio as municipio','departamentos.departamento as departamento') 
                            ->leftjoin('obras', 'contratos.idObra', '=', 'obras.id')
                            ->leftjoin('ciudades_dian', 'ciudades_dian.id', '=', 'obras.idMunicipio')
                            ->leftJoin('municipios','municipios.id_municipio','=','contratos.idMunicipio')
                            ->leftJoin('departamentos','departamentos.id_departamento','=','municipios.departamento_id')
                            ->where('contratos.id', $datos)
                            ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success","ordenes" => $contrato];
        } catch (\Exception $e) {
            // dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error","contrato" => $contrato];
        }
        return json_encode($mensaje);
    }

    public function obtenerCantidadDisponible()
    {
        $datos = json_decode($_POST['data']);
        $cantidadTotal = 0;
        try {
            // Obtener todas las coincidencias
            $ordenes = DB::table('remisiones_lines')
                ->where('id_orden_produccion', $datos)
                ->orderBy('id', 'desc')
                ->get();
            
            // Sumar los valores de la columna 'cantidad'
            $cantidadTotal = $ordenes->sum('cantidad');
    
            $mensaje = [
                "Titulo" => "Éxito", 
                "Respuesta" => "La información es satisfactoria", 
                "Tipo" => "success",
                "ordenes" => $ordenes,
                "cantidad_total" => $cantidadTotal
            ];
        } catch (\Exception $e) {
            // En caso de error, mostrar mensaje de error
            $mensaje = [
                "Titulo" => "Error", 
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", 
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function CambiarEstado()
    {
        $datos = json_decode($_POST['data']);
        try {

            $remisiones = remisiones::find($datos);
            $remisiones->estado = 2;
            $remisiones->save();

            $lines = remisiones_lines::where('id_remision', $datos)->get();
            dd($lines);
    
            $mensaje = [
                "Titulo" => "Éxito", 
                "Respuesta" => "La información es satisfactoria", 
                "Tipo" => "success",
            ];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = [
                "Titulo" => "Error", 
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", 
                "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }

    public function obtenerDatosPdf()
    {
        $datos = json_decode($_POST['data']);
        $remision = "";
        try {
            $remision = DB::table('remisiones')
                            ->select('remisiones.*',
                            'contratos.*',
                            'obras.nombre as nombreObra',
                            'conductores.nombre as nombreConductor',
                            'conductores.apellido as apellidoConductor',
                            'transportadoras.descripcion as nombreTransportadora',
                            'municipios.municipio as municipio',
                            'departamentos.departamento as departamento',
                            'vehiculos.descripcion as placa'
                            )
                            ->leftjoin('contratos', 'remisiones.id_contrato', '=', 'contratos.id')
                            ->leftjoin('conductores', 'remisiones.id_conductor', '=', 'conductores.id')
                            ->leftjoin('transportadoras', 'remisiones.id_transportadora', '=', 'transportadoras.id')
                            ->leftjoin('obras', 'contratos.idObra', '=', 'obras.id')
                            ->leftjoin('municipios', 'contratos.idMunicipio', '=', 'municipios.id_municipio')
                            ->leftjoin('departamentos', 'municipios.departamento_id', '=', 'departamentos.id_departamento')
                            ->leftjoin('vehiculos', 'remisiones.id_placa', '=', 'vehiculos.id')
                            ->where('remisiones.id', $datos)
                            ->get();
            
            $lines = DB::table('remisiones_lines')
                        ->select('remisiones_lines.*','ordenes_produccion_radicados.orden_produccion as ordenes')
                        ->leftJoin('ordenes_produccion_radicados', 'remisiones_lines.id_orden_produccion', '=', 'ordenes_produccion_radicados.id')
                        ->where('remisiones_lines.id_remision','=',$datos)
                        ->get();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success","remision" => $remision,"lines" => $lines];
        } catch (\Exception $e) {
            dd($e);
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error","remision" => $remision,"lines" => $lines];
        }
        return json_encode($mensaje);
    }
}