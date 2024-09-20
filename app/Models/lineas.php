<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lineas extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'descripcion',
        'codigo',
        'numero_inicial',
        'numero_final',
        'numero_actual'
    ];
    public $timestamps = false;
}
