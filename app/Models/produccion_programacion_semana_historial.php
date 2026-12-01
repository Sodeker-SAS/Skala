<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class produccion_programacion_semana_historial extends Model
{
    use HasFactory;
    protected $table = 'produccion_programacion_semana_historial';
    protected $fillable = [
        'id_lote',
        'id_semana',
        'accion',
        'id_orden_produccion',
        'orden_produccion',
        'id_produccion_area',
        'id_linea_anterior',
        'id_linea_nueva',
        'id_usuario_crea',
        'created_at'
    ];
    public $timestamps = false;

    /**
     * Guarda los cambios de un mismo guardado con un id_lote común.
     * Cada fila trae id_semana, accion y, si aplica, la OP, el área y las líneas.
     */
    public static function Registrar(array $filas, $idUsuario, $fecha)
    {
        if (empty($filas)) {
            return;
        }
        $vacia = [
            'id_orden_produccion' => null,
            'orden_produccion' => null,
            'id_produccion_area' => null,
            'id_linea_anterior' => null,
            'id_linea_nueva' => null,
        ];
        $lote = (string) Str::uuid();
        DB::table('produccion_programacion_semana_historial')->insert(array_map(fn($fila) => $fila + $vacia + [
            'id_lote' => $lote,
            'id_usuario_crea' => $idUsuario,
            'created_at' => $fecha,
        ], $filas));
    }
}
