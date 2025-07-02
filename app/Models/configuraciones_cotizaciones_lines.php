<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class configuraciones_cotizaciones_lines extends Model
{
    use HasFactory;

    protected $table = 'configuraciones_cotizaciones_lines';

    protected $fillable = [
        'id_configuracion_cotizacion','codigo', 'id_rubro', 'porcentaje', 'is_variable', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
