<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class adicionales_cotizaciones extends Model
{
    use HasFactory;
    protected $fillable = [
        'descripcion',
        'precio',
        'id_unidad',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
    ];
}
