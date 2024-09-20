<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class contratos_resumenes extends Model
{
    use HasFactory;

    protected $fillable = [          
        'id',
        'id_contrato',
        'modalidadCt',
        'clausulaModalidadCt',
        'valor',
        'clausulaValor',
        'formaPago',
        'clausulaFormaPago',
        'plazo',
        'clausulaPlazo',
        'multas',
        'clausulaMultas',
        'penal',
        'clausulaPenal',
        'garantias',
        'clausulaGarantias',
        'fechaCrea'
    ];
    public $timestamps = false;
}
