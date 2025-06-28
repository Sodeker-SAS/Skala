<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class configuraciones_cotizaciones_rangos extends Model
{
    use HasFactory;

    protected $table = 'configuraciones_cotizaciones_rangos';

    protected $fillable = [
        'descripcion', 'minimo', 'maximo', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
