<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ordenes_produccion_instalacion extends Model
{
    use HasFactory;

    protected $table = 'ordenes_produccion_instalacion';

    protected $fillable = [
        'id_orden_produccion', 
        'fecha',
        'porcentage', 
        'estado',
        'multiple',
        'created_by', 
        'created_at', 
        'updated_by', 
        'updated_at'
    ];
}
