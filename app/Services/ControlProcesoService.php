<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Acceso genérico a los tableros de proceso de un radicado (control_corte,
 * control_troquelado, ...).
 *
 * Generaliza lo que hasta ahora vivía dentro del flujo de devoluciones de
 * calidad: si el radicado ya tiene el control del proceso se reutiliza, y si no
 * lo tiene se crea con su consecutivo y su enlace al control del proceso
 * anterior, para que el módulo pueda listarlo.
 */
class ControlProcesoService
{
    /**
     * Tabla de cada proceso y cómo se enlaza con el control previo.
     * Calidad es especial: su origen depende de si la orden pasó por silicona.
     */
    private const CONFIG = [
        'corte'      => ['tabla' => 'control_corte',      'fk' => null,                    'tabla_previa' => null],
        'troquelado' => ['tabla' => 'control_troquelado', 'fk' => 'id_control_corte',      'tabla_previa' => 'control_corte'],
        'ensamble'   => ['tabla' => 'control_ensamble',   'fk' => 'id_control_troquelado', 'tabla_previa' => 'control_troquelado'],
        'silicona'   => ['tabla' => 'control_silicona',   'fk' => 'id_control_ensamble',   'tabla_previa' => 'control_ensamble'],
        'calidad'    => ['tabla' => 'control_calidad',    'fk' => 'id_control_origen',     'tabla_previa' => null],
        'despacho'   => ['tabla' => 'control_despachos',  'fk' => 'id_control_calidad',    'tabla_previa' => 'control_calidad'],
        'vidrio'     => ['tabla' => 'control_vidrio',     'fk' => null,                    'tabla_previa' => null],
    ];

    public static function tabla(string $proceso): ?string
    {
        return self::CONFIG[$proceso]['tabla'] ?? null;
    }

    public static function existe(string $proceso, int $idRadicado): bool
    {
        $tabla = self::tabla($proceso);
        return $tabla ? DB::table($tabla)->where('id_radicado', $idRadicado)->exists() : false;
    }

    /** Estado actual del tablero, o null si el radicado no tiene ese control. */
    public static function estadoActual(string $proceso, int $idRadicado): ?int
    {
        $tabla = self::tabla($proceso);
        if (!$tabla) {
            return null;
        }

        $estado = DB::table($tabla)->where('id_radicado', $idRadicado)->value('estado');

        return $estado === null ? null : (int) $estado;
    }

    /**
     * Garantiza que el radicado tenga el control del proceso. Si ya existe no lo
     * toca (el estado lo decide después el recálculo); si no existe lo crea.
     *
     * @return bool si hubo que crearlo
     */
    public static function asegurarExiste(string $proceso, int $idRadicado, int $estadoInicial): bool
    {
        $config = self::CONFIG[$proceso] ?? null;
        if (!$config || self::existe($proceso, $idRadicado)) {
            return false;
        }

        $registro = [
            'consecutivo'         => self::siguienteConsecutivo($config['tabla']),
            'fecha'               => date('Y-m-d'),
            'id_radicado'         => $idRadicado,
            'estado'              => $estadoInicial,
            'id_usuario_crea'     => Auth::id(),
            'id_usuario_modifica' => Auth::id(),
            'created_at'          => date('Y-m-d H:i:s'),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        if ($proceso === 'calidad') {
            // Calidad cuelga de silicona cuando la orden la lleva, y de ensamble si no
            $idSilicona = DB::table('control_silicona')->where('id_radicado', $idRadicado)->value('id');
            $registro['id_control_origen'] = $idSilicona
                ?: DB::table('control_ensamble')->where('id_radicado', $idRadicado)->value('id');
            $registro['origen'] = $idSilicona ? 2 : 1;
        } elseif (!empty($config['fk'])) {
            $registro[$config['fk']] = $config['tabla_previa']
                ? DB::table($config['tabla_previa'])
                    ->where('id_radicado', $idRadicado)
                    ->orderByDesc('id')
                    ->value('id')
                : null;
        }

        DB::table($config['tabla'])->insert($registro);

        return true;
    }

    /** Consecutivo global de la tabla, con el mismo formato que usan los módulos. */
    private static function siguienteConsecutivo(string $tabla): string
    {
        $ultimo = DB::table($tabla)->orderByDesc('id')->value('consecutivo');

        return str_pad(((int) $ultimo) + 1, 3, '0', STR_PAD_LEFT);
    }
}
