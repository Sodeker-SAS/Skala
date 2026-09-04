<?php

namespace App\Services\Etiquetas;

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
        $codigo = trim($codigo);

        $etiquetas = $this->consultaBase()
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
            ->get();

        if ($etiquetas->isEmpty()) {
            return null;
        }

        $totales = $this->totalesDeEtiquetas($etiquetas);

        return $this->transformar($etiquetas->first(), $totales);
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
            'pieza' => $etiqueta->pieza,
            'orden_produccion' => $etiqueta->orden_produccion,
            'tipo_etiqueta' => $etiqueta->tipo_etiqueta,
            'cantidad' => $etiqueta->cantidad,
            'consecutivo_etiqueta' => $etiqueta->consecutivo_etiqueta === null
                ? null
                : (int) $etiqueta->consecutivo_etiqueta,
            'consecutivo_etiqueta_total' => $totales[$this->claveDeEtiqueta($etiqueta)] ?? null,
            'estado' => $etiqueta->estado === null ? null : (int) $etiqueta->estado,
            'consecutivo_radicado' => $etiqueta->consecutivo_radicado,
            'nombre_obra' => $etiqueta->nombre_obra,
            // Nula si la etiqueta todavía no ha salido en ninguna remisión.
            'consecutivo_remision' => $etiqueta->consecutivo_remision,
        ];
    }
}
