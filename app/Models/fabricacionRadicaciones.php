<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class fabricacionRadicaciones extends Model
{
    use HasFactory;

    protected $fillable = [          
        'id',
        'idContrato',
        'idAsesor',
        'medidoPor',
        'radicado',
        'valorRadicado',
        'totalPlanos',
        'observacion' ];
    public $timestamps = false;
}
