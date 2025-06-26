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
            this.cantidadItems = respuesta.cant_items;
          }
        }
      ]);
      
    },

    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },
  },
  computed: {},
  props: [
    "idCotizacion"
  ],
  mounted() {

  },
  template: /* vue-html */ `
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
            <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.total)}}</font></font></h6>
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
              <span class="fs-12 mb-0 text-muted">Pleno 19%</span>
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
            <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ - </font></font></h6>
          </div>
        </div>

      </div>
    </div>
    <div class="card-footer d-flex justify-content-between" id="footer-totales" style="display: none !important">
      <button type="button" class="btn btn-success w-100" @click="Guardar()">Guardar</button>
    </div>
  </div>
  `,
});