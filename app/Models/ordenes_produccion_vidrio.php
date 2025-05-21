<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_vidrio extends Model
{
    use HasFactory;
    protected $table = 'ordenes_produccion_vidrio';

    protected $fillable = [
        'id_consolidado_vidrio',
        'fecha_inicio',
        'fecha_fin',
        'total_dias',
        'cantidad',
        'observaciones',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
}
