@extends('layouts.velzon.master')
@section('title', 'Produccion')
@section('content_header')
    Programación producción
@stop

@section('content')
    <div  id="app">
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            
            <div class="offcanvas-header bg-light">
                <div class="d-flex w-100">
                    <h5 id="offcanvasRightLabel m-0">Control órden -</h5>&nbsp;
                    <h5 id="offcanvasRightLabel m-0" v-text="ordenProduccionSeleccionada.orden_produccion"></h5>
                </div>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <comp-lista-ordenes-produccion
                    :key="ordenProduccionSeleccionada.id"
                    :orden="ordenProduccionSeleccionada"
                    :adjuntos-planos-produccion="adjuntosPlanosProduccion"
                    :adjuntos-consolidado-accesorios="adjuntosConsolidadoAccesorios"
                    :adjuntos-consolidado-aluminio="adjuntosConsolidadoAluminio"
                    :adjuntos-consolidado-cristal="adjuntosConsolidadoCristal"
                ></comp-lista-ordenes-produccion>
            </div>

            <div class="offcanvas-foorter border-top p-3 text-center" v-show="ordenProduccionSeleccionada.estado != 3">
                <div class="row">
                    <div class="d-grid gap-2" >
                        <button class="btn btn-success waves-effect waves-light" type="button" @click="enviarOrdenProduccionDespacho()">Despacho</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight2" aria-labelledby="offcanvasRightLabel2">
            
            <div class="offcanvas-header bg-light">
                <div class="d-flex w-100">
                    <h5 id="offcanvasRightLabel m-0" v-text="'Control pintura - Rad. ' + ordenProduccionAgrupadoSeleccionada.consecutivo"></h5>&nbsp;
                </div>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <comp-registro-pintura 
                    :key="ordenProduccionAgrupadoSeleccionada.id"
                    :orden="ordenProduccionAgrupadoSeleccionada">
                </comp-registro-pintura>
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

        <div class="modal fade" id="modal_qr_code" tabindex="-1" role="dialog" aria-labelledby="modal_qr_code_title" aria-hidden="true" style="width: 100% !important; ">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal_qr_code_title">Código QR</h5>
                    </div> 
                    <div class="modal-body text-center">
                        <img src="https://skala.sodeker.com/storage/imagenes/QR_SKALA.png" alt="">
                    </div>
                </div>
            </div> 
        </div>

        <div id="pagina_principal">

            <div id="div_lista_radicados">
                <div class="row" id="barraSuperior">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center">
                            <h4 class="mb-2 mt-2" style="margin-left: 15px">Base ordenes producción</h4>
                        </div>
                    </div>
                </div>

                <div class="card mb-1">
                    <div class="row">
                        <div class="col-6">
                            <ul class="nav nav-tabs nav-tabs-custom nav-success" role="tablist">
                                <li class="nav-item" role="presentation" @click="NavegarBase('detallado')">
                                    <a class="nav-link All py-3 active show" data-bs-toggle="tab" id="All" href="#home1" role="tab" aria-selected="false" tabindex="-1">
                                        Detallado
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="NavegarBase('agrupado')">
                                    <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                        Agrupado
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card" style="padding: 0px;" id="detallado">

                    <div class="table-responsive" style="overflow-x: auto;">
                        <div class="row mb-3 mt-3" style="min-width: 2000px; white-space: nowrap;">
                            <div class="row border-bottom mx-3 px-0">
                                <div class="col-1 mt-2 pt-2 align-items-center sticky-column" style="left: 0">
                                    <h6>Radicado</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-8 px-1">
                                            <h6>N. OP</h6>
                                        </div>
                                        <div class="col-4 text-center">
                                            <h6>Est.</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-8">
                                            <h6>Fecha Elab</h6>
                                        </div>
                                        <div class="col-4">
                                            <h6>Días</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-6">
                                            <h6>Ciudad</h6>
                                        </div>
                                        <div class="col-6 px-0">
                                            <h6>Sistema</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>Color</h6>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>Descripción</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-5 px-0">
                                            <h6>Cant.</h6>
                                        </div>
                                        <div class="col-7">
                                            <h6>Medidas</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-7">
                                            <h6>Área</h6>
                                        </div>
                                        <div class="col-5">
                                            <h6>Linea</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>Cortador/es</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>Ensamblador/es</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>Actividad</h6>
                                </div>
                            </div>
                            <div v-for="orden in ordenesProduccion[paginaActual]" 
                                    :key="orden.id" 
                                    class="row border-bottom card-radicado mx-3 px-0" 
                                    data-bs-toggle="offcanvas" 
                                    data-bs-target="#offcanvasRight" 
                                    aria-controls="offcanvasRight" 
                                    style="cursor: pointer" 
                                    @click="seleccionarOrdenProduccion(orden.id)">
                                <div class="col-1 sticky-column py-2 px-2" :class="estadoGeneralOrden(orden.estado_pintura, orden.estado_corte, orden.estado_troquelado, orden.estado_ensamble, orden.estado)"  style="left: 0">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" v-text="orden.consecutivo_radicado">-- Cod orden produccion --</h5>
                                        <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="orden.nombre_obra"> -- nombre obra --</p>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1">
                                    <div class="row">
                                        <div class="col-8">
                                            <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase px-0" v-text="orden.orden_produccion">-- cod radicado --</p>
                                        </div>
        
                                        <div class="col-4">
                                            <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase px-0" v-text="completarConCeros(orden.numero_estructura)">-- Nro estructura --</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-8">
                                            <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="orden.updated_at">-- fecha creacion orden produccion --</p>
                                        </div>
        
                                        <div class="col-4">
                                            <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="calcularCantidadDias(orden.fecha_radicado)">-- Cantidad dias desde que se radico --</p>
                                        </div>
        
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="orden.nombre_municipio">-- Ciudad ubicacion obra --</p>
                                        </div>
                                        <div class="col-6 p-0">
                                            <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase " v-text="orden.sistema_produccion">-- Sistema produccion --</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 py-2">
                                    <p class="text-muted fs-12 mt-2 mb-0 text-uppercase " v-show="orden.color_aluminio" v-text="orden.color_aluminio">-- Color aluminio --</p>
                                    <p class="text-muted fs-12 mt-2 mb-0 text-uppercase " v-show="!orden.color_aluminio">Sin definir</p>
                                </div>
                                <div class="col-2 py-2">
                                    <p class="text-muted fs-12 mt-2 mb-0 text-uppercase " v-text="orden.descripcion">-- Descripcion (Serie) Item --</p>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-5">
                                            <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="orden.cantidad_estructuras">-- Cantidad --</p>
                                        </div>
                                        <div class="col-7">
                                            <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase " v-text="'L:' + ' ' + orden.largo">-- Largo --</p>
                                            <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase " v-text="'H:' + ' ' + orden.alto">-- Alto --</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-8">
                                            <p class="text-muted text-truncate fs-12 mt-0 mb-0 " v-text="'Unit: ' + ' ' + calcularArea('unitario', orden.largo, orden.alto, 1)">Unit: 99,99</p>
                                            <p class="text-muted text-truncate fs-12 mt-0 mb-0" v-text="'Total: ' + ' ' + calcularArea('total', orden.largo, orden.alto, orden.cantidad_estructuras)">Total: 99,99</p>
                                        </div>
                                        <div class="col-4">
                                            <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase " v-text="orden.linea_produccion">-- Linea produccion --</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-12">
                                            <p class="text-muted text-truncate fs-12 mt-0 mb-0  text-uppercase">Alferth Eduardo Gonzalez Trigos</p>
                                            <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase">Alferth Eduardo Gonzalez Trigos</p>
                                        </div>
                                    </div> 
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-12">
                                            <p class="text-muted text-truncate fs-12 mt-0 mb-0  text-uppercase">Alferth Eduardo Gonzalez Trigos</p>
                                            <p class="text-muted text-truncate fs-12 mt-0 mb-0 text-uppercase">Alferth Eduardo Gonzalez Trigos</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center px-0 py-2">
                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_pintura ? 'pendiente' : orden.estado_pintura == 1 ? 'en_proceso' : 'finalizado']" title="Pintura">P</span>
                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_corte ? 'pendiente' : orden.estado_corte == 1 ? 'en_proceso' : 'finalizado']" title="Corte">C</span>
                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_troquelado ? 'pendiente' : orden.estado_troquelado == 1 ? 'en_proceso' : 'finalizado']" title="Troquelado">T</span>
                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!orden.estado_ensamble ? 'pendiente' : orden.estado_ensamble == 1 ? 'en_proceso' : 'finalizado']" title="Ensamble">E</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="align-items-center justify-content-between row text-center text-sm-start">
                            <div class="col-sm">
                                <div class="text-muted">
                                    Mostrando <span class="fw-semibold">10</span> de <span class="fw-semibold" v-text="cantidarOrdenesProduccion">25</span> Resultados
                                </div>
                            </div>
                            <div class="col-sm-auto  mt-3 mt-sm-0">
                                <ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center mx-4">
                                    <li class="page-item" v-show="paginaActual != 0">
                                        <a href="#!" class="page-link" @click="cambiarPagina('primera')"><i class="bx bxs-chevrons-left"></i></a>
                                    </li>
                                    <li class="page-item" v-show="paginaActual != 0">
                                        <a href="#!" class="page-link" @click="cambiarPagina('anterior')"><i class="bx bxs-chevron-left"></i></a>
                                    </li>
                                    <li class="page-item active">
                                        <a href="#!" class="page-link" v-text="paginaActual + 1"></a>
                                    </li>
                                    <li class="page-item" v-show="paginaActual < totalPaginas - 1">
                                        <a href="#!" class="page-link" @click="cambiarPagina('siguiente')"><i class=" bx bxs-chevron-right"></i></a>
                                    </li>
                                    <li class="page-item" v-show="paginaActual < totalPaginas - 1">
                                        <a href="#!" class="page-link" @click="cambiarPagina('ultima')"><i class=" bx bxs-chevrons-right"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card" style="padding: 0px; display: none" id="agrupado">
                    <div class="row border-bottom mx-3 px-0">
                        <div class="col-1 mt-2 pt-2 align-items-center">
                            <h6>Radicado</h6>
                        </div>
                        <div class="col-2 mt-2 pt-2 align-items-center">
                            <h6>Obra</h6>
                        </div>
                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center text-center">
                            <h6>Barras</h6>
                        </div>

                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center text-center">
                            <h6>Terminadas</h6>
                        </div>

                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center text-center">
                            <h6>Saldo</h6>
                        </div>
                    </div>
                    <div v-for="reg in ordenesProduccionAgrupado[paginaActual]" 
                            :key="reg.id" 
                            class="row border-bottom card-radicado mx-3 px-0" 
                            :class="reg.estado == 2 ? 'alert-success alert-border-left' : 'alert-warning alert-border-left'"
                            data-bs-toggle="offcanvas" 
                            data-bs-target="#offcanvasRight2" 
                            aria-controls="offcanvasRight2" 
                            style="cursor: pointer" 
                            @click="seleccionarRegistroPintura(reg.id)">
                        <div class="col-1 align-items-center py-2">
                            <h5 class="fs-13 text-truncate mt-2 mb-0 text-info consecutivo-radicado" v-text="reg.consecutivo">-- Cod radicado --</h5>
                        </div>
                        <div class="col-2 align-items-center py-2">
                            <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase" v-text="reg.nombre_obra">-- nombre obra --</p>
                        </div>
                        <div class="col-1 align-items-center justify-content-center py-2">
                            <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase text-center" v-text="reg.cantidad_barras">-- cantidad barras --</p>
                        </div>

                        <div class="col-1 align-items-center justify-content-center py-2">
                            <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase text-center" v-text="reg.cantidad_terminada">-- cantidad barras --</p>
                        </div>

                        <div class="col-1 align-items-center justify-content-center py-2">
                            <p class="text-muted text-truncate fs-12  mt-2 mb-0 text-uppercase text-center" v-text="reg.saldo">-- cantidad barras --</p>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="align-items-center justify-content-between row text-center text-sm-start">
                            <div class="col-sm">
                                <div class="text-muted">
                                    Mostrando <span class="fw-semibold">10</span> de <span class="fw-semibold" v-text="cantidadRegistrosAgrupados">25</span> Resultados
                                </div>
                            </div>
                            <div class="col-sm-auto  mt-3 mt-sm-0">
                                <ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center mx-4">
                                    <li class="page-item" v-show="paginaActual != 0">
                                        <a href="#!" class="page-link" @click="cambiarPagina('primera')"><i class="bx bxs-chevrons-left"></i></a>
                                    </li>
                                    <li class="page-item" v-show="paginaActual != 0">
                                        <a href="#!" class="page-link" @click="cambiarPagina('anterior')"><i class="bx bxs-chevron-left"></i></a>
                                    </li>
                                    <li class="page-item active">
                                        <a href="#!" class="page-link" v-text="paginaActual + 1"></a>
                                    </li>
                                    <li class="page-item" v-show="paginaActual < totalPaginasAgrupado - 1">
                                        <a href="#!" class="page-link" @click="cambiarPagina('siguiente')"><i class=" bx bxs-chevron-right"></i></a>
                                    </li>
                                    <li class="page-item" v-show="paginaActual < totalPaginasAgrupado - 1">
                                        <a href="#!" class="page-link" @click="cambiarPagina('ultima')"><i class=" bx bxs-chevrons-right"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
@stop

@section('css')

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .card-radicado:hover {
            background-color: #f3f6f9 !important;
        }

        .sticky-column {
            position: sticky;
            background-color: white;
            z-index: 10;
        }

    </style>

@stop

@section('js')
    <!-- CSS -->

<!-- JavaScript -->

    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/form-pickers.init.js')}}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    {{-- librerias extgernas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script src="/js/global.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-lista-ordenes-produccion.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-pintura.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-corte.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-troquelado.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-lista-adjuntos.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-ensamble.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-registro-silicona.js"></script>
    <script src="/js/base_ordenes_produccion/base_ordenes_produccion.js"></script>
    <script src="/js/base_ordenes_produccion/tools.js"></script>
@stop