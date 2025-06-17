<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class perfiles extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'descripcion',
        'referencia',
        'id_serie',
        'id_unidad',
        'medida',
        'precio_final',
        'kg',
        'perimetro',
        'created_at',
        'updated_at'
    ];

    public $timestamps = false;
}
