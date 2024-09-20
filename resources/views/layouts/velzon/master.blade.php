<!doctype html >
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="sm-hover" data-sidebar-image="none" data-preloader="disable">

<head> 
    <meta charset="utf-8" />
    <title>@yield('title') | SkalA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ URL::asset('build/images/favicon.ico')}}">
    @include('layouts.velzon.head-css')
</head>

@section('body')
    @include('layouts.velzon.body')
@show
    <!-- Begin page -->
    <div id="layout-wrapper" style="display: none">
        @include('layouts.velzon.topbar')
        @include('layouts.velzon.sidebar') 
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            @include('layouts.velzon.footer')
        </div>
        <!-- end main content-->
    </div>

    {{-- BOTON SCROLL HACIA ARRIBA --}}
    <button onclick="topFunction()" class="btn btn-primary btn-icon mb-0" id="back-to-top" style="display: none; bottom: 65px !important;">
        <i class="ri-arrow-up-line"></i>
    </button>
    
    <!-- END layout-wrapper -->

    <div id="cargando-skala" style="background-color: #ffff; height: 100vh; width: 100%; display: flex; justify-content: center; align-items: center;">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-12 text-center mb-3">
                    <img src="https://skala.sodeker.com/storage/imagenes/logoSkala.png" alt="" height="90" style="margin-left: 30px">
                </div>
                <div class="col-12 text-center mt-3" style="margin-left: 20px">
                    <span class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    

    @include('layouts.velzon.customizer')

    <!-- JAVASCRIPT -->
    @include('layouts.velzon.vendor-scripts')
</body>
<script>
    document.getElementById("reloadButton").addEventListener("click", function() {
        // Agregar un parámetro aleatorio a la URL para evitar la caché
        const randomParam = Date.now(); // Puedes usar otro valor aleatorio si prefieres
        let urlOriginal = window.location.href;
        let url = window.location.href + "?nocache=" + randomParam;
        window.location.href = url;

        location.reload(true);

        window.location.href = urlOriginal;
        // location.reload(true);
    });
</script>
<style>
    .lightboxOverlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgb(0 0 0);
        opacity: .8;
        z-index: 1100;
    }

    .lightbox {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1200;
        /* Agrega otros estilos que necesites */
    }
    .lb-outerContainer {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
    }

    .lb-container {
        position: relative;
        text-align: center; /* Centra la imagen horizontalmente */
    }
    .lb-image {
        max-width: 100%;
        max-height: 100%;
        display: inline-block; /* Alinea la imagen en línea */
        vertical-align: middle; /* Alinea verticalmente la imagen */
    }
    .lb-closeContainer {
        position: fixed;
        top: -10px;
        right: 10px;
        z-index: 1100;
    }
    /* Estilos adicionales para el botón de cierre */
    .lb-close {
        font-size: 70px; /* Ajusta el tamaño del icono de cierre */
        text-decoration: none;
        color: #ffffff; /* Cambia el color si es necesario */
    }


    .dataTables_paginate .paginate_button {
        border: none !important;
        border-radius: 10% !important; /* Bordes redondeados */
        padding: 5px 10px !important;
        margin: 0 2px !important;
        color: white !important;
        background-color: #fff !important;
        cursor: pointer !important;
    }

    /* Estilo para el botón de paginación actual */
    .dataTables_paginate .paginate_button.current {
        color: #fff !important;
        background-color: #405189 !important; /* Color naranja */
        border-color: #405189;
        font-size: 13px !important;
    }

    /* Estilo para los íconos de navegación */
    .dataTables_paginate .paginate_button .fas {
        margin: 0;
        padding: 0;
    }

    /* Estilo para los botones deshabilitados */
    .dataTables_paginate .paginate_button.disabled {
        color: #ccc !important;
        cursor: default;
        background-color: #f9f9f9;
        border-color: #ddd;
    }


    .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        color: white !important;
    }

    table.dataTable.no-footer {
        border-bottom: 1px solid rgb(149 149 149 / 30%) !important;
    }

    table.dataTable thead th, table.dataTable thead td {
        padding: 10px;
        border-bottom: 1px solid rgb(149 149 149 / 30%) !important;
    }

    .dataTables_paginate.paging_simple_numbers {
        margin: 10px;
    }

    .dataTables_info {
        margin: 10px;
    }
    
</style>
</html>
