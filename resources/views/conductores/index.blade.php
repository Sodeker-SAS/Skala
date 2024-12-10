@extends('layouts.velzon.master')
@section('title', 'Conductores')
@section('content_header')
    <div class="row justify-content-start align-items-start m-0">
        <span class="col-12">
            <div class="container">
                Listado Conductores
            </div>
        </span>
    </div>
@stop
@section('content')
    <div  id="app" style="padding: 1%;">
            <div class="card">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Conductores</h3>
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
                    <table class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;"    id="table_conductores">
                            <thead class="thead-light text-muted">
                                <th >Consecutivo</th>
                                <th class="all">Identificacion</th>
                                <th class="all">Nombre</th>
                                <th class="all">Apellido</th>
                                <th class="all" style="text-align: right;"> Acciones</th>
                            </thead>
                            <tbody>
                            <tr v-for="(reg, index) in conductores" :key="index">
                            <td>@{{index + 1}}</td>
                            <td>@{{reg.identificacion}}</td>
                            <td>@{{reg.nombre}}</td>
                            <td>@{{reg.apellido}}</td>
                            <td style="text-align: right;">
                                <a class="link-primary" @click="Mostrar(reg.id,'ver')" href="#!" style="margin-inline: 5px">
                                    <i class="ri-eye-line align-middle fs-16"></i>
                                </a>
                                <a class="link-primary" @click="Mostrar(reg.id,'editar')" href="#!" style="margin-inline: 5px">
                                    <i class="ri-pencil-line align-middle fs-16"></i>
                                </a>
                                <a class="link-danger" @click="Eliminar(reg.id)" href="#!" style="margin-inline: 5px">
                                    <i class="ri-close-circle-line text-danger me-2 align-bottom fs-16"></i>
                                </a>
                            </td>
                            </tr>
                            </tbody>
                        </table>
                </div>
            </div>
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Conductores</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" ></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="">Identificacion</label>
                                <input type="number" v-model="registro.identificacion" class="form-control accion" placeholder = "Ingrese identificacion">
                            </div>
                            <div class="col-6">
                                <label for="">nombre</label>
                                <input type="text" v-model="registro.nombre" class="form-control accion" placeholder = "Ingrese nombre">
                            </div>
                            <div class="col-6">
                                <label for="">apellido</label>
                                <input type="text" v-model="registro.apellido" class="form-control accion" placeholder = "Ingrese apellido">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="btn_crear" type="button" class="btn btn-success btn-sm"   @click="Crear()" v-if = "botonMostrar == 'Nuevo'" >Guardar</button>
                        <button id="btn_actualizar" type="button" class="btn btn-success btn-sm" @click="Actualizar()" v-if = "botonMostrar == 'editar'">Actualizar</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" >Cerrar</button>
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
<script src="/js/global.js"></script>
<script src="/js/conductores/conductores.js"></script>
@stop