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
              <button type="button" id="btn_nuevo_radicado" class="btn btn-sm btn-success waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#modal_radicacion"><i class="ri-add-line align-bottom"></i> Nuevo</button>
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



  <div class="container-fluid px-0" style="display: block">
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

        {{-- <div class="card mb-1">
          <div class="card-body">
            <div class="wizard">
              <div class="step completed">
                <i class="ri ri-checkbox-circle-fill fs-17"></i>
                <span>Información general</span>
              </div>
            
              <div class="connector"></div>
            
              <div class="step completed">
                <i class="ri ri-checkbox-circle-fill fs-17"></i>
                <span>Arma tu cotización</span>
              </div>
            
              <div class="connector"></div>
            
              <div class="step current text-muted">
                <i class="ri ri-menu-add-fill fs-17"></i>
                <span>Recursos e instalación</span>
              </div>
            
              <div class="connector"></div>
            
              <div class="step upcoming text-muted">
                <i class="ri ri-file-list-2-line fs-17"></i>
                <span>Parametros Cotización</span>
              </div>
            
              <div class="connector"></div>
            
              <div class="step upcoming text-muted">
                <i class="ri ri-checkbox-circle-line fs-17"></i>
                <span>Finalizar</span>
              </div>
            </div>
          </div>
        </div> --}}

        <div id="info-general-cotizacion" style="display: block">


          <div class="card mb-0" style="display: none">
            <div class="card-header py-2">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Información general</h5>
                <button type="button" class="btn btn-sm btn-outline-success waves-effect waves-light"> <i class="ri ri-add-line fs-15 align-middle"></i>Nuevo</button>
              </div>
            </div>

            <div class="card-body pb-0">
              <div class="row">
                <div class="col-6">
                  <div class="mb-3">
                    <label class="form-label" for="project-title-input">Cliente</label>
                    <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title">
                  </div>
                </div>
                <div class="col-6">
                  <div class="mb-3">
                    <label class="form-label" for="project-title-input">Obra</label>
                    <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title">
                  </div>
                </div>
              </div>
  
              <div class="row">
                <div class="col-6">
                  <div class="mb-3">
                    <label class="form-label" for="project-title-input">Clasificación cotización</label>
                    <select class="form-select" id="project-title-input">
                      <option selected>Seleccione...</option>
                      <option value="1">Proyecto Nuevo</option>
                      <option value="2">Exportación</option>
                      <option value="3">Recotización</option>
                      <option value="4">Adicional</option>
                    </select>
                  </div>
                </div>
                <div class="col-6">
                  <div class="mb-3">
                    <label class="form-label" for="project-title-input">Clasificación obra</label>
                    <select class="form-select" id="project-title-input">
                      <option selected>Seleccione...</option>
                      <option value="1">Institucional</option>
                      <option value="2">Vivienda</option>
                    </select>
                  </div>
                </div>
              </div>
  
              <div class="row">
                <div class="col-6">
                  <div class="mb-3">
                    <label class="form-label" for="project-title-input">Fecha estimada contratación</label>
                    <input type="date" class="form-control" id="project-title-input" placeholder="Enter project title">
                  </div>
                </div>
                <div class="col-6">
                  <div class="mb-3">
                    <label class="form-label" for="project-title-input">Fecha estimada instalación</label>
                    <input type="date" class="form-control" id="project-title-input" placeholder="Enter project title">
                  </div>
                </div>
              </div>
  
              <div class="row">
                <div class="col-12">
                  <div class="mb-3">
                    <label class="form-label" for="project-title-input">Observaciones</label>
                    <textarea class="form-control" id="project-title-input" rows="3" placeholder="Enter project title"></textarea>
                  </div>
                </div>
              </div>
              
            </div>
          </div>


          <div class="card mt-2 mb-3">
            <div class="card-body p-0" style="margin-inline: 0px !important;">
              <div class="accordion-item border-0">
                <h2 class="accordion-header border-bottom" id="headingOne">
                  <!-- Use DIV instead of A, and give it the accordion-button class -->
                  <div class="d-flex align-items-center p-2 shadow-none collapsed p-3" 
                      role="button" 
                      data-bs-toggle="collapse" 
                      data-bs-target="#collapseOne" 
                      aria-expanded="false" 
                      aria-controls="collapseOne">
                    <i class="ri ri-file-list-2-line fs-16 text-primary me-2"></i>
                    <h5 class="card-title mb-0 flex-fill">Información general</h5>

                    <i class="ri ri-arrow-down-s-line fs-18 ms-auto"></i>
                  </div>

                </h2>
          
                <div
                  id="collapseOne"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingOne"
                  data-bs-parent="#accordionExample"
                >
                {{-- style="border-top: solid 1px rgb(224, 224, 224)" --}}
                  <div class="accordion-body p-3">
                    <div>
                      <div class="row">
                        <div class="col-6">
                          <div class="mb-3">
                            <label class="form-label" for="project-title-input">Cliente</label>
                            <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title">
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="mb-3">
                            <label class="form-label" for="project-title-input">Obra</label>
                            <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title">
                          </div>
                        </div>
                      </div>
          
                      <div class="row">
                        <div class="col-6">
                          <div class="mb-3">
                            <label class="form-label" for="project-title-input">Clasificación cotización</label>
                            <select class="form-select" id="project-title-input">
                              <option selected>Seleccione...</option>
                              <option value="1">Proyecto Nuevo</option>
                              <option value="2">Exportación</option>
                              <option value="3">Recotización</option>
                              <option value="4">Adicional</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="mb-3">
                            <label class="form-label" for="project-title-input">Clasificación obra</label>
                            <select class="form-select" id="project-title-input">
                              <option selected>Seleccione...</option>
                              <option value="1">Institucional</option>
                              <option value="2">Vivienda</option>
                            </select>
                          </div>
                        </div>
                      </div>
          
                      <div class="row">
                        <div class="col-6">
                          <div class="mb-3">
                            <label class="form-label" for="project-title-input">Fecha estimada contratación</label>
                            <input type="date" class="form-control" id="project-title-input" placeholder="Enter project title">
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="mb-3">
                            <label class="form-label" for="project-title-input">Fecha estimada instalación</label>
                            <input type="date" class="form-control" id="project-title-input" placeholder="Enter project title">
                          </div>
                        </div>
                      </div>
          
                      <div class="row">
                        <div class="col-12">
                          <div class="mb-3">
                            <label class="form-label" for="project-title-input">Observaciones</label>
                            <textarea class="form-control" id="project-title-input" rows="3" placeholder="Enter project title"></textarea>
                          </div>
                        </div>
                      </div>
                      
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="card mb-2">
            <div class="card-header py-2">
              <div class="d-flex align-items-center">
                <i class="ri ri-stack-line fs-16 text-primary me-2"></i>
                <h5 class="card-title mb-0">Items</h5>
                <button type="button" class="btn btn-sm btn-outline-success waves-effect waves-light ms-auto"> <i class="ri ri-add-line fs-15 align-middle"></i>Nuevo</button>
              </div>
            </div>
            
          </div>

          {{-- <div class="card mb-2" v-for="(item, index) in items">
            <div class="card-body p-2" style="margin-inline: 0px !important;">
              <div class="accordion-item border-0">
                <h2 class="accordion-header" :id="'headingOne' + index">
                  <!-- Use DIV instead of A, and give it the accordion-button class -->
                  <div
                    class="accordion-button p-2 shadow-none collapsed"
                    role="button"
                    data-bs-toggle="collapse"
                    :data-bs-target="'#collapseOne' + index"
                    aria-expanded="false"
                    :aria-controls="'collapseOne' + index"
                  >
                    <div class="row align-items-center g-3 w-100">
                      <div class="col-auto">
                        <div class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 border">
                          <div class="text-center">
                            <h5 class="mb-0">@{{ item.item }}</h5>
                            <div class="text-muted">Item</div>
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
                      <div class="col-auto px-4">
                        <i class="ri ri-arrow-down-s-line fs-18"></i>
                      </div>
                    </div>
                    <!-- === Fin de tu ROW personalizado === -->
                  </div>
                </h2>
          
                <div
                  :id="'collapseOne' + index "
                  class="accordion-collapse collapse"
                  :aria-labelledby="'headingOne' + index"
                  data-bs-parent="#accordionExample"
                >
                  <div class="accordion-body">
                    <div class="alert alert-light text-reset border rounded-2 m-0 mt-1 d-flex align-items-center" role="alert">
                      <i class="ri ri-stack-line fs-16"></i>
                      <div class="flex-grow-1 text-reset ms-2">
                          <b>Composición</b>
                      </div>
                      <div class="flex-shrink-0">
                          <a href="#!" class="text-primary text-decoration-underline me-2"><b>Duplicar</b></a>
                          <a href="#!" class="text-success text-decoration-underline"><b>Agregar</b></a>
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
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
  
                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>

                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>


                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>


                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>


                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>


                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>


                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>


                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>


                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>


                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>


                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>


                          <tr>
                            <td class="priority-cell">VENTANA TORINO
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                  <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                  <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="priority-cell">OX
                              <div class="priority-dropdown">
                                <input type="text" placeholder="Buscar una opción…" />
                                <div class="header">Selecciona o crea una opción</div>
                                <ul>
                                  <li data-value="OX"><span class="label">OX</span></li>
                                  <li data-value="XO"><span class="label">XO</span></li>
                                  <li data-value="OXO"><span class="label">OXO</span></li>
                                </ul>
                              </div>
                            </td>
                            <td class="editable">99</td>
                            <td class="editable">99.999</td>
                            <td class="editable">99.999</td>
                            <td class="editable">999</td>
                            <td class="editable">UND</td>
                            <td class="editable">$ 999.999.999,99</td>
                            <td class="editable">Notas</td>
                            <td class="py-0">
                              <div class="hstack gap-3 fs-15">
                                <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                              </div>
                            </td>
                          </tr>
                          

  
                        </tbody>
                        <tfoot style="background-color: #f1f1f173; cursor: pointer;">
                          <tr>
                            <td colspan="9">
                              <h6 class="m-0 text-muted">
                                <i class="ri ri-add-line fs-15 align-middle"></i>Nuevo detalle
                              </h6>
                            </td>
                            <td></td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>



                  </div>
                </div>
              </div>
            </div>
          </div> --}}

          <draggable v-model="items" handle=".drag-handle" class="list-unstyled">
            <div class="card mb-2" v-for="(item, index) in items">
              <div class="card-body p-2" style="margin-inline: 0px !important;">
                <div class="accordion-item border-0">
                  <h2 class="accordion-header d-flex" :id="'headingOne' + index">
                    <!-- Use DIV instead of A, and give it the accordion-button class -->
                    <i class="mdi mdi-drag fs-22 pt-3 text-muted drag-handle" style="cursor: grab;"></i>
                    <div
                      class="accordion-button p-2 shadow-none collapsed"
                      role="button"
                      data-bs-toggle="collapse"
                      :data-bs-target="'#collapseOne' + index"
                      aria-expanded="false"
                      :aria-controls="'collapseOne' + index"
                    >
                      <div class="row align-items-center g-3 w-100">
                        <div class="col-auto d-flex ps-0">
                          {{-- <i class="mdi mdi-drag fs-22 pt-2 text-muted drag-handle" style="cursor: grab;"></i> --}}
                          <div class="avatar-sm p-1 py-2 h-auto rounded-3 border" :class="'bg-soft-' + item.tipo + ' border-' + item.tipo ">
                            <div class="text-center">
                              <h5 class="mb-0" :class="'text-' + item.tipo">@{{ item.item }}</h5>
                              <div  :class="'text-' + item.tipo">Item</div>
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
                        <div class="col-auto px-4">
                          <i class="ri ri-arrow-down-s-line fs-18"></i>
                        </div>
                      </div>
                      <!-- === Fin de tu ROW personalizado === -->
                    </div>
                  </h2>
            
                  <div
                    :id="'collapseOne' + index "
                    class="accordion-collapse collapse"
                    :aria-labelledby="'headingOne' + index"
                    data-bs-parent="#accordionExample"
                  >
                    <div class="accordion-body">
                      <div class="alert alert-light text-reset border rounded-2 m-0 mt-1 d-flex align-items-center" role="alert">
                        <i class="ri ri-stack-line fs-16"></i>
                        <div class="flex-grow-1 text-reset ms-2">
                            <b>Composición</b>
                        </div>
                        <div class="flex-shrink-0">
                            <a href="#!" class="text-primary text-decoration-underline me-2"><b>Duplicar</b></a>
                            <a href="#!" class="text-success text-decoration-underline"><b>Agregar</b></a>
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
                              <th></th>
                            </tr>
                          </thead>
                          <tbody>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                            <tr>
                              <td class="priority-cell">VENTANA TORINO
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
                                    <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
                                    <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="priority-cell">OX
                                <div class="priority-dropdown">
                                  <input type="text" placeholder="Buscar una opción…" />
                                  <div class="header">Selecciona o crea una opción</div>
                                  <ul>
                                    <li data-value="OX"><span class="label">OX</span></li>
                                    <li data-value="XO"><span class="label">XO</span></li>
                                    <li data-value="OXO"><span class="label">OXO</span></li>
                                  </ul>
                                </div>
                              </td>
                              <td class="editable">99</td>
                              <td class="editable">99.999</td>
                              <td class="editable">99.999</td>
                              <td class="editable">999</td>
                              <td class="editable">UND</td>
                              <td class="editable">$ 999.999.999,99</td>
                              <td class="editable">Notas</td>
                              <td class="py-0">
                                <div class="hstack gap-3 fs-15">
                                  <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
                                  <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
                                </div>
                              </td>
                            </tr>

                          </tbody>
                          <tfoot style="background-color: #f1f1f173; cursor: pointer;">
                            <tr>
                              <td colspan="9">
                                <h6 class="m-0 text-muted">
                                  <i class="ri ri-add-line fs-15 align-middle"></i>Nuevo detalle
                                </h6>
                              </td>
                              <td></td>
                            </tr>
                          </tfoot>
                        </table>
                      </div>



                    </div>
                  </div>
                </div>
              </div>
            </div>
          </draggable>



        </div>

        <div id="items-cotizacion" style="display: none">
          <div class="card mb-2">
            <div class="card-header py-2">
              <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Items</h5>
                <button type="button" class="btn btn-sm btn-outline-success waves-effect waves-light"> <i class="ri ri-add-line fs-15 align-middle"></i>Nuevo</button>
              </div>
            </div>
            
          </div>

          {{-- ACCORDION --}}
          <div class="card mb-2" v-for="(item, index) in items">
            <div class="card-body p-2" style="margin-inline: 0px !important;">
              <div class="accordion-item border-0">
                <h2 class="accordion-header" :id="'headingOne' + index">
                  <!-- Use DIV instead of A, and give it the accordion-button class -->
                  <div
                    class="accordion-button p-2 shadow-none collapsed"
                    role="button"
                    data-bs-toggle="collapse"
                    :data-bs-target="'#collapseOne' + index"
                    aria-expanded="false"
                    :aria-controls="'collapseOne' + index"
                  >
                    <div class="row align-items-center g-3 w-100">
                      <div class="col-auto">
                        <div class="avatar-sm p-1 py-2 h-auto bg-light rounded-3 border">
                          <div class="text-center">
                            <h5 class="mb-0">@{{ item.item }}</h5>
                            <div class="text-muted">Item</div>
                          </div>
                        </div>
                      </div>
                      <div class="col">
                        <div class="row">
                          <div class="col">
                            <h5 class="mt-0 mb-1 fs-13">
                              <span class="text-reset">Ref:</span>
                              <a href="#" class="text-muted fs-14 mb-0">@{{ item.ref }}</a>
                            </h5>
                          </div>
                          <div class="col-4">
                            <h5 class="mt-0 mb-1 fs-13">
                              <span class="text-reset">Cant:</span>
                              <a href="#" class="text-muted fs-14 mb-0">@{{ item.cantidad }}</a>
                            </h5>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col">
                            <div class="row">
                              <div class="col">
                                <h5 class="mt-0 mb-1 fs-13">
                                  <span class="text-reset">L:</span>
                                  <a href="#" class="text-muted fs-14 mb-0">@{{ item.largo }}</a>
                                </h5>
                              </div>
                              <div class="col">
                                <h5 class="mt-0 mb-1 fs-13">
                                  <span class="text-reset">H:</span>
                                  <a href="#" class="text-muted fs-14 mb-0">@{{ item.alto }}</a>
                                </h5>
                              </div>
                            </div>
                          </div>
                          <div class="col-4">
                            <h5 class="mt-0 mb-1 fs-13">
                              <span class="text-reset">Area:</span>
                              <a href="#" class="text-muted fs-14 mb-0">@{{ item.area }}</a>
                            </h5>
                          </div>
                        </div>
                      </div>
                      <div class="col">
                        <h5 class="mt-0 mb-1 fs-13">
                          <span class="text-reset">Ubicación:</span>
                          <a href="#" class="text-muted fs-14 mb-0">@{{ item.ubicacion }}</a>
                        </h5>
                        <h5 class="mt-0 mb-1 fs-13">
                          <span class="text-reset">Valor Unit:</span>
                          <a href="#" class="text-muted fs-14 mb-0">$ @{{ item.valor_unit }}</a>
                        </h5>
                      </div>
                      <div class="col">
                        <h5 class="mt-0 mb-1 fs-13">
                          <span class="text-reset">Serie:</span>
                          <a href="#" class="text-muted fs-14 mb-0">@{{ item.serie }}</a>
                        </h5>
                        <h5 class="mt-0 mb-1 fs-13">
                          <span class="text-reset">Valor total:</span>
                          <a href="#" class="text-muted fs-14 mb-0">$ @{{ item.valor_total }}</a>
                        </h5>
                      </div>
                      <div class="col-auto px-4">
                        <i class="ri ri-arrow-down-s-line fs-18"></i>
                      </div>
                    </div>
                    <!-- === Fin de tu ROW personalizado === -->
                  </div>
                </h2>
          
                <div
                  :id="'collapseOne' + index "
                  class="accordion-collapse collapse"
                  :aria-labelledby="'headingOne' + index"
                  data-bs-parent="#accordionExample"
                >
                {{-- style="border-top: solid 1px rgb(224, 224, 224)" --}}
                  <div class="accordion-body">
                    <div class="alert alert-light text-reset border rounded-2 m-0 mt-1 d-flex align-items-center" role="alert">
                      <i class="ri ri-stack-line fs-16"></i>
                      <div class="flex-grow-1 text-reset ms-2">
                          <b>Composición</b>
                      </div>
                      <div class="flex-shrink-0">
                          <a href="#!" class="text-success text-decoration-underline"><b>Agregar</b></a>
                      </div>
                    </div>

                    <div class="detalles pt-3 ps-4">

                      <div class="row border-bottom">
                        <div class="col">
                          <h6>Articulo</h6>
                        </div>
                        <div class="col">
                          <h6>Tipologia</h6>
                        </div>
                        <div class="col">
                          <h6>Cantidad</h6>
                        </div>
                        <div class="col">
                          <h6>L x H</h6>
                        </div>
                        
                        <div class="col">
                          <h6>M2 Unit</h6>
                        </div>
                        <div class="col">
                          <h6>M2 total</h6>
                        </div>
                        <div class="col">
                          <h6>Unidad</h6>
                        </div>
                        <div class="col">
                          <h6>$/Unid</h6>
                        </div>
                        <div class="col">
                          <h6>$/Total</h6>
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
              </div>
            </div>
          </div>


        </div>

        <div class="card" id="card-botones" style="display: block">
          <div class="card-body">
            <div class="d-flex align-items-start gap-3">
              <button type="button" class="btn btn-light btn-label previestab" data-previous="steparrow-gen-info-tab"><i class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Anterior</button>
              <button type="button" class="btn btn-success btn-label right ms-auto nexttab nexttab" data-nexttab="pills-experience-tab"><i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Siguiente</button>
            </div>
          </div>
        </div>

      </div>
      <!-- end col -->
      <div class="col-lg-3" style="display: block">
        {{-- <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Pasos</h5>
          </div>
          <div class="card-body px-2" style="margin-inline: 0px !important;">
            
            <div class="profile-timeline">
              <div class="accordion accordion-flush" id="accordionFlushExample">
                <div class="accordion-item border-0">
                  <div class="accordion-header" id="headingOne">
                    <a class="accordion-button p-2 shadow-none collapsed" href="#!">
                      <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 avatar-xxs ms-1">
                          <div class="avatar-title bg-success rounded-circle">
                            <i class="ri ri-check-line"></i>
                          </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                          <h6 class="fs-13 mb-0 fw-semibold">Información general</span>
                          </h6>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div id="collapseOne" class="accordion-collapse">
                    <div class="accordion-body ms-0 ps-5 py-0" style="margin-top: -7px">
                      Completa los datos básicos del cliente y el proyecto.
                    </div>
                  </div>
                </div>
                <div class="accordion-item border-0">
                  <div class="accordion-header" id="headingTwo">
                    <a class="accordion-button p-2 shadow-none collapsed" href="#!">
                      <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 avatar-xxs ms-1">
                          <div class="avatar-title bg-success rounded-circle">
                            <i class="ri ri-check-line"></i>
                          </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                          <h6 class="fs-13 mb-1 fw-semibold">Arma tu cotización</span>
                          </h6>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div id="collapseTwo" class="accordion-collapse" >
                    <div class="accordion-body ms-2 ps-5 py-0" style="margin-top: -7px">
                      Selecciona y arma los productos a incluir.
                    </div>
                  </div>
                </div>
                <div class="accordion-item border-0">
                  <div class="accordion-header" id="headingThree">
                    <a class="accordion-button p-2 shadow-none" href="#!">
                      <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 avatar-xxs ms-1">
                          <div class="avatar-title bg-success rounded-circle">
                            <i class="ri ri-check-line"></i>
                          </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                          <h6 class="fs-13 mb-1 fw-semibold">Recursos e instalación</span>
                          </h6>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div id="collapseThree" class="accordion-collapse">
                    <div class="accordion-body ms-2 ps-5 py-0" style="margin-top: -7px">
                      Detalla el personal, equipos y accesorios necesarios.
                    </div>
                  </div>
                </div>

                <div class="accordion-item border-0">
                  <div class="accordion-header" id="headingThree">
                    <a class="accordion-button p-2 shadow-none" href="#!">
                      <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 avatar-xxs ms-1">
                          <div class="avatar-title bg-light border border-success text-success rounded-circle">
                            4
                          </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                          <h6 class="fs-13 mb-1 fw-semibold">Parametros de cotización</span>
                          </h6>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div id="collapseThree" class="accordion-collapse">
                    <div class="accordion-body ms-2 ps-5 py-0" style="margin-top: -7px">
                      Ajusta condiciones, plazos, iva y costos adicionales.
                    </div>
                  </div>
                </div>
              </div>
              <!--end accordion-->
            </div>
            

          </div>
          <!-- end card body -->
        </div> --}}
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

              <div class="d-flex py-2 border-bottom">
                <div class="flex-grow-1 ms-2">
                  <h6 class="mb-1">Descuento</h6>
                  <div>
                    <span class="fs-12 mb-0 text-muted">10 %</span>
                    <span class="fs-12 mb-0 text-muted text-decoration-underline ms-1" data-bs-toggle="modal" data-bs-target="#modal-descuento" style="cursor: pointer">Editar</span>
                  </div>
                </div>
                <div class="flex-shrink-0 text-end">
                  <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$99.999.999.999,99</font></font></h6>
                </div>
              </div>

              <div class="d-flex py-2 border-bottom">
                <div class="flex-grow-1 ms-2">
                  <h6 class="mb-1">AIU</h6>
                  <div>
                    <span class="fs-12 mb-0 text-muted">20 %</span>
                    <span class="fs-12 mb-0 text-muted text-decoration-underline ms-1" data-bs-toggle="modal" data-bs-target="#modal-aiu" style="cursor: pointer">Editar</span>
                  </div>
                </div>
                <div class="flex-shrink-0 text-end">
                  <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$199.999.999.999,00</font></font></h6>
                </div>
              </div>

              <div class="d-flex py-2 border-bottom">
                <div class="flex-grow-1 ms-2">
                  <h6 class="mb-1">Iva</h6>
                  <div>
                    <span class="fs-12 mb-0 text-muted">Pleno 19%</span>
                    <span class="fs-12 mb-0 text-muted text-decoration-underline ms-1" data-bs-toggle="modal" data-bs-target="#modal-iva" style="cursor: pointer">Editar</span>
                  </div>
                </div>
                <div class="flex-shrink-0 text-end">
                  <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$189.999.999.999,00</font></font></h6>
                </div>
              </div>

              <div class="d-flex py-2 border-bottom">
                <div class="flex-grow-1 ms-2">
                  <h6 class="mb-1">Total</h6>
                  <p class="fs-12 mb-0 text-muted">100%</p>
                </div>
                <div class="flex-shrink-0 text-end">
                  <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$999.999.999.999,99</font></font></h6>
                </div>
              </div>

            </div>
          </div>
        </div>
        <!-- end card -->
      </div>
    </div>
    <!-- end row -->
  </div>

  <!-- Default Modals -->
  {{-- <button type="button" class="btn btn-primary " >Standard Modal</button> --}}
  <div id="modal-descuento" class="modal fade" tabindex="-1" aria-labelledby="modal-descuento-label" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-descuento-label">Descuento</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
              <div class="modal-body">
                <div class="row align-items-center team-row mb-1">
                  <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                    <div class="col-3">
                      <strong>Subtotal</strong>
                    </div>
                    <div class="col-3">
                      <strong>Porcentaje desc.</strong>
                    </div>
                    <div class="col-3 text-end">
                      <strong>Descuento</strong>
                    </div>
                    <div class="col-3 text-end">
                      <strong>Total</strong>
                    </div>
                  </div>
                  <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                    <div class="col-3">
                      <span>$ 4.337.494,00</span>
                    </div>
                    <div class="col-3 d-flex justify-content-end">
                      <div class="input-group input-group-sm">
                        <input type="number" min="0" max="100" class="form-control">
                        <span id="inputGroup-sizing-sm" class="input-group-text">%</span>
                      </div>
                    </div>
                    <div class="col-3 d-flex justify-content-end">
                      <span>$ 0,00</span>
                    </div>
                    <div class="col-3 d-flex justify-content-end">
                      <span>$ 4.337.494,00</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                  <button type="button" class="btn btn-primary ">Guardar</button>
              </div>

          </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
  </div><!-- /.modal -->

  <div id="modal-aiu" class="modal fade" tabindex="-1" aria-labelledby="modal-aiu-label" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-aiu-label">Aiu</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
              <div class="modal-body">
                <div class="row align-items-center team-row mb-1">
                  <div class="row border-bottom-dashed border-bottom pb-1 mb-2 pe-0">
                    <div class="col-2">
                      <strong>Subtotal</strong>
                    </div>
                    <div class="col-8">
                      <div class="row">
                        <div class="col-4">
                          <strong>Administración</strong>
                        </div>
                        <div class="col-4">
                          <strong>Imprevistos</strong>
                        </div>
                        <div class="col-4">
                          <strong>Utilidad</strong>
                        </div>
                      </div>
                    </div>
                    <div class="col-2 text-end">
                      <strong>Total</strong>
                    </div>

                  </div>
                  <div class="row border-bottom-dashed border-bottom pb-1 mb-2 pe-0">
                    <div class="col-2">
                      <span>$ 4.337.494,00</span>
                    </div>
                    <div class="col-8">
                      <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                          <div class="input-group input-group-sm">
                            <input type="number" min="0" max="100" class="form-control">
                            <span id="inputGroup-sizing-sm" class="input-group-text">%</span>
                          </div>
                        </div>
                        <div class="col-4 d-flex justify-content-end">
                          <div class="input-group input-group-sm">
                            <input type="number" min="0" max="100" class="form-control">
                            <span id="inputGroup-sizing-sm" class="input-group-text">%</span>
                          </div>
                        </div>
                        <div class="col-4 d-flex justify-content-end">
                          <div class="input-group input-group-sm">
                            <input type="number" min="0" max="100" class="form-control">
                            <span id="inputGroup-sizing-sm" class="input-group-text">%</span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-2 text-end">
                      <span>$ 4.337.494,00</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                  <button type="button" class="btn btn-primary ">Guardar</button>
              </div>

          </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
  </div><!-- /.modal -->


  <div id="modal-iva" class="modal fade" tabindex="-1" aria-labelledby="modal-iva-label" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-iva-label">Iva</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
              <div class="modal-body">
                <div class="row align-items-center team-row mb-1">
                  <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                    <div class="col-3">
                      <strong>Subtotal</strong>
                    </div>
                    <div class="col-3">
                      <strong>Tipo Iva.</strong>
                    </div>
                    <div class="col-3 text-end">
                      <strong>Iva</strong>
                    </div>
                    <div class="col-3 text-end">
                      <strong>Total</strong>
                    </div>
                  </div>
                  <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                    <div class="col-3">
                      <span>$ 4.337.494,00</span>
                    </div>
                    <div class="col-3 d-flex justify-content-end">
                      <div class="input-group input-group-sm">
                        <input type="number" min="0" max="100" class="form-control">
                        <span id="inputGroup-sizing-sm" class="input-group-text">%</span>
                      </div>
                    </div>
                    <div class="col-3 d-flex justify-content-end">
                      <span>$ 0,00</span>
                    </div>
                    <div class="col-3 d-flex justify-content-end">
                      <span>$ 4.337.494,00</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                  <button type="button" class="btn btn-primary ">Guardar</button>
              </div>

          </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
  </div><!-- /.modal -->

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


