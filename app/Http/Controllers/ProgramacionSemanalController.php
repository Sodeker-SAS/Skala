<?php

namespace App\Http\Controllers;

use App\Exports\ProgramacionSemanalExport;
use App\Services\Produccion\ConsultaOpsProgramacionService;
use App\Services\Produccion\CumplimientoSemanalService;
use App\Services\Produccion\ProgramacionSemanalService;
use DomainException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProgramacionSemanalController extends Controller
{
    // Roles que pueden programar y abrir semanas (los mismos del sidebar)
    private const ROLES_PERMITIDOS = ['admin', 'liderproduccion', 'asistenteproduccion'];

    // Entrada del módulo: cumplimiento de la programación por semana
    public function cumplimiento()
    {
        return view('programacion_semanal.cumplimiento');
    }

    public function index()
    {
        return view('programacion_semanal.index');
    }

    // OP abiertas que se pueden programar en la semana
    public function ListarOps(ConsultaOpsProgramacionService $consulta)
    {
        $ops = [];
        try {
            $ops = $consulta->listar();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Información cargada", "Tipo" => "success", "ops" => $ops];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error", "ops" => $ops];
        }
        return json_encode($mensaje);
    }

    // Semana pedida (desplazamiento desde la actual) con lo programado
    public function ListarSemana(ProgramacionSemanalService $programacion)
    {
        $datos = isset($_POST['data']) ? json_decode($_POST['data']) : null;
        $desplazamiento = isset($datos->desplazamiento) ? (int) $datos->desplazamiento : 0;
        if ($desplazamiento > 1) {
            return json_encode(["Titulo" => "Alerta", "Respuesta" => "Solo se puede consultar hasta la semana siguiente.", "Tipo" => "warning"]);
        }

        try {
            $respuesta = $programacion->listar($desplazamiento);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Información cargada", "Tipo" => "success", "puede_editar" => $this->TienePermiso()] + $respuesta;
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    // Cumplimiento de la semana pedida (0 = actual, negativos = anteriores)
    public function ListarCumplimiento(CumplimientoSemanalService $cumplimiento)
    {
        $datos = isset($_POST['data']) ? json_decode($_POST['data']) : null;
        $desplazamiento = isset($datos->desplazamiento) ? (int) $datos->desplazamiento : 0;
        if ($desplazamiento > 0) {
            return json_encode(["Titulo" => "Alerta", "Respuesta" => "El cumplimiento se consulta hasta la semana actual.", "Tipo" => "warning"]);
        }

        try {
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Información cargada", "Tipo" => "success"] + $cumplimiento->listar($desplazamiento);
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    // Excel de lo programado en la semana que se ve (clave AAAA-SS), desde Programar o Cumplimiento.
    // Responde el archivo; los errores van como JSON con código de error para que el navegador lo muestre.
    public function ExportarSemana(ProgramacionSemanalService $programacion, CumplimientoSemanalService $cumplimiento)
    {
        $datos = isset($_POST['data']) ? json_decode($_POST['data']) : null;
        $clave = isset($datos->clave) && is_string($datos->clave) ? $datos->clave : '';
        $desplazamiento = $programacion->desplazamientoDe($clave);
        if ($desplazamiento === null) {
            return response()->json(["Titulo" => "Alerta", "Respuesta" => "La semana enviada no es válida.", "Tipo" => "warning"], 422);
        }
        if ($desplazamiento > 1) {
            return response()->json(["Titulo" => "Alerta", "Respuesta" => "Solo se puede exportar hasta la semana siguiente.", "Tipo" => "warning"], 422);
        }

        try {
            $detalle = $cumplimiento->detalle($desplazamiento);
            if (empty($detalle['filas'])) {
                return response()->json(["Titulo" => "Alerta", "Respuesta" => "No hay programación registrada para exportar en esta semana.", "Tipo" => "warning"], 422);
            }
            $export = new ProgramacionSemanalExport($detalle, Auth::user()->name ?? null);

            return response()
                ->download($export->generar(), $export->nombreArchivo(), [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ])
                ->deleteFileAfterSend(true);
        } catch (\Throwable $th) {
            Log::error('ExportarProgramacionSemana: ' . $th->getMessage());

            return response()->json(["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"], 500);
        }
    }

    public function GuardarSemana(ProgramacionSemanalService $programacion)
    {
        if (!$this->TienePermiso()) {
            return json_encode(["Titulo" => "Alerta", "Respuesta" => "No tiene permisos para programar la producción.", "Tipo" => "warning"]);
        }

        $datos = isset($_POST['data']) ? json_decode($_POST['data']) : null;
        if (!isset($datos->clave) || !is_string($datos->clave) || !isset($datos->cambios) || !is_array($datos->cambios)) {
            return json_encode(["Titulo" => "Alerta", "Respuesta" => "La información enviada no es válida.", "Tipo" => "warning"]);
        }

        try {
            $total = $programacion->guardar($datos->clave, $datos->cambios, Auth::id());
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => $total > 0 ? "Programación guardada" : "La programación ya estaba guardada así", "Tipo" => "success"];
        } catch (DomainException $e) {
            $mensaje = ["Titulo" => "Alerta", "Respuesta" => $e->getMessage(), "Tipo" => "warning"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    public function AbrirSemana(ProgramacionSemanalService $programacion)
    {
        if (!$this->TienePermiso()) {
            return json_encode(["Titulo" => "Alerta", "Respuesta" => "No tiene permisos para abrir la programación de una semana.", "Tipo" => "warning"]);
        }

        $datos = isset($_POST['data']) ? json_decode($_POST['data']) : null;
        if (!isset($datos->clave) || !is_string($datos->clave)) {
            return json_encode(["Titulo" => "Alerta", "Respuesta" => "La información enviada no es válida.", "Tipo" => "warning"]);
        }

        try {
            $programacion->abrirSiguiente($datos->clave, Auth::id());
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Semana abierta", "Tipo" => "success"];
        } catch (DomainException $e) {
            $mensaje = ["Titulo" => "Alerta", "Respuesta" => $e->getMessage(), "Tipo" => "warning"];
        } catch (\Throwable $th) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

    private function TienePermiso()
    {
        $usuario = Auth::user();
        foreach (self::ROLES_PERMITIDOS as $rol) {
            if ($usuario->hasRole($rol)) {
                return true;
            }
        }
        return false;
    }
}
