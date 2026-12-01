<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class produccion_capacidades_historial extends Model
{
    use HasFactory;
    protected $table = 'produccion_capacidades_historial';
    protected $fillable = [
        'id_lote',
        'tipo',
        'id_registro',
        'nombre',
        'accion',
        'campo',
        'valor_anterior',
        'valor_nuevo',
        'id_usuario_crea',
        'created_at'
    ];
    public $timestamps = false;

    /**
     * Guarda los cambios de un mismo guardado con un id_lote común.
     * Cada fila trae tipo, id_registro, nombre, accion, campo, valor_anterior y valor_nuevo.
     */
    public static function Registrar(array $filas, $idUsuario, $fecha)
    {
        if (empty($filas)) {
            return;
        }
        $lote = (string) Str::uuid();
        DB::table('produccion_capacidades_historial')->insert(array_map(fn($fila) => $fila + [
            'id_lote' => $lote,
            'id_usuario_crea' => $idUsuario,
            'created_at' => $fecha,
        ], $filas));
    }
}
