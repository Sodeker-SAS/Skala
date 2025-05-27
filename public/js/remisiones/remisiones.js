var vue_remisiones = new Vue({
  el: "#app",
  data: {
    btnMostrar: "",
    estadoActivo: "",
    radicados: [],
    radicadosold: [],
    radicadosFiltrados: [],
    obras: [],
    ordenes_produccion_radicados: [],
    ordenes_produccion_radicadosold: [],
    fechas: "",
    mostrarFiltros: false,
    todos_seleccionados: false,
    registroRadicado: {},
    tipoUser: "",
    isMobile: false,
    modalPc: true,
  },
  methods: {
    esDispositivoMovil() {
      let isMobile =
          /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
              navigator.userAgent
          );
      isMobile = true;
      this.isMobile = isMobile;
      if (this.isMobile) {
          const pageContent = document.querySelector(".page-content");
          if (pageContent) {
              pageContent.style.paddingLeft = "1px";
              pageContent.style.paddingRight = "1px";
              pageContent.style.paddingTop = "80px";
          }
      }
    },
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
    MostrarOrdenesProduccion(codigo_radicado, tipo) {
      let registro = {
        codigo_radicado: codigo_radicado,
      };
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
            if (tipo == 'pc') {
              $("#listado-radicados").css(
                  "display", "none"
              );
              $("#listado-ordenes-produccion-radicados").css(
                  "display", ""
              );
            } else {
              $("#remisiones-movil").css(
                  "display", "none"
              );
              $("#listado-ordenes-produccion-radicados-movil").css(
                  "display", ""
              );
            }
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
    Volver(tipo) {
      this.btnMostrar = "";
      if (tipo == 'pc') {
        $("#listado-radicados").css("display", "");
        $("#listado-ordenes-produccion-radicados").css("display", "none");
      } else {
        $("#remisiones-movil").css("display", "");
        $("#listado-ordenes-produccion-radicados-movil").css("display", "none");
      }
    },
    CerrarModalRemision(){
      // this.ordenes_produccion_radicados = this.ordenes_produccion_radicadosold;
      $('#exampleModalRemision').modal('hide');
    },
    AbrirModalRemision(tipo){
      this.ordenes_produccion_radicadosold = this.ordenes_produccion_radicados.filter((op) => op.seleccionado == true)
      if (tipo == 'pc') {
        this.modalPc = true;
        console.log('Entra PC');
      } else {
        this.modalPc = false;
        console.log('Entra Movil');
      }
      $('#exampleModalRemision').modal('show');
      this.$nextTick(() => {
          this.ordenes_produccion_radicadosold.forEach((item) => {
            const idInput = "#cantidad_estructuras" + item.id;
            $(idInput).val(item.cantidad_estructuras);
          });
      });
    },
    completarConCeros(numero) {
      if (!numero) {
          return "000";
      } else {
          return numero.toString().padStart(3, "0");
      }
    },
    EditarRemision(op) {
      op.editar = true;
      $('#cantidad_estructuras' + op.id).val(op.cantidad_estructuras);
    },
    GuardarLineRemision(op){
      let cantidad_estructura = $('#cantidad_estructuras' + op.id).val();
      op.cantidad_estructuras = cantidad_estructura;
      op.editar = false;
    },
    FormatoNumeroMiles(id){
        document.querySelectorAll('#cantidad_estructuras' + id).forEach(input => {
            if (input.cleave) {
                input.cleave.destroy();
            }
        });
        vue_global.numeralFormatting('#cantidad_estructuras' + id);
    },
    getClasRadicado() {
      // let estado = this.ordenes_produccion_radicados.every(
      //     (item) => item.estado_troquelado == 2 || item.actividad == 0
      // );
      // if (estado) {
      //     return "accordion-success";
      // }

      return "accordion-warning";
    },
    ListarDatosFiltro() {
      vue_global.ajax_peticion(
          "ListarOrdenesProduccionRadicadosFiltro", null,
          [
              (respuesta) => {
                  this.obras = respuesta.obras;
              },
          ]
      );
    },
    FiltrarRadicados() {
      let consecutivo_radicado = $("#txt_cod_rad_filtro").val()?.toLowerCase() || "";
      let consecutivo = $("#sel_obra").val();
      if ((consecutivo && consecutivo != "todos") || consecutivo_radicado != "") {
        this.radicados = this.radicadosold.filter((item) => {
          let cumpleIdRadicado = consecutivo && consecutivo != "todos"
            ? item.codigo_radicado == consecutivo
            : true;
    
          let cumpleConsecutivo = consecutivo_radicado != ""
            ? item.codigo_radicado?.toLowerCase().includes(consecutivo_radicado)
            : true;
          return cumpleIdRadicado && cumpleConsecutivo;
        });
      } else {
        this.radicados = this.radicadosold;
      }
    },
    FiltrarRadicadosPc() {
      let consecutivo_radicado = $("#txt_cod_rad_filtro_pc").val()?.toLowerCase() || "";
      let consecutivo = $("#sel_obra_pc").val();
      if ((consecutivo && consecutivo != "todos") || consecutivo_radicado != "") {
        this.radicados = this.radicadosold.filter((item) => {
          let cumpleIdRadicado = consecutivo && consecutivo != "todos"
            ? item.codigo_radicado == consecutivo
            : true;
    
          let cumpleConsecutivo = consecutivo_radicado != ""
            ? item.codigo_radicado?.toLowerCase().includes(consecutivo_radicado)
            : true;
          return cumpleIdRadicado && cumpleConsecutivo;
        });
      } else {
        this.radicados = this.radicadosold;
      }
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
    this.ListarDatosFiltro();
    this.esDispositivoMovil();
    this.$nextTick(() => {
      $(".select2Filtro").select2({
          // dropdownParent: $(
          //     "#filtros"
          // ),
      });
    });
    },
  });