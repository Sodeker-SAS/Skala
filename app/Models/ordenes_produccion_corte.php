<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_corte extends Model
{
    use HasFactory;

    protected $table = 'ordenes_produccion_corte';

    protected $fillable = [
        'id_orden_produccion', 
        'fecha_inicio', 
        'fecha_fin', 
        'total_dias', 
        'total_cortes', 
        'cantidad_perfiles', 
        'ids_cortadores', 
        'observaciones', 
        'estado',
        'id_usuario_crea', 
        'created_at', 
        'id_usuario_modifica'
    ];


}
