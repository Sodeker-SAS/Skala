<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vidrios_radicados extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'id_radicado',
        'id_item',
        'descripcion'
    ];

    public $timestamps = false;
}
