<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class operarios extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'identificacion',
        'nombre',
        'rol',
        'estado',
    ];

    // public $timestamps = false;
}
