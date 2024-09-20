<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class maestras_referencias_contratos_vidrios extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'descripcion'
    ];
    public $timestamps = false;


}
