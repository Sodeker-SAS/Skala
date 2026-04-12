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
                <div class="d-flex flex-nowrap align-items-center gap-2 gap-md-3 w-100 overflow-x-auto">
                    <div class="search-box flex-grow-1 min-w-0" style="flex-basis: 0;">
                        <input type="text" id="txt_busqueda_personal" placeholder="Buscar..." class="form-control search" @keyup="BuscarPersonal()" ref="busquedaPersonalRef">
                        <i class="ri-search-line search-icon"></i>
                    </div>
                    <div class="dropdown card-header-dropdown d-flex align-items-center flex-shrink-0">
                        <a class="text-reset dropdown-btn d-flex align-items-center p-0 text-nowrap"
                            href="#"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false">
                            <span class="fw-semibold text-uppercase fs-12 me-1 d-none d-sm-inline">Filtrar por estado:</span>
                            <span class="text-muted text-uppercase text-nowrap">
                                @{{ filtroEstadoLabel }} <i class="ri-arrow-down-s-line ms-1"></i>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item text-uppercase" href="#" @click.prevent="setFiltroEstado('todos', 'Todos')">Todos</a>
                            <a class="dropdown-item text-uppercase" href="#" @click.prevent="setFiltroEstado('1', 'Activo')">Activo</a>
                            <a class="dropdown-item text-uppercase" href="#" @click.prevent="setFiltroEstado('0', 'Inactivo')">Inactivo</a>
                        </div>
                    </div>
                    <button type="button" class="btn btn-success btn-sm flex-shrink-0" @click="Nuevo()">
                        <i class="ri-add-line me-1 align-bottom"></i>&nbsp;Nuevo
                    </button>
                        <!-- <div class="btn-group shadow">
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
                            <div class="dropdown-menu dropdown-menu-end">
                                <a
                                    href="#"
                                    class="dropdown-item d-flex align-items-center"
                                    data-bs-toggle="modal"
                                    data-bs-target="#ModalImportacion"
                                    @click="LimpiarDrop()">
                                    <i class="ri-upload-line me-1 align-middle"></i>Importar Personal
                                </a>
                                <a
                                    href="formatosImportacion/formato_importacion_personal.xlsx"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="dropdown-item d-flex align-items-center">
                                    <i class="ri-download-line me-1 align-middle"></i>Formato de Importación
                                </a>
                            </div>
                        </div> -->
                </div>
            </div>
            <div class="card-body">
                <div id="table_obras_wrapper" class="table-responsive">
                    <table id="tabla_personal" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                        <thead class="text-muted bg-light">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Identificación</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Cargo</th>
                                <th scope="col">Ciudad</th>
                                <th scope="col">Tipo</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in personal">
                                <td v-text="index + 1"></td>
                                <td class="text-uppercase"><strong class="text-info" v-text="item.identificacion"></strong></td>
                                <td class="text-uppercase" v-text="item.nombre" ></td>
                                <td class="text-uppercase"><span v-text="item.nombre_cargo || 'SIN DEFINIR'"></span></td>
                                <td class="text-uppercase"><span v-text="item.ciudad_departamento || 'SIN DEFINIR'"></span></td>
                                <td>
                                    <span v-if="item.tipo==0" class="badge bg-soft-success text-success text-uppercase">Empleado</span>
                                    <span v-else-if="item.tipo==1" class="badge bg-soft-warning text-warning text-uppercase">Contratista</span>
                                    <span v-else-if="item.tipo==2" class="badge bg-soft-dark text-dark text-uppercase">Empleado Temporal</span>
                                    <span v-else class="badge bg-soft-secondary text-secondary text-uppercase">SIN DEFINIR</span>
                                </td>
                                <td>
                                    <span v-if="Number(item.estado) === 1" class="badge bg-soft-success text-success text-uppercase">Activo</span>
                                    <span v-else class="badge bg-soft-danger text-danger text-uppercase">Inactivo</span>
                                </td>
                                <td>
                                    <div class="hstack gap-3 fs-15">
                                        <a href="javascript:void(0);" class="link-primary" @click="MostrarPersonal(item.id, 'ver')"><i class=" ri-eye-line"></i></a>
                                        <a href="javascript:void(0);" class="link-primary" @click="MostrarPersonal(item.id, 'editar')"><i class=" ri-pencil-line"></i></a>
                                        <a v-if="!Number(item.tiene_asistencia_obra)" href="javascript:void(0);" class="link-danger" @click="EliminarPersonal(item.id)"><i class="ri-delete-bin-5-line"></i></a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <comp-modal-cargo
            :modulo="'Personal'"
            ref="compModalCargo"
        ></comp-modal-cargo>
        <comp-modal-empresa
            :modulo="'Personal'"
            ref="compModalEmpresa"
        ></comp-modal-empresa>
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/cargos/componentes/comp-modal-cargo.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/empresas/componentes/comp-modal-empresa.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/personal/componentes/comp-modal-personal.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/personal/personal.js?v={{ config('app.app_version') }}"></script>
@stop