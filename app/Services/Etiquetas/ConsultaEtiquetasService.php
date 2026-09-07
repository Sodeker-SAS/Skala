<?php

namespace App\Services\Etiquetas;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Búsqueda de una etiqueta por el código que lleva impreso.
 *
 * Es la consulta que hace el lector de códigos al armar una remisión, pero
 * expuesta como lectura: dado un código devuelve la etiqueta, de qué orden y
 * obra viene, y si ya salió despachada en alguna remisión.
 */
class ConsultaEtiquetasService
{
    /**
     * Devuelve la etiqueta, o null si el código no coincide con ninguna.
     *
     * @return array<string,mixed>|null
     */
    public function buscarPorCodigo(string $codigo): ?array
    {
        $etiqueta = $this->buscarFilaPorCodigo($codigo);

        if ($etiqueta === null) {
            return null;
        }

        return $this->transformar($etiqueta, $this->totalesDeEtiquetas(collect([$etiqueta])));
    }

    /**
     * La fila cruda de la etiqueta, con su id.
     *
     * La usa el servicio que escribe el porcentaje de instalación: así leer y
     * escribir buscan con el mismo criterio y no pueden apuntar a etiquetas
     * distintas ante el mismo código.
     */
    public function buscarFilaPorCodigo(string $codigo): ?object
    {
        $codigo = trim($codigo);

        return $this->consultaBase()
            ->where(function ($grupo) use ($codigo) {
                // Mismas tres formas de coincidir que usa la aplicación al leer
                // un código: si el lector encuentra la etiqueta en pantalla, este
                // endpoint tiene que encontrarla también.
                $grupo->where('OPD.codigo_producto', $codigo)
                    ->orWhere('OPD.codigo_producto_temp', $codigo)
                    ->orWhereRaw(
                        "REPLACE(REPLACE(OPD.codigo_producto_temp, '-', ''), \"'\", '') = ?",
                        [str_replace(['-', "'"], '', $codigo)]
                    );
            })
            // El código se arma concatenando pieza y consecutivo sin separador,
            // así que en contadísimos casos históricos dos etiquetas comparten
            // texto. Se devuelve la más antigua para que la respuesta sea siempre
            // la misma ante la misma consulta.
            ->orderBy('OPD.id')
            ->first();
    }

    private function consultaBase()
    {
        // Todo por la izquierda: una etiqueta con id_tipo_etiqueta = 0 —las hay—
        // desaparecería con un join interno, que es justo lo que le pasa a la
        // pantalla y no debe pasarle a una consulta.
        return DB::table('ordenes_produccion_detalles AS OPD')
            ->leftJoin('ordenes_produccion_radicados AS OPR', 'OPR.id', '=', 'OPD.id_orden_produccion')
            ->leftJoin('tipos_etiquetas AS TE', 'TE.id', '=', 'OPD.id_tipo_etiqueta')
            ->leftJoin('radicaciones AS RD', 'RD.id', '=', 'OPR.id_radicado')
            ->leftJoin('contratos AS CT', 'CT.id', '=', 'RD.idContrato')
            ->leftJoin('obras AS O', 'O.id', '=', 'CT.idObra')
            ->leftJoin('remisiones_lines AS RL', 'RL.id_orden_produccion_detalle', '=', 'OPD.id')
            ->leftJoin('remisiones AS R', 'R.id', '=', 'RL.id_remision')
            ->select([
                'OPD.codigo_producto',
                'OPD.pieza',
                'OPD.cantidad',
                'OPD.porcentaje_instalacion',
                'OPD.estado',
                'OPD.consecutivo_etiqueta',
                'OPD.id_orden_produccion',
                'OPD.id_tipo_etiqueta',
                'OPD.id',
                'OPR.orden_produccion',
                'TE.descripcion AS tipo_etiqueta',
                'RD.consecutivo AS consecutivo_radicado',
                'O.nombre AS nombre_obra',
                'R.codigo AS consecutivo_remision',
                // El conteo es de la línea, así que corresponde a esa misma
                // remisión y no a la etiqueta en abstracto.
                'RL.cantidad_recibida',
                'RL.fecha_recepcion',
            ]);
    }

