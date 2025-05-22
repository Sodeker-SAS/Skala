var vue_remisiones = new Vue({
  el: "#app",
  data: {
    btnMostrar: "",
    estadoActivo: "",
    radicados: [],
    radicadosold: [],
    obras: [],
    ordenes_produccion_radicados: [],
    fechas: "",
    mostrarFiltros: false,
    todos_seleccionados: false,
    countSeleccionados: 0,
    registroRadicado: {

    },
    tipoUser: "",
  },
  methods: {
    ListarRadicados(){
        vue_global.ajax_peticion("ListarLugares", null, [    //url, parametros(id), respuesta
            (respuesta)=>{
                this.radicados = respuesta.radicados;
                this.radicadosold = respuesta.radicadosold;
            }
        ])
    },
    ListarControlTroquelado() {
      this.radicados = [];
      this.radicadosold = [];
      vue_global.ajax_peticion("ListarControlTroquelado", null, [
          (respuesta) => {
              this.radicados = respuesta.control_troquelado;
              this.radicadosold = respuesta.control_troquelado;
              // this.operariosTroquelado = respuesta.operariosTroquelado;
          },
      ]);
    },
    CambiarNav(nav) {
      this.estadoActivo = nav;
      switch (nav) {
          case "borrador":
              // this.control_troquelado = this.control_troqueladoold.filter(
              //     (item) => item.estado == 2
              // );
              break;
          case "creado":
              this.radicados = this.radicadosold.filter(
                  (item) => item.estado == 1
              );
              break;
          case "finalizado":
              this.radicados = this.radicadosold.filter(
                  (item) => item.estado == 3
              );
              break;
          case "todos":
              this.radicados = this.radicadosold;
              break;
      }
    },
    MostrarFiltros() {
      this.mostrarFiltros = !this.mostrarFiltros;
    },
    convertirFechaMostrar(fecha) {
      return vue_global.convertirFechaMostrar(fecha);
    },
    MostrarOrdenesProduccion(consecutivo_radicado) {
      let registro = {
        consecutivo_radicado: consecutivo_radicado,
      };
      //buscar en this.control_troquelado y llenar this.registro con un find o filter
      this.registroRadicado = this.radicados.find(
          (radicado) => radicado.consecutivo_radicado == consecutivo_radicado
      );
      this.ordenes_produccion_radicados = [];
      vue_global.ajax_peticion("ListarOrdenesProduccionRadicados", registro, [
        (respuesta) => {
          this.tipoUser = respuesta.tipoUser
          this.todos_seleccionados = false;
          this.btnMostrar = "Ver";
          this.ordenes_produccion_radicados = respuesta.ordenes_produccion_radicados;
          this.$nextTick(() => {
            $("#listado-radicados").css(
                "display", "none"
            );
            $("#listado-ordenes-produccion-radicados").css(
                "display", ""
            );
            // $(".select2Troquelado").select2({
            //     dropdownParent: $(
            //         "#listado-control-troquelado-lines"
            //     ),
            // });
          });
        }
      ]);
    },
    SeleccionarTodos() {
      this.$nextTick(() => {
          for (const item of this.ordenes_produccion_radicados) {
              item.seleccionado =
                  item.estado_corte == 2 &&
                  item.estado_troquelado != 2 &&
                  item.actividad != 0
                      ? this.todos_seleccionados
                      : false;
          }
      });
    },
    SeleccionarOrden() {
      // Filtrar solo los que tienen estado_corte igual a 2
      const ordenesFiltradas = this.ordenes_produccion_radicados.filter(
          (item) => item.estado_corte == 2 && item.estado_troquelado != 2
      );
      // Verificar si todos los filtrados están seleccionados
      const todosSeleccionados =
          ordenesFiltradas.length > 0 &&
          ordenesFiltradas.every((item) => item.seleccionado);
      this.todos_seleccionados = todosSeleccionados;
    },
    Volver() {
      this.btnMostrar = "";
      $("#listado-radicados").css("display", "");
      $("#listado-ordenes-produccion-radicados").css("display", "none");
    },
  },
  mounted() {
    this.CambiarNav('todos');
    this.ListarControlTroquelado();
    },
  });