<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\ClientesController;

use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\V1\AutenticacionController;
use App\Http\Controllers\Api\V1\ContratosController;
use App\Http\Controllers\Api\V1\EtiquetasController;
use App\Http\Controllers\Api\V1\RadicadosController;
use App\Http\Controllers\Api\V1\TercerosController;
use App\Http\Controllers\Api\V1\UsuariosController;
use App\Http\Controllers\Api\V1\OrdenesProduccionController;
use App\Http\Controllers\Api\V1\PiezasController;
use App\Http\Controllers\Api\V1\ReferenciasController;
use App\Http\Controllers\Api\V1\NovedadesController;
use App\Http\Controllers\Api\V1\RemisionesController;
use App\Http\Controllers\Api\V1\SeguimientosController;
use App\Http\Controllers\Api\V1\SolicitudCotizacionController;


use Illuminate\Support\Facades\DB;
use App\Models\reportes;
use App\Models\clientes;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/get-token', [LoginController::class,'login']);

Route::get('v1/get-contratos/codigo/{codigo}', [ContratosController::class,'getContratosCodigo'])->middleware('auth:sanctum');
Route::get('v1/get-contratos/fecha/{fecha}/{hora}', [ContratosController::class,'getContratosFecha'])->middleware('auth:sanctum');

Route::get('v1/set-finalizar-contratos/{codigo}', [ContratosController::class,'setFinalizarContratos'])->middleware('auth:sanctum');

Route::post('v1/set-contratos-control/codigo/{codigo}', [ContratosController::class,'setContratoControl'])->middleware('auth:sanctum');

Route::get('v1/get-radicados/codigo/{codigo}', [RadicadosController::class,'getRadicadosCodigo'])->middleware('auth:sanctum');
Route::get('v1/get-radicados/contrato/{codigo}', [RadicadosController::class,'getRadicadosContrato'])->middleware('auth:sanctum');
Route::get('v1/get-radicados/fecha/{fecha}/{hora}', [RadicadosController::class,'getRadicadosFecha'])->middleware('auth:sanctum');

Route::get('v1/get-clientes/id/{codigo}', [TercerosController::class,'getTerceros'])->middleware('auth:sanctum');
Route::get('v1/get-asesores/id/{codigo}', [UsuariosController::class,'getUsuarios'])->middleware('auth:sanctum');

Route::get('/ListarContratosApiPrueba', [ContratosController::class, 'ListarContratosApiPrueba']);

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::post('/crear-solicitud-cotizacion', [SolicitudCotizacionController::class, 'store']);
    Route::post('/actualizar-etapa-solicitud', [SolicitudCotizacionController::class, 'updateEtapaSolicitudCotizacion']);
    Route::post('/crear-remision-entregas', [ContratosController::class, 'CrearRemisionEntregas']);
    Route::post('/crear-remision-entregas-lines', [ContratosController::class, 'CrearRemisionEntregasLines']);
    Route::post('/listar-contratos-por-usuario', [ContratosController::class, 'ListarContratosPorUsuario']);
    Route::post('/listar-remisiones-contrato', [ContratosController::class, 'ListarRemisionesContrato']);
    Route::post('/obtener-informacion-general-remision', [ContratosController::class, 'ObtenerInformacionRemision']);
    Route::post('/obtener-detalles-remision', [ContratosController::class, 'ObtenerDetallesRemision']);
    Route::post('/listar-items-contrato', [ContratosController::class, 'ListarItemsContrato']);
    Route::post('/subir-firma-planta', [ContratosController::class, 'SubirFirmaPlanta']);
    Route::post('/subir-firma-obra', [ContratosController::class, 'SubirFirmaObra']);
    // Deshabilitado: afectaba otro proceso que se ejecuta por API.
    // Route::post('/subir-cantidad-recibida', [ContratosController::class, 'SubirCantidadRecibida']);
});



// API V1 - AUTENTICACION Y CONSULTAS

// Limite bajo de intentos: es el unico endpoint publico y protege contra fuerza bruta.
Route::post('v1/auth/login', [AutenticacionController::class, 'login'])->middleware('throttle:5,1');
Route::get('v1/auth/usuario', [AutenticacionController::class, 'usuario'])->middleware('auth:sanctum');

Route::get('v1/contratos', [ContratosController::class, 'index'])->middleware('auth:sanctum');

Route::get('v1/remisiones', [RemisionesController::class, 'index'])->middleware('auth:sanctum');
Route::get('v1/remision/{consecutivo}', [RemisionesController::class, 'show'])->middleware('auth:sanctum');
Route::post('v1/remision/{consecutivo}/firmas', [RemisionesController::class, 'firmar'])->middleware('auth:sanctum');
Route::post('v1/remision/{consecutivo}/recepcion', [RemisionesController::class, 'recibir'])->middleware('auth:sanctum');

Route::get('v1/etiqueta/{codigo}', [EtiquetasController::class, 'show'])->middleware('auth:sanctum');

Route::post('v1/orden-produccion/{orden_produccion}/pieza/{pieza}/porcentaje-instalacion', [PiezasController::class, 'registrarPorcentaje'])->middleware('auth:sanctum');
Route::get('v1/piezas', [PiezasController::class, 'index'])->middleware('auth:sanctum');
Route::post('v1/piezas/recibe-obra', [PiezasController::class, 'registrarRecepcionObra'])->middleware('auth:sanctum');
Route::post('v1/piezas/instalacion', [PiezasController::class, 'registrarInstalacionLote'])->middleware('auth:sanctum');
Route::get('v1/obras/{codigo_obra}/referencias', [ReferenciasController::class, 'index'])->middleware('auth:sanctum');

Route::get('v1/seguimientos/instalacion', [SeguimientosController::class, 'listarInstalacion'])->middleware('auth:sanctum');
Route::get('v1/seguimientos/instalacion/adjuntos', [SeguimientosController::class, 'listarAdjuntos'])->middleware('auth:sanctum');
Route::post('v1/seguimientos/instalacion', [SeguimientosController::class, 'crearInstalacion'])->middleware('auth:sanctum');

Route::get('v1/novedades/instalacion', [NovedadesController::class, 'listarInstalacion'])->middleware('auth:sanctum');
Route::get('v1/novedades/instalacion/adjuntos', [NovedadesController::class, 'listarAdjuntos'])->middleware('auth:sanctum');
Route::post('v1/novedades/instalacion', [NovedadesController::class, 'crearInstalacion'])->middleware('auth:sanctum');
Route::post('v1/novedades/instalacion/{codigo}/finalizar', [NovedadesController::class, 'finalizarInstalacion'])->middleware('auth:sanctum');


// INTEGRACIONES SKALA MOBILE - ALFERTH

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/v1/get-ordenes-produccion-finalizadas', [OrdenesProduccionController::class, 'getFinalizadas']);
    Route::get('/v1/get-remisiones', [RemisionesController::class, 'getRemisiones']);
    Route::get('/v1/get-detalles-remision/{id}', [RemisionesController::class, 'getDetallesRemision']);
});
