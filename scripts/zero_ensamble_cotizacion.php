<?php
/**
 * Corrección puntual: poner la MANO DE OBRA ENSAMBLE en $0 para todos los ítems
 * de una cotización y recomputar la cascada de totales (ítem + cotización),
 * SIN re-derivar el ensamble desde las tablas de precios.
 *
 * Reproduce exactamente las fórmulas de CotizacionesController::CalcularTotalesItemCotizacion
 * (líneas ~1811-1944) pero forzando ensamble = 0, y reutiliza
 * CotizacionesController::CalcularTotalesCotizacion para el total de la cotización.
 *
 * IMPORTANTE:
 *  - Por defecto corre en DRY-RUN (no guarda nada, solo muestra el antes/después).
 *  - Un futuro clic en "Recalcular" en la UI volvería a derivar el ensamble desde precios
 *    y revertiría este cambio (es una corrección puntual, según lo acordado).
 *
 * Ejecutar (Sail):
 *   DRY-RUN:  ./vendor/bin/sail artisan tinker scripts/zero_ensamble_cotizacion.php
 *   APLICAR:  APLICAR=1 ./vendor/bin/sail artisan tinker scripts/zero_ensamble_cotizacion.php
 */

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\cotizaciones as Cotizacion;
use App\Models\cotizaciones_items as CotizacionItem;
use App\Models\cotizaciones_items_totales as CotizacionItemTotal;
use App\Models\cotizaciones_versiones as CotizacionVersion;
use App\Models\cotizaciones_parametros as CotizacionParametro;
use App\Models\configuraciones_cotizaciones as ConfiguracionCotizacion;
use App\Http\Controllers\CotizacionesController;

/* ----------------------------- Parámetros ------------------------------ */
$CODIGO  = 50465;                       // código de la cotización a corregir
$DRY_RUN = getenv('APLICAR') !== '1';   // por defecto NO aplica

$fmt = fn($n) => number_format((float)$n, 2, '.', ',');
echo "== Corrección ensamble = 0 | código {$CODIGO} | " . ($DRY_RUN ? "DRY-RUN" : "APLICAR") . " ==\n";

/* --------------------------- Cargar cotización -------------------------- */
$cotizacion = Cotizacion::where('codigo', $CODIGO)->where('estado', '!=', 5)->first();
if (!$cotizacion) {
    echo "ERROR: no se encontró cotización con código {$CODIGO} (o está anulada).\n";
    return;
}
$idCot = $cotizacion->id;
echo "Cotización id={$idCot}, estado={$cotizacion->estado}\n";

// Autenticar un usuario para que auth()->user()->id no falle en los métodos del controlador.
Auth::loginUsingId($cotizacion->id_usuario_modifica ?? $cotizacion->id_usuario_crea);

/* ----------------- Configuración / porcentajes (a nivel cotización) ----- */
$version    = CotizacionVersion::find($cotizacion->id_version_actual);
$parametros = CotizacionParametro::find($version->id_parametros);
$idConfig   = $parametros->id_configuracion_cotizacion;
$config     = ConfiguracionCotizacion::find($idConfig);

$tipoIva       = DB::table('tipos_iva')->where('id', $config->id_tipo_iva)->first();
$porcentajeIva = $tipoIva->porcentaje ?? 0;
$aplicaSobre   = $tipoIva->aplica_sobre;
$pctIvaItem    = ($aplicaSobre === 'utilidad') ? 0.95 : $porcentajeIva; // constante Ventanar

$sumRubro = function ($tipo) use ($idConfig) {
    return (float) DB::table('configuraciones_cotizaciones_lines AS line')
        ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
        ->where('line.id_configuracion_cotizacion', $idConfig)
        ->where('rubro.tipo', $tipo)
        ->sum('line.porcentaje');
};
$pctGG    = $sumRubro(1); // gastos generales
$pctCom   = $sumRubro(2); // comisión
$pctAiu   = $sumRubro(3); // AIU
$pctInc   = $sumRubro(5); // incrementos

// Viáticos fijos (no variables) + adicionales según flags de la cotización
$pctVia = (float) DB::table('configuraciones_cotizaciones_lines AS line')
    ->join('configuraciones_cotizaciones_rubros AS rubro', 'line.id_rubro', '=', 'rubro.id')
    ->where('line.id_configuracion_cotizacion', $idConfig)
    ->where('line.is_variable', '!=', 1)
    ->where('rubro.tipo', 4)
    ->sum('line.porcentaje');
$rubroExtra = function ($idRubro) use ($idConfig) {
    return (float) DB::table('configuraciones_cotizaciones_lines')
        ->where('id_configuracion_cotizacion', $idConfig)
        ->where('id_rubro', $idRubro)
        ->value('porcentaje');
};
if (($parametros->has_residente_tiempo_completo ?? 0) == 1) $pctVia += $rubroExtra(8);
if (($parametros->has_contenedor ?? 0) == 1)               $pctVia += $rubroExtra(9);
if (($parametros->has_viaticos_personal ?? 0) == 1)        $pctVia += $rubroExtra(10);

