@extends('layouts.velzon.master')
@section('title', 'Ingeniería')
@section('content_header')
    Listado Ingeniería
@stop
@section('content')
<div id="app">
    <div id="pagina_principal">

        <div class="modal fade" id="modal_revision" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalgridLabel">Revisión de Ingeniería </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="" class="form-label">Material</label>
                                <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                    <select id="sel_material" class="select2Revisa accionRevisa form-control custom-select " style="width:100%; height:36px !important;">
                                        <option value="0">Seleccione...</option>
                                        <option value="1">SI</option>
                                        <option value="2">NO</option>
                                        <option value="3">N/A</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <label for="" class="form-label">Cristal</label>
                                <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                    <select id="sel_cristal" class="select2Revisa accionRevisa form-control custom-select " style="width:100%; height:36px !important;">
                                        <option value="0">Seleccione...</option>
                                        <option value="1">SI</option>
                                        <option value="2">NO</option>
                                        <option value="3">N/A</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row  mb-3">
                            <div class="col-6">
                                <label for="" class="form-label">Paneles / Laminas</label>
                                <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                    <select id="sel_paneles" class="select2Revisa accionRevisa form-control custom-select " style="width:100%; height:36px !important;">
                                        <option value="0">Seleccione...</option>
                                        <option value="1">SI</option>
                                        <option value="2">NO</option>
                                        <option value="3">N/A</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-6">
                                <label for="" class="form-label">Accesorios</label>
                                <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                    <select id="sel_accesorios" class="select2Revisa accionRevisa form-control custom-select " style="width:100%; height:36px !important;">
                                        <option value="0">Seleccione...</option>
                                        <option value="1">SI</option>
                                        <option value="2">NO</option>
                                        <option value="3">N/A</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row  mb-3">
                            <div class="col-6">
                                <label for="" class="form-label">Estructura</label>
                                <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                    <select id="sel_estructura" class="select2Revisa accionRevisa form-control custom-select " style="width:100%; height:36px !important;">
                                        <option value="0">Seleccione...</option>
                                        <option value="1">SI</option>
                                        <option value="2">NO</option>
                                        <option value="3">N/A</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <label for="" class="form-label">Detalles</label>
                                <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                    <select id="sel_detalles" class="select2Revisa accionRevisa form-control custom-select " style="width:100%; height:36px !important;">
                                        <option value="0">Seleccione...</option>
                                        <option value="1">SI</option>
                                        <option value="2">NO</option>
                                        <option value="3">N/A</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="row  mb-3">
                            <label for="" class="form-label">Correos</label>
                            <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                <select id="sel_correos" class="select2Revisa form-control custom-select " style="width:100%; height:36px !important;">
                                    <option value="0">Seleccione...</option>
                                    <option value="1">SI</option>
                                    <option value="2">NO</option>
                                    <option value="3">N/A</option>
                                </select>
                            </div>
                        </div> --}}
                        <div class="row mb-3">
                            <div>
                                <label for="" class="form-label">Observaciones</label>
                                <textarea name="" id="" cols="20" rows="5" class="accionRevisa form-control" v-model="registroRevisionIngenieria.observaciones"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="GuardarRevisionIngenieria()"><i class="fas fa-save"></i>&nbsp;Guardar</button>
                        <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="ModalResponsableRevisar" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalgridLabel">Finalizar </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row ">
                            <div class="col-md-12">
                                <label for="txt_nombre_obra" class="form-label">Seleccione encargado de ok ingeniería</label>
                                <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                    <select id="sel_responsable_revisa" class="select2Revisa2 form-control custom-select " style="width:100%; height:36px !important;">
                                        <option value="0">Seleccione...</option>
                                        <option v-for="reg in usuariosIngenieria" :value="reg.id">
                                            @{{ reg.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="ColocarFinalizaringenieria(registroRadicado.id)" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                        <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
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
                                {{-- <div class="col-md-12 mb-3">
                                    <div>
                                        <label for="txt_orden_produccion" class="form-label">Orden Producción</label>
                                        <input type="text" class="form-control" id="txt_orden_produccion" placeholder="Ingrese OP">
                                    </div>
                                </div> --}}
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
                        <button class="btn btn-sm btn-success" @click="guardarArchivoIngenieria()" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                        <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal_nuevo_archivo" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalgridLabel">Adjunto</h5>
                        <button type="button" class="btn-close"  @click="CerrarModalNuevosAdjuntos()" ></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <span class="text-muted">Agregar adjuntos</span>
                        </div>
                        <div class="dropzoneAjuntos border-dashed py-3"  style="border-color:rgb(236, 236, 236) !important;text-align: center;">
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
                        <div class="vstack gap-2  mt-3">
                            <div class="border rounded border-dashed p-2" v-for="adjunto in listaAdjuntosNuevos">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar-sm">
                                            <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                <i class="ri-file-pdf-fill" v-if="adjunto.extension === 'pdf'" style="color: red;"></i>
                                                <i class="ri-video-line" v-else-if="adjunto.extension === 'mp4'" style="color: yellow;"></i>
                                                <i class="ri-file-excel-fill" v-else-if="adjunto.extension === 'xlxs' || adjunto.extension === 'xls' || adjunto.extension === 'xlsm'" style="color: green;"></i>
                                                <i class="ri-folder-fill" v-else-if="adjunto.extension === 'docx'" style="color: blue;"></i>
                                                <i class="ri-image-2-fill" v-else-if="adjunto.extension === 'png' || adjunto.extension === 'jpg'" style="color: blue;"></i>
                                                <i class="ri-folder-zip-line" v-else-if="adjunto.extension === 'zip'" style="color: blue;"></i>
                                                <i class="ri-file-ppt-fill" v-else-if="adjunto.extension === 'ppt' || adjunto.extension === 'pptx'" style="color: orange;"></i>
                                                <i class="ri-file-word-fill" v-else-if="adjunto.extension === 'doc'" style="color: blue;"></i>
                                                <i class="ri-file-excel-fill" v-else-if="adjunto.extension === 'xlsx'" style="color: green;"></i>
                                                <i class="ri-file-text-fill" v-else-if="adjunto.extension === 'txt'"></i>
                                                <i class="ri-file-download-line" v-else-if="adjunto.extension === 'dwg'"></i>
                                                <i class="ri-mail-send-line" v-else-if="adjunto.extension === 'msg'"></i>
                                                <i class="ri-file-unknown-fill" v-else></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 overflow-hidden" style="cursor: pointer" @click="MostrarArchivoContrato(adjunto.url,adjunto.extension)">
                                        <h5 class="fs-13 mb-1"><a href="javascript:void(0)" class="text-body text-truncate d-block" :title="adjunto.nombre">@{{adjunto.nombre}}</a></h5>
                                        <div><span v-if="adjunto.tamanomb!=null" > @{{adjunto.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="d-flex gap-1">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class=" ri-more-2-line"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a style="cursor: pointer" class="dropdown-item" :href='adjunto.url' download target="_blank" rel="noopener noreferrer">
                                                            <i class="ri-window-line align-bottom me-2 text-muted"></i>Descargar
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a style="cursor: pointer" class="dropdown-item" @click="MostrarArchivoContrato(adjunto.url,adjunto.extension)">
                                                            <i class="ri-eye-line align-bottom me-2 text-muted"></i>Ver
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a style="cursor: pointer" class="dropdown-item" @click="EliminarAdjuntoNuevo(adjunto.id)" >
                                                            <i class="ri-delete-bin-line align-bottom me-2 text-muted"></i>Eliminar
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
                        <button type="button" class="btn btn-sm btn-light"  @click="CerrarModalNuevosAdjuntos()">Cerrar</button>
                        <button class="btn btn-sm btn-success" @click="ValidarListadoVidrio()" v-show="listaAdjuntosNuevos.length > 0" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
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
                        <iframe id="frame_vale" src="" frameborder="0"
                            style="width:100% !important;height: 100%;"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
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
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-participantes" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="exampleModalgridLabel">Participantes</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-4" v-show="Tipouser=='admin' || Tipouser=='lideringenieria'">
                            <label for="" class="form-label">Participante</label>
                            <div class="input-group d-flex">
                                <div class="col-10 pe-2">
                                    <select class="form-select select2Participantes" id="usuario-ingenieria-participante" aria-label="Example select with button addon">
                                        <option>Seleccione...</option>
                                        <option v-for="item in usuariosIngenieria" :value="item.id">@{{ item.name }}</option>
                                    </select>
                                </div>
                                <div class="col-2">
                                    <button class="btn btn-success" type="button" @click="AgregarParticipanteIngenieria()">Agregar</button>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-1" v-for="(item, index) in arrayResponsables">
                            <div class="avatar-xs flex-shrink-0 me-3">
                                <div
                                    class="avatar-title bg-soft-danger text-danger rounded-circle shadow">
                                    @{{ ObtenerPrimeraLetra(item.name)}}
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fs-13 mb-0"><a href="#" class="text-body d-block">  @{{ item.name}}</a>
                                </h5>
                                <span class="badge bg-success-subtle text-success" v-text="item.role_description">----- ROL USER ----</span>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="d-flex align-items-end gap-1" v-show="Tipouser=='admin' || Tipouser=='lideringenieria'" >
                                    <a title="Eliminar" class="link-danger" style="margin-inline: 5px; cursor: pointer; font-size: 5px;" @click="EliminarParticipante(item.id)">
                                        <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_suspender_radicado" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Suspender radicado</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="javascript:void(0);">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Responsable <span class="text-danger">*</span></label>
                                    <select class="form-select select2Responsables" id="usuario-responsable-suspension" aria-label="Responsable de la suspensión">
                                        <option value="">Seleccione...</option>
                                        <option v-for="item in responsablesSuspension" :value="item.id">@{{ item.name }}</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Motivo suspensión <span class="text-danger">*</span></label>
                                    <textarea rows="3" class="form-control" style="height: auto" placeholder="Ingrese motivo suspensión" v-model="registroSuspension.motivoSuspension"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer border-top-dashed" style="text-align: right">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        <button class="btn btn-sm btn-success" @click="SuspenderRadicado()"><i class="fas fa-save"></i>&nbsp;Suspender</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_finalizar_suspension" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Finalizar suspensión</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="border border-dashed rounded-3 p-3 mb-4" v-if="suspensionActiva">
                            <div class="d-flex align-items-center flex-wrap gap-2 pb-3 mb-3 border-bottom border-bottom-dashed">
                                <div class="flex-shrink-0 avatar-xs">
                                    <div class="avatar-title bg-soft-warning text-warning rounded-circle fs-16">
                                        <i class="ri-pause-circle-line"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-2 min-w-0">
                                    <h6 class="mb-0 fs-14">Suspendido @{{ DiasSuspendido(suspensionActiva.fecha_inicio) }}</h6>
                                    <small class="text-muted">Desde el @{{ formatoFechaSuspension(suspensionActiva.fecha_inicio) }}</small>
                                </div>
                                <div class="text-end min-w-0">
                                    <h6 class="mb-0 fs-14">Responsable</h6>
                                    <p class="text-muted">@{{ suspensionActiva.nombre_responsable || 'Sin definir' }}</p>
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-0 fs-14 ">Motivo</h6>
                                <p class="mb-0 text-muted" v-text="suspensionActiva.motivo_suspension"></p>
                            </div>
                        </div>
                        <form action="javascript:void(0);">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Decisión tomada <span class="text-danger">*</span></label>
                                    <textarea rows="3" placeholder="Ingrese decisión tomada" class="form-control" style="height: auto" v-model="registroFinalizarSuspension.decisionTomada"></textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Adjuntos <span class="text-muted">(opcional)</span></label>
                                    <div class="dropzoneAdjuntosSuspension border-dashed py-2" style="border-color:rgb(236, 236, 236) !important;border-width: 2px !important;text-align: center; border-radius: 8px !important;">
                                        <div class="fallback">
                                            <input name="file" type="file" multiple="multiple">
                                        </div>
                                        <div class="dz-message needsclick my-1">
                                            <div class="mb-1">
                                                <i class="text-muted ri-upload-cloud-2-fill" style="font-size: 30px; color: rgb(223, 223, 223)!important;"></i>
                                            </div>
                                            <h5 class="text-muted mb-0" style="font-size: 14px;">Arrastre y suelte los archivos aquí o haga clic</h5>
                                        </div>
                                    </div>
                                    <div class="vstack gap-2 mt-2" v-show="archivosSuspension.length > 0">
                                        <div class="border rounded border-dashed p-2"  v-for="archivo in archivosSuspension">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-2">
                                                    <i class="ri-attachment-2 fs-17 text-muted"></i>
                                                </div>
                                                <div class="flex-grow-1 min-w-0">
                                                    <h6 class="mb-0 text-truncate fs-13" :title="archivo.nombre" v-text="archivo.nombre"></h6>
                                                    <small class="text-muted">@{{ archivo.extension }} &middot; @{{ archivo.tamanomb }} MB</small>
                                                </div>
                                                <div class="flex-shrink-0 ms-2">
                                                    <a href="javascript: void(0);" class="link-danger" title="Quitar" @click="QuitarArchivoSuspension(archivo)">
                                                        <i class="ri-delete-bin-6-line fs-16"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <small class="text-muted">@{{ archivosSuspension.length }} archivo(s) &mdash; se guardan al habilitar o anular</small>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer border-top-dashed" style="text-align: right">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                        <button class="btn btn-sm btn-danger" @click="FinalizarSuspensionRadicado('anular')">
                            <i class="ri-close-circle-line align-bottom"></i>&nbsp;Anular
                            <span class="opacity-75">&rarr; No Aprobado</span>
                        </button>
                        <button class="btn btn-sm btn-success" @click="FinalizarSuspensionRadicado('habilitar')">
                            <i class="ri-play-circle-line align-bottom"></i>&nbsp;Habilitar
                            <span class="opacity-75" v-if="suspensionActiva">&rarr; @{{ NombreEstadoRadicado(suspensionActiva.estado_anterior) }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="div_main">
            <div class="row">
                {{-- ============================================================
                     INDICADORES ANTERIORES (reemplazados por las tarjetas de
                     abajo). Se dejan comentados como referencia.
                                <div class="col-xl-12" v-if="Tipouser != 'auxiliaringenieria' && !soloSuspensiones">
                    <div class="card crm-widget" style="margin-bottom: 10px !important;">
                        <div class="card-body p-0">
                            <div class="row row-cols-xxl-5 row-cols-md-5 row-cols-1 g-0">
                                <div class="col">
                                    <div class="py-2 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Metros</h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="mdi mdi-diameter-outline display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h4 class="mb-0"><span v-text="FormatearNumeros(contadores.suma_area)">197</span></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                                <div class="col">
                                    <div class="mt-3 mt-md-0 py-2 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Valor Total</h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="bx bx-dollar-circle display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h4 class="mb-0">$<span v-text="FormatearNumeros(contadores.suma_valor)">489.4</span></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                                <div class="col">
                                    <div class="mt-3 mt-md-0 py-2 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Pendientes</h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="ri-time-line display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h4 class="mb-0" v-text="contadores.suma_pendientes"></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                                <div class="col">
                                    <div class="mt-3 mt-md-0 py-2 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Programados</h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="bx bx-timer display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h4 class="mb-0" v-text="contadores.suma_programados"></h4>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                                <div class="col">
                                    <div class="mt-3 mt-md-0 py-2 px-3">
                                        <h5 class="text-muted text-uppercase fs-13">Cant. Mensual</h5>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="mdi mdi-file-table-box-multiple-outline display-6 text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h4 class="mb-0" v-text="contadores.suma_mensual">22</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- end col -->
                            </div><!-- end row -->
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->
                     ============================================================ --}}

                {{-- Indicadores de ingeniería: pendientes por programar (estado 1),
                     programados (estado 2) y el total de ambos. --}}
                <div class="col-xl-12" v-if="Tipouser != 'auxiliaringenieria' && !soloSuspensiones">
                    <div class="row g-2">

                        {{-- M² pendientes por programar --}}
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate" style="margin-bottom: 10px !important;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">M² Pendientes</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h5 class="text-warning fs-14 mb-0"><span v-text="porcentajeM2Pendientes.toFixed(1)">0</span> %</h5>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-3">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-2">
                                                <span v-text="FormatearNumeros(contadores.m2_pendientes)">0,00</span>
                                                <small class="text-muted fs-13">m²</small>
                                            </h4>
                                            <p class="mb-0">
                                                <span class="badge bg-soft-warning text-warning me-1"><span v-text="contadores.suma_pendientes">0</span> rad.</span>
                                                <span class="text-muted fs-12">$<span v-text="FormatearNumeros(contadores.valor_pendientes)">0,00</span></span>
                                            </p>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-soft-warning rounded fs-3">
                                                <i class="ri-time-line text-warning"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                        {{-- M² programados --}}
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate" style="margin-bottom: 10px !important;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">M² Programados</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h5 class="text-info fs-14 mb-0"><span v-text="porcentajeM2Programados.toFixed(1)">0</span> %</h5>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-3">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-2">
                                                <span v-text="FormatearNumeros(contadores.m2_programados)">0,00</span>
                                                <small class="text-muted fs-13">m²</small>
                                            </h4>
                                            <p class="mb-0">
                                                <span class="badge bg-soft-info text-info me-1"><span v-text="contadores.suma_programados">0</span> rad.</span>
                                                <span class="text-muted fs-12">$<span v-text="FormatearNumeros(contadores.valor_programados)">0,00</span></span>
                                            </p>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-soft-info rounded fs-3">
                                                <i class="bx bx-timer text-info"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                        {{-- Total en ingeniería = pendientes + programados --}}
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate" style="margin-bottom: 10px !important;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total en Ingeniería</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h5 class="text-primary fs-14 mb-0">100 %</h5>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-3">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-2">
                                                <span v-text="FormatearNumeros(m2TotalIngenieria)">0,00</span>
                                                <small class="text-muted fs-13">m²</small>
                                            </h4>
                                            <p class="mb-0">
                                                <span class="badge bg-soft-primary text-primary me-1"><span v-text="cantidadTotalIngenieria">0</span> rad.</span>
                                                <span class="text-muted fs-12">$<span v-text="FormatearNumeros(valorTotalIngenieria)">0,00</span></span>
                                            </p>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-soft-primary rounded fs-3">
                                                <i class="mdi mdi-diameter-outline text-primary"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                        {{-- Radicados que entraron a ingeniería en el mes en curso --}}
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate" style="margin-bottom: 10px !important;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Cant. Mensual</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-3">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-2" v-text="contadores.suma_mensual">0</h4>
                                            <p class="mb-0">
                                                <span class="text-muted fs-12">radicados del mes en curso</span>
                                            </p>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-soft-success rounded fs-3">
                                                <i class="mdi mdi-file-table-box-multiple-outline text-success"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                    </div><!-- end row -->
                </div><!-- end col -->
            </div>

            <div class="col-md-12 mb-2" style="text-align: right;" v-if="!soloSuspensiones">
                <button class="btn btn-soft-success" @click="ObtenerIdsExportarIngenieria()"><i class="fas fa-file-excel"></i>&nbsp;Exportar
                </button>
            </div>

            <div class="card">

                <div class="card-body border-bottom-dashed border-bottom">
                    <form>
                        <div class="row g-3">
                            <div :class="EstadoLista === 9 || EstadoLista === 11 || EstadoLista === 4 ? 'col-md-9' : 'col-md-12'">
                                <div class="search-box">
                                    <input type="text" class="form-control search" id="txt_busqueda_datatable"
                                        placeholder="Buscar" @keyup="busquedaTable()">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <div class="col-md-3" v-show="EstadoLista == 9 || EstadoLista == 11 || EstadoLista == 4">
                                <!-- <div class="input-group">
                                    <input type="text" id="text_rango_fechas" class="form-control border-0 dash-filter-picker shadow flatpickr-input active" data-provider="flatpickr" data-range-date="true" data-date-format="d M, Y" data-deafult-date="" readonly="readonly">
                                    <div class="input-group-text bg-primary border-primary text-white" @click="FiltrarRadicadosPorFecha()">
                                        <i class="ri-calendar-2-line"></i>
                                    </div>
                                </div> -->
                                <div class="input-group">
                                    <input type="text" id="text_rango_fechas" class="form-control border-0 dash-filter-picker shadow flatpickr-input active" data-provider="flatpickr" data-range-date="true" data-date-format="d M, Y" data-deafult-date="" readonly="readonly" v-model="fechas">
                                    <div class="input-group-text bg-primary border-primary text-white"  @click="FiltrarRadicadosPorFecha()" style="cursor: pointer">
                                        <i class="mdi mdi-calendar-search"></i>
                                    </div>
                                </div>
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </form>
                </div>
                <div style="padding: 0.5%;">
                    <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                        <li class="nav-item" role="presentation" @click="FiltrarRadicadosIngenieriaPorEstado('todos')" v-if="Tipouser != 'auxiliaringenieria' && !soloSuspensiones">
                            <a class="nav-link All py-3  nav_opcion" data-bs-toggle="tab" id="todos" href="#home1todos" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-time-line me-1 align-bottom"></i>&nbsp;Todos &nbsp;
                            </a>
                        </li>
                        {{-- @click="listar('pendientes')" --}}
                        <li class="nav-item" role="presentation" @click="FiltrarRadicadosIngenieriaPorEstado(1)" v-if="(Tipouser == 'admin' || Tipouser == 'lideringenieria' || Tipouser == 'liderproduccion' || Tipouser == 'asistenteproduccion') && !soloSuspensiones">
                            <a class="nav-link All py-3  nav_opcion  " data-bs-toggle="tab" id="pendientes_a" href="#home2pendientes" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-time-line me-1 align-bottom"  ></i>&nbsp;Pendientes &nbsp;
                                <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-show="contadorPendiente > 0 " v-text="contadorPendiente"></span>
                            </a>
                        </li>
                        {{-- @click="listar(null)" --}}
                        <li class="nav-item" role="presentation" @click="FiltrarRadicadosIngenieriaPorEstado(2)" v-if="Tipouser != 'auxiliaringenieria' && !soloSuspensiones">
                            <a class="nav-link All py-3 nav_opcion active show" data-bs-toggle="tab" id="All" href="#home3all" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-time-line me-1 align-bottom"  ></i>&nbsp;Programados &nbsp;
                            </a>
                        </li>
                        <li class="nav-item" role="presentation" @click="FiltrarRadicadosIngenieriaPorEstado(7)" v-if="Tipouser != 'auxiliaringenieria' && !soloSuspensiones">
                            <a class="nav-link All py-3 nav_opcion " data-bs-toggle="tab" id="home2" href="#home4home2" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-time-line me-1 align-bottom"  ></i>
                                    &nbsp;En proceso&nbsp;
                            </a>
                        </li>
                        <li class="nav-item" role="presentation" @click="FiltrarRadicadosIngenieriaPorEstado(10)" v-if="Tipouser != 'auxiliaringenieria'">
                            <a class="nav-link All py-3 nav_opcion" data-bs-toggle="tab" id="suspendidos_a" href="#home8suspendidos" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-pause-circle-line me-1 align-bottom"></i>
                                    &nbsp;Suspendidos&nbsp;
                            </a>
                        </li>
                        <li class="nav-item" role="presentation" @click="FiltrarRadicadosIngenieriaPorEstado(8)" v-if="Tipouser != 'auxiliaringenieria' && !soloSuspensiones">
                            <a class="nav-link All py-3  nav_opcion" data-bs-toggle="tab" id="home3" href="#home5home3" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-time-line me-1 align-bottom" ></i>&nbsp;Finalizado&nbsp;
                            </a>
                        </li>
                        <li class="nav-item" role="presentation"  @click="FiltrarRadicadosIngenieriaPorEstado(4)" v-if="!soloSuspensiones">
                            <a class="nav-link py-3 Delivered nav_opcion" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-thumb-up-line me-1 align-bottom"></i>&nbsp;Aprobado&nbsp;
                            </a>
                        </li>
                        <li class="nav-item" role="presentation" @click="FiltrarRadicadosIngenieriaPorEstado(9)" v-if="!soloSuspensiones">
                            <a class="nav-link All py-3  nav_opcion" data-bs-toggle="tab" id="planta" href="#home6planta" role="tab" aria-selected="false" tabindex="-1">
                                <i class="mdi mdi-hammer-screwdriver me-1 align-bottom"></i>&nbsp;Planta&nbsp;
                            </a>
                        </li>
                        <li class="nav-item" role="presentation" @click="FiltrarRadicadosIngenieriaPorEstado(11)" v-if="!soloSuspensiones">
                            <a class="nav-link All py-3  nav_opcion" data-bs-toggle="tab" id="despachados_a" href="#home8despachados" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-truck-line me-1 align-bottom"></i>&nbsp;Despachado&nbsp;
                            </a>
                        </li>
                        <li class="nav-item" role="presentation"  @click="FiltrarRadicadosIngenieriaPorEstado(6)" v-if="Tipouser != 'auxiliaringenieria' && !soloSuspensiones">
                            <a class="nav-link py-3 Delivered nav_opcion" data-bs-toggle="tab" id="no_aprobados_a" href="#home7noaprobados" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-thumb-down-line me-1 align-bottom"></i>
                                    &nbsp;No Aprobado&nbsp;
                            </a>
                        </li>
                    </ul>
                    <div class="" style="">
                        <table class="table dataTable table-hover mb-0 table-sm wrap" style="border-collapse: collapse; border-spacing: 0; width: 100%; padding-top: 0%" id="table_ingenierias">
                            <thead class="text-muted table-light">
                                <th>Código</th>
                                <th class="none">Fecha Rad.</th>
                                <th class="all" v-show="EstadoLista == 4 || EstadoLista == 9 || EstadoLista == 11">Fecha Ok.</th>
                                <th>Obra</th>
                                <th v-show="EstadoLista != 4 && EstadoLista != 9 && EstadoLista != 11">Total</th>
                                <th>Metros</th>
                                <th >Responsable</th>
                                <th v-show="EstadoLista != 4 && EstadoLista != 9 && EstadoLista != 11">Línea</th>
                                <th style="width: 95px">Valor</th>
                                <th>Estado</th>
                                <th class="all"></th>
                            </thead>
                            <tbody>
                                <tr v-for="item in  radicadosIngenieria" style="cursor: pointer">
                                    <td @click="MostrarRadicacion(item.id,'ver')" class="text-uppercase text-info fw-semibold"  v-text="item.codigo">-</td>
                                    <td @click="MostrarRadicacion(item.id,'ver')" v-text="formatoFecha(item.fechaRadicado)" style="width: 100px">-</td>
                                    <td @click="MostrarRadicacion(item.id,'ver')" v-text="formatoFecha(item.fechaOkIngenieria)" v-show="EstadoLista == 4 || EstadoLista == 9 || EstadoLista == 11" style="width: 100px">-</td>
                                    <td @click="MostrarRadicacion(item.id,'ver')" class="text-truncate" style="max-width: 300px" v-text="item.obra">-</td>
                                    <td @click="MostrarRadicacion(item.id,'ver')" v-text="item.dias_totales_ingenieria" v-show="EstadoLista != 4 && EstadoLista != 9 && EstadoLista != 11">-</td>
                                    <td @click="MostrarRadicacion(item.id,'ver')" v-text="milesNumerosConDecimales(item.suma_valor)"></td>
                                    <td @click="MostrarRadicacion(item.id,'ver')" v-if="item.nombresResponsables"><span v-text="item.nombresResponsables"></span></td>
                                    <td @click="MostrarRadicacion(item.id,'ver')" v-if="!item.nombresResponsables"><span>Sin definir</span></td>
                                    <td @click="MostrarRadicacion(item.id,'ver')" v-text="item.descripcionLineaIng" v-show="EstadoLista != 4 && EstadoLista != 9 && EstadoLista != 11"></td>
                                    <td @click="MostrarRadicacion(item.id,'ver')" class="" style="max-width: 200px;"><strong class="d-flex justify-content-end" v-text="milesNumerosConDecimales(item.valorRadicado)">5.507.330.578,00</strong></td>
                                    <td @click="MostrarRadicacion(item.id,'ver')" >
                                        <div class="badge text-info bg-soft-info fs-12" v-if="item.estado=='1'">CREADO</div>
                                        <div class="badge text-info  bg-soft-info fs-12" v-else-if="item.estado=='2'" >PROGRAMADO</div>
                                        <div class="badge text-warning  bg-soft-warning fs-12" v-else-if="item.estado=='3'" >PENDIENTE</div>
                                        <div class="badge text-success  bg-soft-success fs-12" v-else-if="item.estado=='4'" >OK INGENIERIA</div>
                                        <div class="badge text-warning  bg-soft-warning fs-12" v-else-if="item.estado=='7'">EN PROCESO</div>
                                        <div class="badge text-success  bg-soft-success fs-12" v-else-if="item.estado=='8'" >FINALIZADO</div>
                                        <div class="badge text-danger   bg-soft-danger fs-12" v-else-if="item.estado=='6'" >NO APROBADO</div>
                                        <div class="badge text-danger   bg-soft-danger fs-12" v-else-if="item.estado=='9'" >EN PLANTA</div>
                                        <div class="badge text-success  bg-soft-success fs-12" v-else-if="item.estado=='11'" >DESPACHADO</div>
                                        <div class="badge text-secondary bg-soft-secondary fs-12" v-else-if="item.estado=='10'" >SUSPENDIDO</div>
                                        <div class="badge text-infO bg-soft-info fs-12" v-else >CREADO</div>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <a class="" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="ri-more-2-line fs-16"></i>
                                            </a>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                <a class="dropdown-item" @click="Mostrar(item.id,'editar')" v-show="item.estado=='2' &&  (Tipouser=='admin' || Tipouser=='lideringenieria') " >Editar</a>
                                                <a class="dropdown-item" @click="ColocarEnProcesoIngenieria(item.id)"  v-if="item.estado=='2' && Tipouser != 'asistenteproduccion' && Tipouser != 'liderproduccion' ">Iniciar Actividad</a>
                                                <a class="dropdown-item" @click="AbrirModalSuspender(item.id)" v-if="(item.estado=='1' || item.estado=='2' || item.estado=='7') && (Tipouser=='liderproduccion' || Tipouser=='asistenteproduccion' || Tipouser=='admin')">Suspender</a>
                                                <a class="dropdown-item" @click="AbrirModalFinalizarSuspension(item.id)" v-if="item.estado=='10' && (Tipouser=='admin' || soloSuspensiones)">Finalizar Suspensión</a>
                                                <a class="dropdown-item" @click="obtenerPendienteRegistro(item.id)"  v-show="item.estado!='10' && (item.estado=='1' || Tipouser=='admin' || Tipouser=='lideringenieria')"  >Programar</a>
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
        {{-- resumen de radicacion --}}
        <div id="div_detalles_vista" style="display: none" >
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
                                                        <h4 class="fw-bold" style="cursor: pointer">
                                                            <i class="bx bx-left-arrow-alt" style="font-size: 20px;" ></i>
                                                            &nbsp;RADICADO @{{registroRadicadoData.codigoRadicado}}<span></span>
                                                        </h4>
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
                                                <div class="badge bg-info fs-12" v-if="registroRadicado.estado=='1'">CREADO</div>
                                                <div class="badge bg-info fs-12" v-else-if="registroRadicado.estado=='2'" >PROGRAMADO</div>
                                                <div class="badge bg-warning fs-12" v-else-if="registroRadicado.estado=='3'" >PENDIENTE</div>
                                                <div class="badge bg-success fs-12" v-else-if="registroRadicado.estado=='4'" >OK INGENIERIA</div>
                                                <div class="badge bg-warning fs-12" v-else-if="registroRadicado.estado=='7'">EN PROCESO</div>
                                                <div class="badge bg-success fs-12" v-else-if="registroRadicado.estado=='8'" >FINALIZADO</div>
                                                <div class="badge bg-danger fs-12" v-else-if="registroRadicado.estado=='6'" >NO APROBADO</div>
                                                <div class="badge bg-secondary fs-12" v-else-if="registroRadicado.estado=='10'" >SUSPENDIDO</div>
                                                <div class="badge bg-info fs-12" v-else >CREADO</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
                                <li class="nav-item" role="presentation" id="li_a_detalle">
                                    <a class="nav-link fw-semibold active show" id="txt_a_detalle" data-bs-toggle="tab" href="#project-overview" role="tab" aria-selected="true">
                                        Detalles
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#project-activities"
                                        role="tab" aria-selected="false" tabindex="-1">
                                        Seguimientos
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fw-semibold" data-bs-toggle="tab" @click="ClickFolder(2)" href="#project-documents"
                                        role="tab" aria-selected="false" tabindex="-1">
                                        Adjuntos
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#project-suspensiones"
                                        role="tab" aria-selected="false" tabindex="-1">
                                        Suspensiones
                                        <span class="badge bg-secondary align-middle rounded-pill ms-1" v-show="suspensiones.length > 0" v-text="suspensiones.length"></span>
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
                                    <div class="card mb-2">
                                        <div class="card-header">
                                            <div class="col-xs-4 col-sm-4	col-md-4 col-lg-4" style="float: left">
                                                <h4 class="card-title mb-0 flex-grow-1">Detalles</h4>
                                            </div>
                                            <div class="col-xs-8 col-sm-8	col-md-8 col-lg-8" style="float: left;text-align:right;">
                                                <button v-show="registroRadicado.estado=='2'" type="button" class="btn btn-soft-info btn-sm  waves-effect waves-light" @click="ColocarEnProcesoIngenieria(registroRadicado.id)" title="Iniciar">Iniciar Actividad</button>
                                                <button v-if="(registroRadicado.estado=='1' || registroRadicado.estado=='2' || registroRadicado.estado=='7') && (Tipouser=='liderproduccion' || Tipouser=='asistenteproduccion' || Tipouser=='admin')" type="button" class="btn btn-soft-danger btn-sm waves-effect waves-light" @click="AbrirModalSuspender(registroRadicado.id)" title="Suspender"><i class="ri-pause-circle-line align-bottom me-1"></i>Suspender</button>
                                                <button v-if="registroRadicado.estado=='10' && (Tipouser=='admin' || soloSuspensiones)" type="button" class="btn btn-soft-secondary btn-sm waves-effect waves-light" @click="AbrirModalFinalizarSuspension(registroRadicado.id)" title="Finalizar suspensión"><i class="ri-check-double-line align-bottom me-1"></i>Finalizar Suspensión</button>
                                                <button v-show="registroRadicado.estado==8 && registroRadicado.id_responsable_revisa_ingenieria!=null && (registroRadicado.id_responsable_revisa_ingenieria==idUsuarioDB || Tipouser == 'admin') " id="btn_no_aprobar" type="button" class="btn btn-soft-danger btn-sm waves-effect waves-light" @click="NoAprobar(registroRadicado.id)" title="Anular">No Aprobar</button>
                                                <button v-show="(registroRadicado.estado=='7' && (Tipouser=='ingenieria' || Tipouser == 'admin'))" type="button" class="btn btn-soft-warning btn-sm  waves-effect waves-light" @click="mostrarModalRevisa()" title="Finalizar">Finalizar</button>
                                                <button v-show="registroRadicado.estado=='8' && (registroRadicado.id_responsable_revisa_ingenieria==idUser || Tipouser == 'admin' || Tipouser == 'lideringenieria')" id="btn_ok_ingenieria" type="button" class="btn btn-soft-success btn-sm waves-effect waves-light" @click="ColocarOkingenieria(registroRadicado.id)" title="Ok Ingeniria">OK Ingenieria</button>
                                                {{-- v-if="registroRadicado.estado == 8" --}}
                                                <button type="button" class="btn btn-soft-success btn-sm  waves-effect waves-light" @click="AbrirModalRevision()" title="Ok Ingenieria" v-if="registroRadicado.estado == 4 || registroRadicado.estado == 8">Revisión</button>
                                                <button type="button" class="btn btn-soft-success btn-sm  waves-effect waves-light" @click="BajarRadicadoPlanta(registroRadicado.id)" title="Bajar Planta" v-if="(Tipouser == 'auxiliaringenieria' || Tipouser == 'admin' || Tipouser == 'lideringenieria' || Tipouser == 'asistenteproduccion') && registroRadicado.estado == '4'"><i class="ri-file-download-line align-bottom"></i>&nbsp;Bajar Planta</button>

                                                <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-show="Tipouser == 'admin' || Tipouser == 'lideringenieria' || Tipouser == 'liderproduccion' || Tipouser == 'asistenteproduccion'">
                                                    <span class="text-muted">
                                                        <i class="mdi mdi-dots-vertical align-middle fs-20"></i>
                                                    </span>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end" style="">
                                                    <a class="dropdown-item" @click='AnularRadicado(registroRadicado.id)' href="#">
                                                        <i class="ri-close-circle-line align-middle"></i>&nbsp;Anular
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="text-muted">
                                                <div class="row mb-2">
                                                    <div class="col-md-4">
                                                        <h6 class="mb-1 fw-semibold text-uppercase">Cliente </h6>
                                                        <p class="text-uppercase">@{{registroRadicadoData.cliente}}</p>
                                                    </div>
                                                    <div class="col-8">
                                                        <h6 class="mb-1 fw-semibold text-uppercase">Obra</h6>
                                                        <p class="text-uppercase">@{{registroRadicadoData.obra}}</p>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4">
                                                        <h6 class="mb-1 fw-semibold text-uppercase">Asesor </h6>
                                                        <p class="text-uppercase">@{{registroRadicadoData.asesor}}</p>
                                                    </div>
                                                    <div class="col-4">
                                                        <h6 class="mb-1 fw-semibold text-uppercase">Medido por</h6>
                                                        <p class="text-uppercase">@{{registroRadicadoData.medidoPor}}</p>
                                                    </div>
                                                    <div class="col-4">
                                                        <h6 class="mb-1 fw-semibold text-uppercase">Radicado por</h6>
                                                        <p class="text-uppercase">@{{registroRadicadoData.radicadoPor}}</p>
                                                    </div>
                                                    {{-- <div class="col-4">
                                                        <h6 class="mb-1 fw-semibold text-uppercase">Valor</h6>
                                                        <p class="text-uppercase">$ @{{milesNumerosConDecimales(registroRadicadoData.valor)}}</p>
                                                    </div> --}}
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-4">
                                                        <h6 class="mb-1 fw-semibold text-uppercase">Municipio</h6>
                                                        <p class="text-uppercase">@{{registroRadicadoData.municipio}}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <h6 class="mb-1 fw-semibold text-uppercase">Linea </h6>
                                                        <p class="text-uppercase">@{{registroRadicadoData.linea}}</p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <h6 class="mb-1 fw-semibold text-uppercase">Codigo Radicado </h6>
                                                        <p class="text-uppercase">@{{registroRadicadoData.codigoRadicado}}</p>
                                                    </div>
                                                </div>
                                                <h6 class="mb-1 fw-semibold text-uppercase">Descripción </h6>
                                                <p>@{{registroRadicadoData.descripcion}}</p>
                                            </div>
                                        </div>
                                        <!-- end card body -->
                                    </div>
                                    <!-- end card -->

                                    <div class="card mt-0 mb-2" v-show="!soloSuspensiones">
                                        <div class="card-header d-flex align-items-center">
                                            <h4 class="fs-13 mb-0" style="width: 150px">Cantidad Barras:</h4>
                                            <input type="number" class="form-control"  v-model="registroPintura.cantidadBarras" :disabled="registroPintura.cantidadBarras > 0 && registroPintura.estadoModificar == false">
                                            <button class="btn btn-soft-success btn-sm" style="margin-left: 5px" @click="guardarRegistroPintura()" v-show="(Tipouser != 'admin' || Tipouser != 'auxiliaringenieria') && registroPintura.estadoModificar == true"><i class="ri-check-line"></i></button>
                                            <button class="btn btn-soft-info btn-sm" style="margin-left: 5px" @click="registroPintura.estadoModificar = !registroPintura.estadoModificar" v-show="(Tipouser != 'admin' || Tipouser != 'auxiliaringenieria') && registroPintura.estadoModificar == false"><i class="ri-pencil-line"></i></button>
                                        </div>
                                    </div>


                                    {{-- ITEMS RADICACION REAL --}}
                                    <div class="card mb-0">
                                        <div class="card-header">
                                            <div class="col-6 d-flex" style="float: left; padding-top: 8px">
                                                <h4 class="fs-13 mb-0 flex-grow-1" style="width: 150px"> <i class="ri-list-check me-1 align-bottom"></i>&nbsp;Items <span class="text-muted fs-6 fw-normal" v-text="'('+itemsContratosRadicados.length+')'"></span></h4>
                                            </div>
                                            <div class="col-6" style="float: left;text-align:right;">
                                                <!-- Radio Buttons -->
                                                <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                                                    <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" checked="">
                                                    <label class="btn btn-sm btn-outline-secondary shadow-none" for="btnradio1" @click="NavegarOrdenesProduccion('items')">Items</label>

                                                    <!-- <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                                                    <label class="btn btn-sm btn-outline-secondary shadow-none" for="btnradio2" @click="NavegarOrdenesProduccion('ops')">OPS</label> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="team-list list-view-filter" id="items_radicado">
                                        <card-items-radicados
                                            v-for = "post in itemsContratosRadicados"
                                            v-if = "itemsContratosRadicados.length > 0"
                                            v-bind:key = "post.id"
                                            v-bind:item = post
                                            v-bind:idui = "post.id"
                                            v-bind:adjuntosop = "ordenes_produccion_adjuntos"
                                            v-bind:estadoradicado = "registroRadicado.estado"
                                            v-bind:sololectura = "soloSuspensiones"
                                            ref = "compItemsContratosRadicados"
                                        >
                                        </card-items-radicados>
                                    </div>


                                    <div id="ops_radicado" style="display: none">
                                        <comp-card-ordenes-produccion
                                            v-if="vistaOps"
                                            v-for="(item, index) in itemsContratosRadicados"
                                            :key="index"
                                            :item="item"
                                            :tipo-user="Tipouser"
                                            :sistemas-produccion="sistemasProduccion"
                                        >
                                        </comp-card-ordenes-produccion>
                                    </div>




                                </div>
                                <div class="col-3">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title mb-0 flex-grow-1">Participantes</h4>
                                        </div>
                                        <div class="card-body" id="div_responsable">
                                            <div class="d-flex align-items-center mt-1" v-for="(item, index) in arrayResponsables" @click="AbrirModalParticipantes()">
                                                <div class="avatar-xs flex-shrink-0 me-3">
                                                    <div
                                                        class="avatar-title bg-soft-danger text-danger rounded-circle shadow">
                                                        @{{ ObtenerPrimeraLetra(item.name)}}
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h5 class="fs-13 mb-0"><a href="#" class="text-body d-block">  @{{ item.name}}</a>
                                                    </h5>
                                                    <span class="badge bg-success-subtle text-success" v-text="item.role_description">----- ROL USER ----</span>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="d-flex align-items-end gap-1" v-show="(registro.idUsuarioCrea==idUsuario) || Tipouser=='admin' " >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end card body -->
                                    </div>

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
                                                                    <div class="text-muted" v-text="confirmaciones.mesOkComercial"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <h5 class="text-muted mt-0 mb-1 fs-13" v-text="convertirHora(confirmaciones.horaOkComercial)">12:00 am</h5>
                                                            <a href="#" class="text-reset fs-14 mb-0">Ok Comercial</a>
                                                            <div><!-- Nuevo contenedor para el distintivo -->
                                                                <div class="badge bg-success-subtle text-success" v-if="confirmaciones.ok_comercial_automatico == 1">Automático</div>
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
                                                                    <h5 class="mb-0 fs-13" v-text="convertirADosDigitos(confirmaciones.diaOkTecnico)">25</h5>
                                                                    <div class="text-muted" v-text="confirmaciones.mesOkTecnico"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <h5 class="text-muted mt-0 mb-1 fs-13">@{{convertirHora(confirmaciones.horaOkTecnico)}}</h5>
                                                            <a href="#" class="text-reset fs-14 mb-0">Ok Técnico</a>
                                                            <div><!-- Nuevo contenedor para el distintivo -->
                                                                <div class="badge bg-success-subtle text-success" v-if="confirmaciones.ok_comercial_automatico == 1">Automático</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- end row -->
                                                </li>
                                                <li class="list-group-item ps-0" v-if="confirmaciones.diaAnulado">
                                                    <div class="row align-items-center g-3">
                                                        <div class="col-auto">
                                                            <div class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 shadow">
                                                                <div class="text-center">
                                                                    <h5 class="mb- fs-13" v-text="convertirADosDigitos(confirmaciones.diaAnulado)">25</h5>
                                                                    <div class="text-muted" v-text="confirmaciones.mesAnulado"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <h5 class="text-muted mt-0 mb-1 fs-13">@{{convertirHora(confirmaciones.horaAnulado)}}</h5>
                                                            <a href="#" class="text-reset fs-14 mb-0">Anulado</a>
                                                        </div>
                                                    </div>
                                                    <!-- end row -->
                                                </li>
                                            </ul><!-- end -->
                                        </div>
                                        <!-- end card body -->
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

                                    <div class="card">
                                        <div class="card-header">
                                            <div class="d-flex align-items-center">
                                                <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Orden Producción</h5>
                                            </div>
                                        </div>
                                        <div class="card-body" v-if="">
                                            <div class="mb-2">
                                                <span class="text-muted">Agregar adjuntos orden producción</span>
                                            </div>
                                            <div class="dropzoneAdjuntoOrdenProduccionGeneral border-dashed" style="border-color:rgb(236, 236, 236) !important;text-align: center;">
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
                                            <div class="vstack gap-2  mt-3">
                                                <div class="border rounded border-dashed p-2" v-for="role in adjuntosOrdenProduccionGeneral">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0 me-3">
                                                            <div class="avatar-sm">
                                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                                    <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf'" style="color: red;"></i>
                                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls'" style="color: green;"></i>
                                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                                    <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                                    <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip'" style="color: blue;"></i>
                                                                    <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 overflow-hidden">
                                                            <h5 class="fs-13 mb-1"><a href="javascript:void(0)" class="text-body text-truncate d-block" :title="role.nombre">@{{role.nombre}}</a></h5>
                                                            <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                                        </div>
                                                        <div class="flex-shrink-0 ms-2">
                                                            <div class="d-flex gap-1">
                                                                <div class="dropdown">
                                                                    <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class=" ri-more-2-line"></i>
                                                                    </button>
                                                                    <ul class="dropdown-menu">
                                                                        <li>
                                                                            <a style="cursor: pointer" class="dropdown-item" :href='role.url' target="_blank" rel="noopener noreferrer"><i class="ri-window-fill align-bottom me-2 text-muted"></i>Descargar</a>
                                                                        </li>
                                                                        <li>
                                                                            <a style="cursor: pointer" class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)" ><i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver</a>
                                                                        </li>
                                                                        <li>
                                                                            <a style="cursor: pointer" class="dropdown-item" v-if="!soloSuspensiones" @click="EliminarAdjuntoIngenieria(role.id)" ><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>Eliminar</a>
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
                        <div class="tab-pane fade" id="project-activities" role="tabpanel">
                            <div class="row">
                                <card-main-chats v-if="registroRadicado.id != '' " v-bind:key = "registroRadicado.id" v-bind:idui="registroRadicado.id"   v-bind:modulo="'ingenieria'" :sololectura="soloSuspensiones" :consecutivo="registroRadicadoData.codigoRadicado">
                                </card-main-chats>
                            </div>

                            {{-- <div class="row">
                                <card-v-main-chats v-if="registroRadicado.id != '' " v-bind:key = "registroRadicado.id" v-bind:idui="registroRadicado.id" v-bind:titulo="'Radicado'"   v-bind:modulo="'radicado'">
                                </card-v-main-chats>
                            </div> --}}
                        </div>
                        <div class="tab-pane fade" id="project-suspensiones" role="tabpanel">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Historial de suspensiones</h5>
                                </div>
                                <div class="card-body">
                                    <div class="text-muted text-center py-4" v-if="suspensiones.length == 0">
                                        Este radicado no tiene suspensiones registradas.
                                    </div>
                                    <div v-else>
                                        <div>
                                        <div class="mb-2" v-for="suspension in suspensiones">
                                            <div class="d-flex align-items-center p-2">
                                                <div class="flex-shrink-0 avatar-xs">
                                                    <div class="avatar-title bg-soft-secondary text-secondary rounded-circle shadow fs-12"
                                                        v-text="ObtenerPrimeraLetra(suspension.nombre_crea)"></div>
                                                </div>
                                                <div class="flex-grow-1 ms-3 min-w-0">
                                                    <h6 class="fs-14 text-break mb-0" v-text="suspension.nombre_crea"></h6>
                                                    <small class="text-muted text-uppercase">Suspendido &mdash; @{{ formatoFechaSuspension(suspension.fecha_inicio) }}</small>
                                                    <span class="badge align-middle ms-1" :class="claseEstadoSuspension(suspension.estado)" v-text="textoEstadoSuspension(suspension.estado)"></span>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="ms-5 ps-2 mt-1">
                                                    <p class="mb-0 fs-12">
                                                        <i class="ri-user-3-line me-1 align-middle text-muted"></i>
                                                        <span class="fw-semibold">Responsable:</span>
                                                        @{{ suspension.nombre_responsable || 'Sin definir' }}
                                                    </p>
                                                    <p class="text-muted text-break mt-1 mb-0" v-text="suspension.motivo_suspension"></p>
                                                </div>

                                            <div class="mt-3 ms-5 ps-2 pb-3" v-if="suspension.estado == '1'">
                                                <div class="d-flex align-items-center flex-wrap gap-2">
                                                    <button type="button" class="btn btn-sm btn-soft-secondary"
                                                        v-if="Tipouser=='admin' || soloSuspensiones"
                                                        @click="AbrirModalFinalizarSuspension(suspension.id_radicacion)"
                                                        title="Finalizar suspensión">
                                                        <i class="ri-check-double-line align-bottom me-1"></i>Finalizar Suspensión
                                                    </button>
                                                    <span class="text-muted fst-italic fs-13">
                                                        <i class="ri-time-line align-middle me-1"></i>Suspensión en curso
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="mt-3 ms-5 ps-2 pb-3" v-else>
                                                <div class="d-flex align-items-start">
                                                    <div class="flex-shrink-0 avatar-xs">
                                                        <div class="avatar-title rounded-circle shadow fs-12"
                                                            :class="suspension.estado == '3' ? 'bg-soft-danger text-danger' : 'bg-soft-success text-success'"
                                                            v-text="ObtenerPrimeraLetra(suspension.nombre_modifica)"></div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3 min-w-0">
                                                        <h6 class="fs-14 text-break mb-0" v-text="suspension.nombre_modifica"></h6>
                                                        <small class="text-muted text-uppercase">
                                                            @{{ suspension.estado == '3' ? 'Anuló el radicado' : 'Habilitó el radicado' }} &mdash; @{{ formatoFechaSuspension(suspension.fecha_fin) }}
                                                        </small>
                                                        <p class="text-muted text-break mt-2 mb-0" v-text="suspension.decision_tomada || 'Sin decisión registrada'"></p>
                                                        <div class="row g-2 mt-1" v-if="suspension.adjuntos.length > 0">
                                                            <div class="col-md-4" v-for="adjunto in suspension.adjuntos">
                                                                <div class="border rounded border-dashed p-2 h-100">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="flex-shrink-0 me-2">
                                                                            <div class="avatar-xs">
                                                                                <div class="avatar-title bg-light text-secondary rounded fs-18">
                                                                                    <i class="ri-file-pdf-fill" v-if="adjunto.extension === 'pdf'" style="color: red;"></i>
                                                                                    <i class="ri-file-excel-fill" v-else-if="adjunto.extension === 'xlsx' || adjunto.extension === 'xls' || adjunto.extension === 'xlsm'" style="color: green;"></i>
                                                                                    <i class="ri-file-word-fill" v-else-if="adjunto.extension === 'doc' || adjunto.extension === 'docx'" style="color: blue;"></i>
                                                                                    <i class="ri-image-2-fill" v-else-if="EsImagenAdjunto(adjunto.extension)" style="color: blue;"></i>
                                                                                    <i class="ri-folder-zip-line" v-else-if="adjunto.extension === 'zip'" style="color: blue;"></i>
                                                                                    <i class="ri-file-ppt-fill" v-else-if="adjunto.extension === 'ppt' || adjunto.extension === 'pptx'" style="color: orange;"></i>
                                                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="flex-grow-1 min-w-0" style="cursor: pointer" @click="VerAdjuntoSuspension(adjunto)">
                                                                            <h6 class="fs-13 mb-0 text-truncate" :title="adjunto.nombre">@{{ adjunto.nombre }}</h6>
                                                                            <small class="text-muted">@{{ adjunto.extension }} &middot; @{{ adjunto.tamanomb }} MB</small>
                                                                        </div>
                                                                        <div class="flex-shrink-0 ms-2">
                                                                            <a :href="adjunto.url" :download="adjunto.nombre" target="_blank" rel="noopener noreferrer"
                                                                                class="btn btn-sm btn-icon btn-soft-secondary" title="Descargar">
                                                                                <i class="ri-download-2-line"></i>
                                                                            </a>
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
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="project-documents" role="tabpanel">
                            <div class="col-md-3" style="height: 800px; padding-inline: 4px;float:left" >
                                <div class="card card-height-100" style="padding: 0px; height: 800px">
                                    <div class="card-header align-items-center d-flex" style="padding-top: 10px; padding-bottom: 10px;">
                                        <h4 class="card-title mb-0 flex-grow-1">Mi Unidad</h4>
                                    </div>
                                    <div class="card-body p-0">
                                        <div data-simplebar="init" style="height: 750px;" class="simplebar-scrollable-y"><div class="simplebar-wrapper" style="margin: 0px;"><div class="simplebar-height-auto-observer-wrapper"><div class="simplebar-height-auto-observer"></div></div><div class="simplebar-mask"><div class="simplebar-offset" style="right: 0px; bottom: 0px;"><div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: 100%; overflow: hidden scroll;"><div class="simplebar-content" style="padding: 0px;">
                                            <ul class="list-unstyled chat-list chat-user-list mt-3" id="userList">
                                                <li id="folder-id-1" data-name="direct-message" class="folder active" @click="filtrarAdjunto(1)">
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
                                                <li id="folder-id-2" data-name="direct-message" class="folder" @click="filtrarAdjunto(2)">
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
                                                <li id="folder-id-3" data-name="direct-message" class="folder" @click="filtrarAdjunto(3)">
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
                                                <li id="folder-id-4" data-name="direct-message" class="folder" @click="filtrarAdjunto(4)">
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

                                                <li id="folder-id-4" data-name="direct-message" class="folder" >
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
                                                            <li id="folder-id-5" @click="filtrarAdjunto(5)" class=" folder" >
                                                                <a href="javascript: void(0);">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="flex-grow-1 overflow-hidden">
                                                                            <p class="text-truncate mb-0 fs-14">
                                                                                <i class="ri-folder-2-line align-bottom me-2"></i>Accesorios
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li id="folder-id-6" @click="filtrarAdjunto(6)" class=" folder" >
                                                                <a href="javascript: void(0);">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class= "flex-grow-1 overflow-hidden">
                                                                            <p class="text-truncate mb-0 fs-14">
                                                                                <i class="ri-folder-2-line align-bottom me-2"></i>Aluminio
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                            <li id="folder-id-7" @click="filtrarAdjunto(7)" class="folder">
                                                                <a href="javascript: void(0);">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class= "flex-grow-1 overflow-hidden">
                                                                            <p class="text-truncate mb-0 fs-14">
                                                                                <i class="ri-folder-2-line align-bottom me-2"></i>Cristal
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </li>

                                                            <li id="folder-id-8" @click="filtrarAdjunto(8)" class="folder">
                                                                <a href="javascript: void(0);">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class= "flex-grow-1 overflow-hidden">
                                                                            <p class="text-truncate mb-0 fs-14">
                                                                                <i class="ri-folder-2-line align-bottom me-2"></i>Paneles
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                </li>


                                            </ul>
                                        </div></div></div></div><div class="simplebar-placeholder" style="width: 382px; height: 570px;"></div></div><div class="simplebar-track simplebar-horizontal" style="visibility: hidden;"><div class="simplebar-scrollbar" style="width: 0px; display: none;"></div></div><div class="simplebar-track simplebar-vertical" style="visibility: visible;"><div class="simplebar-scrollbar" style="height: 438px; transform: translate3d(0px, 62px, 0px); display: block;"></div></div></div>
                                    </div><!-- end cardbody -->
                                </div>
                            </div>
                            <div  class="col-md-9 card" style="height: 800px;padding-inline: 4px;float:left " >
                                <div class="card-header align-items-center d-flex" style=" padding-top: 7px;padding-bottom: 7px;">
                                    <div class="col-xs-4 col-sm-4	col-md-4 col-lg-4"  style="float: left">
                                        <h4 class="card-title mb-0 flex-grow-1">Documentos</h4>
                                    </div>
                                    <div class="col-xs-8 col-sm-8	col-md-8 col-lg-8" style="float: left;text-align: right;">
                                        <button type="button" @click="listadoVidrioNuevo = []" class="btn btn-sm btn-success" v-if="!soloSuspensiones" data-bs-toggle="modal"
                                            data-bs-target="#modal_nuevo_archivo" v-show="(registroRadicado.estado!='4' &&  registroRadicado.estado!='6' && isPlano==true ) || (Tipouser == 'lideringenieria' && isPlano == true)" >
                                            <i class="fas fa-upload" ></i>&nbsp;Subir
                                        </button>
                                        <!-- <button type="button"  class="btn btn-sm btn-success" data-bs-toggle="modal"
                                        data-bs-target="#ModalArchivo"  @click="nuevoAdjunto()"  v-show="(registroRadicado.estado!='4' &&  registroRadicado.estado!='6' && isPlano==true ) || (Tipouser == 'lideringenieria' && isPlano == true)">
                                            <i class="fas fa-upload" ></i>&nbsp;Subir
                                        </button> -->
                                    </div>
                                </div>

                                <div class="card-body p-0">
                                    <div data-simplebar="init" style="height: 750px;" class="simplebar-scrollable-y"><div class="simplebar-wrapper" style="margin: 0px;"><div class="simplebar-height-auto-observer-wrapper"><div class="simplebar-height-auto-observer"></div></div><div class="simplebar-mask"><div class="simplebar-offset" style="right: 0px; bottom: 0px;"><div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: 100%; overflow: hidden scroll;"><div class="simplebar-content" style="padding: 0px;">
                                        <div class="mt-1">
                                            <div class="card-body mt-1" style="padding-inline: 5px;">
                                                <div class=" table-card">
                                                    <table class="table table-borderless align-middle mb-0">
                                                        <thead class="table-light">
                                                            {{-- <i class="bx bx-left-arrow-alt" style="font-size: 20px;top:5px;position: relative;" @click="volverCarpetasArchivos()"></i> &nbsp; --}}
                                                            <tr>
                                                                <th scope="col"> Nombre del archivo</th>
                                                                <th scope="col">Tipo</th>
                                                                <th scope="col">Tamaño</th>
                                                                <th scope="col">Fecha</th>
                                                                <th scope="col" style="width: 120px;">Acciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="item in adjuntosContrato">
                                                                <td @click="MostrarArchivoContrato(item.url,item.extension)">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div
                                                                                class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                <i class="ri-file-pdf-fill" v-if="item.extension === 'pdf' || item.extension === 'PDF' " style="color: red;"></i>
                                                                                <i class="ri-video-line" v-else-if="item.extension === 'mp4'" style="color: yellow;"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlxs' || item.extension === 'xls' " style="color: green;"></i>
                                                                                <i class="ri-folder-fill" v-else-if="item.extension === 'docx'" style="color: blue;"></i>
                                                                                <i class="ri-image-2-fill" v-else-if="item.extension === 'png' || item.extension === 'jpg'" style="color: blue;"></i>
                                                                                <i class="ri-folder-zip-line" v-else-if="item.extension === 'zip'" style="color: blue;"></i>
                                                                                <i class="ri-file-ppt-fill" v-else-if="item.extension === 'ppt' || item.extension === 'pptx'" style="color: orange;"></i>
                                                                                <i class="ri-file-word-fill" v-else-if="item.extension === 'doc'" style="color: blue;"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlsx'" style="color: green;"></i>
                                                                                <i class="ri-file-text-fill" v-else-if="item.extension === 'txt'"></i>
                                                                                <i class=" ri-stackshare-fill" v-else-if="item.extension === 'dwg'" style="color: linear-gradient(to right, blue, yellow);"></i>
                                                                                <i class="ri-file-unknown-fill" v-else></i>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h5 class="fs-14 mb-0">
                                                                                <a href="javascript:void(0)" class="text-dark">@{{item.nombre}}</a>
                                                                            </h5>
                                                                            <span v-show="item.tipo_documento!=null">
                                                                                <span class="badge bg-success-subtle text-success" v-if="item.tipo_documento==0">Cotización</span>
                                                                                <span class="badge bg-success-subtle text-success" v-else-if="item.tipo_documento==3">Contrato</span>
                                                                                <span v-else></span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>@{{item.extension}} File</td>
                                                                <td>@{{item.tamanomb}} MB</td>
                                                                <td>@{{convertirFecha(item.fechaCrea)}}</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a
                                                                            class="btn btn-sm btn-soft-secondary  btn-icon shadow-none"
                                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <i class="ri-more-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end">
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
                                                                            <li class="dropdown-divider"></li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr v-for="item in adjuntosRadicado">
                                                                <td @click="MostrarArchivoContrato(item.url,item.extension)">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div
                                                                                class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                <i class="ri-file-pdf-fill" v-if="item.extension === 'pdf'" style="color: red;"></i>
                                                                                <i class="ri-video-line" v-else-if="item.extension === 'mp4'" style="color: yellow;"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlxs' || item.extension === 'xls' " style="color: green;"></i>
                                                                                <i class="ri-folder-fill" v-else-if="item.extension === 'docx'" style="color: blue;"></i>
                                                                                <i class="ri-image-2-fill" v-else-if="item.extension === 'png' || item.extension === 'jpg'" style="color: blue;"></i>
                                                                                <i class="ri-folder-zip-line" v-else-if="item.extension === 'zip'" style="color: blue;"></i>
                                                                                <i class="ri-file-ppt-fill" v-else-if="item.extension === 'ppt' || item.extension === 'pptx'" style="color: orange;"></i>
                                                                                <i class="ri-file-word-fill" v-else-if="item.extension === 'doc'" style="color: blue;"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlsx'" style="color: green;"></i>
                                                                                <i class="ri-file-text-fill" v-else-if="item.extension === 'txt'"></i>
                                                                                <i class=" ri-file-fill" v-else-if="item.extension === 'dwg'" style="color: linear-gradient(to right, blue, yellow);"></i>
                                                                                <i class="ri-file-unknown-fill" v-else></i>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h5 class="fs-14 mb-0"><a href="javascript:void(0)"
                                                                                    class="text-dark">@{{item.nombre}}</a>
                                                                            </h5>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>@{{item.extension}} File</td>
                                                                <td>@{{item.tamanomb}} MB</td>
                                                                <td>@{{item.fechaVigencia }}</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="javascript:void(0);"
                                                                            class="btn btn-sm btn-soft-secondary  btn-icon shadow-none"
                                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <i class="ri-more-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end"
                                                                            style="" >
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
                                                                            <li class="dropdown-divider"></li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>

                                                            <tr v-for="item in listarAdjuntosIngenierias">
                                                                <td @click="MostrarArchivoContrato(item.url,item.extension)">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div
                                                                                class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                <!-- <i class="ri-file-pdf-fill" v-if="item.extension === 'pdf' || item.extension === 'PDF' " style="color: red;"></i>
                                                                                <i class="ri-video-line" v-else-if="item.extension === 'mp4'" style="color: yellow;"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlxs' || item.extension === 'xls' " style="color: green;"></i>
                                                                                <i class="ri-folder-fill" v-else-if="item.extension === 'docx'" style="color: blue;"></i>
                                                                                <i class="ri-image-2-fill" v-else-if="item.extension === 'png' || item.extension === 'jpg'" style="color: blue;"></i>
                                                                                <i class="ri-folder-zip-line" v-else-if="item.extension === 'zip'" style="color: blue;"></i>
                                                                                <i class="ri-file-ppt-fill" v-else-if="item.extension === 'ppt' || item.extension === 'pptx'" style="color: orange;"></i>
                                                                                <i class="ri-file-word-fill" v-else-if="item.extension === 'doc'" style="color: blue;"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlsx'" style="color: green;"></i>
                                                                                <i class="ri-file-text-fill" v-else-if="item.extension === 'txt'"></i>
                                                                                <i class=" ri-stackshare-fill" v-else-if="item.extension === 'dwg'" style="color: linear-gradient(to right, blue, yellow);"></i>
                                                                                <i class="ri-file-unknown-fill" v-else></i> -->
                                                                                <i class="ri-file-pdf-fill" v-if="item.extension === 'pdf'" style="color: red;"></i>
                                                                                <i class="ri-video-line" v-else-if="item.extension === 'mp4'" style="color: yellow;"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlxs' || item.extension === 'xls' || item.extension === 'xlsm'" style="color: green;"></i>
                                                                                <i class="ri-folder-fill" v-else-if="item.extension === 'docx'" style="color: blue;"></i>
                                                                                <i class="ri-image-2-fill" v-else-if="item.extension === 'png' || item.extension === 'jpg'" style="color: blue;"></i>
                                                                                <i class="ri-folder-zip-line" v-else-if="item.extension === 'zip'" style="color: blue;"></i>
                                                                                <i class="ri-file-ppt-fill" v-else-if="item.extension === 'ppt' || item.extension === 'pptx'" style="color: orange;"></i>
                                                                                <i class="ri-file-word-fill" v-else-if="item.extension === 'doc'" style="color: blue;"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlsx'" style="color: green;"></i>
                                                                                <i class="ri-file-text-fill" v-else-if="item.extension === 'txt'"></i>
                                                                                <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                                                <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                                                <i class="ri-file-unknown-fill" v-else></i>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h5 class="fs-14 mb-0">
                                                                                <a href="javascript:void(0)" class="text-dark">@{{item.nombre}}</a>
                                                                            </h5>
                                                                            <span v-show="item.tipo_documento!=null">
                                                                                <span class="badge bg-success-subtle text-success" v-if="item.tipo_documento==0">Cotización</span>
                                                                                <span class="badge bg-success-subtle text-success" v-else-if="item.tipo_documento==3">Contrato</span>
                                                                                <span v-else></span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>@{{item.extension}} File</td>
                                                                <td>@{{item.tamanomb}} MB</td>
                                                                <td>@{{convertirFecha(item.fecha_crea) }}</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a
                                                                            class="btn btn-sm btn-soft-secondary  btn-icon shadow-none"
                                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <i class="ri-more-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end">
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
                                                                            <li class="dropdown-divider"></li>

                                                                            <li>
                                                                                <a class="dropdown-item" href="#" @click="EliminarAdjuntoIngenieria(item.id,item.tipo_documento)">
                                                                                    <i class="ri-download-2-fill me-2 align-bottom text-muted"></i>Eliminar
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
                        <!-- end tab pane -->
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        {{-- fin resumen --}}
        <div id="myModal" class="modal " tabindex="-1" aria-labelledby="myModalLabel"  aria-modal="true" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myModalLabel">Programación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mx-n3">
                            <div class="list-group list-group-flush">
                                <div  class="mb-3">
                                    <a class="listaprueba list-group-item text-muted py-3">
                                        <div class="row align-items-center">
                                            <div class="col-1 text-center">
                                                <i class="ri-information-line fs-18"></i>
                                            </div>
                                            <div class="col-11">
                                                <div class="d-flex align-items-start">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <h5 class="text-truncate fs-14 mb-1"><i class="ri-hashtag me-1 align-bottom"></i>@{{registro.codigo }}</h5>
                                                        <p class="text-truncate mb-0" style="max-width: 330px"><i class="ri-building-line me-1 align-bottom"></i>@{{registro.obra}} $ <span v-text="milesNumerosConDecimales(registro.valorRadicado)"></span></p>
                                                    </div>
                                                    <div class="fs-11" :id="'fec-' + registro.id">@{{formatoFecha(registro.fechaRadicado)}}</div>
                                                    <div class="fs-11" :id="'icono-' + registro.id" style="display: none"><i class="ri-checkbox-circle-line me-1 align-bottom fs-18 text-success"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    <div class="form-group mt-2">
                                        <label class="form-label" for=""><i class="ri-user-3-line me-1 align-bottom"></i>Responsables</label>
                                        <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                            <select id="sel_edit_responsable_multi" class="select2edit form-control custom-select  "   name="states[]" multiple="multiple">
                                                <option value="0" selected>Seleccione...</option>
                                                <option :value="item.id" v-for="item in usuarios">@{{item.name}}</option>
                                                {{-- <option value="2">2</option> --}}
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success btn-sm " @click="Actualizar()">Actualizar</button>
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div>
        <!-- MODAL RADICADOS -->
        <div class="modal fade" id="examplemodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen-md-down modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Radicados</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="div_paso_1">
                            <div class="mx-n3">
                                <div class="list-group list-group-flush">
                                    <div v-for="(reg,index) in radicadosPendientes" class="mb-3">
                                        <a href="#" :id="'card-' + (index + 1)" class="listaprueba list-group-item text-muted py-3"  :class="{ 'selected': esSeleccionado(reg) }" @click="seleccionarRadicado(reg)" >
                                            <div class="row align-items-center">
                                                <div class="col-1 text-center">
                                                    <i class="ri-information-line fs-18"></i>
                                                </div>
                                                <div class="col-11" >
                                                    <div class="d-flex align-items-start">
                                                        <div class="flex-grow-1 overflow-hidden">
                                                            <h5 class="text-truncate fs-14 mb-1"><i class="ri-hashtag me-1 align-bottom"></i>@{{reg.codigo}}</h5>
                                                            <p class="text-truncate mb-0" style="max-width: 330px"><i class="ri-building-line me-1 align-bottom"></i>@{{reg.obra}}  $ <span v-text="milesNumerosConDecimales(reg.valorRadicado)"></span></p>
                                                        </div>
                                                        <div class="fs-11" :id="'fec-' + reg.id">@{{formatoFecha(reg.fechaRadicado)}}</div>
                                                        <div class="fs-11" :id="'icono-' + reg.id" style="display: none"><i class="ri-checkbox-circle-line me-1 align-bottom fs-18 text-success"></i></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                        <div class="form-group mt-2" style="visibility: hidden;display:none;padding:1em;" :id="'div_conten_'+reg.id" >
                                            <label class="form-label" for=""><i class="ri-user-3-line me-1 align-bottom"></i>Responsables</label>
                                            <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                                <select :id="'sel_responsable_multi_'+ reg.id" class="select2multi form-control custom-select  "   name="states[]" multiple="multiple">
                                                    <!-- <option value="0" >Seleccione...</option> -->
                                                    <option :value="item.id" v-for="item in usuarios">@{{item.name}}</option>
                                                    {{-- <option value="2">2</option> --}}
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- <button type="button" class="btn btn-warning  btn-sm"  v-if="Tipouser == 'admin'" @click="ProgramarRadicadoIngenieria()" v-show="radicadosPendientes.length > 0"><i class="ri-time-line me-1 align-bottom"></i>&nbsp;Programar</button> -->
                        <button type="button" class="btn btn-success  btn-sm"  @click="ProgramarRadicadoIngenieria()" v-show="radicadosPendientes.length > 0"><i class="ri-time-line me-1 align-bottom"></i>&nbsp;Programar</button>
                        <button type="button" class="btn btn-soft-dark  btn-sm" data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal_programacion" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen-md-down modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Programación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mx-n3">
                            <div class="list-group list-group-flush">
                                <a href="#" class="list-group-item text-muted py-3" style="cursor: default" v-for="reg in radicadosSeleccionados">
                                    <div class="row align-items-center">
                                        <div class="col-1 text-center">
                                            <div class="align-self-center">
                                                <i class="ri-information-line fs-18" style="cursor: pointer"></i>
                                            </div>
                                        </div>
                                        <div class="col-11">
                                            <div class="d-flex align-items-start">
                                                <div class="flex-grow-1 overflow-hidden">
                                                    <h5 class="text-truncate fs-14 mb-1"><i class="ri-hashtag me-1 align-bottom"></i>@{{reg.codigo}}</h5>
                                                    <p id="obra" class="text-truncate mb-0" style="max-width: 330px"><i class="ri-building-line me-1 align-bottom"></i>@{{reg.obra}}</p>
                                                    <div class="form-group mt-2">
                                                        <label class="form-label" for=""><i class="ri-user-3-line me-1 align-bottom"></i>Responsable</label>
                                                        <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                                            <select id="sel_responsable" class="select2 form-control custom-select accion " style="width:100%; height:36px !important;">
                                                                <option value="0" selected>Seleccione...</option>
                                                                <option value="">1</option>
                                                                <option value="">2</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="fs-11">29, Jun 2023</div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success  btn-sm"  @click="Crear()">Guardar</button>
                        <button type="button" id="btn_actualizar" class="btn btn-success  btn-sm" @click="Actualizar()">Actualizar</button>
                        <button type="button" class="btn btn-soft-dark  btn-sm" data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal_detalle" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-fullscreen-md-down modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Radicado</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card" style="background-color: #fcfcfc; cursor:pointer;">
                            <div class="card-body">
                                <div class="row align-items-center team-row">
                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                                        <strong>Código</strong>
                                        <span>@{{detalleRadicadoPendiente.codigo}}</span>
                                    </div>
                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                                        <strong>Obra</strong>
                                        <span>@{{detalleRadicadoPendiente.obra}}</span>
                                    </div>
                                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                                        <div class="col-6">
                                            <div class="row">
                                                <strong>Fecha Radicado</strong>
                                            </div>
                                            <span>@{{detalleRadicadoPendiente.fechaRadicado}}</span>
                                        </div>
                                        <div class="col-6">
                                            <div class="row">
                                                <strong>Fecha Ok</strong>
                                            </div>
                                            <span>@{{detalleRadicadoPendiente.fechaOkTecnico}}</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <strong>Valor</strong>
                                        <span>@{{milesNumerosConDecimales(detalleRadicadoPendiente.valor)}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-soft-dark  btn-sm" data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_orden_produccion" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalgridLabel">Orden de Producción</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        {{-- .data-choices data-choices-limit="Required Limit" data-choices-removeItem --}}
                        <form action="javascript:void(0);">
                            <div class="row mb-3" v-show="Tipouser == 'admin'">
                                <div class="col-12">
                                    <label for="" class="form-label">Orden Producción principal</label>
                                    <input type="text" class="form-control" placeholder="Ingrese un valor" v-model="registroOrdenProduccion.codigo">
                                </div>

                            </div>

                            <div class="row mb-1">
                                <div class="col-12 d-flex justify-content-between align-items-center">
                                    <label for="" class="form-label">Ordenes adicionales</label>
                                    <button class="btn btn-soft-info btn-sm" @click="agregarInput()">
                                        <i class="ri-add-fill"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row mb-1" v-for="(valor, index) in arrayInputs" :key="index">
                                <div class="col-11">
                                    <input class="form-control" v-model="arrayInputs[index]" type="text" placeholder="Ingrese un valor" />
                                </div>
                                <div class="col-1 p-0">
                                    <button class="btn btn-soft-danger btn-sm" style="margin-top: 5px" @click="EliminarInput(index)"><i class="ri-delete-bin-6-line "></i></button>
                                </div>
                            </div>
                            <div class="row my-3">
                                <div class="col-12">
                                    <label for="" class="form-label">Cant. Estructuras</label>
                                    <input type="text" class="form-control" placeholder="" v-model="registroOrdenProduccion.cantidadEstructuras">
                                </div>
                            </div>
                            <div class="row px-2 py-2">
                                <div class="mb-2">
                                    <span class="text-muted">Agregar archivos</span>
                                </div>
                                <div class="dropzoneAdjuntosOP border-dashed" style="border-color:rgb(236, 236, 236) !important;text-align: center;" >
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
                        </form>

                        <div data-simplebar class="mt-3">
                            <ul class="list-group">
                                <li class="list-group-item" v-for="item in ordenes_produccion_adjuntos">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0">
                                                    <div class="avatar-xs">
                                                        <div class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                            <i class="ri-file-pdf-fill" v-if="item.extension === 'pdf' || item.extension === 'PDF' " style="color: red;"></i>
                                                            <i class="ri-video-line" v-else-if="item.extension === 'mp4'" style="color: yellow;"></i>
                                                            <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlxs' || item.extension === 'xls' " style="color: green;"></i>
                                                            <i class="ri-folder-fill" v-else-if="item.extension === 'docx'" style="color: blue;"></i>
                                                            <i class="ri-image-2-fill" v-else-if="item.extension === 'png' || item.extension === 'jpg' || item.extension === 'jpeg'" style="color: blue;"></i>
                                                            <i class="ri-folder-zip-line" v-else-if="item.extension === 'zip'" style="color: blue;"></i>
                                                            <i class="ri-file-ppt-fill" v-else-if="item.extension === 'ppt' || item.extension === 'pptx'" style="color: orange;"></i>
                                                            <i class="ri-file-word-fill" v-else-if="item.extension === 'doc'" style="color: blue;"></i>
                                                            <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlsx'" style="color: green;"></i>
                                                            <i class="ri-file-text-fill" v-else-if="item.extension === 'txt'"></i>
                                                            <i class=" ri-stackshare-fill" v-else-if="item.extension === 'dwg'" style="color: linear-gradient(to right, blue, yellow);"></i>
                                                            <i class="ri-file-unknown-fill" v-else></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ms-2">
                                                    <h6 class="fs-14 mb-0" v-text="item.nombre"> -- NOMBRE DOC -- </h6>
                                                    <small class="text-muted" v-text="item.tamanomb + ' MB'">0.01 MB</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <a class="" href="#" role="button" @click="EliminarAdjuntoOrdenProduccion(item.id)">
                                                <i class="ri-delete-bin-line fs-16 text-muted"></i>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-sm btn-success" @click="GuardarOpItemIngenieria()" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                        <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_listado_vidrio" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog  modal-fullscreen">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Listados Vidrios</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div role="alert" class="alert alert-warning alert-border-left alert-dismissible fade show py-2 mb-2">
                                    <i class="ri-file-text-line me-1 align-middle"></i>
                                    Atención: <strong>se ha detectado un listado de vidrios existente en el sistema.</strong>
                                    <p class="mb-2">Por favor, seleccione la acción que desea realizar al cargar el nuevo archivo Excel:</p>
                                    <ul class="mb-0">
                                        <li><strong>Agregar:</strong> incorpora los nuevos registros al listado actual.</li>
                                        <li><strong>Reemplazar:</strong> sustituye completamente el listado actual con el nuevo.</li>
                                        <li><strong>Cancelar:</strong> anula la operación y no realiza ningún cambio.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="row gy-4">
                            <!-- Listado Original -->
                            <div class="col-12 col-lg-6">
                                <div class="card border border-soft-info shadow-sm">
                                    <div class="card-header badge bg-soft-info  py-2">
                                        <h6 class="mb-0 ">Listado Vidrio Actual</h6>
                                    </div>
                                    <div class="card-body pt-0 pb-2 px-0">
                                        <div class="table-responsive" >
                                            <table class="table table-sm table-bordered align-middle mb-0 table-striped" id="tabla-listado-actual">
                                                <thead class="table-light text-muted" >
                                                    <tr>
                                                        <th>Composición</th>
                                                        <th>Color</th>
                                                        <th>Esp</th>
                                                        <th class="text-end">Cant.</th>
                                                        <th class="text-end">Alto</th>
                                                        <th class="text-end">Ancho</th>
                                                        <th>Despacho</th>
                                                        <th>Código</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="item in listadoVidrio">
                                                        <td>@{{ item.composicion }}</td>
                                                        <td>@{{ item.color }}</td>
                                                        <td>@{{ item.esp }}</td>
                                                        <td class="text-end">@{{ item.cantidad }}</td>
                                                        <td class="text-end">@{{ item.alto }}</td>
                                                        <td class="text-end">@{{ item.ancho }}</td>
                                                        <td>@{{ item.despacho }}</td>
                                                        <td>@{{ item.codigo_barras }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Listado Nuevo -->
                            <div class="col-12 col-lg-6">
                                <div class="card border border-soft-success shadow-sm">
                                    <div class="card-header badge bg-soft-success  py-2">
                                        <h6 class="mb-0 ">Listado Vidrio Nuevo</h6>
                                    </div>
                                    <div class="card-body pt-0 pb-2 px-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered align-middle mb-0 table-hover  table-striped" id="tabla-listado-nuevo">
                                                <thead class="text-muted table-light " >
                                                    <tr>
                                                        <th>Composición</th>
                                                        <th>Color</th>
                                                        <th>Esp</th>
                                                        <th class="text-end">Cant.</th>
                                                        <th class="text-end">Alto</th>
                                                        <th class="text-end">Ancho</th>
                                                        <th>Despacho</th>
                                                        <th>Código</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="item in listadoVidrioNuevo">
                                                        <td>@{{ item.composicion }}</td>
                                                        <td>@{{ item.color }}</td>
                                                        <td>@{{ item.esp }}</td>
                                                        <td class="text-end">@{{ item.cantidad }}</td>
                                                        <td class="text-end">@{{ item.alto }}</td>
                                                        <td class="text-end">@{{ item.ancho }}</td>
                                                        <td>@{{ item.despacho }}</td>
                                                        <td>@{{ item.codigo_barras }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" >Cancelar</button>
                        <button type="button" class="btn btn-info" @click="ReemplazarListadoVidrio()">Reemplazar</button>
                        <button type="button" class="btn btn-success" @click="AgregarListadoVidrio(true)">Agregar</button>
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
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css" />

    <style>
        .modal-header{
            background-color: #f3f6f9 !important;
            padding-bottom: 10px !important;
        }
        .listaprueba:hover{
            background-color: #f0f5fa !important;
        }
        /* .selected {
            background-color: #edf2fb !important;
        } */
        .dropify-infos-message {
            font-size: 14px; /* Ajusta el tamaño de fuente según tus preferencias */
            margin: 10px 0; /* Ajusta el espaciado según tus preferencias */
        }
        .folder,.subfolder {
            list-style: none; /* Elimina las viñetas de los elementos li */
            padding: 0; /* Elimina el relleno predeterminado de la lista */
        }
    </style>
@stop
@section('js')
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script> --}}
<script src="{{ URL::asset('build/libs/flatpickr/flatpickr.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
{{-- <script type='text/javascript' src='assets/libs/choices.js/public/assets/scripts/choices.min.js'></script> --}}
<script src="{{ URL::asset('build/libs/dropzone/dropzone-min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
<script src="/js/global.js?v={{ config('app.app_version') }}"></script>

{{-- archivos para el chats global --}}
<script src="/js/chats/componentes/comp-card-main-chats.js?v={{ config('app.app_version') }}"></script>
<script src="/js/chats/componentes/comp-card-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
<script src="/js/chats/componentes/comp-card-adjuntos-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
<script src="/js/chats/componentes/comp-card-adjuntos-respuestas-chats.js?v={{ config('app.app_version') }}"></script>
<script src="/js/chats/componentessdk/comp-seguimiento.js?v={{ config('app.app_version') }}"></script>

{{-- visualizadores --}}
<script src="/js/chats/visualizadores/comp-v-card-main-chats.js?v={{ config('app.app_version') }}"></script>
<script src="/js/chats/visualizadores/comp-v-card-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
<script src="/js/chats/visualizadores/comp-v-card-adjuntos-seguimientos-chats.js?v={{ config('app.app_version') }}"></script>
<script src="/js/chats/visualizadores/comp-v-card-adjuntos-respuestas-chats.js?v={{ config('app.app_version') }}"></script>

{{-- ingenierías --}}
<script src="/js/ingenierias/ingenierias.js?v={{ config('app.app_version') }}"></script>
<script src="/js/ingenierias/componentes/comp-card-items-radicados.js?v={{ config('app.app_version') }}"></script>
<script src="/js/ingenierias/componentes/comp-form-radicacion.js?v={{ config('app.app_version') }}"></script>
<script src="/js/ingenierias/componentes/comp-card-ordenes-produccion.js?v={{ config('app.app_version') }}"></script>
<script src="/js/ingenierias/componentes/comp-form-ordenes-produccion.js?v={{ config('app.app_version') }}"></script>
<script src="/js/ingenierias/tools.js?v={{ config('app.app_version') }}"></script>

{{-- <script src="{{ URL::asset('build/js/pages/select2.init.js')}}"></script> --}}
<script src="{{ URL::asset('build/js/app.js') }}"></script>

@stop
