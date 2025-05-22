@extends('layouts.velzon.master')
@section('title', 'Cotizaciones')
@section('content_header')
    Listado radicados 
@stop
@section('content')
<div id="app" style="padding: 0%;" class="">

  <div id="pagina_principal" style="display: none">

    <div class="row h-100" id="indicadores-estados">
      <div class="col-lg-3 col-md-6">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar-sm flex-shrink-0">
                <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                  <i class="ri-edit-line align-middle"></i>
                </span>
              </div>
              <div class="flex-grow-1 ms-3">
                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Borrador</p>
                <h4 class=" mb-0">$ <span class="counter-value" data-target="2390.68">2,390.68</span>
                </h4>
              </div>
              <div class="flex-shrink-0 align-self-end">
                <span class="badge bg-success-subtle text-success">
                  <i class="ri-arrow-up-s-fill align-middle me-1"></i>6.24 % <span></span>
                </span>
              </div>
            </div>
          </div>
          <!-- end card body -->
        </div>
        <!-- end card -->
      </div>
      <!-- end col -->
      <div class="col-lg-3 col-md-6">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar-sm flex-shrink-0">
                <span class="avatar-title bg-soft-info text-info rounded-circle fs-3">
                  <i class="ri-stack-line align-middle"></i>
                </span>
              </div>
              <div class="flex-grow-1 ms-3">
                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Creado</p>
                <h4 class=" mb-0">$ <span class="counter-value" data-target="19523.25">19,523.25</span>
                </h4>
              </div>
              <div class="flex-shrink-0 align-self-end">
                <span class="badge bg-success-subtle text-success">
                  <i class="ri-arrow-up-s-fill align-middle me-1"></i>3.67 % <span></span>
                </span>
              </div>
            </div>
          </div>
          <!-- end card body -->
        </div>
        <!-- end card -->
      </div>
      <!-- end col -->
      <div class="col-lg-3 col-md-6">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar-sm flex-shrink-0">
                <span class="avatar-title bg-soft-success text-success rounded-circle fs-3">
                  <i class="ri-checkbox-circle-line align-middle"></i>
                </span>
              </div>
              <div class="flex-grow-1 ms-3">
                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Aprobado</p>
                <h4 class=" mb-0">$ <span class="counter-value" data-target="14799.44">14,799.44</span>
                </h4>
              </div>
              <div class="flex-shrink-0 align-self-end">
                <span class="badge bg-danger-subtle text-danger">
                  <i class="ri-arrow-down-s-fill align-middle me-1"></i>4.80 % <span></span>
                </span>
              </div>
            </div>
          </div>
          <!-- end card body -->
        </div>
        <!-- end card -->
      </div>
      <!-- end col -->
      <div class="col-lg-3 col-md-6">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar-sm flex-shrink-0">
                <span class="avatar-title bg-soft-danger text-danger rounded-circle fs-3">
                  <i class=" ri-close-circle-line align-middle"></i>
                </span>
              </div>
              <div class="flex-grow-1 ms-3">
                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">No aprobado</p>
                <h4 class=" mb-0">$ <span class="counter-value" data-target="14799.44">14,799.44</span>
                </h4>
              </div>
              <div class="flex-shrink-0 align-self-end">
                <span class="badge bg-danger-subtle text-danger">
                  <i class="ri-arrow-down-s-fill align-middle me-1"></i>4.80 % <span></span>
                </span>
              </div>
            </div>
          </div>
          <!-- end card body -->
        </div>
        <!-- end card -->
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div class="row">
          <div class="col-sm-6">
            <h5 class="card-title mb-0">Cotizaciones</h5>
          </div>
          <div class="col-sm-6">
            <div class="float-end">
              <button type="button" id="btn_nuevo_radicado" class="btn btn-sm btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#modal_radicacion" @click="NuevaCotizacion()">
                <i class="ri-add-line align-bottom"></i> Nuevo
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="card-body px-0 pt-2">
        <div id="lista_llena">
          <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
            <li class="nav-item" role="presentation">
              <a class="nav-link All py-2 active show" data-bs-toggle="tab" id="All" href="#home1" role="tab" aria-selected="false" tabindex="-1">
                <i class="ri-apps-2-line me-1 align-bottom"></i> Todos </a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link py-2 Delivered" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                <i class="ri-edit-line me-1 align-bottom"></i> Borrador <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1">999</span>
              </a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link py-2 Delivered" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                <i class="ri-stack-line me-1 align-bottom"></i> Creado <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1">999</span>
              </a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link py-2 Pickups" data-bs-toggle="tab" id="Pickups" href="#pickups" role="tab" aria-selected="false" tabindex="-1">
                <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Aprobado <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1">999</span>
              </a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link py-2 Pickups" data-bs-toggle="tab" id="Pickups" href="#pickups" role="tab" aria-selected="false" tabindex="-1">
                <i class="ri-close-circle-line me-1 align-bottom"></i> No Aprobado </a>
            </li>
          </ul>
          <div class="table-responsive">
            <table id="table_contratos" class="table table-hover table-sm nowrap dataTable mb-0 table-striped">
              <thead class="text-muted table-light">
                <tr>
                  <th>Código</th>
                  <th>Versión</th>
                  <th>Obra</th>
                  <th>Cliente</th>
                  <th>Asesor</th>
                  <th>Total</th>
                  <th>Estado </td>
                  <th class="all"> Acciones</th>
                </tr>
              </thead>
              <tbody class="list form-check-all" id="tboby">
                <tr style="cursor: pointer">
                  <td>012436</td>
                  <td>01</td>
                  <td>RUITOQUE GOLD CASA 23</td>
                  <td>INVERSIONES Y CONSULTORIAS JMG SAS</td>
                  <td>YAMILE PRADA GRANADOS</td>
                  <td>51.465.821,31</td>
                  <td>
                    <span class="badge bg-soft-dark text-dark">Borrador</span>
                  </td>
                  <td>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class=" ri-information-line align-middle fs-16"></i>
                    </a>
                  </td>
                </tr>

                <tr style="cursor: pointer">
                  <td>012436</td>
                  <td>01</td>
                  <td>RUITOQUE GOLD CASA 23</td>
                  <td>INVERSIONES Y CONSULTORIAS JMG SAS</td>
                  <td>YAMILE PRADA GRANADOS</td>
                  <td>51.465.821,31</td>
                  <td>
                    <span class="badge bg-soft-dark text-dark">Borrador</span>
                  </td>
                  <td>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class=" ri-information-line align-middle fs-16"></i>
                    </a>
                  </td>
                </tr>

                <tr style="cursor: pointer">
                  <td>012436</td>
                  <td>01</td>
                  <td>RUITOQUE GOLD CASA 23</td>
                  <td>INVERSIONES Y CONSULTORIAS JMG SAS</td>
                  <td>YAMILE PRADA GRANADOS</td>
                  <td>51.465.821,31</td>
                  <td>
                    <span class="badge bg-soft-dark text-dark">Borrador</span>
                  </td>
                  <td>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class=" ri-information-line align-middle fs-16"></i>
                    </a>
                  </td>
                </tr>

                <tr style="cursor: pointer">
                  <td>012436</td>
                  <td>01</td>
                  <td>RUITOQUE GOLD CASA 23</td>
                  <td>INVERSIONES Y CONSULTORIAS JMG SAS</td>
                  <td>YAMILE PRADA GRANADOS</td>
                  <td>51.465.821,31</td>
                  <td>
                    <span class="badge bg-soft-dark text-dark">Borrador</span>
                  </td>
                  <td>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class=" ri-information-line align-middle fs-16"></i>
                    </a>
                  </td>
                </tr>


                <tr style="cursor: pointer">
                  <td>012436</td>
                  <td>01</td>
                  <td>RUITOQUE GOLD CASA 23</td>
                  <td>INVERSIONES Y CONSULTORIAS JMG SAS</td>
                  <td>YAMILE PRADA GRANADOS</td>
                  <td>51.465.821,31</td>
                  <td>
                    <span class="badge bg-soft-dark text-dark">Borrador</span>
                  </td>
                  <td>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class=" ri-information-line align-middle fs-16"></i>
                    </a>
                  </td>
                </tr>


                <tr style="cursor: pointer">
                  <td>012436</td>
                  <td>01</td>
                  <td>RUITOQUE GOLD CASA 23</td>
                  <td>INVERSIONES Y CONSULTORIAS JMG SAS</td>
                  <td>YAMILE PRADA GRANADOS</td>
                  <td>51.465.821,31</td>
                  <td>
                    <span class="badge bg-soft-dark text-dark">Borrador</span>
                  </td>
                  <td>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-primary" href="#!" title="Editar" style="margin-inline: 5px">
                      <i class=" ri-information-line align-middle fs-16"></i>
                    </a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>



  {{-- <div class="container-fluid px-0" id="nueva-cotizacion" style="display: none">
    <!-- start page title -->
    <div class="row">
      <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
          <h4 class="mb-sm-0">Cotización - 012435 V.01</h4>
          <div class="page-title-right">
            <ol class="breadcrumb m-0">
              <li class="breadcrumb-item">
                <a href="javascript: void(0);">Projects</a>
              </li>
              <li class="breadcrumb-item active">Create Project</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- end page title -->
    <div class="row">
      <div class="col-lg-9">




        <div id="vista-cotizacion" style="display: none">
          <div class="card">
            <div class="card-header">
              <h1 class="card-title mb-0">Cotización #012435 V.01</h1>
            </div>
            <div class="card-body">
              <div id="detalle-general-vista">
                <div>
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label mb-0" for="project-title-input">Cliente</label>
                        <p class="text-muted">SODEKER SAS</p>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label mb-0" for="project-title-input">Obra</label>
                        <p class="text-muted">ANILLO VIAL KM 5, GIRON, SANTANDER</p>
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label mb-0" for="project-title-input">Clasificación cotización</label>
                        <p class="text-muted">PROYECTO NUEVO</p>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label mb-0" for="project-title-input">Clasificación obra</label>
                        <p class="text-muted">VIVIENDA</p>
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label mb-0" for="project-title-input">Fecha estimada contratación</label>
                        <p class="text-muted">ENERO 26, 2025</p>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label mb-0" for="project-title-input">Fecha estimada instalación</label>
                        <p class="text-muted">MARZO 20, 2025</p>
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-12">
                      <div class="mb-3">
                        <label class="form-label mb-0" for="project-title-input">Observaciones</label>
                        <p class="text-muted">SIN OBSERVACIÓN</p>
                      </div>
                    </div>
                  </div>
                  
                </div>
              </div>
            </div>

            <div class="card-header">
              <h1 class="card-title mb-0">Consolidado Productos</h1>
            </div>

            <div class="card-body">
              <div v-for="(item, index) in items">
                <div class="row align-items-center g-3 w-100">
                  <div class="col-auto d-flex ps-0">
                    <div class="avatar-sm p-1 py-2 h-auto">
                      <div class="text-center">
                        <h5 class="mb-0">@{{ item.item }}</h5>
                        <div>Item</div>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <div class="row">
                      <div class="col">
                        <h5 class="mt-0 mb-1 fs-12">
                          <span class="text-reset">Ref:</span>
                          <a href="#" class="text-muted fs-12 mb-0">@{{ item.ref }}</a>
                        </h5>
                      </div>
                      <div class="col-4">
                        <h5 class="mt-0 mb-1 fs-12">
                          <span class="text-reset">Cant:</span>
                          <a href="#" class="text-muted fs-12 mb-0">@{{ item.cantidad }}</a>
                        </h5>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col">
                        <div class="row">
                          <div class="col">
                            <h5 class="mt-0 mb-1 fs-12">
                              <span class="text-reset">L:</span>
                              <a href="#" class="text-muted fs-12 mb-0">@{{ item.largo }}</a>
                            </h5>
                          </div>
                          <div class="col">
                            <h5 class="mt-0 mb-1 fs-12">
                              <span class="text-reset">H:</span>
                              <a href="#" class="text-muted fs-12 mb-0">@{{ item.alto }}</a>
                            </h5>
                          </div>
                        </div>
                      </div>
                      <div class="col-4">
                        <h5 class="mt-0 mb-1 fs-12">
                          <span class="text-reset">Area:</span>
                          <a href="#" class="text-muted fs-12 mb-0">@{{ item.area }}</a>
                        </h5>
                      </div>
                    </div>
                  </div>
                  <div class="col">
                    <h5 class="mt-0 mb-1 fs-12">
                      <span class="text-reset">Ubicación:</span>
                      <a href="#" class="text-muted fs-12 mb-0">@{{ item.ubicacion }}</a>
                    </h5>
                    <h5 class="mt-0 mb-1 fs-12">
                      <span class="text-reset">Valor Unit:</span>
                      <a href="#" class="text-muted fs-12 mb-0">$ @{{ item.valor_unit }}</a>
                    </h5>
                  </div>
                  <div class="col">
                    <h5 class="mt-0 mb-1 fs-12">
                      <span class="text-reset">Serie:</span>
                      <a href="#" class="text-muted fs-12 mb-0">@{{ item.serie }}</a>
                    </h5>
                    <h5 class="mt-0 mb-1 fs-12">
                      <span class="text-reset">Valor total:</span>
                      <a href="#" class="text-muted fs-12 mb-0">$ @{{ item.valor_total }}</a>
                    </h5>
                  </div>
                </div>
                <div class="">
                  <table class="table table-bordered table-nowrap nowrap fs-12">
                    <thead>
                      <tr>
                        <th>Articulo</th>
                        <th>Tipologia</th>
                        <th>Cant.</th>
                        <th>Largo</th>
                        <th>Ancho</th>
                        <th>M2 Unit</th>
                        <th>Unidad</th>
                        <th>$/Total</th>
                        <th style="min-width: 200px">Notas</th>
                      </tr>
                    </thead>
                    <tbody>
  
                      <tr v-for="detalle in item.detalles">
                        <td >
                          @{{detalle.articulo}}
                        </td>
                        <td>
                          @{{detalle.tipologia}}
                        </td>
                        <td>@{{detalle.cantidad}}</td>
                        <td >@{{detalle.largo}}</td>
                        <td >@{{detalle.ancho}}</td>
                        <td >@{{detalle.m2unitario}}</td>
                        <td >@{{detalle.unidad}}</td>
                        <td >$ @{{detalle.valor_total}}</td>
                        <td >@{{detalle.notas}}</td>
                        
                      </tr>
  
                    </tbody>
                  </table>
                </div>

                <hr>

              </div>
            </div>

          </div>
        </div>




      </div>
      <!-- end col -->
      <div class="col-lg-3" style="display: block">
        <!-- end card -->
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Totales</h5>
          </div>
          <div class="card-body" style="margin-inline: 0px !important;">
            <div class="list-group-item px-0">
              <div class="d-flex py-2 border-bottom">
                <div class="flex-grow-1 ms-2">
                  <h6 class="mb-1">Base disponible</h6>
                  <p class="fs-12 mb-0 text-muted">40 Items</p>
                </div>
                <div class="flex-shrink-0 text-end">
                  <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$999.999.999.999,99</font></font></h6>
                </div>
              </div>

                      <div class="row mt-2 text-muted">
                        <div class="col">
                          <span>VENTANA TORINO</span>
                        </div>
                        <div class="col">
                          <span>OX</span>
                        </div>
                        <div class="col">
                          <span>1</span>
                        </div>
                        <div class="col">
                          <span>1.210 x 1.225</span>
                        </div>
                        
                        <div class="col">
                          <span>1,4822</span>
                        </div>
                        <div class="col">
                          <span>1,4822</span>
                        </div>
                        <div class="col">
                          <span>UND</span>
                        </div>
                        <div class="col">
                          <span>$ 226.285,00</span>
                        </div>
                        <div class="col">
                          <span>$ 226.285,00</span>
                        </div>
                      </div>



                    </div>

            </div>
          </div>
          <div class="card-footer d-flex justify-content-between" id="footer-totales" style="display: none !important">
            <button type="button" class="btn btn-success w-100" @click="Guardar()">Guardar</button>
          </div>
        </div>
        <!-- end card -->
      </div>
    </div>
    <!-- end row -->
  </div> --}}

  <comp-cotizacion/>

        <div class="card" id="card-botones" style="display: block">
            
          </div>
          <!-- end card body -->
        </div>
        <!-- end card -->
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Attached files</h5>
          </div>
          <div class="card-body">
            <div>
              <p class="text-muted">Add Attached files here.</p>
              <div class="dropzone dz-clickable">
                <div class="dz-message needsclick">
                  <div class="mb-3">
                    <i class="display-4 text-muted ri-upload-cloud-2-fill"></i>
                  </div>
                  <h5>Drop files here or click to upload.</h5>
                </div>
              </div>
              <ul class="list-unstyled mb-0" id="dropzone-preview"></ul>
              <!-- end dropzon-preview -->
            </div>
          </div>
        </div>
        <!-- end card -->
        <div class="text-end mb-4">
          <button type="submit" class="btn btn-danger w-sm">Delete</button>
          <button type="submit" class="btn btn-secondary w-sm">Draft</button>
          <button type="submit" class="btn btn-success w-sm">Create</button>
        </div>
      </div>
      <!-- end col -->
      <div class="col-lg-3">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Privacy</h5>
          </div>
          <div class="card-body">
            <div>
              <label for="choices-privacy-status-input" class="form-label">Status</label>
              <div class="choices" data-type="select-one" tabindex="0" role="listbox" aria-label="Status" aria-haspopup="true" aria-expanded="false">
                <div class="choices__inner">
                  <select class="form-select choices__input" data-choices="" data-choices-search-false="" id="choices-privacy-status-input" hidden="" tabindex="-1" data-choice="active">
                    <option value="Private" selected="">Private</option>
                    <option value="Team">Team</option>
                    <option value="Public">Public</option>
                  </select>
                  <div class="choices__list choices__list--single">
                    <div class="choices__item choices__item--selectable" data-item="" data-id="1" data-value="Private" aria-selected="true" role="option">Private</div>
                  </div>
                </div>
                <div class="choices__list choices__list--dropdown" aria-expanded="false">
                  <div class="choices__list" role="listbox">
                    <div id="choices--choices-privacy-status-input-item-choice-1" class="choices__item choices__item--choice is-selected choices__item--selectable is-highlighted" role="option" data-choice="" data-id="1" data-value="Private" data-select-text="Press to select" data-choice-selectable="" aria-selected="true">Private</div>
                    <div id="choices--choices-privacy-status-input-item-choice-3" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="3" data-value="Public" data-select-text="Press to select" data-choice-selectable="">Public</div>
                    <div id="choices--choices-privacy-status-input-item-choice-2" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="2" data-value="Team" data-select-text="Press to select" data-choice-selectable="">Team</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- end card body -->
        </div>
        <!-- end card -->
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Tags</h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label for="choices-categories-input" class="form-label">Categories</label>
              <div class="choices" data-type="select-one" tabindex="0" role="listbox" aria-label="Categories" aria-haspopup="true" aria-expanded="false">
                <div class="choices__inner">
                  <select class="form-select choices__input" data-choices="" data-choices-search-false="" id="choices-categories-input" hidden="" tabindex="-1" data-choice="active">
                    <option value="Designing" selected="">Designing</option>
                    <option value="Development">Development</option>
                  </select>
                  <div class="choices__list choices__list--single">
                    <div class="choices__item choices__item--selectable" data-item="" data-id="1" data-value="Designing" aria-selected="true" role="option">Designing</div>
                  </div>
                </div>
                <div class="choices__list choices__list--dropdown" aria-expanded="false">
                  <div class="choices__list" role="listbox">
                    <div id="choices--choices-categories-input-item-choice-1" class="choices__item choices__item--choice is-selected choices__item--selectable is-highlighted" role="option" data-choice="" data-id="1" data-value="Designing" data-select-text="Press to select" data-choice-selectable="" aria-selected="true">Designing</div>
                    <div id="choices--choices-categories-input-item-choice-2" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="2" data-value="Development" data-select-text="Press to select" data-choice-selectable="">Development</div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <label for="choices-text-input" class="form-label">Skills</label>
              <div class="choices" data-type="text">
                <div class="choices__inner">
                  <input class="form-control choices__input" id="choices-text-input" data-choices="" data-choices-limit="Required Limit" placeholder="Enter Skills" type="text" value="UI/UX, Figma, HTML, CSS, Javascript, C#, Nodejs" hidden="" tabindex="-1" data-choice="active">
                  <div class="choices__list choices__list--multiple">
                    <div class="choices__item choices__item--selectable" data-item="" data-id="1" data-value="UI/UX">UI/UX</div>
                    <div class="choices__item choices__item--selectable" data-item="" data-id="2" data-value=" Figma"> Figma</div>
                    <div class="choices__item choices__item--selectable" data-item="" data-id="3" data-value=" HTML"> HTML</div>
                    <div class="choices__item choices__item--selectable" data-item="" data-id="4" data-value=" CSS"> CSS</div>
                    <div class="choices__item choices__item--selectable" data-item="" data-id="5" data-value=" Javascript"> Javascript</div>
                    <div class="choices__item choices__item--selectable" data-item="" data-id="6" data-value=" C#"> C#</div>
                    <div class="choices__item choices__item--selectable" data-item="" data-id="7" data-value=" Nodejs"> Nodejs</div>
                  </div>
                  <input type="search" class="choices__input choices__input--cloned" autocomplete="off" autocapitalize="off" spellcheck="false" role="textbox" aria-autocomplete="list" aria-label="Skills" style="min-width: 1ch; width: 1ch;">
                </div>
                <div class="choices__list choices__list--dropdown" aria-expanded="false">
                  <div class="choices__list" aria-multiselectable="true" role="listbox"></div>
                </div>
              </div>
            </div>
          </div>
          <!-- end card body -->
        </div>
        <!-- end card -->
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Members</h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label for="choices-lead-input" class="form-label">Team Lead</label>
              <div class="choices" data-type="select-one" tabindex="0" role="listbox" aria-label="Team Lead" aria-haspopup="true" aria-expanded="false">
                <div class="choices__inner">
                  <select class="form-select choices__input" data-choices="" data-choices-search-false="" id="choices-lead-input" hidden="" tabindex="-1" data-choice="active">
                    <option value="Brent Gonzalez" selected="">Brent Gonzalez</option>
                    <option value="Darline Williams">Darline Williams</option>
                    <option value="Sylvia Wright">Sylvia Wright</option>
                    <option value="Ellen Smith">Ellen Smith</option>
                    <option value="Jeffrey Salazar">Jeffrey Salazar</option>
                    <option value="Mark Williams">Mark Williams</option>
                  </select>
                  <div class="choices__list choices__list--single">
                    <div class="choices__item choices__item--selectable" data-item="" data-id="1" data-value="Brent Gonzalez" aria-selected="true" role="option">Brent Gonzalez</div>
                  </div>
                </div>
                <div class="choices__list choices__list--dropdown" aria-expanded="false">
                  <div class="choices__list" role="listbox">
                    <div id="choices--choices-lead-input-item-choice-1" class="choices__item choices__item--choice is-selected choices__item--selectable is-highlighted" role="option" data-choice="" data-id="1" data-value="Brent Gonzalez" data-select-text="Press to select" data-choice-selectable="" aria-selected="true">Brent Gonzalez</div>
                    <div id="choices--choices-lead-input-item-choice-2" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="2" data-value="Darline Williams" data-select-text="Press to select" data-choice-selectable="">Darline Williams</div>
                    <div id="choices--choices-lead-input-item-choice-4" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="4" data-value="Ellen Smith" data-select-text="Press to select" data-choice-selectable="">Ellen Smith</div>
                    <div id="choices--choices-lead-input-item-choice-5" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="5" data-value="Jeffrey Salazar" data-select-text="Press to select" data-choice-selectable="">Jeffrey Salazar</div>
                    <div id="choices--choices-lead-input-item-choice-6" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="6" data-value="Mark Williams" data-select-text="Press to select" data-choice-selectable="">Mark Williams</div>
                    <div id="choices--choices-lead-input-item-choice-3" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="3" data-value="Sylvia Wright" data-select-text="Press to select" data-choice-selectable="">Sylvia Wright</div>
                  </div>
                </div>
              </div>
            </div>
            <div>
              <label class="form-label">Team Members</label>
              <div class="avatar-group">
                <a href="javascript: void(0);" class="avatar-group-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" aria-label="Brent Gonzalez" data-bs-original-title="Brent Gonzalez">
                  <div class="avatar-xs">
                    <img src="assets/images/users/avatar-3.jpg" alt="" class="rounded-circle img-fluid">
                  </div>
                </a>
                <a href="javascript: void(0);" class="avatar-group-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" data-bs-original-title="Sylvia Wright">
                  <div class="avatar-xs">
                    <div class="avatar-title rounded-circle bg-secondary"> S </div>
                  </div>
                </a>
                <a href="javascript: void(0);" class="avatar-group-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" aria-label="Ellen Smith" data-bs-original-title="Ellen Smith">
                  <div class="avatar-xs">
                    <img src="assets/images/users/avatar-4.jpg" alt="" class="rounded-circle img-fluid">
                  </div>
                </a>
                <a href="javascript: void(0);" class="avatar-group-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" data-bs-original-title="Add Members">
                  <div class="avatar-xs" data-bs-toggle="modal" data-bs-target="#inviteMembersModal">
                    <div class="avatar-title fs-16 rounded-circle bg-light border-dashed border text-primary"> + </div>
                  </div>
                </a>
              </div>
            </div>
          </div>
          <!-- end card body -->
        </div>
        <!-- end card -->
      </div>
      <!-- end col -->
    </div>
    <!-- end row -->
  </div>

</div>
@stop
@section('css')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
    }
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

    .page-content {
      padding-inline: 0px !important;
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
  <script src="/js/global.js"></script>
  <script src="{{ mix('js/app.js') }}"></script>

  <script src="/js/cotizaciones/componentes/comp-cotizacion.js"></script>
  <script src="/js/cotizaciones/componentes/comp-form-info-general.js"></script>
  <script src="/js/cotizaciones/componentes/comp-item-cotizacion.js"></script>
  <script src="/js/cotizaciones/componentes/comp-item-line.js"></script>
  <script src="/js/cotizaciones/componentes/comp-items.js"></script>
  <script src="/js/cotizaciones/cotizaciones.js"></script>

  <script>
    // Vue.component('draggable', window['vuedraggable'])

  </script>

@stop
