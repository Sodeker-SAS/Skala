<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vidrios_cotizaciones_saps extends Model
{
    use HasFactory;
    protected $fillable = [      
        'descripcion',
        'is_referencia_vidrio'
    ];

    public $timestamps = false;
}
