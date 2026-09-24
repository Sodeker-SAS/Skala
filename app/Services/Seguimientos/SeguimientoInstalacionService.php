<?php

namespace App\Services\Seguimientos;

use App\Models\chats_seguimientos;
use App\Models\chats_seguimientos_adjuntos;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Registro de seguimientos de instalación de una obra o de una remisión.
 *
 * Se guardan en la misma tabla que los seguimientos de la web
 * (chats_seguimientos) y con los mismos tipos (comentario, compromiso, tareas);
 * lo que cambia es el módulo, que además dice a qué apunta idRegistro:
 * `instalacion_obra` al contrato e `instalacion_remision` a la remisión. Como los
 * listados de la web filtran por módulo, ninguna vista los muestra por ahora.
 *
 * A diferencia de GuardarSeguimientoChats no avisa a nadie (ni correo ni
 * pusher).
 */
class SeguimientoInstalacionService
{
    public const ORIGEN_OBRA = 'obra';

    public const ORIGEN_REMISION = 'remision';

    /** Origen publicado en la API → módulo con el que se guarda. */
    public const MODULOS = [
        self::ORIGEN_OBRA => 'instalacion_obra',
        self::ORIGEN_REMISION => 'instalacion_remision',
    ];

    /** 1 comentario, 2 compromiso, 3 tareas: los mismos de la web. */
    public const TIPOS = [1, 2, 3];

    public const TIPO_COMPROMISO = 2;

    public const TIPO_TAREAS = 3;

    /** Ninguna obra o remisión tiene ese código. */
    public const ERROR_NO_EXISTE = 'no_existe';

    /** Más de una obra o remisión comparte ese código (hay casos heredados). */
    public const ERROR_AMBIGUO = 'ambiguo';

    /** Ningún usuario tiene la identificación del responsable. */
    public const ERROR_RESPONSABLE_NO_EXISTE = 'responsable_no_existe';

    /** Más de un usuario comparte la identificación del responsable. */
    public const ERROR_RESPONSABLE_AMBIGUO = 'responsable_ambiguo';

    /** Carpeta de los adjuntos, la misma que usan los seguimientos de la web. */
    private const CARPETA_ADJUNTOS = 'documentos/seguimientos';

