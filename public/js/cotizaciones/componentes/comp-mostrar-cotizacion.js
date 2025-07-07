Vue.component("comp-mostrar-cotizacion", {
  name: "comp-mostrar-cotizacion",
  data: function () {
    return {
      informacionGeneral: {
        cliente: "",
        proyecto: "",
        ciudad: "",
        direccion: "",
        clasificacionCotizacion: "",
        clasificacionObra: "",
        ivaAplicado: "",
        valorEstimado: "",
        codigo: "",
        notas: "",

        fechaCreacion: "",
      }
    };
  },
  methods: {
    MostrarCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion
      };

      vue_global.ajax_peticion("MostrarCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.informacionGeneral.cliente = respuesta.cotizacion.cliente;
            this.informacionGeneral.proyecto = respuesta.cotizacion.obra;
            this.informacionGeneral.ciudad = respuesta.cotizacion.ciudad;
            this.informacionGeneral.direccion = respuesta.cotizacion.direccion;
            this.informacionGeneral.clasificacionCotizacion = respuesta.cotizacion.clasificacion_cotizacion;
            this.informacionGeneral.clasificacionObra = respuesta.cotizacion.clasificacion_obra;
            this.informacionGeneral.ivaAplicado = respuesta.cotizacion.iva_aplicado;
            this.informacionGeneral.valorEstimado = respuesta.cotizacion.valor_estimado;
            this.informacionGeneral.codigo = respuesta.cotizacion.codigo;
            this.informacionGeneral.fechaCreacion = respuesta.cotizacion.fecha_creacion;

          }
        }
      ]);
    }
    
  },
  computed: {},
  props: [
    "idCotizacion",
  ],
  mounted() {
    this.MostrarCotizacion();
  },
  template: /* vue-html */ `
  <div id="mostrar-cotizacion" class="container-fluid">
    <div class="row" >
      <div class="col-lg-12">
        <div class="card mt-n4 mx-n4">
          <div class="bg-soft-info">
            <div class="card-body pb-0 px-4">
              <div class="row mb-3">
                <div class="col-md">
                  <div class="row align-items-center g-3">
                    <div class="col-md">
                      <div>
                        <h4 class="fw-bold">Cotización # 012436 - V01</h4>
                        <div class="hstack gap-3 flex-wrap">
                          <div>
                            <i class="ri-building-line align-bottom me-1"></i> Sodeker SAS
                          </div>
                          <div class="vr"></div>
                          <div>Fecha creación : <span class="fw-medium">{{ informacionGeneral.fechaCreacion }}</span>
                          </div>
                          <div class="vr"></div>
                          <div>Fecha aprobación : <span class="fw-medium">{{ informacionGeneral.fechaCreacion }}</span>
                          </div>
                          <div class="vr"></div>
                          <div class="badge rounded-pill bg-warning fs-12">Pendiente</div>
                          <div class="badge rounded-pill bg-success fs-12">Aprobado</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-auto">
                  <div class="hstack gap-1 flex-wrap">
                    <button type="button" class="btn py-0 fs-16 text-body">
                      <i class="ri-share-line"></i>
                    </button>
                    <button type="button" class="btn py-0 fs-16 text-body">
                      <i class="ri-flag-line"></i>
                    </button>
                  </div>
                </div>
              </div>
              <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
                <li class="nav-item" role="presentation">
                  <a class="nav-link fw-semibold active" data-bs-toggle="tab" href="#project-overview" role="tab" aria-selected="true"> Detalles </a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#project-activities" role="tab" aria-selected="false" tabindex="-1"> Seguimientos </a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#project-documents" role="tab" aria-selected="false" tabindex="-1"> Documentos </a>
                </li>
              </ul>
            </div>
            <!-- end card body -->
          </div>
        </div>
        <!-- end card -->
      </div>
      <!-- end col -->
    </div>
    <!-- end row -->
    <div class="row">
      <div class="col-lg-12">
        <div class="tab-content text-muted">
          <div class="tab-pane fade active show" id="project-overview" role="tabpanel">
            <div class="row">
              <div class="col-xl-9 col-lg-8">
                <div class="card">
                  <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Información general</h4>
                    <div class="flex-shrink-0">
                      <div class="dropdown card-header-dropdown">
                        <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <span class="text-muted">Acciones <i class="mdi mdi-chevron-down ms-1"></i>
                          </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                          <a class="dropdown-item" href="#">Recent</a>
                          <a class="dropdown-item" href="#">Top Rated</a>
                          <a class="dropdown-item" href="#">Previous</a>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Cliente</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.cliente }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Proyecto</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.proyecto }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Ciudad</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.ciudad }}</p>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Dirección</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.direccion }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Clasificación cotización</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.clasificacionCotizacion }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Clasificación obra</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.clasificacionObra }}</p>
                      </div>
                    </div>


                    <div class="row">
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Iva aplicado</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.ivaAplicado }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Valor estimado</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.valorEstimado }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Código</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.codigo }}</p>
                      </div>
                    </div>

                  </div>
                  <!-- end card body -->
                </div>
                <!-- end card -->
                <!-- COMP ITEMS -->
              </div>
              <!-- ene col -->
              <div class="col-xl-3 col-lg-4">

              </div>
              <!-- end col -->
            </div>
            <!-- end row -->
          </div>
          <!-- end tab pane -->
          <div class="tab-pane fade" id="project-documents" role="tabpanel">
            <div class="card">
              <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                  <h5 class="card-title flex-grow-1">Documentos</h5>
                </div>
              </div>
            </div>
          </div>
          <!-- end tab pane -->
          <div class="tab-pane fade" id="project-activities" role="tabpanel">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Seguimientos</h5>
              </div>
              <!--end card-body-->
            </div>
            <!--end card-->
          </div>



        </div>
      </div>
      <!-- end col -->
    </div>
    <!-- end row -->
  </div>
  `,
});
