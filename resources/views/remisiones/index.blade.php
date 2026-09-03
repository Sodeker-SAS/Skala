@extends('layouts.velzon.master') @section('title', 'Remisiones') @section('content_header') 
Listado Remisiones 
@stop 
@section('content') 
<div id="app">
    <div id="pagina_principal">
        <comp-modal-transportadora ref="modalTransportadora" @actualizar-transportadoras="actualizarTransportadoras"></comp-modal-transportadora>
		<comp-modal-vehiculo ref="modalVehiculo" @actualizar-vehiculos="actualizarVehiculos"></comp-modal-vehiculo>
		<comp-modal-conductor ref="modalConductor" @actualizar-conductores="actualizarConductores"></comp-modal-conductor>
		<div class="offcanvas offcanvas-end" tabindex="-1" id="canvasAdjuntos"
			aria-labelledby="offcanvasRightLabel">
			<div class="offcanvas-header bg-light">
				<div class="d-flex w-100">
					<h5 id="offcanvasRightLabel" class="m-0" v-if="!buscarAdjuntos">Radicado -</h5>&nbsp;
					<h5 id="offcanvasRightLabel" class="m-0" v-if="!buscarAdjuntos"
						v-text="registro.consecutivo_radicado"></h5>
					<h5 id="offcanvasRightLabel" class="m-0" v-else>Buscar Plano</h5>
				</div>
				<button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
					aria-label="Close"></button>
			</div>
			<div class="offcanvas-body pt-0">
				<div class="row"  v-if="buscarAdjuntos">
					<div class="col-12 mt-3 mb-1">
						<h6>Código Radicado</h6>
						<div class="d-flex">
							<input type="number" id="txt_codigo_radicado" class="form-control"
								placeholder="Código Radicado" @keyup.enter="BuscarPlanosRadicado()">
							<button type="button" class="btn btn-primary mx-2" @click="BuscarPlanosRadicado()">
								<i class=" ri-search-line me-1 align-bottom"></i>
							</button>
						</div>
					</div>
				</div>
				<div class="row" v-if="mostrarComponenteAdjuntos">
					<div class="col-12 mb-3">
						<comp-lista-adjuntos :nombre-carpeta="'Planos producción'" :adjuntos="registro.adjuntos"
							:modulo="'control-ensamble'" ref="listaAdjuntos"></comp-lista-adjuntos>
					</div>
				</div>
			</div>
		</div>
		<div tabindex="-1" id="canvasNovedadesRemisiones" aria-labelledby="offcanvasNovedadesLabel" class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
			<div class="offcanvas-header bg-light">
				<div class="d-flex w-100 align-items-center justify-content-start">
					<h5 id="offcanvasNovedadesLabel" class="m-0" v-text="'Novedades - ' + novedadOrden.orden_produccion"></h5>
				</div>
				<button type="button" data-bs-dismiss="offcanvas" aria-label="Close" class="btn-close text-reset"></button>
			</div>
			<comp-novedades-ordenes
				v-if="mostrarComponenteNovedades"
				:id-orden-produccion="novedadOrden.id"
				:proceso="'6'"
				:tipo-user="tipoUser"
				:contar-todos-los-procesos="true"
				@actualizar-pendientes="ActualizarNovedadesPendientesRemisiones"
			></comp-novedades-ordenes>
		</div>
		<div class="modal fade" id="iframeModal" tabindex="-1" role="dialog"
			aria-labelledby="iframeModalTitle" aria-hidden="true" style="width: 100% !important; ">
			<div class="modal-dialog modal-fullscreen" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="iframeModalTitle">Detalles del documento</h5>
						<button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal"
							aria-label="Close">
							<span aria-hidden="true"></span>
						</button>
					</div>
					<div class="modal-body">
						<iframe id="frame_vale" src="" frameborder="0"
							style="width:100% !important;height: 100% !important;"></iframe>
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="modalVistaEtiquetas" tabindex="-1" role="dialog" aria-labelledby="modalVistaEtiquetasLabel" aria-hidden="true">
			<div class="modal-dialog modal-fullscreen">
				<div class="modal-content">
					<div class="modal-header py-2 bg-light border-bottom">
						<div>
							<h5 class="modal-title" id="modalVistaEtiquetasLabel">Etiquetas Generadas</h5>
							<p class="text-muted mb-0">
								Consulta, busca y revisa las etiquetas generadas por radicado y orden de produccion.
							</p>
						</div>
						<button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body pt-2">
						<comp-vista-etiquetas
						ref="compVistaEtiquetas"
						></comp-vista-etiquetas>
					</div>
				</div>
			</div>
		</div>
        <div id="vista-principal-pc">
            <div id="barraSuperior" class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center">
						<a style="cursor: pointer" @click="Volver()" v-show="botonMostrar == 'Ver' || btnMostrarRemision == 'ver'"><i class="ri ri-arrow-left-s-line fs-20"></i></a>
						<h4 class="mb-2 mt-2" style="margin-left: 15px;">
							Remisiones
						</h4>
                    </div>
                </div>
            </div>
			<div id="listado-principal">
				<div class="card mb-1">
					<div class="row">
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center">
								<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-info mb-0 flex-grow-1">
									<li role="presentation" class="nav-item">
										<a id="borrador" data-bs-toggle="tab" href="#home1borrador" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarModulo('radicados')"
											:class="{ 'active': moduloActivo == 'radicados' }">
											<i class="ri-file-edit-line me-1 align-bottom"></i>&nbsp;Radicados&nbsp;
											<!-- <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="remisionesold.filter(item => item.estado == 1).length"></span> -->
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="despachado" data-bs-toggle="tab" href="#home3despachado" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarModulo('remisiones')"
											:class="{ 'active': moduloActivo == 'remisiones' }">
											<i class="ri-truck-line me-1 align-bottom"></i>&nbsp;Remisiones&nbsp;
											<!-- <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="remisionesold.filter(item => item.estado == 2).length"></span> -->
										</a>
									</li>
								</ul>
							</div>
						</div>
						<!-- <div class="col-3 d-flex align-items-center justify-content-end pe-4">
							<button type="button" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Filtrar" data-bs-original-title="Filtrar" class="btn btn-primary shadow-none">
								<i class="ri-filter-line align-bottom fs-14"></i>
							</button>
							<button type="button" class="btn btn-success ms-2" @click="NuevaRemision()">
								<i class="ri-add-line me-1 align-middle"></i> Nueva Remisión
							</button>
						</div>	 -->
					</div>
				</div>
				<div class="card mb-1" v-if="moduloActivo == 'radicados'">
					<div class="row">
						<div class="col-9">
							<div class="d-flex justify-content-between align-items-center">
								<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
									<li role="presentation" class="nav-item">
										<a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('todos')"
											:class="{ 'active': estadoActivo == 'todos' }">
											<i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos&nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_despachosold.length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="borrador" data-bs-toggle="tab" href="#home1borrador" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('pendientes')"
											:class="{ 'active': estadoActivo == 'pendientes' }">
											<i class="ri-time-line me-1 align-bottom"></i>&nbsp;Pendientes&nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_despachosold.filter(item => item.estado == 1).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="despachado" data-bs-toggle="tab" href="#home3despachado" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('despachado')"
											:class="{ 'active': estadoActivo == 'despachado' }">
											<i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Despachado&nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_despachosold.filter(item => item.estado == 2).length"></span>
										</a>
									</li>
								</ul>
							</div>
						</div>
						<div class="col-3 d-flex align-items-center justify-content-end pe-4">
							<button type="button"
								class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-info-subtle shadow-sm me-1"
								@click="AbrirModalVistaEtiquetas()" data-bs-toggle="tooltip"
								data-bs-placement="top" title="Mostrar Etiquetas"><i
									class="ri-price-tag-3-line fs-17"></i><span class="fw-medium">Etiquetas</span></button>
							<button type="button"
								class="btn btn-soft-primary btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-primary-subtle shadow-sm"
								@click="MostrarFiltrosRadicados()" data-bs-toggle="tooltip" data-bs-placement="top"
								title="Mostrar Filtros"><i class="ri-filter-3-line fs-17"></i><span class="fw-medium">Filtros</span></button>
							<!-- <button type="button" class="btn btn-success ms-2" @click="NuevaRemision()">
								<i class="ri-add-line me-1 align-middle"></i> Nueva Remisión
							</button> -->
						</div>	
					</div>
				</div>
				<div class="card mb-1 p-3" id="filtros-radicados" v-if="mostrarFiltrosRadicados && moduloActivo == 'radicados'">
					<div class="row">
						{{-- <div class="col">
							<label class="label-control">Consecutivo</label>
							<input type="number" id="txt_consecutivo_filtro_radicados" class="form-control" placeholder="Código consecutivo" @keyup.enter="FiltrarRadicados()">
						</div> --}}
						<div class="col">
							<label class="label-control">Cod radicado</label>
							<input type="number" id="txt_cod_rad_filtro_radicados" class="form-control "
								placeholder="Código radicado" @keyup.enter="FiltrarRadicados()">
						</div>
						<div class="col">
							<label class="label-control">Obra</label>
							<div class="d-flex">
								<select id="sel_obra_filtro_radicados" class="form-control select2FiltroRadicados"
									@keyup.enter="FiltrarRadicados()">
									<option value="todos">Todos</option>
									<option :value="item.id_obra" v-for="item in obras" v-text="item.nombre_obra"></option>
								</select>
								<button type="button" class="btn btn-primary mx-3"
									@click="FiltrarRadicados()">
									<i class=" ri-search-line me-1 align-bottom"></i>
								</button>
							</div>
						</div>
					</div>
				</div>
				<div class="card mb-1" v-if="moduloActivo == 'remisiones'">
					<div class="row">
						<div class="col-lg-9 col-12 mb-3">
							<div class="d-flex justify-content-between align-items-center">
								<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
									<li role="presentation" class="nav-item">
										<a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNavRemision('todos')"
											:class="{ 'active': estadoActivoRemision == 'todos' }">
											<i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos&nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="remisionesold.length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="borrador" data-bs-toggle="tab" href="#home1borrador" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNavRemision('borrador')"
											:class="{ 'active': estadoActivoRemision == 'borrador' }">
											<i class="ri-edit-line me-1 align-bottom"></i>&nbsp;Borrador&nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="remisionesold.filter(item => item.estado == 0).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="borrador" data-bs-toggle="tab" href="#home1borrador" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNavRemision('en_proceso')"
											:class="{ 'active': estadoActivoRemision == 'en_proceso' }">
											<i class="ri-time-line me-1 align-bottom"></i>&nbsp;En Proceso&nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="remisionesold.filter(item => item.estado == 1).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="despachado" data-bs-toggle="tab" href="#home3despachado" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNavRemision('despachado')"
											:class="{ 'active': estadoActivoRemision == 'despachado' }">
											<i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Despachado&nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="remisionesold.filter(item => item.estado == 2).length"></span>
										</a>
									</li>
								</ul>
							</div>
						</div>
						<div class="col-lg-3 col-12 mb-3 d-flex align-items-center justify-content-end pe-4">
							<button type="button"
								class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-info-subtle shadow-sm me-1"
								@click="AbrirModalVistaEtiquetas()" data-bs-toggle="tooltip"
								data-bs-placement="top" title="Mostrar Etiquetas"><i
									class="ri-price-tag-3-line fs-17"></i><span class="fw-medium">Etiquetas</span></button>
							<button type="button"
								class="btn btn-soft-primary btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-primary-subtle shadow-sm"
								@click="MostrarFiltrosRemisiones()" data-bs-toggle="tooltip" data-bs-placement="top"
								title="Mostrar Filtros"><i class="ri-filter-3-line fs-17"></i><span class="fw-medium">Filtros</span></button>
						</div>	
					</div>
				</div>
				<div class="card mb-1 p-3" id="filtros-remisiones" v-if="mostrarFiltrosRemisiones && moduloActivo == 'remisiones'">
					<div class="row">
						<div class="col">
							<label class="label-control">Cod remisión</label>
							<input type="number" id="txt_cod_rem_filtro_remisiones" class="form-control "
								placeholder="Código remisión" @keyup.enter="FiltrarRemisiones()">
						</div>
						<div class="col">
							<label class="label-control">Radicado</label>
							<input type="text" id="txt_rad_filtro_remisiones" class="form-control "
								placeholder="Radicado" @keyup.enter="FiltrarRemisiones()">
						</div>
						<div class="col">
							<label class="label-control">Obra</label>
							<div class="d-flex">
							    <select id="sel_obra_filtro_remisiones" class="form-control select2FiltroRemisiones"
								@keyup.enter="FiltrarRemisiones()">
								    <option value="todos">Todos</option>
									<option :value="item.id_obra" v-for="item in obras" v-text="item.nombre_obra"></option>
								</select>
								<button type="button" class="btn btn-primary mx-3"
									@click="FiltrarRemisiones()">
									<i class=" ri-search-line me-1 align-bottom"></i>
								</button>
							</div>
						</div>
					</div>
				</div>
				<div class="card" v-if="moduloActivo == 'radicados'">
					<div class="card-body px-1 pt-0">
						<div id="tabla-control-despachos">
							<div class="row border-bottom mx-1 px-0 ">
								<div class="col-3 mt-2 pb-2 pt-2" style="left: 0">
									<div class="row">
										<div class="col-2 d-flex align-items-center justify-content-center px-0">
											<div class="form-check mt-0">
												<input class="form-check-input check-tamano" type="checkbox">
											</div>
										</div>
										<div class="col-10 d-flex align-items-center">
											<h6 class="mb-0">Fecha Creación</h6>
										</div>
									</div>
								</div>
								<div class="col-5 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0" >Radicado</h6>
								</div>
								<div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Estado</h6>
								</div>
								<div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
									<h6 class="mb-0 ">Adjuntos</h6>
								</div>
							</div>
							<div class="row border-bottom card-radicado mx-1 px-0 align-items-center" v-for="(item, index) in control_despachos" style="cursor: pointer;" >
								<div class="col-3 sticky-column py-2" @click="MostrarControlDespacho(item.id,'pc')">
									<div class="row align-items-center">
										<div class="col-2 px-0 d-flex align-items-center justify-content-center">
											<div class="form-check mt-0">
												<input class="form-check-input check-tamano" type="checkbox" >
											</div>
										</div>
										<div class="col-10" style="cursor: pointer;">
											<p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0" v-text="convertirFechaMostrar(item.fecha)" style="cursor:pointer;"></p>
										</div>
									</div>
								</div>
								<div class="col-5 py-2" style="cursor:pointer;" @click="MostrarControlDespacho(item.id,'pc')">
									<div class="d-flex flex-grow-1 overflow-hidden">
										<div>
											<h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.consecutivo_radicado"></h5>
											<p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra" ></p>
										</div>
									</div>
								</div>
								<div class="col-2 py-2" @click="MostrarControlDespacho(item.id,'pc')">
									<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 1">Pendiente</span>
									<span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 2">Despachado</span>
								</div>
								<div class="col-2 py-2 text-center" style="vertical-align: middle;">
									<button @click="AbrirOffCanvasAdjuntos(item, false)" type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none" data-bs-toggle="tooltip" data-bs-placement="top" title="Ver Adjuntos">
										<i class="ri-archive-line fs-18"></i>
										<span class="position-absolute topbar-badge cartitem-badge fs-10 translate-middle badge rounded-pill bg-danger" v-text="item.adjuntos?.length || 0"></span>
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="card mb-1" v-if="moduloActivo == 'remisiones'">
					<div class="card-body px-1 pt-0">
						<div id="tabla-remisiones">
							<div class="row border-bottom mx-0 px-0">
								<div class="col-4 mt-2 py-2" style="left: 0">
									<div class="row">
										<div class="col-6 d-flex align-items-center">
											<h6 class="mb-0">Código</h6>
										</div>
										<div class="col-6 d-flex align-items-center">
											<h6 class="mb-0">Fecha </h6>
										</div>
									</div>
								</div>
								<div class="col-6 mt-2 py-2">
									<h6 class="mb-0">Radicado</h6>
								</div>
								<!-- <div class="col-3 mt-2 pt-2">
									<h6>Ciudad</h6>
								</div> -->
								<div class="col-2 mt-2 py-2 text-center">
									<h6 class="mb-0">Estado</h6>
								</div>
							</div>
							<div class="row border-bottom card-radicado mx-1 px-0 align-items-center" v-for="item in remisiones" @click="MostrarRemision(item.id, 'ver')" style="cursor: pointer;">
								<div class="col-4 sticky-column py-2">
									<div class="row align-items-center">
										<div class="col-6">
											<h5 class="fs-13 text-truncate my-2 " :class="item.codigo ? 'text-info' : 'text-muted'" v-text="item.codigo ? item.codigo : 'SIN DEFINIR'"></h5>
										</div>
										<div class="col-6">
											<p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0" v-text="convertirFechaMostrar(item.fecha)"></p>
										</div>
									</div>
								</div>
								<div class="col-6 py-2">
									<div class="d-flex flex-grow-1 overflow-hidden">
										<div>
											<h5 class="fs-13 text-truncate mb-0 text-info" v-text="item.consecutivo_radicado"></h5>
											<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra"></p>
										</div>
									</div>
								</div>
								<div class="col-2 align-items-center text-center py-2">
									<span class="badge bg-soft-dark my-2 text-dark" v-if="item.estado == 0">Borrador</span>
									<span class="badge bg-soft-warning my-2 text-warning" v-if="item.estado == 1">En Proceso</span>
									<span class="badge bg-soft-success my-2 text-success" v-if="item.estado == 2">Despachado</span>
									{{-- Estados que fija la API al recibir las firmas del despacho --}}
									<span class="badge bg-soft-info my-2 text-info" v-if="item.estado == 4">En Tr&aacute;nsito</span>
									<span class="badge bg-soft-primary my-2 text-primary" v-if="item.estado == 5">Recibido Obra</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="listado-ordenes-produccion-radicados" style="display:none;">
				<div class="card mb-1" style="position: sticky; top: 0; z-index: 11;">
					<div class="card-body">
						<div class="row">
							<div class="align-content-center col-4">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Fecha Creación</h6>
									</div>
									<div class="col-12">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
											v-text="convertirFechaMostrar(registro.fecha)"></p>
									</div>
								</div>
							</div>
							<div class="align-content-center col-4">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Radicado</h6>
									</div>
									<div class="col-12">
										<h5 class="fs-13 text-truncate mb-2 text-info"
											v-text="registro.consecutivo_radicado"></h5>
									</div>
								</div>
							</div>
							<div class=" align-content-center col-4">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Obra</h6>
									</div>
									<div class="col-12">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
											v-text="registro.nombre_obra"></p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div >
					<div class="card">
						<div class="card-header border-bottom-dashed">
							<div class="d-flex align-items-center">
								<h3 class="card-title mb-0 flex-grow-1">Ordenes Producción</h3>
								<div class="flex-shrink-0 d-flex gap-2 flex-wrap ms-auto">
									<button class="btn btn-sm btn-success" @click="NuevaRemision()">
										<i class="fas fa-plus"></i>&nbsp;Nueva Remisión
									</button>
								</div>
							</div>
						</div>
						<div class="card-body px-1 py-0">
							<div class="row border-bottom mx-1 px-0 " style="position: sticky; top: 0; z-index: 9;">
								<div class="col-3 mt-2 py-2" style="left: 0">
									<div class="row">
										<div class="col-8 px-1">
											<h6 class="mb-0">Código Orden</h6>
										</div>
										<div class="col-4 px-1 text-center">
											<h6 class="mb-0">Est.</h6>
										</div>
									</div>
								</div>
								<div class="col-2 mt-2 py-2">
									<h6 class="mb-0">Sistema</h6>
								</div>
								<div class="col-2 mt-2 py-2">
									<h6 class="mb-0">Fecha</h6>
								</div>
								<div class="col-3 mt-2 py-2 px-0 ">
									<div class="row">
										<div class="col-3 px-0 text-end">
											<h6 class="mb-0">Cant.</h6>
										</div>
										<div class="col-3 px-0 text-end">
											<h6 class="mb-0">Pend.</h6>
										</div>
										<div class="col-6 px-0 text-center">
											<h6 class="mb-0">Estado</h6>
										</div>
									</div>
								</div>
								<div class="col-2 mt-2 py-2 px-1 text-center">
									<h6 class="mb-0"></h6>
								</div>
								<!-- <div class="col-1 mt-2 py-2 px-1 text-end">
									
									<h6 class="mb-0">Cant.</h6>
								</div>
								<div class="col-1 mt-2 py-2 px-1 text-end">
									<h6 class="mb-0">Pend.</h6>
								</div> -->
								<!-- <div class="col-2 mt-2 py-2 text-center">
									<h6 class="mb-0">Estado</h6>
								</div> -->
							</div>
							<div class="max-height-class">
								<div class="row border-bottom  d-flex align-items-center card-radicado mx-1 px-0"
									v-for="(item, index) in ordenes_produccion_radicados">
									<div class="col-3 py-2">
										<div class="row">
											<div class="col-8 px-1">
												<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
													v-text="item.orden_produccion"></p>
											</div>
											<div class="col-4 px-1 text-center">
												<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="completarConCeros(item.numero_estructura)"></p>
											</div>
										</div>
									</div>
									<div class="col-2">
										<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.sistema_produccion"></p>
									</div>
									<div class="col-2">
										<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="convertirFechaMostrar(item.created_at)"></p>
									</div>
									<div class="col-3 px-0">
										<div class="row">
											<div class="col-3 px-1 text-end">
												<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.cantidad_estructuras"></p>
											</div>
											<div class="col-3 px-1 text-end">
												<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.cantidad_piezas_pendientes"></p>
											</div>
											<div class="col-6 px-1 text-center">
												<span class="badge bg-soft-warning text-warning"
													v-show="item.estado_despacho != 2 && item.actividad != 0 && item.estado_calidad == 2">Pendiente</span>
												<span class="badge bg-soft-success text-success"
													v-show="item.estado_despacho == 2 && item.estado_calidad == 2">Despachado</span>
												<span class="badge bg-soft-dark text-dark"
													v-show="item.estado_calidad != 2 && item.actividad != 0 && item.estado_despachado != 1 && item.estado_despachado != 2">Pend. Calidad</span>
												<span class="badge bg-soft-danger text-danger"
													v-show="item.actividad == 0">Anulado</span>
											</div>
										</div>
									</div>
									<div class="col-2 px-1 text-center">
										<button 
											class="btn btn-sm btn-soft-danger"
											data-bs-toggle="tooltip"
											data-bs-placement="top"
											title="Anular Etiquetas"
											v-if="item.cantidad_piezas_pendientes > 0"
											@click="AbrirModalAnularEtiquetas(item.orden_produccion, item.id)"
										>
											<i class="ri-forbid-line"></i>
											<!-- Anular Etiq. -->
										</button>
										<button type="button" :class="['btn btn-sm position-relative', CantidadNovedadesPendientesRemisiones(item) > 0 ? 'btn-info' : 'btn-soft-info']" data-bs-toggle="tooltip" data-bs-placement="top" title="Novedades" @click="AbrirOffcanvasNovedadesRemisiones(item)">
											<i class="ri-chat-3-line align-middle"></i>
											<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" v-show="CantidadNovedadesPendientesRemisiones(item) > 0" v-text="CantidadNovedadesPendientesRemisiones(item)"></span>
										</button>
									</div>
									<!-- <div class="col-1 text-end">
										<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.cantidad_estructuras"></p>
									</div>
									<div class="col-1 text-end">
										<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.cantidad_piezas_pendientes"></p>
									</div> -->
									<!-- <div class="col-2 text-center py-2">
										<span class="badge bg-soft-warning text-warning"
											v-show="item.estado_calidad == 2 && item.estado_despacho != 2 && item.actividad != 0 && item.cantidad_piezas_pendientes > 0">Pendiente</span>
										<span class="badge bg-soft-success text-success"
											v-show="(item.estado_despacho == 2 && item.estado_calidad == 2) || item.cantidad_piezas_pendientes == 0">Despachado</span>
										<span class="badge bg-soft-dark text-dark"
											v-show="item.estado_calidad != 2 && item.actividad != 0 && (item.estado_despachado != 1 && item.estado_despachado != 2 && item.cantidad_piezas_pendientes > 0)">Pend. Calidad</span>
										<span class="badge bg-soft-danger text-danger"
											v-show="item.actividad == 0">Anulado</span>
									</div> -->
								</div>
							</div>
						</div>
	
						<div class="card-footer">
							<div class="align-items-center justify-content-between row text-center text-sm-start">
								<div class="col-sm d-flex">
									<div class="text-muted">
										Mostrando <span class="fw-semibold"
											v-text="ordenes_produccion_radicados?.length || 0"></span> Resultados
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="formulario-remision" style="display: none;">
				<div class="card">
					<div class="card-header">
						<div class="d-flex align-items-center">
							<h3 class="card-title mb-0 flex-grow-1">Remisión <span class="text-muted" v-text="registroFormulario.codigo ? '#' + registroFormulario.codigo : ''"></span></h3>
							<div class="flex-shrink-0">
								<div class="d-flex gap-2 flex-wrap">
									<button class="btn btn-sm btn-danger" @click="CancelarRemision()" v-if="btnMostrarRemision != 'ver'">
										<i class="ri-close-circle-line align-middle me-1"></i>Cancelar
									</button>
									<button type="button" class="btn btn-primary btn-label waves-effect waves-light btn-sm" @click="PausarRemision()" v-if="btnMostrarRemision != 'ver'">
										<i class="ri-pause-line label-icon align-middle"></i> Pausar
                					</button>
									<button class="btn btn-sm btn-success" @click="ConfirmarGuardadoRemision()" v-if="btnMostrarRemision != 'ver'">
										<i class="ri-save-line align-middle me-1"></i>Guardar
									</button>
									<button class="btn btn-sm btn-danger" @click="AnularRemision()" v-if="btnMostrarRemision == 'ver' && registroFormulario.estado == 0">
										<i class="ri-close-circle-line align-middle me-1"></i>Anular 
									</button>
									<button class="btn btn-sm btn-info" v-if="btnMostrarRemision == 'ver' && registroFormulario.estado == 0" @click="HabilitarEdicionRemision()">
										<i class="ri-edit-line align-middle me-1"></i>Editar
									</button>
									<button class="btn btn-sm btn-danger" v-if="btnMostrarRemision == 'ver' && registroFormulario.estado != 0" @click="DescargarPDFRemision()">
										<i class="ri-file-download-line align-middle me-1"></i>Generar PDF
									</button>
									<button class="btn btn-sm btn-success" v-if="btnMostrarRemision == 'ver' && registroFormulario.estado == 1" @click="FinalizarRemision()">
										<i class="ri-check-fill align-middle me-1"></i>Despachado
									</button>
									{{-- <button class="btn btn-sm btn-warning" v-if="tipoUser == 'admin'" @click="GuardarPDFRemision()">
										<i class="ri-save-line align-middle me-1"></i>Guardar PDF
									</button> --}}
								</div>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-4 col-6 mb-3">
								<label class="form-label">Radicado</label>
								<p class="fs-12 text-muted text-truncate mb-0 text-uppercase"><strong>@{{registroFormulario.consecutivo_radicado}}</strong> - @{{registroFormulario.nombre_obra}}</p>
							</div>
							<div class="col-md-4 col-6 mb-3">
								<label class="form-label" for="">Dirección Obra</label>
								 <p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="registroFormulario.direccion"></p>
							</div>
							<div class="col-md-4 col-6 mb-3">
								<label class="form-label" for="">Ciudad Obra</label>
								<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="registroFormulario.ciudad"></p>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4 col-6 mb-3">
								<div class="d-flex justify-content-between align-items-center">
									<label class="form-label">Transportadora</label>
									<button type="button" class="btn btn-sm btn-ghost-success waves-effect waves-light" @click="NuevaTransportadora()" v-if="btnMostrarRemision != 'ver'"><i class="fas fa-plus"></i> Nuevo</button>
								</div>
								<div v-if="btnMostrarRemision != 'ver'">
									<select class="form-control select2Remision" id="sel_transportadora" style="width: 100%;">
										<option value="0">Seleccione...</option>
										<option v-for="transportadora in transportadoras" :value="transportadora.id" v-text="transportadora.descripcion"></option>
									</select>
								</div>
								<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-if="btnMostrarRemision == 'ver'">@{{ registroFormulario.nombre_transportadora }}</p>
							</div>
							<div class="col-md-4 col-6 mb-3">
								<div class="d-flex justify-content-between align-items-center">
									<label class="form-label">Conductor</label>
									<button type="button" class="btn btn-sm btn-ghost-success waves-effect waves-light" @click="NuevoConductor()" v-if="btnMostrarRemision != 'ver'"><i class="fas fa-plus"></i> Nuevo</button>
								</div>
								<div v-if="btnMostrarRemision != 'ver'">
									<select class="form-control select2Remision " id="sel_conductor" style="width: 100%;">
										<option value="0">Seleccione...</option>
										<option v-for="conductor in conductores" :value="conductor.id" v-text="conductor.nombre + ' ' + conductor.apellido"></option>
									</select>
								</div>
								<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-if="btnMostrarRemision == 'ver'">@{{ registroFormulario.nombre_conductor }} @{{ registroFormulario.apellido_conductor }}</p>
							</div>
							<div class="col-md-4 col-6 mb-3">
								<div class="d-flex justify-content-between align-items-center">
									<label class="form-label">Placa Vehículo</label>
									<button type="button" class="btn btn-sm btn-ghost-success waves-effect waves-light" @click="NuevoVehiculo()" v-if="btnMostrarRemision != 'ver'"><i class="fas fa-plus"></i> Nuevo</button>
								</div>
								<div v-if="btnMostrarRemision != 'ver'">
									<select class="form-control select2Remision " id="sel_vehiculo" style="width: 100%;">
										<option value="0">Seleccione...</option>
										<option v-for="vehiculo in vehiculos" :value="vehiculo.id" v-text="vehiculo.descripcion"></option>
									</select>
								</div>
								<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-if="btnMostrarRemision == 'ver'">@{{ registroFormulario.placa_vehiculo }}</p>
							</div>
						</div>
						<div class="row">
							<div class="col-6 mb-3">
								<label class="form-label">Sello de Seguridad</label>
								<input v-model="registroFormulario.sello_seguridad" type="text" class="form-control" placeholder="Ingrese Sello Seguridad" @change="GuardarRemision()" v-if="btnMostrarRemision != 'ver'">
								<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-if="btnMostrarRemision == 'ver'">@{{ registroFormulario.sello_seguridad }}</p>
							</div>
							<div class="col-6 mb-3">
								<label class="form-label">Valor</label>
								<input id="txt_valor_remision" type="text" class="form-control" placeholder="Ingrese Valor" @input="FormatoNumeroMilesFormulario()" @change="GuardarRemision()" v-if="btnMostrarRemision != 'ver'">
								<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-if="btnMostrarRemision == 'ver'">@{{ FormatearNumeroMostrar(registroFormulario.valor) }}</p>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12 mb-3">
								<label class="form-label">Observación</label>
								<textarea class="form-control" v-model="registroFormulario.observaciones" id="exampleFormControlTextarea" placeholder="Ingrese Observación" rows="3" @change="GuardarRemision()" v-if="btnMostrarRemision != 'ver'"></textarea>
								<p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-if="btnMostrarRemision == 'ver'">@{{ registroFormulario.observaciones }}</p>
							</div>
						</div>
					</div>
				</div>
				<div class="card">
					<div class="card-header">
						<div class="d-flex align-items-center">
							<h3 class="card-title mb-0 flex-grow-1">Detalles</h3>
							<div class="flex-shrink-0">
								<div class="d-flex">
									<input type="text" class="form-control" style="width: 300px;" id="txt_buscar_pieza_orden_produccion" placeholder="Buscar pieza..."
										@keyup.enter="BuscarEtiquetaOrdenProduccion()" 
										@focus="$event.target.select()"
										v-if="btnMostrarRemision != 'ver'"
									>
									<button type="button" class="btn btn-primary ms-2" @click="BuscarEtiquetaOrdenProduccion()" v-if="btnMostrarRemision != 'ver'"><i class="ri-search-line me-1 align-bottom"></i></button>
								</div>
							</div>
						</div>
					</div>
					<div class="card-body px-2">
						<div class="accordion custom-accordionwithicon accordion-icon-none">
							<div id="accordionWithicon" class="accordion">
								<div class="accordion-item" v-for="item in remisionesLines">
									<h2 id="accordionWithicon" class="accordion-header">
										<button type="button" data-bs-toggle="collapse" data-bs-target="#collapse" aria-expanded="false" aria-controls="collapse" class="accordion-button" :style="EstiloEncabezadoOrdenProduccion(item)">
											<div class="d-flex flex-wrap align-items-center w-100 gap-3">
												<div class="me-auto">
													<h5 class="fs-12 text-truncate mb-0 text-center">
														@{{ item.orden_produccion }}
													</h5>
													<p class="text-muted mb-0 text-center">CÓDIGO OP</p>
												</div>
												<div class="mx-auto">
													<h5 class="fs-12 mb-0 text-center text-truncate" style="max-width: 180px; overflow: hidden; white-space: nowrap;" data-bs-toggle="tooltip"
													data-bs-placement="top" :title="item.descripcion">
														@{{ item.descripcion }}
													</h5>
													<p class="text-muted mb-0 text-center">DESCRIPCIÓN</p>
												</div>
												<div class="mx-auto">
													<h5 class="fs-12 text-truncate mb-0 text-center" data-bs-toggle="tooltip"
													data-bs-placement="top" :title="item.ubicacion">
														@{{ item.ubicacion }}
													</h5>
													<p class="text-muted mb-0 text-center">UBICACIÓN</p>
												</div>
												<div class="mx-auto">
													<h5 class="fs-12 text-truncate mb-0 text-center">
														@{{item.piezas.length}} <span v-if="btnMostrarRemision != 'ver'">/ @{{ item.cantidad_piezas_por_orden }}</span>
													</h5>
													<p class="text-muted mb-0 text-center">PIEZAS</p>
												</div>
												<div class="ms-2">
													<div class="btn-group">
														<a class="btn btn-sm btn-primary dropdown-toggle position-relative" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
															Acciones
															<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" v-show="CantidadNovedadesPendientesRemisiones(item) > 0" v-text="CantidadNovedadesPendientesRemisiones(item)"></span>
														</a>
														<div class="dropdown-menu dropdown-menu-end">
															<a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0);" @click="AbrirOffcanvasNovedadesRemisiones(item)">
																<span><i class="ri-chat-3-line align-bottom me-1"></i> Novedades</span>
																<span class="badge bg-danger rounded-pill" v-show="CantidadNovedadesPendientesRemisiones(item) > 0" v-text="CantidadNovedadesPendientesRemisiones(item)"></span>
															</a>
															<template v-if="item.cantidad_piezas_por_orden > 0 && btnMostrarRemision != 'ver'">
																<div class="dropdown-divider"></div>
																<a class="dropdown-item text-danger" href="javascript:void(0);" @click="AbrirModalAnularEtiquetas(item.orden_produccion, item.id_orden_produccion)">
																	<i class="ri-forbid-line align-bottom me-1"></i> Anular Etiquetas
																</a>
															</template>
														</div>
													</div>
												</div>
											</div>
										</button>
									</h2>
									<div id="collapse17579" aria-labelledby="headingOne" data-bs-parent="#accordionWithicon" class="accordion-collapse collapse show">
										<div class="accordion-body px-2">
											<label class="form-label">Observaciones</label>
											<textarea class="form-control mb-3" placeholder="Ingrese Observaciones" v-model="item.observaciones" v-if="btnMostrarRemision != 'ver'" rows="2" @input="GuardarObservacionesRemisionLine(item.id_orden_produccion)"></textarea>
											<p class="fs-12 text-muted text-truncate text-uppercase" v-if="btnMostrarRemision == 'ver'">@{{ item.observaciones }}</p>
											<div class="accordion-item accordion-fill-success"  v-for="pieza in item.piezas">
												<h2 id="accordionWithicon" class="accordion-header">
													<button type="button" data-bs-toggle="collapse" data-bs-target="#collapse" aria-expanded="false" aria-controls="collapse" class="accordion-button" style="padding-top: .6rem !important; padding-bottom: .6rem !important;">
														<div class="d-flex flex-wrap align-items-center w-100 gap-3">
															<div class="me-auto">
																<h5 class="fs-12 text-truncate mb-0 text-center">
																	@{{ completarConCeros(pieza.pieza) }}
																</h5>
																<p class="text-muted mb-0 text-center">PIEZA</p>
															</div>
															<div class="ms-auto">
																<h5 class="fs-12 text-truncate mb-0 text-center">
																	@{{ pieza.etiquetas.length }} <span v-if="btnMostrarRemision != 'ver'">/ @{{ pieza.cantidad_etiquetas_por_pieza }}</span>
																</h5>
																<p class="text-muted mb-0 text-center">ETIQUETAS</p>
															</div>
														</div>
													</button>
												</h2>
												<div id="collapse17579" aria-labelledby="headingOne" data-bs-parent="#accordionWithicon" class="accordion-collapse collapse show">
													<div class="accordion-body px-2">
														<div class="row border-bottom card-radicado mx-2">
															<div class="col-4 pb-2">
																<h4 class="fs-13 my-1">Tipo Etiqueta</h4>
															</div>
															<div class="col-2 pb-2">
																<h4 class="fs-13 my-1">Cant.</h4>
															</div>
															<div class="col-4 pb-2">
																<h4 class="fs-13 my-1">Observaciones</h4>
															</div>
															<div class="col-2 text-center pb-2" v-if="btnMostrarRemision != 'ver'">
																<h4 class="fs-13 my-1">Acciones</h4>
															</div>
														</div>
														<div class="row border-bottom card-radicado mx-2 px-0 align-items-center" v-for="etiqueta in pieza.etiquetas">
															<div class="col-4 py-2" :class="btnMostrarRemision == 'ver' ? 'my-1' : ''">
																<p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0" data-bs-toggle="tooltip"
																data-bs-placement="top" :title="etiqueta.tipo_etiqueta + ' - ' + etiqueta.consecutivo_etiqueta + '/' + etiqueta.consecutivo_etiqueta_total">@{{ etiqueta.tipo_etiqueta }} - @{{ etiqueta.consecutivo_etiqueta }}/@{{ etiqueta.consecutivo_etiqueta_total }}</p>
															</div>
															<div class="col-2 py-2" :class="btnMostrarRemision == 'ver' ? 'my-1' : ''">
																<p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0">@{{ etiqueta.cantidad || 1 }}</p>
															</div>
															<div class="col-4 py-2" :class="btnMostrarRemision == 'ver' ? 'my-1' : ''" >
																<p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0" data-bs-toggle="tooltip"
																data-bs-placement="top" :title="etiqueta.observaciones">@{{ etiqueta.observaciones }}</p>
															</div>
															<div class="col-2 text-center py-2" v-if="btnMostrarRemision != 'ver'">
																<button type="button" class="btn btn-soft-danger btn-sm" data-bs-toggle="tooltip"
																data-bs-placement="top" title="Eliminar Etiqueta" @click="EliminarRemisionLineEtiqueta(item.id_orden_produccion, pieza.pieza, etiqueta.id_remision_line)" >
																	<i class="ri-delete-bin-line"></i>
																</button>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div  v-if="remisionesLines.length == 0" class="card h-10 d-flex justify-content-center align-items-center" style="min-height: 10vh; box-shadow:none;" >
							<lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width: 80px; height: 80px;"></lord-icon>
							<h6 class="pb-2">No se han agregado piezas a la remisión</h6>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="modal fade" id="modalAnularEtiquetas" tabindex="-1" aria-labelledby="modalListadoEtiquetasLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header bg-light p-3">
						<h5 class="modal-title" id="modalListadoEtiquetasLabel">Etiquetas Orden - @{{ registroOrdenProduccion.orden_produccion }}</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
					</div>
					<div class="modal-body">
						<!-- Acordeon de Piezas (solo diseño con datos fijos por ahora) -->
						<div class="form-check mb-3">
							<input class="form-check-input" type="checkbox" id="formCheck6" v-model="todos_seleccionados_piezas" @change="SeleccionarTodasPiezas()">
							<label class="form-check-label" for="formCheck6">
								Todas las piezas
							</label>
						</div>
						<div class="accordion custom-accordionwithicon accordion-icon-none" id="acordeonListadoEtiquetas"  style="max-height: 400px; overflow-y: auto; scrollbar-width: thin;">
							<div class="accordion-item" v-for="pieza in etiquetasOrdenProduccion">
								<h2 class="accordion-header" :id="'piezaHead-' + pieza.pieza">
									<button class="accordion-button" type="button">
										Pieza @{{ completarConCeros(pieza.pieza) }}
									</button>
								</h2>
								<div :id="'pieza-' + pieza.pieza" class="accordion-collapse collapse show" :aria-labelledby="'piezaHead-' + pieza.pieza" data-bs-parent="#acordeonListadoEtiquetas">
									<div class="accordion-body">
										<div class="row border-bottom align-items-center">
											<div class="col-1 pb-2 text-center">
												<input type="checkbox" class="form-check-input fs-15" v-model="pieza.check" @change="SeleccionarPieza(pieza)"/>
											</div>
											<div class="col-4 pb-2 px-1">
												<h4 class="fs-13 my-1">Tipo Etiqueta</h5>
											</div>
											<div class="col-2 pb-2">
												<h4 class="fs-13 my-1 px-1 text-center">Cant.</h4>
											</div>
											<div class="col-5 pb-2">
												<h4 class="fs-13 my-1">Observaciones</h4>
											</div>
										</div>
										<div class="row border-bottom py-2 align-items-center" v-for="etiqueta in pieza.etiquetas">
											<div class="col-1 text-center">
												<input type="checkbox" class="form-check-input fs-15" v-model="etiqueta.check" @change="SeleccionarEtiqueta(etiqueta, pieza)"/>
											</div>
											<div class="col-4 d-flex align-items-center px-1">
												@{{ etiqueta.tipo_etiqueta }} - @{{ etiqueta.consecutivo_etiqueta }}/@{{ etiqueta.consecutivo_etiqueta_total }}
											</div>
											<div class="col-2 px-1 text-center">
												@{{ etiqueta.cantidad || 1 }}
											</div>
											<div class="col-5 text-truncate">
												@{{ etiqueta.observaciones }}
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-12 mt-3">
								<label class="form-label">Novedades <span class="text-danger">*</span></label>
								<textarea class="form-control" v-model="registroOrdenProduccion.novedades" placeholder="Ingrese Novedades" rows="3"></textarea>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
						<button type="button" class="btn btn-danger" @click="AnularEtiquetas()">
							Anular Etiquetas
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div> 
@stop 
@section('css')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<!-- <link rel="stylesheet" type="text/css" href="https://npmcdn.com/flatpickr/dist/themes/airbnb.css"> -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.9/dist/css/autoComplete.02.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .activeBtnFinalizado {
        color: #ffffff !important;
        /* font-weight: bold !important; */
        background-color: #45cb85 !important; /* Success */
    }
    .check-tamano {
        width: 20px;
        height: 20px;
    }
    .custom-icon .accordion-icon::after {
        background-image: none !important;
        font-family: "Material Design Icons";
        content: "\f0142";  /* El código del icono */
        font-size: 1.1rem;
        vertical-align: middle;  /* Asegura la alineación vertical del icono */
        line-height: 1;  /* Ajuste de la altura de la línea para alinear correctamente */
        position: absolute;  /* Necesario para posicionar el icono dentro del contenedor del botón */
        left: 1.25rem;  /* Ubicación horizontal del icono */
        top: 30px !important;  /* Coloca el icono en el centro vertical del contenedor */
        transform: translateY(-50%);  /* Ajuste para asegurar que el icono esté perfectamente centrado */
        pointer-events: none;  /* Evita que el pseudo-elemento interfiera con la interacción */
        transition: top 0.2s ease-in-out;  /* Añade una transición suave en el cambio de posición */
    }
    .lefticon-accordion .accordion-button:not(.collapsed):after {
        top: 24px !important;
    }
	.lefticon-accordion .accordion-button:after {
		display: none !important;
	}
