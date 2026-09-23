<?php

namespace App\Http\Controllers;

use App\Models\radicaciones;
use App\Models\radicaciones_suspensiones;
use App\Models\radicaciones_suspensiones_adjuntos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

date_default_timezone_set('America/Bogota');

/**
 * Suspensiones de radicados del módulo de Ingeniería.
 *
 * Suspender congela el radicado: se guarda el estado en el que venía
 * (estado_anterior) y el radicado pasa a Suspendido. Al finalizar la suspensión
 * se decide entre habilitarlo —vuelve a estado_anterior— o anularlo, y en ese
 * caso se reutiliza radicacionController@AnularRadicado, que es la anulación
 * que ya usa el resto del sistema.
 *
 * Un radicado acumula todas sus suspensiones como historial, pero solo puede
 * tener una activa a la vez.
 */
class RadicacionesSuspensionesController extends Controller
{
    /** Estado del radicado que representa una anulación (No Aprobado) */
    const ESTADO_RADICADO_ANULADO = 6;

    /** Quién puede suspender un radicado */
    const ROLES_SUSPENDEN = ['liderproduccion', 'asistenteproduccion', 'admin'];

    /** Quién puede finalizar una suspensión */
    const ROLES_FINALIZAN = ['admin'];

    /** Roles válidos para ser responsable de la suspensión */
    const ROLES_RESPONSABLE = ['asistentecomercial', 'jefe_desarrollo'];

