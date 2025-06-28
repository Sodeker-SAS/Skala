<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class configuraciones_cotizaciones_zonas extends Model
{
    use HasFactory;

    protected $table = 'configuraciones_cotizaciones_zonas';

    protected $fillable = [
        'descripcion', 'ids_municipios', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
