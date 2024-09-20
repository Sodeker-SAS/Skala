<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sistemas extends Model
{
    use HasFactory;

    protected $fillable = [
        'descripcion',
        'estado',
        'id_usuario_crea',
        'created_at',
        'updated_at'
    ];
    
    public $timestamps = false;
}
