<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class empresa extends Model
{
    use HasFactory;

    protected $table = 'empresas';

    public $timestamps = true;

    protected $fillable = [
        'descripcion',
        'estado',
        'id_usuario_crea',
        'id_usuario_modifica',
    ];
}
