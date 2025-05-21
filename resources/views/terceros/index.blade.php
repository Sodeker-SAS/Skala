@extends('layouts.velzon.master')
@section('title', 'Terceros')
@section('content_header')
    Listado Terceros
@stop
@section('content')
    <div id="app">
        <div id="pagina_principal">
            <div class="card" id="div_main">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Terceros</h3>
                        <div class="flex-shrink-0">
                            <div class="d-flex gap-2 flex-wrap">
                                {{-- <button class="btn btn-sm btn-danger" @click="getRetrieve()" v-show="Tipouser=='admin'">
                                    <i class="fas fa-plus"></i>&nbsp;Test
                                </button> --}}
                                <button class="btn btn-sm btn-success" @click="Nuevo()" v-show="Tipouser!='contabilidad'">
                                    <i class="fas fa-plus"></i>&nbsp;Nuevo
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border-bottom-dashed border-bottom">
                    <form>
                        <div class="row g-3">
                            <div class="col-9">
                                <div class="search-box">
                                    <input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar" @keyup="busquedaTable()">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-3">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <select name="" id="sel_search_estado_table" class="form-select">
                                            <option value="start">Seleccione...</option>
                                            <option value="1">Activo</option>
                                            <option value="0">Inactivo</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end row-->
                    </form>
                </div>
                <div style="padding: 1%; ">
                    <table class="table nowrap dataTable table-striped mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;" id="table_terceros">
                        <thead class="text-muted table-light">
                            <th>Código</th>
                            <th>Identificación</th>
                            <th class="all">Cliente</th>
                            <th class="all">Creador</th>
                            <th>Estado</th>
                            <th v-if="Tipouser=='admin' || Tipouser=='direccionCalidad'">Sagrilaft</th>
                            <th class="all"> Acciones</th>
                        </thead>
                        <tbody>
                        <tr v-for="(role,index) in terceros">
                            <td @click="Mostrar(role.id,'ver')">@{{index+1}}</td>
                            <td @click="Mostrar(role.id,'ver')">
                                <strong class="text-info">
                                    {{-- @{{role.identificacion}} --}}
                                    @{{listarIdentificaciones(role.identificacion, role.dv)}}
                                </strong>
                            </td>
                            <td @click="Mostrar(role.id,'ver')">
                                <i class="mdi mdi-account-alert-outline fs-16 text-danger" title="Información pendiente" v-if="role.telefono == null || role.telefono == '' || role.estadoTercero== 0"></i>
                                <span class="text-uppercase" v-if="role.tipoIdentificacion != 6 && role.tipoIdentificacion != 8 && role.tipoIdentificacion != 9 " :class="{'text-danger' : !role.telefono || role.estado == '0'}">@{{role.nombres}} @{{role.apellidos}}</span>
                                <span class="text-uppercase" v-else :class="{'text-danger' : !role.telefono || role.estado == '0'}">@{{ role.razon_social }}</span>
                            </td>
                            <td>
                                <!-- <span class="text-uppercase">@{{role.usuario_crea}}</span> -->
                                <span class="text-uppercase" v-text="role.usuario_crea ? role.usuario_crea.toUpperCase() : 'SIN DEFINIR'"></span>
                            </td>
                            <td @click="Mostrar(role.id,'ver')">
                                <span class="badge badge-soft-success" v-if="role.estado==1">Activo</span>
                                <span class="badge badge-soft-warning" v-else>Pendiente</span>
                            </td>
                            <td @click="Mostrar(role.id,'ver')" v-if="Tipouser=='admin' || Tipouser=='direccionCalidad'">
                                <span class="badge badge-soft-info" v-if="role.check_sagrilaft==1">Ok Sagrilaft</span>
                                <span class="badge badge-soft-warning" v-else>Pendiente</span>
                            </td>
                            <td>
                                <a class="link-primary" @click="Mostrar(role.id,'editar')" href="#!" v-show="Tipouser!='contabilidad'" style="margin-inline: 5px">
                                    <i class="ri-pencil-line align-middle fs-16"></i>
                                </a>
                                <a class="link-danger" v-show="Tipouser=='admin'" @click="Eliminar(role.id)" href="#!" style="margin-inline: 5px">
                                    <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                                </a>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row" id="div_detalle" style="visibility: hidden;display: none;">
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <button class="btn btn-sm mt-1 " @click="volverMain()"><i class=" bx bx-left-arrow-alt" style="font-size: 20px"></i></button>
                                <h4 class="card-title mb-0 flex-grow-1">Tercero</h4>
                                <label class="form-check-label mx-3" for="customSwitchsizelg">Estado</label>
                                <div class="form-check form-switch form-switch-lg flex-grow-2" dir="ltr">
                                    <input type="checkbox" class="form-check-input accion" id="customSwitchsizelg" checked="" v-model="registro.estado">
                                </div>
                                <input type="checkbox" class="btn-check" id="checkSagrilaft" checked="" v-model="registro.check_sagrilaft"  v-if="Tipouser == 'admin' && botonMostrar =='Ver' || Tipouser == 'direccionCalidad' && botonMostrar =='Ver'">
                                <label class="btn btn-sm btn-outline-secondary shadow-none mb-0 mx-2" for="checkSagrilaft" v-if="Tipouser == 'admin' && botonMostrar =='Ver' || Tipouser == 'direccionCalidad' && botonMostrar =='Ver'" @click="CambiarCheckSagrilaft()">Ok Sagrilaft</label>
                                <div class="flex-shrink-0">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button class="btn btn-sm btn-success " @click="Crear()"  v-if="botonMostrar=='Nuevo'"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                                        <button class="btn btn-sm btn-success " @click="Actualizar()"  v-if="botonMostrar=='Mostrar'" ><i class="fas fa-save"></i>&nbsp;Actualizar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body border-bottom-dashed border-bottom">
                            <p class="mb-0 flex-grow-1">Información personal *</p>
                        </div>
                        <div class="card-body">
                            <div class="row ">
                                <div class="row">
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                        <label for="sel_tipo_identificacion" class="form-label">Tipo Identificación</label>
                                        <select name="" id="sel_tipo_identificacion" class="accion select2" style="width: 100%;">
                                            <option value="0">Seleccione...</option>
                                            <option v-for="role in tiposIdentificacion" :value="role.id">
                                                @{{ role.descripcion }}
                                            </option>
                                        </select>
                                    </div> 
                                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4  mb-3">
                                        <label for="txt_identificacion" class="form-label">Identificación</label>
                                        <input type="text" id="txt_identificacion" class="form-control accion" v-model="registro.identificacion" @keyup="validarInput()"> 
                                    </div>
                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2  mb-3">
                                        <label for="txt_dv" class="form-label">Dígito Verificación</label>
                                        <input type="number" id="txt_dv" class="form-control accion" v-model="registro.dv" @keyup="validarInputDv()">
                                    </div>
                                </div>
                                <div class="row" v-if="registro.tipoIdentificacion != 6 && registro.tipoIdentificacion != 8">
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                        <label for="txt_nombres" class="form-label">Nombres</label>
                                        <input type="text" name="" id="txt_nombres" class="form-control accion" v-model="registro.nombres">
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                        <div class="form-group">
                                            <label for="txt_apellidos" class="form-label">Apellidos</label>
                                            <input type="text" name="" id="txt_apellidos" class="form-control accion" v-model="registro.apellidos">
                                        </div>
                                    </div>
                                </div>
                                <div class="row" v-if="registro.tipoIdentificacion == 6 || registro.tipoIdentificacion == 8">
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 mb-3">
                                        <label for="txt_nombres" class="form-label">Razón Social</label>
                                        <input type="text" name="" id="txt_nombres" class="form-control accion" v-model="registro.razonSocial">
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                        <div class="form-group">
                                            <label for="txt_apellidos" class="form-label">Nombre Contacto</label>
                                            <input type="text" name="" id="txt_apellidos" class="form-control accion" v-model="registro.nombreContacto">
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="col-md-6 mb-3">
                                    <label for="sel_estado" class="form-label">Estado</label>
                                    <select name="" id="sel_estado" class=" select2  accion" style="width: 100%;">
                                        <option value="0">Seleccione...</option>
                                        <option value="1">Activo</option>
                                        <option value="0">Inactivo</option>
                                    </select>
                                </div> --}}
                                <div class="row">
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                        <label for="txt_telefono" class="form-label">Teléfono</label>
                                        <input type="text" id="txt_telefono" class="form-control accion" v-model="registro.telefono">
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                        <label for="txt_email" class="form-label">Email</label>
                                        <input type="email" name="" id="txt_email" class="form-control accion" v-model="registro.email">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                        <label for="sel_municipio" class="form-label">Municipio</label>
                                        <select  id="sel_municipio" class=" select2 accion " style="width: 100%;">
                                            <option value="0">Seleccione...</option>
                                            <option v-for="role in municipios" :value="role.id_municipio">
                                                @{{ role.municipio }} -  @{{ role.departamento }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6  mb-3">
                                        <label for="txt_direccion" class="form-label">Dirección</label>
                                        <input type="text" name="" id="txt_direccion" class="form-control accion" v-model="registro.direccion">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h3 class="card-title mb-0 flex-grow-1">Proyectos</h3>
                                <div class="flex-shrink-0">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button class="btn btn-sm btn-success" @click="NuevoObra()" v-if="botonMostrar!='Ver'" data-bs-toggle="modal" data-bs-target="#exampleModalgrid">
                                            <i class="fas fa-plus"></i>&nbsp;Proyecto
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped dataTable  mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="table_obras">
                                <thead class="text-muted table-light">
                                    <th>Código</th>
                                    <th>Nombre</th>
                                    <th>Dirección</th>
                                    <th>Municipio</th>
                                    <th>Acciones</th>
                                </thead>
                                <tbody>
                                    <tr v-for="role in obras">
                                        <td>@{{role.id}}</td>
                                        <td>@{{role.nombre}}</td>
                                        <td>@{{role.direccion}}</td> 
                                        <td>@{{role.municipio}}, @{{role.departamento}}<span v-show="role.municipio=='EXTERIOR'" v-text="', '+role.nombre_lugar_exterior"></span></td>
                                        <td>
                                            <a class="link-primary" v-if="botonMostrar!='Ver'" @click="MostrarObra(role.id,'editar')" href="#!" style="margin-inline: 5px">
                                                <i class="ri-pencil-line align-middle fs-16"></i>
                                            </a>
                                            <a class="link-danger" v-if="botonMostrar!='Ver'" @click="EliminarObra(role.id)" href="#!" style="margin-inline: 5px">
                                                <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> 
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title mb-0 flex-grow-1">Adjuntos</h4>
                                <div class="flex-shrink-0">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button class="btn btn-sm btn-success" v-if="botonMostrar!='Ver'" data-bs-toggle="modal" data-bs-target="#ModalArchivo" @click="NuevoAdjunto()">
                                            <i class="fas fa-upload"></i>&nbsp;Subir
                                        </button>
                                    </div> 
                                </div>
                            </div>
                        </div>
                        <div class="card-body" v-show="botonMostrar!='Ver'" >
                            <div class="mb-2">
                                <span class="text-muted">Agregar adjuntos</span>
                            </div>
                            <div class="dropzoneAdjuntoCliente border-dashed" style="border-color:rgb(236, 236, 236) !important;text-align: center;">
                                <div class="fallback">
                                    <input name="file" type="file" multiple="multiple">
                                </div>
                                <div class="dz-message needsclick">
                                    <div class="mb-3">
                                        <i class="display-4 text-muted ri-upload-cloud-2-fill" style="color: rgb(223, 223, 223)!important;"></i>
                                    </div>
                                    <h5 class="text-muted" style="font-size: 15px;">Arrastre y suelte un archivo aquí o haga clic</h5>
                                </div>
                            </div>
                        </div> 
                        <div class="card-body">
                            <div class="vstack gap-2">
                                <div class="border rounded border-dashed p-2" v-for="role in adjuntosTerceros">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-image-2-line" v-if="role.extension=='jpg' || role.extension=='png' || role.extension=='jpg' || role.extension=='jpeg'|| role.extension=='gif' || role.extension=='bmp' || role.extension=='ico' || role.extension=='svg' || role.extension=='webp'"></i>
                                                    <i class="ri-file-ppt-2-line" v-else-if="role.extension=='ppt'"></i>
                                                    <i class="ri-file-pdf-line" v-else-if="role.extension=='pdf'"></i>
                                                    <i class="ri-file-word-2-line" v-else-if="role.extension=='doc'"></i>
                                                    <i class="ri-file-excel-2-line" v-else-if="role.extension=='xlsx'"></i>
                                                    <i class="ri-folder-zip-line" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="#" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                            <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <a :href='role.url' target="_blank" rel="noopener noreferrer">
                                                    <button type="button" class="btn btn-sm btn-icon text-muted fs-18">
                                                        <i class="ri-eye-2-line"></i>
                                                    </button>
                                                </a>
                                                <a href='#' v-show="idActual==2" @click="descargarDocumentoNas(role.id)"  rel="noopener noreferrer">
                                                    <button type="button" class="btn btn-sm btn-icon text-danger text-muted fs-18">
                                                        <i class="ri-eye-2-line text-danger"></i>
                                                    </button>
                                                </a>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" @click="MostrarArchivo(role.url,role.extension)" href="#">
                                                                <i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver
                                                            </a>
                                                        </li>
                                                        <li v-show="idActual==2">
                                                            <a class="dropdown-item" @click="MostrarArchivoNas(role.id,role.extension)" href="#">
                                                                <i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver nas
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" @click="MostrarInformacionArchivo(role.id)">
                                                                <i class="ri-pencil-fill align-bottom me-2 text-muted"></i>Editar
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" @click="EliminarAdjunto(role.id)">
                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>Eliminar
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Role</h5>
                            <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <div class="mb-3">
                                        <label class="form-label" for="">Nombre</label>
                                    <input type="text" v-model="registro.name" class="form-control accion">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="mb-3">
                                    <label class="form-label" for="">Descripción</label>
                                    <input type="text" v-model="registro.descripcion" class="form-control accion">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-success" @click="Crear()" v-if="botonMostrar=='Nuevo'">Guardar</button>
                            <button id="btn_actualizar" type="button" class="btn btn-sm btn-success" @click="Actualizar()" v-else>Actualizar</button>
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- fin modal -->
            {{-- modal --}}
            <div class="modal fade" id="exampleModalgrid" tabindex="-1" aria-labelledby="exampleModalgridLabel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="exampleModalgridLabel">Proyecto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <label for="txt_nombre_obra" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="txt_nombre_obra" placeholder="Ingrese nombre obra" v-model="registroObra.nombre">
                                </div>
                            </div><!--end col-->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label for="txt_direccion_obra" class="form-label">Dirección</label>
                                    <input type="text" class="form-control" id="txt_direccion_obra" placeholder="Ingrese dirección obra" v-model="registroObra.direccion">
                                </div>
                            </div><!--end col-->
                            <div class="row mt-3"> 
                                <div class="col-12">
                                    <label for="sel_municipio_obra" class="form-label">Municipio</label>
                                    <select  id="sel_municipio_obra" class=" select2Obra " style="width: 100%;">
                                        <option value="0">Seleccione...</option>
                                        <option v-for="role in municipios" :value="role.id_municipio">
                                            @{{ role.municipio }} -  @{{ role.departamento }}
                                        </option> 
                                    </select>
                                </div>
                            </div><!--end col-->
                            <div class="row mt-3" v-show="mostrarLugarExterior"> 
                                <div class="col-12">
                                    <label for="txt_direccion_obra" class="form-label">Nombre  Exterior</label>
                                    <input type="text" class="form-control" id="txt_lugar_exterior" placeholder="Proporcione el nombre completo de la ubicación" v-model="registroObra.nombre_lugar_exterior">
                                </div>
                            </div><!--end col-->

                           
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label for="txt_direccion_obra" class="form-label">Nombre Contacto</label>
                                    <input type="text" class="form-control" id="txt_nombre_contacto" placeholder="Ingrese nombre" v-model="registroObra.nombreContacto">
                                </div>
                            </div><!--end col-->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label for="txt_direccion_obra" class="form-label">Correo</label>
                                    <input type="text" class="form-control" id="txt_correo_contaco" placeholder="Ingrese correo" v-model="registroObra.correoContacto">
                                </div>
                            </div><!--end col-->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label for="txt_direccion_obra" class="form-label">Teléfono</label>
                                    <input type="text" class="form-control" id="txt_telefono_contacto" placeholder="Ingrese teléfono" v-model="registroObra.telefonoContacto">
                                </div>
                            </div><!--end col-->
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-sm btn-success" @click="ActualizarObra()" v-if="botonMostrarObra=='Mostrar'">Actualizar</button>
                            <button class="btn btn-sm btn-success" @click="CrearObra()" v-if="botonMostrarObra=='Nuevo'">Guardar</button>
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            {{-- fin modal --}}
            {{-- modal --}}
            <div class="modal fade" id="ModalArchivo" tabindex="-1" aria-labelledby="exampleModalgridLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="exampleModalgridLabel">Adjunto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-12">
                                    <label for="txt_nombre_documento" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="txt_nombre_documento" placeholder="Ingrese Nombre">
                                </div>
                            </div><!--end col-->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="form-check form-switch form-switch-success mb-3">
                                        <label class="form-check-label" for="SwitchCheck3">¿Con fecha vigencia?</label>
                                        <input class="form-check-input" type="checkbox" role="switch" id="SwitchCheck3" checked="" v-model="registroAdjunto.confecha">
                                    </div>
                                    <div v-if="registroAdjunto.confecha==true">
                                        <label for="txt_fecha_documento" class="form-label">Fecha Vigencia</label>
                                        {{-- <input type="text" class="form-control" id="txt_nombre_documento" placeholder="Ingrese Nombre"> --}}
                                        <input type="date" name="" id="txt_fecha_documento" class="form-control">
                                    </div>
                                </div>
                            </div><!--end col-->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label for="txt_nombre_obra" class="form-label">Archivo</label>
                                    <input type="file" id="file_imagen" name="file_imagen" class="dropify form-control" accept=".pdf, image/*, .doc, .docx, .xls, .xlsx" data-default-file="texto prueba" />
                                </div>
                            </div><!--end col-->
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-sm btn-success" id="btn_actualizar_adjunto" @click="ActualizarArchivoTercero()" v-if="botonMostrarAdjunto=='Mostrar'" >Actualizar</button>
                            <button class="btn btn-sm btn-success" id="btn_guardar_adjunto" @click="GuardarArchivoTercero()"  v-if="botonMostrarAdjunto=='Nuevo'" >Guardar</button>
                            <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            {{-- fin modal --}}
            <!-- Modal -->
            <div class="modal fade" id="iframeModal" tabindex="-1" role="dialog" aria-labelledby="iframeModalTitle" aria-hidden="true" style="width: 100% !important;">
                <div class="modal-dialog modal-fullscreen" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="iframeModalTitle">Detalles del documento</h5>
                            <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <iframe id="frame_vale" src="" frameborder="0" style="width:100% !important;height: 625px;"></iframe>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
<style>
    .file-icon > p{
        font-size: 20px !important;
    }
    /* .dataTables_paginate:hover {
    background-color: red !important;
    }
    .paginate_button:hover {
    background-color: blue !important;
    }
    .previous:hover {
    background-color: aqua !important;
    }
    .next:hover {
    background-color: cadetblue !important;
    }
    .current:active {
    background-color: rgb(202, 130, 130) !important;
    }
    .paginate_button:hover{
        background-color: chartreuse !important;
    } */
    .page-link{
        background-color: red !important;
    }
</style>
@stop
@section('js')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script> 
{{-- librerias extgernas --}}
<script src="{{ URL::asset('build/libs/dropzone/dropzone-min.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="/js/global.js"></script>
<script src="/js/synology/synology.js"></script>
<script src="/js/terceros/terceros.js"></script>
<script>
    var dropzone = new Dropzone(".dropzoneAdjuntoCliente", {
        url: 'guardarArchivoTercero',
        method: "post",
        // previewTemplate: previewTemplate,
        // previewsContainer: "#dropzone-preview",
        // acceptedFiles: ".xls,.xlsx", 
        init: function() {
            var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            this.on("sending", function(file, xhr, formData) {
                // Agregar parámetros adicionales al objeto formData
                // formData.append("param1", "valor1");
                // formData.append("param2", "valor2");
                formData.append("_token", csrfToken); 
                formData.append("data", JSON.stringify(vue_terceros.registro)); 
            });
            this.on("complete", function(fileDato) {
                // Lógica después de que se complete la carga del archivo
                console.log("Archivo cargado:", fileDato.name);
                // Aquí puedes realizar cualquier otra acción que necesites después de que se complete la carga del archivo
                //    ListarArchivosContrato();
                vue_terceros.ListarArchivosTerceros();
                // Por ejemplo, si deseas eliminar el archivo de la lista de archivos cargados y realizar una acción adicional:
                this.removeFile(fileDato);
            });
        }
    });
</script>

@stop