    /**
     * Historial de suspensiones de un radicado más los datos que necesita el
     * modal: responsables posibles y si el usuario puede operar.
     * Espera: { idRadicado }
     */
    public function ListarSuspensionesRadicado()
    {
        $datos = json_decode($_POST['data']);
        try {
            $idRadicado = $datos->idRadicado ?? null;
            $suspensiones = $this->ObtenerSuspensiones($idRadicado);
            $suspensionActiva = $suspensiones->firstWhere('estado', radicaciones_suspensiones::ESTADO_ACTIVA);

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "Suspensiones listadas correctamente",
                "Tipo" => "success",
                "suspensiones" => $suspensiones,
                "suspensionActiva" => $suspensionActiva,
                "responsablesSuspension" => $this->ObtenerResponsablesPosibles(),
                "puedeSuspender" => $this->UsuarioTieneRol(self::ROLES_SUSPENDEN),
                "puedeFinalizarSuspension" => $suspensionActiva
                    ? $this->PuedeFinalizarSuspension($suspensionActiva)
                    : false,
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
     * Suspende un radicado: guarda su estado actual en estado_anterior, crea la
     * suspensión activa y deja el radicado en Suspendido.
     * Espera: { idRadicado, motivoSuspension, idResponsable }
     */
    public function SuspenderRadicado()
    {
        $datos = json_decode($_POST['data']);
        try {
            if (!$this->UsuarioTieneRol(self::ROLES_SUSPENDEN)) {
                return $this->Alerta("No tiene permiso para suspender radicados.");
            }

            $idRadicado = $datos->idRadicado ?? null;
            $radicado = radicaciones::find($idRadicado);

            if (!$radicado) {
                return $this->Alerta("El radicado no existe.");
            }

            if ((int) $radicado->estado === self::ESTADO_RADICADO_ANULADO) {
                return $this->Alerta("No se puede suspender un radicado anulado.");
            }

            if ((int) $radicado->estado === radicaciones_suspensiones::ESTADO_RADICADO_SUSPENDIDO
                || $this->SuspensionActiva($idRadicado)) {
                return $this->Alerta("El radicado ya tiene una suspensión activa.");
            }

            $motivo = isset($datos->motivoSuspension) ? trim($datos->motivoSuspension) : '';
            if ($motivo === '') {
                return $this->Alerta("El motivo de la suspensión es obligatorio.");
            }

            $idResponsable = $datos->idResponsable ?? null;
            if (empty($idResponsable) || !$this->EsResponsableValido($idResponsable)) {
                return $this->Alerta("Debe seleccionar un responsable válido para la suspensión.");
            }

            $ahora = date('Y-m-d H:i:s');
            $estadoAnterior = $radicado->estado;

            DB::transaction(function () use ($radicado, $idRadicado, $motivo, $idResponsable, $estadoAnterior, $ahora) {
                radicaciones_suspensiones::create([
                    'id_radicacion' => $idRadicado,
                    'fecha_inicio' => $ahora,
                    'motivo_suspension' => $motivo,
                    'id_responsable' => $idResponsable,
                    'estado' => radicaciones_suspensiones::ESTADO_ACTIVA,
                    'estado_anterior' => $estadoAnterior,
                    'id_usuario_crea' => Auth::user()->id,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);

                $radicado->estado = radicaciones_suspensiones::ESTADO_RADICADO_SUSPENDIDO;
                $radicado->id_usuario_modifica = Auth::user()->id;
                $radicado->updated_at = $ahora;
                $radicado->save();
            });

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => "El radicado se suspendió correctamente",
                "Tipo" => "success",
                "suspensiones" => $this->ObtenerSuspensiones($idRadicado),
                "estadoRadicado" => radicaciones_suspensiones::ESTADO_RADICADO_SUSPENDIDO,
                "correoSuspension" => $this->DatosAvisoSuspension($idRadicado, $idResponsable, $motivo),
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
     * Finaliza la suspensión activa de un radicado.
     *
     * Habilitar devuelve el radicado a estado_anterior; anular ejecuta la
     * anulación que ya existe en radicacionController. En ambos casos se guardan
     * la fecha de fin, la decisión y los adjuntos de soporte.
     * Espera: { idSuspension, decision, decisionTomada } + archivos[] opcionales
     */
    public function FinalizarSuspensionRadicado(Request $request)
    {
        $datos = json_decode($request->data);
        try {
            $suspension = radicaciones_suspensiones::find($datos->idSuspension ?? null);

            if (!$suspension) {
                return $this->Alerta("La suspensión no existe.");
            }

            if (!$this->PuedeFinalizarSuspension($suspension)) {
                return $this->Alerta("No tiene permiso para finalizar esta suspensión.");
            }

            if ((string) $suspension->estado !== radicaciones_suspensiones::ESTADO_ACTIVA) {
                return $this->Alerta("Solo se pueden finalizar suspensiones activas.");
            }

            $decision = isset($datos->decision) ? (string) $datos->decision : '';
            if (!in_array($decision, [radicaciones_suspensiones::DECISION_HABILITAR, radicaciones_suspensiones::DECISION_ANULAR], true)) {
                return $this->Alerta("Debe indicar si el radicado se habilita o se anula.");
            }

            $decisionTomada = isset($datos->decisionTomada) ? trim($datos->decisionTomada) : '';
            if ($decisionTomada === '') {
                return $this->Alerta("La decisión tomada es obligatoria.");
            }

            $radicado = radicaciones::find($suspension->id_radicacion);
            if (!$radicado) {
                return $this->Alerta("El radicado de la suspensión no existe.");
            }

            $ahora = date('Y-m-d H:i:s');
            $esAnulacion = $decision === radicaciones_suspensiones::DECISION_ANULAR;

            DB::transaction(function () use ($request, $suspension, $radicado, $decision, $decisionTomada, $esAnulacion, $ahora) {
                $suspension->fecha_fin = $ahora;
                $suspension->decision_tomada = $decisionTomada;
                $suspension->estado = $esAnulacion
                    ? radicaciones_suspensiones::ESTADO_ANULADA
                    : radicaciones_suspensiones::ESTADO_HABILITADA;
                $suspension->id_usuario_modifica = Auth::user()->id;
                $suspension->updated_at = $ahora;
                $suspension->save();

                $this->GuardarAdjuntosSuspension($request, $suspension->id);

                if ($esAnulacion) {
                    $this->AnularRadicadoDeLaSuspension($suspension->id_radicacion);
                    return;
                }

                // Habilitar: el radicado vuelve al estado en el que estaba antes
                $radicado->estado = $suspension->estado_anterior;
                $radicado->id_usuario_modifica = Auth::user()->id;
                $radicado->updated_at = $ahora;
                $radicado->save();
            });

            $estadoFinal = $esAnulacion ? self::ESTADO_RADICADO_ANULADO : (int) $suspension->estado_anterior;

            $mensaje = [
                "Titulo" => "Éxito",
                "Respuesta" => $esAnulacion
                    ? "Se finalizó la suspensión y se anuló el radicado"
                    : "Se finalizó la suspensión y el radicado se habilitó",
                "Tipo" => "success",
                "suspensiones" => $this->ObtenerSuspensiones($suspension->id_radicacion),
                "estadoRadicado" => $estadoFinal,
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
     * Datos con los que el frontend arma el correo y la notificación para el
     * responsable. Se devuelven desde aquí —y no se consultan en el navegador—
     * para no exponer un endpoint extra solo por el correo del usuario.
     */
    private function DatosAvisoSuspension($idRadicado, $idResponsable, $motivo): array
    {
        $radicado = DB::table('radicaciones as r')
            ->leftJoin('contratos as c', 'r.idContrato', '=', 'c.id')
            ->leftJoin('obras as o', 'c.idObra', '=', 'o.id')
            ->select('r.consecutivo', 'o.nombre as obra')
            ->where('r.id', $idRadicado)
            ->first();

        $responsable = DB::table('users')
            ->select('name', 'email')
            ->where('id', $idResponsable)
            ->first();

        // Sin correo no hay a quién avisar; el frontend simplemente no envía.
        $destinatarios = [];
        if ($responsable && !empty($responsable->email) && filter_var($responsable->email, FILTER_VALIDATE_EMAIL)) {
            $destinatarios[] = $responsable->email;
        }

        return [
            "destinatariosArray" => $destinatarios,
            "nombreResponsable" => $responsable->name ?? '',
            "consecutivo" => $radicado->consecutivo ?? '',
            "obra" => $radicado->obra ?? 'Sin obra',
            "motivo" => $motivo,
            "quienSuspende" => Auth::user()->name,
            "fecha" => date('d/m/Y h:i A'),
            "idRadicado" => $idRadicado,
        ];
    }

    /**
     * Anula el radicado reutilizando radicacionController@AnularRadicado, que es
     * la anulación que ya usan Ingeniería y Radicación. Ese método lee la
     * información de $_POST['data'], así que se le arma la entrada que espera en
     * lugar de repetir aquí el cambio de estado y las fechas de anulación.
     */
    private function AnularRadicadoDeLaSuspension($idRadicado): void
    {
        $dataOriginal = $_POST['data'] ?? null;
        $_POST['data'] = json_encode(['id' => $idRadicado]);

        try {
            $respuesta = json_decode((new radicacionController())->AnularRadicado(), true);
        } finally {
            $_POST['data'] = $dataOriginal;
        }

        // AnularRadicado atrapa sus propios errores y los devuelve en el mensaje;
        // si no salió bien hay que revertir la transacción de la suspensión.
        if (($respuesta['Tipo'] ?? '') !== 'success') {
            throw new \Exception('No se pudo anular el radicado de la suspensión.');
        }
    }

    /**
     * Guarda los soportes de la decisión. Usa el mismo almacenamiento que el
     * resto de adjuntos del módulo: storage/documentos con url pública.
     */
    private function GuardarAdjuntosSuspension(Request $request, $idSuspension): void
    {
        if (!$request->hasFile('archivos')) {
            return;
        }

        $parteUrl = $request->getSchemeAndHttpHost().'/storage/documentos/';
        $globalController = new globalController();
        $fechaCrea = date('Y-m-d');

        foreach ($request->file('archivos') as $file) {
            $nombreDelArchivo = pathinfo($file->getClientOriginalName(), \PATHINFO_FILENAME);
            $nombreDelArchivo = $globalController->limpiarNombreArchivo($nombreDelArchivo);
            $extension = $file->getClientOriginalExtension();
            $tamanoEnMegas = $file->getSize() / 1048576;
            $nombreAlmacenado = str_replace(' ', '_', $nombreDelArchivo).'-'.rand().'_'.time().'.'.$extension;
            $file->storeAs('documentos', $nombreAlmacenado);

            radicaciones_suspensiones_adjuntos::create([
                'id_suspension' => $idSuspension,
                'nombre' => $nombreDelArchivo,
                'url' => $parteUrl.$nombreAlmacenado,
                'extension' => strtolower($extension),
                'tamanomb' => round($tamanoEnMegas, 2),
                'id_usuario_crea' => Auth::user()->id,
                'fecha_crea' => $fechaCrea,
            ]);
        }
    }

    /**
     * Suspensiones del radicado con sus adjuntos, de la más reciente a la más
     * antigua. Las fechas salen como timestamp en milisegundos para reutilizar
     * los helpers de fecha del frontend.
     */
    private function ObtenerSuspensiones($idRadicado)
    {
        if (empty($idRadicado)) {
            return collect();
        }

        $suspensiones = DB::table('radicaciones_suspensiones as s')
            ->leftJoin('users as ur', 's.id_responsable', '=', 'ur.id')
            ->leftJoin('users as uc', 's.id_usuario_crea', '=', 'uc.id')
            ->leftJoin('users as um', 's.id_usuario_modifica', '=', 'um.id')
            ->select(
                's.id',
                's.id_radicacion',
                's.fecha_inicio',
                's.fecha_fin',
                's.motivo_suspension',
                's.id_responsable',
                's.estado',
                's.estado_anterior',
                's.decision_tomada',
                'ur.name as nombre_responsable',
                'uc.name as nombre_crea',
                'um.name as nombre_modifica'
            )
            ->where('s.id_radicacion', $idRadicado)
            ->orderByDesc('s.id')
            ->get();

        $adjuntos = DB::table('radicaciones_suspensiones_adjuntos')
            ->whereIn('id_suspension', $suspensiones->pluck('id'))
            ->get()
            ->groupBy('id_suspension');

        return $suspensiones->map(function ($s) use ($adjuntos) {
            $s->fecha_inicio = $s->fecha_inicio ? strtotime($s->fecha_inicio) * 1000 : null;
            $s->fecha_fin = $s->fecha_fin ? strtotime($s->fecha_fin) * 1000 : null;
            $s->estado = (string) $s->estado;
            $s->adjuntos = array_values(($adjuntos[$s->id] ?? collect())->all());
            return $s;
        });
    }

    /**
     * Usuarios activos que pueden quedar como responsables de una suspensión.
     */
    private function ObtenerResponsablesPosibles()
    {
        return DB::table('users as u')
            ->join('role_user as ru', 'u.id', '=', 'ru.user_id')
            ->join('roles as r', 'ru.role_id', '=', 'r.id')
            ->select('u.id', 'u.name', 'r.description as nombre_rol')
            ->where('u.estado', 1)
            ->whereIn('r.name', self::ROLES_RESPONSABLE)
            ->orderBy('u.name')
            ->get();
    }

    private function SuspensionActiva($idRadicado): bool
    {
        return radicaciones_suspensiones::where('id_radicacion', $idRadicado)
            ->where('estado', radicaciones_suspensiones::ESTADO_ACTIVA)
            ->exists();
    }

    private function EsResponsableValido($idResponsable): bool
    {
        return DB::table('users as u')
            ->join('role_user as ru', 'u.id', '=', 'ru.user_id')
            ->join('roles as r', 'ru.role_id', '=', 'r.id')
            ->where('u.id', $idResponsable)
            ->whereIn('r.name', self::ROLES_RESPONSABLE)
            ->exists();
    }

    /**
     * Finalizan una suspensión el admin —cualquiera— y el usuario que quedó
     * como responsable de esa suspensión en concreto, que entra al módulo solo
     * para eso.
     */
    private function PuedeFinalizarSuspension($suspension): bool
    {
        $usuario = Auth::user();
        if (!$usuario) {
            return false;
        }

        $rol = $usuario->roles->first()->name ?? '';

        if (in_array($rol, self::ROLES_FINALIZAN, true)) {
            return true;
        }

        return in_array($rol, self::ROLES_RESPONSABLE, true)
            && (int) $suspension->id_responsable === (int) $usuario->id;
    }

    private function UsuarioTieneRol(array $roles): bool
    {
        $usuario = Auth::user();
        if (!$usuario) {
            return false;
        }

        return in_array($usuario->roles->first()->name ?? '', $roles, true);
    }

    private function Alerta(string $texto): string
    {
        return json_encode([
            "Titulo" => "Alerta",
            "Respuesta" => $texto,
            "Tipo" => "warning",
        ]);
    }
}
