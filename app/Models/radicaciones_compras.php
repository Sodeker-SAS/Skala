<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class radicaciones_compras extends Model
{
    use HasFactory;

    protected $fillable = [
        'idRadicacion',
        'has_accesorios',
        'has_perfiles',
        'has_vidrios',
        'has_paneles',
        'fha_accesorios',
        'fha_perfiles',
        'fha_vidrios',
        'fha_paneles',
        'fhg_accesorios',
        'fhg_perfiles',
        'fhg_vidrios',
        'fhg_paneles',
        'created_at',
        'updated_at'
    ];

    public $timestamps = false;
}
