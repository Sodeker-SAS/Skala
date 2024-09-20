<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class seguimientos_radicados_adjuntos extends Model
{
    use HasFactory;

    protected $fillable = [       
        'nombre',
        'url',
        'extension',
        'tamanomb',
        'idSeguimiento'
    ];

    public $timestamps = false;
}
