@extends('layouts.velzon.master')
@section('title', 'Ayuda')
@section('content_header')
    Centro de Ayuda
@stop

@section('content')
<div id="app" style="padding: 0%;" class="">
    <div id="pagina_principal">

    <div class="col-lg-12">
        <div class="card rounded-0 bg-soft-success mx-n4 mt-n4 border-top">
            <div class="px-4">
                <div class="row">
                    <div class="col-xxl-12 align-self-center">
                        <div class="py-4">
                            <h5 class="display-6 coming-soon-text">Centro de Ayuda</h5>
                            <p class="text-success fs-15 mt-1">Aprende paso a paso con nuestras guías visuales y domina cada módulo con facilidad. También puedes contactarnos si tienes alguna duda adicional.</p>
                            <div class="hstack flex-wrap gap-2">
                                <button type="button" class="btn btn-primary btn-label rounded-pill">
                                    <i class="ri-mail-line label-icon align-middle rounded-pill fs-16 me-2"></i> Correo
                                </button>
                                <a href="https://web.whatsapp.com/send?phone=3138402321" target="_blank" type="button" class="btn btn-success btn-label rounded-pill">
                                    <i class="ri-whatsapp-line label-icon align-middle rounded-pill fs-16 me-2"></i> Whatsapp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end card body -->
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-lg-4">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                        <h5 class="fs-16">Módulos</h5>
                        </div>
                    </div>
                </div>

                <div class="accordion accordion-flush filter-accordion">
                    <div class="card-body border-bottom">
                        <div>
                            {{-- <p class="text-muted text-uppercase fs-12 fw-medium mb-2">Products</p> --}}
                            <ul class="list-unstyled mb-0 filter-list">
                                <li>
                                    <a href="#" id="a-contratos" class="d-flex py-1 align-items-center a-menu" @click="Navegar('contratos')">
                                        <div class="flex-grow-1">
                                            <h5 class="fs-13 mb-0 listname">Contratos</h5>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <span class="badge bg-light text-muted">1</span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" id="a-radicacion" class="d-flex py-1 align-items-center a-menu" @click="Navegar('radicacion')">
                                        <div class="flex-grow-1">
                                            <h5 class="fs-13 mb-0 listname">Radicación</h5>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <span class="badge bg-light text-muted">4</span>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="d-flex py-1 align-items-center a-menu">
                                        <div class="flex-grow-1">
                                            <h5 class="fs-13 mb-0 listname text-muted">Compras</h5>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="d-flex py-1 align-items-center a-menu">
                                        <div class="flex-grow-1">
                                            <h5 class="fs-13 mb-0 listname text-muted">Ingeniería</h5>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="d-flex py-1 align-items-center a-menu">
                                        <div class="flex-grow-1">
                                            <h5 class="fs-13 mb-0 listname text-muted">Producción</h5>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="d-flex py-1 align-items-center a-menu">
                                        <div class="flex-grow-1">
                                            <h5 class="fs-13 mb-0 listname text-muted">Calidad</h5>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="d-flex py-1 align-items-center a-menu">
                                        <div class="flex-grow-1">
                                            <h5 class="fs-13 mb-0 listname text-muted">Despachos</h5>
                                        </div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="d-flex py-1 align-items-center a-menu">
                                        <div class="flex-grow-1">
                                            <h5 class="fs-13 mb-0 listname text-muted">Instalación</h5>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
            <!-- end card -->
        </div>
        <!-- end col -->

        <div class="col-xl-9 col-lg-8">
            <div class="card div-videos" id="div-contratos">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Módulo de Contratos</h4>
                    <div class="flex-shrink-0">
                        <div class="form-check form-switch form-switch-right form-switch-md">
                        </div>
                    </div>
                </div><!-- end card header -->
                <div class="card-body">
                    <p class="text-muted"><b>1.</b> Como crear un <code>contrato</code> a partir de una cotización.</p>
                    <div class="live-preview">
                        <!-- 21:9 aspect ratio -->
                        <div class="ratio ratio-21x9">
                            <iframe class="rounded" src="https://www.youtube.com/embed/vRJysQYAhm0?si=nDUEEolt4MJv7OeD" title="YouTube video" allowfullscreen=""></iframe>
                        </div>
                    </div>
                </div><!-- end card-body -->
            </div>

            <div class="card div-videos" id="div-radicacion">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Módulo de Radicación</h4>
                    <div class="flex-shrink-0">
                        <div class="form-check form-switch form-switch-right form-switch-md">
                        </div>
                    </div>
                </div><!-- end card header -->
                <div class="card-body">
                    <p class="text-muted"><b>1.</b> Como crear un radicado de tipo <code>fabricación</code>.</p>
                    <div class="live-preview">
                        <!-- 21:9 aspect ratio -->
                        <div class="ratio ratio-21x9">
                            <iframe class="rounded" src="https://www.youtube.com/embed/ICk2FWFULyc?si=wpGI2XpdDdcVgY2p" title="YouTube video" allowfullscreen=""></iframe>
                        </div>
                    </div>
                </div><!-- end card-body -->
                <div class="card-body">
                    <p class="text-muted"><b>2.</b> Como crear un radicado de tipo <code>requisición</code>.</p>
                    <div class="live-preview">
                        <!-- 21:9 aspect ratio -->
                        <div class="ratio ratio-21x9">
                            <iframe class="rounded" src="https://www.youtube.com/embed/q6HL-wZDr6s?si=qwLGVAel9m18UBRT" title="YouTube video" allowfullscreen=""></iframe>
                        </div>
                    </div>
                </div><!-- end card-body -->
                <div class="card-body">
                    <p class="text-muted"><b>3.</b> Como crear un radicado de tipo <code>reposición</code>.</p>
                    <div class="live-preview">
                        <!-- 21:9 aspect ratio -->
                        <div class="ratio ratio-21x9">
                            <iframe class="rounded" src="https://www.youtube.com/embed/eT_qBm3WuVI?si=4z19X7wbW1Dynn-N" title="YouTube video" allowfullscreen=""></iframe>
                        </div>
                    </div>
                </div><!-- end card-body -->
                <div class="card-body">
                    <p class="text-muted"><b>4.</b> Como crear un radicado de tipo <code>suministro terceros</code>.</p>
                    <div class="live-preview">
                        <!-- 21:9 aspect ratio -->
                        <div class="ratio ratio-21x9">
                            <iframe class="rounded" src="https://www.youtube.com/embed/LN0EJzIcp6s?si=-wHGaBdvVG8WeKnL" title="YouTube video" allowfullscreen=""></iframe>
                        </div>
                    </div>
                </div><!-- end card-body -->
            </div>
        </div>
        <!-- end col -->
    </div>
    
    </div>
