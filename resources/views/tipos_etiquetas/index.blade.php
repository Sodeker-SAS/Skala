@extends('layouts.velzon.master')
@section('title', 'Tipos Etiquetas')
@section('content_header')
    Tipos Etiquetas
@stop
@section('content')
    <div id="app">
        <div class="modal fade" id="modal_tipos_etiquetas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Tipo Etiqueta</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"
                            @click="CerrarModal()"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Código</label>
                                <input type="text" v-model="registroTipoEtiqueta.codigo" class="form-control accion"
                                    placeholder="Ingrese Código"
                                    :disabled="btnMostrar == 'ver' || (btnMostrar == 'editar' && etiquetaUsada)"
                                    @keydown="bloquearNumeros">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Descripción</label>
                                <input type="text" v-model="registroTipoEtiqueta.descripcion" class="form-control accion"
                                    placeholder="Ingrese Descripción" :disabled="btnMostrar == 'ver'">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Estado</label>
                                <select class="form-control selectTipoEtiqueta" id="sel_estado"
                                    :disabled="btnMostrar == 'ver'">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                    {{-- <option v-for="categoria in tiposEtiquetas" :value="categoria.id"
                                        v-text="categoria.descripcion"></option> --}}
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3 d-flex align-items-center">
                                <div class="form-check form-check-right form-check-success">
                                    <input class="form-check-input fs-15" type="checkbox" name="formCheckboxRight" id="formCheckboxRight1" v-model="registroTipoEtiqueta.is_agrupable">
                                    <label class="form-check-label" for="formCheckboxRight1">
                                        Agrupable
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal"
                            @click="CerrarModal()">Cerrar</button>
                        <button v-if="btnMostrar != 'ver' && btnMostrar != 'editar'" type="button"
                            class="btn btn-success btn-sm" @click="GuardarTipoEtiqueta()">Guardar</button>
                        <button v-if="btnMostrar == 'editar'" id="btn_actualizar" type="button"
                            class="btn btn-success btn-sm" @click="ActualizarTipoEtiqueta()">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Tipos Etiquetas</h3>
                    <div class="flex-shrink-0">
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-success btn-sm" @click="Nuevo()"><i
                                    class="fas fa-plus"></i>&nbsp;Nuevo</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom-dashed border-bottom">
                <form>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="search-box">
                                <input type="text" class="form-control search" id="txt_busqueda_tipo_etiqueta"
                                    placeholder="Buscar" @input="BuscarTipoEtiqueta()">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div style="padding: 1%;">
                <div id="table_tipos_etiquetas" class="table-responsive">
                    <table id="tabla_tipos_etiquetas" class="table table-hover table-sm nowrap dataTable mb-0 table-striped"
                        style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                        <thead class = "text-muted bg-light">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Agrupable</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in tiposEtiquetas" :key="item.id">
                                <td class="text-uppercase" v-text="item.codigo"></td>
                                <td class="text-uppercase" v-text="item.descripcion"></td>
                                <td>
                                    <span v-if="item.estado == 1" class="badge bg-success">Activo</span>
                                    <span v-else-if="item.estado == 0" class="badge bg-danger">Inactivo</span>
                                </td>
                                <td>
                                    <span v-if="item.is_agrupable == 1" class="badge bg-success">Si</span>
                                    <span v-else class="badge bg-danger">No</span>
                                </td>
                                <td>
                                    <div class="hstack gap-3 fs-15">
                                        <a class="link-primary" @click="MostrarTipoEtiqueta(item.id, 'ver')"><i
                                                class=" ri-eye-line" style="cursor: pointer;"></i></a>
                                        <a class="link-primary" @click="MostrarTipoEtiqueta(item.id, 'editar')"><i
                                                class=" ri-pencil-line" style="cursor: pointer;"></i></a>
                                        <a class="link-danger" @click="EliminarTipoEtiqueta(item.id)"><i
                                                class="ri-delete-bin-5-line" style="cursor: pointer;"></i></a>
                                        {{-- <a v-if="item.estado == 1" class="link-danger" @click="AnularTipoEtiqueta(item.id)"><i class="ri-close-circle-line" style="cursor: pointer;"></i></a> --}}
                                    </div>
                                </td>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/css/dropify.min.css" />
@stop
@section('js')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    {{-- librerias externas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E="
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js"
        integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ=="
        crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/js/dropify.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>

    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/tipos_etiquetas/tipos_etiquetas.js?v={{ config('app.app_version') }}"></script>
@stop
