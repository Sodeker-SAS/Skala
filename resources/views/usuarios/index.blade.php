@extends('layouts.velzon.master')
@section('title', 'Usuarios')
@section('content_header')
    Listado Usuarios 
@stop
@section('content')
<div  id="app" style="padding: 1%;">
    <div id="pagina_principal">
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Usuarios</h3>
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
                <table class="table nowrap dataTable mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%; visibility:hidden" id="table_usuarios">
                    <thead class="text-muted table-light">
                        <th>Consecutivo</th>
                        <th>Nombre</th>
                        <th>Identificación</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="all"> Acciones</th>
                    </thead>
                    <tbody>
                        <tr v-for="user in usuarios">
                            <td>@{{user.id}}</td>
                            <td>@{{user.name}} </td>
                            <td>@{{user.identificacion}}</td>
                            <td>@{{user.descript}}</td>
                            <td>
                                <span v-if="user.estado == 1" class="badge bg-soft-success text-success text-uppercase">Activo</span>
                                <span v-else class="badge bg-soft-danger text-danger text-uppercase">Inactivo</span>
                            </td>
                            <td>
                                <a class="link-primary"  @click="Mostrar(user.id,'ver')" title="Editar" href="#!" style="margin-inline: 5px"><i class="ri-eye-line align-middle fs-16"  ></i>&nbsp;</a>
                                <a class="link-primary"  @click="Mostrar(user.id,'editar')" title="Editar" href="#!" style="margin-inline: 5px"><i class="ri-pencil-line align-middle fs-16"  ></i>&nbsp;</a>
                                <a class="link-info" @click="ReEnviarMailCreacion(user.id)" title="Reenviar credenciales" href="#!" style="margin-inline: 5px"><i class="ri-mail-send-line align-middle fs-16"></i>&nbsp;</a>
                                <a class="link-danger"  @click="Eliminar(user.id)" title="Eliminar" href="#!" style="margin-inline: 5px" v-if="tipoUser != 'gestion_humana'"><i class="ri-delete-bin-6-line align-middle fs-16"  ></i>&nbsp;</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- modal -->

        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-xl">

                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Usuario</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <div class="mb-3">
                                        <label class="form-label" for="">Nombre</label>
                                        <input type="text" v-model="registro.name" class="form-control accion" placeholder="Ingrese nombre">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="mb-3">
                                        <label  class="form-label" for="">Correo Electrónico</label>
                                        <input type="text" v-model="registro.email" class="form-control accion" placeholder="Ingresar correo">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="mb-3">
                                        <label class="form-label"  for="">Identificación</label>
                                        <input type="number" v-model="registro.identificacion" class="form-control accion" placeholder="Ingresar identificación">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="mb-3">
                                        <label class="form-label"  for="">Teléfono</label>
                                        <input type="number" v-model="registro.telefono" class="form-control accion" placeholder="Ingresar teléfono">
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                                <div  class="form-group">
                                    <div class="mb-3">
                                        <label class="form-label"  for="">Rol</label>
                                        <select id="sel_registro_role" name=""   v-model="registro.role"  class="form-control select2 accion custom-select"  style="border: 1px solid #e3ebf6 !important;width: 100%; " >
                                            <option value="0">Seleccione...</option>
                                            <option v-for="role in roles" :value="role.id">
                                                @{{ role.description }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div  class="form-group">
                                    <div class="mb-3 ">
                                        <label for="" class="form-label btnaccion">Departamento</label>
                                        <select name="" id="sel_departamento_det" class="form-control select2 btnaccion accion custom-select" style="border: 1px solid #e3ebf6 !important;width: 100%; ">
                                            <option value="0">Seleccione...</option>
                                            <option v-for="depar in departamentos" v-bind:value="depar.id_departamento">
                                                @{{ depar.departamento }}
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div  class="form-group">
                                    <div class=" mb-3 ">
                                        <label for="" class=" form-label btnaccion">Municipio</label>
                                        <select name="" id="sel_municipio_sel" class="form-control select2 custom-select btnaccion accion " style="border: 1px solid #e3ebf6 !important;width: 100%; ">
                                            <option value="0">Seleccione...</option>
                                            <option v-for="municipiosfiltrado in municipiosfiltrados" v-bind:value="municipiosfiltrado.id_municipio">
                                                @{{ municipiosfiltrado.municipio }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label"  for="">Estado</label>
                                    <select id="sel_registro_estado" name=""   v-model="registro.estado"  class="form-control select2 accion custom-select" style="border: 1px solid #e3ebf6 !important;width: 100%; "  >                                       
                                        <option :value="1">Activo</option>
                                        <option :value="0">Inactivo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success  btn-sm"  @click="Crear()" v-if="botonMostrar=='Nuevo'">Guardar</button>
                    <button type="button" class="btn btn-success  btn-sm" @click="Actualizar()" v-if="botonMostrar == 'editar'">Actualizar</button>
                    <button type="button" class="btn btn-secondary  btn-sm" data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- fin modal -->
    
    <div class="modal fade bd-example-modal-sm" id="modalFechaVencimiento" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title m-0" id="mySmallModalLabel">Cambiar fecha de vencimiento </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div><!--end modal-header-->
                <div class="modal-body text-center">
                    <label class="form-label"  for="">Fecha de vencimiento membresía</label>
    
                    <input type="date" class="form-control" v-model="registro.fechaVencimiento"> 
    
                </div><!--end modal-body-->
                <div class="modal-footer">                                                    
                    <button type="button" class="btn btn-soft-success btn-sm" @click="actualizarFechaVencimiento()">Actualizar</button>
                    <button type="button" class="btn btn-soft-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
                </div><!--end modal-footer-->
            </div><!--end modal-content-->
        </div><!--end modal-dialog-->
    </div><!--end modal-->
    
    
    
    
    <div class="modal fade bd-example-modal-sm" id="exampleModalFirma" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title m-0" id="mySmallModalLabel">Firma</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div><!--end modal-header-->
                <div class="modal-body text-center">
                    <input type="file" id="file_imagen" name="file_imagen"
                    class="dropify" data-default-file />                                          
                </div><!--end modal-body-->
                <div class="modal-footer">                                                    
                    <button class="btn btn-outline-success mt-3 btn-sm" @click="GuardarFile('nuevo')"><i class="fas fa-save"></i>&nbsp;Actualizar Firma</button>
                    {{-- <button class="btn btn-outline-warning mt-3 btn-sm"  id="btn_mostrar_edit" data-bs-toggle="modal" data-bs-target="#exampleModalLarge"><i class="fas fa-edit"></i>&nbsp;Editar imagen</button> --}}
                </div><!--end modal-footer-->
            </div><!--end modal-content-->
        </div><!--end modal-dialog-->
    </div><!--end modal-->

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
<script src="/js/usuarios/usuarios.js?v=<?php echo date('YmdHis'); ?>"></script>
{{-- <script src="{{ URL::asset('build/js/pages/select2.init.js')}}"></script> --}}
@stop
