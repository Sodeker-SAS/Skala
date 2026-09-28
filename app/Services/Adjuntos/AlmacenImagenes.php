<?php

namespace App\Services\Adjuntos;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Guarda y lee las imágenes adjuntas que llegan por la API en base64.
 *
 * Se guardan como archivos normales en storage —como los adjuntos que se suben
 * desde la web— para que cualquier vista pueda mostrarlos por su url. En la base
 * solo queda la url; el base64 se vuelve a armar al leer el archivo.
 */
class AlmacenImagenes
{
    /**
     * Escribe la imagen en la carpeta y devuelve lo que se guarda en la fila del
     * adjunto. Quien llama debe borrar `ruta` si su transacción falla después.
     *
     * @return array{ruta:string,url:string,nombre:string,extension:string,tamano_mb:float}
     */
    public function guardar(ImagenBase64 $imagen, ?string $nombre, int $posicion, string $carpeta, string $urlBase): array
    {
        $nombre = $this->nombreLimpio($nombre, $posicion);
        // La extensión sale del tipo real de la imagen, no del nombre enviado.
        $extension = $imagen->extension();
        $ruta = $carpeta.'/'.str_replace(' ', '_', $nombre).'-'.rand().'_'.time().'.'.$extension;

        Storage::put($ruta, $imagen->binario);

        return [
            'ruta' => $ruta,
            'url' => $urlBase.'/storage/'.$ruta,
            'nombre' => $nombre,
            'extension' => $extension,
            'tamano_mb' => round(strlen($imagen->binario) / 1048576, 2),
        ];
    }

    /** @param  string[]  $rutas */
    public function borrar(array $rutas): void
    {
        foreach ($rutas as $ruta) {
            Storage::delete($ruta);
        }
    }

    /**
     * Lee el archivo de una url guardada y lo devuelve en base64. Si ya no está
     * en disco, tipo y contenido llegan en null en vez de fallar la respuesta.
     *
     * @return array{tipo_mime:?string,contenido:?string}
     */
    public function leer(?string $url): array
    {
        // La url guarda el host de quien la creó; en disco la ruta es lo que va
        // después de /storage/.
        $posicion = strpos((string) $url, '/storage/');
        $ruta = $posicion === false ? null : substr($url, $posicion + strlen('/storage/'));

        if ($ruta === null || ! Storage::exists($ruta)) {
            return ['tipo_mime' => null, 'contenido' => null];
        }

        $binario = Storage::get($ruta);
        $tipoMime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($binario);

        return ['tipo_mime' => $tipoMime, 'contenido' => ImagenBase64::comoDataUri($binario, $tipoMime)];
    }

    /**
     * Nombre sin extensión y sin tildes, como lo deja quitarAcentos en la web.
     * Si no se envía, se numera por su posición.
     */
    private function nombreLimpio(?string $nombre, int $posicion): string
    {
        $limpio = trim(Str::ascii(pathinfo((string) $nombre, PATHINFO_FILENAME)));

        return $limpio !== '' ? $limpio : 'imagen-'.($posicion + 1);
    }
}
