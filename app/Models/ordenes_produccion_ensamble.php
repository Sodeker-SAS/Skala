<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\RegistraCicloProduccion;

class ordenes_produccion_ensamble extends Model
{
    use HasFactory;
    use RegistraCicloProduccion;

    protected $table = 'ordenes_produccion_ensamble';

    protected $fillable = [
        'id_orden_produccion', 
        'ciclo',
        'fecha_inicio',
        'fecha_fin',
        'total_dias',
        'cantidad',
        'ids_ensambladores',
        'observaciones', 
        'estado',
        'multiple',
        'id_usuario_crea', 
        'created_at', 
        'id_usuario_modifica', 
        'updated_at'
    ];
}
