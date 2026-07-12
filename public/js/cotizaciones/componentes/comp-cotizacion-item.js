Vue.component("comp-cotizacion-item", {
  name: "comp-cotizacion-item",
  inject: ["CalcularTotalesCotizacionPost"],
  provide() {
    const self = this;
    return {
      get item() {
        return self.item;
      },
      BuscarAlertasItem: this.BuscarAlertasItem,
    };
  },
  data: function () {
    return {
      // collapsed: true, // true: colapsado, false: expandido
      initData: false,
      areaTotal: 0,
      valor_unitario: 0,
      valor_total: 0,

      composiciones: [],

      totales: {
        totalM2: 0,
        valorUnitario: 0,
        valorTotal: 0,
      },

      mostrarCostosItem: false, // Para inicializar el componente de costos por item

      alerta: {
        estado: false, // true: alerta activa, false: alerta inactiva
        mensaje: "",
      },

      editor: null, // para CKEditor
      notas: "", // para almacenar las notas del item
      notasDebounceMs: 800, // retraso para guardar notas (ms)
      __notasTimer: null, // id del temporizador para debounce
    };
  },
  methods: {
    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    // ObtenerArticulosItemCotizacion
    ObtenerComposicionesCotizacion() {
      const registro = {
        idItem: this.item.id,
      };
      this.composiciones = [];
      vue_global.ajax_peticion(
        "ObtenerComposicionesCotizacion",
        registro,
        [
          (respuesta) => {
            if (respuesta.status == "success") {
              this.composiciones = respuesta.composiciones;

              if (this.composiciones.length == 0) {
                this.CrearArticuloItemCotizacion();
              } else {
                this.CalcularTotalesItem();
              }
            }
          },
        ]
      );
    },

    CrearArticuloItemCotizacion() {
      const registro = {
        idItem: this.item.id,
      };

      vue_global.ajax_peticion("CrearArticuloItemCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == "success") {
            this.composiciones.push(respuesta.articulo);
          }
        },
      ]);
    },

    // Devuelve una Promesa para que el contenedor pueda esperar a que TODOS los
    // ítems terminen. Con recalcularTotales=false el contenedor recalcula los N
    // ítems y luego dispara UN solo recálculo del total (evita N recálculos
    // completos de la cotización, que era el origen de las miles de consultas).
    CalcularTotalesItem(opciones = {}) {
      const recalcularTotales = !(opciones && opciones.recalcularTotales === false);
      const registro = {
        idCotizacion: this.idCotizacion,
        idItem: this.item.id,
      };

      return vue_global
        .ajax_peticion_async("CalcularTotalesItemCotizacionPost", registro)
        .then((respuesta) => {
          if (respuesta.status == "success") {
            this.totales.totalM2 = respuesta.area_total;

            if (recalcularTotales) {
              this.CalcularTotalesCotizacionPost();
            }
          }
          return respuesta;
        });
    },

    ObtenerTotalesTodosItemsCotizacion() {
      this.$emit("obtener-totales-todos-items-cotizacion");
    },

    ObtenerTotalesItemCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion,
        idItem: this.item.id,
      };

      vue_global.ajax_peticion("ObtenerTotalesItemCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == "success") {
            this.totales.valorTotal = Number(
              respuesta.valor_total
            ).toFixed(2);
            this.totales.valorUnitario = Number(
              respuesta.valor_unit
            ).toFixed(2);
          }
        },
      ]);
    },

    DuplicarItem() {
      this.$emit("duplicar-item", this.item.id);
    },

    EliminarComposicion(idComposicion) {
      const registro = {
        idComposicion: idComposicion,
      };

      Swal.fire({
        title: "¿Estás seguro?",
        text: "¿Deseas eliminar esta composición?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#0ab39c",
        cancelButtonColor: "#f06548",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
      }).then((result) => {
        if (result.isConfirmed) {
          vue_global.ajax_peticion("EliminarComposicion", registro, [
            (respuesta) => {
              if (respuesta.status == "success") {
                Swal.fire({
                  title: "¡Eliminado!",
                  text: "La línea de composición ha sido eliminada.",
                  icon: "success",
                  confirmButtonColor: "#0ab39c",
                  timer: 1500,
                });

                this.composiciones = this.composiciones.filter(
                  (item) => item.id != idComposicion
                );
                this.CalcularTotalesItem();
              }
            },
          ]);
        }
      });
    },

    EditarItem() {
      this.$emit("editar-item", this.item.id);
    },
    EliminarItem() {
      this.$emit("eliminar-item", this.item.id);
    },

    ExpandirCollapse() {
      if (this.initData == true) {
        return;
      } else {
        this.ObtenerComposicionesCotizacion();
        this.initData = true;
      }
    },

    AbrirModalCostosItem() {
      $("#modal-costos-item-" + this.item.id).modal("show");
      this.mostrarCostosItem = true; // Para inicializar el componente de costos por item
      this.$refs["detalles-costos-item-" + this.item.id].ObtenerCostosItemCotizacion();
    },

    EvaluarAreaSuperaComp() {
      if (this.item.area_unit > 0 && this.totales.totalM2 > 0) {
        const supera =
          this.item.area_unit.toFixed(3) <
          this.totales.totalM2.toFixed(3);
        this.alerta.estado = supera;
        this.alerta.mensaje = supera
          ? "El área total de los detalles supera el área del item."
          : "";
      }
    },

    initEditor() {

      this.notas = this.item.notas || "";

      const editorConfig = {
        toolbar: ["bold", "bulletedList", "numberedList"],
      };

      let idEditor = "notas_item" + this.item.id;
      let editorElement = document.getElementById(idEditor);

      if (this.editor) {
        // Si ya está inicializado, sólo refrescamos el contenido
        this.editor.setData(this.notas || "");
      } else {
        ClassicEditor.create(editorElement, editorConfig)
          .then((editor) => {
            this.editor = editor;
            editor.editing.view.change(writer => {
              writer.setStyle('min-height', '50px', editor.editing.view.document.getRoot());
            });
            if (this.notas) {
              editor.setData(this.notas);
            }
          })
          .catch((error) =>
            console.error("Error initializing the editor:", error)
          );
      }
    },

    ActualizarNotasItem() {
      const registro = {
        idItem: this.item.id,
        notas: this.notas,
      };

      vue_global.ajax_peticion("ActualizarNotasItem", registro, [
        (respuesta) => {
          if (respuesta.status == "success") {
            this.item.notas = this.notas;
          }
        },
      ]);
    },

    ProgramarActualizacionNotasItem() {
      // Cancela el temporizador previo y programa uno nuevo
      if (this.__notasTimer) {
        clearTimeout(this.__notasTimer);
        this.__notasTimer = null;
      }
      this.__notasTimer = setTimeout(() => {
        this.ActualizarNotasItem();
      }, this.notasDebounceMs);
    },

    BuscarAlertasItem() {
      const registro = {
        idItem: this.item.id,
      };

      vue_global.ajax_peticion("BuscarAlertasItem", registro, [
        (respuesta) => {
          if (respuesta.status == "success") {
            const alertas_lines = respuesta.alertas_lines;
            const alerta_composicion = respuesta.alerta_composicion;

            if (alerta_composicion) {
              this.alerta.estado = true;
              this.alerta.mensaje = alerta_composicion.alerta.mensaje;
            }else {
              this.alerta.estado = false;
              this.alerta.mensaje = "";
            }

            // Primero limpiar todas las alertas
            this.$refs["itemArticulo"].forEach(item => {
              item.$refs["cotizacionItemComposicionLine"].forEach(line => {
                line.ActualizarAlerta(false, "");
              });
            });

            // Luego aplicar las nuevas alertas después de un pequeño delay
            if (alertas_lines.length > 0) {
              setTimeout(() => {
                alertas_lines.forEach(alerta => {
                  this.$refs["itemArticulo"].forEach(item => {
                    item.$refs["cotizacionItemComposicionLine"].forEach(line => {
                      if (line.detalle.id == alerta.id_composicion_line) {
                        line.ActualizarAlerta(true, alerta.alerta.mensaje);
                        this.alerta.estado = true;
                        this.alerta.mensaje = "Confirma que los detalles de la composición están correctos.";
                      }
                    });
                  });
                });
              }, 100);
            }
            
          }
        },
      ]);
    },
  },
  computed: {
    itemColor() {
      let color = "";
      if (this.item.estado == 0) {
        color = "warning";
      } else {
        color = "info";
      }

      if (this.alerta.estado) {
        color = "danger";
      }

      return color;
    },
  },
  watch: {
    "item.area_unit": function (newValue, oldValue) {
      this.EvaluarAreaSuperaComp();
    },
    "totales.totalM2": function (newValue, oldValue) {
      this.EvaluarAreaSuperaComp();
    },
    editor: {
      deep: true,
      handler(newEditor) {
        if (newEditor) {
          // Guarda con debounce cuando cambia el contenido
          newEditor.model.document.on("change:data", () => {
            this.notas = newEditor.getData();
            this.ProgramarActualizacionNotasItem();
          });
        }
      },

    },
  },
  props: ["item", "index", "idCotizacion", "tipoVista", "todosArticulos", "todosTipologias"],
  mounted() {
    if (this.tipoVista != 'ver') {
      this.initEditor();
      // Los totales del ítem (valor_total/valor_unit) ya vienen en el listado
      // (ListarItemsCotizacion trae cotizaciones_items.*), así que se leen del
      // prop en vez de disparar una petición ObtenerTotalesItemCotizacion por
      // ítem (que generaba N peticiones en la carga). Tras editar composiciones
      // se refresca vía el evento @obtener-totales-item-cotizacion.
      this.totales.valorTotal = Number(this.item.valor_total || 0).toFixed(2);
      this.totales.valorUnitario = Number(this.item.valor_unit || 0).toFixed(2);
    }
  },
  template: /* vue-html */ `
  <div>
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
              @click="ExpandirCollapse()"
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
                    <a href="#" class="text-muted fs-12 mb-0">$ {{ formatear_numeros(totales.valorUnitario) }}</a>
                  </h5>
                </div>
                <div class="col">
                  <h5 class="mt-0 mb-1 fs-12">
                    <span class="text-reset">Serie:</span>
                    <a href="#" class="text-muted fs-12 mb-0 text-uppercase">{{ item.serie }}</a>
                  </h5>
                  <h5 class="mt-0 mb-1 fs-12">
                    <span class="text-reset">Valor total:</span>
                    <a href="#" class="text-muted fs-12 mb-0">$ {{ formatear_numeros(totales.valorTotal) }}</a>
                  </h5>
                </div>
                <div class="col-auto ps-4">
                  <i class="ri ri-arrow-down-s-line fs-18"></i>
                </div>
              </div>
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
                <div class="flex-shrink-0" >
                  <a href="#!" class="text-primary text-decoration-underline mx-2" @click="AbrirModalCostosItem()">
                    <b>ver detalles</b>
                  </a>
                  <a href="#!" class="text-success text-decoration-underline" @click="CrearArticuloItemCotizacion()" v-if="tipoVista != 'ver'">
                    <b>Agregar</b>
                  </a>
                  <div class="btn-group ms-2" v-if="tipoVista != 'ver' ">
                    <button type="button" class="btn btn-sm btn-light">Acciones</button>
                    <button type="button" class="btn btn-sm btn-light dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="#!" @click="DuplicarItem()">Duplicar</a>
                      <a class="dropdown-item" href="#!" @click="EditarItem()">Editar</a>
                      <a class="dropdown-item" href="#!" @click="EliminarItem()">Eliminar</a>
                    </div>
                  </div>
                </div>
              </div>

              <div class="table-responsive tables-composiciones">

                <comp-cotizacion-item-composicion v-for="(composicion, index) in composiciones" 
                  :key="'item-line-' + composicion.id" 
                  ref="itemArticulo"
                  :composicion="composicion"
                  :id-cotizacion="idCotizacion"
                  :tipo-vista="tipoVista"
                  :todos-articulos="todosArticulos"
                  :todos-tipologias="todosTipologias"
                  @calcular-totales-item="CalcularTotalesItem"
                  @eliminar-composicion="EliminarComposicion"
                  @obtener-totales-item-cotizacion="ObtenerTotalesItemCotizacion"
                >
                </comp-cotizacion-item-composicion>

                <!-- Danger Alert -->
                <div class="alert alert-danger alert-border-left alert-dismissible fade show mx-2" role="alert" v-if="alerta.estado == true">
                  <i class="ri-error-warning-line me-3 align-middle"></i> <strong>Alerta</strong> - {{ alerta.mensaje }}
                </div>
              </div>

              <div class="row" v-if="item.notas && tipoVista == 'ver' ">
                <label class="form-label ms-3">Descripción</label>
                <div class="text-muted fs-12 ms-3 notas-item" v-html="item.notas"></div>
              </div>

              <div class="row my-2 mx-1" v-if="tipoVista != 'ver' ">
                <div class="col-12">
                  <label class="form-label">Descripción</label>
                  <textarea :id="'notas_item' + item.id"></textarea>
                </div>
              </div>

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
                :id-cotizacion="idCotizacion"
                :tipo-costos="'unitario'"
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
      <!-- /.modal -->
  </div>
  `,
});

// Scoped style for .notas-item p
// Estilo para quitarle el margen inferior a los párrafos dentro de .notas-item
const style = document.createElement('style');
style.setAttribute('scoped', '');
style.textContent = `
.notas-item p {
  margin-bottom: 0.25rem;
}
`;
document.head.appendChild(style);
