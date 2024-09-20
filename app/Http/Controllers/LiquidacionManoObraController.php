<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LiquidacionManoObraController extends Controller
{
    public function index()
    {
        return view('liquidacion_mano_obra.index');
    }
}
