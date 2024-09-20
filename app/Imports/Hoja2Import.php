<?php
namespace App\Imports;
use App\Models\productos;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\contratos_lines;
// use Maatwebsite\Excel\Concerns\WithHeadingRow;
class ProductosImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    protected $idContrato;
    public function  __construct($idList)
    {
        $this->idContrato = $idContrato;
    }
    public function model(array $row)
    {
        // if ($row[0]!='CODIGO') {        
        //     $codigo= strval($row[0]) ;
        //     // $descripcion=$row[1];
        //     // if ($descripcion!="") {
        //     //     //actualizar o crear si no existe en el modelo de productos
        //     //     $flight = productos::updateOrCreate(
        //     //         ['codigo' => $codigo],
        //     //         ['nombre'=>$descripcion, 'descripcion' => $descripcion, 'categoria' => 'producto']
        //     //     );
        //     // }
        // }

        $item= strval($row[0]) ;
        $codigo= strval($row[1]) ;
        $descripcion= strval($row[2]) ;
        $dimension= strval($row[3]) ;
        $ubicacion= strval($row[4]) ;
        $cantidad= strval($row[5]) ;
        $valorUnitario= strval($row[6]) ;
        $valorTotal= strval($row[7]) ;

        // $registrox=contratos_lines::create([
        //     // 'json'=>$filtered_json,
        //     'idContrato'=>$this->idContrato
        // ]);
        // if ($registrox) {                
        //     $idCreacion = contratos_lines::all()->last()->id;
        // };


        if ( $item!='Ítem') {

            $actualizarRegistro = new contratos_lines();
            $actualizarRegistro->$this->idContrato;
            // $actualizarRegistro=contratos_lines::find($idCreacion);
            $actualizarRegistro->campo1='item';
            $actualizarRegistro->campo2=$item;
            $actualizarRegistro->campo4=$descripcion;
            $actualizarRegistro->campo5='Codigó';
            $actualizarRegistro->campo6=$codigo;
            $actualizarRegistro->campo9='L';
            $actualizarRegistro->campo10=$registro[0]->largo;
            $actualizarRegistro->campo11='H';
            $actualizarRegistro->campo12=$registro[0]->alto;
            $actualizarRegistro->campo13='Cantidad';
            $actualizarRegistro->campo14=floatval($cantidad);
            $actualizarRegistro->campo17='Precio unit.';
            $actualizarRegistro->campo18=floatval($valorUnitario);
            $actualizarRegistro->campo19='Precio total';
            $actualizarRegistro->campo20= floatval($valorTotal);
            $actualizarRegistro->campo27='A';
            $actualizarRegistro->campo28=$registro[0]->ancho;
            $actualizarRegistro->idLinea=2;
            $actualizarRegistro->save();
        }       


    }
}
