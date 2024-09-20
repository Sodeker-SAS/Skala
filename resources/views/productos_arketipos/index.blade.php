@extends('layouts.velzon.master')
@section('title', 'Productos Arketipos')
@section('content_header')
    Listado Productos Arketipos
@stop
@section('content')

    <div  id="app" style="padding: 1%;">
        <div id="pagina_principal">

            <div class="card">

                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Productos Arketipos</h3>
                        <div class="flex-shrink-0">
                            <div class="d-flex gap-2 flex-wrap">
                                {{-- <button class="btn btn-sm btn-success" @click="Nuevo()"><i
                                        class="fas fa-plus"></i>&nbsp;Nuevo</button> --}}

                                        <button class="btn btn-success btn-sm" @click="Nuevo()"><i class="fas fa-plus"></i>&nbsp;Nuevo</button>

                                        <div class="btn-group">
                                            <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Importación</button>
                                            <div class="dropdown-menu" style="">
                                                <a class="dropdown-item" href="formatosImportacion/formato_importacion_productos.xlsx"><i class="fas fa-download" ></i>&nbsp;Descargar Formato</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#exampleModalSmall" @click="LimpiarDrop()"><i class="fas fa-file-excel"></i>&nbsp;Subir Archivo</a>
                                            </div>
                                        </div>

