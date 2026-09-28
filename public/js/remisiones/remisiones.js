var vue_remisiones = new Vue({
  el: "#app",
  data: {
    // btnMostrar: "",
    estadoActivo: "todos",
    estadoActivoRemision: "todos",
    control_despachos: [],
    control_despachosold: [],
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
    etiquetasOrdenProduccion: [],
    fechas: "",
    mostrarFiltrosRadicados: false,
    mostrarFiltrosRemisiones: false,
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
      consecutivo_radicado: "",
      nombre_obra: "",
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
    registro: {
        nombre_obra: "",
        consecutivo_radicado: "",
        direccion_obra: "",
        ciudad_obra: "",
        consecutivo: "",
        fecha: "",
        estado: "",
        id: "",
        id_radicado: "",
        adjuntos: [],
    },
    registroOrdenProduccion: {
      id: null,
      orden_produccion: "",
      novedades: "",
    },
    id_remision: 0,
    codigo_remision: 0,
    botonMostrar: '',
    btnMostrarRemision: '',
    esModoEdicion: 0,
    onChangeRadicado: false,
    guardarRemision: false,
    buscandoEtiqueta: false,
    mostrarComponenteAdjuntos: false,
    buscarAdjuntos: false,
    todos_seleccionados_piezas: true,
    timeoutObservacionesPorOrden: {},
    mostrarComponenteNovedades: false,
    novedadOrden: {},
  },
  methods: {
    CantidadNovedadesPendientesRemisiones(item) {
      return item.novedades_pendientes || 0;
    },
    EstiloEncabezadoOrdenProduccion(item) {
      if (this.CantidadNovedadesPendientesRemisiones(item) > 0) {
        return {
          paddingTop: ".6rem",
          paddingBottom: ".6rem",
          backgroundColor: "#f7b84b1c",
          color: "#f7b84b",
        };
      }
      return {
        paddingTop: ".6rem",
        paddingBottom: ".6rem",
        backgroundColor: "#3577f11c",
        color: "#3577f1",
      };
    },
    ObtenerOrdenesConNovedadesPendientes() {
      return (this.remisionesLines || []).filter(
        (item) => this.CantidadNovedadesPendientesRemisiones(item) > 0
      );
    },
    ValidarNovedadesPendientesRemision() {
      const ordenesConNovedades = this.ObtenerOrdenesConNovedadesPendientes();
      if (ordenesConNovedades.length === 0) {
        return true;
      }

      const ordenesTexto = ordenesConNovedades
        .map(
          (item) =>
            `${item.orden_produccion} (${this.CantidadNovedadesPendientesRemisiones(item)})`
        )
        .join(", ");

      Swal.fire({
        icon: "warning",
        title: "Novedades pendientes",
        html: `Finalice las novedades pendientes en: <strong>${ordenesTexto}</strong>`,
      });
      return false;
    },
    ActualizarNovedadesPendientesRemisiones(cantidad) {
      this.$set(this.novedadOrden, "novedades_pendientes", cantidad);
      const orden = this.remisionesLines.find(
        (item) => item.id_orden_produccion == this.novedadOrden.id
      );
      if (orden) {
        this.$set(orden, "novedades_pendientes", cantidad);
      }
    },
    AbrirOffcanvasNovedadesRemisiones(item) {
      this.mostrarComponenteNovedades = false;
      this.novedadOrden = {
        id: item.id_orden_produccion || item.id,
        orden_produccion: item.orden_produccion,
        novedades_pendientes: item.novedades_pendientes || 0,
      };
      this.$nextTick(() => {
        this.mostrarComponenteNovedades = true;
        $("#canvasNovedadesRemisiones").offcanvas("show");
      });
    },
    esDispositivoMovil() {
      let isMobile =
          /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
              navigator.userAgent
          );
      this.isMobile = true;
      if (this.isMobile) {
          const pageContent = document.querySelector(".page-content");
          if (pageContent) {
              pageContent.style.paddingLeft = "1px";
              pageContent.style.paddingRight = "1px";
              // pageContent.style.paddingTop = "80px";
          }
      }
    },
    ListarControlDespachos(){
      this.control_despachos = [];
      this.control_despachosold = [];
      this.ordenes_produccion_radicados = [];
        vue_global.ajax_peticion("ListarControlDespachos", null, [    //url, parametros(id), respuesta
            (respuesta)=>{
                this.tipoUser = respuesta.tipoUser;
                this.control_despachos = respuesta.control_despachos;
                this.control_despachosold = respuesta.control_despachos;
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
          case "todos":
              this.control_despachos = this.control_despachosold;
              break;
          case "pendientes":
              this.control_despachos = this.control_despachosold.filter(
                (item) => item.estado == 1
              );
              break;
          case "despachado":
              this.control_despachos = this.control_despachosold.filter(
                (item) => item.estado == 2
              );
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
      this.$nextTick(() => {
        if (this.moduloActivo == 'radicados') {
          // Destruir el select2 anterior antes de inicializar si existe
          if ($(".select2FiltroRadicados").data('select2')) {
            $(".select2FiltroRadicados").select2('destroy');
          }
          $(".select2FiltroRadicados").select2({
            dropdownParent: $(
                "#filtros-radicados"
            ),
          });
        }else if (this.moduloActivo == 'remisiones') {
          // Destruir el select2 anterior antes de inicializar si existe
          if ($(".select2FiltroRemisiones").data('select2')) {
            $(".select2FiltroRemisiones").select2('destroy');
          }
          $(".select2FiltroRemisiones").select2({
            dropdownParent: $(
                "#filtros-remisiones"
            ),
          });
        }
      });
    },
    MostrarFiltrosRadicados() {
      this.mostrarFiltrosRadicados = !this.mostrarFiltrosRadicados;
      this.$nextTick(() => {
        if (this.mostrarFiltrosRadicados) {
          // Destruir el select2 anterior antes de inicializar si existe
          if ($(".select2FiltroRadicados").data('select2')) {
            $(".select2FiltroRadicados").select2('destroy');
          }
          $(".select2FiltroRadicados").select2({
            dropdownParent: $(
                "#filtros-radicados"
            ),
          });
        }
      });
    },
    MostrarFiltrosRemisiones() {
      this.mostrarFiltrosRemisiones = !this.mostrarFiltrosRemisiones;
      this.$nextTick(() => {
        if (this.mostrarFiltrosRemisiones) {
          // Destruir el select2 anterior antes de inicializar si existe
          if ($(".select2FiltroRemisiones").data('select2')) {
            $(".select2FiltroRemisiones").select2('destroy');
          }
          $(".select2FiltroRemisiones").select2({
            dropdownParent: $(
                "#filtros-remisiones"
            ),
          });
        }
      });
    },
    AbrirModalVistaEtiquetas() {
      this.$refs.compVistaEtiquetas.ListarEtiquetasGeneradas();
      setTimeout(() => {
        $("#modalVistaEtiquetas").modal("show");
      }, 500);
    },
    convertirFechaMostrar(fecha) {
      return vue_global.convertirFechaMostrar(fecha);
    },
    MostrarControlDespacho(id, tipo) {
      let registro = {
        id: id,
      };
      this.registro = this.control_despachos.find(
          (control_despacho) => control_despacho.id == id
      );
      this.ordenes_produccion_radicados = [];
      vue_global.ajax_peticion("MostrarControlDespacho", registro, [
        (respuesta) => {
          this.botonMostrar = "Ver";
          this.ordenes_produccion_radicados = respuesta.ordenes_produccion_radicados;
          this.ordenes_produccion_radicadosold = respuesta.ordenes_produccion_radicados;
          $('#listado-principal').css('display', 'none');
          $('#listado-ordenes-produccion-radicados').css('display', '');
          this.$nextTick(() => {
            const $tooltipElements = $('[data-bs-toggle="tooltip"]');
            if ($tooltipElements.length > 0) {
              $tooltipElements.tooltip("dispose");
              $tooltipElements.tooltip();
            }
          });
        }
      ]);
    },
    completarConCeros(numero) {
        if (!numero) {
            return "000";
        } else {
            return numero.toString().padStart(3, "0");
        }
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
      this.botonMostrar = '';
      this.btnMostrarRemision = '';
      if(this.moduloActivo == 'radicados'){
        $('#listado-principal').css('display', '');
        $('#listado-ordenes-produccion-radicados').css('display', 'none');
      } else {
        $('#formulario-remision').css('display', 'none');
        $('#listado-principal').css('display', '');
        $('#listado-ordenes-produccion-radicados').css('display', 'none');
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
                  // Dejar solo obras únicas para el filtro (la consulta trae un registro por radicado)
                  const obrasVistas = new Set();
                  this.obras = (respuesta.obras || [])
                      .filter((obra) => {
                          if (obrasVistas.has(obra.id_obra)) {
                              return false;
                          }
                          obrasVistas.add(obra.id_obra);
                          return true;
                      })
                      .sort((a, b) =>
                          (a.nombre_obra || "").localeCompare(b.nombre_obra || "")
                      );
              },
          ]
      );
    },
    FiltrarRadicados() {
      this.estadoActivo = 'todos';
      let consecutivo_radicado = $("#txt_cod_rad_filtro_radicados").val()?.toLowerCase() || "";
      let consecutivo_control = $("#txt_consecutivo_filtro_radicados").val()?.toString().toLowerCase() || "";
      let id_obra = $("#sel_obra_filtro_radicados").val();
      if ((id_obra && id_obra != "todos") || consecutivo_radicado != "" || consecutivo_control != "") {
        this.control_despachos = this.control_despachosold.filter((item) => {
          let cumpleIdObra = id_obra && id_obra != "todos"
            ? item.id_obra == id_obra
            : true;
          let cumpleConsecutivo = consecutivo_radicado != ""
            ? item.consecutivo_radicado?.toLowerCase().includes(consecutivo_radicado)
            : true;
          let cumpleConsecutivoControl = consecutivo_control != ""
            ? (item.consecutivo?.toString().toLowerCase() || "").includes(consecutivo_control)
            : true;
          return cumpleIdObra && cumpleConsecutivo && cumpleConsecutivoControl;
        });
      } else {
        this.control_despachos = structuredClone(this.control_despachosold);
      }
    },
    FiltrarRemisiones() {
      this.estadoActivoRemision = 'todos';
      let consecutivo_remision = $("#txt_cod_rem_filtro_remisiones").val()?.toLowerCase() || "";
      let codigo_radicado = $("#txt_rad_filtro_remisiones").val()?.toLowerCase() || "";
      let id_obra = $("#sel_obra_filtro_remisiones").val();
      if ((id_obra && id_obra != "todos") || consecutivo_remision != "" || codigo_radicado != "") {
        this.remisiones = this.remisionesold.filter((item) => {
          let cumpleIdObra = id_obra && id_obra != "todos"
            ? item.id_obra == id_obra
            : true;
          let cumpleConsecutivo = consecutivo_remision != ""
            ? item.codigo?.toLowerCase().includes(consecutivo_remision)
            : true;
          let cumpleCodigoRadicado = codigo_radicado != ""
            ? item.consecutivo_radicado?.toLowerCase().includes(codigo_radicado)
            : true;
          return cumpleIdObra && cumpleConsecutivo && cumpleCodigoRadicado;
        });
      } else {
        this.remisiones = structuredClone(this.remisionesold);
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
      this.btnMostrarRemision = tipo;
      this.guardarRemision = false;
      vue_global.ajax_peticion('MostrarRemision', registro, [
        (respuesta) => {
          this.registroFormulario = respuesta.remision;
          this.remisionesLines = respuesta.remisiones_lines;
          this.$nextTick(() => {
            //ordenar las remisiones por orden_produccion y dentro de cada order ordenar las piezas por pieza de menor a mayor
            this.remisionesLines.sort((a, b) => a.orden_produccion - b.orden_produccion);
            this.remisionesLines.forEach(item => {
              item.piezas.sort((a, b) => a.pieza - b.pieza);
            });
            $("#listado-principal").css('display', 'none');
            $("#formulario-remision").css('display', 'block');
            const $tooltipElements = $('[data-bs-toggle="tooltip"]');
            if ($tooltipElements.length > 0) {
              $tooltipElements.tooltip("dispose");
              $tooltipElements.tooltip();
            }
          });
        }
      ]);
    },
    HabilitarEdicionRemision(){
      this.btnMostrarRemision = 'editar';
      this.guardarRemision = false;
      this.$nextTick(() => {
        this.FormatoNumeroMilesFormulario();
        $("#sel_transportadora").val(this.registroFormulario.id_transportadora ?? 0).trigger('change');
        $("#sel_conductor").val(this.registroFormulario.id_conductor ?? 0).trigger('change');
        $("#sel_vehiculo").val(this.registroFormulario.id_vehiculo ?? 0).trigger('change');
        $("#txt_valor_remision").val(this.FormatearNumeroMostrar(this.registroFormulario.valor ?? ''));
        this.guardarRemision = true;
        $(".select2Remision").select2({
          dropdownParent: $(
              "#formulario-remision"
          ),
        });
      });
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
                        this.Volver();
                        this.estadoActivoRemision = 'todos';
                      } else {
                        this.Volver();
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
    NuevaRemision(){
      this.botonMostrar = '';
      this.btnMostrarRemision = 'nueva';
      this.LimpiarCampos();
      this.FormatoNumeroMilesFormulario();
      $('#listado-ordenes-produccion-radicados').css('display', 'none');
      $('#formulario-remision').css('display', 'block');
      this.$nextTick(() => {
      $(".select2Remision").select2({
          dropdownParent: $(
              "#formulario-remision"
          ),
      });
    });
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
        this.registroFormulario.consecutivo_radicado = "";
        this.registroFormulario.nombre_obra = "";
        if (this.guardarRemision) {
          this.GuardarRemision();
        }
        return;
      }
    
      // Buscar radicado
      const radicado = this.control_despachos.find(r => r.id_radicado == id_radicado);
    
      if (!radicado) return;
    
      this.registroFormulario.direccion = radicado.direccion_obra;
      this.registroFormulario.ciudad = radicado.ciudad_obra;
      this.registroFormulario.consecutivo_radicado = radicado.consecutivo_radicado;
      this.registroFormulario.nombre_obra = radicado.nombre_obra;
      if (this.guardarRemision) {
        this.GuardarRemision();
      }
    },
    BuscarEtiquetaOrdenProduccion(){
      // El lector puede enviar el Enter dos veces: mientras una búsqueda está en curso se ignoran
      // las demás, porque la línea se crea en el servidor y la segunda llegaba antes de conocer la primera.
      if (this.buscandoEtiqueta) {
        return false;
      }
      let codigo_producto = $('#txt_buscar_pieza_orden_produccion').val();
      let id_radicado = this.registroFormulario.id_radicado;
      if (!id_radicado) {
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: 'Por favor, seleccione un radicado.',
        });
        return false;
      }

      if (typeof navigator !== "undefined" && navigator && navigator.onLine === false) {
        Swal.fire({
          icon: "warning",
          title: "Sin conexión",
          text: "No tienes conexión a internet. Verifica tu red e intenta nuevamente.",
        });
        this.$nextTick(() => {
          const input = document.getElementById("txt_buscar_pieza_orden_produccion");
          if (input) {
            input.focus();
            input.select();
          }
        });
        return false;
      }

      const registro ={
        codigo_producto: codigo_producto,
        id_radicado: id_radicado,
        id_remision: this.registroFormulario.id,
      };
      this.buscandoEtiqueta = true;
      vue_global.ajax_peticion_async('BuscarEtiquetaOrdenProduccion', registro)
        .then((respuesta) => {
          if (respuesta.Tipo == "success") {
            let pieza = respuesta.pieza;
            console.log('pieza', pieza);

            if (!pieza) {
              Swal.fire({
                icon: "warning",
                title: "¡Alerta!",
                html: 'Código no encontrado.',
                // timer: 3000
              });

              this.$nextTick(() => {
                const input = document.getElementById("txt_buscar_pieza_orden_produccion");
                if (input) {
                  input.focus();
                  input.select();
                }
              });
              return false;
            }

            if(pieza.estado == 0){
              Swal.fire({
                icon: "warning",
                title: "¡Alerta!",
                html: 'La etiqueta fue anulada.',
                // timer: 3000
              });
              this.$nextTick(() => {
                const input = document.getElementById("txt_buscar_pieza_orden_produccion");
                if (input) {
                  input.focus();
                  input.select();
                }
              });
              return false;
            }

            /* ======================================================
              1️⃣ VALIDAR / CREAR ENCABEZADO (ORDEN PRODUCCIÓN)
            ====================================================== */
            let encabezado = this.remisionesLines.find(
              e => e.id_orden_produccion == pieza.id_orden_produccion
            );

            if (!encabezado) {
              encabezado = {
                id_orden_produccion: pieza.id_orden_produccion,
                orden_produccion: pieza.orden_produccion,
                descripcion: pieza.descripcion,
                ubicacion: pieza.ubicacion,
                cantidad_piezas_por_orden: pieza.cantidad_piezas_por_orden,
                novedades_pendientes: pieza.novedades_pendientes || 0,
                piezas: []
              };
              this.remisionesLines.push(encabezado);
            }else{
              encabezado.cantidad_piezas_por_orden = pieza.cantidad_piezas_por_orden;
              encabezado.novedades_pendientes = pieza.novedades_pendientes || 0;
            }

            /* ======================================================
              2️⃣ VALIDAR / CREAR PIEZA
            ====================================================== */
            let piezaExistente = encabezado.piezas.find(
              p => p.pieza == pieza.pieza
            );

            if (!piezaExistente) {
              piezaExistente = {
                pieza: pieza.pieza,
                cantidad_total_piezas: pieza.cantidad_total_piezas,
                cantidad_etiquetas_por_pieza: pieza.cantidad_etiquetas_por_pieza,
                etiquetas: []
              };
              encabezado.piezas.push(piezaExistente);
            }else{
              piezaExistente.cantidad_etiquetas_por_pieza = pieza.cantidad_etiquetas_por_pieza;
            }

            /* ======================================================
              3️⃣ VALIDAR ETIQUETA (NO DUPLICAR)
            ====================================================== */
            let existeEtiqueta = piezaExistente.etiquetas.find(
              e => e.id_orden_produccion_detalle == pieza.id_orden_produccion_detalle
            );

            if (existeEtiqueta) {
              Swal.fire({
                icon: "warning",
                title: "¡Alerta!",
                html: 'Pieza ya agregada.',
                // timer: 3000
              });

              this.$nextTick(() => {
                const input = document.getElementById("txt_buscar_pieza_orden_produccion");
                if (input) {
                  input.focus();
                  input.select();
                }
              });
              return false;
            }

            /* ======================================================
              4️⃣ AGREGAR ETIQUETA
            ====================================================== */
            piezaExistente.etiquetas.push({
              id_remision_line: pieza.id_remision_line,
              id_orden_produccion_detalle: pieza.id_orden_produccion_detalle,
              consecutivo_etiqueta: pieza.consecutivo_etiqueta,
              consecutivo_etiqueta_total: pieza.consecutivo_etiqueta_total,
              tipo_etiqueta: pieza.tipo_etiqueta,
              id_tipo_etiqueta: pieza.id_tipo_etiqueta,
              codigo_producto: pieza.codigo_producto,
              id_orden_produccion: pieza.id_orden_produccion,
              cantidad: pieza.cantidad || 1,
              observaciones: pieza.observaciones,
            });

            /* ======================================================
              5️⃣ ADVERTIR NOVEDADES PENDIENTES (no bloquea la carga)
            ====================================================== */
            if (respuesta.alertaNovedad) {
              Swal.fire({
                icon: "warning",
                title: "Novedades pendientes",
                html: respuesta.alertaNovedad,
              });
            }

          }else{
            Swal.fire({
              icon: respuesta.Tipo,
              title: respuesta.Titulo,
              text: respuesta.Respuesta,
              // timer: 2500
            });
          }
          // Colocar el foco y seleccionar todo el input de búsqueda de pieza de orden de producción
          this.$nextTick(() => {
            //ordenar las remisiones por orden_produccion y dentro de cada order ordenar las piezas por pieza de menor a mayor
            this.remisionesLines.sort((a, b) => a.orden_produccion - b.orden_produccion);
            this.remisionesLines.forEach(item => {
              item.piezas.sort((a, b) => a.pieza - b.pieza);
            });
            const input = document.getElementById("txt_buscar_pieza_orden_produccion");
            if (input) {
              input.focus();
              input.select();
            }
            const $tooltipElements = $('[data-bs-toggle="tooltip"]');
            if ($tooltipElements.length > 0) {
              $tooltipElements.tooltip("dispose");
              $tooltipElements.tooltip();
            }
          });
        })
        .catch(() => {})
        .finally(() => {
          this.buscandoEtiqueta = false;
        });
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
          // El código no se envía: lo asigna el servidor una sola vez al guardar la remisión.
          id: this.registroFormulario.id,
          fecha: this.registroFormulario.fecha,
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
        const respuesta = await vue_global.ajax_peticion_async('GuardarRemision', registro);
        if (respuesta.Tipo == "success") {
          this.registroFormulario = respuesta.remision;
          this.registroFormulario.id = respuesta.remision.id;
          // if (Number(this.registroFormulario.estado) == 1) {
          //   await this.GuardarPDFRemision();
          // }
        }
      } catch (error) {
        console.log(error);
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: error?.message && error.message.includes('PDF') ? 'Error al generar o guardar el PDF de la remisión.' : 'Algo salio mal contactese con el administrador del sistema.',
          timer: 3000
        });
      }
    },
    LimpiarCampos(){
      this.guardarRemision = false;
      let fecha = this.ObtenerFechaActual();
      this.registroFormulario = {
        id: null,
        id_radicado: this.registro.id_radicado,
        direccion: this.registro.direccion_obra,
        ciudad: this.registro.ciudad_obra,
        consecutivo_radicado: this.registro.consecutivo_radicado,
        nombre_obra: this.registro.nombre_obra,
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
      // $("#sel_radicado").val(this.registro.id_radicado).trigger('change');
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
    AbrirOffCanvasAdjuntos(radicado, tipo) {
      this.buscarAdjuntos = tipo;
      this.mostrarComponenteAdjuntos = false;
      $("#txt_codigo_radicado").val("");
      this.LimpiarRegistro();
      if (!tipo) {
          this.registro = radicado;
          this.mostrarComponenteAdjuntos = true;
      }
      this.$nextTick(() => {
          $("#canvasAdjuntos").offcanvas("show");
          if (!tipo) {
              this.$refs.listaAdjuntos.estadoCarpeta = true; // o false, o !this.$refs.listaAdjuntos.carpetaAbierta
          }
      });
    },
    BuscarPlanosRadicado() {
      let consecutivo_radiado = $("#txt_codigo_radicado").val();
      if (!consecutivo_radiado || consecutivo_radiado == "") {
          Swal.fire({
              icon: "warning",
              title: "¡Alerta!",
              text: "Por favor, ingrese código radicado.",
          });
          return false;
      }
      let registro = {
          consecutivo_radiado: consecutivo_radiado,
          modulo: "control-ensamble",
      };
      this.mostrarComponenteAdjuntos = false;
      vue_global.ajax_peticion("BuscarPlanosRadicado", registro, [
          (respuesta) => {
              if (respuesta.status == "success") {
                  this.mostrarComponenteAdjuntos = true;
                  this.registro.adjuntos = respuesta.adjuntos || [];
                  this.$nextTick(() => {
                      this.$refs.listaAdjuntos.estadoCarpeta = true; // o false, o !this.$refs.listaAdjuntos.carpetaAbierta
                  });
              } else {
                  Swal.fire({
                      icon: respuesta.status,
                      title: respuesta.title,
                      text: respuesta.message,
                      timer: 2000,
                  });
                  this.registro.adjuntos = [];
              }
          },
      ]);
    },
    LimpiarRegistro() {
      this.registro = {
          nombre_obra: "",
          consecutivo_radicado: "",
          consecutivo: "",
          fecha: "",
          estado: "",
          id: "",
          id_radicado: "",
          adjuntos: [],
      };
    },
    EliminarRemisionLineEtiqueta(id_orden_produccion, pieza,id_remision_line){
      //mostrar alerta de confirmacion
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons.fire({
        title: "¡Alerta!",
        text: "¿Está seguro que desea eliminar esta etiqueta de la remisión?",
        icon: "warning",
        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "No, cancelar",
        reverseButtons: true,
      })
      .then((result) => {
        if (result.isConfirmed) {
          let registro = {
            id_remision_line: id_remision_line,
          };
          vue_global.ajax_peticion('EliminarRemisionLineEtiqueta', registro, [
            (respuesta) => {
              Swal.fire({
                icon: respuesta.Tipo,
                title: respuesta.Titulo,
                text: respuesta.Respuesta,
                timer: 1500
              });
              if (respuesta.Tipo == "success") {
                // buscar el encabezado por el id_orden_produccion
                let encabezado = this.remisionesLines.find(
                  e => e.id_orden_produccion == id_orden_produccion
                );
                if (encabezado) {
                  // buscar la pieza por el pieza
                  let pieza2 = encabezado.piezas.find(
                    p => p.pieza == pieza
                  );
                  if (pieza2) {
                    // eliminar la etiqueta de la pieza
                    pieza2.etiquetas = pieza2.etiquetas.filter(
                      e => e.id_remision_line != id_remision_line
                    );
                    // verificar si es la ultima etiqueta de la pieza
                    if (pieza2.etiquetas.length == 0) {
                      // eliminar la pieza de la remisión
                      encabezado.piezas = encabezado.piezas.filter(
                        p => p.pieza != pieza
                      );
                      // verificar si es la ultima pieza de la remisión
                      if (encabezado.piezas.length == 0) {
                        // eliminar la remisión de la lista
                        this.remisionesLines = this.remisionesLines.filter(
                          e => e.id_orden_produccion != id_orden_produccion
                        );
                      }
                    }
                  }
                }
              }
            }
          ]);
        }
      });
    },
    GuardarObservacionesRemisionLine(id_orden_produccion) {
      if (!id_orden_produccion) return;

      if (this.timeoutObservacionesPorOrden[id_orden_produccion]) {
        clearTimeout(this.timeoutObservacionesPorOrden[id_orden_produccion]);
      }

      this.timeoutObservacionesPorOrden[id_orden_produccion] = setTimeout(() => {
        if (!this.registroFormulario?.id) return;

        const item = this.remisionesLines.find(
          (line) => line.id_orden_produccion == id_orden_produccion
        );

        if (!item) return;

        const registro = {
          id_remision: this.registroFormulario.id,
          id_orden_produccion: id_orden_produccion,
          observaciones: item.observaciones || "",
        };

        vue_global.ajax_peticion("GuardarObservacionesRemisionLine", registro, [
          () => {}
        ]);
      }, 500);
    },
    CancelarRemision(){
      const ocultarVistasRemision = () => {
        $("#formulario-remision").css('display', 'none');
        $("#listado-principal").css('display', 'block');
        $("#listado-ordenes-produccion-radicados").css('display', 'none');
      };
      
      if (this.btnMostrarRemision != 'nueva') {
        ocultarVistasRemision();
        return false; 
      }
      
      //mostrar alerta de confirmacion
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons.fire({
        title: "¡Alerta!",
        text: "¿Está seguro que desea cancelar la remisión?",
        icon: "warning",
        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: "Sí, cancelar",
        cancelButtonText: "No, mantener",
        reverseButtons: true,
      })
      .then((result) => {
        if (result.isConfirmed) {
          let registro = {
            id: this.registroFormulario.id,
          };
          vue_global.ajax_peticion('CancelarRemision', registro, [
            (respuesta) => {
              Swal.fire({
                icon: respuesta.Tipo,
                title: respuesta.Titulo,
                text: respuesta.Respuesta,
                timer: 1500
              });
              if (respuesta.Tipo == "success") {
                ocultarVistasRemision();
              }
            }
          ]);
        }
      });
    },
    AnularRemision(){
      //mostrar alerta de confirmacion
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons.fire({
        title: "¡Alerta!",
        text: "¿Está seguro que desea anular la remisión?",
        icon: "warning",
        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: "Sí, anular",
        cancelButtonText: "No, cancelar",
        reverseButtons: true,
      })
      .then((result) => {
        if (result.isConfirmed) {
          let registro = {
            id: this.registroFormulario.id,
          };
          vue_global.ajax_peticion('AnularRemision', registro, [
            (respuesta) => {
              Swal.fire({
                icon: respuesta.Tipo,
                title: respuesta.Titulo,
                text: respuesta.Respuesta,
                timer: 1500
              });
              if (respuesta.Tipo == "success") {
                this.ListarRemisiones();
                $("#formulario-remision").css('display', 'none');
                $("#listado-principal").css('display', 'block');
                $("#listado-ordenes-produccion-radicados").css('display', 'none');
              }
            }
          ]);
        }
      });
    },
    ConfirmarGuardadoRemision(){
      if (!this.ValidarNovedadesPendientesRemision()) {
        return false;
      }
      //Verificar que este lleno los siguientes campos id_transportadora, id_conductor, id_vehiculo uno por uno
      if (this.registroFormulario.id_transportadora == 0) {
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: "Debe seleccionar una transportadora.",
          timer: 1500
        });
        return false;
      }
      if (this.registroFormulario.id_conductor == 0) {
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: "Debe seleccionar un conductor.",
          timer: 1500
        });
        return false;
      }
      if (this.registroFormulario.id_vehiculo == 0) {
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: "Debe seleccionar un vehiculo.",
          timer: 1500
        });
        return false;
      }
      //verificar que almenos alla un detalle en remisionesLines
      if (this.remisionesLines.length == 0) {
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: "Debe agregar al menos una pieza a la remisión.",
          timer: 1500
        });
        return false;
      }
      // verificar si todas las ordenes de produccion tienen cantidad_piezas_por_orden igual a piezas.length y tambien cantidad_etiquetas_por_pieza igual a piezas.etiquetas.length en remisionesLines
      let ordenes_etiquetas_completas = true;
      let ordenes_piezas_completas = true;
      this.remisionesLines.forEach(remision => {
        if (remision.cantidad_piezas_por_orden != remision.piezas.length) {
          ordenes_piezas_completas = false;
        }
        remision.piezas.forEach(pieza => {
          if (pieza.cantidad_etiquetas_por_pieza != pieza.etiquetas.length) {
            ordenes_etiquetas_completas = false;
          }
        });
      });
      let text = "¿Desea guardar la remisión?";
      let textObservaciones = "Debe ingresar una observación";
      if (!ordenes_piezas_completas && ordenes_etiquetas_completas) {
        text = "Hay piezas faltantes. ¿Desea guardar la remisión?";
        textObservaciones = "Debe ingresar una observación sobre las piezas faltantes.";
      } 
      else if (!ordenes_etiquetas_completas && ordenes_piezas_completas) {
        text = "Hay etiquetas faltantes. ¿Desea guardar la remisión?";
        textObservaciones = "Debe ingresar una observación sobre las etiquetas faltantes.";
      }else if (!ordenes_piezas_completas && !ordenes_etiquetas_completas) {
        text = "Hay piezas y etiquetas faltantes. ¿Desea guardar la remisión?";
        textObservaciones = "Debe ingresar una observación sobre las piezas y etiquetas faltantes.";
      }

      if ((!ordenes_piezas_completas || !ordenes_etiquetas_completas) && this.registroFormulario.observaciones == "") {
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: textObservaciones,
          timer: 1500
        });
        return false;
      }
      //mostrar alerta de confirmacion
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons.fire({
        title: "¡Alerta!",
        text: text,
        icon: "warning",
        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: "Sí, guardar",
        cancelButtonText: "No, cancelar",
        reverseButtons: true,
      })
      .then((result) => {
        if (result.isConfirmed) {
          this.registroFormulario.estado = 1;
          this.GuardarRemision();
          this.$nextTick(() => {
            $("#formulario-remision").css('display', 'none');
            $("#listado-principal").css('display', 'block');
            $("#listado-ordenes-produccion-radicados").css('display', 'none');
            this.ListarRemisiones();
            Swal.fire({
              icon: "success",
              title: "Éxito",
              text: "Remisión guardada correctamente.",
              timer: 1500
            });
          });
        }
      });
    },
    FinalizarRemision(){
      if (!this.ValidarNovedadesPendientesRemision()) {
        return false;
      }
      //mostrar alerta de confirmacion
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons.fire({
        title: "¡Alerta!",
        text: "¿Está seguro que desea finalizar la remisión?",
        icon: "warning",
        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: "Sí, finalizar",
        cancelButtonText: "No, cancelar",
        reverseButtons: true,
      })
      .then((result) => {
        if (result.isConfirmed) {
          let registro = {
            id: this.registroFormulario.id,
          };
          vue_global.ajax_peticion('FinalizarRemision', registro, [
            (respuesta) => {
              Swal.fire({
                icon: respuesta.Tipo,
                title: respuesta.Titulo,
                text: respuesta.Respuesta,
                timer: 1500
              });
              if (respuesta.Tipo == "success") {
                this.ListarRemisiones();
                this.ListarControlDespachos();
                $("#formulario-remision").css('display', 'none');
                $("#listado-principal").css('display', 'block');
                $("#listado-ordenes-produccion-radicados").css('display', 'none');
              }
            }
          ]);
        }
      });
    },
    actualizarTransportadoras(transportadora) {
      //agregarla al array seleccionarla y actualizar el select 2
      this.transportadoras.push(transportadora);
      this.$nextTick(() => {
        $("#sel_transportadora").val(transportadora.id).trigger("change");
        $(".select2Remision").select2({
          dropdownParent: $(
              "#formulario-remision"
          ),
        });
      });
    },
    actualizarVehiculos(vehiculo) {
      //agregarla al array seleccionarla y actualizar el select 2
      this.vehiculos.push(vehiculo);
      this.$nextTick(() => {
        $("#sel_vehiculo").val(vehiculo.id).trigger("change");
        $(".select2Remision").select2({
          dropdownParent: $(
            "#formulario-remision"
          ),
        });
      });
    },
    actualizarConductores(conductor) {
      this.conductores.push(conductor);
      this.$nextTick(() => {
        $("#sel_conductor").val(conductor.id).trigger("change");
        $(".select2Remision").select2({
          dropdownParent: $(
            "#formulario-remision"
          ),
        });
      });
    },
    NuevaTransportadora() {
      this.$refs.modalTransportadora.NuevaTransportadora();
    },
    NuevoConductor() {
      this.$refs.modalConductor.NuevoConductor();
    },
    NuevoVehiculo() {
      this.$refs.modalVehiculo.Nuevo();
    },
    async DescargarPDFRemision() {
      window.scrollTo(0, 0);
      await this.$nextTick();
      let encabezado = this.registroFormulario;
      let detalles = this.remisionesLines;
      if (!encabezado) return;

      // Sin código no se imprime: antes se caía a '001' y salían PDFs con un número que no era el suyo.
      const codigoRemision = String(encabezado.codigo ?? '').trim();
      if (codigoRemision === '') {
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: "La remisión no tiene código asignado, por lo que no se puede generar el PDF. Guarde la remisión e inténtelo de nuevo; si el problema persiste contacte al administrador del sistema.",
        });
        return;
      }

      const ROWS_PER_PAGE = 14; // Máximo 24 filas por página
      const fechaHoy = new Date().toLocaleDateString('es-CO');
      const fileName = `REMISION_${codigoRemision}_${encabezado.consecutivo_radicado || ''}_${encabezado.nombre_obra || ''}.pdf`;

      const obetenerCantidadArticulos = (piezas) => {
        let cantidad = 0;
        piezas.forEach(pieza => {
          if (Array.isArray(pieza.etiquetas)) {
            pieza.etiquetas.forEach(etiqueta => {
              // Tomar cantidad, si es null, undefined o vacía tomar como 1
              let cant = parseInt(etiqueta.cantidad);
              if (isNaN(cant) || cant == null || cant === "") {
                cant = 1;
              }
              cantidad += cant;
            });
          }
        });
        return cantidad;
      };

      const obtenerTiposEtiquetas = (piezas) => {
        const conteoTipos = {};

        piezas.forEach(pieza => {
          if (Array.isArray(pieza.etiquetas)) {
            pieza.etiquetas.forEach(etiqueta => {
              const id = etiqueta.id_tipo_etiqueta;
              const nombre = etiqueta.tipo_etiqueta;
              if (id && nombre) {
                if (!conteoTipos[id]) {
                  conteoTipos[id] = { nombre, cantidad: 0 };
                }
                let cant = parseInt(etiqueta.cantidad);
                if (isNaN(cant) || cant == null || cant === "") {
                  cant = 1;
                }
                conteoTipos[id].cantidad += cant;
              }
            });
          }
        });

        // Devolver el string como "3 HOJAS - 2 MARCOS"
        return Object.values(conteoTipos)
          .map(tipo => `${tipo.cantidad} ${tipo.nombre}`)
          .join(' - ');
      };

      const obtenerObservacionesEtiquetas = () => {
        let observaciones = '';
        detalles.forEach(detalle => {
          detalle.piezas.forEach(pieza => {
            pieza.etiquetas.forEach(etiqueta => {
              if (etiqueta.observaciones) {
                observaciones += ' // ' + etiqueta.observaciones;
              }
            });
          });
        });
        return observaciones;
      };

      const construirEncabezado = (numPagina, totalPaginas) => `
        <div>
          <table style="width: 100%; border-collapse: collapse; border: 2px solid black; margin-bottom: 5px;">
            <tr>
              <td style="width: 25%; border: 1px solid black; text-align: center; padding: 10px;">
                <img src="/build/images/ventanar_logo_2.png" style="width: 130px;">
              </td>
              <td style="width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; text-align: center; font-weight: bold; font-size: 16px; color: black !important;">
                REMISIÓN DE DESPACHO <br> Nº ${codigoRemision}
              </td>
              <td style="width: 25%; border: 1px solid black; font-size: 10px; padding: 0;">
                <table style="width: 100%; border-collapse: collapse;">
                  <tr><td style="border-bottom: 1px solid black; border-right: 1px solid black; padding: 4px; color: black !important;"><strong>CÓDIGO:</strong></td><td style="border-bottom: 1px solid black; text-align: center; color: black !important;">F-DES-003</td></tr>
                  <tr><td style="border-bottom: 1px solid black; border-right: 1px solid black; padding: 4px; color: black !important;"><strong>VERSIÓN:</strong></td><td style="border-bottom: 1px solid black; text-align: center; color: black !important;">07</td></tr>
                  <tr><td style="padding: 4px; border-right: 1px solid black; color: black !important;"><strong>FECHA:</strong></td><td style="text-align: center; color: black !important;">05-03-2024</td></tr>
                </table>
              </td>
            </tr>
          </table>

          <table style="width: 100%; border-collapse: collapse; border: 2px solid black; font-size: 10px; margin-bottom: 5px;">
            <tr>
              <td style="width: 15%; background-color: #f5f5f5; border: 1px solid black; padding: 3px; font-weight: bold; color: black !important;">OBRA</td>
              <td style="width: 45%; border-bottom: 1px solid black; border-right: 1px solid black; border-top: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.nombre_obra || ''}</td>
              <td style="width: 15%; background-color: #f5f5f5; border-bottom: 1px solid black; border-right: 1px solid black; border-top: 1px solid black; solid black; padding: 3px; font-weight: bold; color: black !important;">FECHA</td>
              <td style="width: 25%; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; solid black; padding: 3px; color: black !important;">${ this.convertirFechaMostrar(encabezado.fecha)}</td>
            </tr>
            <tr>
              <td style="background-color: #f5f5f5; border-left: 1px solid black; border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; font-weight: bold; color: black !important;">CÓDIGO OBRA</td>
              <td style="border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.consecutivo_radicado || ''}</td>
              <td style="background-color: #f5f5f5;  border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; font-weight: bold; color: black !important;">CIUDAD</td>
              <td style="border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.ciudad || ''}</td>
            </tr>
            <tr>
              <td style="background-color: #f5f5f5;  border-left: 1px solid black; border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; font-weight: bold; color: black !important;">DIRECCIÓN</td>
              <td style="border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.direccion || ''}</td>
              <td style="background-color: #f5f5f5; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; font-weight: bold; color: black !important;">CONDUCTOR</td>
              <td style="border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; color: black !important;">${encabezado.nombre_conductor || ''} ${encabezado.apellido_conductor || ''}</td>
            </tr>
            <tr>
              <td style="background-color: #f5f5f5; border-left: 1px solid black; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; font-weight: bold; color: black !important;">TRANSPORTADORA</td>
              <td style="border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.nombre_transportadora || ''}</td>
              <td style="background-color: #f5f5f5; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; font-weight: bold; color: black !important;">PLACAS VEHÍCULO</td>
              <td style="border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.placa_vehiculo || ''}</td>
            </tr>
            <tr>
              <td colspan="3" style="background-color: #f5f5f5; border-left: 1px solid black; border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; font-weight: bold; text-align: center; color: black !important;">NÚMERO SELLO SEGURIDAD</td>
              <td style="border-bottom: 1px solid black; border-right: 1px solid black;  solid black; padding: 3px; color: black !important;">${encabezado.sello_seguridad || ''}</td>
            </tr>
          </table>
        </div>
      `;

      const construirTabla = (filas) => {
        const filasHTML = filas.map(d => `
          <tr style="height: 22px;">
            <td style="border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black; text-align: center; font-size: 10px; padding: 3px; color: black !important;">${d.orden_produccion || ''}</td>
            <td style="border-right: 1px solid black; border-bottom: 1px solid black; padding: 3px; font-size: 10px; text-align: center; color: black !important;">${d.descripcion || ''}</td>
            <td style="border-right: 1px solid black; border-bottom: 1px solid black; text-align: center; font-size: 10px; padding: 5px; color: black !important;">${d.piezas.length || ''}</td>
            <td style="border-right: 1px solid black; border-bottom: 1px solid black; text-align: center; font-size: 10px; padding: 5px; color: black !important;">${ obetenerCantidadArticulos(d.piezas) || ''}</td>
            <td style="border-right: 1px solid black; border-bottom: 1px solid black; text-align: center; font-size: 10px; padding: 3px; color: black !important;">${ obtenerTiposEtiquetas(d.piezas) || ''}</td>
          </tr>
        `).join('');
        // NO rellenar filas vacías: solo mostrar tantas filas como detalles haya en la página
        return `
          <table style="width: 100%; border-collapse: collapse; border: 2px solid black;">
            <thead>
              <tr style="background-color: #f5f5f5; color: black; font-weight: bold;">
                <th style="width: 15%; border-left: 1px solid black; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; padding: 3px; text-align: center; font-size: 10px;">OP</th>
                <th style="width: 40%; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; padding: 3px; text-align: center; font-size: 10px;">DESCRIPCIÓN</th>
                <th style="width: 7%; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; padding: 3px; text-align: center; font-size: 10px;">CANT</th>
                <th style="width: 10%; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; padding: 3px; text-align: center; font-size: 10px;">CANT ART</th>
                <th style="width: 38%; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; padding: 3px; text-align: center; font-size: 10px;">ARTICULOS</th>
              </tr>
            </thead>
            <tbody>${filasHTML}</tbody>
          </table>
        `;
      };

      const construirHeaderRepetido = (numPagina, totalPaginas) => `
        <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; margin-bottom:10px; align-items: center; border-bottom: 1px solid black;">
          <div style="text-align: left;">
            <p style="margin: 0;">Remisión: ${encabezado.codigo || ''}</p>
          </div>
          <div style="text-align: center; flex-grow: 1;">
            <p style="margin: 0; margin-left: 80px;">Página: ${numPagina} de ${totalPaginas}</p>
          </div>
          <div style="text-align: right;">
            <p style="margin: 0;">Fecha de generación: ${new Date().toLocaleDateString('es-CO')}</p>
          </div>
        </div>
      `;

      const construirFooterRepetido = () => `
        <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
          <div style="text-align: left;">
            <p style="margin: 0;">Documento generado automáticamente</p>
          </div>
          <div style="text-align: right;">
            <p style="margin: 0;">Skala - Sodeker SAS</p>
          </div>
        </div>
      `;

      const construirPieDePagina = (encabezado) => `
        <div style="margin-top: 5px; font-family: Arial, sans-serif;">
          <div style="border: 1px solid black; padding: 2px; font-size: 9px; margin-bottom: 5px;">
            <strong>OBSERVACIONES:</strong>
            <div style="height: 50px; color: black !important;">${encabezado.observaciones + obtenerObservacionesEtiquetas() || obtenerObservacionesEtiquetas()}</div>
          </div>
          <table style="width: 100%; border-collapse: collapse; border: 2px solid black; font-size: 11px; margin-bottom: 5px;">
            <tr>
              <td style="width: 70%; border: 1px solid black; font-weight: bold; padding: 4px; color: black !important;">ESTA MERCANCÍA SE VALORIZA EN:</td>
              <td style="width: 30%; text-align: right; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; solid black; padding: 5px; color: black !important;">$${ this.FormatearNumeroMostrar(encabezado.valor) || ''}</td>
            </tr>
          </table>
          <div style="border: 1px solid black; padding: 3px; font-size: 8px; text-align: justify; margin-bottom: 5px;">
            <strong>NOTA: Cualquier inconsistencia en cantidad y calidad,</strong> informar en el momento del descargue de la mercancía, de lo contrario la transportadora no responde.  Así mismo, si la mercancía es transportada por la empresa las inconsistencias deben ser reportadas a despachos con un tiempo NO MAYOR DE 48 HORAS, del cual la responsabilidad es de quién recibe la mercancía.</strong>
          </div>
          <table style="width: 100%; border-collapse: collapse; border: 2px solid black; font-size: 9px; text-align: center;">
              <tr style="height: 50px;">
                  <td style="width: 33%; border: 1px solid black; vertical-align: bottom; padding-bottom: 5px; color: black !important;">
                      <div style="text-transform: uppercase; font-weight: normal; margin-bottom: 15px; font-size: 10px; padding-top: 10px;">
                          ${encabezado.nombre_usuario_crea || ''}
                      </div>
                      <strong>DESPACHADO POR:</strong>
                  </td>

                  <td style="width: 33%; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; vertical-align: bottom; padding-bottom: 5px; color: black !important;">
                      <div style="text-transform: uppercase; font-weight: normal; margin-bottom: 15px; font-size: 10px; padding-top: 10px;">
                          
                      </div>
                      <strong>TRANSPORTADO POR:</strong>
                  </td>

                  <td style="width: 34%; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; vertical-align: bottom; padding-bottom: 5px; color: black !important;">
                      <div style="text-transform: uppercase; font-weight: normal; margin-bottom: 15px; font-size: 10px; padding-top: 10px;">
                        
                      </div>
                      <strong>RECIBIDO POR:</strong>
                  </td>

              </tr>
          </table>
          <div style="text-align: center; font-size: 8px; margin-top: 5px; color: black !important;">
            <strong>BUCARAMANGA (Fabrica): Cra. 17 No. 59 – 51.  int. 2 Autopista Chimita - Palenque PBX: (/7) 6898007.
              <strong>BOGOTA: Autopista Medellín (Calle 80) KM1 Vía Siberia Centro Empresarial los Robles No 12 .  PBX: (1) 8759215
              www.ventanar.com					</strong>
          </div>
        </div>
      `;

      // --- Proceso de Generación ---
      let chunks = [];
      for (let i = 0; i < detalles.length; i += ROWS_PER_PAGE) {
        chunks.push(detalles.slice(i, i + ROWS_PER_PAGE));
      }
      if (chunks.length === 0) chunks.push([]); // si no hay detalles, agrega una página vacía

      const contenedor = document.createElement("div");
      contenedor.style.width = "95%";
      contenedor.style.margin = "0 auto";
      contenedor.style.boxSizing = "border-box";
      contenedor.style.padding = "0";

      // Todas las páginas tendrán encabezado y pie
      chunks.forEach((bloque, idx) => {
        const pagina = document.createElement("div");
      
        const esPrimeraPagina = idx === 0;
        const esUltimaPagina = idx === chunks.length - 1;
        const numeroPagina = idx + 1;
        const totalPaginas = chunks.length;
      
        pagina.innerHTML = `
          
          ${construirHeaderRepetido(numeroPagina, totalPaginas)}
      
          ${esPrimeraPagina ? construirEncabezado(numeroPagina, totalPaginas) : ""}
      
          ${construirTabla(bloque)}
      
          ${esUltimaPagina ? construirPieDePagina(encabezado) : ""}
      
          ${construirFooterRepetido()}
      
        `;
      
        if (!esUltimaPagina) {
          pagina.style.pageBreakAfter = "always";
        }
      
        contenedor.appendChild(pagina);
      });

      const opt = {
          margin: [8, 4, 8, 8],
          filename: fileName,
          image: { type: "jpeg", quality: 0.98 },
          html2canvas: { scale: 1.8, scrollY: 0, useCORS: true },
          jsPDF: {
              unit: "mm",
              format: "letter",
              orientation: "portrait",
          },
          pagebreak: { mode: ["css", "legacy"] },
      };

      try {
        // Generar el PDF como blob
        const pdfBlob = await html2pdf().set(opt).from(contenedor).output('blob');
        const pdfFile = new File([pdfBlob], fileName, { type: 'application/pdf' });

        // 1. Descargar en el navegador
        const url = URL.createObjectURL(pdfBlob);
        const a = document.createElement('a');
        a.href = url;
        a.download = fileName;
        a.click();
        URL.revokeObjectURL(url);

        // 2. Guardar en carpeta radicado mediante la petición
        await this.CrearAdjuntoRemisionCarpetaRadicado(pdfFile);
      } catch (error) {
        console.error("Error al generar, descargar o guardar el PDF:", error);
        throw error;
      }
    },

    
    // async GuardarPDFRemision() {
    //   console.log("GuardarPDFRemision");
      
    //   window.scrollTo(0, 0);
    //   await this.$nextTick();
    //   let encabezado = this.registroFormulario;
    //   let detalles = this.remisionesLines;
    //   console.log(detalles);
      
    //   if (!encabezado) return;

    //   const ROWS_PER_PAGE = 23; // Máximo 24 filas por página
    //   const fechaHoy = new Date().toLocaleDateString('es-CO');
    //   const fileName = `REMISION_${encabezado.codigo || '001'}_${encabezado.consecutivo_radicado || ''}_${encabezado.nombre_obra || ''}.pdf`;

    //   const obetenerCantidadArticulos = (piezas) => {
    //     let cantidad = 0;
    //     piezas.forEach(pieza => {
    //       if (Array.isArray(pieza.etiquetas)) {
    //         pieza.etiquetas.forEach(etiqueta => {
    //           // Tomar cantidad, si es null, undefined o vacía tomar como 1
    //           let cant = parseInt(etiqueta.cantidad);
    //           if (isNaN(cant) || cant == null || cant === "") {
    //             cant = 1;
    //           }
    //           cantidad += cant;
    //         });
    //       }
    //     });
    //     return cantidad;
    //   };

    //   const obtenerTiposEtiquetas = (piezas) => {
    //     const conteoTipos = {};
    //     console.log(piezas);


    //     piezas.forEach(pieza => {
    //       if (Array.isArray(pieza.etiquetas)) {
    //         console.log(pieza.etiquetas);
    //         pieza.etiquetas.forEach(etiqueta => {
    //           const id = etiqueta.id_tipo_etiqueta;
    //           const nombre = etiqueta.tipo_etiqueta;
    //           if (id && nombre) {
    //             if (!conteoTipos[id]) {
    //               conteoTipos[id] = { nombre, cantidad: 0 };
    //             }
    //             let cant = parseInt(etiqueta.cantidad);
    //             if (isNaN(cant) || cant == null || cant === "") {
    //               cant = 1;
    //             }
    //             conteoTipos[id].cantidad += cant;
    //           }
    //         });
    //       }
    //       console.log(conteoTipos);
    //     });

    //     // Devolver el string como "3 HOJAS - 2 MARCOS"
    //     return Object.values(conteoTipos)
    //       .map(tipo => `${tipo.cantidad} ${tipo.nombre}`)
    //       .join(' - ');
    //   };

    //   const obtenerObservacionesEtiquetas = () => {
    //     let observaciones = '';
    //     detalles.forEach(detalle => {
    //       detalle.piezas.forEach(pieza => {
    //         pieza.etiquetas.forEach(etiqueta => {
    //           if (etiqueta.observaciones) {
    //             observaciones += ' // ' + etiqueta.observaciones;
    //           }
    //         });
    //       });
    //     });
    //     return observaciones;
    //   };

    //   const construirEncabezado = (numPagina, totalPaginas) => `
    //     <div>
    //       <table style="width: 100%; border-collapse: collapse; border: 2px solid black; margin-bottom: 5px;">
    //         <tr>
    //           <td style="width: 25%; border: 1px solid black; text-align: center; padding: 10px;">
    //             <img src="/build/images/ventanar_logo_2.png" style="width: 130px;">
    //           </td>
    //           <td style="width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; text-align: center; font-weight: bold; font-size: 16px; color: black !important;">
    //             REMISIÓN DE DESPACHO <br> Nº ${encabezado.codigo || '001'}
    //           </td>
    //           <td style="width: 25%; border: 1px solid black; font-size: 10px; padding: 0;">
    //             <table style="width: 100%; border-collapse: collapse;">
    //               <tr><td style="border-bottom: 1px solid black; border-right: 1px solid black; padding: 4px; color: black !important;"><strong>CÓDIGO:</strong></td><td style="border-bottom: 1px solid black; text-align: center; color: black !important;">F-DES-003</td></tr>
    //               <tr><td style="border-bottom: 1px solid black; border-right: 1px solid black; padding: 4px; color: black !important;"><strong>VERSIÓN:</strong></td><td style="border-bottom: 1px solid black; text-align: center; color: black !important;">07</td></tr>
    //               <tr><td style="padding: 4px; border-right: 1px solid black; color: black !important;"><strong>FECHA:</strong></td><td style="text-align: center; color: black !important;">05-03-2024</td></tr>
    //             </table>
    //           </td>
    //         </tr>
    //       </table>

    //       <table style="width: 100%; border-collapse: collapse; border: 2px solid black; font-size: 10px; margin-bottom: 5px;">
    //         <tr>
    //           <td style="width: 15%; background-color: #f5f5f5; border: 1px solid black; padding: 3px; font-weight: bold; color: black !important;">OBRA</td>
    //           <td style="width: 45%; border-bottom: 1px solid black; border-right: 1px solid black; border-top: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.nombre_obra || ''}</td>
    //           <td style="width: 15%; background-color: #f5f5f5; border-bottom: 1px solid black; border-right: 1px solid black; border-top: 1px solid black; solid black; padding: 3px; font-weight: bold; color: black !important;">FECHA</td>
    //           <td style="width: 25%; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; solid black; padding: 3px; color: black !important;">${ this.convertirFechaMostrar(encabezado.fecha)}</td>
    //         </tr>
    //         <tr>
    //           <td style="background-color: #f5f5f5; border-left: 1px solid black; border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; font-weight: bold; color: black !important;">CÓDIGO OBRA</td>
    //           <td style="border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.consecutivo_radicado || ''}</td>
    //           <td style="background-color: #f5f5f5;  border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; font-weight: bold; color: black !important;">CIUDAD</td>
    //           <td style="border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.ciudad || ''}</td>
    //         </tr>
    //         <tr>
    //           <td style="background-color: #f5f5f5;  border-left: 1px solid black; border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; font-weight: bold; color: black !important;">DIRECCIÓN</td>
    //           <td style="border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.direccion || ''}</td>
    //           <td style="background-color: #f5f5f5; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; font-weight: bold; color: black !important;">CONDUCTOR</td>
    //           <td style="border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; color: black !important;">${encabezado.nombre_conductor || ''} ${encabezado.apellido_conductor || ''}</td>
    //         </tr>
    //         <tr>
    //           <td style="background-color: #f5f5f5; border-left: 1px solid black; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; font-weight: bold; color: black !important;">TRANSPORTADORA</td>
    //           <td style="border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.nombre_transportadora || ''}</td>
    //           <td style="background-color: #f5f5f5; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; font-weight: bold; color: black !important;">PLACAS VEHÍCULO</td>
    //           <td style="border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; color: black !important;">${encabezado.placa_vehiculo || ''}</td>
    //         </tr>
    //         <tr>
    //           <td colspan="3" style="background-color: #f5f5f5; border-left: 1px solid black; border-bottom: 1px solid black; border-right: 1px solid black; solid black; padding: 3px; font-weight: bold; text-align: center; color: black !important;">NÚMERO SELLO SEGURIDAD</td>
    //           <td style="border-bottom: 1px solid black; border-right: 1px solid black;  solid black; padding: 3px; color: black !important;">${encabezado.sello_seguridad || ''}</td>
    //         </tr>
    //       </table>
    //     </div>
    //   `;

    //   const construirTabla = (filas) => {
    //     const filasHTML = filas.map(d => `
    //       <tr style="height: 22px;">
    //         <td style="border-left: 1px solid black; border-right: 1px solid black; border-bottom: 1px solid black; text-align: center; font-size: 11px; padding: 3px; color: black !important;">${d.orden_produccion || ''}</td>
    //         <td style="border-right: 1px solid black; border-bottom: 1px solid black; padding: 3px; font-size: 11px; text-align: center; color: black !important;">${d.descripcion || ''}</td>
    //         <td style="border-right: 1px solid black; border-bottom: 1px solid black; text-align: center; font-size: 11px; padding: 5px; color: black !important;">${d.piezas.length || ''}</td>
    //         <td style="border-right: 1px solid black; border-bottom: 1px solid black; text-align: center; font-size: 11px; padding: 5px; color: black !important;">${ obetenerCantidadArticulos(d.piezas) || ''}</td>
    //         <td style="border-right: 1px solid black; border-bottom: 1px solid black; text-align: center; font-size: 11px; padding: 3px; color: black !important;">${ obtenerTiposEtiquetas(d.piezas) || ''}</td>
    //       </tr>
    //     `).join('');
    //     // NO rellenar filas vacías: solo mostrar tantas filas como detalles haya en la página
    //     return `
    //       <table style="width: 100%; border-collapse: collapse; border: 2px solid black;">
    //         <thead>
    //           <tr style="background-color: #f5f5f5; color: black; font-weight: bold;">
    //             <th style="width: 15%; border-left: 1px solid black; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; padding: 3px; text-align: center; font-size: 10px;">OP</th>
    //             <th style="width: 40%; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; padding: 3px; text-align: center; font-size: 10px;">DESCRIPCIÓN</th>
    //             <th style="width: 7%; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; padding: 3px; text-align: center; font-size: 10px;">CANT</th>
    //             <th style="width: 10%; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; padding: 3px; text-align: center; font-size: 10px;">CANT ART</th>
    //             <th style="width: 38%; border-right: 1px solid black; border-top: 1px solid black; border-bottom: 1px solid black; padding: 3px; text-align: center; font-size: 10px;">ARTICULOS</th>
    //           </tr>
    //         </thead>
    //         <tbody>${filasHTML}</tbody>
    //       </table>
    //     `;
    //   };

    //   const construirPieDePagina = (encabezado) => `
    //     <div style="margin-top: 5px; font-family: Arial, sans-serif;">
    //       <div style="border: 1px solid black; padding: 2px; font-size: 9px; margin-bottom: 5px;">
    //         <strong>OBSERVACIONES:</strong>
    //         <div style="height: 50px; color: black !important;">${encabezado.observaciones + obtenerObservacionesEtiquetas() || obtenerObservacionesEtiquetas()}</div>
    //       </div>
    //       <table style="width: 100%; border-collapse: collapse; border: 2px solid black; font-size: 11px; margin-bottom: 5px;">
    //         <tr>
    //           <td style="width: 70%; border: 1px solid black; font-weight: bold; padding: 4px; color: black !important;">ESTA MERCANCÍA SE VALORIZA EN:</td>
    //           <td style="width: 30%; text-align: right; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; solid black; padding: 5px; color: black !important;">$${ this.FormatearNumeroMostrar(encabezado.valor) || ''}</td>
    //         </tr>
    //       </table>
    //       <div style="border: 1px solid black; padding: 3px; font-size: 8px; text-align: justify; margin-bottom: 5px;">
    //         <strong>NOTA: Cualquier inconsistencia en cantidad y calidad,</strong> informar en el momento del descargue de la mercancía, de lo contrario la transportadora no responde.  Así mismo, si la mercancía es transportada por la empresa las inconsistencias deben ser reportadas a despachos con un tiempo NO MAYOR DE 48 HORAS, del cual la responsabilidad es de quién recibe la mercancía.</strong>
    //       </div>
    //       <table style="width: 100%; border-collapse: collapse; border: 2px solid black; font-size: 9px; text-align: center;">
    //           <tr style="height: 50px;">
    //               <td style="width: 33%; border: 1px solid black; vertical-align: bottom; padding-bottom: 5px; color: black !important;">
    //                   <div style="text-transform: uppercase; font-weight: normal; margin-bottom: 15px; font-size: 10px; padding-top: 10px;">
    //                       ${encabezado.nombre_usuario_crea || ''}
    //                   </div>
    //                   <strong>DESPACHADO POR:</strong>
    //               </td>

    //               <td style="width: 33%; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; vertical-align: bottom; padding-bottom: 5px; color: black !important;">
    //                   <div style="text-transform: uppercase; font-weight: normal; margin-bottom: 15px; font-size: 10px; padding-top: 10px;">
                          
    //                   </div>
    //                   <strong>TRANSPORTADO POR:</strong>
    //               </td>

    //               <td style="width: 34%; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; vertical-align: bottom; padding-bottom: 5px; color: black !important;">
    //                   <div style="text-transform: uppercase; font-weight: normal; margin-bottom: 15px; font-size: 10px; padding-top: 10px;">
                        
    //                   </div>
    //                   <strong>RECIBIDO POR:</strong>
    //               </td>

    //           </tr>
    //       </table>
    //       <div style="text-align: center; font-size: 8px; margin-top: 5px; color: black !important;">
    //         <strong>BUCARAMANGA (Fabrica): Cra. 17 No. 59 – 51.  int. 2 Autopista Chimita - Palenque PBX: (/7) 6898007.
    //           <strong>BOGOTA: Autopista Medellín (Calle 80) KM1 Vía Siberia Centro Empresarial los Robles No 12 .  PBX: (1) 8759215
    //           www.ventanar.com					</strong>
    //       </div>
    //     </div>
    //   `;

    //   // --- Proceso de Generación ---
    //   let chunks = [];
    //   for (let i = 0; i < detalles.length; i += ROWS_PER_PAGE) {
    //     chunks.push(detalles.slice(i, i + ROWS_PER_PAGE));
    //   }
    //   if (chunks.length === 0) chunks.push([]); // si no hay detalles, agrega una página vacía

    //   const contenedor = document.createElement("div");
    //   contenedor.style.width = "95%";
    //   contenedor.style.margin = "0 auto";
    //   contenedor.style.boxSizing = "border-box";
    //   contenedor.style.padding = "0";

    //   // Todas las páginas tendrán encabezado y pie
    //   chunks.forEach((bloque, idx) => {
    //     const pagina = document.createElement("div");
    //     pagina.innerHTML = `
    //       ${construirEncabezado(idx + 1, chunks.length)}
    //       ${construirTabla(bloque)}
    //       ${construirPieDePagina(encabezado)}
    //     `;
    //     if (idx < chunks.length - 1) {
    //       pagina.style.pageBreakAfter = "always";
    //     }
    //     contenedor.appendChild(pagina);
    //   });

    //   const opt = {
    //       margin: [8, 4, 8, 8],
    //       filename: fileName,
    //       image: { type: "jpeg", quality: 0.98 },
    //       html2canvas: { scale: 1.8, scrollY: 0, useCORS: true },
    //       jsPDF: {
    //           unit: "mm",
    //           format: "letter",
    //           orientation: "portrait",
    //       },
    //       pagebreak: { mode: ["css", "legacy"] },
    //   };

    //   // --- CAMBIO AQUÍ: No usamos .save() ---
    //     try {
    //       // Generar el PDF como un BLOB (Binary Large Object)
    //       const pdfBlob = await html2pdf().set(opt).from(contenedor).output('blob');

    //       // Convertir el Blob en un objeto File (para simular un input file)
    //       const pdfFile = new File([pdfBlob], fileName, { type: 'application/pdf' });

    //       // Llamamos a la función de guardado pasando el archivo generado
    //       await this.CrearAdjuntoRemisionCarpetaRadicado(pdfFile);

    //   } catch (error) {
    //       console.error("Error al generar o guardar el PDF:", error);
    //       throw error;
    //   }
    // },
    CrearAdjuntoRemisionCarpetaRadicado(archivoGenerado = null) {
        if (!archivoGenerado) return;

        // 1. Obtenemos los IDs y nos aseguramos de que sean Strings
        const idsUnicos = [...new Set((this.remisionesLines || [])
        .map(line => String(line.id_orden_produccion)))]; // Convertimos cada ID a "string"

        // 2. IMPORTANTE: Convertimos el array a formato JSON string ["1","2","3"]
        // Esto es lo que evita el error en Laravel
        const idOrdenFormateado = JSON.stringify(idsUnicos);
    
        // 1. Datos que irán al campo "data" (JSON)
        let datosParaDataField = {
            idTipoDocumento: 9,
            idRadicacion: this.registroFormulario.id_radicado,
            idOrden: idOrdenFormateado
        };
    
        /**
         * EXPLICACIÓN DEL TRUCO:
         * Como 'ajax_archivos_multiples_peticion' crea su propio FormData y busca un ID,
         * pero nosotros ya tenemos el archivo, vamos a hacer una pequeña "trampa".
         * En lugar de usar la función global que busca un input file, usaremos 
         * directamente axios para tener control total del archivo generado.
         */
    
        let formData = new FormData();
        
        // Agregamos el archivo que generamos por código
        formData.append("files[]", archivoGenerado);
        
        // Agregamos los datos en formato JSON como espera el backend
        formData.append("data", JSON.stringify(datosParaDataField));
    
        // Devolvemos la promesa para que el llamador pueda await y saber cuándo terminó la subida
        return axios.post("CrearAdjuntoRemisionCarpetaRadicado", formData)
            .then((respuesta) => {
                let datos = respuesta.data;
                if (datos.Tipo == "success") {
                    console.log("Remisión PDF guardada con éxito");
                } else {
                    console.error("Error:", datos.Respuesta);
                    return Promise.reject(new Error(datos.Respuesta || "Error al guardar el PDF"));
                }
            })
            .catch((error) => {
                console.error("Error en la petición al guardar PDF:", error);
                throw error;
            });
    },
    PausarRemision(){
      this.GuardarRemision();
      $("#formulario-remision").css('display', 'none');
      $("#listado-principal").css('display', 'block');
      $("#listado-ordenes-produccion-radicados").css('display', 'none');
      this.ListarRemisiones();
      Swal.fire({
        icon: "success",
        title: "Éxito",
        text: "Remisión pausada correctamente.",
        timer: 1500
      });
    },
    AbrirModalAnularEtiquetas(ordenProduccion, idOrdenProduccion){
      this.registroOrdenProduccion.id = idOrdenProduccion;
      this.registroOrdenProduccion.orden_produccion = ordenProduccion;
      this.registroOrdenProduccion.novedades = '';
      let registro = {
        id_orden_produccion: idOrdenProduccion,
      };
      vue_global.ajax_peticion("ListarEtiquetasOrdenProduccion", registro, [
        (respuesta) => {
          this.etiquetasOrdenProduccion = respuesta.etiquetas;
          $("#modalAnularEtiquetas").modal("show");
          this.todos_seleccionados_piezas = true;
        },
      ]);
    },
    AnularEtiquetas(){
      // verificar si novedades es requerido
      if(this.registroOrdenProduccion.novedades == ''){
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "Por favor, ingrese las novedades.",
        });
        return false;
      }
      // verificar si etiquetasOrdenProduccion tiene elementos
      if(this.etiquetasOrdenProduccion.length == 0){
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "No hay etiquetas para anular.",
        });
        return false;
      }
      // tomar el id de todas las etiquetas que tengan check=true
      // La estructura es un array de piezas y dentro de cada pieza un array de etiquetas
      let ids_etiquetas = [];
      this.etiquetasOrdenProduccion.forEach(pieza => {
        if (pieza.etiquetas && pieza.etiquetas.length) {
          pieza.etiquetas.forEach(etiqueta => {
            if (etiqueta.check) {
              ids_etiquetas.push(etiqueta.id);
            }
          });
        }
      });
      if(ids_etiquetas.length == 0){
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "No hay etiquetas seleccionadas para anular.",
        });
        return false;
      }
      // mostrar alerta de confirmacion
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons.fire({
        title: "¡Alerta!",
        text: "¿Está seguro que desea anular las etiquetas seleccionadas?",
        icon: "warning",
        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: "Sí, anular!",
        cancelButtonText: "No, cancelar!",
        reverseButtons: true,
      }).then((result) => {
        if(result.isConfirmed){
         
          // enviar las etiquetas a anulars
          let registro = {
            id_orden_produccion: this.registroOrdenProduccion.id,
            novedades: this.registroOrdenProduccion.novedades,
            ids_etiquetas: ids_etiquetas,
            id_remision: this.registroFormulario.id || null,
          };
          vue_global.ajax_peticion("AnularEtiquetasOrdenProduccion", registro, [
            (respuesta) => {
              Swal.fire({
                icon: respuesta.Tipo,
                title: respuesta.Titulo,
                text: respuesta.Respuesta,
                timer: 1500,
              });
              if(respuesta.Tipo == "success"){
                $("#modalAnularEtiquetas").modal("hide");
                //Buscar la orden de produccion y actualizar la cantidad_piezas_pendientes
                if (this.ordenes_produccion_radicados.length > 0) {
                  let ordenProduccion = this.ordenes_produccion_radicados.find(orden => orden.id == this.registroOrdenProduccion.id);
                  if(ordenProduccion){
                    ordenProduccion.cantidad_piezas_pendientes = respuesta.cantidad_piezas_pendientes || 0;
                  } 
                }
                if (respuesta.remisiones_lines) {
                  this.remisionesLines = respuesta.remisiones_lines;
                  this.$nextTick(() => {
                    // ordenar por orden_produccion
                    this.remisionesLines.sort((a, b) => a.orden_produccion - b.orden_produccion);
                    //ordenar por pieza las remisiones lines
                    this.remisionesLines.forEach(remision => {
                      remision.piezas.sort((a, b) => a.pieza - b.pieza);
                    });
                  });
                }
              }
            }
          ]);
        }
      });
    },
    SeleccionarPieza(pieza){;
      this.$nextTick(() => {
        pieza.etiquetas.forEach(etiqueta => {
          etiqueta.check = pieza.check;
        });
        // verificar si todas las piezas tienen check=true
        let piezas = this.etiquetasOrdenProduccion.filter(pieza => pieza.check == true);
        this.todos_seleccionados_piezas = piezas.length == this.etiquetasOrdenProduccion.length;
      });
    },
    SeleccionarEtiqueta(etiqueta, pieza){
      this.$nextTick(() => {
        // verificar si todas las etiquetas de la pieza tienen check=true
        let etiquetas = pieza.etiquetas.filter(etiqueta => etiqueta.check);
        if(etiquetas.length == pieza.etiquetas.length){
          pieza.check = true;
        } else {
          pieza.check = false;
        }
        // verificar si todas las piezas tienen check=true
        let piezas = this.etiquetasOrdenProduccion.filter(pieza => pieza.check == true);
        this.todos_seleccionados_piezas = piezas.length == this.etiquetasOrdenProduccion.length;
      });
    },
    SeleccionarTodasPiezas(){
      this.$nextTick(() => {
        this.etiquetasOrdenProduccion.forEach(pieza => {
          pieza.check = this.todos_seleccionados_piezas;
          pieza.etiquetas.forEach(etiqueta => {
            etiqueta.check = this.todos_seleccionados_piezas;
          });
        });
      });
    },
  },
  mounted() {
    this.ListarContratos();
    this.ListarTransportadoras();
    this.ListarConductores();
    this.ListarVehiculos();
    this.ListarControlDespachos();
    this.ListarRemisiones();
    this.ListarDatosFiltro();
    this.esDispositivoMovil();
    this.$nextTick(() => {
      $("#layout-wrapper").css("display", "");
      $("#cargando-skala").css("display", "none");
    });
    },
  });