<?php
namespace App\Imports;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType; 
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\BaseReader;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use App\Models\contratos_lines;
use App\Models\contratos_totales;
use App\Models\contratos_lines_historial;
use Illuminate\Support\Facades\Log;
class HojaApuSheet implements ToCollection
{
    protected $idContrato;
    protected $linea;
    protected $opcion;
    protected $idAdjuntoCotizacion;
    public function __construct($idContrato,$linea,$opcion,$idAdjuntoCotizacion)
    {
        $this->idContrato = $idContrato;
        $this->linea = $linea;
        $this->opcion = $opcion;
        $this->idAdjuntoCotizacion = $idAdjuntoCotizacion;
    }
    /**
    * @param Collection $collection
    */
    public function collection(Collection $rows)
    {
        $timezone='America/Bogota';
        date_default_timezone_set($timezone);
        $fechaTime = date("Y-m-d H:i:s");
        $arrayRecord = [];
        $contadorItem = 0;
        $spreadsheet = new Spreadsheet();
        foreach ($rows as $row) {
            //// Log::info('cambio');
            if ($row->filter()->isEmpty()) {
                continue;
            }
            $rowData = [];
            foreach ($row as $cell) {
                if ($cell != null) {
                    if ($cell instanceof \PhpOffice\PhpSpreadsheet\Cell\Cell) {
                        // Verificar si es una fórmula
                        if ($cell->getDataType() == DataType::TYPE_FORMULA) {
                            // Obtener el valor calculado de la fórmula
                            $value = $cell->getCalculatedValue();
                        } else {
                            // Obtener el valor estático de la celda
                            $value = $cell->getValue();
                        }
                    } elseif (is_string($cell)) {
                        $value = $cell;
                    } elseif (is_int($cell) || is_float($cell)) {
                        $value = (string) $cell;
                    } elseif (is_numeric($cell)) {
                        // Si la celda es un número, mantenlo como número
                        $value = (string)$cell;
                    } else {
                        // Manejar otros tipos de celdas
                        $value = $cell;
                    }
                    if ($value == "Ref") {
                        $contadorItem++;
                    }
                    $rowData[] = $value;
                }else{
                    //este cambio fue hecho
                    $rowData[] = null;
                }
            }
            array_push($arrayRecord, $rowData);
        }
        $jsonData = json_encode($arrayRecord);
        //todo el json completo
        $data = json_decode($jsonData);

        // Log::info('-------darray------');
        // Log::info($data);
      

        $colorApu='Sin Color';
        // if ($data[7][0]=='ref') {
        //     $colorApu=$data[6][0]
        // }elseif ($data[6][0]=='ref') {
        //     $colorApu=$data[5][0]
        // }

        // Log::info( $data[7][0]);
        for ($i = 1; $i < 10; $i++) {
            // Verificar si el elemento actual es "ref"
            if ($data[$i][0] == 'Ref') {
                // Si es "ref", tomar el color de la posición anterior en el arreglo
                $colorApu = $data[$i - 1][0];
                // Log::info('-------color------');
                // Log::info($colorApu);
                break; // Terminar el bucle una vez que se encuentre la referencia
            }else {
                // Log::info('-------posicion color------');
                // Log::info($i);
            }
        }
        // // Define a function to filter out arrays with null values at positions 0 and 1
        // $filterFunction = function ($item) {
        //     return !(
        //         is_array($item)
        //         && count($item) >= 2
        //         && $item[0] === null
        //         && $item[1] === null
        //     );
        // };
        // // Use array_filter to apply the filter function to each sub-array in $data
        // $filteredData = array_map(function ($subArray) use ($filterFunction) {
        //     return array_filter($subArray, $filterFunction);
        // }, $data);
        // // Remove empty sub-arrays
        // $filteredData = array_filter($filteredData);
        // // Reindex the array after filtering if needed
        // $data = array_values($filteredData);
        // Define una función para filtrar los arrays donde la posición 10 es nula
        $filterFunction = function ($item) {
            return !($item[9] === null && $item[2] === null);
        };
        // Utiliza array_filter para aplicar la función de filtro a cada sub-array en $data
        $filteredData = array_filter($data, $filterFunction);
        // Reindexa el array después de filtrar si es necesario
        $data = array_values($filteredData);
        $filterFunction = function ($item) {
            return !($item[8] === null);
        };
        // Utiliza array_filter para aplicar la función de filtro a cada sub-array en $data
        $filteredData = array_filter($data, $filterFunction);
        // Reindexa el array después de filtrar si es necesario
        $data = array_values($filteredData);
        // Log::info('-------data------');
        // Log::info($data);
        $dataArray = $data; // Tu array de datos aquí

        // Log::info('-------encontrar color------');
        // Log::info($posicionRef);
      

        $result =$dataArray;
        // Función para encontrar la posición de 'Ref' en el subarray
            function encontrarPosicionRef($subarray) {
                foreach ($subarray as $posicion => $valor) {
                    if ($valor === 'Ref') {
                        return $posicion;
                    }
                }
                return false; // Si no se encuentra 'Ref'
            }
        // Bucle para recorrer el array
        foreach ($result as $indice => $subarray) {
            $posicionRef = encontrarPosicionRef($subarray);
            if ($posicionRef !== false) {
                // Eliminar las posiciones anteriores
                $result = array_slice($result, $indice);
                break;
            }
        }

         
          



        $jsonResultados = [];
        for ($i = 1; $i < count($result); $i++) {
            $claves = $result[0];
            $agrupacionItem = $result[$i];
            // Calcula la diferencia de elementos entre los dos arrays
            $diff = count($claves) - count($agrupacionItem);
            for ($k = 0; $k < $diff; $k++) {
                $agrupacionItem[] = null;
            }
            $jsonResultado = array_combine($claves, $agrupacionItem);
            $jsonResultados[] = $jsonResultado;
        }
        // Log::info('-------jsonResultados------');
        // Log::info($jsonResultados);
        $jsonFinal = json_encode($jsonResultados, JSON_PRETTY_PRINT);
        $datos = json_decode($jsonFinal, true);
        $datosFiltrados = array_filter($datos, function ($elemento) {
            return !array_key_exists('Kilos', $elemento) || $elemento['Kilos'] !== null;
        });
        $datosFiltrados = array_values($datosFiltrados);
        // Log::info('-------xxxxx------');
        // Log::info($datosFiltrados);
           //revision de los item para que no cargue campos con formulas en el valor unitario
        $contadorItemRevision=1;
        $contadorfallas=0;
        $ItemswithFormula='<p>Se encontró algo inusual. Por favor, revisa tu cotización en el(los) ítem(s):</p> ';
        $tiene_formula=0;
        foreach ($datosFiltrados as $item) {
            if ($contadorfallas < 5) {
                # code...
                // Obtener la clave y el valor de cada ítem
                foreach ($item as $key => $value) {   
                    // Log::info($key);
                    switch ($key) {
                        case 'Total':
                            // Verificar si el valor contiene el símbolo "="
                            if (strpos($value, '=') !== false) {
                                $tiene_formula = 1;
                                // Aquí puedes hacer algo adicional si el valor contiene "="
                                $ItemswithFormula.='<div class="alert alert-danger alert-dismissible shadow fade show mb-xl-1" role="alert">
                                                        <strong>item '.$contadorItemRevision.' ! </strong> tiene formula </b>en el total!
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                    </div>';
                                // $ItemswithFormula.='<p>'.$contadorItemRevision.' - el item tiene formula</p> ';
                                $contadorfallas++;
                            } else if (strpos($value, 'Total') !== false) {
                                $tiene_formula = 1;
                                // Aquí puedes hacer algo adicional si el valor contiene "="
                                $ItemswithFormula.='<div class="alert alert-danger alert-dismissible shadow fade show mb-xl-1" role="alert">
                                                        <strong>item '.$contadorItemRevision.' ! </strong> tiene el texto "Total" </b>en el total!
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                    </div>';
                                // $ItemswithFormula.='<p>'.$contadorItemRevision.' - el item tiene formula</p> ';
                                $contadorfallas++;
                            }else{
                                  // Verificar si $value es un número
                                if (is_numeric($value)) {
                                    $value = floatval($value);
                                    $value = number_format($value, 0, '.', '');
                                } else {
                                // Si $value no es un número, es una cadena de texto
                                // Aquí puedes hacer lo que necesites con valores que no son numéricos
                                    $tiene_formula = 1;  
                                    $ItemswithFormula.='<div class="mb-1 alert alert-danger alert-dismissible shadow fade show mb-xl-0" role="alert">
                                                            <strong>item '.$contadorItemRevision.'!</strong> Tiene  texto en lugar de un valor
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>';
                                    $contadorfallas++;
                                }                             
                            }
                        break;
                    }
                } 
                $contadorItemRevision++;
            }
        }  
        if ($tiene_formula==1) {
            session(['tiene_formula' => $tiene_formula]);
            session(['ItemswithFormula' => $ItemswithFormula]);
            // session(['ItemswithFormula' => 'Posibles causas Por las que no sube la cotizacion 1-formulas en los campos 2-Total en cero']);
            return false;
        }
        // dd($datosFiltrados);
        for ($i=0; $i < count($datosFiltrados); $i++) { 
            $datos=$datosFiltrados[$i];
            //  dd($datos);
            $registro = new contratos_lines();
            if (isset($datos['Ref'])) {
                $Ref=$datos['Ref'];
                $registro->campo1='Ref';
                $registro->campo2=$Ref;
            }
            if (isset($datos['Ubicación'])) {
                $ubicacion=$datos['Ubicación'];
                $registro->campo7='Ubicacion';
                $registro->campo8=$ubicacion;
            }
            if (isset($datos['Descripción'])) {
                $descripcion=$datos['Descripción'];
                $registro->campo25='Descripcion';
                $registro->campo26=$descripcion;
            }
            if (isset($datos['Ancho '])) {
                $Ancho=$datos['Ancho '];
                $registro->campo9='Ancho';
                $registro->campo10=$Ancho;
            }
            if (isset($datos['Ancho'])) {
                $Ancho=$datos['Ancho'];
                $registro->campo9='Ancho';
                $registro->campo10=$Ancho;
            }
            if (isset($datos['alto'])) {
                $Alto=$datos['alto'];
                $registro->campo11='Alto';
                $registro->campo12=$Alto;
            }
            if (isset($datos['Alto'])) {
                $Alto=$datos['Alto'];
                $registro->campo11='Alto';
                $registro->campo12=$Alto;
            }
            if (isset($datos['Area'])) {
                $Area=$datos['Area'];
                $registro->campo15='Area';
                $registro->campo16=$Area;
                $registro->saldoM2=$Area;
                $registro->areaOriginal=$Area;
            }
            if (isset($datos['Cristal'])) {
                $vidrio=$datos['Cristal'];
                $registro->campo23='Cristal';
                $registro->campo24=$vidrio;
            }
            if (isset($datos['Vlr. Unit'])) {
                $valorUnitario=$datos['Vlr. Unit'];
                $registro->campo17='Precio unit.';
                $registro->campo18=$valorUnitario;
                $registro->precioUnitarioOriginal=$valorUnitario;
            }
            if (isset($datos['Cant'])) {
                $Cantidad=$datos['Cant'];                
                $registro->campo13='Cantidad';
                $registro->campo14=$Cantidad;
                $registro->saldoCantidad=$Cantidad;
                $registro->cantidadOriginal=$Cantidad;
            }
            if (isset($datos['Vlr. m²'])) {
                $preciom2=$datos['Vlr. m²'];
                $registro->campo21='Precio $/m2';
                $registro->campo22=$preciom2;
                $registro->preciom2Original=$preciom2;
            }
            if (isset($datos['Total'])) {
                $Total=$datos['Total'];
                $registro->campo19='Precio total';
                $registro->campo20=$Total;
                $registro->precioTotalOriginal=$Total;
            }
            if (isset($datos['m²'])) {
                $m2=$datos['m²'];
                $registro->campo30=$m2;
                $registro->campo16=$m2;
                $registro->saldoM2=$m2;
                $registro->areaOriginal=$m2;
            }
            if (isset($datos['Costo'])) {
                $Costo=$datos['Costo'];
                // $registro->campo31='Costo';
                $registro->campo32=$Costo;
            }
            if (isset($datos['Costo+AIU'])) {
                $CostoAiu=$datos['Costo+AIU'];
                // $registro->campo33='Costo+AIU';
                $registro->campo34=$CostoAiu;
            }
            if (isset($datos['Venta'])) {
                $Venta=$datos['Venta'];
                // $registro->campo35='Venta';
                $registro->campo36=$Venta;
            }
            if (isset($datos['Desc'])) {
                $Desc=$datos['Desc'];
                // $registro->campo37='Descuento';
                $registro->campo38=$Desc;
            }
            if (isset($datos['Iva'])) {
                $Iva=$datos['Iva'];
                // $registro->campo39='Iva';
                $registro->campo40=$Iva;
            }
            if (isset($datos['AIU'])) {
                $AIU=$datos['AIU'];
                // $registro->campo41='AIU';
                $registro->campo42=$AIU;
            }
            if (isset($datos['Tipo Iva'])) {
                $TipoIva=$datos['Tipo Iva'];
                // $registro->campo43='Tipo Iva';
                $registro->campo44=$TipoIva;
            }
            if (isset($datos['Kilos'])) {
                $Kilos=$datos['Kilos'];
                // $registro->campo45='Kilos';
                $registro->campo46=$Kilos;
            }
            if (isset($datos['Kilo'])) {
                $Kilo=$datos['Kilo'];
                // $registro->campo47='Kilo';
                $registro->campo48=$Kilo;
            }
            if (isset($datos['Vlr. Kilo'])) {
                $valorKilo=$datos['Vlr. Kilo'];
                // $registro->campo49='Vlr. Kilo';
                $registro->campo50=$valorKilo;
            }
            $registro->idContrato=$this->idContrato;
            $registro->idLinea=$this->linea;
            $registro->idAdjuntoCotizacion=$this->idAdjuntoCotizacion;
            $registro->color=$colorApu;
            $registro->linea_8=$colorApu;
            $registro->save();

            $opcion = $this->opcion;
            
            /*
                solo se crea historial para cotizacion INICIAL, 
                para ADICIONALES se crea desde CrearHistorialItem en ContratosController
            */
            if ($opcion != 'nueva') {
                // Guardar el registro en la tabla contratos_lines_historial
                $registro_historial = new contratos_lines_historial();
                $registro_historial->id_contrato = $this->idContrato;
                $registro_historial->id_contrato_line = $registro->id;
                $registro_historial->tipo = ($opcion === 'nueva') ? 3 : 1; // 1=cot inicial, 3=adicional
                $registro_historial->json = json_encode($datos);
                $registro_historial->descripcion = '+' . $registro->campo14;
                $registro_historial->color = $colorApu;
                $registro_historial->estado = 1;
                $registro_historial->id_usuario_crea = Auth()->id();
                $registro_historial->created_at = date('Y-m-d H:i:s');
                $registro_historial->id_usuario_modifica = Auth()->id();
                $registro_historial->updated_at = date('Y-m-d H:i:s');
                $registro_historial->cantidad = $registro->campo14;
                $registro_historial->area = $registro->campo16;
                $registro_historial->precio_total = $registro->campo20;
                $registro_historial->color = $colorApu;
                $registro_historial->save();
                // ------
            }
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
}
