<?php
namespace App\Imports;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use App\Models\json_productos;
use App\Models\contratos;
use App\Models\contratos_lines;
use App\Models\contratos_totales;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType; 
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\BaseReader;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use stdClass;
class ProductosImport implements ToCollection, WithStartRow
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
        try {
        Log::info('datos iniciales');
        // Log::info($data);
        // dd($rows);   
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
                    if ($value == "Item") {
                        $contadorItem++;
                    }
                    $rowData[] = $value;
                }
            }
            array_push($arrayRecord, $rowData);
        }
        $jsonData = json_encode($arrayRecord);
        //todo el json completo
        $data = json_decode($jsonData);
        // Filtrar elementos nulos
        $data = array_filter($data, function ($value) {
            return !is_null($value);
        });
        //  dd($data);
        $data = array_values($data);
        //  dd($data);
        $dataArray = $data; // Tu array de datos aquí
        $grupos = [];
        $grupoActual = [];
        foreach ($dataArray as $item) {
            if (isset($item[0]) && $item[0] === "Item") {
                // Si encontramos la palabra "Item", creamos un nuevo grupo y reiniciamos el grupo actual
                if (!empty($grupoActual)) {
                    $grupos[] = $grupoActual;
                    $grupoActual = [];
                }
            }
            // Agregamos el item actual al grupo actual
            $grupoActual[] = $item;
        }
        // Agregamos el último grupo al array de grupos (si hay algún item en el grupo actual)
        if (!empty($grupoActual)) {
            $grupos[] = $grupoActual;
        }
        foreach ($grupos as &$grupo) {
            // Filtrar los elementos para dejar solo los que tengan posiciones mayores a 7 y menores que 10
            $grupo = array_filter($grupo, function ($item, $key) {
                return $key > 5 && $key < 9;
            }, ARRAY_FILTER_USE_BOTH);
        }
        // Mostrar el resultado obtenido
        unset($grupos[0]);
        foreach ($grupos as &$grupo) {
            // Filtrar los elementos para dejar solo los que tengan posiciones mayores a 7 y menores que 10
            $grupo = array_filter($grupo, function ($item, $key) {
                return $key > 5 && $key < 9 && strpos($item[0], "Notas: Los precios unitarios NO INCLUYEN IVA") === false;
            }, ARRAY_FILTER_USE_BOTH);
        }
        $grupos = array_filter($grupos);
        $grupos = array_values($grupos);
        $searchValue = "Consolidado de carpinteria en aluminio con acabado:";
        $desiredValue = null;
        foreach ($data as $item) {
            if (isset($item[0]) && $item[0] === $searchValue && isset($item[1])) {
                $desiredValue = $item[1];
                break;
            }
        }
        //eliminar valor innecesairos que afectan la toma de cada item
        foreach ($data as $index => $subArray) {
            foreach ($subArray as $key => $value) {
                if ($value === "x" || $value === "$" || $value === "") {
                    unset($data[$index][$key]);
                    //reordenar indices para que no afecte la toma de datos
                    $data[$index] = array_values($data[$index]);
                    break;
                }
            }
        }  
        //eliminar campos vacios
        $data1 = array_filter($data);
        $data2 = array_values($data1);
        //quitar datos vacios
        $data = array_filter($data2, function ($value) {
            return $value !== null && $value !== "";
        });      
        $array = [];
        $contador = 0;
        $contadorItem = 0;
        $arrayPosicion = [];
        //obtener las posciones donde aparezca item  y mas 7 seria todo el item
        foreach ($data as $subarray) {
            // $arrayITem=[];
            if ($subarray[0] == "Item") {
                $contadorItem++;
                array_push($arrayPosicion, $contador);
            }
            $contador++;
        }
        $contador = 0;
        $iteracion = 0;
        $arrayItems = [];
        $concatenado = "";
        $conta = count($arrayPosicion);
        for ($i = 0; $i < $conta; $i++) {
            $arrayJson = [];
            $posicion = $arrayPosicion[$i];
            // $concatenado.=" ".$posicion;
            //el contenido del item abarca 7 posiciones de array
            $contador = $posicion;
            $contadorFinal = $posicion + 9;
            // dd($contadorFinal);
            for ($j = $contador; $j <= $contadorFinal; $j++) {
                if (isset($data[$j])) {
                    $dato = $data[$j];
                    array_push($arrayJson, $dato);
                }
            }
            array_push($arrayItems, $arrayJson);
        }
        $datax = json_encode($arrayItems);
        $arrayItems = json_decode($datax, true);
        //nuevamente quitando campos vacios
        $arrayItems = array_filter($arrayItems);
        $arrayItems = array_values($arrayItems);
        $nuevoarray = array_filter($arrayItems, function ($value) {
            return $value !== null && $value !== "";
        });
        $nuevoarray = array_values($nuevoarray);      
        // $datosAgrupados = array_reduce($nuevoarray, function($resultado, $elemento) {
        //     $item = null;
        //     foreach ($elemento as $subelemento) {
        //         for ($i = 0; $i < count($subelemento); $i += 2) {
        //             $key = isset($subelemento[$i]) ? strval($subelemento[$i]) : "campo";
        //             $value = $subelemento[$i + 1] ?? null;
        //             if ($key == 'Item') {
        //                 $item = $value;
        //                 $resultado[$item] = [];
        //                 $resultado[$item][$key] = $value; 
        //             } else {
        //                 $resultado[$item][$key] = $value ?? 'sin definir';
        //             }
        //         }
        //     }
        //     return $resultado;
        // }, []);
        //LONUEVO
        foreach ($nuevoarray as $elemento) {
            $item = null;
            $detalle = [];
            foreach ($elemento as $subelemento) {
                for ($i = 0; $i < count($subelemento); $i += 2) {
                    $key = isset($subelemento[$i]) ? strval($subelemento[$i]) : "campo";
                    $value = $subelemento[$i + 1] ?? null;
                    if ($key == 'Item') {
                        $item = $value;
                        $detalle[$item] = [];
                        $detalle[$item][$key] = $value;
                    } else {
                        $detalle[$item][$key] = $value ?? 'sin definir';
                    }
                }
            }
            $datosAgrupadosNuevo[] = $detalle;
        }
        // Log::info('----datosAgrupadosNuevo-----');
        // Log::info($datosAgrupadosNuevo);
        $nuevosDatosAgrupados=[];
        $contadorkey=0;
        foreach ($datosAgrupadosNuevo as $item => $detalle) {
            foreach ($detalle as $key => $value) {
                if (count($value) > 8) {
                    // Log::info('--------posicion-----');
                    // Log::info($contadorkey);
                    // Log::info('--------item-----');
                    // Log::info($value);
                    $nuevosDatosAgrupados[$contadorkey] = $value;
                    $contadorkey++;
                }
            }
        }
        $nuevosDatosAgrupados = array_values($nuevosDatosAgrupados);      
        $datosObjetos = [];
        $datosAgrupados=$nuevosDatosAgrupados;
        // Log::info('Array');
        // Log::info($datosAgrupados);
        //LONUEVO FIN
        foreach ($datosAgrupados as $item) {
            $objeto = new stdClass();
            foreach ($item as $clave => $valor) {
                $objeto->$clave = $valor;
            }
            $datosObjetos[] = $objeto;
        }
        $jsonData = json_encode($datosObjetos);
        // Log::info('Array');
        // Log::info($jsonData);
        // Crear un nuevo modelo y asignar el JSON
        $modelo = new json_productos();
        $modelo->json_data = $jsonData;
        // Guardar el modelo
        $modelo->save();
        $data = json_decode($jsonData, true);
        $jsonDB=json_encode($data);
        //inicializar variable 
        $totalPrecio=0;
        //arrray para guardar los ids de creacion de productos contratos para
        //ser usado al final y agregar colores 
        $arrayidsNuevosProductos=[];
        // Recorrer cada ítem
        $registroContrato=contratos::find($this->idContrato);
        if (is_numeric($desiredValue)) {
            # code...
        }else{
            $registroContrato->color=$desiredValue;
        }
        $registroContrato->save();
        $contondorTemporal=0;
        //revision de los item para que no cargue campos con formulas en el valor unitario
        $contadorItemRevision=1;
        $contadorfallas=0;
        $ItemswithFormula='Se encontró algo inusual. Por favor, revisa tu cotización en el(los) ítem(s): ';
        $tiene_formula=0;


        // Log::info('Array');
        // Log::info($data);

        foreach ($data as $itemRevision) {
            if ($contadorfallas < 5) {
                # code...
                // Obtener la clave y el valor de cada ítem
                $nombreItem="";   
                foreach ($itemRevision as $key => $value) {                          
                    switch ($key) {           
                        case 'Item':        
                            $nombreItem=$value;
                        break;             
                        case 'Precio unit.':
                            if (strpos($value, '=') !== false) {
                                // Log::info('----el error-----');
                                // Log::info($value);
                                $tiene_formula = 1;
                                // Aquí puedes hacer algo adicional si el valor contiene "="   
                                // .$contadorItemRevision
                                $ItemswithFormula.='<div class=" alert alert-danger alert-dismissible shadow fade show mb-xl-1" role="alert">
                                                        <strong>item :'.$nombreItem.' ! </strong> tiene formula </b>en el Precio unit!
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                    </div><br>';
                                // $ItemswithFormula.='<p>'.$contadorItemRevision.' - el item tiene formula</p> ';
                                $contadorfallas++;
                            }else{
                                if (is_numeric($value)) {
                                    // $value = floatval($value);
                                    // $value = number_format($value, 0, '.', '');
                                } else {
                                // Si $value no es un número, es una cadena de texto
                                // Aquí puedes hacer lo que necesites con valores que no son numéricos
                                    $tiene_formula = 1;  
                                    $ItemswithFormula.='<div class="mb-1 alert alert-danger alert-dismissible shadow fade show mb-xl-0" role="alert">
                                                            <strong>item '.$nombreItem.'!</strong> Tiene  texto en lugar de un valor unit!
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>';
                                    $contadorfallas++;
                                } 
                            }   
                            $value = floatval($value);
                            $value=number_format($value, 0, '.', '');
                            // else ($value==0) {
                                // $tiene_formula=1; 
                                // $ItemswithFormula.=''.$contadorItemRevision.' | ';
                            // }
                        break;
                    }
                } 
                $contadorItemRevision++;
            }
        }  
        if ($tiene_formula==1) {
            session(['tiene_formula' => $tiene_formula]);
            session(['ItemswithFormula' => $ItemswithFormula]);
            return false;
        }
        $contadorItem=1;
        $arrayDescripciones = []; // Declarar $arrayDescripciones fuera de la función anónima
        if (!empty($data)) {
        // Iterar a través del array algunos campos no tiene clave y esos todos van en la descripcion
            array_walk($data, function (&$value, $key) {
                    // Encontrar claves con el valor "sin definir"
                    $clavesSinDefinir = array_keys($value, 'sin definir');
                    $buscar = array('Ubicacion', 'm2 vidrio', 'Vidrio','Serie');
                    $clavesSinDefinir = array_filter($clavesSinDefinir, function($valor) use ($buscar) {
                        return !in_array($valor, $buscar);
                    });             
                    // is_numeric($clavesSinDefinir[$i]) && !is_string($clavesSinDefinir[$i]) &&
                    if (is_array($clavesSinDefinir) && count($clavesSinDefinir) > 0) {
                        for ($i=0; $i < count($clavesSinDefinir) ; $i++) { 
                            if (isset($clavesSinDefinir[$i])) {                            
                                if (intval($clavesSinDefinir[$i]) > 0) {
                                    unset($clavesSinDefinir[$i]);
                                }
                            }
                        }
                    }  
                    if (is_array($clavesSinDefinir) && count($clavesSinDefinir) > 0) {
                        foreach ($clavesSinDefinir as $keyx => $valor) {
                            if (strpos($valor, '=+') !== false) {
                                unset($clavesSinDefinir[$keyx]);
                            }
                        }
                    }
                    if (is_array($clavesSinDefinir) && count($clavesSinDefinir) > 0) {
                        foreach ($clavesSinDefinir as $keyx => $valor) {
                            if (strpos($valor, '=') === 0) { // Cambio en la condición
                                unset($clavesSinDefinir[$keyx]);
                            }
                        }
                    }
                    
                    // Crear una nueva clave "Descripcion" con los nombres de las claves respectivas
                    $value['Descripcion'] = implode(' ', $clavesSinDefinir);
                    // Eliminar las claves con el valor "sin definir"
                    foreach ($clavesSinDefinir as $clave) {
                        unset($value[$clave]);
                    }
            });
        }
        foreach ($data as $item) {
            $preciom2calculado = 0;




            //se presento que  no tomaba la descripcion en algunas cotizacion tomo todas la llaves 
            //el nombre del la variable en el json y las concateno si cumple que tenga mas de 13 caracteres
            $descripcionOpcional="";

            //  Log::info('item--');
            // Log::info($item);
            if (empty($item->Descripcion)) {       
                foreach ($item as $key => $value) { 
                    
                    // $cleanedKey = preg_replace('/\s+/', '', $key);
                    // // if (preg_match('/[^0-9.]/', $cleanedKey)) {
                    // $onlyLetters = str_replace(['.', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], '', $cleanedKey);

                    if ($value!="sin definir") {
                    
                        // Log::info($onlyLetters);
                        if (strlen($key) > 13 &&  $key!="Notas: Los precios unitarios NO INCLUYEN IVA") {
                            // Concatenate the value to the descripcion variable
                            $descripcionOpcional .= '  **** '.$value . ' '; // Add a space for separation
                        }
                    }              
                }

            }

            //crear cada item   lines osea tabla hija 
            $registro=contratos_lines::create([
                'json'=>json_encode($item),
                'idContrato'=>$this->idContrato,
                'idLinea'=>$this->linea,
                'color'=>$desiredValue,
                'created_at'=>$fechaTime,
            ]);

            if ($registro) {                
                $idCreacion = $registro->id;
                array_push($arrayidsNuevosProductos,$idCreacion);
            };
            $cont=1;  
            $actualizarRegistro=contratos_lines::find($idCreacion);
            $actualizarRegistro->campo7='Ubicacion';
            $actualizarRegistro->campo8='Sin difinir';
            // Obtener la clave y el valor de cada ítem
            foreach ($item as $key => $value) {          
                switch ($key) {
                    case 'Item':
                        $actualizarRegistro->campo1=$key;
                        $actualizarRegistro->campo2=$value;
                        break;
                    case 'Serie':
                        $actualizarRegistro->campo3=$key;
                        $actualizarRegistro->campo4=$value;
                    break;
                    case 'Tipo':
                        $actualizarRegistro->campo5=$key;
                        $actualizarRegistro->campo6=$value;
                    break;
                    case 'Ubicacion':
                        $actualizarRegistro->campo7=$key;
                        $actualizarRegistro->campo8=$value;
                    break;
                    case 'L':
                        $actualizarRegistro->campo9=$key;
                        $actualizarRegistro->campo10=$value;
                        $lcalculado=$value;
                    break;
                    case 'H':
                        $actualizarRegistro->campo11=$key;
                        $actualizarRegistro->campo12=$value;
                        $hcalculado=$value;
                    break;
                    case 'Cantidad':
                        $actualizarRegistro->campo13=$key;
                        $actualizarRegistro->campo14=$value;
                        //Nuevo
                        $actualizarRegistro->saldoCantidad=$value;
                        //---
                        $cantidadCalculado=$value;
                    break;
                    case 'Area {m2}':
                        $actualizarRegistro->campo15=$key;
                        $value = floatval($value);
                        $value=number_format($value, 2, '.', '');
                        $actualizarRegistro->campo16=$value;
                        $actualizarRegistro->saldoM2= $value;
                        $aream2Calculada=$value;
                    break;
                    case 'Precio unit.':
                        $actualizarRegistro->campo17=$key;
                        if (is_numeric($value)) {
                            $actualizarRegistro->campo18=$value;
                        }else{
                            $value = floatval($value);
                            $value=number_format($value, 0, '.', '');                   
                            $actualizarRegistro->campo18=$value;
                        }
                        $precioUnitarioCalculado=$value;
                    break;
                    case 'Precio total':
                        $actualizarRegistro->campo19=$key;
                        if (is_numeric($value)) {
                            $actualizarRegistro->campo20=$value;
                        }else{
                            $value = floatval($value);
                            $value=number_format($value, 0, '.', '');                        
                            $actualizarRegistro->campo20=$value;
                        }
                        $totalPrecio=$value;
                        $precioTotalCalculado=$value;
                    break;
                    case 'Precio $/m2':
                        $actualizarRegistro->campo21=$key;
                        $value = floatval($value);
                        $value=number_format($value, 0, '.', '');
                        $actualizarRegistro->campo22=$value;
                        $preciom2calculado=$value;
                    break;
                    case 'Vidrio':
                        $actualizarRegistro->campo23=$key;
                        $actualizarRegistro->campo24=trim($value);
                    break;
                    case 'Descripcion':
                        $actualizarRegistro->campo25=$key;
                        if ($value=="") {
                            # code...
                            $actualizarRegistro->campo26=addslashes($value).$descripcionOpcional;
                        }else{
                            $actualizarRegistro->campo26=addslashes($value);
                        }
                    break;
                    case 'm2 vidrio':
                        $actualizarRegistro->campo27=$key;
                        $value = str_replace(',', '.', $value);
                        if (is_numeric($value)) {
                            $value=number_format($value, 2, '.', '');
                        }else{
                            $value=0;
                        }
                        $actualizarRegistro->campo28=$value;
                    break;          
                }
            } 
            if ($actualizarRegistro->campo16==0) {
                $m2Nuevo=floatval($lcalculado)*floatval($hcalculado)*floatval($cantidadCalculado)/1000000;
                $m2Nuevo=number_format($m2Nuevo, 2, '.', '');
                $actualizarRegistro->campo16=$m2Nuevo;
                $actualizarRegistro->saldoM2= $m2Nuevo;
            }
            //calcular  precio unitario si el valor es cero
            if ($actualizarRegistro->campo18==0) {
                if ($preciom2calculado == 0) {
                    $precioTotalNuevo= floatval($actualizarRegistro->campo14) * floatval($actualizarRegistro->campo18);
                    $precioTotalNuevo=number_format($precioTotalNuevo, 0, '.', '');
                    $actualizarRegistro->campo20=$precioTotalNuevo;
                    if ($actualizarRegistro->campo16 != 0) {
                    $calculo=$actualizarRegistro->campo20/$actualizarRegistro->campo16;
                    $actualizarRegistro->campo22= round($calculo,2);
                    $preciom2calculado= round($calculo,2);
                    }else{
                    $actualizarRegistro->campo22=0;
                    $preciom2calculado= 0;
                    }
                    $calculo=$actualizarRegistro->campo20/$actualizarRegistro->campo16;
                    $preciom2calculado= round($calculo,2);
                }
                $precioUnitarioNuevo=floatval($lcalculado)*floatval($hcalculado)*floatval($preciom2calculado)/1000000;
                $precioUnitarioNuevo=number_format($precioUnitarioNuevo, 0, '.', '');
                $actualizarRegistro->campo18=$precioUnitarioNuevo;
                //calcular precio total
                $precioTotalNuevo=$precioUnitarioNuevo*$cantidadCalculado;
                $precioTotalNuevo=number_format($precioTotalNuevo, 0, '.', '');
                $actualizarRegistro->campo20=$precioTotalNuevo;
                $totalPrecio+=$precioTotalNuevo;
            }elseif ($actualizarRegistro->campo20==0) {
                $precioTotalNuevo= floatval($actualizarRegistro->campo14) * floatval($actualizarRegistro->campo18);
                $precioTotalNuevo=number_format($precioTotalNuevo, 0, '.', '');
                $totalPrecio+=$precioTotalNuevo;
                $actualizarRegistro->campo20=$precioTotalNuevo;
                if ($actualizarRegistro->campo16 != 0) {
                $calculo=$actualizarRegistro->campo20/$actualizarRegistro->campo16;
                $actualizarRegistro->campo22= round($calculo,2);
                }else{
                    $actualizarRegistro->campo22=0;
                }
            }
            if ($desiredValue!=null &&  $desiredValue!='') {               
                $actualizarRegistro->linea_8=$desiredValue;
            }
            // dd($actualizarRegistro);
            $actualizarRegistro->idAdjuntoCotizacion= $this->idAdjuntoCotizacion;
            $actualizarRegistro->save();
            $contondorTemporal++;
            $contadorItem++;
        }
        // $suma = array_sum($arraySumTotal);
         // Buscar si ya existe un registro con el contratoId en la tabla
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
        $todaInformacion7=[];
        $todaInformacion8=[];
        //se comento esta linea de codigo debido a que la descripcion toma toda esta informacion
        // foreach ($grupos as $item) {
        //     $descripcionCampo="";
        //     // Obtener el contenido del primer elemento del subarray en el índice 7
        //     if (isset($item[7][0])) {
        //     $contenido7 = $item[7][0];
        //     $descripcionCampo.= '<p>'.$contenido7.'</p>';
        //     // Agregar el contenido al array auxiliar para el índice 7
        //     $todaInformacion7[] =  addslashes($descripcionCampo);
        //     }else {
        //     $todaInformacion7[] = null;
        //     }
        //     // Obtener el contenido del primer elemento del subarray en el índice 8
        //     if (isset($item[8][0])) {
        //         $contenido8 = $item[8][0];
        //         // Agregar el contenido al array auxiliar para el índice 8
        //         $todaInformacion8[] = addslashes($contenido8);
        //     }else {
        //         $todaInformacion8[] =null;
        //     }
        // }
        // //  dd($todaInformacion8);
        // //insertar los colores  a los item nuevos
        // for ($i=0; $i < count($arrayidsNuevosProductos) ; $i++) { 
        //     $idCreacion=$arrayidsNuevosProductos[$i];
        //     $registro=contratos_lines::find($idCreacion);
        //     if (isset($todaInformacion7[$i])) {
        //         $info7=$todaInformacion7[$i];
        //         if ($info7!='Nota: Los precios unitarios NO INCLUYEN AIU ni IVA' && $info7!='RAD 2') {
        //             $registro->linea_7=$info7;
        //         }           
        //     }
        //     if (isset($todaInformacion8[$i])) {
        //         $info8=$todaInformacion8[$i];     
        //         if ($info8!='costo directo' && $info8!='Nota: Los precios unitarios NO INCLUYEN AIU ni IVA' && $info8!='RAD 2') {
        //             $registro->linea_8=$info8;
        //         }           
        //     }else{
        //         $registro->linea_8=$desiredValue;
        //     }
        //     $registro->save();        
        // }
       // Log::info('salio');
        } catch (\Throwable $th) {
            Log::error('Error in ProductosImport: ' . $th);
            //throw $th;
        }
    }
    public function startRow(): int
    {
        return 1; // Especifica el número de fila desde donde comienza la importación
    }
    public function removeX(&$array) {
        foreach ($array as &$value) {
            if (is_array($value)) {
                $this->removeX($value); // Recursión para arrays internos
            } elseif (is_string($value) && $value == "x") {
                $value = null;
            }
        }
    }
}
