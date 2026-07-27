<?php

namespace App\Http\Controllers;

use App\Models\ordenes_produccion_radicados_novedades;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;

date_default_timezone_set('America/Bogota');

/**
 * Controlador genérico de NOVEDADES para órdenes de producción.
 *
 * Es transversal a todos los procesos (Corte, Troquelado, Ensamble, Silicona,
 * Calidad y Remisiones). El proceso siempre llega como parámetro desde el
 * módulo que consume el componente, por lo que aquí no hay lógica acoplada a
 * un área específica.
 */
class OrdenesProduccionRadicadosNovedadesController extends Controller
{
    /**
     * Lista las novedades de una orden de producción para un proceso dado.
     * Espera: { idOrdenProduccion, proceso }
     */
    public function ListarNovedadesOrden()
    {
        $datos = json_decode($_POST['data']);
        try {
            $idOrdenProduccion = $datos->idOrdenProduccion ?? null;
            $proceso = isset($datos->proceso) ? (string) $datos->proceso : null;

            $novedades = $this->ObtenerNovedades($idOrdenProduccion);

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Novedades listadas correctamente",
                "Tipo" => "success",
                "novedades" => $novedades,
                "cantidadEstructuras" => $this->ObtenerCantidadEstructuras($idOrdenProduccion),
                "pendientes" => $this->ContarPendientesPorProceso($novedades, $proceso),
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal contáctese con el administrador del sistema.",
                "Tipo" => "error",
            ];
        }
        return json_encode($mensaje);
    }

    /**
     * Crea una novedad en estado Pendiente.
     * Espera: { idOrdenProduccion, proceso, descripcion }
     */
    public function CrearNovedadOrden()
    {
        $datos = json_decode($_POST['data']);
        try {
            $idOrdenProduccion = $datos->idOrdenProduccion ?? null;
            $proceso = isset($datos->proceso) ? (string) $datos->proceso : null;
            $descripcion = isset($datos->descripcion) ? trim($datos->descripcion) : '';

            if ($descripcion === '') {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "La descripción de la novedad es obligatoria.",
                    "Tipo" => "warning",
                ]);
            }

            if (empty($idOrdenProduccion) || empty($proceso)) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "No se pudo identificar la orden o el proceso.",
                    "Tipo" => "warning",
                ]);
            }

            // Piezas afectadas por la novedad (consecutivos). Si la orden tiene
            // una sola estructura la pieza 1 se asigna automáticamente; con más
            // de una es obligatorio seleccionar al menos una.
            $cantidadEstructuras = $this->ObtenerCantidadEstructuras($idOrdenProduccion);
            $piezas = $this->NormalizarPiezas($datos->piezas ?? [], $cantidadEstructuras);

            if ($cantidadEstructuras <= 1) {
                $piezas = $cantidadEstructuras === 1 ? [1] : [];
            } elseif (count($piezas) === 0) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "Debe seleccionar al menos una pieza para la novedad.",
                    "Tipo" => "warning",
                ]);
            }

            $novedad = new ordenes_produccion_radicados_novedades();
            $novedad->fecha = date('Y-m-d H:i:s');
            $novedad->id_orden_produccion = $idOrdenProduccion;
            $novedad->proceso = $proceso;
            $novedad->descripcion = $descripcion;
            $novedad->piezas = json_encode(array_values($piezas), JSON_UNESCAPED_UNICODE);
            $novedad->estado = ordenes_produccion_radicados_novedades::ESTADO_PENDIENTE;
            $novedad->id_usuario_crea = Auth::user()->id;
            $novedad->created_at = date('Y-m-d H:i:s');
            $novedad->updated_at = date('Y-m-d H:i:s');
            $novedad->save();

            $novedades = $this->ObtenerNovedades($idOrdenProduccion);

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Novedad registrada correctamente",
                "Tipo" => "success",
                "novedades" => $novedades,
                "cantidadEstructuras" => $cantidadEstructuras,
                "pendientes" => $this->ContarPendientesPorProceso($novedades, $proceso),
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal contáctese con el administrador del sistema.",
                "Tipo" => "error",
            ];
        }
        return json_encode($mensaje);
    }

    /**
     * Finaliza una novedad pendiente.
     * Espera: { id, observacionCierre }
     */
    public function FinalizarNovedadOrden()
    {
        $datos = json_decode($_POST['data']);
        try {
            $novedad = ordenes_produccion_radicados_novedades::find($datos->id ?? null);

            if (!$novedad) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "La novedad no existe.",
                    "Tipo" => "warning",
                ]);
            }

            if ((string) $novedad->estado !== ordenes_produccion_radicados_novedades::ESTADO_PENDIENTE) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "Solo se pueden finalizar novedades pendientes.",
                    "Tipo" => "warning",
                ]);
            }

            if (!$this->UsuarioPuedeFinalizarNovedad($novedad)) {
                return json_encode([
                    "Titulo" => "Alerta",
                    "Respuesta" => "No tiene permiso para finalizar esta novedad.",
                    "Tipo" => "warning",
                ]);
            }

            $observacion = isset($datos->observacionCierre) ? trim($datos->observacionCierre) : '';
            // Proceso desde el que se finaliza la novedad (lo envía el módulo consumidor)
            $procesoCierre = isset($datos->procesoCierre) ? (string) $datos->procesoCierre : null;

            $novedad->estado = ordenes_produccion_radicados_novedades::ESTADO_FINALIZADO;
            $novedad->fecha_cierre = date('Y-m-d H:i:s');
            $novedad->proceso_cierre = $procesoCierre;
            $novedad->observacion_cierre = $observacion !== '' ? $observacion : null;
            $novedad->id_usuario_modifica = Auth::user()->id;
            $novedad->updated_at = date('Y-m-d H:i:s');
            $novedad->save();

            $novedades = $this->ObtenerNovedades($novedad->id_orden_produccion);
            $proceso = $procesoCierre ?? (string) $novedad->proceso;

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Novedad finalizada correctamente",
                "Tipo" => "success",
                "novedades" => $novedades,
                "cantidadEstructuras" => $this->ObtenerCantidadEstructuras($novedad->id_orden_produccion),
                "pendientes" => $this->ContarPendientesPorProceso($novedades, $proceso),
            ];
        } catch (\Throwable $th) {
            $mensaje = [
                "Titulo" => "Error",
                "Respuesta" => "Algo salió mal contáctese con el administrador del sistema.",
                "Tipo" => "error",
            ];
        }
        return json_encode($mensaje);
    }

    /**
     * Todos los procesos de producción: solo el creador o roles de producción/admin.
     */
    private function UsuarioPuedeFinalizarNovedad($novedad): bool
    {
        $procesosConRestriccion = [
            ordenes_produccion_radicados_novedades::PROCESO_CORTE,
            ordenes_produccion_radicados_novedades::PROCESO_TROQUELADO,
            ordenes_produccion_radicados_novedades::PROCESO_ENSAMBLE,
            ordenes_produccion_radicados_novedades::PROCESO_SILICONA,
            ordenes_produccion_radicados_novedades::PROCESO_CALIDAD,
            ordenes_produccion_radicados_novedades::PROCESO_REMISIONES,
            ordenes_produccion_radicados_novedades::PROCESO_VIDRIO,
        ];

        if (!in_array((string) $novedad->proceso, $procesosConRestriccion, true)) {
            return true;
        }

        $usuario = Auth::user();
        if (!$usuario) {
            return false;
        }

        $tipoUser = $usuario->roles->first()->name ?? '';
        $rolesAutorizados = ['asistenteproduccion', 'liderproduccion', 'admin'];

        if (in_array($tipoUser, $rolesAutorizados, true)) {
            return true;
        }

        return (int) $novedad->id_usuario_crea === (int) $usuario->id;
    }

    /**
     * Normaliza los consecutivos de piezas recibidos del frontend: enteros
     * únicos, dentro del rango válido (1..cantidadEstructuras) y ordenados.
     */
    private function NormalizarPiezas($piezas, int $cantidadEstructuras): array
    {
        if (!is_array($piezas)) {
            return [];
        }

        $normalizadas = [];
        foreach ($piezas as $pieza) {
            if (is_object($pieza)) {
                $pieza = $pieza->consecutivo ?? $pieza->id ?? null;
            } elseif (is_array($pieza)) {
                $pieza = $pieza['consecutivo'] ?? $pieza['id'] ?? null;
            }
            $consecutivo = (int) $pieza;
            if ($consecutivo >= 1 && $consecutivo <= $cantidadEstructuras) {
                $normalizadas[$consecutivo] = $consecutivo;
            }
        }

        $normalizadas = array_values($normalizadas);
        sort($normalizadas);

        return $normalizadas;
    }

    /**
     * Cuenta novedades pendientes de una orden filtradas por el proceso del área.
     */
    private function ContarPendientesPorProceso($novedades, $proceso)
    {
        if ($proceso === null || $proceso === '') {
            return $novedades->where('estado', '1')->count();
        }

        $proceso = (string) $proceso;

        return $novedades
            ->filter(function ($novedad) use ($proceso) {
                return (string) $novedad->estado === '1'
                    && (string) $novedad->proceso === $proceso;
            })
            ->count();
    }

    /**
     * Obtiene todas las novedades de una orden de producción normalizadas para
     * el frontend, sin filtrar por proceso: desde cualquier área se ven las
     * novedades registradas en las demás. Las fechas se devuelven como timestamp
     * en milisegundos para reutilizar el helper formatoFechaTimestamp del frontend.
     */
    private function ObtenerNovedades($idOrdenProduccion)
    {
        return DB::table('ordenes_produccion_radicados_novedades as n')
            ->leftJoin('users as uc', 'n.id_usuario_crea', '=', 'uc.id')
            ->leftJoin('users as um', 'n.id_usuario_modifica', '=', 'um.id')
            ->select(
                'n.id',
                'n.id_usuario_crea',
                'n.fecha',
                'n.proceso',
                'n.descripcion',
                'n.piezas',
                'n.estado',
                'n.fecha_cierre',
                'n.proceso_cierre',
                'n.observacion_cierre',
                'uc.name as nombre_crea',
                'um.name as nombre_modifica'
            )
            ->where('n.id_orden_produccion', $idOrdenProduccion)
            ->orderByDesc('n.id')
            ->get()
            ->map(function ($n) {
                $n->fecha = $n->fecha ? strtotime($n->fecha) * 1000 : null;
                $n->fecha_cierre = $n->fecha_cierre ? strtotime($n->fecha_cierre) * 1000 : null;
                // Consecutivos de las piezas afectadas (array). Vacío = toda la orden.
                $piezas = $n->piezas ? json_decode($n->piezas, true) : [];
                $n->piezas = is_array($piezas) ? array_values($piezas) : [];
                return $n;
            });
    }

    /**
     * Cantidad de estructuras (piezas) de una orden de producción. El componente
     * de novedades la usa para armar el selector de piezas a las que aplica la
     * novedad.
     */
    private function ObtenerCantidadEstructuras($idOrdenProduccion): int
    {
        if (empty($idOrdenProduccion)) {
            return 0;
        }

        $cantidad = DB::table('ordenes_produccion_radicados')
            ->where('id', $idOrdenProduccion)
            ->value('cantidad_estructuras');

        return (int) ($cantidad ?? 0);
    }
}
