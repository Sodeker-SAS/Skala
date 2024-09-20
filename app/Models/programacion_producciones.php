<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class programacion_producciones extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'idRadicado',
        'tipoProgramacion',
        'fecha'

    ];

    public $timestamps = false;
}
