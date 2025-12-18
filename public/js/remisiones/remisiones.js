var vue_remisiones = new Vue({
  el: "#app",
  data: {
    // btnMostrar: "",
    estadoActivo: "",
    estadoActivoRemision: "todos",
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
    registroFormulario: {
      id: null,
      fecha: "",
      codigo: "",
      id_radicado: 0,
      direccion: "",
      ciudad: "",
      id_transportadora: 0,
      id_conductor: 0,
      id_vehiculo: 0,
      sello_seguridad: "",
      valor: "",
      observaciones: "",
      estado: 0,
    },
    id_remision: 0,
    codigo_remision: 0,
    botonMostrar: '',

    esModoEdicion: 0,
    onChangeRadicado: false,
    guardarRemision: false,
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
                (item) => item.estado == 0
              );
              break;
          case "en_proceso":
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
      // this.botonMostrar = "";
      // if (tipo == 'pc') {
      //   $("#radicados-pc").css("display", "");
      //   $("#filtro-modulo-pc").css("display", "");
      //   // $("#listado-ordenes-produccion-radicados").css("display", "none");
      //   this.mostrarListadoOrdenes = false;
      // }
      // if (tipo == 'pcRemisiones') {
      //   $("#filtro-modulo-pc").css("display", "");
      //   this.mostrarListadoOrdenes = false;
      // }
      // if (tipo == 'pcFormulario') {
      //   $("#filtro-modulo-pc").css("display", "");
      //   $("#remisiones-pc").css("display", "");
      //   this.mostrarListadoOrdenes = false;
      //   this.mostrarFormulario = false;
      // }
      // if(tipo == 'movil') {
      //   $("#radicados-movil").css("display", "");
      //   $("#filtro-modulo-movil").css("display", "");
      //   // $("#listado-ordenes-produccion-radicados-movil").css("display", "none");
      //   this.mostrarListadoOrdenes = false;
      // }
      // if (tipo == 'movilRemisiones') {
      //   $("#filtro-modulo-movil").css("display", "");
      //   this.mostrarListadoOrdenes = false;
      // }
      // if (tipo == 'movilFormulario') {
      //   $("#filtro-modulo-movil").css("display", "");
      //   $("#remisiones-movil").css("display", "");
      //   this.mostrarListadoOrdenes = false;
      //   this.mostrarFormulario = false;
      // }
      $('#formulario-remision').css('display', 'none');
      $('#listado-principal').css('display', '');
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
      vue_global.numeralFormatting('#txt_valor_remision');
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
    ObtenerFechaActual(){
      return vue_global.fechaColombia();
    },
    MostrarRemision(id, tipo) {
      let registro = {
          id: id
      }
      this.guardarRemision = false;
      vue_global.ajax_peticion('MostrarRemision', registro, [
        (respuesta) => {
          this.registroFormulario = respuesta.remision;
          $("#sel_radicado").val(this.registroFormulario.id_radicado ?? 0).trigger('change');
          $("#sel_transportadora").val(this.registroFormulario.id_transportadora ?? 0).trigger('change');
          $("#sel_conductor").val(this.registroFormulario.id_conductor ?? 0).trigger('change');
          $("#sel_vehiculo").val(this.registroFormulario.id_vehiculo ?? 0).trigger('change');
          $("#txt_valor_remision").val(this.FormatearNumeroMostrar(this.registroFormulario.valor ?? ''));
          this.FormatoNumeroMilesFormulario();
          $("#listado-principal").css('display', 'none');
          $("#formulario-remision").css('display', 'block');
          this.guardarRemision = true;
        }
      ]);
    },
    FormatearNumeroMostrar(valor){
      return vue_global.FormatearNumeroMostrar(valor);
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
    NuevoRemision(){
      this.LimpiarCampos();
      this.FormatoNumeroMilesFormulario();
      $('#listado-principal').css('display', 'none');
      $('#formulario-remision').css('display', 'block');
    },
    obtenerDatosRadicado(id_radicado) {

      // 1️⃣ Si hay líneas cargadas, confirmar antes de cambiar
      if (this.remisionesLines?.length) {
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
            text: "¿Está seguro que desea cambiar de radicado? Se eliminarán los detalles agregados a la remisión actual.",
            icon: "warning",
            showCancelButton: true,
            showCloseButton: true,
            confirmButtonText: "Sí, cambiar",
            cancelButtonText: "No, cancelar",
            reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            this.remisionesLines = [];
            this.aplicarRadicado(id_radicado);
          } else {
            $('#sel_radicado')
              .val(this.registroFormulario.id_radicado ?? 0)
              .trigger('change');
            this.$nextTick(() => {
              this.onChangeRadicado = false;
            });
          }
        });
    
        return;
      }
    
      // 2️⃣ Aplicar directamente si no hay líneas
      this.aplicarRadicado(id_radicado);
    },
    
    aplicarRadicado(id_radicado) {
      this.registroFormulario.id_radicado = id_radicado;
      this.onChangeRadicado = false;
      // Radicado vacío
      if (!id_radicado) {
        this.registroFormulario.direccion = "";
        this.registroFormulario.ciudad = "";
        if (this.guardarRemision) {
          this.GuardarRemision();
        }
        return;
      }
    
      // Buscar radicado
      const radicado = this.radicados.find(r => r.id == id_radicado);
    
      if (!radicado) return;
    
      this.registroFormulario.direccion = radicado.direccion_obra;
      this.registroFormulario.ciudad = radicado.municipio_obra;
      if (this.guardarRemision) {
        this.GuardarRemision();
      }
    },
    BuscarPiezaOrdenProduccion(){
      let codigo_producto = $('#txt_buscar_pieza_orden_produccion').val();
      let id_radicado = $('#sel_radicado').val();
      if (id_radicado == 0) {
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: 'Por favor, seleccione un radicado.',
        });
        return false;
      }
      const registro ={
        codigo_producto: codigo_producto,
        id_radicado: id_radicado,
      };
      vue_global.ajax_peticion('BuscarPiezaOrdenProduccion', registro, [
        (respuesta) => {
          if (respuesta.Tipo == "success") {
            let pieza = respuesta.pieza;
            if (!pieza) {
              Swal.fire({
                icon: "warning",
                title: "¡Alerta!",
                html: 'Código no encontrado.',
                timer: 3000
              });
              // Colocar el foco y seleccionar todo el input de búsqueda de pieza de orden de producción
              this.$nextTick(() => {
                const input = document.getElementById("txt_buscar_pieza_orden_produccion");
                if (input) {
                  input.focus();
                  input.select();
                }
              });
              return false;
            }
            // Buscar si ya existe un encabezado para esta orden de producción
            let encabezado = this.remisionesLines.find(
              (line) => line.orden_produccion == pieza.orden_produccion
            );
            console.log('encabezado', encabezado);
            if (!encabezado) {
              // Si no existe, crear el encabezado y agregar la pieza
              this.remisionesLines.push({
                orden_produccion: pieza.orden_produccion,
                descripcion: pieza.descripcion,
                ubicacion: pieza.ubicacion,
                piezas: [
                  {
                    id: pieza.id,
                    consecutivo: pieza.consecutivo,
                    orden_produccion: pieza.orden_produccion,
                    observaciones: "",
                    codigo_producto: pieza.codigo_producto,
                  }
                ]
              });
            } else {
              // Verificar si la pieza ya existe en el array de piezas de ese encabezado
              let existePieza = encabezado.piezas.find(
                (p) => p.id == pieza.id || p.codigo_producto == pieza.codigo_producto
              );
              if (existePieza) {
                Swal.fire({
                  icon: "warning",
                  title: "¡Alerta!",
                  html: 'Pieza ya agregada.',
                  timer: 3000
                });
                 // Colocar el foco y seleccionar todo el input de búsqueda de pieza de orden de producción
                this.$nextTick(() => {
                  const input = document.getElementById("txt_buscar_pieza_orden_produccion");
                  if (input) {
                    input.focus();
                    input.select();
                  }
                });
                return false;
              }
              // Si ya existe, agregar la pieza al array de piezas de ese encabezado
              encabezado.piezas.push({
                id: pieza.id,
                codigo_producto: pieza.codigo_producto,
                consecutivo: pieza.consecutivo,
                orden_produccion: pieza.orden_produccion,
                observaciones: "",
              });
            }
          }else{
            Swal.fire({
              icon: respuesta.Tipo,
              title: respuesta.Titulo,
              text: respuesta.Respuesta,
              timer: 1500
            });
          }
          // Colocar el foco y seleccionar todo el input de búsqueda de pieza de orden de producción
          this.$nextTick(() => {
            const input = document.getElementById("txt_buscar_pieza_orden_produccion");
            if (input) {
              input.focus();
              input.select();
            }
          });
        }
      ]);
    },
    async GuardarRemision(){
      try {
        let valor = $('#txt_valor_remision').val();
        // Convertir el valor a string, quitar puntos, y reemplazar puntos por coma
        if (valor != undefined && valor != null && valor != "") {
          valor = valor.toString().replace(/\./g, '').replace(',', '.');
        }
        this.registroFormulario.valor = valor;
        let registro = {
          id: this.registroFormulario.id,
          fecha: this.registroFormulario.fecha,
          codigo: this.registroFormulario.codigo,
          id_transportadora: this.registroFormulario.id_transportadora,
          id_conductor: this.registroFormulario.id_conductor,
          id_vehiculo: this.registroFormulario.id_vehiculo,
          sello_seguridad: this.registroFormulario.sello_seguridad,
          valor: this.registroFormulario.valor,
          observaciones: this.registroFormulario.observaciones,
          estado: this.registroFormulario.estado,
          id_radicado: this.registroFormulario.id_radicado,
          remisiones_lines: this.remisionesLines,
        };
        await vue_global.ajax_peticion('GuardarRemision', registro, [
          (respuesta)=>{
            console.log(respuesta);
            if (respuesta.Tipo == "success") {
              this.registroFormulario.id = respuesta.id_remision;
            }
          }
        ]);
      } catch (error) {
        console.log(error);
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: 'Algo salio mal contactese con el administrador del sistema.',
          timer: 1000
        });  
      }
    },
    LimpiarCampos(){
      this.guardarRemision = false;
      let fecha = this.ObtenerFechaActual();
      this.registroFormulario = {
        id: null,
        id_radicado: 0,
        direccion: "",
        ciudad: "",
        fecha: fecha.split(' ')[0],
        codigo: "",
        id_transportadora: 0,
        id_conductor: 0,
        id_vehiculo: 0,
        sello_seguridad: "",
        valor: "",
        observaciones: "",
        estado: 0,
      };
      $('#txt_valor_remision').val('');
      $("#sel_radicado").val(0).trigger('change');
      $("#sel_transportadora").val(0).trigger('change');
      $("#sel_conductor").val(0).trigger('change');
      $("#sel_vehiculo").val(0).trigger('change');
      this.remisionesLines = [];
      this.onChangeRadicado = false;
      this.$nextTick(() => {
        this.guardarRemision = true;
        this.GuardarRemision();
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