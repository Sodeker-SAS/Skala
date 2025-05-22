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
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Información general</h5>
          </div>
          <div class="card-body">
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
                  <label class="form-label" for="project-title-input">Ciudad</label>
                  <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title">
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label" for="project-title-input">Acabado</label>
                  <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title">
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

{{-- 
            <div class="mb-3">
              <label class="form-label" for="project-thumbnail-img">Thumbnail Image</label>
              <input class="form-control" id="project-thumbnail-img" type="file" accept="image/png, image/gif, image/jpeg">
            </div>
            <div class="mb-3">
              <label class="form-label">Project Description</label>
              <div id="ckeditor-classic" style="display: none;">
                <p>It will be as simple as occidental in fact, it will be Occidental. To an English person, it will seem like simplified English, as a skeptical Cambridge friend of mine told me what Occidental is. The European languages are members of the same family. Their separate existence is a myth. For science, music, sport, etc, Europe uses the same vocabulary.</p>
                <ul>
                  <li>Product Design, Figma (Software), Prototype</li>
                  <li>Four Dashboards : Ecommerce, Analytics, Project etc.</li>
                  <li>Create calendar, chat and email app pages.</li>
                  <li>Add authentication pages</li>
                </ul>
              </div>
              <div class="ck ck-reset ck-editor ck-rounded-corners" role="application" dir="ltr" lang="en" aria-labelledby="ck-editor__label_e9a3198f91ec017870112497e9d07e437">
                <label class="ck ck-label ck-voice-label" id="ck-editor__label_e9a3198f91ec017870112497e9d07e437">Rich Text Editor</label>
                <div class="ck ck-editor__top ck-reset_all" role="presentation">
                  <div class="ck ck-sticky-panel">
                    <div class="ck ck-sticky-panel__placeholder" style="display: none;"></div>
                    <div class="ck ck-sticky-panel__content">
                      <div class="ck ck-toolbar ck-toolbar_grouping" role="toolbar" aria-label="Editor toolbar" tabindex="-1">
                        <div class="ck ck-toolbar__items">
                          <button class="ck ck-button ck-disabled ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_e75f320d78b23360efe87ea0a07efe55a" aria-disabled="true" data-cke-tooltip-text="Undo (⌘Z)" data-cke-tooltip-position="s">
                            <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                              <path d="m5.042 9.367 2.189 1.837a.75.75 0 0 1-.965 1.149l-3.788-3.18a.747.747 0 0 1-.21-.284.75.75 0 0 1 .17-.945L6.23 4.762a.75.75 0 1 1 .964 1.15L4.863 7.866h8.917A.75.75 0 0 1 14 7.9a4 4 0 1 1-1.477 7.718l.344-1.489a2.5 2.5 0 1 0 1.094-4.73l.008-.032H5.042z"></path>
                            </svg>
                            <span class="ck ck-button__label" id="ck-editor__aria-label_e75f320d78b23360efe87ea0a07efe55a">Undo</span>
                          </button>
                          <button class="ck ck-button ck-disabled ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_e00345310992c44fb5de8edc54072b41e" aria-disabled="true" data-cke-tooltip-text="Redo (⌘Y)" data-cke-tooltip-position="s">
                            <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                              <path d="m14.958 9.367-2.189 1.837a.75.75 0 0 0 .965 1.149l3.788-3.18a.747.747 0 0 0 .21-.284.75.75 0 0 0-.17-.945L13.77 4.762a.75.75 0 1 0-.964 1.15l2.331 1.955H6.22A.75.75 0 0 0 6 7.9a4 4 0 1 0 1.477 7.718l-.344-1.489A2.5 2.5 0 1 1 6.039 9.4l-.008-.032h8.927z"></path>
                            </svg>
                            <span class="ck ck-button__label" id="ck-editor__aria-label_e00345310992c44fb5de8edc54072b41e">Redo</span>
                          </button>
                          <span class="ck ck-toolbar__separator"></span>
                          <div class="ck ck-dropdown ck-heading-dropdown">
                            <button class="ck ck-button ck-off ck-button_with-text ck-dropdown__button" type="button" tabindex="-1" aria-label="Heading" data-cke-tooltip-text="Heading" data-cke-tooltip-position="s" aria-haspopup="true" aria-expanded="false">
                              <span class="ck ck-button__label" id="ck-editor__aria-label_ee981727866a90f9f1eb077e8935bffbe">Paragraph</span>
                              <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-dropdown__arrow" viewBox="0 0 10 10">
                                <path d="M.941 4.523a.75.75 0 1 1 1.06-1.06l3.006 3.005 3.005-3.005a.75.75 0 1 1 1.06 1.06l-3.549 3.55a.75.75 0 0 1-1.168-.136L.941 4.523z"></path>
                              </svg>
                            </button>
                            <div class="ck ck-reset ck-dropdown__panel ck-dropdown__panel_se"></div>
                          </div>
                          <span class="ck ck-toolbar__separator"></span>
                          <button class="ck ck-button ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_e80686f23786c979f3092a2a4e0ec7e4b" aria-pressed="false" data-cke-tooltip-text="Bold (⌘B)" data-cke-tooltip-position="s">
                            <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                              <path d="M10.187 17H5.773c-.637 0-1.092-.138-1.364-.415-.273-.277-.409-.718-.409-1.323V4.738c0-.617.14-1.062.419-1.332.279-.27.73-.406 1.354-.406h4.68c.69 0 1.288.041 1.793.124.506.083.96.242 1.36.478.341.197.644.447.906.75a3.262 3.262 0 0 1 .808 2.162c0 1.401-.722 2.426-2.167 3.075C15.05 10.175 16 11.315 16 13.01a3.756 3.756 0 0 1-2.296 3.504 6.1 6.1 0 0 1-1.517.377c-.571.073-1.238.11-2 .11zm-.217-6.217H7v4.087h3.069c1.977 0 2.965-.69 2.965-2.072 0-.707-.256-1.22-.768-1.537-.512-.319-1.277-.478-2.296-.478zM7 5.13v3.619h2.606c.729 0 1.292-.067 1.69-.2a1.6 1.6 0 0 0 .91-.765c.165-.267.247-.566.247-.897 0-.707-.26-1.176-.778-1.409-.519-.232-1.31-.348-2.375-.348H7z"></path>
                            </svg>
                            <span class="ck ck-button__label" id="ck-editor__aria-label_e80686f23786c979f3092a2a4e0ec7e4b">Bold</span>
                          </button>
                          <button class="ck ck-button ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_ee6ee7ca159101fcbf9d8a01617277156" aria-pressed="false" data-cke-tooltip-text="Italic (⌘I)" data-cke-tooltip-position="s">
                            <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                              <path d="m9.586 14.633.021.004c-.036.335.095.655.393.962.082.083.173.15.274.201h1.474a.6.6 0 1 1 0 1.2H5.304a.6.6 0 0 1 0-1.2h1.15c.474-.07.809-.182 1.005-.334.157-.122.291-.32.404-.597l2.416-9.55a1.053 1.053 0 0 0-.281-.823 1.12 1.12 0 0 0-.442-.296H8.15a.6.6 0 0 1 0-1.2h6.443a.6.6 0 1 1 0 1.2h-1.195c-.376.056-.65.155-.823.296-.215.175-.423.439-.623.79l-2.366 9.347z"></path>
                            </svg>
                            <span class="ck ck-button__label" id="ck-editor__aria-label_ee6ee7ca159101fcbf9d8a01617277156">Italic</span>
                          </button>
                          <span class="ck ck-toolbar__separator"></span>
                          <button class="ck ck-button ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_e3bcd9e5eb2660fd7deb8bbe6d44b99db" aria-pressed="false" data-cke-tooltip-text="Link (⌘K)" data-cke-tooltip-position="s">
                            <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                              <path d="m11.077 15 .991-1.416a.75.75 0 1 1 1.229.86l-1.148 1.64a.748.748 0 0 1-.217.206 5.251 5.251 0 0 1-8.503-5.955.741.741 0 0 1 .12-.274l1.147-1.639a.75.75 0 1 1 1.228.86L4.933 10.7l.006.003a3.75 3.75 0 0 0 6.132 4.294l.006.004zm5.494-5.335a.748.748 0 0 1-.12.274l-1.147 1.639a.75.75 0 1 1-1.228-.86l.86-1.23a3.75 3.75 0 0 0-6.144-4.301l-.86 1.229a.75.75 0 0 1-1.229-.86l1.148-1.64a.748.748 0 0 1 .217-.206 5.251 5.251 0 0 1 8.503 5.955zm-4.563-2.532a.75.75 0 0 1 .184 1.045l-3.155 4.505a.75.75 0 1 1-1.229-.86l3.155-4.506a.75.75 0 0 1 1.045-.184z"></path>
                            </svg>
                            <span class="ck ck-button__label" id="ck-editor__aria-label_e3bcd9e5eb2660fd7deb8bbe6d44b99db">Link</span>
                          </button>
                          <span class="ck-file-dialog-button">
                            <button class="ck ck-button ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_e3a438694594845a2b3e91eef68562679" data-cke-tooltip-text="Insert image" data-cke-tooltip-position="s">
                              <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                                <path d="M6.91 10.54c.26-.23.64-.21.88.03l3.36 3.14 2.23-2.06a.64.64 0 0 1 .87 0l2.52 2.97V4.5H3.2v10.12l3.71-4.08zm10.27-7.51c.6 0 1.09.47 1.09 1.05v11.84c0 .59-.49 1.06-1.09 1.06H2.79c-.6 0-1.09-.47-1.09-1.06V4.08c0-.58.49-1.05 1.1-1.05h14.38zm-5.22 5.56a1.96 1.96 0 1 1 3.4-1.96 1.96 1.96 0 0 1-3.4 1.96z"></path>
                              </svg>
                              <span class="ck ck-button__label" id="ck-editor__aria-label_e3a438694594845a2b3e91eef68562679">Insert image</span>
                            </button>
                            <input class="ck-hidden" type="file" tabindex="-1" accept="image/jpeg,image/png,image/gif,image/bmp,image/webp,image/tiff" multiple="true">
                          </span>
                          <div class="ck ck-dropdown">
                            <button class="ck ck-button ck-off ck-dropdown__button" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_eb6383433c87cb69348cf810449f59433" data-cke-tooltip-text="Insert table" data-cke-tooltip-position="s" aria-haspopup="true" aria-expanded="false">
                              <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                                <path d="M3 6v3h4V6H3zm0 4v3h4v-3H3zm0 4v3h4v-3H3zm5 3h4v-3H8v3zm5 0h4v-3h-4v3zm4-4v-3h-4v3h4zm0-4V6h-4v3h4zm1.5 8a1.5 1.5 0 0 1-1.5 1.5H3A1.5 1.5 0 0 1 1.5 17V4c.222-.863 1.068-1.5 2-1.5h13c.932 0 1.778.637 2 1.5v13zM12 13v-3H8v3h4zm0-4V6H8v3h4z"></path>
                              </svg>
                              <span class="ck ck-button__label" id="ck-editor__aria-label_eb6383433c87cb69348cf810449f59433">Insert table</span>
                              <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-dropdown__arrow" viewBox="0 0 10 10">
                                <path d="M.941 4.523a.75.75 0 1 1 1.06-1.06l3.006 3.005 3.005-3.005a.75.75 0 1 1 1.06 1.06l-3.549 3.55a.75.75 0 0 1-1.168-.136L.941 4.523z"></path>
                              </svg>
                            </button>
                            <div class="ck ck-reset ck-dropdown__panel ck-dropdown__panel_se"></div>
                          </div>
                          <button class="ck ck-button ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_e222bd68883500423879e08b419794804" aria-pressed="false" data-cke-tooltip-text="Block quote" data-cke-tooltip-position="s">
                            <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                              <path d="M3 10.423a6.5 6.5 0 0 1 6.056-6.408l.038.67C6.448 5.423 5.354 7.663 5.22 10H9c.552 0 .5.432.5.986v4.511c0 .554-.448.503-1 .503h-5c-.552 0-.5-.449-.5-1.003v-4.574zm8 0a6.5 6.5 0 0 1 6.056-6.408l.038.67c-2.646.739-3.74 2.979-3.873 5.315H17c.552 0 .5.432.5.986v4.511c0 .554-.448.503-1 .503h-5c-.552 0-.5-.449-.5-1.003v-4.574z"></path>
                            </svg>
                            <span class="ck ck-button__label" id="ck-editor__aria-label_e222bd68883500423879e08b419794804">Block quote</span>
                          </button>
                          <div class="ck ck-dropdown">
                            <button class="ck ck-button ck-off ck-dropdown__button" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_ed280335b1a51afb35b705fc5745dcccc" data-cke-tooltip-text="Insert media" data-cke-tooltip-position="s" aria-haspopup="true" aria-expanded="false">
                              <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                                <path d="M18.68 3.03c.6 0 .59-.03.59.55v12.84c0 .59.01.56-.59.56H1.29c-.6 0-.59.03-.59-.56V3.58c0-.58-.01-.55.6-.55h17.38zM15.77 15V5H4.2v10h11.57zM2 4v1h1V4H2zm0 2v1h1V6H2zm0 2v1h1V8H2zm0 2v1h1v-1H2zm0 2v1h1v-1H2zm0 2v1h1v-1H2zM17 4v1h1V4h-1zm0 2v1h1V6h-1zm0 2v1h1V8h-1zm0 2v1h1v-1h-1zm0 2v1h1v-1h-1zm0 2v1h1v-1h-1zM7.5 7.177a.4.4 0 0 1 .593-.351l5.133 2.824a.4.4 0 0 1 0 .7l-5.133 2.824a.4.4 0 0 1-.593-.35V7.176v.001z"></path>
                              </svg>
                              <span class="ck ck-button__label" id="ck-editor__aria-label_ed280335b1a51afb35b705fc5745dcccc">Insert media</span>
                              <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-dropdown__arrow" viewBox="0 0 10 10">
                                <path d="M.941 4.523a.75.75 0 1 1 1.06-1.06l3.006 3.005 3.005-3.005a.75.75 0 1 1 1.06 1.06l-3.549 3.55a.75.75 0 0 1-1.168-.136L.941 4.523z"></path>
                              </svg>
                            </button>
                            <div class="ck ck-reset ck-dropdown__panel ck-dropdown__panel_se"></div>
                          </div>
                          <span class="ck ck-toolbar__separator"></span>
                          <button class="ck ck-button ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_e911c58a4f5e27acf46b340c86bbb83b2" aria-pressed="false" data-cke-tooltip-text="Bulleted List" data-cke-tooltip-position="s">
                            <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                              <path d="M7 5.75c0 .414.336.75.75.75h9.5a.75.75 0 1 0 0-1.5h-9.5a.75.75 0 0 0-.75.75zm-6 0C1 4.784 1.777 4 2.75 4c.966 0 1.75.777 1.75 1.75 0 .966-.777 1.75-1.75 1.75C1.784 7.5 1 6.723 1 5.75zm6 9c0 .414.336.75.75.75h9.5a.75.75 0 1 0 0-1.5h-9.5a.75.75 0 0 0-.75.75zm-6 0c0-.966.777-1.75 1.75-1.75.966 0 1.75.777 1.75 1.75 0 .966-.777 1.75-1.75 1.75-.966 0-1.75-.777-1.75-1.75z"></path>
                            </svg>
                            <span class="ck ck-button__label" id="ck-editor__aria-label_e911c58a4f5e27acf46b340c86bbb83b2">Bulleted List</span>
                          </button>
                          <button class="ck ck-button ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_e5435c5cffa13107144b4c29c508c99c5" aria-pressed="false" data-cke-tooltip-text="Numbered List" data-cke-tooltip-position="s">
                            <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                              <path d="M7 5.75c0 .414.336.75.75.75h9.5a.75.75 0 1 0 0-1.5h-9.5a.75.75 0 0 0-.75.75zM3.5 3v5H2V3.7H1v-1h2.5V3zM.343 17.857l2.59-3.257H2.92a.6.6 0 1 0-1.04 0H.302a2 2 0 1 1 3.995 0h-.001c-.048.405-.16.734-.333.988-.175.254-.59.692-1.244 1.312H4.3v1h-4l.043-.043zM7 14.75a.75.75 0 0 1 .75-.75h9.5a.75.75 0 1 1 0 1.5h-9.5a.75.75 0 0 1-.75-.75z"></path>
                            </svg>
                            <span class="ck ck-button__label" id="ck-editor__aria-label_e5435c5cffa13107144b4c29c508c99c5">Numbered List</span>
                          </button>
                          <button class="ck ck-button ck-disabled ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_e0961986820f10965f4b77fbefd954059" aria-disabled="true" data-cke-tooltip-text="Decrease indent" data-cke-tooltip-position="s">
                            <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                              <path d="M2 3.75c0 .414.336.75.75.75h14.5a.75.75 0 1 0 0-1.5H2.75a.75.75 0 0 0-.75.75zm5 6c0 .414.336.75.75.75h9.5a.75.75 0 1 0 0-1.5h-9.5a.75.75 0 0 0-.75.75zM2.75 16.5h14.5a.75.75 0 1 0 0-1.5H2.75a.75.75 0 1 0 0 1.5zm1.618-9.55L.98 9.358a.4.4 0 0 0 .013.661l3.39 2.207A.4.4 0 0 0 5 11.892V7.275a.4.4 0 0 0-.632-.326z"></path>
                            </svg>
                            <span class="ck ck-button__label" id="ck-editor__aria-label_e0961986820f10965f4b77fbefd954059">Decrease indent</span>
                          </button>
                          <button class="ck ck-button ck-disabled ck-off" type="button" tabindex="-1" aria-labelledby="ck-editor__aria-label_e37a9b112cc0d90de8501f10e39b9c24c" aria-disabled="true" data-cke-tooltip-text="Increase indent" data-cke-tooltip-position="s">
                            <svg class="ck ck-icon ck-reset_all-excluded ck-icon_inherit-color ck-button__icon" viewBox="0 0 20 20">
                              <path d="M2 3.75c0 .414.336.75.75.75h14.5a.75.75 0 1 0 0-1.5H2.75a.75.75 0 0 0-.75.75zm5 6c0 .414.336.75.75.75h9.5a.75.75 0 1 0 0-1.5h-9.5a.75.75 0 0 0-.75.75zM2.75 16.5h14.5a.75.75 0 1 0 0-1.5H2.75a.75.75 0 1 0 0 1.5zM1.632 6.95 5.02 9.358a.4.4 0 0 1-.013.661l-3.39 2.207A.4.4 0 0 1 1 11.892V7.275a.4.4 0 0 1 .632-.326z"></path>
                            </svg>
                            <span class="ck ck-button__label" id="ck-editor__aria-label_e37a9b112cc0d90de8501f10e39b9c24c">Increase indent</span>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="ck ck-editor__main" role="presentation">
                  <div class="ck-blurred ck ck-content ck-editor__editable ck-rounded-corners ck-editor__editable_inline" lang="en" dir="ltr" role="textbox" aria-label="Editor editing area: main" contenteditable="true" style="height: 200px;">
                    <p>It will be as simple as occidental in fact, it will be Occidental. To an English person, it will seem like simplified English, as a skeptical Cambridge friend of mine told me what Occidental is. The European languages are members of the same family. Their separate existence is a myth. For science, music, sport, etc, Europe uses the same vocabulary.</p>
                    <ul>
                      <li>Product Design, Figma (Software), Prototype</li>
                      <li>Four Dashboards : Ecommerce, Analytics, Project etc.</li>
                      <li>Create calendar, chat and email app pages.</li>
                      <li>Add authentication pages</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-4">
                <div class="mb-3 mb-lg-0">
                  <label for="choices-priority-input" class="form-label">Priority</label>
                  <div class="choices" data-type="select-one" tabindex="0" role="listbox" aria-label="Priority" aria-haspopup="true" aria-expanded="false">
                    <div class="choices__inner">
                      <select class="form-select choices__input" data-choices="" data-choices-search-false="" id="choices-priority-input" hidden="" tabindex="-1" data-choice="active">
                        <option value="High" selected="">High</option>
                        <option value="Medium">Medium</option>
                        <option value="Low">Low</option>
                      </select>
                      <div class="choices__list choices__list--single">
                        <div class="choices__item choices__item--selectable" data-item="" data-id="1" data-value="High" aria-selected="true" role="option">High</div>
                      </div>
                    </div>
                    <div class="choices__list choices__list--dropdown" aria-expanded="false">
                      <div class="choices__list" role="listbox">
                        <div id="choices--choices-priority-input-item-choice-1" class="choices__item choices__item--choice is-selected choices__item--selectable is-highlighted" role="option" data-choice="" data-id="1" data-value="High" data-select-text="Press to select" data-choice-selectable="" aria-selected="true">High</div>
                        <div id="choices--choices-priority-input-item-choice-3" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="3" data-value="Low" data-select-text="Press to select" data-choice-selectable="">Low</div>
                        <div id="choices--choices-priority-input-item-choice-2" class="choices__item choices__item--choice choices__item--selectable" role="option" data-choice="" data-id="2" data-value="Medium" data-select-text="Press to select" data-choice-selectable="">Medium</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="mb-3 mb-lg-0">
                  <label for="choices-status-input" class="form-label">Status</label>
                  <div class="choices" data-type="select-one" tabindex="0" role="listbox" aria-label="Status" aria-haspopup="true" aria-expanded="false">
                    <div class="choices__inner">
                      <select class="form-select choices__input" data-choices="" data-choices-search-false="" id="choices-status-input" hidden="" tabindex="-1" data-choice="active">
                        <option value="Inprogress" selected="">Inprogress</option>
                        <option value="Completed">Completed</option>
                      </select>
                      <div class="choices__list choices__list--single">
                        <div class="choices__item choices__item--selectable" data-item="" data-id="1" data-value="Inprogress" aria-selected="true" role="option">Inprogress</div>
                      </div>
                    </div>
                    <div class="choices__list choices__list--dropdown" aria-expanded="false">
                      <div class="choices__list" role="listbox">
                        <div id="choices--choices-status-input-item-choice-2" class="choices__item choices__item--choice choices__item--selectable is-highlighted" role="option" data-choice="" data-id="2" data-value="Completed" data-select-text="Press to select" data-choice-selectable="" aria-selected="true">Completed</div>
                        <div id="choices--choices-status-input-item-choice-1" class="choices__item choices__item--choice is-selected choices__item--selectable" role="option" data-choice="" data-id="1" data-value="Inprogress" data-select-text="Press to select" data-choice-selectable="">Inprogress</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div>
                  <label for="datepicker-deadline-input" class="form-label">Deadline</label>
                  <input type="text" class="form-control flatpickr-input" id="datepicker-deadline-input" placeholder="Enter due date" data-provider="flatpickr" readonly="readonly">
                </div>
              </div>
            </div> --}}

          <draggable v-model="items" handle=".drag-handle" class="list-unstyled">
            <div class="card mb-2" v-for="(item, index) in items">
              <div class="card-body p-2 ps-0" style="margin-inline: 0px !important;">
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
            <div class="card-body p-2 ps-0" style="margin-inline: 0px !important;">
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
        <!-- end card -->
      </div>
    </div>
    <!-- end row -->
  </div>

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
