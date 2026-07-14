<?php

namespace App\Http\Controllers;
use App\Models\personales;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Imports\personalImport;
use Maatwebsite\Excel\Facades\Excel;
date_default_timezone_set('America/Bogota');

use Illuminate\Http\Request;

class PersonalController extends Controller
{
    public function index(){
        return view("personal.index");
    }

    public function ObtenerDatosInicialesPersonal()
    {
        $municipios = [];
        $cargos = [];
        $empresas = [];

        try {
            $municipios = DB::table('municipios')
                ->leftJoin('departamentos', 'departamentos.id_departamento', '=', 'municipios.departamento_id')
                ->selectRaw('municipios.id_municipio, municipios.municipio, departamentos.departamento')
                ->orderBy('municipios.municipio')
                ->get();

            $cargos = DB::table('cargos')
                ->select('id', 'descripcion', 'estado')
                ->where('estado', 1)
                ->orderBy('descripcion')
                ->get();

            $empresas = DB::table('empresas')
                ->select('id', 'descripcion', 'estado')
                ->where('estado', 1)
                ->orderBy('descripcion')
                ->get();

            $mensaje = [
                "titulo" => "Éxito",
                "mensaje" => "Datos iniciales cargados correctamente",
                "tipo" => "success",
                "municipios" => $municipios,
                "cargos" => $cargos,
                "empresas" => $empresas,
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo" => "Error",
                "mensaje" => "No fue posible cargar datos iniciales",
                "tipo" => "error",
                "municipios" => $municipios,
                "cargos" => $cargos,
                "empresas" => $empresas,
            ];
        }

        return json_encode($mensaje);
    }

