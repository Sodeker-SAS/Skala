<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class globalController extends Controller
{
    public function quitarAcentos($texto) {
        $acentos = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'ñ' => 'n', 'Ñ' => 'N','#' => ''
        ];
        return strtr($texto, $acentos);
    }

    /**
     * Deja el nombre de un archivo en caracteres que las columnas latin1 de la base de datos
     * puedan guardar (los nombres de macOS traen espacios especiales como U+202F).
     */
    public function limpiarNombreArchivo($nombre) {
        // Espacios especiales (no-break, angosto, fino, ideografico...) -> espacio normal
        $nombre = preg_replace('/[\x{00A0}\x{2000}-\x{200B}\x{202F}\x{205F}\x{3000}]/u', ' ', $nombre);
        $nombre = $this->quitarAcentos($nombre);
        // Cualquier otro caracter fuera de ASCII imprimible no se puede guardar en latin1
        $nombre = preg_replace('/[^\x20-\x7E]/', '', $nombre);
        $nombre = trim(preg_replace('/\s+/', ' ', $nombre));
        return $nombre === '' ? 'archivo' : $nombre;
    }
}