<style>
  .wizard {
    display: flex;
    align-items: center;
    font-family: Arial, sans-serif;
  }
  .wizard .step {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex-shrink: 0;
  }
  .wizard .step + .connector {
    flex: 1;
    height: 1px;
    background: #ccc;
    margin: 0 12px;
  }
  .wizard .step i {
    font-size: 24px;
    line-height: 1;
  }
  .wizard .step span {
    margin-top: 4px;
    font-size: 14px;
    /* font-weight: 600; */
  }

  /* Estados */
  .wizard .step.completed i,
  .wizard .step.completed span {
    color: #0ab39c;
  }
  /* .wizard .step.current i,
  .wizard .step.current span {
    color: #6c63ff;
  } */
  .wizard .step.upcoming i,
  .wizard .step.upcoming span {
    color: #6c757d;
  }
</style>


<style>
  td.editing { /* opcional: distinguir la celda en edición */
    background: #f8f9fa;
  }
  .floating-input {
    position: absolute;
    z-index: 1000;
    width: 240px;             /* ancho fijo que desees */
    height: 40px; 
    padding: 4px 8px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
  }
  .floating-input:focus {
    outline: none;
    border-color: #bbbbbb;
    box-shadow: 0 0 4px rgba(196, 196, 196, 0.6);
  }
