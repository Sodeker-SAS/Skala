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
                        <h5 class="modal-title" id="mySmallModalLabel">Solicitud</h5>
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
                                <p class="text-uppercase text-muted mb-0" v-text="registroSolicitud.fecha_creacion"></p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label mb-0">Asesor</label>
                                <p class="text-uppercase text-muted mb-0" v-text="registroSolicitud.asesor"></p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label  class="form-label mb-0">Empresa</label>
                                <p class="text-uppercase text-muted mb-0" v-text="registroSolicitud.empresa"></p>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label  class="form-label mb-0">Presupuestador</label>
                                <p v-show="tipo_user != 'asistentecomercial'" class="text-uppercase text-muted mb-0" v-text="registroSolicitud.presupuestador != null ? registroSolicitud.presupuestador : 'Sin Presupuestador Asignado'"></p>
                                <select v-show="tipo_user == 'asistentecomercial' || tipo_user == 'admin'" id="sel_presupuestador" class="form-control select2Solicitudes">
                                    <option :value="item.id" v-for="item in presupuestador" v-text="item.nombre"></option>
                                </select>
                            </div>
                            {{-- <div class="col-md-6 mb-3">
                                <label  class="form-label">Estado</label>
                                <select name="" id="sel_estado_recargos" class="form-select accionRecargo accion">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div> --}}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-sm btn-success" @click="GuardarRecargo()">Guardar</button>
                        <button type="button" class="btn btn-sm btn-success" @click="ActualizarRecargo()">Actualizar</button>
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
                                <button class="btn btn-sm btn-success" @click="Nuevo()">
                                    <i class="fas fa-plus"></i>&nbsp;Nuevo
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border-bottom-dashed border-bottom">
                    <form>
                        <div class="row g-3">
                            <div class="col-9">
                                <div class="search-box">
                                    <input type="text" class="form-control search" id="txt_busqueda" placeholder="Buscar">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-3">
                                <select name="" id="sel_search_estado_table" class="form-select">
                                    <option value="">Seleccione...</option>
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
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
                                <th>Negocio</th>
                                <th>Fecha</th>
                                <th>Presupuestador</th>
                                <th>Asesor</th>
                                <th>Empresa</th>
                                {{-- <th>Estado</th> --}}
                                <th class="all">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                            <tr v-for="(item, index) in solicitudes_cotizaciones" @click="MostrarSolicitud( item.id, 'ver')">
                                <td style="cursor: pointer;" title="Ver">@{{index + 1}}</td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.obra"></td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.fecha_creacion"></td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.presupuestador ? item.presupuestador : 'No Asignado'"></td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.asesor"></td>
                                <td class="text-uppercase" style="cursor: pointer;" title="Ver" v-text="item.tercero"></td>
                                {{-- <td class="text-uppercase" style="cursor: pointer;" title="Ver">
                                    <span class="badge badge-soft-success" v-if="item.estado == 1">Activo</span>
                                    <span class="badge badge-soft-danger"  v-if="item.estado == 0">Inactivo</span>
                                </td> --}}
                                <td>
                                    <a class="link-primary" href="#!" style="margin-inline: 5px">
                                        <i class="ri-pencil-line align-middle fs-16"></i>
                                    </a>
                                    <a class="link-danger" href="#!" style="margin-inline: 5px">
                                        <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                                    </a>
                                </td>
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
<script src="/js/solicitudes_cotizaciones/solicitudes_cotizaciones.js?v={{ config('app.app_version') }}"></script>
@stop