    public function Guardar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        try {
            $existe = personales::where('identificacion', $datos->identificacion)->exists();

            if ($existe) {
                // Si ya existe, retornar un mensaje de error
                $mensaje = [
                    "titulo" => "Alerta",
                    "mensaje" => "Ya existe una persona con esta identificación.",
                    "tipo" => "warning"
                ];
            } else {
                if (empty($datos->fecha_ingreso)) {
                    return json_encode([
                        "titulo" => "Alerta",
                        "mensaje" => "La fecha de ingreso es obligatoria.",
                        "tipo" => "warning",
                    ]);
                }
                DB::beginTransaction();
                $personal = new personales();
                $personal->nombre = $datos->nombre ?? null;
                $personal->identificacion = $datos->identificacion ?? null;
                $personal->tipo = $datos->tipo ?? null;
                $personal->fecha_ingreso = $datos->fecha_ingreso ?? null;
                $personal->fecha_retiro = !empty($datos->fecha_retiro) ? $datos->fecha_retiro : null;
                $personal->id_municipio = $datos->id_municipio ?? null;
                $personal->id_cargo = $datos->id_cargo ?? null;
                $personal->id_empresa = !empty($datos->id_empresa) ? $datos->id_empresa : null;
                $personal->estado = $datos->estado ?? null;
                $personal->id_usuario_crea = $userId;
                $personal->id_usuario_modifica = $userId;
                $personal->created_at = date('Y-m-d H:i:s');
                $personal->updated_at = date('Y-m-d H:i:s');
                $personal->save();
                $this->sincronizarNovedadesPersonal(
                    $personal->id,
                    $datos->novedades ?? [],
                    $userId
                );
                DB::commit();
                $mensaje = [
                    "titulo"=>"Éxito", "mensaje"=>"Se guardó el registro correctamente", "tipo"=>"success", "id_personal" => $personal->id
                ];
            }
        } catch (\Throwable $th) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            $mensaje = [
                "titulo"=>"Warning", "mensaje"=>"No se guardó el registro correctamente", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function GuardarPersonalImport(){
        // Recupera los datos almacenados en la sesión
        $datosImportados = session('datos_importados');
        // dd($datosImportados);
        $userId = Auth()->id();
        try {
            if ($datosImportados) {
                $datosImportados = json_decode($datosImportados);
                foreach ($datosImportados as $datos) {
                    $personal = new personales();
                    $personal->nombre = $datos->nombre ?? null;
                    $personal->identificacion = $datos->identificacion ?? null;
                    $personal->tipo = $datos->tipo ?? null;
                    $personal->id_municipio = $datos->id_municipio ?? null;
                    $personal->id_cargo = $datos->id_cargo ?? null;
                    $personal->estado = $datos->estado ?? null;
                    $personal->id_usuario_crea = $userId;
                    $personal->id_usuario_modifica = $userId;
                    $personal->created_at = date('Y-m-d H:i:s');
                    $personal->updated_at = date('Y-m-d H:i:s');
                    $personal->save();
                }
            }
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se guardó el registro correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se guardó el registro correctamente", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Listar(){
        $personal = [];
        try {
            $filtroIngresoObra = false;
            $fechaReferencia = null;
            if (!empty($_POST['data'])) {
                $payload = json_decode($_POST['data']);
                if (is_object($payload) && !empty($payload->filtro_ingreso_obra)) {
                    $filtroIngresoObra = true;
                    if (
                        !empty($payload->fecha_referencia)
                        && preg_match('/^\d{4}-\d{2}-\d{2}$/', $payload->fecha_referencia)
                    ) {
                        $fechaReferencia = $payload->fecha_referencia;
                    }
                }
            }
            if ($filtroIngresoObra && $fechaReferencia === null) {
                $fechaReferencia = Carbon::now('America/Bogota')->toDateString();
            }

            $query = DB::table('personales')
                ->leftJoin('cargos', 'personales.id_cargo', '=', 'cargos.id')
                ->leftJoin('municipios', 'personales.id_municipio', '=', 'municipios.id_municipio')
                ->leftJoin('departamentos', 'municipios.departamento_id', '=', 'departamentos.id_departamento')
                ->leftJoin('empresas', 'personales.id_empresa', '=', 'empresas.id')
                ->select(
                    'personales.id',
                    'personales.identificacion',
                    'personales.nombre',
                    'personales.tipo',
                    'personales.id_municipio',
                    'personales.id_cargo',
                    'personales.id_empresa',
                    'personales.fecha_ingreso',
                    'personales.fecha_retiro',
                    'personales.estado',
                    'personales.id_usuario_crea',
                    'personales.id_usuario_modifica',
                    'personales.created_at',
                    'personales.updated_at',
                    DB::raw('cargos.descripcion as nombre_cargo'),
                    DB::raw("CONCAT_WS(' - ', municipios.municipio, departamentos.departamento) as ciudad_departamento"),
                    DB::raw('empresas.descripcion as nombre_empresa'),
                    DB::raw('EXISTS(SELECT 1 FROM asistencia_obras WHERE asistencia_obras.id_personal = personales.id) as tiene_asistencia_obra')
                );

            if ($filtroIngresoObra) {
                // Comparaciones de rango en lugar de whereDate(): no se aplica DATE() sobre
                // la columna, de modo que el motor puede usar el indice de fecha_inicio/fecha_fin.
                // fecha_inicio <= ref  ==  fecha_inicio < (ref + 1 dia), equivalente para DATE y DATETIME.
                $fechaReferenciaSiguiente = Carbon::parse($fechaReferencia)->addDay()->toDateString();
                $query->where('personales.estado', 1)
                    ->whereNotExists(function ($sub) use ($fechaReferencia, $fechaReferenciaSiguiente) {
                        $sub->select(DB::raw(1))
                            ->from('personales_novedades')
                            ->whereColumn('personales_novedades.id_personal', 'personales.id')
                            ->where('personales_novedades.fecha_inicio', '<', $fechaReferenciaSiguiente)
                            ->where('personales_novedades.fecha_fin', '>=', $fechaReferencia);
                    });
            }

            $personal = $query->orderBy('personales.id')->get();

            $novedadesPersonal = collect();
            if ($personal->isNotEmpty()) {
                $idsPersonal = $personal->pluck('id')->all();
                $novedadesPersonal = DB::table('personales_novedades')
                    ->whereIn('id_personal', $idsPersonal)
                    ->orderBy('id_personal')
                    ->orderBy('fecha_inicio')
                    ->orderBy('id')
                    ->get();
            }

            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se listó correctamente", "tipo"=>"success", "personal" => $personal, "novedades_personal" => $novedadesPersonal,
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se listó correctamente", "tipo"=>"error", "personal" => $personal, "novedades_personal" => collect(),
            ];
        }
        return json_encode($mensaje);
    }

    public function Mostrar(){
        $datos = json_decode($_POST['data']);
        $personal = null;
        $novedades = [];
        try {
            $personal = personales::find($datos->id);
            $novedades = DB::table('personales_novedades')
                ->where('id_personal', $datos->id)
                ->orderBy('fecha_inicio')
                ->orderBy('id')
                ->get();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"La respuesta ha sido correcta", "tipo"=>"success", "personal" => $personal, "novedades" => $novedades
            ];
        } catch (\Throwable $th) {
            dd($th);
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"La respuesta NO ha sido correcta", "tipo"=>"error", "personal" => $personal, "novedades" => $novedades
            ];
        }
        return json_encode($mensaje);
    }

    /**
     * @param  int  $idPersonal
     * @param  array|\stdClass  $novedades
     */
    private function sincronizarNovedadesPersonal($idPersonal, $novedades, $userId): void
    {
        DB::table('personales_novedades')->where('id_personal', $idPersonal)->delete();
        if ($novedades === null || $novedades === '') {
            return;
        }
        $lista = $novedades;
        if (is_object($lista)) {
            $lista = array_values((array) $lista);
        }
        if (!is_array($lista)) {
            $lista = [];
        }
        $now = date('Y-m-d H:i:s');
        foreach ($lista as $nv) {
            $nv = (object) $nv;
            $fechaInicio = $nv->fecha_inicio ?? null;
            if ($fechaInicio === null || $fechaInicio === '') {
                continue;
            }
            $fechaFin = $nv->fecha_fin ?? null;
            if ($fechaFin === '') {
                $fechaFin = null;
            }
            $tipo = $nv->tipo ?? null;
            if ($tipo === '') {
                $tipo = null;
            }
            if ($fechaFin === null || $fechaFin === '' || $tipo === null) {
                continue;
            }
            $obs = $nv->observaciones ?? null;
            if ($obs === '') {
                $obs = null;
            }
            DB::table('personales_novedades')->insert([
                'id_personal' => $idPersonal,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin,
                'tipo' => $tipo,
                'observaciones' => $obs,
                'id_usuario_crea' => $userId,
                'id_usuario_modifica' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function asignarCamposNuevosPersonal($personal, $datos)
    {
        $personal->fecha_ingreso = $datos->fecha_ingreso ?? null;
        $personal->fecha_retiro = !empty($datos->fecha_retiro) ? $datos->fecha_retiro : null;
        $personal->id_municipio = $datos->id_municipio ?? null;
        $personal->id_cargo = $datos->id_cargo ?? null;
        $personal->id_empresa = !empty($datos->id_empresa) ? $datos->id_empresa : null;
        $personal->estado = $datos->estado ?? null;
    }

    public function Actualizar(){
        $datos = json_decode($_POST['data']);
        $userId = Auth()->id();
        try {
            if (empty($datos->fecha_ingreso)) {
                return json_encode([
                    "titulo" => "Alerta",
                    "mensaje" => "La fecha de ingreso es obligatoria.",
                    "tipo" => "warning",
                ]);
            }
            DB::beginTransaction();
            $personal = personales::find($datos->id);
            $personal->nombre = $datos->nombre;
            $personal->identificacion = $datos->identificacion;
            $personal->tipo = $datos->tipo;
            $this->asignarCamposNuevosPersonal($personal, $datos);
            $personal->id_usuario_modifica = $userId;
            $personal->updated_at = date('Y-m-d H:i:s');
            $personal->save();
            $this->sincronizarNovedadesPersonal(
                $personal->id,
                $datos->novedades ?? [],
                $userId
            );
            DB::commit();
            $mensaje = [
                "titulo"=>"Éxito", "mensaje"=>"Se ha actualizado correctamente", "tipo"=>"success"
            ];
        } catch (\Throwable $th) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"No se ha actualizado correctamente", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function Eliminar(){
        $datos=json_decode($_POST['data']);
        try {
            if (DB::table('asistencia_obras')->where('id_personal', $datos->id)->exists()) {
                return json_encode([
                    "titulo" => "Alerta",
                    "mensaje" => "No se puede eliminar: el personal tiene registros de asistencia en obra.",
                    "tipo" => "warning"
                ]);
            }
            DB::table('personales_novedades')->where('id_personal', $datos->id)->delete();
            personales::find($datos->id)->delete();
            $mensaje = [
                "titulo" => "Éxito", "mensaje" => "Se ha eliminado correctamente.", "tipo" => "success"
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "titulo"=>"Error", "mensaje"=>"Algo salió mal, contactese con el administrador del sistema", "tipo"=>"error"
            ];
        }
        return json_encode($mensaje);
    }

    public function ImportarPersonal(Request $request)
    {
        $datos = json_decode($_POST['data']);
        // $datos = json_decode($_POST['data'], true); // Cambia a true para obtener un array asociativo
        try {
            // Validar que el archivo exista
            $archivoExcel = request()->file('fileDato');
            if (!$archivoExcel) {
                return response()->json(['Titulo' => 'Error', 'Respuesta' => 'No se encontró el archivo.', 'Tipo' => 'error'], 400);
            }
            // dd($archivoExcel);
            // Importación de Excel
            Excel::import(new personalImport(), $archivoExcel);
            $temporales = session('datos_importados');
            $errores = session('errores_importacion');
            $mensajeErrores = "";
            if (!empty($errores)) {
                $mensajeErrores = implode("<br>", json_decode($errores, true));
            }
            // Si hay errores, retornar un mensaje de error
            if (!empty($mensajeErrores)) {
                return response()->json([
                    'Titulo' => 'Error',
                    'Respuesta' => 'Hubo errores en la importación.',
                    'Tipo' => 'error',
                    'errores' => $mensajeErrores
                ]);
            }
            // Mensaje de éxito
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se importó de manera correcta", "Tipo" => "success", "temporales" => json_decode($temporales)];
            // dd($mensaje);
        } catch (\Throwable $th) {
            // Manejo de excepciones
            dd($th);
            return response()->json(["Titulo" => "Error", "Respuesta" => "Algo salió mal: " . $th->getMessage(), "Tipo" => "error"], 500);
        }
        return response()->json($mensaje); // Devuelve el mensaje como respuesta JSON
    }
}
