<?php

namespace App\Services\Remisiones;

use Illuminate\Support\Facades\DB;

/**
 * Registro de las firmas de una remisión.
 *
 * Son dos momentos distintos del despacho y llegan en llamadas separadas:
 * primero firma el transportador —la remisión queda En Tránsito— y después
 * quien la recibe en obra —queda Recibido Obra—.
 *
 * Va aparte de ConsultaRemisionesService a propósito: aquel solo lee.
 */
class FirmaRemisionService
{
    public const TRANSPORTADOR = 'firma_transportador';

    public const RECIBE_OBRA = 'firma_recibe_obra';

    /**
     * Firma → columna de su fecha, columna de su observación y estado en el que
     * deja la remisión.
     *
     * La observación es de quien firma: la del transportador y la de quien
     * recibe en obra se guardan por separado, y ninguna se confunde con
     * `observaciones`, que es la de la remisión.
     */
    private const FIRMAS = [
        self::TRANSPORTADOR => [
            'fecha' => 'fecha_firma_transportador',
            'observacion' => 'observacion_transportador',
            'estado' => 4,
        ],
        self::RECIBE_OBRA => [
            'fecha' => 'fecha_firma_recibe_obra',
            'observacion' => 'observacion_recibe_obra',
            'estado' => 5,
        ],
    ];

    /** La remisión no existe. */
    public const ERROR_NO_EXISTE = 'no_existe';

    /** Esa firma ya estaba registrada. */
    public const ERROR_YA_FIRMADA = 'ya_firmada';

    /** Falta la firma del transportador, que va primero. */
    public const ERROR_FUERA_DE_ORDEN = 'fuera_de_orden';

    /**
     * Nombre del campo donde viaja la observación de esa firma.
     *
     * Lo publica el servicio para que el controlador valide el cuerpo con los
     * mismos nombres con los que aquí se guarda.
     */
    public static function observacionDe(string $firma): string
    {
        return self::FIRMAS[$firma]['observacion'];
    }

    /**
     * Guarda una de las dos firmas —con la observación de quien firma, si la
     * anotó— y mueve el estado de la remisión y el de sus líneas.
     *
     * La observación acompaña a la firma en la misma escritura porque es suya:
     * se anota al firmar y, como la firma, después ya no se puede cambiar.
     *
     * Devuelve el resultado, o una de las constantes ERROR_* para que el
     * controlador elija el código HTTP sin tener que interpretar excepciones.
     *
     * @return array{consecutivo:string,firma:string,fecha_firma:string,observacion:?string,estado:int}|string
     */
    public function registrar(string $consecutivo, string $firma, string $contenido, ?string $observacion = null): array|string
    {
        $columnaFecha = self::FIRMAS[$firma]['fecha'];
        $columnaObservacion = self::FIRMAS[$firma]['observacion'];
        $estado = self::FIRMAS[$firma]['estado'];

        // La transacción abarca la lectura: dos peticiones simultáneas con la
        // misma firma podrían pasar ambas la comprobación de «ya firmada» y la
        // segunda pisaría la fecha de la primera.
        return DB::transaction(function () use ($consecutivo, $firma, $contenido, $observacion, $columnaFecha, $columnaObservacion, $estado) {
            $remision = DB::table('remisiones')
                ->where('codigo', $consecutivo)
                ->lockForUpdate()
                ->first();

            if ($remision === null) {
                return self::ERROR_NO_EXISTE;
            }

            if ($this->tieneFirma($remision, $firma)) {
                return self::ERROR_YA_FIRMADA;
            }

            // Quien recibe en obra firma después del transportador: al revés no
            // describe ningún despacho real.
            if ($firma === self::RECIBE_OBRA && ! $this->tieneFirma($remision, self::TRANSPORTADOR)) {
                return self::ERROR_FUERA_DE_ORDEN;
            }

            $fecha = now();

            DB::table('remisiones')
                ->where('id', $remision->id)
                ->update([
                    $firma => $contenido,
                    $columnaFecha => $fecha,
                    $columnaObservacion => $observacion,
                    'estado' => $estado,
                    'updated_at' => $fecha,
                ]);

            // Las líneas acompañan al encabezado con el mismo estado: así una
            // línea suelta dice en qué punto del despacho está sin tener que
            // consultar su remisión. No se tocan las etiquetas de producción
            // (ordenes_produccion_detalles), que ya quedaron en su estado de
            // despacho cuando se finalizó la remisión.
            DB::table('remisiones_lines')
                ->where('id_remision', $remision->id)
                ->update([
                    'estado' => $estado,
                    'updated_at' => $fecha,
                ]);

            return [
                'consecutivo' => (string) $remision->codigo,
                'firma' => $firma,
                'fecha_firma' => $fecha->toIso8601String(),
                // Se devuelve la observación tal como quedó guardada, para que
                // quien firmó vea lo mismo que leerá después en el detalle.
                'observacion' => $observacion,
                'estado' => $estado,
            ];
        });
    }

    /**
     * Una firma guardada como cadena vacía no es una firma.
     */
    private function tieneFirma(object $remision, string $firma): bool
    {
        return isset($remision->{$firma}) && trim((string) $remision->{$firma}) !== '';
    }
}
