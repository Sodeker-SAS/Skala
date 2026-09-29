<?php

namespace App\Services\Novedades;

use App\Models\ordenes_produccion_radicados_novedades;
use App\Models\ordenes_produccion_radicados_novedades_adjuntos;
use App\Services\Adjuntos\AlmacenImagenes;
use App\Services\Adjuntos\ImagenBase64;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Registro y cierre de novedades de instalación (proceso 8) sobre órdenes de
 * producción.
 *
 * Instalación trabaja sobre lo que ya salió de planta: solo se reportan piezas
 * que están en alguna remisión despachada, en tránsito o recibida en obra. Una
 * novedad sin piezas es de toda la orden, y entonces basta con que alguna
 * etiqueta de la orden esté en una de esas remisiones. Se guardan en la misma tabla que las novedades de la web
 * (ordenes_produccion_radicados_novedades), así que se ven desde las demás
 * áreas; a diferencia de la web, las fechas son las que envía quien reporta.
 */
class NovedadInstalacionService
{
    /** Ninguna orden de producción tiene ese código. */
    public const ERROR_ORDEN_NO_EXISTE = 'orden_no_existe';

    /** Más de una orden comparte el código. */
    public const ERROR_ORDEN_AMBIGUA = 'orden_ambigua';

    /** La novedad no existe o no es de instalación. */
    public const ERROR_NOVEDAD_NO_EXISTE = 'novedad_no_existe';

    /** La novedad ya está finalizada. */
    public const ERROR_YA_FINALIZADA = 'ya_finalizada';

    /** La fecha de cierre es anterior a la de la novedad. */
    public const ERROR_CIERRE_ANTERIOR = 'cierre_anterior';

    /**
     * Estados de remisión que cuentan: 2 Despachado, 4 En Tránsito y 5 Recibido
     * Obra. Borrador (0) y En Proceso (1) aún no salen de planta y Anulado (3)
     * no sale nunca.
     */
    private const REMISION_DESPACHADA = [2, 4, 5];

    private const CARPETA_ADJUNTOS = 'documentos/novedades';

    public function __construct(
        private readonly AlmacenImagenes $almacen,
        private readonly ConsultaNovedadesInstalacionService $consulta,
    ) {}

    /**
     * @param  array{orden_produccion:string,fecha:Carbon,descripcion:string,piezas:int[]}  $datos
     * @param  array<int,array{nombre:?string,imagen:ImagenBase64}>  $adjuntos  ya decodificados y validados
     * @return array<string,mixed>|string  la novedad, un error, o ['errores' => [campo => mensajes]] para un 422
     */
    public function registrar(array $datos, array $adjuntos, ?int $idUsuario, string $urlBase): array|string
    {
        $ordenes = DB::table('ordenes_produccion_radicados')
            ->where('orden_produccion', $datos['orden_produccion'])
            ->limit(2)
            ->pluck('id');

        if ($ordenes->isEmpty()) {
            return self::ERROR_ORDEN_NO_EXISTE;
        }

        if ($ordenes->count() > 1) {
            return self::ERROR_ORDEN_AMBIGUA;
        }

        $idOrden = (int) $ordenes->first();
        $piezas = $datos['piezas'];

        if ($errores = $this->erroresDePiezas($idOrden, $piezas)) {
            return ['errores' => $errores];
        }

        $rutasGuardadas = [];

        try {
            $idNovedad = DB::transaction(function () use ($datos, $idOrden, $piezas, $adjuntos, $idUsuario, $urlBase, &$rutasGuardadas) {
                $ahora = now();

                $novedad = new ordenes_produccion_radicados_novedades();
                $novedad->fecha = $datos['fecha']->format('Y-m-d H:i:s');
                $novedad->id_orden_produccion = $idOrden;
                $novedad->proceso = ordenes_produccion_radicados_novedades::PROCESO_INSTALACION;
                $novedad->descripcion = $datos['descripcion'];
                $novedad->piezas = json_encode($piezas);
                $novedad->estado = ordenes_produccion_radicados_novedades::ESTADO_PENDIENTE;
                $novedad->id_usuario_crea = $idUsuario;
                $novedad->created_at = $ahora;
                $novedad->updated_at = $ahora;
                $novedad->save();

                foreach ($adjuntos as $posicion => $adjunto) {
                    $archivo = $this->almacen->guardar($adjunto['imagen'], $adjunto['nombre'], $posicion, self::CARPETA_ADJUNTOS, $urlBase);
                    $rutasGuardadas[] = $archivo['ruta'];

                    ordenes_produccion_radicados_novedades_adjuntos::create([
                        'id_novedad' => $novedad->id,
                        'nombre' => $archivo['nombre'],
                        'url' => $archivo['url'],
                        'extension' => $archivo['extension'],
                        'tamanomb' => $archivo['tamano_mb'],
                        'id_usuario_crea' => $idUsuario,
                    ]);
                }

                return (int) $novedad->id;
            });
        } catch (\Throwable $error) {
            // La transacción deshace las filas pero no los archivos ya escritos.
            $this->almacen->borrar($rutasGuardadas);

            throw $error;
        }

        // La respuesta devuelve las imágenes que se acaban de guardar, en base64.
        $guardados = ordenes_produccion_radicados_novedades_adjuntos::where('id_novedad', $idNovedad)->orderBy('id')->get();

        return $this->consulta->buscar($idNovedad) + [
            'adjuntos' => $guardados->values()->map(fn ($adjunto, $posicion) => $this->consulta->transformarAdjunto($adjunto) + [
                'tipo_mime' => $adjuntos[$posicion]['imagen']->tipoMime,
                'contenido' => ImagenBase64::comoDataUri($adjuntos[$posicion]['imagen']->binario, $adjuntos[$posicion]['imagen']->tipoMime),
            ])->all(),
        ];
    }

