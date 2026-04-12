@extends('layouts.velzon.master')
@section('title', 'Ingreso Personal')
@section('content_header')
    Ingreso Personal
@stop
@section('content')
<div  id="app">
    <div id="pagina_principal">
        <div class="card w-100 vh-100 mb-0">
            <div class="card-header px-0 pb-0 border-bottom-0" id="encabezado_personal" style="position: fixed; width: 100%; z-index: 1000; background: #02224a; ">
                <div class="row g-3">
                    <div class="card  text-white m-0 pt-3 pb-2 text-center" style="background: #02224a;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div @click="Volver()" style="cursor:pointer;">
                                <i class="ri-arrow-left-s-line" style="font-size: 32px; "></i>
                            </div>
                            <div class="flex-grow-1 text-center pe-1">
                                <h5 class="m-0 text-white" v-text="nombre_obra"></h5>
                                <span class="fs-14" v-text="FormatearFecha(fecha_actual)"></span>
                            </div>
                            <div class="pe-2" @click="MostrarBuscar()" id="btn_buscar_personal">
                                <i class="ri-search-line search-icon fs-24"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-2 mt-0"  v-if="mostrarBuscar">
                        <div class="search-box px-1 mx-1">
                            <input type="text" class="form-control" id="txt_buscar_personal" @keyup="BuscarPersonal()" placeholder="Buscar">
                            <i class="ri-search-line search-icon"></i>
                        </div>
                    </div>
                    <table class="table align-middle table-nowrap mt-1 mb-0">
                        <thead class="table-light"  >
                            <tr>
                                <th scope="col" class="text-start fs-16 fw-bold" colspan="1">
                                    <span class="fs-14 text-muted ms-2" v-text="'Personas en obra: '+totalIngresos"></span>
                                </th>
                                <th scope="col" class="text-center fs-16 fw-bold" colspan="1">
                                    <span class="fs-14 text-muted">Hora</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-body px-0" id="listado_personal">
                <table class="table align-middle table-nowrap mb-0">
                    <tbody>
                        <tr v-for="item in ingresos" style="cursor:pointer;" @click="MostrarPersonal(item)">
                            <th scope="row" class="px-1">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 pe-2">
                                        <div class="avatar-xs" style="height: 2.7rem;width: 2.7rem;">
                                            <img src="imagenes/icon-user.jpg" alt="" class="avatar-xs rounded-circle" style="height: 2.7rem;width: 2.7rem;">
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="text-truncate text-uppercase contactlist-name mb-0 fs-13" v-text="item.nombre"></p>
                                        <p class="text-truncate text-muted contactlist-name fs-13 mb-0" v-text="item.identificacion"></p>
                                    </div>
                                </div>
                            </th>
                            <th scope="row">
                                <div class="d-flex flex-column align-items-center">
                                    <p class="text-truncate text-muted contactlist-name mb-0 fs-12" v-text="FormatoHora12(item.hora_ingreso)"></p>
                                    <p class="text-truncate text-muted contactlist-name mb-0 fs-12" v-if="item.hora_salida" v-text="FormatoHora12(item.hora_salida)"></p>
                                    <span class="badge bg-soft-warning mt-1 text-warning" v-if="!item.hora_salida && item.tipo != 2">En Obra</span>
                                    <span class="badge bg-soft-danger mt-1 text-danger" v-if="item.tipo == 2">Ausente</span>
                                </div>
                            </th>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
        {{-- <div class="customizer-setting d-block" @click="NuevoIngresoPersonal()">
            <div class="btn-success rounded-pill shadow-lg btn btn-icon btn-lg p-2" style="height: calc(2.5rem + 1.5em + 2px); width: calc(2.5rem + 1.5em + 2px);">
                <i class='ri-add-line' style="font-size: 2.5rem"></i>
            </div>
        </div> --}}
        <div class="customizer-setting d-flex flex-column align-items-center">
            <!-- Botón rojo: Registrar Ausencia -->
            <div class="btn-danger rounded-pill shadow-lg btn btn-icon btn-lg p-2 mb-2"
                style="height: calc(2.5rem + 1.5em + 2px); width: calc(2.5rem + 1.5em + 2px); cursor: pointer;"
                @click="RegistrarAusenciaPersonal()">
                <i class="ri-user-unfollow-line" style="font-size: 2rem"></i>
            </div>
            <!-- Botón verde: Nuevo Ingreso -->
            <div class="btn-success rounded-pill shadow-lg btn btn-icon btn-lg p-2"
                style="height: calc(2.5rem + 1.5em + 2px); width: calc(2.5rem + 1.5em + 2px); cursor: pointer;"
                @click="NuevoIngresoPersonal()">
                <i class="ri-user-add-line" style="font-size: 2rem"></i>
            </div>
        </div>

        <div tabindex="-1" id="canvasNuevoIngreso" aria-labelledby="offcanvasRightLabel" class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="offcanvas-header " :class="btnNostrar == 'Nuevo' ? 'bg-light' : 'bg-soft-danger'">
                <div class="d-flex w-100 d-flex align-items-center justify-content-start">
                    <h5 id="offcanvasRightLabel" class="m-0">@{{ btnNostrar == 'Nuevo' ? 'Ingreso' : 'Ausencia' }} Personal</h5>
                </div>
                <button type="button" data-bs-dismiss="offcanvas" aria-label="Close" class="btn-close text-reset"></button>
            </div>
            <div class="offcanvas-body">
                <div class="row" v-show="btnNostrar != 'NuevaAusencia'">
                    <div class="col-12 text-center mb-3">
                        <h5 class="form-label">Hora Actual</h5>
                        <h5 class="text-muted text-uppercase" v-text="FormatoHora12(hora_ingreso)"></h5>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-3">
                        <!-- <span  class="float-end text-decoration-underline">
                            <button type="button" class="btn btn-sm btn-ghost-success waves-effect waves-light fs-13" @click="NuevoPersonal()"><i class="fas fa-plus"></i> Nuevo</button>
                        </span> -->
                        <h5 class="form-label">Personal</h5>
                        <input class="form-control" id="autoCompletePersonal" type="search" dir="ltr" spellcheck=false autocorrect="off" autocomplete="off" autocapitalize="off" maxlength="2048" tabindex="1">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-3" v-show="btnNostrar == 'NuevaAusencia'">
                        <h5 class="form-label">Novedad</h5>
                        <textarea class="form-control" v-model="registroPersonal.novedad"  placeholder="Ingrese novedad"></textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <h5 class="form-label">Observaciones</h5>
                        <textarea class="form-control" v-model="registroPersonal.observaciones" rows="3" placeholder="Ingrese observaciones"></textarea>
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer border-top p-2 text-center">
                <div class="row">
                    <div class="col-12 d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-success waves-effect waves-light w-100" @click="GuardarIngresoPersonal()" v-show="btnNostrar == 'Nuevo'">Guardar</button>
                        <button type="button" class="btn btn-danger waves-effect waves-light w-100" @click="GuardarAusenciaPersonal()" v-show="btnNostrar == 'NuevaAusencia'">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="offcanvas offcanvas-end hide" tabindex="-1" id="offcanvas_mostrar_personal" aria-labelledby="offcanvasRightLabel" aria-modal="true" role="dialog" >
            <div class="offcanvas-body profile-offcanvas p-0">
                <div class="team-cover">
                    <img :src="imagen_fondo_azul" alt="" class="img-fluid">
                    <!-- <img src="imagenes/fondo_azul_grisaceo.jpeg" alt="" class="img-fluid"> -->
                </div>
                <div class="p-1 pb-4 pt-0">
                    <div class="team-settings">
                        <div class="row g-0">
                            <div class="col-12">
                                <div class="btn nav-btn p-1">
                                    <button type="button" class="btn-close btn-close-white fs-18" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <div class="p-3 text-center">
                    <img src="imagenes/icon-user.jpg" alt="" class="avatar-lg rounded-circle img-thumbnail object-fit-cover">
                </div>

                <div class="pt-0 p-3">
                    <h5 class="fs-15 mb-2">Información Personal</h5>
                    <div class="mb-3">
                        <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Nombre</p>
                        <h6 class="text-uppercase" v-text="registroPersonal.nombre_personal"></h6>
                    </div>
                    <div class="mb-3">
                        <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Identificación</p>
                        <h6 v-text="registroPersonal.identificacion"></h6>
                    </div>
                    <div class="mb-3" v-show="registroPersonal.tipo != 2">
                        <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Fecha Ingreso</p>
                        <h6 v-text="FormatearFecha(registroPersonal.fecha_ingreso)"></h6>
                    </div>
                    <div class="mb-3" v-show="registroPersonal.tipo != 2">
                        <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Hora Ingreso</p>
                        <h6 v-text="FormatoHora12(registroPersonal.hora_ingreso)"></h6>
                    </div>
                    <div class="mb-3" v-show="registroPersonal.fecha_salida && registroPersonal.tipo != 2">
                        <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Fecha Salida</p>
                        <h6 v-text="FormatearFecha(registroPersonal.fecha_salida)"></h6>
                    </div>
                    <div class="mb-3" v-show="registroPersonal.hora_salida && registroPersonal.tipo != 2">
                        <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Hora Salida</p>
                        <h6 v-text="FormatoHora12(registroPersonal.hora_salida)"></h6>
                    </div>
                    <div class="mb-3" v-show="!registroPersonal.hora_salida && registroPersonal.tipo != 2">
                        <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Hora Actual</p>
                        <h6 v-text="FormatoHora12(hora_ingreso)"></h6>
                    </div>
                    <div class="mb-3" v-show="registroPersonal.tipo == 2">
                        <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Novedad</p>
                        <h6 v-text="registroPersonal.novedad"></h6>
                    </div>
                    <div class="mb-3">
                        <p class="text-muted text-uppercase fw-medium fs-12 mb-1">Observaciones</p>
                        <h6 v-text="registroPersonal.observaciones"></h6>
                    </div>
                </div>
            </div>
            <div class="offcanvas-footer border-top p-2 text-center" v-show="!registroPersonal.hora_salida && registroPersonal.tipo != 2">
                <div class="row">
                    <div class="col-12 d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-danger waves-effect waves-light w-100" @click="ReportarSalida()">Reportar Salida</button>
                    </div>
                </div>
            </div>
        </div>
        <comp-modal-cargo
            :modulo="'menuIngresoPersonal'"
            ref="compModalCargo"
        ></comp-modal-cargo>
        <comp-modal-empresa
            :modulo="'menuIngresoPersonal'"
            ref="compModalEmpresa"
        ></comp-modal-empresa>
        <comp-modal-personal
        :modulo="'menuIngresoPersonal'"
        ref="compModalPersonal"
        ></comp-modal-personal>

    </div>
