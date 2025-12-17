<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class precios_tipologias_lines extends Model
{
    use HasFactory;

    protected $table = 'precios_tipologias_lines';

    protected $fillable = [
        'id_precio_tipologia', 
        'alto', 
        'largo', 
        'precio', 
        'precio_con_pintura_referencia',
        'factor_precio',
        'porcentaje', 
        'is_import', 
        'id_usuario_crea', 
        'id_usuario_modifica', 
        'created_at', 
        'updated_at'
    ];
}
