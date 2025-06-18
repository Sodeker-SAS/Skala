Vue.component("comp-cotizacion-item", {
  name: "comp-cotizacion-item",
  data: function () {
    return {
      areaTotal: 0,
      valor_unitario: 0,
      valor_total: 0,

      articulos: []
    };
  },
  methods: {
    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    calcularAreaTotal() {
      this.areaTotal = 0;

      this.$refs.itemLine.forEach((itemLine) => {
        if (itemLine.areaTotal) {
          console.log("Area Total:", itemLine.areaTotal);
          
          this.areaTotal += Number(itemLine.areaTotal);
        }
      });
    },

    CalcularValores() {
      this.valor_unitario = 0;
      this.valor_total = 0;

      this.$refs.itemLine.forEach((itemLine) => {
        // if (itemLine.registro.valorUnitario) {
        //   console.log("Valor Unitario:", itemLine.registro.valorUnitario);
          
        //   this.valor_unitario += Number(itemLine.registro.valorUnitario);
        // }

        if (itemLine.registro.valorTotal) {
          console.log("Valor Total:", itemLine.registro.valorTotal);
          
          this.valor_unitario += Number(itemLine.registro.valorTotal);
        }
      });

      this.item.valor_unit = this.valor_unitario;
      this.item.valor_total = this.valor_unitario * this.item.cantidad;
    },

    ObtenerArticulosItemCotizacion() {
      const registro = {
        idItem: this.item.id,
      };

      vue_global.ajax_peticion("ObtenerArticulosItemCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.articulos = respuesta.articulos_item;

            if (this.articulos.length == 0) {
              this.CrearArticuloItemCotizacion();
            }
          }
        }
      ])
    },

    CrearArticuloItemCotizacion() {
      const registro = {
        idItem: this.item.id,
      };

      vue_global.ajax_peticion("CrearArticuloItemCotizacion", registro, [
        (respuesta) => {

          if (respuesta.status == 'success') {
            this.articulos.push(respuesta.articulo);
          }

        }
      ])
    }

  },
  computed: {
    itemColor() {
      let color = "";
      if (this.item.estado == 0) {
        color = 'warning';
      }else {
        color = 'info';
      }

      return color;
    },

    areaSuperaComp() {
      if (this.item.area_unit > 0 && this.areaTotal > 0) {
        return this.item.area_unit < this.areaTotal;
      }
      
      return false;
    }
  },
  props: [
    "item", 
    "index",
  ],
  mounted() {
    this.ObtenerArticulosItemCotizacion();
  },
  template: /* vue-html */ `
  <div class="card mb-2">
    <div class="card-body p-2 ps-0" style="margin-inline: 0px !important;">
      <div class="accordion-item border-0">
        <h2 class="accordion-header d-flex ps-3" :id="'headingOne' + index">
          <!-- <i class="ri ri-more-2-fill pt-3 text-muted drag-handle" style="cursor: grab;"></i> -->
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
                <div class="avatar-sm p-1 py-2 h-auto rounded-3 border" :class="'bg-soft-' + itemColor + ' border-' + itemColor ">
                  <div class="text-center">
                    <h5 class="mb-0" :class="'text-' + itemColor">{{ index + 1 }}</h5>
                    <div  :class="'text-' + itemColor">Item</div>
                  </div>
                </div>
              </div>
              <div class="col">
                <div class="row">
                  <div class="col">
                    <h5 class="mt-0 mb-1 fs-12 d-flex">
                      <span class="text-reset">Ref:</span>
                      <a href="#" class="text-muted fs-12 mb-0 text-uppercase">{{ item.referencia }}</a>
                    </h5>
                  </div>
                  <div class="col-4">
                    <h5 class="mt-0 mb-1 fs-12">
                      <span class="text-reset">Cant:</span>
                      <a href="#" class="text-muted fs-12 mb-0">{{ item.cantidad }}</a>
                    </h5>
                  </div>
                </div>
                <div class="row">
                  <div class="col">
                    <div class="row">
                      <div class="col">
                        <h5 class="mt-0 mb-1 fs-12">
                          <span class="text-reset">L:</span>
                          <a href="#" class="text-muted fs-12 mb-0">{{ formatear_numeros(item.largo) }}</a>
                        </h5>
                      </div>
                      <div class="col">
                        <h5 class="mt-0 mb-1 fs-12">
                          <span class="text-reset">H:</span>
                          <a href="#" class="text-muted fs-12 mb-0">{{ formatear_numeros(item.alto) }}</a>
                        </h5>
                      </div>
                    </div>
                  </div>
                  <div class="col-4">
                    <h5 class="mt-0 mb-1 fs-12">
                      <span class="text-reset">Area Unit:</span>
                      <a href="#" class="text-muted fs-12 mb-0">{{ formatear_numeros(item.area_unit) }}</a>
                    </h5>
                  </div>
                </div>
              </div>
              <div class="col">
                <h5 class="mt-0 mb-1 fs-12">
                  <span class="text-reset">Ubicación:</span>
                  <a href="#" class="text-muted fs-12 mb-0 text-uppercase">{{ item.ubicacion }}</a>
                </h5>
                <h5 class="mt-0 mb-1 fs-12">
                  <span class="text-reset">Valor Unit:</span>
                  <a href="#" class="text-muted fs-12 mb-0">$ {{ formatear_numeros(item.valor_unit) }}</a>
                </h5>
              </div>
              <div class="col">
                <h5 class="mt-0 mb-1 fs-12">
                  <span class="text-reset">Serie:</span>
                  <a href="#" class="text-muted fs-12 mb-0 text-uppercase">{{ item.serie }}</a>
                </h5>
                <h5 class="mt-0 mb-1 fs-12">
                  <span class="text-reset">Valor total:</span>
                  <a href="#" class="text-muted fs-12 mb-0">$ {{ formatear_numeros(item.valor_total) }}</a>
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
                  <a href="#!" class="text-primary text-decoration-underline me-2" click="duplicarItem(item)"><b>Duplicar</b></a>
                  <a href="#!" class="text-success text-decoration-underline" @click="CrearArticuloItemCotizacion()"><b>Agregar</b></a>
              </div>
            </div>

            <div class="table-responsive">

              <comp-cotizacion-item-composicion v-for="(composicion, index) in articulos" 
                :key="'item-line-' + index + '-' + composicion.id" 
                ref="itemArticulo"
                :composicion="composicion" 
                @calcular-area-total-item="calcularAreaTotal"
                @calcular-valores-item="CalcularValores">
              </comp-cotizacion-item-composicion>


              <!-- <table class="table table-bordered table-nowrap nowrap fs-12 mb-2">
                <thead>
                  <tr>
                    <th class="py-1">Artículo</th>
                    <th class="py-1">Tipologia</th>
                    <th class="py-1">Cant.</th>
                    <th class="py-1">Largo</th>
                    <th class="py-1">Alto</th>
                    <th class="py-1">M2 total</th>
                    <th class="py-1">Unidad</th>
                    <th class="py-1">$/Total</th>
                    <th class="py-1" style="min-width: 200px">Notas</th>
                    <th class="py-1"></th>
                  </tr>
                </thead>
                <tbody>

                  <comp-cotizacion-item-line v-for="(detalle, index) in item.detalles" 
                    :key="'item-line' + index + '-' + detalle.id" 
                    ref="itemLine"
                    :detalle="detalle" 
                    :sistemas="sistemas"
                    :sistemas-categorias="sistemasCategorias"
                    @calcular-area-total-item="calcularAreaTotal"
                    @calcular-valores-item="CalcularValores">
                  </comp-cotizacion-item-line>

                </tbody>
                <tfoot style="background-color: #f1f1f173; cursor: pointer;" click="agregarDetalle(item)">
                  <tr>
                    <td colspan="9" class="py-1">
                      <h6 class="m-0 text-muted fs-12">
                        <i class="ri ri-add-line fs-13 align-middle"></i>Nuevo detalle
                      </h6>
                    </td>
                    <td></td>
                  </tr>
                </tfoot>
              </table> -->

              <!-- Danger Alert -->
              <div class="alert alert-danger alert-border-left alert-dismissible fade show mx-2" role="alert" v-if="areaSuperaComp">
                <i class="ri-error-warning-line me-3 align-middle"></i> <strong>Alerta</strong> - El área total de los detalles supera el área del item.
              </div>

            </div>



          </div>
        </div>
      </div>
    </div>
  </div>
  `,
});
