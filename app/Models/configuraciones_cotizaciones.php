<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class configuraciones_cotizaciones extends Model
{
    use HasFactory;

    protected $table = 'configuraciones_cotizaciones';

    protected $fillable = [
        'codigo', 'descripcion','id_rango','id_zona', 'id_tipo_iva', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
