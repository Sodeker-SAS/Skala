<?php

namespace App\Services\Piezas;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Lo que Instalación reporta de una pieza: si se recibió en obra y cuánto
 * lleva instalado.
 *
 * La pieza se identifica por el código de la orden de producción y su número
 * dentro de ella, y se escribe en la fila de ordenes_produccion_piezas de esa
 * pareja. La fila nace con el primer reporte.
 *
 * Los valores se reescriben (solo queda el último), y cada cambio deja una
 * entrada en `historial` con quién, cuándo y qué cambió. Las fechas son las del
 * servidor.
 */
class InstalacionPiezaService
{
    /** Ninguna orden de producción tiene ese código. */
    public const ERROR_ORDEN_NO_EXISTE = 'orden_no_existe';

    /** El código de orden no es único en la base: no se sabe a cuál escribir. */
    public const ERROR_ORDEN_AMBIGUA = 'orden_ambigua';

    /** La orden no tiene ninguna etiqueta con ese número de pieza. */
    public const ERROR_PIEZA_NO_EXISTE = 'pieza_no_existe';

    /** Ninguna etiqueta de la pieza está en una remisión en un estado válido. */
    public const ERROR_NO_REMITIDA = 'no_remitida';

    /** La pieza no está marcada como recibida en obra. */
    public const ERROR_NO_RECIBIDA = 'no_recibida';

    /**
     * Los pasos de instalación, en orden. Cada uno vale 20 %: los cinco son la
     * pieza instalada. Son los códigos que la app guarda en proceso_instalacion.
     */
    public const PASOS_INSTALACION = ['anclaje', 'aluminio', 'vidrio', 'sellos', 'finalizado'];

    /**
     * Estados de remisión en los que la pieza ya puede reportarse en obra.
     * Más amplio que en novedades (2, 4, 5): aquí también cuenta 1, En Proceso.
     */
    public const ESTADOS_REMISION_VALIDOS = [1, 2, 4, 5];

    public const RECIBE_OBRA_NO = 0;

    public const RECIBE_OBRA_SI = 1;

    public const INSTALACION_PENDIENTE = 0;

    public const INSTALACION_EN_PROCESO = 1;

    public const INSTALACION_INSTALADA = 2;

    /** Mensajes de los errores de orden y pieza, para los 422 del lote. */
    private const MENSAJES = [
        self::ERROR_ORDEN_NO_EXISTE => 'No existe una orden de producción con ese código.',
        self::ERROR_ORDEN_AMBIGUA => 'Hay más de una orden de producción con ese código.',
        self::ERROR_PIEZA_NO_EXISTE => 'La orden de producción no tiene la pieza %d.',
        self::ERROR_NO_REMITIDA => 'La pieza %d no está en ninguna remisión en proceso o despachada.',
        self::ERROR_NO_RECIBIDA => 'La pieza %d no está recibida en obra.',
    ];

    /** @var array<int,?string> */
    private array $nombresUsuario = [];

    /**
     * Guarda el porcentaje y el estado de instalación de una pieza y, si llegan,
     * sus procesos.
     *
     * Los procesos se reemplazan completos: la lista enviada es la que queda,
     * así un proceso marcado por error se quita reenviándola sin él. Con null
     * —la app no los envió— no se tocan.
     *
     * @param  string[]|null  $procesos
     * @return array<string,mixed>|string  lo guardado, o una constante ERROR_*
     */
    public function registrarInstalacion(
        string $ordenProduccion,
        int $numeroPieza,
        float $porcentaje,
        int $estado,
        ?array $procesos,
        ?int $idUsuario,
    ): array|string {
        return DB::transaction(function () use ($ordenProduccion, $numeroPieza, $porcentaje, $estado, $procesos, $idUsuario) {
            $idOrden = $this->buscarOrden($ordenProduccion);

            if (is_string($idOrden)) {
                return $idOrden;
            }

            if ($error = $this->erroresDePiezas($idOrden, [$numeroPieza])[$numeroPieza] ?? null) {
                return $error;
            }

            $pieza = $this->escribir($idOrden, $numeroPieza, 'instalacion', [
                'porcentaje_instalacion' => $porcentaje,
                'estado_instalacion' => $estado,
            ], 'fecha_instalacion', 'id_usuario_instalacion', $idUsuario, now(), $procesos);

            return [
                'orden_produccion' => $ordenProduccion,
                'pieza' => (int) $pieza->pieza,
                'porcentaje_instalacion' => (float) $pieza->porcentaje_instalacion,
                'estado_instalacion' => (int) $pieza->estado_instalacion,
                'fecha_instalacion' => $this->comoIso8601($pieza->fecha_instalacion),
                'proceso_instalacion' => self::procesosDe($pieza->proceso_instalacion),
            ];
        });
    }

