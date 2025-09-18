// comp-cotizacion-mostrar-item.js
Vue.component('comp-cotizacion-mostrar-item', {
  name: 'comp-cotizacion-mostrar-item',
  data() {
    return {
      mostrarCostosItem: false, // Para inicializar el componente de costos por item

      alerta: {
        estado: false, // true: alerta activa, false: alerta inactiva
        mensaje: "",
      },
    };
  },
  methods: {
    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    // Función helper para convertir JSON string a objeto y extraer mensaje
    obtenerMensajeAlerta(alerta) {
      try {
        if (!alerta) return '';
        
        // Si ya es un objeto, extraer mensaje directamente
        if (typeof alerta === 'object') {
          return alerta.mensaje || '';
        }
        
        // Si es string, parsear a JSON y extraer mensaje
        if (typeof alerta === 'string') {
          const alertaObj = JSON.parse(alerta);
          return alertaObj.mensaje || '';
        }
        
        return '';
      } catch (error) {
        console.error('Error al parsear alerta:', error);
        return '';
      }
    },

    AbrirModalCostosItem() {
      $("#modal-costos-item-" + this.item.id).modal("show");
      this.mostrarCostosItem = true; // Para inicializar el componente de costos por item
      setTimeout(() => {
        this.$refs["detalles-costos-item-" + this.item.id].ObtenerCostosItemCotizacion();
      }, 500);
    },
  },
  mounted() {
    this.$nextTick(() => {
      // re-inicializa tooltip si quieres
      $('[data-bs-toggle="tooltip"]').tooltip();
    });
  },
  props: ['item', 'index', 'ocultarReferencia'],
  computed: {
    itemColor() {
      let color = "";
      if (this.item.estado == 0) {
        color = "warning";
      } else {
        color = "info";
      }

      if (this.item.is_alerta == 1) {
        color = "danger";
      }

      return color;
    },

    itemAlerta() {
      try {
        let alertaObj = null;
        
        // Convertir alerta a objeto si es necesario
        if (typeof this.item.alerta === "string") {
          alertaObj = JSON.parse(this.item.alerta);
        } else if (typeof this.item.alerta === "object") {
          alertaObj = this.item.alerta;
        }
        
        if (alertaObj) {
          this.alerta.estado = this.item.is_alerta == 1;
          this.alerta.mensaje = alertaObj.mensaje || "";
        } else {
          this.alerta.estado = false;
          this.alerta.mensaje = "";
        }
        
        return this.alerta;
      } catch (error) {
        console.error('Error al procesar alerta del item:', error);
        this.alerta.estado = false;
        this.alerta.mensaje = "";
        return this.alerta;
      }
    }
  },
  template: /* vue-html */ `
    <div class="card mb-2">
      <div class="card-body p-2 ps-0" style="margin-inline: 0px !important;">
        <div class="accordion-item border-0">
          <h2 class="accordion-header d-flex ps-3" :id="'headingOne' + item.id">
            <!-- <i class="ri ri-more-2-fill pt-3 text-muted drag-handle" style="cursor: grab;"></i> -->
            <div
              class="accordion-button p-2 shadow-none collapsed"
              role="button"
              data-bs-toggle="collapse"
              :data-bs-target="'#collapseOne' + item.id"
              aria-expanded="false"
              :aria-controls="'collapseOne' + item.id"
            >
              <div class="row align-items-center g-3 w-100">
                <div class="col-auto d-flex ps-0" v-if="!ocultarReferencia">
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
                <div class="col-auto ps-4">
                  <i class="ri ri-arrow-down-s-line fs-18"></i>
                </div>
              </div>
            </div>
          </h2>

          <div
            :id="'collapseOne' + item.id "
            class="accordion-collapse collapse"
            :aria-labelledby="'headingOne' + item.id"
            data-bs-parent="#accordionExample"
          >
            <div class="accordion-body">
              <div class="alert alert-light text-reset border rounded-2 m-0 mt-1 d-flex align-items-center" role="alert">
                <i class="ri ri-stack-line fs-16"></i>
                <div class="flex-grow-1 text-reset ms-2">
                    <b>Composición</b>
                </div>
                <div class="flex-shrink-0" >
                  <a href="#!" class="text-primary text-decoration-underline mx-2" @click="AbrirModalCostosItem()">
                    <b>ver detalles</b>
                  </a>
                </div>
              </div>

              <div class="table-responsive tables-composiciones">

                <table class="table table-bordered table-nowrap nowrap fs-12 mb-3" v-for="composicion in item.composiciones">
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
                      <th class="py-1" style="min-width: 160px">Notas</th>
                      <th class="py-1 text-center" style="width: 10px">M2</th>
                      <th class="py-0"></th>
                    </tr>
                  </thead>
                  <tbody>
            
                    <tr v-for="line in composicion.lines" :class="line.alerta != null ? 'bg-danger bg-opacity-10' : ''">
                      <td 
                        class="py-2 text-uppercase text-truncate" 
                        style="cursor: pointer; max-width: 320px !important;"
                      >
                        {{ line.nombre_articulo }}
                      </td>
              
              
                      <td 
                        class="py-2 text-uppercase"  
                        :class="line.tipo != '1' ? 'bg-light' : '' "
                      >
                        {{line.nombre_tipologia}}
                      </td>
                
                      <td 
                        class="py-2" 
                        :id="'td-cantidad-' + line.id"
                      >
                        {{ line.cantidad }}
                      </td>

                      <td
                        class="py-2"
                      >
                        {{ line.largo }}
                      </td>
                
                      <td
                        :id="'td-alto-' + line.id"
                      >
                      {{ line.alto }}
                      </td>
                
                
                      <td class="py-2" >
                        {{ formatear_numeros(line.total) }}
                      </td>
                
                      <td class="py-2" >
                        {{ line.nombre_unidad_medida }}
                      </td>
                
                      <td 
                        class="py-2 d-flex justify-content-between align-items-center"
                      >
                        <span>$</span>
                        <span class="text-end">
                          {{ formatear_numeros(line.valor_total) }}
                        </span>
                      </td>
                
                      <td
                        class="py-2"
                      >
                        {{ line.notas }}
                      </td>
                
                      <td class="d-flex justify-content-center align-items-center pb-0 pt-1">
                        <div class="form-check-success">
                          <input class="form-check-input" type="checkbox" 
                            style="width: 1.5em; height: 1.5em"
                            :id="'check-suma-m2-' + line.id"
                            disabled
                            :checked="line.suma_m2"
                            v-model="line.suma_m2" 
                          >
                        </div>
                      </td>

                      <td class="py-1">
                        <div class="hstack gap-3 fs-15">
                          <a href="javascript:void(0);" class="link-danger" v-if="line.alerta != null">
                            <i class=" ri-alert-line" data-bs-toggle="tooltip" data-bs-placement="top" :title="obtenerMensajeAlerta(line.alerta)"></i>
                          </a>
                        </div>
                      </td>
                

                  </tr>
            
                  </tbody>
                  <tfoot style="background-color: #f1f1f173;">
                    <tr>
                      <td colspan="5" class="py-1">
                        
                      </td>
                      <td class="py-1">
                        {{ formatear_numeros(composicion.area_total) }}
                      </td>
                      <td class="py-1">
                        <h6 class="m-0 text-muted fs-12" style="cursor: pointer;">
                          M2
                        </h6>
                      </td>
                      <td 
                        class="py-2 d-flex justify-content-between align-items-center"
                      >
                        <span>$</span>
                        <span class="text-end">
                          {{ formatear_numeros(composicion.valor_total) }}
                        </span>
                      </td>
                      <td colspan="3" class="py-1"></td>
                    </tr>
                  </tfoot>
                </table>
              </div>

              <div class="alert alert-danger alert-border-left alert-dismissible fade show mx-2" role="alert" v-if="itemAlerta.estado == true">
                <i class="ri-error-warning-line me-3 align-middle"></i> <strong>Alerta</strong> - {{ itemAlerta.mensaje || "" }}
              </div>

              <div class="row" v-if="item.notas">
                <label class="form-label ms-3">Notas</label>
                <div class="text-muted fs-12 ms-3 notas-item" v-html="item.notas"></div>
              </div>

            </div>
          </div>
        </div>
      </div>
      <div :id="'modal-costos-item-' + item.id " class="modal fade" tabindex="-1" :aria-labelledby="'modal-costos-item-label-' + item.id " aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title text-uppercase" :id="'modal-costos-item-label-' + item.id ">{{ item.referencia }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
              
              <comp-cotizacion-detalles-costos-item 
                :id-item-cotizacion="item.id" 
                :id-cotizacion="null"
                :tipo-costos="'unitario'"
                :mostrar-info-item="false"
                :info-item="null"
                :key="'detalles-costos-item-' + item.id"
                :ref="'detalles-costos-item-' + item.id"
                v-if="mostrarCostosItem"
              ></comp-cotizacion-detalles-costos-item>

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
    </div>
  
    `,
});