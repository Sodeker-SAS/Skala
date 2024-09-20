<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vidrios_radicaciones_adjuntos extends Model
{
    use HasFactory;
    protected $fillable = [         
        'id_vidrio',
        'id_radicado',
        'id_adjunto'
    ];
    public $timestamps = false;
}