    /**
     * Guarda si se recibieron en obra una o varias piezas de una o varias
     * órdenes.
     *
     * Es todo o nada, como la recepción de remisiones: en obra la conexión se
     * cae, y guardar la mitad de un lote deja a la app sin saber qué alcanzó a
     * registrar. Si algo falla no se escribe nada y los errores vuelven con la
     * posición exacta del elemento, para que el controlador responda un 422.
     *
     * @param  array<int,array{orden_produccion:string,piezas:int[],estado_recibe_obra:int}>  $ordenes
     * @return array{piezas:array<int,array<string,mixed>>,errores:array<string,string[]>}
     */
    public function registrarRecepcionObra(array $ordenes, ?int $idUsuario): array
    {
        return DB::transaction(function () use ($ordenes, $idUsuario) {
            $errores = [];
            $validas = [];

            foreach ($ordenes as $i => $orden) {
                $idOrden = $this->buscarOrden($orden['orden_produccion']);

                if (is_string($idOrden)) {
                    $errores["ordenes.$i.orden_produccion"] = [self::MENSAJES[$idOrden]];

                    continue;
                }

                $erroresPiezas = $this->erroresDePiezas($idOrden, $orden['piezas']);

                foreach ($orden['piezas'] as $j => $numeroPieza) {
                    if (isset($erroresPiezas[$numeroPieza])) {
                        $errores["ordenes.$i.piezas.$j"] = [sprintf(self::MENSAJES[$erroresPiezas[$numeroPieza]], $numeroPieza)];
                    }
                }

                $validas[] = [$idOrden, $orden];
            }

            if ($errores !== []) {
                return ['piezas' => [], 'errores' => $errores];
            }

            $fecha = now();
            $guardadas = [];

            foreach ($validas as [$idOrden, $orden]) {
                foreach ($orden['piezas'] as $numeroPieza) {
                    $pieza = $this->escribir($idOrden, $numeroPieza, 'recibe_obra', [
                        'estado_recibe_obra' => $orden['estado_recibe_obra'],
                    ], 'fecha_recibe_obra', 'id_usuario_recibe_obra', $idUsuario, $fecha);

                    $guardadas[] = [
                        'orden_produccion' => $orden['orden_produccion'],
                        'pieza' => (int) $pieza->pieza,
                        'estado_recibe_obra' => (int) $pieza->estado_recibe_obra,
                        'fecha_recibe_obra' => $this->comoIso8601($pieza->fecha_recibe_obra),
                    ];
                }
            }

            return ['piezas' => $guardadas, 'errores' => []];
        });
    }

