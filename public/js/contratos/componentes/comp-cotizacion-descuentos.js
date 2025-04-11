Vue.component("comp-cotizacion-descuentos", {
  data: function () {
    return {
      mostrarItems: false,
      porcentajeDescuento: '',
      valorDescuento: 0,
      valorTotal: 0,
    };
  },
  methods: {
    MostrarOcultarItems() {
      this.mostrarItems = !this.mostrarItems;
    },

    GuardarPorcentajeDescuento() {
      const registro = {
        idContrato: this.idContrato,
        idAdjunto: this.item.id,
        porcentajeDescuento: this.porcentajeDescuento
      }

      vue_global.ajax_peticion("GuardarPorcentajeDescuento", registro, [
        (respuesta) => {
          if (respuesta.Tipo == 'success') {
            this.valorDescuento = respuesta.valor_descuento;
            this.valorTotal = respuesta.total_cotizacion;
          }
        }
      ])
    },

    AbrirArchivo(rutaUrl, extension) {
      vue_global.mostrar_archivo_frame_v2(rutaUrl, extension);
    },

    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },
  },
  computed: {

  },
  props: [
      "item",
      "idContrato"
  ],
  mounted() {
    this.porcentajeDescuento = this.item.porcentaje_descuento;
    this.valorDescuento = this.item.valor_descuento;
    this.valorTotal = this.item.total_cotizacion;
  },
  template: /* vue-html */ `
  <div>
    <div class="accordion custom-accordionwithicon alert-primary alert-border-left" :id="'cotizacion-' + item.id">
      <div class="accordion-item">
        <h2 class="accordion-header" :id="'heading-' + item.id">
          <button class="accordion-button collapsed" type="button" :data-bs-toggle="'collapse'" :data-bs-target="'#collapse-' + item.id" aria-expanded="false" :aria-controls="'collapse-' + item.id">
            <span>{{ item.nombre + '.' + item.extension }}</span>
          </button>
        </h2>
        <div :id="'collapse-' + item.id" class="accordion-collapse collapse" :aria-labelledby="'heading-' + item.id" :data-bs-parent="'#cotizacion-' + item.id">
          <div class="accordion-body">
            <div class="row align-items-center team-row mb-1">
              <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                <div class="col-3">
                  <strong v-text="">Subtotal</strong>
                </div>
                <div class="col-3">
                  <strong v-text="">Porcentaje desc.</strong>
                </div>
                <div class="col-3 text-end">
                  <strong v-text="">Descuento</strong>
                </div>
                <div class="col-3 text-end">
                  <strong v-text="">Total</strong>
                </div>
              </div>
              <div class="row border-bottom-dashed border-bottom pb-1 mb-2">
                <div class="col-3">
                  <span>{{ '$ ' + formatear_numeros(item.subtotal_cotizacion) }}</span>
                </div>
                <div class="col-3 d-flex justify-content-end">
                  <div class="input-group input-group-sm">
                    <input type="number" min="0" max="100" class="form-control" @input="GuardarPorcentajeDescuento()" v-model="porcentajeDescuento">
                    <span class="input-group-text" id="inputGroup-sizing-sm">%</span>
                  </div>
                </div>
                <div class="col-3 d-flex justify-content-end">
                  <span>{{ '$ ' + formatear_numeros(valorDescuento) }}</span>
                </div>
                <div class="col-3 d-flex justify-content-end">
                  <span>{{ '$ ' + formatear_numeros(valorTotal) }}</span>
                </div>
              </div>
            </div>
            <p class="mb-0">
              <a href="#" class="link-primary link-offset-2 text-decoration-underline link-underline-opacity-25 link-underline-opacity-100-hover" v-if="!mostrarItems" @click="MostrarOcultarItems()">
                <i class="ri ri-eye-line"></i> Ver items </a>
              <a href="#" class="link-primary link-offset-2 text-decoration-underline link-underline-opacity-25 link-underline-opacity-100-hover" v-else @click="MostrarOcultarItems()">
                <i class="ri ri-eye-off-line"></i> Ocultar items </a>
              <a href="#" class="link-success link-offset-2 text-decoration-underline link-underline-opacity-25 link-underline-opacity-100-hover ms-3" @click="AbrirArchivo(item.url, item.extension)">
                <i class="ri ri-file-excel-line"></i> Ver excel </a>
            </p>
            <div class="table-responsive table-card mt-3" style="max-height: 400px; overflow-y: auto;" v-if="mostrarItems">
              <table class="table align-middle table-borderless table-centered table-nowrap table-striped table-hover mb-0">
                <thead class="text-muted table-light">
                  <tr>
                    <th scope="col">Item</th>
                    <th scope="col">Tipo</th>
                    <th scope="col" style="width: 62px;">Serie</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="reg in item.items_cotizacion" :key="reg.id">
                    <td v-text="reg.campo2"></td>
                    <td v-text="reg.campo6"></td>
                    <td>
                      <a href="javascript:void(0);" v-text="reg.campo4"></a>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
`,
});

