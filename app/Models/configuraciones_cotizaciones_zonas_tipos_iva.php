<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class configuraciones_cotizaciones_zonas_tipos_iva extends Model
{
    use HasFactory;

    protected $table = 'configuraciones_cotizaciones_zonas_tipos_iva';

    protected $fillable = [
        'id_zona', 'id_iva', 'estado', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
