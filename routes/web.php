<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\rolesController;
use App\Http\Controllers\BasicosController;
use App\Http\Controllers\AyudaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TercerosController;
use App\Http\Controllers\ContratosController;
use App\Http\Controllers\ObrasController;
use App\Http\Controllers\lineasController;
use App\Http\Controllers\radicacionController;
use App\Http\Controllers\RadicacionComprasController;
use App\Http\Controllers\ProductosArketiposController;
use App\Http\Controllers\IngenieriasController;
use App\Http\Controllers\RadicacionesController;
use App\Http\Controllers\produccion;
use App\Http\Controllers\CapacidadInstaladaController;
use App\Http\Controllers\ProgramacionSemanalController;
use App\Http\Controllers\control_planta_controller;
use App\Http\Controllers\CorreoController;
use App\Http\Controllers\chatsController;
use App\Http\Controllers\AccesoriosController;
use App\Http\Controllers\PerfilesController;
use App\Http\Controllers\VidriosPanelesController;
use App\Http\Controllers\radicacionesProduccionesController;
use App\Http\Controllers\SynologyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehiculosController;
use App\Http\Controllers\TiposVehiculosController;
use App\Http\Controllers\SistemasController;
use App\Http\Controllers\PreciosInstalacionesController;
use App\Http\Controllers\PreciosInstalacionesUnidadesMedidasController;
use App\Http\Controllers\PreciosInstalacionesCategoriasController;
use App\Http\Controllers\ProduccionSistemasController;
use App\Http\Controllers\ProduccionLineasController;
use App\Http\Controllers\ProduccionFamiliasController;
use App\Http\Controllers\BaseOrdenesProduccionController;
use App\Http\Controllers\ManoObraLiquidacionesController;
use App\Http\Controllers\MaestrasReferenciasContratosVidriosController;
use App\Http\Controllers\PreciosIntalacionesSapItemsController;
use App\Http\Controllers\remisionesController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\MailerController;
use App\Http\Controllers\TransportadorasController;
use App\Http\Controllers\ConductoresController;
use App\Http\Controllers\MenuSeleccionarObraController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\CargosController;
use App\Http\Controllers\EmpresasController;
use App\Http\Controllers\AsistenciaObrasController;
use App\Http\Controllers\MenuIngresoPersonalController;
use App\Http\Controllers\ControlPinturaController;
use App\Http\Controllers\ControlCorteController;
use App\Http\Controllers\OrdenesProduccionRadicadosNovedadesController;
use App\Http\Controllers\RadicacionesSuspensionesController;
use App\Http\Controllers\ControlTroqueladoController;
use App\Http\Controllers\NotificacionesController;
use App\Http\Controllers\CotizacionesController;
use App\Http\Controllers\CotizacionComparadorController;
use App\Http\Controllers\ControlVidrioController;
use App\Http\Controllers\ControlEnsambleController;
use App\Http\Controllers\OperariosController;
use App\Http\Controllers\ControlSiliconaController;
use App\Http\Controllers\PreciosTipologiasController;
use App\Http\Controllers\PreciosInstalacionesLinesController;
use App\Http\Controllers\ConfiguracionesCotizacionesController;