</style>



<style>
  /* --- SOLO para el campo .priority-cell --- */
  .priority-cell {
    position: relative;
    cursor: pointer;
    overflow: visible;
  }

  .priority-cell .priority-dropdown {
    display: none;
    position: absolute;
    top: 100%; left: 0;
    width: 220px;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-top: 4px;
    z-index: 10;
  }
  .priority-cell .priority-dropdown.show { display: block; }

  /* Input*/
  .priority-cell .priority-dropdown input {
    width:100%; box-sizing:border-box;
    border:none; border-bottom:1px solid #eee;
    padding:8px; font-size:14px;
  }
  .priority-cell .priority-dropdown input:focus {
    outline:none; background:#f9f9f9;
  }

  /* Cabecera */
  .priority-cell .priority-dropdown .header {
    font-size:12px; padding:6px 8px;
    border-bottom:1px solid #eee; color:#666;
  }

  /* Opciones */
  .priority-cell .priority-dropdown ul {
    list-style:none; margin:0; padding:0;
    max-height:160px; overflow-y:auto;
  }
  .priority-cell .priority-dropdown li {
    display:flex; align-items:center;
    padding:6px 8px; cursor:pointer;
  }
  .priority-cell .priority-dropdown li:hover {
    background:#f2f8ff;
  }
  .priority-cell .priority-dropdown li .dot {
    width:10px; height:10px; border-radius:50%;
    margin-right:8px; flex-shrink:0;
  }
  .priority-cell .priority-dropdown li .label {
    font-size:14px; color:#333;
  }
  .priority-cell .priority-dropdown li.hidden {
    display:none;
  }

