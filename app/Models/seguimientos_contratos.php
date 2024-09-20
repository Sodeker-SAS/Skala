<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class seguimientos_contratos extends Model
{
    use HasFactory;
    protected $fillable = [       
        'descripcion',
        'idResponsable',
        'idUsuarioCrea',
        'fechaCrea',
        'tipoSeguimiento',
        'idContrato', 
        'url',
        'extension',
        'idCliente',
        'nombreCliente',
        'paraCliente',
        'respondio'

    ];

    public $timestamps = false;
}
