<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class productos_arketipos extends Model
{
    use HasFactory;

     protected $fillable = [
        'uuid',
        'descripcion',   
        'nombre',      
        'codigo', 
        'idUsuarioCrea',
        'fechaCrea',
        'valor',
        'decimales',   
        'categoria',
        'largo',
        'ancho',
        'alto',
        'fechaActualiza'      
    ];
    public $timestamps = false;

    
}
