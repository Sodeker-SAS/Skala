<?php

namespace App\Exports;

use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Excel de la programación semanal de producción: una hoja «Detalle» con una fila por OP
 * programada en la semana y sus procesos separados por coma.
 *
 * Recibe lo que devuelve CumplimientoSemanalService::detalle(). Una semana terminada con corte
 * muestra la actividad y el estado al cierre del domingo y, aparte, la actividad de hoy. En la
 * semana en curso, o terminada sin corte, esos datos son los de hoy (con aviso) y no va la
 * columna de actividad actual porque repetiría la anterior. En la semana siguiente (sin
 * iniciar) actividad, estado y resultado quedan vacíos.
 *
 * Una semana trae pocos cientos de filas: se arma con PhpSpreadsheet para poder dar estilos.
 */
class ProgramacionSemanalExport
{
    private const ZONA = 'America/Bogota';

    private const COLOR_ENCABEZADO = 'FF405189'; // primario del tema (Velzon)
    private const COLOR_CUMPLIDA = ['fondo' => 'FFDCEFE3', 'texto' => 'FF17572F'];
    private const COLOR_NO_CUMPLIDA = ['fondo' => 'FFFBE3D0', 'texto' => 'FF8A3F08'];
    private const COLOR_AVISO = ['fondo' => 'FFFFF2CC', 'texto' => 'FF5C4300'];
    private const COLOR_TENUE = 'FF6B7178';
    private const COLOR_BORDE = 'FFD9DDE2';
    private const COLOR_TOTAL = 'FFE2E5F1'; // tono suave del primario (btn-soft-primary)

    private const MESES = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

    // Actividades cuyo proceso tiene estado (las mismas de la pantalla de Cumplimiento)
    private const ACTIVIDADES_CON_ESTADO = ['CORTE', 'TROQUELADO', 'ENSAMBLE', 'SILICONA', 'CALIDAD', 'DESPACHO', 'VIDRIO'];

    private const ESTADOS = [0 => 'Sin empezar', 1 => 'En proceso', 2 => 'Finalizado', 3 => 'Devolución'];

    private bool $conCorte;
    private bool $sinIniciar;

    public function __construct(private array $detalle, private ?string $usuario)
    {
        $this->sinIniciar = $detalle['sin_iniciar'];
        $this->conCorte = !$detalle['en_curso'] && !$detalle['corte_pendiente'];
    }

    /**
     * Genera el archivo y devuelve la ruta del .xlsx temporal.
     */
    public function generar(): string
    {
        $libro = new Spreadsheet();
        $hoja = $libro->getActiveSheet();
        $hoja->setTitle('Detalle');
        $hoja->getParent()->getDefaultStyle()->getFont()->setName('Calibri')->setSize(11);

        $columnas = $this->columnas();
        $ultima = Coordinate::stringFromColumnIndex(count($columnas));

        $filaEncabezado = $this->encabezado($hoja, $ultima);
        $this->tabla($hoja, $columnas, $filaEncabezado, $ultima);

        $hoja->freezePane('A' . ($filaEncabezado + 1));
        $hoja->setSelectedCell('A' . ($filaEncabezado + 1));

        $ruta = tempnam(sys_get_temp_dir(), 'prog_semanal_');
        (new Xlsx($libro))->save($ruta);
        $libro->disconnectWorksheets();

        return $ruta;
    }

    public function nombreArchivo(): string
    {
        return 'Programacion_semanal_' . $this->detalle['semana']['clave'] . '.xlsx';
    }

