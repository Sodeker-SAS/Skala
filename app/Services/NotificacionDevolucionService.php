<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\Notificaciones;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Envía las notificaciones del flujo de devoluciones de producción:
 *  - Al generar una devolución desde calidad, avisa al proceso destino
 *    (supervisores que asignan responsables) + administradores.
 *  - Al gestionar (reenviar) la devolución, avisa a control de calidad.
 *
 * Los administradores (admin, asistenteproduccion, liderproduccion) aplican a
 * todas las áreas. Al hacer clic en la notificación, el frontend navega al
 * módulo indicado y abre el detalle del radicado (id_registro).
 */
class NotificacionDevolucionService
{
    /** Roles administradores que aplican a todas las áreas. */
    private const ROLES_ADMIN = ['admin', 'asistenteproduccion', 'liderproduccion'];

    /** Roles que asignan responsables/gestionan por proceso destino de la devolución. */
    private const ROLES_POR_PROCESO = [
        'corte'      => ['supervisor_corte', 'troquelador'],
        'troquelado' => ['troquelador'],
        'ensamble'   => ['supervisor_ensamble'],
        'silicona'   => ['supervisor_silicona', 'supervisor_ensamble', 'silicona'],
        'vidrio'     => ['supervisor_vidrio'],
    ];

    /** Roles de control de calidad (reciben el aviso de devolución gestionada). */
    private const ROLES_CALIDAD = ['supervisor_calidad', 'calidad', 'supervisor_ensamble'];

    /** Módulo (ruta) del frontend por proceso, para la navegación al hacer clic. */
    private const MODULO_POR_PROCESO = [
        'corte'      => 'control-corte',
        'troquelado' => 'control-troquelado',
        'ensamble'   => 'control-ensamble',
        'silicona'   => 'control-silicona',
        'vidrio'     => 'control-vidrio',
    ];

    /** Tabla de control por proceso, para resolver el id del registro destino. */
    private const TABLA_CONTROL_POR_PROCESO = [
        'corte'      => 'control_corte',
        'troquelado' => 'control_troquelado',
        'ensamble'   => 'control_ensamble',
        'silicona'   => 'control_silicona',
        'vidrio'     => 'control_vidrio',
    ];

    /**
     * Notifica al proceso destino que una orden fue devuelta desde calidad.
     */
    public static function devolucionGenerada(string $proceso, int $idRadicado, ?string $ordenProduccion): void
    {
        if (!isset(self::ROLES_POR_PROCESO[$proceso])) {
            return;
        }

        $roles = array_merge(self::ROLES_POR_PROCESO[$proceso], self::ROLES_ADMIN);
        $modulo = self::MODULO_POR_PROCESO[$proceso] ?? null;
        $idRegistro = DB::table(self::TABLA_CONTROL_POR_PROCESO[$proceso])
            ->where('id_radicado', $idRadicado)
            ->value('id');
        $consecutivoRadicado = self::consecutivoRadicado($idRadicado);

        self::enviarPorRoles(
            $roles,
            'alerta',
            'Devolución recibida',
            'Se devolvió la orden ' . $ordenProduccion . ' del radicado ' . $consecutivoRadicado . ' a ' . ucfirst($proceso) . ' desde calidad.',
            $modulo,
            $idRegistro
        );
    }

    /**
     * Notifica a control de calidad que la devolución ya fue gestionada por el proceso.
     */
    public static function devolucionGestionada(int $idRadicado, ?string $ordenProduccion, string $proceso): void
    {
        $roles = array_merge(self::ROLES_CALIDAD, self::ROLES_ADMIN);
        $idRegistro = DB::table('control_calidad')
            ->where('id_radicado', $idRadicado)
            ->value('id');
        $consecutivoRadicado = self::consecutivoRadicado($idRadicado);

        self::enviarPorRoles(
            $roles,
            'alerta',
            'Devolución gestionada',
            'La devolución de la orden ' . $ordenProduccion . ' del radicado ' . $consecutivoRadicado . ' en ' . ucfirst($proceso) . ' ya fue gestionada.',
            'control-calidad',
            $idRegistro
        );
    }

    /**
     * Consecutivo (código) del radicado, para mostrarlo en la notificación.
     */
    private static function consecutivoRadicado(int $idRadicado): ?string
    {
        return DB::table('radicaciones')
            ->where('id', $idRadicado)
            ->value('consecutivo');
    }

    /**
     * Envía la notificación a todos los usuarios activos con alguno de los roles.
     * Nunca interrumpe el flujo de negocio: los errores solo se registran.
     */
    private static function enviarPorRoles(array $roles, string $tipo, string $titulo, string $mensaje, ?string $modulo, $idRegistro): void
    {
        try {
            $usuarios = User::whereHas('roles', function ($q) use ($roles) {
                $q->whereIn('name', $roles);
            })->where('estado', 1)->get();

            foreach ($usuarios as $usuario) {
                $usuario->notify(new Notificaciones($tipo, $titulo, $mensaje, $modulo, $idRegistro));
            }
        } catch (\Throwable $th) {
            Log::error('Error enviando notificación de devolución: ' . $th->getMessage());
        }
    }
}
