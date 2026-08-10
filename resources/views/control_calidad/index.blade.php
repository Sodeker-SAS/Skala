@extends('layouts.velzon.master')
@section('title', 'Control Calidad')
@section('content_header')
    Listado Control Calidad
@stop
@section('content')
    <div id="app">
        <div id="pagina_principal">
            <div id="vista-principal-pc" v-if="!isMobile">
                <div id="barraSuperior" class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center">
                            <a style="cursor: pointer" @click="Volver('pc')" v-show="btnMostrar == 'Ver'"><i
                                    class="ri ri-arrow-left-s-line fs-20"></i></a>
                            <h4 class="mb-2 mt-2" style="margin-left: 15px;">
                                Control Calidad
                            </h4>
                        </div>
                    </div>
                </div>
                <div id="listado-control-calidad">
                    <div class="card mb-1">
                        <div class="row">
                            <div class="col-10">
                                <div class="d-flex justify-content-between align-items-center">
                                    <ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
                                        <li role="presentation" class="nav-item">
                                            <a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab"
                                                aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                                @click="CambiarNav('todos')" :class="{ 'active': estadoActivo == 'todos' }">
                                                <i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_calidadold.length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="creado" data-bs-toggle="tab" href="#home1creado" role="tab"
                                                aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                                @click="CambiarNav('creado')"
                                                :class="{ 'active': estadoActivo == 'creado' }">
                                                <i class="ri-add-circle-line me-1 align-bottom"></i>&nbsp;Creado &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_calidadold.filter(item => item.estado == 1 && !item.tiene_ordenes_devolucion).length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="en-curso" data-bs-toggle="tab" href="#home2en-proceso" role="tab"
                                                aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                                @click="CambiarNav('en_proceso')"
                                                :class="{ 'active': estadoActivo == 'en_proceso' }">
                                                <i class="ri-time-line me-1 align-bottom"></i>&nbsp;En Proceso &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_calidadold.filter(item => item.estado == 2 && !item.tiene_ordenes_devolucion).length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="finalizado" data-bs-toggle="tab" href="#home3finalizado" role="tab"
                                                aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                                @click="CambiarNav('finalizado')"
                                                :class="{ 'active': estadoActivo == 'finalizado' }">
                                                <i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Finalizado
                                                &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_calidadold.filter(item => item.estado == 3 && !item.tiene_ordenes_devolucion).length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="devolucion" data-bs-toggle="tab" href="#home4devolucion" role="tab"
                                                aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                                @click="CambiarNav('devolucion')"
                                                :class="{ 'active': estadoActivo == 'devolucion' }">
                                                <i class="ri-repeat-fill me-1 align-bottom"></i>&nbsp;Devolución&nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_calidadold.filter(item => item.tiene_ordenes_devolucion == true).length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="novedades-pendientes" data-bs-toggle="tab" href="#homenovedades" role="tab"
                                                aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                                @click="CambiarNav('novedades_pendientes')"
                                                :class="{ 'active': estadoActivo == 'novedades_pendientes' }">
                                                <i class="ri-chat-3-line me-1 align-bottom"></i>&nbsp;Novedades &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="radicadosConNovedadesPendientes"></span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-2 d-flex align-items-center justify-content-end pe-4">
                                <button type="button"
                                    class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-info-subtle shadow-sm me-1"
                                    @click="AbrirModalVistaEtiquetas()" data-bs-toggle="tooltip"
                                    data-bs-placement="top" title="Mostrar Etiquetas"><i
                                        class="ri-price-tag-3-line fs-17"></i><span class="fw-medium">Etiquetas</span></button>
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
                                <input type="number" id="txt_consecutivo_calidad" class="form-control"
                                    placeholder="Código control calidad" @keyup.enter="FiltrarOrdenesCalidad()">
                            </div>
                            <div class="col">
                                <label class="label-control">Cod radicado</label>
                                <input type="number" id="txt_cod_rad_filtro" class="form-control"
                                    placeholder="Código radicado" @keyup.enter="FiltrarOrdenesCalidad()">
                            </div>
                            <div class="col">
                                <label class="label-control">Obra</label>
                                <div class="d-flex">
                                    <select id="sel_obra" class="form-control select2Filtro"
                                        @keyup.enter="FiltrarOrdenesCalidad()">
                                        <option value="todos">Todos</option>
                                        <option :value="item.id_obra" v-for="item in obras"
                                            v-text="item.nombre_obra"></option>
                                    </select>
                                    <button type="button" class="btn btn-primary mx-3" @click="FiltrarOrdenesCalidad()">
                                        <i class=" ri-search-line me-1 align-bottom"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body px-1 pt-0">
                            <div id="tabla-control-calidad">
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
                                    <div :class="estadoActivo == 'finalizado' ? 'col-2' : 'col-3'" class="mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Fecha Creación</h6>
                                    </div>
                                    <div v-if="estadoActivo == 'finalizado'" class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Fecha Finalización</h6>
                                    </div>
                                    <div class="col-4 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Radicado</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2 d-flex align-items-center" v-if="estadoActivo != 'finalizado'">
                                        <h6 class="mb-0">Pend.</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Estado</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                        <h6 class="mb-0 ">Adjuntos</h6>
                                    </div>
                                </div>
                                <div class="row border-bottom card-radicado mx-1 px-0"
                                    v-for="(item, index) in control_calidad" style="cursor: pointer;">
                                    <div class="col-2 sticky-column py-2" @click="MostrarControlCalidad(item.id,'pc')">
                                        <div class="row">
                                            <div class="col-2 px-0 d-flex align-items-center justify-content-center">
                                                <div class="form-check mt-0">
                                                    <input class="form-check-input check-tamano" type="checkbox">
                                                </div>
                                            </div>
                                            <div class="col-10 align-items-center" style="cursor: pointer;">
                                                <h5 class="fs-13 text-truncate my-2 text-info" v-text="item.consecutivo">
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div :class="estadoActivo == 'finalizado' ? 'col-2' : 'col-3'" class="align-items-center py-2"
                                        @click="MostrarControlCalidad(item.id,'pc')">
                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                            v-text="convertirFechaMostrar(item.fecha)" style="cursor:pointer;"></p>
                                    </div>
                                    <div v-if="estadoActivo == 'finalizado'" class="col-2 align-items-center py-2"
                                        @click="MostrarControlCalidad(item.id,'pc')">
                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                            v-text="convertirFechaMostrar(item.fecha_finalizacion)"
                                            style="cursor:pointer;"></p>
                                    </div>
                                    <div class="col-4 align-items-center py-2" style="cursor:pointer;"
                                        @click="MostrarControlCalidad(item.id,'pc')">
                                        <div class="d-flex flex-grow-1 overflow-hidden">
                                            <div>
                                                <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                    style="cursor: pointer" v-text="item.consecutivo_radicado">--
                                                    consecutivo radicado --</h5>
                                                <p id="obra"
                                                    class="fs-12 text-muted text-truncate mb-0 text-uppercase"
                                                    v-text="item.nombre_obra">-- nombre obra --</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2" v-if="estadoActivo != 'finalizado'">
                                        <span class="badge bg-info text-white my-2" v-if="item.cantidad_ordenes_pendientes_calidad > 0" v-text="item.cantidad_ordenes_pendientes_calidad"></span>
                                        <span class="badge bg-soft-primary text-primary my-2" v-else v-text="item.cantidad_ordenes_pendientes_calidad"></span>
                                    </div>
                                    <div class="col-1 align-items-center py-2"
                                        @click="MostrarControlCalidad(item.id,'pc')">
                                        <span class="badge bg-soft-info my-2  text-info"
                                            v-show="item.estado == 1 && !item.tiene_ordenes_devolucion">Creado</span>
                                        <span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 2 && !item.tiene_ordenes_devolucion">En
                                            Proceso</span>
                                        <span class="badge bg-soft-success my-2 text-success"
                                            v-show="item.estado == 3 && !item.tiene_ordenes_devolucion">Finalizado</span>
                                        <span class="badge bg-soft-dark my-2 text-dark"
                                            v-show="item.estado == 4 && !item.tiene_ordenes_devolucion">Borrador</span>
                                        <span class="badge bg-soft-danger my-2 text-danger"
                                            v-show="item.tiene_ordenes_devolucion">Devolución</span>
                                    </div>
                                    <div class="col-1 py-2 text-center" style="vertical-align: middle;">
                                        <button @click="AbrirOffCanvasAdjuntos(item, false)" type="button"
                                            class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none"
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Ver Adjuntos">
                                            <i class="ri-archive-line fs-18"></i>
                                            <span
                                                class="position-absolute topbar-badge cartitem-badge fs-10 translate-middle badge rounded-pill bg-danger"
                                                v-text="item.adjuntos?.length || 0"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="listado-control-calidad-lines"style="display:none;">
                    <div class="card mb-1" style="position: sticky; top: 0; z-index: 11;">
                        <div class="card-body">
                            <div class="row">
                                <div class=" col-2 align-content-center">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Consecutivo No:</h6>
                                        </div>
                                        <div class="col-12">
                                            <h5 class="fs-13 text-truncate mb-2 text-info" v-text="registro.consecutivo">
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="align-content-center col-3">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Fecha Creación:</h6>
                                        </div>
                                        <div class="col-12">
                                            <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                v-text="convertirFechaMostrar(registro.fecha)"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="align-content-center col-3">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Radicado:</h6>
                                        </div>
                                        <div class="col-12">
                                            <h5 class="fs-13 text-truncate mb-2 text-info"
                                                v-text="registro.consecutivo_radicado"></h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="align-content-center col-4">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Obra:</h6>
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
                    <div class="card">
                        <div class="card-header border-bottom-dashed" style="position: sticky; top: 0; z-index: 10;">
                            <div class="d-flex align-items-center">
                                <h3 class="card-title mb-0 flex-grow-1">Ordenes Producción</h3>
                                <div class="ms-auto d-flex gap-2">
                                    <button type="button" class="btn btn-soft-primary"
                                        v-show="countSeleccionados > 0"
                                        @click="AbrirModalGenerarEtiquetas">
                                        <span class="badge bg-danger me-2">@{{ countSeleccionados }}</span>
                                        Generar Etiquetas
                                    </button>

                                    <button type="button"
                                        class="btn btn-secondary btn-label waves-effect right waves-light"
                                        v-if="countSeleccionados > 0 && mostrarBtnAsignarResponsable &&
											(tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble')"
                                        @click="AbrirModalAsignarResponsables()">
                                        <span class="badge bg-danger me-2">@{{ countSeleccionados }}</span>
                                        <i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>
                                        Asignar Responsable/s
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-1 py-0">
                            <div class="row">
                                <div class="col-12 my-2">
                                    <div class="search-box">
                                        <input type="text" class="form-control search" id="txt_busqueda_datatable"
                                            placeholder="Buscar" @keyup="Buscar()">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="row border-bottom mx-1 px-0 " style="position: sticky; top: 0; z-index: 9;">
                                <div class="col-2 mt-2 pb-2 pt-2" style="left: 0">
                                    <div class="row">
                                        <div class="col-1 px-0 d-flex align-items-center justify-content-center">
                                            <div class="form-check mt-0"
                                                v-show="tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble'">
                                                <input class="form-check-input check-tamano" type="checkbox"
                                                    v-model="todos_seleccionados" @change="SeleccionarTodos()">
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
                                <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Origen</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Fin Origen</h6>
                                </div>
                                <div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Responsable/s</h6>
                                </div>
                                <div class="col-2">
                                    <div class="row">
                                        <div class="col-5 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Estado</h6>
                                        </div>
                                        <div class="col-7 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Acciones</h6>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <div class="row border-bottom mx-1 px-0 " style="position: sticky; top: 0; z-index: 9;">
                                <div class="col-3 mt-2 pb-2 pt-2" style="left: 0">
                                    <div class="row">
                                        <div class="col-1 px-0 d-flex align-items-center justify-content-center">
                                            <div class="form-check mt-0"
                                                v-show="tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble'">
                                                <input class="form-check-input check-tamano" type="checkbox"
                                                    v-model="todos_seleccionados" @change="SeleccionarTodos()">
                                            </div>
                                        </div>
                                        <div class="col-5 d-flex align-items-center px-2">
                                            <h6 class="mb-0">Código Orden</h6>
                                        </div>
                                        <div class="col-2 d-flex align-items-center justify-content-center px-1">
                                            <h6 class="mb-0">Est.</h6>
                                        </div>
                                        <div class="col-4 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Sistema</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3 px-1 mt-2 pb-2 pt-2">
                                    <div class="row">
                                        <div class="col-3 mt-2 pb-2 pt-2 px-1 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Fecha</h6>
                                        </div>
                                        <div class="col-2 mt-2 pb-2 pt-2 px-1 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Cant.</h6>
                                        </div>
                                        <div class="col-3 mt-2 pb-2 pt-2 px-1 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Origen</h6>
                                        </div>
                                        <div class="col-4 mt-2 pb-2 pt-2 px-1 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Fin Origen</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 px-1 d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Cortador/es</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 px-1 d-flex align-items-center justify-content-center px-1">
                                    <h6 class="mb-0">Ensamblador/es</h6>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 px-1 d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Responsable/s</h6>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2">
                                    <div class="row">
                                        <div class="col-5 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Estado</h6>
                                        </div>
                                        <div class="col-7 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Acciones</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="max-height-class">
                                <!-- <div class="row border-bottom  d-flex align-items-center card-radicado mx-1 px-0"
                                    v-for="(item, index) in ordenes_produccion_radicados">
                                    <div class="col-2 py-2">
                                        <div class="row">
                                            <div class="col-1 px-0 d-flex align-items-center justify-content-center">
                                                <div class="form-check mt-0"
                                                    >
                                                    <input class="form-check-input check-tamano" type="checkbox"
                                                        v-model="item.seleccionado" @change="SeleccionarOrden(item)">
                                                </div>
                                            </div>
                                            <div class="col-7">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="item.orden_produccion"></p>
                                            </div>
                                            <div class="col-4 d-flex align-items-center justify-content-center px-1">
                                                <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                    v-text="completarConCeros(item.numero_estructura)"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="row align-items-center">
                                            <div class="col-5 py-2 text-center">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="item.sistema_produccion"></p>
                                            </div>
                                            <div class="col-4 py-2 text-center">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="convertirFechaMostrar(item.created_at)"></p>
                                            </div>
                                            <div class="col-3 py-2 text-center">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="item.cantidad_estructuras"></p>
                                                    {{-- Piezas que el proceso anterior entregó y las que calidad lleva
                                                         finalizadas. Se muestran mientras la orden siga en proceso --}}
                                                    <small class="d-block text-info fs-11" v-show="item.piezas_recibidas > 0 && item.estado_calidad != 2 && !item.proceso_completo"
                                                        :title="'Recibidas ' + item.piezas_recibidas + ' de ' + item.total_piezas_ensamble + ' piezas'">@{{ item.piezas_recibidas }} PZA recibidas</small>
                                                    <small class="d-block text-success fs-11" v-show="item.piezas_procesadas > 0 && item.estado_calidad != 2 && !item.proceso_completo"
                                                        :title="'Calidad revisó ' + item.piezas_procesadas + ' de las ' + item.piezas_recibidas + ' piezas recibidas'">@{{ item.piezas_procesadas }}/@{{ item.piezas_recibidas }} finalizadas</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 py-2">
                                        <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center"
                                            v-text="item.origen == 2 ? 'Silicona' : 'Ensamble'"></p>
                                    </div>
                                    <div class="col-1 py-2">
                                        <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center" v-text="convertirFechaMostrar(item.fecha_finalizacion_ensamble)"></p>
                                    </div>
                                    <div class="col-3 py-2">
                                        <div
                                            v-if="item.estado_calidad != 2 && item.proceso_habilitado && (tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble') && !enDevolucion(item)">
                                            <select class="form-control select2" :id="'sel_responsables_calidad' + item.id"
                                                multiple="multiple">
                                                <option :value="operario.id" v-for="operario in operariosSupervisores"
                                                    v-text="operario.name"></option>
                                            </select>
                                        </div>
                                        <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center"
                                            v-if="item.estado_calidad == 2 || !item.proceso_habilitado || tipoUser != 'admin' && tipoUser != 'supervisor_calidad' &&  tipoUser != 'calidad' && tipoUser != 'supervisor_ensamble' || enDevolucion(item)"
                                            v-text="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR'">
                                        </p>
                                    </div>
                                    <div class="col-2 py-2 text-center">
                                        <div class="row">
                                            <div class="col-5 d-flex align-items-center justify-content-center px-1">
                                                <span class="badge bg-soft-warning text-warning"
                                                    v-show="(!item.estado_calidad || item.estado_calidad == 0 || item.estado_calidad == 1)  && item.actividad != 0 && item.proceso_habilitado && !enDevolucion(item)">Pendiente</span>
                                                <span class="badge bg-soft-success text-success"
                                                    v-show="item.estado_calidad == 2 && item.actividad != 0">Finalizado</span>
                                                <span class="badge bg-soft-dark text-dark"
                                                    v-show="item.actividad != 0 && item.proceso_pendiente && item.proceso_pendiente != 'calidad' && item.estado_calidad != 2 && item.estado_ensamble != 3 && item.estado_silicona != 3 && !enDevolucion(item)">Pendiente @{{ item.proceso_pendiente_nombre }}</span>
                                                <span class="badge bg-soft-danger text-danger"
                                                    v-show="item.actividad == 0">Anulado</span>
                                                <span class="badge bg-soft-danger text-danger"
                                                    v-show="item.actividad != 0 && enDevolucion(item) && item.estado_calidad != 2">Devolución</span>
                                            </div>
                                            <div class="col-7 d-flex align-items-center justify-content-center px-1">
                                                <button class="btn btn-soft-success btn-sm mt-0"
                                                    @click="AbrirOffCanvasControlCalidad(item,'finalizar')"
                                                    v-show="item.estado_calidad == 1 && item.responsables.length > 0 && (tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble')  && item.actividad != 0 && item.proceso_habilitado && item.piezas_pendientes > 0 && !item.nuevoResponsable && !enDevolucion(item)"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Finalizar">
                                                    <i class="ri-check-fill fs-15"></i>
                                                </button>
                                                <button class="btn btn-soft-success btn-sm mt-0"
                                                    v-show="(!item.estado_calidad || item.nuevoResponsable) && item.responsables.length > 0 && item.proceso_habilitado && (tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble') && item.actividad != 0 && !enDevolucion(item)"
                                                    @click="AsignarResponsableCalidad(item)" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" title="Asignar Responsable/s">
                                                    Asignar Responsable/s
                                                </button>
                                                <button class="btn btn-soft-dark btn-sm mt-0"
                                                    @click="AbrirOffCanvasControlCalidad(item,'ver')"
                                                    v-show="(item.ensamble_disponible && item.actividad != 0 && item.estado_calidad == 2) || enDevolucion(item)"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Ver">
                                                    <i class="ri-eye-line fs-15"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                                <div class="row border-bottom  d-flex align-items-center card-radicado mx-1 px-0"
                                    v-for="(item, index) in ordenes_produccion_radicados">
                                    <div class="col-3 py-2">
                                        <div class="row">
                                            <div class="col-1 px-0 d-flex align-items-center justify-content-center">
                                                <div class="form-check mt-0"
                                                    >
                                                    <input class="form-check-input check-tamano" type="checkbox"
                                                        v-model="item.seleccionado" @change="SeleccionarOrden(item)">
                                                </div>
                                            </div>
                                            <div class="col-5 d-flex align-items-center px-2">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="item.orden_produccion"></p>
                                            </div>
                                            <div class="col-2 d-flex align-items-center justify-content-center px-1">
                                                <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                    v-text="completarConCeros(item.numero_estructura)"></p>
                                            </div>
                                            <div class="col-4 py-2 text-center px-1">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="item.sistema_produccion"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 px-1">
                                        <div class="row align-items-center">
                                            <div class="col-3 px-1 py-2 text-center">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="convertirFechaMostrar(item.created_at)"></p>
                                            </div>
                                            <div class="col-2 py-2 text-center px-1">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="item.cantidad_estructuras"></p>
                                                    {{-- Piezas que el proceso anterior entregó y las que calidad lleva
                                                         finalizadas. Se muestran mientras la orden siga en proceso --}}
                                                    <small class="d-block text-info fs-11" v-if="item.piezas_recibidas > 0 && item.estado_calidad != 2 && !item.proceso_completo"
                                                        :title="'Recibidas ' + item.piezas_recibidas + ' de ' + item.total_piezas_ensamble + ' piezas'">@{{ item.piezas_recibidas }} PZA recibidas</small>
                                                    <small class="d-block text-success fs-11" v-if="item.piezas_procesadas > 0 && item.estado_calidad != 2 && !item.proceso_completo"
                                                        :title="'Calidad revisó ' + item.piezas_procesadas + ' de las ' + item.piezas_recibidas + ' piezas recibidas'">@{{ item.piezas_procesadas }}/@{{ item.piezas_recibidas }} finalizadas</small>
                                            </div>
                                            <div class="col-3 px-1 py-2">
                                                <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center"
                                                    v-text="item.origen == 2 ? 'Silicona' : 'Ensamble'"></p>
                                            </div>
                                            <div class="col-4 px-1 py-2">
                                                <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center" v-text="convertirFechaMostrar(item.fecha_finalizacion_ensamble)"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 py-2 px-1">
                                        <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" :title="item.nombre_cortador ? item.nombre_cortador : 'SIN DEFINIR'"
                                            v-text="item.nombre_cortador ? item.nombre_cortador : 'SIN DEFINIR'"></p>
                                    </div>
                                    <div class="col-1 py-2 px-1">
                                        <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" :title="item.nombres_ensambladores ? item.nombres_ensambladores : 'SIN DEFINIR'"
                                            v-text="item.nombres_ensambladores ? item.nombres_ensambladores : 'SIN DEFINIR'"></p>
                                    </div>
                                    <div class="col-2 py-2">
                                        <div
                                            v-if="item.estado_calidad != 2 && item.proceso_habilitado && (tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble') && !enDevolucion(item)">
                                            <select class="form-control select2" :id="'sel_responsables_calidad' + item.id"
                                                multiple="multiple">
                                                <option :value="operario.id" v-for="operario in operariosSupervisores"
                                                    v-text="operario.name"></option>
                                            </select>
                                        </div>
                                        <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" :title="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR'"
                                            v-if="item.estado_calidad == 2 || !item.proceso_habilitado || tipoUser != 'admin' && tipoUser != 'supervisor_calidad' &&  tipoUser != 'calidad' && tipoUser != 'supervisor_ensamble' || enDevolucion(item)"
                                            v-text="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR'">
                                        </p>
                                    </div>
                                    <div class="col-2 py-2 text-center">
                                        <div class="row">
                                            <div class="col-5 d-flex align-items-center justify-content-center px-1">
                                                <span class="badge bg-soft-warning text-warning"
                                                    v-show="(!item.estado_calidad || item.estado_calidad == 0 || item.estado_calidad == 1)  && item.actividad != 0 && item.proceso_habilitado && !enDevolucion(item)">Pendiente</span>
                                                <span class="badge bg-soft-success text-success"
                                                    v-show="item.estado_calidad == 2 && item.actividad != 0">Finalizado</span>
                                                <span class="badge bg-soft-dark text-dark"
                                                    v-show="item.actividad != 0 && item.proceso_pendiente && item.proceso_pendiente != 'calidad' && item.estado_calidad != 2 && item.estado_ensamble != 3 && item.estado_silicona != 3 && !enDevolucion(item)">Pendiente @{{ item.proceso_pendiente_nombre }}</span>
                                                <span class="badge bg-soft-danger text-danger"
                                                    v-show="item.actividad == 0">Anulado</span>
                                                <span class="badge bg-soft-danger text-danger"
                                                    v-show="item.actividad != 0 && enDevolucion(item) && item.estado_calidad != 2">Devolución</span>
                                            </div>
                                            <div class="col-7 d-flex align-items-center justify-content-center px-1">
                                                <button class="btn btn-soft-success btn-sm mt-0"
                                                    @click="AbrirOffCanvasControlCalidad(item,'finalizar')"
                                                    v-show="item.estado_calidad == 1 && item.responsables.length > 0 && (tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble')  && item.actividad != 0 && item.proceso_habilitado && item.piezas_pendientes > 0 && !item.nuevoResponsable && !enDevolucion(item)"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Finalizar">
                                                    <i class="ri-check-fill fs-15"></i>
                                                </button>
                                                <button class="btn btn-soft-success btn-sm mt-0"
                                                    v-show="(!item.estado_calidad || item.nuevoResponsable) && item.responsables.length > 0 && item.proceso_habilitado && (tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble') && item.actividad != 0 && !enDevolucion(item)"
                                                    @click="AsignarResponsableCalidad(item)" data-bs-toggle="tooltip"
                                                    data-bs-placement="top" title="Asignar Responsable/s">
                                                    Asignar Responsable/s
                                                </button>
                                                <button class="btn btn-soft-dark btn-sm mt-0"
                                                    @click="AbrirOffCanvasControlCalidad(item,'ver')"
                                                    v-show="(item.ensamble_disponible && item.actividad != 0 && item.estado_calidad == 2) || enDevolucion(item)"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Ver">
                                                    <i class="ri-eye-line fs-15"></i>
                                                </button>
                                                <button class="btn btn-soft-danger btn-sm ms-1 mt-0"
                                                    v-show="!item.nuevoResponsable && item.tiene_etiquetas_activas && (tipoUser == 'supervisor_calidad' || tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion' || tipoUser == 'direccionCalidad')"
                                                    @click="AbrirModalAnularEtiquetas(item.orden_produccion, item.id)"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Anular Etiquetas">
                                                    <i class="ri-forbid-line fs-15"></i>
                                                </button>
                                                <button type="button" :class="['btn btn-sm ms-1 mt-0 position-relative', CantidadNovedadesPendientesCalidad(item) > 0 ? 'btn-info' : 'btn-soft-info']" @click="AbrirOffcanvasNovedadesCalidad(item)" data-bs-toggle="tooltip" data-bs-placement="top" title="Novedades">
                                                    <i class="ri-chat-3-line fs-15"></i>
                                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" v-show="CantidadNovedadesPendientesCalidad(item) > 0" v-text="CantidadNovedadesPendientesCalidad(item)"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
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
            <div id="vista-principal-movil" v-if="isMobile">
                <div id="listado-control-calidad-movil">
                    <div class="row" style="position: sticky; top: 0; z-index: 11;">
                        <div class="col-12 px-1">
                            <div class="card mb-1" id="card-movil">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-12 px-1">
                                            <div class="d-flex flex-wrap align-items-center">
                                                <!-- <button type="button" @click="CambiarNav('todos')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect py-2 me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'todos' }
                                                    ]">
                                                    Todos
                                                </button> -->
                                                <button type="button" @click="CambiarNav('creado')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'creado' }
                                                    ]">
                                                    Creado
                                                    <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                        v-text="control_calidadold.filter((item) => item.estado == 1 && !item.tiene_ordenes_devolucion).length"></span>
                                                </button>

                                                <button type="button" @click="CambiarNav('en_proceso')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'en_proceso' }
                                                    ]">
                                                    En Proceso
                                                    <span class="badge bg-danger ms-1 rounded-pill my-1 "
                                                        v-text="control_calidadold.filter((item) => item.estado == 2 && !item.tiene_ordenes_devolucion).length"></span>
                                                </button>

                                                <button type="button" @click="CambiarNav('finalizado')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect py-2 me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'finalizado' }
                                                    ]">
                                                    Finalizado
                                                </button>

                                                <button type="button" @click="CambiarNav('devolucion')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'devolucion' }
                                                    ]">
                                                    Devolución
                                                    <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                        v-text="control_calidadold.filter((item) => item.tiene_ordenes_devolucion == true).length"></span>
                                                </button>
                                                <button type="button" @click="CambiarNav('novedades_pendientes')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'novedades_pendientes' }
                                                    ]">
                                                    Novedades
                                                    <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                        v-text="radicadosConNovedadesPendientes"></span>
                                                </button>
                                                <div class="ms-auto text-nowrap mb-2">
                                                    <button type="button"
                                                        class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-info-subtle shadow-sm me-1"
                                                        @click="AbrirModalVistaEtiquetas()" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" title="Mostrar Etiquetas"><i
                                                            class="ri-price-tag-3-line fs-17"></i><span class="fw-medium">Etiquetas</span></button>
                                                    <button type="button"
                                                        class="btn btn-soft-success btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-success-subtle shadow-sm me-1"
                                                        @click="AbrirOffCanvasAdjuntos(null , true)" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" title="Buscar Plano"><i
                                                            class="ri-file-search-line fs-17"></i><span class="fw-medium">Planos</span></button>
                                                    <button type="button"
                                                        class="btn btn-soft-primary btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-primary-subtle shadow-sm"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="Mostrar Filtros" @click="MostrarFiltros()">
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
                                        <input type="number" id="txt_consecutivo_calidad" class="form-control"
                                            placeholder="Código control calidad" @keyup.enter="FiltrarOrdenesCalidad()">
                                    </div>
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="label-control">Cod radicado</label>
                                        <input type="number" id="txt_cod_rad_filtro" class="form-control"
                                            placeholder="Código radicado" @keyup.enter="FiltrarOrdenesCalidad()">
                                    </div>
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-9 pe-0">
                                                <label class="label-control">Obra</label>
                                                <select id="sel_obra" class="form-control select2Filtro"
                                                    @keyup.enter="FiltrarOrdenesCalidad()">
                                                    <option value="todos">Todos</option>
                                                    <option :value="item.id_obra" v-for="item in obras"
                                                        v-text="item.nombre_obra"></option>
                                                </select>
                                            </div>
                                            <div class="col-3 pe-0 mt-auto">
                                                <button type="button" class="btn btn-primary "
                                                    @click="FiltrarOrdenesCalidad()">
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
                                        <div class="row border-bottom mx-0 px-0"
                                            style="position: sticky; top: 0; z-index: 10;">
                                            <div class="col-4 mt-2 pt-2 px-2">
                                                <h6>Radicado</h6>
                                            </div>
                                            <div class="col-2 mt-2 pt-2 text-center">
                                                <h6>Fecha</h6>
                                            </div>
                                            <div class="col-1 mt-2 pt-2 text-center">
                                                <h6>Pend.</h6>
                                            </div>
                                            <div class="col-3 mt-2 pb-2 pt-2 text-center">
                                                <h6>Estado</h6>
                                            </div>
                                            <div class="col-2 mt-2 pb-2 pt-2 text-center px-1">
                                                <h6>Adjuntos</h6>
                                            </div>
                                        </div>
                                        <div style="max-height: 78vh; overflow-y: auto;">
                                            <div class="row border-bottom card-radicado mx-0 px-0"
                                                v-for="item in control_calidad" style="cursor: pointer;">
                                                <div class="col-4 py-2 px-2"
                                                    @click="MostrarControlCalidad(item.id,'movil')">
                                                    <div class="d-flex flex-grow-1 overflow-hidden">
                                                        <div>
                                                            <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                                style="cursor: pointer"
                                                                v-text="item.consecutivo_radicado">-- consecutivo radicado
                                                                --</h5>
                                                            <p id="obra"
                                                                class="fs-12 text-muted text-truncate mb-0 text-uppercase"
                                                                v-text="item.nombre_obra">-- nombre obra --</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-2 align-items-center text-center py-2  px-0"
                                                    @click="MostrarControlCalidad(item.id,'movil')">
                                                    <p class="fs-12 text-muted text-truncate my-2 text-uppercase"
                                                    v-text="convertirFechaMostrar(item.fecha)"></p>
                                                </div>
                                                <div class="col-1 align-items-center text-center py-2  px-0"
                                                    @click="MostrarControlCalidad(item.id,'movil')">
                                                    <span class="badge bg-info text-white my-2" v-if="item.cantidad_ordenes_pendientes_calidad > 0" v-text="item.cantidad_ordenes_pendientes_calidad"></span>
                                                    <span class="badge bg-soft-primary text-primary my-2" v-else v-text="item.cantidad_ordenes_pendientes_calidad"></span>
                                                </div>
                                                <div class="col-3 align-items-center text-center py-2  px-0"
                                                    @click="MostrarControlCalidad(item.id,'movil')">
                                                    <span class="badge bg-soft-info my-2 text-info"
                                                        v-show="item.estado == 1 && !item.tiene_ordenes_devolucion">Creado</span>
                                                    <span class="badge bg-soft-warning my-2 text-warning"
                                                        v-show="item.estado == 2 && !item.tiene_ordenes_devolucion">En Proceso</span>
                                                    <span class="badge bg-soft-success my-2 text-success"
                                                        v-show="item.estado == 3 && !item.tiene_ordenes_devolucion">Finalizado</span>
                                                    <span class="badge bg-soft-danger my-2 text-danger"
                                                        v-show="item.tiene_ordenes_devolucion">Devolución</span>
                                                </div>
                                                <div class="col-2 align-items-center text-center py-2  px-0">
                                                    <button @click="AbrirOffCanvasAdjuntos(item, false)" type="button"
                                                        class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="Ver Adjuntos">
                                                        <i class="ri-archive-line fs-18"></i>
                                                        <span
                                                            class="position-absolute topbar-badge cartitem-badge fs-10 translate-middle badge rounded-pill bg-danger"
                                                            v-text="item.adjuntos?.length || 0"></span>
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
                <div id="listado-control-calidad-lines" style="display:none;">
                    <div class="row" style="position: sticky; top: 0; z-index: 11;">
                        <div class="col-12 px-1">
                            <div class="card mb-1">
                                <div class="card-header p-1">
                                    <!-- Botón Volver alineado a la izquierda -->
                                    <a style="cursor: pointer; position: absolute; left: 10px; top: 50%; transform: translateY(-50%);"
                                        class="d-flex align-items-center text-muted fs-14" @click="Volver('movil')">
                                        <i class="ri ri-arrow-left-s-line fs-20"></i>
                                        <span class="ms-1">Volver</span>
                                    </a>
                                    <!-- Título centrado -->
                                    <h5 class="text-center my-2">Control Calidad</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row"
                        v-if="countSeleccionados > 0"
                        style="position: sticky; top: 0; z-index: 10;">
                        <div class="col-12 px-1 mt-2">
                            <div class="card mb-1">
                                <div class="card-header p-2 d-flex justify-content-end align-items-center gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" class="btn btn-soft-primary"
                                            v-show="countSeleccionados > 0"
                                            @click="AbrirModalGenerarEtiquetas">
                                            <span class="badge bg-danger me-2">@{{ countSeleccionados }}</span>
                                            Generar Etiquetas
                                        </button>
                                        <button type="button"
                                            v-if="countSeleccionados > 0 && mostrarBtnAsignarResponsable &&
											(tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble')"
                                            class="btn btn-secondary btn-label waves-effect right waves-light d-flex align-items-center"
                                            @click="AbrirModalAsignarResponsables()">
                                            <span class="badge bg-danger me-2">@{{ countSeleccionados }}</span>
                                            <i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>
                                            Asignar Responsable/s
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 px-1">
                            <div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box "
                                :class="getClasRadicado()" id="accordionBordered">
                                <div class="accordion-item shadow mt-2 mx-0">
                                    <h2 class="accordion-header" id="accordionborderedExample2"
                                        style="position: sticky; top: 0; z-index: 9;">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            aria-expanded="true" aria-controls="accor_borderedExamplecollapse2">
                                            <div>
                                                Radicado: @{{ registro.consecutivo_radicado }} <br>
                                                @{{ registro.nombre_obra }}
                                            </div>
                                            <div class="form-check mt-0 ms-auto"
                                                v-show="tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble'">
                                                <input class="form-check-input input-check check-tamano"
                                                    @change="SeleccionarTodos()" v-model="todos_seleccionados"
                                                    type="checkbox">
                                            </div>
                                        </button>
                                    </h2>
                                    <div class="py-2 border-bottom">
                                        <div class="search-box mx-3">
                                            <input type="text" class="form-control search" id="txt_busqueda_datatable"
                                                placeholder="Buscar" @keyup="Buscar()">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <div class="accordion-collapse collapse show"
                                        aria-labelledby="accordionborderedExample2" data-bs-parent="#accordionBordered"
                                        style="max-height: 78vh; overflow-y: auto;">
                                        <div class="accordion-body">
                                            <div v-for="(item, index) in ordenes_produccion_radicados"
                                                :key="index">
                                                <div class="mb-3">
                                                    {{-- Código Orden: @{{ item.orden_produccion }}<br> --}}
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <h6 class="text-muted">Código Orden: <span
                                                                    class="text-dark">@{{ item.orden_produccion }}</span></h6>
                                                        </div>
                                                        <div class="form-check mt-0"
                                                            >
                                                            <input class="form-check-input check-tamano" type="checkbox"
                                                                v-model="item.seleccionado"
                                                                @change="SeleccionarOrden(item)">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Estructura: <span
                                                                    class="text-dark">@{{ completarConCeros(item.numero_estructura) }}</span></h6>
                                                        </div>
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Cantidad: <span
                                                                    class="text-dark">@{{ item.cantidad_estructuras }}</span></h6>
                                                        </div>
                                                    </div>
                                                    {{-- Los contadores van en su propia fila, uno por columna, para no
                                                         empujar el alto de la celda de Cantidad --}}
                                                    <div class="row" v-if="item.piezas_recibidas > 0 && item.estado_calidad != 2 && !item.proceso_completo">
                                                        <div class="col-6 mb-2">
                                                            <h6 class="text-info fs-12 mb-0" v-if="item.piezas_recibidas > 0 && item.estado_calidad != 2 && !item.proceso_completo">@{{ item.piezas_recibidas }} PZA recibidas</h6>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <h6 class="text-success fs-12 mb-0" v-if="item.piezas_procesadas > 0 && item.estado_calidad != 2 && !item.proceso_completo">@{{ item.piezas_procesadas }}/@{{ item.piezas_recibidas }} finalizadas</h6>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Origen: <span
                                                                class="text-dark">@{{ item.origen == 2 ? 'Silicona' : 'Ensamble' }}</span></h6>
                                                        </div>
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Fin Origen: <span
                                                                class="text-dark"
                                                                v-text="convertirFechaMostrar(item.fecha_finalizacion_ensamble)"></span></h6>
                                                        </div>
                                                    </div>
                                                    <h6 class="text-muted">Cortador/es</h6>
                                                    <div class="mt-1 mb-2">
                                                        <h6 class="text-dark"
                                                            v-text="item.nombre_cortador ? item.nombre_cortador : 'SIN DEFINIR'"></h6>
                                                    </div>
                                                    <h6 class="text-muted">Ensamblador/es</h6>
                                                    <div class="mt-1 mb-2">
                                                        <h6 class="text-dark"
                                                            v-text="item.nombres_ensambladores ? item.nombres_ensambladores : 'SIN DEFINIR'"></h6>
                                                    </div>
                                                    <span>
                                                        <h6 class="text-muted">Responsable/s</h6>
                                                        <div class="mt-1 mb-2">
                                                            <div
                                                                v-if="item.estado_calidad != 2 && item.proceso_habilitado && (tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble') && !enDevolucion(item)">
                                                                <select class="form-control select2"
                                                                    :id="'sel_responsables_calidad' + item.id"
                                                                    multiple="multiple">
                                                                    <option :value="operario.id"
                                                                        v-for="operario in operariosSupervisores"
                                                                        v-text="operario.name"></option>
                                                                </select>
                                                            </div>
                                                            <h6
                                                                v-if="item.estado_calidad == 2 || !item.proceso_habilitado || tipoUser != 'admin' && tipoUser != 'supervisor_calidad' && tipoUser != 'calidad' && tipoUser != 'supervisor_ensamble' || enDevolucion(item)">
                                                                <span
                                                                    class="text-dark text-truncate py-1 my-1 mb-0 text-uppercase px-0"
                                                                    v-text="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR'"></span>
                                                            </h6>
                                                        </div>
                                                    </span>
                                                    <div class="d-flex align-items-center">
                                                        <h6 class="text-muted">Estado:</h6>
                                                        <span class="badge bg-soft-warning text-warning ms-2 mb-2"
                                                            v-show="(!item.estado_calidad || item.estado_calidad == 0 || item.estado_calidad == 1)  && item.actividad != 0 && item.proceso_habilitado && !enDevolucion(item)">Pendiente</span>
                                                        <span class="badge bg-soft-success text-success ms-2 mb-2"
                                                            v-show="item.estado_calidad == 2 && item.actividad != 0">Finalizado</span>
                                                        <span class="badge bg-soft-dark text-dark ms-2 mb-2"
                                                            v-show="item.actividad != 0 && item.proceso_pendiente && item.proceso_pendiente != 'calidad' && item.estado_calidad != 2 && item.estado_ensamble != 3 && !enDevolucion(item)">Pendiente @{{ item.proceso_pendiente_nombre }}</span>
                                                        <span class="badge bg-soft-danger text-danger ms-2 mb-2"
                                                            v-show="item.actividad == 0">Anulado</span>
                                                        <span class="badge bg-soft-danger text-danger ms-2 mb-2"
                                                            v-show="item.actividad != 0 && enDevolucion(item) && item.estado_calidad != 2">Devolución</span>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-left: 0px;">
                                                    <div class="col-12 px-1" v-show="(!item.estado_calidad || item.nuevoResponsable) && item.responsables.length > 0 && item.proceso_habilitado && (tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble') && item.actividad != 0 && !enDevolucion(item)"                                                        >
                                                        <button class="btn btn-soft-success btn-sm mt-0 w-100 fs-15 py-2"
                                                            @click="AsignarResponsableCalidad(item)"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Asignar Responsable/s">
                                                            Asignar Responsable/s
                                                        </button>
                                                    </div>
                                                    <div :class="item.tiene_etiquetas_activas ? 'col-6 px-1' : 'col-12 px-1'" v-show="item.estado_calidad == 1 && item.responsables.length > 0 && (tipoUser == 'supervisor_calidad' || tipoUser == 'calidad' || tipoUser == 'admin' || tipoUser == 'supervisor_ensamble')  && item.actividad != 0 && item.proceso_habilitado && item.piezas_pendientes > 0 && !item.nuevoResponsable && !enDevolucion(item)"                                                        >
                                                        <button class="btn btn-soft-success btn-sm mt-0 w-100 py-2"
                                                            @click="AbrirOffCanvasControlCalidad(item,'finalizar')"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Finalizar">
                                                            <i class="ri-check-fill fs-17"></i>
                                                        </button>
                                                    </div>
                                                    <div :class="item.tiene_etiquetas_activas ? 'col-6 px-1' : 'col-12 px-1'" v-show="(item.ensamble_disponible && item.actividad != 0 && item.estado_calidad == 2) || enDevolucion(item)"                                                        >
                                                        <button class="btn btn-soft-dark btn-sm mt-0 w-100 py-2"
                                                            @click="AbrirOffCanvasControlCalidad(item,'ver')"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Ver">
                                                            <i class="ri-eye-line fs-17"></i>
                                                        </button>
                                                    </div>
                                                    <div :class="item.tiene_etiquetas_activas && (item.estado_calidad == 2 || item.estado_calidad == 1 && item.responsables.length > 0) ? 'col-6 px-1' : 'col-12 px-1'" v-show="!item.nuevoResponsable && item.tiene_etiquetas_activas && (tipoUser == 'supervisor_calidad' || tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion' || tipoUser == 'direccionCalidad')">
                                                        <button class="btn btn-soft-danger btn-sm mt-0 w-100 py-2 "
                                                            @click="AbrirModalAnularEtiquetas(item.orden_produccion, item.id)"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Anular Etiquetas">
                                                            <i class="ri-forbid-line fs-17 me-1 align-middle"></i> Anular Etiq.
                                                        </button>
                                                    </div>
                                                    <div class="col-12 px-1 mt-1">
                                                        <button type="button" :class="['btn btn-sm mt-0 w-100 py-2', CantidadNovedadesPendientesCalidad(item) > 0 ? 'btn-info' : 'btn-soft-info']" @click="AbrirOffcanvasNovedadesCalidad(item)">
                                                            <i class="ri-chat-3-line fs-17 me-1 align-middle"></i> Novedades
                                                            <span class="badge rounded-pill bg-danger ms-1" v-show="CantidadNovedadesPendientesCalidad(item) > 0" v-text="CantidadNovedadesPendientesCalidad(item)"></span>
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
            <div tabindex="-1" id="canvasNovedadesCalidad" aria-labelledby="offcanvasNovedadesLabel" class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100 align-items-center justify-content-start">
                        <h5 id="offcanvasNovedadesLabel" class="m-0" v-text="'Novedades - ' + novedadOrden.orden_produccion"></h5>
                    </div>
                    <button type="button" data-bs-dismiss="offcanvas" aria-label="Close" class="btn-close text-reset"></button>
                </div>
                <comp-novedades-ordenes
                    v-if="mostrarComponenteNovedades"
                    :id-orden-produccion="novedadOrden.id"
                    :proceso="'5'"
                    :tipo-user="tipoUser"
                    @actualizar-pendientes="ActualizarNovedadesPendientesCalidad"
                ></comp-novedades-ordenes>
            </div>
            <div tabindex="-1" id="canvasControlCalidad" aria-labelledby="offcanvasRightLabel"
                class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog"
                data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100 d-flex align-items-center justify-content-start">
                        <h5 id="offcanvasRightLabel" class="m-0"
                            v-text="'Código Orden - ' + registroOrden.orden_produccion"></h5>
                    </div>
                    <button type="button" data-bs-dismiss="offcanvas" aria-label="Close"
                        class="btn-close text-reset"></button>
                </div>
                <div class="offcanvas-body px-3" style="scrollbar-width: thin;">
                    <h6 class="mb-0 text-uppercase fw-semibold">Materiales</h6>
                    <ul class="list-group list-group-flush border-dashed">
                        <li class="list-group-item ps-0" v-for="(item, index) in formulario_calidad_orden">
                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                <div class="flex-grow-1">
                                    <p class="mb-0 ps-2 text-muted fs-14 text-truncate" style="max-width: 160px;"
                                        data-bs-toggle="tooltip" data-bs-placement="top" :title="item.descripcion">
                                        @{{ item.descripcion }}:</p>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="form-check form-check-reverse d-flex align-items-center"
                                        :class="getClass(item)">
                                        <p class="mb-0 me-2 text-muted">SI</p>
                                        <input class="form-check-input check-tamano" type="checkbox"
                                            :checked="item.si" @change="seleccionarOpcion(item, 'si', $event)"
                                            :disabled="tipo == 'ver'">
                                    </div>
                                    <div class="form-check form-check-reverse d-flex align-items-center"
                                        :class="getClass(item)">
                                        <p class="mb-0 me-2 text-muted">NO</p>
                                        <input class="form-check-input check-tamano" type="checkbox"
                                            :checked="item.no" @change="seleccionarOpcion(item, 'no', $event)"
                                            :disabled="tipo == 'ver'">
                                    </div>
                                    <div class="form-check form-check-reverse d-flex align-items-center"
                                        :class="getClass(item)">
                                        <p class="mb-0 me-2 text-muted">N/A</p>
                                        <input class="form-check-input check-tamano" type="checkbox"
                                            :checked="item.no_aplica"
                                            @change="seleccionarOpcion(item, 'no_aplica', $event)"
                                            :disabled="tipo == 'ver'">
                                    </div>
                                </div>
                            </div>
                            <div v-if="item.no == 1" class="mt-2 ps-2">
                                <label class="form-label">Novedades</label>
                                <textarea class="form-control" v-model="item.novedades" placeholder="Ingrese Novedades" style="height: 38px;"
                                    :disabled="tipo == 'ver'"></textarea>
                            </div>
                        </li>
                        <li class="list-group-item ps-0">
                            <div class="mb-3" v-if="registroOrden.estado_calidad == 2">
                                <label class="form-label">Fecha Finalización</label>
                                <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0"
                                    v-text="convertirFechaMostrar(registroOrden.fecha_finalizacion_calidad)"></p>
                            </div>
                            {{-- Contador de piezas de la revisión. El proceso anterior entrega por tandas,
                                 así que hay que saber cuántas cubre esta revisión: si no, dos tandas se
                                 revisarían como si fueran una sola --}}
                            <div class="row g-2 mb-3" v-show="avanceCalidad.total > 0">
                                <div class="col-3">
                                    <div class="border rounded p-2 text-center">
                                        <small class="d-block text-muted fs-11">Cantidad</small>
                                        <span class="fw-bold" v-text="avanceCalidad.total"></span>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="border rounded p-2 text-center">
                                        <small class="d-block text-muted fs-11">Recibidas</small>
                                        <span class="fw-bold text-info" v-text="avanceCalidad.recibidas"></span>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="border rounded p-2 text-center">
                                        <small class="d-block text-muted fs-11">Finalizadas</small>
                                        <span class="fw-bold text-success" v-text="avanceCalidad.procesadas"></span>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="border rounded p-2 text-center">
                                        <small class="d-block text-muted fs-11">Pendientes</small>
                                        <span class="fw-bold text-warning" v-text="avanceCalidad.pendientes"></span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-muted fs-11 mb-3" v-show="avanceCalidad.porLlegar > 0">
                                <i class="ri-information-line me-1 align-middle"></i>
                                Faltan @{{ avanceCalidad.porLlegar }} piezas por entregar de esta orden.
                            </p>
                            <div class="mb-3" v-if="tipo != 'ver'">
                                <label class="form-label">Cantidad a revisar</label>
                                <input class="form-control" type="number" min="1" :max="avanceCalidad.pendientes || null"
                                    placeholder="Ingrese la cantidad de piezas revisadas" v-model="cantidadARevisar">
                                <small class="text-muted fs-11" v-show="hayOpcionesNoEnFormulario">
                                    Con devolución la cantidad no cuenta como revisada: esas piezas se vuelven a revisar cuando regresen.
                                </small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ubicación</label>
                                <input class="form-control" type="text" placeholder="Ingrese Ubicación"
                                    v-model="registroOrden.ubicacion" :disabled="tipo == 'ver'">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Marca Bodega</label>
                                <div class="form-check form-switch form-switch-lg">
                                    <input type="checkbox" class="form-check-input" v-model="registroOrden.marca_bodega"
                                        :checked="registroOrden.marca_bodega == true" :disabled="tipo == 'ver'">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Observaciones</label>
                                <textarea class="form-control" v-model="registroOrden.observaciones" placeholder="Ingrese Observaciones"
                                    :disabled="tipo == 'ver'"></textarea>
                            </div>
                            <h6 v-if="hayOpcionesNoEnFormulario" class="py-3 text-uppercase fw-semibold d-flex align-items-center gap-2 border-top border-top-dashed border-bottom border-bottom-dashed"><i class="ri-arrow-go-back-line text-danger fs-16"></i>
                                Devolución
                            </h6>
                            <div class="mb-3 mt-2"
                                v-if="hayOpcionesNoEnFormulario && registroOrden.cantidad_estructuras == 1">
                                <label class="form-label mb-1">Piezas a devolver</label>
                                <p class="text-muted fs-12 mb-0">
                                    <i class="ri-information-line me-1 align-middle"></i>
                                    La orden tiene una sola pieza; se devolverá automáticamente.
                                </p>
                            </div>

                            <div class="mb-3 mt-2"
                                v-if="hayOpcionesNoEnFormulario && registroOrden.cantidad_estructuras > 1">
                                <label class="form-label mb-1">Piezas a devolver</label>
                                <p class="text-muted fs-12 mb-2">
                                    Marque solo las piezas que va a devolver.
                                </p>

                                <div class="dropdown">
                                    <button type="button" class="btn btn-outline-danger dropdown-toggle w-100 d-flex justify-content-between align-items-center mb-2"
                                        data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                        :id="'dropdownPiezasDevolver_' + (registroOrden.id || registroOrden.orden_produccion || 'tmp')">
                                        <span class="fw-semibold">Ver listado de piezas</span>
                                        <span class="badge bg-danger">
                                            @{{ piezasSeleccionadas }}/@{{ registroOrden.cantidad_estructuras }}
                                        </span>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end w-100 p-0"
                                        :aria-labelledby="'dropdownPiezasDevolver_' + (registroOrden.id || registroOrden.orden_produccion || 'tmp')"
                                        style="min-width: 320px;">
                                        <div class="px-2 py-2 border-bottom bg-white">
                                            <input type="text" class="form-control form-control-sm"
                                                v-model="filtroPiezasDevolver" placeholder="Buscar por orden o numero de ventana">
                                        </div>
                                        <div class="px-2 py-2 bg-light border-bottom">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input" type="checkbox"
                                                        :id="'checkSeleccionarTodasPiezas_' + (registroOrden.id || registroOrden.orden_produccion || 'tmp')"
                                                        v-model="todasSeleccionadas"
                                                        @change="toggleSeleccionarTodos()"
                                                        :disabled="tipo == 'ver'">
                                                    <label class="form-check-label fw-bold"
                                                        :for="'checkSeleccionarTodasPiezas_' + (registroOrden.id || registroOrden.orden_produccion || 'tmp')">
                                                        @{{ todasSeleccionadas ? 'Deseleccionar todas' : 'Seleccionar todas' }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div style="max-height: 300px; overflow-y: auto;">
                                            <div class="px-2 py-2" v-if="!registroOrden.piezas || registroOrden.piezas.length === 0">
                                                <span class="dropdown-item-text text-muted">No hay piezas disponibles</span>
                                            </div>
                                            <div class="px-2 py-2"
                                                v-if="registroOrden.piezas && registroOrden.piezas.length > 0 && piezasFiltradasDevolver.length === 0">
                                                <span class="dropdown-item-text text-muted">No hay resultados para la busqueda</span>
                                            </div>
                                            <div v-for="(pieza, idx) in piezasFiltradasDevolver" :key="idx" class="px-2">
                                                <a class="dropdown-item d-flex justify-content-between align-items-center px-0"
                                                    :class="{ 'disabled': tipo == 'ver' }"
                                                    @click.stop.prevent="tipo != 'ver' && toggleSeleccion(pieza)">
                                                    <div class="form-check mb-0" @click.stop>
                                                        <input class="form-check-input" type="checkbox"
                                                            :id="'checkPiezaDevolver_' + (registroOrden.id || registroOrden.orden_produccion || 'tmp') + '_' + idx"
                                                            v-model="pieza.seleccionado" @change="toggleSeleccion(pieza, true)"
                                                            :disabled="tipo == 'ver'">
                                                        <label class="form-check-label"
                                                            :for="'checkPiezaDevolver_' + (registroOrden.id || registroOrden.orden_produccion || 'tmp') + '_' + idx">
                                                            @{{ registroOrden.orden_produccion + ' - ' + pieza.consecutivo }}
                                                        </label>
                                                    </div>
                                                    <span class="badge" :class="pieza.seleccionado ? 'bg-danger' : 'bg-warning'">
                                                        <i class="ri-check-line text-white" v-if="pieza.seleccionado"></i>
                                                        <i class="ri-subtract-line text-white" v-else></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 mt-2" v-if="hayOpcionesNoEnFormulario">
                                <label class="form-label mb-1">Proceso a devolver</label>
                                <p class="text-muted fs-12 mb-2">
                                    Seleccione el proceso de producción al que se devolverá la orden. Solo puede elegir un proceso.
                                </p>
                                <div class="row g-2">
                                    <div class="col-6" v-for="proceso in procesosDevolucionDisponibles" :key="proceso.valor">
                                        <div class="form-check card-radio card-radio-danger mb-0">
                                            <input type="radio" class="form-check-input"
                                                :name="'procesoDevolucion_' + (registroOrden.id || registroOrden.orden_produccion || 'tmp')"
                                                :id="'procesoDevolucion_' + proceso.valor + '_' + (registroOrden.id || registroOrden.orden_produccion || 'tmp')"
                                                :value="proceso.valor" v-model="procesoDevolucionSeleccionado"
                                                :disabled="tipo == 'ver'">
                                            <label class="form-check-label d-flex align-items-center py-2"
                                                :for="'procesoDevolucion_' + proceso.valor + '_' + (registroOrden.id || registroOrden.orden_produccion || 'tmp')">
                                                <i :class="proceso.icono" class="fs-20 me-2 text-danger"></i>
                                                <span class="fs-13 fw-semibold">@{{ proceso.nombre }}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="infoDevolucion" class="alert alert-border-left mt-3"
                                :class="infoDevolucion.gestionada ? 'alert-success' : 'alert-danger'" role="alert">
                                <div>
                                    <i class="ri-information-line me-1 align-middle"></i>
                                    <span>Devuelta a <strong>@{{ infoDevolucion.procesoNombre }}</strong><template
                                            v-if="infoDevolucion.usuarioDevuelve"> por <strong>@{{ infoDevolucion.usuarioDevuelve }}</strong></template><template
                                            v-if="infoDevolucion.fechaDevuelve"> el @{{ infoDevolucion.fechaDevuelve }}</template>.</span>
                                </div>
                                <div class="mt-1 fs-12">
                                    <template v-if="infoDevolucion.gestionada">
                                        <i class="ri-check-double-line me-1 align-middle"></i>
                                        Gestionada<template v-if="infoDevolucion.usuarioGestiona"> por <strong>@{{ infoDevolucion.usuarioGestiona }}</strong></template><template
                                            v-if="infoDevolucion.fechaGestiona"> el @{{ infoDevolucion.fechaGestiona }}</template>.
                                    </template>
                                    <template v-else>
                                        <i class="ri-time-line me-1 align-middle"></i>
                                        Pendiente de gestión en el proceso.
                                    </template>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="offcanvas-footer border-top" v-show="tipo != 'ver'">
                    <div class="p-2">
                        <button class="btn btn-success w-100" v-show="tipo != 'ver'"
                            @click="GuardarControlMaterial()">Guardar</button>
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
            <div class="modal fade" id="iframeModal" tabindex="-1" role="dialog" aria-labelledby="iframeModalTitle"
                aria-hidden="true" style="width: 100% !important; ">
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
            <div class="modal fade" id="modalAsignarResponsable" data-bs-backdrop="static" data-bs-keyboard="false"
                tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title" id="exampleModalLabel">Ordenes Producción</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-2">
                            <div class="row">
                                <div class="col-12 mb-3 px-3">
                                    <h6>Seleccionar Responsable/s</h6>
                                    <select class="form-control select2" multiple="multiple"
                                        id="sel_asignar_responsables">
                                        <option :value="operario.id" v-for="operario in operariosSupervisores"
                                            v-text="operario.name"></option>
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
                                <div class="row border-bottom  d-flex align-items-center card-radicado mx-1 px-0"
                                    v-for="(item, index) in ordenes_produccion_radicados_seleccionadas">
                                    <div class="col-4 py-2">
                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                            v-text="item.orden_produccion"></p>
                                    </div>
                                    <div class="col-8 py-2 text-center">
                                        <p class=" text-truncate fs-12  mb-0 text-uppercase px-0"
                                            :class="item.nombres_responsables ? 'text-secondary' : 'text-muted'"
                                            v-text="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR'">
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-success btn-sm"
                                @click="AsignarResponsableMultiple">Asignar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modalGenerarEtiquetas" tabindex="-1" role="dialog" aria-labelledby="modalGenerarEtiquetasLabel" aria-hidden="true">
                <div class="modal-dialog modal-fullscreen">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title" id="modalGenerarEtiquetasLabel">Generar Etiquetas</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-0">
                            <div style="max-height: 500px; overflow-y: auto; scrollbar-width: thin;  ">
                                <!-- Accordion Flush Example -->
                                <div class="row mx-1 px-0 mb-3">
                                    <comp-orden-produccion-etiqueta 
                                        v-for="(item, index) in ordenesSelecionadasEtiquetas" 
                                        :key="item.id" 
                                        :item="item" 
                                        :index="index"
                                        :tipos-etiquetas="tipos_etiquetas"
                                        ref="compOrdenProduccionEtiqueta"
                                    >
                                    </comp-orden-produccion-etiqueta>  
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                            <!-- <button type="button" class="btn btn-success btn-sm" @click="GenerarEtiquetaPD2()" >Generar</button> -->
                            <button type="button" class="btn btn-success btn-sm" @click="GenerarEtiquetaPD2_FAST()" >Generar</button>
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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="crossorigin="anonymous"
        referrerpolicy="no-referrer" />
    <style>
        .activeBtnFinalizado {
            color: #ffffff !important;
            /* font-weight: bold !important; */
            background-color: #45cb85 !important;
            /* Success */
        }

        .check-tamano {
            width: 20px;
            height: 20px;
        }

        .card-radio-danger .form-check-input:checked + .form-check-label {
            border-color: #f06548 !important;
        }

        .card-radio-danger .form-check-input:checked + .form-check-label:before {
            color: #f06548;
        }

        .custom-icon .accordion-icon::after {
            background-image: none !important;
            font-family: "Material Design Icons";
            content: "\f0142";
            /* El código del icono */
            font-size: 1.1rem;
            vertical-align: middle;
            /* Asegura la alineación vertical del icono */
            line-height: 1;
            /* Ajuste de la altura de la línea para alinear correctamente */
            position: absolute;
            /* Necesario para posicionar el icono dentro del contenedor del botón */
            left: 1.25rem;
            /* Ubicación horizontal del icono */
            top: 30px !important;
            /* Coloca el icono en el centro vertical del contenedor */
            transform: translateY(-50%);
            /* Ajuste para asegurar que el icono esté perfectamente centrado */
            pointer-events: none;
            /* Evita que el pseudo-elemento interfiera con la interacción */
            transition: top 0.2s ease-in-out;
            /* Añade una transición suave en el cambio de posición */
        }

        .lefticon-accordion .accordion-button:not(.collapsed):after {
            top: 24px !important;
        }

        @media (min-height: 830px) {
            .max-height-class {
                max-height: 45vh !important;
                overflow-y: auto !important;
                scrollbar-width: thin;
                /* Firefox */
            }
        }

        @media (max-height: 829px) {
            .max-height-class {
                max-height: 32vh !important;
                overflow-y: auto !important;
                scrollbar-width: thin;
                /* Firefox */
            }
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
@stop
@section('js')
    {{-- librerias extgernas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E="
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js"
        integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ=="
        crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode/1.5.4/qrcode.min.js"></script>



    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.21/lodash.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-lista-adjuntos.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_calidad/componentes/comp-orden-produccion-etiqueta.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_calidad/componentes/comp-vista-etiquetas.js?v={{ config('app.app_version') }}"></script>



    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_calidad/tools.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-novedades-ordenes.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_calidad/control_calidad.js?v={{ config('app.app_version') }}"></script>
@stop
