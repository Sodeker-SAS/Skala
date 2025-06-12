<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sistemas_categorias extends Model
{
    use HasFactory;

    protected $table = 'sistemas_categorias';

    protected $fillable = [
        'descripcion', 'id_usuario_crea', 'created_at', 'id_usuario_modifica', 'updated_at'
    ];
}