    /**
     * Suma pasos de instalación a varias piezas a la vez (instalación masiva).
     *
     * Los pasos se agregan a los que la pieza ya tenía y nunca se quitan. El
     * porcentaje sale de los pasos (20 % cada uno) y no baja nunca: una pieza
     * que traía 40 % sin pasos guardados sigue en 40 % aunque se le sume uno
     * solo. El estado sale del porcentaje: 100 % instalada, más de 0 en
     * proceso.
     *
     * Todo o nada, como la recepción en obra: cada pieza debe existir, estar
     * remitida y recibida en obra. Si alguna falla no se escribe nada y los
     * errores vuelven con la posición del elemento.
     *
     * @param  array<int,array{orden_produccion:string,pieza:int}>  $piezas
     * @param  string[]  $pasos  códigos de PASOS_INSTALACION
     * @return array{piezas:array<int,array<string,mixed>>,errores:array<string,string[]>}
     */
    public function registrarInstalacionLote(array $piezas, array $pasos, ?int $idUsuario): array
    {
        return DB::transaction(function () use ($piezas, $pasos, $idUsuario) {
            $errores = [];
            $validas = [];
            $porOrden = [];

            foreach ($piezas as $i => $pieza) {
                $porOrden[$pieza['orden_produccion']][$i] = $pieza['pieza'];
            }

            foreach ($porOrden as $codigo => $numeros) {
                $idOrden = $this->buscarOrden((string) $codigo);

                if (is_string($idOrden)) {
                    foreach (array_keys($numeros) as $i) {
                        $errores["piezas.$i.orden_produccion"] = [self::MENSAJES[$idOrden]];
                    }

                    continue;
                }

                $erroresPiezas = $this->erroresDePiezas($idOrden, array_values($numeros));
                $recibidas = DB::table('ordenes_produccion_piezas')
                    ->where('id_orden_produccion', $idOrden)
                    ->whereIn('pieza', array_values($numeros))
                    ->where('estado_recibe_obra', self::RECIBE_OBRA_SI)
                    ->pluck('pieza')
                    ->map(fn ($numero) => (int) $numero)
                    ->all();

                foreach ($numeros as $i => $numero) {
                    $error = $erroresPiezas[$numero]
                        ?? (in_array($numero, $recibidas, true) ? null : self::ERROR_NO_RECIBIDA);

                    if ($error !== null) {
                        $errores["piezas.$i.pieza"] = [sprintf(self::MENSAJES[$error], $numero)];
                    } else {
                        $validas[$i] = [$idOrden, (string) $codigo, $numero];
                    }
                }
            }

            if ($errores !== []) {
                ksort($errores);

                return ['piezas' => [], 'errores' => $errores];
            }

            ksort($validas);
            $fecha = now();
            $guardadas = [];

            foreach ($validas as [$idOrden, $codigo, $numero]) {
                $actual = $this->piezaBloqueada($idOrden, $numero, $idUsuario, $fecha);
                $anteriores = self::procesosDe($actual->proceso_instalacion);
                $procesos = self::unirPasos($anteriores, $pasos);
                $porcentaje = max(
                    (float) ($actual->porcentaje_instalacion ?? 0),
                    (float) min(100, 20 * count(array_intersect(self::PASOS_INSTALACION, $procesos)))
                );

                $fila = $this->escribir($idOrden, $numero, 'instalacion', [
                    'porcentaje_instalacion' => $porcentaje,
                    'estado_instalacion' => self::estadoLeido(null, $porcentaje),
                ], 'fecha_instalacion', 'id_usuario_instalacion', $idUsuario, $fecha, $procesos);

                $guardadas[] = [
                    'orden_produccion' => $codigo,
                    'pieza' => (int) $fila->pieza,
                    'porcentaje_instalacion' => (float) $fila->porcentaje_instalacion,
                    'estado_instalacion' => (int) $fila->estado_instalacion,
                    'fecha_instalacion' => $this->comoIso8601($fila->fecha_instalacion),
                    'proceso_instalacion' => self::procesosDe($fila->proceso_instalacion),
                    'pasos_agregados' => array_values(array_diff($procesos, $anteriores)),
                ];
            }

            return ['piezas' => $guardadas, 'errores' => []];
        });
    }

    /**
     * Los procesos que ya tenía la pieza más los nuevos, sin repetir: primero
     * los pasos conocidos en su orden y después cualquier otro que hubiera.
     *
     * @param  string[]  $anteriores
     * @param  string[]  $nuevos
     * @return string[]
     */
    private static function unirPasos(array $anteriores, array $nuevos): array
    {
        $todos = array_values(array_unique(array_merge($anteriores, $nuevos)));
        $conocidos = array_values(array_intersect(self::PASOS_INSTALACION, $todos));

        return array_merge($conocidos, array_values(array_diff($todos, self::PASOS_INSTALACION)));
    }

