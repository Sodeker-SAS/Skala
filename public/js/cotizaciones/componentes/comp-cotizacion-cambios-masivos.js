Vue.component("comp-cotizacion-cambios-masivos", {
  name: "comp-cotizacion-cambios-masivos",
  data: function () {
    return {
      categoria: null,
      articulos_actual: [],
      articulos_todos: [],
      items: [],
      tipologias: [],

      id_tipologia_nueva: 0,
      id_articulo_actual: 0,
      id_articulo_nueva: 0,
    };
  },

  methods: {
    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    ObtenerCambiosMasivos() {
      const registro = {
        idCotizacion: this.idCotizacion
      };

      vue_global.ajax_peticion("ObtenerCambiosMasivos", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.cambios = respuesta.cambios;
          }
        }
      ])
    },

    seleccionarCategoria(categoria) {
      this.categoria = categoria;

      let tipoArticulo = 0;

      $("#btn-accesorios").removeClass("active");
      $("#btn-perfiles").removeClass("active");
      $("#btn-vidrios").removeClass("active");
      $("#btn-dimensiones").removeClass("active");
      $("#btn-ventaneria").removeClass("active");

      if (categoria == 'ventaneria') {
        tipoArticulo = 1;
        $("#btn-ventaneria").addClass("active");
      }else if (categoria == 'accesorio') {
        tipoArticulo = 2;
        $("#btn-accesorios").addClass("active");
      }else if (categoria == 'perfil') {
        tipoArticulo = 3;
        $("#btn-perfiles").addClass("active");
      }else if (categoria == 'vidrio') {
        tipoArticulo = 4;
        $("#btn-vidrios").addClass("active");
      }else if (categoria == 'dimension') {
        $("#btn-dimensiones").addClass("active");
      }

      const registro = {
        idCotizacion: this.idCotizacion,
        tipoArticulo: tipoArticulo,
      };

      vue_global.ajax_peticion("ListarArticulosPorTipoParaCambiosMasivos", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.articulos_actual = respuesta.articulos_actual;
            this.articulos_todos = respuesta.articulos_todos;

            // this.items = respuesta.items_con_articulos_actual;

            // Destruir el select2 anterior y volver a instanciarlo para que tome los nuevos datos
            $(".select2-form-cotizacion").select2('destroy');
            this.$nextTick(() => {
              $(".select2-form-cotizacion").select2();
            });

            // Seleccionar la opción 0 por defecto (primer elemento) en el select2 después de recargar los datos
            this.$nextTick(() => {
              $(".select2-form-cotizacion").val('0').trigger('change');
            });
          }
        }
      ])
    },

    ListarItemsPorArticulo(id_articulo) {
      let tipo = 0;
      if (this.categoria == 'ventaneria') {
        tipo = 1;
      }else if (this.categoria == 'accesorio') {
        tipo = 2;
      }else if (this.categoria == 'perfil') {
        tipo = 3;
      }else if (this.categoria == 'vidrio') {
        tipo = 4;
      }

      const registro = {
        idCotizacion: this.idCotizacion,
        idArticulo: id_articulo,
        tipoArticulo: tipo,
      };
      
      vue_global.ajax_peticion("ListarItemsPorArticulo", registro, [
        (respuesta) => {
          if (respuesta.status == "success") {
            this.items = respuesta.items;
          }
        }
      ])
    },

    seleccionarTodosItems(event) {
      this.items.forEach(item => {
        item.selected = event.target.checked;
      });
    },

    GuardarCambiosMasivos() {
      const registro = {
        idCotizacion: this.idCotizacion,
        idArticuloActual: this.id_articulo_actual,
        idArticuloNuevo: this.id_articulo_nueva,
        items: this.items.filter(item => item.selected),
        categoria: this.categoria,
        idTipologiaNueva: this.id_tipologia_nueva,
      };

      vue_global.ajax_peticion("GuardarCambiosMasivos", registro, [
        (respuesta) => {
          if (respuesta.status == "success") {
            $("#modal-cambios").modal("hide");
            this.$emit("mostrar-cotizacion");
          }
        }
      ])
    },

    ListarTipologiasPorSistema(id_sistema) {

      const registro = {
        idSistema: id_sistema,
      };

      vue_global.ajax_peticion("ListarTipologiasPorSistema", registro, [
        (respuesta) => {
          if (respuesta.status == "success") {
            this.tipologias = respuesta.tipologias;
            this.$nextTick(() => {
              $("#tipologia_nueva").select2('destroy');
              this.$nextTick(() => {
                $("#tipologia_nueva").select2();
              });
            });
          }
        }
      ])
    }
  },
  computed: {},
  watch: {},
  props: [
    "idCotizacion"
  ],
  mounted() {
    this.ObtenerCambiosMasivos();
    $(".select2-form-cotizacion").select2();

    const self = this;

    $("#referencia_actual").on("change", function() {
      const id_articulo = $(this).val();
      self.id_articulo_actual = id_articulo;
      self.ListarItemsPorArticulo(id_articulo);
    });

    $("#referencia_nueva").on("change", function() {
      const id_articulo = $(this).val();
      self.id_articulo_nueva = id_articulo;
      self.ListarTipologiasPorSistema(id_articulo);
    });

    $("#tipologia_nueva").on("change", function() {
      const id_tipologia = $(this).val();
      self.id_tipologia_nueva = id_tipologia;
    });

  },
  template: /* vue-html */ `
  <!-- Default Modals -->
    <div id="modal-cambios" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
      <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
          <div class="modal-header" style="background-color: #ffffff !important;">
            <h5 class="modal-title" id="myModalLabel">Cambios Masivos</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body d-flex bg-light">


            <div class="chat-leftsidebar" style="height: 300px;">
              <div class="px-4 pt-4">
                <div class="d-flex align-items-start">
                  <div class="flex-grow-1">
                    <h5 class="mb-4">Categorías</h5>
                  </div>
                </div>
              </div>
              <!-- .p-4 -->
              <div class="tab-content text-muted">
                <div class="tab-pane active show" id="chats" role="tabpanel">
                  <div class="chat-room-list pt-3" data-simplebar="init">
                    <div class="simplebar-wrapper" style="margin: -16px 0px 0px;">
                      <div class="simplebar-height-auto-observer-wrapper">
                        <div class="simplebar-height-auto-observer"></div>
                      </div>
                      <div class="simplebar-mask">
                        <div class="simplebar-offset" style="right: 0px; bottom: 0px;">
                          <div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: auto; overflow: hidden;">
                            <div class="simplebar-content">
                              <div class="chat-message-list">
                                <ul class="list-unstyled chat-list chat-user-list" id="userList">
                                  <li id="btn-ventaneria" data-name="direct-message" class="active">
                                    <a href="javascript: void(0);" @click="seleccionarCategoria('ventaneria')">
                                      <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 chat-user-img online align-self-center me-2 ms-0">
                                          <div class="avatar-xxs">
                                            <i class="mdi mdi-window-closed-variant fs-16"></i>
                                          </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                          <p class="text-truncate mb-0">Ventanería</p>
                                        </div>
                                      </div>
                                    </a>
                                  </li>
          
                                  <li id="btn-accesorios" data-name="direct-message">
                                    <a href="javascript: void(0);" @click="seleccionarCategoria('accesorio')">
                                      <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 chat-user-img online align-self-center me-2 ms-0">
                                          <div class="avatar-xxs">
                                            <i class="ri  ri-tools-line fs-16"></i>
                                          </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                          <p class="text-truncate mb-0">Accesorios</p>
                                        </div>
                                      </div>
                                    </a>
                                  </li>
          
                                  <li id="btn-perfiles" data-name="direct-message">
                                    <a href="javascript: void(0);" @click="seleccionarCategoria('perfil')">
                                      <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 chat-user-img online align-self-center me-2 ms-0">
                                          <div class="avatar-xxs">
                                            <i class="ri ri-ruler-2-line fs-16"></i>
                                          </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                          <p class="text-truncate mb-0">Perfiles</p>
                                        </div>
                                      </div>
                                    </a>
                                  </li>
          
          
                                  <li id="btn-vidrios" data-name="direct-message">
                                    <a href="javascript: void(0);" @click="seleccionarCategoria('vidrio')">
                                      <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 chat-user-img online align-self-center me-2 ms-0">
                                          <div class="avatar-xxs">
                                            <i class="ri ri-stack-line fs-16"></i>
                                          </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                          <p class="text-truncate mb-0">Vidrios / Paneles</p>
                                        </div>
                                      </div>
                                    </a>
                                  </li>
          
                                  <!-- <li id="btn-dimensiones" data-name="direct-message">
                                    <a href="javascript: void(0);" @click="seleccionarCategoria('dimension')">
                                      <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 chat-user-img online align-self-center me-2 ms-0">
                                          <div class="avatar-xxs">
                                            <i class="ri ri-crop-line fs-16"></i>
                                          </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                          <p class="text-truncate mb-0">Dimensiones</p>
                                        </div>
                                      </div>
                                    </a>
                                  </li> -->
          
          
                                </ul>
                              </div>
                              <!-- End chat-message-list -->
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="simplebar-placeholder" style="width: 300px; height: 392px;"></div>
                    </div>
                    <div class="simplebar-track simplebar-horizontal" style="visibility: hidden;">
                      <div class="simplebar-scrollbar" style="width: 0px; display: none;"></div>
                    </div>
                    <div class="simplebar-track simplebar-vertical" style="visibility: hidden;">
                      <div class="simplebar-scrollbar" style="height: 0px; transform: translate3d(0px, 0px, 0px); display: none;"></div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- end tab contact -->
            </div>


            <div class="card w-100 ms-3">
              <div class="card-header">
                <div class="d-flex align-items-end justify-content-between w-100">
                  <div class="me-3 flex-grow-1">
                    <label for="referencia_actual" class="form-label text-muted">Referencia actual</label>
                    <select class="form-select select2-form-cotizacion" id="referencia_actual">
                      <option value="0">Seleccione una referencia</option>
                      <option v-for="articulo in articulos_actual" :value="articulo.id_articulo">{{ articulo.descripcion }}</option>
                    </select>
                  </div>
                  <div class="d-flex align-items-center justify-content-center mx-2" style="min-width: 48px;">
                    <i class="ri-arrow-left-right-line fs-3 text-muted"></i>
                  </div>
                  <div class="ms-3 flex-grow-1">
                    <label for="referencia_nueva" class="form-label text-muted">Referencia nueva</label>
                    <select class="form-select select2-form-cotizacion" id="referencia_nueva">
                      <option value="0">Seleccione una referencia</option>
                      <option v-for="articulo in articulos_todos" :value="articulo.id_articulo">{{ articulo.descripcion }}</option>
                    </select>
                  </div>
                  <div class="ms-3 flex-grow-1" v-show="categoria == 'ventaneria'">
                    <label for="referencia_nueva" class="form-label text-muted">Tipología</label>
                    <select class="form-select select2-form-cotizacion" id="tipologia_nueva">
                      <option value="0">Seleccione una referencia</option>
                      <option v-for="tipologia in tipologias" :value="tipologia.id">{{ tipologia.descripcion }}</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-sm table-bordered table-nowrap table-hover table-striped">
                    <thead>
                      <tr>
                        <th scope="col" class="text-center">
                          <div class="form-check form-check-info form-check-inline">
                            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" @change="seleccionarTodosItems">
                          </div>
                        </th>
                        <th scope="col" class="text-center">Item</th>
                        <th scope="col">Tipo</th>
                        <th scope="col">Serie</th>
                        <th scope="col" class="text-center">Cant.</th>
                        <th scope="col">Largo</th>
                        <th scope="col">Alto</th>
                        <th scope="col">Área</th>
                        <th scope="col">Área total</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="reg in items">
                        <th class="text-center">
                          <div class="form-check form-check-info form-check-inline">
                            <input class="form-check-input" type="checkbox" value="" :id="'flexCheckDefault' + reg.id_item" v-model="reg.selected">
                          </div>
                        </th>
                        <th scope="row" class="text-center">{{ reg.id_item }}</th>
                        <td>{{ reg.referencia_item }}</td>
                        <td>{{ reg.serie_item }}</td>
                        <td class="text-center">{{ reg.cantidad_item }}</td>
                        <td>{{ formatear_numeros(reg.largo_item) }}</td>
                        <td>{{ formatear_numeros(reg.alto_item) }}</td>
                        <td>{{ formatear_numeros(reg.area_unit_item) }}</td>
                        <td>{{ formatear_numeros(reg.area_total_item) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>







          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
            <button type="button" class="btn btn-primary " @click="GuardarCambiosMasivos">Guardar</button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

  
  `,
});
