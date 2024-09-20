<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ingenieria_programaciones extends Model
{
    use HasFactory; 

    protected $fillable = [
        'id',
        'id_radicado',
        'dias_ok',
        'dias_ingenieria',
        'dias_totales',
        'linea_trabajo',
        'id_responsable',
        'm2',
        'id_ciudad'
    ];

    public $timestamps = false;
}
