<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_pintura_lines extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'id_control_pintura',
        'id_orden_produccion',
        'referencia_perfil',
        'acabado_inicial',
        'medida',
        'cantidad_alistada',
        'm2_unidad',
        'kg_total',
        'observaciones',
        'estado_pintura',
        'estado_almacen',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    public $timestamps = false;
}
