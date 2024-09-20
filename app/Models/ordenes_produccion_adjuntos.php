<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_adjuntos extends Model
{
    use HasFactory; 

    protected $fillable = [
        'id_orden_produccion', 
        'nombre',
        'url', 
        'extension', 
        'tamanomb', 
        'fecha_crea', 
        'fecha_modifica'
    ];
    public $timestamps = false;
}
