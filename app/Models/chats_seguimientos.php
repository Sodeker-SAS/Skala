<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class chats_seguimientos extends Model
{
    use HasFactory;

    protected $fillable = [       
        'descripcion',
        'tareas_seguimiento',
        'idResponsable',
        'idUsuarioCrea',
        'fechaCrea',
        'tipoSeguimiento',
        'idRegistro', 
        'url',
        'extension',
        'idCliente',
        'nombreCliente',
        'paraCliente',
        'modulo'

    ];

    public $timestamps = false;
    
}
