var vue_remisiones = new Vue({
  el: "#app",
  data: {
    btnMostrar: "",
    estadoActivo: "",
    radicados: [],
    radicadosold: [],
    obras: [],
    ordenes_produccion_radicados: [],
    ordenes_produccion_radicadosold: [],
    fechas: "",
    mostrarFiltros: false,
    todos_seleccionados: false,
    registroRadicado: {

    },
    tipoUser: "",
  },
  methods: {
    ListarRadicados(){
      this.radicados = [];
      this.radicadosold = [];
      this.ordenes_produccion_radicados = [];
        vue_global.ajax_peticion("ListarRadicadosRemisiones", null, [    //url, parametros(id), respuesta
            (respuesta)=>{
                this.tipoUser = respuesta.tipoUser;
                this.radicados = respuesta.radicados;
                this.radicadosold = respuesta.radicados;
                // this.ordenes_produccion_radicados = respuesta.ordenes_produccion_radicados;
            }
        ])
    },
    CambiarNav(nav) {
      this.estadoActivo = nav;
      switch (nav) {
          case "borrador":
              // this.control_troquelado = this.control_troqueladoold.filter(
              //     (item) => item.estado == 2
              // );
              break;
          case "enPlanta":
              this.radicados = this.radicadosold.filter(
                (item) => item.estado == 1
              );
              break;
          case "despachado":
              this.radicados = this.radicadosold.filter(
                  (item) => item.estado == 2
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
    MostrarOrdenesProduccion(codigo_radicado) {
      let registro = {
        codigo_radicado: codigo_radicado,
      };
      //buscar en this.control_troquelado y llenar this.registro con un find o filter
      this.registroRadicado = this.radicados.find(
          (radicado) => radicado.codigo_radicado == codigo_radicado
      );
      this.ordenes_produccion_radicados = [];
      vue_global.ajax_peticion("ListarOrdenesProduccionRadicados", registro, [
        (respuesta) => {
          this.todos_seleccionados = false;
          this.btnMostrar = "Ver";
          this.ordenes_produccion_radicados = respuesta.ordenes_produccion_radicados;
          this.ordenes_produccion_radicadosold = respuesta.ordenes_produccion_radicados;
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
                  item.actividad != 0
                      ? this.todos_seleccionados
                      : false;
          }
      });
    },
    SeleccionarOrden() {
      // Filtrar solo los que tienen estado_corte igual a 2
      // const ordenesFiltradas = this.ordenes_produccion_radicados.filter(
      //     (item) => item.estado_corte == 2 && item.estado_troquelado != 2
      // );
      // Verificar si todos los filtrados están seleccionados
      const todosSeleccionados =
        this.ordenes_produccion_radicados.length > 0 &&
        this.ordenes_produccion_radicados.every((item) => item.seleccionado);
      this.todos_seleccionados = todosSeleccionados;
    },
    Volver() {
      this.btnMostrar = "";
      $("#listado-radicados").css("display", "");
      $("#listado-ordenes-produccion-radicados").css("display", "none");
    },
    CerrarModalDespacho(){
      // this.ordenes_produccion_radicados = this.ordenes_produccion_radicadosold;
      $('#exampleModalDespacho').modal('hide');
    },
    AbrirModalDespachos(){
      this.ordenes_produccion_radicadosold = this.ordenes_produccion_radicados.filter((op) => op.seleccionado == true)
      .map(op => ({
        ...op,
        editar: false
      }));
      $('#exampleModalDespacho').modal('show');
    },
    completarConCeros(numero) {
      if (!numero) {
          return "000";
      } else {
          return numero.toString().padStart(3, "0");
      }
    },
    EditarRemision(id) {
      const remision = this.ordenes_produccion_radicadosold.find(op => op.id == id);
      remision.editar = true;
      console.log('Remisión: ', remision);
      // Habilitar campos para edición
      $('#cantidad_estructuras').val(remision.cantidad_estructuras);
      $('#observacion').val(remision.observacion);
      // $('#peso_bruto-' + id).prop("disabled", false);
      // $('#ley-' + id).prop("disabled", false);
      // $('#puros-' + id).prop("disabled", true); // Puros sigue deshabilitado porque se calcula automáticamente
    },
    GuardarLineRemision(id){
      const remision = this.ordenes_produccion_radicadosold.find(op => op.id == id);
      let cantidad_estructura = $('#cantidad_estructuras').val();
      let observacion = $('#observacion').val();
      remision.cantidad_estructuras = cantidad_estructura;
      remision.observacion = observacion;
      remision.editar = false;
    },
  },
  computed: {
    countSeleccionados() {
      if (this.ordenes_produccion_radicados && this.ordenes_produccion_radicados.length > 0) {
        
        return this.ordenes_produccion_radicados.filter(
            (item) => item.seleccionado
        ).length;
      }else{
        return 0;
      }
    }
  },
  mounted() {
    this.CambiarNav('todos');
    this.ListarRadicados();
    },
  });