@extends('layouts.velzon.master')
@section('title', 'Aprobación')
@section('content_header')
    Listado Líneas
@stop
@section('content')
    <div  id="app" style="margin-bottom: 80px">
        <div id="pagina_principal">
            <div class="flex-grow-1 mb-4 mx-3">
                <h4 class="fs-16 mb-1">Hola, Hasbel!</h4>
                <p class="text-muted mb-0">Se generaron ajustes en el proyecto "FACHADA VIVENTI - 012436". Se requiere de su aprobación para continuar con estos cambios.</p>
            </div>

            <div class="card team-box mb-2">
                <div class="accordion-item border-0">
                    <div class="accordion-header" id="headingFour">
                        <a class="accordion-button p-2 shadow-none" data-bs-toggle="collapse" href="#collapseFour" aria-expanded="true" @click="cambiarIconoFlecha()">
                            <div class="row align items-center team-row pt-2 w-100">
                                <div class="row px-4">
                                    <div class="col-6">
                                        <strong>Item</strong>
                                        <span>1</span>
                                    </div>
                                    <div class="col-5">
                                        <div class="row">
                                            <div class="col-11">
                                                <strong>Tipo</strong>
                                                <span>FF-1:FF-2</span>
                                            </div>
                                            <div class="col-1" style="margin: 0px; padding: 0px;">
                                                <i :id="'iconoFlecha'+idSeguimientoUI" class="text-end" v-bind:class="this.estadoFlecha ? 'las la-angle-up':'las la-angle-down'" style="margin-left: 50px"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mt-2 px-4">
                                    <div class="col-12">
                                        <strong>Serie</strong>
                                        <span>FACHADA FLOTADA SISTEMA CW50</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                        <div class="accordion-body px-4">
                            <div class="row align-items-center team-row">
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-12">
                                        <strong>Ubicación</strong>
                                        <span>Piso 3 a piso 3 parcial</span>
                                    </div>
                                </div>
        
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-6">
                                        <strong >Cantidad</strong>
                                        <span >1</span> 
                                    </div>
                                    <div class="col-6">
                                        <strong >Area</strong>
                                        <span >100,70</span>
                                    </div>
                                    <div class="col-6">
                                        <strong>Largo</strong>
                                        <span>4.320 </span>&nbsp;<span></span>
                                    </div>
                                    <div class="col-6">
                                        <strong >Alto</strong>
                                        <span >23.310</span>
                                    </div>
                                </div>
        
        
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-6">
                                        <strong >Precio Unitario</strong>
                                    </div>
                                    <div class="col-6">
                                        <span >$ <span > 99.745.478</span> </span>
                                    </div>
                                    <div class="col-6">
                                        <strong >Precio $/m2</strong>
                                    </div>
                                    <div class="col-6">
                                        <span>$ <span >990.529</span> </span>
                                    </div>
                                    <div class="col-6">
                                        <strong>Precio total</strong>
                                    </div>
                                    <div class="col-6">
                                        <span>$ <span> 99.745.478</span></span>
                                    </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-12 mb-2">
                                        <strong style="margin-right: 10px">Vidrio</strong>
                                    </div>
                                    <div class="col-12">
                                        <span >LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC,
                                            LAMINADO CRUDO INCOLORO 4MM + PVB TRASLUCENT WHITE
                                            0.38 + INCOLORO 4MM BPM</span>
                                        </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-12 mb-2">
                                        <strong >Descripción</strong>
                                    </div>
                                    <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                        <span>[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176)
                                            FIJOS Y (36) CORREDERAS TOSCANA DISEÑO (XO) CON
                                            ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card team-box mb-2">
                <div class="accordion-item border-0">
                    <div class="accordion-header" id="headingFour2">
                        <a class="accordion-button p-2 shadow-none" data-bs-toggle="collapse" href="#collapseFour2" aria-expanded="true" @click="cambiarIconoFlecha()">
                            <div class="row align items-center team-row pt-2 w-100">
                                <div class="row px-4">
                                    <div class="col-6">
                                        <strong>Item</strong>
                                        <span>1</span>
                                    </div>
                                    <div class="col-5">
                                        <div class="row">
                                            <div class="col-11">
                                                <strong>Tipo</strong>
                                                <span>FF-1:FF-2</span>
                                            </div>
                                            <div class="col-1" style="margin: 0px; padding: 0px;">
                                                <i :id="'iconoFlecha'+idSeguimientoUI" class="text-end" v-bind:class="this.estadoFlecha ? 'las la-angle-up':'las la-angle-down'" style="margin-left: 50px"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mt-2 px-4">
                                    <div class="col-12">
                                        <strong>Serie</strong>
                                        <span>FACHADA FLOTADA SISTEMA CW50</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div id="collapseFour2" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                        <div class="accordion-body px-4">
                            <div class="row align-items-center team-row">
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-12">
                                        <strong>Ubicación</strong>
                                        <span>Piso 3 a piso 3 parcial</span>
                                    </div>
                                </div>
        
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-6">
                                        <strong >Cantidad</strong>
                                        <span >1</span> 
                                    </div>
                                    <div class="col-6">
                                        <strong >Area</strong>
                                        <span >100,70</span>
                                    </div>
                                    <div class="col-6">
                                        <strong>Largo</strong>
                                        <span>4.320 </span>&nbsp;<span></span>
                                    </div>
                                    <div class="col-6">
                                        <strong >Alto</strong>
                                        <span >23.310</span>
                                    </div>
                                </div>
        
        
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-6">
                                        <strong >Precio Unitario</strong>
                                    </div>
                                    <div class="col-6">
                                        <span >$ <span > 99.745.478</span> </span>
                                    </div>
                                    <div class="col-6">
                                        <strong >Precio $/m2</strong>
                                    </div>
                                    <div class="col-6">
                                        <span>$ <span >990.529</span> </span>
                                    </div>
                                    <div class="col-6">
                                        <strong>Precio total</strong>
                                    </div>
                                    <div class="col-6">
                                        <span>$ <span> 99.745.478</span></span>
                                    </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-12 mb-2">
                                        <strong style="margin-right: 10px">Vidrio</strong>
                                    </div>
                                    <div class="col-12">
                                        <span >LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC,
                                            LAMINADO CRUDO INCOLORO 4MM + PVB TRASLUCENT WHITE
                                            0.38 + INCOLORO 4MM BPM</span>
                                        </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-12 mb-2">
                                        <strong >Descripción</strong>
                                    </div>
                                    <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                        <span>[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176)
                                            FIJOS Y (36) CORREDERAS TOSCANA DISEÑO (XO) CON
                                            ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Contenedor de botones fijos en la parte inferior -->
    
    <div class="fixed-bottom p-3" style="margin-bottom: 30px">
        <div class="container">
            <div class="d-flex justify-content-end"> <!-- Cambiado a 'justify-content-between' para separar los elementos -->
                <!-- Texto alineado a la izquierda -->
                {{-- <div style="padding-top: 10px" class="text-muted">
                    <script>document.write(new Date().getFullYear())</script> © sodeker.
                </div> --}}
                <!-- Botones alineados a la derecha -->
                <div>
                    <button class="btn btn-soft-dark me-2" type="button">Cancelar</button>
                    <button class="btn btn-primary" type="button">Aprobar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="fixed-bottom p-3" style="margin-bottom: 90px; padding: 0px">
        <div class="container">
            <div class="d-flex justify-content-between"> <!-- Cambiado a 'justify-content-between' para separar los elementos -->
                <!-- Texto alineado a la izquierda -->
                <div class="text-muted">
                    <strong class="pt-2 fs-16">Total: </strong>
                </div>
                <!-- Botones alineados a la derecha -->
                <div>
                    <strong class="px-2 fs-16">$ 199.490.860</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="fixed-bottom p-1" style="border-top: none !important">
        <div class="container text-center">
            <div class="text-muted fs-10">
                Software Skala | Ventanar SAS
            </div>
            <div class="text-muted fs-10">
                Desarrollado por Sodeker S.A.S - www.sodeker.com - 3134544852
            </div>
        </div>
    </div>
    
@stop
@section('css')   
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>
    .page-content .container-fluid{
        padding-inline: 0px !important;
    }

    #topnav-hamburger-icon{
        display: none !important;
    }

    #nav-herramientas{
        display: none !important;
    }

    #logo_ventanar{
        margin-left: 10px
    }
    /* Estilos para la barra de botones fija en la parte inferior */
    .fixed-bottom {
        background: #ffff; /* Fondo blanco, cambia a lo que necesites */
        border-top: 1px solid #ccc;
        /* border-bottom: 0.5px solid #ccc; */
    }

    footer{
        display: none !important
    }

    html{
        background-color: #fafafa !important
    }

    #layout-wrapper{
        background-color: #fafafa !important
    }

    .app-menu{
        display: none !important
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

<script src="/js/global.js"></script> 
<script src="/js/contratos/contratos.js"></script> 
@stop