    /**
     * Cierra una novedad pendiente de instalación. El proceso de cierre es
     * siempre instalación; la fecha es la que envía quien la cierra.
     *
     * @return array<string,mixed>|string
     */
    public function finalizar(int $idNovedad, Carbon $fechaCierre, ?string $observacion, ?int $idUsuario): array|string
    {
        $novedad = ordenes_produccion_radicados_novedades::where('id', $idNovedad)
            ->where('proceso', ordenes_produccion_radicados_novedades::PROCESO_INSTALACION)
            ->first();

        if ($novedad === null) {
            return self::ERROR_NOVEDAD_NO_EXISTE;
        }

        if ((string) $novedad->estado !== ordenes_produccion_radicados_novedades::ESTADO_PENDIENTE) {
            return self::ERROR_YA_FINALIZADA;
        }

        if ($novedad->fecha !== null && $fechaCierre->lt(Carbon::parse($novedad->fecha))) {
            return self::ERROR_CIERRE_ANTERIOR;
        }

        $novedad->estado = ordenes_produccion_radicados_novedades::ESTADO_FINALIZADO;
        $novedad->fecha_cierre = $fechaCierre->format('Y-m-d H:i:s');
        $novedad->proceso_cierre = ordenes_produccion_radicados_novedades::PROCESO_INSTALACION;
        $novedad->observacion_cierre = $observacion;
        $novedad->id_usuario_modifica = $idUsuario;
        $novedad->updated_at = now();
        $novedad->save();

        return $this->consulta->buscar($idNovedad);
    }

    /**
     * Las piezas deben existir en las etiquetas de la orden y estar en alguna
     * remisión despachada. Sin piezas (toda la orden), basta con que alguna
     * etiqueta de la orden esté en una remisión despachada.
     *
     * @param  int[]  $piezas
     * @return array<string,string[]>
     */
    private function erroresDePiezas(int $idOrden, array $piezas): array
    {
        $enRemision = DB::table('ordenes_produccion_detalles AS OPD')
            ->join('remisiones_lines AS RL', 'RL.id_orden_produccion_detalle', '=', 'OPD.id')
            ->join('remisiones AS R', 'R.id', '=', 'RL.id_remision')
            ->where('OPD.id_orden_produccion', $idOrden)
            ->whereIn('R.estado', self::REMISION_DESPACHADA)
            ->distinct()
            ->pluck('OPD.pieza')
            ->map(fn ($pieza) => (int) $pieza)
            ->all();

        if ($piezas === []) {
            return $enRemision === []
                ? ['orden_produccion' => ['Ninguna etiqueta de la orden está en una remisión despachada: solo se reportan novedades de lo que ya salió de planta.']]
                : [];
        }

        $existentes = DB::table('ordenes_produccion_detalles')
            ->where('id_orden_produccion', $idOrden)
            ->distinct()
            ->pluck('pieza')
            ->map(fn ($pieza) => (int) $pieza)
            ->all();

        $errores = [];
        $inexistentes = array_values(array_diff($piezas, $existentes));
        $sinRemision = array_values(array_diff($piezas, $inexistentes, $enRemision));

        if ($inexistentes !== []) {
            $errores[] = sprintf('La orden no tiene la pieza %s.', implode(', ', $inexistentes));
        }

        if ($sinRemision !== []) {
            $errores[] = sprintf('La pieza %s no está en ninguna remisión despachada: solo se reportan novedades de lo que ya salió de planta.', implode(', ', $sinRemision));
        }

        return $errores === [] ? [] : ['piezas' => $errores];
    }
}
