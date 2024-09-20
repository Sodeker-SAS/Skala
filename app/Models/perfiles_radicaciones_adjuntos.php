<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class perfiles_radicaciones_adjuntos extends Model
{
    use HasFactory;

    protected $fillable = [         
        'id_perfil',
        'id_radicado',
        'id_adjunto'
    ];
    public $timestamps = false;
}