</div>
@stop

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css"> --}}
    <link href="{{ URL::asset('build/libs/@tarekraafat/autocomplete.js/css/autoComplete.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    <!-- quill css -->
    <link href="{{ URL::asset('build/libs/quill/quill.core.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/quill/quill.bubble.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/quill/quill.snow.css')}}" rel="stylesheet" type="text/css" />
    <!-- Layout config Js -->
    <script src="{{ URL::asset('build/js/layout.js')}}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ URL::asset('build/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ URL::asset('build/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ URL::asset('build/css/app.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ URL::asset('build/css/custom.min.css')}}" rel="stylesheet" type="text/css" />
    <style>
        #icono_infoPendiente:hover {
            text-decoration: red;
        }
        .modal-header {
            background-color: #f3f6f9 !important;
            padding-bottom: 10px !important;
        }
        i {
            margin: 0px !important;
            padding: 0px !important;
        }
        #sel_registro_idObra {
            border-radius: 1px 0 0 1px !important;
        }
        .card-body {
            margin-left: 10px !important;
            margin-right: 10px !important;
        }
        .user-chat {
            background: none !important;
        }
        .autoComplete_wrapper>input {
            /* display: block; */
            /* width: 100%; */
            height: auto;
            padding: 0.5rem 0.9rem;
            font-size: .875rem;
            font-weight: 400;
            line-height: 1.5;
            color: var(--vz-body-color);
            background-color: var(--vz-input-bg);
            background-clip: padding-box;
            border: 1px solid var(--vz-input-border);
            border-radius: 0.25rem;
            background-image: none;
        }
        .autoComplete_wrapper > input:hover {
            /* color: rgba(255, 122, 122, 0.8);
             */
            color: black;
            transition: all 0.3s ease;
            -webkit-transition: all -webkit-transform 0.3s ease;
        }
        .autoComplete_wrapper {
            display: contents !important;
            position: relative !important;
        }
        .dropify-wrapper .dropify-message p {
            font-size: 20px
        }
        .divChat {
            height: 200px;
            overflow-y: auto;
        }
        .iconorespuesta {
            font-size: 2em;
            position: absolute;
            /* top: 20px; */
            /* margin-bottom: 2em; */
        }
        .ck-content {
            height: 550px !important;
        }
    </style>
@stop
@section('js')
    <script src="{{ URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js')}}"></script>
    <script src="{{ URL::asset('build/js/app.js')}}"></script>
    {{-- librerias externas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.0.2/cleave.min.js" integrity="sha512-SvgzybymTn9KvnNGu0HxXiGoNeOi0TTK7viiG0EGn2Qbeu/NFi3JdWrJs2JHiGA1Lph+dxiDv5F9gDlcgBzjfA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    
    <script src="/js/ayuda/ayuda.js?v=<?php echo date('YmdHis'); ?>"></script>
@stop