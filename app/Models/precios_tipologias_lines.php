<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class precios_tipologias_lines extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_precio_tipologia',
        'alto',
        'largo',
        'precio',
        'porcentaje',
        'is_import',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at',
    ];
}
