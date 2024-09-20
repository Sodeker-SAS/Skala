<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vidrios_paneles_radicaciones extends Model
{
    use HasFactory;

    protected $fillable = [          
       
        'codigo',
        'id_referencia_vidrio_panel',
        'fechaCrea',
        'tratamiento',
        'descripcion',
        'cantidad',
        'ancho',
        'alto',
        'tipoBordes',
        'planos',
        'per',
        'boq',
        'observaciones',    
        'idRadicacion',
        'tipo_opcion',
        'id_maestra_referencia_contrato_vidrio'
    ];
    public $timestamps = false;
}
