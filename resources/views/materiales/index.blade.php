@extends('layouts.velzon.master')
@section('title', 'Materiales')
@section('content_header')
    Listado Materiales
@stop

@section('content')
<div id="app" style="padding: 1%;">
  <div class="modal fade" id="exampleModalImportar" tabindex="-1" aria-labelledby="exampleModalImportar" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalImportar">Importar Materiales</h5>
          <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
        </div>
        <div class="modal-body">
          <div class="card">
            <div class="card-header">
              <div class="d-flex align-items-center">
                <h5 class="card-title mb-0 flex-grow-1 mb-1 mt-1">Aagregar Adjunto</h5>
              </div>
            </div>
            <div class="card-body">
              <div class="mb-2">
                <span class="text-muted">Agregar adjuntos del contrato</span>
              </div>
              <div class="dropzoneAdjunto border-dashed" style="border-color:rgb(236, 236, 236) !important;text-align: center;">
                <div class="fallback">
                  <input name="file" type="file">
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
                <div class="border rounded border-dashed p-2" v-for="role in adjuntos" >
                  <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                      <div class="avatar-sm">
                        <div class="avatar-title bg-light text-secondary rounded fs-24">
                          <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf'" style="color: red;"></i>
                          <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                          <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || role.extension === 'xlsm' " style="color: green;"></i>
                          <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                          <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                          <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip'" style="color: blue;"></i>
                          <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                          <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                          <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                          <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                          <i class="ri-file-download-line" v-else-if="role.extension === 'dwg'"></i>
                          <i class="ri-mail-send-line" v-else-if="role.extension === 'msg'"></i>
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
                              <a style="cursor: pointer" class="dropdown-item" :href='role.url' target="_blank" rel="noopener noreferrer">
                                <i class="ri-window-fill align-bottom me-2 text-muted"></i>Descargar
                              </a>
                            </li>
                            <li>
                              <a style="cursor: pointer" class="dropdown-item">
                                <i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver
                              </a>
                            </li>
                            <li>
                              <a style="cursor: pointer" class="dropdown-item" >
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
        <div class="modal-footer">
          <button type="button" class="btn btn-success ">Guardar</button>
          <button type="button" class="btn btn-secondary " data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <!-- <div class="modal fade" id="exampleModalAdjuntos" tabindex="-1" aria-labelledby="exampleModalAdjuntos" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalAdjuntos">Adjuntos</h5>
          <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
        </div>
        <div class="modal-body">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success "  @click="Crear()" v-if="botonMostrar=='Nuevo'">Guardar</button>
          <button id="btn_actualizar" type="button" class="btn btn-success " @click="Actualizar()" v-else>Actualizar</button>
          <button type="button" class="btn btn-secondary " data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
        </div>
      </div>
    </div>
  </div> -->
  <div class="modal fade" id="exampleModalPerfiles" tabindex="-1" aria-labelledby="exampleModalPerfiles" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalPerfiles">Perfiles</h5>
          <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div>
              <div class="form-group">
                <div class="mb-3 col-6">
                  <label class="form-label" for="">Código</label>
                  <input type="text" class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3 col-6">
                  <label class="form-label" for="">Descripción</label>
                  <input type="text"  class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3 col-6">
                  <label class="form-label" for="">Referencia</label>
                  <input type="text"  class="form-control accion">
                </div>
              </div>
              <div class="form-group ">
                <div class="mb-3 col-6">
                  <label class="form-label" for="">Serie</label>
                  <select id="sel_tipo_iva" class="form-select">
                    <option selected="">Seleccione...</option>
                    <option value="1">IVA Ventas del 19%</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success "  @click="Crear()" v-if="botonMostrar=='Nuevo'">Guardar</button>
          <button id="btn_actualizar" type="button" class="btn btn-success " @click="Actualizar()" v-else>Actualizar</button>
          <button type="button" class="btn btn-secondary " data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="exampleModalVidrios" tabindex="-1" aria-labelledby="exampleModalVidrios" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalVidrios">Vidrios - Perfiles</h5>
          <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-xs-6 col-sm-6	col-md-6 col-lg-6">
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Nombre</label>
                  <input type="text" class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Dirección</label>
                  <input type="text"  class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Red Social 1</label>
                  <input type="text"  class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Teléfono Celular</label>
                  <input type="text" class="form-control accion">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success "  @click="Crear()" v-if="botonMostrar=='Nuevo'">Guardar</button>
          <button id="btn_actualizar" type="button" class="btn btn-success " @click="Actualizar()" v-else>Actualizar</button>
          <button type="button" class="btn btn-secondary " data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="exampleModalAccesorios" tabindex="-1" aria-labelledby="exampleModalAccesorios" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalAccesorios">Accesorios</h5>
          <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-xs-6 col-sm-6	col-md-6 col-lg-6">
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Nombre</label>
                  <input type="text" class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Dirección</label>
                  <input type="text"  class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Red Social 1</label>
                  <input type="text"  class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Teléfono Celular</label>
                  <input type="text" class="form-control accion">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success "  @click="Crear()" v-if="botonMostrar=='Nuevo'">Guardar</button>
          <button id="btn_actualizar" type="button" class="btn btn-success " @click="Actualizar()" v-else>Actualizar</button>
          <button type="button" class="btn btn-secondary " data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="exampleModalAcabados" tabindex="-1" aria-labelledby="exampleModalAcabados" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalAcabados">Acabados</h5>
          <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-xs-6 col-sm-6	col-md-6 col-lg-6">
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Nombre</label>
                  <input type="text" class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Dirección</label>
                  <input type="text"  class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Red Social 1</label>
                  <input type="text"  class="form-control accion">
                </div>
              </div>
              <div class="form-group">
                <div class="mb-3">
                  <label class="form-label" for="">Teléfono Celular</label>
                  <input type="text" class="form-control accion">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-success "  @click="Crear()" v-if="botonMostrar=='Nuevo'">Guardar</button>
          <button id="btn_actualizar" type="button" class="btn btn-success " @click="Actualizar()" v-else>Actualizar</button>
          <button type="button" class="btn btn-secondary " data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
      <div id="pagina_principal">
        <div class="card" id="div_main">
          <div class="card-header border-bottom-dashed">
            <div class="d-flex align-items-center">
              <h3 class="card-title mb-0 flex-grow-1">Materiales</h3>
              <div class="flex-shrink-0">
                <div class="d-flex gap-2 flex-wrap">
                  <button class="btn btn-sm btn-success" @click="AbrirModal()">
                    <i class="fas fa-plus"></i>&nbsp;Importar </button>
                </div>
              </div>
            </div>
          </div>
          <div class="card-body border-bottom border-bottom" style="padding-bottom: 0;">
            <form>
              <div class="row g-3" style="margin-bottom: -17px;">
                <div class="col-6">
                  <ul class="nav nav-tabs nav-tabs-custom nav-info nav-justified mb-3" role="tablist" style="height: 50px;">
                    <li class="nav-item" role="presentation">
                      <a class="nav-link active" data-bs-toggle="tab" href="#home1" role="tab" aria-selected="true" style="height: 50px;" @click="ListarPerfiles()">
                        Perfiles
                      </a>
                    </li>
                    <li class="nav-item" role="presentation">
                      <a class="nav-link" data-bs-toggle="tab" href="#profile1" role="tab" aria-selected="false" tabindex="-1" style="height: 50px;" @click="ListarVidrios()">
                        Vidrios - Paneles
                      </a>
                    </li>
                    <li class="nav-item" role="presentation">
                      <a class="nav-link" data-bs-toggle="tab" href="#messages1" role="tab" aria-selected="false" tabindex="-1" style="height: 50px;" @click="ListarAccesorios()">
                        Accesorios
                      </a>
                    </li>
                    <li class="nav-item" role="presentation">
                      <a class="nav-link" data-bs-toggle="tab" href="#settings1" role="tab" aria-selected="false" tabindex="-1" style="height: 50px;" @click="ListarAcabados()">
                        Acabados
                      </a>
                    </li>
                  </ul>
                </div>
                <div class="col-6">
                  <div class="search-box">
                    <input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar" @keyup="busquedaTable()">
                    <i class="ri-search-line search-icon"></i>
                  </div>
                </div>
                <!--end col-->
              </div>
              <!--end row-->
            </form>
          </div>
          <div style="padding: 1%;" id="tab_perfiles">
            <table id="table_perfiles" class="table dataTable table-striped mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;">
              <thead class="text-muted table-light">
                <th>Código</th>
                <th>Descripción</th>
                <th>Referencia</th>
                <th>Serie</th>
                <th class="all"> Acciones</th>
              </thead>
              <tbody>
                <tr v-for="perfil in perfiles">
                  <td>
                    <strong class="text-info" v-text="perfil.codigo"></strong>
                  </td>
                  <td v-text="perfil.descripcion"></td>
                  <td>
                    <span class="text-uppercase" v-text="perfil.referencia"></span>
                  </td>
                  <td>
                    <span class="text-uppercase" v-text="perfil.serie"></span>
                  </td>
                  <td>
                    <a class="link-primary" href="#!" data-bs-toggle="modal" data-bs-target="#exampleModalPerfiles" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-danger" href="#!" style="margin-inline: 5px">
                      <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                    </a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div style="padding: 1%;" id="tab_vidrios">
            <table id="table_vidrios" class="table dataTable table-striped mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;">
              <thead class="text-muted table-light">
                <th>Código</th>
                <th>Tratamiento</th>
                <th>Descripción</th>
                <th>Tipo</th>
                <th class="all"> Acciones</th>
              </thead>
              <tbody>
                <tr v-for="vidrio in vidrios">
                  <td>
                    <strong class="text-info" v-text="vidrio.codigo"></strong>
                  </td>
                  <td v-text="vidrio.tratamiento"></td>
                  <td>
                    <span class="text-uppercase" v-text="vidrio.descripcion"></span>
                  </td>
                  <td>
                    <span class="text-uppercase" v-text="vidrio.tipo"></span>
                  </td>
                  <td>
                  <a class="link-primary" href="#!" data-bs-toggle="modal" data-bs-target="#exampleModalVidrios" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-danger" href="#!" style="margin-inline: 5px">
                      <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                    </a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div style="padding: 1%;" id="tab_accesorios">
            <table id="table_accesorios" class="table dataTable table-striped mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;">
              <thead class="text-muted table-light">
                <th>Código</th>
                <th>Descripción</th>
                <th>Referencia</th>
                <th>Serie</th>
                <th>Categoría</th>
                <th>Unidad</th>
                <th class="all"> Acciones</th>
              </thead>
              <tbody>
                <tr v-for="accesorio in accesorios">
                  <td>
                    <strong class="text-info" v-text="accesorio.codigo"></strong>
                  </td>
                  <td v-text="accesorio.descripcion"></td>
                  <td>
                    <span class="text-uppercase" v-text="accesorio.referencia"></span>
                  </td>
                  <td>
                    <span class="text-uppercase" v-text="accesorio.serie"></span>
                  </td>
                  <td>
                    <span class="text-uppercase" v-text="accesorio.categoria"></span>
                  </td>
                  <td>
                    <span class="text-uppercase" v-text="accesorio.unidad"></span>
                  </td>
                  {{-- <td>
									<span class="badge badge-soft-success" v-if="role.estado==1">Activo</span>
									<span class="badge badge-soft-warning" v-else>Pendiente</span>
								</td>  --}}
                  <td>
                  <a class="link-primary" href="#!" data-bs-toggle="modal" data-bs-target="#exampleModalAccesorios" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-danger" href="#!" style="margin-inline: 5px">
                      <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                    </a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div style="padding: 1%;" id="tab_acabados">
            <table id="table_acabados" class="table dataTable table-striped mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;">
              <thead class="text-muted table-light">
                <th>Código</th>
                <th>Descripción</th>
                <th>Tratamiento</th>
                <th>observaciones</th>
                <th>Tipo</th>
                <th class="all"> Acciones</th>
              </thead>
              <tbody>
                <tr v-for="acabado in acabados">
                  <td>
                    <strong class="text-info" v-text="acabado.codigo"></strong>
                  </td>
                  <td v-text="acabado.descripcion"></td>
                  <td>
                    <span class="text-uppercase" v-text="acabado.tratamiento_fppro"></span>
                  </td>
                  <td>
                    <span class="text-uppercase" v-text="acabado.observaciones"></span>
                  </td>
                  <td>
                    <span class="text-uppercase" v-text="acabado.tipo"></span>
                  </td>
                  <td>
                  <a class="link-primary" href="#!" data-bs-toggle="modal" data-bs-target="#exampleModalAcabados" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-danger" href="#!" style="margin-inline: 5px">
                      <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                    </a>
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
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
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
<script src="/js/global.js"></script>
<script src="/js/materiales/materiales.js?v=<?php echo date('YmdHis'); ?>"></script>
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<!-- <script src="">
  $(document).ready(function () {
    var dropzonex = new Dropzone(".dropzoneAdjunto", {
        init: function () {
            var csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
            this.on("sending", function (file, xhr, formData) {
                // Agregar parámetros adicionales al objeto formData
                // formData.append("param1", "valor1");
                // formData.append("param2", "valor2");
                formData.append("_token", csrfToken);
                formData.append("data", JSON.stringify(vue_materiales.registro));
            });
            this.on("complete", function (fileDato) {
                // Lógica después de que se complete la carga del archivo
                console.log("Archivo cargado:", fileDato.name);
                // Aquí puedes realizar cualquier otra acción que necesites después de que se complete la carga del archivo
                vue_materiales.ListarArchivosContrato();
                // Por ejemplo, si deseas eliminar el archivo de la lista de archivos cargados y realizar una acción adicional:
                this.removeFile(fileDato);
            });
        },
    });
});
</script> -->
@stop