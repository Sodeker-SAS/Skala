<?php

namespace App\Exports;

use RuntimeException;
use ZipArchive;

/**
 * Escribe un .xlsx de una sola hoja fila por fila, sin tenerlo en memoria.
 *
 * PhpSpreadsheet arma el libro completo antes de guardarlo y su consumo crece
 * con cada celda. Un .xlsx es un ZIP de archivos XML: aquí la hoja se va
 * escribiendo a un archivo temporal y al cerrar se empaqueta con ZipArchive,
 * así que la memoria no depende de cuántas filas tenga el reporte.
 *
 * Los estilos son un juego fijo, los que usan los reportes; se eligen por
 * celda con las constantes ESTILO_*.
 */
class XlsxEnStreaming
{
    public const ESTILO_NORMAL = 0;
    // Negrita blanca sobre azul, centrado: encabezado y fila de totales
    public const ESTILO_DESTACADO = 1;
    public const ESTILO_CENTRADO = 2;
    public const ESTILO_CENTRADO_DECIMAL = 3;
    public const ESTILO_DESTACADO_DECIMAL = 4;

    private const COLOR_DESTACADO = 'FF4F81BD';

    private $hoja;
    private string $rutaHoja;
    private int $fila = 0;

    /**
     * @param float[] $anchos Ancho de cada columna, en el orden de las celdas
     */
    public function __construct(array $anchos)
    {
        $this->rutaHoja = tempnam(sys_get_temp_dir(), 'xlsx_hoja_');
        $this->hoja = fopen($this->rutaHoja, 'w');

        $columnas = '';
        foreach (array_values($anchos) as $i => $ancho) {
            $n = $i + 1;
            $columnas .= '<col min="' . $n . '" max="' . $n . '" width="' . $ancho . '" customWidth="1"/>';
        }

        fwrite($this->hoja,
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<cols>' . $columnas . '</cols>'
            . '<sheetData>'
        );
    }

    /**
     * @param array $valores Texto, número o null por celda
     * @param int|int[] $estilos Un estilo para toda la fila o uno por celda
     */
    public function agregarFila(array $valores, $estilos = self::ESTILO_NORMAL): void
    {
        $this->fila++;
        $xml = '<row r="' . $this->fila . '">';

        foreach (array_values($valores) as $i => $valor) {
            $estilo = is_array($estilos) ? ($estilos[$i] ?? self::ESTILO_NORMAL) : $estilos;
            $referencia = $this->letraColumna($i) . $this->fila;

            if ($valor === null || $valor === '') {
                $xml .= '<c r="' . $referencia . '" s="' . $estilo . '"/>';
            } elseif (is_int($valor) || is_float($valor)) {
                $xml .= '<c r="' . $referencia . '" s="' . $estilo . '"><v>' . $valor . '</v></c>';
            } else {
                // Siempre como texto: nada que empiece por "=" se vuelve fórmula
                $xml .= '<c r="' . $referencia . '" s="' . $estilo . '" t="inlineStr"><is><t xml:space="preserve">'
                    . $this->escapar((string) $valor) . '</t></is></c>';
            }
        }

        fwrite($this->hoja, $xml . '</row>');
    }

    /**
     * Cierra la hoja y empaqueta el libro. Devuelve la ruta del .xlsx temporal;
     * quien lo reciba se encarga de borrarlo.
     */
    public function cerrar(string $nombreHoja = 'Hoja1'): string
    {
        fwrite($this->hoja, '</sheetData></worksheet>');
        fclose($this->hoja);

        $rutaLibro = tempnam(sys_get_temp_dir(), 'xlsx_libro_');
        $zip = new ZipArchive();
        if ($zip->open($rutaLibro, ZipArchive::OVERWRITE) !== true) {
            @unlink($this->rutaHoja);
            throw new RuntimeException('No se pudo crear el archivo Excel');
        }

        $zip->addFromString('[Content_Types].xml', $this->tiposDeContenido());
        $zip->addFromString('_rels/.rels', $this->relacionesRaiz());
        $zip->addFromString('xl/workbook.xml', $this->libro($nombreHoja));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->relacionesLibro());
        $zip->addFromString('xl/styles.xml', $this->estilos());
        $zip->addFile($this->rutaHoja, 'xl/worksheets/sheet1.xml');
        $zip->close();

        @unlink($this->rutaHoja);

        return $rutaLibro;
    }

    // 0 => A, 25 => Z, 26 => AA
    private function letraColumna(int $indice): string
    {
        $letra = '';
        for ($n = $indice + 1; $n > 0; $n = intdiv($n - 1, 26)) {
            $letra = chr(65 + ($n - 1) % 26) . $letra;
        }

        return $letra;
    }

    private function escapar(string $texto): string
    {
        // Bytes que no son UTF-8 válido o caracteres de control que XML no
        // admite dejan el archivo dañado y Excel se niega a abrirlo.
        $texto = mb_scrub($texto, 'UTF-8');
        $texto = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $texto);

        return htmlspecialchars($texto, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function tiposDeContenido(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    private function relacionesRaiz(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function libro(string $nombreHoja): string
    {
        // Excel no acepta nombres de hoja de más de 31 caracteres
        $nombre = $this->escapar(mb_substr($nombreHoja, 0, 31));

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $nombre . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    private function relacionesLibro(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    // El orden de <xf> dentro de cellXfs es el valor de las constantes ESTILO_*.
    // numFmtId 4 es el formato integrado "#,##0.00".
    private function estilos(): string
    {
        $centrado = '<alignment horizontal="center" vertical="center"/>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="' . self::COLOR_DESTACADO . '"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="5">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1">' . $centrado . '</xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1">' . $centrado . '</xf>'
            . '<xf numFmtId="4" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1" applyAlignment="1">' . $centrado . '</xf>'
            . '<xf numFmtId="4" fontId="1" fillId="2" borderId="0" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyAlignment="1">' . $centrado . '</xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }
}