    /**
     * El id de la orden con ese código, o el error si no hay exactamente una.
     * Igual que en novedades: el código de orden no es único en la base, y con
     * dos coincidencias no se adivina a cuál escribir.
     */
    private function buscarOrden(string $ordenProduccion): int|string
    {
        $ordenes = DB::table('ordenes_produccion_radicados')
            ->where('orden_produccion', $ordenProduccion)
            ->limit(2)
            ->pluck('id');

        if ($ordenes->isEmpty()) {
            return self::ERROR_ORDEN_NO_EXISTE;
        }

        if ($ordenes->count() > 1) {
            return self::ERROR_ORDEN_AMBIGUA;
        }

        return (int) $ordenes->first();
    }

    /**
     * El error de cada pieza que no se puede reportar, indexado por su número.
     *
     * Una pieza existe si la orden tiene alguna etiqueta con ese número, y se
     * puede reportar si alguna de esas etiquetas está en una remisión en estado
     * válido. Dos consultas por orden, no por pieza, para que un lote grande no
     * multiplique las idas a la base.
     *
     * @param  int[]  $piezas
     * @return array<int,string>
     */
    private function erroresDePiezas(int $idOrden, array $piezas): array
    {
        $existentes = DB::table('ordenes_produccion_detalles')
            ->where('id_orden_produccion', $idOrden)
            ->whereIn('pieza', $piezas)
            ->distinct()
            ->pluck('pieza')
            ->map(fn ($pieza) => (int) $pieza)
            ->all();

        $remitidas = DB::table('ordenes_produccion_detalles AS OPD')
            ->join('remisiones_lines AS RL', 'RL.id_orden_produccion_detalle', '=', 'OPD.id')
            ->join('remisiones AS R', 'R.id', '=', 'RL.id_remision')
            ->where('OPD.id_orden_produccion', $idOrden)
            ->whereIn('OPD.pieza', $piezas)
            ->whereIn('R.estado', self::ESTADOS_REMISION_VALIDOS)
            ->distinct()
            ->pluck('OPD.pieza')
            ->map(fn ($pieza) => (int) $pieza)
            ->all();

        $errores = [];

        foreach ($piezas as $numeroPieza) {
            if (! in_array($numeroPieza, $existentes, true)) {
                $errores[$numeroPieza] = self::ERROR_PIEZA_NO_EXISTE;
            } elseif (! in_array($numeroPieza, $remitidas, true)) {
                $errores[$numeroPieza] = self::ERROR_NO_REMITIDA;
            }
        }

        return $errores;
    }

    /**
     * Escribe en la pieza solo lo que cambió y lo anota en el historial.
     * Devuelve la fila como quedó.
     *
     * @param  array<string,int|float|string>  $valores
     * @param  string[]|null  $procesos  la lista que reemplaza a la guardada; null no la toca
     */
    private function escribir(
        int $idOrden,
        int $numeroPieza,
        string $accion,
        array $valores,
        string $columnaFecha,
        string $columnaUsuario,
        ?int $idUsuario,
        Carbon $fecha,
        ?array $procesos = null,
    ): object {
        $pieza = $this->piezaBloqueada($idOrden, $numeroPieza, $idUsuario, $fecha);
        $cambios = $this->cambios($pieza, $valores);

        if ($procesos !== null) {
            $anteriores = self::procesosDe($pieza->proceso_instalacion);

            // Se comparan como conjunto: la misma lista en otro orden no es un
            // cambio y no ensucia el historial.
            if (! self::mismosProcesos($anteriores, $procesos)) {
                $cambios['proceso_instalacion'] = ['anterior' => $anteriores, 'nuevo' => $procesos];
                $valores['proceso_instalacion'] = json_encode($procesos, JSON_UNESCAPED_UNICODE);
            }
        }

        // Reenviar lo mismo no toca la fila: ni fecha ni historial, que así
        // solo registra cambios reales.
        if ($cambios === []) {
            return $pieza;
        }

        $historial = json_decode((string) ($pieza->historial ?? ''), true) ?: [];
        $historial[] = [
            'fecha' => $fecha->toIso8601String(),
            'id_usuario' => $idUsuario,
            'usuario' => $this->nombreUsuario($idUsuario),
            'accion' => $accion,
            'cambios' => $cambios,
        ];

        DB::table('ordenes_produccion_piezas')
            ->where('id', $pieza->id)
            ->update($valores + [
                $columnaFecha => $fecha,
                $columnaUsuario => $idUsuario,
                'historial' => json_encode($historial, JSON_UNESCAPED_UNICODE),
                'id_usuario_modifica' => $idUsuario,
                'updated_at' => $fecha,
            ]);

        return DB::table('ordenes_produccion_piezas')->where('id', $pieza->id)->first();
    }

