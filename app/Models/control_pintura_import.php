<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class control_pintura_import extends Model
{
    use HasFactory;
    protected $table = 'control_pintura_import';
    protected $fillable = [
        'id',
        'fecha',
        'hora',
        'elaboro',
        'consecutivo',
        'id_usuario_crea',
        'created_at',
        'updated_at',
    ];

    public $timestamps = false;
}
