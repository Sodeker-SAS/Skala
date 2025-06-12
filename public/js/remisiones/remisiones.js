var vue_remisiones = new Vue({
  el: "#app",
  data: {
    // btnMostrar: "",
    estadoActivo: "",
    estadoActivoRemision: "",
    radicados: [],
    radicadosold: [],
    radicadosFiltrados: [],
    obras: [],
    ordenes_produccion_radicados: [],
    ordenes_produccion_radicadosold: [],
    remisiones: [],
    remisionesold: [],
    transportadoras: [],
    conductores: [],
    vehiculos: [],
    contratos: [],
    remisionesLines: [],
    fechas: "",
    mostrarFiltros: false,
    todos_seleccionados: false,
    registroRadicado: {},
    tipoUser: "",
    isMobile: false,
    modalPc: true,
    moduloActivo: "radicados",
    mostrarListadoOrdenes: false,
    mostrarRemisionesLines: false,
    mostrarFormulario: false,
    registroFormulario: {},
    id_remision: 0,
    codigo_remision: 0,
    botonMostrar: '',

    esModoEdicion: 0,
  },
  methods: {
    esDispositivoMovil() {
      let isMobile =
          /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
              navigator.userAgent
          );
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
    ListarRemisiones(){
      this.remisiones = [];
      this.remisionesold = [];
        vue_global.ajax_peticion("ListarRemisiones", null, [    //url, parametros(id), respuesta
            (respuesta)=>{
                this.remisiones = respuesta.remisiones;
                this.remisionesold = respuesta.remisiones;
            }
        ])
    },
    ListarRemisionesLines(id_remision){
      let registro = {
        "id_remision": id_remision,
      }
      this.remisionesLines = [];
        vue_global.ajax_peticion("ListarRemisionesLines", registro, [    //url, parametros(id), respuesta
            (respuesta)=>{
                this.remisionesLines = respuesta.remisiones_lines;
            }
        ])
    },
    ListarTransportadoras(){
      this.transportadoras = [];
        vue_global.ajax_peticion("ListarTransportadoras", null, [    //url, parametros(id), respuesta
            (respuesta)=>{
                this.transportadoras = respuesta.transportadoras;
            }
        ])
    },
    ListarConductores(){
      this.conductores = [];
        vue_global.ajax_peticion("ListarConductores", null, [    //url, parametros(id), respuesta
            (respuesta)=>{
                this.conductores = respuesta.conductores;
            }
        ])
    },
    ListarVehiculos(){
      this.vehiculos = [];
        vue_global.ajax_peticion("ListarVehiculos", null, [    //url, parametros(id), respuesta
            (respuesta)=>{
                this.vehiculos = respuesta.listavehiculos;
            }
        ])
    },
    ListarContratos(){
      this.vehiculos = [];
        vue_global.ajax_peticion("ListarContratosRemisiones", null, [    //url, parametros(id), respuesta
            (respuesta)=>{
                this.contratos = respuesta.contratos;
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
    CambiarNavRemision(nav) {
      this.estadoActivoRemision = nav;
      switch (nav) {
          case "borrador":
              this.remisiones = this.remisionesold.filter(
                (item) => item.estado == 1
              );
              break;
          case "despachado":
              this.remisiones = this.remisionesold.filter(
                  (item) => item.estado == 2
              );
              break;
          case "todos":
              this.remisiones = this.remisionesold;
              break;
      }
    },
    CambiarModulo(modulo) {
      this.moduloActivo = modulo;
      switch (modulo) {
          case "radicados":
            this.CambiarNav('todos');
            $("#radicados-pc").css("display", "");
              break;
          case "remisiones":
            this.CambiarNavRemision('todos');
            $("#remisiones-pc").css("display", "");
              break;
          case "":
              // this.radicados = this.radicadosold;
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
          this.botonMostrar = "Ver";
          this.ordenes_produccion_radicados = respuesta.ordenes_produccion_radicados;
          this.ordenes_produccion_radicadosold = respuesta.ordenes_produccion_radicados;
          console.log('OPR', this.ordenes_produccion_radicadosold);
          this.$nextTick(() => {
            if (tipo == 'pc') {
              $("#radicados-pc").css(
                  "display", "none"
              );
              $("#filtro-modulo-pc").css(
                "display", "none"
              );
              // $("#listado-ordenes-produccion-radicados").css(
              //     "display", ""
              // );
              this.mostrarListadoOrdenes = true;
            } else {
              $("#radicados-movil").css(
                  "display", "none"
              );
              $("#filtro-modulo-movil").css(
                  "display", "none"
              );
              // $("#listado-ordenes-produccion-radicados-movil").css(
              //     "display", ""
              // );
              this.mostrarListadoOrdenes = true;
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
      this.botonMostrar = "";
      if (tipo == 'pc') {
        $("#radicados-pc").css("display", "");
        $("#filtro-modulo-pc").css("display", "");
        // $("#listado-ordenes-produccion-radicados").css("display", "none");
        this.mostrarListadoOrdenes = false;
      }
      if (tipo == 'pcRemisiones') {
        $("#filtro-modulo-pc").css("display", "");
        this.mostrarListadoOrdenes = false;
      }
      if (tipo == 'pcFormulario') {
        $("#filtro-modulo-pc").css("display", "");
        $("#remisiones-pc").css("display", "");
        this.mostrarListadoOrdenes = false;
        this.mostrarFormulario = false;
      }
      if(tipo == 'movil') {
        $("#radicados-movil").css("display", "");
        $("#filtro-modulo-movil").css("display", "");
        // $("#listado-ordenes-produccion-radicados-movil").css("display", "none");
        this.mostrarListadoOrdenes = false;
      }
      if (tipo == 'movilRemisiones') {
        $("#filtro-modulo-movil").css("display", "");
        this.mostrarListadoOrdenes = false;
      }
      if (tipo == 'movilFormulario') {
        $("#filtro-modulo-movil").css("display", "");
        $("#remisiones-movil").css("display", "");
        this.mostrarListadoOrdenes = false;
        this.mostrarFormulario = false;
      }
    },
    CerrarModalRemision(){
      // this.ordenes_produccion_radicados = this.ordenes_produccion_radicadosold;
      $('#exampleModalRemision').modal('hide');
    },
    AbrirModalRemision(tipo){
      // this.ordenes_produccion_radicadosold = this.ordenes_produccion_radicados.filter((op) => op.seleccionado == true);
      this.ordenes_produccion_radicadosold = this.ordenes_produccion_radicados.filter(
        (op) => op.seleccionado === true && op.pendiente !== 0
      );      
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
          // $(idInput).val(item.cantidad_estructuras);
          $(idInput).val(item.pendiente);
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
    FormatoNumeroMiles(item){
      document.querySelectorAll('#cantidad_estructuras' + item.id).forEach(input => {
        if (input.cleave) {
            input.cleave.destroy();
        }
        let valorSeleccionado = $(input).val();
        // console.log('Pendiente', item.pendiente, valorSeleccionado);
        if (item.pendiente < valorSeleccionado) {
          Swal.fire({
            title: "¡Alerta!",
            text: "El valor despachado no puede ser mayor al pendiente",
            icon: 'warning',
          });
          $(input).val("");
        }
      });
      vue_global.numeralFormatting('#cantidad_estructuras' + item.id);
    },
    FormatoNumeroMilesFormulario(){
      vue_global.numeralFormatting('#valorRemision');
    },
    FormatearNumeroParaMostrar(numero) {
      if (numero === null || numero === undefined || numero === "" || isNaN(numero)) {
        return "";
      }
      const partes = numero.toString().split(".");
      let parteEntera = partes[0];
      let parteDecimal = partes[1];
      parteEntera = parteEntera.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
      if (parteDecimal && parseInt(parteDecimal) !== 0) {
        return `${parteEntera},${parteDecimal}`;
      } else {
        return parteEntera;
      }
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
    FiltrarRemisionesPc() {
      let textoFiltro = $("#txt_cod_rem_filtro").val()?.toLowerCase() || "";
      let seleccionObra = $("#sel_obra_remision").val();
    
      if ((seleccionObra && seleccionObra != "todos") || textoFiltro != "") {
        this.remisiones = this.remisionesold.filter((item) => {
          // Verifica si el item coincide con la obra seleccionada
          let cumpleObra = seleccionObra && seleccionObra != "todos"
            ? item.nombre_obra == seleccionObra
            : true;
          // Verifica si el código de remisión contiene el texto buscado
          let cumpleBusquedaTexto = textoFiltro != ""
            ? item.codigo?.toString().toLowerCase().includes(textoFiltro)
            : true;
    
          return cumpleObra && cumpleBusquedaTexto;
        });
      } else {
        this.remisiones = this.remisionesold;
      }
    },       
    formatDate(dateString) {
      // Validar si es null, vacío, tiene un formato incorrecto o es "0000-00-00"
      if (
          !dateString ||
          typeof dateString != "string" ||
          !/^\d{4}-\d{2}-\d{2}$/.test(dateString) ||
          dateString == "0000-00-00"
      ) {
          return ""; // Retorna vacío
      }
      const months = [
          "Ene",
          "Feb",
          "Mar",
          "Abr",
          "May",
          "Jun",
          "Jul",
          "Ago",
          "Sept",
          "Oct",
          "Nov",
          "Dic",
      ];
      const [year, month, day] = dateString.split("-");
      return `${day} ${months[parseInt(month, 10) - 1]} ${year}`;
    },
    formatFechaDB(dateString) {
      if (
        !dateString ||
        typeof dateString !== "string" ||
        !/^\d{2} [A-Za-z]{3,4} \d{4}$/.test(dateString)
      ) {
        return ""; // Fecha inválida
      }
    
      const months = {
        Ene: "01",
        Feb: "02",
        Mar: "03",
        Abr: "04",
        May: "05",
        Jun: "06",
        Jul: "07",
        Ago: "08",
        Sept: "09",
        Oct: "10",
        Nov: "11",
        Dic: "12",
      };
    
      const [day, monthAbbr, year] = dateString.split(" ");
      const month = months[monthAbbr];
    
      if (!month) return ""; // Abreviatura de mes inválida
    
      return `${year}-${month}-${day.padStart(2, "0")}`;
    },
    formatearNumeroDB(numeroString) {
      if (!numeroString || typeof numeroString !== "string") return "";
      return numeroString.replace(/\./g, "").replace(",", ".");
    },    
    GuardarRemision(){
      if (this.ordenes_produccion_radicadosold.length == 0){
        Swal.fire({
          title: "¡Alerta!",
          text: "Por favor, seleccione una Orden Producción con cantidad pendiente por remisión",
          icon: 'warning',
        });
        return false;
      }
      for (const item of this.ordenes_produccion_radicadosold) {
        let cantidad = $('#cantidad_estructuras'+item.id).val();
        if (cantidad == "") { //Limite Pendiente
          Swal.fire({
            title: "¡Alerta!",
            text: "Por favor, digite cantidad",
            icon: 'warning',
          });
          return false;
        }
        item.cantidad = parseFloat(cantidad);
      }
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: "btn btn-success",
            cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons
        .fire({
            title: "!Alerta!",
            text: "¿Está seguro que desea crear una remisión?",
            icon: "warning",
            showCancelButton: true,
            showCloseButton: true,
            confirmButtonText: "Sí, crear",
            cancelButtonText: "No, cancelar",
            reverseButtons: true,
        })
      .then((result) => {
          if (result.isConfirmed) {
              // if (this.registroLugar.nombre == "") {
              //     Swal.fire({
              //         icon: "warning",
              //         title: "¡Alerta!",
              //         text: "Por favor, Ingrese Nombre"
              //     });
              //     return false;
              // }
              let fechaActual = this.ObtenerFechaActual();
              let registro = {
                "codigo": null,
                "fecha": fechaActual,
                "direccion": this.registroRadicado.direccion_obra,
                "estado": 1,
                "id_contrato": this.registroRadicado.idContrato,
                "ciudad": this.registroRadicado.municipio_obra,
                "remisiones_lines": this.ordenes_produccion_radicadosold,
              }
              vue_global.ajax_peticion('GuardarRemision', registro, [
                (respuesta)=>{
                    Swal.fire({
                        icon: respuesta.tipo,
                        title: respuesta.titulo,
                        text: respuesta.mensaje,
                        timer: 1000
                    });
                    if (respuesta.tipo == "success") {
                      // this.ListarRadicados();
                      this.ListarRemisiones();
                      $("#exampleModalRemision").modal("hide"); //Cerrar modal
                      if (this.isMobile == false) {
                        this.MostrarRemision(respuesta.id_remision, 'editar');
                        // Podemos utilizar la función de Volver
                        $("#filtro-modulo-pc").css("display", 'none');
                        $("#remisiones-pc").css("display", 'none');
                        this.moduloActivo = 'remisiones';
                        this.mostrarListadoOrdenes = false;
                        this.mostrarFormulario = true;
                        $(".select2Filtro").select2({});
                      } else {
                        this.MostrarRemision(respuesta.id_remision, 'editar');
                        // Podemos utilizar la función de Volver
                        $("#filtro-modulo-movil").css("display", 'none');
                        $("#remisiones-movil").css("display", 'none');
                        this.moduloActivo = 'remisiones';
                        this.mostrarListadoOrdenes = false;
                        this.mostrarFormulario = true;
                        $(".select2Filtro").select2({});
                      }
                    }
                }
              ]);
          }
      });
    },
    ObtenerFechaActual(){
      return vue_global.fechaColombia();
    },
    MostrarRemision(id, tipo) {
      this.mostrarFormulario = false;
      this.id_remision = id;
      let registro = {
          id: id
      }
      vue_global.ajax_peticion('MostrarRemision', registro, [
        (respuesta) => {
          this.registroFormulario.codigo = respuesta.remision.codigo || "";
          this.registroFormulario.fecha = respuesta.remision.fecha || "";
          this.registroFormulario.direccion = respuesta.remision.direccion || "";
          this.registroFormulario.ciudad = respuesta.remision.ciudad || "";
          this.registroFormulario.sello_seguridad = respuesta.remision.sello_seguridad || "";
          this.registroFormulario.valor = respuesta.remision.valor || "";
          // $('#valorRemision').val(this.FormatoNumeroMilesFormulario(respuesta.remision.valor));
          $('#valorRemision').val(this.FormatearNumeroParaMostrar(respuesta.remision.valor));
          this.registroFormulario.observaciones = respuesta.remision.observaciones || "";

          this.registroFormulario.placa = respuesta.remision.placa || "";       
          this.registroFormulario.nombre_conductor = respuesta.remision.nombre_conductor || "";       
          this.registroFormulario.apellido_conductor = respuesta.remision.apellido_conductor || "";
          this.registroFormulario.transportadora = respuesta.remision.transportadora || "";
          this.registroFormulario.consecutivo = respuesta.remision.consecutivo || "";
          this.registroFormulario.nombre_cliente = respuesta.remision.nombre_cliente || "";
          // this.registroFormulario.conductor = respuesta.remision.nombre_conductor;
          $('#sel_transportadora').val(respuesta.remision.id_transportadora ?? 0).trigger('change');
          $('#sel_conductor').val(respuesta.remision.id_conductor ?? 0).trigger('change');
          $('#sel_vehiculo').val(respuesta.remision.id_placa ?? 0).trigger('change');
          $('#sel_contrato').val(respuesta.remision.id_contrato ?? 0).trigger('change');
          this.codigo_remision = respuesta.remision.codigo ?? 'SIN DEFINIR';
          if (tipo == "ver") {
            this.ListarRemisionesLines(id);
            this.botonMostrar = "ver";
            this.esModoEdicion = 1;
            $(".accionRemision").prop("disabled", true);
            if (this.isMobile == false) {
              $("#filtro-modulo-pc").css("display", 'none');
              $("#remisiones-pc").css("display", 'none');
            }
            if (this.isMobile == true) {
              $("#filtro-modulo-movil").css("display", 'none');
              $("#remisiones-movil").css("display", 'none');
            }
            this.mostrarListadoOrdenes = false;
            this.mostrarFormulario = true;
          } else {
            this.ListarRemisionesLines(id);
            this.botonMostrar = "editar";
            this.esModoEdicion = 0;
            $(".accionRemision").prop("disabled", false);
            if (this.isMobile == false) {
              $("#filtro-modulo-pc").css("display", 'none');
              $("#remisiones-pc").css("display", 'none');
            }
            if (this.isMobile == true) {
              $("#filtro-modulo-movil").css("display", 'none');
              $("#remisiones-movil").css("display", 'none');
            }
            this.mostrarListadoOrdenes = false;
            this.mostrarFormulario = true;
            // this.moduloActivo = 'remisiones';
          }
        }
      ])
    },
    ActualizarRemision(){
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: "btn btn-success",
            cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons
        .fire({
          title: "!Alerta!",
          text: "¿Está seguro que desea actualizar esta remisión?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, actualizar",
          cancelButtonText: "No, cancelar",
          reverseButtons: true,
      })
      .then((result) => {
          if (result.isConfirmed) {
            let id_contrato =$('#sel_contrato').val();
            let id_transportadora =$('#sel_transportadora').val();
            let id_conductor =$('#sel_conductor').val();
            let id_vehiculo =$('#sel_vehiculo').val();
            let valor = $('#valorRemision').val();
            if (this.registroFormulario.codigo == "") {
              Swal.fire({
                  icon: "warning",
                  title: "Alerta",
                  text: "Por favor, Ingrese Código"
              });
              return false;
            }
            if (id_contrato == 0) {
              Swal.fire({
                  icon: "warning",
                  title: "Alerta",
                  text: "Por favor, Seleccione Contrato"
              });
              return false;
            }
            if (this.registroFormulario.direccion == "") {
              Swal.fire({
                  icon: "warning",
                  title: "Alerta",
                  text: "Por favor, Ingrese Dirección"
              });
              return false;
            }
            if (this.registroFormulario.ciudad == "") {
              Swal.fire({
                  icon: "warning",
                  title: "Alerta",
                  text: "Por favor, Ingrese Ciudad"
              });
              return false;
            }
            if (this.registroFormulario.fecha == "") {
              Swal.fire({
                  icon: "warning",
                  title: "Alerta",
                  text: "Por favor, Ingrese Fecha"
              });
              return false;
            }
            if (id_transportadora == 0) {
              Swal.fire({
                  icon: "warning",
                  title: "Alerta",
                  text: "Por favor, Seleccione Transportdora"
              });
              return false;
            }
            if (id_conductor == 0) {
              Swal.fire({
                  icon: "warning",
                  title: "Alerta",
                  text: "Por favor, Seleccione Conductor"
              });
              return false;
            }
            if (id_vehiculo == 0) {
              Swal.fire({
                  icon: "warning",
                  title: "Alerta",
                  text: "Por favor, Seleccione Placa Vehículo"
              });
              return false;
            }
            if (this.registroFormulario.sello_seguridad == "") {
              Swal.fire({
                  icon: "warning",
                  title: "Alerta",
                  text: "Por favor, Ingrese Sello Seguridad"
              });
              return false;
            }
            if (valor == "") {
              Swal.fire({
                  icon: "warning",
                  title: "Alerta",
                  text: "Por favor, Ingrese Valor"
              });
              return false;
            }
            let fecha = this.registroFormulario.fecha;
            // console.log('Valor: ', valor);
            valor = this.formatearNumeroDB(valor);
            // console.log('Valor DB: ', valor);
            let registro= {
              "id": this.id_remision,
              "codigo": this.registroFormulario.codigo,
              "id_contrato": id_contrato,
              "direccion_obra": this.registroFormulario.direccion,
              "ciudad_obra": this.registroFormulario.ciudad,
              "fecha": fecha,
              "id_transportadora": id_transportadora,
              "id_conductor": id_conductor,
              "id_vehiculo": id_vehiculo,
              "sello_seguridad": this.registroFormulario.sello_seguridad,
              "valor": valor,
              "observaciones": this.registroFormulario.observaciones,
              "estado": 2,
              "remisiones_lines": this.remisionesLines,
            };
            vue_global.ajax_peticion('ActualizarRemision', registro, [
                (respuesta)=>{
                    Swal.fire({
                        icon: respuesta.tipo,
                        title: respuesta.titulo,
                        text: respuesta.mensaje,
                        timer: 1000
                    });
                    if (respuesta.tipo == "success") {
                      this.ListarRemisiones();
                      if (this.isMobile == false) {
                        this.Volver('pcFormulario');
                        this.estadoActivoRemision = 'todos';
                      } else {
                        this.Volver('movilFormulario');
                        this.estadoActivoRemision = 'todos';
                      }
                    }
                }
            ]);
          }
      });
    },
    EditarRemision(){
      this.botonMostrar = '';
      this.esModoEdicion = 0;
      $(".accionRemision").prop("disabled", false);
      $(".select2Filtro").select2({});
    },
    EliminarRemisionLine(id){
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: "btn btn-success",
            cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons
        .fire({
          title: "!Alerta!",
          text: "¿Está seguro que desea eliminar este detalle de la remisión?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, eliminar",
          cancelButtonText: "No, cancelar",
          reverseButtons: true,
      })
      .then((result) => {
        if (result.isConfirmed) {
          let registro= {
            "id": id,
          };
          vue_global.ajax_peticion('EliminarRemisionLine', registro, [
              (respuesta)=>{
                Swal.fire({
                    icon: respuesta.tipo,
                    title: respuesta.titulo,
                    text: respuesta.mensaje,
                    timer: 1000
                });
                if (respuesta.tipo == "success") {
                  this.ListarRemisionesLines(respuesta.id_remision);
                }
              }
          ]);
        }
      });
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
    // this.CambiarNavRemision('todos');
    this.CambiarNav('todos');
    this.ListarContratos();
    this.ListarTransportadoras();
    this.ListarConductores();
    this.ListarVehiculos();
    this.ListarRadicados();
    this.ListarRemisiones();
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