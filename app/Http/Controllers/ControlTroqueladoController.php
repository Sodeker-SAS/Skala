<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControlTroqueladoController extends Controller
{
    public function index()
    {
        return view('control_troquelado.index');
    }
}
