@extends('layouts.velzon.master')
@section('title', 'Personal')
@section('content_header')
    Personal
@stop

@section('content')
    <div id="app">
        <div class="modal fade " id="ModalImportacion" tabindex="-1" role="dialog"
            aria-labelledby="mySmallModalLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 class="modal-title" id="mySmallModalLabel">Importar Personal</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <!--end modal-header-->
                    <div class="modal-body text-center">
                        <input type="file" id="file_archivo" name="file_archivo" class="dropify form-control" data-default-file
                            accept=".xls,.xlsx" />
                    </div>
                    <!--end modal-body-->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success btn-sm"
                        @click="ImportarPersonal()">Subir</button>
                        <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">Cancelar</button>
                    </div>
                    <!--end modal-footer-->
                </div>
                <!--end modal-content-->
            </div>
            <!--end modal-dialog-->
        </div>
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div class="col-10">
                        <div class="search-box">
                            <input type="text" id="txt_busqueda_personal" placeholder="Buscar..." class="form-control search" @keyup="BuscarPersonal()" ref="busquedaPersonalRef">
                            <i class="ri-search-line search-icon"></i>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="d-flex gap-2 align-items-center justify-content-end">
                            <!-- Botón -->
                            <button class="btn btn-success btn-sm" @click="Nuevo()">
                                <i class="ri-add-line me-1 align-bottom"></i>&nbsp;Nuevo
                            </button>
                            <!-- Dropdown -->
                            {{-- <div class="dropdown">
                                <a
                                    id="dropdownMenuLink1"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    style="cursor: pointer;">
                                    <i class="mdi mdi-dots-vertical align-middle fs-20"></i>
                                </a>
                                <ul
                                    aria-labelledby="dropdownMenuLink1"
                                    class="dropdown-menu dropdown-menu-end"
                                    style="position: absolute; left: 0; transform: translate(-100%, 58px);"
                                    data-popper-placement="bottom-start">
                                    <li>
                                        <a href="#" class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#ModalImportacion" @click="LimpiarDrop()">
                                            <i class="ri-upload-2-line"></i>&nbsp;&nbsp;Importar
                                        </a>
                                    </li>
                                    <li>
                                        <a href="formatosImportacion/formato_importacion_personal.xlsx" target="_blank" rel="noopener noreferrer" class="dropdown-item d-flex align-items-center">
                                            <i class="ri-file-excel-2-line fs-14"></i>&nbsp;&nbsp;Formato Personal
                                        </a>
                                    </li>
                                </ul>
                            </div> --}}
                            <div class="btn-group shadow">
                                <button
                                    type="button"
                                    class="btn btn-primary btn-sm shadow-none">
                                    <i class="ri-file-excel-2-line me-1 align-bottom btn-sm"></i>
                                </button>
                                <button
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false"
                                    class="btn btn-primary btn-sm shadow-none dropdown-toggle dropdown-toggle-split">
                                </button>
                                <div class="dropdown-menu">
                                    <a
                                        href="#"
                                        class="dropdown-item d-flex align-items-center"
                                        data-bs-toggle="modal"
                                        data-bs-target="#ModalImportacion"
                                        @click="LimpiarDrop()">
                                        <i class="ri-upload-2-line"></i>&nbsp;&nbsp;Importar
                                    </a>
                                    <a
                                        href="formatosImportacion/formato_importacion_personal.xlsx"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="dropdown-item d-flex align-items-center">
                                        <i class="ri-file-excel-2-line fs-14"></i>&nbsp;&nbsp;Formato Personal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="table_obras_wrapper" class="table-responsive">
                    <table id="tabla_personal" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                        <thead class="text-muted bg-light">
                            <tr>
                                {{-- <th scope="col">Código</th> --}}
                                <th scope="col">Identificación</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Tipo</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in personal">
                                {{-- <td scope="row" v-text="index+1"></td> --}}
                                <td class="text-uppercase" v-text="item.identificacion" ></td>
                                <td class="text-uppercase" v-text="item.nombre" ></td>
                                <td v-if="item.tipo==0"><span class="badge bg-soft-info text-info">Empleado</span></td>
                                <td v-if="item.tipo==1"><span class="badge bg-soft-warning text-warning">Contratista</span></td>
                                <td>
                                    <div class="hstack gap-3 fs-15">
                                        <a href="javascript:void(0);" class="link-primary" @click="MostrarPersonal(item.id, 'ver')"><i class=" ri-eye-line"></i></a>
                                        <a href="javascript:void(0);" class="link-primary" @click="MostrarPersonal(item.id, 'editar')"><i class=" ri-pencil-line"></i></a>
                                        <a href="javascript:void(0);" class="link-danger" @click="EliminarPersonal(item.id)"><i class="ri-delete-bin-5-line"></i></a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <comp-modal-personal
        :modulo="'Personal'"
        ref="compModalPersonal"
        ></comp-modal-personal>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@stop
@section('js')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
{{-- librerias externas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="/js/global.js"></script>
    <script src="/js/personal/componentes/comp-modal-personal.js"></script>
    <script src="/js/personal/personal.js"></script>
@stop