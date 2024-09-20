<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class precios_instalaciones_categorias extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'descripcion',
        'id_usuario_crea',
        'id_usuario_modifica',
    ];
}
