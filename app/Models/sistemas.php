<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sistemas extends Model
{
    use HasFactory;

    protected $fillable = [
        'descripcion',
        'nombre_adjunto',
        'url_adjunto',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    
    public $timestamps = false;
}
