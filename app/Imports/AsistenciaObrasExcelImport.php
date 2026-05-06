<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class AsistenciaObrasExcelImport implements ToCollection
{
    private const CAMPOS = ['identificacion', 'nombre', 'fecha', 'entrada', 'salida'];

    public function collection(Collection $collection): void
    {
        $filas = $collection->values();
        $filaEncabezado = null;
        $mapaColumnas = array_fill_keys(self::CAMPOS, null);
        $encabezadosOriginales = array_fill_keys(self::CAMPOS, null);
        $mejorCantidad = 0;

        foreach ($filas as $indiceFila => $fila) {
            $mapa = array_fill_keys(self::CAMPOS, null);
            $etiquetas = [];
            foreach ($this->iterarCeldas($fila) as $indiceCol => $celda) {
                $campo = $this->campoDesdeEncabezado($celda);
                if ($campo !== null && $mapa[$campo] === null) {
                    $mapa[$campo] = $indiceCol;
                    $etiquetas[$campo] = trim((string) $celda);
                }
            }
            $cantidad = count(array_filter($mapa, static fn ($col) => $col !== null));
            if ($cantidad > $mejorCantidad) {
                $mejorCantidad = $cantidad;
                $filaEncabezado = $indiceFila;
                $mapaColumnas = $mapa;
                foreach (self::CAMPOS as $campo) {
                    $encabezadosOriginales[$campo] = $etiquetas[$campo] ?? null;
                }
            }
        }

        if ($mejorCantidad === 0) {
            session(['asistencias_obras_excel_import' => [
                'error' => 'No se encontró ninguna fila de encabezados reconocible (identificación, nombre, fecha, entrada o salida).',
                'encabezados' => null,
                'fila_encabezado' => null,
                'registros' => [],
            ]]);

            return;
        }

        $registros = [];
        for ($i = $filaEncabezado + 1; $i < $filas->count(); $i++) {
            $fila = $filas[$i];
            $filaVacia = true;
            $registro = [];
            foreach (self::CAMPOS as $campo) {
                $col = $mapaColumnas[$campo];
                if ($col === null) {
                    $registro[$campo] = null;
                } else {
                    $valor = $this->obtenerCelda($fila, $col);
                    $registro[$campo] = $this->valorCeldaAString($valor);
                }
                if ($registro[$campo] !== null && $registro[$campo] !== '') {
                    $filaVacia = false;
                }
            }
            if ($filaVacia) {
                continue;
            }
            $registros[] = $registro;
        }

        session(['asistencias_obras_excel_import' => [
            'error' => null,
            'encabezados' => $encabezadosOriginales,
            'fila_encabezado' => $filaEncabezado + 1,
            'registros' => $registros,
        ]]);
    }

    /**
     * @return iterable<int, mixed>
     */
    private function iterarCeldas($fila): iterable
    {
        if ($fila instanceof Collection) {
            foreach ($fila as $indiceCol => $celda) {
                yield (int) $indiceCol => $celda;
            }

            return;
        }
        foreach (array_values((array) $fila) as $c => $valor) {
            yield $c => $valor;
        }
    }

    private function obtenerCelda($fila, ?int $col)
    {
        if ($col === null) {
            return null;
        }
        if ($fila instanceof Collection) {
            return $fila->get($col);
        }

        $arr = (array) $fila;

        return $arr[$col] ?? null;
    }

    private function campoDesdeEncabezado($celda): ?string
    {
        $n = $this->normalizarEncabezado((string) $celda);
        if ($n === '') {
            return null;
        }

        if (
            $n === 'identificacion'
            || $n === 'cedula'
            || $n === 'documento'
            || $n === 'document'
            || $n === 'nit'
        ) {
            return 'identificacion';
        }
        if ($n === 'nombre' || $n === 'nombres' || $n === 'empleado') {
            return 'nombre';
        }
        if ($n === 'fecha') {
            return 'fecha';
        }
        if (
            $n === 'primeraentrada'
            || str_contains($n, 'primeraentrada')
            || $n === 'entrada'
            || $n === 'horaentrada'
            || $n === 'ingreso'
        ) {
            return 'entrada';
        }
        if (
            $n === 'ultimasalida'
            || str_contains($n, 'ultimasalida')
            || $n === 'salida'
            || $n === 'horasalida'
        ) {
            return 'salida';
        }

        return null;
    }

    private function normalizarEncabezado(string $texto): string
    {
        $texto = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $texto)), 'UTF-8');
        $reemplazos = ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n'];
        $texto = strtr($texto, $reemplazos);

        return preg_replace('/[^a-z0-9]/', '', $texto);
    }

    /**
     * @param  mixed  $valor
     */
    private function valorCeldaAString($valor): ?string
    {
        if ($valor === null) {
            return null;
        }
        if ($valor instanceof \DateTimeInterface) {
            return $valor->format('Y-m-d H:i:s');
        }
        if (is_numeric($valor) && class_exists(\PhpOffice\PhpSpreadsheet\Shared\Date::class)) {
            try {
                $f = (float) $valor;
                // Fracción del día = solo hora
                if ($f > 0 && $f < 1) {
                    $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($f);

                    return $dt->format('H:i:s');
                }
                $casiEntero = abs($f - round($f)) < 1e-9;
                // Serie Excel 1…59 = enero 1900; valores como 11, 12 son IDs ("ID de persona"), no fechas.
                if ($f >= 1 && $f < 1000000) {
                    if (! ($casiEntero && $f < 30000)) {
                        if (! $casiEntero || $f >= 30000) {
                            $dt = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($f);

                            return $dt->format('Y-m-d').($dt->format('H:i:s') !== '00:00:00' ? ' '.$dt->format('H:i:s') : '');
                        }
                    }
                }
            } catch (\Throwable $e) {
                // continuar como texto / número
            }
        }
        if (is_float($valor) && abs($valor - round($valor)) < 1e-9) {
            $s = trim((string) (int) round($valor));
        } else {
            $s = trim(is_string($valor) ? $valor : (string) $valor);
        }

        return $s === '' ? null : $s;
    }
}
