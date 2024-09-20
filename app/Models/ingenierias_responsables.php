<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ingenierias_responsables extends Model
{
    use HasFactory;

    protected $fillable = [        
        'idRadicado',
        'idResponsable',
        'idUsuarioCrea',
        'fechaCrea'           
    ];
    public $timestamps = false;


}
