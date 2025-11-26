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

        subTotal1: 0,

        aiu: {
          porcentajeAdministracion: 0,
          porcentajeImprevistos: 0,
          porcentajeUtilidad: 0,
          valorAdministracion: 0,
          valorImprevistos: 0,
          valorUtilidad: 0,
          porcentajeAiu: 0,
          valorAiu: 0
        },

        subTotal2: 0,

        iva: {
          aplicaSobre: "", // utilidad o total
          tipo: null,
          porcentaje: 0,
          valor: 0
        },

        total: 0,
      },

      cantidadItems: 0,

      viaticos: {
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
      },

      editarParametrosCotizacion: {
        tipo: "", // descuento o aiu
        porcentajeDescuento: null,
        porcentajeAdministracion: null,
        porcentajeImprevistos: null,
        porcentajeUtilidad: null,
      },

      adicionales: [],
      listaAdicionales: [], // Lista de adicionales que se mostrarán en la card
    };
  },
  methods: {
    Calcular() {
      const registro = {
        idCotizacion: this.idCotizacion
      };

      vue_global.ajax_peticion("CalcularTotalesCotizacionPost", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.totales.total = respuesta.total;
            this.totales.base = respuesta.base;
            this.cantidadItems = respuesta.cant_items;
            this.totales.iva.aplicaSobre = respuesta.iva_aplica_sobre;
            this.ObtenerTotalesCotizacion();
          }
        }
      ]);
      
    },

    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    ObtenerViaticosCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion,
        idVersion: this.idVersion ?? null
      };

      vue_global.ajax_peticion("ObtenerViaticosCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.viaticos.residenteTiempoCompleto.estado = respuesta.has_residente_tiempo_completo == 1 ? true : false;
            this.viaticos.contenedor.estado = respuesta.has_contenedor == 1 ? true : false;
            this.viaticos.viaticosPersonal.estado = respuesta.has_viaticos_personal == 1 ? true : false;
          }
        }
      ]);
    },

    ActualizarAdicionalesCotizacion() {
      
      if (this.tipoVista == 'ver') {
        return;
      }

      const registro = {
        idCotizacion: this.idCotizacion,
        has_residente_tiempo_completo: this.viaticos.residenteTiempoCompleto.estado ? 1 : 0,
        has_contenedor: this.viaticos.contenedor.estado ? 1 : 0,
        has_viaticos_personal: this.viaticos.viaticosPersonal.estado ? 1 : 0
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
        idCotizacion: this.idCotizacion,
        idVersion: this.idVersion
      };

      vue_global.ajax_peticion("ObtenerConfiguracionCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.viaticos.residenteTiempoCompleto.codigo = respuesta.codigo_residente_tiempo_completo;
            this.viaticos.contenedor.codigo = respuesta.codigo_contenedor;
            this.viaticos.viaticosPersonal.codigo = respuesta.codigo_viaticos_personal;
            this.viaticos.residenteTiempoCompleto.porcentaje = respuesta.porcentaje_residente_tiempo_completo;
            this.viaticos.contenedor.porcentaje = respuesta.porcentaje_contenedor;
            this.viaticos.viaticosPersonal.porcentaje = respuesta.porcentaje_viaticos_personal;
            this.totales.iva.tipo = respuesta.descripcion_tipo_iva;
            this.totales.iva.porcentaje = respuesta.porcentaje_tipo_iva;
            this.totales.iva.aplicaSobre = respuesta.iva_aplica_sobre;
          }
        }
      ]);
    },

    AbrirModalParametrosCotizacion(tipo) {
      this.editarParametrosCotizacion.tipo = tipo;
      this.editarParametrosCotizacion.porcentajeDescuento = this.totales.descuento.porcentaje;
      this.editarParametrosCotizacion.porcentajeAdministracion = this.totales.aiu.porcentajeAdministracion;
      this.editarParametrosCotizacion.porcentajeImprevistos = this.totales.aiu.porcentajeImprevistos;
      this.editarParametrosCotizacion.porcentajeUtilidad = this.totales.aiu.porcentajeUtilidad;
      $("#modal-parametros-cotizacion").modal("show");
    },

    GuardarParametrosCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion,
        tipo: this.editarParametrosCotizacion.tipo,
        porcentajeDescuento: this.editarParametrosCotizacion.porcentajeDescuento,
        porcentajeAdministracion: this.editarParametrosCotizacion.porcentajeAdministracion,
        porcentajeImprevistos: this.editarParametrosCotizacion.porcentajeImprevistos,
        porcentajeUtilidad: this.editarParametrosCotizacion.porcentajeUtilidad
      };

      vue_global.ajax_peticion("GuardarParametrosCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            $("#modal-parametros-cotizacion").modal("hide");
            this.ObtenerTotalesCotizacion();
            this.Calcular();
          }
        }
      ]);
    },

    ObtenerTotalesCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion,
        idVersion: this.idVersion
      };

      vue_global.ajax_peticion("ObtenerTotalesCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.totales.base = respuesta.base;
            this.totales.descuento.porcentaje = respuesta.porcentaje_descuento;
            this.totales.descuento.valor = respuesta.valor_descuento;
            this.totales.aiu.porcentajeAdministracion = respuesta.porcentaje_administracion;
            this.totales.aiu.porcentajeImprevistos = respuesta.porcentaje_imprevistos;
            this.totales.aiu.porcentajeUtilidad = respuesta.porcentaje_utilidad;
            this.totales.aiu.valorAdministracion = respuesta.valor_administracion;
            this.totales.aiu.valorImprevistos = respuesta.valor_imprevistos;
            this.totales.aiu.valorUtilidad = respuesta.valor_utilidad;
            this.totales.aiu.porcentajeAiu = this.totales.aiu.porcentajeAdministracion + this.totales.aiu.porcentajeImprevistos + this.totales.aiu.porcentajeUtilidad;
            this.totales.aiu.valorAiu = respuesta.valor_aiu;
            this.totales.iva.valor = respuesta.valor_iva;
            this.totales.subTotal1 = respuesta.sub_total_1;
            this.totales.subTotal2 = respuesta.sub_total_2;
            this.totales.total = respuesta.total;
          }
        }
      ]);
    },

    AbrirModalAdicionales() {
      $("#modal-adicionales").modal("show");

      const registro = {
        idCotizacion: this.idCotizacion
      };

      vue_global.ajax_peticion("ListarAdicionalesCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.adicionales = respuesta.adicionales;
          }
        }
      ])
    },

    GuardarAdicionalesSeleccionados() {
      const adicionalesSeleccionados = this.adicionales.filter(adicional => adicional.check).map(adicional => adicional.id);

      const registro = {
        idCotizacion: this.idCotizacion,
        adicionales: adicionalesSeleccionados
      };

      vue_global.ajax_peticion("GuardarAdicionalesSeleccionadosCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            $("#modal-adicionales").modal("hide");
            this.MostrarAdicionalesCotizacion();
            // this.Calcular();
            // this.$emit("calcular-items");
          }
        }
      ])
    },

    MostrarAdicionalesCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion,
        idVersion: this.idVersion
      };

      vue_global.ajax_peticion("MostrarAdicionalesCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.listaAdicionales = respuesta.adicionales;
          }
        }
      ])
    },

    CalcularAdicionalesCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion
      };

      vue_global.ajax_peticion("CalcularAdicionalesCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.MostrarAdicionalesCotizacion();
          }
        }
      ])
    },

    EliminarAdicionalCotizacion(idAdicional) {
      const registro = {
        idAdicional: idAdicional
      };

      vue_global.ajax_peticion("EliminarCotizacionAdicional", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            Swal.fire({
              title: "Éxito",
              text: "Adicional eliminado correctamente.",
              icon: "success",
              timer: 1500
            }).then(() => {
              this.MostrarAdicionalesCotizacion();
            })
          }
        }
      ])
    }

  },
  computed: {},
  props: [
    "idCotizacion",
    "tipoVista", // crear, editar, ver
    "idVersion",
  ],

  watch: {
    viaticos: {
      handler(newVal, oldVal) {
        this.ActualizarAdicionalesCotizacion();
      },
      deep: true
    }
  },
  mounted() {
    // this.Calcular();
    this.ObtenerViaticosCotizacion();
    this.ObtenerConfiguracionCotizacion();
    this.ObtenerTotalesCotizacion();
    this.MostrarAdicionalesCotizacion();
  },
  template: /* vue-html */ `
  <div>
  
    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Totales</h5>
      </div>
      <div class="card-body p-0" style="margin-inline: 0px !important;">
        <div class="list-group-item px-0">
          <div class="d-flex py-2 px-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Base disponible</h6>
              <p class="fs-12 mb-0 text-muted">{{ cantidadItems }} Items</p>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.base) }}</font></font></h6>
            </div>
          </div>

          <div class="d-flex py-2 px-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Descuento</h6>
              <div class="d-flex">
                <span class="fs-12 mb-0 text-muted">{{ formatear_numeros(totales.descuento.porcentaje) }} %</span>
                <!--<span class="fs-12 mb-0 text-muted text-decoration-underline ms-1" 
                  data-bs-toggle="modal" 
                  data-bs-target="#modal-descuento" 
                  style="cursor: pointer" 
                  @click="AbrirModalParametrosCotizacion('descuento')"
                  v-if="tipoVista != 'ver' "
                >
                  Editar
                </span> -->
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.descuento.valor) }} </font></font></h6>
            </div>
          </div>


          <div class="d-flex py-2 px-2 border-bottom bg-light">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Sub total 1</h6>
              <div class="d-flex">
                <span class="fs-12 mb-0 text-muted">Base disponible - descuento</span>
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.subTotal1) }} </font></font></h6>
            </div>
          </div>

          <div class="d-flex py-2 px-2 border-bottom" v-if="totales.iva.aplicaSobre == 'utilidad' ">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Administración</h6>
              <div>
                <span class="fs-12 mb-0 text-muted">{{ formatear_numeros(totales.aiu.porcentajeAdministracion) }} %</span>
                <span 
                  class="fs-12 mb-0 text-muted text-decoration-underline ms-1" 
                  data-bs-toggle="modal" 
                  data-bs-target="#modal-aiu" 
                  style="cursor: pointer" 
                  @click="AbrirModalParametrosCotizacion('administracion')"
                  v-if="tipoVista != 'ver' "
                >
                  Editar
                </span>
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.aiu.valorAdministracion) }} </font></font></h6>
            </div>
          </div>

          <div class="d-flex py-2 px-2 border-bottom" v-if="totales.iva.aplicaSobre == 'utilidad' ">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Imprevistos</h6>
              <div>
                <span class="fs-12 mb-0 text-muted">{{ formatear_numeros(totales.aiu.porcentajeImprevistos) }} %</span>
                <span 
                  class="fs-12 mb-0 text-muted text-decoration-underline ms-1" 
                  data-bs-toggle="modal" 
                  data-bs-target="#modal-aiu" 
                  style="cursor: pointer" 
                  @click="AbrirModalParametrosCotizacion('imprevistos')"
                  v-if="tipoVista != 'ver' "
                >
                  Editar
                </span>
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.aiu.valorImprevistos) }} </font></font></h6>
            </div>
          </div>


          <div class="d-flex py-2 px-2 border-bottom" v-if="totales.iva.aplicaSobre == 'utilidad' ">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Utilidad</h6>
              <div>
                <span class="fs-12 mb-0 text-muted">{{ formatear_numeros(totales.aiu.porcentajeUtilidad) }} %</span>
                <span 
                  class="fs-12 mb-0 text-muted text-decoration-underline ms-1" 
                  data-bs-toggle="modal" 
                  data-bs-target="#modal-aiu" 
                  style="cursor: pointer" 
                  @click="AbrirModalParametrosCotizacion('utilidad')"
                  v-if="tipoVista != 'ver' "
                  >
                  Editar
                </span>
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.aiu.valorUtilidad) }} </font></font></h6>
            </div>
          </div>

          <div class="d-flex py-2 px-2 border-bottom bg-light" v-if="totales.iva.aplicaSobre == 'utilidad' ">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Sub total 2</h6>
              <div class="d-flex">
                <span class="fs-12 mb-0 text-muted">Sub total 1 + AIU</span>
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.subTotal2) }} </font></font></h6>
            </div>
          </div>



          <div class="d-flex py-2 px-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Iva</h6>
              <div>
                <span class="fs-12 mb-0 text-muted">{{ totales.iva.tipo }}</span>
                <!-- <span class="fs-12 mb-0 text-muted text-decoration-underline ms-1" data-bs-toggle="modal" data-bs-target="#modal-iva" style="cursor: pointer">Editar</span> -->
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(totales.iva.valor) }} </font></font></h6>
            </div>
          </div>

          <div class="d-flex py-2 px-2 border-bottom bg-light">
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






    <div class="card" v-if="listaAdicionales.length > 0 || tipoVista != 'ver' ">
      <div class="card-header align-items-center d-flex">
        <h5 class="card-title mb-0 flex-grow-1">Adicionales</h5>
        <div class="flex-shrink-0">
          <button type="button" class="btn btn-soft-primary btn-sm" @click="AbrirModalAdicionales()" v-if="tipoVista != 'ver'">
            <i class="ri-add-line align-middle"></i>&nbsp;Agregar
          </button>
        </div>
      </div>
      <div class="card-body p-0" style="margin-inline: 0px !important;">
        <div class="list-group-item px-0">
          <div class="d-flex py-2 px-2 border-bottom" v-for="adicional in listaAdicionales">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">{{ adicional.descripcion }}</h6>
              <div>
                <span class="fs-12 mb-0 text-muted">$/{{ adicional.unidad_codigo }} {{ formatear_numeros(adicional.precio) }}</span>
                <span 
                  class="fs-12 mb-0 text-muted text-decoration-underline ms-1" 
                  data-bs-toggle="modal" 
                  data-bs-target="#modal-aiu" 
                  style="cursor: pointer" 
                  @click="EliminarAdicionalCotizacion(adicional.id)"
                  v-if="tipoVista != 'ver'"
                >
                  Eliminar
                </span>
              </div>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">$ {{ formatear_numeros(adicional.valor_total) }}</font></font></h6>
            </div>
          </div>

        </div>
      </div>
    </div>







    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Viáticos</h5>
      </div>
      <div class="card-body" style="margin-inline: 0px !important;">
        <div class="list-group-item px-0">
          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Residente tiempo completo</h6>
              <p class="fs-12 mb-0 text-muted">{{ viaticos.residenteTiempoCompleto.codigo }} - {{ viaticos.residenteTiempoCompleto.porcentaje }} %</p>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2">
                <div class="form-check form-switch form-switch-md form-switch-success" dir="ltr">
                    <input type="checkbox" class="form-check-input" id="res_tiempo_completo" v-model="viaticos.residenteTiempoCompleto.estado" :disabled="tipoVista == 'ver' ">
                </div>
              </h6>
            </div>
          </div>

          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Contenedor y baño</h6>
              <p class="fs-12 mb-0 text-muted">{{ viaticos.contenedor.codigo }} - {{ viaticos.contenedor.porcentaje }} %</p>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2">
                <div class="form-check form-switch form-switch-md form-switch-success" dir="ltr">
                    <input type="checkbox" class="form-check-input" id="contenedor" v-model="viaticos.contenedor.estado" :disabled="tipoVista == 'ver' ">
                </div>
              </h6>
            </div>
          </div>


          <div class="d-flex py-2 border-bottom">
            <div class="flex-grow-1 ms-2">
              <h6 class="mb-1">Viaticos personal</h6>
              <p class="fs-12 mb-0 text-muted">{{ viaticos.viaticosPersonal.codigo }} - {{ viaticos.viaticosPersonal.porcentaje }} %</p>
            </div>
            <div class="flex-shrink-0 text-end">
              <h6 class="mb-1 mt-2">
                <div class="form-check form-switch form-switch-md form-switch-success" dir="ltr">
                    <input type="checkbox" class="form-check-input" id="viaticos" v-model="viaticos.viaticosPersonal.estado" :disabled="tipoVista == 'ver' ">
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




    <div id="modal-parametros-cotizacion" class="modal fade" tabindex="-1" aria-labelledby="label-modal-parametros-cotizacion" aria-hidden="true" style="display: none;">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="label-modal-parametros-cotizacion">
              <span>Parametros cotización</span>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">

            <div class="row" v-show="editarParametrosCotizacion.tipo == 'descuento'">
              <div class="col-12">
                <label class="form-label align-items-center" for="txt-descuento">Descuento (%)</label>
                <input type="number" class="form-control" id="txt-descuento" placeholder="Eje: 10" v-model="editarParametrosCotizacion.porcentajeDescuento">
              </div>
            </div>

            <div class="row" v-show="editarParametrosCotizacion.tipo == 'administracion'">
              <div class="col-12">
                <label class="form-label align-items-center" for="txt-administracion">Administración (%)</label>
                <input type="number" class="form-control" id="txt-administracion" placeholder="Eje: 10" v-model="editarParametrosCotizacion.porcentajeAdministracion">
              </div>
            </div>

            <div class="row" v-show="editarParametrosCotizacion.tipo == 'imprevistos'">
              <div class="col-12">
                <label class="form-label align-items-center" for="txt-imprevistos">Imprevistos (%)</label>
                <input type="number" class="form-control" id="txt-imprevistos" placeholder="Eje: 10" v-model="editarParametrosCotizacion.porcentajeImprevistos">
              </div>
            </div>

            <div class="row" v-show="editarParametrosCotizacion.tipo == 'utilidad'">
              <div class="col-12">
                <label class="form-label align-items-center" for="txt-utilidad">Utilidad (%)</label>
                <input type="number" class="form-control" id="txt-utilidad" placeholder="Eje: 10" v-model="editarParametrosCotizacion.porcentajeUtilidad">
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary " @click="GuardarParametrosCotizacion()">Guardar</button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    <div id="modal-adicionales" class="modal fade" tabindex="-1" aria-labelledby="modal-adicionales-label" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-adicionales-label">Adicionales</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
                </div>
                <div class="modal-body px-1">
                  <table class="table align-middle table-borderless table-centered table-nowrap mb-0">
                    <thead class="text-muted table-light">
                      <tr>
                        <th></th>
                        <th scope="col" style="width: 62;">Adicional</th>
                        <th scope="col">Unidad</th>
                        <th scope="col">Precio</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="reg in adicionales">
                        <td>
                          <div class="form-check ps-0 flex-sharink-0">
                            <input type="checkbox" class="form-check-input ms-0" style="width: 1.5em; height: 1.5em;" v-model="reg.check">
                          </div>
                        </td>
                        <td>
                          {{ reg.descripcion }}
                        </td>
                        <td>{{ reg.unidad_codigo }}</td>
                        <td>$ {{ formatear_numeros(reg.precio) }}</td>
                      </tr><!-- end -->
                    </tbody><!-- end tbody -->
                  </table>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="GuardarAdicionalesSeleccionados()">Guardar</button>
                </div>

            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
  
  </div>
  `,
});