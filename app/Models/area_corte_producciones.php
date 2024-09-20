<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class area_corte_producciones extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'idRadicado',
        'fecha_inicio',
        'fecha_fin',
        'idResponsable'
    ];

    public $timestamps = false;
}
