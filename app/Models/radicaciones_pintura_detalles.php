<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class radicaciones_pintura_detalles extends Model
{
    use HasFactory;

    protected $table = 'radicaciones_pintura_detalles';

    protected $fillable = [
        'id_radicado_pintura', 'fecha_inicio', 'fecha_fin', 'cantidad', 'observaciones', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
