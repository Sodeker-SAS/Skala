<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cristales extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        // 'id_referencia_vidrio_panel',
        'descripcion',
        'id_unidad',
        'created_at',
        'updated_at'
    ];

    public $timestamps = false;
}
