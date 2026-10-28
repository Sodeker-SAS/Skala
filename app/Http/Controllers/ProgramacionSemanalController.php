<?php

namespace App\Http\Controllers;

class ProgramacionSemanalController extends Controller
{
    // Entrada del módulo: cumplimiento de la programación por semana
    public function cumplimiento()
    {
        return view('programacion_semanal.cumplimiento');
    }

    public function index()
    {
        return view('programacion_semanal.index');
    }
}
