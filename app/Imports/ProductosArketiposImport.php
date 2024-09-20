<?php

namespace App\Imports;
use App\Models\productos_arketipos;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProductosArketiposImport implements ToModel
{
      /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {

        $fecha=date('Y-m-d');
        if ($row[0]!='CODIGO' && $row[0]!='' && $row[0]!=null ) {        
            $codigo= strval($row[0]) ;
            $descripcion=$row[1];
            $valor=$row[2];
            $medidas=$row[3];

            $alto=0;
            $ancho=0;
            $largo=0;

            $arrayMedidad=explode('x',$medidas);
            if (is_array($arrayMedidad)) {
                if (isset($arrayMedidad[0])) {                   
                    $ancho=$arrayMedidad[0];
                }

                if (isset($arrayMedidad[1])) {                    
                    $alto=$arrayMedidad[1];
                }
                if (isset($arrayMedidad[2])) {                    
                    $largo=$arrayMedidad[2];
                }
            }


             
            if ($valor=="undefined" || $valor=="" ||  $valor==null ) {
                $valor=0;
            }
            if ($descripcion!="") {
                //actualizar o crear si no existe en el modelo de productos
                $flight = productos_arketipos::updateOrCreate(
                    ['codigo' => $codigo],
                    ['nombre'=>$descripcion, 'descripcion' => $descripcion, 'valor' => $valor,
                    'ancho' => $ancho, 'alto' => $alto,'largo' => $largo,
                     'categoria' => 'producto','fechaCrea'=>$fecha]
                );
            }
        }
    }
}
