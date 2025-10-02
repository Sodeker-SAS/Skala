@extends('layouts.velzon.master')
@section('title', 'Radicación')
@section('content_header')
    Listado radicados
@stop
@section('content')
    <div id="app" style="padding: 0%;" class="">
        <div id="pagina_principal">

            <div class="modal fade" id="ModalOrdenesCarpetas" tabindex="-1" aria-labelledby="ModalPerfilesLabel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="ModalPerfilesLabel">Orden</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3" style="margin: 1%">
                                <div class="row" style="margin: 1%">
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="">Subir Archivos</label>
                                        <input class="form-control" type="file" id="fileordenescarpetas" name="files[]"
                                            multiple>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-sm btn-success"
                                    @click="CrearAdjuntoOrdenCarpetaRadicado()">Guardar</button>
                                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="iframeModal" tabindex="-1" role="dialog" aria-labelledby="iframeModalTitle"
                aria-hidden="true" style="width: 100% !important;">
                <div class="modal-dialog modal-fullscreen" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="iframeModalTitle">Detalles del documento</h5>
                            <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <iframe id="frame_vale" src="" frameborder="0"
                                style="width:100% !important;height: 100% !important;"></iframe>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-soft-dark mt-3"
                                data-bs-dismiss="modal">Cerrar</button>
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
                                    <select id="sel_tipos" class="select2 form-control custom-select"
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
                            <button class="btn btn-sm btn-success" @click="ActualizarObra()"
                                v-if="botonMostrarObra=='Mostrar'">Actualizar</button>
                            <button class="btn btn-sm btn-success" @click="CrearObra()"
                                v-if="botonMostrarObra=='Nuevo'">Guardar z</button>
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="ModalAccesorios" tabindex="-1" aria-labelledby="ModalAccesoriosLabel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="ModalAccesoriosLabel">Accesorio</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="card-body">
                            <div class="row mt-3" style="margin: 1%">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12  mb-3">
                                    <label class="form-label" for="">Referencia</label>

                                    {{-- <input type="text" class="form-control accion accionaccesorios" v-model="registroAccesorio.referencia"> --}}
                                    <select id="sel_ref_accesorio" class="select2accesorio accion accionaccesorios"
                                        style="width: 100%;">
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
                                    <input type="text" class="form-control accion accionaccesorios"
                                        v-model="registroAccesorio.cantidad" placeholder="Ingrese cantidad">
                                </div>
                                <div class="col-md-6  mb-3">
                                    <label class="form-label" for="">Planos</label>
                                    {{-- <input type="text" class="form-control accion accionaccesorios" v-model="registroAccesorio.totalPlanos"> --}}
                                    <select class="form-control accion accionaccesorios"
                                        v-model="registroAccesorio.totalPlanos">
                                        <option value='NO' selected>NO</option>
                                        <option value='SI'>SI</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row" style="margin: 1%">
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="">Descripción</label>
                                    <textarea name="" id="" rows="2" class="form-control accion accionaccesorios"
                                        v-model="registroAccesorio.descripcion" placeholder="Ingrese descripción"></textarea>
                                </div>
                            </div>
                            <div class="row" style="margin: 1%">
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="">Observaciones</label>
                                    <textarea name="" id="" rows="2" class="form-control accion accionaccesorios"
                                        v-model="registroAccesorio.observaciones" placeholder="Ingrese observación"></textarea>
                                </div>
                            </div>
                            <div class="row" style="margin: 1%" v-show="registroAccesorio.totalPlanos=='SI'">
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="">Subir Archivos </label>
                                    <input class="form-control" type="file" id="fileAccesorios" name="files[]"
                                        multiple>
                                </div>
                            </div>
                            <div class="vstack gap-2  mt-3" v-show="accesorios_adjuntos.length > 0 ">
                                <div class="border rounded border-dashed p-2" v-for="role in accesorios_adjuntos">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill"
                                                        v-if="role.extension === 'pdf' || item.extension === 'PDF'"
                                                        style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'"
                                                        style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill"
                                                        v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' "
                                                        style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-image-2-fill"
                                                        v-else-if="role.extension === 'png' || role.extension === 'jpg'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line"
                                                        v-else-if="role.extension === 'zip' || role.extension === 'rar'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill"
                                                        v-else-if="role.extension === 'ppt' || role.extension === 'pptx'"
                                                        style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'"
                                                        style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line"
                                                        v-else-if="item.extension === 'dwg'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="#"
                                                    @click="MostrarArchivoContrato(role.url,role.extension)"
                                                    class="text-body text-truncate d-block">@{{ role.nombre }}</a></h5>
                                            <div><span v-if="role.tamanomb!=null"> @{{ role.tamanomb }}MB </span> <span
                                                    v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown"
                                                    style="cursor: pointer; margin-right: 20px">
                                                    <a class="shadow-none" data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item"
                                                                @click="MostrarArchivoContrato(role.url,role.extension)">
                                                                <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" :href='role.url'
                                                                target="_blank" rel="noopener noreferrer">
                                                                <i
                                                                    class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar
                                                            </a>
                                                        </li>
                                                        <li class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item" v-show="accionMostrarAccesorio==true"
                                                                @click="eliminarArchivoModuloRadicado(role.id, 'accesorios')">
                                                                <i
                                                                    class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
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
                            <button class="btn btn-sm btn-success" @click="ActualizarAccesorioRadicado()"
                                v-if="botonMostrarAccesorio=='Mostrar'">Actualizar</button>
                            <button class="btn btn-sm btn-success" @click="CrearAccesorioRadicado()"
                                v-else-if="botonMostrarAccesorio=='Nuevo'">Guardar </button>
                            <span v-else></span>
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="ModalPerfiles" tabindex="-1" aria-labelledby="ModalPerfilesLabel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="ModalPerfilesLabel">Perfil</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3" style="margin: 1%">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12  mb-3 mt-3">
                                    <label class="form-label" for="">Referencia</label>
                                    <select id="sel_ref_perfiles" class="select2perfiles accion accionperfil"
                                        style="width: 100%;">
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
                                        <option :value="item.id" v-for="item in acabados"> @{{ item.tratamiento_fppro }}
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="">Cantidad</label>
                                    <input type="text" class="form-control accion accionperfil"
                                        v-model="registroPerfil.cantidad" placeholder="Ingrese cantidad">
                                </div>
                                <div class=" col-md-6   mb-3">
                                    <label class="form-label" for="">Planos</label>
                                    {{-- <input type="text" class="form-control accion accionperfil" v-model="registroPerfil.planos"> --}}
                                    <select class="form-control accion accionperfil" v-model="registroPerfil.planos">
                                        <option value='NO' selected>NO</option>
                                        <option value='SI'>SI</option>
                                    </select>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-3">
                                    <label class="form-label" for="">Longitud <span
                                            class="text-muted">(mm)</span></label>
                                    <input type="text" class="form-control accion accionperfil"
                                        v-model="registroPerfil.longitud" placeholder="Ingrese longitud en milímetros">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="">Descripción</label>
                                    <textarea name="" id="" rows="2" class="form-control accion accionperfil"
                                        v-model="registroPerfil.descripcion" placeholder="Ingrese descripción"></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="">Observaciones</label>
                                    <textarea name="" id="" rows="2" class="form-control accion accionperfil"
                                        v-model="registroPerfil.observaciones" placeholder="Ingrese observación"></textarea>
                                </div>
                            </div>
                            <div class="row" style="margin: 1%" v-show="registroPerfil.planos=='SI'">
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="">Subir Archivos</label>
                                    <input class="form-control" type="file" id="fileperfiles" name="files[]"
                                        multiple>
                                </div>
                            </div>

                            <div class="vstack gap-2  mt-3" v-show="perfiles_adjuntos.length > 0 ">
                                <div class="border rounded border-dashed p-2" v-for="role in perfiles_adjuntos">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill"
                                                        v-if="role.extension === 'pdf' || item.extension === 'PDF'"
                                                        style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'"
                                                        style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill"
                                                        v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' "
                                                        style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-image-2-fill"
                                                        v-else-if="role.extension === 'png' || role.extension === 'jpg'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line"
                                                        v-else-if="role.extension === 'zip' || role.extension === 'rar'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill"
                                                        v-else-if="role.extension === 'ppt' || role.extension === 'pptx'"
                                                        style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'"
                                                        style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'"
                                                        style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line"
                                                        v-else-if="item.extension === 'dwg'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="#"
                                                    @click="MostrarArchivoContrato(role.url,role.extension)"
                                                    class="text-body text-truncate d-block">@{{ role.nombre }}</a></h5>
                                            <div><span v-if="role.tamanomb!=null"> @{{ role.tamanomb }}MB </span> <span
                                                    v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown"
                                                    style="cursor: pointer; margin-right: 20px">
                                                    <a class="shadow-none" data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item"
                                                                @click="MostrarArchivoContrato(role.url,role.extension)">
                                                                <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                            </a>
                                                        </li>
                                                        <li><a class="dropdown-item" :href='role.url'
                                                                target="_blank" rel="noopener noreferrer"><i
                                                                    class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar</a>
                                                        </li>
                                                        <li class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item" v-show="accionMostrarPerfiles==true"
                                                                @click="eliminarArchivoModuloRadicado(role.id, 'perfiles')">
                                                                <i
                                                                    class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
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
                            <button class="btn btn-sm btn-success" @click="ActualizarPerfilRadicado()"
                                v-if="botonMostrarPerfil=='Mostrar'">Actualizar</button>
                            <button class="btn btn-sm btn-success" @click="CrearPerfilRadicado()"
                                v-else-if="botonMostrarPerfil=='Nuevo'">Guardar</button>
                            <span v-else></span>
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="ModalVidrios" tabindex="-1" aria-labelledby="ModalVidriosLabel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="ModalVidriosLabel">Vidrios</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="card-body">

                            <div class="row mt-3" style="margin: 1%">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-3">
                                    <label class="form-label" for="">Referencia</label>
                                    <select class="form-control accion accionvidrio" name="" id="sel_ref_vidrio">
                                        <option value="0">Seleccione...</option>
                                        <option :value="item.vidrio" v-for="item in vidriosSAP"> @{{ item.vidrio }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3" style="margin: 1%">
                                {{-- <div class="col-md-12 mb-3">
                                <label class="form-label" for="">Referencia</label>
                                <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.referencia">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="">Tratamiento</label>
                                <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.tratamiento">
                            </div> --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="">Cantidad</label>
                                    <input type="text" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.cantidad" placeholder="Ingrese cantidad">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="">Ancho <span
                                            class="text-muted">(mm)</span></label>
                                    <input type="text" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.ancho" placeholder="Ingrese ancho">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="">Alto <span
                                            class="text-muted">(mm)</span></label>
                                    <input type="text" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.alto" placeholder="Ingrese alto">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label" for="">Tipo Bordes</label>
                                    <input type="text" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.tipoBordes">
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
                                    <textarea name="" id="" rows="2" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.descripcion" placeholder="Ingrese descripción"></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="">Observaciones</label>
                                    <textarea name="" id="" rows="2" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.observaciones" placeholder="Ingrese observación"></textarea>
                                </div>

                                <div class="row" style="margin: 1%" v-show="registroVidrio.planos=='SI'">
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="">Subir Archivos</label>
                                        <input class="form-control" type="file" id="filevidrios" name="files[]"
                                            multiple>
                                    </div>
                                </div>

                                <div class="vstack gap-2  mt-3" v-show="vidrios_adjuntos.length > 0 ">
                                    <div class="border rounded border-dashed p-2" v-for="role in vidrios_adjuntos">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar-sm">
                                                    <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                        <i class="ri-file-pdf-fill"
                                                            v-if="role.extension === 'pdf' || item.extension === 'PDF'"
                                                            style="color: red;"></i>
                                                        <i class="ri-video-line" v-else-if="role.extension === 'mp4'"
                                                            style="color: yellow;"></i>
                                                        <i class="ri-file-excel-fill"
                                                            v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' "
                                                            style="color: green;"></i>
                                                        <i class="ri-folder-fill" v-else-if="role.extension === 'docx'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-image-2-fill"
                                                            v-else-if="role.extension === 'png' || role.extension === 'jpg'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-folder-zip-line"
                                                            v-else-if="role.extension === 'zip' || role.extension === 'rar'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-file-ppt-fill"
                                                            v-else-if="role.extension === 'ppt' || role.extension === 'pptx'"
                                                            style="color: orange;"></i>
                                                        <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-file-excel-fill"
                                                            v-else-if="role.extension === 'xlsx'"
                                                            style="color: green;"></i>
                                                        <i class="ri-file-text-fill"
                                                            v-else-if="role.extension === 'txt'"></i>
                                                        <i class="ri-file-download-line"
                                                            v-else-if="item.extension === 'dwg'"></i>
                                                        <i class="ri-file-unknown-fill" v-else></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h5 class="fs-13 mb-1"><a href="#"
                                                        @click="MostrarArchivoContrato(role.url,role.extension)"
                                                        class="text-body text-truncate d-block">@{{ role.nombre }}</a>
                                                </h5>
                                                <div><span v-if="role.tamanomb!=null"> @{{ role.tamanomb }}MB </span>
                                                    <span v-else>1MB</span>
                                                </div>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <div class="d-flex gap-1">
                                                    <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown"
                                                        style="cursor: pointer; margin-right: 20px">
                                                        <a class="shadow-none" data-bs-toggle="dropdown"
                                                            aria-expanded="false">
                                                            <i class="ri-more-fill"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    @click="MostrarArchivoContrato(role.url,role.extension)">
                                                                    <i
                                                                        class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" :href='role.url'
                                                                    target="_blank" rel="noopener noreferrer">
                                                                    <i
                                                                        class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar
                                                                </a>
                                                            </li>
                                                            <li class="dropdown-divider"></li>
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    v-show="accionMostrarVidrios==true"
                                                                    @click="eliminarArchivoModuloRadicado(role.id, 'vidrios')">
                                                                    <i
                                                                        class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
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
                            <button class="btn btn-sm btn-success" @click="ActualizarVidriosPaneleRadicado()"
                                v-if="botonMostrarVidrio=='Mostrar'">Actualizar</button>
                            <button class="btn btn-sm btn-success" @click="CrearVidriosPaneleRadicado()"
                                v-if="botonMostrarVidrio=='Nuevo'">Guardar</button>
                            <span v-else></span>
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="ModalPaneles" tabindex="-1" aria-labelledby="ModalPanelesLabel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="ModalVidriosLabel">Paneles</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3" style="margin: 1%">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label" for="">Referencia</label>
                                    {{-- <input type="text" class="form-control accion accionvidrio" v-model="registroVidrio.referencia"> --}}
                                    <select class="form-control accion accionvidrio" name=""
                                        id="sel_ref_vidrio_panel" v-model="registroVidrio.referencia">
                                        <option value="0">Seleccione...</option>
                                        <option :value="item.descripcion" v-for="item in referencia_paneles_DB">
                                            @{{ item.codigo }} - @{{ item.descripcion }}</option>
                                    </select>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label" for="">Tratamiento</label>
                                    <input type="text" class="form-control accion accionvidrio "
                                        v-model="registroVidrio.tratamiento" disabled>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="">Cantidad</label>
                                    <input type="text" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.cantidad" placeholder="Ingrese cantidad">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="">Ancho <span
                                            class="text-muted">(mm)</span></label>
                                    <input type="text" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.ancho" placeholder="Ingrese ancho">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="">Alto <span
                                            class="text-muted">(mm)</span></label>
                                    <input type="text" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.alto" placeholder="Ingrese alto">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label" for="">Tipo Bordes</label>
                                    <input type="text" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.tipoBordes">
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
                                    <textarea name="" id="" rows="2" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.descripcion" placeholder="Ingrese descripción"></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="">Observaciones</label>
                                    <textarea name="" id="" rows="2" class="form-control accion accionvidrio"
                                        v-model="registroVidrio.observaciones" placeholder="Ingrese observación"></textarea>
                                </div>

                                <div class="row" style="margin: 1%" v-show="registroVidrio.planos=='SI'">
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="">Subir Archivos</label>
                                        <input class="form-control" type="file" id="filepaneles" name="files[]"
                                            multiple>
                                    </div>
                                </div>

                                <div class="vstack gap-2  mt-3" v-show="paneles_adjuntos.length > 0 ">
                                    <div class="border rounded border-dashed p-2" v-for="role in paneles_adjuntos">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar-sm">
                                                    <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                        <i class="ri-file-pdf-fill"
                                                            v-if="role.extension === 'pdf' || item.extension === 'PDF'"
                                                            style="color: red;"></i>
                                                        <i class="ri-video-line" v-else-if="role.extension === 'mp4'"
                                                            style="color: yellow;"></i>
                                                        <i class="ri-file-excel-fill"
                                                            v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' "
                                                            style="color: green;"></i>
                                                        <i class="ri-folder-fill" v-else-if="role.extension === 'docx'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-image-2-fill"
                                                            v-else-if="role.extension === 'png' || role.extension === 'jpg'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-folder-zip-line"
                                                            v-else-if="role.extension === 'zip' || role.extension === 'rar'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-file-ppt-fill"
                                                            v-else-if="role.extension === 'ppt' || role.extension === 'pptx'"
                                                            style="color: orange;"></i>
                                                        <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-file-excel-fill"
                                                            v-else-if="role.extension === 'xlsx'"
                                                            style="color: green;"></i>
                                                        <i class="ri-file-text-fill"
                                                            v-else-if="role.extension === 'txt'"></i>
                                                        <i class="ri-file-download-line"
                                                            v-else-if="item.extension === 'dwg'"></i>
                                                        <i class="ri-file-unknown-fill" v-else></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h5 class="fs-13 mb-1"><a href="#"
                                                        @click="MostrarArchivoContrato(role.url,role.extension)"
                                                        class="text-body text-truncate d-block">@{{ role.nombre }}</a>
                                                </h5>
                                                <div><span v-if="role.tamanomb!=null"> @{{ role.tamanomb }}MB </span>
                                                    <span v-else>1MB</span>
                                                </div>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <div class="d-flex gap-1">
                                                    <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown"
                                                        style="cursor: pointer; margin-right: 20px">
                                                        <a class="shadow-none" data-bs-toggle="dropdown"
                                                            aria-expanded="false">
                                                            <i class="ri-more-fill"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    @click="MostrarArchivoContrato(role.url,role.extension)">
                                                                    <i
                                                                        class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                                </a>
                                                            </li>
                                                            <li><a class="dropdown-item" :href='role.url'
                                                                    target="_blank" rel="noopener noreferrer"><i
                                                                        class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar</a>
                                                            </li>
                                                            <li class="dropdown-divider"></li>
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    v-show="accionMostrarPaneles==true"
                                                                    @click="eliminarArchivoModuloRadicado(role.id, 'paneles')">
                                                                    <i
                                                                        class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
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
                            <button class="btn btn-sm btn-success" @click="ActualizarVidriosPaneleRadicado()"
                                v-if="botonMostrarVidrio=='Mostrar'">Actualizar</button>
                            <button class="btn btn-sm btn-success" @click="CrearVidriosPaneleRadicado()"
                                v-if="botonMostrarVidrio=='Nuevo'">Guardar</button>
                            <span v-else></span>
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal_items" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
                tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-xl">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="exampleModalgridLabel">Items Cotización</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-check form-check-secondary mb-3" v-if="itemsContratos.length > 1">
                                <input class="form-check-input" type="checkbox" id="check_sel_todo"
                                    @change="ejecutarElegirItemContratoEnTodos()">
                                <label class="form-check-label text-muted" for="check_sel_todo">
                                    Seleccionar todo
                                </label>
                            </div>
                            <div class="team-list list-view-filter">
                                <card-items-contratos v-for="post in itemsContratos" v-bind:key = "post.id"
                                    v-bind:ref="`card-${post.id}`" v-bind:item=post v-bind:idui="post.id">
                                </card-items-contratos>
                            </div>
                        </div>
                        <div class="modal-footer">
                            {{-- <button class="btn btn-sm btn-success" @click="ActualizarObra()" v-if="botonMostrarObra=='Mostrar'">Actualizar</button> --}}
                            <button class="btn btn-sm btn-success" @click="GuardarSeleccionarItemsContratos()">Guardar
                            </button>
                            {{-- <button class="btn btn-sm btn-success" @click="ejecutarElegirItemContratoEnTodos()" >Sel </button> --}}
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal_items_seleccionar" tabindex="-1" data-bs-backdrop="static"
                data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-fullscreen">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="exampleModalgridLabel">Items Cotización</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="team-list list-view-filter">
                                        <div class="scrollable-card-content">
                                            <card-items-contratos v-for="post in itemsContratos" v-bind:key = "post.id"
                                                v-bind:ref="`card-${post.id}`" v-bind:item=post v-bind:idui="post.id">
                                            </card-items-contratos>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="team-list list-view-filter">
                                        <div class="scrollable-card-content">
                                            <card-items-contratos v-for="post in itemsContratos" v-bind:key = "post.id"
                                                v-bind:ref="`card-${post.id}`" v-bind:item=post v-bind:idui="post.id">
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
                            <button class="btn btn-sm btn-success" @click="GuardarSeleccionarItemsContratos()">Guardar
                            </button>
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal_cargar_cotizacion" tabindex="-1"
                aria-labelledby="modal_cargar_cotizacionLabel">
                <div class="modal-dialog modal-dialog-scrollable modal-fullscreen">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="ModalVidriosLabel">Nueva Cotización</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="card-body p-3" id="file_cotizacion">
                            <div class="form-check form-check-secondary mb-3" style="margin-left: 15px">
                                <input class="form-check-input" type="checkbox" id="check_sel_todo"
                                    @change="ejecutarElegirItemContratoEnTodos()">
                                <label class="form-check-label text-muted" for="check_sel_todo">
                                    Seleccionar todo
                                </label>
                            </div>
                            <div style="display:">
                                <p class="text-muted mb-2">
                                    Adjunte el excel de la cotización
                                </p>
                                <div class="input-group mb-4">
                                    <input type="file" class="form-control" id="file_imagen_importacion_creacion"
                                        aria-describedby="inputGroupFileAddon04" aria-label="Upload"
                                        accept=".xlsx, .xls">
                                    <button class="btn btn-outline-success shadow-none" type="button"
                                        id="inputGroupFileAddon04">Subir</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6 scrollable-col">
                                    <div class="team-list list-view-filter">
                                        <div class="scrollable-card-content">
                                            <card-items-contratos v-for="post in itemsContratos" v-bind:key = "post.id"
                                                v-bind:ref="`card-${post.id}`" v-bind:item=post v-bind:idui="post.id">
                                            </card-items-contratos>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="centered-text">
                                        Seleccione Item a cambiar
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-sm btn-success" @click="ActualizarVidriosPaneleRadicado()"
                                v-if="botonMostrarVidrio=='Mostrar'">Actualizar</button>
                            <button class="btn btn-sm btn-success" @click="CrearVidriosPaneleRadicado()"
                                v-if="botonMostrarVidrio=='Nuevo'">Guardar</button>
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
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col--md-12">
                                        <div>
                                            <label for="" class="form-label">Descripción</label>
                                            <textarea name="" id="" cols="30" rows="10" class="form-control"
                                                v-model="registroSeguimiento.descripcion" style="height: auto"></textarea>
                                        </div>
                                    </div>
                                </div><!--end row-->
                            </form>
                        </div>
                        <div class="modal-footer border-top-dashed" style="text-align: right">
                            <button class="btn btn-sm btn-success" @click="GuardarSeguimientoRadicado()"><i
                                    class="fas fa-save"></i>&nbsp;Guardar</button>
                            <button class="btn btn-sm btn-success" @click="ActualizarSeguimientoContrato()"
                                v-if="botonMostrarSeguimiento=='Mostrar'"><i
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
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <div>
                                            <label for="sel_tipo_seguimiento" class="form-label">Tipo Seguimiento</label>
                                            {{-- <input type="text" class="form-control" id="firstName" placeholder="Enter firstname"> --}}
                                            <select id="sel_tipo_seguimiento" class=" select2Seguimiento select2"
                                                style="width: 100%;">
                                                <option value="0">Seleccione...</option>
                                                <option value="1">Comentario</option>
                                                <option value="2">Compromiso</option>
                                            </select>
                                        </div>
                                    </div><!--end col-->
                                    <div class="col-md-12" id="sel_responsable" style="display: none">
                                        <div>
                                            <label for="sel_responsable_seguimiento"
                                                class="form-label">Responsable</label>
                                            <select id="sel_responsable_seguimiento" class="select2Seguimiento select2"
                                                style="width: 100%;">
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
                                            <textarea name="" id="" cols="30" rows="10" class="form-control"
                                                v-model="registroSeguimiento.descripcion" style="height: auto"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="" class="form-label">Archivo (opcional)</label>
                                        <input type="file" id="file_imagen_seguimiento" class="dropify form-control"
                                            accept=".pdf, image/*, .doc, .docx, .xls, .xlsx" data-default-file="" />
                                    </div>
                                </div><!--end row-->
                            </form>
                        </div>
                        <div class="modal-footer border-top-dashed" style="text-align: right">
                            <button class="btn btn-sm btn-success" @click="GuardarSeguimientoRadicado()"><i
                                    class="fas fa-save"></i>&nbsp;Guardar</button>
                            <button class="btn btn-sm btn-success" @click="ActualizarSeguimientoContrato()"
                                v-if="botonMostrarSeguimiento=='Mostrar'"><i
                                    class="fas fa-save"></i>&nbsp;Actualizar</button>
                            <button type="button" class="btn btn-sm btn-light"
                                data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal gestión alamacenes --}}
            <div class="modal fade" id="modal_almacenes" tabindex="-1" aria-labelledby="exampleModalgridLabel">
                <div class="modal-dialog ">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="exampleModalgridLabel">Almacenes</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="javascript:void(0);">
                                <div class="row">
                                    <div class="col-md-12">
                                        <p class="text-muted">Seleccione el responsable para cada almacén.</p>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div>
                                            <label for="sel_almacen_accesorios" class="form-label">Accesorios</label>
                                            <select id="sel_almacen_accesorios" class="select2 select2-almacen"
                                                style="width: 100%;">
                                                <option value="0">Seleccione...</option>
                                                <option :value="item.id" v-for="item in usuariosAlmacen">
                                                    @{{ item.name }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div>
                                            <label for="sel_almacen_perfiles" class="form-label">Perfiles</label>
                                            <select id="sel_almacen_perfiles" class="select2 select2-almacen"
                                                style="width: 100%;">
                                                <option value="0">Seleccione...</option>
                                                <option :value="item.id" v-for="item in usuariosAlmacen">
                                                    @{{ item.name }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div>
                                            <label for="sel_almacen_vidrios" class="form-label">Vidrios</label>
                                            <select id="sel_almacen_vidrios" class="select2 select2-almacen"
                                                style="width: 100%;">
                                                <option value="0">Seleccione...</option>
                                                <option :value="item.id" v-for="item in usuariosAlmacen">
                                                    @{{ item.name }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div>
                                            <label for="sel_almacen_paneles" class="form-label">Paneles</label>
                                            <select id="sel_almacen_paneles" class="select2 select2-almacen"
                                                style="width: 100%;">
                                                <option value="0">Seleccione...</option>
                                                <option :value="item.id" v-for="item in usuariosAlmacen">
                                                    @{{ item.name }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer border-top-dashed" style="text-align: right">
                            <button id="btn-editar-almacen" class="btn btn-sm btn-warning"
                                @click="EditarModalAlmacenes()">
                                <i class="fas fa-save"></i>&nbsp;Editar
                            </button>
                            <button id="btn-guardar-almacen" class="btn btn-sm btn-success"
                                @click="ActualizarUsuariosAlmacen()">
                                <i class="fas fa-save"></i>&nbsp;Guardar
                            </button>
                            <button type="button" class="btn btn-sm btn-light"
                                data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal_ok_almacen" tabindex="-1" aria-labelledby="ModalOlAlmacenLabel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <h5 class="modal-title" id="ModalOkAlmacenLabel">Ok Almacén</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="card-body">
                            <div class="row mt-3 mb-3" style="margin: 1%">
                                <div class="row">
                                    <div class="col-md-12">
                                        <p class="text-muted">Cargue aquí las órdenes generardas en el almacén.</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="">Subir Archivos</label>
                                        <input class="form-control" type="file" id="file_ordenes" name="files[]"
                                            multiple>
                                    </div>
                                </div>
                                <div class="vstack gap-2 mt-3" v-show="vidrios_adjuntos.length > 0 ">
                                    <div class="border rounded border-dashed p-2" v-for="role in vidrios_adjuntos">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="avatar-sm">
                                                    <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                        <i class="ri-file-pdf-fill"
                                                            v-if="role.extension === 'pdf' || item.extension === 'PDF'"
                                                            style="color: red;"></i>
                                                        <i class="ri-video-line" v-else-if="role.extension === 'mp4'"
                                                            style="color: yellow;"></i>
                                                        <i class="ri-file-excel-fill"
                                                            v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' "
                                                            style="color: green;"></i>
                                                        <i class="ri-folder-fill" v-else-if="role.extension === 'docx'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-image-2-fill"
                                                            v-else-if="role.extension === 'png' || role.extension === 'jpg'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-folder-zip-line"
                                                            v-else-if="role.extension === 'zip' || role.extension === 'rar'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-file-ppt-fill"
                                                            v-else-if="role.extension === 'ppt' || role.extension === 'pptx'"
                                                            style="color: orange;"></i>
                                                        <i class="ri-file-word-fill"
                                                            v-else-if="role.extension === 'doc'"
                                                            style="color: blue;"></i>
                                                        <i class="ri-file-excel-fill"
                                                            v-else-if="role.extension === 'xlsx'"
                                                            style="color: green;"></i>
                                                        <i class="ri-file-text-fill"
                                                            v-else-if="role.extension === 'txt'"></i>
                                                        <i class="ri-file-download-line"
                                                            v-else-if="item.extension === 'dwg'"></i>
                                                        <i class="ri-file-unknown-fill" v-else></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h5 class="fs-13 mb-1"><a href="#"
                                                        @click="MostrarArchivoContrato(role.url,role.extension)"
                                                        class="text-body text-truncate d-block">@{{ role.nombre }}</a>
                                                </h5>
                                                <div><span v-if="role.tamanomb!=null"> @{{ role.tamanomb }}MB </span>
                                                    <span v-else>1MB</span>
                                                </div>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <div class="d-flex gap-1">
                                                    <div class=" btn btn-sm btn-icon text-muted  fs-18 dropdown"
                                                        style="cursor: pointer; margin-right: 20px">
                                                        <a class="shadow-none" data-bs-toggle="dropdown"
                                                            aria-expanded="false">
                                                            <i class="ri-more-fill"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    @click="MostrarArchivoContrato(role.url,role.extension)">
                                                                    <i
                                                                        class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" :href='role.url'
                                                                    target="_blank" rel="noopener noreferrer">
                                                                    <i
                                                                        class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar
                                                                </a>
                                                            </li>
                                                            <li class="dropdown-divider"></li>
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    v-show="accionMostrarVidrios==true"
                                                                    @click="eliminarArchivoModuloRadicado(role.id, 'vidrios')">
                                                                    <i
                                                                        class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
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
                            {{-- <button class="btn btn-sm btn-success" @click="ActualizarVidriosPaneleRadicado()" v-if="botonMostrarVidrio=='Mostrar'">Actualizar</button> --}}
                            <button class="btn btn-sm btn-success" @click="GenerarOkAlmacen()">Finalizar</button>
                            {{-- <span v-else></span> --}}
                            <button type="button" class="btn btn-sm btn-light"
                                data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row" v-if="botonMostrar=='Nuevo' || botonMostrar=='Mostrar' || botonMostrar=='Ver'"
                id="barraSuperior" style="z-index: 1000; position: fixed; width: 100%; margin-bottom: 60px">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center">
                        <button class="btn btn-sm mt-1" id="txt_btn_volver_contrato" @click="volverMain()">
                            <i class=" bx bx-chevron-left" style="font-size: 20px; padding: 0%;"></i>
                        </button>
                        <h4 class="mb-sm-0" v-if="botonMostrar=='Nuevo'">Crear Radicado</h4>
                        <h4 class="mb-sm-0" v-if="botonMostrar!='Nuevo'">Radicado</h4>
                        <button class="btn btn-sm btn-success" @click="CrearRadicado()" v-if="botonMostrar=='Nuevo'"
                            style="margin-left: auto; margin-right: 120px">
                            <i class="fas fa-save"></i>&nbsp;Guardar
                        </button>
                        <button class="btn btn-sm btn-success" @click="Actualizar()"
                            v-else-if="botonMostrar=='Mostrar'" style="margin-left: auto; margin-right: 120px">
                            <i class="fas fa-save"></i>&nbsp;Actualizar
                        </button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="card" id="div_main">
                    <div class="card-header border-bottom-dashed">
                        <div class="d-flex align-items-center">
                            <h3 class="card-title mb-0 flex-grow-1" id="titulo_rad">Radicación</h3>
                            <div class="flex-shrink-0">
                                <div class="dropdown card-header-dropdown">
                                    <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <span class="text-muted"><i
                                                class="ri-settings-4-line align-middle me-1 fs-15"></i>Acciones</span>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end" style="">
                                        <a class="dropdown-item" href="#" v-show="TipoUser!='almacen'"
                                            @click="AbrirModalAlmacenes()">Almacenes</a>
                                        <a class="dropdown-item" href="#!"
                                            v-show="TipoUser=='compras' || TipoUser == 'admin'"
                                            @click="MostrarReporteSemanal()">Reporte Obras</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Filtros para ajustar --}}
                    <div class="card-body border-bottom-dashed border-bottom px-1 pb-0" id="filtros-compras">
                        <div class="row g-2">
                            <div class="col-lg-2 col-md-6 mb-3">
                                <label class="form-label">Buscar</label>
                                <div class="search-box">
                                    <input type="text" id="txt_busqueda_datatable" @keyup="busquedaTable()"
                                        placeholder="Buscar" class="form-control search">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3">
                                <label class="form-label">Fecha</label>
                                <div class="input-group">
                                    <span id="basic-addon1" class="input-group-text"><i
                                            class="ri-calendar-2-line"></i></span>
                                    <input id="txt_rango_fechas" type="text" data-provider="flatpickr"
                                        data-date-format="d M, Y" data-range-date="true"
                                        placeholder="Seleccione fecha" aria-describedby="basic-addon1"
                                        readonly="readonly" class="form-control flatpickr-input">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 mb-3">
                                <label class="form-label">Tipo</label>
                                <select id="sel_tipo_filtro" class="form-control select2Filtro">
                                    <option value="todos">Todos</option>
                                    {{-- <option value="todos">Todos</option> --}}
                                    <option value="1">Fabricación</option>
                                    <option value="2">Requisición</option>
                                    <option value="3">Reposición</option>
                                    <option value="4">Suministros</option>
                                    <option value="5">Mantenimiento</option>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-4 mb-3">
                                <label class="form-label">Formato</label>
                                <select id="sel_formato_filtro" class="form-control select2Filtro">
                                    <option value="todos">Todos</option>
                                    {{-- <option value="todos">Todos</option> --}}
                                    <option value="1">Accesorios</option>
                                    <option value="2">Perfiles</option>
                                    <option value="3">Vidrios</option>
                                    <option value="4">Paneles</option>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-4 mb-3">
                                <label class="form-label">Estado Formato</label>
                                <select id="sel_estado_formato_filtro" class="form-control select2Filtro"
                                    :disabled="idTipoFiltro == 'todos'">
                                    <option value="todos">Todos</option>
                                    {{-- <option value="todos">Todos</option> --}}
                                    <option value="1">Sin Definir</option>
                                    <option value="2">Pendiente</option>
                                    <option value="3">Terminado</option>
                                </select>
                            </div>
                            <div class="col-lg-1 col-md-2" style="text-align: right;">
                                <label class="form-label" style="margin-bottom: 1.3rem;"></label>
                                <button class="btn btn-success w-100" data-toggle="tooltip" data-bs-toggle="tooltip"
                                    data-bs-placement="top" aria-label="Filtrar" data-bs-original-title="Filtrar"
                                    @click="Listar()"><i class="fa-solid fa-filter"></i>&nbsp;Filtrar</button>
                            </div>
                            <div class="col-lg-1 col-md-2" style="text-align: right;">
                                <label class="form-label" style="margin-bottom: 1.3rem;"></label>
                                <button data-toggle="tooltip" data-bs-toggle="tooltip" data-bs-placement="top"
                                    aria-label="Limpiar" data-bs-original-title="Limpiar Filtros"
                                    class="btn btn-info w-100" @click="LimpiarFiltros()">
                                    <i class="fas fa-rotate"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div style="padding: 1%;">
                        <div v-if="cargandoLista == 0" hidden>
                            <div class="card d-flex justify-content-center align-items-center">
                                <lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop"
                                    colors="primary:#121331,secondary:#08a88a" style="width:80px;height:80px">
                                </lord-icon>
                                <h6 class="pb-2">Cargando Radicados</h6>
                            </div>
                        </div>
                        <div v-if="cargandoLista==1" id="lista_vacia" style="visibility: hidden; display: none"
                            hidden>
                            <div class="card d-flex justify-content-center align-items-center">
                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json"
                                    trigger="loop"colors="primary:#121331,secondary:#08a88a"
                                    style="width:80px;height:80px"></lord-icon>
                                <h6 class="pb-2">No se encontraron radicados</h6>
                            </div>
                        </div>
                        <div>
                            <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                                {{-- FILTROS AREA COMPRAS --}}
                                <li class="nav-item" role="presentation" @click="FiltrarPorEstadoCompras('todos')">
                                    <a style="cursor:pointer;" class="nav-link py-3 Returns" data-bs-toggle="tab" id="Returns"
                                        href="#returns" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-apps-2-line me-1 align-bottom"></i>Todos
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="FiltrarPorEstadoCompras(0)">
                                    <a style="cursor:pointer;" class="nav-link py-3 Returns" data-bs-toggle="tab" id="Returns"
                                        href="#returns" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-time-line me-1 align-bottom"></i>Pendiente
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="FiltrarPorEstadoCompras(2)">
                                    <a style="cursor:pointer;" class="nav-link py-3 Returns" data-bs-toggle="tab" id="Returns"
                                        href="#returns" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="ri-time-line me-1 align-bottom"></i>Almacén
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation" @click="FiltrarPorEstadoCompras(1)">
                                    <a style="cursor:pointer;" class="nav-link py-3 Returns" data-bs-toggle="tab" id="Returns"
                                        href="#returns" role="tab" aria-selected="false" tabindex="-1">
                                        <i class=" ri-checkbox-circle-line me-1 align-bottom"></i>Gestionado
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation"
                                    @click="FiltrarPorEstadoCompras('solicitudes')" v-show="TipoUser == 'admin'">
                                    <a style="cursor:pointer;" class="nav-link py-3" data-bs-toggle="tab" role="tab"
                                        aria-selected="false" tabindex="-1">
                                        <i class="ri-survey-line me-1 align-bottom"></i>Solicitudes
                                        <span
                                            class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                            v-text="radicacionesold.filter(item => item.conSolicitudes == 1).length"></span>
                                    </a>
                                </li>
                            </ul>
                            <div class="card">
                                <div class="table-responsive">
                                    <table class="table nowrap table-hover dataTable mb-0 table-sm table-striped"
                                        id="table_radicaciones" style="width: 100%" v-if="!tabSolicitud">
                                        <thead class="text-muted table-lightel">
                                            <tr>
                                                <th>id</th>
                                                <th>Código</th>
                                                <th>Fecha</th>
                                                <th>Tipo</th>
                                                <th>Contrato</th>
                                                <th v-show="!tabSolicitud" >Asesor / Medido por</th>
                                                <th v-show="!tabSolicitud" >Formatos</th>
                                                <th v-show="!tabSolicitud" >Valor</th>
                                                <th v-show="tabSolicitud" class="text-end" >Cant. Materiales</th>
                                                <th>Estado</th>
                                                <th class="all" v-show="!tabSolicitud"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="item in radicaciones" style="cursor: pointer"
                                                style="background-color: red">
                                                <td v-text="item.id"></td>
                                                <td class="text-uppercase text-info fw-semibold"
                                                    v-text="item.consecutivo" @click='Mostrar(item.id,"ver")'>RAD -
                                                    24367</td>
                                                <td class="text-uppercase" v-text="formatearFechas(item.fechaCrea)"
                                                    @click='Mostrar(item.id,"ver")'>15, Feb 2023</td>
                                                <td class="text-uppercase text-success" v-if="item.idTipo == 1"
                                                    @click='Mostrar(item.id,"ver")'>Fabricación</td>
                                                <td class="text-uppercase text-warning" v-if="item.idTipo == 2"
                                                    @click='Mostrar(item.id,"ver")'>Requisición</td>
                                                <td class="text-uppercase text-danger" v-if="item.idTipo == 3"
                                                    @click='Mostrar(item.id,"ver")'>Reposición</td>
                                                <td class="text-uppercase text-info" v-if="item.idTipo == 4"
                                                    @click='Mostrar(item.id,"ver")'>Suministros</td>
                                                <td class="text-uppercase text-info" v-if="item.idTipo == 5"
                                                    @click='Mostrar(item.id,"ver")'>Mantenimiento</td>
                                                <td class="text-uppercase text-truncate" style="max-width: 300px"
                                                    v-text="item.obra" @click='Mostrar(item.id,"ver")'>HOSPITAL MADERO
                                                    PRINCIPAL</td>
                                                <td v-show="!tabSolicitud" class="text-uppercase text-truncate" style="max-width: 200px"
                                                    @click='Mostrar(item.id,"ver")'>
                                                    <p class="fs-11 mb-0" v-text="item.nombreAsesor">Asesor</p>
                                                    <p class="fs-11 mb-0" v-text="item.nombreMedido">Medidor</p>
                                                </td>
                                                <td v-show="!tabSolicitud" class="text-uppercase">
                                                    <span class="badge border" title="Accesorios"
                                                        :class="{
                                                            'bg-warning': item.existeAccesorios == 1,
                                                            'bg-primary': item.existeAccesorios == 2,
                                                            'bg-success': item.existeAccesorios == 3,
                                                            'bg-info': item.existeAccesorios == 4,
                                                            'bg-light text-body': !item.existeAccesorios || item
                                                                .existeAccesorios == 0
                                                        }">A</span>
                                                    <span class="badge border" title="Perfiles"
                                                        :class="{
                                                            'bg-warning': item.existePerfiles == 1,
                                                            'bg-primary': item.existePerfiles == 2,
                                                            'bg-success': item.existePerfiles == 3,
                                                            'bg-info': item.existePerfiles == 4,
                                                            'bg-light text-body': !item.existePerfiles || item
                                                                .existePerfiles == 0
                                                        }">PE</span>
                                                    <span class="badge border" title="Vidrios"
                                                        :class="{
                                                            'bg-warning': item.existeVidrios == 1,
                                                            'bg-primary': item.existeVidrios == 2,
                                                            'bg-success': item.existeVidrios == 3,
                                                            'bg-info': item.existeVidrios == 4,
                                                            'bg-light text-body': !item.existeVidrios || item
                                                                .existeVidrios == 0
                                                        }">V</span>
                                                    <span class="badge border" title="Paneles"
                                                        :class="{
                                                            'bg-warning': item.existePaneles == 1,
                                                            'bg-primary': item.existePaneles == 2,
                                                            'bg-success': item.existePaneles == 3,
                                                            'bg-info': item.existePaneles == 4,
                                                            'bg-light text-body': !item.existePaneles || item
                                                                .existePaneles == 0
                                                        }">PA</span>
                                                </td>
                                                <td v-show="!tabSolicitud" class="align-middle" style="max-width: 200px"
                                                    @click='Mostrar(item.id,"ver")'>
                                                    <strong
                                                        class="d-flex justify-content-end">@{{ formatear_numeros(item.valorRadicado) }}</strong>
                                                </td>
                                                <td v-show="tabSolicitud" class="align-middle" style="max-width: 200px"
                                                    @click='Mostrar(item.id,"ver")'>
                                                    <strong
                                                        class="d-flex justify-content-end">@{{ 3 }}</strong>
                                                </td>
                                                <td  @click='Mostrar(item.id,"ver")'>
                                                    <span class="badge bg-soft-warning text-warning"
                                                        v-if="item.gestionCompras == 0 || tabSolicitud">PENDIENTE</span>
                                                    <span class="badge bg-soft-success text-success"
                                                        v-if="item.gestionCompras == 1 && !tabSolicitud">GESTIONADO</span>
                                                    <span class="badge bg-soft-primary text-primary"
                                                        v-if="item.gestionCompras == 2 && !tabSolicitud">ALMACÉN</span>
                                                </td>
                                                <td v-show="!tabSolicitud" data-column-id="action">
                                                    <span>
                                                        <div class="dropdown">
                                                            <a class="dropdown" type="button"
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="ri-more-2-line fs-16"></i>
                                                            </a>
                                                            <ul class="dropdown-menu dropdown-menu-end" style="">
                                                                <li
                                                                    v-if="item.estado == '0' || TipoUser == 'admin' || TipoUser == 'asistentecomercial'">
                                                                    <a class="dropdown-item edit-list"
                                                                        @click='Mostrar(item.id,"editar")'
                                                                        style="cursor: pointer">
                                                                        <i
                                                                            class="ri-pencil-fill align-bottom me-2 text-muted"></i>
                                                                        Editar
                                                                    </a>
                                                                </li>
                                                                <li
                                                                    v-if="item.estado == '0' && TipoUser == 'asistentecomercial'">
                                                                    <a class="dropdown-item"
                                                                        @click='GenerarOkComercial(item.id)'
                                                                        style="cursor: pointer">
                                                                        <i
                                                                            class="ri-check-line align-bottom me-2 text-muted"></i>
                                                                        Ok Comercial
                                                                    </a>
                                                                </li>
                                                                <li v-if="item.estado == '5'">
                                                                    <a class="dropdown-item"
                                                                        @click='GenerarOkTecnico(item.id)'
                                                                        style="cursor: pointer">
                                                                        <i
                                                                            class="ri-check-line align-bottom me-2 text-muted"></i>
                                                                        Ok Técnico
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table nowrap table-hover dataTable mb-0 table-sm table-striped"
                                        id="table_solicitudes" style="width: 100%" v-show="tabSolicitud">
                                        <thead class="text-muted table-lightel">
                                            <tr>
                                                <th>
                                                    <div class="form-check">
                                                        <input type="checkbox" id="Checkbox" class="form-check-input fs-17">
                                                    </div>
                                                </th>
                                                <th>Const.</th>
                                                <th>Fecha</th>
                                                <th>Radicado</th>
                                                <th>Obra</th>
                                                <th>Solicitante</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr  @click="Mostrar(11003,'ver','001')" style="cursor:pointer;">
                                                <td>
                                                    <div class="form-check">
                                                        <input type="checkbox" id="Checkbox" class="form-check-input fs-17">
                                                    </div>
                                                </td>
                                                <td><h5 class="fs-13 text-truncate text-info">001</h5></td>
                                                <td>29 SEP 2025</td>
                                                <td><h5 class="fs-13 text-truncate text-info">1020042011</h5></td>
                                                <td class="text-uppercase">Hennabitat</td>
                                                <td class="text-uppercase">MANUEL OSPINO</td>
                                                <td><span class="badge bg-soft-warning text-warning">En Proceso</span></td>
                                            </tr>
                                            <tr @click="Mostrar(10908,'ver','002')" style="cursor:pointer;">
                                                <td>
                                                    <div class="form-check">
                                                        <input type="checkbox" id="Checkbox" class="form-check-input fs-17">
                                                    </div>
                                                </td>
                                                <td><h5 class="fs-13 text-truncate text-info">002</h5></td>
                                                <td>30 SEP 2025</td>
                                                <td><h5 class="fs-13 text-truncate text-info">1020074005</h5></td>
                                                <td class="text-uppercase">AMICI</td>
                                                <td class="text-uppercase">ADRIANO ANAYA</td>
                                                <td><span class="badge bg-soft-info text-info">Creado</span></td>
                                            </tr>
                                            <tr @click="Mostrar(11003,'ver','003')" style="cursor:pointer;">
                                                <td>
                                                    <div class="form-check">
                                                        <input type="checkbox" id="Checkbox" class="form-check-input fs-17">
                                                    </div>
                                                </td>
                                                <td><h5 class="fs-13 text-truncate text-info">003</h5></td>
                                                <td>30 SEP 2025</td>
                                                <td><h5 class="fs-13 text-truncate text-info">1020042011</h5></td>
                                                <td class="text-uppercase">Hennabitat</td>
                                                <td class="text-uppercase">ADRIANO ANAYA</td>
                                                <td><span class="badge bg-soft-info text-info">Creado</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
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
                                                                <h4 class="fw-bold" style="cursor: pointer"> <i
                                                                        class="bx bx-left-arrow-alt"
                                                                        style="font-size: 20px;"></i>&nbsp;RADICADO
                                                                    @{{ registroRadicadoData.codigoRadicado }}<span></span></h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="hstack gap-3 flex-wrap">
                                                        <div>
                                                            <i class="ri-building-line align-bottom me-1"></i>
                                                            <span>@{{ registroRadicadoData.obra }}</span>
                                                        </div>
                                                        <div class="hstack gap-3 flex-wrap">
                                                            <div class="vr"></div>
                                                            <div> <span class="fw-medium"> Fecha de Creación :
                                                                </span>@{{ registroRadicadoData.fechaRadicacion }}</div>
                                                            <div class="vr"></div>
                                                            <div> <span class="fw-medium">Asesor :
                                                                </span>@{{ registroRadicadoData.asesor }}</div>
                                                            <div class="vr"></div>
                                                        </div>
                                                        <span class="badge bg-warning"
                                                            v-if="registroRadicadoData.gestionCompras == 0">PENDIENTE</span>
                                                        <span class="badge bg-success"
                                                            v-if="registroRadicadoData.gestionCompras == 1">GESTIONADO</span>
                                                        <span class="badge bg-primary"
                                                            v-if="registroRadicadoData.gestionCompras == 2">ALMACÉN</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link fw-semibold active show" id="txt_a_detalle"
                                                data-bs-toggle="tab" href="#project-overview" role="tab"
                                                aria-selected="true">
                                                Detalles
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link fw-semibold" id="txt_a_seguimientos"
                                                data-bs-toggle="tab" href="#project-activities" role="tab"
                                                aria-selected="false" tabindex="-1">
                                                Seguimientos
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link fw-semibold" id="txt_a_adjuntos" data-bs-toggle="tab"
                                                href="#project-documents" role="tab" aria-selected="false"
                                                tabindex="-1" @click="ListarArchivosContrato(1)">
                                                Adjuntos
                                            </a>
                                        </li>
                                        <li class="nav-item" v-show="TipoUser == 'admin'"
                                            @click="ListarMaterialesSolicitados()">
                                            <a class="nav-link fw-semibold" id="txt_a_solicitudes"
                                                data-bs-toggle="tab" href="#project-solicitudes" role="tab"
                                                aria-selected="false" tabindex="-1">
                                                Materiales
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="tab-content">
                                <div class="tab-pane fade active show" id="project-overview" role="tabpanel">
                                    <div class="row">
                                        <div class="col-9">
                                            <div class="card">
                                                <div class="card-header">
                                                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4"
                                                        style="float: left">
                                                        <h4 class="card-title mb-0 flex-grow-1">Detalles</h4>
                                                    </div>
                                                    <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8"
                                                        style="float: left;text-align:right;">
                                                        <button id="btn_ok_comercial" class="btn btn-sm btn-soft-info"
                                                            @click='GenerarOkComercial(registroRadicado.id)'
                                                            v-if="registroRadicadoData.estado == '0' && (TipoUser == 'admin' || TipoUser == 'asistentecomercial')">
                                                            <i class="ri-check-line align-bottom me-2"></i>&nbsp;Ok
                                                            Comercial
                                                        </button>
                                                        <button id="btn_ok_tecnico" class="btn btn-sm btn-soft-info"
                                                            @click='GenerarOkTecnico(registroRadicado.id)'
                                                            v-if="registroRadicadoData.estado == '5'">
                                                            <i class="ri-check-line align-bottom me-2"></i>&nbsp;Ok
                                                            Técnico
                                                        </button>

                                                        <button id="btn_ok_tecnico" class="btn btn-sm btn-soft-info"
                                                            @click='GenerarOkCompras(registroRadicado.id)'
                                                            v-if="TipoUser == 'compras' && (registroRadicadoData.idTipo == 1 || registroRadicadoData.idTipo == 4)">
                                                            <i class="ri-check-line align-bottom me-2"></i>&nbsp;Ok
                                                            Compras
                                                        </button>

                                                        <a class="text-reset dropdown-btn" href="#"
                                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            <span class="text-muted">
                                                                <i class="mdi mdi-dots-vertical align-middle fs-20"></i>
                                                            </span>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end" style="">
                                                            <a class="dropdown-item"
                                                                @click='AnularRadicado(registroRadicado.id)'
                                                                v-if="registroRadicadoData.estado != '6' && (TipoUser == 'asistentecomercial' || TipoUser == 'admin')"
                                                                href="#">
                                                                <i
                                                                    class="ri-close-circle-line align-middle"></i>&nbsp;Anular
                                                            </a>
                                                            <a class="dropdown-item"
                                                                @click='Mostrar(registroRadicado.id,"editar")'
                                                                href="#"
                                                                v-if="registroRadicadoData.estado == 0 || TipoUser == 'admin' || TipoUser == 'asistentecomercial' ">
                                                                <i class="ri-pencil-line align-middle"></i>&nbsp;Editar
                                                            </a>

                                                            {{-- <a class="dropdown-item" @click='GenerarOkCompras(registroRadicado.id)' style="cursor: pointer">
                                                            <i class="ri-check-line align-bottom me-2"></i>&nbsp;Ok compras
                                                        </a> --}}

                                                            {{-- <a class="dropdown-item" @click='EnviarRadicadoAlmacen(registroRadicado.id)' style="cursor: pointer" v-show="(TipoUser == 'comprasAccesoriosPerfiles' && (registroRadicado.existeAccesorios == 2 || registroRadicado.existePerfiles == 2)) || (TipoUser == 'comprasVidrioPaneles' && (registroRadicado.existeVidrios == 2 || registroRadicado.existePaneles == 2))">
                                                            <i class="fas fa-paper-plane"></i>&nbsp;Enviar Almacén
                                                        </a> --}}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div class="text-muted">
                                                        <div class="row mb-2">
                                                            <div class="col-md-4">
                                                                <h6 class="mb-1 fw-semibold">Cliente</h6>
                                                                <p class="text-uppercase">@{{ registroRadicadoData.cliente }}</p>
                                                            </div>
                                                            <div class="col-8">
                                                                <h6 class="mb-1 fw-semibold">Proyecto</h6>
                                                                <p class="text-uppercase">@{{ registroRadicadoData.obra }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-2">
                                                            <div class="col-4">
                                                                <h6 class="mb-1 fw-semibold">Asesor</h6>
                                                                <p class="text-uppercase">@{{ registroRadicadoData.asesor }}</p>
                                                            </div>
                                                            <div class="col-4">
                                                                <h6 class="mb-1 fw-semibold">Medido por</h6>
                                                                <p class="text-uppercase">@{{ registroRadicadoData.medidoPor }}</p>
                                                            </div>
                                                            <div class="col-4">
                                                                <h6 class="mb-1 fw-semibold">Radicado por</h6>
                                                                <p class="text-uppercase">@{{ registroRadicadoData.radicadoPor }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-2">
                                                            <div class="col-md-4">
                                                                <h6 class="mb-1 fw-semibold">Municipio</h6>
                                                                <p class="text-uppercase">@{{ registroRadicadoData.municipio }}</p>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <h6 class="mb-1 fw-semibold">Línea </h6>
                                                                <p class="text-uppercase">@{{ registroRadicadoData.linea }}</p>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <h6 class="mb-1 fw-semibold">Código Radicado </h6>
                                                                <p class="text-uppercase">@{{ registroRadicadoData.codigoRadicado }}</p>
                                                            </div>
                                                        </div>
                                                        <h6 class="mb-1 fw-semibold">Descripción </h6>
                                                        <p>@{{ registroRadicadoData.descripcion }}</p>
                                                    </div>
                                                </div>
                                                <!-- end card body -->
                                            </div>
                                            <!-- end card -->
                                            <div class="card container-fluid mt-1" style="margin-bottom: 0px">
                                                <ul class="nav nav-tabs nav-tabs-custom nav-info mb-2" role="tablist">
                                                    <li class="nav-item" role="presentation" id="nav_items_vista"
                                                        v-if="registroRadicadoData.idTipo != 4 && registroRadicadoData.idTipo != 3"
                                                        @click="ingresarTab('items')">
                                                        <a class="nav-link active py-3" data-bs-toggle="tab"
                                                            href="#fabricacion_items_vista" role="tab"
                                                            aria-selected="true">
                                                            <i class="ri-list-check me-1 align-bottom"></i> Items
                                                            <span class="text-muted fs-6 fw-normal"
                                                                v-text="'('+itemsContratosRadicados.length+')'"></span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" role="presentation" id="nav_accesorios_vista"
                                                        v-if="(registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3) && (TipoUser == 'compras' || TipoUser == 'almacen' || TipoUser == 'almacenAccesorios')"
                                                        @click="ingresarTab('accesorios')">
                                                        <a class="nav-link py-3" data-bs-toggle="tab"
                                                            href="#Accesorios_vista" role="tab"
                                                            aria-selected="false" tabindex="-1">
                                                            <i class="ri-file-text-line me-1 align-bottom"></i> Accesorios
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" role="presentation" id="nav_perfiles_vista"
                                                        v-if="(registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3) && (TipoUser == 'compras' || TipoUser == 'almacen' || TipoUser == 'almacenPerfiles' || TipoUser == 'almacen_aluminio' )"
                                                        @click="ingresarTab('perfiles')">
                                                        <a class="nav-link py-3" data-bs-toggle="tab"
                                                            href="#Perfiles_vista" role="tab"
                                                            aria-selected="false" tabindex="-1">
                                                            <i class="ri-file-text-line me-1 align-bottom"></i> Perfiles
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" role="presentation" id="nav_vidrios_vista"
                                                        v-if="(registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3) && (TipoUser == 'compras' || TipoUser == 'almacen' || TipoUser == 'almacenVidrios' || TipoUser == 'supervisor_vidrio' )"
                                                        @click="ingresarTab('vidrios')">
                                                        <a class="nav-link py-3" data-bs-toggle="tab"
                                                            href="#Vidrios_vista" role="tab" aria-selected="false"
                                                            tabindex="-1">
                                                            <i class="ri-file-text-line me-1 align-bottom"></i> Vidrios
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" role="presentation" id="nav_vidrios_vista"
                                                        v-if="(registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3) && (TipoUser == 'compras' || TipoUser == 'almacen' || TipoUser == 'almacenPaneles')"
                                                        @click="ingresarTab('paneles')">
                                                        <a class="nav-link py-3" data-bs-toggle="tab"
                                                            href="#Paneles_vista" role="tab" aria-selected="false"
                                                            tabindex="-1">
                                                            <i class="ri-file-text-line me-1 align-bottom"></i> Paneles
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" role="presentation"
                                                        id="nav_orden_reposicion_vista"
                                                        v-if="registroRadicadoData.idTipo == 3">
                                                        <a class="nav-link py-3" data-bs-toggle="tab"
                                                            href="#tapa_reposicion_vista" role="tab"
                                                            aria-selected="false" tabindex="-1"
                                                            @click="ingresarTab('orden')">
                                                            <i class="ri-file-text-line me-1 align-bottom"></i> Orden
                                                            Reposición
                                                        </a>
                                                    </li>
                                                    <li class="nav-item" role="presentation"
                                                        id="nav_suministros_vista"
                                                        v-if="registroRadicadoData.idTipo == 4">
                                                        <a class="nav-link py-3" data-bs-toggle="tab"
                                                            href="#suministros_vista" role="tab"
                                                            aria-selected="false" tabindex="-1"
                                                            @click="ingresarTab('orden')">
                                                            <i class="ri-file-text-line me-1 align-bottom"></i>
                                                            Suministros
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-content">
                                                <div class="tab-pane fade active show" id="fabricacion_items_vista"
                                                    role="tabpanel">
                                                    <div class="team-list list-view-filter" v-if="bandera=='ver'">
                                                        <card-items-radicados v-for = "post in itemsContratosRadicados"
                                                            v-if = "itemsContratosRadicados.length > 0"
                                                            v-bind:key = "post.id" v-bind:item=post
                                                            v-bind:idui = "post.id" ref = "compItemsContratosRadicados">
                                                        </card-items-radicados>
                                                    </div>
                                                </div>

                                                <div class="tab-pane" id="Accesorios_vista" role="tabpanel">
                                                    <div class="card">
                                                        <div class="card-body" style="overflow:auto;">
                                                            <div class="mb-1" class="mb-1"
                                                                style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                                                <div class="d-flex align-items-center mb-3">
                                                                    <h5 class="mb-0 flex-grow-1">Accesorios</h5>
                                                                    <div class="flex-shrink-0"
                                                                        v-show="accesoriosRadicados.length > 0">
                                                                        <div class="d-flex gap-2 flex-wrap">
                                                                            <a id="btn-almacen-accesorios"
                                                                                class="btn btn-sm btn-soft-info"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer"
                                                                                @click='EnviarAlmacen($event,registroRadicado.id,registroRadicado.idCompras)'
                                                                                v-show="TipoUser!='almacen' && registroRadicado.existeAccesorios == 1">
                                                                                <i
                                                                                    class="fas fa-paper-plane"></i>&nbsp;Enviar
                                                                                Almacén
                                                                            </a>
                                                                            <a id="btn-ok-accesorios"
                                                                                class="btn btn-sm btn-soft-success"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer"
                                                                                @click='OkAlmacen($event,registroRadicado.id,registroRadicado.idCompras)'
                                                                                v-show="(TipoUser == 'almacenAccesorios' || TipoUser == 'compras') && registroRadicado.existeAccesorios != 3">
                                                                                <i class="fas fa-paper-plane"></i>&nbsp;Ok
                                                                                Almacén
                                                                            </a>
                                                                            <a class="btn btn-sm btn-success"
                                                                                :href="'/AccesoriosRadicadosExport/' +
                                                                                registroRadicadoData.idRadicado"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer">
                                                                                <i
                                                                                    class="fas fa-file-excel"></i>&nbsp;Exportar
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <table
                                                                    class="table table-sm table-hover table-nowrap table-striped align-middle dataTable mb-0"
                                                                    id="table_accesorios">
                                                                    <thead class="text-muted table-lightel">
                                                                        <tr>
                                                                            <th>Referencia</th>
                                                                            <th>Cant.</th>
                                                                            <th>Descripción AC</th>
                                                                            <th>Descripción</th>
                                                                            <th>Observación</th>
                                                                            <th>N Planos</th>
                                                                            <th class="all"></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="list form-check-all">
                                                                        <tr v-for="item in accesoriosRadicados">
                                                                            {{-- <td @click="MostrarAccesorioRadicado(item.id,'ver')">Accesorios</td> --}}
                                                                            <td @click="MostrarAccesorioRadicado(item.id,'ver')"
                                                                                v-text="item.codigo != null ? item.codigo:item.referencia">
                                                                            </td>
                                                                            <td @click="MostrarAccesorioRadicado(item.id,'ver')"
                                                                                v-text="item.cantidad">1</td>
                                                                            <td @click="MostrarAccesorioRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                style="max-width: 300px"
                                                                                v-text="item.descripcionSAP"></td>
                                                                            <td @click="MostrarAccesorioRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.descripcion"> </td>
                                                                            <td @click="MostrarAccesorioRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.observaciones"> </td>
                                                                            <td @click="MostrarAccesorioRadicado(item.id,'ver')"
                                                                                v-text="item.totalPlanos"></td>
                                                                            <td>
                                                                                <div class="dropdown">
                                                                                    <a class="" href="#"
                                                                                        role="button"
                                                                                        id="dropdownMenuLink"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">
                                                                                        <i
                                                                                            class="ri-more-2-line fs-16"></i>
                                                                                    </a>
                                                                                    <div class="dropdown-menu"
                                                                                        aria-labelledby="dropdownMenuLink">
                                                                                        <a class="dropdown-item"
                                                                                            @click="MostrarAccesorioRadicado(item.id,'ver')">Ver</a>
                                                                                        <a class="dropdown-item"
                                                                                            @click="MostrarAccesorioRadicado(item.id,'editar')">Editar</a>
                                                                                        <a class="dropdown-item"
                                                                                            @click="EliminarAccesorioRadicado(item.id)">Eliminar</a>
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

                                                <div class="tab-pane" id="Perfiles_vista" role="tabpanel">
                                                    <div class="card">
                                                        <div class="card-body" style="overflow:auto;">
                                                            <div class="mb-1" div class="mb-1"
                                                                style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                                                <div class="d-flex align-items-center mb-3">
                                                                    <h5 class="mb-0 flex-grow-1">Perfiles</h5>
                                                                    <div class="flex-shrink-0"
                                                                        v-show="perfilesRadicados.length > 0">
                                                                        <div class="d-flex gap-2 flex-wrap">
                                                                            <a id="btn-almacen-perfiles"
                                                                                class="btn btn-sm btn-soft-info"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer"
                                                                                @click='EnviarAlmacen($event,registroRadicado.id,registroRadicado.idCompras)'
                                                                                v-show="TipoUser!='almacen' && registroRadicado.existePerfiles == 1">
                                                                                <i
                                                                                    class="fas fa-paper-plane"></i>&nbsp;Enviar
                                                                                Almacén
                                                                            </a>
                                                                            <a id="btn-ok-perfiles"
                                                                                class="btn btn-sm btn-soft-success"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer"
                                                                                @click='OkAlmacen($event,registroRadicado.id,registroRadicado.idCompras)'
                                                                                v-show="(TipoUser == 'almacenPerfiles' || TipoUser == 'compras' || TipoUser == 'almacen_aluminio') && registroRadicado.existePerfiles != 3">
                                                                                <i class="fas fa-paper-plane"></i>&nbsp;Ok
                                                                                Almacén
                                                                            </a>
                                                                            <a :href="'/perfilesRadicadosExport/' +
                                                                            registroRadicadoData.idRadicado"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer"
                                                                                class="btn btn-sm btn-success">
                                                                                <i
                                                                                    class="fas fa-file-excel"></i>&nbsp;Exportar
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <table
                                                                    class="table table-sm table-hover table-nowrap table-striped align-middle dataTable mb-0"
                                                                    id="table_perfiles">
                                                                    <thead class="text-muted table-lightel">
                                                                        <tr>
                                                                            {{-- <th>Tipo</th> --}}
                                                                            <th>Referencia</th>
                                                                            <th>Descripción</th>
                                                                            <th>Cant.</th>
                                                                            <th>acabado</th>
                                                                            <th>longitud</th>
                                                                            <th>observación</th>
                                                                            <th>planos</th>
                                                                            <th class="all"></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="list form-check-all">
                                                                        <tr v-for="item in perfilesRadicados">
                                                                            {{-- <td @click="MostrarPerfilRadicado(item.id,'ver')">Perfiles</td> --}}
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')"
                                                                                v-text="item.referencia"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.descripcion"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')"
                                                                                v-text="item.cantidad"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.acabado"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')"
                                                                                v-text="item.longitud"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.observaciones"></td>
                                                                            <td @click="MostrarPerfilRadicado(item.id,'ver')"
                                                                                v-text="item.planos"></td>
                                                                            <td>
                                                                                <div class="dropdown">
                                                                                    <a class="" href="#"
                                                                                        role="button"
                                                                                        id="dropdownMenuLink"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">
                                                                                        <i
                                                                                            class="ri-more-2-line fs-16"></i>
                                                                                    </a>
                                                                                    <div class="dropdown-menu"
                                                                                        aria-labelledby="dropdownMenuLink">
                                                                                        <a class="dropdown-item"
                                                                                            @click="MostrarPerfilRadicado(item.id,'ver')">Ver</a>
                                                                                        <a class="dropdown-item"
                                                                                            @click="MostrarPerfilRadicado(item.id,'editar')">Editar</a>
                                                                                        <a class="dropdown-item"
                                                                                            @click="EliminarPerfilRadicado(item.id)">Eliminar</a>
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

                                                <div class="tab-pane" id="Vidrios_vista" role="tabpanel">
                                                    <div class="card">
                                                        <div class="card-body" style="overflow:auto;">
                                                            <div class="mb-1" div class="mb-1"
                                                                style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                                                <div class="d-flex align-items-center mb-3">
                                                                    <h5 class="mb-0 flex-grow-1">Vidrios</h5>
                                                                    <div class="flex-shrink-0"
                                                                        v-show="VidriosPanelesRadicados.length > 0">
                                                                        <div class="d-flex gap-2 flex-wrap">
                                                                            {{-- <a id="btn-almacen-vidrios" class="btn btn-sm btn-soft-info" target="_blank" rel="noopener noreferrer"
                                                                            @click='EnviarAlmacen($event,registroRadicado.id,registroRadicado.idCompras)'
                                                                            v-show="TipoUser == 'almacenVidrios' && registroRadicado.existeVidrios == 4"
                                                                        >
                                                                            <i class="fas fa-paper-plane"></i>&nbsp;Enviar Almacén
                                                                        </a> --}}
                                                                            <a id="btn-ok-vidrios"
                                                                                class="btn btn-sm btn-soft-success"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer"
                                                                                @click='OkAlmacen($event,registroRadicado.id,registroRadicado.idCompras)'
                                                                                v-show="(TipoUser == 'almacenVidrios' || TipoUser == 'compras' || TipoUser == 'supervisor_vidrio') && registroRadicado.existeVidrios != 3">
                                                                                <i class="fas fa-paper-plane"></i>&nbsp;Ok
                                                                                Almacén
                                                                            </a>
                                                                            <a :href="'/vidriosRadicadosExport/' +
                                                                            registroRadicadoData.idRadicado"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer"
                                                                                class="btn btn-sm btn-success">
                                                                                <i
                                                                                    class="fas fa-file-excel"></i>&nbsp;Exportar
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <table
                                                                    class="table table-sm table-hover table-nowrap table-striped align-middle dataTable mb-0"
                                                                    id="table_vidrios">
                                                                    <thead class="text-muted table-lightel">
                                                                        <tr>
                                                                            {{-- <th>Tipo</th> --}}
                                                                            <th>Código</th>
                                                                            <th>Tratamiento</th>
                                                                            <th>Cant.</th>
                                                                            <th>Ancho</th>
                                                                            <th>Alto</th>
                                                                            <th>Tipo Bordes</th>
                                                                            <th>Planos</th>
                                                                            <th>PER</th>
                                                                            <th>BOQ</th>
                                                                            <th>Descripción</th>
                                                                            <th>Observación</th>
                                                                            <th class="all"></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="list form-check-all">
                                                                        <tr v-for="item in VidriosPanelesRadicados">
                                                                            {{-- <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')">Vidrios-paneles</td> --}}
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.codigo"
                                                                                class="text-truncate"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.tratamiento"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.cantidad"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.ancho"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.alto"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.tipoBordes"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.planos"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.per"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.boq"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.descripcion"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.observaciones"></td>
                                                                            <td>
                                                                                <div class="dropdown">
                                                                                    <a class="" href="#"
                                                                                        role="button"
                                                                                        id="dropdownMenuLink"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">
                                                                                        <i
                                                                                            class="ri-more-2-line fs-16"></i>
                                                                                    </a>
                                                                                    <div class="dropdown-menu"
                                                                                        aria-labelledby="dropdownMenuLink">
                                                                                        <a class="dropdown-item"
                                                                                            @click="MostrarVidriosPaneleRadicado(item.id,'ver')">Ver</a>
                                                                                        <a class="dropdown-item"
                                                                                            @click="MostrarVidriosPaneleRadicado(item.id,'editar')">Editar</a>
                                                                                        <a class="dropdown-item"
                                                                                            @click="EliminarVidriosPaneleRadicado(item.id)">Eliminar</a>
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

                                                <div class="tab-pane" id="Paneles_vista" role="tabpanel">
                                                    <div class="card">
                                                        <div class="card-body" style="overflow:auto;">
                                                            <div class="mb-1" div class="mb-1"
                                                                style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                                                <div class="d-flex align-items-center mb-3">
                                                                    <h5 class="mb-0 flex-grow-1">Paneles</h5>
                                                                    <div class="flex-shrink-0"
                                                                        v-show="VidriosPanelesRadicados.length > 0">
                                                                        <div class="d-flex gap-2 flex-wrap">
                                                                            <a id="btn-almacen-paneles"
                                                                                class="btn btn-sm btn-soft-info"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer"
                                                                                @click='EnviarAlmacen($event,registroRadicado.id,registroRadicado.idCompras)'
                                                                                v-show="TipoUser!='almacen' && registroRadicado.existePaneles == 1">
                                                                                <i
                                                                                    class="fas fa-paper-plane"></i>&nbsp;Enviar
                                                                                Almacén
                                                                            </a>
                                                                            <a id="btn-ok-paneles"
                                                                                class="btn btn-sm btn-soft-success"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer"
                                                                                @click='OkAlmacen($event,registroRadicado.id,registroRadicado.idCompras)'
                                                                                v-show="registroRadicado.existePaneles != 3 && (TipoUser == 'almacenPaneles' || TipoUser == 'compras')">
                                                                                <i class="fas fa-paper-plane"></i>&nbsp;Ok
                                                                                Almacén
                                                                            </a>
                                                                            <a :href="'/vidriosRadicadosExport/' +
                                                                            registroRadicadoData.idRadicado"
                                                                                target="_blank"
                                                                                rel="noopener noreferrer"
                                                                                class="btn btn-sm btn-success">
                                                                                <i
                                                                                    class="fas fa-file-excel"></i>&nbsp;Exportar
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <table
                                                                    class="table table-sm table-hover table-nowrap table-striped align-middle dataTable mb-0"
                                                                    id="table_paneles">
                                                                    <thead class="text-muted table-lightel">
                                                                        <tr>
                                                                            {{-- <th>Tipo</th> --}}
                                                                            <th>Código</th>
                                                                            <th>Tratamiento</th>
                                                                            <th>Cant.</th>
                                                                            <th>Ancho</th>
                                                                            <th>Alto</th>
                                                                            <th>Tipo Bordes</th>
                                                                            <th>Planos</th>
                                                                            <th>PER</th>
                                                                            <th>BOQ</th>
                                                                            <th>Descripción</th>
                                                                            <th>Observación</th>
                                                                            <th class="all"></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="list form-check-all">
                                                                        <tr v-for="item in VidriosPanelesRadicados">
                                                                            {{-- <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')">Vidrios-paneles</td> --}}
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.codigo"
                                                                                class="text-truncate"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.tratamiento"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.cantidad"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.ancho"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.alto"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.tipoBordes"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.planos"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.per"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                v-text="item.boq"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.descripcion"></td>
                                                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')"
                                                                                class="text-truncate"
                                                                                v-text="item.observaciones"></td>
                                                                            <td>
                                                                                <div class="dropdown">
                                                                                    <a class="" href="#"
                                                                                        role="button"
                                                                                        id="dropdownMenuLink"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-haspopup="true"
                                                                                        aria-expanded="false">
                                                                                        <i
                                                                                            class="ri-more-2-line fs-16"></i>
                                                                                    </a>
                                                                                    <div class="dropdown-menu"
                                                                                        aria-labelledby="dropdownMenuLink">
                                                                                        <a class="dropdown-item"
                                                                                            @click="MostrarVidriosPaneleRadicado(item.id,'ver')">Ver</a>
                                                                                        <a class="dropdown-item"
                                                                                            @click="MostrarVidriosPaneleRadicado(item.id,'editar')">Editar</a>
                                                                                        <a class="dropdown-item"
                                                                                            @click="EliminarVidriosPaneleRadicado(item.id)">Eliminar</a>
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

                                                <div class="tab-pane" id="tapa_reposicion_vista" role="tabpanel">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div id="reposicion_detalles">
                                                                <div class="row">
                                                                    <div
                                                                        class="col-xs-12 col-sm-12 col-md-6 col-lg-6 mb-3">
                                                                        <label class="form-label"
                                                                            for="">Radicado del material a
                                                                            reponer</label>
                                                                        <input type="text"
                                                                            placeholder="Ingrese código radicado"
                                                                            class="form-control accion"
                                                                            v-model="registroRadicadoData.radicadoMaterial">
                                                                    </div>
                                                                    <div
                                                                        class="col-xs-12 col-sm-12 col-md-6 col-lg-6 mb-3">
                                                                        <label class="form-label"
                                                                            for="">OP</label>
                                                                        <input type="text" placeholder="Ingrese Op"
                                                                            class="form-control accion"
                                                                            v-model="registroRadicadoData.op">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div
                                                                        class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-3">
                                                                        <label class="form-label" for="">Pedido
                                                                            de vidrio</label>
                                                                        <input type="text"
                                                                            placeholder="Ingrese pedido"
                                                                            class="form-control accion"
                                                                            v-model="registroRadicadoData.pedidoVidrio">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12 mb-3">
                                                                        <label class="form-label"
                                                                            for="">Descripción de lo
                                                                            ocurrido</label>
                                                                        <textarea name="" id="" rows="2" class="form-control accion"
                                                                            v-model="registroRadicadoData.descripcionOcurrido"></textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="border-bottom-dashed border-bottom mb-3">
                                                                </div>
                                                                <div class="row">
                                                                    <div
                                                                        class="col-xs-12 col-sm-12 col-md-6 col-lg-6 mb-3">
                                                                        <label class="form-label"
                                                                            for="">Responsable</label>
                                                                        <input type="text"
                                                                            class="form-control accion"
                                                                            v-model="registroRadicadoData.responsable">
                                                                    </div>
                                                                    <div
                                                                        class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                                                        <label class="form-label"
                                                                            for="">Cargo</label>
                                                                        <input type="text"
                                                                            class="form-control accion"
                                                                            v-model="registroRadicadoData.cargo">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div
                                                                        class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mb-3">
                                                                        <label class="form-label" for="">Quien
                                                                            reporta</label>
                                                                        <input type="text" placeholder=""
                                                                            class="form-control accion"
                                                                            v-model="registroRadicadoData.quienReporta">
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
                                                                <div class="border rounded border-dashed p-2"
                                                                    v-for="role in adjuntosRadicacionSuministros">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="flex-shrink-0 me-3">
                                                                            <div class="avatar-sm">
                                                                                <div
                                                                                    class="avatar-title bg-light text-secondary rounded fs-24">
                                                                                    <i class="ri-file-pdf-fill"
                                                                                        v-if="role.extension === 'pdf' || item.extension === 'PDF'"
                                                                                        style="color: red;"></i>
                                                                                    <i class="ri-video-line"
                                                                                        v-else-if="role.extension === 'mp4'"
                                                                                        style="color: yellow;"></i>
                                                                                    <i class="ri-file-excel-fill"
                                                                                        v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' "
                                                                                        style="color: green;"></i>
                                                                                    <i class="ri-folder-fill"
                                                                                        v-else-if="role.extension === 'docx'"
                                                                                        style="color: blue;"></i>
                                                                                    <i class="ri-image-2-fill"
                                                                                        v-else-if="role.extension === 'png' || role.extension === 'jpg'"
                                                                                        style="color: blue;"></i>
                                                                                    <i class="ri-folder-zip-line"
                                                                                        v-else-if="role.extension === 'zip' || role.extension === 'rar'"
                                                                                        style="color: blue;"></i>
                                                                                    <i class="ri-file-ppt-fill"
                                                                                        v-else-if="role.extension === 'ppt' || role.extension === 'pptx'"
                                                                                        style="color: orange;"></i>
                                                                                    <i class="ri-file-word-fill"
                                                                                        v-else-if="role.extension === 'doc'"
                                                                                        style="color: blue;"></i>
                                                                                    <i class="ri-file-excel-fill"
                                                                                        v-else-if="role.extension === 'xlsx'"
                                                                                        style="color: green;"></i>
                                                                                    <i class="ri-file-text-fill"
                                                                                        v-else-if="role.extension === 'txt'"></i>
                                                                                    <i class="ri-file-download-line"
                                                                                        v-else-if="item.extension === 'dwg'"></i>
                                                                                    <i class="ri-file-unknown-fill"
                                                                                        v-else></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="flex-grow-1 overflow-hidden">
                                                                            <h5 class="fs-13 mb-1"><a href="#"
                                                                                    @click="MostrarArchivoContrato(role.url,role.extension)"
                                                                                    class="text-body text-truncate d-block">@{{ role.nombre }}</a>
                                                                            </h5>
                                                                            <div><span v-if="role.tamanomb!=null">
                                                                                    @{{ role.tamanomb }}MB </span> <span
                                                                                    v-else>1MB</span></div>
                                                                        </div>
                                                                        <div class="flex-shrink-0 ms-2">
                                                                            <div class="d-flex gap-1">
                                                                                <a :href='role.url' target="_blank"
                                                                                    rel="noopener noreferrer"><button
                                                                                        type="button"
                                                                                        class="btn btn-sm btn-icon text-muted fs-18"><i
                                                                                            class="ri-download-2-line"></i></button></a>
                                                                                <div class="dropdown">
                                                                                    <button
                                                                                        class="btn btn-sm btn-icon text-muted  fs-18 dropdown"
                                                                                        type="button"
                                                                                        data-bs-toggle="dropdown"
                                                                                        aria-expanded="false">
                                                                                        <i class="ri-more-fill"></i>
                                                                                    </button>
                                                                                    <ul class="dropdown-menu">
                                                                                        <li><a class="dropdown-item"
                                                                                                @click="MostrarArchivoContrato(role.url,role.extension)"
                                                                                                href="#"><i
                                                                                                    class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver</a>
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
                                        </div>

                                        <div class="col-3">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h4 class="card-title mb-0 flex-grow-1">Verificación</h4>
                                                </div>
                                                <div class="card-body pt-0">
                                                    <ul class="list-group list-group-flush border-dashed">
                                                        <li class="list-group-item ps-0"
                                                            v-if="confirmaciones.diaCrea != null">
                                                            <div class="row align-items-center g-3">
                                                                <div class="col-auto">
                                                                    <div
                                                                        class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 shadow">
                                                                        <div class="text-center">
                                                                            <h5 class="mb-0 fs-13"
                                                                                v-text="convertirADosDigitos(confirmaciones.diaCrea)">
                                                                            </h5>
                                                                            <div class="text-muted"
                                                                                v-text="confirmaciones.mesCrea"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <h5 class="text-muted mt-0 mb-1 fs-13"
                                                                        v-text="convertirHora(confirmaciones.horaCrea)">
                                                                        12:00 am</h5>
                                                                    <a href="#"
                                                                        class="text-reset fs-14 mb-0">Creación</a>
                                                                </div>
                                                            </div>
                                                            <!-- end row -->
                                                        </li>
                                                        <li class="list-group-item ps-0"
                                                            v-if="confirmaciones.diaOkComercial">
                                                            <div class="row align-items-center g-3">
                                                                <div class="col-auto">
                                                                    <div
                                                                        class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 shadow">
                                                                        <div class="text-center">
                                                                            <h5 class="mb-0 fs-13"
                                                                                v-text="convertirADosDigitos(confirmaciones.diaOkComercial)">
                                                                                25</h5>
                                                                            <div class="text-muted"
                                                                                v-text="confirmaciones.mesOkComercial">Tue
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <h5 class="text-muted mt-0 mb-1 fs-13"
                                                                        v-text="convertirHora(confirmaciones.horaOkComercial)">
                                                                        12:00 am</h5>
                                                                    <a href="#" class="text-reset fs-14 mb-0">Ok
                                                                        Comercial</a>
                                                                </div>
                                                            </div>
                                                            <!-- end row -->
                                                        </li>
                                                        <li class="list-group-item ps-0"
                                                            v-if="confirmaciones.diaOkTecnico">
                                                            <div class="row align-items-center g-3">
                                                                <div class="col-auto">
                                                                    <div
                                                                        class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 shadow">
                                                                        <div class="text-center">
                                                                            <h5 class="mb- fs-13"
                                                                                v-text="convertirADosDigitos(confirmaciones.diaOkTecnico)">
                                                                                25</h5>
                                                                            <div class="text-muted"
                                                                                v-text="confirmaciones.mesOkTecnico">Tue
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <h5 class="text-muted mt-0 mb-1 fs-13">
                                                                        @{{ convertirHora(confirmaciones.horaOkTecnico) }}</h5>
                                                                    <a href="#" class="text-reset fs-14 mb-0">Ok
                                                                        Técnico</a>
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
                                                    <div class="d-flex align-items-center mb-4">
                                                        <div class="avatar-sm flex-shrink-0">
                                                            <span
                                                                class="avatar-title bg-light text-success rounded-circle shadow fs-3">
                                                                <i class="ri-money-dollar-circle-fill align-middle"
                                                                    style="font-size: 25px"></i>
                                                            </span>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                Valor Radicado</p>
                                                            <h4 class="mb-0">$<span class="counter-value"
                                                                    v-text="formatear_numeros(registroRadicadoData.valorRadicado)"></span>
                                                            </h4>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-3"
                                                        v-if="informacionFactura.porcentaje_descuento">
                                                        <div class="avatar-sm flex-shrink-0">
                                                            <span
                                                                class="avatar-title bg-light text-primary rounded-circle shadow fs-3">
                                                                <i class=" bx bxs-discount"></i>
                                                            </span>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                Descuento</p>
                                                            <h4 class="mb-0 mx-2"><span
                                                                    v-text="informacionFactura.porcentaje_descuento">10</span>
                                                                %</h4>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center mb-3"
                                                        v-if="informacionFactura.porcentaje_utilidad > 0">
                                                        <div class="avatar-sm flex-shrink-0">
                                                            <span
                                                                class="avatar-title bg-light text-primary rounded-circle shadow fs-5">AIU</span>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                Aplica AIU</p>
                                                            <h4 class="mb-0 mx-2">
                                                                <span
                                                                    v-text="informacionFactura.porcentaje_utilidad + informacionFactura.porcentaje_administracion + informacionFactura.porcentaje_imprevistos"></span>
                                                                %
                                                            </h4>
                                                        </div>
                                                    </div>
                                                    <div class="border-bottom-dashed border-bottom mb-3"></div>
                                                    <div class="d-flex align-items-center mb-3"
                                                        v-show="registroRadicado.ValorRadicadoTotalConDescuentos !='' && registroRadicado.ValorRadicadoTotalConDescuentos!=0">
                                                        <div class="avatar-sm flex-shrink-0">
                                                            <span
                                                                class="avatar-title bg-light text-success rounded-circle shadow fs-3">
                                                                <i class="ri-money-dollar-circle-fill align-middle"
                                                                    style="font-size: 25px"></i>
                                                            </span>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                                                Total Radicado</p>
                                                            <h4 class="mb-0">$<span class="counter-value"
                                                                    v-text="formatear_numeros(registroRadicadoData.valorRadicadoTotal)"></span>
                                                            </h4>
                                                        </div>
                                                    </div>
                                                </div><!-- end card body -->
                                            </div>
                                            <!-- end card -->
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="project-activities" role="tabpanel">
                                    <div class="row">
                                        <card-main-chats v-if="registroRadicado.id != '' "
                                            v-bind:key = "registroRadicado.id" v-bind:idui="registroRadicado.id"
                                            v-bind:modulo="'radicaciones'" :tipo-user="TipoUser"
                                            :consecutivo="registroRadicadoData.codigoRadicado">
                                        </card-main-chats>
                                        {{-- <div class="card">
                                        <div class="card-header">
                                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4" style="float: left">
                                                <h4 class="card-title mb-0 flex-grow-1">Seguimientos</h4>
                                            </div>
                                            <div class="col-xs-8 col-sm-8 col-md-8 col-lg-8" style="float: left;text-align: right;">
                                                <button class="btn btn-sm btn-success" @click="NuevoSeguimientoRadicado()">
                                                    <i class="fas fa-plus"></i>&nbsp;Nuevo
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body p-4">
                                            <div class="row">
                                                <div>
                                                    <card-seguimientos v-for="post in seguimientos"
                                                        v-bind:key = "post.id"
                                                        v-bind:idui = "post.id"
                                                        v-bind:fec="post.fechaCrea"
                                                        v-bind:creador = "post.name"
                                                        v-bind:descripcion = "post.descripcion"
                                                        v-bind:idrad = "post.idRadicado"
                                                        v-bind:tiposeg = "post.tipoSeguimiento"
                                                        v-bind:respo = "post.responsable"
                                                        v-bind:ext = "post.extension"
                                                        v-bind:url="post.url"
                                                        v-bind:check = "post.respondio">
                                                    </card-seguimientos>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}
                                    </div>

                                    <div class="row">
                                        {{-- <card-v-main-chats v-if="registroRadicado.id != ''" v-bind:key="registroRadicado.id" v-bind:idui="registroRadicado.id" v-bind:titulo="'IngenierÍa'" v-bind:modulo="'ingenieria'">
                                    </card-v-main-chats> --}}
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="project-documents" role="tabpanel">
                                    <div class="row" id="div-adjuntos">
                                        <div class="col-md-3" style="height: 800px; padding-inline: 0px">
                                            <div class="card card-height-100" style="padding: 0px; height: 800px">
                                                <div class="card-header align-items-center d-flex"
                                                    style="padding-top: 10px; padding-bottom: 10px;">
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
                                                    <div data-simplebar="init" style="height: 750px;"
                                                        class="simplebar-scrollable-y">
                                                        <div class="simplebar-wrapper" style="margin: 0px;">
                                                            <div class="simplebar-height-auto-observer-wrapper">
                                                                <div class="simplebar-height-auto-observer"></div>
                                                            </div>
                                                            <div class="simplebar-mask">
                                                                <div class="simplebar-offset"
                                                                    style="right: 0px; bottom: 0px;">
                                                                    <div class="simplebar-content-wrapper"
                                                                        tabindex="0" role="region"
                                                                        aria-label="scrollable content"
                                                                        style="height: 100%; overflow: hidden scroll;">
                                                                        <div class="simplebar-content"
                                                                            style="padding: 0px;">
                                                                            <ul class="list-unstyled chat-list chat-user-list mt-3"
                                                                                id="userList">
                                                                                <li id="folder-id-1"
                                                                                    data-name="direct-message"
                                                                                    class="foldercolorx folder active"
                                                                                    @click="ListarArchivosContrato(1)">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div
                                                                                            class="d-flex align-items-center">
                                                                                            <div
                                                                                                class="flex-grow-1 overflow-hidden">
                                                                                                <p
                                                                                                    class="text-truncate mb-0 fs-14">
                                                                                                    <i
                                                                                                        class="ri-folder-2-line align-bottom me-2"></i>Contrato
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
                                                                                <li id="folder-id-2"
                                                                                    data-name="direct-message"
                                                                                    class="foldercolorx folder"
                                                                                    @click="ListarArchivosContrato(2)">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div
                                                                                            class="d-flex align-items-center">
                                                                                            <div
                                                                                                class="flex-grow-1 overflow-hidden">
                                                                                                <p
                                                                                                    class="text-truncate mb-0 fs-14">
                                                                                                    <i
                                                                                                        class="ri-folder-2-line align-bottom me-2"></i>Planos
                                                                                                </p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </a>
                                                                                </li>
                                                                                <li id="folder-id-3"
                                                                                    data-name="direct-message"
                                                                                    class="foldercolorx folder"
                                                                                    @click="ListarArchivosContrato(3)">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div
                                                                                            class="d-flex align-items-center">
                                                                                            <div
                                                                                                class="flex-grow-1 overflow-hidden">
                                                                                                <p
                                                                                                    class="text-truncate mb-0 fs-14">
                                                                                                    <i
                                                                                                        class="ri-folder-2-line align-bottom me-2"></i>Radicado
                                                                                                </p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </a>
                                                                                </li>
                                                                                <li id="folder-id-4"
                                                                                    data-name="direct-message"
                                                                                    class="foldercolorx folder"
                                                                                    @click="ListarArchivosContrato(4)">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div
                                                                                            class="d-flex align-items-center">
                                                                                            <div
                                                                                                class="flex-grow-1 overflow-hidden">
                                                                                                <p
                                                                                                    class="text-truncate mb-0 fs-14">
                                                                                                    <i
                                                                                                        class="ri-folder-2-line align-bottom me-2"></i>Alistamiento
                                                                                                </p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </a>
                                                                                </li>

                                                                                <li id="folder-id-4"
                                                                                    data-name="direct-message"
                                                                                    class="foldercolorx folder">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div
                                                                                            class="d-flex align-items-center">
                                                                                            <div
                                                                                                class="flex-grow-1 overflow-hidden">
                                                                                                <p
                                                                                                    class="text-truncate mb-0 fs-14">
                                                                                                    <i
                                                                                                        class="ri-folder-2-line align-bottom me-2"></i>Consolidados
                                                                                                </p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </a>
                                                                                    <ul class=" chat-list chat-user-list">
                                                                                        <li class=" folder">
                                                                                            <a class="foldercolorx folder"
                                                                                                id="folder-id-5"
                                                                                                href="javascript: void(0);"
                                                                                                @click="filtrarAdjunto(5)">
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <div
                                                                                                        class="flex-grow-1 overflow-hidden">
                                                                                                        <p
                                                                                                            class="text-truncate mb-0 fs-14">
                                                                                                            <i
                                                                                                                class="ri-folder-2-line align-bottom me-2"></i>Accesorios
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </a>
                                                                                            {{-- <ul class=" chat-list chat-user-list">
                                                                    </ul> --}}
                                                                                        </li>
                                                                                        <li class=" folder">
                                                                                            <a id="folder-id-6"
                                                                                                class="foldercolorx"
                                                                                                href="javascript: void(0);"
                                                                                                @click="filtrarAdjunto(6)">
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <div
                                                                                                        class= "flex-grow-1 overflow-hidden">
                                                                                                        <p
                                                                                                            class="text-truncate mb-0 fs-14">
                                                                                                            <i
                                                                                                                class="ri-folder-2-line align-bottom me-2"></i>Aluminio
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </a>
                                                                                            {{-- <ul class=" chat-list chat-user-list">
                                                                    </ul> --}}
                                                                                        </li>
                                                                                        <li class="folder">
                                                                                            <a id="folder-id-7"
                                                                                                class="foldercolorx"
                                                                                                href="javascript: void(0);"
                                                                                                @click="filtrarAdjunto(7)">
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <div
                                                                                                        class= "flex-grow-1 overflow-hidden">
                                                                                                        <p
                                                                                                            class="text-truncate mb-0 fs-14">
                                                                                                            <i
                                                                                                                class="ri-folder-2-line align-bottom me-2"></i>Cristal
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </a>
                                                                                            {{-- <ul class=" chat-list chat-user-list">
                                                                    </ul> --}}
                                                                                        </li>
                                                                                        <li class="folder">
                                                                                            <a id="folder-id-8"
                                                                                                class="foldercolorx"
                                                                                                href="javascript: void(0);"
                                                                                                @click="filtrarAdjunto(8)">
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <div
                                                                                                        class= "flex-grow-1 overflow-hidden">
                                                                                                        <p
                                                                                                            class="text-truncate mb-0 fs-14">
                                                                                                            <i
                                                                                                                class="ri-folder-2-line align-bottom me-2"></i>Paneles
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </a>
                                                                                            {{-- <ul class=" chat-list chat-user-list">
                                                                    </ul> --}}
                                                                                        </li>

                                                                                    </ul>
                                                                                </li>

                                                                                <li data-name="direct-message"
                                                                                    class="foldercolorx folder">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div
                                                                                            class="d-flex align-items-center">
                                                                                            <div
                                                                                                class="flex-grow-1 overflow-hidden">
                                                                                                <p
                                                                                                    class="text-truncate mb-0 fs-14">
                                                                                                    <i
                                                                                                        class="ri-folder-2-line align-bottom me-2"></i>Ordenes
                                                                                                    Compra
                                                                                                </p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </a>
                                                                                    <ul class=" chat-list chat-user-list">
                                                                                        <li class="foldercolorx folder"
                                                                                            id="folder-id-51">
                                                                                            <a href="javascript: void(0);"
                                                                                                @click="filtrarAdjunto(51)">
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <div
                                                                                                        class="flex-grow-1 overflow-hidden">
                                                                                                        <p
                                                                                                            class="text-truncate mb-0 fs-14">
                                                                                                            <i
                                                                                                                class="ri-folder-2-line align-bottom me-2"></i>Accesorios
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li class="foldercolorx folder"
                                                                                            id="folder-id-61">
                                                                                            <a href="javascript: void(0);"
                                                                                                @click="filtrarAdjunto(61)">
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <div
                                                                                                        class="flex-grow-1 overflow-hidden">
                                                                                                        <p
                                                                                                            class="text-truncate mb-0 fs-14">
                                                                                                            <i
                                                                                                                class="ri-folder-2-line align-bottom me-2"></i>Aluminio
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li class="foldercolorx folder"
                                                                                            id="folder-id-71">
                                                                                            <a href="javascript: void(0);"
                                                                                                @click="filtrarAdjunto(71)">
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <div
                                                                                                        class="flex-grow-1 overflow-hidden">
                                                                                                        <p
                                                                                                            class="text-truncate mb-0 fs-14">
                                                                                                            <i
                                                                                                                class="ri-folder-2-line align-bottom me-2"></i>Cristal
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li class="foldercolorx folder"
                                                                                            id="folder-id-81">
                                                                                            <a href="javascript: void(0);"
                                                                                                @click="filtrarAdjunto(81)">
                                                                                                <div
                                                                                                    class="d-flex align-items-center">
                                                                                                    <div
                                                                                                        class="flex-grow-1 overflow-hidden">
                                                                                                        <p
                                                                                                            class="text-truncate mb-0 fs-14">
                                                                                                            <i
                                                                                                                class="ri-folder-2-line align-bottom me-2"></i>Paneles
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </a>
                                                                                        </li>
                                                                                    </ul>
                                                                                </li>

                                                                                <li id="folder-id-9"
                                                                                    data-name="direct-message"
                                                                                    class="foldercolorx folder active"
                                                                                    @click="ListarArchivosContrato(9)">
                                                                                    <a href="javascript: void(0);">
                                                                                        <div
                                                                                            class="d-flex align-items-center">
                                                                                            <div
                                                                                                class="flex-grow-1 overflow-hidden">
                                                                                                <p
                                                                                                    class="text-truncate mb-0 fs-14">
                                                                                                    <i
                                                                                                        class="ri-folder-2-line align-bottom me-2"></i>Remisiones
                                                                                                </p>
                                                                                            </div>
                                                                                        </div>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="simplebar-placeholder"
                                                                style="width: 382px; height: 570px;">
                                                            </div>
                                                        </div>
                                                        <div class="simplebar-track simplebar-horizontal"
                                                            style="visibility: hidden;">
                                                            <div class="simplebar-scrollbar"
                                                                style="width: 0px; display: none;">
                                                            </div>
                                                        </div>
                                                        <div class="simplebar-track simplebar-vertical"
                                                            style="visibility: visible;">
                                                            <div class="simplebar-scrollbar"
                                                                style="height: 438px; transform: translate3d(0px, 62px, 0px); display: block;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div><!-- end cardbody -->
                                            </div>
                                        </div>
                                        <div class="col-md-9" style="padding-inline: 4px;">
                                            <div class="card card-height-100">
                                                <div class="card-header align-items-center d-flex"
                                                    style="padding-top: 10px; padding-bottom: 10px;">
                                                    <h4 class="card-title mb-0 flex-grow-1">Documentos</h4>
                                                    <!-- Boton para subir los adjuntos de alistamiento contrato-->
                                                    <button type="button" id="btn_subir_alistamiento"
                                                        class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                        data-bs-target="#modalAlistamientos"
                                                        @click="NuevoAdjuntoAlistamiento()"
                                                        style="margin-right: 15px; display:none">
                                                        <i class="fas fa-upload"></i>&nbsp;Subir
                                                    </button>
                                                    <button class="btn btn-success btn-sm"
                                                        v-show="BtnMostrarOrdenCarpeta" data-bs-toggle="modal"
                                                        data-bs-target="#ModalOrdenesCarpetas"
                                                        @click="vaciarCamposOrdenCarpeta()">
                                                        <i class="fas fa-upload"></i>&nbsp;Subir orden
                                                    </button>


                                                </div><!-- end card header -->
                                                <div class="card-body p-0">
                                                    <div data-simplebar="init" style="height:750px;"
                                                        class="simplebar-scrollable-y">
                                                        <div class="simplebar-wrapper" style="margin:0px;">
                                                            <div class="simplebar-height-auto-observer-wrapper">
                                                                <div class="simplebar-height-auto-observer"></div>
                                                            </div>
                                                            <div class="simplebar-mask">
                                                                <div class="simplebar-offset"
                                                                    style="right:0px; bottom:0px;">
                                                                    <div class="simplebar-content-wrapper"
                                                                        tabindex="0" role="region"
                                                                        aria-label="scrollable content"
                                                                        style="height: 100%; overflow: hidden scroll;">
                                                                        <div class="simplebar-content"
                                                                            style="padding:0px;">
                                                                            <div class="mt-1">
                                                                                <div class="card-body mt-1"
                                                                                    style="padding-inline: 5px;">
                                                                                    <div class=" table-card">
                                                                                        <table
                                                                                            class="table table-borderless align-middle mb-0">
                                                                                            <thead class="table-light">
                                                                                                <tr>
                                                                                                    <th scope="col">
                                                                                                        Nombre del archivo
                                                                                                    </th>
                                                                                                    <th scope="col">
                                                                                                        Tipo</th>
                                                                                                    <th scope="col">
                                                                                                        Tamaño</th>
                                                                                                    <th scope="col">
                                                                                                        Fecha</th>
                                                                                                    <th scope="col"
                                                                                                        style="width: 120px;">
                                                                                                        Acciones</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                <tr
                                                                                                    v-for="item in adjuntos">
                                                                                                    <td>
                                                                                                        <div
                                                                                                            class="d-flex align-items-center">
                                                                                                            <div
                                                                                                                class="avatar-sm">
                                                                                                                <div
                                                                                                                    class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                                                    <i class="ri-file-pdf-fill"
                                                                                                                        v-if="item.extension === 'pdf'  || item.extension === 'PDF'"
                                                                                                                        style="color: red;"></i>
                                                                                                                    <i class="ri-video-line"
                                                                                                                        v-else-if="item.extension === 'mp4'"
                                                                                                                        style="color: yellow;"></i>
                                                                                                                    <i class="ri-file-excel-fill"
                                                                                                                        v-else-if="item.extension === 'xlxs' || item.extension === 'xls' || item.extension === 'xlsm'"
                                                                                                                        style="color: green;"></i>
                                                                                                                    <i class="ri-folder-fill"
                                                                                                                        v-else-if="item.extension === 'docx'"
                                                                                                                        style="color: blue;"></i>
                                                                                                                    <i class="ri-image-2-fill"
                                                                                                                        v-else-if="item.extension === 'png' || item.extension === 'jpg' || item.extension === 'jpeg'"
                                                                                                                        style="color: blue;"></i>
                                                                                                                    <i class="ri-folder-zip-line"
                                                                                                                        v-else-if="item.extension === 'zip' || item.extension === 'rar'"
                                                                                                                        style="color: blue;"></i>
                                                                                                                    <i class="ri-file-ppt-fill"
                                                                                                                        v-else-if="item.extension === 'ppt' || item.extension === 'pptx'"
                                                                                                                        style="color: orange;"></i>
                                                                                                                    <i class="ri-file-word-fill"
                                                                                                                        v-else-if="item.extension === 'doc'"
                                                                                                                        style="color: blue;"></i>
                                                                                                                    <i class="ri-file-excel-fill"
                                                                                                                        v-else-if="item.extension === 'xlsx'"
                                                                                                                        style="color: green;"></i>
                                                                                                                    <i class="ri-file-text-fill"
                                                                                                                        v-else-if="item.extension === 'txt'"></i>
                                                                                                                    <i class="ri-file-download-line"
                                                                                                                        v-else-if="item.extension === 'dwg'"></i>
                                                                                                                    <i class="ri-file-unknown-fill"
                                                                                                                        v-else></i>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div
                                                                                                                class="ms-3 flex-grow-1">
                                                                                                                <h5
                                                                                                                    class="fs-14 mb-0">
                                                                                                                    <a href="javascript:void(0)"
                                                                                                                        class="text-dark"
                                                                                                                        @click="MostrarArchivoContrato(item.url,item.extension)">@{{ item.nombre }}</a>
                                                                                                                </h5>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>@{{ item.extension }}
                                                                                                        File</td>
                                                                                                    <td>@{{ item.tamanomb }}
                                                                                                        MB</td>
                                                                                                    <td>@{{ item.fechaVigencia }}
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div
                                                                                                            class="dropdown">
                                                                                                            <a href="javascript:void(0);"
                                                                                                                class="btn btn-light btn-icon"
                                                                                                                id="dropdownMenuLink15"
                                                                                                                data-bs-toggle="dropdown"
                                                                                                                aria-expanded="true">
                                                                                                                <i
                                                                                                                    class="ri-equalizer-fill"></i>
                                                                                                            </a>
                                                                                                            <ul class="dropdown-menu dropdown-menu-end"
                                                                                                                aria-labelledby="dropdownMenuLink15">
                                                                                                                <li>
                                                                                                                    <a class="dropdown-item"
                                                                                                                        @click="MostrarArchivoContrato(item.url,item.extension)">
                                                                                                                        <i
                                                                                                                            class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                                                                                    </a>
                                                                                                                </li>
                                                                                                                <li>
                                                                                                                    <a class="dropdown-item"
                                                                                                                        :href='item.url'
                                                                                                                        target="_blank"
                                                                                                                        rel="noopener noreferrer">
                                                                                                                        <i
                                                                                                                            class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar
                                                                                                                    </a>
                                                                                                                </li>
                                                                                                                <li>
                                                                                                                    <a class="dropdown-item"
                                                                                                                        v-show="BtnMostrarOrdenCarpeta"
                                                                                                                        @click="eliminarArchivoModuloRadicado(item.id, 'orden')">
                                                                                                                        <i
                                                                                                                            class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
                                                                                                                    </a>
                                                                                                                </li>
                                                                                                            </ul>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>

                                                                                                <tr
                                                                                                    v-for="item in listarAdjuntosIngenierias">
                                                                                                    <td>
                                                                                                        <div
                                                                                                            class="d-flex align-items-center">
                                                                                                            <div
                                                                                                                class="avatar-sm">
                                                                                                                <div
                                                                                                                    class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                                                    <i class="ri-file-pdf-fill"
                                                                                                                        v-if="item.extension === 'pdf'  || item.extension === 'PDF'"
                                                                                                                        style="color: red;"></i>
                                                                                                                    <i class="ri-video-line"
                                                                                                                        v-else-if="item.extension === 'mp4'"
                                                                                                                        style="color: yellow;"></i>
                                                                                                                    <i class="ri-file-excel-fill"
                                                                                                                        v-else-if="item.extension === 'xlxs' || item.extension === 'xls' || item.extension === 'xlsm' "
                                                                                                                        style="color: green;"></i>
                                                                                                                    <i class="ri-folder-fill"
                                                                                                                        v-else-if="item.extension === 'docx'"
                                                                                                                        style="color: blue;"></i>
                                                                                                                    <i class="ri-image-2-fill"
                                                                                                                        v-else-if="item.extension === 'png' || item.extension === 'jpg' || item.extension === 'jpeg'"
                                                                                                                        style="color: blue;"></i>
                                                                                                                    <i class="ri-folder-zip-line"
                                                                                                                        v-else-if="item.extension === 'zip' || item.extension === 'rar'"
                                                                                                                        style="color: blue;"></i>
                                                                                                                    <i class="ri-file-ppt-fill"
                                                                                                                        v-else-if="item.extension === 'ppt' || item.extension === 'pptx'"
                                                                                                                        style="color: orange;"></i>
                                                                                                                    <i class="ri-file-word-fill"
                                                                                                                        v-else-if="item.extension === 'doc'"
                                                                                                                        style="color: blue;"></i>
                                                                                                                    <i class="ri-file-excel-fill"
                                                                                                                        v-else-if="item.extension === 'xlsx'"
                                                                                                                        style="color: green;"></i>
                                                                                                                    <i class="ri-file-text-fill"
                                                                                                                        v-else-if="item.extension === 'txt'"></i>
                                                                                                                    <i class="ri-file-download-line"
                                                                                                                        v-else-if="item.extension === 'dwg'"></i>
                                                                                                                    <i class="ri-file-unknown-fill"
                                                                                                                        v-else></i>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div
                                                                                                                class="ms-3 flex-grow-1">
                                                                                                                <h5
                                                                                                                    class="fs-14 mb-0">
                                                                                                                    <a href="javascript:void(0)"
                                                                                                                        class="text-dark"
                                                                                                                        @click="MostrarArchivoContrato(item.url,item.extension)">@{{ item.nombre }}</a>
                                                                                                                </h5>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td>@{{ item.extension }}
                                                                                                        File</td>
                                                                                                    <td>@{{ item.tamanomb }}
                                                                                                        MB</td>
                                                                                                    <td>@{{ item.fechaVigencia }}
                                                                                                    </td>
                                                                                                    <td>
                                                                                                        <div
                                                                                                            class="dropdown">
                                                                                                            <a href="javascript:void(0);"
                                                                                                                class="btn btn-light btn-icon"
                                                                                                                id="dropdownMenuLink15"
                                                                                                                data-bs-toggle="dropdown"
                                                                                                                aria-expanded="true">
                                                                                                                <i
                                                                                                                    class="ri-equalizer-fill"></i>
                                                                                                            </a>
                                                                                                            <ul class="dropdown-menu dropdown-menu-end"
                                                                                                                aria-labelledby="dropdownMenuLink15">
                                                                                                                <li>
                                                                                                                    <a class="dropdown-item"
                                                                                                                        @click="MostrarArchivoContrato(item.url,item.extension)">
                                                                                                                        <i
                                                                                                                            class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                                                                                    </a>
                                                                                                                </li>
                                                                                                                <li>
                                                                                                                    <a class="dropdown-item"
                                                                                                                        :href='item.url'
                                                                                                                        target="_blank"
                                                                                                                        rel="noopener noreferrer">
                                                                                                                        <i
                                                                                                                            class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar
                                                                                                                    </a>
                                                                                                                </li>
                                                                                                                <li>
                                                                                                                    <a class="dropdown-item"
                                                                                                                        v-show="BtnMostrarOrdenCarpeta && registroRadicado.gestionCompras==0"
                                                                                                                        @click="eliminarArchivoModuloRadicado(item.id, 'orden')">
                                                                                                                        <i
                                                                                                                            class="ri-eye-fill me-2 align-bottom text-muted"></i>Eliminar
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
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="simplebar-placeholder"
                                                                style="width:382px; height:570px;"></div>
                                                        </div>
                                                        <div class="simplebar-track simplebar-horizontal"
                                                            style="visibility:hidden;">
                                                            <div class="simplebar-scrollbar"
                                                                style="width: 0px; display: none;"></div>
                                                        </div>
                                                        <div class="simplebar-track simplebar-vertical"
                                                            style="visibility:visible;">
                                                            <div class="simplebar-scrollbar"
                                                                style="height: 438px; transform: translate3d(0px, 62px, 0px); display: block;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div><!-- end cardbody -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="project-solicitudes" role="tabpanel">
                                    <!--<div id="listado-principal-solicitud">
                                                <div class="card mb-1">
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
                                                                    <li role="presentation" class="nav-item">
                                                                        <a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab" aria-selected="false" tabindex="-1" class="nav-link All py-3" :class="{ active: tabActivo == 'todos' }" @click="CambiarTab('todos')">
                                                                            <i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos &nbsp;
                                                                            <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="solicitudes_materialesold.length || 0"></span>
                                                                        </a>
                                                                    </li>
                                                                    <li role="presentation" class="nav-item">
                                                                        <a id="creado" data-bs-toggle="tab" href="#home1creado" role="tab" aria-selected="false" tabindex="-1" class="nav-link All py-3" :class="{ active: tabActivo == 'creado' }" @click="CambiarTab('creado')">
                                                                            <i class="ri-add-circle-line me-1 align-bottom"></i>&nbsp;Creado &nbsp;
                                                                            <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="solicitudes_materialesold.filter(item => item.estado == 1).length"></span>
                                                                        </a>
                                                                    </li>
                                                                    <li role="presentation" class="nav-item">
                                                                        <a id="en_proceso" data-bs-toggle="tab" href="#home3en_proceso" role="tab" aria-selected="false" tabindex="-1" class="nav-link All py-3" :class="{ active: tabActivo == 'en_proceso' }" @click="CambiarTab('en_proceso')">
                                                                            <i class="ri-time-line me-1 align-bottom"></i>&nbsp;En Proceso &nbsp;
                                                                            <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="solicitudes_materialesold.filter(item => item.estado == 2).length" ></span>
                                                                        </a>
                                                                    </li>
                                                                    <li role="presentation" class="nav-item">
                                                                        <a id="gestionado" data-bs-toggle="tab" href="#home3gestionado" role="tab" aria-selected="false" tabindex="-1" class="nav-link All py-3" :class="{ active: tabActivo == 'gestionado' }" @click="CambiarTab('gestionado')">
                                                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Gestionado &nbsp;
                                                                            <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="solicitudes_materialesold.filter(item => item.estado == 3).length" ></span>
                                                                        </a>
                                                                    </li>
                                                                    <li role="presentation" class="nav-item">
                                                                        <a id="gestionado" data-bs-toggle="tab" href="#home3gestionado" role="tab" aria-selected="false" tabindex="-1" class="nav-link All py-3" :class="{ active: tabActivo == 'finalizado' }" @click="CambiarTab('finalizado')">
                                                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Finalizado &nbsp;
                                                                            <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="solicitudes_materialesold.filter(item => item.estado == 4).length" ></span>
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="col-2 d-flex align-items-center justify-content-end pe-4">

                                                            <button type="button" class="btn  btn-primary shadow-none" @click="MostrarFiltros()"><i class="ri-filter-line align-bottom fs-14"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card mb-1 p-3" id="filtros" v-show="mostrarFiltros">
                                                    <div class="row">
                                                        <div class="col">
                                                            <label class="label-control">Buscar</label>
                                                            <div class="search-box">
                                                                <input type="text" class="form-control search" id="txt_busqueda_solicitud" placeholder="Buscar Solicitud" @keyup="BuscarSolicitud()">
                                                                <i class="ri-search-line search-icon"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card">
                                                    <div class="card-body px-1 pt-0" style="margin-left: 0px !important; margin-right: 0px !important;">
                                                        <div class="row border-bottom mx-1 px-0 ">
                                                            <div class="col-1 mt-2 py-2 d-flex align-items-center"  style="left: 0">
                                                                <h6 class="mb-0">Consecutivo</h6>
                                                            </div>
                                                            <div class="col-2 mt-2 py-2  d-flex align-items-center">
                                                                <h6 class="mb-0">Fecha Creación</h6>
                                                            </div>
                                                            <div class="col-3 mt-2 py-2  d-flex align-items-center justify-content-center">
                                                                <h6 class="mb-0" >Orden Producción</h6>
                                                            </div>
                                                            <div class="col-2 mt-2 py-2  d-flex align-items-center justify-content-center">
                                                                <h6 class="mb-0" >Estado</h6>
                                                            </div>
                                                            <div class="col-3 mt-2 py-2  d-flex align-items-center">
                                                                <h6 class="mb-0" >Solicitante</h6>
                                                            </div>
                                                            <div class="col-1 mt-2 py-2  d-flex align-items-center justify-content-center" >
                                                                <h6 class="mb-0" >Recibido</h6>
                                                            </div>
                                                        </div>
                                                        <div class="row border-bottom card-radicado mx-1 px-0 d-flex align-items-center" v-for="(item, index) in solicitudes_materiales" @click="MostrarSolicitudMaterial(item.id)" style="cursor: pointer;">
                                                            <div class="col-1 d-flex align-items-center py-2" >
                                                                <h5 class="fs-13 text-truncate my-2 text-info" v-text="item.consecutivo"></h5>
                                                            </div>
                                                            <div class="col-2 d-flex align-items-center py-2" >
                                                                <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="convertirFechaMostrar(item.fecha)"></p>
                                                            </div>

                                                            <div class="col-3 d-flex align-items-center justify-content-center py-2" >
                                                                <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="item.orden_produccion"></p>
                                                            </div>
                                                            <div class="col-2 d-flex align-items-center justify-content-center py-2" >
                                                                <span class="badge bg-soft-info my-2  text-info" v-show="item.estado == 1">Creado</span>
                                                                <span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 2">En proceso</span>
                                                                <span class="badge bg-soft-primary my-2 text-primary" v-show="item.estado == 3">Gestionado</span>
                                                                <span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 4">Finalizado</span>
                                                            </div>
                                                            <div class="col-3 d-flex align-items-center py-2" >
                                                                <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="item.nombre_solicitante"></p>
                                                            </div>
                                                            <div class="col-1 d-flex align-items-center justify-content-center py-2"  >
                                                                <span class="badge bg-light text-dark my-2 " v-show="item.is_recibido == 0">Pendiente</span>
                                                                <span class="badge bg-success my-2 " v-show="item.is_recibido == 1">Recibido</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>-->
                                    <div id="listado-detalles-solicitud">
                                        <!--<div class="card mb-1">
                                                    <div class="card-header py-2 d-flex align-items-center">
                                                        <a @click="VolverListadoSolicitudes()"
                                                            class="d-flex align-items-center text-muted fs-14 me-auto"
                                                            style="cursor:pointer;">
                                                            <i class="ri ri-arrow-left-s-line fs-20"></i>
                                                            <span class="ms-1">Volver</span>
                                                        </a>

                                                        <button type="button"
                                                                class="btn btn-sm btn-soft-success me-2"
                                                                @click="ExportSolicitudMaterialesExcel(registroSolicitud, solicitudes_materiales_lines)">
                                                                <i class="ri-file-excel-line fs-13 align-middle me-1"></i> Generar Excel
                                                        </button>
                                                        <button type="button"
                                                                class="btn btn-sm btn-soft-danger"
                                                                @click="GenerarPDFMateriales(registroSolicitud, solicitudes_materiales_lines)">
                                                                <i class="ri-file-pdf-line fs-13 align-middle me-1"></i> Generar PDF
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card mb-1" style="position: sticky; top: 0; z-index: 11;">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class=" col-2 align-content-center" >
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0" >Consecutivo No:</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <h5 class="fs-13 text-truncate mb-2 text-info" v-text="registroSolicitud.consecutivo"></h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="align-content-center col-2">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0">Fecha Creación:</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="convertirFechaMostrar(registroSolicitud.fecha)"></p>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class=" align-content-center col-3">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0">Orden Producción:</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="registroSolicitud.orden_produccion"></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class=" align-content-center col-2">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0">Estado</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <span class="badge bg-soft-info my-2  text-info" v-show="registroSolicitud.estado == 1">Creado</span>
                                                                        <span class="badge bg-soft-warning my-2 text-warning" v-show="registroSolicitud.estado == 2">En proceso</span>
                                                                        <span class="badge bg-soft-primary my-2 text-primary" v-show="registroSolicitud.estado == 3">Gestionado</span>
                                                                        <span class="badge bg-soft-success my-2 text-success" v-show="registroSolicitud.estado == 4">Finalizado</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class=" align-content-center col-3">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0">Solicitante:</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="registroSolicitud.nombre_solicitante"></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>-->
                                                <div class="card mb-1" style="position: sticky; top: 0; z-index: 11;">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class=" col-2 align-content-center">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0">Consecutivo No</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <h5 class="fs-13 text-truncate mb-2 text-info">001</h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="align-content-center col-2">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0">Fecha</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0">29 SEP 2025</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="align-content-center col-2">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0">Radicado</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <h5 class="fs-13 text-truncate mb-2 text-info">	1020042011</h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class=" align-content-center col-3">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0">Obra</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" >Hennabitat</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class=" align-content-center col-2">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0">Solicitante</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                                            >ADRIANO ANAYA</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class=" align-content-center col-1">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <h6 class="mb-0">Estado</h6>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <span class="badge bg-soft-warning my-2  text-warning">En Proceso</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                        <div class="card">
                                            <div class="card-header border-bottom-dashed"
                                                style="position: sticky; top: 0; z-index: 10;">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <h3 class="card-title mb-0">Materiales Solicitados</h3>
                                                    {{-- <button type="button" class="btn btn-success"
                                                        @click="EnviarMaterialSeleccionado()"
                                                        v-show="solicitudes_materiales_linesold.filter(item => item.seleccionado == true).length > 0">
                                                        <i class="ri-check-line me-1 align-middle"></i>Enviar Material
                                                        <span class="badge bg-danger align-middle rounded-pill ms-1"
                                                            v-text="solicitudes_materiales_linesold.filter(item => item.seleccionado == true).length"></span>
                                                    </button> --}}
                                                </div>
                                            </div>
                                            <div class="card-body px-1 py-0"
                                                style="margin-left: 0px !important; margin-right: 0px !important;">

                                                <div class="row border-bottom border-bottom-dashed">
                                                    <div class="col-12 my-2 ">
                                                        <div class="search-box px-1 mx-1">
                                                            <input type="text" class="form-control search"
                                                                id="txt_busqueda_material" placeholder="Buscar Material"
                                                                @keyup="BuscarMaterial()">
                                                            <i class="ri-search-line search-icon"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom mx-1 px-0 mt-2"
                                                    style="position: sticky; top: 0; z-index: 9;">
                                                    <div class="col-2 mt-2 py-2" style="left: 0">
                                                        <div class="row">
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center px-0">
                                                                <div class="form-check mt-0">
                                                                    <input class="form-check-input check-tamano"
                                                                        type="checkbox">
                                                                </div>
                                                            </div>
                                                            <div class="col-10 d-flex align-items-center">
                                                                <h6 class="mb-0">Referencia</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4 mt-2 py-2" style="left: 0">
                                                        <h6 class="mb-0">Material</h6>
                                                    </div>
                                                    <div class="col-1 mt-2 py-2 text-end">
                                                        <h6 class="mb-0">Solicitado</h6>
                                                    </div>
                                                    <div class="col-1 mt-2 py-2 text-end">
                                                        <h6 class="mb-0">Entregado</h6>
                                                    </div>
                                                    <div class="col-2 mt-2 py-2 text-center">
                                                        <h6 class="mb-0">Mercado</h6>
                                                    </div>
                                                    <div class="col-1 mt-2 py-2 text-center">
                                                        <h6 class="mb-0">Estado</h6>
                                                    </div>
                                                    <div class="col-1 mt-2 py-2 text-center">
                                                        <h6 class="mb-0">Acciones</h6>
                                                    </div>
                                                </div>
                                                <!--<div class="row border-bottom  d-flex align-items-center card-radicado mx-1 px-0" v-for="(item, index) in solicitudes_materiales_lines">
                                                            <div class="col-3 py-2">
                                                                <div class="row">
                                                                    <div class="col-2 d-flex  justify-content-center px-0">
                                                                        <div class="form-check mt-0" v-show="item.estado == 1 || item.estado == 2">
                                                                            <input class="form-check-input check-tamano" v-model="item.seleccionado" type="checkbox" @change="SeleccionarMaterial(item)">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-10 d-flex">
                                                                        <h5 class="fs-13 text-truncate my-2 text-info" v-text="item.referencia"></h5>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-3 py-2">
                                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="item.descripcion"></p>
                                                            </div>
                                                            <div class="col-2 py-2">
                                                                <div class="row ">
                                                                    <div class="col-6 text-center">
                                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(item.cantidad)"></p>
                                                                    </div>
                                                                    <div class="col-6 text-center" v-if="registroSolicitud.estado != 3 && registroSolicitud.estado != 4">
                                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(item.cantidad_pendiente)"></p>
                                                                    </div>
                                                                    <div class="col-6 text-center" v-if="registroSolicitud.estado == 3 || registroSolicitud.estado == 4">
                                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(item.cantidad_gestionado)"></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-1 py-2 px-1 text-center" v-if="registroSolicitud.estado != 3 && registroSolicitud.estado != 4">
                                                                <div class="input-step-wrapper" v-if="item.estado != 3 && item.estado != 4">
                                                                    <div class="input-step d-flex justify-content-center align-items-center w-100" style="margin: 0 auto;">
                                                                        <button type="button" class="minus" style="font-size: 19px;" @click="CambiarValorCantidad(item,'restar')">–</button>
                                                                            <input type="text" class="product-quantity mx-1 w-100 formato-miles" style="text-align: center; font-size: 14px;" min="0" :id="'txt_cantidad_enviar' + item.id"  @focus="$event.target.select()" @input="ValidarCantidad(item)">
                                                                        <button type="button" class="plus" style="font-size: 19px;" @click="CambiarValorCantidad(item,'sumar')">+</button>
                                                                    </div>
                                                                </div>
                                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-if="item.estado == 3 && item.estado == 4" v-text="FormatearNumeroMostrar(item.cantidad_enviar)"></p>
                                                            </div>
                                                            <div class="col-1 py-2 px-1 text-center" v-if="registroSolicitud.estado == 3 || registroSolicitud.estado == 4">
                                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(item.cantidad_confirmada)"></p>
                                                            </div>
                                                            <div class="col-1 py-2 px-1 text-center">
                                                                <span class="badge bg-soft-info my-2  text-info" v-show="item.estado == 1">Creado</span>
                                                                <span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 2">En proceso</span>
                                                                <span class="badge bg-soft-primary my-2 text-primary" v-show="item.estado == 3">Gestionado</span>
                                                                <span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 4">Finalizado</span>
                                                            </div>
                                                            {{-- <div class="col-2 py-2 text-center">
                                                    <button type="button" class="btn btn-soft-success" @click="EnviarMaterial(item)"><i class="ri-check-line me-1 align-middle"></i>Enviar</button>
                                                    <button type="button" v-show="item.solicitudes_materiales_lines_detalles.length > 0" class="btn btn-soft-dark py-1" @click="VerDetalles(item)" ><i class="ri-eye-line me-1 align-middle fs-18"></i></button>
                                                </div> --}}
                                                            <div class="col-2 py-2 text-center">
                                                                <div class="d-flex justify-content-center gap-2">
                                                                    <button type="button" :style="{
                                                                        visibility: item.estado == 1 || item.estado ==
                                                                            2 ?
                                                                            'visible' : 'hidden'
                                                                    }" class="btn btn-sm btn-soft-success" @click="EnviarMaterial(item)">
                                                                        <i class="ri-check-line me-1 align-middle fs-14"></i>Enviar
                                                                    </button>
                                                                    <button type="button" :style="{
                                                                        visibility: item
                                                                            .solicitudes_materiales_lines_detalles
                                                                            .length > 0 ? 'visible' : 'hidden'
                                                                    }" class="btn btn-sm btn-soft-dark" @click="VerDetalles(item)">
                                                                        <i class="ri-eye-line align-middle fs-18"></i
                                                                    </button>
                                                                </div>

                                                            </div>
                                                        </div>-->
                                                {{-- <div class="row border-bottom d-flex align-items-center card-radicado mx-1 px-0"
                                                    :class="item.ajustar ? 'bg-light' : ''"
                                                    v-for="item in solicitudes_materiales_lines">
                                                    <div class="col-3 py-2">
                                                        <div class="row">
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center px-0">
                                                                <div class="form-check mt-0">
                                                                    <input class="form-check-input check-tamano"
                                                                        type="checkbox">
                                                                </div>
                                                            </div>
                                                            <div class="col-10 d-flex">
                                                                <h5 class="fs-13 text-truncate my-2 text-info"
                                                                    v-text="item.referencia"></h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4 py-2">
                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                            v-text="item.descripcion"></p>
                                                    </div>
                                                    <div class="col-1 py-2 text-end">
                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                            v-text="FormatearNumeroMostrar(item.solicitado || 0)"></p>
                                                    </div>
                                                    <div class="col-1 py-2 text-end">
                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                            v-text="FormatearNumeroMostrar(item.entregado || 0)"></p>
                                                    </div>
                                                    <div class="col-1 py-2 text-end">
                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                            v-text="FormatearNumeroMostrar(item.mercado || 0)"></p>
                                                    </div>
                                                    <div class="col-2 py-2 text-center">
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button type="button" class="btn btn-sm btn-soft-warning"
                                                                v-show="!item.ajustar"
                                                                @click="AjustarMaterialMercado(item)"
                                                                data-bs-toggle="collapse"
                                                                :data-bs-target="'#collapseWithicon' + item.id"
                                                                :aria-expanded="item.ajustar"
                                                                :aria-controls="'collapseWithicon' + item.id"
                                                                >
                                                                <i class="ri-edit-box-line align-middle me-1"></i>Ajustar
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-soft-success"
                                                                v-show="!item.ajustar && item.mercado != item.solicitado" @click="MercarMaterialTotal(item)">
                                                                <i class="ri-checkbox-line align-middle me-1"></i>Total
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="collapse" :class="item.ajustar ? 'show' : ''"
                                                        :id="'collapseWithicon' + item.id">
                                                        <div class="card">
                                                            <div class="card-body py-2">
                                                                <div class="row border-bottom">
                                                                    <div class="col-1 mt-2 py-2" style="left: 0">
                                                                        <h6 class="mb-0">Const.</h6>
                                                                    </div>
                                                                    <div class="col-2 mt-2 py-2" style="left: 0">
                                                                        <h6 class="mb-0">Orden Producción</h6>
                                                                    </div>
                                                                    <div class="col-3 mt-2 py-2">
                                                                        <h6 class="mb-0">Solicitante</h6>
                                                                    </div>
                                                                    <div class="col-2 mt-2 py-2 text-end">
                                                                        <h6 class="mb-0">Solicitado</h6>
                                                                    </div>
                                                                    <div class="col-2 mt-2 py-2 text-end">
                                                                        <h6 class="mb-0">Entregado</h6>
                                                                    </div>
                                                                    <div class="col-2 mt-2 py-2 text-end">
                                                                        <h6 class="mb-0">Mercado</h6>
                                                                    </div>
                                                                </div>
                                                                <div class="row border-bottom"
                                                                    v-for="detalle in item.detalles">
                                                                    <div class="col-1 py-1 d-flex align-items-center">
                                                                        <p class="fs-13 text-truncate mb-0 text-muted"
                                                                            v-text="detalle.consecutivo"></p>
                                                                    </div>
                                                                    <div class="col-2 py-1 d-flex align-items-center">
                                                                        <p class="fs-13 text-truncate mb-0 text-muted"
                                                                            v-text="detalle.orden_produccion"></p>
                                                                    </div>
                                                                    <div class="col-3 py-1 d-flex align-items-center">
                                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                                            v-text="detalle.nombre_solicitante"></p>
                                                                    </div>
                                                                    <div
                                                                        class="col-2 py-1 d-flex align-items-center justify-content-end">
                                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                                            v-text="FormatearNumeroMostrar(detalle.solicitado || 0 )"></p>
                                                                    </div>
                                                                    <div
                                                                        class="col-2 py-1 d-flex align-items-center justify-content-end">
                                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                                            v-text="FormatearNumeroMostrar(detalle.entregado || 0 )"></p>
                                                                    </div>
                                                                    <div
                                                                        class="col-2 py-1 d-flex align-items-center justify-content-end">
                                                                        <input type="text"
                                                                            class="form-control text-end formato-miles" placeholder="Cantidad"
                                                                            :id="'txt_mercado_'+detalle.id+'_'+item.id">
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex justify-content-end mt-2">
                                                                    <button type="button"
                                                                        class="btn btn-light me-2"
                                                                        @click="item.ajustar = false">Cancelar</button>
                                                                    <button type="button"
                                                                        class="btn btn-success" @click="GuardarAjusteMaterial(item)">Guardar</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                                <div class="row border-bottom d-flex align-items-center card-radicado mx-1 px-0" v-for="item in solicitudes_materiales_lines">
                                                    <div class="col-2 py-2">
                                                        <div class="row">
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center px-0">
                                                                <div class="form-check mt-0">
                                                                    <input class="form-check-input check-tamano"
                                                                        type="checkbox">
                                                                </div>
                                                            </div>
                                                            <div class="col-10 d-flex">
                                                                <h5 class="fs-13 text-truncate my-2 text-info"
                                                                    v-text="item.referencia"></h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4 py-2">
                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                            v-text="item.descripcion"></p>
                                                    </div>
                                                    <div class="col-1 py-2 text-end">
                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                            v-text="FormatearNumeroMostrar(item.solicitado || 0)"></p>
                                                    </div>
                                                    <div class="col-1 py-2 text-end">
                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                            v-text="FormatearNumeroMostrar(item.entregado || 0)"></p>
                                                    </div>
                                                    <div class="col-2 py-2 ">
                                                        <div class="input-step-wrapper" v-show="item.habilitarMercar">
                                                            <div class="input-step d-flex justify-content-center align-items-center w-100"
                                                                style="margin: 0 auto;">
                                                                <button type="button" class="minus" style="font-size: 19px;"
                                                                    >-</button>
                                                                <input type="text"
                                                                    class="product-quantity mx-1 w-100 formato-miles"
                                                                    style="text-align: center; font-size: 14px;"
                                                                    :id="'txt_mercado_' + item.id"
                                                                    >
                                                                <button type="button" class="plus" style="font-size: 19px;"
                                                                    >+</button>
                                                            </div>
                                                        </div>
                                                        <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0 text-center"
                                                            v-text="FormatearNumeroMostrar(item.mercado || 0)" v-show="!item.habilitarMercar"></p>
                                                    </div>
                                                    <div class="col-1 py-2 text-center">
                                                        <span class="badge bg-soft-info  text-info" v-show="item.estado == 1">Creado</span>
                                                        <span class="badge bg-soft-warning text-warning" v-show="item.estado == 2">En Proceso</span>
                                                        <span class="badge bg-soft-success text-success" v-show="item.estado == 3">Entregado</span>
                                                    </div>
                                                    <div class="col-1 py-2 text-center">
                                                        <button class="btn btn-sm btn-soft-success" v-show="item.habilitarMercar" @click="GuardarMercado(item)"><i class="ri-checkbox-line align-middle me-1"></i>Guardar</buttom>
                                                        <button class="btn btn-sm btn-soft-warning" v-show="!item.habilitarMercar && item.entregado != item.solicitado" @click="item.habilitarMercar = true"><i class="ri-edit-box-line align-middle me-1"></i>Editar</buttom>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer">
                                                <div
                                                    class="align-items-center justify-content-between row text-center text-sm-start">
                                                    <div class="col-sm d-flex">
                                                        <div class="text-muted">
                                                            Mostrando <span class="fw-semibold">@{{ solicitudes_materiales_lines.length }}</span> Resultados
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

            <div tabindex="-1" id="canvasDetalleMaterial" aria-labelledby="offcanvasRightLabel"
                class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog"
                data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100 d-flex align-items-center justify-content-start">
                        <h5 id="offcanvasRightLabel" class="m-0">
                            Material - <span class="text-info" v-text="registroDetalle.referencia"></span>
                        </h5>
                    </div>
                    <button type="button" data-bs-dismiss="offcanvas" aria-label="Close"
                        class="btn-close text-reset"></button>
                </div>
                <div class="offcanvas-body px-3">
                    <div class="row">
                        <div class="col-12 px-2">
                            <table class="table align-middle  table-centered  mb-0">
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th scope="col" style="width: 199px;">Responsable</th>
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Cantidad</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in registroDetalle.solicitudes_materiales_lines_detalles">
                                        <td class="px-1">
                                            <div>
                                                <h5 class="fs-13 my-1"><a class="text-reset"
                                                        v-text="item.nombre_responsable"></a></h5>
                                            </div>
                                        </td>
                                        <td class="px-1">
                                            <div>
                                                <p class="text-muted fs-12 mb-1"
                                                    v-text="convertirFechaMostrar(item.fecha)"></p>
                                            </div>
                                        </td>
                                        <td class="px-1">
                                            <p class="text-muted text-center text-truncate fs-14 mb-0 text-uppercase px-0"
                                                v-text="FormatearNumeroMostrar(item.cantidad)"></p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-footer border-top">
                    <div class="p-2">
                    </div>
                </div>
            </div>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasReporteSemanal"
                aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100">
                        <h5 id="offcanvasRightLabel m-0">Reporte Semanal</h5>
                    </div>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body px-3">
                    {{-- <div class="row">
                    <div class="col-4 text-center">
                        <h6 class="text-muted  text-uppercase fw-semibold">Actividad</h6>
                    </div>
                    <div class="col-8 text-end">
                        <h6 class="text-muted  text-uppercase fw-semibold">Área X Cantidad</h6>
                    </div>
                </div>
                <div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box mt-3" v-for="(item, index) in reporteSemanalOpe" :key="index">
                    <div class="accordion-item shadow">
                        <h2 class="accordion-header" :id="'accordionHeader' + index">
                            <button class="accordion-button accordion-icon text-uppercase  d-flex align-items-center justify-content-start"
                                    type="button"
                                    :class="{'collapsed': !isAccordionActive(index)}"
                                    :aria-expanded="isAccordionActive(index)"
                                    @click="toggleAccordion(index)">  <!-- Evita que se cierre -->
                                @{{ item.nombre_actividad }}
                                <span class="ms-auto pe-3" v-text="formatearNumero(item.total)"></span>
                                <span v-if="isAccordionActive(index)" @click.stop="FiltrarOrdenesXActividad(item.ids_ordenes, null, null)" class="btn btn-sm btn-soft-primary px-1 py-0 me-1">
                                    <i class="ri-filter-line align-bottom fs-13"></i>
                                </span>
                            </button>
                        </h2>
                        <div :id="'accordionReporteSemanal' + index" class="accordion-collapse" :class="{'collapse': !isAccordionActive(index)}" :aria-labelledby="'accordionHeader' + index">
                            <div class="accordion-body px-2 pt-1">
                                <div class="accordion nesting2-accordion custom-icon custom-accordionwithicon accordion-border-box mt-2" v-for="(obra, obraIndex) in item.obras" :key="obraIndex">
                                    <div class="accordion-item shadow">
                                        <h2 class="accordion-header" :id="'accordionHeader' + obraIndex">
                                            <button class="accordion-button accordion-icon text-uppercase text-muted pe-3"
                                                :aria-expanded="isAccordionActiveObra(obraIndex)"
                                                :class="{'collapsed': !isAccordionActiveObra(obraIndex)}"
                                                @click="toggleAccordionObra(obraIndex)"
                                                >
                                                @{{ obra.nombre_obra }}
                                                <span class="ms-auto pe-3" v-text="formatearNumero(obra.total)"></span>
                                                <span class="btn btn-sm btn-soft-primary px-1 py-0" @click.stop="FiltrarOrdenesXActividad(item.ids_ordenes,obra.id_obra,null)"><i class="ri-filter-line   align-bottom fs-13"></i></span>
                                            </button>
                                        </h2>
                                        <div :id="'accordionReporteSemanal' + item.nombre_actividad + obraIndex" :class="{'collapse': !isAccordionActiveObra(obraIndex)}" class="accordion-collapse">
                                            <div class="accordion-body px-2 pt-1">
                                                <div class="accordion nesting4-accordion custom-icon custom-accordionwithicon accordion-border-box mt-2" v-for="(sistema, sistemaIndex) in obra.sistemas" :key="sistemaIndex">
                                                    <div class="accordion-item shadow">
                                                        <h2 class="accordion-header" :id="'accordionHeader' + sistemaIndex">
                                                            <button class="collapsed text-uppercase pe-2" type="button"
                                                                style="position: relative;display: flex;align-items: center;width: 100%;padding: var(--vz-accordion-btn-padding-y) var(--vz-accordion-btn-padding-x);font-size: .8125rem;color: var(--vz-accordion-btn-color);text-align: left;background-color: var(--vz-accordion-btn-bg);border: 0;border-radius: 0; overflow-anchor: none; transition: var(--vz-accordion-transition);">
                                                                @{{ sistema.nombre_sistema }}
                                                                <span class="ms-auto pe-3" v-text="formatearNumero(sistema.total)"></span>
                                                                <span class="btn btn-sm btn-soft-primary px-1 py-0" @click="FiltrarOrdenesXActividad(item.ids_ordenes,obra.id_obra,sistema.id_sistema)"><i class="ri-filter-line  align-bottom fs-13"></i></button>
                                                            </button>
                                                        </h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                    <comp-reporte-semanal v-if="mostrarComponenteSemanal" ref="compReporteSemanal"
                        :modulo="'compras'">
                    </comp-reporte-semanal>
                </div>
                <div class="offcanvas-footer border-top p-3 bg-light text-start">
                    <div class="row mb-2">
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label text-start fs-5 ps-4">Total</label>
                            </div>
                            <div class="col-6">
                                <p class="form-control-plaintext text-end mb-0 py-0 fs-5"
                                    v-text="formatearNumero(totalGeneral)"></p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="button"
                                class="btn btn-success w-100 d-flex justify-content-center align-items-center"
                                @click="exportarReporteSemanalOpe()"><i
                                    class="ri ri-file-excel-2-line"></i>&nbsp;Exportar</button>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css"
        integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css"> --}}
    <link href="{{ URL::asset('build/libs/@tarekraafat/autocomplete.js/css/autoComplete.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    <!-- quill css -->
    <link href="{{ URL::asset('build/libs/quill/quill.core.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/quill/quill.bubble.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/quill/quill.snow.css') }}" rel="stylesheet" type="text/css" />
    <!-- Layout config Js -->
    <script src="{{ URL::asset('build/js/layout.js') }}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ URL::asset('build/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ URL::asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ URL::asset('build/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ URL::asset('build/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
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

        .user-chat {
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

        .autoComplete_wrapper>input:hover {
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

        .folder-body:hover {
            background-color: #e6eff7
        }

        .iconorespuesta {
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
            max-height: calc(100vh - 200px);
            /* Puedes ajustar este valor según tus necesidades */
            overflow-y: auto;
        }

        .centered-text {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: gray;
            font-size: 24px;
            /* Puedes ajustar el tamaño según lo necesites */
        }

        .folder,
        .subfolder {
            list-style: none;
            /* Elimina las viñetas de los elementos li */
            padding: 0;
            /* Elimina el relleno predeterminado de la lista */
        }

        .check-tamano {
            width: 20px;
            height: 20px;
        }
    </style>
@stop

@section('js')
    <script src="{{ URL::asset('build/libs/@tarekraafat/autocomplete.js/autoComplete.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/dropzone/dropzone-min.js') }}"></script>
    <!-- chat init js -->
    <script src="{{ URL::asset('build/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js"
        integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ URL::asset('build/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js" crossorigin="anonymous"
        referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>
    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion_compras/tools.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion_compras/radicacion.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/tools.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/componentes/comp-card-main-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/componentessdk/comp-seguimiento.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/componentes/comp-adjuntos-respuestas.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/componentes/comp-adjuntos-seguimientos.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/componentes/comp-form-radicacion.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/componentes/comp-items-contratos.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/componentes/comp-items-radicados.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/radicacion/componentes/comp-seguimientos.js?v={{ config('app.app_version') }}"></script>

    <script src="/js/chats/visualizadores/comp-v-card-main-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/visualizadores/comp-v-card-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/visualizadores/comp-v-card-adjuntos-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/chats/visualizadores/comp-v-card-adjuntos-respuestas-chats.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-reporte-semanal.js?v={{ config('app.app_version') }}"></script>

    <script src="{{ URL::asset('build/js/app.js') }}"></script>
@stop