use App\Http\Controllers\ZonasController;
use App\Http\Controllers\MaquinasController;
use App\Http\Controllers\FormularioCalidadController;
use App\Http\Controllers\ControlCalidadController;
use App\Http\Controllers\MaterialesController;
use App\Http\Controllers\PlantillaController;
use App\Http\Controllers\AdicionalesCotizacionesController;
use App\Http\Controllers\SolicitudCotizacionController;
use App\Http\Controllers\ClasificacionCotizacionController;
use App\Http\Controllers\AcabadosController;
use App\Http\Controllers\TipoEtiquetaController;
use App\Http\Controllers\InstalacionController;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;
//
use App\Models\User;
use App\Models\Role;
/*obtenerTokenApiBackSynology
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', function () {
  return view('auth.login');
});
Auth::routes();

Route::get('/pruebacomponente', function () {
  return view('pruebacomponente.index');
});

Route::get('/profile', [HomeController::class, 'perfil'])->name('perfil');
Route::post('MostrarInformacionPerfil', [HomeController::class,'MostrarInformacionPerfil'])->middleware('auth');
Route::post('GuardarFilePerfil', [HomeController::class,'GuardarFilePerfil'])->middleware('auth');
Route::post('updatePassword', [HomeController::class,'updatePassword'])->middleware('auth');
Route::post('actualizarDatosPersonales', [HomeController::class,'actualizarDatosPersonales'])->middleware('auth');
Route::post('actualizarCorreoFacturacion', [HomeController::class,'actualizarCorreoFacturacion'])->middleware('auth');
Route::post('graficaBarrasContadorXestado', [HomeController::class,'graficaBarrasContadorXestado'])->middleware('auth');
Route::post('reporteHome', [HomeController::class,'reporteHome'])->middleware('auth');
Route::post('MostrarCalendarioAgendas', [HomeController::class,'MostrarCalendarioAgendas'])->middleware('auth');
Route::post('mostrarEvento', [HomeController::class,'mostrarEvento'])->middleware('auth');
Route::post('contadoresDashoard', [HomeController::class,'contadoresDashoard'])->middleware('auth');

// Rutas para usuarios
Route::apiResource('usuarios', UsuariosController::class) ->middleware('auth');
Route::post('ListarUsuarios', [UsuariosController::class,'Listar'])->middleware('auth');
Route::post('EliminarUsuario', [UsuariosController::class,'Eliminar'])->middleware('auth');
Route::post('CrearUsuario', [UsuariosController::class,'Crear'])->middleware('auth');
Route::post('MostrarUsuario', [UsuariosController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarUsuario', [UsuariosController::class,'Actualizar'])->middleware('auth');
Route::post('obtenerSucursales', [UsuariosController::class,'obtenerSucursales'])->middleware('auth');
Route::post('actualizarFechaVencimiento', [UsuariosController::class,'actualizarFechaVencimiento'])->middleware('auth');
Route::post('enviarMailCreacionUsuario', [UsuariosController::class,'enviarMailCreacion'])->middleware('auth');
Route::get('ReEnviarMailCreacion/{idUsuario}', [UsuariosController::class, 'ReEnviarMailCreacion']);
Route::post('ReEnviarMailCreacion', [UsuariosController::class, 'ReEnviarMailCreacionPost'])->middleware('auth');

// Rutas roles
Route::resource('roles', rolesController::class)->middleware('auth');
Route::post('ListarRoles', [rolesController::class,'Listar'])->middleware('auth');
Route::post('EliminarRole', [rolesController::class,'Eliminar'])->middleware('auth');
Route::post('CrearRole', [rolesController::class,'Crear'])->middleware('auth');
Route::post('MostrarRole', [rolesController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarRole', [rolesController::class,'Actualizar'])->middleware('auth');

// Rutas basicos
Route::get('basicos', [BasicosController::class, 'index'])->middleware('auth');
Route::post('ListarBasicos', [BasicosController::class,'Listar'])->middleware('auth');
Route::post('EliminarBasico', [BasicosController::class,'Eliminar'])->middleware('auth');
Route::post('CrearBasico', [BasicosController::class,'Crear'])->middleware('auth');
Route::post('MostrarBasico', [BasicosController::class,'Mostrar'])->middleware('auth'); 
Route::post('ActualizarBasico', [BasicosController::class,'Actualizar'])->middleware('auth');
Route::post('GuardarFileEmpresa', [BasicosController::class,'GuardarFileEmpresa'])->middleware('auth');
// Route::get('cargarCampoDescripciones', [BasicosController::class, 'cargarCampoDescripciones'])->middleware('auth');

// Rutas ayuda
Route::get('ayuda', [AyudaController::class,'index'])->middleware('auth');

// Rutas accesorios
Route::get('accesorios', [AccesoriosController::class,'index'])->middleware('auth');
Route::get('accesorios/import-json', [AccesoriosController::class,'DataImportJson']);
Route::post('ListarAccesorios', [AccesoriosController::class,'Listar'])->middleware('auth');

// Rutas perfiles
Route::get('perfiles', [PerfilesController::class,'index'])->middleware('auth');
Route::get('perfiles/import-json', [PerfilesController::class,'DataImportJson']);
Route::post('ListarPerfiles', [PerfilesController::class,'Listar'])->middleware('auth');

// Rutas cristales
Route::get('vidrios-paneles', [VidriosPanelesController::class,'index'])->middleware('auth');
Route::get('vidrios-paneles/import-json', [VidriosPanelesController::class,'DataImportJson']);
Route::post('ListarVidriosPaneles', [VidriosPanelesController::class,'Listar'])->middleware('auth');

// Rutas terceros
// El enlace directo a un tercero va como /terceros?cliente=241 y no dentro del path,
// porque las peticiones ajax del módulo son relativas y se romperían con un segmento
// extra en la url.
Route::get('terceros', [TercerosController::class,'index'])->middleware('auth');
Route::post('ListarTerceros', [TercerosController::class,'Listar'])->middleware('auth');
Route::post('EliminarTercero', [TercerosController::class,'Eliminar'])->middleware('auth');
Route::post('CrearTercero', [TercerosController::class,'Crear'])->middleware('auth');
Route::post('MostrarTercero', [TercerosController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarTercero', [TercerosController::class,'Actualizar'])->middleware('auth');
Route::post('obtenerIdCreacionTercero', [TercerosController::class,'obtenerIdCreacionTercero'])->middleware('auth');
Route::post('guardarArchivoTercero', [TercerosController::class,'guardarArchivoTercero'])->middleware('auth');
Route::post('ListarArchivosTerceros', [TercerosController::class,'ListarArchivosTerceros'])->middleware('auth');
Route::post('ActualizarArchivoTercero', [TercerosController::class,'ActualizarArchivoTercero'])->middleware('auth');
Route::post('EliminarAdjunto', [TercerosController::class,'EliminarAdjunto'])->middleware('auth');
Route::post('MostrarInformacionArchivo', [TercerosController::class,'MostrarInformacionArchivo'])->middleware('auth');
Route::get('importarJsonTerceros', [TercerosController::class,'importarJsonTerceros'])->middleware('auth');
Route::get('importarJsonObrasClientesContratos', [TercerosController::class,'importarJsonObrasClientesContratos'])->middleware('auth');
Route::get('importarJsonTercerosObras', [TercerosController::class,'importarJsonTercerosObras'])->middleware('auth');
Route::get('importarJsonContratosTercerosObras', [TercerosController::class,'importarJsonContratosTercerosObras'])->middleware('auth');
Route::get('importarNewJsonTerceros', [TercerosController::class,'importarNewJsonTerceros'])->middleware('auth');
Route::post('CambiarCheckSagrilaft', [TercerosController::class,'CambiarCheckSagrilaft'])->middleware('auth');
Route::post('GuardarProspecto', [TercerosController::class,'GuardarProspecto'])->middleware('auth');

// Rutas contratos
Route::get('contratos',[ContratosController::class,'index'])->middleware('auth');
Route::post('ListarContratos', [ContratosController::class,'Listar'])->middleware('auth');
Route::post('EliminarContrato', [ContratosController::class,'Eliminar'])->middleware('auth');
Route::post('CrearContrato', [ContratosController::class,'Crear'])->middleware('auth');
Route::post('MostrarContrato', [ContratosController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarContrato', [ContratosController::class,'Actualizar'])->middleware('auth');
Route::post('obtenerObrasTerceroContratos', [ContratosController::class,'obtenerObrasTerceroContratos'])->middleware('auth');
Route::post('obtenerMunicipioObrasContratos', [ContratosController::class,'obtenerMunicipioObrasContratos'])->middleware('auth');
Route::post('obtenerIdCreacionContrato', [ContratosController::class,'obtenerIdCreacionContrato'])->middleware('auth');
Route::post('GuardarClienteContrato', [ContratosController::class,'GuardarClienteContrato'])->middleware('auth');
Route::post('GuardarObraClienteContrato', [ContratosController::class,'GuardarObraClienteContrato'])->middleware('auth');
Route::post('GuardarCodigoRadicacion', [ContratosController::class, 'GuardarCodigoRadicacion'])->middleware('auth');
Route::get('ContratosExport',[ContratosController::class,'ContratosExport'])->middleware('auth');
Route::get('PreliquidacionExport',[ContratosController::class,'PreliquidacionExport'])->middleware('auth');
Route::get('ContratosLinesExport',[ContratosController::class,'ContratosLinesExport'])->middleware('auth');
Route::post('ObtenerIdsExportarPreliquidacion',[ContratosController::class,'ObtenerIdsExportarPreliquidacion'])->middleware('auth');
Route::post('ObtenerIdsExportarPreliquidacionPrueba',[ContratosController::class,'ObtenerIdsExportarPreliquidacionPrueba'])->middleware('auth');
Route::post('CambiarTipoRadicadoContrato',[ContratosController::class,'CambiarTipoRadicadoContrato'])->middleware('auth');
Route::post('ListarHistorialCotizacion',[ContratosController::class,'ListarHistorialCotizacion'])->middleware('auth');
Route::post('ActualizarFormatoCotizacion',[ContratosController::class,'ActualizarFormatoCotizacion'])->middleware('auth');

// Archivos contratos
Route::post('guardarArchivoContrato', [ContratosController::class,'guardarArchivoContrato'])->middleware('auth');
Route::post('ListarArchivosContrato', [ContratosController::class,'ListarArchivosContrato'])->middleware('auth');
Route::post('ActualizarArchivoContrato', [ContratosController::class,'ActualizarArchivoContrato'])->middleware('auth');
Route::post('EliminarAdjuntoContrato', [ContratosController::class,'EliminarAdjuntoContrato'])->middleware('auth');
Route::post('EliminarAdjuntoCliente', [ContratosController::class,'EliminarAdjuntoCliente'])->middleware('auth');
Route::post('MostrarInformacionArchivoContrato', [ContratosController::class,'MostrarInformacionArchivoContrato'])->middleware('auth');
Route::post('guardarArchivoContratoLegal', [ContratosController::class,'guardarArchivoContratoLegal'])->middleware('auth');
Route::post('visualizarContratoLegal', [ContratosController::class,'visualizarContratoLegal'])->middleware('auth');
Route::post('ListarArchivosAlistamientoContrato', [ContratosController::class,'ListarArchivosAlistamientoContrato'])->middleware('auth');
Route::post('GuardarAlistamientoContrato', [ContratosController::class, 'GuardarAlistamientoContrato'])->middleware('auth');
Route::post('GuardarNuevaCotizacion', [ContratosController::class,'GuardarNuevaCotizacion'])->name('file.upload.new')->middleware('auth');
Route::post('GuardarNuevaCotizacionApu', [ContratosController::class,'GuardarNuevaCotizacionApu'])->name('file.upload.new.apu')->middleware('auth');
Route::post('FinalizarCambiosItems', [ContratosController::class,'FinalizarCambiosItems'])->middleware('auth');
Route::post('CancelarContrato', [ContratosController::class,'CancelarContrato'])->middleware('auth');
Route::post('LiquidarContrato', [ContratosController::class,'LiquidarContrato'])->middleware('auth');
Route::post('GuardarCambioColor', [ContratosController::class,'GuardarCambioColor'])->middleware('auth');

// Seguimientos
Route::post('GuardarSeguimientoContrato', [ContratosController::class,'GuardarSeguimientoContrato'])->middleware('auth');
Route::post('ListarSeguimientoContrato', [ContratosController::class,'ListarSeguimientoContrato'])->middleware('auth');
Route::post('ActualizarSeguimientoContrato', [ContratosController::class,'ActualizarSeguimientoContrato'])->middleware('auth');
Route::post('EliminarSeguimientoContrato', [ContratosController::class,'EliminarSeguimientoContrato'])->middleware('auth');
Route::post('MostrarSeguimientoContrato', [ContratosController::class,'MostrarSeguimientoContrato'])->middleware('auth');
Route::post('ListarComentariosCliente', [ContratosController::class,'ListarComentariosCliente'])->middleware('auth');
Route::post('MarcarFinalizadoCompromisoContrato', [ContratosController::class, 'MarcarFinalizadoCompromisoContrato'])->middleware('auth');

// Adjuntos seguimientos
Route::post('GuardarArchivoCompromiso', [ContratosController::class,'GuardarArchivoCompromiso'])->middleware('auth');
Route::post('GuardarArchivoImportacion', [ContratosController::class,'GuardarArchivoImportacion'])->name('file.upload')->middleware('auth');
Route::post('ListarProductosContratos', [ContratosController::class,'ListarProductosContratos'])->middleware('auth');
Route::post('ListarRadicadosContratos', [ContratosController::class,'ListarRadicadosContratos'])->middleware('auth');
Route::post('EliminarProductoContrato', [ContratosController::class,'EliminarProductoContrato'])->middleware('auth');

// Miembros de los contratos
Route::post('GuardarMiembroContrato', [ContratosController::class,'GuardarMiembroContrato'])->middleware('auth');
Route::post('ListarMiembroContrato', [ContratosController::class,'ListarMiembroContrato'])->middleware('auth');
Route::post('MostrarMiembroContrato', [ContratosController::class,'MostrarMiembroContrato'])->middleware('auth');
Route::post('ActualizarMiembroContrato', [ContratosController::class,'ActualizarMiembroContrato'])->middleware('auth');
Route::post('EliminarMiembroContrato', [ContratosController::class,'EliminarMiembroContrato'])->middleware('auth');

//
Route::post('ListarFiltrosClientesContratos', [ContratosController::class,'ListarFiltrosClientesContratos'])->middleware('auth');
Route::post('ListarAdjuntosTerceros', [ContratosController::class,'ListarAdjuntosTerceros'])->middleware('auth');
Route::get('ListarClientesContratosApi', [ContratosController::class,'ListarClientesContratosApi'])->middleware('auth');
Route::get('ListarContratosApi', [ContratosController::class,'ListarContratosApi'])->middleware('auth');
Route::post('AprobarContrato', [ContratosController::class,'AprobarContrato'])->middleware('auth');
Route::post('PendienteContrato', [ContratosController::class,'PendienteContrato'])->middleware('auth');
Route::post('guardarAutomaticoModalidad', [ContratosController::class,'guardarAutomaticoModalidad'])->middleware('auth');
Route::post('guardarAutomaticoValor', [ContratosController::class,'guardarAutomaticoValor'])->middleware('auth');
Route::post('guardarAutomaticoForma', [ContratosController::class,'guardarAutomaticoForma'])->middleware('auth');
Route::post('guardarAutomaticoPlazo', [ContratosController::class,'guardarAutomaticoPlazo'])->middleware('auth');
Route::post('guardarAutomaticoMultas', [ContratosController::class,'guardarAutomaticoMultas'])->middleware('auth');
Route::post('guardarAutomaticoClaPenal', [ContratosController::class,'guardarAutomaticoClaPenal'])->middleware('auth');
Route::post('guardarAutomaticoGarantia', [ContratosController::class,'guardarAutomaticoGarantia'])->middleware('auth');

// Rutas resumenes
Route::post('ListarResumenesContratos', [ContratosController::class,'ListarResumenesContratos'])->middleware('auth');
Route::post('EliminarResumenContrato', [ContratosController::class,'EliminarResumenContrato'])->middleware('auth');
Route::post('GuardarResumenContrato', [ContratosController::class,'CrearResumenContrato'])->middleware('auth');
Route::post('MostrarResumenContrato', [ContratosController::class,'MostrarResumenContrato'])->middleware('auth');
Route::post('ActualizarResumenContrato', [ContratosController::class,'ActualizarResumenContrato'])->middleware('auth');

// Rutas respuestas seguimientos
Route::post('ListarRespuestasSeguimientos', [ContratosController::class,'ListarRespuestasSeguimientos'])->middleware('auth');
Route::post('GuardarRespuestaSeguimiento', [ContratosController::class,'GuardarRespuestaSeguimiento'])->middleware('auth');
Route::post('buscarIdUsuarioCrea', [ContratosController::class,'buscarIdUsuarioCrea'])->middleware('auth');

// Totales CONTRATO
Route::post('mostrarTotalesContrato', [ContratosController::class,'mostrarTotalesContrato'])->middleware('auth');
Route::post('ActualizarValoresTotales', [ContratosController::class,'ActualizarValoresTotales'])->middleware('auth');

//Estados CONTRATOS
Route::post('GetCodigoObra', [ContratosController::class,'GetCodigoObra'])->middleware('auth');
Route::post('ColocarOkContratacion', [ContratosController::class,'ColocarOkContratacion'])->middleware('auth');
Route::post('ColocarOkJuridica', [ContratosController::class,'ColocarOkJuridica'])->middleware('auth');
Route::get('importacionJsonTerceros', [ContratosController::class,'importacionJsonTerceros'])->middleware('auth');
Route::get('importacionJsonObras', [ContratosController::class,'importacionJsonObras'])->middleware('auth');
Route::get('importacionJsonContratos', [ContratosController::class,'importacionJsonContratos'])->middleware('auth');
Route::post('GuardarAdjuntoRespuestaContrato', [ContratosController::class,'GuardarAdjuntoRespuestaContrato'])->middleware('auth');
Route::post('ListarRespuestasAdjuntosSeguimientos', [ContratosController::class,'ListarRespuestasAdjuntosSeguimientos'])->middleware('auth');
Route::post('ListarAdjuntosSeguimientosContratos', [ContratosController::class,'ListarAdjuntosSeguimientosContratos'])->middleware('auth');
Route::post('listarAdjuntosCliente', [ContratosController::class,'listarAdjuntosCliente'])->middleware('auth');
Route::get('eliminarArchivosAntiguos', [ContratosController::class,'eliminarArchivosAntiguos']);
Route::post('CrearPostVenta', [ContratosController::class,'CrearPostVenta'])->middleware('auth');
Route::post('GuardarCambiosContratacion', [ContratosController::class, 'GuardarCambiosContratacion'])->middleware('auth');
Route::post('CancelarCambiosItems', [ContratosController::class, 'CancelarCambiosItems'])->middleware('auth');
Route::post('enviarCorreoAprobacion', [CorreoController::class, 'enviarCorreoAprobacion'])->middleware('auth');
Route::get('/aprobarCambios', [ContratosController::class, 'aprobarCambios']);
Route::post('ImportarProductosApu', [ContratosController::class, 'ImportarProductosApu'])->middleware('auth');
Route::post('getCorreosCompras', [ContratosController::class, 'getCorreosCompras'])->middleware('auth');
Route::post('getInformacionContrato', [ContratosController::class, 'getInformacionContrato'])->middleware('auth');
Route::post('ObtenerIdsExportarContratos', [ContratosController::class, 'ObtenerIdsExportarContratos'])->middleware('auth');
Route::post('ObtenerPreliquidacion', [ContratosController::class, 'ObtenerPreliquidacion'])->middleware('auth');
Route::post('ListarManoObraContrato', [ContratosController::class, 'ListarManoObraContrato'])->middleware('auth');
Route::post('ObtenerDescuentosContrato', [ContratosController::class, 'ObtenerDescuentosContrato'])->middleware('auth');
Route::post('GuardarPorcentajeDescuento', [ContratosController::class, 'GuardarPorcentajeDescuento'])->middleware('auth');

// rutas mostrar radicados por items
Route::post('MostrarRadicadosXItems', [ContratosController::class,'MostrarRadicadosXItems'])->middleware('auth');

// Envio correos CONTRATOS
Route::post('enviarCorreoJuridica', [CorreoController::class, 'enviarCorreoPersonalizadoPost'])->middleware('auth');

// rutas obras
Route::post('ListarObras', [ObrasController::class,'Listar'])->middleware('auth');
Route::post('EliminarObra', [ObrasController::class,'Eliminar'])->middleware('auth');
Route::post('CrearObra', [ObrasController::class,'Crear'])->middleware('auth');
Route::post('MostrarObra', [ObrasController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarObra', [ObrasController::class,'Actualizar'])->middleware('auth');
Route::post('GuardarObraProspecto', [ObrasController::class,'GuardarObraProspecto'])->middleware('auth');

Route::resource('lineas', lineasController::class)->middleware('auth');
Route::post('ListarLineas', [lineasController::class,'Listar'])->middleware('auth');
Route::post('EliminarLinea', [lineasController::class,'Eliminar'])->middleware('auth');
Route::post('CrearLinea', [lineasController::class,'Crear'])->middleware('auth');
Route::post('MostrarLinea', [lineasController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarLinea', [lineasController::class,'Actualizar'])->middleware('auth');

//radicacion
Route::post('GuardarAdjuntoRespuestaRadicado', [radicacionController::class,'GuardarAdjuntoRespuestaRadicado'])->middleware('auth');
Route::post('ListarAdjuntosSeguimientosRadicado', [radicacionController::class,'ListarAdjuntosSeguimientosRadicado'])->middleware('auth');
Route::post('ListarRespuestasAdjuntosSeguimientosRadicado', [radicacionController::class,'ListarRespuestasAdjuntosSeguimientosRadicado'])->middleware('auth');

// radicaciones
Route::get('radicacion',[radicacionController::class,'index'])->middleware('auth');
Route::post('ListarRadicados', [radicacionController::class,'Listar'])->middleware('auth');
Route::post('EliminarRadicado', [radicacionController::class,'Eliminar'])->middleware('auth');
Route::post('CrearRadicado', [radicacionController::class,'Crear'])->middleware('auth');
Route::post('MostrarRadicado', [radicacionController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarRadicado', [radicacionController::class,'Actualizar'])->middleware('auth');
Route::post('ListarArchivosRadicacion', [radicacionController::class,'ListarArchivosRadicacion'])->middleware('auth');
Route::post('TraerInformacionFactura', [radicacionController::class, 'TraerInformacionFactura'])->middleware('auth');
Route::post('TraerInfoContrato', [radicacionController::class, 'TraerInfoContrato'])->middleware('auth');
Route::post('ActualizarTipoLiquidacion', [radicacionController::class, 'ActualizarTipoLiquidacion'])->middleware('auth');
Route::post('obtenerIdCreacionRadicacion', [radicacionController::class, 'obtenerIdCreacionRadicacion'])->middleware('auth');
Route::post('obtenerDatosInicialesRadicado', [radicacionController::class, 'obtenerDatosInicialesRadicado'])->middleware('auth');
Route::post('obtenerContratosRadicadosPorClientes', [radicacionController::class, 'obtenerContratosRadicadosPorClientes'])->middleware('auth');
Route::post('ObtenerClienteContrato', [radicacionController::class, 'ObtenerClienteContrato'])->middleware('auth');
Route::post('obtenerinformacionContratoRadicado', [radicacionController::class, 'obtenerinformacionContratoRadicado'])->middleware('auth');
Route::post('guardarArchivoRadicacion', [radicacionController::class,'guardarArchivoRadicacion'])->middleware('auth');
Route::post('ListarArchivosRadicaciones', [radicacionController::class,'ListarArchivosRadicaciones'])->middleware('auth');
Route::post('obtenerItemsContratoRadicado', [radicacionController::class,'obtenerItemsContratoRadicado'])->middleware('auth');
Route::post('GuardarSeleccionarItemsContratos', [radicacionController::class,'GuardarSeleccionarItemsContratos'])->middleware('auth');
Route::post('ListarItemsRadicado', [radicacionController::class,'ListarItemsRadicado'])->middleware('auth');
Route::post('ActualizarItemRadicado', [radicacionController::class,'ActualizarItemRadicado'])->middleware('auth');
Route::post('ListarArchivosContratosCrear', [radicacionController::class,'ListarArchivosContratosCrear'])->middleware('auth');
Route::post('EliminarItemRadicado', [radicacionController::class, 'EliminarItemRadicado'])->middleware('auth');
Route::post('ListarAccesoriosRadicado', [radicacionController::class,'ListarAccesoriosRadicado'])->middleware('auth');
Route::post('CrearAccesorioRadicado', [radicacionController::class,'CrearAccesorioRadicado'])->middleware('auth');
Route::post('MostrarAccesorioRadicado', [radicacionController::class,'MostrarAccesorioRadicado'])->middleware('auth');
Route::post('ActualizarAccesorioRadicado', [radicacionController::class,'ActualizarAccesorioRadicado'])->middleware('auth');
Route::post('EliminarAccesorioRadicado', [radicacionController::class,'EliminarAccesorioRadicado'])->middleware('auth');
Route::post('ListarPerfilesRadicado', [radicacionController::class,'ListarPerfilesRadicado'])->middleware('auth');
Route::post('CrearPerfilRadicado', [radicacionController::class,'CrearPerfilRadicado'])->middleware('auth');
Route::post('MostrarPerfilRadicado', [radicacionController::class,'MostrarPerfilRadicado'])->middleware('auth');
Route::post('ActualizarPerfilRadicado', [radicacionController::class,'ActualizarPerfilRadicado'])->middleware('auth');
Route::post('EliminarPerfilRadicado', [radicacionController::class,'EliminarPerfilRadicado'])->middleware('auth');
Route::post('ListarReferenciasRadicacion', [radicacionController::class, 'ListarReferenciasRadicacion'])->middleware('auth');
Route::post('ListarVidriosPanelesRadicado', [radicacionController::class,'ListarVidriosPanelesRadicado'])->middleware('auth');
Route::post('CrearVidriosPaneleRadicado', [radicacionController::class,'CrearVidriosPaneleRadicado'])->middleware('auth');
Route::post('MostrarVidriosPaneleRadicado', [radicacionController::class,'MostrarVidriosPaneleRadicado'])->middleware('auth');
Route::post('ActualizarVidriosPaneleRadicado', [radicacionController::class,'ActualizarVidriosPaneleRadicado'])->middleware('auth');
Route::post('EliminarVidriosPaneleRadicado', [radicacionController::class,'EliminarVidriosPaneleRadicado'])->middleware('auth');
Route::post('ActualizarVidrios', [radicacionController::class,'ActualizarVidrios'])->middleware('auth');
Route::post('ListarVidriosItems', [radicacionController::class,'ListarVidriosItems'])->middleware('auth');
Route::post('MarcarFinalizadoCompromisoRadicado', [radicacionController::class, 'MarcarFinalizadoCompromisoRadicado'])->middleware('auth');
Route::post('mostrarAreaItem', [radicacionController::class, 'mostrarAreaItem'])->middleware('auth');
Route::post('ListarDetallesItem', [radicacionController::class, 'ListarDetallesItem'])->middleware('auth');
Route::post('CrearDetalleItem', [radicacionController::class, 'CrearDetalleItem'])->middleware('auth');
Route::post('GuardarInfoItemDetalle', [radicacionController::class, 'GuardarInfoItemDetalle'])->middleware('auth');
Route::post('EliminarInfoItemDetalle', [radicacionController::class, 'EliminarInfoItemDetalle'])->middleware('auth');
Route::post('GuardarValoresItem', [radicacionController::class, 'GuardarValoresItem'])->middleware('auth');
Route::post('MostrarCantidad', [radicacionController::class, 'MostrarCantidad'])->middleware('auth');
Route::post('EliminarAdjuntoRadicado', [radicacionController::class,'EliminarAdjuntoRadicado'])->middleware('auth');
Route::post('guardarArchivoRadicacionAlistamiento', [radicacionController::class,'guardarArchivoRadicacionAlistamiento'])->middleware('auth');
Route::post('ListarArchivosRadicacionAlistamiento', [radicacionController::class,'ListarArchivosRadicacionAlistamiento'])->middleware('auth');
Route::post('guardarArchivoRadicacionSuministros', [radicacionController::class, 'guardarArchivoRadicacionSuministros'])->middleware('auth');
Route::post('ListarArchivosRadicacionSuministros', [radicacionController::class,'ListarArchivosRadicacionSuministros'])->middleware('auth');
Route::post('AnularItemRadicado', [radicacionController::class,'AnularItemRadicado'])->middleware('auth');
Route::post('TraerEstadoItem', [radicacionController::class,'TraerEstadoItem'])->middleware('auth');
Route::post('BuscarInformacionRadicada', [radicacionController::class,'BuscarInformacionRadicada'])->middleware('auth');
Route::post('EliminarItemsRadicados', [radicacionController::class, 'EliminarItemsRadicados'])->middleware('auth');
Route::post('ListarInformacionRadicado', [radicacionController::class, 'ListarInformacionRadicado'])->middleware('auth');
Route::post('ObtenerDatosExportarRadicados', [radicacionController::class, 'ObtenerDatosExportarRadicados'])->middleware('auth');
Route::get('RadicadosExport',[radicacionController::class,'RadicadosExport'])->middleware('auth');
Route::post('EliminarArchivoModuloRadicadoRemision',[radicacionController::class,'EliminarArchivoModuloRadicadoRemision'])->middleware('auth');
Route::get('BuscarDiferenciasTotalesRadicados', [radicacionController::class, 'BuscarDiferenciasTotalesRadicados'])->middleware('auth');

// Aprobar-Anular Radicados
Route::post('GenerarOkComercial', [radicacionController::class,'GenerarOkComercial'])->middleware('auth');
Route::post('GenerarOkTecnico', [radicacionController::class,'GenerarOkTecnico'])->middleware('auth');
Route::post('AnularRadicado', [radicacionController::class,'AnularRadicado'])->middleware('auth');

// Seguimientos Radicacion
Route::post('ListarSeguimientos', [radicacionController::class,'ListarSeguimientos'])->middleware('auth');
Route::post('GuardarSeguimientoRadicado', [radicacionController::class, 'GuardarSeguimientoRadicado'])->middleware('auth');
Route::post('ListarRespuestasSeguimientosRadicado', [radicacionController::class,'ListarRespuestasSeguimientosRadicado'])->middleware('auth');
Route::post('GuardarRespuestaSeguimientoRadicado', [radicacionController::class,'GuardarRespuestaSeguimientoRadicado'])->middleware('auth');

// Orden de radicacion
Route::post('GuardarOrdenRadicacion', [radicacionController::class, 'GuardarOrdenRadicacion'])->middleware('auth');
Route::post('MostrarOrdenRadicacion', [radicacionController::class, 'MostrarOrdenRadicacion'])->middleware('auth');
Route::post('ActualizarValoresRadicadoTotales', [radicacionController::class, 'ActualizarValoresRadicadoTotales'])->middleware('auth');
Route::get('AccesoriosRadicadosExport/{idRadicado}', [radicacionController::class, 'AccesoriosRadicadosExport'])->middleware('auth');
Route::get('vidriosRadicadosExport/{idRadicado}', [radicacionController::class, 'vidriosRadicadosExport'])->middleware('auth');
Route::get('perfilesRadicadosExport/{idRadicado}', [radicacionController::class, 'perfilesRadicadosExport'])->middleware('auth');
Route::post('getInformacionRadicado', [radicacionController::class, 'getInformacionRadicado'])->middleware('auth');
Route::post('calcularValorRadicadoCondescuentos', [radicacionController::class, 'calcularValorRadicadoCondescuentos'])->middleware('auth');
Route::post('ListarArchivosAccesoriosRadicado', [radicacionController::class, 'ListarArchivosAccesoriosRadicado'])->middleware('auth');
Route::post('ListarAdjuntosXtipoDocumentoRadicacion', [radicacionController::class, 'ListarAdjuntosXtipoDocumentoRadicacion'])->middleware('auth');
Route::post('eliminarArchivoModuloRadicado', [radicacionController::class, 'eliminarArchivoModuloRadicado'])->middleware('auth');
Route::post('ListarArchivosPerfilesRadicado', [radicacionController::class, 'ListarArchivosPerfilesRadicado'])->middleware('auth');
Route::post('listarVidriosxContrato', [radicacionController::class, 'listarVidriosxContrato'])->middleware('auth');
Route::post('ListarArchivosVidriosPanlesRadicado', [radicacionController::class, 'ListarArchivosVidriosPanlesRadicado'])->middleware('auth');
Route::post('CrearAdjuntoOrdenCarpetaRadicado', [radicacionController::class, 'CrearAdjuntoOrdenCarpetaRadicado'])->middleware('auth');
Route::post('CrearAdjuntoRemisionCarpetaRadicado', [radicacionController::class, 'CrearAdjuntoRemisionCarpetaRadicado'])->middleware('auth');
Route::post('GenerarOkProduccion', [radicacionController::class, 'GenerarOkProduccion'])->middleware('auth');
Route::post('CambiarValorRadicado', [radicacionController::class, 'CambiarValorRadicado'])->middleware('auth');
Route::post('BuscarPlanosRadicado', [radicacionController::class, 'BuscarPlanosRadicado'])->middleware('auth');

// Radicacion Compras
Route::get('radicacion-compras',[RadicacionComprasController::class,'index'])->middleware('auth');
Route::post('ListarRadicadosCompras', [RadicacionComprasController::class,'Listar'])->middleware('auth');
Route::post('GenerarOkCompras', [RadicacionComprasController::class,'GenerarOkCompras'])->middleware('auth');
Route::post('ListarUsuariosAlmacen', [RadicacionComprasController::class,'ListarUsuariosAlmacen'])->middleware('auth');
Route::post('MostrarUsuariosAlmacen', [RadicacionComprasController::class,'MostrarUsuariosAlmacen'])->middleware('auth');
Route::post('ActualizarUsuariosAlmacen', [RadicacionComprasController::class,'ActualizarUsuariosAlmacen'])->middleware('auth');
Route::post('EnviarAlmacen', [RadicacionComprasController::class,'EnviarAlmacen'])->middleware('auth');
Route::post('GenerarOkAlmacen', [RadicacionComprasController::class,'GenerarOkAlmacen'])->middleware('auth');

// Test
Route::get('compras-update', [RadicacionComprasController::class,'ActualizarCompras'])->middleware('auth');

Route::post('ActualizarRadicadoCompras', [RadicacionComprasController::class,'ActualizarRadicadoCompras'])->middleware('auth');
Route::post('EnviarRadicadoAlmacen', [RadicacionComprasController::class,'EnviarRadicadoAlmacen'])->middleware('auth');
// Route::post('ListarSolicitudesMateriales', [RadicacionComprasController::class,'ListarSolicitudesMateriales'])->middleware('auth');
Route::post('EnviarMaterial', [RadicacionComprasController::class,'EnviarMaterial'])->middleware('auth');
Route::post('EnviarMaterialSeleccionado', [RadicacionComprasController::class,'EnviarMaterialSeleccionado'])->middleware('auth');


// Rutas productos arketipos
Route::get('/productosArketipos', [ProductosArketiposController::class,'index'])->middleware('auth');
Route::post('ListarProductosM', [ProductosArketiposController::class,'Listar'])->middleware('auth');
Route::post('GuardarProductoM', [ProductosArketiposController::class,'Guardar'])->middleware('auth');
Route::post('EliminarProductoM', [ProductosArketiposController::class,'Eliminar'])->middleware('auth');
Route::post('MostrarProductoM', [ProductosArketiposController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarProductoM', [ProductosArketiposController::class,'Actualizar'])->middleware('auth');
Route::post('importProductos', [ProductosArketiposController::class,'importProductos'])->middleware('auth');

// Rutas ingenierias
Route::get('/ingenierias', [IngenieriasController::class,'index'])->middleware('auth');
Route::post('ListarRadicadosPendientes', [IngenieriasController::class,'ListarRadicadosPendientes'])->middleware('auth');
Route::post('ProgramarRadicadosIngenieria', [IngenieriasController::class,'ProgramarRadicadosIngenieria'])->middleware('auth');
Route::post('ProgramarRadicadoIngenieria', [IngenieriasController::class,'ProgramarRadicadoIngenieria'])->middleware('auth');
Route::post('ListarRadicadosIngenieria', [IngenieriasController::class,'ListarRadicadosIngenieria'])->middleware('auth');
Route::post('MostrarRadicadoIngeniria', [IngenieriasController::class,'MostrarRadicadoIngeniria'])->middleware('auth');
Route::post('ActualizarRadicadoIngeniria', [IngenieriasController::class,'ActualizarRadicadoIngeniria'])->middleware('auth');
Route::post('ColocarOkingenieria', [IngenieriasController::class,'ColocarOkingenieria'])->middleware('auth');
Route::post('enviarMailOkIngenieria', [IngenieriasController::class,'enviarMailOkIngenieria'])->middleware('auth');
Route::post('ColocarEnProcesoIngenieria', [IngenieriasController::class,'ColocarEnProcesoIngenieria'])->middleware('auth');
Route::post('ColocarFinalizaringenieria', [IngenieriasController::class,'ColocarFinalizaringenieria'])->middleware('auth');
Route::post('enviarMailResponsable', [IngenieriasController::class,'enviarMailResponsable'])->middleware('auth');
Route::post('ActualizarAdjuntoSeguimiento', [IngenieriasController::class,'ActualizarAdjuntoSeguimiento'])->middleware('auth');
Route::post('ListarArchivosRadicacionXTipoDocumento', [IngenieriasController::class,'ListarArchivosRadicacionXTipoDocumento'])->middleware('auth');
Route::post('ListarArchivosRadicacionesXtipodocumento', [IngenieriasController::class,'ListarArchivosRadicacionesXtipodocumento'])->middleware('auth');
Route::post('GuardarOpItemIngenieria', [IngenieriasController::class,'GuardarOpItemIngenieria'])->middleware('auth');
Route::post('ListarOpItemIngenieria', [IngenieriasController::class,'ListarOpItemIngenieria'])->middleware('auth');
Route::post('guardarArchivoIngenieria', [IngenieriasController::class,'guardarArchivoIngenieria'])->middleware('auth');

Route::post('GuardarArchivosIngenieria', [IngenieriasController::class,'GuardarArchivosIngenieria'])->middleware('auth');
Route::post('EliminarAdjuntosNuevos', [IngenieriasController::class,'EliminarAdjuntosNuevos'])->middleware('auth');
Route::post('EliminarAdjuntoNuevo', [IngenieriasController::class,'EliminarAdjuntoNuevo'])->middleware('auth');
Route::post('TraerEmailsRolCompras', [IngenieriasController::class,'TraerEmailsRolCompras'])->middleware('auth');

Route::post('ListarAdjuntosIngenieria', [IngenieriasController::class,'ListarAdjuntosIngenieria'])->middleware('auth');
Route::post('ListarAdjuntosOrdenProduccionGeneral', [IngenieriasController::class,'ListarAdjuntosOrdenProduccionGeneral'])->middleware('auth');
Route::post('enviarMailUsuariosCompras', [IngenieriasController::class,'enviarMailUsuariosCompras'])->middleware('auth');
Route::post('GuardarArchivoOrdenProduccion', [IngenieriasController::class, 'GuardarArchivoOrdenProduccion'])->middleware('auth');
Route::post('GuardarAdjuntosOrdenProduccionGeneral', [IngenieriasController::class, 'GuardarAdjuntosOrdenProduccionGeneral'])->middleware('auth');
Route::post('ListarArchivosOrdenProduccion', [IngenieriasController::class, 'ListarArchivosOrdenProduccion'])->middleware('auth');
Route::post('EliminarAdjuntoOrdenProduccion', [IngenieriasController::class, 'EliminarAdjuntoOrdenProduccion'])->middleware('auth');
Route::post('MostrarOrdenProduccion', [IngenieriasController::class, 'MostrarOrdenProduccion'])->middleware('auth');
Route::post('FinalizarActividadIngenieria', [IngenieriasController::class, 'FinalizarActividadIngenieria'])->middleware('auth');
Route::post('AnularDetalleItem', [IngenieriasController::class, 'AnularDetalleItem'])->middleware('auth');

// Suspensiones de radicados (Ingeniería)
Route::post('ListarSuspensionesRadicado', [RadicacionesSuspensionesController::class, 'ListarSuspensionesRadicado'])->middleware('auth');
Route::post('SuspenderRadicado', [RadicacionesSuspensionesController::class, 'SuspenderRadicado'])->middleware('auth');
Route::post('FinalizarSuspensionRadicado', [RadicacionesSuspensionesController::class, 'FinalizarSuspensionRadicado'])->middleware('auth');
Route::post('EliminarAdjuntoIngenieria', [IngenieriasController::class, 'EliminarAdjuntoIngenieria'])->middleware('auth');
Route::post('BajarRadicadoPlanta', [IngenieriasController::class, 'BajarRadicadoPlanta'])->middleware('auth');
Route::post('GuardarRevisionIngenieria', [IngenieriasController::class, 'GuardarRevisionIngenieria'])->middleware('auth');
Route::post('MostrarRevision', [IngenieriasController::class, 'MostrarRevision'])->middleware('auth');
Route::post('ObtenerIdsExportarIngenieria', [IngenieriasController::class, 'ObtenerIdsExportarIngenieria'])->middleware('auth');
Route::get('exportarRegistrosIngenieria', [IngenieriasController::class,'exportarRegistrosIngenieria'])->middleware('auth');
Route::post('ListarOrdenesProduccion', [IngenieriasController::class, 'ListarOrdenesProduccion'])->middleware('auth');
Route::post('AgregarOrdenProduccion', [IngenieriasController::class, 'AgregarOrdenProduccion'])->middleware('auth');
Route::post('AgregarOrdenProduccionInicial', [IngenieriasController::class, 'AgregarOrdenProduccionInicial'])->middleware('auth');
Route::post('FinalizarOrdenesProduccion', [IngenieriasController::class, 'FinalizarOrdenesProduccion'])->middleware('auth');
Route::post('EliminarOrdenProduccion', [IngenieriasController::class, 'EliminarOrdenProduccion'])->middleware('auth');
Route::post('TraerSistemasProduccion', [IngenieriasController::class, 'TraerSistemasProduccion'])->middleware('auth');
Route::post('GuardarOrdenProduccion', [IngenieriasController::class, 'GuardarOrdenProduccion'])->middleware('auth');
Route::post('guardarRegistroPintura', [IngenieriasController::class, 'GuardarRegistroPintura'])->middleware('auth');
Route::post('EliminarParticipanteIngenieria', [IngenieriasController::class, 'EliminarParticipanteIngenieria'])->middleware('auth');
Route::post('AgregarParticipanteIngenieria', [IngenieriasController::class, 'AgregarParticipanteIngenieria'])->middleware('auth');
Route::post('AgregarListadoVidrio', [IngenieriasController::class, 'AgregarListadoVidrio'])->middleware('auth');
Route::post('ReemplazarListadoVidrio', [IngenieriasController::class, 'ReemplazarListadoVidrio'])->middleware('auth');

// Produccion
Route::get('/programacionProduccion', [produccion::class,'index'])->middleware('auth');
Route::post('ListarRadicadosPendientesProgramacion', [produccion::class, 'ListarRadicadosPendientesProgramacion'])->middleware('auth');
Route::post('GuardarProgramacionProduccion', [produccion::class, 'GuardarProgramacionProduccion'])->middleware('auth');
Route::post('VerProgramaciones', [produccion::class, 'VerProgramaciones'])-> middleware('auth');

// Capacidad instalada - Produccion
Route::get('capacidad-instalada', [CapacidadInstaladaController::class, 'index'])->middleware('auth');
Route::post('ListarCapacidadInstalada', [CapacidadInstaladaController::class, 'Listar'])->middleware('auth');
Route::post('GuardarCapacidadInstalada', [CapacidadInstaladaController::class, 'Guardar'])->middleware('auth');
Route::post('ListarHistorialCapacidadInstalada', [CapacidadInstaladaController::class, 'ListarHistorial'])->middleware('auth');

// Programación semanal de producción - reemplaza en el menú a programacionProduccion
Route::get('programacion-produccion', [ProgramacionSemanalController::class, 'cumplimiento'])->middleware('auth');
Route::get('programar-produccion', [ProgramacionSemanalController::class, 'index'])->middleware('auth');
Route::post('ListarOpsProgramacion', [ProgramacionSemanalController::class, 'ListarOps'])->middleware('auth');
Route::post('ListarProgramacionSemana', [ProgramacionSemanalController::class, 'ListarSemana'])->middleware('auth');
Route::post('GuardarProgramacionSemana', [ProgramacionSemanalController::class, 'GuardarSemana'])->middleware('auth');
Route::post('AbrirSemanaProgramacion', [ProgramacionSemanalController::class, 'AbrirSemana'])->middleware('auth');
Route::post('ListarCumplimientoProgramacion', [ProgramacionSemanalController::class, 'ListarCumplimiento'])->middleware('auth');
Route::post('ExportarProgramacionSemana', [ProgramacionSemanalController::class, 'ExportarSemana'])->middleware('auth');

// Control de planta - Produccion
Route::get('/controlPlanta', [control_planta_controller::class, 'index'])->middleware('auth');
Route::post('ListarRadicadosProduccion', [control_planta_controller::class, 'ListarRadicadosProduccion'])->middleware('auth');
// pruebas
// correo personalizado envio informacion
// globalEnviarCorreoPersonalizadoAjax
Route::get('/enviarCorreoPersonalizadoGet/{destinatariosArray}/{asunto}/{cuerpoHmtl}', [CorreoController::class, 'enviarCorreoPersonalizadoGet'])->middleware('auth');
Route::post('enviarCorreoPersonalizadoPost', [CorreoController::class, 'enviarCorreoPersonalizadoPost'])->middleware('auth');

//radicaciones_producciones
Route::get('radicacion_produccion',[radicacionesProduccionesController::class,'index'])->middleware('auth');
Route::get('radicacionesOpsExport', [radicacionesProduccionesController::class, 'radicacionesOpsExport'])->middleware('auth');
Route::post('guardarIdsParaExportarOps', [radicacionesProduccionesController::class, 'guardarIdsParaExportarOps'])->middleware('auth');
Route::post('obtenerRegistrosPorModuloFiltro', [radicacionesProduccionesController::class, 'obtenerRegistrosPorModuloFiltro'])->middleware('auth');
Route::post('ListarRadicados_produccion', [radicacionesProduccionesController::class,'Listar'])->middleware('auth');
Route::post('obtenerFiltrosMultiples_produccion', [radicacionesProduccionesController::class,'obtenerFiltrosMultiples_produccion'])->middleware('auth');
Route::post('obtenerDatosInicialesRadicado_produccion', [radicacionesProduccionesController::class, 'obtenerDatosInicialesRadicado'])->middleware('auth');
Route::post('GuardarAdjuntoRespuestaRadicado_produccion', [radicacionesProduccionesController::class,'GuardarAdjuntoRespuestaRadicado'])->middleware('auth');
Route::post('ListarAdjuntosSeguimientosRadicado_produccion', [radicacionesProduccionesController::class,'ListarAdjuntosSeguimientosRadicado'])->middleware('auth');
Route::post('ListarRespuestasAdjuntosSeguimientosRadicado_produccion', [radicacionesProduccionesController::class,'ListarRespuestasAdjuntosSeguimientosRadicado'])->middleware('auth');
Route::post('filtrarRangoFechaRadicadoProduccion', [radicacionesProduccionesController::class,'filtrarRangoFechaRadicadoProduccion'])->middleware('auth');
Route::post('Listarporestado_produccion', [radicacionesProduccionesController::class,'Listarporestado'])->middleware('auth');

// Dashboard
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::post('TraerValoresIndicadores', [DashboardController::class, 'TraerValoresIndicadores'])->middleware('auth');
Route::post('TraerTipoUsuario', [DashboardController::class, 'TraerTipoUsuario'])->middleware('auth');
Route::post('TraerValoresGraficaProductividadIngenieria', [DashboardController::class, 'TraerValoresGraficaProductividadIngenieria'])->middleware('auth');
Route::post('TraerValoresVentaAsesores', [DashboardController::class, 'TraerValoresVentaAsesores'])->middleware('auth');
Route::post('TraerValoresVentaSistemas', [DashboardController::class, 'TraerValoresVentaSistemas'])->middleware('auth');
Route::post('TraerInformacionMapa', [DashboardController::class, 'TraerInformacionMapa'])->middleware('auth');
Route::post('ListarContratosIndicadores', [DashboardController::class, 'ListarContratosIndicadores'])->middleware('auth');
Route::post('TraerValoresGraficaBarrasContratos', [DashboardController::class, 'TraerValoresGraficaBarrasContratos'])->middleware('auth');
Route::post('TraerValoresGraficaCapacidadInstalada', [DashboardController::class, 'TraerValoresGraficaCapacidadInstalada'])->middleware('auth');

// Rutas vehiculos
Route::get('/vehiculos', [VehiculosController::class,'index'])->middleware('auth');
Route::post('ListarVehiculos', [VehiculosController::class,'Listar'])->middleware('auth');
Route::post('GuardarVehiculo', [VehiculosController::class,'Guardar'])->middleware('auth');
Route::post('EliminarVehiculo', [VehiculosController::class,'Eliminar'])->middleware('auth');
Route::post('MostrarVehiculo', [VehiculosController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarVehiculo', [VehiculosController::class,'Actualizar'])->middleware('auth');

// Rutas Tipos Vehiculos
Route::get('/tipos-vehiculos', [TiposVehiculosController::class,'index'])->middleware('auth');
Route::post('ListarTiposVehiculos', [TiposVehiculosController::class,'Listar'])->middleware('auth');
Route::post('GuardarTipoVehiculo', [TiposVehiculosController::class,'Guardar'])->middleware('auth');
Route::post('EliminarTipoVehiculo', [TiposVehiculosController::class,'Eliminar'])->middleware('auth');
Route::post('MostrarTipoVehiculo', [TiposVehiculosController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarTipoVehiculo', [TiposVehiculosController::class,'Actualizar'])->middleware('auth');

// Rutas Precios Instalaciones
Route::get('/listas-precios', [PreciosInstalacionesController::class,'index'])->middleware('auth');
Route::post('CrearIdListadoPrecios', [PreciosInstalacionesController::class,'CrearIdListadoPrecios'])->middleware('auth');
Route::post('GuardarListaPrecios', [PreciosInstalacionesController::class,'GuardarListaPrecios'])->middleware('auth');
Route::post('ListarDatosIniciales', [PreciosInstalacionesController::class,'ListarDatosIniciales'])->middleware('auth');
Route::post('ListarListasPrecios', [PreciosInstalacionesController::class,'ListarListasPrecios'])->middleware('auth');
Route::post('MostrarListaPrecios', [PreciosInstalacionesController::class,'MostrarListaPrecios'])->middleware('auth');
Route::post('EliminarListaPrecios', [PreciosInstalacionesController::class,'EliminarListaPrecios'])->middleware('auth');
Route::post('GuardarRecargo', [PreciosInstalacionesController::class,'GuardarRecargo'])->middleware('auth');
Route::post('ListarRecargos', [PreciosInstalacionesController::class,'ListarRecargos'])->middleware('auth');
Route::post('ActualizarRecargo', [PreciosInstalacionesController::class,'ActualizarRecargo'])->middleware('auth');
Route::post('EliminarRecargo', [PreciosInstalacionesController::class,'EliminarRecargo'])->middleware('auth');
Route::post('MostrarRecargo', [PreciosInstalacionesController::class,'MostrarRecargo'])->middleware('auth');
Route::post('DuplicarListaPrecios', [PreciosInstalacionesController::class,'DuplicarListaPrecios'])->middleware('auth');
Route::post('InactivarListaPrecios', [PreciosInstalacionesController::class,'InactivarListaPrecios'])->middleware('auth');

// Limpiezade cache
Route::get('/clear-cache', function() {
  // Artisan::call('optimize:clear');
  // Artisan::call('route:clear');
  // Artisan::call('config:clear');
  // Artisan::call('config:cache');
  // Artisan::call('cache:clear');
  Artisan::call('app:clear-cache');

  // return redirect()->to('/home');
  return redirect()->to('https://skala.sodeker.com/home');
});


//pruebas
Route::get('pruebasChats', [chatsController::class,'pruebasChats'])->middleware('auth');
Route::post('GuardarSeguimientoChats', [chatsController::class, 'GuardarSeguimientoChats'])->middleware('auth');
Route::post('GuardarRespuestaChats', [chatsController::class, 'GuardarRespuestaChats'])->middleware('auth');
Route::post('GuardarAdjuntoRespuestaChats', [chatsController::class, 'GuardarAdjuntoRespuestaChats'])->middleware('auth');
Route::post('ListarRespuestasAdjuntosChats', [chatsController::class, 'ListarRespuestasAdjuntosChats'])->middleware('auth');
Route::post('ListarSeguimientosAdjuntosChats', [chatsController::class, 'ListarSeguimientosAdjuntosChats'])->middleware('auth');
Route::post('ListarUsuariosChats', [chatsController::class, 'ListarUsuariosChats'])->middleware('auth');
Route::post('ListarSeguimientosChats', [chatsController::class, 'ListarSeguimientosChats'])->middleware('auth');
Route::post('ListarAdjuntosSeguimientosChats', [chatsController::class,'ListarAdjuntosSeguimientosChats'])->middleware('auth');
Route::post('ListarRespuestasSeguimientosChats', [chatsController::class,'ListarRespuestasSeguimientosChats'])->middleware('auth');
Route::post('CambiarEstadoTarea', [chatsController::class,'CambiarEstadoTarea'])->middleware('auth');
Route::get('mapah',[radicacionController::class,'mapah'])->middleware('auth');
Route::get('obtenerTokenApiBackSynology', [SynologyController::class,'obtenerTokenApiBackSynology'])->middleware('auth');
Route::get('getValorBase/{idContrato}',[ContratosController::class,'getValorBase'])->middleware('auth');
Route::get('ColocarValorBaseContratos',[ContratosController::class,'ColocarValorBaseContratos'])->middleware('auth');
Route::get('asignarValoresTotalesContratos/{idContrato}',[ContratosController::class,'asignarValoresTotalesContratos'])->middleware('auth');

Route::get('CalcularValorTotalContrato/{idContrato}',[ContratosController::class,'CalcularValorTotalContrato'])->middleware('auth');
Route::get('ActualizarTotalesContratoMasivo',[ContratosController::class,'ActualizarTotalesContratoMasivo'])->middleware('auth');
Route::get('VerificarTotalesContratos',[ContratosController::class,'VerificarTotalesContratos'])->middleware('auth');
//visualizador chats componente
Route::post('ListarSeguimientosChatsVisualizar', [chatsController::class, 'ListarSeguimientosChatsVisualizar'])->middleware('auth');
Route::post('ListarRespuestasSeguimientosChatsVisualizar', [chatsController::class, 'ListarRespuestasSeguimientosChatsVisualizar'])->middleware('auth');
Route::post('ListarAdjuntosSeguimientosChatsVisualizar', [chatsController::class, 'ListarAdjuntosSeguimientosChatsVisualizar'])->middleware('auth');
Route::post('ListarRespuestasAdjuntosChatsVisualizar', [chatsController::class, 'ListarRespuestasAdjuntosChatsVisualizar'])->middleware('auth');

Route::get('migracionChatsContratos',[chatsController::class,'migracionChatsContratos'])->middleware('auth');
Route::get('migracionChatsRadicaciones',[chatsController::class,'migracionChatsRadicaciones'])->middleware('auth');

Route::get('registro/{id}/{modulo}', [SynologyController::class,'showDetail'])->middleware('auth');
Route::get('listarArchivosSy', [SynologyController::class,'listarArchivos'])->middleware('auth');
Route::get('obtenerTokenSyncnology', [SynologyController::class,'obtenerTokenSyncnology']);
Route::get('retrieve', [SynologyController::class,'Retrieve']);
Route::get('enviarAllArchivosTercerosNas', [SynologyController::class,'enviarAllArchivosTercerosNas']);
Route::post('mostrarDocumentoTercerosNas', [SynologyController::class,'mostrarDocumentoTercerosNas']);
Route::get('descargarDocumentoNas/{id}', [SynologyController::class,'descargarDocumentoNas']);

Route::get('pruebaMapa/{array}', [rolesController::class,'pruebaMapa']);

Route::get('test-mail', [CorreoController::class, 'testMail']);
Route::get('test-brevo-mail', [MailerController::class,'sendMailTest'])->middleware('auth');
Route::post('sendMail', [MailerController::class,'sendMail'])->middleware('auth');

Route::post('ObtenerIdUsuario', [UsuariosController::class, 'ObtenerIdUsuario'])->middleware('auth');
Route::get('accesorios/import-json', [AccesoriosController::class,'DataImportJson']);
Route::get('codigosDian', [AccesoriosController::class,'codigoDianDataImportJson']);

//sistemas
Route::get('sistemas', [SistemasController::class,'index'])->middleware('auth');
Route::post('ListarSistema', [SistemasController::class, 'Listar'])->middleware('auth');
Route::post('ListarListasPreciosSistemas', [SistemasController::class, 'ListarListasPrecios'])->middleware('auth');
Route::post('GuardarSistemas', [SistemasController::class, 'Guardar'])->middleware('auth');
Route::post('MostrarSistemas', [SistemasController::class, 'Mostrar'])->middleware('auth');
Route::post('ActualizarSistemas', [SistemasController::class, 'Actualizar'])->middleware('auth');
Route::post('EliminarSistemas', [SistemasController::class, 'Eliminar'])->middleware('auth');
Route::post('ELiminarAdjuntoSistemas', [SistemasController::class, 'ELiminarAdjuntoSistemas'])->middleware('auth');
Route::post('ListarSistemasCategorias', [SistemasController::class, 'ListarSistemasCategorias'])->middleware('auth');

//precios instalaciones unidades
Route::resource('unidades-medidas', PreciosInstalacionesUnidadesMedidasController::class)->middleware('auth');
Route::post('ListarPreciosUnidades', [PreciosInstalacionesUnidadesMedidasController::class,'Listar'])->middleware('auth');
Route::post('EliminarPrecioUnidad', [PreciosInstalacionesUnidadesMedidasController::class,'Eliminar'])->middleware('auth');
Route::post('CrearPrecioUnidad', [PreciosInstalacionesUnidadesMedidasController::class,'Crear'])->middleware('auth');
Route::post('MostrarPreciosUnidades', [PreciosInstalacionesUnidadesMedidasController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarPrecioUnidad', [PreciosInstalacionesUnidadesMedidasController::class,'Actualizar'])->middleware('auth');

Route::get('categorias', [PreciosInstalacionesCategoriasController::class,'index'])->middleware('auth');
Route::post('ListarPreciosCategorias', [PreciosInstalacionesCategoriasController::class,'Listar'])->middleware('auth');
Route::post('EliminarPreciosCategoria', [PreciosInstalacionesCategoriasController::class,'Eliminar'])->middleware('auth');
Route::post('CrearPreciosCategoria', [PreciosInstalacionesCategoriasController::class,'Crear'])->middleware('auth');
Route::post('MostrarPreciosCategoria', [PreciosInstalacionesCategoriasController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarPreciosCategoria', [PreciosInstalacionesCategoriasController::class,'Actualizar'])->middleware('auth');

// Produccion sistemas
Route::resource('produccion-sistemas', ProduccionSistemasController::class)->middleware('auth');
Route::post('ListarSistemas', [ProduccionSistemasController::class,'Listar'])->middleware('auth');
Route::post('EliminarSistema', [ProduccionSistemasController::class,'Eliminar'])->middleware('auth');
Route::post('CrearSistema', [ProduccionSistemasController::class,'Crear'])->middleware('auth');
Route::post('MostrarSistema', [ProduccionSistemasController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarSistema', [ProduccionSistemasController::class,'Actualizar'])->middleware('auth');

// Produccion lineas
Route::resource('produccion-lineas', ProduccionLineasController::class)->middleware('auth');
Route::post('ListarLineas', [ProduccionLineasController::class,'Listar'])->middleware('auth');
Route::post('EliminarLinea', [ProduccionLineasController::class,'Eliminar'])->middleware('auth');
Route::post('CrearLinea', [ProduccionLineasController::class,'Crear'])->middleware('auth');
Route::post('MostrarLinea', [ProduccionLineasController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarLinea', [ProduccionLineasController::class,'Actualizar'])->middleware('auth');
Route::post('CambiarEstadoProduccionLinea', [ProduccionLineasController::class,'CambiarEstado'])->middleware('auth');

// Produccion familias
Route::resource('produccion-familias', ProduccionFamiliasController::class)->middleware('auth');
Route::post('ListarFamilias', [ProduccionFamiliasController::class,'Listar'])->middleware('auth');
Route::post('EliminarFamilia', [ProduccionFamiliasController::class,'Eliminar'])->middleware('auth');
Route::post('CrearFamilia', [ProduccionFamiliasController::class,'Crear'])->middleware('auth');
Route::post('MostrarFamilia', [ProduccionFamiliasController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarFamilia', [ProduccionFamiliasController::class,'Actualizar'])->middleware('auth');

// Base ordenes produccion
Route::get('base-ordenes-produccion', [BaseOrdenesProduccionController::class,'index'])->middleware('auth')->name('base-ordenes-produccion');
Route::post('ListarBaseOrdenesProduccion', [BaseOrdenesProduccionController::class,'ListarBaseOrdenesProduccion'])->middleware('auth');
Route::post('ListarOperariosProduccion', [BaseOrdenesProduccionController::class,'ListarOperariosProduccion'])->middleware('auth');
// Route::post('GuardarRegistroPintura', [BaseOrdenesProduccionController::class,'GuardarRegistroPintura'])->middleware('auth');
Route::post('TraerInformacionRegistroPintura', [BaseOrdenesProduccionController::class,'TraerInformacionRegistroPintura'])->middleware('auth');
Route::post('GuardarDetalleCorte', [BaseOrdenesProduccionController::class,'GuardarDetalleCorte'])->middleware('auth');
Route::post('ListarDetallesCorte', [BaseOrdenesProduccionController::class,'ListarDetallesCorte'])->middleware('auth');
Route::post('MostrarDetalleCorte', [BaseOrdenesProduccionController::class,'MostrarDetalleCorte'])->middleware('auth');
Route::post('FinalizarCorte', [BaseOrdenesProduccionController::class,'FinalizarCorte'])->middleware('auth');
Route::post('FinalizarEnsambleOrden', [BaseOrdenesProduccionController::class,'FinalizarEnsamble'])->middleware('auth');
Route::post('FinalizarTroquelado', [BaseOrdenesProduccionController::class,'FinalizarTroquelado'])->middleware('auth');
Route::post('AnularDetalleCorte', [BaseOrdenesProduccionController::class,'AnularDetalleCorte'])->middleware('auth');
Route::post('AnularDetalleEnsamble', [BaseOrdenesProduccionController::class,'AnularDetalleEnsamble'])->middleware('auth');
Route::post('AnularDetalleTroquelado', [BaseOrdenesProduccionController::class,'AnularDetalleTroquelado'])->middleware('auth');
Route::post('ActualizarDetalleCorte', [BaseOrdenesProduccionController::class,'ActualizarDetalleCorte'])->middleware('auth');
Route::post('ActualizarDetalleEnsamble', [BaseOrdenesProduccionController::class,'ActualizarDetalleEnsamble'])->middleware('auth');
Route::post('ActualizarDetalleTroquelado', [BaseOrdenesProduccionController::class,'ActualizarDetalleTroquelado'])->middleware('auth');
Route::post('MostrarDetalleTroquelado', [BaseOrdenesProduccionController::class,'MostrarDetalleTroquelado'])->middleware('auth');
Route::post('MostrarDetalleEnsamble', [BaseOrdenesProduccionController::class,'MostrarDetalleEnsamble'])->middleware('auth');
Route::post('GuardarDetalleTroquelado', [BaseOrdenesProduccionController::class,'GuardarDetalleTroquelado'])->middleware('auth');
Route::post('ListarDetallesTroquelado', [BaseOrdenesProduccionController::class,'ListarDetallesTroquelado'])->middleware('auth');
Route::post('GuardarDetalleEnsamble', [BaseOrdenesProduccionController::class,'GuardarDetalleEnsamble'])->middleware('auth');
Route::post('ListarDetallesEnsamble', [BaseOrdenesProduccionController::class,'ListarDetallesEnsamble'])->middleware('auth');
Route::post('MostarResponsablesEnsamble', [BaseOrdenesProduccionController::class,'MostarResponsablesEnsamble'])->middleware('auth');
Route::post('HabilitarSolicitudMaterialEnsamble', [BaseOrdenesProduccionController::class,'HabilitarSolicitudMaterialEnsamble'])->middleware('auth');
Route::post('FinalizarSolicitudMaterialEnsamble', [BaseOrdenesProduccionController::class,'FinalizarSolicitudMaterialEnsamble'])->middleware('auth');
Route::post('obtenerDatosInicialesOrdenesProduccion', [BaseOrdenesProduccionController::class,'obtenerDatosInicialesOrdenesProduccion'])->middleware('auth');
//rutas para seleccion multipe de opes

//reporte ordenes produccion
Route::post('GenerarReporteOrdenesProduccion', [BaseOrdenesProduccionController::class,'GenerarReporteOrdenesProduccion'])->middleware('auth');
//ensmable
Route::post('ListarDetallesPorOpesSeleccionadasEnsamble', [BaseOrdenesProduccionController::class,'ListarDetallesPorOpesSeleccionadasEnsamble'])->middleware('auth');
Route::post('GuardarDetallesOpesSeleccionadasEnsamble', [BaseOrdenesProduccionController::class,'GuardarDetallesOpesSeleccionadasEnsamble'])->middleware('auth');
Route::post('ActualizarDetallesOpesSeleccionadasEnsamble', [BaseOrdenesProduccionController::class,'ActualizarDetallesOpesSeleccionadasEnsamble'])->middleware('auth');
Route::post('FinalizarActividadEnsambleOpesSeleccionadas', [BaseOrdenesProduccionController::class,'FinalizarActividadEnsambleOpesSeleccionadas'])->middleware('auth');
//fin ensamble
//despacho
Route::post('ListarDetallesPorOpesSeleccionadasDespacho', [BaseOrdenesProduccionController::class,'ListarDetallesPorOpesSeleccionadasDespacho'])->middleware('auth');
Route::post('GuardarDetallesOpesSeleccionadasDespacho', [BaseOrdenesProduccionController::class,'GuardarDetallesOpesSeleccionadasDespacho'])->middleware('auth');
Route::post('ActualizarDetallesOpesSeleccionadasDespacho', [BaseOrdenesProduccionController::class,'ActualizarDetallesOpesSeleccionadasDespacho'])->middleware('auth');
Route::post('FinalizarActividadDespachoOpesSeleccionadas', [BaseOrdenesProduccionController::class,'FinalizarActividadDespachoOpesSeleccionadas'])->middleware('auth');
Route::post('ActualizarDetalleDespacho', [BaseOrdenesProduccionController::class,'ActualizarDetalleDespacho'])->middleware('auth');
//fin despacho
//calidad
Route::post('ListarDetallesPorOpesSeleccionadasCalidad', [BaseOrdenesProduccionController::class,'ListarDetallesPorOpesSeleccionadasCalidad'])->middleware('auth');
Route::post('GuardarDetallesOpesSeleccionadasCalidad', [BaseOrdenesProduccionController::class,'GuardarDetallesOpesSeleccionadasCalidad'])->middleware('auth');
Route::post('ActualizarDetallesOpesSeleccionadasCalidad', [BaseOrdenesProduccionController::class,'ActualizarDetallesOpesSeleccionadasCalidad'])->middleware('auth');
Route::post('FinalizarActividadCalidadOpesSeleccionadas', [BaseOrdenesProduccionController::class,'FinalizarActividadCalidadOpesSeleccionadas'])->middleware('auth');
Route::post('AnularRegistroCalidad', [BaseOrdenesProduccionController::class,'AnularRegistroCalidad'])->middleware('auth');
Route::get('ObtenerEInsertarDatosCalidad', [BaseOrdenesProduccionController::class,'ObtenerEInsertarDatosCalidad'])->middleware('auth');


Route::post('ListarAdjuntosIngenieriaOrdenProduccion', [BaseOrdenesProduccionController::class,'ListarAdjuntosIngenieriaOrdenProduccion'])->middleware('auth');
Route::post('EnviarOrdenProduccionDespacho', [BaseOrdenesProduccionController::class,'EnviarOrdenProduccionDespacho'])->middleware('auth');
Route::post('ListarBaseOrdenesProduccionAgrupado', [BaseOrdenesProduccionController::class,'ListarBaseOrdenesProduccionAgrupado'])->middleware('auth');
Route::post('ListarDetallesPintura', [BaseOrdenesProduccionController::class,'ListarDetallesPintura'])->middleware('auth');
Route::post('GuardarDetallePintura', [BaseOrdenesProduccionController::class,'GuardarDetallePintura'])->middleware('auth');
Route::post('MostrarDetallePintura', [BaseOrdenesProduccionController::class,'MostrarDetallePintura'])->middleware('auth');
Route::post('ActualizarDetallePintura', [BaseOrdenesProduccionController::class,'ActualizarDetallePintura'])->middleware('auth');
Route::post('AnularDetallePintura', [BaseOrdenesProduccionController::class, 'AnularDetallePintura'])->middleware('auth');
Route::post('FinalizarPintura', [BaseOrdenesProduccionController::class, 'FinalizarPintura'])->middleware('auth');
Route::post('FinalizarSilicona', [BaseOrdenesProduccionController::class, 'FinalizarSilicona'])->middleware('auth');
Route::post('ListarDetallesSilicona', [BaseOrdenesProduccionController::class, 'ListarDetallesSilicona'])->middleware('auth');
Route::post('MostrarDetalleSilicona', [BaseOrdenesProduccionController::class, 'MostrarDetalleSilicona'])->middleware('auth');
Route::post('AnularDetalleSilicona', [BaseOrdenesProduccionController::class, 'AnularDetalleSilicona'])->middleware('auth');
Route::post('GuardarDetalleSilicona', [BaseOrdenesProduccionController::class, 'GuardarDetalleSilicona'])->middleware('auth');
Route::post('ActualizarDetalleSilicona', [BaseOrdenesProduccionController::class, 'ActualizarDetalleSilicona'])->middleware('auth');
Route::post('MostrarLiquidacionEnsamble', [BaseOrdenesProduccionController::class, 'MostrarLiquidacionEnsamble'])->middleware('auth');
Route::post('GuardarLiquidacionEnsamble', [BaseOrdenesProduccionController::class, 'GuardarLiquidacionEnsamble'])->middleware('auth');
Route::post('MostrarCalidad', [BaseOrdenesProduccionController::class, 'MostrarCalidad'])->middleware('auth');
Route::post('GuardarCalidad', [BaseOrdenesProduccionController::class, 'GuardarCalidad'])->middleware('auth');
Route::post('FinalizarDespacho', [BaseOrdenesProduccionController::class, 'FinalizarDespacho'])->middleware('auth');
Route::post('ListarDetallesDespacho', [BaseOrdenesProduccionController::class, 'ListarDetallesDespacho'])->middleware('auth');
Route::post('MostrarDetalleDespacho', [BaseOrdenesProduccionController::class, 'MostrarDetalleDespacho'])->middleware('auth');
Route::post('AnularDetalleDespacho', [BaseOrdenesProduccionController::class, 'AnularDetalleDespacho'])->middleware('auth');
Route::post('GuardarDetalleDespacho', [BaseOrdenesProduccionController::class, 'GuardarDetalleDespacho'])->middleware('auth');
Route::post('GuardarSaldoInicialBarras', [BaseOrdenesProduccionController::class, 'GuardarSaldoInicialBarras'])->middleware('auth');
Route::post('ObtenerRolUsuario', [BaseOrdenesProduccionController::class, 'ObtenerRolUsuario'])->middleware('auth');
Route::post('FiltrarOrdenesProduccion', [BaseOrdenesProduccionController::class, 'FiltrarOrdenesProduccion'])->middleware('auth');
Route::post('ExportarOrdenesProduccion', [BaseOrdenesProduccionController::class, 'ExportarOrdenesProduccion'])->middleware('auth');
Route::post('FiltrarOrdenesXActividad', [BaseOrdenesProduccionController::class, 'FiltrarOrdenesXActividad'])->middleware('auth');
Route::post('ObtenerInformacionContratosPorLineaProduccion', [BaseOrdenesProduccionController::class, 'ObtenerInformacionContratosPorLineaProduccion']);
Route::post('ObtenerInformacionSistemasPorLineaProduccion', [BaseOrdenesProduccionController::class, 'ObtenerInformacionSistemasPorLineaProduccion']);
Route::post('ObtenerInformacionPorLineaProduccion', [BaseOrdenesProduccionController::class, 'ObtenerInformacionPorLineaProduccion']);
Route::post('GenerarReporteSemanalOpe', [BaseOrdenesProduccionController::class, 'GenerarReporteSemanalOpe']);
Route::post('ImportarPlanillaProduccion', [BaseOrdenesProduccionController::class, 'ImportarPlanillaProduccion'])->middleware('auth');
Route::post('GuardarDatosImportados', [BaseOrdenesProduccionController::class, 'GuardarDatosImportados'])->middleware('auth');
Route::get('importarRadicaciones', [BaseOrdenesProduccionController::class, 'importarRadicaciones'])->middleware('auth');
Route::post('GuardarEdicionOrdenesSeleccionadas', [BaseOrdenesProduccionController::class, 'GuardarEdicionOrdenesSeleccionadas'])->middleware('auth');
Route::get('actualizar-ordenes-lineas', [BaseOrdenesProduccionController::class, 'ActualizarOrdenesIdsProduccionLineas'])->middleware('auth');

//Liquidacion Mano Obra
// Route::get('liquidacion-mano-obra', [ManoObraLiquidacionesController::class,'index'])->middleware('auth')->name('liquidacion-mano-obra');
// Route::post('GenerarLiquidacionManoObra', [ManoObraLiquidacionesController::class,'GenerarLiquidacionManoObra'])->middleware('auth');
// Route::post('ListarContratosApiLiquidacion', [ManoObraLiquidacionesController::class,'ListarContratosApiLiquidacion'])->middleware('auth');
// Route::post('BuscarItemsContrato', [ManoObraLiquidacionesController::class,'BuscarItemsContrato'])->middleware('auth');
// Route::post('ListarLiquidacionesManoObra', [ManoObraLiquidacionesController::class,'ListarLiquidacionesManoObra'])->middleware('auth');
Route::post('ListarManoObraLiquidaciones', [ManoObraLiquidacionesController::class,'ListarManoObraLiquidaciones'])->middleware('auth');
Route::post('ActualizarManoObraLiquidacion', [ManoObraLiquidacionesController::class,'Actualizar'])->middleware('auth');
Route::post('ListarPreciosInstalacionesLiquidacion', [ManoObraLiquidacionesController::class,'ListarPreciosInstalacionesLiquidacion'])->middleware('auth');
Route::post('ListarItemsSapLiquidacion', [ManoObraLiquidacionesController::class,'ListarItemsSapLiquidacion'])->middleware('auth');
Route::post('ActualizarEstadoPago', [ManoObraLiquidacionesController::class,'ActualizarEstadoPago'])->middleware('auth');
Route::post('ActualizarMasivoEstadoPago', [ManoObraLiquidacionesController::class,'ActualizarMasivoEstadoPago'])->middleware('auth');

//Remisiones
Route::get('remisiones', [remisionesController::class,'index'])->middleware('auth')->name('remisiones');
Route::post('ListarControlDespachos', [remisionesController::class,'ListarControlDespachos'])->middleware('auth');
Route::post('ListarOrdenesProduccionRadicados', [remisionesController::class,'ListarOrdenesProduccionRadicados'])->middleware('auth');
Route::post('ListarOrdenesProduccionRadicadosFiltro', [remisionesController::class,'ListarOrdenesProduccionRadicadosFiltro'])->middleware('auth');
Route::post('ListarRemisiones', [remisionesController::class,'ListarRemisiones'])->middleware('auth');
Route::post('GuardarRemision', [remisionesController::class,'Guardar'])->middleware('auth');
Route::post('MostrarRemision', [remisionesController::class,'Mostrar'])->middleware('auth');
Route::post('ListarContratosRemisiones', [remisionesController::class,'ListarContratosRemisiones'])->middleware('auth');
Route::post('ActualizarRemision', [remisionesController::class,'Actualizar'])->middleware('auth');
Route::post('ListarRemisionesLines', [remisionesController::class,'ListarRemisionesLines'])->middleware('auth');
Route::post('EliminarRemisionLine', [remisionesController::class,'EliminarRemisionLine'])->middleware('auth');
// Route::post('ListarRemisiones', [remisionesController::class,'Listar'])->middleware('auth');
Route::post('EliminarRemision', [remisionesController::class,'Eliminar'])->middleware('auth');
Route::post('CrearRemision', [remisionesController::class,'GuardarId'])->middleware('auth');
Route::post('CrearRemisionConDatos', [remisionesController::class,'Guardar'])->middleware('auth');
Route::post('EliminarVacio', [remisionesController::class,'EliminarVacio'])->middleware('auth');
Route::post('ListarCiudades', [remisionesController::class,'ListarCiudades'])->middleware('auth');
Route::post('filtrarOrdenesProduccion', [remisionesController::class,'filtrarOrdenesProduccion'])->middleware('auth');
Route::post('obtenerCiudadDireccion', [remisionesController::class,'obtenerCiudadDireccion'])->middleware('auth');
Route::post('obtenerCantidadDisponible', [remisionesController::class,'obtenerCantidadDisponible'])->middleware('auth');
Route::post('CambiarEstado', [remisionesController::class,'CambiarEstado'])->middleware('auth');
Route::post('obtenerDatosPdf', [remisionesController::class,'obtenerDatosPdf'])->middleware('auth');
Route::post('BuscarEtiquetaOrdenProduccion', [remisionesController::class,'BuscarEtiquetaOrdenProduccion'])->middleware('auth');
Route::post('MostrarControlDespacho', [remisionesController::class,'MostrarControlDespacho'])->middleware('auth');
Route::post('EliminarRemisionLineEtiqueta', [remisionesController::class,'EliminarRemisionLineEtiqueta'])->middleware('auth');
Route::post('CancelarRemision', [remisionesController::class,'CancelarRemision'])->middleware('auth');
Route::post('AnularRemision', [remisionesController::class,'AnularRemision'])->middleware('auth');
Route::post('FinalizarRemision', [remisionesController::class,'FinalizarRemision'])->middleware('auth');
Route::post('GuardarObservacionesRemisionLine', [remisionesController::class,'GuardarObservacionesRemisionLine'])->middleware('auth');
Route::post('ListarEtiquetasOrdenProduccion', [remisionesController::class,'ListarEtiquetasOrdenProduccion'])->middleware('auth');
Route::post('AnularEtiquetasOrdenProduccion', [remisionesController::class,'AnularEtiquetasOrdenProduccion'])->middleware('auth');
Route::get('generar-control-despachos-inicial', [remisionesController::class,'GeneraControlDespachosInicial'])->middleware('auth');

// Transportadoras
Route::get('transportadoras', [TransportadorasController::class,'index'])->middleware('auth');
Route::post('ListarTransportadoras', [TransportadorasController::class,'Listar'])->middleware('auth');
Route::post('EliminarTransportadora', [TransportadorasController::class,'Eliminar'])->middleware('auth');
Route::post('GuardarTransportadora', [TransportadorasController::class,'Guardar'])->middleware('auth');
Route::post('MostrarTransportadora', [TransportadorasController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarTransportadora', [TransportadorasController::class,'Actualizar'])->middleware('auth');

// Conductores
Route::get('conductores', [ConductoresController::class,'index'])->middleware('auth');
Route::post('ListarConductores', [ConductoresController::class,'Listar'])->middleware('auth');
Route::post('EliminarConductor', [ConductoresController::class,'Eliminar'])->middleware('auth');
Route::post('GuardarConductor', [ConductoresController::class,'Guardar'])->middleware('auth');
Route::post('MostrarConductor', [ConductoresController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarConductor', [ConductoresController::class,'Actualizar'])->middleware('auth');

//Rutas Personal
Route::get('personal', [PersonalController::class,'index'])->middleware('auth');
Route::post('ListarPersonal', [PersonalController::class,'Listar'])->middleware('auth');
Route::post('GuardarPersonal', [PersonalController::class,'Guardar'])->middleware('auth');
Route::post('MostrarPersonal', [PersonalController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarPersonal', [PersonalController::class,'Actualizar'])->middleware('auth');
Route::post('EliminarPersonal', [PersonalController::class,'Eliminar'])->middleware('auth');
Route::post('ObtenerDatosInicialesPersonal', [PersonalController::class,'ObtenerDatosInicialesPersonal'])->middleware('auth');
Route::post('ImportarPersonal', [PersonalController::class,'ImportarPersonal'])->middleware('auth');
Route::post('GuardarPersonalImport', [PersonalController::class,'GuardarPersonalImport'])->middleware('auth');

// Cargos
Route::get('cargos', [CargosController::class, 'index'])->middleware('auth');
Route::post('ListarCargos', [CargosController::class, 'Listar'])->middleware('auth');
Route::post('GuardarCargo', [CargosController::class, 'Guardar'])->middleware('auth');
Route::post('MostrarCargo', [CargosController::class, 'Mostrar'])->middleware('auth');
Route::post('ActualizarCargo', [CargosController::class, 'Actualizar'])->middleware('auth');
Route::post('EliminarCargo', [CargosController::class, 'Eliminar'])->middleware('auth');
// Empresas
Route::get('empresas', [EmpresasController::class, 'index'])->middleware('auth');
Route::post('ListarEmpresas', [EmpresasController::class, 'Listar'])->middleware('auth');
Route::post('GuardarEmpresa', [EmpresasController::class, 'Guardar'])->middleware('auth');
Route::post('MostrarEmpresa', [EmpresasController::class, 'Mostrar'])->middleware('auth');
Route::post('ActualizarEmpresa', [EmpresasController::class, 'Actualizar'])->middleware('auth');
Route::post('EliminarEmpresa', [EmpresasController::class, 'Eliminar'])->middleware('auth');

//Rutas Asistencias Obras
Route::get('asistencia-obras', [AsistenciaObrasController::class,'index'])->middleware('auth')->name('asistencia-obras');
Route::post('ListarAsistenciaObras', [AsistenciaObrasController::class,'ListarAsistenciaObras'])->middleware('auth');
Route::post('ImportarExcelAsistenciaObras', [AsistenciaObrasController::class, 'ImportarExcelAsistenciaObras'])->middleware('auth');

// Rutas Items SAP
Route::get('/items-sap', [PreciosIntalacionesSapItemsController::class,'index'])->middleware('auth');
Route::post('ListarDatosInicialesItemsSap', [PreciosIntalacionesSapItemsController::class,'ListarDatosInicialesItemsSap'])->middleware('auth');
Route::post('GuardarItemsSap', [PreciosIntalacionesSapItemsController::class,'GuardarItemsSap'])->middleware('auth');
Route::post('ListarItemsSap', [PreciosIntalacionesSapItemsController::class,'ListarItemsSap'])->middleware('auth');
Route::post('ActualizarItemSap', [PreciosIntalacionesSapItemsController::class,'ActualizarItemSap'])->middleware('auth');
Route::post('AnularItemSap', [PreciosIntalacionesSapItemsController::class,'AnularItemSap'])->middleware('auth');

//Menu Seleccionar Obras Mobile
Route::get('menu-seleccionar-obra', [MenuSeleccionarObraController::class,'index'])->middleware('auth')->name('menu-seleccionar-obra');
Route::post('ListarObrasEstadoRadicado', [MenuSeleccionarObraController::class,'ListarObrasEstadoRadicado'])->middleware('auth');


//Menu Ingresar Personal Mobile
Route::get('menu-ingreso-personal', [MenuIngresoPersonalController::class,'index'])->middleware('auth');
Route::post('GuardarIngresoPersonal', [MenuIngresoPersonalController::class,'GuardarIngresoPersonal'])->middleware('auth');
Route::post('ListarIngresos', [MenuIngresoPersonalController::class,'ListarIngresos'])->middleware('auth');
Route::post('ReportarSalida', [MenuIngresoPersonalController::class,'ReportarSalida'])->middleware('auth');
Route::post('GuardarAusenciaPersonal', [MenuIngresoPersonalController::class,'GuardarAusenciaPersonal'])->middleware('auth');

//maestras rerefencias vidrios contratos
Route::get('obtenerReferenciaVidriosContratosLines', [MaestrasReferenciasContratosVidriosController::class,'obtenerReferenciaVidriosContratosLines']);

Route::get('/ver-orden-produccion', [ContratosController::class, 'verOrdenProduccion']);

//sms
Route::post('crearMensajeSmsGlobal', [SmsController::class, 'crearMensajeSmsGlobal']);
Route::post('sendSms', [SmsController::class, 'sendSms']);
Route::get('sendEmailTestAlferth', [MailerController::class, 'sendEmailTestAlferth']);

//========RUTAS CONTROL PRODUCCION=========
//Rutas para control pintura
Route::get('control-pintura', [ControlPinturaController::class, 'index'])->middleware('auth')->name('control-pintura');
Route::post('ListarRadicadosControlPintura', [ControlPinturaController::class, 'ListarRadicadosControlPintura'])->middleware('auth');
Route::post('ListarDatosInicialesControlPintura', [ControlPinturaController::class, 'ListarDatosInicialesControlPintura'])->middleware('auth');
Route::post('ObtenerEncabezadoControlPintura', [ControlPinturaController::class, 'ObtenerEncabezadoControlPintura'])->middleware('auth');
Route::post('GuardarControlPintura', [ControlPinturaController::class, 'GuardarControlPintura'])->middleware('auth');
Route::post('ActualizarControlPintura', [ControlPinturaController::class, 'ActualizarControlPintura'])->middleware('auth');
Route::post('ListarControlPinturaDetallado', [ControlPinturaController::class, 'ListarControlPinturaDetallado'])->middleware('auth');
Route::post('ListarControlPinturaAgrupado', [ControlPinturaController::class, 'ListarControlPinturaAgrupado'])->middleware('auth');
Route::post('ListarControlesPinturasLinesFirmas', [ControlPinturaController::class, 'ListarControlesPinturasLinesFirmas'])->middleware('auth');
Route::post('GuardarEntregaPerfil', [ControlPinturaController::class, 'GuardarEntregaPerfil'])->middleware('auth');
Route::post('GuardarEntregasPerfilesLote', [ControlPinturaController::class, 'GuardarEntregasPerfilesLote'])->middleware('auth');
Route::post('MostrarControlPintura', [ControlPinturaController::class, 'MostrarControlPintura'])->middleware('auth');
Route::post('EliminarControlPintura', [ControlPinturaController::class, 'EliminarControlPintura'])->middleware('auth');
Route::post('ImportarRequerimientoAluminio', [ControlPinturaController::class, 'ImportarRequerimientoAluminio'])->middleware('auth');
Route::post('ListarRequerimientoAluminioPerfiles', [ControlPinturaController::class, 'ListarRequerimientoAluminioPerfiles'])->middleware('auth');
Route::post('ListarInformacionRequerimientosAluminio', [ControlPinturaController::class, 'ListarInformacionRequerimientosAluminio'])->middleware('auth');
Route::post('ImportarPlano', [BasicosController::class, 'ImportarPlano'])->middleware('auth');
Route::get('generateExcelControlPintura/{id_control_pintura}', [ControlPinturaController::class, 'generateExcelControlPintura'])->middleware('auth');
Route::get('GeneraExcelControlPinturaMultiple', [ControlPinturaController::class, 'GeneraExcelControlPinturaMultiple'])->middleware('auth');
Route::post('ObtenerDatosXReferenciaPerfil', [ControlPinturaController::class, 'ObtenerDatosXReferenciaPerfil'])->middleware('auth');
Route::post('ListarFechaUltimaActualizacion', [ControlPinturaController::class, 'ListarFechaUltimaActualizacion'])->middleware('auth');
Route::post('FiltrarOrdenesPintura', [ControlPinturaController::class, 'FiltrarOrdenesPintura'])->middleware('auth');
Route::post('ObtenerDatosInicialesOrdenCorte', [ControlPinturaController::class, 'ObtenerDatosInicialesOrdenCorte'])->middleware('auth');
Route::post('ListarDatosExportarControlCorte', [ControlPinturaController::class, 'ListarDatosExportarControlCorte'])->middleware('auth');

//Rutas para control corte
Route::get('control-corte', [ControlCorteController::class, 'index'])->middleware('auth')->name('control-corte');
Route::post('GenerarOrdenCorte', [ControlCorteController::class, 'GenerarOrdenCorte'])->middleware('auth');
Route::post('ListarControlCorte', [ControlCorteController::class, 'ListarControlCorte'])->middleware('auth');
Route::post('MostrarControlCorte', [ControlCorteController::class, 'MostrarControlCorte'])->middleware('auth');
Route::post('GuardarEntregaPerfilCorte', [ControlCorteController::class, 'GuardarEntregaPerfilCorte'])->middleware('auth');
Route::post('ListarControlCorteLinesOks', [ControlCorteController::class, 'ListarControlCorteLinesOks'])->middleware('auth');
Route::post('GuardarDetalleControlCorte', [ControlCorteController::class, 'GuardarDetalleControlCorte'])->middleware('auth');
Route::post('GuardarCortadorControlCorte', [ControlCorteController::class, 'GuardarCortadorControlCorte'])->middleware('auth');
Route::post('ReenviarDevoluvionesCorte', [ControlCorteController::class, 'ReenviarDevoluvionesCorte'])->middleware('auth');

//Rutas genéricas para novedades de órdenes de producción (transversal a todos los procesos)
Route::post('ListarNovedadesOrden', [OrdenesProduccionRadicadosNovedadesController::class, 'ListarNovedadesOrden'])->middleware('auth');
Route::post('CrearNovedadOrden', [OrdenesProduccionRadicadosNovedadesController::class, 'CrearNovedadOrden'])->middleware('auth');
Route::post('FinalizarNovedadOrden', [OrdenesProduccionRadicadosNovedadesController::class, 'FinalizarNovedadOrden'])->middleware('auth');

//Rutas para control troquelado
Route::get('control-troquelado', [ControlTroqueladoController::class, 'index'])->middleware('auth')->name('control-troquelado');
Route::post('ListarControlTroquelado', [ControlTroqueladoController::class, 'ListarControlTroquelado'])->middleware('auth');
Route::post('MostrarControlTroquelado', [ControlTroqueladoController::class, 'MostrarControlTroquelado'])->middleware('auth');
Route::post('GuardarTroqueladorControlTroquelado', [ControlTroqueladoController::class, 'GuardarTroqueladorControlTroquelado'])->middleware('auth');
Route::post('GuardarDetalleControlTroquelado', [ControlTroqueladoController::class, 'GuardarDetalleControlTroquelado'])->middleware('auth');
Route::post('AsignarTroquelador', [ControlTroqueladoController::class, 'AsignarTroquelador'])->middleware('auth');
Route::post('AsignarTroqueladorMultiple', [ControlTroqueladoController::class, 'AsignarTroqueladorMultiple'])->middleware('auth');
Route::post('ReenviarDevolucionesTroquelado', [ControlTroqueladoController::class, 'ReenviarDevolucionesTroquelado'])->middleware('auth');
Route::post('FinalizarOrdenTroquelado', [ControlTroqueladoController::class, 'FinalizarOrdenTroquelado'])->middleware('auth');
Route::get('actualizar-troquelado', [ControlTroqueladoController::class, 'generarTroqueladoDesdeCorte'])->middleware('auth');

//Rutas Control Vidrio
Route::get('control-vidrio', [ControlVidrioController::class, 'index'])->middleware('auth')->name('control-vidrio');
Route::post('ListarControlVidrio', [ControlVidrioController::class, 'ListarControlVidrio'])->middleware('auth');
Route::post('MostrarControlVidrio', [ControlVidrioController::class, 'MostrarControlVidrio'])->middleware('auth');
Route::post('GuardarDetalleControlVidrio', [ControlVidrioController::class, 'GuardarDetalleControlVidrio'])->middleware('auth');
Route::post('ReenviarDevolucionesVidrio', [ControlVidrioController::class, 'ReenviarDevolucionesVidrio'])->middleware('auth');
Route::post('ListarDetallesVidrio', [ControlVidrioController::class, 'ListarDetallesVidrio'])->middleware('auth');
Route::post('MostrarDetalleVidrio', [ControlVidrioController::class, 'MostrarDetalleVidrio'])->middleware('auth');
Route::post('FinalizarVidrioMultiple', [ControlVidrioController::class, 'FinalizarVidrioMultiple'])->middleware('auth');
Route::post('AsignarResponsableVidrio', [ControlVidrioController::class, 'AsignarResponsableVidrio'])->middleware('auth');
Route::post('AsignarResponsablesMultiplesVidrio', [ControlVidrioController::class, 'AsignarResponsablesMultiplesVidrio'])->middleware('auth');
Route::post('GenerarPdfVidrio', [ControlVidrioController::class, 'GenerarPdfVidrio'])->middleware('auth');
Route::get('GenerarExcelControlVidrio', [ControlVidrioController::class, 'GenerarExcelControlVidrio'])->middleware('auth');
Route::get('actualizar-vidrio', [ControlVidrioController::class, 'relacionarConsolidadosConOrdenesProduccion'])->middleware('auth');
Route::get('crear-vidrio', [ControlVidrioController::class, 'crearOrdenesVidrioDesdePintura'])->middleware('auth');


//Rutas Control Ensamble
Route::get('control-ensamble', [ControlEnsambleController::class, 'index'])->middleware('auth')->name('control-ensamble');
Route::post('ListarControlEnsamble', [ControlEnsambleController::class, 'ListarControlEnsamble'])->middleware('auth');
Route::post('MostrarControlEnsamble', [ControlEnsambleController::class, 'MostrarControlEnsamble'])->middleware('auth');
Route::post('AsignarEnsambladorMultiple', [ControlEnsambleController::class, 'AsignarEnsambladorMultiple'])->middleware('auth');
Route::post('AsignarResponsableEnsamble', [ControlEnsambleController::class, 'AsignarResponsableEnsamble'])->middleware('auth');
Route::post('FinalizarEnsamble', [ControlEnsambleController::class, 'FinalizarEnsamble'])->middleware('auth');
Route::post('GuardarObservacionesControlEnsamble', [ControlEnsambleController::class, 'GuardarObservacionesControlEnsamble'])->middleware('auth');
Route::get('actualizar-ensamble', [ControlEnsambleController::class, 'ActualizarEnsamble'])->middleware('auth');
Route::post('ReenviarDevoluviones', [ControlEnsambleController::class, 'ReenviarDevoluviones'])->middleware('auth');
Route::post('ValidarPIN', [ControlEnsambleController::class, 'ValidarPIN'])->middleware('auth');
Route::post('MostrarOrdenesRadicado', [ControlEnsambleController::class, 'MostrarOrdenesRadicado'])->middleware('auth');
Route::post('ListarRadicadosSolicitudMateriales', [ControlEnsambleController::class, 'ListarRadicadosSolicitudMateriales'])->middleware('auth');
Route::post('EnviarSolicitudMaterial', [ControlEnsambleController::class, 'EnviarSolicitudMaterial'])->middleware('auth');
Route::post('ListarSolicitudesMateriales', [ControlEnsambleController::class, 'ListarSolicitudesMateriales'])->middleware('auth');
Route::post('MostrarSolicitudMaterial', [ControlEnsambleController::class, 'MostrarSolicitudMaterial'])->middleware('auth');
Route::post('ConfirmarCantidadSolicitud', [ControlEnsambleController::class, 'ConfirmarCantidadSolicitud'])->middleware('auth');
Route::post('ConfirmarMaterialSeleccionado', [ControlEnsambleController::class, 'ConfirmarMaterialSeleccionado'])->middleware('auth');
Route::post('ListarSolicitudesGestionadas', [ControlEnsambleController::class, 'ListarSolicitudesGestionadas'])->middleware('auth');

//Rutas Solicitud Material
Route::post('GuardarSolicitudMaterial', [ControlEnsambleController::class, 'GuardarSolicitudMaterial'])->middleware('auth');
Route::post('MostrarSolicitudMaterialAgrupado', [ControlEnsambleController::class, 'MostrarSolicitudMaterialAgrupado'])->middleware('auth');
Route::post('GuardarMaterialMercado', [ControlEnsambleController::class, 'GuardarMaterialMercado'])->middleware('auth');
Route::post('MercarMaterialesSeleccionados', [ControlEnsambleController::class, 'MercarMaterialesSeleccionados'])->middleware('auth');
Route::post('ConsultarSolicitudesSeleccionadas', [ControlEnsambleController::class, 'ConsultarSolicitudesSeleccionadas'])->middleware('auth');
Route::post('RecibirMaterial', [ControlEnsambleController::class, 'RecibirMaterial'])->middleware('auth');
Route::post('RecibirMaterialSeleccionado', [ControlEnsambleController::class, 'RecibirMaterialSeleccionado'])->middleware('auth');
Route::post('DistribuirCantidadMaterial', [ControlEnsambleController::class, 'DistribuirCantidadMaterial'])->middleware('auth');

//=========FIN CONTROL PRODUCCION=========
// Notificaciones
Route::post('NuevaNotificacion', [NotificacionesController::class, 'NuevaNotificacion'])->middleware('auth');
Route::post('ObtenerNotificacionesUsuario', [NotificacionesController::class, 'ObtenerNotificacionesUsuario'])->middleware('auth');
Route::post('ObtenerCantidadNotificaciones', [NotificacionesController::class, 'ObtenerCantidadNotificaciones'])->middleware('auth');
Route::post('MarcarNotificacionLeida', [NotificacionesController::class, 'MarcarNotificacionLeida'])->middleware('auth');

//Materiales
Route::get('materiales', [MaterialesController::class, 'index'])->middleware('auth')->name('materiales');
Route::post('ListarMateriales', [MaterialesController::class, 'ListarMateriales'])->middleware('auth');
Route::post('MostrarMaterial', [MaterialesController::class, 'MostrarMaterial'])->middleware('auth');
Route::post('MostrarPerfil', [MaterialesController::class, 'MostrarPerfil'])->middleware('auth');
Route::post('MostrarVidrio', [MaterialesController::class, 'MostrarVidrio'])->middleware('auth');
Route::post('MostrarAccesorio', [MaterialesController::class, 'MostrarAccesorio'])->middleware('auth');
Route::post('MostrarAcabado', [MaterialesController::class, 'MostrarAcabado'])->middleware('auth');
Route::post('CrearMaterial', [MaterialesController::class, 'CrearMaterial'])->middleware('auth');
Route::post('EliminarMaterial', [MaterialesController::class, 'EliminarMaterial'])->middleware('auth');
Route::post('ImportarMateriales', [MaterialesController::class,'ImportarMateriales'])->middleware('auth');
Route::post('ActualizarMaterial', [MaterialesController::class, 'ActualizarMaterial'])->middleware('auth');


//Operarios
Route::get('operarios', [OperariosController::class, 'index'])->middleware('auth')->name('operarios');
Route::post('ListarOperarios', [OperariosController::class, 'Listar'])->middleware('auth');
Route::post('CrearOperario', [OperariosController::class, 'Crear'])->middleware('auth');
Route::post('CrearOperarioConCredenciales', [OperariosController::class, 'CrearOperarioConCredenciales'])->middleware('auth');
Route::post('MostrarOperario', [OperariosController::class, 'Mostrar'])->middleware('auth');
Route::post('ActualizarOperario', [OperariosController::class, 'Actualizar'])->middleware('auth');
Route::post('EliminarOperario', [OperariosController::class, 'Eliminar'])->middleware('auth');

//Zonas
Route::get('zonas', [ZonasController::class, 'index'])->middleware('auth')->name('zonas');
Route::post('ListarZonas', [ZonasController::class, 'Listar'])->middleware('auth');
Route::post('CrearZona', [ZonasController::class, 'Crear'])->middleware('auth');
Route::post('MostrarZona', [ZonasController::class, 'Mostrar'])->middleware('auth');
Route::post('ActualizarZona', [ZonasController::class, 'Actualizar'])->middleware('auth');
Route::post('EliminarZona', [ZonasController::class, 'Eliminar'])->middleware('auth');

//Maquinas
Route::get('maquinas', [MaquinasController::class, 'index'])->middleware('auth')->name('maquinas');
Route::post('ListarMaquinas', [MaquinasController::class, 'Listar'])->middleware('auth');
Route::post('CrearMaquina', [MaquinasController::class, 'Crear'])->middleware('auth');
Route::post('MostrarMaquina', [MaquinasController::class, 'Mostrar'])->middleware('auth');
Route::post('ActualizarMaquina', [MaquinasController::class, 'Actualizar'])->middleware('auth');
Route::post('EliminarMaquina', [MaquinasController::class, 'Eliminar'])->middleware('auth');


// ============= COTIZADOR ==============

//precios tipologias
Route::get('precios-tipologias', [PreciosTipologiasController::class,'index'])->middleware('auth');
Route::post('ListarPreciosTipologias', [PreciosTipologiasController::class,'ListarPreciosTipologias'])->middleware('auth');
Route::post('ImportarPreciosTipologias', [PreciosTipologiasController::class,'ImportarPreciosTipologias'])->middleware('auth');
Route::post('MostrarPrecioTipologia', [PreciosTipologiasController::class,'MostrarPrecioTipologia'])->middleware('auth');
Route::post('ActualizarPrecioTipologia', [PreciosTipologiasController::class,'ActualizarPrecioTipologia'])->middleware('auth');
Route::post('CambiarEstadoPrecioTipologia', [PreciosTipologiasController::class,'CambiarEstadoPrecioTipologia'])->middleware('auth');

// Cotizaciones
Route::get('cotizaciones', [CotizacionesController::class, 'index'])->middleware('auth')->name('cotizaciones');

//Rutas Formulario Calidad
Route::get('formulario-calidad', [FormularioCalidadController::class, 'index'])->middleware('auth')->name('formulario-calidad');
Route::post('ListarFormularioCalidad', [FormularioCalidadController::class, 'ListarFormularioCalidad'])->middleware('auth');
Route::post('GuardarFormularioCalidad', [FormularioCalidadController::class, 'GuardarFormularioCalidad'])->middleware('auth');
Route::post('ActualizarFormularioCalidad', [FormularioCalidadController::class, 'ActualizarFormularioCalidad'])->middleware('auth');
Route::post('MostrarFormularioCalidad', [FormularioCalidadController::class, 'MostrarFormularioCalidad'])->middleware('auth');
Route::post('EliminarFormularioCalidad', [FormularioCalidadController::class, 'EliminarFormularioCalidad'])->middleware('auth');

//Rutas Control Calidad
Route::get('control-calidad', [ControlCalidadController::class, 'index'])->middleware('auth')->name('control-calidad');
Route::post('ListarControlCalidad', [ControlCalidadController::class, 'ListarControlCalidad'])->middleware('auth');
Route::post('MostrarControlCalidad', [ControlCalidadController::class, 'MostrarControlCalidad'])->middleware('auth');
Route::post('AsignarResponsableCalidad', [ControlCalidadController::class, 'AsignarResponsableCalidad'])->middleware('auth');
Route::post('GuardarControlMaterial', [ControlCalidadController::class, 'GuardarControlMaterial'])->middleware('auth');
Route::post('AsignarResponsableMultiple', [ControlCalidadController::class, 'AsignarResponsableMultiple'])->middleware('auth');
Route::get('actualizar-calidad', [ControlCalidadController::class, 'CrearOrdenesControlCalidad'])->middleware('auth');
Route::post('ObtenerFechaColombia', [ControlCalidadController::class, 'ObtenerFechaColombia'])->middleware('auth');
Route::post('ObtenerFechaCreacionEtiqueta', [ControlCalidadController::class, 'ObtenerFechaCreacionEtiqueta'])->middleware('auth');
Route::post('GuardarEtiquetasGeneradas', [ControlCalidadController::class, 'GuardarEtiquetasGeneradas'])->middleware('auth');
Route::post('ListarEtiquetasGeneradas', [ControlCalidadController::class, 'ListarEtiquetasGeneradas'])->middleware('auth');
Route::post('IncrementarCantidadImpresionesEtiqueta', [ControlCalidadController::class, 'IncrementarCantidadImpresionesEtiqueta'])->middleware('auth');
Route::post('ListarTiposEtiquetasCalidad', [ControlCalidadController::class, 'ListarTiposEtiquetas'])->middleware('auth');

//Rutas Control Silicona
Route::get('control-silicona', [ControlSiliconaController::class, 'index'])->middleware('auth')->name('control-silicona');
Route::post('ListarControlSilicona', [ControlSiliconaController::class, 'ListarControlSilicona'])->middleware('auth');
Route::post('MostrarControlSilicona', [ControlSiliconaController::class, 'MostrarControlSilicona'])->middleware('auth');
Route::post('AsignarResponsableSilicona', [ControlSiliconaController::class, 'AsignarResponsableSilicona'])->middleware('auth');
Route::post('AsignarResponsableDevolucionSilicona', [ControlSiliconaController::class, 'AsignarResponsableDevolucionSilicona'])->middleware('auth');
Route::post('AsignarResponsableMultipleSilicona', [ControlSiliconaController::class, 'AsignarResponsableMultipleSilicona'])->middleware('auth');
Route::post('GuardarDetalleControlSilicona', [ControlSiliconaController::class, 'GuardarDetalleControlSilicona'])->middleware('auth');
Route::post('ReenviarDevoluvionesSilicona', [ControlSiliconaController::class, 'ReenviarDevoluvionesSilicona'])->middleware('auth');
Route::post('FinalizarOrdenSilicona', [ControlSiliconaController::class, 'FinalizarOrdenSilicona'])->middleware('auth');

//Plantillas
Route::get('plantillas', [PlantillaController::class,'index'])->middleware('auth');
Route::post('ListarPlantillas', [PlantillaController::class,'Listar'])->middleware('auth');
Route::post('GuardarPlantilla', [PlantillaController::class,'Guardar'])->middleware('auth');
Route::post('MostrarPlantilla', [PlantillaController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarPlantilla', [PlantillaController::class,'Actualizar'])->middleware('auth');
Route::post('EliminarPlantilla', [PlantillaController::class,'Eliminar'])->middleware('auth');

Route::post('CrearCotizacion', [CotizacionesController::class, 'CrearCotizacion'])->middleware('auth');
Route::post('ObtenerDatosInicialesCotizacion', [CotizacionesController::class, 'ObtenerDatosInicialesCotizacion'])->middleware('auth');
Route::post('GuardarInformacionGeneralCotizacion', [CotizacionesController::class, 'GuardarInformacionGeneralCotizacion'])->middleware('auth');
Route::post('CrearNuevoItemCotizacion', [CotizacionesController::class, 'CrearNuevoItemCotizacion'])->middleware('auth');
Route::post('ListarTipologiasPorSistema', [CotizacionesController::class, 'ListarTipologiasPorSistema'])->middleware('auth');
Route::post('CalcularValoresItemComposicionLinePost', [CotizacionesController::class, 'CalcularValoresItemComposicionLinePost'])->middleware('auth');
Route::post('ObtenerComposicionesCotizacion', [CotizacionesController::class, 'ObtenerComposicionesCotizacion'])->middleware('auth');
Route::post('CrearArticuloItemCotizacion', [CotizacionesController::class, 'CrearArticuloItemCotizacion'])->middleware('auth');
Route::post('ObtenerLinesComposicionItemCotizacion', [CotizacionesController::class, 'ObtenerLinesComposicionItemCotizacion'])->middleware('auth');
Route::post('CrearComposicionLineCotizacion', [CotizacionesController::class, 'CrearComposicionLineCotizacion'])->middleware('auth');
Route::post('ListarArticulosPorTipo', [CotizacionesController::class, 'ListarArticulosPorTipo'])->middleware('auth');
Route::post('GuardarComposicionLine', [CotizacionesController::class, 'GuardarComposicionLine'])->middleware('auth');
Route::post('CalcularTotalesComposicionPost', [CotizacionesController::class, 'CalcularTotalesComposicionPost'])->middleware('auth');
Route::post('CalcularTotalesItemCotizacionPost', [CotizacionesController::class, 'CalcularTotalesItemCotizacionPost'])->middleware('auth');
Route::post('DuplicarItemCotizacion', [CotizacionesController::class, 'DuplicarItemCotizacion'])->middleware('auth');
Route::post('ListarItemsCotizacion', [CotizacionesController::class, 'ListarItemsCotizacion'])->middleware('auth');
Route::post('EliminarComposicion', [CotizacionesController::class, 'EliminarComposicion'])->middleware('auth');
Route::post('EliminarComposicionLine', [CotizacionesController::class, 'EliminarComposicionLine'])->middleware('auth');
Route::post('ActualizarItemCotizacion', [CotizacionesController::class, 'ActualizarItemCotizacion'])->middleware('auth');
Route::post('EliminarItemCotizacion', [CotizacionesController::class, 'EliminarItemCotizacion'])->middleware('auth');
Route::post('CalcularTotalesCotizacionPost', [CotizacionesController::class, 'CalcularTotalesCotizacionPost'])->middleware('auth');
Route::post('CompararTotalesCotizacionConBaseDatos', [CotizacionesController::class, 'CompararTotalesCotizacionConBaseDatosPost'])->middleware('auth');
Route::get('CompararItemsYTotalCotizacionConBaseDatos/{id_cotizacion}', [CotizacionesController::class, 'CompararItemsYTotalCotizacionConBaseDatos'])->middleware('auth');
Route::get('CompararItemsYTotalCotizacionConBaseDatosCotizacionesAprobadas', [CotizacionesController::class, 'CompararItemsYTotalCotizacionConBaseDatosCotizacionesAprobadas'])->middleware('auth');
Route::post('ListarCotizaciones', [CotizacionesController::class, 'ListarCotizaciones'])->middleware('auth');
Route::post('ObtenerInformacionGeneralCotizacion', [CotizacionesController::class, 'ObtenerInformacionGeneralCotizacion'])->middleware('auth');
Route::post('ObtenerUrlSistema', [CotizacionesController::class, 'ObtenerUrlSistema'])->middleware('auth');
Route::get('GenerarExcelCotizacion/{id_cotizacion}/{id_version}/{tipoExportable}', [CotizacionesController::class, 'GenerarExcelCotizacion'])->middleware('auth');
Route::get('GenerarExcelCotizacionClientes/{id_cotizacion}', [CotizacionesController::class, 'GenerarExcelCotizacionClientes'])->middleware('auth');
Route::post('GenerarPDFCotizacion', [CotizacionesController::class, 'GenerarPDFCotizacion'])->middleware('auth');
Route::post('ObtenerViaticosCotizacion', [CotizacionesController::class, 'ObtenerViaticosCotizacion'])->middleware('auth');
Route::post('ActualizarAdicionalesCotizacion', [CotizacionesController::class, 'ActualizarAdicionalesCotizacion'])->middleware('auth');
Route::post('ObtenerConfiguracionCotizacion', [CotizacionesController::class, 'ObtenerConfiguracionCotizacion'])->middleware('auth');
Route::post('ObtenerTotalesCotizacion', [CotizacionesController::class, 'ObtenerTotalesCotizacion'])->middleware('auth');
Route::post('GuardarParametrosCotizacion', [CotizacionesController::class, 'GuardarParametrosCotizacion'])->middleware('auth');
Route::post('GenerarSerieItemCotizacion', [CotizacionesController::class, 'GenerarSerieItemCotizacion'])->middleware('auth');
Route::post('MostrarCotizacion', [CotizacionesController::class, 'MostrarCotizacion'])->middleware('auth');
Route::post('ObtenerTotalesItemCotizacion', [CotizacionesController::class, 'ObtenerTotalesItemCotizacion'])->middleware('auth');
// Route::get('RecalcularValorItemCotizacion', [CotizacionesController::class, 'RecalcularValorItemCotizacion'])->middleware('auth');
Route::post('RecalcularItemsMasivo', [CotizacionesController::class, 'RecalcularItemsMasivo'])->middleware('auth');
Route::post('ExportarExcelCotizacion', [CotizacionesController::class, 'ExportarExcelCotizacion'])->middleware('auth');
Route::post('ObtenerCostosItemCotizacion', [CotizacionesController::class, 'ObtenerCostosItemCotizacion'])->middleware('auth');
Route::get('snapshotCotizacionQB/{id_cotizacion}', [CotizacionesController::class, 'snapshotCotizacionQB'])->middleware('auth');
Route::post('ActualizarNotasItem', [CotizacionesController::class, 'ActualizarNotasItem'])->middleware('auth');
Route::post('MostrarItemsCotizacion', [CotizacionesController::class, 'MostrarItemsCotizacion'])->middleware('auth');
Route::post('ObtenerDetallesCostosCotizacion', [CotizacionesController::class, 'ObtenerDetallesCostosCotizacion'])->middleware('auth');
Route::post('CambiarEstadoCotizacion', [CotizacionesController::class, 'CambiarEstadoCotizacion'])->middleware('auth');
Route::post('ListarAdicionalesCotizacion', [CotizacionesController::class, 'ListarAdicionalesCotizacion'])->middleware('auth');
Route::post('GuardarAdicionalesSeleccionadosCotizacion', [CotizacionesController::class, 'GuardarAdicionalesSeleccionadosCotizacion'])->middleware('auth');
Route::post('MostrarAdicionalesCotizacion', [CotizacionesController::class, 'MostrarAdicionalesCotizacion'])->middleware('auth');
Route::post('EliminarCotizacionAdicional', [CotizacionesController::class, 'EliminarCotizacionAdicional'])->middleware('auth');
Route::post('DuplicarCotizacion', [CotizacionesController::class, 'DuplicarCotizacion'])->middleware('auth');
Route::post('DuplicarCotizacionDesdeVersion', [CotizacionesController::class, 'DuplicarCotizacionDesdeVersion'])->middleware('auth');
Route::post('ObtenerVersionesCotizacion', [CotizacionesController::class, 'ObtenerVersionesCotizacion'])->middleware('auth');
Route::post('DuplicarVersionCotizacion', [CotizacionesController::class, 'DuplicarVersionCotizacion'])->middleware('auth');
Route::post('ListarArticulosPorTipoParaCambiosMasivos', [CotizacionesController::class, 'ListarArticulosPorTipoParaCambiosMasivos'])->middleware('auth');
Route::post('ListarItemsPorArticulo', [CotizacionesController::class, 'ListarItemsPorArticulo'])->middleware('auth');
Route::post('GuardarCambiosMasivos', [CotizacionesController::class, 'GuardarCambiosMasivos'])->middleware('auth');
Route::post('ListarTodosArticulos', [CotizacionesController::class, 'ListarTodosArticulos'])->middleware('auth');
Route::post('ListarTodosTipologias', [CotizacionesController::class, 'ListarTodosTipologias'])->middleware('auth');
Route::get('ConcatenarVidriosItemCotizacion/{id_cotizacion_item}', [CotizacionesController::class, 'ConcatenarVidriosItemCotizacion'])->middleware('auth');
Route::post('ObtenerCostosTotalesCotizacion', [CotizacionesController::class, 'ObtenerCostosTotalesCotizacion'])->middleware('auth');
Route::get('ConcatenarMultipleVidriosItemCotizacion', [CotizacionesController::class, 'ConcatenarMultipleVidriosItemCotizacion'])->middleware('auth');
Route::post('BuscarAlertasItem', [CotizacionesController::class, 'BuscarAlertasItem'])->middleware('auth');
Route::post('BuscarAlertasCotizacion', [CotizacionesController::class, 'BuscarAlertasCotizacion'])->middleware('auth');
Route::post('CalcularAdicionalesCotizacion', [CotizacionesController::class, 'CalcularAdicionalesCotizacion'])->middleware('auth');
Route::post('ListarParticipantesCotizacion', [CotizacionesController::class, 'ListarParticipantesCotizacion'])->middleware('auth');
Route::post('AgregarParticipanteCotizacion', [CotizacionesController::class, 'AgregarParticipanteCotizacion'])->middleware('auth');
Route::post('EliminarParticipanteCotizacion', [CotizacionesController::class, 'EliminarParticipanteCotizacion'])->middleware('auth');
Route::get('DuplicarCotizacionDesdeVersion/{id_version}', [CotizacionesController::class, 'DuplicarCotizacionDesdeVersion'])->middleware('auth');

// Rutas Filtros Cotizaciones
Route::post('ObtenerDatosFiltrosCotizaciones', [CotizacionesController::class, 'ObtenerDatosFiltrosCotizaciones'])->middleware('auth');

// Rutas Comparador de Cotizaciones
// Route::post('CompararVersionesCotizacion', [CotizacionComparadorController::class, 'compararVersionesCotizacion'])->middleware('auth');
Route::get('CompararVersionesCotizacion/{id_version_actual}/{id_version_nueva}', [CotizacionComparadorController::class, 'compararVersionesCotizacion'])->middleware('auth');
Route::post('CompararVersionesCotizacionSoloDiferencias', [CotizacionComparadorController::class, 'compararVersionesCotizacionSoloDiferencias'])->middleware('auth');
Route::post('ObtenerVersionCotizacion', [CotizacionComparadorController::class, 'obtenerVersionCotizacion'])->middleware('auth');
Route::post('GenerarJsonsVersionesCotizacion', [CotizacionComparadorController::class, 'generarJsonsVersionesCotizacion'])->middleware('auth');



//Rutas Configuraciones Cotizaciones
Route::get('configuraciones', [ConfiguracionesCotizacionesController::class, 'index'])->middleware('auth')->name('configuraciones');
Route::post('ListarConfirguracionesCotizaciones', [ConfiguracionesCotizacionesController::class, 'Listar'])->middleware('auth');
Route::post('ListarDatosInicialesConfiguraciones', [ConfiguracionesCotizacionesController::class, 'ListarDatosInicialesConfiguraciones'])->middleware('auth');
Route::post('GuardarConfiguracionCotizacion', [ConfiguracionesCotizacionesController::class, 'Guardar'])->middleware('auth');
Route::post('MostrarConfiguracionCotizacion', [ConfiguracionesCotizacionesController::class, 'Mostrar'])->middleware('auth');
Route::post('ActualizarConfiguracionCotizacion', [ConfiguracionesCotizacionesController::class, 'Actualizar'])->middleware('auth');
Route::post('EliminarConfiguracionCotizacion', [ConfiguracionesCotizacionesController::class, 'Eliminar'])->middleware('auth');

//Rutas Adicionales Contizaciones
Route::get('adicionales', [AdicionalesCotizacionesController::class, 'index'])->middleware('auth');
Route::post('ListarAdicionalesCotizaciones', [AdicionalesCotizacionesController::class, 'Listar'])->middleware('auth');
Route::post('GuardarAdicionalCotizacion', [AdicionalesCotizacionesController::class, 'Guardar'])->middleware('auth');
Route::post('MostrarAdicionalCotizacion', [AdicionalesCotizacionesController::class, 'Mostrar'])->middleware('auth');
Route::post('ActualizarAdicionalCotizacion', [AdicionalesCotizacionesController::class, 'Actualizar'])->middleware('auth');
Route::post('EliminarAdicionalCotizacion', [AdicionalesCotizacionesController::class, 'Eliminar'])->middleware('auth');
Route::post('CambiarEstadoAdicionalCotizacion', [AdicionalesCotizacionesController::class, 'CambiarEstadoAdicionalCotizacion'])->middleware('auth');

//Rutas Solicitudes Cotizaciones
Route::get('solicitudes-cotizaciones', [SolicitudCotizacionController::class, 'index'])->middleware('auth');
Route::post('ListarSolicitudesCotizaciones', [SolicitudCotizacionController::class, 'Listar'])->middleware('auth');
Route::post('MostrarSolicitud', [SolicitudCotizacionController::class, 'Mostrar'])->middleware('auth');
Route::post('ListarPresupuestadores', [SolicitudCotizacionController::class, 'ListarPresupuestadores'])->middleware('auth');
Route::post('AsignarPresupuestador', [SolicitudCotizacionController::class, 'AsignarPresupuestador'])->middleware('auth');
Route::post('ActualizarEstadoSolicitud', [SolicitudCotizacionController::class, 'ActualizarEstado'])->middleware('auth');
Route::post('SubirAdjuntoCotizacion', [SolicitudCotizacionController::class, 'SubirAdjuntoCotizacion'])->middleware('auth');
Route::post('GuardarCodigoCotizacion', [SolicitudCotizacionController::class, 'GuardarCodigoCotizacion'])->middleware('auth');
Route::post('ListarSolicitudesAsociadas', [SolicitudCotizacionController::class, 'ListarSolicitudesAsociadas'])->middleware('auth');
Route::post('ActualizarCodigoSolicitudCotizacion', [SolicitudCotizacionController::class, 'ActualizarCodigoSolicitudCotizacion'])->middleware('auth');

//Rutas Clasificación Cotizaciones
Route::post('ListarClasificacionesCotizaciones', [ClasificacionCotizacionController::class, 'Listar'])->middleware('auth');


Route::get('acabados', [AcabadosController::class, 'index'])->middleware('auth')->name('acabados');
Route::post('ListarAcabados', [AcabadosController::class, 'Listar'])->middleware('auth');
Route::post('GuardarAcabado', [AcabadosController::class, 'Guardar'])->middleware('auth');
Route::post('MostrarAcabado', [AcabadosController::class, 'Mostrar'])->middleware('auth');
Route::post('ActualizarAcabado', [AcabadosController::class, 'Actualizar'])->middleware('auth');
Route::post('EliminarAcabado', [AcabadosController::class, 'Eliminar'])->middleware('auth');
Route::get('DuplicarCotizacionDesdeVersion/{id_version}', [CotizacionesController::class, 'DuplicarCotizacionDesdeVersion'])->middleware('auth');

//Tipos Etiquetas
Route::get('tipos-etiquetas', [TipoEtiquetaController::class, 'index'])->middleware('auth');
Route::post('ListarTiposEtiquetas', [TipoEtiquetaController::class, 'Listar'])->middleware('auth');
Route::post('GuardarTipoEtiqueta', [TipoEtiquetaController::class, 'Guardar'])->middleware('auth');
Route::post('MostrarTipoEtiqueta', [TipoEtiquetaController::class, 'Mostrar'])->middleware('auth');
Route::post('ActualizarTipoEtiqueta', [TipoEtiquetaController::class, 'Actualizar'])->middleware('auth');
Route::post('EliminarTipoEtiqueta', [TipoEtiquetaController::class, 'Eliminar'])->middleware('auth');
Route::post('AnularTipoEtiqueta', [TipoEtiquetaController::class, 'Anular'])->middleware('auth');


//Instación
Route::get('instalacion', [InstalacionController::class, 'index'])->middleware('auth')->name('instalacion');
Route::post('listarRemisionesPorItemContrato', [InstalacionController::class, 'listarRemisionesPorItemContrato'])->middleware('auth');
Route::post('ObtenerInformacionGeneralRemision', [InstalacionController::class, 'obtenerInformacionGeneralRemision'])->middleware('auth');
Route::post('listarDetalleArticulosRemision', [InstalacionController::class, 'listarDetalleArticulosRemision'])->middleware('auth');
Route::post('listarOrdenesProduccionItemContrato', [InstalacionController::class, 'listarOrdenesProduccionItemContrato'])->middleware('auth');
Route::post('subirCantidadRecibida', [InstalacionController::class, 'subirCantidadRecibida'])->middleware('auth');
Route::post('listarOrdenesProduccionContrato', [InstalacionController::class, 'listarOrdenesProduccionContrato'])->middleware('auth');
Route::post('listarPiezasOrdenProduccion', [InstalacionController::class, 'listarPiezasOrdenProduccion'])->middleware('auth');
Route::post('listarNovedadesInstalacionContrato', [InstalacionController::class, 'listarNovedadesInstalacionContrato'])->middleware('auth');