echo "Config id={$idConfig} | IVA aplica_sobre={$aplicaSobre} ({$porcentajeIva}%) | "
   . "GG={$pctGG}% Com={$pctCom}% AIU={$pctAiu}% Via={$pctVia}% Inc={$pctInc}%\n\n";

/* --------------------------------- Proceso ----------------------------- */
$items = CotizacionItem::where('id_cotizacion', $idCot)->where('estado', 1)->orderBy('id')->get();
echo "Ítems activos: {$items->count()}\n";

DB::beginTransaction();
try {
    $itemsTocados = 0;
    foreach ($items as $item) {
        $row = CotizacionItemTotal::where('id_cotizacion_item', $item->id)->where('estado', 1)->first();
        if (!$row) { echo "  - item {$item->id}: sin fila de totales, se omite\n"; continue; }

        $ensAntes  = (float) $row->vlr_total_mano_obra_ensamble;
        $vlrAntes  = (float) $row->vlr_total;

        // Materiales e instalación se conservan; ensamble -> 0
        $matU = (float) $row->vlr_unitario_materiales;
        $matT = (float) $row->vlr_total_materiales;
        $insU = (float) $row->vlr_unit_mano_obra_instalacion;
        $insT = (float) $row->vlr_total_mano_obra_instalacion;

        // ---- Cascada idéntica a CalcularTotalesItemCotizacion, con ensamble = 0 ----
        $cnU = $matU + 0 + $insU;          $cnT = $matT + 0 + $insT;
        $ggU = $matU * $pctGG / 100;       $ggT = $matT * $pctGG / 100;
        $ciU = $cnU + $ggU;                $ciT = $cnT + $ggT;
        $comU = $ciU * $pctCom / 100;      $comT = $ciT * $pctCom / 100;
        $st1U = $ciU + $comU;              $st1T = $ciT + $comT;
        $aiuU = $st1U * $pctAiu / 100;     $aiuT = $st1T * $pctAiu / 100;
        $viaU = $st1U * $pctVia / 100;     $viaT = $st1T * $pctVia / 100;
        $incU = $st1U * $pctInc / 100;     $incT = $st1T * $pctInc / 100;
        $st2U = $st1U + $aiuU + $viaU + $incU;  $st2T = $st1T + $aiuT + $viaT + $incT;
        $ivaU = $st2U * $pctIvaItem / 100; $ivaT = $st2T * $pctIvaItem / 100;
        $vlrU = $st2U + $ivaU;             $vlrT = $st2T + $ivaT;

        // Asignar
        $row->vlr_unit_mano_obra_ensamble  = 0.00;
        $row->vlr_total_mano_obra_ensamble = 0.00;
        $row->vlr_unit_costo_neto   = $cnU;  $row->vlr_total_costo_neto   = $cnT;
        $row->vlr_unit_gastos_generales = $ggU; $row->vlr_total_gastos_generales = $ggT;
        $row->vlr_unit_costo_industrial = $ciU; $row->vlr_total_costo_industrial = $ciT;
        $row->vlr_unit_comision = $comU; $row->vlr_total_comision = $comT;
        $row->sub_total_1_unit  = $st1U; $row->sub_total_1_total  = $st1T;
        $row->vlr_unit_aiu = $aiuU; $row->vlr_total_aiu = $aiuT;
        $row->vlr_unit_viatico = $viaU; $row->vlr_total_viatico = $viaT;
        $row->vlr_unit_incremento = $incU; $row->vlr_total_incremento = $incT;
        $row->sub_total_2_unit = $st2U; $row->sub_total_2_total = $st2T;
        $row->vlr_unit_iva = $ivaU; $row->vlr_total_iva = $ivaT;
        $row->vlr_unit = $vlrU; $row->vlr_total = $vlrT;
        $row->id_usuario_modifica = auth()->user()->id;
        $row->updated_at = date('Y-m-d H:i:s');
        $row->save();

        echo "  - item {$item->id}: ensamble {$fmt($ensAntes)} -> 0.00 | "
           . "vlr_total {$fmt($vlrAntes)} -> {$fmt($vlrT)}\n";
        $itemsTocados++;
    }

    // Recalcular totales a nivel de cotización (reutiliza el método del controlador)
    $controller = new CotizacionesController();
    $res = $controller->CalcularTotalesCotizacion($idCot);
    echo "\nTotal cotización recalculado: {$fmt($res['total'] ?? 0)} (status: " . ($res['status'] ?? '?') . ")\n";

    echo "\nÍtems modificados: {$itemsTocados}\n";

    if ($DRY_RUN) {
        DB::rollBack();
        echo "DRY-RUN: cambios revertidos. Para aplicar: APLICAR=1 ...\n";
    } else {
        DB::commit();
        echo "APLICADO y confirmado en BD.\n";
    }
} catch (\Throwable $e) {
    DB::rollBack();
    echo "ERROR (rollback): " . $e->getMessage() . "\n";
    echo $e->getFile() . ':' . $e->getLine() . "\n";
}
