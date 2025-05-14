<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sistemas_tipologias extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_sistema',
        'descripcion',
        'id_usuario_crea',
        'id_usuario_modifica',
        'created_at',
        'updated_at'
    ];
    
    public $timestamps = false;
}
