@extends('layouts.velzon.master')
@section('title', 'Solicitudes Cotizaciones')
@section('content_header')
    Solicitudes Cotizaciones
@stop
@section('content')
    <div id="app">
        <div id="modal_solicitud" class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-labelledby="mySmallModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <div>
                            <h5 class="modal-title mb-1" id="mySmallModalLabel">Solicitud de Cotización <span class="text-uppercase fw-semibold" v-text="'#' + registroSolicitud.codigo"></span></h5>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge badge-soft-warning text-uppercase" v-if="registroSolicitud.estado == 0">Pendiente</span>
                                <span class="badge badge-soft-secondary text-uppercase" v-if="registroSolicitud.estado == 1">En proceso</span>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Información del negocio -->
                        <div class="card border mb-3">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar-xs flex-shrink-0 me-2">
                                        <div class="avatar-title rounded bg-soft-primary text-primary fs-16"><i class="ri-building-line"></i></div>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <p class="text-muted mb-0 fs-11 text-uppercase">Negocio</p>
                                        <h6 class="mb-0 text-uppercase text-truncate" :title="registroSolicitud.obra" v-text="registroSolicitud.obra"></h6>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-0 fs-11 text-uppercase"><i class="ri-user-3-line me-1"></i>Cliente</p>
                                        <p class="mb-0 text-uppercase" v-text="registroSolicitud.tercero ? registroSolicitud.tercero : 'Sin empresa asignada'"></p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-0 fs-11 text-uppercase"><i class="ri-user-star-line me-1"></i>Asesor</p>
                                        <p class="mb-0 text-uppercase" v-text="registroSolicitud.asesor"></p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-0 fs-11 text-uppercase"><i class="ri-calendar-line me-1"></i>Fecha</p>
                                        <p class="mb-0 text-uppercase" v-text="registroSolicitud.fecha_creacion"></p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="text-muted mb-0 fs-11 text-uppercase"><i class="ri-price-tag-3-line me-1"></i>Tipo cotización</p>
                                        <p class="mb-0 text-uppercase" v-text="registroSolicitud.tipo_cotizacion ? registroSolicitud.tipo_cotizacion : 'Sin definir'"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Gestión de la solicitud -->
                        <div class="card border mb-3">
                            <div class="card-header bg-light border-bottom">
                                <h6 class="card-title mb-0"><i class="ri-flow-chart me-1 align-bottom"></i> Gestión de la solicitud</h6>
                            </div>
                            <div class="card-body">
                                <!-- Paso 1: Asignar presupuestador -->
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="avatar-xs">
                                            <div class="avatar-title rounded-circle" :class="registroSolicitud.presupuestador ? 'bg-success text-white' : 'bg-soft-primary text-primary'">
                                                <i v-if="registroSolicitud.presupuestador" class="ri-check-line fs-15"></i>
                                                <span v-else>1</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="fs-14 mb-1">Asignar presupuestador</h6>
                                        <p class="text-muted fs-12 mb-2">Lo realiza el encargado del proceso.</p>
                                        <div v-if="registroSolicitud.presupuestador">
                                            <span class="badge badge-soft-success fs-12"><i class="ri-user-follow-line me-1"></i><span class="text-uppercase" v-text="registroSolicitud.presupuestador"></span></span>
                                        </div>
                                        <div v-else-if="tipo_user == 'asistentecomercial' || tipo_user == 'admin'" class="d-flex gap-2">
                                            <select id="sel_presupuestador" class="form-control selectSolicitudesCotizaciones">
                                                <option value="0">Seleccione presupuestador...</option>
                                                <option :value="presupuestador.id" class="text-uppercase" v-for="presupuestador in presupuestadores" v-text="presupuestador.name"></option>
                                            </select>
                                            <button type="button" class="btn btn-success text-nowrap" @click="AsignarPresupuestador()"><i class="ri-user-add-line me-1"></i>Asignar</button>
                                        </div>
                                        <p v-else class="text-danger fs-12 mb-0"><i class="ri-error-warning-line me-1"></i>Sin presupuestador asignado</p>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <!-- Paso 2: Crear cotización -->
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="avatar-xs">
                                            <div class="avatar-title rounded-circle bg-soft-primary text-primary">2</div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="fs-14 mb-1">Crear cotización</h6>
                                        <p class="text-muted fs-12 mb-2">El presupuestador inicia la cotización a partir de esta solicitud. El código quedará relacionado automáticamente.</p>
                                        <button v-if="!registroSolicitud.cotizacion_asociada" type="button" class="btn btn-primary" :disabled="!registroSolicitud.presupuestador" @click="AbrirCrearCotizacion" title="Abrir el formulario de creación de cotización en una nueva pestaña">
                                            <i class="ri-add-line me-1"></i>Iniciar cotización
                                        </button>
                                        <span v-else class="badge bg-soft-success text-success fs-12">
                                            <i class="ri-check-line me-1"></i>Cotización iniciada
                                            <template v-if="registroSolicitud.cotizacion_asociada.codigo">· #@{{ registroSolicitud.cotizacion_asociada.codigo }}</template>
                                        </span>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <!-- Paso 3: Código de cotización -->
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <div class="avatar-xs">
                                            <div class="avatar-title rounded-circle" :class="registroSolicitud.codigo_cotizacion ? 'bg-success text-white' : 'bg-soft-primary text-primary'">
                                                <i v-if="registroSolicitud.codigo_cotizacion" class="ri-check-line fs-15"></i>
                                                <span v-else>3</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="fs-14 mb-1">Código de cotización</h6>
                                        <p class="text-muted fs-12 mb-2">Se relaciona automáticamente al crear la cotización desde la solicitud. Puedes editarlo si lo necesitas.</p>
                                        <div v-if="tipo_user == 'presupuestos' || tipo_user == 'jefe_desarrollo' || tipo_user == 'asistentecomercial' || tipo_user == 'admin'" class="d-flex gap-2">
                                            <input type="text" id="input_codigo_cotizacion" v-model="registroSolicitud.codigo_cotizacion" class="form-control" placeholder="Ingrese código de cotización"/>
                                            <button type="button" class="btn btn-success text-nowrap" @click="GuardarCodigoCotizacion()"><i class="ri-save-line me-1"></i>Guardar</button>
                                        </div>
                                        <p v-else class="mb-0 text-uppercase" v-text="registroSolicitud.codigo_cotizacion ? registroSolicitud.codigo_cotizacion : 'Sin código'"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actividad (se puede actualizar en cualquier momento) -->
                        <div class="card border mb-3">
                            <div class="card-body d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar-xs"><div class="avatar-title rounded bg-soft-info text-info fs-16"><i class="ri-loader-2-line"></i></div></div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fs-14 mb-1">Actividad actual</h6>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="badge badge-soft-secondary text-uppercase" v-if="registroSolicitud.estado_presupuesto == 0">Sin actividad</span>
                                        <span class="badge badge-soft-warning text-uppercase" v-if="registroSolicitud.estado_presupuesto == 1">En presupuesto</span>
                                        <span class="badge badge-soft-info text-uppercase" v-if="registroSolicitud.estado_presupuesto == 2">Esperando Precio Proveedor</span>
                                        <span class="badge badge-soft-warning text-uppercase" v-if="registroSolicitud.estado_presupuesto == 3">Esperando Valoración Ingeniería</span>
                                        <span class="badge badge-soft-dark text-uppercase" v-if="registroSolicitud.estado_presupuesto == 4">Esperando Respuesta Asesor</span>
                                        <span class="badge badge-soft-success text-uppercase" v-if="registroSolicitud.estado_presupuesto == 5">Finalizado</span>
                                        <span class="text-muted fs-12">· Puedes actualizarla en cualquier momento</span>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button" class="btn btn-sm btn-outline-primary" @click="EditarEstado()"><i class="ri-pencil-line me-1"></i>Cambiar</button>
                                </div>
                            </div>
                        </div>

                        <!-- Adjuntos -->
                        <div class="card border mb-0">
                            <div class="card-header bg-light border-bottom">
                                <h6 class="card-title mb-0"><i class="ri-attachment-2 me-1 align-bottom"></i> Adjuntos</h6>
                            </div>
                            <div class="card-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label fs-13 fw-semibold mb-1">Documentos de la solicitud</label>
                                <p class="text-muted text-uppercase fs-12 mb-0" v-show="adjuntos_solicitudes.length == 0">Sin adjuntos</p>
                                <div class="vstack gap-2 mt-0">
                                    <div class="border rounded border-dashed p-2" v-for="adjunto in adjuntos_solicitudes">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar-sm">
                                                    <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                        <i class="ri-file-pdf-fill" v-if="adjunto.extension === 'pdf' || adjunto.extension === 'PDF'" style="color: red;"></i>
                                                        <i class="ri-video-line" v-else-if="adjunto.extension === 'mp4'" style="color: yellow;"></i>
                                                        <i class="ri-file-excel-fill" v-else-if="adjunto.extension === 'xlxs' || adjunto.extension === 'xls' || adjunto.extension === 'xlsm' " style="color: green;"></i>
                                                        <i class="ri-folder-fill" v-else-if="adjunto.extension === 'docx'" style="color: blue;"></i>
                                                        <i class="ri-image-2-fill" v-else-if="adjunto.extension === 'png' || adjunto.extension === 'jpg'" style="color: blue;"></i>
                                                        <i class="ri-folder-zip-line" v-else-if="adjunto.extension === 'zip' || adjunto.extension === 'rar'" style="color: blue;"></i>
                                                        <i class="ri-file-ppt-fill" v-else-if="adjunto.extension === 'ppt' || adjunto.extension === 'pptx'" style="color: orange;"></i>
                                                        <i class="ri-file-word-fill" v-else-if="adjunto.extension === 'doc'" style="color: blue;"></i>
                                                        <i class="ri-file-excel-fill" v-else-if="adjunto.extension === 'xlsx'" style="color: green;"></i>
                                                        <i class="ri-file-text-fill" v-else-if="adjunto.extension === 'txt'"></i>
                                                        <i class="ri-file-download-line" v-else-if="adjunto.extension === 'dwg'"></i>
                                                        <i class="ri-file-unknown-fill" v-else></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h5 class="fs-13 mb-1"><a href="#" class="text-body text-truncate d-block">@{{adjunto.nombre_adjunto}}</a></h5>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <div class="d-flex gap-1">
                                                        <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown" style="cursor: pointer; margin-right: 20px">
                                                        <a
                                                            class="shadow-none"
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="ri-more-fill"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item" :href='adjunto.url_adjunto' download target="_blank" rel="noopener noreferrer">
                                                                    <i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar
                                                                </a>
                                                            </li>
                                                            <li v-show="btnMostrar == 'editar'" class="dropdown-divider"></li>
                                                            <li v-show="btnMostrar == 'editar'">
                                                                <a class="dropdown-item" @click="CambiarPdf()">
                                                                    <i class="ri-pencil-line me-2 align-bottom text-muted"></i>Editar
                                                                </a>
                                                            </li>
                                                            <li v-show="btnMostrar == 'editar'" class="dropdown-divider"></li>
                                                            <li>
                                                                <a class="dropdown-item" v-show="btnMostrar == 'editar'" @click="EliminarArchivoAdjunto(adjunto.id_registro, adjunto.url_adjunto)">
                                                                    <i class="ri-delete-bin-5-line me-2 align-bottom text-muted"></i>Eliminar
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="my-3">
                        <div class="row">
                            <label class="form-label fs-13 fw-semibold mb-1">Adjuntar cotización</label>
                            <p class="text-muted fs-12 mb-2">Puedes adjuntar en cualquier momento.</p>
                            <div class="mt-1 d-flex gap-2">
                                <input type="file" :id="'adjunto_cotizacion' + registroSolicitud.id" :name="'adjunto_cotizacion' + registroSolicitud.id" class="form-control" accept=".pdf, image/*, .doc, .docx, .xls, .xlsx, .dwg, .dxf " name="files[]" multiple/>
                                <button type="button" class="btn btn-success btn" @click="SubirAdjuntoCotizacion()">
                                    <i class="ri-file-upload-line"></i>
                                </button>
                            </div>
                            <p class="text-muted text-uppercase mb-0 mt-2" v-show="adjuntos_cotizaciones.length == 0">Sin Adjuntos</p>
                            <div class="vstack gap-2 mt-2">
                                <div class="border rounded border-dashed p-2" v-for="adjunto in adjuntos_cotizaciones">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill" v-if="adjunto.extension === 'pdf' || adjunto.extension === 'PDF'" style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="adjunto.extension === 'mp4'" style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="adjunto.extension === 'xlxs' || adjunto.extension === 'xls' || adjunto.extension === 'xlsm' " style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="adjunto.extension === 'docx'" style="color: blue;"></i>
                                                    <i class="ri-image-2-fill" v-else-if="adjunto.extension === 'png' || adjunto.extension === 'jpg'" style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="adjunto.extension === 'zip' || adjunto.extension === 'rar'" style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill" v-else-if="adjunto.extension === 'ppt' || adjunto.extension === 'pptx'" style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="adjunto.extension === 'doc'" style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="adjunto.extension === 'xlsx'" style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="adjunto.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line" v-else-if="adjunto.extension === 'dwg'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="#" class="text-body text-truncate d-block">@{{adjunto.nombre_adjunto}}</a></h5>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                    <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown" style="cursor: pointer; margin-right: 20px">
                                                    <a
                                                        class="shadow-none"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" :href='adjunto.url_adjunto' download target="_blank" rel="noopener noreferrer">
                                                                <i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar
                                                            </a>
                                                        </li>
                                                        <!-- <li v-show="btnMostrar == 'editar'">
                                                            <a class="dropdown-item" @click="CambiarPdf()">
                                                                <i class="ri-pencil-line me-2 align-bottom text-muted"></i>Editar
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" v-show="btnMostrar == 'editar'" @click="EliminarArchivoAdjunto(adjunto.id_registro, adjunto.url_adjunto)">
                                                                <i class="ri-delete-bin-5-line me-2 align-bottom text-muted"></i>Eliminar
                                                            </a>
                                                        </li> -->
                                                    </ul>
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
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div id="pagina_principal">
            <div class="card" id="div_main">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Solicitudes Cotizaciones</h3>
                        <div class="flex-shrink-0">
                            <div class="btn-group" role="group" aria-label="Formato de visualización">
                                <button type="button" class="btn btn-sm" :class="vista == 'lista' ? 'btn-success' : 'btn-outline-success'" @click="CambiarVista('lista')">
                                    <i class="ri-list-check me-1"></i> Lista
                                </button>
                                <button type="button" class="btn btn-sm" :class="vista == 'kanban' ? 'btn-success' : 'btn-outline-success'" @click="CambiarVista('kanban')">
                                    <i class="ri-layout-grid-line me-1"></i> Kanban
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border-bottom-dashed border-bottom pt-1">
                    <!-- <ul class="nav nav-tabs nav-tabs-custom nav-success mb-0" role="tablist">
                        <li class="nav-item" role="presentation" @click="FiltrarSolicitudesEstado('todos')">
                            <a class="nav-link All py-3 active show" data-bs-toggle="tab" id="All"
                                href="#home1" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-apps-2-line me-1 align-bottom"></i> Todos
                            </a>
                        </li>
                        <li class="nav-item" role="presentation" @click="FiltrarSolicitudesEstado(1)">
                            <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered"
                                href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-add-circle-line me-1 align-bottom"></i> Creado
                                <span
                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                    v-text="contratosCreados" v-if="contratosCreados > 0"> ---- CONTADOR
                                    PENDIENTE ------</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation" @click="FiltrarSolicitudesEstado(2)">
                            <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered"
                                href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-time-line me-1 align-bottom"></i> En Proceso
                                <span
                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                    v-text="contratosCreados" v-if="contratosCreados > 0"> ---- CONTADOR
                                    PENDIENTE ------</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation" @click="FiltrarSolicitudesEstado(3)">
                            <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered"
                                href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Aprobado
                                <span
                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                    v-text="contratosPendiente" v-if="contratosPendiente > 0"> ---- CONTADOR
                                    PENDIENTE ------</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation" @click="FiltrarSolicitudesEstado(4)">
                            <a class="nav-link py-3 Pickups" data-bs-toggle="tab" id="Pickups"
                                href="#pickups" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-close-circle-line me-1 align-bottom"></i> Anulado
                                <span
                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                    v-text="contratosVerificados" v-if="contratosVerificados > 0"> ---- CONTADOR
                                    verificado ------</span>
                            </a>
                        </li>
                        <li class="text-end col-6">
                            <div class="col-12 mt-1">
                                <div class="search-box">
                                    <input type="text" class="form-control search" id="txt_busqueda_solicitud" placeholder="Buscar" @input="BuscarSolicitud()">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                        </li>
                    </ul> -->
                    <div class="row">
                        <div class="col-6 px-0">
                            <ul class="nav nav-tabs nav-tabs-custom nav-success mb-0" role="tablist">
                                <li class="nav-item" role="presentation" @click="FiltrarSolicitudesEstado('todos')">
                                    <a class="nav-link All py-3 active show" data-bs-toggle="tab" id="All" href="#home1" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-apps-2-line me-1 align-bottom"></i> Todos
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="FiltrarSolicitudesEstado(1)">
                                    <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-add-circle-line me-1 align-bottom"></i> Creado
                                        <!-- <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="contratosCreados" v-if="contratosCreados > 0"> ---- CONTADOR PENDIENTE ------</span> -->
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="FiltrarSolicitudesEstado(2)">
                                    <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-time-line me-1 align-bottom"></i> En Proceso
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="FiltrarSolicitudesEstado(3)">
                                    <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Aprobado
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="FiltrarSolicitudesEstado(4)">
                                    <a class="nav-link py-3 Pickups" data-bs-toggle="tab" id="Pickups" href="#pickups" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-close-circle-line me-1 align-bottom"></i> Anulado
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Input de búsqueda alineado a la derecha -->
                        <div class="col-6 text-end mt-1 nav-tabs">
                            <div class="search-box">
                                <input type="text" class="form-control search" id="txt_busqueda_solicitud" placeholder="Buscar" @input="BuscarSolicitud()">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive" style="padding: 1%;" v-show="vista == 'lista'">
                        <table  class="table nowrap dataTable mb-0 table-hover table-striped" style="border-collapse: collapse; border-spacing: 0; width: 100%" id="tabla_solicitudes_cotizaciones">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Negocio</th>
                                    <th>Creador</th>
                                    <th>Presupuestador</th>
                                    <th>Estado</th>
                                    {{-- <th class="all">Acciones</th> --}}
                                </tr>
                            </thead>
                            <tbody class="list form-check-all">
                                <tr v-for="(item, index) in solicitudes_cotizaciones" @click="MostrarSolicitudModal( item.id, 'ver')">
                                    <td class="text-uppercase text-info" style="cursor: pointer;" title="Código" v-text="item.codigo"></td>
                                    <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="formatoFechaTimestamp(item.created_at)"></td>
                                    <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.tercero ? item.tercero : 'No Asignado'"></td>
                                    <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.obra"></td>
                                    <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.nombre_creador"></td>
                                    <td class="text-uppercase" :class="{'text-danger': !item.presupuestador}" style="cursor: pointer;" title="Ver" v-text="item.presupuestador ? item.presupuestador : 'No Asignado'"></td>
                                    <td class="text-uppercase" style="cursor: pointer;" title="Ver">
                                        <span class="badge badge-soft-warning" v-if="item.estado == 0">Pendiente</span>
                                        <span class="badge badge-soft-secondary"  v-if="item.estado == 1">En Proceso</span>
                                    </td>
                                    {{-- <td>
                                        <a class="link-primary" href="#!" style="margin-inline: 5px">
                                            <i class="ri-pencil-line align-middle fs-16"></i>
                                        </a>
                                        <a class="link-danger" href="#!" style="margin-inline: 5px">
                                            <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                                        </a>
                                    </td> --}}
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="pt-3" v-show="vista == 'kanban'">
                        <comp-kanban-solicitudes
                            :solicitudes="solicitudes_cotizaciones"
                            @ver="MostrarSolicitudModal($event, 'ver')">
                        </comp-kanban-solicitudes>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .checkbox-lg {
        transform: scale(1.4);
        transform-origin: center;
    }
    /* ===== Kanban Solicitudes ===== */
    .kanban-board {
        width: 100%;
        min-height: 200px;
    }
    .kanban-col {
        flex: 1 1 0;
        min-width: 0;
    }
    .kanban-col-body {
        min-height: 120px;
        max-height: 65vh;
        overflow-y: auto;
        background-color: var(--vz-light, #f3f6f9);
    }
    .kanban-card {
        cursor: pointer;
        transition: transform .12s ease, box-shadow .12s ease;
    }
    .kanban-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 .3rem .6rem rgba(0,0,0,.12) !important;
    }
</style>
@stop
@section('js')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>

<script src="/js/global.js?v={{ config('app.app_version') }}"></script>
<script src="/js/solicitudes_cotizaciones/tools.js?v={{ config('app.app_version') }}"></script>
<script src="/js/solicitudes_cotizaciones/componentes/comp-kanban-solicitudes.js?v={{ config('app.app_version') }}"></script>
<script src="/js/solicitudes_cotizaciones/solicitudes_cotizaciones.js?v={{ config('app.app_version') }}"></script>
@stop