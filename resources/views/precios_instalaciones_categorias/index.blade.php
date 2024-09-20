@extends('layouts.velzon.master')
@section('title', 'Categorías')
@section('content_header')
    <div class="row justify-content-start align-items-start m-0">
        <span class="col-12">
            <div class="container">
                Categorías
            </div>
        </span>
    </div>
@stop
@section('content')
    <div  id="app" style="padding: 1%;">
            <div class="card">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Categorías</h3>
                        <div class="flex-shrink-0">
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-sm btn-success" @click="Nuevo()">
                                    <i class="fas fa-plus"></i>&nbsp;Nuevo
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border-bottom-dashed border-bottom">
                    <form>
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="search-box">
                                    <input type="text" class="form-control search" id="txt_busqueda_datatable"
                                        placeholder="Buscar" @keyup="busquedaTable()">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </form>
                </div>
                <div class="card-body">
                    <table class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;"  id="table_precios_instalaciones_categorias">
                        <thead class="tthead-light text-muted">
                            <th >Código</th>
                            <th class="all">Descripción</th>
                            <th class="all"> Acciones</th>
                        </thead>
                        <tbody>
                        <tr v-for="(reg, index) in precios_instalaciones_categorias" :key="index">
                        <td>@{{index + 1}}</td>
                        <td class="text-uppercase" >@{{reg.descripcion}}</td>
                        <td>
                            <a class="link-primary" title="Ver" @click="Mostrar(reg.id,'ver')" href="#!" style="margin-inline: 5px"><i class="ri-eye-line align-middle fs-16"></i></a>
                            <a class="link-primary" title="Editar" @click="Mostrar(reg.id,'editar')" href="#!" style="margin-inline: 5px"><i class="ri-pencil-line align-middle fs-16"></i></a>
                            <a class="link-danger" title="Eliminar" @click="Eliminar(reg.id)" href="#!" style="margin-inline: 5px"><i class="ri-delete-bin-6-line align-middle fs-16"></i></a>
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
                            <h5 class="modal-title" id="exampleModalLabel">Categoría</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <div class="mb-3">
                                    <label class="form-label" for="">Descripción</label>
                                    <input type="text" v-model="registro.descripcion" class="form-control accion" placeholder="Ingrese descripción">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                            <button id="btn_actualizar" type="button" class="btn btn-success btn-sm" @click="Actualizar()" v-show="botonMostrar=='Editar'">Actualizar</button>
                            <button type="button" class="btn btn-success btn-sm"  @click="Crear()" v-show="botonMostrar=='Nuevo'">Guardar</button>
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    </style>
@stop
@section('js')
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E="
crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js"
integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ=="
crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- // --}}
<script src="/js/global.js"></script>
<script src="/js/precios_instalaciones_categorias/precios_instalaciones_categorias.js"></script>
@stop