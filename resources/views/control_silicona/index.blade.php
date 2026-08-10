@extends('layouts.velzon.master')
@section('title', 'Control Silicona')
@section('content_header')
    Listado Control Silicona
@stop
@section('content')
<div  id="app">
    <div id="pagina_principal">
        <div id="vista-principal-pc" v-if="!isMobile">
            <div id="barraSuperior" class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center">
						<a style="cursor: pointer" @click="Volver('pc')" v-show="btnMostrar == 'Ver'"><i class="ri ri-arrow-left-s-line fs-20"></i></a>
						<h4 class="mb-2 mt-2" style="margin-left: 15px;">
							Control Silicona
						</h4>
                    </div>
                </div>
            </div>
			<div id="listado-control-silicona">
				<div class="card mb-1">
					<div class="row">
						<div class="col-10">
							<div class="d-flex justify-content-between align-items-center">
								<ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
									<li role="presentation" class="nav-item">
										<a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('todos')"
											:class="{ 'active': estadoActivo == 'todos' }">
											<i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_siliconaold.length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="creado" data-bs-toggle="tab" href="#home1creado" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('creado')"
											:class="{ 'active': estadoActivo == 'creado' }">
											<i class="ri-add-circle-line me-1 align-bottom"></i>&nbsp;Creado &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_siliconaold.filter(item => item.estado == 1).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="en-curso" data-bs-toggle="tab" href="#home2en-proceso" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('en_proceso')"
											:class="{ 'active': estadoActivo == 'en_proceso' }">
											<i class="ri-time-line me-1 align-bottom"></i>&nbsp;En Proceso &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_siliconaold.filter(item => item.estado == 2).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="finalizado" data-bs-toggle="tab" href="#home3finalizado" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('finalizado')"
											:class="{ 'active': estadoActivo == 'finalizado' }">
											<i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Finalizado &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_siliconaold.filter(item => item.estado == 3).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="devolucion" data-bs-toggle="tab" href="#home3devolucion" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('devolucion')"
											:class="{ 'active': estadoActivo == 'devolucion' }">
											<i class="ri-repeat-fill me-1 align-bottom"></i>&nbsp;Devolución &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="control_siliconaold.filter(item => item.estado == 4).length"></span>
										</a>
									</li>
									<li role="presentation" class="nav-item">
										<a id="novedades-pendientes" data-bs-toggle="tab" href="#homenovedades" role="tab" aria-selected="false" tabindex="-1"
											class="nav-link All py-3"
											@click="CambiarNav('novedades_pendientes')"
											:class="{ 'active': estadoActivo == 'novedades_pendientes' }">
											<i class="ri-chat-3-line me-1 align-bottom"></i>&nbsp;Novedades &nbsp;
											<span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
													v-text="radicadosConNovedadesPendientes"></span>
										</a>
									</li>
								</ul>
							</div>
						</div>
						<div class="col-2 d-flex align-items-center justify-content-end pe-4">
							<button type="button"
								class="btn btn-soft-success btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-success-subtle shadow-sm me-1"
								@click="AbrirOffCanvasAdjuntos(null , true)" data-bs-toggle="tooltip"
								data-bs-placement="top" title="Buscar Plano"><i
									class="ri-file-search-line fs-17"></i><span class="fw-medium">Planos</span></button>
							<button type="button"
								class="btn btn-soft-primary btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-primary-subtle shadow-sm"
								@click="MostrarFiltros()" data-bs-toggle="tooltip" data-bs-placement="top"
								title="Mostrar Filtros"><i class="ri-filter-3-line fs-17"></i><span class="fw-medium">Filtros</span></button>
						</div>
					</div>
				</div>
				<div class="card mb-1 p-3" id="filtros" v-show="mostrarFiltros">
					<div class="row">
						<div class="col">
							<label class="label-control">Consecutivo</label>
							<input type="number" id="txt_consecutivo_filtro" class="form-control" placeholder="Código consecutivo" @keyup.enter="FiltrarOrdenesSilicona()">
						</div>
						<div class="col">
							<label class="label-control">Cod radicado</label>
							<input type="number" id="txt_cod_rad_filtro" class="form-control" placeholder="Código radicado" @keyup.enter="FiltrarOrdenesSilicona()">
						</div>
						<div class="col">
							<label class="label-control">Obra</label>
							<div class="d-flex">
								<select id="sel_obra" class="form-control select2Filtro" @keyup.enter="FiltrarOrdenesSilicona()" >
									<option  value="todos">Todos</option>
									<option :value="item.id_obra" v-for="item in obras" v-text="item.nombre_obra"></option>
								</select>
								<button type="button" class="btn btn-primary mx-3" @click="FiltrarOrdenesSilicona()">
									<i class=" ri-search-line me-1 align-bottom"></i>
								</button>
							</div>
						</div>
					</div>
				</div>
				<div class="card">
					<div class="card-body px-1 pt-0">
						<div id="tabla-control-silicona">
							<div class="row border-bottom mx-1 px-0 ">
								<div class="col-2 mt-2 pb-2 pt-2" style="left: 0">
									<div class="row">
										<div class="col-2 d-flex align-items-center justify-content-center px-0">
											<div class="form-check mt-0">
												<input class="form-check-input check-tamano" type="checkbox">
											</div>
										</div>
										<div class="col-10 d-flex align-items-center">
											<h6 class="mb-0">Consecutivo</h6>
										</div>
									</div>
								</div>
								<div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Fecha Creación</h6>
								</div>
								<div class="col-5 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0" >Radicado</h6>
								</div>
								<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
									<h6 class="mb-0">Estado</h6>
								</div>
								<div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
									<h6 class="mb-0 ">Adjuntos</h6>
								</div>
							</div>
							<div class="row border-bottom card-radicado mx-1 px-0" v-for="(item, index) in control_silicona" style="cursor: pointer;" >
								<div class="col-2 sticky-column py-2" @click="MostrarControlSilicona(item.id,'pc')">
									<div class="row">
										<div class="col-2 px-0 d-flex align-items-center justify-content-center">
											<div class="form-check mt-0">
												<input class="form-check-input check-tamano" type="checkbox" >
											</div>
										</div>
										<div class="col-10 align-items-center" style="cursor: pointer;">
											<h5 class="fs-13 text-truncate my-2 text-info" v-text="item.consecutivo"></h5>
										</div>
									</div>
								</div>
								<div class="col-3 align-items-center py-2" @click="MostrarControlSilicona(item.id,'pc')">
									<p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="convertirFechaMostrar(item.fecha)" style="cursor:pointer;"></p>
								</div>
								<div class="col-5 align-items-center py-2" style="cursor:pointer;" @click="MostrarControlSilicona(item.id,'pc')">
									<div class="d-flex flex-grow-1 overflow-hidden">
										<div>
											<h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.consecutivo_radicado">-- consecutivo radicado --</h5>
											<p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra" >-- nombre obra --</p>
										</div>
									</div>
								</div>
								<div class="col-1 align-items-center py-2" @click="MostrarControlSilicona(item.id,'pc')">
									<span class="badge bg-soft-info my-2  text-info" v-show="item.estado == 1">Creado</span>
									<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 2">En Proceso</span>
									<span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 3">Finalizado</span>
									<span class="badge bg-soft-danger my-2 text-danger" v-show="item.estado == 4">Devolución</span>
								</div>
								<div class="col-1 py-2 text-center" style="vertical-align: middle;">
									<button @click="AbrirOffCanvasAdjuntos(item, false)" type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none" data-bs-toggle="tooltip" data-bs-placement="top" title="Ver Adjuntos">
										<i class="ri-archive-line fs-18"></i>
										<span class="position-absolute topbar-badge cartitem-badge fs-10 translate-middle badge rounded-pill bg-danger" v-text="item.adjuntos?.length || 0"></span>
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="listado-control-silicona-lines"style="display:none;">
				<div class="card mb-1" style="position: sticky; top: 0; z-index: 11;">
					<div class="card-body">
						<div class="row">
							<div class=" col-2 align-content-center" >
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0" >Consecutivo No:</h6>
									</div>
									<div class="col-12">
										<h5 class="fs-13 text-truncate mb-2 text-info" v-text="registro.consecutivo"></h5>
									</div>
								</div>
							</div>
							<div class="align-content-center" :class="(countSeleccionados > 0 && mostrarBtnAsignarResponsable && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin')) ? 'col-2' : 'col-3'">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Fecha Creación:</h6>
									</div>
									<div class="col-12">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="convertirFechaMostrar(registro.fecha)"></p>
									</div>
								</div>
							</div>
							<div class="align-content-center" :class="(countSeleccionados > 0 && mostrarBtnAsignarResponsable && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin')) ? 'col-2' : 'col-3'">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Radicado:</h6>
									</div>
									<div class="col-12">
										<h5 class="fs-13 text-truncate mb-2 text-info" v-text="registro.consecutivo_radicado"></h5>
									</div>
								</div>
							</div>
							<div class="col-3 align-content-center" :class="(countSeleccionados > 0 && mostrarBtnAsignarResponsable && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin')) ? 'col-3' : 'col-4'">
								<div class="row">
									<div class="col-12">
										<h6 class="mb-0">Obra:</h6>
									</div>
									<div class="col-12">
										<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="registro.nombre_obra"></p>
									</div>
								</div>
							</div>
							<div class="col-3 align-content-center text-end" v-if="countSeleccionados > 0 && mostrarBtnAsignarResponsable && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin')">
								<button type="button" class="btn btn-secondary btn-label waves-effect right waves-light" v-show="countSeleccionados > 0 && mostrarBtnAsignarResponsable && (tipoUser == 'troquelador' || tipoUser == 'admin')" @click="AbrirModalAsignarResponsables()">
									<span class="badge bg-danger me-2">@{{countSeleccionados}}</span>
									<i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>
									Asignar Responsable/s
								</button>
							</div>
						</div>
					</div>
				</div>
				<div class="card">
					<div class="card-header border-bottom-dashed" style="position: sticky; top: 0; z-index: 10;">
						<div class="d-flex align-items-center">
							<h3 class="card-title mb-0 flex-grow-1" >Ordenes Producción</h3>
                        </div>
					</div>
					<div class="card-body px-1 py-0">
						<div class="row">
							<div class="col-12 my-2">
								<div class="search-box">
									<input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar" @keyup="Buscar()">
									<i class="ri-search-line search-icon"></i>
								</div>
							</div>
						</div>
						<div class="row border-bottom mx-1 px-0 " style="position: sticky; top: 0; z-index: 9;">
							<div class="col-2 mt-2 pb-2 pt-2" style="left: 0">
								<div class="row">
									<div class="col-1 px-0 d-flex align-items-center justify-content-center">
										<div class="form-check mt-0">
											<input class="form-check-input check-tamano" type="checkbox" v-model="todos_seleccionados" @change="SeleccionarTodos()">
										</div>
									</div>
									<div class="col-7 d-flex align-items-center">
										<h6 class="mb-0">Código Orden</h6>
									</div>
									<div class="col-4 d-flex align-items-center justify-content-center px-1">
										<h6 class="mb-0">Est.</h6>
									</div>
								</div>
							</div>
							<div class="col-3">
								<div class="row">
									<div class="col-5 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
										<h6 class="mb-0">Sistema</h6>
									</div>
									<div class="col-4 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
										<h6 class="mb-0">Fecha</h6>
									</div>
									<div class="col-3 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
										<h6 class="mb-0">Cantidad</h6>
									</div>
								</div>
							</div>
							<div class="col-4 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
								<h6 class="mb-0">Responsable/s</h6>
							</div>
                            <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                <h6 class="mb-0">Estado</h6>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                <h6 class="mb-0">Acciones</h6>
                            </div>
                        </div>
						<div class="max-height-class">
							<div class="row border-bottom  d-flex align-items-center card-radicado mx-1 px-0" v-for="(item, index) in ordenes_produccion_radicados">
								<div class="col-2 py-2">
									<div class="row">
										<div class="col-1 px-0 d-flex align-items-center justify-content-center">
											<div class="form-check mt-0" v-show="item.ensamble_disponible && item.actividad != 0 && item.estado_silicona != 2  && item.origen == 2 && item.estado_silicona != 3">
												<input class="form-check-input check-tamano" type="checkbox" v-model="item.seleccionado" @change="SeleccionarOrden(item)">
											</div>
										</div>
										<div class="col-7">
											<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.orden_produccion" ></p>
										</div>
										<div class="col-4 d-flex align-items-center justify-content-center px-1">
											<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="completarConCeros(item.numero_estructura)" ></p>
										</div>
									</div>
								</div>
								<div class="col-3">
									<div class="row align-items-center">
										<div class="col-5 py-2 text-center">
											<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.sistema_produccion"></p>
										</div>
										<div class="col-4 py-2 text-center">
											<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="convertirFechaMostrar(item.created_at)"></p>
										</div>
										<div class="col-3 py-2 text-center">
											<p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.cantidad_estructuras"></p>
											{{-- Piezas que ensamble entregó. Se muestra mientras la orden siga en
												 proceso, aunque ya hayan llegado todas: la orden sigue pendiente --}}
											<small class="d-block text-info fs-11" v-if="item.ensamble_disponible && item.estado_silicona != 2 && !item.proceso_completo"
												:title="'Ensamble entregó ' + item.total_ensamblado + ' de ' + item.total_piezas_ensamble + ' piezas'">@{{ item.total_ensamblado }} PZA enviadas</small>
												{{-- Lo que silicona lleva trabajado de lo recibido, para no volver a
												     trabajar una tanda ya hecha --}}
												<small class="d-block text-success fs-11" v-if="item.piezas_procesadas > 0 && item.estado_silicona != 2 && !item.proceso_completo"
													:title="'Silicona finalizó ' + item.piezas_procesadas + ' de las ' + item.piezas_recibidas + ' piezas recibidas'">@{{ item.piezas_procesadas }}/@{{ item.piezas_recibidas }} finalizadas</small>
										</div>
									</div>
								</div>
								<div class="col-4 py-2">
									<div v-if="mostrarSelectResponsableSilicona(item)">
										<select class="form-control select2"  :id="'sel_responsables_silicona'+item.id" multiple="multiple">
											<option :value="operario.id" v-for="operario in operariosSilicona" v-text="operario.name"></option>
										</select>
									</div>
									<p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center" v-if="!mostrarSelectResponsableSilicona(item)" v-text="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR'" ></p>
								</div>
								<div class="col-1 text-center py-2">
									<span class="badge bg-soft-warning text-warning" v-show="(!item.estado_silicona || item.estado_silicona == 0 || item.estado_silicona == 1)  && item.actividad != 0 && item.ensamble_disponible && item.origen == 2">Pendiente</span>
									<span class="badge bg-soft-success text-success" v-show="item.estado_silicona == 2 && item.actividad != 0">Finalizado</span>
									<span class="badge bg-soft-dark text-dark" v-show="item.actividad != 0 && item.proceso_pendiente && item.proceso_pendiente != 'silicona' && item.estado_silicona != 2 && !(item.proceso_pendiente == 'ensamble' && item.ensamble_disponible)">Pendiente @{{ item.proceso_pendiente_nombre }}</span>
									<span class="badge bg-soft-dark text-dark" v-show="item.actividad != 0 && item.origen != 2">En Calidad</span>
									<span class="badge bg-soft-danger text-danger" v-show="item.actividad == 0">Anulado</span>
									<span class="badge bg-soft-danger text-danger" v-show="item.estado_silicona == 3">Devolución</span>
								</div>
								<div class="col-2 py-2 text-center">
									<button class="btn btn-soft-secondary btn-sm mt-0" @click="AbrirOffCanvasSilicona(item,'devolucion')" v-show="item.estado_silicona == 3 && item.responsables && item.responsables.length > 0 && !item.nuevoResponsable" data-bs-toggle="tooltip" data-bs-placement="top" title="Gestionar">
										<i class="ri-check-fill fs-15"></i>
									</button>
									<button class="btn btn-soft-danger btn-sm mt-0" @click="AbrirOffCanvasSilicona(item,'parcial')" v-show="item.estado_silicona == 1 && item.responsables.length > 0 && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin')  && item.actividad != 0 && item.ensamble_disponible && item.piezas_pendientes > 0 && !item.nuevoResponsable" data-bs-toggle="tooltip" data-bs-placement="top" title="Parcial">
										<i class="ri-close-fill fs-15"></i>
									</button>
									<button class="btn btn-soft-success btn-sm mt-0" @click="AbrirOffCanvasSilicona(item,'finalizar')" v-show="item.estado_silicona == 1 && item.responsables.length > 0 && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin')  && item.actividad != 0 && item.ensamble_disponible && item.piezas_pendientes > 0 && !item.nuevoResponsable" data-bs-toggle="tooltip" data-bs-placement="top" title="Finalizar">
										<i class="ri-check-fill fs-15"></i>
									</button>
									<button class="btn btn-soft-success btn-sm mt-0" v-show="(!item.estado_silicona || item.nuevoResponsable) && item.responsables.length > 0 && item.ensamble_disponible && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin') && item.actividad != 0" @click="AsignarResponsableSilicona(item)" data-bs-toggle="tooltip" data-bs-placement="top" title="Asignar Responsable/s">
										Asignar Responsable/s
									</button>
									<button class="btn btn-soft-dark btn-sm mt-0"  @click="AbrirOffCanvasSilicona(item,'ver')" v-show="item.ensamble_disponible && item.actividad != 0 && (item.estado_silicona == 2 || (item.piezas_procesadas > 0 && item.piezas_pendientes <= 0))" data-bs-toggle="tooltip" data-bs-placement="top" title="Ver">
										<i class="ri-eye-line fs-15"></i>
									</button>
									<button type="button" :class="['btn btn-sm mt-0 position-relative', CantidadNovedadesPendientesSilicona(item) > 0 ? 'btn-info' : 'btn-soft-info']" @click="AbrirOffcanvasNovedadesSilicona(item)" data-bs-toggle="tooltip" data-bs-placement="top" title="Novedades">
										<i class="ri-chat-3-line fs-15"></i>
										<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" v-show="CantidadNovedadesPendientesSilicona(item) > 0" v-text="CantidadNovedadesPendientesSilicona(item)"></span>
									</button>
								</div>
							</div>
						</div>
					</div>

					<div class="card-footer">
						<div class="align-items-center justify-content-between row text-center text-sm-start">
							<div class="col-sm d-flex">
								<div class="text-muted">
									Mostrando <span class="fw-semibold" v-text="ordenes_produccion_radicados?.length || 0"></span> Resultados
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
        </div>
		<div id="vista-principal-movil" v-if="isMobile">
			<div id="listado-control-silicona-movil">
				<div class="row" style="position: sticky; top: 0; z-index: 11;">
					<div class="col-12 px-1">
						<div class="card mb-1" id="card-movil">
							<div class="card-body">
								<div class="row align-items-center">
									<div class="col-12">
										<div class="d-flex flex-wrap align-items-center">
											<!-- Botones -->
											<!-- <button type="button" @click="CambiarNav('todos')"
												:class="['btn btn-sm rounded-pill btn-light waves-effect py-2 mb-2 me-1', { activeBtnFinalizado: estadoActivo == 'todos' }]">
												Todos
											</button> -->
											<button type="button" @click="CambiarNav('creado')"
												:class="['btn btn-sm rounded-pill btn-light waves-effect mb-2 me-1', { activeBtnFinalizado: estadoActivo == 'creado' }]">
												Creado
												<span class="badge bg-danger ms-1 rounded-pill my-1" v-text="control_siliconaold.filter((item) => item.estado == 1).length"></span>
											</button>
											<button type="button" @click="CambiarNav('en_proceso')"
												:class="['btn btn-sm rounded-pill btn-light waves-effect mb-2 me-1', { activeBtnFinalizado: estadoActivo == 'en_proceso' }]">
												En Proceso
												<span class="badge bg-danger ms-1 rounded-pill my-1" v-text="control_siliconaold.filter((item) => item.estado == 2).length"></span>
											</button>
											<button type="button" @click="CambiarNav('finalizado')"
												:class="['btn btn-sm rounded-pill btn-light waves-effect py-2 mb-2 me-1', { activeBtnFinalizado: estadoActivo == 'finalizado' }]">
												Finalizado
											</button>
											<button type="button" @click="CambiarNav('devolucion')"
												:class="['btn btn-sm rounded-pill btn-light waves-effect mb-2', { activeBtnFinalizado: estadoActivo == 'devolucion' }]">
												Devolución
												<span class="badge bg-danger ms-1 rounded-pill my-1" v-text="control_siliconaold.filter((item) => item.estado == 4).length"></span>
											</button>
											<button type="button" @click="CambiarNav('novedades_pendientes')"
												:class="['btn btn-sm rounded-pill btn-light waves-effect mb-2 me-1', { activeBtnFinalizado: estadoActivo == 'novedades_pendientes' }]">
												Novedades
												<span class="badge bg-danger ms-1 rounded-pill my-1" v-text="radicadosConNovedadesPendientes"></span>
											</button>
											<!-- Botón de filtro con text-nowrap para que no se baje -->
											<div class="ms-auto text-nowrap mb-2">
												<button type="button"
													class="btn btn-soft-success btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-success-subtle shadow-sm me-1"
                                                @click="AbrirOffCanvasAdjuntos(null , true)" data-bs-toggle="tooltip"
                                                data-bs-placement="top" title="Buscar Plano"><i
                                                    class="ri-file-search-line fs-17"></i><span class="fw-medium">Planos</span></button>
												<button type="button"
													class="btn btn-soft-primary btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-primary-subtle shadow-sm"
													@click="MostrarFiltros()" data-bs-toggle="tooltip" data-bs-placement="top"
													title="Mostrar Filtros">
													<i class="ri-filter-3-line fs-17"></i><span class="fw-medium">Filtros</span>
												</button>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="card mb-1 p-3" id="filtros" v-show="mostrarFiltros">
							<div class="row">
								<div class="col-12 col-md-6 mb-3">
									<label class="label-control">Consecutivo</label>
									<input type="number" id="txt_consecutivo_filtro" class="form-control" placeholder="Código consecutivo" @keyup.enter="FiltrarOrdenesSilicona()">
								</div>
								<div class="col-12 col-md-6 mb-3">
									<label class="label-control">Cod radicado</label>
									<input type="number" id="txt_cod_rad_filtro" class="form-control" placeholder="Código radicado" @keyup.enter="FiltrarOrdenesSilicona()">
								</div>
								<div class="col-12 col-md-6">
									<div class="row">
										<div class="col-9 pe-0">
											<label class="label-control">Obra</label>
											<select id="sel_obra" class="form-control select2Filtro" @keyup.enter="FiltrarOrdenesSilicona()" >
												<option  value="todos">Todos</option>
												<option :value="item.id_obra" v-for="item in obras" v-text="item.nombre_obra"></option>
											</select>
										</div>
										<div class="col-3 pe-0 mt-auto">
											<button type="button" class="btn btn-primary " @click="FiltrarOrdenesSilicona()">
												<i class="ri-search-line fs-14 align-bottom"></i>
											</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-12 px-1">
						<div class="card" id="card-agrupado-movil">
							<div class="card-body px-1 pt-0">
								<div id="tabla-ordenes-produccion" style="white-space: nowrap;">
									<div class="row border-bottom mx-0 px-0" style="position: sticky; top: 0; z-index: 10;">
										<div class="col-4 mt-2 pt-2 px-2">
											<h6>Radicado</h6>
										</div>
										<div class="col-3 mt-2 pt-2 text-center">
											<h6>Fecha</h6>
										</div>
										<div class="col-3 mt-2 pb-2 pt-2 text-center">
											<h6>Estado</h6>
										</div>
										<div class="col-2 mt-2 pb-2 pt-2 text-center px-1">
											<h6>Adjuntos</h6>
										</div>
									</div>
									<div style="max-height: 78vh; overflow-y: auto;">
										<div class="row border-bottom card-radicado mx-0 px-0" v-for="item in control_silicona" style="cursor: pointer;">
											<div class="col-4 py-2 px-2"  @click="MostrarControlSilicona(item.id,'movil')">
												<div class="d-flex flex-grow-1 overflow-hidden">
													<div>
														<h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.consecutivo_radicado">-- consecutivo radicado --</h5>
														<p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra" >-- nombre obra --</p>
													</div>
												</div>
											</div>
											<div class="col-3 align-items-center text-center py-2  px-0"  @click="MostrarControlSilicona(item.id,'movil')">
												<p class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="convertirFechaMostrar(item.fecha)" ></p>
											</div>
											<div class="col-3 align-items-center text-center py-2  px-0"  @click="MostrarControlSilicona(item.id,'movil')">
												<span class="badge bg-soft-info my-2 text-info" v-show="item.estado == 1">Creado</span>
												<span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 2">En Proceso</span>
												<span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 3">Finalizado</span>
											</div>
											<div class="col-2 align-items-center text-center py-2  px-0">
												<button @click="AbrirOffCanvasAdjuntos(item, false)" type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none" data-bs-toggle="tooltip" data-bs-placement="top" title="Ver Adjuntos">
													<i class="ri-archive-line fs-18"></i>
													<span class="position-absolute topbar-badge cartitem-badge fs-10 translate-middle badge rounded-pill bg-danger" v-text="item.adjuntos?.length || 0"></span>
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
			<div id="listado-control-silicona-lines" style="display:none;">
				<div class="row" style="position: sticky; top: 0; z-index: 11;">
					<div class="col-12 px-1">
						<div class="card mb-1">
							<div class="card-header p-1">
								<a style="cursor: pointer; position: absolute; left: 10px; top: 50%; transform: translateY(-50%);" class="d-flex align-items-center text-muted fs-14" @click="Volver('movil')">
									<i class="ri ri-arrow-left-s-line fs-20"></i>
									<span class="ms-1">Volver</span>
								</a>
								<h5 class="text-center my-2">Control Silicona</h5>
							</div>
						</div>
					</div>
				</div>
				<div class="row" v-if="countSeleccionados > 0 && mostrarBtnAsignarResponsable && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin')" style="position: sticky; top: 0; z-index: 10;">
					<div class="col-12 px-1 mt-2">
						<div class="card mb-1">
							<div class="card-header p-2 d-flex justify-content-end align-items-center gap-2">
								<div>
									<button type="button" class="btn btn-secondary btn-label waves-effect right waves-light d-flex align-items-center"  v-show="countSeleccionados > 0 && mostrarBtnAsignarResponsable && (tipoUser == 'troquelador' || tipoUser == 'admin')" @click="AbrirModalAsignarResponsables()">
										<span class="badge bg-danger me-2">@{{countSeleccionados}}</span>
										<i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>
										Asignar Responsable/s
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="row"  >
					<div class="col-12 px-1">
						<div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box " :class="getClasRadicado()" id="accordionBordered">
							<div class="accordion-item shadow mt-2 mx-0">
								<h2 class="accordion-header" id="accordionborderedExample2" style="position: sticky; top: 0; z-index: 9;">
									<button class="accordion-button" type="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="accor_borderedExamplecollapse2">
										<div>
											Radicado: @{{registro.consecutivo_radicado}} <br>
											@{{ registro.nombre_obra }}
										</div>
										<div class="form-check mt-0 ms-auto">
											<input class="form-check-input input-check check-tamano" @change="SeleccionarTodos()" v-model="todos_seleccionados" type="checkbox">
										</div>
									</button>
								</h2>
								<div class="py-2 border-bottom">
									<div class="search-box mx-3">
										<input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar" @keyup="Buscar()">
										<i class="ri-search-line search-icon"></i>
									</div>
								</div>
								<div  class="accordion-collapse collapse show " aria-labelledby="accordionborderedExample2" data-bs-parent="#accordionBordered" style="max-height: 78vh; overflow-y: auto;">
									<div class="accordion-body" >
										<div v-for="(item, index) in ordenes_produccion_radicados"  :key="index">
											<div class="mb-3">
												<div class="d-flex justify-content-between align-items-center">
													<div>
														<h6 class="text-muted">Código Orden:  <span class="text-dark">@{{item.orden_produccion}}</span></h6>
													</div>
													<div class="form-check mt-0" v-show="item.ensamble_disponible && item.actividad != 0 && item.estado_silicona != 2  && item.origen == 2 && item.estado_silicona != 3">
														<input class="form-check-input input-check check-tamano"  v-model="item.seleccionado" type="checkbox" @change="SeleccionarOrden(item)" type="checkbox">
													</div>
												</div>
												<div class="row">
													<div class="col-6">
														<h6 class="text-muted">Estructura:  <span class="text-dark">@{{completarConCeros(item.numero_estructura)}}</span></h6>
													</div>
													<div class="col-6">
														<h6 class="text-muted">Cantidad:  <span class="text-dark">@{{item.cantidad_estructuras}}</span></h6>
													</div>
												</div>
												{{-- Los contadores van en su propia fila, uno por columna, para no
													 empujar el alto de la celda de Cantidad --}}
												<div class="row" v-if="item.ensamble_disponible && item.estado_silicona != 2 && !item.proceso_completo">
													<div class="col-6 mb-2">
														{{-- Piezas que ensamble entregó, mientras la orden siga en proceso --}}
														<h6 class="text-info fs-12 mb-0" v-if="item.ensamble_disponible && item.estado_silicona != 2 && !item.proceso_completo">@{{ item.total_ensamblado }} PZA enviadas</h6>
													</div>
													<div class="col-6 mb-2">
														{{-- Lo que silicona lleva trabajado de lo recibido --}}
														<h6 class="text-success fs-12 mb-0" v-if="item.piezas_procesadas > 0 && item.estado_silicona != 2 && !item.proceso_completo">@{{ item.piezas_procesadas }}/@{{ item.piezas_recibidas }} finalizadas</h6>
													</div>
												</div>
												<span v-show="item.actividad != 0">
													<div class="row">
														{{-- <div class="col-6">
															<h6 class="text-muted">Liquidación: <span class="text-dark" v-text="'$'+FormatearNumeroMostrar(item.valor_liquidacion_ensamble)"></span></h6>
														</div> --}}
														<div class="col-6">
															<h6 class="text-muted">Sistema: <span class="text-dark">@{{item.sistema_produccion}}</span></h6>
														</div>
													</div>
													<h6 class="text-muted">Responsable/s:</h6>
													<div class="mt-1 mb-2">
														<div v-if="mostrarSelectResponsableSilicona(item)">
															<select class="form-control select2"  :id="'sel_responsables_silicona'+item.id" multiple="multiple">
																<option :value="operario.id" v-for="operario in operariosSilicona" v-text="operario.name"></option>
															</select>
														</div>
														<h6 class="text-muted" v-if="!mostrarSelectResponsableSilicona(item)" ><span class="text-dark" v-text="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR'"></span></h6>
													</div>
												</span>
												<div class="d-flex align-items-center">
													<h6 class="text-muted">Estado:</h6> <span class="badge bg-soft-warning text-warning ms-2 mb-2" v-show="(!item.estado_silicona || item.estado_silicona == 0 || item.estado_silicona == 1)  && item.actividad != 0 && item.ensamble_disponible && item.origen == 2">Pendiente</span>
													<span class="badge bg-soft-success text-success ms-2 mb-2" v-show="item.estado_silicona == 2 && item.actividad != 0">Finalizado</span>
													<span class="badge bg-soft-dark text-dark ms-2 mb-2" v-show="item.actividad != 0 && item.proceso_pendiente && item.proceso_pendiente != 'silicona' && item.estado_silicona != 2 && !(item.proceso_pendiente == 'ensamble' && item.ensamble_disponible)">Pendiente @{{ item.proceso_pendiente_nombre }}</span>
													<span class="badge bg-soft-dark text-dark ms-2 mb-2" v-show="item.actividad != 0 && item.origen != 2">En Calidad</span>
													<span class="badge bg-soft-danger text-danger ms-2 mb-2" v-show="item.actividad == 0">Anulado</span>
													<span class="badge bg-soft-danger text-danger ms-2 mb-2" v-show="item.estado_silicona == 3">Devolución</span>
												</div>
											</div>
											<div class="row" style="margin-left: 0px;">
												<div class="col-12" v-show="item.estado_silicona == 3 && item.responsables && item.responsables.length > 0 && !item.nuevoResponsable">
													<button class="btn btn-soft-secondary btn-sm mt-0 w-100" @click="AbrirOffCanvasSilicona(item,'devolucion')" data-bs-toggle="tooltip" data-bs-placement="top" title="Gestionar">
														<i class="ri-check-fill fs-18"></i>
													</button>
												</div>
												<div class="col-12" v-show="(!item.estado_silicona || item.nuevoResponsable) && item.responsables.length > 0 && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin') && item.actividad != 0">
													<button class="btn btn-soft-success btn-sm fs-15 mt-0 w-100" @click="AsignarResponsableSilicona(item)" data-bs-toggle="tooltip" data-bs-placement="top" title="Asignar Responsable/s">
														Asignar Responsable/s
													</button>
												</div>
												<div class="col-12" v-show="item.ensamble_disponible && item.actividad != 0 && (item.estado_silicona == 2 || (item.piezas_procesadas > 0 && item.piezas_pendientes <= 0))">
													<button class="btn btn-soft-dark btn-sm mt-0 w-100" @click="AbrirOffCanvasSilicona(item,'ver')" data-bs-toggle="tooltip" data-bs-placement="top" title="Ver">
														<i class="ri-eye-line fs-18"></i>
													</button>
												</div>
												<div class="col-6" v-show="item.estado_silicona == 1 && item.responsables.length > 0 && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin')  && item.actividad != 0 && item.ensamble_disponible && item.piezas_pendientes > 0 && !item.nuevoResponsable">
													<button class="btn btn-soft-danger btn-sm mt-0 w-100" @click="AbrirOffCanvasSilicona(item,'parcial')"  data-bs-toggle="tooltip" data-bs-placement="top" title="Parcial">
														<i class="ri-close-fill fs-18"></i>
													</button>
												</div>
												<div class="col-6" v-show="item.estado_silicona == 1 && item.responsables.length > 0 && (tipoUser == 'supervisor_silicona'|| tipoUser == 'supervisor_ensamble' || tipoUser == 'silicona' || tipoUser == 'admin')  && item.actividad != 0 && item.ensamble_disponible && item.piezas_pendientes > 0 && !item.nuevoResponsable">
													<button class="btn btn-soft-success btn-sm mt-0 w-100" @click="AbrirOffCanvasSilicona(item,'finalizar')"  data-bs-toggle="tooltip" data-bs-placement="top" title="Finalizar">
														<i class="ri-check-fill fs-18"></i>
													</button>
												</div>
												<div class="col-12 mt-1">
													<button type="button" :class="['btn btn-sm mt-0 w-100', CantidadNovedadesPendientesSilicona(item) > 0 ? 'btn-info' : 'btn-soft-info']" @click="AbrirOffcanvasNovedadesSilicona(item)">
														<i class="ri-chat-3-line fs-18 me-1 align-middle"></i> Novedades
														<span class="badge rounded-pill bg-danger ms-1" v-show="CantidadNovedadesPendientesSilicona(item) > 0" v-text="CantidadNovedadesPendientesSilicona(item)"></span>
													</button>
												</div>
											</div>
											<hr>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div  class="modal fade" id="modalAsignarResponsable" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">Ordenes Producción</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-2">
						<div class="row">
							<div class="col-12 mb-3 px-3">
								<h6>Seleccionar Responsable/s</h6>
								<select class="form-control select2" multiple="multiple" id="sel_asignar_responsables">
									<option :value="operario.id" v-for="operario in operariosSilicona" v-text="operario.name"></option>
								</select>
							</div>
						</div>
						<div class="row border-bottom mx-1 px-0 ">
							<div class="col-4 mt-2 pb-2 pt-2" style="left: 0">
								<h6 class="mb-0">Código Orden</h6>
							</div>
                            <div class="col-8 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                <h6 class="mb-0">Responsable/s</h6>
                            </div>
                        </div>
						<div style="max-height: 400px; overflow-y: auto;">
							<div class="row border-bottom  d-flex align-items-center card-radicado mx-1 px-0" v-for="(item, index) in ordenes_produccion_radicados_seleccionadas">
								<div class="col-4 py-2">
									<p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="item.orden_produccion" ></p>
								</div>
								<div class="col-8 py-2 text-center">
									<p class=" text-truncate fs-12  mb-0 text-uppercase px-0" :class="item.nombres_responsables ? 'text-secondary' : 'text-muted'" v-text="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR'" ></p>
								</div>
							</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-success btn-sm" @click="AsignarResponsableMultiple">Asignar</button>
                    </div>
                </div>
            </div>
        </div>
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
				<div class="row" v-if="buscarAdjuntos">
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
		<div class="modal fade" id="iframeModal" tabindex="-1" role="dialog" aria-labelledby="iframeModalTitle" aria-hidden="true" style="width: 100% !important; ">
            <div class="modal-dialog modal-fullscreen" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="iframeModalTitle">Detalles del documento</h5>
                        <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <iframe id="frame_vale" src="" frameborder="0" style="width:100% !important;height: 100% !important;"></iframe>
                    </div>
                </div>
            </div>
        </div>
		<div tabindex="-1" id="canvasControlSilicona" aria-labelledby="offcanvasRightLabel" class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
			<div class="offcanvas-header bg-light">
				<div class="d-flex w-100 d-flex align-items-center justify-content-start">
					<h5 id="offcanvasRightLabel" class="m-0" v-text="'Código Orden - ' + registroOrden.orden_produccion"></h5>
				</div>
				<button type="button" data-bs-dismiss="offcanvas" aria-label="Close" class="btn-close text-reset"></button>
			</div>
			<div class="offcanvas-body px-3">
				<comp-control-silicona
				v-if="mostrarComponente"
				:orden = "registroOrden"
				:tipo = "tipo"
				>
				</comp-control-silicona>
				<comp-motivos-devolucion v-show="tipo == 'devolucion'"
					:motivos="registroOrden.formulario_calidad"
					:piezas="registroOrden.piezas_devolucion"></comp-motivos-devolucion>
			</div>
			<div class="offcanvas-footer border-top"  v-show="tipo == 'devolucion' && registroOrden.estado_silicona == 3">
				<div class=" p-2">
					{{-- El responsable se asigna desde el listado (select existente) antes de
						 poder reenviar. Aquí solo se reenvía cuando ya hay responsable. --}}
					<p class="text-muted fs-12 mb-2" v-if="!(registroOrden.responsables && registroOrden.responsables.length > 0)">
						<i class="ri-information-line me-1 align-middle"></i>
						Debe asignar un responsable en el listado antes de reenviar la devolución.
					</p>
					<button class="btn btn-success w-100" @click="ReenviarDevoluviones()"
						:disabled="!(registroOrden.responsables && registroOrden.responsables.length > 0)">Reenviar Devolución</button>
				</div>
			</div>
		</div>
		<div tabindex="-1" id="canvasNovedadesSilicona" aria-labelledby="offcanvasNovedadesLabel" class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
			<div class="offcanvas-header bg-light">
				<div class="d-flex w-100 align-items-center justify-content-start">
					<h5 id="offcanvasNovedadesLabel" class="m-0" v-text="'Novedades - ' + novedadOrden.orden_produccion"></h5>
				</div>
				<button type="button" data-bs-dismiss="offcanvas" aria-label="Close" class="btn-close text-reset"></button>
			</div>
			<comp-novedades-ordenes
				v-if="mostrarComponenteNovedades"
				:id-orden-produccion="novedadOrden.id"
				:proceso="'4'"
				@actualizar-pendientes="ActualizarNovedadesPendientesSilicona"
			></comp-novedades-ordenes>
		</div>
	</div>
