@extends('layouts.velzon.master')
@section('title', 'Radicación')
@section('content_header')
    Listado radicados 
@stop
@section('content')
<div id="app" style="padding: 0%;" class="">
    <div id="pagina_principal">

        <div class="modal fade" id="ModalArchivo" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalgridLabel">Adjunto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="javascript:void(0);">
                            <div class="row ">
                                <div class="col-md-12">
                                    <div>
                                        <label for="txt_nombre_obra" class="form-label">Archivo</label>
                                        <input type="file" id="file_imagen" name="file_imagen"
                                        class="dropify form-control" data-default-file />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">  
                        <button class="btn btn-sm btn-success" @click="GuardarArchivoPlanos()" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                        <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="ModalRemisionesCarpetas" tabindex="-1" aria-labelledby="ModalPerfilesLabel">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="ModalPerfilesLabel">Remisiones</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3" style="margin: 1%">
                        
                        <div class="row" style="margin: 1%" >
                            <div class="col-12 mb-3">
                                <label class="form-label" for="">Subir Archivos</label>
                                <input class="form-control" type="file" id="fileremisionescarpetas" name="files[]"  multiple>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">             
                        <button class="btn btn-sm btn-success" @click="CrearAdjuntoRemisionCarpetaRadicado()" >Guardar</button>                    
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
            </div>
        </div>

        <div class="modal fade" id="ModalOrdenesCarpetas" tabindex="-1" aria-labelledby="ModalPerfilesLabel">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="ModalPerfilesLabel">Orden</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3" style="margin: 1%">
                        
                        <div class="row" style="margin: 1%" >
                            <div class="col-12 mb-3">
                                <label class="form-label" for="">Subir Archivos</label>
                                <input class="form-control" type="file" id="fileordenescarpetas" name="files[]"  multiple>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">             
                        <button class="btn btn-sm btn-success" @click="CrearAdjuntoOrdenCarpetaRadicado()" >Guardar</button>                    
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
            </div>
        </div>

        <div class="modal fade" id="iframeModal" tabindex="-1" role="dialog" aria-labelledby="iframeModalTitle" aria-hidden="true" style="width: 100% !important; ">
            <div class="modal-dialog modal-fullscreen" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="iframeModalTitle">Detalles del documento</h5>
                        <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"></span>
                        </button>
                    </div> 
                    <div class="modal-body">
                        <iframe id="frame_vale" src="" frameborder="0" style="width:100% !important;height: 100% !important;"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-soft-dark mt-3" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div> 
        </div>
        <div class="modal fade" id="exampleModalgrid" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalgridLabel">Requisición/Reposición</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <label class="form-label" for="">Tipo</label>
                            <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                <select id="sel_tipos" class="select2 form-control custom-select  "
                                    style="width:100%; height:36px !important;">
                                    <option value="0" selected>Seleccione...</option>
                                    <option value="">ACCESORIOS</option>
                                    <option value="">PERFILES</option>
                                    <option value="">VIDRIOS-PANELES</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="ActualizarObra()" v-if="botonMostrarObra=='Mostrar'">Actualizar</button>
                        <button class="btn btn-sm btn-success" @click="CrearObra()" v-if="botonMostrarObra=='Nuevo'">Guardar z</button>
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div> 
        </div>
        <div class="modal fade" id="ModalAccesorios" tabindex="-1" aria-labelledby="ModalAccesoriosLabel">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="ModalAccesoriosLabel">Accesorio</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="card-body">
                        <div class="row mt-3" style="margin: 1%">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12  mb-3">
                                <label class="form-label" for="">Referencia</label>

                                {{-- <input type="text" class="form-control accion accionaccesorios" v-model="registroAccesorio.referencia"> --}}
                                <select id="sel_ref_accesorio" class="select2accesorio accion accionaccesorios" style="width: 100%;">
                                    <option value="0">Seleccione...</option>
                                    <option class="text-uppercase" v-for="item in accesorios" :value="item.id">
                                        @{{ item.referencia + ' - ' + item.descripcion }} 
                                    </option>
                                </select> 
                            </div>
                        </div>
                        <div class="row" style="margin: 1%">
                            <div class="col-md-6  mb-3">
                                <label class="form-label" for="">Cantidad</label>
                                <input type="text" class="form-control accion accionaccesorios" v-model="registroAccesorio.cantidad" placeholder="Ingrese cantidad">
                            </div>
                            <div class="col-md-6  mb-3">
                                <label class="form-label" for="">Planos</label>
                                {{-- <input type="text" class="form-control accion accionaccesorios" v-model="registroAccesorio.totalPlanos"> --}}
                                <select class="form-control accion accionaccesorios"  v-model="registroAccesorio.totalPlanos">
                                    <option value='NO' selected>NO</option>
                                    <option value='SI'>SI</option>
                                </select>
                            </div>
                        </div>
                        {{-- <div class="row" style="margin: 1%">
                            <div class="col-12 mb-3">
                                <label class="form-label" for="">Descripción</label>
                                <textarea name="" id="" rows="2" class="form-control accion accionaccesorios" v-model="registroAccesorio.descripcion" placeholder="Ingrese descripción"></textarea>
                            </div>
                        </div> --}}
                        <div class="row" style="margin: 1%">
                            <div class="col-12 mb-3">
                                <label class="form-label" for="">Observaciones</label>
                                <textarea name="" id="" rows="2" class="form-control accion accionaccesorios"  v-model="registroAccesorio.observaciones" placeholder="Ingrese observación"></textarea>
                            </div>
                        </div>

                        <div class="row" style="margin: 1%" v-show="registroAccesorio.totalPlanos=='SI'">
                            <div class="col-12 mb-3">
                                <label class="form-label" for="">Subir Archivos </label>
                                <input class="form-control" type="file" id="fileAccesorios" name="files[]"  multiple>
                            </div>
                        </div>

                        <div class="vstack gap-2  mt-3" v-show="accesorios_adjuntos.length > 0 " >
                            <div class="border rounded border-dashed p-2" v-for="role in accesorios_adjuntos">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip' || role.extension === 'rar'" style="color: blue;"></i>
                                                <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>
                                               
                                                <i class="ri-file-unknown-fill" v-else></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h5 class="fs-13 mb-1"><a href="#" @click="MostrarArchivoContrato(role.url,role.extension)" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                        <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="d-flex gap-1">
                                                <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown" style="cursor: pointer; margin-right: 20px">
                                                <a
                                                    class="shadow-none"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-more-fill"></i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)">
                                                            <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                        </a>
                                                    </li>
                                                    <li ><a class="dropdown-item" :href='role.url' target="_blank" rel="noopener noreferrer" ><i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar</a>
                                                    </li>
                                                    <li class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item" v-show="accionMostrarAccesorio==true" @click="eliminarArchivoModuloRadicado(role.id, 'accesorios')">
                                                            <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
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
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="ActualizarAccesorioRadicado()" v-if="botonMostrarAccesorio=='Mostrar'">Actualizar</button>
                        <button class="btn btn-sm btn-success" @click="CrearAccesorioRadicado()" v-else-if="botonMostrarAccesorio=='Nuevo'">Guardar </button>
                        <span v-else></span>
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="ModalPerfiles" tabindex="-1" aria-labelledby="ModalPerfilesLabel">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="ModalPerfilesLabel">Perfil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3" style="margin: 1%">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12  mb-3 mt-3">
                                <label class="form-label" for="">Referencia</label>
                                <select id="sel_ref_perfiles" class="select2perfiles accion accionperfil" style="width: 100%;">
                                    <option value="0">Seleccione...</option>
                                    <option class="text-uppercase" v-for="item in perfiles" :value="item.id">
                                        @{{ item.referencia + ' - ' + item.descripcion }} 
                                    </option>
                                </select> 
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-3">
                                <label class="form-label" for="">Acabado</label>
                                {{-- <input type="text" class="form-control accion accionperfil" v-model="registroPerfil.acabado"> --}}
                                <select class="form-control accion accionperfil" name="" id="sel_acabado">
                                    <option value="0">Seleccione...</option>
                                    <option :value="item.id" v-for="item in acabados"> @{{item.tratamiento_fppro}}</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="">Cantidad</label>
                                <input type="text" class="form-control accion accionperfil" v-model="registroPerfil.cantidad" placeholder="Ingrese cantidad">
                            </div>
                            <div class=" col-md-6   mb-3">
                                <label class="form-label" for="">Planos</label>
                                {{-- <input type="text" class="form-control accion accionperfil" v-model="registroPerfil.planos"> --}}
                                <select class="form-control accion accionperfil"  v-model="registroPerfil.planos">
                                    <option value='NO' selected>NO</option>
                                    <option value='SI'>SI</option>
                                </select>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-3">
                                <label class="form-label" for="">Longitud <span class="text-muted">(mm)</span></label>
                                <input type="text" class="form-control accion accionperfil" v-model="registroPerfil.longitud" placeholder="Ingrese longitud en milímetros">
                            </div>
                            {{-- <div class="col-12 mb-3">
                                <label class="form-label" for="">Descripción</label>
                                <textarea name="" id="" rows="2" class="form-control accion accionperfil" v-model="registroPerfil.descripcion" placeholder="Ingrese descripción"></textarea>
                            </div> --}}
                            <div class="col-12 mb-3">
                                <label class="form-label" for="">Observaciones</label>
                                <textarea name="" id="" rows="2" class="form-control accion accionperfil" v-model="registroPerfil.observaciones" placeholder="Ingrese observación"></textarea>
                            </div>
                        </div>
                        <div class="row" style="margin: 1%" v-show="registroPerfil.planos=='SI'">
                            <div class="col-12 mb-3">
                                <label class="form-label" for="">Subir Archivos</label>
                                <input class="form-control" type="file" id="fileperfiles" name="files[]"  multiple>
                            </div>
                        </div>

                        <div class="vstack gap-2  mt-3" v-show="perfiles_adjuntos.length > 0 " >
                            <div class="border rounded border-dashed p-2" v-for="role in perfiles_adjuntos">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip' || role.extension === 'rar'" style="color: blue;"></i>
                                                <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>
                                                <i class="ri-file-unknown-fill" v-else></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h5 class="fs-13 mb-1"><a href="#" @click="MostrarArchivoContrato(role.url,role.extension)" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                        <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="d-flex gap-1">
                                                <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown" style="cursor: pointer; margin-right: 20px">
                                                <a
                                                    class="shadow-none"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-more-fill"></i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)">
                                                            <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                        </a>
                                                    </li>
                                                    <li ><a class="dropdown-item" :href='role.url' target="_blank" rel="noopener noreferrer" ><i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar</a>
                                                    </li>
                                                    <li class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item" v-show="accionMostrarPerfiles==true" @click="eliminarArchivoModuloRadicado(role.id, 'perfiles')">
                                                            <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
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
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="ActualizarPerfilRadicado()" v-if="botonMostrarPerfil=='Mostrar'">Actualizar</button>
                        <button class="btn btn-sm btn-success" @click="CrearPerfilRadicado()" v-else-if="botonMostrarPerfil=='Nuevo'">Guardar</button>
                        <span v-else></span>
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="ModalVidrios" tabindex="-1" aria-labelledby="ModalVidriosLabel">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="ModalVidriosLabel">Vidrios</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="card-body">

                        <div class="row mt-3" style="margin: 1%" >
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-3 sel_vidrio_modal">
                                <label class="form-label" for="">Referencia</label>
                                <select class="form-control accion accionvidrio" name="" id="sel_ref_vidrio">
                                    <option value="0">Seleccione...</option>
                                    <option :value="item.id" v-for="item in vidriosSAP" > @{{item.vidrio}}</option>
                                </select>
                            </div>
                            <input type="text" class="form-control" id="txt_descripcion_vidrio_vista" v-model="registroVidrio.referencia" disabled>
                        </div> 

                        <div class="row mb-3" style="margin: 1%">
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="">Cantidad</label>
                                <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.cantidad" placeholder="Ingrese cantidad">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="">Ancho <span class="text-muted">(mm)</span></label>
                                <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.ancho" placeholder="Ingrese ancho">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="">Alto <span class="text-muted">(mm)</span></label>
                                <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.alto" placeholder="Ingrese alto">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="">Tipo Bordes</label>
                                <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.tipoBordes">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="">Planos</label>
                                {{-- <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.planos"> --}}
                                <select v-model="registroVidrio.planos" class="form-control  accion accionvidrio">
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="">Perforación</label>
                                <select v-model="registroVidrio.per" class="form-control  accion accionvidrio">
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="">Boquetes</label>
                                <select  v-model="registroVidrio.boq" class="form-control  accion accionvidrio">
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label" for="">Observaciones</label>
                                <textarea name="" id="" rows="2" class="form-control accion accionvidrio" v-model="registroVidrio.observaciones" placeholder="Ingrese observación"></textarea>
                            </div>

                            <div class="row" style="margin: 1%" v-show="registroVidrio.planos=='SI'">
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="">Subir Archivos</label>
                                    <input class="form-control" type="file" id="filevidrios" name="files[]"  multiple>
                                </div>
                            </div>
    
                            <div class="vstack gap-2  mt-3" v-show="vidrios_adjuntos.length > 0 " >
                                <div class="border rounded border-dashed p-2" v-for="role in vidrios_adjuntos">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                    <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip' || role.extension === 'rar'" style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                    <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                    <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="#" @click="MostrarArchivoContrato(role.url,role.extension)" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                            <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                    <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown" style="cursor: pointer; margin-right: 20px">
                                                    <a
                                                        class="shadow-none"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)">
                                                                <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                            </a>
                                                        </li>
                                                        <li ><a class="dropdown-item" :href='role.url' target="_blank" rel="noopener noreferrer" ><i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar</a>
                                                        </li>
                                                        <li class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item" v-show="accionMostrarVidrios==true" @click="eliminarArchivoModuloRadicado(role.id, 'vidrios')">
                                                                <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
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
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="ActualizarVidriosPaneleRadicado()" v-if="botonMostrarVidrio=='Mostrar'">Actualizar</button>
                        <button class="btn btn-sm btn-success" @click="CrearVidriosPaneleRadicado()" v-if="botonMostrarVidrio=='Nuevo'">Guardar</button>
                        <span v-else></span>
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="ModalPaneles" tabindex="-1" aria-labelledby="ModalPanelesLabel">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="ModalVidriosLabel">Paneles</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3" style="margin: 1%">
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="">Referencia</label>
                                {{-- <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.referencia"> --}}
                                <select class="form-control accion accionvidrio" name="" id="sel_ref_vidrio_panel" v-model="registroVidrio.referencia">
                                    <option value="0">Seleccione...</option>
                                    <option :value="item.descripcion" v-for="item in referencia_paneles_DB">@{{item.codigo}} - @{{item.descripcion}}</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="">Tratamiento</label>
                                <input type="text" class="form-control accion accionvidrio " v-model="registroVidrio.tratamiento"  disabled>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="">Cantidad</label>
                                <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.cantidad" placeholder="Ingrese cantidad">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="">Ancho <span class="text-muted">(mm)</span></label>
                                <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.ancho" placeholder="Ingrese ancho">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" for="">Alto <span class="text-muted">(mm)</span></label>
                                <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.alto" placeholder="Ingrese alto">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="">Tipo Bordes</label>
                                <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.tipoBordes">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="">Planos</label>
                                {{-- <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.planos"> --}}
                                <select v-model="registroVidrio.planos" class="form-control  accion accionvidrio">
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                              </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="">Perforación</label>

                                {{-- <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.per"> --}}
                                <select v-model="registroVidrio.per" class="form-control  accion accionvidrio">
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                              </select>
                                
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label" for="">Boquetes</label>
                                {{-- <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.boq"> --}}
                                <select v-model="registroVidrio.boq" class="form-control  accion accionvidrio">
                                    <option value="SI">SI</option>
                                    <option value="NO">NO</option>
                              </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label" for="">Descripción</label>
                                <textarea name="" id="" rows="2" class="form-control accion accionvidrio" v-model="registroVidrio.descripcion" placeholder="Ingrese descripción"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label" for="">Observaciones</label>
                                <textarea name="" id="" rows="2" class="form-control accion accionvidrio" v-model="registroVidrio.observaciones" placeholder="Ingrese observación"></textarea>
                            </div>

                            <div class="row" style="margin: 1%" v-show="registroVidrio.planos=='SI'">
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="">Subir Archivos</label>
                                    <input class="form-control" type="file" id="filepaneles" name="files[]"  multiple>
                                </div>
                            </div>
    
                            <div class="vstack gap-2  mt-3" v-show="paneles_adjuntos.length > 0 " >
                                <div class="border rounded border-dashed p-2" v-for="role in paneles_adjuntos">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                    <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip' || role.extension === 'rar'" style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                    <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                    <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="#" @click="MostrarArchivoContrato(role.url,role.extension)" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                            <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                    <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown" style="cursor: pointer; margin-right: 20px">
                                                    <a
                                                        class="shadow-none"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)">
                                                                <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                            </a>
                                                        </li>
                                                        <li ><a class="dropdown-item" :href='role.url' target="_blank" rel="noopener noreferrer" ><i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar</a>
                                                        </li>
                                                        <li class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item" v-show="accionMostrarPaneles==true" @click="eliminarArchivoModuloRadicado(role.id, 'paneles')">
                                                                <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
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
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="ActualizarVidriosPaneleRadicado()" v-if="botonMostrarVidrio=='Mostrar'">Actualizar</button>
                        <button class="btn btn-sm btn-success" @click="CrearVidriosPaneleRadicado()" v-if="botonMostrarVidrio=='Nuevo'">Guardar</button>
                        <span v-else></span>
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal_items" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalgridLabel">Items Cotización</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-check form-check-secondary mb-3" v-if="itemsContratos.length > 1">
                            <input class="form-check-input" type="checkbox" id="check_sel_todo" @change="ejecutarElegirItemContratoEnTodos()">
                            <label class="form-check-label text-muted" for="check_sel_todo">
                                Seleccionar todo
                            </label>
                        </div>
                        <div class="team-list list-view-filter">
                            <card-items-contratos v-for="post in itemsContratos" 
                            v-bind:key = "post.id" 
                            v-bind:ref="`card-${post.id}`"
                            v-bind:item=post
                            v-bind:idui="post.id" 
                            >
                            </card-items-contratos>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="GuardarSeleccionarItemsContratos()" >Guardar </button>
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal_items_seleccionar" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-fullscreen">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalgridLabel">Items Cotización</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="team-list list-view-filter">
                                    <div class="scrollable-card-content">
                                        <card-items-contratos
                                            v-for="post in itemsContratos" 
                                            v-bind:key = "post.id" 
                                            v-bind:ref="`card-${post.id}`"
                                            v-bind:item=post
                                            v-bind:idui="post.id" 
                                        >
                                        </card-items-contratos>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="team-list list-view-filter">
                                    <div class="scrollable-card-content">
                                        <card-items-contratos
                                            v-for="post in itemsContratos" 
                                            v-bind:key = "post.id" 
                                            v-bind:ref="`card-${post.id}`"
                                            v-bind:item=post
                                            v-bind:idui="post.id" 
                                        >
                                        </card-items-contratos>
                                        {{-- <card-items-contratos
                                            v-for="post in itemsContratos" 
                                            v-bind:key = "post.id" 
                                            v-bind:ref="`card-${post.id}`"
                                            v-bind:item=post
                                            v-bind:idui="post.id" 
                                        >
                                        </card-items-contratos> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="GuardarSeleccionarItemsContratos()" >Guardar </button>
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal_cargar_cotizacion" tabindex="-1" aria-labelledby="modal_cargar_cotizacionLabel">
            <div class="modal-dialog modal-dialog-scrollable modal-fullscreen">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="ModalVidriosLabel">Nueva Cotización</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="card-body p-3" id="file_cotizacion">
                        <div class="form-check form-check-secondary mb-3" style="margin-left: 15px">
                            <input class="form-check-input" type="checkbox" id="check_sel_todo" @change="ejecutarElegirItemContratoEnTodos()">
                            <label class="form-check-label text-muted" for="check_sel_todo">
                                Seleccionar todo
                            </label>
                        </div>
                        <div style="display:">
                            <p class="text-muted mb-2">
                                Adjunte el excel de la cotización
                            </p>
                            <div class="input-group mb-4">
                                <input type="file" class="form-control" id="file_imagen_importacion_creacion" aria-describedby="inputGroupFileAddon04" aria-label="Upload" accept=".xlsx, .xls">
                                <button class="btn btn-outline-success shadow-none" type="button" id="inputGroupFileAddon04" >Subir</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 scrollable-col">
                                <div class="team-list list-view-filter">
                                    <div class="scrollable-card-content">
                                        <card-items-contratos
                                            v-for="post in itemsContratos" 
                                            v-bind:key = "post.id" 
                                            v-bind:ref="`card-${post.id}`"
                                            v-bind:item=post
                                            v-bind:idui="post.id" 
                                        >
                                        </card-items-contratos>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="centered-text">
                                    Seleccione Item a cambiar
                                </div>
                            </div>
                            {{-- <div class="col-6 scrollable-col">
                                <div class="team-list list-view-filter">
                                    <div class="scrollable-card-content">
                                        <card-items-contratos v-for="post in itemsContratos" 
                                            v-bind:key = "post.id" 
                                            v-bind:ref="`card-${post.id}`"
                                            v-bind:item=post
                                            v-bind:idui="post.id" 
                                            >
                                            </card-items-contratos>
                                            <card-items-contratos v-for="post in itemsContratos" 
                                            v-bind:key = "post.id" 
                                            v-bind:ref="`card-${post.id}`"
                                            v-bind:item=post
                                            v-bind:idui="post.id" 
                                            >
                                            </card-items-contratos>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="ActualizarVidriosPaneleRadicado()" v-if="botonMostrarVidrio=='Mostrar'">Actualizar</button>
                        <button class="btn btn-sm btn-success" @click="CrearVidriosPaneleRadicado()" v-if="botonMostrarVidrio=='Nuevo'" >Guardar</button>
                        <span v-else></span>
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="----" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="exampleModalgridLabel">Seguimiento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="javascript:void(0);">
                            <div class="row g-3">
                                <div class="col--md-12">
                                    <div>
                                        <label for="" class="form-label">Descripción</label>
                                        <textarea name="" id="" cols="30" rows="10" class="form-control" v-model="registroSeguimiento.descripcion" style="height: auto"></textarea>
                                    </div> 
                                </div>
                            </div><!--end row-->
                        </form>
                    </div>
                    <div class="modal-footer border-top-dashed" style="text-align: right">
                        <button class="btn btn-sm btn-success" @click="GuardarSeguimientoRadicado()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                    <button class="btn btn-sm btn-success" @click="ActualizarSeguimientoContrato()" v-if="botonMostrarSeguimiento=='Mostrar'"><i
                            class="fas fa-save"></i>&nbsp;Actualizar</button>
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="ModalSeguimientos" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="exampleModalgridLabel">Seguimiento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="javascript:void(0);">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div>
                                        <label for="sel_tipo_seguimiento" class="form-label">Tipo Seguimiento</label>
                                        {{-- <input type="text" class="form-control" id="firstName" placeholder="Enter firstname"> --}}
                                        <select id="sel_tipo_seguimiento" class=" select2Seguimiento select2" style="width: 100%;">
                                            <option value="0">Seleccione...</option>
                                            <option value="1">Comentario</option>
                                            <option value="2">Compromiso</option>
                                        </select>
                                    </div>
                                </div><!--end col-->
                                <div class="col-md-12" id="sel_responsable" style="display: none">
                                    <div>
                                        <label for="sel_responsable_seguimiento" class="form-label">Responsable</label>
                                        <select id="sel_responsable_seguimiento" class="select2Seguimiento select2" style="width: 100%;">
                                            <option value="0">Seleccione...</option>
                                            <option v-for="role in usuarios" :value="role.id">
                                                @{{ role.name }} 
                                            </option>
                                        </select> 
                                    </div>
                                </div> 
                                <div class="col--md-12">
                                    <div>
                                        <label for="" class="form-label">Descripción</label>
                                        {{-- <input type="text" class="form-control" id="ingrese descripción" placeholder="Enter lastname">
                                            --}}
                                            <textarea name="" id="" cols="30" rows="10" class="form-control" v-model="registroSeguimiento.descripcion" style="height: auto"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label for="" class="form-label">Archivo (opcional)</label>
                                    <input type="file" id="file_imagen_seguimiento"  class="dropify form-control" accept=".pdf, image/*, .doc, .docx, .xls, .xlsx" data-default-file="" />
                                </div>
                            </div><!--end row-->
                        </form>
                    </div>
                    <div class="modal-footer border-top-dashed" style="text-align: right">
                        <button class="btn btn-sm btn-success" @click="GuardarSeguimientoRadicado()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                    <button class="btn btn-sm btn-success" @click="ActualizarSeguimientoContrato()" v-if="botonMostrarSeguimiento=='Mostrar'"><i
                            class="fas fa-save"></i>&nbsp;Actualizar</button>
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row" v-if="botonMostrar=='Nuevo' || botonMostrar=='Mostrar' || botonMostrar=='Ver'" id="barraSuperior" style="z-index: 1000; position: fixed; width: 100%; margin-bottom: 60px">
            <div class="col-12"> 
                <div class="page-title-box d-sm-flex align-items-center">
                    <button class="btn btn-sm mt-1" id="txt_btn_volver_contrato" @click="volverMain()">
                        <i class=" bx bx-chevron-left" style="font-size: 20px; padding: 0%;"></i>
                    </button>
                    <h4 class="mb-sm-0" v-if="botonMostrar=='Nuevo'">Crear Radicado</h4>
                    <h4 class="mb-sm-0" v-if="botonMostrar!='Nuevo'">Radicado</h4>
                    <button class="btn btn-sm btn-success" @click="CrearRadicado()" v-if="botonMostrar=='Nuevo'" style="margin-left: auto; margin-right: 120px">
                        <i class="fas fa-save"></i>&nbsp;Guardar
                    </button>
                    {{-- <button class="btn btn-sm btn-warning" @click="ActualizarItemsContrato()" v-if="botonMostrar=='Nuevo' && TipoUser=='admin'" style="margin-left: auto; margin-right: 120px">
                        <i class="fas fa-save"></i>&nbsp;Prueba
                    </button> --}}
                    {{-- <button class="btn btn-sm btn-success" @click="calcularValorRadicado()" v-if="botonMostrar=='Nuevo'" style="margin-left: auto; margin-right: 120px"><i class="fas fa-save"></i>&nbsp;Calcular</button> --}}
                    <button class="btn btn-sm btn-success" @click="Actualizar()" v-else-if="botonMostrar=='Mostrar'" style="margin-left: auto; margin-right: 120px">
                        <i class="fas fa-save"></i>&nbsp;Actualizar
                    </button>
                    {{-- v-else-if="botonMostrar=='Mostrar'" --}}
                </div>
            </div>
        </div>
        <div class="row">
            <div class="card" id="div_main">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1" id="titulo_rad">Radicación</h3>
                        <div class="flex-shrink-0">
                            <div class="d-flex gap-2 flex-wrap" v-if="TipoUser != 'compras'">
                                <button class="btn btn-sm btn-success" @click="Nuevo()">
                                    <i class="fas fa-plus"></i>&nbsp;Nuevo
                                </button>
                            </div>
                        </div>  
                    </div>
                </div>
                <div class="card-body border-bottom-dashed border-bottom">
                    <div class="row">
                        <div class="col-lg-7 col-md-5">
                            <form>
                                <div class="row g-3">
                                    <div class="">
                                        <div class="search-box">
                                            <input type="text" class="form-control search" id="txt_busqueda_datatable"
                                                placeholder="Buscar" @keyup="busquedaTable()">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-3">
                            <div class="input-group">
                                <input type="text" id="text_rango_fechas" data-provider="flatpickr" data-range-date="true" data-date-format="d M, Y" data-deafult-date="" readonly="readonly" class="form-control border-0 dash-filter-picker shadow flatpickr-input active" v-model="fechas">
                                <div class="input-group-text bg-primary border-primary text-white" style="cursor: pointer;" @click="FiltrarRadicadosPorFecha()">
                                    <i class="mdi mdi-calendar-search"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-1 col-md-2">
                            <a rel="noopener noreferrer" class="btn btn-soft-success" @click="ExportarRadicaciones()"><i class="ri ri-file-excel-2-line"></i>&nbsp;Exportar</a>
                        </div>
                        <div class="col-lg-1 col-md-4">
                            <div class="btn-group shadow">
                                <button type="button" class="btn btn-primary shadow-none">Estado</button>
                                <button type="button" class="btn btn-primary shadow-none dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                </button>
                                <div class="dropdown-menu" style="">
                                    <a style="cursor: pointer" class="dropdown-item" @click="FiltrarPorEstado(0)">Pendientes</a>
                                    <a style="cursor: pointer" class="dropdown-item" @click="FiltrarPorEstado(5)">Ok Comercial</a>
                                    <a style="cursor: pointer" class="dropdown-item" @click="FiltrarPorEstado(1)">Ok técnico</a>
                                    <a style="cursor: pointer" class="dropdown-item" @click="FiltrarPorEstado(4)">Ok Ingeniería</a>
                                    <a style="cursor: pointer" class="dropdown-item" @click="FiltrarPorEstado(9)">En Planta</a>
                                    <a style="cursor: pointer" class="dropdown-item" @click="FiltrarPorEstado(11)">Despachado</a>
                                    <a style="cursor: pointer" class="dropdown-item" @click="FiltrarPorEstado(6)">Anulado</a>
                                    <a style="cursor: pointer" class="dropdown-item" @click="FiltrarPorEstado(10)">Suspendido</a>
                                    <div class="dropdown-divider"></div>
                                    <a style="cursor: pointer" class="dropdown-item"  @click="FiltrarPorEstado('todos')">Todos</a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div style="padding: 1%; ">
                    <div v-if="cargandoLista == 0" hidden>
                        <div class="card d-flex justify-content-center align-items-center">
                            <lord-icon
                                src="https://cdn.lordicon.com/dpinvufc.json"
                                trigger="loop"
                                colors="primary:#121331,secondary:#08a88a"
                                style="width:80px;height:80px">
                            </lord-icon>
                            <h6 class="pb-2">Cargando Contratos</h6>
                        </div>
                    </div>
                    <div v-if="cargandoLista == 1" id="lista_vacia" style="visibility: hidden; display: none" hidden>
                        <div class="card d-flex justify-content-center align-items-center">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"colors="primary:#121331,secondary:#08a88a" style="width:80px;height:80px"></lord-icon>
                            <h6 class="pb-2">No se encontraron contratos</h6>
                        </div>
                    </div>
                    <div>
                        <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                            <li class="nav-item" role="presentation" @click="FiltrarPorTipoRadicado('todos')" v-if="TipoUser != 'compras'"> 
                                <a class="nav-link All py-3 active show" data-bs-toggle="tab" id="All" href="#home1" role="tab" aria-selected="false" tabindex="-1">
                                    <i class="  ri-apps-2-line me-1 align-bottom"></i> Todos
                                </a>
                            </li>
                            <li class="nav-item" role="presentation"  @click="FiltrarPorTipoRadicado(1)" v-if="TipoUser != 'compras'">
                                <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                    <i class=" ri-hammer-line me-1 align-bottom"></i> Fabricación
                                </a>
                            </li>
                            <li class="nav-item" role="presentation"  @click="FiltrarPorTipoRadicado(2)" v-if="TipoUser != 'compras'">
                                <a class="nav-link py-3 Pickups" data-bs-toggle="tab" id="Pickups" href="#pickups" role="tab" aria-selected="false" tabindex="-1">
                                    <i class=" ri-file-edit-line me-1 align-bottom"></i> Requisición <!--<span class="badge bg-danger align-middle ms-1">2</span>-->
                                </a>
                            </li>
                            <li class="nav-item" role="presentation"  @click="FiltrarPorTipoRadicado(3)" v-if="TipoUser != 'compras'">
                                <a class="nav-link py-3 Returns" data-bs-toggle="tab" id="Returns" href="#returns" role="tab" aria-selected="false" tabindex="-1">
                                    <i class="ri-arrow-left-right-fill me-1 align-bottom"></i> Reposición
                                </a>
                            </li>
                            <li class="nav-item" role="presentation"  @click="FiltrarPorTipoRadicado(4)" v-if="TipoUser != 'compras'">
                                <a class="nav-link py-3 Returns" data-bs-toggle="tab" id="Returns" href="#returns" role="tab" aria-selected="false" tabindex="-1">
                                    <i class="ri-file-list-line me-1 align-bottom"></i> Suministros
                                </a>
                            </li>

                            {{-- FILTROS AREA COMPRAS --}}
                            <li class="nav-item" role="presentation"  @click="FiltrarPorEstadoCompras('todos')" v-if="TipoUser == 'compras'">
                                <a class="nav-link py-3 Returns" data-bs-toggle="tab" id="Returns" href="#returns" role="tab" aria-selected="false" tabindex="-1">
                                    <i class="ri-apps-2-line me-1 align-bottom"></i>Todos
                                </a>
                            </li>

                            <li class="nav-item" role="presentation"  @click="FiltrarPorEstadoCompras(0)" v-if="TipoUser == 'compras'">
                                <a class="nav-link py-3 Returns" data-bs-toggle="tab" id="Returns" href="#returns" role="tab" aria-selected="false" tabindex="-1">
                                    <i class="ri-time-line me-1 align-bottom"></i>Pendiente
                                </a>
                            </li>

                            <li class="nav-item" role="presentation"  @click="FiltrarPorEstadoCompras(1)" v-if="TipoUser == 'compras'">
                                <a class="nav-link py-3 Returns" data-bs-toggle="tab" id="Returns" href="#returns" role="tab" aria-selected="false" tabindex="-1">
                                    <i class=" ri-checkbox-circle-line me-1 align-bottom"></i>Gestionado
                                </a>
                            </li>
                        </ul>
                        <div class="card" >
                            <div class="table-responsive">
                                <table class="table nowrap table-hover dataTable mb-0 table-sm table-striped" id="table_radicaciones">
                                    <thead class="text-muted table-lightel">
                                        <tr>
                                            <th>id</th>
                                            <th>Código</th>
                                            <th>Fecha</th>
                                            <th>Tipo</th>
                                            <th v-if="TipoUser != 'compras'">Línea</th>
                                            <th>Contrato</th>
                                            <th>Asesor / Medido por</th>
                                            <th v-if="TipoUser == 'compras'">Formatos</th>
                                            <th>Valor</th>
                                            <th>Estado</th>
                                            <th class="all"></th>
                                        </tr>
                                    </thead>
                                    <tbody >
                                        <tr v-for="item in radicaciones" style="cursor: pointer" style="background-color: red">
                                            <td v-text="item.id"></td>
                                            <td class="text-uppercase text-info fw-semibold" v-text="item.consecutivo" @click='Mostrar(item.id,"ver")'>RAD - 24367</td>
                                            <td class="text-uppercase" v-text="formatearFechas(item.fechaCrea)" @click='Mostrar(item.id,"ver")'>15, Feb 2023</td>
                                            <td class="text-uppercase text-success" v-if="item.idTipo == 1" @click='Mostrar(item.id,"ver")'>Fabricación</td>
                                            <td class="text-uppercase text-warning" v-if="item.idTipo == 2" @click='Mostrar(item.id,"ver")'>Requisición</td>
                                            <td class="text-uppercase text-danger" v-if="item.idTipo == 3" @click='Mostrar(item.id,"ver")'>Reposición</td>
                                            <td class="text-uppercase text-info" v-if="item.idTipo == 4" @click='Mostrar(item.id,"ver")'>Suministros</td>
                                            <td class="text-uppercase text-info" v-if="item.idTipo == 5" @click='Mostrar(item.id,"ver")'>Mantenimiento</td>
                                            
                                            <td class="text-uppercase" v-if="item.idLinea == 1 && TipoUser != 'compras'" @click='Mostrar(item.id,"ver")'>Ventaneria vivienda</td>
                                            <td class="text-uppercase" v-else-if="item.idLinea == 2 && TipoUser != 'compras'" @click='Mostrar(item.id,"ver")'>Arketipo</td>
                                            <td class="text-uppercase" v-else-if="item.idLinea == 3 && TipoUser != 'compras'" @click='Mostrar(item.id,"ver")'>Ventaneria Institucional</td>
                                            <td class="text-uppercase" v-else-if="item.idLinea == 4 && TipoUser != 'compras'" @click='Mostrar(item.id,"ver")'>pvc</td>
                                            <td class="text-uppercase" v-else-if="item.idLinea == 5 && TipoUser != 'compras'" @click='Mostrar(item.id,"ver")'>Exp Ventaneria</td>
                                            <td class="text-uppercase" v-else-if="item.idLinea == 6 && TipoUser != 'compras'" @click='Mostrar(item.id,"ver")'>Exp arketipo</td>
                                            <td class="text-uppercase" v-else-if="item.idLinea != 1 && item.idLinea != 2 && item.idLinea != 3 && item.idLinea != 4 && item.idLinea != 5 && item.idLinea != 6 && TipoUser != 'compras'" @click='Mostrar(item.id,"ver")'></td>
                                            <td class="text-uppercase text-truncate" style="max-width: 300px" v-text="item.obra" @click='Mostrar(item.id,"ver")'>HOSPITAL MADERO PRINCIPAL</td>
                                            <td class="text-uppercase text-truncate" style="max-width: 200px" @click='Mostrar(item.id,"ver")'>
                                                <p class="fs-11 mb-0" v-text="item.nombreAsesor">Asesor</p>
                                                <p class="fs-11 mb-0" v-text="item.nombreMedido">Medidor</p>
                                            </td>
                                            <td class="text-uppercase" v-if="TipoUser == 'compras'">
                                                <span v-if="item.existeAccesorios" class="badge border border-warning text-warning">ACCESORIOS</span>
                                                <span v-if="item.existePerfiles" class="badge border border-primary text-primary">PERFILES</span>
                                                <span v-if="item.existeVidrios" class="badge border border-danger text-danger">VIDRIOS</span>
                                                <span v-if="item.idTipo == 1" class="badge border border-success text-success">FABRICACIÓN</span>
                                                <span v-if="item.idTipo == 4" class="badge border border-secondary text-secondary">SUMINISTRO</span>

                                                {{-- <span class="badge bg-danger-subtle text-danger badge-border">Danger</span>
                                                <span class="badge bg-warning-subtle text-warning badge-border">Warning</span>
                                                <span class="badge bg-primary-subtle text-primary badge-border">Primary</span> --}}

                                            </td>
                                            <td class="align-middle" style="max-width: 200px" @click='Mostrar(item.id,"ver")'>
                                                <strong class="d-flex justify-content-end">@{{ formatear_numeros(item.valorRadicado) }}</strong>
                                            </td>
                                            <td @click='Mostrar(item.id,"ver")'>
                                                <span class="badge bg-soft-warning text-warning" v-if="item.estado == 0 && (TipoUser != 'compras')">PENDIENTE</span>
                                                <span class="badge bg-soft-success text-success" v-if="item.estado == 1 && (TipoUser != 'compras')">OK TÉCNICO</span>
                                                <span class="badge bg-soft-secondary text-secondary" v-if="item.estado == 4 && (TipoUser != 'compras')">OK INGENIERIA</span>
                                                <span class="badge bg-soft-info text-info" v-if="item.estado == 5 && (TipoUser != 'compras')">OK COMERCIAL</span>
                                                <span class="badge bg-soft-danger text-danger" v-if="item.estado == 6 && (TipoUser != 'compras')">ANULADO</span>
                                                <span class="badge bg-soft-info text-info" v-if="(item.estado == 2 || item.estado == 7 || item.estado == 8) && (TipoUser != 'compras')">EN INGENIERÍA</span>
                                                <span class="badge bg-soft-primary text-primary" v-if="item.estado == 9 && (TipoUser != 'compras')">EN PLANTA</span>
                                                <span class="badge bg-soft-success text-success" v-if="item.estado == 11 && (TipoUser != 'compras')">DESPACHADO</span>
                                                <span class="badge bg-soft-secondary text-secondary" v-if="item.estado == 10 && (TipoUser != 'compras')">SUSPENDIDO</span>

                                                {{-- ESTADOS COMPRAS --}}
                                                <span class="badge bg-soft-warning text-warning" v-if="TipoUser == 'compras' && item.gestionCompras != 1">PENDIENTE</span>
                                                <span class="badge bg-soft-success text-success" v-if="TipoUser == 'compras' && item.gestionCompras == 1">GESTIONADO</span>
                                            </td>
                                            {{-- <td class="text-end">15,265,958 $</td> --}}
                                            <td data-column-id="action">
                                                <span>
                                                    <div class="dropdown">
                                                        <a class="dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="ri-more-2-line fs-16"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end" style="">
                                                            <li v-if="item.estado == '0' || TipoUser == 'admin' || TipoUser == 'asistentecomercial'">
                                                                <a class="dropdown-item edit-list"  @click='Mostrar(item.id,"editar")' style="cursor: pointer">
                                                                    <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Editar
                                                                </a>
                                                            </li>
                                                            <li v-if="item.estado == '0' && (TipoUser == 'asistentecomercial')">
                                                                <a class="dropdown-item"  @click='GenerarOkComercial(item.id)' style="cursor: pointer">
                                                                <i class="ri-check-line align-bottom me-2 text-muted"></i> Ok Comercial
                                                                </a>
                                                            </li>
                                                            <li v-if="item.estado == '5' && (TipoUser == 'asistentecomercial' || TipoUser == 'controlalistamiento')">
                                                                <a class="dropdown-item"  @click='GenerarOkTecnico(item.id)' style="cursor: pointer">
                                                                <i class="ri-check-line align-bottom me-2 text-muted"></i> Ok Técnico
                                                                </a>
                                                            </li>
                                                            {{-- <li v-if="item.estado != '6' && (TipoUser == 'asistentecomercial' || TipoUser == 'admin')">
                                                                <a class="dropdown-item"  @click='AnularRadicado(item.id)' style="cursor: pointer">
                                                                <i class="ri-indeterminate-circle-line align-bottom me-2 text-muted"></i> Anular
                                                                </a>
                                                            </li> --}}
                                                        </ul>
                                                    </div>
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" style="display: none; margin-top: 60px" id="div_detalles">
                <div class="col-xs-12 col-sm-12 col-md-9 col-lg-9" style="float: left">
                    <div class="card" id="info_contrato">
                        <div class="card-header">
                            <h4 class="card-title mb-0 flex-grow-1">Información Contrato</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 mb-3">
                                    <input type="text" id="sel_proyecto" hidden>
                                    <label class="form-label" for="">Proyecto</label> 
                                    <div class="input-group">
                                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                            <div class="autoComplete_wrapper" style="width: 100% !important;">
                                                <input id="autoComplete" type="text" tabindex="1" style="width: 100% !important;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 mb-3">
                                    <label class="form-label" for="">Cliente</label>
                                    <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                        <select id="sel_tercero" class="select2 form-control custom-select deshabilitar" style="width:100%; height:36px !important;" disabled>
                                            <option value="0" selected>Seleccione...</option>
                                            <option value="" v-for="opt in clientes" :value="opt.id">
                                                @{{opt.nombreCompletoBusqueda}}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row"> 
                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 mb-3">
                                    <label class="form-label" for="">Asesor</label>
                                    <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                        {{--  --}}
                                        <select id="sel_asesor" class="select2 form-control custom-select deshabilitar"
                                            style="width:100%; height:36px !important;" disabled>
                                            <option value="0" selected>Seleccione...</option>
                                            <option value="" v-for="opt in asesores" :value="opt.id" v-text="opt.name.toUpperCase()">
                                                @{{opt.name}}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 mb-3">
                                    <label class="form-label" for="">Medido por</label>
                                    <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                        <select id="sel_medido_por" class="select2 form-control custom-select accion"
                                            style="width:100%; height:36px !important;">
                                            <option value="0" selected>Seleccione...</option>
                                            <option  v-for="opt in usuarios" :value="opt.id" v-text="opt.name.toUpperCase()">
                                                @{{opt.name}}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 mb-3">
                                    <label class="form-label" for="">Línea</label>
                                    <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                        <select id="sel_linea" class="select2 form-control custom-select deshabilitar" style="width:100%; height:36px !important;" disabled>
                                            <option value="0" selected>Seleccione...</option>
                                            <option value="" v-for="opt in lineas" :value="opt.id">
                                                @{{opt.descripcion}}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 mb-3">
                                    <label class="form-label" for="">Tipo</label>
                                    <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                        <select id="sel_tipo" class="select2 form-control custom-select accion"
                                            style="width:100%; height:36px !important;">
                                            <option value="0" selected>Seleccione...</option>
                                            <option :value="item.id" v-for="item in tiposRadicados"> @{{item.descripcion}}</option>
                                        </select>
                                    </div>
                                </div> 
                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4  mb-3">
                                    <label class="form-label" for="">Línea Ingeniería</label>
                                    <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                        <select id="sel_linea_ing" class="select2 form-control custom-select accion"
                                            style="width:100%; height:36px !important;">
                                            <option value="0" selected>Seleccione...</option>
                                            <option :value="item.id" v-for="item in lineasIngenieria"> @{{item.descripcion}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <hr>
                                <div class="col-12">
                                    <label class="form-label" for="">Observaciones</label>
                                    <textarea name="" id="" rows="2" class="form-control accion"  v-model="registroRadicado.observaciones"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="card-tabs" v-show="tipo != 0">
                        <div class="card container-fluid mt-1" style="margin-bottom: 0px">
                            <ul class="nav nav-tabs nav-tabs-custom nav-info mb-2" role="tablist">
                                <li class="nav-item" role="presentation" id="nav_items" v-show="tipo == 2 || tipo == 1 || tipo == 4 || tipo == 5">
                                    <a id="btn_navegar_items_crear" class="nav-link active py-3 nav-radicado" data-bs-toggle="tab" href="#fabricacion_items" role="tab" aria-selected="true" @click="ingresarTab('items')">
                                        <i class=" ri-list-check me-1 align-bottom"></i> Items
                                        <span class="text-muted fs-6 fw-normal" v-text="'('+itemsContratosRadicados.length+')'"></span>
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" id="nav_accesorios" v-show="tipo == 2 || tipo == 3">
                                    <a class="nav-link py-3 nav-radicado" data-bs-toggle="tab" href="#Accesorios" role="tab" aria-selected="false" tabindex="-1" @click="ingresarTab('accesorios')">
                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Accesorios
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" id="nav_perfiles"  v-show="tipo == 2 || tipo == 3">
                                    <a class="nav-link py-3 nav-radicado" data-bs-toggle="tab" href="#Perfiles" role="tab" aria-selected="false" tabindex="-1" @click="ingresarTab('perfiles')">
                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Perfiles
                                    </a>
                                </li>
                                
                                <li class="nav-item" role="presentation" id="nav_vidrios" v-show="tipo == 2 || tipo == 3">
                                    <a class="nav-link py-3 nav-radicado" data-bs-toggle="tab" href="#Vidrios-Paneles" role="tab" aria-selected="false" tabindex="-1" @click="ingresarTab('paneles')">
                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Paneles
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" id="nav_vidrios" v-show="tipo == 2 || tipo == 3">
                                    <a class="nav-link py-3 nav-radicado" data-bs-toggle="tab" href="#Vidrios-Paneles" role="tab" aria-selected="false" tabindex="-1" @click="ingresarTab('vidrios')">
                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Vidrios
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" id="nav_orden_reposicion" v-show="tipo == 3">
                                    <a class="nav-link py-3 nav-radicado" data-bs-toggle="tab" href="#tapa_reposicion" role="tab" aria-selected="false" tabindex="-1" @click="ingresarTab('orden')">
                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Orden reposición
                                    </a> 
                                </li>
                                <li class="nav-item" role="presentation" id="nav_suministros" v-show="tipo == 4">
                                    <a class="nav-link py-3 nav-radicado" data-bs-toggle="tab" href="#suministros_adjuntos" role="tab" aria-selected="false" tabindex="-1" @click="ingresarTab('orden')">
                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Suministros
                                    </a>
                                </li>
                                <div style="margin-left: auto; margin-right: 20px; height: 25px; align-self: center">
                                    <button  class="btn btn-sm btn-success" @click="abrirModalItems()" v-if="botonMostrar!='Ver'" id="btn_nuevo_items">
                                        <i class="fas fa-plus"></i>&nbsp;Seleccionar
                                    </button>
                                    {{-- <a style="cursor: pointer" class="dropdown-item" v-show="TipoUser=='admin'" @click="ValidarOrdenesRadicacion()">Prueba</a> --}}
                                    <button class="btn btn-sm btn-success" @click="NuevoAccesorio()" v-if="botonMostrar!='Ver'" id="btn_nuevo_accesorios">
                                        <i class="fas fa-plus"></i>&nbsp;Nuevo Accesorio
                                    </button> 
                                    <button class="btn btn-sm btn-success" @click="NuevoPerfil()" v-if="botonMostrar!='Ver'" id="btn_nuevo_perfiles">
                                        <i class="fas fa-plus"></i>&nbsp;Nuevo Perfil
                                    </button>
                                    <button class="btn btn-sm btn-success" @click="NuevoVidrios()" v-if="botonMostrar!='Ver'" id="btn_nuevo_vidrios">
                                        <i class="fas fa-plus"></i>&nbsp;Nuevo Vidrio
                                    </button>
                                    <button class="btn btn-sm btn-success" @click="NuevoPanel()" v-if="botonMostrar!='Ver'" id="btn_nuevo_panel"> 
                                        <i class="fas fa-plus"></i>&nbsp;Nuevo Panel
                                    </button>
                                </div>
                            </ul>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="fabricacion_items" role="tabpanel">
                                <div class="team-list list-view-filter" v-if="bandera == 'editar'">
                                    <card-items-radicados 
                                        v-for="post in itemsContratosRadicados" 
                                        v-bind:key="post.id"
                                        v-bind:item=post 
                                        v-bind:idui="post.id"
                                        ref="compItemsContratosRadicados"
                                    >
                                    </card-items-radicados>
                                </div>
                            </div> 
                            <div class="tab-pane" id="Accesorios" role="tabpanel">
                                <div class="card">

                                    <div class="card-body">
                                        <div class="mb-1" class="mb-1" style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                            <div class="d-flex align-items-center mb-3">
                                                <h5 class="mb-0 flex-grow-1">Accesorios</h5>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table dataTable mb-0 table-sm" id="table_accesorios_editar">
                                                    <thead class="text-muted table-lightel">
                                                        <tr>
                                                            <th>Tipo</th>
                                                            <th>Referencia</th>
                                                            <th>Cant.</th>
                                                            <th class="all"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <tr v-for="item in accesoriosRadicados"> 
                                                            <td>Accesorios</td>
                                                            <td v-text="item.referencia +' - '+item.descripcionSAP"></td>
                                                            <td v-text="item.cantidad"></td>
                                                            <td>
                                                                <div class="dropdown">
                                                                    <a class="" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="ri-more-2-line fs-16"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                                        <a class="dropdown-item" @click="MostrarAccesorioRadicado(item.id,'ver')">Ver</a>
                                                                        <a class="dropdown-item" @click="MostrarAccesorioRadicado(item.id,'editar')">Editar</a>
                                                                        <a class="dropdown-item" @click="EliminarAccesorioRadicado(item.id)">Eliminar</a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>





                                </div>
                            </div>
                            <div class="tab-pane" id="Perfiles" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-1" class="mb-1" style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                            <div class="d-flex align-items-center mb-3">
                                                <h5 class="mb-0 flex-grow-1">Perfiles</h5>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table dataTable mb-0 table-sm" id="table_perfiles">
                                                    <thead class="text-muted table-lightel">
                                                        <tr>
                                                            <th>Tipo</th>
                                                            <th>Referencia</th>
                                                            <th>Acabado</th>
                                                            <th class="text-truncate" style="max-width: 300px">Descripción</th>
                                                            <th>Cant.</th>
                                                            <th class="all"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <tr v-for="item in perfilesRadicados">
                                                            <td>Perfiles</td>
                                                            <td v-text="item.referencia"></td>
                                                            <td v-text="item.acabado"></td>
                                                            <td class="text-truncate" style="max-width: 300px" v-text="item.descripcion" ></td>
                                                            <td v-text="item.cantidad"></td>
                                                            <td>
                                                                <div class="dropdown">
                                                                    <a class="" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="ri-more-2-line fs-16"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                                        <a class="dropdown-item" @click="MostrarPerfilRadicado(item.id,'ver')">Ver</a>
                                                                        <a class="dropdown-item" @click="MostrarPerfilRadicado(item.id,'editar')">Editar</a>
                                                                        <a class="dropdown-item" @click="EliminarPerfilRadicado(item.id)">Eliminar</a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="Vidrios-Paneles" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-1" div class="mb-1" style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                            <div class="d-flex align-items-center mb-3">
                                                <h5 class="mb-0 flex-grow-1" v-text="nombreTab">Vidrios-Paneles</h5>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table dataTable mb-0 table-sm" id="table_vidrios">
                                                    <thead class="text-muted table-lightel">
                                                        <tr>
                                                            {{-- <th>Tipo</th> --}}
                                                            <th>Código</th>
                                                            <th class="text-truncate" style="max-width: 300px">Descripción</th>
                                                            <th>Cant.</th>
                                                            <th class="all"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="list form-check-all">
                                                        <tr v-for="item in VidriosPanelesRadicados">
                                                            {{-- <td>Vidrios-paneles</td> --}}
                                                            <td v-text="item.codigo"></td>
                                                            <td class="text-truncate" style="max-width: 300px"  v-text="item.descripcion == 0 ? item.observaciones : item.descripcion"></td>
                                                            <td v-text="item.cantidad"></td>
                                                            <td>
                                                                <div class="dropdown">
                                                                    <a class="" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                        <i class="ri-more-2-line fs-16"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                                        <a class="dropdown-item" @click="MostrarVidriosPaneleRadicado(item.id,'ver')">Ver</a>
                                                                        <a class="dropdown-item" @click="MostrarVidriosPaneleRadicado(item.id,'editar')">Editar</a>
                                                                        <a class="dropdown-item" @click="EliminarVidriosPaneleRadicado(item.id)">Eliminar</a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                             </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="tapa_reposicion" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <div id="reposicion_detalles">
                                            <div class="row">
                                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                                    <label class="form-label" for="">Radicado del material a reponer</label>
                                                    <input type="text" placeholder="Ingrese Op" class="form-control accion" v-model="registroRadicado.radicadoMaterial">
                                                </div> 
                                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                                    <label class="form-label" for="">OP</label>
                                                    <input type="text" placeholder="Ingrese Op" class="form-control accion" v-model="registroRadicado.op">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12  mb-3">
                                                    <label class="form-label" for="">Pedido de vidrio</label>
                                                    <input type="text" placeholder="Ingrese pedido" class="form-control accion" v-model="registroRadicado.pedidoVidrio">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 mb-3">
                                                    <label class="form-label" for="">Descripción de lo ocurrido</label>
                                                    <textarea name="" id="" rows="2" class="form-control accion" v-model="registroRadicado.descripcionOcurrido"></textarea>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                                    <label class="form-label" for="">Responsable</label>
                                                    <input type="text" class="form-control accion" v-model="registroRadicado.responsable">
                                                </div>
                                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                                    <label class="form-label" for="">Cargo</label>
                                                    <input type="text" class="form-control accion" v-model="registroRadicado.cargo">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12  mb-3">
                                                    <label class="form-label" for="">Quien reporta</label>
                                                    <input type="text" placeholder="" class="form-control accion" v-model="registroRadicado.quienReporta">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <div class="tab-pane" id="suministros_adjuntos" role="tabpanel">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="text-muted">Agregar Cotización Tercero </span>
                                        </div>
                                        <div class="dropzoneAdjuntoSuministros border-dashed" style="border-color:rgb(236, 236, 236) !important;text-align: center;" >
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
                                        <div class="vstack gap-2  mt-3" >
                                            <div class="border rounded border-dashed p-2" v-for="role in adjuntosRadicacionSuministros">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0 me-3">
                                                        <div class="avatar-sm">
                                                            <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                                <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                                <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                                <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                                <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                                <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                                <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip' || role.extension === 'rar'" style="color: blue;"></i>
                                                                <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                                <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                                <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                                <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                                <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                                <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                                <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>
                                                                <i class="ri-file-unknown-fill" v-else></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <h5 class="fs-13 mb-1"><a href="#" @click="MostrarArchivoContrato(role.url,role.extension)" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                                        <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-2">
                                                        <div class="d-flex gap-1">
                                                                <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown" style="cursor: pointer; margin-right: 20px">
                                                                <a
                                                                    class="shadow-none"
                                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="ri-more-fill"></i>
                                                                </a>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                    <li>
                                                                        <a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)">
                                                                            <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                                        </a>
                                                                    </li>
                                                                    <li ><a class="dropdown-item" :href='role.url' target="_blank" rel="noopener noreferrer" ><i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar</a>
                                                                    </li>
                                                                    <li class="dropdown-divider"></li>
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
                    </div>
                </div>
                <div class="col-3" style="float: left">
                    <div class="card">
                        <div class="card-header"> 
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Adjuntos </h5>
                                {{-- <div class="flex-shrink-0">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button class="btn btn-sm btn-success" v-if="botonMostrar!='Ver'" data-bs-toggle="modal" data-bs-target="#ModalArchivo" @click="NuevoAdjunto()"  ><i class="fas fa-upload"></i>&nbsp;Subir</button>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="text-muted">Agregar adjuntos </span>
                            </div>
                            <div class="dropzoneAdjunto border-dashed" style="border-color:rgb(236, 236, 236) !important;text-align: center;" >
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
                            <div class="vstack gap-2  mt-3" >
                                <div class="border rounded border-dashed p-2" v-for="role in adjuntosRadicado">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                    <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip' || role.extension === 'rar' " style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                    <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                    <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="#" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                            <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                {{-- <a :href='role.url' target="_blank" rel="noopener noreferrer"><button type="button" class="btn btn-sm btn-icon text-muted  fs-18"><i class="ri-download-2-line"></i></button></a> --}}
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)" href="#">
                                                                <i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" :href='role.url' target="_blank" rel="noopener noreferrer">
                                                                <i class="fas fa-download align-bottom me-2 text-muted"></i>Descargar
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" @click="EliminarAdjuntoRadicado(role.id)" href="#">
                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>Eliminar
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                                <div class="border rounded border-dashed p-2" v-for="role in adjuntosContrato">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                    <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="item.extension === 'zip' || item.extension === 'rar'" style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                    <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                    <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div> 
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="#" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                            <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <a :href='role.url' target="_blank" rel="noopener noreferrer"><button type="button" class="btn btn-sm btn-icon text-muted  fs-18"><i class="ri-download-2-line"></i></button></a>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)" href="#" ><i class="ri-eye-fill align-bottom me-2 text-muted"></i>
                                                            Ver</a></li>
                                                        <li><a class="dropdown-item"  @click="MostrarInformacionArchivoContrato(role.id)"    ><i class="ri-pencil-fill align-bottom me-2 text-muted"></i>
                                                                Editar</a></li>
                                                        {{-- <li><a class="dropdown-item" @click="EliminarAdjunto(role.id)" ><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>
                                                                Eliminar</a></li> --}}
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- // alistamiento --}}
                    {{-- v-show="MostrarAlistamiento==true" --}}
                    <div class="card" style="display: none">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Adjuntos Alistamiento </h5>
                                {{-- <div class="flex-shrink-0">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button class="btn btn-sm btn-success" v-if="botonMostrar!='Ver'" data-bs-toggle="modal" data-bs-target="#ModalArchivo" @click="NuevoAdjunto()"  ><i class="fas fa-upload"></i>&nbsp;Subir</button>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <span class="text-muted">Agregar adjuntos alistamiento </span>
                            </div>
                            <div class="dropzoneAdjuntoAlistamiento border-dashed" style="border-color:rgb(236, 236, 236) !important;text-align: center;" >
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
                            <div class="vstack gap-2  mt-3" >
                                <div class="border rounded border-dashed p-2" v-for="role in adjuntosRadicadosAlistamiento">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                    <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip' || role.extension === 'rar'" style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                    <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                    <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="#" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                            <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <a :href='role.url' target="_blank" rel="noopener noreferrer"><button type="button" class="btn btn-sm btn-icon text-muted  fs-18"><i class="ri-download-2-line"></i></button></a>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)" href="#" ><i class="ri-eye-fill align-bottom me-2 text-muted"></i>
                                                            Ver</a></li>
                                                        <li><a class="dropdown-item"  @click="MostrarInformacionArchivoContrato(role.id)"    ><i class="ri-pencil-fill align-bottom me-2 text-muted"></i>
                                                                Editar</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)" href="#" ><i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver</a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item"  @click="MostrarInformacionArchivoContrato(role.id)"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i>Editar</a></li>
                                                        <li>
                                                            <a class="dropdown-item" :href='role.url' target="_blank" rel="noopener noreferrer"><i class="ri-download-2-line align-bottom me-2 text-muted"></i>Descargar</button></a>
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
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Totales</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-light text-success rounded-circle shadow fs-3">
                                        <i class="ri-money-dollar-circle-fill align-middle" style="font-size: 25px"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"  >Valor Radicado</p>
                                    <input type="number" class="form-control" id="txt_valor_radicado" v-if="tipo == 2 || tipo == 3 || tipo == 4 || tipo == 5"  v-model="registroRadicado.valorRadicadoTotal" @input="formatear_numeros()">
                                    <h4 class=" mb-0" v-if="!registroRadicado.valorRadicadoTotal && tipo == 1">$<span class="counter-value">0</span></h4>
                                    <h4 class=" mb-0" v-if ="registroRadicado.valorRadicadoTotal && tipo == 1">$<span class="counter-value" v-text="registroRadicado.valorRadicadoTotal"></span></h4>
                                </div>
                            </div>


                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-light text-primary rounded-circle shadow fs-3">
                                        <i class=" bx bxs-discount"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                        Descuento</p>
                                    {{-- <h4 class=" mb-0 mx-2"><span v-text="informacionFactura.porcentaje_descuento">10</span> %</h4> --}}
                                    <h4 class=" mb-0 mx-2">$ <span v-text="CalcularTotalDescuento()">10</span></h4>
                                </div> 
                            </div>
                            <div class="d-flex align-items-center mb-3" v-if="informacionFactura.porcentaje_utilidad > 0">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-light text-primary rounded-circle shadow fs-5">
                                        AIU
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                        Aplica aiu</p>
                                    <h4 class=" mb-0 mx-2"><span v-text="informacionFactura.porcentaje_utilidad + informacionFactura.porcentaje_administracion + informacionFactura.porcentaje_imprevistos"></span> %</h4>
                                </div> 
                            </div>
                            <div class="d-flex align-items-center mb-2 pt-3 border-top">
                                <div class="avatar-sm flex-shrink-0">
                                    {{-- bg-light text-primary --}}
                                    <span class="avatar-title bg-light text-primary rounded-circle shadow fs-5">
                                        <i class="bx bx-money-withdraw" style="font-size: 25px"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">APLICA FACTURACIÓN</p>
                                        <div class="form-check form-switch form-switch-lg" dir="ltr">
                                            <input type="checkbox" class="form-check-input" id="customSwitchsizelg" checked="" v-model="registroRadicado.estadoFacturacion">
                                        </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                    <div class="card" v-if="tipo == 1">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Total Items</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table-card scrollable-table">
                                <table class="table align-middle table-borderless table-centered table-nowrap mb-0" v-show="totalesItems.length > 0">
                                    <thead class="text-muted table-light">
                                        <tr>
                                            <th scope="col" style="width: 62;">Referencia</th>
                                            <th scope="col" class="text-center">Área</th>
                                            <th scope="col" class="text-center">Cantidad</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in totalesItems">
                                            <td>
                                                <a href="javascript:void(0);" v-text="item.referenciaItem">V-01</a>
                                            </td>
                                            <td v-text="item.areaTotalItem" class="text-center">99</td>
                                            <td class="text-center" v-text="item.cantidadTotalItem">25.3%</td>
                                        </tr><!-- end -->
                                        
                                    </tbody><!-- end tbody -->
                                </table><!-- end table -->
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="div_detalles_vista" style="display: none">
                <div class="col-lg-12">
                    <div class=" mb-3 mt-n4 mx-n4">
                        <div class="bg-soft-info"> 
                            <div class="pb-0 px-5 pt-3">
                                <div class="mb-3">
                                    <div class="col-md">
                                        <div class=" align-items-center g-3">
                                            <div class="col-md">
                                                <div style="display: flex;">
                                                    <div class="row" style="width: 100%">
                                                        <div class="col-md-10" @click="volverMain()">
                                                            <h4 class="fw-bold" style="cursor: pointer"> <i class="bx bx-left-arrow-alt" style="font-size: 20px;" ></i>&nbsp;RADICADO @{{registroRadicadoData.codigoRadicado}}<span></span></h4>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="hstack gap-3 flex-wrap">
                                                    <div>
                                                        <i class="ri-building-line align-bottom me-1"></i>
                                                        <span>@{{registroRadicadoData.obra}}</span> 
                                                    </div>
                                                    <div class="hstack gap-3 flex-wrap" >
                                                        <div class="vr"></div>
                                                        <div> <span class="fw-medium"> Fecha de Creación : </span>@{{registroRadicadoData.fechaRadicacion}}</div>
                                                        <div class="vr"></div>
                                                        <div> <span class="fw-medium">Asesor : </span>@{{registroRadicadoData.asesor}}</div>
                                                        <div class="vr"></div>
                                                    </div>
                                                    <span class="badge bg-secondary" v-if="registroRadicadoData.estado == 4 && TipoUser != 'compras'">OK INGENIERIA</span>
                                                    <span class="badge bg-success" v-if="registroRadicadoData.estado == 1 && TipoUser != 'compras'">OK TECNICO</span>
                                                    <span class="badge bg-info" v-if="registroRadicadoData.estado == 5 && TipoUser != 'compras'">OK COMERCIAL</span>
                                                    <span class="badge bg-warning" v-if="registroRadicadoData.estado == 0 && TipoUser != 'compras'">PENDIENTE</span>
                                                    <span class="badge bg-danger" v-if="registroRadicadoData.estado == 6 && TipoUser != 'compras'">ANULADO</span>
                                                    <span class="badge bg-secondary" v-if="registroRadicadoData.estado == 10 && TipoUser != 'compras'">SUSPENDIDO</span>

                                                    {{-- ESTADOS AREA COMPRAS --}}
                                                    <span class="badge bg-warning" v-if="registroRadicadoData.gestionCompras == 0 && TipoUser == 'compras'">PENDIENTE</span>
                                                    <span class="badge bg-success" v-if="registroRadicadoData.gestionCompras == 1 && TipoUser == 'compras'">GESTIONADO</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link fw-semibold active show" id="txt_a_detalle" data-bs-toggle="tab" href="#project-overview" role="tab" aria-selected="true">
                                            Detalles
                                        </a>
                                    </li>
                                    <li class="nav-item" >
                                        <a class="nav-link fw-semibold" id="txt_a_seguimientos" data-bs-toggle="tab" href="#project-activities"
                                            role="tab" aria-selected="false" tabindex="-1">
                                            Seguimientos
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link fw-semibold" id="txt_a_adjuntos" data-bs-toggle="tab" href="#project-documents"
                                            role="tab" aria-selected="false" tabindex="-1" @click="ListarArchivosContrato(1)">
                                            Adjuntos
                                        </a>
                                    </li>
                                    <li class="nav-item" v-if="registroRadicado.idTipo == 1">
                                        <a class="nav-link fw-semibold" id="txt_a_control" data-bs-toggle="tab" href="#project-control" @click="reinicializarTooltips()"
                                            role="tab" aria-selected="false" tabindex="-1">
                                            Control
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <!-- end card body -->
                        </div>
                    </div>
                    <!-- end card -->
                </div>
                <!-- end row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tab-content"> 
                            <div class="tab-pane fade active show" id="project-overview" role="tabpanel">
                                <div class="row">
                                    <div class="col-9">
                                        <div class="card">
                                            <div class="card-header"> 
                                                <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" style="float: left">
                                                    <h4 class="card-title mb-0 flex-grow-1">Detalles</h4>
                                                </div>
                                                <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8" style="float: left;text-align:right;">
                                                    <button style="" class="btn btn-sm btn-soft-info" @click='GenerarOkComercial(registroRadicado.id)' v-if="registroRadicadoData.estado == '0' && (TipoUser == 'admin' || TipoUser == 'asistentecomercial')" id="btn_ok_comercial">
                                                        <i class="ri-check-line align-bottom me-2"></i>&nbsp;Ok Comercial 
                                                    </button>
                                                    <button style="" class="btn btn-sm btn-soft-info" @click='GenerarOkTecnico(registroRadicado.id)' v-if="registroRadicadoData.estado == '5' && (TipoUser == 'admin' || TipoUser == 'asistentecomercial' || TipoUser == 'controlalistamiento' || TipoUser == 'directorTecnicoArketipo')" id="btn_ok_tecnico">
                                                        <i class="ri-check-line align-bottom me-2"></i>&nbsp;Ok Técnico
                                                    </button>

                                                    {{-- Boton Gestionar compras --}}
                                                    <button style="" class="btn btn-sm btn-soft-info" @click='GenerarOkCompras(registroRadicado.id)' id="btn_ok_compras" v-if="TipoUser == 'compras' && registroRadicadoData.gestionCompras != 1">
                                                        <i class="ri-check-line align-bottom me-2"></i>&nbsp;Ok Compras
                                                    </button>

                                                    <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <span class="text-muted">
                                                            <i class="mdi mdi-dots-vertical align-middle fs-20"></i>
                                                        </span>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end" style="">
                                                        <a class="dropdown-item" @click='AnularRadicado(registroRadicado.id)' v-if="(registroRadicadoData.estado != '6' && (TipoUser == 'asistentecomercial' || TipoUser == 'admin' || TipoUser == 'controlalistamiento' || TipoUser == 'directorTecnicoArketipo')) || TipoUser == 'admin'" href="#">
                                                            <i class="ri-close-circle-line align-middle"></i>&nbsp;Anular
                                                        </a>
                                                        <a class="dropdown-item" @click='Mostrar(registroRadicado.id,"editar")' href="#" v-if="puedeEditarRadicado">
                                                            <i class="ri-pencil-line align-middle"></i>&nbsp;Editar
                                                        </a>
                                                    </div>
                                                </div>
                                            </div> 
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <div class="row mb-2">
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold">Cliente</h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.cliente}}</p>
                                                        </div>
                                                        <div class="col-8">
                                                            <h6 class="mb-1 fw-semibold">Proyecto</h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.obra}}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-4">
                                                            <h6 class="mb-1 fw-semibold">Asesor</h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.asesor}}</p>
                                                        </div>
                                                        <div class="col-4">
                                                            <h6 class="mb-1 fw-semibold">Medido por</h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.medidoPor}}</p>
                                                        </div>
                                                        <div class="col-4">
                                                            <h6 class="mb-1 fw-semibold">Radicado por</h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.radicadoPor}}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold">Municipio</h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.municipio}}</p>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold">Línea </h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.linea}}</p>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold">Código Radicado </h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.codigoRadicado}}</p>
                                                        </div>
                                                    </div>
                                                    <h6 class="mb-1 fw-semibold">Descripción </h6>
                                                    <p>@{{registroRadicadoData.descripcion}}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card container-fluid mt-1" style="margin-bottom: 0px">
                                            <ul class="nav nav-tabs nav-tabs-custom nav-info mb-2" role="tablist">
                                                
                                                <li class="nav-item" role="presentation" id="nav_items_vista" v-show="registroRadicadoData.idTipo != 3">
                                                    <a id="btn_navegar_items_vista" class="nav-link active py-3" data-bs-toggle="tab" href="#fabricacion_items_vista" role="tab" aria-selected="true">
                                                        <i class=" ri-list-check me-1 align-bottom"></i> Items
                                                        <span class="text-muted fs-6 fw-normal" v-text="'('+itemsContratosRadicados.length+')'"></span>
                                                    </a>
                                                </li> 
                                                <li class="nav-item" role="presentation" id="nav_accesorios_vista" v-show="registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3">
                                                    <a id="btn_navegar_accesorios_vista" class="nav-link py-3 " data-bs-toggle="tab" href="#Accesorios_vista" role="tab" aria-selected="false" tabindex="-1">
                                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Accesorios
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation" id="nav_perfiles_vista" v-show="registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3">
                                                    <a id="btn_navegar_perfiles_vista" class="nav-link py-3 " data-bs-toggle="tab" href="#Perfiles_vista" role="tab" aria-selected="false" tabindex="-1">
                                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Perfiles
                                                    </a>
                                                </li>

                                                <li class="nav-item" role="presentation" id="nav_perfiles" v-show="registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3">
                                                    <a id="btn_navegar_paneles_vista" class="nav-link py-3 nav-radicado" data-bs-toggle="tab" href="#Vidrios-Paneles_vista" role="tab" aria-selected="false" tabindex="-1" @click="ingresarTab('paneles')">
                                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Paneles
                                                    </a>
                                                </li> 
                                                <li class="nav-item" role="presentation" id="nav_vidrios" v-show="registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3">
                                                    <a id="btn_navegar_vidrios_vista" class="nav-link py-3 nav-radicado" data-bs-toggle="tab" href="#Vidrios-Paneles_vista" role="tab" aria-selected="false" tabindex="-1" @click="ingresarTab('vidrios')">
                                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Vidrios
                                                    </a>
                                                </li>


                                                <li class="nav-item" role="presentation" id="nav_orden_reposicion_vista" v-if="registroRadicadoData.idTipo == 3">
                                                    <a id="btn_navegar_orden_reposicion_vista" class="nav-link py-3 " data-bs-toggle="tab" href="#tapa_reposicion_vista" role="tab" aria-selected="false" tabindex="-1">
                                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Orden reposición
                                                    </a>
                                                </li>
                                                <li class="nav-item" role="presentation" id="nav_suministros_vista" v-if="registroRadicadoData.idTipo == 4">
                                                    <a id="btn_navegar_suministros_vista" class="nav-link py-3 " data-bs-toggle="tab" href="#suministros_vista" role="tab" aria-selected="false" tabindex="-1">
                                                        <i class="  ri-file-text-line me-1 align-bottom"></i> Suministros
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="tab-content">
                                            <div class="tab-pane fade active show" id="fabricacion_items_vista" role="tabpanel">
                                                <div class="team-list list-view-filter" v-if="bandera == 'ver'">
                                                    <card-items-radicados
                                                        v-for = "post in itemsContratosRadicados"
                                                        v-if = "itemsContratosRadicados.length > 0" 
                                                        v-bind:key = "post.id"
                                                        v-bind:item = post
                                                        v-bind:idui = "post.id"  
                                                        ref = "compItemsContratosRadicados"
                                                    >
                                                    </card-items-radicados>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="Accesorios_vista" role="tabpanel" >
                                                <div class="card">
                                                    <div class="card-body" style="overflow:auto;">
                                                        <div class="mb-1"  class="mb-1" style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                                            <div class="d-flex align-items-center mb-3">
                                                                <h5 class="mb-0 flex-grow-1">Accesorios</h5>
                                                                <div class="flex-shrink-0" v-show="accesoriosRadicados.length > 0">
                                                                    <div class="d-flex gap-2 flex-wrap">
                                                                        <a  :href="'/AccesoriosRadicadosExport/'+registroRadicadoData.idRadicado" target="_blank" rel="noopener noreferrer"  class="btn btn-sm btn-success" >
                                                                            <i class="fas fa-file-excel"></i>&nbsp;Exportar
                                                                        </a>
                                                                    </div>
                                                                </div> 
                                                            </div>
                                                                <table class="table dataTable mb-0 table-sm" id="table_accesorios">
                                                                    <thead class="text-muted table-lightel">
                                                                        <tr>
                                                                            <th>Tipo</th>
                                                                            <th>Referencia</th>
                                                                            <th>Cant.</th>
                                                                            <th>Descripción AC</th>
                                                                            <th>Descripción</th>
                                                                            <th>Observación</th>
                                                                            <th>N Planos</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="list form-check-all">
                                                                        <tr v-for="item in accesoriosRadicados">
                                                                            <td >Accesorios</td>
                                                                            <td  v-text="item.codigo != null ?  item.codigo:item.referencia "></td>
                                                                            <td  v-text="item.cantidad">1</td>
                                                                            <td  class="text-truncate" style="max-width: 300px" v-text="item.descripcionSAP" ></td>
                                                                            <td  class="text-truncate" v-text="item.descripcion"> </td>
                                                                            <td  class="text-truncate" v-text="item.observaciones"> </td>
                                                                            <td v-text="item.totalPlanos"></td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="Perfiles_vista" role="tabpanel"  >
                                                <div class="card">
                                                    <div class="card-body" style="overflow:auto;">
                                                        <div class="mb-1" div class="mb-1" style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                                            <div class="d-flex align-items-center mb-3">
                                                                <h5 class="mb-0 flex-grow-1">Perfiles</h5>
                                                                <div class="flex-shrink-0" v-show="perfilesRadicados.length > 0">
                                                                    <div class="d-flex gap-2 flex-wrap">
                                                                        <a  :href="'/perfilesRadicadosExport/'+registroRadicadoData.idRadicado" target="_blank" rel="noopener noreferrer"  class="btn btn-sm btn-success" >
                                                                            <i class="fas fa-file-excel"></i>&nbsp;Exportar
                                                                        </a>
                                                                    </div>
                                                                </div> 
                                                            </div>
                                                                <table class="table dataTable mb-0 table-sm" id="table_perfiles">
                                                                    <thead class="text-muted table-lightel">
                                                                        <tr>
                                                                            <th>Tipo</th>
                                                                            <th>Referencia</th>
                                                                            <th >Descripción</th>
                                                                            <th>Cant.</th>
                                                                            <th>acabado</th>
                                                                            <th>longitud</th>
                                                                            <th>observación</th>
                                                                            <th>planos</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="list form-check-all">
                                                                        <tr v-for="item in perfilesRadicados" style="cursor: pointer">
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')">Perfiles</td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')" v-text="item.referencia"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')" class="text-truncate"  v-text="item.descripcion" ></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')" v-text="item.cantidad"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')" class="text-truncate" v-text="item.acabado"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')" v-text="item.longitud"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')" class="text-truncate" v-text="item.observaciones"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')" v-text="item.planos"></td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="Vidrios-Paneles_vista" role="tabpanel" >
                                                <div class="card">
                                                    <div class="card-body" style="overflow:auto;">
                                                        <div class="mb-1" div class="mb-1" style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                                            <div class="d-flex align-items-center mb-3">
                                                                <h5 class="mb-0 flex-grow-1" v-text="nombreTab">Vidrios-Paneles</h5>
                                                                <div class="flex-shrink-0" v-show="VidriosPanelesRadicados.length > 0">
                                                                    <div class="d-flex gap-2 flex-wrap">
                                                                        <a  :href="'/vidriosRadicadosExport/'+registroRadicadoData.idRadicado" target="_blank" rel="noopener noreferrer"  class="btn btn-sm btn-success" >
                                                                            <i class="fas fa-file-excel"></i>&nbsp;Exportar
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <table class="table dataTable mb-0 table-sm" id="table_vidrios">
                                                                <thead class="text-muted table-lightel">
                                                                    <tr>
                                                                        <th>Código</th>
                                                                        <th class="text-truncate" style="max-width: 300px">Descripción</th>
                                                                        <th>Cant.</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="list form-check-all">
                                                                    <tr v-for="item in VidriosPanelesRadicados" style="cursor: pointer">
                                                                        <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')" v-text="item.codigo"></td>
                                                                        <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')" class="text-truncate" style="max-width: 300px"  v-text="item.descripcion == 0 ? item.observaciones : item.descripcion"></td>
                                                                        <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')" v-text="item.cantidad"></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> 
                                            <div class="tab-pane" id="tapa_reposicion_vista" role="tabpanel">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div id="reposicion_detalles">
                                                            <div class="row">
                                                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                                                    <label class="form-label" for="">Radicado del material a reponer</label>
                                                                    <input type="text" placeholder="Ingrese código radicado" class="form-control accion" v-model="registroRadicadoData.radicadoMaterial">
                                                                </div>
                                                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                                                    <label class="form-label" for="">OP</label>
                                                                    <input type="text" placeholder="Ingrese Op" class="form-control accion" v-model="registroRadicadoData.op">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12  mb-3">
                                                                    <label class="form-label" for="">Pedido de vidrio</label>
                                                                    <input type="text" placeholder="Ingrese pedido" class="form-control accion"  v-model="registroRadicadoData.pedidoVidrio">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-12 mb-3">
                                                                    <label class="form-label" for="">Descripción de lo ocurrido</label>
                                                                    <textarea name="" id="" rows="2" class="form-control accion" v-model="registroRadicadoData.descripcionOcurrido"></textarea>
                                                                </div>
                                                            </div>
                                                            <hr>
                                                            <div class="row">
                                                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                                                    <label class="form-label" for="">Responsable</label>
                                                                    <input type="text" class="form-control accion" v-model="registroRadicadoData.responsable">
                                                                </div>
                                                                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                                                    <label class="form-label" for="">Cargo</label>
                                                                    <input type="text" class="form-control accion" v-model="registroRadicadoData.cargo">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12  mb-3">
                                                                    <label class="form-label" for="">Quien reporta</label>
                                                                    <input type="text" placeholder="" class="form-control accion" v-model="registroRadicadoData.quienReporta">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="suministros_vista" role="tabpanel">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="vstack gap-2 mt-3">
                                                            <div class="border rounded border-dashed p-2" v-for="role in adjuntosRadicacionSuministros">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-shrink-0 me-3">
                                                                        <div class="avatar-sm">
                                                                            <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                                                <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                                                <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                                                <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                                                <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                                                <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip' || role.extension === 'rar'" style="color: blue;"></i>
                                                                                <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                                                <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                                                <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                                                <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                                                <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                                                <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>
                                                                                <i class="ri-file-unknown-fill" v-else></i>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <h5 class="fs-13 mb-1"><a href="#" @click="MostrarArchivoContrato(role.url,role.extension)" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                                                        <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                                                    </div>
                                                                    <div class="flex-shrink-0 ms-2">
                                                                        <div class="d-flex gap-1">
                                                                            <a :href='role.url' target="_blank" rel="noopener noreferrer"><button type="button" class="btn btn-sm btn-icon text-muted  fs-18"><i class="ri-download-2-line"></i></button></a>
                                                                            <div class="dropdown">
                                                                                <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                    <i class="ri-more-fill"></i>
                                                                                </button>
                                                                                <ul class="dropdown-menu">
                                                                                    <li><a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)" href="#" ><i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver</a></li>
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

                                        <div>
                                            {{-- <comp-formato-requisicion-reposicion 
                                                :registro-radicado-data = "registroRadicadoData"
                                                :items-contratos-radicados = "itemsContratosRadicados"
                                                :accesorios-radicados = "accesoriosRadicados"
                                                :perfiles-radicados = "perfilesRadicados"
                                                :vidrios-paneles-radicados = "VidriosPanelesRadicados"
                                                :adjuntos-radicacion-suministros = "adjuntosRadicacionSuministros"
                                                :bandera = "bandera"
                                                :nombre-tab = "nombreTab"
                                            >
                                            </comp-formato-requisicion-reposicion> --}}
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title mb-0 flex-grow-1">Verificación</h4>
                                            </div> 
                                            <div class="card-body pt-0">
                                                <ul class="list-group list-group-flush border-dashed">
                                                    <li class="list-group-item ps-0" v-if="confirmaciones.diaCrea != null">
                                                        <div class="row align-items-center g-3">
                                                            <div class="col-auto">
                                                                <div class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 shadow">
                                                                    <div class="text-center">
                                                                        <h5 class="mb-0 fs-13" v-text="convertirADosDigitos(confirmaciones.diaCrea)"></h5>
                                                                        <div class="text-muted" v-text="confirmaciones.mesCrea"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col">
                                                                <h5 class="text-muted mt-0 mb-1 fs-13" v-text="convertirHora(confirmaciones.horaCrea)">12:00 am</h5>
                                                                <a href="#" class="text-reset fs-14 mb-0">Creación</a>
                                                            </div>
                                                        </div>
                                                        <!-- end row -->
                                                    </li>
                                                    <li class="list-group-item ps-0" v-if="confirmaciones.diaOkComercial">
                                                        <div class="row align-items-center g-3">
                                                            <div class="col-auto">
                                                                <div class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 shadow">
                                                                    <div class="text-center">
                                                                        <h5 class="mb-0 fs-13" v-text="convertirADosDigitos(confirmaciones.diaOkComercial)">25</h5>
                                                                        <div class="text-muted" v-text="confirmaciones.mesOkComercial">Tue</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col">
                                                                <h5 class="text-muted mt-0 mb-1 fs-13" v-text="convertirHora(confirmaciones.horaOkComercial)">12:00 am</h5>
                                                                <a href="#" class="text-reset fs-14 mb-0">Ok Comercial</a>
                                                                <div>
                                                                    <div class="badge bg-success-subtle text-success" v-if="confirmaciones.ok_comercial_automatico == 1 && registroRadicadoData.idTipo == 1">Automático</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- end row -->
                                                    </li>
                                                    <li class="list-group-item ps-0" v-if="confirmaciones.diaOkTecnico">
                                                        <div class="row align-items-center g-3">
                                                            <div class="col-auto">
                                                                <div class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 shadow">
                                                                    <div class="text-center">
                                                                        <h5 class="mb- fs-13" v-text="convertirADosDigitos(confirmaciones.diaOkTecnico)">25</h5>
                                                                        <div class="text-muted" v-text="confirmaciones.mesOkTecnico">Tue</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col">
                                                                <h5 class="text-muted mt-0 mb-1 fs-13">@{{convertirHora(confirmaciones.horaOkTecnico)}}</h5>
                                                                <a href="#" class="text-reset fs-14 mb-0">Ok Técnico</a>
                                                                <div>
                                                                    <div class="badge bg-success-subtle text-success" v-if="confirmaciones.ok_comercial_automatico == 1 && registroRadicadoData.idTipo == 1">Automático</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="d-flex align-items-center">
                                                    <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Totales</h5>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="d-flex align-items-center mb-4" v-if="registroRadicadoData.idTipo == 1">
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-light text-success rounded-circle shadow fs-3">
                                                            <i class="ri-money-dollar-circle-fill align-middle" style="font-size: 25px"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        {{-- @click="ActualizarValoresRadicadoTotales()" --}}
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Valor Radicado</p>
                                                        <h4 class=" mb-0">$<span class="counter-value" v-text="formatear_numeros(registroRadicadoData.valorRadicado)"></span></h4>
                                                    </div>
                                                </div>

                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-light text-primary rounded-circle shadow fs-3">
                                                            <i class=" bx bxs-discount"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                            Descuento</p>
                                                        {{-- <h4 class=" mb-0 mx-2"><span v-text="informacionFactura.porcentaje_descuento">10</span> %</h4> --}}
                                                        <h4 class=" mb-0 mx-2">$ <span v-text="CalcularTotalDescuento()">10</span></h4>
                                                    </div> 
                                                </div> 
                                                <div class="d-flex align-items-center mb-3" v-if="informacionFactura.porcentaje_utilidad > 0">
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-light text-primary rounded-circle shadow fs-5">
                                                            AIU
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Aplica aiu</p>
                                                        <h4 class=" mb-0 mx-2"><span v-text="informacionFactura.porcentaje_utilidad + informacionFactura.porcentaje_administracion + informacionFactura.porcentaje_imprevistos"></span> %</h4>
                                                    </div> 
                                                </div>
                                                <hr>
                                                <div class="d-flex align-items-center mb-3" v-show="registroRadicado.ValorRadicadoTotalConDescuentos !='' &&  registroRadicado.ValorRadicadoTotalConDescuentos!=0">
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-light text-success rounded-circle shadow fs-3">
                                                            <i class="ri-money-dollar-circle-fill align-middle" style="font-size: 25px"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1"  >Total Radicado</p>
                                                        
                                                        <h4 class=" mb-0">$<span class="counter-value" v-text="formatear_numeros(registroRadicadoData.valorRadicadoTotal)"></span></h4>
                                                    </div>
                                                </div>

                                                <div class="d-flex align-items-center mb-2 pt-3 border-top">
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-light text-primary rounded-circle shadow fs-5">
                                                            <i class="bx bx-money-withdraw" style="font-size: 25px"></i>
                                                        </span>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">APLICA FACTURACIÓN</p>
                                                        <h4 class=" mb-0 mx-2"><span v-text="registroRadicadoData.estadoFacturacion == 1 ? 'SI' : 'NO'"></span></h4>
                                                    </div> 
                                                </div>
                                                
                                            </div>
                                        </div> 

                                        <div class="card">
                                            <div class="card-header">
                                                <div class="d-flex align-items-center">
                                                    <h5 class="mb-0 mt-1">Total Items</h5>
                                                    <h6 class="text-muted mb-0 mt-1 mx-3" v-text="CalcularTotalEstructuras()"></h6>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive table-card scrollable-table">
                                                    <table class="table align-middle table-borderless table-centered table-nowrap mb-0" v-show="totalesItems.length > 0">
                                                        <thead class="text-muted table-light">
                                                            <tr>
                                                                <th scope="col" style="width: 62;">Referencia</th>
                                                                <th scope="col" class="text-center">Área</th>
                                                                <th scope="col" class="text-center">Cantidad</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="item in totalesItems">
                                                                <td>
                                                                    <a href="javascript:void(0);" v-text="item.referenciaItem">V-01</a>
                                                                </td>
                                                                <td v-text="item.areaTotalItem" class="text-center">99</td>
                                                                <td class="text-center" v-text="item.cantidadTotalItem">25.3%</td>
                                                            </tr><!-- end -->
                                                            
                                                        </tbody><!-- end tbody -->
                                                    </table><!-- end table -->
                                                </div>
                    
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="project-activities" role="tabpanel">

                                <div class="row">
                                    <card-main-chats v-if="registroRadicado.id != '' " v-bind:key = "registroRadicado.id" v-bind:idui="registroRadicado.id"   v-bind:modulo="'radicaciones'" :tipo-user="TipoUser" :consecutivo="registroRadicadoData.codigoRadicado">
                                    </card-main-chats> 
                                </div>

                            </div>
                            <div class="tab-pane fade" id="project-documents" role="tabpanel">
                                
                                <div class="row" id="div-adjuntos">
                                    <div class="col-md-3" style="height: 800px; padding-inline: 0px">
                                        <div class="card card-height-100" style="padding: 0px; height: 800px">
                                            <div class="card-header align-items-center d-flex" style="padding-top: 10px; padding-bottom: 10px;">
                                                <h4 class="card-title mb-0 flex-grow-1">Mi Unidad</h4>
                                                {{-- <div class="dropdown">
                                                    <a class="fs-16" style="padding-bottom: 3px" href="#!" type="button" data-bs-toggle="dropdown" aria-haspopup="" aria-expanded="">
                                                        <i class="ri-more-2-fill align-bottom"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end" style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate(0px, 35.5556px);">
                                                        <a class="dropdown-item" href="#!" @click="VisualizarContratoResumen()" v-show="VisualizarContratoR == false">Mostrar Contrato</a>
                                                    </div>
                                                </div> --}}
                                            </div>
                                            <div class="card-body p-0">
                                                <div data-simplebar="init" style="height: 750px;" class="simplebar-scrollable-y"><div class="simplebar-wrapper" style="margin: 0px;"><div class="simplebar-height-auto-observer-wrapper"><div class="simplebar-height-auto-observer"></div></div><div class="simplebar-mask"><div class="simplebar-offset" style="right: 0px; bottom: 0px;"><div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: 100%; overflow: hidden scroll;"><div class="simplebar-content" style="padding: 0px;">
                                                    <ul class="list-unstyled chat-list chat-user-list mt-3" id="userList">
                                                        <li id="folder-id-1" data-name="direct-message" class="foldercolorx folder active" @click="ListarArchivosContrato(1)">
                                                            <a href="javascript: void(0);">
                                                                <div class="d-flex align-items-center"> 
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <p class="text-truncate mb-0 fs-14">
                                                                            <i class="ri-folder-2-line align-bottom me-2"></i>Contrato
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        {{-- <li id="folder-id-2" data-name="direct-message" class="folder" @click="filtrarAdjunto(2)">
                                                            <a href="javascript: void(0);">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <p class="text-truncate mb-0 fs-14">
                                                                            <i class="ri-folder-2-line align-bottom me-2"></i>Cliente
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li> --}}
                                                        <li id="folder-id-2" data-name="direct-message" class="foldercolorx folder" @click="ListarArchivosContrato(2)">
                                                            <a href="javascript: void(0);">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <p class="text-truncate mb-0 fs-14">
                                                                            <i class="ri-folder-2-line align-bottom me-2"></i>Planos
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        <li id="folder-id-3" data-name="direct-message" class="foldercolorx folder" @click="ListarArchivosContrato(3)">
                                                            <a href="javascript: void(0);">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <p class="text-truncate mb-0 fs-14">
                                                                            <i class="ri-folder-2-line align-bottom me-2"></i>Radicado
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        <li id="folder-id-4" data-name="direct-message" class="foldercolorx folder" @click="ListarArchivosContrato(4)">
                                                            <a href="javascript: void(0);">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <p class="text-truncate mb-0 fs-14">
                                                                            <i class="ri-folder-2-line align-bottom me-2"></i>Alistamiento
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li>

                                                        <li id="folder-id-4" data-name="direct-message" class="foldercolorx folder" >
                                                            <a href="javascript: void(0);">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <p class="text-truncate mb-0 fs-14">
                                                                            <i class="ri-folder-2-line align-bottom me-2"></i>Consolidados
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                                <ul class=" chat-list chat-user-list" >
                                                                    <li    class=" folder" >
                                                                        <a   class="foldercolorx folder" id="folder-id-5"  href="javascript: void(0);" @click="filtrarAdjunto(5)">
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="flex-grow-1 overflow-hidden">
                                                                                    <p class="text-truncate mb-0 fs-14">
                                                                                        <i class="ri-folder-2-line align-bottom me-2"></i>Accesorios
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                        {{-- <ul class=" chat-list chat-user-list">
                                                                        </ul> --}}
                                                                    </li>
                                                                    <li  class=" folder"  >
                                                                        <a id="folder-id-6" class="foldercolorx"   href="javascript: void(0);" @click="filtrarAdjunto(6)">
                                                                            <div class="d-flex align-items-center">
                                                                                <div class= "flex-grow-1 overflow-hidden">
                                                                                    <p class="text-truncate mb-0 fs-14">
                                                                                        <i class="ri-folder-2-line align-bottom me-2"></i>Aluminio
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                        {{-- <ul class=" chat-list chat-user-list">
                                                                           
                                                                        </ul> --}}
                                                                    </li>
                                                                    <li  class="folder" >
                                                                        <a id="folder-id-7" class="foldercolorx"  href="javascript: void(0);"  @click="filtrarAdjunto(7)">
                                                                            <div class="d-flex align-items-center">
                                                                                <div class= "flex-grow-1 overflow-hidden">
                                                                                    <p class="text-truncate mb-0 fs-14">
                                                                                        <i class="ri-folder-2-line align-bottom me-2"></i>Cristal
                                                                                    </p>
                                                                                </div>
                                                                            </div> 
                                                                        </a>
                                                                        {{-- <ul class=" chat-list chat-user-list">
                                                                          
                                                                        </ul> --}}
                                                                    </li>
                                                                    <li  class="folder">
                                                                        <a id="folder-id-8" class="foldercolorx" href="javascript: void(0);"  @click="filtrarAdjunto(8)">
                                                                            <div class="d-flex align-items-center">
                                                                                <div class= "flex-grow-1 overflow-hidden">
                                                                                    <p class="text-truncate mb-0 fs-14">
                                                                                        <i class="ri-folder-2-line align-bottom me-2"></i>Paneles
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </a>
                                                                        {{-- <ul class=" chat-list chat-user-list">
                                                                           
                                                                        </ul> --}}
                                                                    </li>
                                                                </ul>
                                                        </li>

                                                        <li  data-name="direct-message" class="foldercolorx folder" >
                                                            <a href="javascript: void(0);">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <p class="text-truncate mb-0 fs-14">
                                                                            <i class="ri-folder-2-line align-bottom me-2"></i>Ordenes Compras
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                            <ul class=" chat-list chat-user-list" >

                                                                <li class="foldercolorx folder" id="folder-id-51">
                                                                    <a  href="javascript: void(0);" @click="filtrarAdjunto(51)">
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="flex-grow-1 overflow-hidden">
                                                                                <p class="text-truncate mb-0 fs-14">
                                                                                    <i class="ri-folder-2-line align-bottom me-2"></i>Accesorios
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </li>


                                                                <li class="foldercolorx folder" id="folder-id-61">
                                                                    <a href="javascript: void(0);" @click="filtrarAdjunto(61)">
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="flex-grow-1 overflow-hidden">
                                                                                <p class="text-truncate mb-0 fs-14">
                                                                                    <i class="ri-folder-2-line align-bottom me-2"></i>Aluminio
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </li>

                                                                <li class="foldercolorx folder" id="folder-id-71">
                                                                    <a href="javascript: void(0);" @click="filtrarAdjunto(71)">
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="flex-grow-1 overflow-hidden">
                                                                                <p class="text-truncate mb-0 fs-14">
                                                                                    <i class="ri-folder-2-line align-bottom me-2"></i>Cristal
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </li>

                                                                <li class="foldercolorx folder" id="folder-id-81">
                                                                    <a href="javascript: void(0);" @click="filtrarAdjunto(81)">
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="flex-grow-1 overflow-hidden">
                                                                                <p class="text-truncate mb-0 fs-14">
                                                                                    <i class="ri-folder-2-line align-bottom me-2"></i>Paneles
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </li>
                                                            </ul>    

                                                        </li>

                                                        <li id="folder-id-9" data-name="direct-message" class="foldercolorx folder active" @click="ListarArchivosContrato(9)">
                                                            <a href="javascript: void(0);">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <p class="text-truncate mb-0 fs-14">
                                                                            <i class="ri-folder-2-line align-bottom me-2"></i>Remisiones
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li>


                                                    </ul>
                                                </div></div></div></div><div class="simplebar-placeholder" style="width: 382px; height: 570px;"></div></div><div class="simplebar-track simplebar-horizontal" style="visibility: hidden;"><div class="simplebar-scrollbar" style="width: 0px; display: none;"></div></div><div class="simplebar-track simplebar-vertical" style="visibility: visible;"><div class="simplebar-scrollbar" style="height: 438px; transform: translate3d(0px, 62px, 0px); display: block;"></div></div></div>
                                            </div><!-- end cardbody -->
                                        </div>
                                    </div>
                                    <div class="col-md-9" style="padding-inline: 4px;">
                                        <div class="card card-height-100">
                                            <div class="card-header align-items-center d-flex" style="padding-top: 10px; padding-bottom: 10px;">
                                                <h4 class="card-title mb-0 flex-grow-1">Documentos</h4>
                                                <!-- Boton para subir los adjuntos de alistamiento contrato-->
                                                <button type="button" id="btn_subir_alistamiento" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalAlistamientos" v-if="TipoUser != 'directorobra' && TipoUser != 'coordinador_obra' && TipoUser != 'residente_obra' && TipoUser != 'supervisorObra' && TipoUser != 'asesor'" @click="NuevoAdjuntoAlistamiento()" style="margin-right: 15px; display:none">
                                                    <i class="fas fa-upload"></i>&nbsp;Subir
                                                </button>

                                                <button type="button" id="btn_subir_planos" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#ModalArchivo" v-if="TipoUser != 'directorobra' && TipoUser != 'coordinador_obra' && TipoUser != 'residente_obra' && TipoUser != 'supervisorObra' && TipoUser != 'asesor'" @click="nuevoAdjunto()" style="margin-right: 15px; display: none">
                                                    <i class="fas fa-upload"></i>&nbsp;Subir Plano
                                                </button>

                                                <button class="btn btn-success btn-sm" v-show="BtnMostrarOrdenCarpeta && puedeGestionarOrdenesCompra" data-bs-toggle="modal" data-bs-target="#ModalOrdenesCarpetas"  @click="vaciarCamposOrdenCarpeta()"> <i class="fas fa-upload"></i>&nbsp;Subir orden</button>

                                            </div><!-- end card header -->
                                            <div class="card-body p-0">
                                                <div data-simplebar="init" style="height: 750px;" class="simplebar-scrollable-y"><div class="simplebar-wrapper" style="margin: 0px;"><div class="simplebar-height-auto-observer-wrapper"><div class="simplebar-height-auto-observer"></div></div><div class="simplebar-mask"><div class="simplebar-offset" style="right: 0px; bottom: 0px;"><div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: 100%; overflow: hidden scroll;"><div class="simplebar-content" style="padding: 0px;">
                                                    <div class="mt-1">
                                                        <div class="card-body mt-1" style="padding-inline: 5px;">
                                                            <div class=" table-card">
                                                                <table class="table table-borderless align-middle mb-0"> 
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th scope="col">Nombre del archivo</th>
                                                                            <th scope="col">Tipo</th>
                                                                            <th scope="col">Tamaño</th>
                                                                            <th scope="col">Fecha</th>
                                                                            <th scope="col" style="width: 120px;">Acciones</th>
                                                                        </tr>
                                                                    </thead> 
                                                                    <tbody>
                                                                        <tr v-for="item in adjuntos">
                                                                            <td>
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="avatar-sm">
                                                                                        <div class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                            <i class="ri-file-pdf-fill" v-if="item.extension === 'pdf'  || item.extension === 'PDF'" style="color: red;"></i>
                                                                                            <i class="ri-video-line" v-else-if="item.extension === 'mp4'" style="color: yellow;"></i>
                                                                                            <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlxs' || item.extension === 'xls' || item.extension === 'xlsm'" style="color: green;"></i>
                                                                                            <i class="ri-folder-fill" v-else-if="item.extension === 'docx'" style="color: blue;"></i>
                                                                                            <i class="ri-image-2-fill" v-else-if="item.extension === 'png' || item.extension === 'jpg' || item.extension === 'jpeg'" style="color: blue;"></i>
                                                                                            <i class="ri-folder-zip-line" v-else-if="item.extension === 'zip' || item.extension === 'rar'" style="color: blue;"></i>
                                                                                            <i class="ri-file-ppt-fill" v-else-if="item.extension === 'ppt' || item.extension === 'pptx'" style="color: orange;"></i>
                                                                                            <i class="ri-file-word-fill" v-else-if="item.extension === 'doc'" style="color: blue;"></i>
                                                                                            <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlsx'" style="color: green;"></i>
                                                                                            <i class="ri-file-text-fill" v-else-if="item.extension === 'txt'"></i>
                                                                                            <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                                                            <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                                                            <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>                                                                                            
                                                                                            <i class="ri-file-unknown-fill" v-else></i>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ms-3 flex-grow-1">
                                                                                        <h5 class="fs-14 mb-0">
                                                                                            <a href="javascript:void(0)" class="text-dark" @click="MostrarArchivoContrato(item.url,item.extension)">@{{item.nombre}}</a>
                                                                                        </h5>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td>@{{item.extension}} File</td>
                                                                            <td>@{{item.tamanomb}} MB</td>
                                                                            <td>@{{ item.fecha_crea || item.fecha_vigencia || item.fechaVigencia || item.fechaCrea }}</td>
                                                                            <td>
                                                                                <div class="dropdown">
                                                                                    <a href="javascript:void(0);" class="btn btn-light btn-icon" id="dropdownMenuLink15" data-bs-toggle="dropdown" aria-expanded="true">
                                                                                        <i class="ri-equalizer-fill"></i>
                                                                                    </a>
                                                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuLink15">
                                                                                        <li>
                                                                                            <a class="dropdown-item" @click="MostrarArchivoContrato(item.url,item.extension)">
                                                                                                <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                                                            </a>
                                                                                        </li> 
                                                                                        <li>
                                                                                            <a class="dropdown-item" :href='item.url' target="_blank" rel="noopener noreferrer">
                                                                                                <i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar
                                                                                            </a>
                                                                                        </li>
                                                                                        <li>
                                                                                            <a class="dropdown-item" v-show="(BtnMostrarOrdenCarpeta && puedeGestionarOrdenesCompra) || BtnMostrarRemisionCarpeta" @click="eliminarArchivoModuloRadicado(item.id, 'orden')">
                                                                                                <i class="bx bx-trash me-2 align-bottom text-muted"></i>Eliminar
                                                                                            </a>
                                                                                        </li>                                                                                      

                                                                                    </ul>
                                                                                </div>
                                                                            </td>
                                                                        </tr>

                                                                        <tr v-for="item in listarAdjuntosIngenierias">
                                                                            <td>
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="avatar-sm">
                                                                                        <div class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                            <i class="ri-file-pdf-fill" v-if="item.extension === 'pdf'  || item.extension === 'PDF'" style="color: red;"></i>
                                                                                            <i class="ri-video-line" v-else-if="item.extension === 'mp4'" style="color: yellow;"></i>
                                                                                            <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlxs' || item.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                                                            <i class="ri-folder-fill" v-else-if="item.extension === 'docx'" style="color: blue;"></i>
                                                                                            <i class="ri-image-2-fill" v-else-if="item.extension === 'png' || item.extension === 'jpg' || item.extension === 'jpeg'" style="color: blue;"></i>
                                                                                            <i class="ri-folder-zip-line" v-else-if="item.extension === 'zip' || item.extension === 'rar'" style="color: blue;"></i>
                                                                                            <i class="ri-file-ppt-fill" v-else-if="item.extension === 'ppt' || item.extension === 'pptx'" style="color: orange;"></i>
                                                                                            <i class="ri-file-word-fill" v-else-if="item.extension === 'doc'" style="color: blue;"></i>
                                                                                            <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlsx'" style="color: green;"></i>
                                                                                            <i class="ri-file-text-fill" v-else-if="item.extension === 'txt'"></i>
                                                                                            <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>    
                                                                                            <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i> 
                                                                                            <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>                                                                                     
                
                                                                                            <i class="ri-file-unknown-fill" v-else></i>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ms-3 flex-grow-1">
                                                                                        <h5 class="fs-14 mb-0">
                                                                                            <a href="javascript:void(0)" class="text-dark" @click="MostrarArchivoContrato(item.url,item.extension)">@{{item.nombre}}</a>
                                                                                        </h5>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td>@{{item.extension}} File</td>
                                                                            <td>@{{item.tamanomb}} MB</td>
                                                                            <td>@{{ item.fecha_crea || item.fecha_vigencia || item.fechaVigencia || item.fechaCrea }}</td>
                                                                            <td>
                                                                                <div class="dropdown">
                                                                                    <a href="javascript:void(0);" class="btn btn-light btn-icon" id="dropdownMenuLink15" data-bs-toggle="dropdown" aria-expanded="true">
                                                                                        <i class="ri-equalizer-fill"></i>
                                                                                    </a>
                                                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuLink15">
                                                                                        <li>
                                                                                            <a class="dropdown-item" @click="MostrarArchivoContrato(item.url,item.extension)">
                                                                                                <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                                                            </a>
                                                                                        </li>
                                                                                        <li>
                                                                                            <a class="dropdown-item" :href='item.url' target="_blank" rel="noopener noreferrer">
                                                                                                <i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar
                                                                                            </a>
                                                                                        </li>

                                                                                        <li>
                                                                                            <a class="dropdown-item" v-show="BtnMostrarOrdenCarpeta && puedeGestionarOrdenesCompra && registroRadicado.gestionCompras==0" @click="eliminarArchivoModuloRadicado(item.id, 'orden')">
                                                                                                <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
                                                                                            </a>
                                                                                        </li> 
                                                                                    </ul>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></div></div></div><div class="simplebar-placeholder" style="width: 382px; height: 570px;"></div></div><div class="simplebar-track simplebar-horizontal" style="visibility: hidden;"><div class="simplebar-scrollbar" style="width: 0px; display: none;"></div></div><div class="simplebar-track simplebar-vertical" style="visibility: visible;"><div class="simplebar-scrollbar" style="height: 438px; transform: translate3d(0px, 62px, 0px); display: block;"></div></div></div>
                                            </div><!-- end cardbody -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="project-control" role="tabpanel">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="row g-3 align-items-center">
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                                            <h5 class="card-title mb-0 flex-grow-1">Control Items</h5>
                                                        </div>
                                                        <p class="text-muted mb-0 mt-2 fs-13">Listado de items para control de planta.</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="d-flex align-items-center justify-content-md-end">
                                                            <input type="text" class="form-control" v-model.trim="filtroControlItems" placeholder="Buscar..." style="max-width: 320px;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body" style="margin-left: 0px !important; margin-right: 0px !important;">
                                                <div class="table-responsive table-card">
                                                    <table class="table align-middle table-centered table-nowrap mb-0 table-hover table-striped">
                                                        <thead class="text-muted table-light">
                                                            <tr>
                                                                <th scope="col">Item</th>
                                                                <th scope="col">Tipo</th>
                                                                <th scope="col">Ubicación</th>
                                                                <th scope="col" class="text-center">Total órdenes</th>
                                                                <th scope="col">Estado</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="item in itemsContratosRadicadosFiltrados">
                                                                <td>
                                                                    <span class="fw-medium text-uppercase">@{{ item.campo2 }}</span>
                                                                </td>
                                                                <td class="text-uppercase">@{{ item.campo6 }}</td>
                                                                <td>
                                                                    <span class="text-muted text-uppercase">@{{ item.campo8 }}</span>
                                                                </td>
                                                                <td class="text-center">
                                                                    <span class="fw-semibold">@{{ item.total_ordenes_item }}</span>
                                                                </td>
                                                                <td class="text-nowrap">
                                                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_pintura ? 'pendiente' : item.estado_pintura == 1 ? 'en_proceso' : 'finalizado']" data-bs-toggle="tooltip" data-bs-placement="top" title="Pintura">P</span>
                                                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_corte ? 'pendiente' : item.estado_corte == 1 ? 'en_proceso' : 'finalizado']" data-bs-toggle="tooltip" data-bs-placement="top" :title="'Corte' + ((item.count_opes_corte ?? 0) > 0 ? ' (' + (item.count_opes_corte ?? 0) + ')' : '')">C</span>
                                                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_troquelado ? 'pendiente' : item.estado_troquelado == 1 ? 'en_proceso' : 'finalizado']" data-bs-toggle="tooltip" data-bs-placement="top" :title="'Troquelado' + ((item.count_opes_troquelado ?? 0) > 0 ? ' (' + (item.count_opes_troquelado ?? 0) + ')' : '')">T</span>
                                                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_ensamble ? 'pendiente' : item.estado_ensamble == 1 ? 'en_proceso' : 'finalizado']" data-bs-toggle="tooltip" data-bs-placement="top" :title="'Ensamble' + ((item.count_opes_ensamble ?? 0) > 0 ? ' (' + (item.count_opes_ensamble ?? 0) + ')' : '')">E</span>
                                                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_silicona ? 'pendiente' : item.estado_silicona == 1 ? 'en_proceso' : 'finalizado']" data-bs-toggle="tooltip" data-bs-placement="top" :title="'Silicona' + ((item.count_opes_silicona ?? 0) > 0 ? ' (' + (item.count_opes_silicona ?? 0) + ')' : '')">S</span>
                                                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_calidad ? 'pendiente' : item.estado_calidad == 1 ? 'en_proceso' : 'finalizado']" data-bs-toggle="tooltip" data-bs-placement="top" :title="'Calidad' + ((item.count_opes_calidad ?? 0) > 0 ? ' (' + (item.count_opes_calidad ?? 0) + ')' : '')">CA</span>
                                                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_despacho ? 'pendiente' : item.estado_despacho == 1 ? 'en_proceso' : 'finalizado']" data-bs-toggle="tooltip" data-bs-placement="top" :title="'Despacho' + ((item.count_opes_despacho ?? 0) > 0 ? ' (' + (item.count_opes_despacho ?? 0) + ')' : '')">D</span>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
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
    {{-- <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css"> --}}
    <style>
        /* Estilo Minimalista */
        .dataTables_paginate .pagination .page-item.active .page-link {
        background-color: #f8f9fa;
        border-color: #f8f9fa;
        color: #000;
        }
        .dataTables_paginate .pagination .page-link {
        background-color: #fff;
        border: 1px solid #dee2e6;
        color: #000;
        }
        .dataTables_paginate .pagination .page-link:hover {
        background-color: #f8f9fa;
        border-color: #f8f9fa;
        color: #000;
        }
        .dataTables_paginate .pagination .page-item.disabled .page-link {
        color: #aaa;
        }
        .modal-header {
            background-color: #f3f6f9 !important;
            padding-bottom: 10px !important;
        }
        i {
            margin: 0px !important;
            padding: 0px !important;
        }
        #sel_registro_idObra {
            border-radius: 1px 0 0 1px !important;
        }
        .card-body {
            margin-left: 10px !important;
            margin-right: 10px !important;
        }
        .user-chat{
            background: none !important;
        }
        .autoComplete_wrapper>input {
            /* display: block; */
            /* width: 100%; */
            height: auto;
            padding: 0.5rem 0.9rem;
            font-size: .875rem;
            font-weight: 400;
            line-height: 1.5;
            color: var(--vz-body-color);
            background-color: var(--vz-input-bg);
            background-clip: padding-box;
            border: 1px solid var(--vz-input-border);
            border-radius: 0.25rem;
            background-image: none;
        }
        .autoComplete_wrapper > input:hover { 
            /* color: rgba(255, 122, 122, 0.8); 
             */
            color: black;
            transition: all 0.3s ease;
            -webkit-transition: all -webkit-transform 0.3s ease;
        }
        .autoComplete_wrapper {
            display: contents !important;
            position: relative !important; 
        }
        .folder-body:hover{
            background-color: #e6eff7
        }
        .iconorespuesta{   
            font-size: 2em;
            position: absolute;
            /* top: 20px;
            margin-bottom: 2em; */
        }
        /* .ui-menu-item{
            background-color: #f3f6f9 !important;
            padding: 1em;
        } */
        /* .dropify-wrapper .dropify-message .dropify-button {
            background-image: url('ruta/a/tu/icono.png') !important;
        } */
        .scrollable-col {
            max-height: calc(100vh - 200px); /* Puedes ajustar este valor según tus necesidades */
            overflow-y: auto;
        }
        .centered-text {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: gray;
            font-size: 24px; /* Puedes ajustar el tamaño según lo necesites */
        }

        .folder,.subfolder {
            list-style: none; /* Elimina las viñetas de los elementos li */
            padding: 0; /* Elimina el relleno predeterminado de la lista */
        }

        .scrollable-table {
            max-height: 300px;
            overflow-y: auto;
            display: block;
        }
    </style>
@stop
@section('js')
    <script src="{{ URL::asset('build/libs/@tarekraafat/autocomplete.js/autoComplete.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/dropzone/dropzone-min.js') }}"></script>
    <!-- chat init js -->
    <script src="{{ URL::asset('build/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script> 
    <script src="{{ URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js')}}"></script>
    <script src="{{ URL::asset('build/js/app.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/radicacion.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/tools.js?v={{ config('app.app_version') }}"></script>

    <script src="/js/chats/componentes/comp-card-main-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/componentes/comp-card-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/componentes/comp-card-adjuntos-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/componentes/comp-card-adjuntos-respuestas-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/componentessdk/comp-seguimiento.js?v={{ config('app.app_version') }}"></script>

    <script src="/js/radicacion/componentes/comp-form-radicacion.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/componentes/comp-items-contratos.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/componentes/comp-items-radicados.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/componentes/comp-formato-requisicion-reposicion.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/dashboardprueba/componentes/comp-indicadores-admin.js?v={{ config('app.app_version') }}"></script>

    <script src="/js/chats/visualizadores/comp-v-card-main-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/visualizadores/comp-v-card-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/visualizadores/comp-v-card-adjuntos-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/visualizadores/comp-v-card-adjuntos-respuestas-chats.js?v={{ config('app.app_version') }}"></script>



@stop
