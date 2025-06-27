<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class configuraciones_cotizaciones extends Model
{
    use HasFactory;

    protected $table = 'configuraciones_cotizaciones';

    protected $fillable = [
        'id_zona_iva', 'id_rango', 'id_rubro', 'porcentaje', 'is_variable', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