</style> 
<style>
	.vista-etiquetas .accordion-button {
		font-size: 0.82rem;
	}
	.vista-etiquetas .table > :not(caption) > * > * {
		padding: 0.45rem 0.4rem;
		white-space: nowrap;
		vertical-align: middle;
	}
	.vista-etiquetas .table thead th {
		font-size: 0.72rem;
		text-transform: uppercase;
		letter-spacing: 0.03em;
	}
	.vista-etiquetas .btn-sm {
		padding: 0.2rem 0.45rem;
		font-size: 0.75rem;
	}
	@media (max-width: 768px) {
		.vista-etiquetas .table > :not(caption) > * > * {
			white-space: normal;
		}
	}
	.accordion-button.button-radicado:not(.collapsed) {
		color: #3577f1 !important;
		background-color: #3577f11a !important;
	}
</style>
@stop @section('js') 
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.9/dist/autoComplete.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.0.2/cleave.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode/1.5.4/qrcode.min.js"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="/js/global.js?v={{ config('app.app_version') }}"></script>
<script src="/js/base_ordenes_produccion/componentes/comp-lista-adjuntos.js?v={{ config('app.app_version') }}"></script>
<script src="/js/transportadoras/componenetes/comp-modal-transportadora.js?v={{ config('app.app_version') }}"></script>
<script src="/js/vehiculos/componentes/comp-modal-vehiculos.js?v={{ config('app.app_version') }}"></script>
<script src="/js/conductores/componentes/comp-modal-conductores.js?v={{ config('app.app_version') }}"></script>
<script src="/js/control_calidad/componentes/comp-vista-etiquetas.js?v={{ config('app.app_version') }}"></script>
<script src="/js/remisiones/tools.js?v={{ config('app.app_version') }}"></script>
<script src="/js/base_ordenes_produccion/componentes/comp-novedades-ordenes.js?v={{ config('app.app_version') }}"></script>
<script src="/js/remisiones/remisiones.js?v={{ config('app.app_version') }}"></script>
@stop