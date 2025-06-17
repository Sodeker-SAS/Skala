Vue.component("comp-cotizacion-item-composicion", {
  name: "comp-cotizacion-item-composicion",
  data: function () {
    return {
      detalles: [],
      total: 0,

      hayVentaneriaActiva: false, // Variable para controlar si hay ventanería activa
    };
  },

  methods: {
    ObtenerLinesArticuloItemCotizacion() {
      const registro = {
        idArticulo: this.articulo.id
      };

      vue_global.ajax_peticion("ObtenerLinesArticuloItemCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.detalles = respuesta.lines_articulo;

            if (this.detalles.length == 0) {
              this.CrearLineArticuloItemCotizacion();
            }
          }
        }
      ])
    },

    CrearLineArticuloItemCotizacion() {
      const registro = {
        idArticulo: this.articulo.id
      };

      vue_global.ajax_peticion("CrearLineArticuloItemCotizacion", registro, [
        (respuesta) => {
          this.detalles.push(respuesta.line_articulo);
        }
      ])
    },

    SumarTotal(valor) {
      this.total += valor;
    },

    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    BuscarArticuloVentaneria() {
      this.$refs.cotizacionItemComposicionLine.forEach((line) => {
        if (line.registro.tipoArticulo == 'ventaneria') {
          this.hayVentaneriaActiva =  true;
        }
      })
    }
    
  },

  computed: {
    // hayVentaneriaActiva() {
    //   // .some() devuelve true si al menos uno cumple
    //   return this.$refs.cotizacionItemComposicionLine
    //     && this.$refs.cotizacionItemComposicionLine.some(line =>
    //         line.registro.tipoArticulo === 'ventaneria'
    //       );
    // }
  },

  watch: {
  

  },
  

  props: [
    "articulo",
  ],
  
  mounted() {
    this.ObtenerLinesArticuloItemCotizacion();
  },
  template: /* vue-html */ `


    <table class="table table-bordered table-nowrap nowrap fs-12 mb-3">
      <thead>
        <tr>
          <th class="py-1">Artículo</th>
          <th class="py-1">Tipologia</th>
          <th class="py-1">Cant.</th>
          <th class="py-1">Largo</th>
          <th class="py-1">Alto</th>
          <th class="py-1">Total</th>
          <th class="py-1">Unidad</th>
          <th class="py-1">$/Total</th>
          <th class="py-1" style="min-width: 200px">Notas</th>
          <th class="py-1 text-center" style="width: 10px">M2</th>
          <th class="py-1"></th>
        </tr>
      </thead>
      <tbody>

        <comp-cotizacion-item-composicion-line
          v-for="(item, index) in detalles"
          ref="cotizacionItemComposicionLine"
          :key="'item-articulo-line-' + index + '-' + articulo.id"
          :detalle="item"
          :ocultar-ventaneria-button="hayVentaneriaActiva"
          @sumar-total="SumarTotal"
          @buscar-articulo-ventaneria="BuscarArticuloVentaneria"
        >
        </comp-cotizacion-item-composicion-line>

      </tbody>
      <tfoot style="background-color: #f1f1f173;">
        <tr>
          <td colspan="7" class="py-1">
            <h6 class="m-0 text-muted fs-12" style="cursor: pointer;" @click="CrearLineArticuloItemCotizacion()">
              <i class="ri ri-add-line fs-13 align-middle"></i>Nuevo detalle
            </h6>
          </td>
          <td class="py-1">
            $ {{ formatear_numeros(total) }}
          </td>
          <td colspan="3" class="py-1"></td>
        </tr>
      </tfoot>
    </table>
  `,
});
