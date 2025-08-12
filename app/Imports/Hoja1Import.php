<?php
namespace App\Imports;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use App\Models\json_productos;
use App\Models\contratos_lines;
use App\Models\contratos_totales;
use App\Models\contratos_lines_historial;
use Illuminate\Support\Facades\Log;
class Hoja1Import implements ToCollection,WithCustomValueBinder
{
    protected $idContrato;
    protected $opcion;
    protected $idAdjuntoCotizacion;
    public function __construct($idContrato,$opcion,$idAdjuntoCotizacion)
    {
        $this->idContrato = $idContrato;
        $this->opcion = $opcion;
        $this->idAdjuntoCotizacion = $idAdjuntoCotizacion;
    }
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        // Lógica de importación para la hoja 1
        // Procesa los datos de la hoja 1 según tus requisitos
        // Puedes acceder a los datos de cada fila mediante $rows
        // Ejemplo: Iterar sobre las filas e imprimir los valores
        $arrayRecord = [];
        $contador=0;
        foreach ($rows as $row) {
            if ($row->filter()->isEmpty()) {
                continue;
            }
            // dd($row);
            // $rowData = [];
            // foreach ($row as $cell ) {
            //     // if ($cell!=null) {
            //     //     dd($cell);
            //     //     # code...
            //     // }
            //     // $rowData[] = $this->getCellData($cell);
            //     $cellData = $this->getCellData($cell);
            //     // $cellData =$cell->getFormattedValue();
            //     if (!is_null($cellData)) {
            //         $rowData[] = $cellData;
            //     }
            // }
            // // $arrayRecord[] = $rowData;
            // if (!empty($rowData)) {
            //     $arrayRecord[] = $rowData;
            // }
            // $actualizarRegistro=contratos_lines::find($idCreacion);
            if ($contador!=0) {
                $actualizarRegistro= new contratos_lines;
                $actualizarRegistro->campo1='item';
                $actualizarRegistro->campo2=$row[0];
                $actualizarRegistro->campo4=$row[2];
                $actualizarRegistro->campo5='Codigó';
                $actualizarRegistro->campo6=$row[1];           
                $actualizarRegistro->campo13='Cantidad';
                $actualizarRegistro->campo14=$row[5];
                $actualizarRegistro->campo17='Precio unit.';
                $actualizarRegistro->campo18=$row[6];
                $actualizarRegistro->campo19='Precio total';
                $actualizarRegistro->campo20= $row[7];   
                if ($row[3]!=null) {
                    $actualizarRegistro->linea_7=$row[3];
                }
                if ($row[4]!=null) {
                    $actualizarRegistro->linea_8=$row[4];
                }
                $actualizarRegistro->idContrato=$this->idContrato;
                $actualizarRegistro->idAdjuntoCotizacion=$this->idAdjuntoCotizacion;
                $actualizarRegistro->idLinea=2;
                $actualizarRegistro->tipoLiquidacion = 2;
                $actualizarRegistro->save();

                $json = [
                    'tipo' => 'arketipo',
                    'item' => $actualizarRegistro->campo2,
                    'descripcion' => $actualizarRegistro->campo4,
                    'codigo' => $actualizarRegistro->campo6,
                    'cantidad' => $actualizarRegistro->campo14,
                    'precio_total' => $actualizarRegistro->campo20,
                ];

                $opcion = $this->opcion;

                /*
                    solo se crea historial para cotizacion INICIAL, 
                    para ADICIONALES se crea desde CrearHistorialItem en ContratosController
                */
                if ($opcion != 'nueva') {
                    // Guardar el registro en la tabla contratos_lines_historial
                    $registro_historial = new contratos_lines_historial();
                    $registro_historial->id_contrato = $this->idContrato;
                    $registro_historial->id_contrato_line = $actualizarRegistro->id;
                    $registro_historial->tipo = ($opcion === 'nueva') ? 3 : 1; // 1=cot inicial, 3=adicional
                    $registro_historial->json = json_encode($json);
                    $registro_historial->descripcion = '+' . $actualizarRegistro->campo14;
                    $registro_historial->color = null;
                    $registro_historial->estado = 1;
                    $registro_historial->id_usuario_crea = Auth()->id();
                    $registro_historial->created_at = date('Y-m-d H:i:s');
                    $registro_historial->id_usuario_modifica = Auth()->id();
                    $registro_historial->updated_at = date('Y-m-d H:i:s');
                    $registro_historial->cantidad = $actualizarRegistro->campo14;
                    $registro_historial->area = null;
                    $registro_historial->precio_total = $actualizarRegistro->campo20;
                    $registro_historial->color = null;
                    $registro_historial->save();
                    // ------
                }
            }
            $contador++;
        }
        $precioTotalContrato = contratos_totales::where('idContrato', $this->idContrato)->first();
        if ($precioTotalContrato) {
                // Si ya existe un registro, actualiza el precio total
                if ($this->opcion  !='reemplazar') {                   
                    $totalOld=$precioTotalContrato->precio_total;
                }else{
                    $totalOld=0;
                }              
                $registrosLines = DB::table('contratos_lines')->where('idContrato', $this->idContrato)->select('campo20')->get();
                $valorsumado = $registrosLines->sum('campo20');              
                $precioTotalContrato->precio_total =$valorsumado;
                $precioTotalContrato->subTotal = $valorsumado;                 
                $precioTotalContrato->save();
            } else {
                // Si no existe un registro, crea uno nuevo
                $nuevoPrecioTotalContrato = new contratos_totales();
                $nuevoPrecioTotalContrato->idContrato = $this->idContrato;             
                $registrosLines = DB::table('contratos_lines')->where('idContrato', $this->idContrato)->select('campo20')->get();
                $valorsumado = $registrosLines->sum('campo20');              
                $nuevoPrecioTotalContrato->precio_total = $valorsumado;
                $nuevoPrecioTotalContrato->subTotal = $valorsumado;
                $nuevoPrecioTotalContrato->save();
            }
    }
    public function bindValue(Cell $cell, $value)
    {
        // Aquí puedes manipular el valor antes de que sea añadido a la celda
        // Si deseas obtener el valor calculado de la celda, puedes hacerlo aquí
        if ($cell->isFormula()) {
            return $cell->getCalculatedValue();
        }
        return $value;
    }
    private function getCellData($cell)
    {
        if ($cell != null) {
            if ($cell instanceof Cell) {
                // dd('ingrese por aca');
                if ($cell->isFormula() && !is_string($cell)) {
                    return $cell->getCalculatedValue();
                } else {
                    return $cell->getValue();
                }
            } elseif (is_string($cell) || is_numeric($cell)) {
                return (string) $cell;
            } else {
                return null;
            }
        } else {
            return null;
        }
    }
}
