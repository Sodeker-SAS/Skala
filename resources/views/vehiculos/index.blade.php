@extends('layouts.velzon.master')
@section('title', 'Vehículos')
@section('content_header')
   
    <div class="row justify-content-start align-items-start m-0">
        <span class="col-12">
            <div class="container">
                Listado Vehículos
            </div>
        </span>
    </div>
@stop
@section('content')
    <div  id="app" style="padding: 1%;">
            <div class="card">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Vehículos</h3>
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
                    <table class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;"  id="table_vehiculos">
                        <thead class="tthead-light text-muted">
                            <th >Código</th>
                            <th class="all">Placa</th>
                            <th class="all">Tipo Vehículo</th>
                            <th class="all"> Acciones</th>
                        </thead>
                        <tbody>
                        <tr v-for="(reg, index) in vehiculos" :key="index">
                        <td>@{{index + 1}}</td>
                        <td>@{{reg.descripcion}}</td>
                        <td>@{{reg.nombreTipoVehiculo}}</td>
                        <td style="text-align: right;">
                            {{-- <span :id="reg.id" title="ver" class="text-info " @click="Mostrar(reg.id,'ver')"><i :id="reg.id" class="far fa-eye " ></i></span>
                            <span class="text-warning" :id="reg.id" @click="Mostrar(reg.id,'editar')" title="Editar"><i class="far fa-edit " ></i>&nbsp;</span>
                            <span class="text-danger" :id="reg.id" v-if="tipoUser == 'admin'" @click="Eliminar(reg.id)" title="Eliminar"><i class="fas fa-trash-alt "></i>&nbsp;</span> --}}

                            
                            <a class="link-primary" @click="Mostrar(reg.id,'ver')" href="#!" style="margin-inline: 5px"><i class="ri-eye-line align-middle fs-16"></i></a>
                            <a class="link-primary" @click="Mostrar(reg.id,'editar')" href="#!" style="margin-inline: 5px"><i class="ri-pencil-line align-middle fs-16"></i></a>
                            <a class="link-danger" @click="Eliminar(reg.id)" href="#!" style="margin-inline: 5px"><i class="ri-delete-bin-6-line align-middle fs-16"></i></a>
                        </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>            
            <!-- fin modal -->
            <comp-modal-vehiculo ref="modalVehiculoComponent" v-bind:modulo="'vehiculos'">
            </comp-modal-vehiculo>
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

{{-- <script src="https://cdn.jsdelivr.net/npm/vue@2.5.16/dist/vue.js"></script> --}}
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}
<!-- <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script> -->
<script src="/js/global.js"></script> 
<script src="/js/vehiculos/componentes/comp-modal-vehiculos.js"></script> 
<script src="/js/vehiculos/vehiculos.js"></script> 
@stop