    /**
     * La fila de la pieza, creándola si es su primer reporte, y bloqueada hasta
     * el final de la transacción. El insertOrIgnore se apoya en el único
     * (id_orden_produccion, pieza): si dos reportes llegan a la vez, solo uno
     * la crea y el otro espera el bloqueo.
     */
    private function piezaBloqueada(int $idOrden, int $numeroPieza, ?int $idUsuario, Carbon $fecha): object
    {
        DB::table('ordenes_produccion_piezas')->insertOrIgnore([
            'id_orden_produccion' => $idOrden,
            'pieza' => $numeroPieza,
            'id_usuario_crea' => $idUsuario,
            'id_usuario_modifica' => $idUsuario,
            'created_at' => $fecha,
            'updated_at' => $fecha,
        ]);

        return DB::table('ordenes_produccion_piezas')
            ->where('id_orden_produccion', $idOrden)
            ->where('pieza', $numeroPieza)
            ->lockForUpdate()
            ->first();
    }

    /**
     * Los campos cuyo valor cambia, con el anterior y el nuevo.
     *
     * Se compara como número: la base devuelve «45.50» o «1» como texto según
     * el driver, y eso no es un cambio.
     *
     * @param  array<string,int|float>  $valores
     * @return array<string,array{anterior:int|float|null,nuevo:int|float}>
     */
    private function cambios(object $pieza, array $valores): array
    {
        $cambios = [];

        foreach ($valores as $campo => $nuevo) {
            $anterior = $pieza->{$campo};
            $anterior = $anterior === null ? null : (is_float($nuevo) ? (float) $anterior : (int) $anterior);

            if ($anterior !== $nuevo) {
                $cambios[$campo] = ['anterior' => $anterior, 'nuevo' => $nuevo];
            }
        }

        return $cambios;
    }

    /**
     * El estado de instalación como debe leerse: 0 pendiente, 1 en proceso,
     * 2 instalada.
     *
     * Versiones anteriores de la app guardaban 1 al llegar al 100 % y 0 con
     * avance parcial, así que el porcentaje desempata mientras esas filas
     * existan: 100 % es instalada y cualquier avance es en proceso, diga lo
     * que diga la columna.
     */
    public static function estadoLeido(?int $estado, ?float $porcentaje): int
    {
        $porcentaje = (float) ($porcentaje ?? 0);

        if ($estado === self::INSTALACION_INSTALADA || $porcentaje >= 100) {
            return self::INSTALACION_INSTALADA;
        }

        if ($estado === self::INSTALACION_EN_PROCESO || $porcentaje > 0) {
            return self::INSTALACION_EN_PROCESO;
        }

        return self::INSTALACION_PENDIENTE;
    }

    /**
     * La lista de procesos guardada en la pieza. Nula o ilegible es vacía.
     *
     * @return string[]
     */
    public static function procesosDe(?string $json): array
    {
        $procesos = json_decode((string) $json, true);

        return is_array($procesos) ? array_values($procesos) : [];
    }

    /**
     * @param  string[]  $a
     * @param  string[]  $b
     */
    private static function mismosProcesos(array $a, array $b): bool
    {
        sort($a);
        sort($b);

        return $a === $b;
    }

    /** Se busca una vez por usuario aunque un lote escriba muchas piezas. */
    private function nombreUsuario(?int $idUsuario): ?string
    {
        if ($idUsuario === null) {
            return null;
        }

        if (! array_key_exists($idUsuario, $this->nombresUsuario)) {
            $this->nombresUsuario[$idUsuario] = DB::table('users')->where('id', $idUsuario)->value('name');
        }

        return $this->nombresUsuario[$idUsuario];
    }

    private function comoIso8601(?string $fecha): ?string
    {
        return $fecha === null ? null : Carbon::parse($fecha)->toIso8601String();
    }
}
