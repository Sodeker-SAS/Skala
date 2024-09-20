<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pruebas_chats_seguimientos extends Model
{
    use HasFactory; 

    protected $fillable = [
        'descripcion',
    ];
    // public $timestamps = false;
}
