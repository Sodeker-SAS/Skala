<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class acabados extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'descripcion',
        'tratamiento_fppro',
        'observaciones',
        'proveedor',
        'codigo_proveedor',
        'tipo',
        'precio_cotizador',
        'created_at',
        'id_usuario_crea',
        'updated_at',
        'id_usuario_modifica',
        'estado'
    ];
}
