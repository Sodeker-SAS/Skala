Vue.component("comp-lista-cotizaciones", {
  name: "comp-lista-cotizaciones",
  data: function () {
    return {
      cotizaciones: [],
      todosCotizaciones: [],
    };
  },
  methods: {
    NuevaCotizacion() {
      vue_cotizaciones.tipoVista = "crear";
    },

    EditarCotizacion(idCotizacion) {

      const registro = {
        idCotizacion: idCotizacion
      };

      vue_global.ajax_peticion("VerificarEdicionCotizacion", registro, [
        (respuesta) => {
          
        }
      ]);

      vue_cotizaciones.tipoVista = "editar";
      vue_cotizaciones.idCotizacion = idCotizacion;
    },

    MostrarCotizacion(idCotizacion) {
      vue_cotizaciones.tipoVista = "ver";
      vue_cotizaciones.idCotizacion = idCotizacion;
    },

    ListarCotizaciones() {
      vue_global.ajax_peticion("ListarCotizaciones", null, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.todosCotizaciones = respuesta.cotizaciones;

            this.FiltrarCotizacionesEstado(1)

            this.$nextTick(() => {
              $('[data-bs-toggle="tooltip"]').tooltip();
              this.VerificarRuta();
            });
          }
        }
      ]);
    },

    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    EmpezarRevisionCotizacion(idCotizacion) {
      Swal.fire({
        icon: 'warning',
        title: '¿Está seguro de empezar la revisión?',
        text: 'La revisión de la cotización se iniciará.',
        showCancelButton: true,
        confirmButtonText: 'Aceptar',
        cancelButtonText: 'Cancelar',
      }).then((result) => {
        if (result.isConfirmed) {
          
          const registro = {
            idCotizacion: idCotizacion,
            estado: 2 // Estado 2 para "En revisión"
          };
    
          vue_global.ajax_peticion("CambiarEstadoCotizacion", registro, [
            (respuesta) => {
              if (respuesta.status == 'success') {
                this.MostrarCotizacion(idCotizacion);
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: respuesta.mensaje,
                  confirmButtonText: 'Aceptar',
                });
              }
            }
          ]);


        }
      });
    },

    FiltrarCotizacionesEstado(estado) {
      console.log("entra aqui");
      
      if (estado == 'todos') {
        this.cotizaciones = this.todosCotizaciones;
      } else {
        this.cotizaciones = this.todosCotizaciones.filter(cotizacion => cotizacion.estado == estado);
      }
      
      // Actualizar la vista para mostrar las cotizaciones filtradas
      if ($.fn.dataTable.isDataTable("#table-cotizaciones")) {
        let table = $("#table-cotizaciones").DataTable();
        table.destroy();
      }
      
      vue_global.ajax_datatable_peticion('table-cotizaciones', 25, false);
      this.$nextTick(() => {
        $('[data-bs-toggle="tooltip"]').tooltip();
      });
    },
    VerificarRuta() {
      const params = new URLSearchParams(window.location.search);
      const idCotizacion = params.get('id');
    
      if (idCotizacion && /^\d+$/.test(idCotizacion)) {
        // Limpiar la URL quitando el parámetro id
        history.replaceState(null, '', window.location.pathname);
    
        // Ejecutar la función para mostrar la cotización
        if (typeof this.MostrarCotizacion === "function") {
          this.MostrarCotizacion(idCotizacion);
        } else {
          console.log("No se encontró la función MostrarCotizacion");
        }
      }
    }
    

  },
  computed: {
    cantidadCotizacionesCreado() {
      return this.todosCotizaciones.filter(cotizacion => cotizacion.estado == 1).length;
    },
    cantidadCotizacionesEnRevision() {
      return this.todosCotizaciones.filter(cotizacion => cotizacion.estado == 2).length;
    },
    totalValorCotizacionesCreado() {
      return this.todosCotizaciones
        .filter(cotizacion => cotizacion.estado == 1)
        .reduce((total, cotizacion) => total + parseFloat(cotizacion.total || 0), 0);
    },
    totalValorCotizacionesEnRevision() {
      return this.todosCotizaciones
        .filter(cotizacion => cotizacion.estado == 2)
        .reduce((total, cotizacion) => total + parseFloat(cotizacion.total || 0), 0);
    },
    totalValorCotizacionesAprobado() {
      return this.todosCotizaciones
        .filter(cotizacion => cotizacion.estado == 3)
        .reduce((total, cotizacion) => total + parseFloat(cotizacion.total || 0), 0);
    },
    totalValorCotizacionesNoAprobado() {
      return this.todosCotizaciones
        .filter(cotizacion => cotizacion.estado == 4)
        .reduce((total, cotizacion) => total + parseFloat(cotizacion.total || 0), 0);
    }
  },
  props: ["tipoUser"],
  mounted() {
    this.ListarCotizaciones();
  },
  template: /* vue-html */ `
  <div id="lista-cotizaciones">

    <div class="row h-100" id="indicadores-estados">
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
                <h4 class=" mb-0">$ <span class="counter-value" data-target="19523.25">{{ formatear_numeros(totalValorCotizacionesCreado) }}</span>
                </h4>
              </div>
              <div class="flex-shrink-0 align-self-end">
                <span class="badge bg-success-subtle text-success">
                  <i class="ri-arrow-up-s-fill align-middle me-1"></i>  <span></span>
                </span>
              </div>
            </div>
          </div>
          <!-- end card body -->
        </div>
        <!-- end card -->
      </div>

      <div class="col-lg-3 col-md-6">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="avatar-sm flex-shrink-0">
                <span class="avatar-title bg-soft-warning text-warning rounded-circle fs-3">
                  <i class="ri-time-line align-middle"></i>
                </span>
              </div>
              <div class="flex-grow-1 ms-3">
                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">En revisión</p>
                <h4 class=" mb-0">$ <span class="counter-value" data-target="19523.25">{{ formatear_numeros(totalValorCotizacionesEnRevision) }}</span>
                </h4>
              </div>
              <div class="flex-shrink-0 align-self-end">
                <span class="badge bg-success-subtle text-success">
                  <i class="ri-arrow-up-s-fill align-middle me-1"></i> <span></span>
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
                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Aprobado -</p>
                <h4 class=" mb-0">$ <span class="counter-value" data-target="14799.44">{{ formatear_numeros(totalValorCotizacionesAprobado) }}</span>
                </h4>
              </div>
              <div class="flex-shrink-0 align-self-end">
                <span class="badge bg-danger-subtle text-danger">
                  <i class="ri-arrow-down-s-fill align-middle me-1"></i> <span></span>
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
                <h4 class=" mb-0">$ <span class="counter-value" data-target="14799.44">{{ formatear_numeros(totalValorCotizacionesNoAprobado) }}</span>
                </h4>
              </div>
              <div class="flex-shrink-0 align-self-end">
                <span class="badge bg-danger-subtle text-danger">
                  <i class="ri-arrow-down-s-fill align-middle me-1"></i> <span></span>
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
              <a class="nav-link py-2 " data-bs-toggle="tab" id="filtro-borrador" href="#filtro-borrador" role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('0')">
                <i class="ri-edit-line me-1 align-bottom"></i> Borrador
              </a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link py-2  active show" data-bs-toggle="tab" id="filtro-creado" href="#filtro-creado" role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('1')">
                <i class="ri-stack-line me-1 align-bottom"></i> Creado <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1">{{ cantidadCotizacionesCreado }}</span>
              </a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link py-2 " data-bs-toggle="tab" id="filtro-en-revision" href="#filtro-en-revision" role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('2')">
                <i class="ri-time-line me-1 align-bottom"></i> En revisión <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1">{{ cantidadCotizacionesEnRevision }}</span>
              </a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link py-2 Pickups" data-bs-toggle="tab" id="filtro-aprobado" href="#filtro-aprobado" role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('3')">
                <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Aprobado
              </a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link py-2 Pickups" data-bs-toggle="tab" id="filtro-no-aprobado" href="#filtro-no-aprobado" role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('4')">
                <i class="ri-close-circle-line me-1 align-bottom"></i> No Aprobado </a>
            </li>
            <li class="nav-item" role="presentation">
              <a class="nav-link All py-2" data-bs-toggle="tab" id="filtro-todos" href="#filtro-todos" role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('todos')">
                <i class="ri-apps-2-line me-1 align-bottom"></i> Todos </a>
            </li>
          </ul>
          <div class="table-responsive">
            <table id="table-cotizaciones" class="table table-hover table-sm nowrap dataTable mb-0 table-striped">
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
                <tr style="cursor: pointer" v-for="(item, index) in cotizaciones">
                  <td class="text-uppercase text-info" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                    {{ (!item.codigo) ? 'Sin Código' : item.codigo }}
                  </td>
                  <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                    {{ item.version_actual ? (item.version_actual.toString().padStart(3, '0')) : 'Sin versión' }}
                  </td>
                  <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                    {{ item.obra }}
                  </td>
                  <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                    {{ item.cliente }}
                  </td>
                  <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                    {{ item.asesor }}
                  </td>
                  <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                    $ {{ formatear_numeros(item.total) }}
                  </td>
                  <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                    <span class="badge bg-soft-dark text-dark" v-if="item.estado == 0">BORRADOR</span>
                    <span class="badge bg-soft-info text-info" v-if="item.estado == 1">CREADO</span>
                    <span class="badge bg-soft-warning text-warning" v-if="item.estado == 2">EN REVISIÓN</span>
                    <span class="badge bg-soft-success text-success" v-if="item.estado == 3">APROBADO</span>
                    <span class="badge bg-soft-danger text-danger" v-if="item.estado == 4">RECHAZADO</span>
                    <span class="badge bg-danger" v-if="item.estado == 5">ANULADO</span>
                  </td>
                  <td>
                    <a class="link-primary" href="#!" style="margin-inline: 5px" @click="EditarCotizacion(item.id_cotizacion)" data-bs-toggle="tooltip" data-bs-placement="top" title="Editar">
                      <i class="ri-pencil-line align-middle fs-16"></i>
                    </a>
                    <a class="link-primary" href="#!" style="margin-inline: 5px" data-bs-toggle="tooltip" data-bs-placement="top" title="Empezar revisión" v-if="tipoUser == 'admin' && item.estado == 1" @click="EmpezarRevisionCotizacion(item.id_cotizacion)">
                      <i class="ri-time-line align-middle fs-16"></i>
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
  `,
});
