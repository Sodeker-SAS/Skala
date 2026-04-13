@extends('layouts.velzon.master')
@section('title', 'Empresas')
@section('content_header')
    Empresas
@stop

@section('content')
    <div id="app">
        <div class="card">
            <div class="card-header">
                <div class="d-flex flex-nowrap align-items-center gap-2 w-100 overflow-x-auto">
                    <div class="search-box flex-grow-1 min-w-0" style="flex-basis: 0;">
                        <input type="text" id="txt_busqueda_empresas" placeholder="Buscar..." class="form-control search" @keyup="Buscar()" ref="busquedaRef">
                        <i class="ri-search-line search-icon"></i>
                    </div>
                    <button type="button" class="btn btn-success btn-sm flex-shrink-0" @click="Nuevo()">
                        <i class="ri-add-line me-1 align-bottom"></i>&nbsp;Nuevo
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tabla_empresas" class="table table-hover table-sm nowrap dataTable mb-0 table-striped w-100">
                        <thead class="text-muted bg-light">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in empresas">
                                <td v-text="index + 1"></td>
                                <td class="text-uppercase" v-text="item.descripcion"></td>
                                <td>
                                    <span v-if="item.estado == null || item.estado === '' || Number(item.estado) === 1" class="badge bg-soft-success text-success text-uppercase">Activo</span>
                                    <span v-else class="badge bg-soft-danger text-danger text-uppercase">Inactivo</span>
                                </td>
                                <td>
                                    <div class="hstack gap-3 fs-15">
                                        <a href="javascript:void(0);" class="link-primary" @click="MostrarEmpresa(item.id, 'ver')"><i class="ri-eye-line"></i></a>
                                        <a href="javascript:void(0);" class="link-primary" @click="MostrarEmpresa(item.id, 'editar')"><i class="ri-pencil-line"></i></a>
                                        <a v-if="!Number(item.num_personas)" href="javascript:void(0);" class="link-danger" @click="EliminarEmpresa(item.id)"><i class="ri-delete-bin-5-line"></i></a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <comp-modal-empresa
            :modulo="'Empresas'"
            ref="compModalEmpresa"
        ></comp-modal-empresa>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@stop
@section('js')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/empresas/componentes/comp-modal-empresa.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/empresas/empresas.js?v={{ config('app.app_version') }}"></script>
@stop
