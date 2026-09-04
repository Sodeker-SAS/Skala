<?php

namespace App\Services\Etiquetas;

use Illuminate\Support\Facades\DB;

/**
 * Registro del porcentaje de instalación de una etiqueta.
 *
 * Va aparte de ConsultaEtiquetasService a propósito: aquel solo lee.
 *
 * A diferencia de una firma, el porcentaje se reescribe: una instalación avanza
 * y el valor nuevo reemplaza al anterior. Solo queda el último, con su fecha y
 * quién lo reportó.
 */
class PorcentajeInstalacionService
{
    /** El código no coincide con ninguna etiqueta. */
    public const ERROR_NO_EXISTE = 'no_existe';

    public function __construct(private readonly ConsultaEtiquetasService $consultaEtiquetas) {}

    /**
     * Guarda el porcentaje de la etiqueta que lleve ese código.
     *
     * @return array{codigo_producto:string,porcentaje_instalacion:float,fecha_porcentaje_instalacion:string}|string
     */
    public function registrar(string $codigo, float $porcentaje, ?int $idUsuario): array|string
    {
        return DB::transaction(function () use ($codigo, $porcentaje, $idUsuario) {
            // Se busca con el mismo criterio que la consulta —código definitivo,
            // temporal y temporal normalizado— para que leer y escribir apunten
            // siempre a la misma etiqueta.
            $etiqueta = $this->consultaEtiquetas->buscarFilaPorCodigo($codigo);

            if ($etiqueta === null) {
                return self::ERROR_NO_EXISTE;
            }

            $fecha = now();

            DB::table('ordenes_produccion_detalles')
                ->where('id', $etiqueta->id)
                ->update([
                    'porcentaje_instalacion' => $porcentaje,
                    'fecha_porcentaje_instalacion' => $fecha,
                    'id_usuario_porcentaje_instalacion' => $idUsuario,
                    'id_usuario_modifica' => $idUsuario,
                    'updated_at' => $fecha,
                ]);

            return [
                'codigo_producto' => (string) $etiqueta->codigo_producto,
                'porcentaje_instalacion' => $porcentaje,
                'fecha_porcentaje_instalacion' => $fecha->toIso8601String(),
            ];
        });
    }
}
