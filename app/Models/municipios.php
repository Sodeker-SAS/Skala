<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class municipios extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_dian',
        'municipio',
        'estado',
        'departamento_id'
    ];
}
