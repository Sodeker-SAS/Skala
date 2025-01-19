@extends('layouts.velzon.master')
@section('title', 'Seleccinar Obra')
@section('content_header')
    Seleccinar Obra
@stop
@section('content')
<div  id="app">
    <div id="pagina_principal">
        <div class="card w-100 vh-100 mb-0">
            <div class="card-header px-0 pb-2" style="position: fixed; width: 100%; z-index: 1000; background: #02224a; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);">
                <div class="row g-3">
                    <div class="card  text-white m-0 pt-3 pb-2 text-center" style="background: #02224a;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1 text-center">
                                <h3 class="m-0 text-white ps-4">Bienvenido</h3>
                            </div>
                            <div class="pe-3" @click="MostrarBuscar()">
                                <i class="ri-search-line search-icon fs-23"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-2"  v-if="mostrarBuscar">
                        <div class="search-box px-1 mx-1">
                            <input type="text" class="form-control" id="txt_buscar_obra" placeholder="Buscar Obra" @keyup="BuscarObra()">
                            <i class="ri-search-line search-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body px-0" id="listado_bodegas" style="overflow-y: auto; height: calc(100vh - 120px); padding-top: 68px !important;">
                <table class="table align-middle table-nowrap mb-0">
                    <tbody>
                        <tr v-for="item in obras">
                            <th scope="row" class="text-start">
                                <div class="d-flex align-items-center">
                                    <a  class="text-body">
                                        <span class="mb-0 ms-2 text-uppercase fs-14 text-wrap" v-text="item.nombre"></span>
                                    </a>
                                    <div class="ms-auto">
                                        <button class="btn btn-primary btn-sm" @click="SeleccionarObra(item.id)"><i class="ri-arrow-right-s-line fs-20"></i></button>
                                    </div>
                                </div>
                            </th>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="crossorigin="anonymous" referrerpolicy="no-referrer" />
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


    </style>
@stop
@section('js')
{{-- librerias externas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="/js/global.js"></script>
<script src="/js/menu_seleccionar_obra/menu_seleccionar_obra.js?v=<?php echo date('YmdHis'); ?>"></script>
@stop
