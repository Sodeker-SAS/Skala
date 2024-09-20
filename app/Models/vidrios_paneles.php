<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vidrios_paneles extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'tratamiento',
        'descripcion',
        'tipo',
        'created_at',
        'updated_at'
    ];

    public $timestamps = false;
}
