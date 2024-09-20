<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class area_ensamble_materiales extends Model
{
    use HasFactory;

    protected $fillable = [
        'id','descripcion'
    ];

    public $timestamps = false;
}
