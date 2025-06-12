<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class terceros extends Model
{
    use HasFactory;
    protected $fillable = [
        'estado',
        'tipo',
        'check_sagrilaft',
        'nombres',
        'apellidos',
        'tipoIdentificacion',
        'identificacion',
        'telefono',
        'email',
        'municipio',
        'direccion',
        'idUsuarioCrea',
        'fechaCrea',
        'razon_social', 
        'nombreCompletoBusqueda',
        'created_at',
        'updated_at',
        'dv'
    ];

    public $timestamps = false;
}
