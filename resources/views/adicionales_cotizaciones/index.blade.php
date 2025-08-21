@extends('layouts.velzon.master')
@section('title', 'Adicionales')
@section('content_header')
    Listado Adicionales
@stop
@section('content')
    <div  id="app">
        <!-- modal -->
        <div class="modal fade" id="modal_adicional" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Adicional</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Descripción</label>
                                <input type="text" v-model="registro.descripcion" class="form-control" placeholder="Ingrese Descripción" :disabled="btnMostrar == 'ver'">
                            </div>
                            <div class="col-6 mb-4">
                                <label class="form-label">Precio</label>
                                <input type="text" id="txt_precio_adicional" class="form-control" placeholder="Ingrese valor" :disabled="btnMostrar == 'ver'">
                            </div>
                            <div class="col-6 mb-4">
                                <label class="form-label">Unidad</label>
                                <select class="form-control select" id="sel_unidad_adicional" :disabled="btnMostrar == 'ver'">
                                    <option value="0">Seleccione...</option>
                                    <option v-for="unidad in unidades" :value="unidad.id" v-text="unidad.codigo"></option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label class="form-check-label mb-0" for="flexSwitchCheckRightDisabled">Estado</label>
                                    <div class="form-check form-switch-md form-switch form-switch-success m-0">
                                        <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckRightDisabled" v-model="registro.estado" :disabled="btnMostrar == 'ver'">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                        <button v-if="btnMostrar != 'ver' && btnMostrar != 'editar'" type="button" class="btn btn-success btn-sm"  @click="GuardarAdicional()">Guardar</button>
                        <button v-if="btnMostrar == 'editar'" id="btn_actualizar" type="button" class="btn btn-success btn-sm" @click="ActualizarAdicional()">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Adicionales</h3>
                    <div class="flex-shrink-0">
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-success btn-sm" @click="Nuevo()"><i class="fas fa-plus"></i>&nbsp;Nuevo</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom-dashed border-bottom">
                <form>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="search-box">
                                <input type="text" class="form-control search" id="txt_busqueda_adicional" placeholder="Buscar" @input="BuscarAdicional()">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div style="padding: 1%;" id="adicionales">
                <div id="table_adicionales" class="table-responsive">
                    <table id="tabla_adicionales" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                        <thead class = "text-muted bg-light">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Precio</th>
                                <th scope="col">Unidad</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in adicionales_cotizaciones">
                                <td class="text-uppercase" v-text="item.id" ></td>
                                <td class="text-uppercase" v-text="item.descripcion"></td>
                                <td class="text-uppercase" v-text="FormatearNumeroMostrar(item.precio)"></td>
                                <td class="text-uppercase" v-text="item.unidad"></td>
                                <td>
                                    <span v-if="item.estado == 1" class="badge bg-soft-success text-success">Activo</span>
                                    <span v-else class="badge bg-soft-danger text-danger">Inactivo</span>
                                </td>
                                <td>
                                    <div class="hstack gap-3 fs-15">
                                        <a class="link-primary" @click="MostrarAdicional(item.id, 'ver')"><i class=" ri-eye-line" style="cursor: pointer;"></i></a>
                                        <a class="link-primary" @click="MostrarAdicional(item.id, 'editar')"><i class=" ri-pencil-line" style="cursor: pointer;"></i></a>
                                        {{-- <a class="link-danger" @click="EliminarAdicional(item.id)"><i class="ri-delete-bin-5-line" style="cursor: pointer;"></i></a> --}}
                                        <a class="link-danger" @click="CambiarEstadoAdicional(item.id, 0)" v-show="item.estado == 1"><i class="ri-close-circle-line" style="cursor: pointer;"></i></a>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/css/dropify.min.css" />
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/js/dropify.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>

    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/adicionales_cotizaciones/adicionales_cotizaciones.js?v={{ config('app.app_version') }}"></script>
@stop