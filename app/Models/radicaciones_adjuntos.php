<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class radicaciones_adjuntos extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'url',
        'extension',
        'idRadicacion',
        'idOrdenProduccion',
        'fechaVigencia',
        'conFecha',
        'tamanomb',
        'tipoDocumento'
    ];

    public $timestamps = false;
}