</style>

<style>
  /* --- Solo afecta a la celda .editable-textarea --- */
  td.editable-textarea {
      position: relative;
      cursor: pointer;
      overflow: visible;
    }
    /* El textarea flotante */
    td.editable-textarea .textarea-overlay {
      position: absolute;
      top: 0; left: 0;
      width: 240px;
      height: 100px;
      padding: 4px;
      box-sizing: border-box;
      font-family: inherit;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
      resize: none;
      background: #fff;
      z-index: 10;
    }
    td.editable-textarea .textarea-overlay:focus {
      outline: none;
      border-color: #66afe9;
      box-shadow: 0 0 5px rgba(102,175,233,0.6);
    }
</style>

<style>
  th {
    padding: 7px !important;
  }

  td {
    padding: 7px !important;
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

  <!-- 2. SortableJS (requisito de vuedraggable) -->
  <script src="https://unpkg.com/sortablejs@1.14.0/Sortable.min.js"></script>
  <!-- 3. Vue Draggable v2.x para Vue2 -->
  <script src="https://unpkg.com/vuedraggable@2.24.3/dist/vuedraggable.umd.min.js"></script> 

  <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js"
  integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ=="
  crossorigin="anonymous"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="/js/global.js"></script>
  <script src="{{ mix('js/app.js') }}"></script>


  <script src="/js/cotizaciones/cotizaciones.js"></script>

  <script>
    Vue.component('draggable', window['vuedraggable'])

    let activeTd = null;
    let origText = '';

    document.querySelectorAll('td.editable').forEach(td => {
      td.addEventListener('click', e => {
        e.stopPropagation();
        // Si ya hay un input abierto, cerrarlo primero
        if (activeTd) commitEdit();

        startEdit(td);
      });
    });

    document.addEventListener('click', e => {
      if (activeTd && !e.target.classList.contains('floating-input')) {
        commitEdit();
      }
    });

    function startEdit(td) {
      activeTd = td;
      origText = td.textContent.trim();
      td.classList.add('editing');

      const rect = td.getBoundingClientRect();
      const input = document.createElement('input');
      input.type = 'text';
      input.value = origText;
      input.className = 'floating-input';

      // posición absoluta respecto al viewport
      input.style.top  = (window.scrollY + rect.top) + 'px';
      input.style.left = (window.scrollX + rect.left) + 'px';

      document.body.appendChild(input);
      input.focus();

      // eventos de finalización
      input.addEventListener('blur', commitEdit);
      input.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
          commitEdit();
        }
        if (e.key === 'Escape') {
          cancelEdit();
        }
      });
    }

    function commitEdit() {
      if (!activeTd) return;
      const input = document.querySelector('.floating-input');
      const newValue = input.value.trim();
      // reemplaza texto en la celda
      activeTd.textContent = newValue !== '' ? newValue : origText;
      cleanup();
    }

    function cancelEdit() {
      if (!activeTd) return;
      activeTd.textContent = origText;
      cleanup();
    }

    function cleanup() {
      const input = document.querySelector('.floating-input');
      if (input) document.body.removeChild(input);
      activeTd.classList.remove('editing');
      activeTd = null;
      origText = '';
    }
  </script>