</div>
@stop
@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.9/dist/css/autoComplete.02.min.css">
    <style>
        #topnav-hamburger-icon {
            display: none;
        }
        .topbar-head-dropdown {
            display: none;
        }
        .container-fluid{
            padding: 0px !important;
        }
        .page-content{
            padding-left: 0px !important;
            padding-top: 70px !important;
            padding-right: 0px !important;
        }
        #back-to-top{
            display: none !important;
        }
        .autoComplete_wrapper>input {
            width: 22rem !important;
            height: 3rem !important;
        }
        #autoCompletePersonal::placeholder {
            font-size: 1rem !important; /* Aumenta el tamaño del texto del placeholder */
        }

        .customizer-setting {
            bottom: 15px !important;
            right: 15px !important;
        }


    </style>
@stop
@section('js')
{{-- librerias externas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@tarekraafat/autocomplete.js@10.2.9/dist/autoComplete.min.js"></script>

<!-- <script src="{{ URL::asset('build/js/app.js') }}"></script> -->
<script src="/js/global.js?v={{ config('app.app_version') }}"></script>
<script src="/js/cargos/componentes/comp-modal-cargo.js?v={{ config('app.app_version') }}"></script>
<script src="/js/empresas/componentes/comp-modal-empresa.js?v={{ config('app.app_version') }}"></script>
<script src="/js/personal/componentes/comp-modal-personal.js?v={{ config('app.app_version') }}"></script>
<script src="/js/menu_ingreso_personal/tools.js?v={{ config('app.app_version') }}"></script>
<script src="/js/menu_ingreso_personal/menu_ingreso_personal.js?v={{ config('app.app_version') }}"></script>
@stop
