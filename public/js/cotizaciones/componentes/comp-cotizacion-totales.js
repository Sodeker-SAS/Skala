Vue.component("comp-cotizacion-totales", {
  name: "comp-cotizacion-totales",
  data: function () {
    return {
      totales: {
        base: 0,

        descuento: {
          porcentaje: 0,
          valor: 0
        },
        aiu: {
          porcentajeAdministracion: 0,
          porcentajeImprevistos: 0,
          porcentajeUtilidad: 0,
          valorAdministracion: 0,
          valorImprevistos: 0,
          valorUtilidad: 0,
          totalAiu: 0
        },
        iva: {
          tipo: null,
          porcentaje: 0,
          valor: 0
        },

        total: 0,
      },

      cantidadItems: 0,

      adicionales: {
        residenteTiempoCompleto: {
          estado: false,
          codigo: null,
          porcentaje: 0,
        },
        contenedor: {
          estado: false,
          codigo: null,
          porcentaje: 0,
        },
        viaticosPersonal: {
          estado: false,
          codigo: null,
          porcentaje: 0,
        }
      }
    };
  },
  methods: {
    Calcular() {
      const registro = {
        idCotizacion: this.idCotizacion
      };

      vue_global.ajax_peticion("CalcularTotalesCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.totales.total = respuesta.total;
            this.totales.base = respuesta.base;
            this.cantidadItems = respuesta.cant_items;
          }
        }
      ]);
      
    },

    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    ObtenerAdicionalesCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion
      };

      vue_global.ajax_peticion("ObtenerAdicionalesCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.adicionales.residenteTiempoCompleto.estado = respuesta.has_residente_tiempo_completo == 1 ? true : false;
            this.adicionales.contenedor.estado = respuesta.has_contenedor == 1 ? true : false;
            this.adicionales.viaticosPersonal.estado = respuesta.has_viaticos_personal == 1 ? true : false;
          }
        }
      ]);
    },

    ActualizarAdicionalesCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion,
        has_residente_tiempo_completo: this.adicionales.residenteTiempoCompleto.estado ? 1 : 0,
        has_contenedor: this.adicionales.contenedor.estado ? 1 : 0,
        has_viaticos_personal: this.adicionales.viaticosPersonal.estado ? 1 : 0
      };

      vue_global.ajax_peticion("ActualizarAdicionalesCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.Calcular();
            this.$emit("calcular-items");
          }
        }
      ]);
    },

    ObtenerConfiguracionCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion
      };

      vue_global.ajax_peticion("ObtenerConfiguracionCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.adicionales.residenteTiempoCompleto.codigo = respuesta.codigo_residente_tiempo_completo;
            this.adicionales.contenedor.codigo = respuesta.codigo_contenedor;
            this.adicionales.viaticosPersonal.codigo = respuesta.codigo_viaticos_personal;
            this.adicionales.residenteTiempoCompleto.porcentaje = respuesta.porcentaje_residente_tiempo_completo;
            this.adicionales.contenedor.porcentaje = respuesta.porcentaje_contenedor;
            this.adicionales.viaticosPersonal.porcentaje = respuesta.porcentaje_viaticos_personal;
            this.totales.iva.tipo = respuesta.descripcion_tipo_iva;
            this.totales.iva.porcentaje = respuesta.porcentaje_tipo_iva;
          }
        }
      ]);
    }
  },
  computed: {},
  props: [
    "idCotizacion"
  ],

  watch: {
    adicionales: {
      handler(newVal, oldVal) {
        this.ActualizarAdicionalesCotizacion();
      },
      deep: true
    }
  },
  mounted() {
    this.Calcular();
    this.ObtenerAdicionalesCotizacion();
    this.ObtenerConfiguracionCotizacion();
  },
  template: /* vue-html */ `
  <div>
  
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Totales</h5>
      </div>
      <div class="card-body" style="margin-inline: 0px !important;">
        <div class="list-group-item px-0">
          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Base disponible</h6>
              <p class="fs-12 mb-0 text-muted">{{ cantidadItems }} Items</p>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.base) }}</font></font></h6>
            </div>
          </div>

          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Descuento</h6>
              <div>
                <span class="fs-12 mb-0 text-muted">0 %</span>
                <span class="fs-12 mb-0 text-muted text-decoration-underline ms-1" data-bs-toggle="modal" data-bs-target="#modal-descuento" style="cursor: pointer">Editar</span>
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ - </font></font></h6>
            </div>
          </div>

          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">AIU</h6>
              <div>
                <span class="fs-12 mb-0 text-muted">0 %</span>
                <span class="fs-12 mb-0 text-muted text-decoration-underline ms-1" data-bs-toggle="modal" data-bs-target="#modal-aiu" style="cursor: pointer">Editar</span>
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ - </font></font></h6>
            </div>
          </div>

          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Iva</h6>
              <div>
                <span class="fs-12 mb-0 text-muted">{{ totales.iva.tipo }}</span>
                <span class="fs-12 mb-0 text-muted text-decoration-underline ms-1" data-bs-toggle="modal" data-bs-target="#modal-iva" style="cursor: pointer">Editar</span>
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ - </font></font></h6>
            </div>
          </div>

          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Total</h6>
              <p class="fs-12 mb-0 text-muted">100%</p>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.total)}} </font></font></h6>
            </div>
          </div>

        </div>
      </div>
      <div class="card-footer d-flex justify-content-between" id="footer-totales" style="display: none !important">
        <button type="button" class="btn btn-success w-100" @click="Guardar()">Guardar</button>
      </div>
    </div>


    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Adicionales</h5>
      </div>
      <div class="card-body" style="margin-inline: 0px !important;">
        <div class="list-group-item px-0">
          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Residente tiempo completo</h6>
              <p class="fs-12 mb-0 text-muted">{{ adicionales.residenteTiempoCompleto.codigo }} - {{ adicionales.residenteTiempoCompleto.porcentaje }} %</p>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2">
                <div class="form-check form-switch form-switch-md form-switch-success" dir="ltr">
                    <input type="checkbox" class="form-check-input" id="res_tiempo_completo" v-model="adicionales.residenteTiempoCompleto.estado">
                </div>
              </h6>
            </div>
          </div>

          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Contenedor y baño</h6>
              <p class="fs-12 mb-0 text-muted">{{ adicionales.contenedor.codigo }} - {{ adicionales.contenedor.porcentaje }} %</p>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2">
                <div class="form-check form-switch form-switch-md form-switch-success" dir="ltr">
                    <input type="checkbox" class="form-check-input" id="contenedor" v-model="adicionales.contenedor.estado">
                </div>
              </h6>
            </div>
          </div>


          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Viaticos personal</h6>
              <p class="fs-12 mb-0 text-muted">{{ adicionales.viaticosPersonal.codigo }} - {{ adicionales.viaticosPersonal.porcentaje }} %</p>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2">
                <div class="form-check form-switch form-switch-md form-switch-success" dir="ltr">
                    <input type="checkbox" class="form-check-input" id="viaticos" v-model="adicionales.viaticosPersonal.estado">
                </div>
              </h6>
            </div>
          </div>

        </div>
      </div>
      <div class="card-footer d-flex justify-content-between" id="footer-totales" style="display: none !important">
        <button type="button" class="btn btn-success w-100" @click="Guardar()">Guardar</button>
      </div>
    </div>
  
  </div>
  `,
});