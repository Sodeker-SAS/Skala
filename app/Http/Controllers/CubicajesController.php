<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CubicajesController extends Controller
{
    public function calcularVolumenCaja($longitud, $anchura, $altura) {
        // Verificar que las dimensiones sean números positivos
        if ($longitud <= 0 || $anchura <= 0 || $altura <= 0) {
            throw new InvalidArgumentException("Las dimensiones deben ser números positivos");
        }
    
        // Calcular el volumen de la caja: Volumen = longitud x anchura x altura
        $volumen = $longitud * $anchura * $altura;
    
        return $volumen;
    }

    public function calcularVolumenContendor($longitud, $anchura, $altura) {
        // Verificar que las dimensiones sean números positivos
        if ($longitud <= 0 || $anchura <= 0 || $altura <= 0) {
            throw new InvalidArgumentException("Las dimensiones deben ser números positivos");
        }
    
        // Calcular el volumen de la caja: Volumen = longitud x anchura x altura
        $volumen = $longitud * $anchura * $altura;
    
        return $volumen;
    }

    public function cubicarCajas($volumenContenedor, $volumenCaja) {
        // Verificar que los volúmenes sean números positivos
        if ($volumenContenedor <= 0 || $volumenCaja <= 0) {
            throw new InvalidArgumentException("Los volúmenes deben ser números positivos");
        }
    
        // Calcular cuántas cajas caben en el contenedor
        $cantidadCajas = floor($volumenContenedor / $volumenCaja);
    
        return $cantidadCajas;
    }


}
