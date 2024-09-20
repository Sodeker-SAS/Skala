<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class area_troquelado_producciones extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'idRadicado', 'tipoOperacion', 'idResponsable', 'fechaEjecucion'
    ];

    public $timestamps = false;
}