    /**
     * @param  array{codigo_obra:?string,codigo_remision:?string,tipo_seguimiento:int,descripcion:string,identificacion_responsable:?string,tareas:string[]}  $datos
     * @param  array<int,array{nombre:?string,imagen:ImagenBase64}>  $adjuntos  ya decodificados y validados
     * @return array<string,mixed>|string
     */
    public function registrar(array $datos, array $adjuntos, ?int $idUsuario, string $urlBase): array|string
    {
        $registro = $datos['codigo_remision'] !== null
            ? $this->buscarRemision($datos['codigo_remision'])
            : $this->buscarObra($datos['codigo_obra']);

        if (is_string($registro)) {
            return $registro;
        }

        // La identificación tampoco es única en users; mismo criterio que el código.
        $idResponsable = null;

        if ($datos['identificacion_responsable'] !== null) {
            $idsResponsable = DB::table('users')->where('identificacion', $datos['identificacion_responsable'])->limit(2)->pluck('id');

            if ($idsResponsable->isEmpty()) {
                return self::ERROR_RESPONSABLE_NO_EXISTE;
            }

            if ($idsResponsable->count() > 1) {
                return self::ERROR_RESPONSABLE_AMBIGUO;
            }

            $idResponsable = (int) $idsResponsable->first();
        }

        // Mismo formato que arma la web: [{descripcion, estado}], estado 0 = pendiente.
        $tareas = $datos['tipo_seguimiento'] === self::TIPO_TAREAS
            ? array_map(fn (string $tarea) => ['descripcion' => $tarea, 'estado' => 0], $datos['tareas'])
            : null;

        $rutasGuardadas = [];

        try {
            return DB::transaction(function () use ($datos, $registro, $idResponsable, $tareas, $adjuntos, $idUsuario, $urlBase, &$rutasGuardadas) {
                $seguimiento = chats_seguimientos::create([
                    'descripcion' => $datos['descripcion'],
                    'tareas_seguimiento' => $tareas === null ? null : json_encode($tareas),
                    'idResponsable' => $idResponsable,
                    'idUsuarioCrea' => $idUsuario,
                    'fechaCrea' => now()->toDateString(),
                    'tipoSeguimiento' => $datos['tipo_seguimiento'],
                    'idRegistro' => $registro['id_registro'],
                    'paraCliente' => 0,
                    'respondio' => 0,
                    'modulo' => self::MODULOS[$registro['origen']],
                ]);

                $datosAdjuntos = [];

                foreach ($adjuntos as $posicion => $adjuntoRecibido) {
                    $imagen = $adjuntoRecibido['imagen'];
                    $nombre = $this->nombreLimpio($adjuntoRecibido['nombre'], $posicion);
                    // La extensión sale del tipo real de la imagen, no del nombre enviado.
                    $extension = $imagen->extension();
                    $nombreGuardado = str_replace(' ', '_', $nombre).'-'.rand().'_'.time().'.'.$extension;
                    $ruta = self::CARPETA_ADJUNTOS.'/'.$nombreGuardado;

                    Storage::put($ruta, $imagen->binario);
                    $rutasGuardadas[] = $ruta;

                    $adjunto = chats_seguimientos_adjuntos::create([
                        'nombre' => $nombre,
                        'url' => $urlBase.'/storage/'.$ruta,
                        'extension' => $extension,
                        'tamanomb' => round(strlen($imagen->binario) / 1048576, 2),
                        'idSeguimiento' => $seguimiento->id,
                    ]);

                    $datosAdjuntos[] = [
                        'codigo' => $adjunto->id,
                        'nombre' => $adjunto->nombre,
                        'url' => $adjunto->url,
                        'extension' => $adjunto->extension,
                        'tipo_mime' => $imagen->tipoMime,
                        'tamano_mb' => (float) $adjunto->tamanomb,
                        'contenido' => ImagenBase64::comoDataUri($imagen->binario, $imagen->tipoMime),
                    ];
                }

                return [
                    'codigo' => $seguimiento->id,
                    'origen' => $registro['origen'],
                    'codigo_obra' => $registro['codigo_obra'],
                    'id_contrato' => $registro['id_contrato'],
                    'codigo_remision' => $registro['codigo_remision'],
                    'tipo_seguimiento' => $datos['tipo_seguimiento'],
                    'descripcion' => $datos['descripcion'],
                    'identificacion_responsable' => $datos['identificacion_responsable'],
                    'id_responsable' => $idResponsable,
                    'tareas' => $tareas,
                    'fecha_crea' => $seguimiento->fechaCrea,
                    'id_usuario_crea' => $idUsuario,
                    'adjuntos' => $datosAdjuntos,
                ];
            });
        } catch (\Throwable $error) {
            // La transacción deshace las filas pero no los archivos ya escritos.
            foreach ($rutasGuardadas as $ruta) {
                Storage::delete($ruta);
            }

            throw $error;
        }
    }

    /**
     * Obra por su código (el consecutivo del contrato), que no es único en la
     * base: si coincide con varios contratos no se elige uno a ciegas.
     *
     * @return array<string,mixed>|string
     */
    private function buscarObra(string $codigoObra): array|string
    {
        $contratos = DB::table('contratos')->where('consecutivo', $codigoObra)->limit(2)->pluck('id');

        if ($contratos->isEmpty()) {
            return self::ERROR_NO_EXISTE;
        }

        if ($contratos->count() > 1) {
            return self::ERROR_AMBIGUO;
        }

        return [
            'origen' => self::ORIGEN_OBRA,
            'id_registro' => (int) $contratos->first(),
            'id_contrato' => (int) $contratos->first(),
            'codigo_obra' => $codigoObra,
            'codigo_remision' => null,
        ];
    }

    /**
     * Remisión por su código (remisiones.codigo). Se devuelve también su obra,
     * a la que se llega por remisión → radicado → contrato.
     *
     * @return array<string,mixed>|string
     */
    private function buscarRemision(string $codigoRemision): array|string
    {
        $remisiones = DB::table('remisiones as RM')
            ->leftJoin('radicaciones as RD', 'RD.id', '=', 'RM.id_radicado')
            ->leftJoin('contratos as CT', 'CT.id', '=', 'RD.idContrato')
            ->where('RM.codigo', $codigoRemision)
            ->select(['RM.id', 'CT.id as id_contrato', 'CT.consecutivo as codigo_obra'])
            ->limit(2)
            ->get();

        if ($remisiones->isEmpty()) {
            return self::ERROR_NO_EXISTE;
        }

        if ($remisiones->count() > 1) {
            return self::ERROR_AMBIGUO;
        }

        $remision = $remisiones->first();

        return [
            'origen' => self::ORIGEN_REMISION,
            'id_registro' => (int) $remision->id,
            'id_contrato' => $remision->id_contrato !== null ? (int) $remision->id_contrato : null,
            'codigo_obra' => $remision->codigo_obra,
            'codigo_remision' => $codigoRemision,
        ];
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
