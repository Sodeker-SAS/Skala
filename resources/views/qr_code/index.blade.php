@extends('layouts.velzon.master')
@section('title', 'Aprobación')
@section('content_header')
    Listado Líneas
@stop
@section('content')
    <div  id="app" style="margin-bottom: 80px">
        <div id="pagina_principal">
            <div class="flex-grow-1 mb-4 mx-3">
                <h4 class="fs-16 mb-1">Hola!</h4>
                <p class="text-muted mb-0">Aquí podrás ver todos los detalles de la orden de producción correspondiente a este producto.</p>
            </div>

            <div class="card p-3">
                <h5 class="fs-12 text-uppercase text-muted mb-3">Detalles producto :</h5>

                <div class="table-responsive">
                    <table class="table table-borderless table-nowrap table-sm">
                        <tbody>
                            <tr>
                                <th scope="row" style="width: 35%;">Nro OP :</th>
                                <td class="file-name">407000200001</td>
                            </tr>
                            <tr class="border-bottom border-bottom-dashed pb-3">
                                <th scope="row">Código Producto:</th>
                                <td class="file-type">RD1019722003OP407000200001NRO001</td>
                            </tr>

                            <tr class="mt-3">
                                <th scope="row">Sistema :</th>
                                <td class="file-path"><div class="user-select-all text-truncate">NOVA MILANO</div></td>
                            </tr>

                            <tr>
                                <th scope="row">Descripción :</th>
                                <td class="file-path"><div class="user-select-all text-truncate">PUERTA CORREDIZA SISTEMA NOVAMILANO PLUS</div></td>
                            </tr>

                            <tr>
                                <th scope="row">Medidas :</th>
                                <td class="file-path"><div class="user-select-all text-truncate">2556 X 2666</div></td>
                            </tr>

                            <tr>
                                <th scope="row">Área :</th>
                                <td class="file-path"><div class="user-select-all text-truncate">6,81</div></td>
                            </tr>

                            <tr>
                                <th scope="row">Ubicación :</th>
                                <td class="file-path"><div class="user-select-all text-truncate">PISOS2 A 8 AUX</div></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <h5 class="fs-12 text-uppercase text-muted mb-3">Información radicado:</h5>
                    <div class="table-responsive">
                        <table class="table table-borderless table-nowrap table-sm">
                            <tbody>
                                <tr>
                                    <th scope="row">Proyecto :</th>
                                    <td class="file-path"><div class="user-select-all text-truncate">V85</div></td>
                                </tr>
                                <tr>
                                    <th scope="row">Radicado :</th>
                                    <td class="file-path"><div class="user-select-all text-truncate">1019722003</div></td>
                                </tr>
                                <tr>
                                    <th scope="row">Radicado por :</th>
                                    <td class="file-size">RONALD CARDENAS RUEDA</td>
                                </tr>
                                <tr>
                                    <th scope="row">Medido por :</th>
                                    <td class="create-date">RONALD CARDENAS RUEDA</td>
                                </tr>
                                <tr>
                                    <th scope="row" style="width: 35%;">Fecha radicado :</th>
                                    <td class="share-name">16 AGO, 2024</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card team-box mb-2">
                <div class="accordion-item border-0">
                    <div class="accordion-header" id="headingFour">
                        <a class="accordion-button p-2 shadow-none" data-bs-toggle="collapse" href="#collapseFour" aria-expanded="true" @click="cambiarIconoFlecha()">
                            <div class="row align items-center team-row pt-2 w-100">
                                <div class="row px-4">
                                    <div class="col-6">
                                        <strong>Item</strong>
                                        <span>3</span>
                                    </div>
                                    <div class="col-5">
                                        <div class="row">
                                            <div class="col-11">
                                                <strong>Tipo</strong>
                                                <span>VT-04</span>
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
                                        <span> TUBO+U,MILANO_PLUS,NOVA-MIL,VARIOS</span>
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
                                        <span>PISOS 2 AL 8</span>
                                    </div>
                                </div>
        
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-6">
                                        <strong >Cantidad</strong>
                                        <span >14</span> 
                                    </div>
                                    <div class="col-6">
                                        <strong >Area</strong>
                                        <span > 94.93</span>
                                    </div>
                                    <div class="col-6">
                                        <strong>Largo</strong>
                                        <span>2.530,00 </span>&nbsp;<span></span>
                                    </div>
                                    <div class="col-6">
                                        <strong >Alto</strong>
                                        <span >2.680,00</span>
                                    </div>
                                </div>
        
        
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-6">
                                        <strong >Precio Unitario</strong>
                                    </div>
                                    <div class="col-6">
                                        <span >$ <span >4.600.376,00</span> </span>
                                    </div>
                                    <div class="col-6">
                                        <strong >Precio $/m2</strong>
                                    </div>
                                    <div class="col-6">
                                        <span>$ <span >678.450,00</span> </span>
                                    </div>
                                    <div class="col-6">
                                        <strong>Precio total</strong>
                                    </div>
                                    <div class="col-6">
                                        <span>$ <span>64.405.264,00</span></span>
                                    </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-12 mb-2">
                                        <strong style="margin-right: 10px">Vidrio</strong>
                                    </div>
                                    <div class="col-12">
                                        <span >LAMINADO CRUDO 4MM INC + PVB 0.38 INC +4MM INC</span>
                                        </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                                    <div class="col-12 mb-2">
                                        <strong >Descripción</strong>
                                    </div>
                                    <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                        <span>[2530x2680] PUERTA CORREDIZA SERIE MILANO PLUS (XXO), ENGANCHES SENCILLOS, RIEL TRIPLE, CINTA DE PROTECCION POLIMASK POR DOS CARAS, NO INCLUYE ALFAJIA. *** CERRADURA DOBLE GANCHO PARA MILANO PLUS, PAR MANIJA INTERIOR CON LEVA Y EXTERIOR LISA DE TIRADOR PARA MILANO PLUS,TUBO ADICIONAL HORIZONTAL INFERIOR Y SUPERIOR DE 5x2(T262) ALTURA TUBO T262 50.8MM ***NO INCLUYE ASEO GENERAL **LA ALTURA TOTAL DEL SILLAR Y EL TUBO ADICIONAL INFERIOR ES DE 76.8MM</span>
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
    
    <div class="fixed-bottom p-3" style="margin-bottom: 30px;">
        <div class="container">
            <div class="d-flex justify-content-end">
                <div>
                    {{-- <button class="btn btn-soft-dark me-2" type="button">Cancelar</button> --}}
                    <a href="tel:3132104687" target="_blank"  class="btn btn-primary" type="button">Contactar post-venta</a>
                    {{-- <a  class="text-muted d-inline-block"><i class="ri-phone-line fs-16"></i></a> --}}
                </div>
            </div>
        </div>
    </div>
    <div class="fixed-bottom p-3" style="margin-bottom: 90px; padding: 0px; display: none">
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
                Desarrollado por Sodeker S.A.S - www.sodeker.com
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