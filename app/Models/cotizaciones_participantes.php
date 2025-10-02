<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cotizaciones_participantes extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_cotizacion', 
        'id_usuario', 
        'estado', 
        'id_usuario_crea', 
        'created_at', 
        'id_usuario_modifica', 
        'updated_at'
    ];
}
