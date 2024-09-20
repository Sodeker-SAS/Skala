<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class seguimientos_radicados extends Model
{
    use HasFactory; 

    protected $fillable = [       
        'id',
        'descripcion',
        'usuarioCrea',
        'fechaCrea',
        'idRadicado',
        'url',
        'extension',
        'tamanomb',
        'origenModulo',
        'tipoSeguimiento',
        'idResponsable',
        'respondio'
    ];

    public $timestamps = false;
}
