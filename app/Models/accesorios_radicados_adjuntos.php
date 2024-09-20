<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class accesorios_radicados_adjuntos extends Model
{
    use HasFactory;

    protected $fillable = [         
        'id_accesorio',
        'id_radicado',
        'id_adjunto'
    ];
    public $timestamps = false;

}
