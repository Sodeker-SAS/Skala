<?php

namespace App\Services\Seguimientos;

/**
 * Imagen recibida en base64 por la API.
 *
 * Acepta el base64 solo o con el prefijo `data:image/...;base64,`, como las
 * firmas de remisiones. El tipo se decide por el contenido decodificado y no
 * por el prefijo ni por el nombre: un PDF renombrado a .jpg no pasa.
 */
final class ImagenBase64
{
    /** 5 MB ya decodificada. */
    public const TAMANO_MAXIMO = 5 * 1024 * 1024;

    /** Tipo MIME admitido → extensión con la que se guarda. */
    public const TIPOS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public const ERROR_BASE64 = 'El contenido no es un base64 válido.';

    public const ERROR_TAMANO = 'La imagen no puede pesar más de 5 MB.';

    public const ERROR_TIPO = 'El contenido debe ser una imagen JPG, PNG o WebP.';

    private function __construct(
        public readonly string $binario,
        public readonly string $tipoMime,
    ) {}

    /**
     * Decodifica y valida. Devuelve la imagen o el mensaje de error.
     */
    public static function desde(string $contenido): self|string
    {
        $carga = trim($contenido);

        if (preg_match('#^data:[^;,]*;base64,(.*)$#s', $carga, $partes) === 1) {
            $carga = $partes[1];
        }

        // Se descarta antes de decodificar lo que ya por longitud supera el
        // tope: el base64 ocupa 4/3 de lo que representa.
        if (strlen($carga) > (int) ceil(self::TAMANO_MAXIMO / 3) * 4 + 4) {
            return self::ERROR_TAMANO;
        }

        // strict: un carácter fuera del alfabeto base64 rechaza la cadena en
        // vez de decodificarla a medias.
        $binario = $carga === '' ? false : base64_decode($carga, true);

        if ($binario === false || $binario === '') {
            return self::ERROR_BASE64;
        }

        if (strlen($binario) > self::TAMANO_MAXIMO) {
            return self::ERROR_TAMANO;
        }

        $tipoMime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($binario);

        if (! isset(self::TIPOS[$tipoMime])) {
            return self::ERROR_TIPO;
        }

        return new self($binario, $tipoMime);
    }

    public function extension(): string
    {
        return self::TIPOS[$this->tipoMime];
    }

    /** Contenido listo para devolver: base64 con su prefijo data URI. */
    public static function comoDataUri(string $binario, string $tipoMime): string
    {
        return 'data:'.$tipoMime.';base64,'.base64_encode($binario);
    }
}
