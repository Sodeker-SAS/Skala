@extends('layouts.velzon.master')
@section('title', 'Control Vidrio')
@section('content_header')
    Listado Control Vidrio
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
                                Control Vidrio
                            </h4>
                        </div>
                    </div>
                </div>
                <div id="listado-control-vidrio">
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
                                                    v-text="control_vidrioold.length"></span>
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
                                                    v-text="control_vidrioold.filter(item => item.estado == 1).length"></span>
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
                                                    v-text="control_vidrioold.filter(item => item.estado == 2).length"></span>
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
                                                    v-text="control_vidrioold.filter(item => item.estado == 3).length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="devolucion" data-bs-toggle="tab" href="#home4devolucion" role="tab"
                                                aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                                @click="CambiarNav('devolucion')"
                                                :class="{ 'active': estadoActivo == 'devolucion' }">
                                                <i class="ri-repeat-fill me-1 align-bottom"></i>&nbsp;Devolución &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_vidrioold.filter(item => item.estado == 4).length"></span>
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
                                <div class="btn-group">
                                    <button type="button"
                                        class="btn btn-soft-info btn-sm d-inline-flex align-items-center me-1 gap-1 px-2 py-1 rounded-pill border border-info-subtle shadow-sm dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="ri-download-2-line fs-17"></i><span class="fw-medium">Generar</span>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item d-flex align-items-center"
                                            @click="GenerarExcelControlVidrio()" style="cursor: pointer;">
                                            <i class="ri-file-excel-2-line me-1 fs-15 text-success"></i>&nbsp;Excel
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item d-flex align-items-center" @click="GenerarPdfVidrio()"
                                            style="cursor: pointer;">
                                            <i class="ri-file-pdf-line fs-15 me-1 text-danger"></i>&nbsp;PDF
                                        </a>
                                    </div>
                                </div>
                                <button type="button"
                                    class="btn btn-soft-success btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-success-subtle shadow-sm me-1"
                                    @click="AbrirOffCanvasAdjuntos(null , true)" data-bs-toggle="tooltip"
                                    data-bs-placement="top" title="Buscar Plano"><i
                                        class="ri-file-search-line fs-17"></i><span class="fw-medium">Planos</span></button>
                                <button type="button"
                                    class="btn btn-soft-primary btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-primary-subtle shadow-sm"
                                    @click="MostrarFiltros()" data-bs-toggle="tooltip" data-bs-placement="top"
                                    title="Mostrar Filtros"><i class="ri-filter-3-line fs-17"></i><span
                                        class="fw-medium">Filtros</span></button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-1 p-3" id="filtros" v-show="mostrarFiltros">
                        <div class="row">
                            <div class="col">
                                <label class="label-control">Consecutivo</label>
                                <input type="number" id="txt_consecutivo_filtro" class="form-control" placeholder="Código consecutivo" @keyup.enter="FiltrarOrdenesVidrio()">
                            </div>
                            <div class="col">
                                <label class="label-control">Cod radicado</label>
                                <input type="number" id="txt_cod_rad_filtro" class="form-control"
                                    placeholder="Código radicado" @keyup.enter="FiltrarOrdenesVidrio()">
                            </div>
                            <div class="col">
                                <label class="label-control">Obra</label>
                                <div class="d-flex">
                                    <select id="sel_obra" class="form-control select2Filtro"
                                        @keyup.enter="FiltrarOrdenesVidrio()">
                                        <option value="todos">Todos</option>
                                        <option :value="item.id_obra" v-for="item in obras" v-text="item.nombre_obra"></option>
                                    </select>
                                    <button type="button" class="btn btn-primary mx-3" @click="FiltrarOrdenesVidrio()">
                                        <i class=" ri-search-line me-1 align-bottom"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body px-1 pt-0">
                            <div id="tabla-control-vidrio">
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
                                    <div class="col-4 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Radicado</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Estado</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Tipo</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                        <h6 class="mb-0 ">Adjuntos</h6>
                                    </div>
                                </div>
                                <div class="row border-bottom card-radicado mx-1 px-0"
                                    v-for="(item, index) in control_vidrio" style="cursor: pointer;">
                                    <div class="col-2 sticky-column py-2" @click="MostrarControlVidrio(item.id,'pc')">
                                        <div class="row">
                                            <div class="col-2 px-0 d-flex align-items-center justify-content-center">
                                                <div class="form-check mt-0">
                                                    <input class="form-check-input check-tamano" type="checkbox"
                                                        :value="item.id" v-model="idsSeleccionados" @click.stop>
                                                </div>
                                            </div>
                                            <div class="col-10 align-items-center" style="cursor: pointer;">
                                                <h5 class="fs-13 text-truncate my-2 text-info" v-text="item.consecutivo">
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 d-flex align-items-center py-2"
                                        @click="MostrarControlVidrio(item.id,'pc')">
                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                            v-text="convertirFechaMostrar(item.fecha)" style="cursor:pointer;"></p>
                                    </div>
                                    <div class="col-4 align-items-center py-2" style="cursor:pointer;"
                                        @click="MostrarControlVidrio(item.id,'pc')">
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
                                    <div class="col-1 d-flex align-items-center py-2"
                                        @click="MostrarControlVidrio(item.id,'pc')">
                                        <span class="badge bg-soft-info  text-info"
                                            v-show="item.estado == 1">Creado</span>
                                        <span class="badge bg-soft-warning text-warning" v-show="item.estado == 2">En
                                            Proceso</span>
                                        <span class="badge bg-soft-success text-success"
                                            v-show="item.estado == 3">Finalizado</span>
                                        <span class="badge bg-soft-danger text-danger"
                                            v-show="item.estado == 4">Devolución</span>
                                    </div>
                                    <div class="col-1 d-flex align-items-center py-2"
                                        @click="MostrarControlVidrio(item.id,'pc')">
                                        <span class="text-success text-uppercase"
                                            v-show="item.tipo_radicado == 1">Fabricación</span>
                                        <span class="text-warning text-uppercase"
                                            v-show="item.tipo_radicado == 2">Requisición</span>
                                        <span class="text-danger text-uppercase"
                                            v-show="item.tipo_radicado == 3">Reposición</span>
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
                <div id="listado-control-vidrio-lines"style="display:none;">
                    <div class="card mb-1" style="position: sticky; top: 0; z-index: 11;">
                        <div class="card-body">
                            <div class="row">
                                <div class=" col-2 align-content-center">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Consecutivo No</h6>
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
                                            <h6 class="mb-0">Fecha Creación</h6>
                                        </div>
                                        <div class="col-12">
                                            <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                v-text="convertirFechaMostrar(registro.fecha)"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="align-content-center col-2">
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
                                <div class="col-3 align-content-center">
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
                                <div class="col-1 align-content-center">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Tipo</h6>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-success text-uppercase"
                                                v-show="registro.tipo_radicado == 1">Fabricación</span>
                                            <span class="text-warning text-uppercase"
                                                v-show="registro.tipo_radicado == 2">Requisición</span>
                                            <span class="text-danger text-uppercase"
                                                v-show="registro.tipo_radicado == 3">Reposición</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-content-center">
                                    <div class="btn-group shadow" role="group"
                                        aria-label="Button group with nested dropdown">
                                        <div class="btn-group" role="group">
                                            <button id="btnGroupDrop1" type="button"
                                                class="btn btn-sm btn-primary waves-effect waves-light shadow-none dropdown-toggle d-flex align-items-center"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                Exportar
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                                <li @click="DescargarPDFVidrios()"><a class="dropdown-item"
                                                        style="cursor: pointer;"><i
                                                            class="ri-file-pdf-line me-2"></i>PDF</a></li>
                                                <li @click="GenerarExcelControlVidrio()"><a class="dropdown-item"
                                                        style="cursor: pointer;"><i
                                                            class="ri-file-excel-line me-2"></i>Excel</a></li>
                                            </ul>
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
                                <button class="btn btn-sm btn-success d-flex align-items-center ms-auto me-3"
                                    @click="FinalizarVidrioMultiple()"
                                    v-if="countSeleccionados > 0 && mostrarBtnFinalizar">
                                    <span class="badge bg-danger me-2 my-1">@{{ countSeleccionados }}</span>
                                    <i class="ri-check-fill fs-15"></i>
                                    &nbsp; Finalizar Vidrio
                                </button>
                                <button type="button" class="btn btn-secondary btn-label waves-effect right waves-light"
                                    v-if="countSeleccionados > 0" @click="AbrirModalAsignarResponsable()">
                                    <span class="badge bg-danger me-2">@{{ countSeleccionados }}</span>
                                    <i class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>
                                    Asignar Responsable/s
                                </button>

                            </div>
                        </div>
                        <div class="card-body px-1 py-2">
                            <div clas="row">
                                <div class="col-12 mb-3">
                                    {{-- <label class="form-label">Buscar</label> --}}
                                    <div class="search-box">
                                        <input type="text" class="form-control search" id="txt_busqueda_datatable"
                                            placeholder="Buscar" @keyup="Buscar()">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion custom-accordionwithicon max-height-class">
                                <div class="accordion" id="accordionWithicon">
                                    <div class="accordion-item shadow alert-border-left" :class="getClassOrden(orden)"
                                        v-for="orden in ordenes_produccion_radicados">
                                        <h2 class="accordion-header "
                                            :class="{ 'bg-soft-danger': orden.estado_vidrio == 3 && orden.actividad != 0 }"
                                            id="accordionWithicon">
                                            <button class="accordion-button py-2" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse"
                                                aria-expanded="false" aria-controls="collapse">
                                                <div class="d-flex flex-wrap align-items-center w-100 gap-3">
                                                    <div>
                                                        <div class="form-check mt-1 ms-2">
                                                            <input type="checkbox" id="Checkbox"
                                                                class="form-check-input fs-17"
                                                                v-model="orden.todos_seleccionados"
                                                                @change="SeleccionarTodosOrden(orden.id)"
                                                                v-show="orden.consolidado_vidrios.some(ref => ref.estado != 2) && orden.actividad != 0 && (tipoUser == 'admin' || tipoUser == 'supervisor_vidrio')">
                                                        </div>
                                                    </div>
                                                    <div class="mx-auto">
                                                        <h5 class="fs-13 text-truncate mb-1 text-center"
                                                            :class="orden.orden_produccion == 'Sin Orden' ? 'text-danger' : ''"
                                                            v-text="orden.orden_produccion"></h5>
                                                        <p class="text-muted mb-0 text-center">Código Orden</p>
                                                    </div>
                                                    <div class="mx-auto">
                                                        <h5 class="fs-13 text-truncate mb-1 text-center"
                                                            :class="orden.orden_produccion == 'Sin Orden' ? 'text-danger' : ''"
                                                            v-text="completarConCeros(orden.numero_estructura)"></h5>
                                                        <p class="text-muted mb-0 text-center">Estructura</p>
                                                    </div>
                                                    <div class="mx-auto">
                                                        <h5 class="fs-13 text-truncate mb-1 text-center"
                                                            :class="orden.orden_produccion == 'Sin Orden' ? 'text-danger' : ''"
                                                            v-text="FormatearNumeroMostrar(CalcularTotalMetros(orden))">
                                                        </h5>
                                                        <p class="text-muted mb-0 text-center">Total Mts²</p>
                                                    </div>
                                                    <div class="mx-auto d-flex align-items-center gap-1">
                                                        <span class="badge bg-soft-danger text-danger"
                                                            v-show="orden.estado_vidrio == 3 && orden.actividad != 0">Devolución</span>
                                                        <span
                                                            :class="['btn btn-sm mt-0 position-relative', CantidadNovedadesPendientesVidrio(orden) > 0 ? 'btn-info' : 'btn-soft-info']"
                                                            v-show="orden.id"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Novedades"
                                                            @click.stop.prevent="AbrirOffcanvasNovedadesVidrio(orden)">
                                                            <i class="ri-chat-3-line fs-15"></i>
                                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                                                v-show="CantidadNovedadesPendientesVidrio(orden) > 0"
                                                                v-text="CantidadNovedadesPendientesVidrio(orden)">
                                                            </span>
                                                        </span>
                                                        <span class="btn btn-soft-secondary btn-sm mt-0"
                                                            v-show="orden.estado_vidrio == 3 && orden.actividad != 0"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Gestionar Devolución"
                                                            @click.stop.prevent="AbrirOffCanvasDevolucionVidrio(orden)">
                                                            <i class="ri-repeat-fill fs-15"></i>
                                                        </span>
                                                    </div>

                                                </div>
                                            </button>
                                        </h2>
                                        <div class="accordion-collapse collapse show" :id="'collapse' + orden.id"
                                            aria-labelledby="headingOne" data-bs-parent="#accordionWithicon">
                                            <div class="accordion-body px-2">
                                                <div class="row border-bottom card-radicado mx-2">
                                                    <div class="col-2 align-items-center text-center pb-2 px-1">
                                                        <div class="row">
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center">
                                                            </div>
                                                            <div class="col-10">
                                                                <h4 class="fs-13 my-1">Composición</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-2 text-center pb-2 px-1">
                                                        <div class="row">
                                                            <div
                                                                class="col-8 d-flex align-items-center justify-content-center">
                                                                <h4 class="fs-13 my-1 ">Color</h4>
                                                            </div>
                                                            <div
                                                                class="col-4 d-flex align-items-center justify-content-center">
                                                                <h4 class="fs-13 my-1">Esp</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4 text-center pb-2 px-1">
                                                        <div class="row">
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center">
                                                                <h4 class="fs-13 my-1">Cant.</h4>
                                                            </div>
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center">
                                                                <h4 class="fs-13 my-1">Pendiente</h4>
                                                            </div>
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center">
                                                                <h4 class="fs-13 my-1">Ancho</h4>
                                                            </div>
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center">
                                                                <h4 class="fs-13 my-1">Alto</h4>
                                                            </div>
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center">
                                                                <h4 class="fs-13 my-1">DT</h4>
                                                            </div>
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center">
                                                                <h4 class="fs-13 my-1">Mts²</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-3 text-center pb-2 px-1">
                                                        <div class="row">
                                                            <div
                                                                class="col-4 d-flex align-items-center justify-content-center px-1">
                                                                <h4 class="fs-13 my-1">Despacho</h4>
                                                            </div>
                                                            <div
                                                                class="col-5 d-flex align-items-center justify-content-center px-1">
                                                                <h4 class="fs-13 my-1">Fecha Entrega</h4>
                                                            </div>
                                                            <div class="col-3 d-flex align-items-center  px-1">
                                                                <h4 class="fs-13 my-1">Estado</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-1 text-center pb-2 px-1">
                                                        <h4 class="fs-13 my-1">Acciones</h4>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom card-radicado mx-2 px-0 align-items-center"
                                                    v-for="item in orden.consolidado_vidrios">
                                                    <div class="col-2 align-items-center text-center py-2 px-1">
                                                        <div class="row">
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center">
                                                                <div class="form-check mt-1 ms-2">
                                                                    <input type="checkbox" id="Checkbox"
                                                                        class="form-check-input fs-17"
                                                                        v-model="item.seleccionado"
                                                                        v-show="item.estado != 2 && orden.actividad != 0 && (tipoUser == 'admin' || tipoUser == 'supervisor_vidrio')"
                                                                        @change="SeleccionarDetalleOrden(orden.id,item.id)">
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="col-10 d-flex align-items-center justify-content-center">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="item.composicion" data-toggle="tooltip"
                                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    :aria-label="item.composicion"
                                                                    :data-bs-original-title="item.composicion"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-2  align-items-center">
                                                        <div class="row ">
                                                            <div
                                                                class="col-8 d-flex align-items-center justify-content-center">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="item.color" data-toggle="tooltip"
                                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    :aria-label="item.color"
                                                                    :data-bs-original-title="item.color"></p>
                                                            </div>
                                                            <div
                                                                class="col-4 d-flex align-items-center justify-content-center px-1">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="item.esp"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4  align-items-center px-1">
                                                        <div class="row ">
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center px-1">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="FormatearNumeroMostrar(item.cantidad)"></p>
                                                            </div>
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center px-1">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="FormatearNumeroMostrar(item.cantidad - item.total_vidrio)">
                                                                </p>
                                                            </div>
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center px-1">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="FormatearNumeroMostrar(item.ancho)"></p>
                                                            </div>
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center px-1">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="FormatearNumeroMostrar(item.alto)"></p>
                                                            </div>
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center px-1">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="FormatearNumeroMostrar(item.dt)"></p>
                                                            </div>
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center px-1">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="FormatearNumeroMostrar(item.metros_cuadrados)">
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-3 align-items-center px-1">
                                                        <div class="row">
                                                            <div
                                                                class="col-4 d-flex align-items-center justify-content-center px-1">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="item.despacho"></p>
                                                            </div>
                                                            <div
                                                                class="col-5 d-flex align-items-center justify-content-center px-1">
                                                                <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                                    v-text="convertirFechaMostrar(item.fecha_entrega)"></p>
                                                            </div>
                                                            <div class="col-3 d-flex align-items-center  px-1">
                                                                <span class="badge bg-soft-warning my-2  text-warning"
                                                                    v-show="item.estado != 2 && orden.actividad != 0">Pendiente</span>
                                                                <span class="badge bg-soft-success my-2 text-success"
                                                                    v-show="item.estado == 2  && orden.actividad != 0">Finalizado</span>
                                                                <span class="badge bg-soft-danger my-2 text-danger"
                                                                    v-show="orden.actividad == 0">Anulado</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-1 d-flex align-items-center justify-content-center px-1">
                                                        <button class="btn btn-soft-info btn-sm me-1"
                                                            v-show="item.estado != 2 && (tipoUser == 'supervisor_vidrio' || tipoUser == 'admin'  ) && orden.actividad != 0"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Responsable"
                                                            @click="AbrirCanvasControlVidrio(item,orden,'responsable')"><i
                                                                class="ri-group-line fs-15"></i></button>
                                                        <button class="btn btn-soft-danger btn-sm mt-0 me-1"
                                                            v-show="item.estado != 2 && item.ids_responsables && item.ids_responsables.length > 0  && (tipoUser == 'supervisor_vidrio' || tipoUser == 'admin'  ) && orden.actividad != 0"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Parcial"
                                                            @click="AbrirCanvasControlVidrio(item,orden,'parcial')">
                                                            <i class="ri-close-fill fs-15"></i>
                                                        </button>
                                                        <button class="btn btn-soft-success btn-sm mt-0"
                                                            v-show="item.estado != 2 && item.ids_responsables && item.ids_responsables.length > 0  && (tipoUser == 'supervisor_vidrio' || tipoUser == 'admin' ) && orden.actividad != 0"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Pendiente" @click="GuardarDetalleControlVidrio(item)">
                                                            <i class="ri-check-fill fs-15"></i>
                                                        </button>
                                                        <button class="btn btn-soft-dark btn-sm" v-show="item.estado == 2"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Ver"
                                                            @click="AbrirCanvasControlVidrio(item,orden,'ver')"><i
                                                                class="ri-eye-line fs-13"></i></button>
                                                        {{-- <button class="btn btn-soft-dark btn-sm" v-show="item.estado == 2" data-bs-toggle="tooltip" data-bs-placement="top" title="Ver" @click="AbrirCanvasControlVidrio(item,orden,'ver')"><i class="ri-eye-line fs-13"></i></button> --}}
                                                    </div>
                                                </div>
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
                <div id="listado-control-vidrio-movil">
                    <div class="row" style="position: sticky; top: 0; z-index: 11;">
                        <div class="col-12 px-1">
                            <div class="card mb-1" id="card-movil">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 col-md-10 px-0 mb-3">
                                            <button type="button" @click="CambiarNav('todos')"
                                                :class="['btn btn-sm rounded-pill btn-light waves-effect py-2',
                                                    { activeBtnFinalizado: estadoActivo == 'todos' }
                                                ]">
                                                Todos
                                            </button>
                                            <button type="button" @click="CambiarNav('creado')"
                                                :class="['btn btn-sm rounded-pill btn-light waves-effect',
                                                    { activeBtnFinalizado: estadoActivo == 'creado' }
                                                ]">
                                                Creado
                                                <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                    v-text="control_vidrioold.filter((item) => item.estado == 1).length"></span>
                                            </button>

                                            <button type="button" @click="CambiarNav('en_proceso')"
                                                :class="['btn btn-sm rounded-pill btn-light waves-effect',
                                                    { activeBtnFinalizado: estadoActivo == 'en_proceso' }
                                                ]">
                                                En Proceso
                                                <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                    v-text="control_vidrioold.filter((item) => item.estado == 2).length"></span>
                                            </button>

                                            <button type="button" @click="CambiarNav('finalizado')"
                                                :class="['btn btn-sm rounded-pill btn-light waves-effect py-2',
                                                    { activeBtnFinalizado: estadoActivo == 'finalizado' }
                                                ]">
                                                Finalizado
                                            </button>

                                            <button type="button" @click="CambiarNav('devolucion')"
                                                :class="['btn btn-sm rounded-pill btn-light waves-effect',
                                                    { activeBtnFinalizado: estadoActivo == 'devolucion' }
                                                ]">
                                                Devolución
                                                <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                    v-text="control_vidrioold.filter((item) => item.estado == 4).length"></span>
                                            </button>

                                            <button type="button" @click="CambiarNav('novedades_pendientes')"
                                                :class="['btn btn-sm rounded-pill btn-light waves-effect',
                                                    { activeBtnFinalizado: estadoActivo == 'novedades_pendientes' }
                                                ]">
                                                Novedades
                                                <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                    v-text="radicadosConNovedadesPendientes"></span>
                                            </button>

                                        </div>
                                        <div class="col-12 col-md-2 d-flex justify-content-end align-items-center gap-1">
                                            <div class="btn-group">
                                                <button type="button"
                                                    class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 me-1 rounded-pill border border-info-subtle shadow-sm dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="ri-download-2-line fs-17"></i><span class="fw-medium">Generar</span>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item d-flex align-items-center"
                                                        @click="GenerarExcelControlVidrio()" style="cursor: pointer;">
                                                        <i class="ri-file-excel-2-line me-1 fs-15 text-success"></i>&nbsp;Excel
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item d-flex align-items-center"
                                                        @click="GenerarPdfVidrio()" style="cursor: pointer;">
                                                        <i class="ri-file-pdf-line fs-15 text-danger"></i>&nbsp;PDF
                                                    </a>
                                                </div>
                                            </div>
                                            <button type="button"
                                                class="btn btn-soft-success btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-success-subtle shadow-sm"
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
                            <div class="card mb-1 p-3" id="filtros" v-show="mostrarFiltros">
                                <div class="row">
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="label-control">Consecutivo</label>
                                        <input type="number" id="txt_consecutivo_filtro" class="form-control" placeholder="Código consecutivo" @keyup.enter="FiltrarOrdenesVidrio()">
                                    </div>
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="label-control">Cod radicado</label>
                                        <input type="number" id="txt_cod_rad_filtro" class="form-control"
                                            placeholder="Código radicado" @keyup.enter="FiltrarOrdenesVidrio()">
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="row">
                                            <div class="col-9 pe-0">
                                                <label class="label-control">Obra</label>
                                                <select id="sel_obra" class="form-control select2Filtro"
                                                    @keyup.enter="FiltrarOrdenesVidrio()">
                                                    <option value="todos">Todos</option>
                                                    <option :value="item.id_obra" v-for="item in obras" v-text="item.nombre_obra"></option>
                                                </select>
                                            </div>
                                            <div class="col-3 pe-0 mt-auto">
                                                <button type="button" class="btn btn-primary "
                                                    @click="FiltrarOrdenesVidrio()">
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
                                            <div class="row border-bottom card-radicado mx-0 px-0"
                                                v-for="item in control_vidrio" style="cursor: pointer;">
                                                <div class="col-4 py-2 px-2"
                                                    @click="MostrarControlVidrio(item.id,'movil')">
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
                                                <div class="col-3 align-items-center text-center py-2  px-0"
                                                    @click="MostrarControlVidrio(item.id,'movil')">
                                                    <p class="fs-12 text-muted text-truncate my-2 text-uppercase"
                                                        v-text="convertirFechaMostrar(item.fecha)"></p>
                                                </div>
                                                <div class="col-3 align-items-center text-center py-2  px-0"
                                                    @click="MostrarControlVidrio(item.id,'movil')">
                                                    <span class="badge bg-soft-info my-2 text-info"
                                                        v-show="item.estado == 1">Creado</span>
                                                    <span class="badge bg-soft-warning my-2 text-warning"
                                                        v-show="item.estado == 2">En Proceso</span>
                                                    <span class="badge bg-soft-success my-2 text-success"
                                                        v-show="item.estado == 3">Finalizado</span>
                                                    <span class="badge bg-soft-danger my-2 text-danger"
                                                        v-show="item.estado == 4">Devolución</span>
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
                <div id="listado-control-vidrio-lines-movil" style="display:none;">
                    <div class="row" style="position: sticky; top: 0; z-index: 11;">
                        <div class="col-12 px-1">
                            <div class="card mb-1">
                                <div class="card-header p-1">
                                    <a style="cursor: pointer; position: absolute; left: 10px; top: 50%; transform: translateY(-50%);"
                                        class="d-flex align-items-center text-muted fs-14" @click="Volver('movil')">
                                        <i class="ri ri-arrow-left-s-line fs-20"></i>
                                        <span class="ms-1">Volver</span>
                                    </a>
                                    <h5 class="text-center my-2">Control Vidrio</h5>
                                </div>
                            </div>
                            <div class="card mb-1" v-if="countSeleccionados > 0">
                                <div class="card-header p-2">
                                    <div class="d-flex align-items-center">
                                        <div class="ms-auto d-flex gap-2">
                                            <div v-if="mostrarBtnFinalizar">
                                                <button class="btn btn-sm btn-success d-flex align-items-center me-1"
                                                    @click="FinalizarVidrioMultiple()">
                                                    <span class="badge bg-danger me-2 my-1">@{{ countSeleccionados }}</span>
                                                    <i class="ri-check-fill fs-15"></i>
                                                    &nbsp; Finalizar Vidrio
                                                </button>
                                            </div>
                                            <div>
                                                <button type="button"
                                                    class="btn btn-secondary btn-label waves-effect right waves-light"
                                                    @click="AbrirModalAsignarResponsable()">
                                                    <span class="badge bg-danger me-2">@{{ countSeleccionados }}</span>
                                                    <i
                                                        class="ri-arrow-right-s-line label-icon align-middle fs-16 ms-2"></i>
                                                    Asignar Responsable/s
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header border border-bottom-dashed"
                                    style="position: sticky; top: 0; z-index: 10;">
                                    <div class="d-flex align-items-center">
                                        <h3 class="card-title mb-0 flex-grow-1">Ordenes Producción</h3>
                                        <div class="btn-group shadow" role="group"
                                            aria-label="Button group with nested dropdown">
                                            <div class="btn-group" role="group">
                                                <button id="btnGroupDrop1" type="button"
                                                    class="btn btn-sm btn-primary waves-effect waves-light shadow-none dropdown-toggle d-flex align-items-center"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    Exportar
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                                    <li @click="DescargarPDFVidrios()"><a class="dropdown-item"
                                                            style="cursor: pointer;"><i
                                                                class="ri-file-pdf-line me-2"></i>PDF</a></li>
                                                    <li @click="GenerarExcelControlVidrio()"><a class="dropdown-item"
                                                            style="cursor: pointer;"><i
                                                                class="ri-file-excel-line me-2"></i>Excel</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body px-1">
                                    <div clas="row">
                                        <div class="col-12 mb-3">
                                            {{-- <label class="form-label">Buscar</label> --}}
                                            <div class="search-box">
                                                <input type="text" class="form-control search"
                                                    id="txt_busqueda_datatable" placeholder="Buscar" @keyup="Buscar()">
                                                <i class="ri-search-line search-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion lefticon-accordion custom-accordionwithicon"
                                        style="max-height: 78vh; overflow-y: auto;" id="accordionWithicon">
                                        <div class="accordion" id="accordionWithicon">
                                            <div class="accordion-item shadow alert-border-left"
                                                :class="getClassOrden(orden)"
                                                v-for="orden in ordenes_produccion_radicados">
                                                <h2 class="accordion-header alert-light alert-border-left"
                                                    :class="{ 'bg-soft-danger': orden.estado_vidrio == 3 && orden.actividad != 0 }">
                                                    <button class="accordion-button py-2" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#collapse"
                                                        aria-expanded="false" aria-controls="collapse">
                                                        <div class="d-flex flex-wrap align-items-center w-100 gap-3">
                                                            <div class="mx-auto">
                                                                <h5 class="fs-13 text-truncate mb-1 text-center"
                                                                    v-text="orden.orden_produccion"></h5>
                                                                <p class="text-muted mb-0 text-center">Código Orden</p>
                                                            </div>
                                                            <div class="mx-auto">
                                                                <h5 class="fs-13 text-truncate mb-1 text-center"
                                                                    v-text="completarConCeros(orden.numero_estructura)">
                                                                </h5>
                                                                <p class="text-muted mb-0 text-center">Estructura</p>
                                                            </div>
                                                            <div class="mx-auto d-flex align-items-center gap-1">
                                                                <span
                                                                    :class="['btn btn-sm mt-0 position-relative', CantidadNovedadesPendientesVidrio(orden) > 0 ? 'btn-info' : 'btn-soft-info']"
                                                                    v-show="orden.id"
                                                                    @click.stop.prevent="AbrirOffcanvasNovedadesVidrio(orden)">
                                                                    <i class="ri-chat-3-line fs-15"></i>
                                                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                                                        v-show="CantidadNovedadesPendientesVidrio(orden) > 0"
                                                                        v-text="CantidadNovedadesPendientesVidrio(orden)">
                                                                    </span>
                                                                </span>
                                                                <span class="btn btn-soft-secondary btn-sm mt-0"
                                                                    v-show="orden.estado_vidrio == 3 && orden.actividad != 0"
                                                                    @click.stop.prevent="AbrirOffCanvasDevolucionVidrio(orden)">
                                                                    <i class="ri-repeat-fill fs-15"></i>
                                                                </span>
                                                            </div>
                                                            <div class="ms-auto">
                                                                <div class="form-check mt-0 ">
                                                                    <input
                                                                        class="form-check-input input-check check-tamano"
                                                                        type="checkbox" type="checkbox"
                                                                        v-model="orden.todos_seleccionados"
                                                                        @change="SeleccionarTodosOrden(orden.id)"
                                                                        v-show="orden.consolidado_vidrios.some(ref => ref.estado != 2) && orden.actividad != 0 && (tipoUser == 'admin' || tipoUser == 'supervisor_vidrio')">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </button>
                                                </h2>
                                                <div class="accordion-collapse collapse show" :id="'collapse' + orden.id"
                                                    aria-labelledby="headingOne" data-bs-parent="#accordionWithicon">
                                                    <div class="accordion-body px-2">
                                                        <div v-for="(item, index) in orden.consolidado_vidrios"
                                                            :key="index">
                                                            <div class="mb-3">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-center">
                                                                    <div>
                                                                        <h6 class="text-muted me-2">Composición: <span
                                                                                class="text-dark">@{{ item.composicion }}</span>
                                                                        </h6>
                                                                    </div>
                                                                    <div class="form-check mt-0 pe-2 me-1"
                                                                        v-show="item.estado != 2 && orden.actividad != 0 && (tipoUser == 'admin' || tipoUser == 'supervisor_vidrio')">
                                                                        <input
                                                                            class="form-check-input input-check check-tamano "
                                                                            type="checkbox" type="checkbox"
                                                                            v-model="item.seleccionado"
                                                                            @change="SeleccionarDetalleOrden(orden.id,item.id)">
                                                                    </div>
                                                                </div>
                                                                <div class="px-2">
                                                                    <div class="row">
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Color: <span
                                                                                    class="text-dark">@{{ item.color }}</span>
                                                                            </h6>
                                                                        </div>
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Esp: <span
                                                                                    class="text-dark">@{{ item.esp }}</span>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Cantidad: <span
                                                                                    class="text-dark">@{{ FormatearNumeroMostrar(item.cantidad) }}</span>
                                                                            </h6>
                                                                        </div>
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Pendiente: <span
                                                                                    class="text-dark">@{{ FormatearNumeroMostrar(item.cantidad - item.total_vidrio) }}</span>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Ancho: <span
                                                                                    class="text-dark">@{{ FormatearNumeroMostrar(item.ancho) }}</span>
                                                                            </h6>
                                                                        </div>
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Alto: <span
                                                                                    class="text-dark">@{{ FormatearNumeroMostrar(item.alto) }}</span>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Mts²: <span
                                                                                    class="text-dark">@{{ FormatearNumeroMostrar(item.metros_cuadrados) }}</span>
                                                                            </h6>
                                                                        </div>
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Despacho: <span
                                                                                    class="text-dark">@{{ item.despacho }}</span>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6 px-1">
                                                                            <div class="d-flex align-items-center mb-3">
                                                                                <h6 class="text-muted">Estado:</h6> <span
                                                                                    class="badge bg-soft-warning text-warning ms-2 mb-1"
                                                                                    v-show="item.estado != 2">Pendiente</span>
                                                                                <span
                                                                                    class="badge bg-soft-success text-success ms-2 mb-1"
                                                                                    v-show="item.estado == 2">Finalizado</span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Fecha Entrega: <span
                                                                                    class="text-dark">@{{ convertirFechaMostrar(item.fecha_entrega) }}</span>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex align-items-center">
                                                                    <div class=" px-1"
                                                                        :class="item.estado != 2 && item.ids_responsables &&
                                                                            item.ids_responsables.length > 0 ? 'col-4' :
                                                                            'col-12'"
                                                                        v-show="item.estado != 2  && (tipoUser == 'supervisor_vidrio' || tipoUser == 'admin') && orden.actividad != 0">
                                                                        <button class="btn btn-soft-info btn-sm  w-100"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-placement="top" title="Responsable"
                                                                            @click="AbrirCanvasControlVidrio(item,orden,'responsable')"><i
                                                                                class="ri-group-line fs-15"></i></button>
                                                                    </div>
                                                                    <div class="col-4 px-1"
                                                                        v-show="item.estado != 2 && item.ids_responsables && item.ids_responsables.length > 0  && (tipoUser == 'supervisor_vidrio' || tipoUser == 'admin'  ) && orden.actividad != 0">
                                                                        <button
                                                                            class="btn btn-soft-danger btn-sm mt-0  w-100"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-placement="top" title="Parcial"
                                                                            @click="AbrirCanvasControlVidrio(item,orden,'parcial')">
                                                                            <i class="ri-close-fill fs-15"></i>
                                                                        </button>
                                                                    </div>
                                                                    <div class="col-4 px-1"
                                                                        v-show="item.estado != 2 && item.ids_responsables && item.ids_responsables.length > 0  && (tipoUser == 'supervisor_vidrio' || tipoUser == 'admin'  ) && orden.actividad != 0">
                                                                        <button
                                                                            class="btn btn-soft-success btn-sm mt-0 w-100"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-placement="top" title="Pendiente"
                                                                            @click="GuardarDetalleControlVidrio(item)">
                                                                            <i class="ri-check-fill fs-15"></i>
                                                                        </button>
                                                                    </div>
                                                                    <div class="col-12 px-1" v-show="item.estado == 2">
                                                                        <button class="btn btn-soft-dark btn-sm w-100"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-placement="top" title="Ver"
                                                                            @click="AbrirCanvasControlVidrio(item,orden,'ver')"><i
                                                                                class="ri-eye-line fs-13"></i></button>
                                                                    </div>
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
                    </div>
                </div>
            </div>
            <div tabindex="-1" id="canvasControlVidrio" aria-labelledby="offcanvasRightLabel"
                class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog"
                data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100 d-flex align-items-center justify-content-start">
                        <h5 id="offcanvasRightLabel" class="m-0"
                            v-text="'Código Orden - '+registroControl.orden_produccion"></h5>
                    </div>
                    <button type="button" data-bs-dismiss="offcanvas" aria-label="Close"
                        class="btn-close text-reset"></button>
                </div>
                <div class="offcanvas-body px-3">
                    <h6 class="text-muted mb-2 text-uppercase fw-semibold" v-if="accion != 'parcial'">Información General
                    </h6>
                    <div class="row" v-if="accion != 'parcial'">
                        <div class="col-12 border-bottom mb-2 pt-2">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">Composición: <span
                                            class="text-end text-wrap text-muted "
                                            v-text="registroControl.composicion"></span></h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 border-bottom mb-2">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">Color: <span
                                            class="text-uppercase  text-truncate text-wrap text-muted mb-1"
                                            v-text="registroControl.color"></span></h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 border-bottom mb-2">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">Esp:<span class="text-uppercase text-wrap text-muted "
                                            v-text="registroControl.esp"></span></h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 border-bottom mb-2">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">Cant.: <span
                                            class="text-uppercase text-wrap text-muted mb-1"
                                            v-text="FormatearNumeroMostrar(registroControl.cantidad)"></span></h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 border-bottom mb-2">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">Pendiente: <span
                                            class="text-uppercase text-wrap text-muted mb-1"
                                            v-text="FormatearNumeroMostrar(registroControl.cantidad - registroControl.total_vidrio)"></span>
                                    </h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 border-bottom mb-2">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">Ancho:<span
                                            class="text-uppercase text-wrap text-muted mb-1"
                                            v-text="FormatearNumeroMostrar(registroControl.ancho)"></span></h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 border-bottom mb-2">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">Alto: <span
                                            class="text-uppercase text-wrap text-muted mb-1"
                                            v-text="FormatearNumeroMostrar(registroControl.alto)"></span></h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 border-bottom mb-2">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">DT: <span
                                            class="text-uppercase text-wrap text-muted mb-1"
                                            v-text="registroControl.dt"></span></h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 border-bottom mb-2">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">Mts²: <span
                                            class="text-uppercase text-wrap text-muted mb-1"
                                            v-text="FormatearNumeroMostrar(registroControl.metros_cuadrados)"></span></h6>

                                </div>
                            </div>
                        </div>

                        <div class="col-6 border-bottom mb-2 ">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">Fecha: <span
                                            class="text-uppercase text-wrap text-muted mb-1"
                                            v-text="convertirFechaMostrar(registroControl.fecha_entrega)"></p>
                                    </h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 border-bottom mb-2">
                            <div class="row align-items-start">
                                <div class="my-2 col-12">
                                    <h6 style="font-weight: 600;">Despacho: <span
                                            class="text-uppercase text-wrap text-muted mb-1"
                                            v-text="registroControl.despacho"></span></h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 border-bottom mb-3 ">
                            <h6 class="mb-2" style="font-weight: 600;">Responsable/s:</h6>
                            <div v-if="registroControl.estado != 2 && registroControl.actividad != 0">
                                <select id="sel_responsables" class="form-control select2Vidrio" multiple="multiple">
                                    <option :value="operario.id" v-for="operario in operariosVidrio"
                                        v-text="operario.name"></option>
                                </select>
                                <button class="btn btn-soft-success btn-sm mt-2 py-2 fs-14 w-100 mb-2"
                                    @click="AsignarResponsableVidrio()">
                                    Asignar Responsable/s
                                </button>
                            </div>
                            <h6><span class="text-muted fs-13 mb-1 text-uppercase px-0"
                                    v-if="registroControl.estado == 2 || registroControl.actividad == 0"
                                    v-text="registroControl.nombres_responsables"></span></h6>
                        </div>
                    </div>

                    <comp-control-vidrio v-if="mostrarComponente && accion != 'responsable'" :referencia="registroControl"
                        :fecha="registro.fecha"></comp-control-vidrio>
                </div>
                <div class="offcanvas-footer border-top">
                    <div class=" p-2">
                        <button class="btn btn-light w-100" data-bs-dismiss="offcanvas"
                            aria-label="Close">Cerrar</button>
                    </div>
                </div>
            </div>
            <div tabindex="-1" id="canvasDevolucionVidrio" aria-labelledby="offcanvasDevolucionLabel"
                class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog"
                data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100 d-flex align-items-center justify-content-start">
                        <h5 id="offcanvasDevolucionLabel" class="m-0"
                            v-text="'Código Orden - ' + registroDetalleLine.orden_produccion"></h5>
                    </div>
                    <button type="button" data-bs-dismiss="offcanvas" aria-label="Close"
                        class="btn-close text-reset"></button>
                </div>
                <div class="offcanvas-body px-3 pt-0">
                    <comp-motivos-devolucion
                        :motivos="registroDetalleLine.formulario_calidad"
                        :piezas="registroDetalleLine.piezas_devolucion"
                    ></comp-motivos-devolucion>
                </div>
                <div class="offcanvas-footer border-top">
                    <div class="p-2">
                        <button class="btn btn-success w-100 mb-2" @click="ReenviarDevolucionesVidrio()"
                            v-show="registroDetalleLine.estado_vidrio == 3">Reenviar Devolución</button>
                        <button class="btn btn-light w-100" data-bs-dismiss="offcanvas"
                            aria-label="Close">Cerrar</button>
                    </div>
                </div>
            </div>
            <div tabindex="-1" id="canvasNovedadesVidrio" aria-labelledby="offcanvasNovedadesLabel"
                class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog"
                data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100 align-items-center justify-content-start">
                        <h5 id="offcanvasNovedadesLabel" class="m-0"
                            v-text="'Novedades - ' + registroDetalleLine.orden_produccion"></h5>
                    </div>
                    <button type="button" data-bs-dismiss="offcanvas" aria-label="Close"
                        class="btn-close text-reset"></button>
                </div>
                <comp-novedades-ordenes
                    v-if="mostrarComponenteNovedades"
                    :id-orden-produccion="registroDetalleLine.id"
                    :proceso="'7'"
                    @actualizar-pendientes="ActualizarNovedadesPendientesVidrio"
                ></comp-novedades-ordenes>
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
                                    <select id="sel_responsables_vidrio" class="form-control " multiple="multiple">
                                        <option :value="operario.id" v-for="operario in operariosVidrio"
                                            v-text="operario.name"></option>
                                    </select>
                                </div>
                            </div>
                            <div class="accordion custom-accordionwithicon max-height-class">
                                <div class="accordion" id="accordionWithicon">
                                    <div class="accordion-item shadow alert-border-left" :class="getClassOrden(orden)"
                                        v-for="orden in ordenes_produccion_radicados_seleccionados">
                                        <h2 class="accordion-header " id="accordionWithicon">
                                            <button class="accordion-button py-2" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse"
                                                aria-expanded="false" aria-controls="collapse">
                                                <div class="d-flex flex-wrap align-items-center w-100 gap-3">
                                                    <div class="mx-auto">
                                                        <h5 class="fs-13 text-truncate mb-1 text-center"
                                                            v-text="orden.orden_produccion"></h5>
                                                        <p class="text-muted mb-0 text-center">Código Orden</p>
                                                    </div>
                                                    <div class="mx-auto">
                                                        <h5 class="fs-13 text-truncate mb-1 text-center"
                                                            v-text="completarConCeros(orden.numero_estructura)"></h5>
                                                        <p class="text-muted mb-0 text-center">Estructura</p>
                                                    </div>
                                                    <div class="mx-auto">
                                                        <h5 class="fs-13 text-truncate mb-1 text-center"
                                                            v-text="FormatearNumeroMostrar(CalcularTotalMetros(orden))">
                                                        </h5>
                                                        <p class="text-muted mb-0 text-center">Total Mts²</p>
                                                    </div>
                                                </div>
                                            </button>
                                        </h2>
                                        <div class="accordion-collapse collapse show" :id="'collapse' + orden.id"
                                            aria-labelledby="headingOne" data-bs-parent="#accordionWithicon">
                                            <div class="accordion-body p-2">
                                                <div class="row border-bottom card-radicado mx-1">
                                                    <div class="col-4 text-center pb-2 px-1">
                                                        <h4 class="fs-13 my-1">Composición</h4>
                                                    </div>
                                                    <div class="col-2 text-center pb-2 px-1">
                                                        <h4 class="fs-13 my-1 ">Color</h4>
                                                    </div>
                                                    <div class="col-6 text-center pb-2 px-1">
                                                        <h4 class="fs-13 my-1 ">Responsable/s</h4>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom card-radicado mx-1 px-0"
                                                    v-for="item in orden.consolidado_vidrios">
                                                    <div class="col-4 text-center py-2">
                                                        <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                            v-text="item.composicion"></p>
                                                    </div>
                                                    <div class="col-2 text-center py-2">
                                                        <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                                            v-text="item.color"></p>
                                                    </div>
                                                    <div class="col-6 text-center py-2">
                                                        <p class=" text-truncate fs-12 mb-0 text-uppercase px-0"
                                                            :class="item.nombres_responsables ? 'text-secondary' : 'text-muted'"
                                                            v-text="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR' ">
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-success btn-sm"
                                @click="AsignarResponsablesMultiplesVidrio()">Asignar</button>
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
                            <comp-lista-adjuntos
                                :nombre-carpeta="'Planos producción'"
                                :adjuntos="(registro.adjuntos || []).filter(item => item.tipo_documento == 2)"
                                :modulo="'control-ensamble'"
                                ref="listaAdjuntos">
                            </comp-lista-adjuntos>
                            <comp-lista-adjuntos
                                :nombre-carpeta="'Consolidado cristal'"
                                :adjuntos="(registro.adjuntos || []).filter(item => item.tipo_documento == 7)"
                                :modulo="'control-ensamble'"
                                ref="listaAdjuntosCristal">
                            </comp-lista-adjuntos>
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
                max-height: 48vh !important;
                overflow-y: auto !important;
                scrollbar-width: thin;
                /* Firefox */
            }
        }

        @media (max-height: 829px) {
            .max-height-class {
                max-height: 36vh !important;
                overflow-y: auto !important;
                scrollbar-width: thin;
                /* Firefox */
            }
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"
        integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-lista-adjuntos.js?v={{ config('app.app_version') }}"></script>


    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-motivos-devolucion.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-novedades-ordenes.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_vidrio/componentes/comp-control-vidrio.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_vidrio/control_vidrio.js?v={{ config('app.app_version') }}"></script>
@stop