    /**
     * Título, semana, estado, aviso y fecha de generación. Devuelve la fila de los encabezados.
     */
    private function encabezado(Worksheet $hoja, string $ultima): int
    {
        $semana = $this->detalle['semana'];
        $registro = $this->detalle['registro'];

        $lineas = [
            ['Programación semanal de producción', 'titulo'],
            ['Semana: ' . $semana['clave'] . ' · lunes ' . $this->fechaCorta($semana['fecha_inicio']) . ' – domingo ' . $this->fechaCorta($semana['fecha_fin'], true), 'normal'],
            [$this->textoEstado($registro), 'normal'],
        ];
        $aviso = $this->aviso();
        if ($aviso !== null) {
            $lineas[] = [$aviso, 'aviso'];
        }
        $lineas[] = ['Generado el ' . Carbon::now(self::ZONA)->format('d/m/Y H:i') . ($this->usuario ? ' por ' . $this->usuario : '') . ' · Excluye OP anuladas', 'tenue'];

        $fila = 1;
        foreach ($lineas as [$texto, $tipo]) {
            $hoja->mergeCells("A{$fila}:{$ultima}{$fila}");
            $hoja->setCellValueExplicit("A{$fila}", $texto, DataType::TYPE_STRING);
            $estilo = $hoja->getStyle("A{$fila}:{$ultima}{$fila}");
            if ($tipo === 'titulo') {
                $estilo->getFont()->setBold(true)->setSize(15)->getColor()->setARGB(self::COLOR_ENCABEZADO);
                $hoja->getRowDimension($fila)->setRowHeight(24);
            } elseif ($tipo === 'aviso') {
                $estilo->getFont()->setBold(true)->getColor()->setARGB(self::COLOR_AVISO['texto']);
                $estilo->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::COLOR_AVISO['fondo']);
            } elseif ($tipo === 'tenue') {
                $estilo->getFont()->getColor()->setARGB(self::COLOR_TENUE);
            }
            $fila++;
        }

