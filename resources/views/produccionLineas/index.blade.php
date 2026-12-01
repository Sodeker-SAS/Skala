@extends('layouts.velzon.master')
@section('title', 'Producción Líneas')
@section('content_header')
    Listado Lineas
@stop
@section('content')
    <div  id="app">
        <div id="pagina_principal">

            <div class="card">
                    <div class="card-header border-bottom-dashed">
                        <div class="d-flex align-items-center">
                            <h3 class="card-title mb-0 flex-grow-1">Líneas</h3>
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
                                        <input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar" @keyup="busquedaTable()">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                                <!--end col-->
                                {{-- <div class="col-xl-6">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <select name="" id="sel_search_estado_table" class="form-select ">
                                                <option value="start">Seleccione...</option>
                                                <option value="1">Activo</option>
                                                <option value="0">Inactivo</option>
                                            </select>
                                        </div>
                                    </div>
                                </div> --}}

                            </div>
                            <!--end row-->
                        </form>
                    </div>

                    <div style="padding: 1%; ">
                        <table class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;"   id="table_produccionLineas">
                            <thead class="thead-light text-muted">
                                <th >Código</th>
                                <th>Nombre</th>

                                <th class="all"> Acciones</th>
                            </thead>
                            <tbody>
                            <tr v-for="item in produccionLineas">
                            <td>@{{item.id}}</td>
                            <td>
                                @{{item.descripcion}}
                                <span v-if="item.estado == 0" class="badge bg-soft-danger text-danger ms-1">Inactiva</span>
                            </td>

                            <td>
                                <a class="link-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Ver" @click="Mostrar(item.id,'ver')" href="#!" style="margin-inline: 5px"><i class="ri-eye-line align-middle fs-16"></i></a>
                                <a class="link-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Editar" @click="Mostrar(item.id,'editar')" href="#!" style="margin-inline: 5px"><i class="ri-pencil-line align-middle fs-16"></i></a>
                                <!-- En uso: solo se puede inactivar -->
                                <a v-if="item.estado == 0" class="link-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Activar" @click="CambiarEstado(item, 1)" href="#!" style="margin-inline: 5px"><i class="ri-checkbox-circle-line align-middle fs-16"></i></a>
                                <a v-if="item.en_uso && item.estado == 1" class="link-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Inactivar (la línea está en uso)" @click="CambiarEstado(item, 0)" href="#!" style="margin-inline: 5px"><i class="ri-forbid-line align-middle fs-16"></i></a>
                                <a v-if="!item.en_uso" class="link-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Eliminar" @click="Eliminar(item.id)" href="#!" style="margin-inline: 5px"><i class="ri-delete-bin-6-line align-middle fs-16"></i></a>
                            </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
            </div>
            <!-- modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xs">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Línea</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="mb-3">
                                <label class="form-label" for="">Descripción</label>
                                <input type="text" placeholder="Ingrese descripción" v-model="registro.descripcion" class="form-control accion">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                        <button type="button" class="btn btn-success btn-sm"  @click="Crear()" v-show="botonMostrar=='Nuevo'">Guardar</button>
                        <button id="btn_actualizar" type="button" class="btn btn-success btn-sm" @click="Actualizar()" v-show ="botonMostrar=='Editar'">Actualizar</button>
                    </div>
                </div>
            </div>
            </div>
        </div>
            <!-- fin modal -->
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
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="/js/global.js"></script>
<script src="/js/produccionLineas/produccionLineas.js"></script>
@stop