<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControlCalidadController extends Controller
{
    public function index()
    {
        // Aquí puedes agregar la lógica para mostrar la vista de control de calidad
        return view('control_calidad.index');
    }
}
