<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\RegistraCicloProduccion;

class ordenes_produccion_silicona extends Model
{
    use HasFactory;
    use RegistraCicloProduccion;

    protected $table = 'ordenes_produccion_silicona';

    protected $fillable = [
        'id_orden_produccion', 
        'ciclo',
        'fecha_inicio', 
        'fecha_fin',
        'total_dias', 
        'cantidad', 
        'tipo', 
        'ids_responsables',
        'lote',
        'fecha_vencimiento',
        'observaciones', 
        'estado',
        'id_usuario_crea', 
        'created_at', 
        'id_usuario_modifica', 
        'updated_at'
    ];
}