<script>
  // SOLO para celdas .priority-cell
  document.querySelectorAll('td.priority-cell').forEach(td => {
    const dd = td.querySelector('.priority-dropdown');
    const input = dd.querySelector('input');
    const items = dd.querySelectorAll('li');

    td.addEventListener('click', e => {
      e.stopPropagation();
      // cerrar cualquier otro
      document.querySelectorAll('.priority-dropdown.show').forEach(d => d.classList.remove('show'));
      dd.classList.toggle('show');
      input.value = '';
      filterItems('');
      input.focus();
    });

    input.addEventListener('input', ()=> filterItems(input.value));

    function filterItems(text) {
      const q = text.trim().toLowerCase();
      items.forEach(li => {
        const lbl = li.querySelector('.label').textContent.toLowerCase();
        li.classList.toggle('hidden', !lbl.includes(q));
      });
    }

    items.forEach(li => li.addEventListener('click', ()=>{
      td.firstChild.textContent = li.dataset.value;
      dd.classList.remove('show');
    }));
  });

  // cerrar al clicar fuera (solo afecta dropdowns de .priority-cell)
  document.addEventListener('click', e => {
      if (!e.target.closest('td.priority-cell')) {
        document.querySelectorAll('td.priority-cell .priority-dropdown.show')
          .forEach(dd => dd.classList.remove('show'));
      }
    });

</script>

@stop
