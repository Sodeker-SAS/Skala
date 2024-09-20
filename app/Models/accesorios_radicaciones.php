<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class accesorios_radicaciones extends Model
{
    use HasFactory;

    protected $fillable = [         
        'referencia',
        'fechaCrea',        
        'descripcion',
        'cantidad',      
        'observaciones',  
        'idRadicacion',
        'totalPlanos'  
    ];
    public $timestamps = false;


}
