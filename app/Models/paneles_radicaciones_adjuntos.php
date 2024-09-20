<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class paneles_radicaciones_adjuntos extends Model
{
    use HasFactory;

    protected $fillable = [         
        'id_panel',
        'id_radicado',
        'id_adjunto'
    ];
    public $timestamps = false;
}
