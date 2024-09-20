<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class responsables_almacenes extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'id_user_accesorios',
        'id_user_perfiles',
        'id_user_vidrios',
        'id_user_paneles',
        'updated_at'
    ];

    public $timestamps = false;
}
