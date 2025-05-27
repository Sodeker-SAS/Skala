<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_ensamble_responsables extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'id_orden_produccion',
        'id_responsable',
        'fecha_inicio',
        'fecha_fin',
        'total_dias',
        'cantidad_unidades',
        'valor_liquidacion',
        'id_usuario_crea',
        'id_usuario_modifica',
        'estado',
        'created_at',
        'updated_at'
    ];
}
