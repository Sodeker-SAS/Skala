@extends('layouts.velzon.master')
@section('title', 'Materiales')
@section('content_header')
    Listado Materiales
@stop

@section('content')
<div id="app" style="padding: 1%;">
  <!-- right offcanvas -->
  <div class="modal fade" id="modalImportados" tabindex="-1" aria-labelledby="modalImportadosLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
      <div class="modal-content">
      
        <div class="modal-header">
          <h5 class="modal-title" id="modalImportadosLabel">Datos Importados</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
      
        <div class="modal-body">
          <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
            <li class="nav-item" role="presentation" v-if="contadorPerfiles > 0" @click="mostrarResultadosPerfiles()">
              <a class="nav-link  py-3" data-bs-toggle="tab" id="All"
                href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                <i class="ri-apps-2-line me-1 align-bottom"></i> Perfiles
                <span
                  class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                  v-text="contadorPerfiles">
                </span>
              </a>
            </li>
            <li class="nav-item" role="presentation" v-if="contadorAccesorios > 0" @click="mostrarResultadosAccesorios()">
              <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered"
                  href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                  <i class="ri-apps-2-line me-1 align-bottom"></i> Accesorios
                  <span
                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                    v-text="contadorAccesorios">
                  </span>
              </a>
            </li>
            <li class="nav-item" role="presentation" v-if="contadorVidrios > 0" @click="mostrarResultadosVidrios()">
              <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered2"
                  href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                  <i class="ri-apps-2-line me-1 align-bottom"></i> Vidrios
                  <span
                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                    v-text="contadorVidrios">
                  </span>
              </a>
            </li>
            <li class="nav-item" role="presentation" v-if="contadorAcabados > 0" @click="mostrarResultadosAcabados()">
              <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="acabados"
                  href="#acabados" role="tab" aria-selected="false" tabindex="-1">
                  <i class="ri-apps-2-line me-1 align-bottom"></i> Acabados
                  <span
                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                    v-text="contadorAcabados">
                  </span>
              </a>
            </li>
          </ul>
          <div class="container-fluid">
            <div class="table-responsive">
              <table class="table table-striped mb-0 w-100" id="tabla_perfiles" style="display: none;">
                <thead class="text-muted table-light">
                  <tr>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>Referencia</th>
                    <th>Serie</th>
                    <th>Unidad</th>
                    <th>Kg</th>
                    <th>Perimetro</th>
                    <th>Precio Crudo</th>
                    <th>Precio Final</th>
                    <th>Precio Pintura</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="perfil in lista_perfiles" :key="perfil.codigo">
                    <td><strong class="text-info">@{{ perfil.codigo }}</strong></td>
                    <td>@{{ perfil.descripcion }}</td>
                    <td>@{{ perfil.referencia }}</td>
                    <td>@{{ perfil.nombre_serie || N/A }}</td>
                    <td>@{{ perfil.unidad || N/A }}</td>
                    <td>@{{ formatoDecimal(perfil.kg) }}</td>
                    <td>@{{ formatoDecimal(perfil.perimetro) }}</td>
                    <td>@{{ formatoMoneda(perfil.precio_crudo) }}</td>
                    <td>@{{ formatoMoneda(perfil.precio_final) }}</td>
                    <td>@{{ formatoMoneda(perfil.precio_pintura) }}</td>
                    <td>
                      <span
                        :class="{
                          'badge bg-success': perfil.estado === 'nuevo',
                          'badge bg-warning text-dark': perfil.estado === 'actualizado'
                        }"
                      >
                        @{{ perfil.estado }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>

              <table class="table table-striped mb-0 w-100" id="tabla_accesorios" style="display: none;">
                <thead class="text-muted table-light">
                  <tr>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>Referencia</th>
                    <th>Serie</th>
                    <th>Categoria</th>
                    <th>Unidad</th>
                    <th>Precio Unidad</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="accesorio in lista_accesorios" :key="accesorio.codigo">
                    <td><strong class="text-info">@{{ accesorio.codigo }}</strong></td>
                    <td>@{{ accesorio.descripcion }}</td>
                    <td>@{{ accesorio.referencia }}</td>
                    <td>@{{ accesorio.nombre_serie || N/A }}</td>
                    <td>@{{ accesorio.nombre_categoria || N/A }}</td>
                    <td>@{{ accesorio.unidad || N/A }}</td>
                    <td>@{{ formatoMoneda(accesorio.precio_und) }}</td>
                    <td>
                      <span
                        :class="{
                          'badge bg-success': accesorio.estado === 'nuevo',
                          'badge bg-warning text-dark': accesorio.estado === 'actualizado'
                        }"
                      >
                        @{{ accesorio.estado }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>

              <table class="table table-striped mb-0 w-100" id="tabla_vidrios" style="display: none;">
                <thead class="text-muted table-light">
                  <tr>
                    <th>Código</th>
                    <th>Tratamiento</th>
                    <th>Descripción</th>
                    <th>Color</th>
                    <th>Valor M2</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="vidrio in lista_vidrios" :key="vidrio.codigo">
                    <td><strong class="text-info">@{{ vidrio.codigo }}</strong></td>
                    <td>@{{ vidrio.tratamiento }}</td>
                    <td>@{{ vidrio.descripcion }}</td>
                    <td>@{{ vidrio.color || N/A }}</td>
                    <td>@{{ formatoMoneda(vidrio.valorM2) }}</td>
                    <td>
                      <span
                        :class="{
                          'badge bg-success': vidrio.estado === 'nuevo',
                          'badge bg-warning text-dark': vidrio.estado === 'actualizado'
                        }"
                      >
                        @{{ vidrio.estado }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>

              <table class="table table-striped mb-0 w-100" id="tabla_acabados" style="display: none;">
                <thead class="text-muted table-light">
                  <tr>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>Tratamiento</th>
                    <th>Proveedor</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="acabado in lista_acabados" :key="acabado.codigo">
                    <td><strong class="text-info">@{{ acabado.codigo }}</strong></td>
                    <td>@{{ acabado.descripcion }}</td>
                    <td class="text-uppercase">@{{ acabado.tratamiento_fppro }}</td>
                    <td>@{{ acabado.proveedor || N/A }}</td>
                    <td class="text-uppercase">@{{ acabado.tipo || N/A }}</td>
                    <td>
                      <span
                        :class="{
                          'badge bg-success': acabado.estado === 'nuevo',
                          'badge bg-warning text-dark': acabado.estado === 'actualizado'
                        }"
                      >
                        @{{ acabado.estado }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>

            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>

      </div>
    </div>
  </div>

  <div class="modal fade" id="exampleModalImportar" tabindex="-1" aria-labelledby="exampleModalImportar" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalImportar">Importar Materiales</h5>
          <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
        </div>
        <div class="modal-body">
          <div>
            <div class="card-body d-flex flex-wrap" style="padding-bottom: 15px; padding-top: 15px;">
              <button
                id="formCheckTodos"
                style="border-radius: 50px; height: 30px; padding: 0 10px 0px 10px;"
                type="button"
                class="btn btn-outline-primary custom-toggle me-2"
                :class="{ active: isAllSelected }"
                @click="toggleOption('all')"
              >
                <span class="icon-on">Todos</span>
                <span class="icon-off">Todos</span>
              </button>
              <button
                id="formCheckPerfiles"
                style="border-radius: 50px; height: 30px; padding: 0 10px 0px 10px;"
                type="button"
                class="btn btn-outline-primary custom-toggle me-2"
                :class="{ active: isSelected.perfiles }"
                @click="toggleOption('perfiles')"
              >
                <span class="icon-on">Perfiles</span>
                <span class="icon-off">Perfiles</span>
              </button>
              <button
                id="formCheckVidrios"
                style="border-radius: 50px; height: 30px; padding: 0 10px 0px 10px;"
                type="button"
                class="btn btn-outline-primary custom-toggle me-2"
                :class="{ active: isSelected.vidrios }"
                @click="toggleOption('vidrios')"
              >
                <span class="icon-on">Vidrios/Paneles</span>
                <span class="icon-off">Vidrios/Paneles</span>
              </button>
              <button
                id="formCheckAccesorios"
                style="border-radius: 50px; height: 30px; padding: 0 10px 0px 10px;"
                type="button"
                class="btn btn-outline-primary custom-toggle me-2"
                :class="{ active: isSelected.accesorios }"
                @click="toggleOption('accesorios')"
              >
                <span class="icon-on">Accesorios</span>
                <span class="icon-off">Accesorios</span>
              </button>
              <button
                id="formCheckAcabados"
                style="border-radius: 50px; height: 30px; padding: 0 10px 0px 10px;"
                type="button"
                class="btn btn-outline-primary custom-toggle me-2"
                :class="{ active: isSelected.acabados }"
                @click="toggleOption('acabados')"
              >
                <span class="icon-on">Acabados</span>
                <span class="icon-off">Acabados</span>
              </button>
            </div>
            <div class="card-body py-2" v-if="isAllSelected || isSelected.perfiles || isSelected.vidrios || isSelected.accesorios || isSelected.acabados">
              <div class="card border rounded-3 shadow-none mb-1" style="border-color: rgb(236, 236, 236) !important; background-color: rgb(250, 250, 250);">
                <div class="card-body d-flex align-items-center py-2 px-3">
                  <div class="flex-shrink-0 me-2">
                    <div class="avatar-sm bg-light rounded">
                      <div class="avatar-title bg-primary-subtle text-primary rounded" style="font-size: 0.95rem;">
                        <i class="ri-file-excel-2-line" style="color: white"></i>
                      </div>
                    </div>
                  </div>
                  <div class="flex-grow-1 min-w-0">
                    <h6 class="mb-0 text-truncate" style="font-size: 0.9rem;">Formato de importación</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Plantilla Excel .xlsx — Descargar plantilla para la categoría seleccionada</small>
                  </div>
                  <div class="flex-shrink-0 ms-2">
                    <span class="text-primary" style="cursor: pointer;" title="Descargar formato" @click="descargarFormato()">
                      <i class="ri-download-line fs-5"></i>
                    </span>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div>
                <div class="alert alert-warning alert-border-left alert-dismissible fade show" role="alert">
                  <i class="ri-file-text-line me-3 align-middle"></i>
                  Por favor, <strong>tenga en cuenta:</strong>
                  <ul class="mb-0">
                    <li>Los archivos deben ser en formato Excel (.xlsx).</li>
                    <li>El nombre de la hoja debe coincidir con la base de datos a importar: </li><strong>Perfiles, Accesorios, Vidrios, Acabados</strong>
                </div>
              </div>
              <div class="mt-3" v-if="archivoNombre">
                <div class="alert alert-info alert-border-left alert-dismissible fade show" role="alert">
                  <i class="ri-file-text-line align-middle"></i>
                  <strong>Archivo agregado:</strong> @{{ archivoNombre }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="dropzoneAdjunto dropzoneAdjunto--input-style border rounded" style="border-color: rgb(236, 236, 236) !important;">
                <div class="fallback">
                  <input name="file" type="file">
                </div>
                <div class="dz-message needsclick d-flex align-items-center gap-2 py-2 px-3 m-0">
                  <i class="ri-upload-cloud-line text-muted" style="font-size: 1.25rem;"></i>
                  <span class="text-muted flex-grow-1 text-truncate" style="font-size: 0.9rem;">Seleccionar archivo Excel (.xlsx)</span>
                  <span class="badge bg-primary-subtle text-primary" style="font-size: 0.8rem; font-weight: 500;">Examinar</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary " data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
          <button type="button" class="btn btn-success " @click="ListarArchivosContrato()">Importar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="exampleModalPerfiles" tabindex="-1" aria-labelledby="exampleModalPerfiles" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalPerfiles">Perfiles</h5>
          <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
        </div>
        <div class="modal-body">
        <div class="row">
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Código</label>
                  <input type="text" class="form-control accion" v-model="registroPerfil.codigo" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Referencia</label>
                  <input type="text"  class="form-control accion" v-model="registroPerfil.referencia" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Serie</label>
                  <input type="text"  class="form-control accion" v-model="registroPerfil.serie" disabled>
                </div>
                <div class="mb-3 col-12">
                  <label class="form-label" for="">Descripción</label>
                  <input type="text"  class="form-control accion"v-model="registroPerfil.descripcion" disabled>
                </div>
                <div class="mb-3 col-6">
                  <label class="form-label" for="">Kg</label>
                  <input type="text"  class="form-control accion" v-model="registroPerfil.kg" disabled>
                </div>
                <div class="mb-3 col-6">
                  <label class="form-label" for="">Perimetro</label>
                  <input type="text"  class="form-control accion" v-model="registroPerfil.perimetro" disabled> 
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">$ Precio Crudo</label>
                  <input type="text"  class="form-control accion" :value="formatearMoneda(registroPerfil.precio_crudo)" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">$ Precio Pintura</label>
                  <input type="text"  class="form-control accion" :value="formatearMoneda(registroPerfil.precio_pintura)" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">$ Precio Final</label>
                  <input type="text"  class="form-control accion" :value="formatearMoneda(registroPerfil.precio_final)" disabled>
                </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary " data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="exampleModalVidrios" tabindex="-1" aria-labelledby="exampleModalVidrios" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalVidrios">Vidrios - Paneles</h5>
          <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
        </div>
        <div class="modal-body">
        <div class="row">
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Código</label>
                  <input type="text" class="form-control accion" v-model="registroVidrio.codigo" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Tratamiento</label>
                  <input type="text"  class="form-control accion" v-model="registroVidrio.tratamiento" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Color</label>
                  <input type="text"  class="form-control accion"v-model="registroVidrio.color" disabled>
                </div>
                <div class="mb-3 col-12">
                  <label class="form-label" for="">Descripción</label>
                  <input type="text"  class="form-control accion" v-model="registroVidrio.descripcion" disabled>
                </div>
                <div class="mb-3 col-3">
                  <label class="form-label" for="">Valor M2</label>
                  <input type="text"  class="form-control accion"
                  :value="formatearMoneda(registroVidrio.valorM2)" disabled> 
                </div>
                <div class="mb-3 col-3">
                  <label class="form-label" for="">Ruptura</label>
                  <input type="text" class="form-control accion" :value="registroVidrio.ruptura +'%'" disabled>
                </div>
                  <div class="mb-3 col-3">
                  <label class="form-label" for="">Variacion</label>
                  <input type="text"  class="form-control accion" v-model="registroVidrio.variacion +'%'" disabled>
                </div>
                  <div class="mb-3 col-3">
                  <label class="form-label" for="">Total M2</label>
                  <input type="text"  class="form-control accion" :value="formatearMoneda(registroVidrio.total_m2)" disabled>
                </div>
          </div>
        </div>
        <div class="modal-footer">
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
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Código</label>
                  <input type="text" class="form-control accion" v-model="registroAccesorio.codigo" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Referencia</label>
                  <input type="text"  class="form-control accion"v-model="registroAccesorio.referencia" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Serie</label>
                  <input type="text"  class="form-control accion" v-model="registroAccesorio.serie" disabled>
                </div>
                <div class="mb-3 col-12">
                  <label class="form-label" for="">Descripción</label>
                  <input type="text"  class="form-control accion" v-model="registroAccesorio.descripcion" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Categoria</label>
                  <input type="text"  class="form-control accion" v-model="registroAccesorio.categoria" disabled> 
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Unidad</label>
                  <input type="text"  class="form-control accion" v-model="registroAccesorio.unidad" disabled>
                </div>
                  <div class="mb-3 col-4">
                  <label class="form-label" for="">Precio Und</label>
                  <input type="text"  class="form-control accion"
                  :value="formatearMoneda(registroAccesorio.precio_und)" disabled>
                </div>
          </div>
        </div>
        <div class="modal-footer">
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
                <div class="mb-3 col-2">
                  <label class="form-label" for="">Código</label>
                  <input type="text" class="form-control accion" v-model="registroAcabado.codigo" disabled>
                </div>
                <div class="mb-3 col-6">
                  <label class="form-label" for="">Descripción</label>
                  <input type="text"  class="form-control accion"v-model="registroAcabado.descripcion" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Tratamiento Fppro</label>
                  <input type="text"  class="form-control accion" v-model="registroAcabado.tratamiento_fppro" disabled>
                </div>
                <div class="mb-3 col-12">
                  <label class="form-label" for="">observaciones</label>
                  <input type="text"  class="form-control accion" v-model="registroAcabado.observaciones" disabled>
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Proveedor</label>
                  <input type="text"  class="form-control accion" v-model="registroAcabado.proveedor" disabled> 
                </div>
                <div class="mb-3 col-4">
                  <label class="form-label" for="">Codigo Proveedor</label>
                  <input type="text"  class="form-control accion" v-model="registroAcabado.codigo_proveedor" disabled>
                </div>
                  <div class="mb-3 col-4">
                  <label class="form-label" for="">Tipo</label>
                  <input type="text"  class="form-control accion" v-model="registroAcabado.tipo" disabled>
                </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary " data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

      <div id="pagina_principal">
        <div class="card" id="div_main">
          <div class="card-header border-bottom-dashed">
            <div class="d-flex align-items-center border-bottom border-bottom-dashed" style="padding-bottom:15px;">
              <h3 class="card-title mb-0 flex-grow-1">Materiales</h3>
            </div>
            <div class="row">
            <div class="col-10" style="padding-top: 15px;">
                  <div class="search-box">
                    <input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar" @keyup="busquedaTable()">
                    <i class="ri-search-line search-icon"></i>
                  </div>
                </div>
                <div class="col-2">
                  <div class="d-flex gap-2" style="justify-content: end; padding-top: 15px;">
                  <comp-cotizacion-exportar-excel></comp-cotizacion-exportar-excel>
                  <button style="height: 38px; width: 70%;" class="btn btn-sm btn-success" @click="AbrirModal()">
                    <i class="fas fa-plus" ></i>&nbsp;Importar </button>
                </div>
              </div>

            </div>

          </div>
          <div class="card-body border-bottom border-bottom" style="padding-bottom: 0;">
            <form>
              <div class="row g-3" style="margin-bottom: -17px;">
                <div class="col-6">
                  <ul class="nav nav-tabs nav-tabs-custom nav-info nav-justified mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                      <a class="nav-link active" data-bs-toggle="tab" href="#home1" role="tab" aria-selected="true" @click="ListarPerfiles()">
                      <i class="ri-file-list-2-line" ></i> Perfiles
                      </a>
                    </li>
                    <li class="nav-item" role="presentation">
                      <a class="nav-link" data-bs-toggle="tab" href="#profile1" role="tab" aria-selected="false" style="width: 170px;"@click="ListarVidrios()">
                      <i class="ri-file-list-2-line" ></i> Vidrios - Paneles
                      </a>
                    </li>
                    <li class="nav-item" role="presentation">
                      <a class="nav-link" data-bs-toggle="tab" href="#messages1" role="tab" aria-selected="false"  @click="ListarAccesorios()">
                      <i class="ri-file-list-2-line" ></i>  Accesorios
                      </a>
                    </li>
                    <li class="nav-item" role="presentation">
                      <a class="nav-link" data-bs-toggle="tab" href="#settings1" role="tab" aria-selected="false"  @click="ListarAcabados()">
                      <i class="ri-file-list-2-line" ></i>  Acabados
                      </a>
                    </li>
                  </ul>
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
              </thead>
              <tbody>
                <tr v-for="perfil in perfiles.filter(v => v.estado === 1)" @click="SeleccionarPerfil(perfil.id)" style="cursor: pointer;">
                  <td>
                    <strong class="text-info" v-text="perfil.codigo"></strong>
                  <td v-text="perfil.descripcion"></td>
                  <td>
                    <span class="text-uppercase" v-text="perfil.referencia"></span>
                  </td>
                  <td>
                    <span class="text-uppercase" v-text="perfil.serie"></span>
                  </td>
                  <!-- <td>
                    <a class="link-primary" href="#!" data-bs-toggle="modal" data-bs-target="#exampleModalPerfiles" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-danger" href="#!" style="margin-inline: 5px">
                      <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                    </a>
                  </td> -->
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
              </thead>
              <tbody>
                <tr v-for="vidrio in vidrios.filter(v => v.estado === 1)" @click="SeleccionarVidrio(vidrio.id)" style="cursor: pointer;">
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
                <!-- <th class="all"> Acciones</th> -->
              </thead>
              <tbody>
                <tr v-for="accesorio in accesorios.filter(v => v.estado === 1)" @click="SeleccionarAccesorio(accesorio.id)" style="cursor: pointer;">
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
                  <!-- <td>
                  <a class="link-primary" href="#!" data-bs-toggle="modal" data-bs-target="#exampleModalAccesorios" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-danger" href="#!" style="margin-inline: 5px">
                      <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                    </a>
                  </td> -->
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
                <!-- <th class="all"> Acciones</th> -->
              </thead>
              <tbody>
                <tr v-for="acabado in acabados.filter(v => v.estado === 1)" @click="SeleccionarAcabado(acabado.id)" style="cursor: pointer;">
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
                  <!-- <td>
                  <a class="link-primary" href="#!" data-bs-toggle="modal" data-bs-target="#exampleModalAcabados" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-danger" href="#!" style="margin-inline: 5px">
                      <i class="ri-delete-bin-6-line align-middle fs-16"></i>
                    </a>
                  </td> -->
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
<style>
  .dropzoneAdjunto--input-style {
    min-height: 44px !important;
    padding: 0 !important;
    background: var(--vz-input-bg, #fff) !important;
    cursor: pointer;
  }
  .dropzoneAdjunto--input-style .dz-message {
    margin: 0 !important;
    font-size: inherit !important;
    width: 100%;
  }
  .dropzoneAdjunto--input-style.dz-drag-hover {
    border-color: var(--vz-primary, #405189) !important;
    background: var(--vz-primary-subtle, rgba(64, 81, 137, 0.08)) !important;
  }
</style>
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
<script src="/js/cotizaciones/componentes/comp-cotizacion-exportar-excel.js"></script>
<script src="https://cdn.jsdelivr.net/npm/exceljs/dist/exceljs.min.js"></script>
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const checkTodos = document.getElementById("formCheckTodos");
  const otherChecks = [
    document.getElementById("formCheckPerfiles"),
    document.getElementById("formCheckVidrios"),
    document.getElementById("formCheckAccesorios"),
    document.getElementById("formCheckAcabados")
  ];

  // Cuando se marca "Todos", desmarcar los otros
  checkTodos.addEventListener("change", function () {
    if (this.checked) {
      otherChecks.forEach(cb => cb.checked = false);
    }
  });

  // Cuando se marca cualquier otro, desmarcar "Todos"
  otherChecks.forEach(cb => {
    cb.addEventListener("change", function () {
      if (this.checked) {
        checkTodos.checked = false;
      }
    });
  });
});
</script>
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