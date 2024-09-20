<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class area_silicona_producciones extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 
        'idRadicado', 
        'fechaInicio', 
        'fechaFin', 
        'tipoCintaVhb', 
        'tipoSilicona', 
        'idResponsable'
    ];

    public $timestamps = false;
}
