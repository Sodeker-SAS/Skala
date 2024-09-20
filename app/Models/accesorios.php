<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class accesorios extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'codigo',
        'descripcion',
        'referencia',
        'id_serie',
        'id_categoria',
        'id_unidad',
        'precio_und',
        'created_at',
        'updated_at'
    ];

    public $timestamps = false;
}
