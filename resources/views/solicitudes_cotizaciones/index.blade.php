@extends('layouts.velzon.master')
@section('title', 'Solicitudes Cotizaciones')
@section('content_header')
    Solicitudes Cotizaciones
@stop
@section('content')
    <div id="app">
        <div id="modal_solicitud" class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-labelledby="mySmallModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xs">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-soft-success">
                        <h5 class="modal-title" id="mySmallModalLabel">Solicitud Cotización</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label mb-0">Negocio</label>
                                <p class="text-uppercase text-muted mb-0" v-text="registroSolicitud.obra"></p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label  class="form-label mb-0">Fecha</label>
                                <p class="text-uppercase text-muted mb-0" v-text="convertirFechaMostrar(registroSolicitud.fecha_creacion)"></p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label mb-0">Asesor</label>
                                <p class="text-uppercase text-muted mb-0" v-text="registroSolicitud.asesor"></p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label  class="form-label mb-0">Empresa</label>
                                <p class="text-uppercase text-muted mb-0" v-text="registroSolicitud.tercero ? registroSolicitud.tercero : 'Sin Empresa Asignada'"></p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label mb-0">Presupuestador</label>
                                <p v-show="tipo_user != 'asistentecomercial' || (tipo_user == 'asistentecomercial' && estado_solicitud_cotizacion != 1)" class="text-uppercase text-muted mb-0" v-text="registroSolicitud.presupuestador != null ? registroSolicitud.presupuestador : 'Sin Presupuestador Asignado'"></p>
                                <div v-show="tipo_user == 'asistentecomercial' && estado_solicitud_cotizacion == 1" class="mt-1">
                                    <select id="sel_presupuestador" class="form-control selectSolicitudesCotizaciones">
                                        <option value="0">Seleccione...</option>
                                        <option :value="presupuestador.id" class="text-uppercase" v-for="presupuestador in presupuestadores" v-text="presupuestador.name"></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label mb-0">Adjunto</label>
                                <p class="text-muted text-uppercase mb-0" v-show="adjuntos_solicitudes.length == 0">Sin Adjuntos</p>
                                <div class="vstack gap-2 mt-0">
                                    <div class="border rounded border-dashed p-2" v-for="adjunto in adjuntos_solicitudes">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar-sm">
                                                    <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                        <i class="ri-file-pdf-fill" v-if="adjunto.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                        <i class="ri-video-line" v-else-if="adjunto.extension === 'mp4'" style="color: yellow;"></i>
                                                        <i class="ri-file-excel-fill" v-else-if="adjunto.extension === 'xlxs' || adjunto.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                        <i class="ri-folder-fill" v-else-if="adjunto.extension === 'docx'" style="color: blue;"></i>
                                                        <i class="ri-image-2-fill" v-else-if="adjunto.extension === 'png' || adjunto.extension === 'jpg'" style="color: blue;"></i>
                                                        <i class="ri-folder-zip-line" v-else-if="adjunto.extension === 'zip' || adjunto.extension === 'rar'" style="color: blue;"></i>
                                                        <i class="ri-file-ppt-fill" v-else-if="adjunto.extension === 'ppt' || adjunto.extension === 'pptx'" style="color: orange;"></i>
                                                        <i class="ri-file-word-fill" v-else-if="adjunto.extension === 'doc'" style="color: blue;"></i>
                                                        <i class="ri-file-excel-fill" v-else-if="adjunto.extension === 'xlsx'" style="color: green;"></i>
                                                        <i class="ri-file-text-fill" v-else-if="adjunto.extension === 'txt'"></i>
                                                        <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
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
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        <button v-show="tipo_user == 'asistentecomercial' && estado_solicitud_cotizacion == 1" type="button" class="btn btn-sm btn-success" @click="AsignarPresupuestador()">Asignar Presupuestador</button>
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
                            <div class="d-flex gap-2 flex-wrap">
                                {{-- <button class="btn btn-sm btn-success" @click="Nuevo()">
                                    <i class="fas fa-plus"></i>&nbsp;Nuevo
                                </button> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border-bottom-dashed border-bottom">
                    <form>
                        <div class="row g-3">
                            <div class="col-9">
                                <div class="search-box">
                                    <input type="text" class="form-control search" id="txt_busqueda_solicitud" placeholder="Buscar" @input="BuscarSolicitud()">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-3">
                                <select name="" id="sel_search_estado_table" class="form-select selectSolicitudes">
                                    <option value="0">Seleccione...</option>
                                    <option :value="clasificacion.id" class="text-uppercase" v-for="clasificacion in clasificaciones_cotizaciones" v-text="clasificacion.nombre"></option>
                                </select>
                            </div>
                        </div>
                        <!--end row-->
                    </form>
                </div>
                <div style="padding: 1%;">
                    <table  class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%" id="tabla_solicitudes_cotizaciones">
                        <thead class="text-muted table-light">
                            <tr>
                                <th>Código</th>
                                <th>Fecha</th>
                                <th>Empresa</th>
                                <th>Negocio</th>
                                <th>Asesor</th>
                                <th>Presupuestador</th>
                                <th>Estado</th>
                                {{-- <th class="all">Acciones</th> --}}
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            <tr v-for="(item, index) in solicitudes_cotizaciones" @click="MostrarSolicitud( item.id, 'ver')">
                                <td style="cursor: pointer;" title="Ver">@{{index + 1}}</td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="convertirFechaMostrar(item.fecha_creacion)"></td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.tercero ? item.tercero : 'No Asignado'"></td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.obra"></td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.asesor"></td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.presupuestador ? item.presupuestador : 'No Asignado'"></td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver">
                                    <span class="badge badge-soft-primary" v-if="item.estado_presupuesto == 1">Creado</span>
                                    <span class="badge badge-soft-secondary"  v-if="item.estado_presupuesto == 2">En Cotización</span>
                                    <span class="badge badge-soft-info"  v-if="item.estado_presupuesto == 3">Esperando Precio Proveedor</span>
                                    <span class="badge badge-soft-warning"  v-if="item.estado_presupuesto == 4">Esperando Valoración Ingeniería</span>
                                    <span class="badge badge-soft-dark"  v-if="item.estado_presupuesto == 5">Esperando Respuesta Asesor</span>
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
<script src="/js/solicitudes_cotizaciones/solicitudes_cotizaciones.js?v={{ config('app.app_version') }}"></script>
@stop