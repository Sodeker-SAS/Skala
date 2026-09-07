<?php

namespace App\Services\Remisiones;

use Illuminate\Support\Facades\DB;

/**
 * Conteo de lo que realmente llegó a obra, etiqueta por etiqueta.
 *
 * Es el paso siguiente a las firmas: una vez que bodega firmó el recibido, se
 * confirma cuánto llegó de cada etiqueta. La app lo hace de dos formas —leyendo
 * el QR de una etiqueta o recorriendo el listado de la remisión— y ambas usan
 * esta misma entrada: siempre una lista, aunque traiga un solo elemento.
 *
 * Va aparte de FirmaRemisionService porque es otro momento del flujo, con sus
 * propias reglas.
 */
class RecepcionRemisionService
{
    /** La remisión no existe. */
    public const ERROR_NO_EXISTE = 'no_existe';

    /** Todavía no la ha firmado quien la recibe en obra. */
    public const ERROR_SIN_RECIBIR = 'sin_recibir';

    /** Estado en el que la remisión admite conteo: ya firmada por bodega. */
    private const ESTADO_RECIBIDO_OBRA = 5;

    /**
     * Guarda la cantidad recibida de una o varias etiquetas de la remisión.
     *
     * Es todo o nada: en obra la conexión se cae, y guardar la mitad de un
     * conteo deja a alguien sin saber qué alcanzó a registrar. Reenviar una
     * etiqueta corrige su cantidad, porque contar es una operación que se repite.
     *
     * Devuelve el detalle de lo guardado, o una constante ERROR_* para que el
     * controlador elija el código HTTP; los errores por etiqueta van en
     * 'errores', que el controlador convierte en un 422 por campo.
     *
     * @param  array<int,array{codigo_producto:string,cantidad_recibida:int}>  $etiquetas
     * @return array{consecutivo:string,estado:int,etiquetas:array,errores:array}|string
     */
    public function registrar(string $consecutivo, array $etiquetas, ?int $idUsuario): array|string
    {
        return DB::transaction(function () use ($consecutivo, $etiquetas, $idUsuario) {
            $remision = DB::table('remisiones')
                ->where('codigo', $consecutivo)
                ->lockForUpdate()
                ->first();

            if ($remision === null) {
                return self::ERROR_NO_EXISTE;
            }

            if ((int) $remision->estado !== self::ESTADO_RECIBIDO_OBRA) {
                return self::ERROR_SIN_RECIBIR;
            }

            $lineas = $this->lineasPorCodigo((int) $remision->id);
            [$guardar, $errores] = $this->revisar($etiquetas, $lineas);

            if ($errores !== []) {
                return [
                    'consecutivo' => (string) $remision->codigo,
                    'estado' => (int) $remision->estado,
                    'etiquetas' => [],
                    'errores' => $errores,
                ];
            }

            $fecha = now();

            foreach ($guardar as $fila) {
                DB::table('remisiones_lines')
                    ->where('id', $fila['id_linea'])
                    ->update([
                        'cantidad_recibida' => $fila['cantidad_recibida'],
                        'fecha_recepcion' => $fecha,
                        'id_usuario_recibe' => $idUsuario,
                        'id_usuario_modifica' => $idUsuario,
                        'updated_at' => $fecha,
                    ]);
            }

            return [
                'consecutivo' => (string) $remision->codigo,
                'estado' => (int) $remision->estado,
                'etiquetas' => array_map(fn ($fila) => [
                    'codigo_producto' => $fila['codigo_producto'],
                    'cantidad_esperada' => $fila['cantidad_esperada'],
                    'cantidad_recibida' => $fila['cantidad_recibida'],
                    // Lo que faltó, en positivo: 0 si llegó completo. Recibir de
                    // más se rechaza antes, así que nunca es negativo.
                    'faltante' => $fila['cantidad_esperada'] - $fila['cantidad_recibida'],
                    'fecha_recepcion' => $fecha->toIso8601String(),
                ], $guardar),
                'errores' => [],
            ];
        });
    }

    /**
     * Etiquetas de la remisión indexadas por su código de producto.
     *
     * Se indexa por el código y no por el id de la línea porque es lo que manda
     * la app: el QR trae el código impreso, no el identificador interno.
     *
     * @return array<string,object>
     */
    private function lineasPorCodigo(int $idRemision): array
    {
        $lineas = DB::table('remisiones_lines AS RL')
            ->join('ordenes_produccion_detalles AS OPD', 'OPD.id', '=', 'RL.id_orden_produccion_detalle')
            ->where('RL.id_remision', $idRemision)
            ->select([
                'RL.id AS id_linea',
                'OPD.codigo_producto',
                'OPD.cantidad',
            ])
            ->get();

        $porCodigo = [];

        foreach ($lineas as $linea) {
            $codigo = trim((string) $linea->codigo_producto);

            // Con códigos repetidos se conserva la primera línea, igual que hace
            // la consulta de etiqueta.
            if ($codigo !== '' && ! isset($porCodigo[$codigo])) {
                $porCodigo[$codigo] = $linea;
            }
        }

        return $porCodigo;
    }

    /**
     * Cruza lo que llegó contra las etiquetas de la remisión.
     *
     * Se revisa todo antes de escribir nada, para poder devolver de una vez
     * todos los problemas del conteo en lugar de uno por intento.
     *
     * @return array{0:array<int,array>,1:array<string,array<int,string>>}
     */
    private function revisar(array $etiquetas, array $lineas): array
    {
        $guardar = [];
        $errores = [];
        $vistos = [];

        foreach ($etiquetas as $posicion => $etiqueta) {
            $campo = "etiquetas.{$posicion}.codigo_producto";
            $codigo = trim((string) $etiqueta['codigo_producto']);
            $cantidad = (int) $etiqueta['cantidad_recibida'];

            if (! isset($lineas[$codigo])) {
                $errores[$campo][] = 'Esa etiqueta no pertenece a la remisión.';

                continue;
            }

            if (isset($vistos[$codigo])) {
                $errores[$campo][] = 'Esa etiqueta viene repetida en la petición.';

                continue;
            }

            $esperada = (int) $lineas[$codigo]->cantidad;

            // Recibir de más no es un conteo, es una inconsistencia del despacho:
            // se rechaza para que se registre por el flujo de no conformidad.
            if ($cantidad > $esperada) {
                $errores["etiquetas.{$posicion}.cantidad_recibida"][] = sprintf(
                    'La cantidad recibida no puede superar la despachada (%d).',
                    $esperada
                );

                continue;
            }

            $vistos[$codigo] = true;

            $guardar[] = [
                'id_linea' => (int) $lineas[$codigo]->id_linea,
                'codigo_producto' => $codigo,
                'cantidad_esperada' => $esperada,
                'cantidad_recibida' => $cantidad,
            ];
        }

        return [$guardar, $errores];
    }
}
