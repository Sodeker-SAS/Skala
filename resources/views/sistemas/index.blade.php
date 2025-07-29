@extends('layouts.velzon.master')
@section('title', 'Sistemas')
@section('content_header')
    Listado Sistemas
@stop
@section('content')
    <div  id="app">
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
                        <iframe id="frame_vale" src="" frameborder="0"
                            style="width:100% !important;height: 100% !important;"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-soft-dark mt-3" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div> 
        </div>
        <!-- modal -->
        <div class="modal fade" id="modal_sistemas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Sistema</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Descripción</label>
                                <input type="text" v-model="registroSistemas.descripcion" class="form-control accion" placeholder="Ingrese Descripción" :disabled="btnMostrar == 'ver'">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Categoría</label>
                                <select class="form-control selectSistemas" id="sel_sistema_categoria" :disabled="btnMostrar == 'ver'">
                                    <option value="0">Seleccione...</option>
                                    <option v-for="categoria in sistemas_categorias" :value="categoria.id" v-text="categoria.descripcion" ></option>
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Grosor máx. (mm)</label>
                                <input type="text" id="txt_grosor_maximo" class="form-control accion" placeholder="Ingrese Grosor Máximo (mm)" :disabled="btnMostrar == 'ver'" >
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Adjunto</label>
                                <input v-show="editarAdjunto == true || (adjuntos_sistemas.length == 0 && btnMostrar != 'ver')" type="file" id="archivo_sistemas" name="archivo_sistemas" class="form-control accion mb-3" data-default-file accept=".pdf"/>
                                <p class="text-muted" v-show="adjuntos_sistemas.length == 0 && btnMostrar == 'ver'">Sin Adjunto</p>
                                <!-- <div id="archivo_link" class="mt-2"></div> -->
                                <div class="vstack gap-2 mt-0" v-show="((btnMostrar == 'ver' || btnMostrar == 'editar') && editarAdjunto == false) && adjuntos_sistemas.length > 0" >
                                    <div class="border rounded border-dashed p-2" v-for="role in adjuntos_sistemas">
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
                                                        <i class="ri-file-unknown-fill" v-else></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h5 class="fs-13 mb-1"><a href="#" @click="MostrarArchivoSistema(role.url_adjunto, role.nombre_adjunto)" class="text-body text-truncate d-block">@{{role.nombre_adjunto}}</a></h5>
                                                <!-- <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div> -->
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
                                                                <a class="dropdown-item" @click="MostrarArchivoSistema(role.url_adjunto,role.nombre_adjunto)">
                                                                    <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" :href='role.url_adjunto' download target="_blank" rel="noopener noreferrer">
                                                                    <i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar
                                                                </a>
                                                            </li>
                                                            <li v-show="btnMostrar == 'editar'" class="dropdown-divider"></li>
                                                            <li v-show="btnMostrar == 'editar'">
                                                                <a class="dropdown-item" @click="CambiarPdf()">
                                                                    <i class="ri-pencil-line me-2 align-bottom text-muted"></i>Editar
                                                                </a>
                                                            </li>
                                                            <li v-show="btnMostrar == 'editar'" class="dropdown-divider"></li>
                                                            <li>
                                                                <a class="dropdown-item" v-show="btnMostrar == 'editar'" @click="EliminarArchivoAdjunto(role.id_registro, role.url_adjunto)">
                                                                    <i class="ri-delete-bin-5-line me-2 align-bottom text-muted"></i>Eliminar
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
                        <div class="row ">
                            <div class="col-6 mb-3">
                                <label class="label-control">Lista Precio Ensamble</label>
                                <select id="sel_lista_precio_ensamble" class="form-control selectSistemas accion" style="width: 100%;">
                                    <option value="0">Seleccione...</option>
                                    <option v-for="lista_ensamble in precios_instalaciones_ensamble" :value="lista_ensamble.id" v-text="lista_ensamble.nombre"></option>
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="l mb-3abel-control">Item Ensamble</label>
                                <select id="sel_item_ensamble" class="form-control selectSistemas" style="width: 100%;" :disabled="registroSistemas.id_lista_ensamble == 0 || btnMostrar == 'ver'">
                                    <option value="0">Seleccione...</option>
                                    <option v-for="item_ensamble in precios_instalaciones_lines_ensamble" :value="item_ensamble.id" v-text="item_ensamble.titulo + ' - ' + FormatNumber(item_ensamble.valor)"></option>
                                </select>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-6 mb-3">
                                <label class="label-control">Lista Precio Instalación</label>
                                <select id="sel_lista_precio_instalacion" class="form-control selectSistemas accion" style="width: 100%;">
                                    <option value="0">Seleccione...</option>
                                    <option v-for="lista_instalacion in precios_instalaciones_instalacion" :value="lista_instalacion.id" v-text="lista_instalacion.nombre"></option>
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="label-control">Item Instalación</label>
                                <select id="sel_item_instalacion" class="form-control selectSistemas" style="width: 100%;" :disabled="registroSistemas.id_lista_instalacion == 0 || btnMostrar == 'ver'">
                                    <option value="0">Seleccione...</option>
                                    <option v-for="item_instalacion in precios_instalaciones_lines_instalacion" :value="item_instalacion.id" v-text="item_instalacion.titulo + ' - ' + FormatNumber(item_instalacion.valor)"></option>
                                </select>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-12 d-flex justify-content-between align-items-stretch w-100 mb-2">
                                <div class="col-9 d-flex align-items-center mt-0">
                                    <label class="form-label mb-0">Tipología</label>
                                </div>
                                <div class="col-3 d-flex align-items-end justify-content-end mt-0">
                                    <button v-show="btnMostrar != 'ver'" type="button" class="btn btn-sm btn-soft-success" @click="AgregarFila()"><i class="bx bx-plus"></i>&nbsp;Agregar</button>
                                </div>
                            </div>
                        </div>
                        <p v-show="registroSistemas.tipologias.length == 0 && btnMostrar == 'ver'" class="text-muted" >Sin Tipología</p>
                        <div v-show="registroSistemas.tipologias.length != 0" class="table-responsive" style="max-height: 37vh; overflow-y: auto;">
                            <table id="tabla_entrega" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                                <thead class="text-muted bg-light">
                                    <tr class="bg-light">
                                        <th scope="col" class="col">Descripción</th>
                                        <th v-if="btnMostrar != 'ver'" scope="col" class="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in registroSistemas.tipologias" :key="item.id">
                                        <td class="col">
                                            <input type="text" :id="'descripcion-' + item.id" class="form-control accion" placeholder="Ingrese Descripción">
                                        </td>
                                        <td v-if="btnMostrar != 'ver'" class="col" style="width: 5px; text-align: center; vertical-align: middle;">
                                            <!-- <button v-show="item.guardar == false" class="btn btn-soft-success btn-sm" style="margin-left: 10px;" @click="GuardarLineSistema(item.id)"><i class="ri-check-line "></i></button>
                                            <button v-show="item.guardar == true && btnMostrar != 'ver'" class="btn btn-soft-success btn-sm" style="margin-left: 10px; display: none;" @click="EditarLineSistema(item.id)"><i class="ri-pencil-line "></i></button> -->
                                            <button v-show="btnMostrar != 'ver'" class="btn btn-soft-danger btn-sm"  @click="EliminarFila(item.id)"><i class="ri-delete-bin-6-line "></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                        <button v-if="btnMostrar != 'ver' && btnMostrar != 'editar'" type="button" class="btn btn-success btn-sm"  @click="GuardarSistema()">Guardar</button>
                        <button v-if="btnMostrar == 'editar'" id="btn_actualizar" type="button" class="btn btn-success btn-sm" @click="ActualizarSistema()">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom-dashed">
                <div class="d-flex align-items-center">
                    <h3 class="card-title mb-0 flex-grow-1">Sistemas</h3>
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
                                <input type="text" class="form-control search" id="txt_busqueda_sistema" placeholder="Buscar" @input="BuscarSistema()">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div style="padding: 1%;" id="sistemas">
                <div id="table_sistemas" class="table-responsive">
                    <table id="tabla_sistemas" class="table table-hover table-sm nowrap dataTable mb-0 table-striped" style="border-collapse: collapse; border-spacing: 0px; width: 100%;">
                        <thead class = "text-muted bg-light">
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in sistemas">
                                <td class="text-uppercase" v-text="item.id" ></td>
                                <td class="text-uppercase" v-text="item.descripcion" ></td>
                                <td>
                                    <div class="hstack gap-3 fs-15">
                                        <a class="link-primary" @click="MostrarSistema(item.id, 'ver')"><i class=" ri-eye-line" style="cursor: pointer;"></i></a>
                                        <a class="link-primary" @click="MostrarSistema(item.id, 'editar')"><i class=" ri-pencil-line" style="cursor: pointer;"></i></a>
                                        <a class="link-danger" @click="EliminarSistema(item.id, item.url_adjunto)"><i class="ri-delete-bin-5-line" style="cursor: pointer;"></i></a>
                                        <!-- <a v-if="item.estado!=0" class="link-danger" @click="CambiarEstadoProcesos(item.id)"><i class="ri-close-circle-line" style="cursor: pointer;"></i></a> -->
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/css/dropify.min.css" />
@stop
@section('js')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
 {{-- librerias externas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/js/dropify.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>

<script src="/js/global.js?v={{ config('app.app_version') }}"></script> 
<script src="/js/sistemas/tools.js?v={{ config('app.app_version') }}"></script>
<script src="/js/sistemas/sistemas.js?v={{ config('app.app_version') }}"></script>
@stop