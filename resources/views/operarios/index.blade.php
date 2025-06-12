@extends('layouts.velzon.master')
@section('title', 'Operarios')
@section('content_header')
    Listado Usuarios 
@stop
@section('content')
<div  id="app" style="padding: 1%;">
    <div id="pagina_principal">
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Operarios</h3>
                    <div class="flex-shrink-0">
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-sm btn-success" @click="Nuevo()"><i
                                    class="fas fa-plus"></i>&nbsp;Nuevo</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom-dashed border-bottom">
                <form>
                    <div class="row g-3">
                        <div class="col-xs-12 col-sm-12	col-md-12 col-lg-12">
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
            {{-- <div class="btn-group-sm" style=" padding: 1%;">
                <button class="btn btn-success btn-sm" @click="Nuevo()"><i class="fas fa-plus"></i>&nbsp;Nuevo</button>
            </div> --}}
            <div style="padding: 1%;">
                <table class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%; visibility:hidden" id="table_operarios">
                    <thead class="text-muted table-light">
                        <th>Consecutivo</th>
                        <th>Identificación</th>
                        <th>Nombre</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="all"> Acciones</th>
                    </thead>
                    <tbody>
                        <tr v-for="user in operarios">
                            <td>@{{user.id}}</td>
                            <td>@{{user.nombre}} </td>
                            <td>@{{user.identificacion}}</td>
                            <td>@{{user.rol}}</td>
                            <td>  <span :class="['badge', user.estado == 1 ? 'bg-success' : 'bg-danger']">@{{ user.estado == 1 ? 'Activo' : 'Inactivo' }}</span></td>
                            <td>
                                <a class="link-primary"  @click="Mostrar(user.id,'ver')" title="Editar" href="#!" style="margin-inline: 5px"><i class="ri-eye-line align-middle fs-16"  ></i>&nbsp;</a>
                                <a class="link-primary"  @click="Mostrar(user.id,'editar')" title="Editar" href="#!" style="margin-inline: 5px"><i class="ri-pencil-line align-middle fs-16"  ></i>&nbsp;</a>
                                <a class="link-danger"  @click="Eliminar(user.id)" title="Eliminar" href="#!" style="margin-inline: 5px"><i class="ri-delete-bin-6-line align-middle fs-16"  ></i>&nbsp;</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- modal -->

        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Operario</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-12" v-if="botonMostrar === 'Nuevo'">
                                <div class="form-check form-check-right mb-2">
                                    <input class="form-check-input" type="checkbox" name="formCheckboxRight" id="formCheckboxRight1" v-model="necesitaCredenciales">
                                        <label class="form-check-label" for="formCheckboxRight1">
                                            Nesesita Credenciales?
                                        </label>
                                    </div>
                            </div>
                            <hr style="margin-top: 10px;" v-if="botonMostrar === 'Nuevo'">
                            <div class="form-group col-6">
                                <div class="mb-3">
                                    <label class="form-label" for="">Nombre</label>
                                    <input type="text" v-model="registro.nombre" class="form-control accion" placeholder="Ingrese nombre">
                                </div>
                            </div>
                            <div class="form-group col-6">
                                <div class="mb-3">
                                    <label  class="form-label" for="">Identificación</label>
                                    <input type="number" v-model="registro.identificacion" class="form-control accion" placeholder="Ingresar Identificación">
                                </div>
                            </div>

                            <div class="form-group col-4">
                                <div class="mb-3">
                                    <label class="form-label"  for="">Maquina</label>
                                    <select id="sel_maquina" name="" class="form-control select2 accion custom-select"  style="border: 1px solid #e3ebf6 !important;width: 100%; " >
                                        <option value="0" selected>Seleccione...</option>
                                        <option v-for="item in maquinas" :value="item.id">@{{item.nombre}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-4">
                                <div class="mb-3">
                                    <label class="form-label"  for="">Estado</label>
                                    <select id="sel_estado" name="" class="form-control select2 accion custom-select"  style="border: 1px solid #e3ebf6 !important;width: 100%; " >

                                        <option value="0" selected>Seleccione...</option>
                                        <option value="1">Activo</option>
                                        <option value="2">Inactivo</option>
                                    </select>
                                </div>
                            </div>

                            <div  class="form-group col-4">
                                <div class="mb-3">
                                    <label class="form-label"  for="">Rol</label>
                                    <select id="sel_rol" class="form-control select2 accion custom-select" style="border: 1px solid #e3ebf6 !important;width: 100%; " >

                                        <option value="0">Seleccione...</option>
                                        <option value="12">Área Pintura</option>
                                        <option value="46">Supervisor Pintura</option>
                                        <option value="49">Almacén Aluminio</option>
                                        <option value="10">Área Troquelado</option>
                                        <option value="41">Supervisor Troquelado</option>
                                        <option value="42">Troquelador</option>
                                        <option value="9">Área Corte</option>
                                        <option value="39">Supervisor Corte</option>
                                        <option value="13">Área Ensamble</option>
                                        <option value="43">Supervisor Ensamble</option>
                                        <option value="44">Ensamblador</option>
                                        <option value="51">Vidrio</option>
                                        <option value="52">Supervisor Vidrio</option>
                                        <option value="45">Supervisor Calidad</option>
                                        <option value="53">Supervisor Silicona</option>
                                        <option value="54">Área Silicona</option>
                                    </select>
                                </div>
                            </div>

                            <div  class="form-group col-12"  v-show="necesitaCredenciales" >

                                <div class="mb-3">
                                    <label class="form-label"  for="">Correo Electronico</label>
                                    <input type="text" v-model="registro.correo" class="form-control accion" placeholder="Ingresar correo">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">

                        <button type="button" class="btn btn-success btn-sm" @click="Crear()" v-if="botonMostrar === 'Nuevo'">Guardar</button>
                        <button type="button" class="btn btn-success  btn-sm" @click="Actualizar()" v-if="botonMostrar == 'editar'">Actualizar</button>
                        <button type="button" class="btn btn-secondary  btn-sm" data-bs-dismiss="modal">Cerrar</button>

                    </div>
                </div>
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
    <style>
        .modal-header{
            background-color: #f3f6f9 !important;
            padding-bottom: 10px !important;
        }
    </style>
@stop
@section('js')
<script>
    setTimeout(() => {
                        $("#layout-wrapper").css("display", "");
                        $("#cargando-skala").css("display", "none");
                    }, 1000);
</script>
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script> --}}
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="/js/global.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
<script src="/js/operarios/operarios.js?v=<?php echo date('YmdHis'); ?>"></script>
{{-- <script src="{{ URL::asset('build/js/pages/select2.init.js')}}"></script> --}}
@stop
