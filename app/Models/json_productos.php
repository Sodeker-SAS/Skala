<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class json_productos extends Model
{
    use HasFactory;
    protected $fillable = [
        'json_data',             
    ];
    public $timestamps = false;
}