{{-- 
                                        <div class="btn-group">
                                            
                                            <button type="button" class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split btn-sm" data-bs-toggle="dropdown" aria-expanded="false">
                                                Importación<span class="sr-only">Toggle Dropdown</span> <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu" style="">
                                                <a class="dropdown-item" href="formatosImportacion/formato_importacion_productos.xlsx"><i class="fas fa-download" ></i>&nbsp;Descargar Formato</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#exampleModalSmall" @click="LimpiarDrop()"><i class="fas fa-file-excel"></i>&nbsp;Subir Archivo</a>
                                            </div>
                                        </div>        --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border-bottom-dashed border-bottom">
                    <form>
                        <div class="row g-3">
                            <div class="col-xs-9 col-sm-9	col-md-9 col-lg-9">
                                <div class="search-box">
                                    <input type="text" class="form-control search" id="txt_busqueda_datatable"
                                        placeholder="Buscar" @keyup="busquedaTable()">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <div class="row g-3">
                                    {{-- <select name="" id="sel_search_estado_table" class="form-select ">
                                        <option value="start">Seleccione...</option>
                                        <option value="CREADO">CREADO</option>
                                        <option value="RADICADO">RADICADO</option>
                                        <option value="PENDIENTE">PENDIENTE</option>
                                        <option value="APROBADO">APROBADO</option>
                                    </select> --}} 
                                </div>
                            </div>
                        </div>
                       
                    </form>
                </div>


           
                {{-- <div class="row" style="padding: 1%; ">
                    <div class="col-md-6" >
                        <button class="btn btn-success btn-sm" @click="Nuevo()"><i class="fas fa-plus"></i>&nbsp;Nuevo</button>
                        <div class="btn-group">
                            
                            <button type="button" class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split btn-sm" data-bs-toggle="dropdown" aria-expanded="false">
                                Importación<span class="sr-only">Toggle Dropdown</span> <i class="mdi mdi-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu" style="">
                                <a class="dropdown-item" href="formatosImportacion/formato_importacion_productos.xlsx"><i class="fas fa-download" ></i>&nbsp;Descargar Formato</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#exampleModalSmall" @click="LimpiarDrop()"><i class="fas fa-file-excel"></i>&nbsp;Subir Archivo</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" >
                        <div class="btn-group" role="group" aria-label="Basic example" style="float: right;">
                            <button type="button" class="btn btn-outline-secondary btn-sm"  @click="opcionesListar('inicio')" >Inicial</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm"  @click="opcionesListar('menos')" >-500</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" @click="opcionesListar('todos')">Todos</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" @click="opcionesListar('mas')">+ 500</button>
                        </div>
                    </div>
                </div>
                 --}}
              
             
            
            <div class="card-body">
                {{-- <div style="padding: 1%; "> --}}
                    <table class="table table-hover table-sm nowrap dataTable mb-0"   id="table_productos">
                        <thead class="text-muted table-light">
                            <th >Código</th>
                            <th class="all">Nombre</th>
                            {{-- <th class="all">Descripción</th> --}}
                            <th class="all">Valor</th>
                            {{-- <th class="all">Decimales</th> --}}
                            <th class="all"> Acciones</th>
                        </thead>
                        <tbody>
                        <tr v-for="(reg,index) in productos" :key="index">
                        <td>@{{reg.codigo}}</td>
                        <td>@{{reg.nombre}}</td>
                        {{-- <td>@{{reg.descripcion}}</td> --}}
                        <td>@{{milesNumeros(reg.valor)}}</td>
                        {{-- <td></td> --}}
                        <td>

                            {{-- <a class="link-primary" @click="Mostrar(reg.id,'editar')" href="#!" title="Editar" style="margin-inline: 5px" v-if="reg.estado!='APROBADO'" ><i class="ri-pencil-line align-middle fs-16"></i></a>
                            <a :class="{'link-success': reg.estado == 'RADICADO', 'link-primary': reg.estado != 'RADICADO'}"  @click="AbrirModalRadicado(reg.id, reg.estado, reg.radicado)" href="#!" title="Aprobar" style="margin-inline: 5px"><i class="  bx bx-check align-middle  fs-20" ></i></a>
                            <a class="link-danger" @click="Eliminar(reg.id)" href="#!" title="Eliminar" style="margin-inline: 5px" v-if="reg.estado!='APROBADO'"><i class="ri-delete-bin-6-line align-middle fs-16" ></i></a>
 --}}

                            <a :id="reg.id" title="ver" class="link-primary" @click="Mostrar(reg.id,'ver')" ><i class="ri-eye-line align-middle fs-16"></i></a>
                            <a class="link-primary" :id="reg.id" @click="Mostrar(reg.id,'editar')" title="Editar" ><i class="ri-pencil-line align-middle fs-16"></i></a>
                            <a class="link-primary" :id="reg.id"  @click="Eliminar(reg.id)" title="Eliminar"><i class="ri-delete-bin-6-line align-middle fs-16" ></i></a>
    
                        </td> 
                        
                        {{-- <td>@{{role.descripcion}}</td>
                        <td style="text-align: right">$ @{{milesNumeros(role.valor)}},@{{role.decimal}}</td>
                    --}}
                        {{-- <td>@{{role.description}}</td> --}}
                        
                            {{-- <button :id="role.id" title="ver" class="btn btn-sm  btn-info " @click="Mostrar(role.id,'ver')"><i :id="role.id" class="far fa-eye btnclsmcver" style="color: white;"></i></button>
                        <button class="btn btn-sm btn-warning btnmostrarv" :id="role.id" @click="Mostrar(role.id,'editar')" title="Editar"><i class="far fa-edit" style="color:white;"></i>&nbsp;</button>
                        <button class="btn  btn-sm btn-danger btneliminarv" :id="role.id"  @click="Eliminar(role.id)" title="Eliminar"><i class="fas fa-trash-alt"></i>&nbsp;</button> --}}
                        
                        </tr>
                        </tbody>
                    </table>
    
                    {{-- <button id="btn_pagos" class="btn  btn-sm btn-primary btneliminarv ">Pago</button> --}}
                {{-- </div> --}}
            </div>
         
            </div> 


            <div id="exampleModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="myModalLabel">Producto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="mb-3">
                                        <label for="">Nombre</label>
                                        <input type="text" id="txt_nombre_producto" v-model="registro.nombre" class="form-control accion">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                <div class="form-group">
                                    <div class="mb-3">
                                    <label for="">Descripción</label>
                                    <input type="text" id="txt_descripcion_producto" v-model="registro.descripcion" class="form-control accion">
                                </div>
                            </div>
        
                                <div class="col-md-12">
                                <div class="form-group">
                                    <div class="mb-3">
                                    <label for="">Código</label>
                                    <input type="text" id="txt_codigo_producto" v-model="registro.codigo" class="form-control accion">
                                </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="mb-3">
                                    <label for="">Valor</label>
                                    <input type="text" id="txt_valor_producto"  class="form-control accion">
                                </div>
                                   
                                </div>
                            </div>
        
                            <div  class="col-md-12"> 
                                <div class="form-group">
                                    <div class="mb-3">
                                        <label class="form-label" for="">Categoría</label>
                                        <select id="sel_categoria" class="form-control select2" style="width: 100% !important;">
                                            <option value="producto" selected>Producto</option>
                                            <option value="servicio">Servicio</option>   
                                        </select> 
                                    </div>
                                </div>        
                            </div>
                            <div class="col-md-4" style="float: left">
                                <div class="form-group">
                                    <div class="mb-3">
                                        <label for="">Largo</label>
                                        <input type="text"  class="form-control accion" v-model="registro.largo">
                                    </div>
                                </div>
                               
                            </div>
                            <div class="col-md-4" style="float: left">
                                <div class="form-group">
                                    <div class="mb-3">
                                    <label for="">Ancho</label>
                                    <input type="text"   class="form-control accion" v-model="registro.ancho">
                                </div>
                                   
                                </div>
                            </div>
                            <div class="col-md-4" style="float: left">
                                <div class="form-group">
                                    <div class="mb-3">
                                    <label for="">Alto</label>
                                    <input type="text"   class="form-control accion" v-model="registro.alto">
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-2" hidden>
                                <div class="form-group">
                                    <label for="">Decimales ej 00 , 99</label>
                                    <input type="text" id="txt_decimales_producto" v-model="registro.decimales" value="00" class="form-control accion">
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="btn_crear" type="button" class="btn btn-success btn-sm"  @click="Crear()" v-if="botonMostrar=='Nuevo'">Guardar</button>
                            <button id="btn_actualizar" type="button" class="btn btn-success btn-sm" @click="Actualizar()" v-else>Actualizar</button>
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                        </div>

                    </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->





            <div class="modal fade bd-example-modal-sm" id="exampleModalSmall" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title m-0" id="mySmallModalLabel">Importar Productos</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div><!--end modal-header-->
                        <div class="modal-body text-center">
                            <input type="file" id="file_archivo" name="file_archivo"
                            class="dropify" data-default-file accept=".xls,.xlsx" />                                         
                        </div><!--end modal-body--> 
                        <div class="modal-footer">                                                    
                            <button type="button" class="btn btn-success btn-sm" @click="importarProducto()">Subir</button>
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                        </div><!--end modal-footer-->
                    </div><!--end modal-content-->
                </div><!--end modal-dialog-->
            </div><!--end modal-->
        </div>
    </div>
@stop  
@section('css')   
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog==" crossorigin="anonymous" referrerpolicy="no-referrer" />
{{-- <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css"> --}}
<link href="{{ URL::asset('build/libs/@tarekraafat/autocomplete.js/css/autoComplete.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
<!-- quill css -->
<link href="{{ URL::asset('build/libs/quill/quill.core.css')}}" rel="stylesheet" type="text/css" /> 
<link href="{{ URL::asset('build/libs/quill/quill.bubble.css')}}" rel="stylesheet" type="text/css" />
<link href="{{ URL::asset('build/libs/quill/quill.snow.css')}}" rel="stylesheet" type="text/css" />
<!-- Layout config Js -->
<script src="{{ URL::asset('build/js/layout.js')}}"></script>
<!-- Bootstrap Css -->
<link href="{{ URL::asset('build/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
<!-- Icons Css -->
<link href="{{ URL::asset('build/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
<!-- App Css-->
<link href="{{ URL::asset('build/css/app.min.css')}}" rel="stylesheet" type="text/css" />
<!-- custom Css-->
<link href="{{ URL::asset('build/css/custom.min.css')}}" rel="stylesheet" type="text/css" />

<style>

    #cargando-skala{
        display: none;
    }
    /* .btn-p-ver:hover{
        background-color: #1761FD !important;
    }

    .btn-p-editar:hover{
        background-color: #FFB822 !important;
    }

    .btn-p-eliminar:hover{
        background-color: #F5325C !important;
    }

    .btn-p-correo:hover{
        background-color: #12A4ED !important;
    }

    .btn-p-pdf:hover{
        background-color: #FA8F8D !important;
    }

    .btn-p:hover > i {
        color: white !important;
    } */
</style>
@stop
@section('js')
<script src="{{ URL::asset('build/libs/@tarekraafat/autocomplete.js/autoComplete.min.js') }}"></script>

<script src="{{ URL::asset('build/libs/dropzone/dropzone-min.js') }}"></script>
{{-- <script src="{{ URL::asset('build/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

<script src="{{ URL::asset('build/libs/node-waves/waves.min.js')}}"></script>


<script src="{{ URL::asset('build/libs/quill/quill.min.js')}}"></script> --}}

<!-- glightbox js -->
{{-- <script src="{{ URL::asset('build/libs/glightbox/js/glightbox.min.js')}}"></script> --}}
<!-- fgEmojiPicker js -->

<!-- chat init js -->
<script src="{{ URL::asset('build/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script> 
<script src="{{ URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js')}}"></script>
{{-- <script src="{{ URL::asset('build/libs/simplebar/simplebar.min.js')}}"></script> --}}

{{-- <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/feather-icons/feather.min.js')}}"></script>
 --}}
{{-- <script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script> --}}
{{-- <script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script> --}}
{{-- <script src="{{ URL::asset('build/js/plugins.js')}}"></script>   --}}
<script src="{{ URL::asset('build/js/app.js')}}"></script>  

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="/js/global.js"></script> 
<script src="/js/productosArketipos/productosArketipos.js"></script>
{{-- <script src="/cleave.js/cleave.min.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.0.2/cleave.min.js" integrity="sha512-SvgzybymTn9KvnNGu0HxXiGoNeOi0TTK7viiG0EGn2Qbeu/NFi3JdWrJs2JHiGA1Lph+dxiDv5F9gDlcgBzjfA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
      var cleaveNumeral = new Cleave('#txt_valor_producto', {
        numeral: true,
        numeralDecimalMark: ',',
        delimiter: '.',
        numeralThousandsGroupStyle: 'thousand'
    });
</script>

@stop