</div>
@stop
@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="crossorigin="anonymous" referrerpolicy="no-referrer" />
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
		@media (min-height: 830px) {
			.max-height-class {
				max-height: 45vh !important;
				overflow-y: auto !important;
				scrollbar-width: thin; /* Firefox */
			}
		}

		@media (max-height: 829px) {
			.max-height-class {
				max-height: 32vh !important;
				overflow-y: auto !important;
				scrollbar-width: thin; /* Firefox */
			}
		}
	</style>
@stop
@section('js')
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lodash@4.17.21/lodash.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="/js/base_ordenes_produccion/componentes/comp-lista-adjuntos.js?v={{ config('app.app_version') }}"></script>
<script src="/js/base_ordenes_produccion/componentes/comp-motivos-devolucion.js?v={{ config('app.app_version') }}"></script>

<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="/js/global.js?v={{ config('app.app_version') }}"></script>
<script src="/js/control_silicona/componentes/comp-control-silicona.js?v={{ config('app.app_version') }}"></script>
<script src="/js/control_silicona/tools.js?v={{ config('app.app_version') }}"></script>
<script src="/js/base_ordenes_produccion/componentes/comp-novedades-ordenes.js?v={{ config('app.app_version') }}"></script>
<script src="/js/control_silicona/control_silicona.js?v={{ config('app.app_version') }}"></script>
@stop

