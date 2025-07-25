Vue.component("comp-cotizacion-item-composicion", {
    name: "comp-cotizacion-item-composicion",
    data: function () {
        return {
            detalles: [],
            total: 0,

            hayVentaneriaActiva: false, // Variable para controlar si hay ventanería activa
            registroArticuloVentaneria: {
                cantidad: 0,
                largo: 0,
                alto: 0,
                areaTotal: 0,
            },

            // Registro para el artículo de vidrio
            registroArticuloVidrio: {
                areaTotal: 0,
            },

            totales: {
                totalM2: 0,
                valorTotal: 0,
            },
        };
    },

    methods: {
        ObtenerLinesComposicionItemCotizacion() {
            const registro = {
                idComposicion: this.composicion.id,
            };

            vue_global.ajax_peticion(
                "ObtenerLinesComposicionItemCotizacion",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.status == "success") {
                            this.detalles = respuesta.lines_composicion;

                            if (this.detalles.length == 0) {
                                this.CrearComposicionLineCotizacion();
                            } else {
                                this.CalcularTotalesComposicion();
                                // this.BuscarArticuloVentaneria();
                                // this.BuscarArticulosVidrio();
                            }
                        }
                    },
                ]
            );
        },

        CrearComposicionLineCotizacion() {
            const registro = {
                idComposicion: this.composicion.id,
            };

            vue_global.ajax_peticion(
                "CrearComposicionLineCotizacion",
                registro,
                [
                    (respuesta) => {
                        this.detalles.push(respuesta.line_composicion);
                    },
                ]
            );
        },

        SumarTotal(valor) {
            this.total += valor;
        },

        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },

        BuscarArticuloVentaneria() {
            let cont = 0;
            this.$refs.cotizacionItemComposicionLine.forEach((line) => {
                if (line.registro.tipoArticulo == "ventaneria") {
                    this.hayVentaneriaActiva = true;
                    cont++;
                    this.registroArticuloVentaneria.cantidad =
                        line.registro.cantidad;
                    this.registroArticuloVentaneria.largo = line.registro.largo;
                    this.registroArticuloVentaneria.alto = line.registro.alto;
                    this.registroArticuloVentaneria.areaTotal = Number(
                        line.registro.total
                    ).toFixed(3);
                }
            });

            if (cont == 0) {
                this.hayVentaneriaActiva = false;
                this.registroArticuloVentaneria.cantidad = 0;
                this.registroArticuloVentaneria.largo = 0;
                this.registroArticuloVentaneria.alto = 0;
            }

            this.BuscarArticulosVidrio();
        },

        BuscarArticulosVidrio() {
            let areaVidrio = 0;

            this.$refs.cotizacionItemComposicionLine.forEach((line) => {
                if (line.registro.tipoArticulo == "vidrio") {
                    const area = line.registro.total;
                    areaVidrio += area;
                }
            });

            this.registroArticuloVidrio.areaTotal = areaVidrio;
        },

        CalcularTotalesComposicion() {
            const registro = {
                idComposicion: this.composicion.id,
            };

            vue_global.ajax_peticion("CalcularTotalesComposicion", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        this.totales.totalM2 = respuesta.total_m2;
                        this.totales.valorTotal = respuesta.valor_total;
                    }
                },
            ]);
        },

        EliminarComposicionLine(idLine) {
            const registro = {
                idLine: idLine,
            };

            Swal.fire({
                title: "¿Estás seguro?",
                text: "¿Deseas eliminar esta línea de composición?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#0ab39c",
                cancelButtonColor: "#f06548",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    vue_global.ajax_peticion(
                        "EliminarComposicionLine",
                        registro,
                        [
                            (respuesta) => {
                                if (respuesta.status == "success") {
                                    Swal.fire({
                                        title: "¡Eliminado!",
                                        text: "La línea de composición ha sido eliminada.",
                                        icon: "success",
                                        confirmButtonColor: "#0ab39c",
                                        timer: 1500,
                                    });
                                    this.detalles = this.detalles.filter(
                                        (item) => item.id != idLine
                                    );
                                    this.CalcularTotalesComposicion();
                                    this.BuscarArticuloVentaneria();
                                }
                            },
                        ]
                    );
                }
            });
        },

        EliminarComposicion() {
            this.$emit("eliminar-composicion", this.composicion.id);
        },
    },

    computed: {},

    watch: {
        totales: {
            deep: true,
            handler() {
                this.$emit("calcular-totales-item");
            },
        },
    },

    props: ["composicion", "idCotizacion", "tipoVista"],

    mounted() {
        this.ObtenerLinesComposicionItemCotizacion();

        this.$nextTick(() => {
            // 1) Selecciona todas las tablas
            const tablas = Array.from(
                document.querySelectorAll(".tables-composiciones table")
            );
            if (!tablas.length) return;

            // 2) Calcula el ancho máximo
            const maxAncho = tablas.reduce((max, tabla) => {
                return Math.max(max, tabla.offsetWidth);
            }, 0);

            // 3) Aplica ese ancho como min-width a todas
            tablas.forEach((tabla) => {
                tabla.style.minWidth = maxAncho + "px";
            });
        });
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
          <th class="py-0" v-if="tipoVista != 'ver' ">
            <div class="hstack gap-3 fs-15">
              <a href="javascript:void(0);" class="link-primary">
                <i class="ri-settings-4-line"></i>
              </a>
              <a href="javascript:void(0);" class="link-primary" @click="EliminarComposicion()">
                <i class="ri-delete-bin-5-line text-danger"></i>
              </a>
            </div>
          </th>
        </tr>
      </thead>
      <tbody>

        <comp-cotizacion-item-composicion-line
          v-for="(item, index) in detalles"
          ref="cotizacionItemComposicionLine"
          :key="'item-composicion-line-' + item.id"
          :id-cotizacion="idCotizacion"
          :id-cotizacion-item="composicion.id_cotizacion_item"
          :detalle="item"
          :hay-ventaneria-activa="hayVentaneriaActiva"
          :registro-articulo-ventaneria="registroArticuloVentaneria"
          :registro-articulo-vidrio="registroArticuloVidrio"
          :tipo-vista="tipoVista"
          @sumar-total="SumarTotal"
          @buscar-articulo-ventaneria="BuscarArticuloVentaneria"
          @buscar-articulos-vidrio="BuscarArticulosVidrio"
          @calcular-totales-composicion="CalcularTotalesComposicion"
          @eliminar-composicion-line="EliminarComposicionLine"
        >
        </comp-cotizacion-item-composicion-line>

      </tbody>
      <tfoot style="background-color: #f1f1f173;">
        <tr>
          <td colspan="5" class="py-1">
            <h6 class="m-0 text-muted fs-12" style="cursor: pointer;" @click="CrearComposicionLineCotizacion()" v-if="tipoVista != 'ver' ">
              <i class="ri ri-add-line fs-13 align-middle"></i>Nuevo detalle
            </h6>
          </td>
          <td class="py-1">
            {{ formatear_numeros(totales.totalM2) }}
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
              {{ formatear_numeros(totales.valorTotal) }}
            </span>
          </td>
          <td colspan="3" class="py-1"></td>
        </tr>
      </tfoot>
    </table>
  `,
});
