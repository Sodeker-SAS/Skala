<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\RegistraCicloProduccion;

class ordenes_produccion_despachos extends Model
{
    use HasFactory;
    use RegistraCicloProduccion;
    protected $table = 'ordenes_produccion_despachos';

    protected $fillable = [
        'id',
        'id_orden_produccion',
        'fecha', 
        'numero_remision', 
        'cantidad', 
        'observaciones', 
        'estado',
        'multiple',
        'id_usuario_crea', 
        'created_at', 
        'id_usuario_modifica', 
        'updated_at'
    ];
}