        // Una fila en blanco antes de la tabla
        return $fila + 1;
    }

    /**
     * Encabezados, una fila por OP con sus procesos programados y la fila de totales.
     */
    private function tabla(Worksheet $hoja, array $columnas, int $filaEncabezado, string $ultima): void
    {
        foreach (array_keys($columnas) as $i => $titulo) {
            $letra = Coordinate::stringFromColumnIndex($i + 1);
            $hoja->setCellValue($letra . $filaEncabezado, $titulo);
            $hoja->getColumnDimension($letra)->setWidth($columnas[$titulo]);
        }
        $rangoEncabezado = "A{$filaEncabezado}:{$ultima}{$filaEncabezado}";
        $estilo = $hoja->getStyle($rangoEncabezado);
        $estilo->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $estilo->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::COLOR_ENCABEZADO);
        $estilo->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $hoja->getRowDimension($filaEncabezado)->setRowHeight(32);

        $filas = $this->agrupar($this->detalle['filas']);
        $fila = $filaEncabezado;
        $totalM2 = 0;
        $procesos = 0;
        $cumplidas = 0;
        $conNovedad = 0;
        $colResultado = 14;
        $colNovedades = 15;

        foreach ($filas as $evaluacion) {
            $fila++;
            $totalM2 += $evaluacion['m2'];
            $procesos += count($evaluacion['areas']);
            if ($evaluacion['novedades'] > 0) {
                $conNovedad++;
            }

            $valores = $this->valores($evaluacion);
            foreach ($valores as $i => $valor) {
                $celda = Coordinate::stringFromColumnIndex($i + 1) . $fila;
                if (is_int($valor) || is_float($valor)) {
                    $hoja->setCellValue($celda, $valor);
                } elseif ($valor !== null && $valor !== '') {
                    // Siempre texto: un número de OP o una obra nunca se vuelven fórmula
                    $hoja->setCellValueExplicit($celda, $valor, DataType::TYPE_STRING);
                }
            }

            $hoja->getStyle("F{$fila}")->getFont()->setBold(true);
            if (!$this->sinIniciar) {
                $cumplida = !in_array(false, array_column($evaluacion['areas'], 'cumplida'), true);
                $cumplidas += $cumplida ? 1 : 0;
                $this->pintar($hoja, Coordinate::stringFromColumnIndex($colResultado) . $fila, $cumplida ? self::COLOR_CUMPLIDA : self::COLOR_NO_CUMPLIDA, true);
            }
            $celdaNovedad = Coordinate::stringFromColumnIndex($colNovedades) . $fila;
            if ($evaluacion['novedades'] > 0) {
                $this->pintar($hoja, $celdaNovedad, self::COLOR_AVISO, true);
            } else {
                $hoja->getStyle($celdaNovedad)->getFont()->getColor()->setARGB(self::COLOR_TENUE);
            }
        }

        $hoja->getStyle('H' . ($filaEncabezado + 1) . ':H' . ($fila + 1))->getNumberFormat()->setFormatCode('#,##0.00');
        $hoja->getStyle(Coordinate::stringFromColumnIndex(count($columnas)) . ($filaEncabezado + 1) . ':' . $ultima . $fila)
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        if (!empty($filas)) {
            $hoja->setAutoFilter("A{$filaEncabezado}:{$ultima}{$fila}");
        }

        // Totales
        $fila++;
        $total = count($filas);
        $hoja->mergeCells("A{$fila}:G{$fila}");
        $hoja->setCellValue("A{$fila}", 'Total · ' . $total . ' OP · ' . $procesos . ($procesos == 1 ? ' proceso programado' : ' procesos programados'));
        $hoja->setCellValue("H{$fila}", round($totalM2, 2));
        if (!$this->sinIniciar) {
            $noCumplidas = $total - $cumplidas;
            $hoja->setCellValue(Coordinate::stringFromColumnIndex($colResultado) . $fila, $cumplidas . ($cumplidas == 1 ? ' cumplida' : ' cumplidas') . ' · ' . $noCumplidas . ' no');
        }
        $hoja->setCellValue(Coordinate::stringFromColumnIndex($colNovedades) . $fila, $conNovedad . ' con novedad');
        $estiloTotal = $hoja->getStyle("A{$fila}:{$ultima}{$fila}");
        $estiloTotal->getFont()->setBold(true);
        $estiloTotal->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::COLOR_TOTAL);
        $estiloTotal->getBorders()->getTop()->setBorderStyle(Border::BORDER_MEDIUM);

        $bordes = $hoja->getStyle("A{$filaEncabezado}:{$ultima}{$fila}")->getBorders()->getAllBorders();
        $bordes->setBorderStyle(Border::BORDER_THIN)->getColor()->setARGB(self::COLOR_BORDE);
        $hoja->getStyle("A{$fila}:{$ultima}{$fila}")->getBorders()->getTop()->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setARGB('FF1F2328');
    }

    /**
     * Encabezado => ancho, según el tipo de semana.
     */
    private function columnas(): array
    {
        $columnas = [
            'Radicado' => 11,
            'N.° OP' => 13,
            'Obra' => 32,
            'Ciudad' => 16,
            'Sistema' => 26,
            'Procesos programados' => 26,
            'Línea' => 13,
            'm² prog.' => 11,
            'Actividad al programar' => 15,
            'Fecha de programación' => 18,
            'Programado por' => 22,
            ($this->conCorte ? 'Actividad al cierre' : 'Actividad hoy') => 15,
            'Estado del proceso' => 15,
            'Resultado' => 26,
            'Novedades abiertas' => 17,
        ];
        if ($this->conCorte) {
            $columnas['Actividad actual'] = 15;
        }
        $columnas['Días OK ing.'] = 9;

        return $columnas;
    }

    /**
     * Una fila por OP: sus procesos programados en el orden del proceso. La actividad de cierre,
     * el estado, las novedades y los días son de la OP y se repiten en cada área; m² es la foto
     * al programar (la del primer proceso). Si la OP se programó en momentos distintos, la
     * actividad al programar y quién la programó se listan sin repetir, y la fecha es la primera.
     */
    private function agrupar(array $filas): array
    {
        $ops = [];
        foreach ($filas as $evaluacion) {
            $id = $evaluacion['id'];
            if (!isset($ops[$id])) {
                $ops[$id] = $evaluacion + ['areas' => [], 'actividades_programadas' => [], 'usuarios' => [], 'lineas' => []];
            }
            $op = &$ops[$id];
            $op['areas'][] = ['codigo' => $evaluacion['area'], 'cumplida' => $evaluacion['resultado'] === 'cumplida'];
            if ($evaluacion['actividad_programada'] !== null && !in_array($evaluacion['actividad_programada'], $op['actividades_programadas'], true)) {
                $op['actividades_programadas'][] = $evaluacion['actividad_programada'];
            }
            if ($evaluacion['programado_por'] !== null && !in_array($evaluacion['programado_por'], $op['usuarios'], true)) {
                $op['usuarios'][] = $evaluacion['programado_por'];
            }
            if ($evaluacion['linea'] !== null && $evaluacion['linea'] !== '') {
                $op['lineas'][] = $evaluacion['linea'];
            }
            if ($evaluacion['fecha_programacion'] !== null && ($op['fecha_programacion'] === null || $evaluacion['fecha_programacion'] < $op['fecha_programacion'])) {
                $op['fecha_programacion'] = $evaluacion['fecha_programacion'];
            }
            unset($op);
        }

        return array_values($ops);
    }

    /**
     * Cumplida si pasó todos sus procesos, como en «Por OP» de Cumplimiento. Si cumplió solo
     * algunos, se dice cuáles.
     */
    private function resultadoOp(array $areas): string
    {
        $cumplidas = array_filter($areas, fn ($area) => $area['cumplida']);
        if (count($cumplidas) === count($areas)) {
            return 'Cumplida';
        }
        if (empty($cumplidas)) {
            return 'No cumplida';
        }

        return 'No cumplida (cumplió ' . implode(', ', array_map(fn ($area) => $this->nombreArea($area['codigo']), $cumplidas)) . ')';
    }

    private function valores(array $evaluacion): array
    {
        $fecha = $evaluacion['fecha_programacion'] ? Carbon::parse($evaluacion['fecha_programacion'])->format('d/m/Y H:i') : null;
        $valores = [
            $evaluacion['rad'],
            $evaluacion['op'],
            $evaluacion['obra'],
            $evaluacion['ciudad'],
            $evaluacion['sistema'],
            implode(', ', array_map(fn ($area) => $this->nombreArea($area['codigo']), $evaluacion['areas'])),
            $evaluacion['lineas'] ? implode(', ', $evaluacion['lineas']) : '—',
            round($evaluacion['m2'], 2),
            implode(', ', array_map(fn ($actividad) => $this->nombreArea($actividad), $evaluacion['actividades_programadas'])),
            $fecha,
            implode(', ', $evaluacion['usuarios']),
            $this->sinIniciar ? null : $this->nombreArea($evaluacion['actividad']),
            $this->sinIniciar ? null : $this->estado($evaluacion['actividad'], $evaluacion['estado_actividad']),
            $this->sinIniciar ? null : $this->resultadoOp($evaluacion['areas']),
            $evaluacion['novedades'] > 0 ? $evaluacion['novedades'] . ' · Con novedad' : '0',
        ];
        if ($this->conCorte) {
            $valores[] = $this->nombreArea($evaluacion['actividad_hoy']);
        }
        $valores[] = $evaluacion['dias'];

        return $valores;
    }

    private function estado(?string $actividad, ?int $estado): string
    {
        if (!in_array($actividad, self::ACTIVIDADES_CON_ESTADO, true)) {
            return '—';
        }

        return self::ESTADOS[$estado ?? 0] ?? '—';
    }

    /**
     * Nombre del área como en pantalla; las actividades que no son áreas, en tipo oración.
     */
    private function nombreArea(?string $codigo): ?string
    {
        if ($codigo === null || $codigo === '') {
            return null;
        }

        return $this->detalle['nombres_areas'][$codigo] ?? mb_convert_case(mb_strtolower($codigo), MB_CASE_TITLE);
    }

    private function textoEstado($registro): string
    {
        if (!$registro) {
            return 'Estado: Sin registro';
        }
        $texto = 'Estado: ' . ((int) $registro->estado === 1 ? 'Abierta' : 'Cerrada');
        if ((int) $registro->estado !== 1 && $registro->fecha_cierre) {
            $texto .= ' el ' . Carbon::parse($registro->fecha_cierre)->format('d/m/Y H:i');
        }
        if ($this->conCorte && $registro->fecha_corte) {
            $texto .= ' · Corte: ' . Carbon::parse($registro->fecha_corte)->format('d/m/Y H:i') . ' (actividad y resultado al terminar el domingo)';
        }

        return $texto;
    }

    private function aviso(): ?string
    {
        if ($this->sinIniciar) {
            return 'Semana sin iniciar: la actividad, el estado y el resultado se llenan cuando empiece la semana.';
        }
        if ($this->detalle['en_curso']) {
            return 'Semana en curso: la actividad, el estado y el resultado son a la fecha de generación. Se actualizan hasta el corte del domingo.';
        }
        if ($this->detalle['corte_pendiente']) {
            return 'La semana aún no tiene corte: la actividad, el estado y el resultado son los de hoy, no los del cierre del domingo.';
        }

        return null;
    }

    private function pintar(Worksheet $hoja, string $celda, array $color, bool $negrita): void
    {
        $estilo = $hoja->getStyle($celda);
        $estilo->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($color['fondo']);
        $estilo->getFont()->setBold($negrita)->getColor()->setARGB($color['texto']);
    }

    private function fechaCorta(string $fecha, bool $conAnio = false): string
    {
        $dia = Carbon::parse($fecha);

        return $dia->day . ' ' . self::MESES[$dia->month - 1] . ($conAnio ? ' ' . $dia->year : '');
    }
}
