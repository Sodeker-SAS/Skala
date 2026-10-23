<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class control_ensamble extends Model
{
    use HasFactory;
    protected $table = 'control_ensamble'; // Nombre de la tabla en la BD

    protected $fillable = [
        'id_control_troquelado',
        'id_radicado',
        'fecha',
        'consecutivo',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];

    /**
     * Crea el control de ensamble del radicado si no existe.
     *
     * Normalmente lo crea el fin de troquelado, pero desde Base Órdenes de Producción
     * una OP puede pasar directo a Ensamble sin pasar por corte ni troquelado.
     */
    public static function asegurarParaRadicado($idRadicado, $idUsuario = null)
    {
        if (!$idRadicado || self::where('id_radicado', $idRadicado)->exists()) {
            return null;
        }

        $ultimo = self::orderBy('id', 'desc')->first();
        $consecutivo = str_pad($ultimo ? (int) $ultimo->consecutivo + 1 : 1, 3, "0", STR_PAD_LEFT);

        $estadosEnsamble = DB::table('ordenes_produccion_radicados')
            ->where('id_radicado', $idRadicado)
            ->whereNotNull('orden_produccion')
            ->whereNotIn('actividad', [0, 10, 11, 12, 8, 14, 15])
            ->pluck('estado_ensamble')
            ->map(fn($estado) => (int) $estado);

        $estado = 1;
        if ($estadosEnsamble->isNotEmpty() && $estadosEnsamble->every(fn($e) => $e == 2)) {
            $estado = 3;
        } elseif ($estadosEnsamble->contains(1) || $estadosEnsamble->contains(2)) {
            $estado = 2;
        }

        $idUsuario = $idUsuario ?? Auth::id();
        return self::create([
            'consecutivo'           => $consecutivo,
            'fecha'                 => date('Y-m-d'),
            'id_control_troquelado' => control_troquelado::where('id_radicado', $idRadicado)->orderBy('id')->value('id'),
            'id_radicado'           => $idRadicado,
            'estado'                => $estado,
            'id_usuario_crea'       => $idUsuario,
            'id_usuario_modifica'   => $idUsuario,
            'created_at'            => date('Y-m-d H:i:s'),
            'updated_at'            => date('Y-m-d H:i:s'),
        ]);
    }
}
