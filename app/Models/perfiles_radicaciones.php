<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class perfiles_radicaciones extends Model
{
    use HasFactory;
    protected $fillable = [        
        'referencia',
        'fechaCrea',
        'descripcion',
        'acabado',
        'longitud',
        'cantidad',
        'planos',
        'observaciones',
        'idRadicacion',
        'idAcabado'    
    ];
    public $timestamps = false;
}