    /**
     * Cuántas etiquetas componen el juego de cada una, para leerla como «la 6 de
     * 13». El total es el consecutivo más alto de la misma orden, pieza y tipo,
     * igual que en el detalle de la remisión.
     *
     * @param  \Illuminate\Support\Collection<int,object>  $etiquetas
     * @return array<string,int>
     */
    private function totalesDeEtiquetas($etiquetas): array
    {
        $idsOrden = $etiquetas->pluck('id_orden_produccion')->filter()->unique()->all();

        if ($idsOrden === []) {
            return [];
        }

        $filas = DB::table('ordenes_produccion_detalles')
            ->whereIn('id_orden_produccion', $idsOrden)
            ->groupBy('id_orden_produccion', 'pieza', 'id_tipo_etiqueta')
            ->select([
                'id_orden_produccion',
                'pieza',
                'id_tipo_etiqueta',
                DB::raw('MAX(consecutivo_etiqueta) AS total'),
            ])
            ->get();

        $totales = [];

        foreach ($filas as $fila) {
            if ($fila->total !== null) {
                $totales[$this->claveDeEtiqueta($fila)] = (int) $fila->total;
            }
        }

        return $totales;
    }

    private function claveDeEtiqueta(object $fila): string
    {
        return implode('|', [
            $fila->id_orden_produccion ?? '∅',
            $fila->pieza ?? '∅',
            $fila->id_tipo_etiqueta ?? '∅',
        ]);
    }

    /**
     * @param  array<string,int>  $totales
     * @return array<string,mixed>
     */
    private function transformar(object $etiqueta, array $totales): array
    {
        return [
            'codigo_producto' => $etiqueta->codigo_producto,
            // Enteros en la base: se castean para que el tipo publicado no
            // dependa del driver. Igual que en el detalle de la remisión.
            'pieza' => $etiqueta->pieza === null ? null : (int) $etiqueta->pieza,
            'orden_produccion' => $etiqueta->orden_produccion,
            'tipo_etiqueta' => $etiqueta->tipo_etiqueta,
            'cantidad' => $etiqueta->cantidad === null ? null : (int) $etiqueta->cantidad,
            // Sin reportar equivale a no haber instalado nada: se publica 0 y no
            // null, para que quien lo consuma pueda sumar y comparar sin tener
            // que contemplar el caso vacío.
            'porcentaje_instalacion' => (float) ($etiqueta->porcentaje_instalacion ?? 0),
            'consecutivo_etiqueta' => $etiqueta->consecutivo_etiqueta === null
                ? null
                : (int) $etiqueta->consecutivo_etiqueta,
            'consecutivo_etiqueta_total' => $totales[$this->claveDeEtiqueta($etiqueta)] ?? null,
            'estado' => $etiqueta->estado === null ? null : (int) $etiqueta->estado,
            'consecutivo_radicado' => $etiqueta->consecutivo_radicado,
            'nombre_obra' => $etiqueta->nombre_obra,
            // Nula si la etiqueta todavía no ha salido en ninguna remisión.
            'consecutivo_remision' => $etiqueta->consecutivo_remision,
            // Al contrario que el porcentaje, aquí null no se rellena con 0: sin
            // contar y contado en cero son cosas distintas, y al leer el QR de una
            // etiqueta ya revisada hay que poder decir «ya la contaste, pusiste 8».
            'cantidad_recibida' => $etiqueta->cantidad_recibida === null
                ? null
                : (int) $etiqueta->cantidad_recibida,
            // Lo que faltó, en positivo: 0 si llegó completa.
            'faltante' => $etiqueta->cantidad_recibida === null
                ? null
                : (int) $etiqueta->cantidad - (int) $etiqueta->cantidad_recibida,
            'fecha_recepcion' => $etiqueta->fecha_recepcion === null
                ? null
                : Carbon::parse($etiqueta->fecha_recepcion)->toIso8601String(),
        ];
    }
}
