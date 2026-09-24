<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class RadicadosExport implements FromCollection {
    protected $radicados;

    public function __construct($radicados) {
        $this->radicados = $radicados;
    }

    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection() {
        return  $this->radicados;
    }
    public function buildSpreadsheet() {
        $Tipouser = Auth::user()->roles->first()->name; // Obtener el rol del usuario
        $colorHex = '405189'; // Color de fondo de las celdas de encabezado
    
        // Crear la hoja de cálculo
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
    
        // Convertir a colección si es un array
        $radicados = is_array($this->radicados) ? new Collection($this->radicados) : $this->radicados;
    
        // Verificar si la colección contiene un item con idTipo igual a 3
        $showTipo3 = $radicados->contains(function ($item) {
            return $item->idTipo == 3;
        });
        // Definir el orden de los encabezados según los casos
        if ($Tipouser != 'compras') {
            if ($showTipo3) {
                $headers = [
                    'Código', 'Fecha', 'Tipo', 'Línea', 'Contrato', 'Asesor / Medido por', 
                    'Material a Reponer', 'Orden Producción', 'Pedido Vidrio', 'Descripción Ocurrido', 
                    'Responsable', 'Cargo', 'Quien Reporta', 'Valor', 'Estado', 'Facturable'
                ];
                $columns = range('A', 'P');
            } else {
                $headers = ['Código', 'Fecha', 'Tipo', 'Línea', 'Contrato', 'Asesor / Medido por', 'Valor', 'Estado', 'Facturable'];
                $columns = range('A', 'I');
            }
        } else {
            if ($showTipo3) {
                $headers = [
                    'Código', 'Fecha', 'Tipo', 'Contrato', 'Asesor / Medido por', 
                    'Material a Reponer', 'Orden Producción', 'Pedido Vidrio', 'Descripción Ocurrido', 
                    'Responsable', 'Cargo', 'Quien Reporta', 'Valor', 'Estado', 'Facturable'
                ];
                $columns = array_merge(range('A', 'O'));
            } else {
                $headers = ['Código', 'Fecha', 'Tipo', 'Contrato', 'Asesor / Medido por', 'Valor', 'Estado', 'Facturable'];
                $columns = range('A', 'H');
            }
        }

        // Asignar encabezados a la hoja
        foreach ($headers as $index => $header) {
            $sheet->setCellValue($columns[$index] . '1', $header);
        }

        // Aplicar estilo al encabezado
        foreach ($columns as $column) {
            $sheet->getStyle($column . '1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle($column . '1')->getFill()->getStartColor()->setARGB($colorHex); // Color azul
            $sheet->getStyle($column . '1')->getFont()->setColor(new Color(Color::COLOR_WHITE));
            $sheet->getStyle($column . '1')->getFont()->setBold(true); // Negrita para los encabezados
        }

        // Ajustar ancho de las columnas
        foreach ($columns as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $valorColumn = null; // Inicializar variable para la columna 'Valor'
        foreach ($headers as $index => $header) {
            if ($header == 'Valor') {
                $valorColumn = $columns[$index];
            }
        }

        // Añadir datos desde la colección de radicados
        $row = 2;
        foreach ($this->radicados as $item) {
            $colIndex = 0; // Inicializar índice de columna
    
            // Asignar valores a las columnas dinámicamente según los encabezados seleccionados
            foreach ($headers as $header) {
                switch ($header) {
                    case 'Código':
                        $sheet->setCellValue($columns[$colIndex] . $row, $item->consecutivo);
                        break;
                    case 'Fecha':
                        $fechaCrea = \Carbon\Carbon::parse($item->fechaCrea)->format('d M, Y');
                        $sheet->setCellValue($columns[$colIndex] . $row, $fechaCrea);
                        break;
                    case 'Tipo':
                        $tipo = '';
                        switch ($item->idTipo) {
                            case 1: $tipo = 'Fabricación'; break;
                            case 2: $tipo = 'Requisición'; break;
                            case 3: $tipo = 'Reposición'; break;
                            case 4: $tipo = 'Suministro'; break;
                            case 5: $tipo = 'Mantenimiento'; break;
                        }
                        $sheet->setCellValue($columns[$colIndex] . $row, $tipo);
                        break;
                    case 'Línea':
                        $linea = '';
                        switch ($item->idLinea) {
                            case 1: $linea = 'Ventaneria vivienda'; break;
                            case 2: $linea = 'Arketipo'; break;
                            case 3: $linea = 'Ventaneria Institucional'; break;
                            case 4: $linea = 'PVC'; break;
                            case 5: $linea = 'Exp Ventaneria'; break;
                            case 6: $linea = 'Exp Arketipo'; break;
                        }
                        $sheet->setCellValue($columns[$colIndex] . $row, $linea);
                        break;
                    case 'Contrato':
                        $sheet->setCellValue($columns[$colIndex] . $row, $item->obra);
                        break;
                    case 'Asesor / Medido por':
                        $sheet->setCellValue($columns[$colIndex] . $row, strtoupper($item->nombreAsesor) . ' / ' . strtoupper($item->nombreMedido));
                        break;
                    case 'Material a Reponer':
                        // if ($item->idTipo == 3) {
                        //     $sheet->setCellValue($columns[$colIndex] . $row, $item->radicado_material_reponer);
                        // }
                        if ($item->idTipo == 3) {
                            $cell = $columns[$colIndex] . $row;
                            $sheet->setCellValue($cell, $item->radicado_material_reponer);
                            // Configurar la alineación a la izquierda
                            $sheet->getStyle($cell)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                        }
                        break;
                    case 'Orden Producción':
                        // if ($item->idTipo == 3) {
                        //     $sheet->setCellValue($columns[$colIndex] . $row, $item->orden_produccion);
                        // }
                        if ($item->idTipo == 3) {
                            $cell = $columns[$colIndex] . $row;
                            $sheet->setCellValue($cell, $item->orden_produccion);
                            // Configurar la alineación a la izquierda
                            $sheet->getStyle($cell)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                        }
                        break;
                    case 'Pedido Vidrio':
                        if ($item->idTipo == 3) {
                            $sheet->setCellValue($columns[$colIndex] . $row, $item->pedido_vidrio);
                        }
                        break;
                    case 'Descripción Ocurrido':
                        if ($item->idTipo == 3) {
                            $sheet->setCellValue($columns[$colIndex] . $row, $item->descripcion_ocurrido);
                        }
                        break;
                    case 'Responsable':
                        if ($item->idTipo == 3) {
                            $sheet->setCellValue($columns[$colIndex] . $row, $item->responsable);
                        }
                        break;
                    case 'Cargo':
                        if ($item->idTipo == 3) {
                            $sheet->setCellValue($columns[$colIndex] . $row, $item->cargo);
                        }
                        break;
                    case 'Quien Reporta':
                        if ($item->idTipo == 3) {
                            $sheet->setCellValue($columns[$colIndex] . $row, $item->quien_reporta);
                        }
                        break;
                    case 'Valor':
                        $sheet->setCellValue($columns[$colIndex] . $row, $item->valorRadicado);
                        break;
                    case 'Estado':
                        // Obtener el estado según el id
                        switch ($item->estado) {
                            case 0: $estado = 'PENDIENTE'; break;
                            case 1: $estado = 'OK TÉCNICO'; break;
                            case 2: $estado = 'EN INGENIERÍA'; break;
                            case 4: $estado = 'OK INGENIERIA'; break;
                            case 5: $estado = 'OK COMERCIAL'; break;
                            case 6: $estado = 'ANULADO'; break;
                            case 7: $estado = 'EN INGENIERÍA'; break;
                            case 8: $estado = 'EN INGENIERÍA'; break;
                            case 9: $estado = 'EN PLANTA'; break;
                            case 11: $estado = 'DESPACHADO'; break;
                            default: $estado = 'Desconocido'; break;
                        }
                        // Verificar el rol del usuario
                        if ($Tipouser == 'compras') {
                            // Para el rol 'compras', ajustar el estado según 'gestionCompras'
                            $estado = $item->gestionCompras != 1 ? 'PENDIENTE' : 'GESTIONADO';
                        }
                        // Establecer el valor en la celda
                        $sheet->setCellValue($columns[$colIndex] . $row, $estado);
                        break;
                    case 'Facturable':
                        // dd($item);
                        $facturable = $item->estadoFacturacion;
                        $sheet->setCellValue($columns[$colIndex] . $row, $facturable);
                        break;
                }
                $colIndex++; // Avanzar al siguiente índice de columna
            }
            $row++;
        }
        // Aplicar formato de moneda a la columna 'Valor' si se ha encontrado
        if ($valorColumn) {
            $sheet->getStyle($valorColumn . '2:' . $valorColumn . ($row - 1))
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);
        }

        // Ajustar el tamaño de las columnas según el contenido
        foreach (range('A', $sheet->getHighestColumn()) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
    
        // Devolver la hoja de cálculo
        return $spreadsheet;
    }



}
