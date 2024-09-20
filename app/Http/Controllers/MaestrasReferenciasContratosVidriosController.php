<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\maestras_referencias_contratos_vidrios;
use App\Models\contratos_lines;
use App\Models\vidrios_paneles_radicaciones;
use App\Models\vidrios_cotizaciones_saps;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
class MaestrasReferenciasContratosVidriosController extends Controller
{
    public function obtenerReferenciaVidriosContratosLines()  {

        
        try {
            // $vidrios = DB::table('contratos_lines')
            // ->select(DB::raw("DISTINCT(campo24) AS vidrio"))
            // ->where('campo24','!=','Sin definir')
            // ->where('campo24','!=',null)
            // ->get();
            $vidriosLines = []; // Initialize an array to hold the lines
            DB::table('contratos_lines')
                ->select('id', 'campo24')
                ->where('is_referencia_vidrio','!=','1')
                ->orderBy('id')
                ->chunk(100, function ($lines) use (&$vidriosLines) {
                    foreach ($lines as $line) {                       
                        
                        $lineModel = contratos_lines::find($line->id);
                        $lineModel->is_referencia_vidrio = 1;
                        $lineModel->save();   
                        if ($line->campo24!="" &&  $line->campo24!=null) {
                            
                            $exists = maestras_referencias_contratos_vidrios::where('descripcion','=',trim($line->campo24))->exists();
                            if (!$exists) {                               
                                $row = new maestras_referencias_contratos_vidrios();
                                $row->descripcion = trim(addslashes($line->campo24));
                                $row->save();
                            }
                        }
                    }
                });
                $saps=DB::table('vidrios_cotizaciones_saps')
                    ->whereNull('is_referencia_vidrio')
                    ->get();
                // dd($saps);
                foreach ($saps as $key) {
                    $exists = maestras_referencias_contratos_vidrios::where('descripcion','=',trim($key->descripcion))->exists();
                    $rowSaps=vidrios_cotizaciones_saps::find($key->id);
                    if ($rowSaps) {
                        $rowSaps->is_referencia_vidrio=1;
                        $rowSaps->save();                    
                    }
                    if (!$exists) {
                        
                        $row = new maestras_referencias_contratos_vidrios();
                        $row->descripcion = trim(addslashes($key->descripcion));
                        $row->save();
                    }
                }
                $vidrios_paneles_radicaciones=DB::table('vidrios_paneles_radicaciones')
                                            ->select('id','descripcion')
                                            ->whereNull('id_maestra_referencia_contrato_vidrio')
                                            ->get();
                foreach ($vidrios_paneles_radicaciones as $key) {
                    $descripcion=$key->descripcion;
                    $id_vidrio_panel=$key->id;
                    $registro=maestras_referencias_contratos_vidrios::where('descripcion','=',$descripcion)->first();
                    if ($registro) {
                        // dd($registro);
                        $row=vidrios_paneles_radicaciones::find($id_vidrio_panel);
                        if ($row) {
                            # code...
                            $row->id_maestra_referencia_contrato_vidrio=$registro->id;
                            $row->save();
                        }
                    }
                }
            
        } catch (\Throwable $th) {
            //throw $th;
            // dd($th);
        }
        return true;
    }
}
