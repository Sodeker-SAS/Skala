var vue_control_pintura = new Vue({
  el: "#app",
  data: {
    ordenes_produccion: [],
    ordenes_produccionold: [],
    obras: [],
    control_pintura_lines: [],
    ordenes_produccion_seleccionadas: [],
    todos_check: false,
    cantidad_seleccionados: 0,
    mostrarSeleccionados: false,
    registro: {
      fecha: "",
      hora: "",
      nombre_elaboro: "",
      consecutivo: "",
      estado: 1,
      id_control_pintura: 0,
    },
    vistaActual: "agrupado",
    control_pintura_agrupado: [],
    control_pintura_detallado: [],
    btnMostrar: "",
    registroDetalle: {
      acabado_inicial: "",
      acabado_requerido: "",
      cantidad_alistada: "",
      consecutivo_radicado: "",
      id: 0,
      id_control_pintura: 0,
      id_orden_produccion: 0,
      kg_total: "",
      m2_total: 0,
      m2_unidad: "",
      medida: "",
      nombre_obra: "",
      observaciones: "",
      orden_produccion: "",
      referencia_perfil: "",
      estado_pintura: null,
      estado_almacen: null,
    },
    estadosActividadClass: {
      creado: "bg-light text-body",
      en_proceso: "bg-warning text-light",
      finalizado: "bg-success text-light",
    },
    tipoUser: "",
    mostrarComponente: false,
    control_pintura_detalle: [],
  },
  methods: {
    AbrirModalOrdenesProduccion() {
      $("#modal_ordenes_produccion").modal("show");
      this.todos_check = false;
      this.cantidad_seleccionados = 0;
      this.ordenes_produccion = this.ordenes_produccionold.map((item) => {
        item.check = false;
        return item;
      });

      this.ordenes_produccion.forEach((item) => {
        const index = this.ordenes_produccionold.findIndex(
          (oldItem) => oldItem.id == item.id
        );
        if (index != -1) {
          this.ordenes_produccionold[index].check = item.check;
        }
      });

      //inicializar el select2
      $(".select2Filtro").select2({
        dropdownParent: $("#modal_ordenes_produccion"),
      });
    },
    ListarOrdenesProduccionControlPintura() {
      vue_global.ajax_peticion("ListarOrdenesProduccionControlPintura", null, [
        (respuesta) => {
          // Agregar el campo "check" con valor false en cada objeto de la colección
          this.ordenes_produccion = respuesta.ordenes_produccion.map((item) => {
            item.check = false; // Agrega el campo "check" con valor false
            return item;
          });

          this.ordenes_produccionold = [...this.ordenes_produccion]; // Copiar la misma estructura a "ordenes_produccionold"
        },
      ]);
    },
    ListarObrasControlPintura() {
      vue_global.ajax_peticion("ListarObrasControlPintura", null, [
        (respuesta) => {
          this.obras = respuesta.obras;
        },
      ]);
    },
    SeleccionarTodos() {
      this.todos_check = !this.todos_check;
      this.ordenes_produccion.forEach((item) => {
        item.check = this.todos_check;
      });
      // Paso 2: Buscar y actualizar los valores de 'check' en 'this.ordenes_produccionold'
      this.ordenes_produccion.forEach((item) => {
        const index = this.ordenes_produccionold.findIndex(
          (oldItem) => oldItem.id == item.id
        );
        if (index != -1) {
          // Si encontramos el item, lo actualizamos en 'ordenes_produccionold'
          this.ordenes_produccionold[index].check = item.check;
        }
      });

      this.cantidad_seleccionados = this.ordenes_produccionold.filter(
        (item) => item.check == true
      ).length;
    },
    FiltrarOrdenesProduccion() {
      let orden_produccion = $("#txt_cod_orden_filtro").val();
      let consecutivo_radicado = $("#txt_consecutivo_radicado_filtro").val();
      let id_radicado = $("#sel_obra_filtro").val();

      // Paso 1: Buscar por esos filtros si son diferentes a "" y actualizar 'this.ordenes_produccion'
      this.ordenes_produccion = this.ordenes_produccionold.filter((item) => {
        let cumple_codigo =
          orden_produccion != ""
            ? item.orden_produccion == orden_produccion
            : true;
        let cumple_consecutivo =
          consecutivo_radicado != ""
            ? item.consecutivo_radicado == consecutivo_radicado
            : true;
        let cumple_obra =
          id_radicado != 0 ? item.id_radicado == id_radicado : true;

        return cumple_codigo && cumple_consecutivo && cumple_obra;
      });
      // Paso 2: Verificar si todos los elementos están seleccionados
      let todos_check = this.ordenes_produccion.every(
        (item) => item.check == true
      );
      this.todos_check = todos_check;
    },
    SeleccionarOrdenProduccion(id_ordenes_produccion) {
      //buscar por el id y cambiar el valor de check
      let orden_produccion = this.ordenes_produccionold.find(
        (item) => item.id == id_ordenes_produccion
      );
      if (orden_produccion) {
        orden_produccion.check = !orden_produccion.check;
      }
      setTimeout(() => {
        this.cantidad_seleccionados = this.ordenes_produccionold.filter(
          (item) => item.check == true
        ).length;
      }, 100);
    },
    CargarOrdenesProduccion() {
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
          text: "¿Está seguro que desea guardar estas ordenes de producción?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, guardar!",
          cancelButtonText: "No, cancelar!",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            //Tomar los seleccionados y guardarlos en control_pintura_lines
            let ordenes_produccion_seleccionadas =
              this.ordenes_produccionold.filter((item) => item.check == true);
            if (ordenes_produccion_seleccionadas.length > 0) {
              ordenes_produccion_seleccionadas.forEach((item) => {
                this.control_pintura_lines.push({
                  id_ordenes_produccion: item.id_ordenes_produccion,
                  orden_produccion: item.orden_produccion,
                  consecutivo_radicado: item.consecutivo_radicado,
                  nombre_obra: item.nombre_obra,
                  referencia_perfil: "",
                  acabado_inicial: "crudo",
                  acabado_requerido: item.color_aluminio,
                  medida: "",
                  cantidad_alistada: "",
                  m2_unidad: "",
                  m2_total: 0,
                  kg_total: "",
                  cantidad_recibida: "",
                  observaciones: "",
                  estado_pintura: null,
                  estado_almacen: null,
                });
              });
            }
            $("#modal_ordenes_produccion").modal("hide");
          }
        });
    },
    MostrarSeleccionados() {
      this.mostrarSeleccionados = !this.mostrarSeleccionados;

      if (this.mostrarSeleccionados) {
        this.ordenes_produccion_seleccionadas =
          this.ordenes_produccionold.filter((item) => item.check == true);
        this.todos_check = true;
      } else {
        // Paso 2: Verificar si todos los elementos están seleccionados
        let todos_check = this.ordenes_produccion.every(
          (item) => item.check == true
        );
        this.todos_check = todos_check;
      }
    },
    NuevoControlPintura() {
      this.VaciarCampos();
      this.ObtenerEncabezadoControlPintura();
      $("#vista-principal-pc").css("display", "none");
      $("#vista-crecion").css("display", "");
      this.btnMostrar = "Nuevo";
    },
    Volver() {
      if (this.btnMostrar == "Nuevo") {
        this.EliminarControlPintura(this.registro.id_control_pintura);
      } else {
        $("#vista-crecion").css("display", "none");
        $("#vista-principal-pc").css("display", "");
        this.btnMostrar == "Ver";
      }
    },
    EliminarControlPintura(id_control_pintura) {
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
          text: "¿Está seguro que desea eliminar este control de pintura?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, eliminar!",
          cancelButtonText: "No, cancelar!",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            let registro = {
              id_control_pintura: id_control_pintura,
            };
            vue_global.ajax_peticion("EliminarControlPintura", registro, [
              (respuesta) => {
                Swal.fire({
                  icon: respuesta.Tipo,
                  title: respuesta.Titulo,
                  text: respuesta.Respuesta,
                  timer: 1000,
                });
                if (respuesta.Tipo == "success") {
                  this.ListarControlPinturaAgrupado();
                  this.ListarControlPinturaDetallado();
                  if (this.btnMostrar == "Nuevo") {
                    $("#vista-crecion").css("display", "none");
                    $("#vista-principal-pc").css("display", "");
                    this.btnMostrar == "Ver";
                  }
                }
              },
            ]);
          }
        });
    },
    ObtenerEncabezadoControlPintura() {
      vue_global.ajax_peticion("ObtenerEncabezadoControlPintura", null, [
        (respuesta) => {
          this.registro.fecha = respuesta.fecha;
          this.registro.hora = respuesta.hora;
          this.registro.nombre_elaboro = respuesta.nombre_usuario;
          this.registro.consecutivo = respuesta.consecutivo;
          this.registro.id_control_pintura = respuesta.id_control_pintura;
        },
      ]);
    },
    convertirFecha(fechaISO) {
      if (!fechaISO) {
        return "";
      }
      // Definir los nombres abreviados de los meses en español
      const meses = [
        "ENE",
        "FEB",
        "MAR",
        "ABR",
        "MAY",
        "JUN",
        "JUL",
        "AGO",
        "SEP",
        "OCT",
        "NOV",
        "DIC",
      ];

      // Dividir la fecha en partes (año, mes, día)
      const [anio, mes, dia] = fechaISO.split("-");

      // Convertir el mes al formato deseado
      const mesAbreviado = meses[parseInt(mes, 10) - 1];

      // Retornar la fecha en el formato "DD MMM YYYY"
      return `${parseInt(dia, 10)} ${mesAbreviado} ${anio}`;
    },
    convertirHora(horaMilitar) {
      if (!horaMilitar) {
        return "";
      }
      // Dividir la hora y los minutos
      const [hora, minutos] = horaMilitar.split(":").map(Number);

      // Determinar si es AM o PM
      const periodo = hora >= 12 ? "PM" : "AM";

      // Convertir la hora al formato de 12 horas
      const hora12 = hora % 12 || 12;

      // Retornar la hora en formato "HH:MM AM/PM"
      return `${hora12}:${minutos.toString().padStart(2, "0")} ${periodo}`;
    },
    GuardarControlPintura() {
      if (this.control_pintura_lines.length == 0) {
        Swal.fire({
          icon: "warning",
          title: "¡Alerta!",
          text: "Por Favor, Agregar Detalles.",
        });
        return;
      }
      const nombresCampos = {
        referencia_perfil: "Referencia Perfil",
        acabado_inicial: "Acabado Inicial",
        medida: "Medida (MT)",
        cantidad_alistada: "Cantidad Alistada",
        m2_unidad: "M² Unidad",
        // m2_total: "M² Total",
        kg_total: "KG Total",
      };
      // Buscar el primer campo vacío
      for (let i = 0; i < this.control_pintura_lines.length; i++) {
        let item = this.control_pintura_lines[i];

        for (let campo in nombresCampos) {
          if (!item[campo]) {
            Swal.fire({
              icon: "warning",
              title: "Alerta",
              text: `Por favor, Ingresar ${nombresCampos[campo]}.`,
            });
            return false; // Detener el ciclo después de encontrar un campo vacío
          }
        }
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
          text: "¿Está seguro que desea guardar este control de pintura?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, guardar!",
          cancelButtonText: "No, cancelar!",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            //recorrer this.control_pintura_lines y eliminar los puntos y reemplazar las comas por puntos en los campos de medida, cantidad_alistada, m2_unidad, kg_total
            this.control_pintura_lines.forEach((item) => {
              item.medida = item.medida.replace(".", "").replace(",", ".");
              item.cantidad_alistada = item.cantidad_alistada
                .replace(".", "")
                .replace(",", ".");
              item.m2_unidad = item.m2_unidad
                .replace(".", "")
                .replace(",", ".");
              item.kg_total = item.kg_total.replace(".", "").replace(",", ".");
            });
            //Guardar el control de pintura
            let registro = {
              id_control_pintura: this.registro.id_control_pintura,
              control_pintura_lines: this.control_pintura_lines,
            };
            vue_global.ajax_peticion("GuardarControlPintura", registro, [
              (respuesta) => {
                Swal.fire({
                  icon: respuesta.Tipo,
                  title: respuesta.Titulo,
                  text: respuesta.Respuesta,
                  timer: 1000,
                });
                if (respuesta.Tipo == "success") {
                  $("#vista-crecion").css("display", "none");
                  $("#vista-principal-pc").css("display", "");
                  this.ListarControlPinturaAgrupado();
                  this.ListarControlPinturaDetallado();
                }
              },
            ]);
          }
        });
    },
    AbrirCanvasControlPintura(id) {
      if (this.btnMostrar == "Nuevo" || this.btnMostrar == "Editar") {
        return false;
      }
      this.mostrarComponente = false;
      this.registroDetalle = {
        acabado_inicial: "",
        acabado_requerido: "",
        cantidad_alistada: "",
        consecutivo_radicado: "",
        id: 0,
        id_control_pintura: 0,
        id_orden_produccion: 0,
        kg_total: "",
        m2_total: 0,
        m2_unidad: "",
        medida: "",
        nombre_obra: "",
        observaciones: "",
        orden_produccion: "",
        referencia_perfil: "",
        estado_pintura: null,
        estado_almacen: null,
      };
      this.control_pintura_detalle = [];
      this.$nextTick(() => {
        this.FiltrarControlDetallado(id);
        $("#canvasControlPintura").offcanvas("show");
        this.mostrarComponente = true;
      });
    },
    FiltrarControlDetallado(id_control_pintura) {
      const detalle = this.control_pintura_detallado.find(
        (item) => item.id == id_control_pintura
      );
      // Si no se encuentra el detalle, salimos de la función
      if (!detalle) return;
      // Asignar los valores del detalle a registroDetalle
      for (let key in detalle) {
        if (this.registroDetalle.hasOwnProperty(key)) {
          this.registroDetalle[key] = detalle[key];
        }
      }
      // Agregar el primer objeto al arreglo control_pintura_detalle
      this.control_pintura_detalle.push({
        nombre_acordion: "Pintura",
        id_proceso: 1,
        detalle: detalle,
      });
      // Condición para agregar el segundo objeto al arreglo control_pintura_detalle
      if (
        this.registroDetalle.estado_pintura == 1 ||
        this.registroDetalle.estado_pintura == 2
      ) {
        this.control_pintura_detalle.push({
          nombre_acordion: "Almacen",
          id_proceso: 2,
          detalle: detalle,
        });
      }
    },
    CambiarVista(nombre) {
      console.log(nombre);
      if (nombre == "agrupado") {
        $("#card-agrupado").css("display", "");
        $("#card-detalles").css("display", "none");
        return false;
      }
      if (nombre == "detallado") {
        $("#card-detalles").css("display", "");
        $("#card-agrupado").css("display", "none");
        return false;
      }
    },
    CalcularM2Total(item) {
      // Verificar si ambos campos están definidos
      if (item.m2_unidad != "" && item.cantidad_alistada != "") {
        // Reemplazar las comas por puntos en caso de que el usuario use coma como separador decimal
        let m2_unidad = item.m2_unidad.replace(",", ".");
        let cantidad_alistada = item.cantidad_alistada;

        // Calcular m2_total
        let total = parseFloat(m2_unidad) * parseFloat(cantidad_alistada);
        item.m2_total = total;
      } else {
        // Si falta algún dato, puedes dejar m2_total como vacío o 0
        item.m2_total = 0;
      }
      console.log(item.m2_total);
    },
    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },
    ListarControlPinturaAgrupado() {
      vue_global.ajax_peticion("ListarControlPinturaAgrupado", null, [
        (respuesta) => {
          this.control_pintura_agrupado = respuesta.control_pintura_agrupado;
        },
      ]);
    },
    ListarControlPinturaDetallado() {
      vue_global.ajax_peticion("ListarControlPinturaDetallado", null, [
        (respuesta) => {
          this.control_pintura_detallado = respuesta.control_pintura_detallado;
          //recorrer el array y reemplazar puntos por comas en los campos de medida, m2_unidad, kg_total
          this.control_pintura_detallado.forEach((item) => {
            item.medida = item.medida.replace(".", ",");
            item.m2_unidad = item.m2_unidad.replace(".", ",");
            item.kg_total = item.kg_total.replace(".", ",");
          });
        },
      ]);
    },
    VaciarCampos() {
      this.registro = {
        fecha: "",
        hora: "",
        nombre_elaboro: "",
        consecutivo: "",
        id_control_pintura: 0,
      };
      this.control_pintura_lines = [];
    },
    MostrarControl(id_control_pintura, accion, tipoDispositivo) {
      this.VaciarCampos();
      this.btnMostrar = accion;
      let encabezado = this.control_pintura_agrupado.find(
        (item) => item.id == id_control_pintura
      );
      this.registro.fecha = encabezado.fecha;
      this.registro.hora = encabezado.hora;
      this.registro.nombre_elaboro = encabezado.nombre_elaboro;
      this.registro.consecutivo = encabezado.consecutivo;
      this.registro.id_control_pintura = id_control_pintura;
      // //buscar el encabezado y los detalles de los arrays de control_pintura_agrupado y control_pintura_detallado
      // let encabezado = this.control_pintura_agrupado.find(item => item.id == id_control_pintura);
      // let detalles = this.control_pintura_detallado.filter(item => item.id_control_pintura == id_control_pintura);
      // this.registro.fecha = encabezado.fecha;
      // this.registro.hora = encabezado.hora;
      // this.registro.nombre_elaboro = encabezado.nombre_elaboro;
      // this.registro.consecutivo = encabezado.consecutivo;
      // this.registro.id_control_pintura = encabezado.id_control_pintura;
      // this.control_pintura_lines = detalles;
      let registro = {
        id_control_pintura: id_control_pintura,
      };
      vue_global.ajax_peticion("MostrarControlPintura", registro, [
        (respuesta) => {
          this.control_pintura_lines = respuesta.control_pintura_lines;

          this.control_pintura_lines.forEach((item) => {
            item.medida = item.medida.replace(".", ",");
            item.m2_unidad = item.m2_unidad.replace(".", ",");
            item.kg_total = item.kg_total.replace(".", ",");
          });
          if (tipoDispositivo == "movil") {
            $("#card-agrupado-movil").css("display", "none");
            // $("#barra-superior-agrupado-movil").css("display", "none");
            $("#card-detallado-movil").css("display", "");
            $("#card-superior-detallado-movil").css("display", "");
            this.$nextTick(() => {
              $('[data-bs-toggle="tooltip"]').tooltip("dispose");
              $('[data-bs-toggle="tooltip"]').tooltip();
            });
          } else {
            $("#vista-principal-pc").css("display", "none");
            $("#vista-crecion").css("display", "");
          }
        },
      ]);
    },
    EliminarControlDetallado(index) {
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
          text: "¿Está seguro que desea eliminar este control de pintura?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, eliminar!",
          cancelButtonText: "No, cancelar!",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            this.control_pintura_lines.splice(index, 1);
            // vue_global.ajax_peticion('EliminarControlPintura', index, [
            //     (respuesta) => {
            //         Swal.fire({
            //             icon: respuesta.Tipo,
            //             title: respuesta.Titulo,
            //             text: respuesta.Respuesta,
            //             timer: 1000,
            //         });
            //     }
            // ]);
          }
        });
    },
    ObtenerRolUsuario() {
      vue_global.ajax_peticion("ObtenerRolUsuario", null, [
        (respuesta) => {
          this.tipoUser = respuesta.tipoUser;
        },
      ]);
    },
    CambiarEstado(id_proceso, id_control_pintura_line, estado) {
      //buscar en el array y cambiar el estado
      let detalle = this.control_pintura_detallado.find(
        (item) => item.id == id_control_pintura_line
      );
      if (detalle) {
        if (id_proceso == 1) {
          detalle.estado_pintura = estado;
        } else if (id_proceso == 2) {
          detalle.estado_almacen = estado;
        }
      }
      //buscar en this.control_pintura_lines y cambiar el estado
      let line = this.control_pintura_lines.find(
        (item) => item.id == id_control_pintura_line
      );
      if (line) {
        if (id_proceso == 1) {
          line.estado_pintura = estado;
        } else if (id_proceso == 2) {
          line.estado_almacen = estado;
        }
      }
    },
    ActualizarDatosDetalle(
      id_control_pintura_line,
      cantidad_recibida,
      idProceso
    ) {
      let detalle = this.control_pintura_detallado.find(
        (item) => item.id == id_control_pintura_line
      );
      if (detalle) {
        if (idProceso == 1) {
          let total_entregado_pintura =
            detalle.total_entregado_pintura != null
              ? detalle.total_entregado_pintura
              : 0;
          let cantidad =
            parseFloat(cantidad_recibida) + parseFloat(total_entregado_pintura);
          detalle.total_entregado_pintura = cantidad;
          //buscar en this.control_pintura_detalle y eliminar el registro de id_proceso 2
          let index = this.control_pintura_detalle.findIndex(
            (item) => item.id_proceso == 2
          );
          if (index != -1) {
            this.control_pintura_detalle.splice(index, 1);
          }
          if (detalle.estado_pintura == 1 || detalle.estado_pintura == 2) {
            this.control_pintura_detalle.push({
              nombre_acordion: "Almacen",
              id_proceso: 2,
              detalle: detalle,
            });
          }
        }
        let lines = this.control_pintura_lines.find(
          (item) => item.id == id_control_pintura_line
        );
        if (lines) {
          if (idProceso == 1) {
            let total_entregado_pintura =
              lines.total_entregado_pintura != null
                ? lines.total_entregado_pintura
                : 0;
            let cantidad_pintura =
              parseFloat(cantidad_recibida) +
              parseFloat(total_entregado_pintura);
            lines.total_entregado_pintura = cantidad_pintura;
            lines.estado_pintura = detalle.estado_pintura;
          } else {
            let total_entregado_almacen =
              lines.total_entregado_almacen != null
                ? lines.total_entregado_almacen
                : 0;
            let cantidad_almacen =
              parseFloat(cantidad_recibida) +
              parseFloat(total_entregado_almacen);
            lines.total_entregado_almacen = cantidad_almacen;
            lines.estado_almacen = detalle.estado_almacen;
          }
        }
      }
    },
    VolverMovil() {
      $("#card-agrupado-movil").css("display", "");
      // $("#barra-superior-agrupado-movil").css("display", "");
      $("#card-detallado-movil").css("display", "none");
      $("#card-superior-detallado-movil").css("display", "none");
    },
    RecibirTodaLaCantida(item) {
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
          text: "¿Está seguro de confirmar la cantidad de piezas recibidas?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, confirmar",
          cancelButtonText: "No, cancelar",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            let cantidad_recibida = 0;
            let idProceso = 0;
            let id_control_pintura_line = item.id;
            let observacion = "";
            let estado = null;
            if (
              this.tipoUser == "supervisor_pintura" ||
              this.tipoUser == "pintura" ||
              this.tipoUser == "admin"
            ) {
              cantidad_recibida =
                item.cantidad_alistada - item.total_entregado_pintura;
              idProceso = 1;
              estado = 2;
            } else {
              cantidad_recibida =
                item.total_entregado_pintura - item.total_entregado_almacen;
              idProceso = 2;
              let cantidad =
                parseFloat(cantidad_recibida) +
                parseFloat(item.total_entregado_almacen);
              if (parseFloat(cantidad) == parseFloat(item.cantidad_alistada)) {
                console.log(cantidad, item.cantidad_alistada);
                estado = 2;
              } else {
                estado = 1;
                console.log(cantidad, item.cantidad_alistada, estado);
              }
            }
            console.log("paso");
            let registro = {
              id_control_pintura_line: id_control_pintura_line,
              cantidad_recibida: cantidad_recibida,
              observacion: observacion,
              estado: estado,
              id_proceso: idProceso,
            };
            vue_global.ajax_peticion("GuardarEntregaPerfil", registro, [
              (respuesta) => {
                Swal.fire({
                  icon: respuesta.Tipo,
                  title: respuesta.Titulo,
                  text:
                    respuesta.Tipo == "success"
                      ? "La cantidad de piezas se confirmó correctamente."
                      : "Algo salió mal, por favor contase con el administrador del sistema.",
                  timer: 2000,
                });
                if (respuesta.Tipo == "success") {
                  this.ListarControlPinturaAgrupado();
                  this.ListarControlPinturaDetallado();
                  let lines = this.control_pintura_lines.find(
                    (item) => item.id == id_control_pintura_line
                  );
                  if (lines) {
                    if (idProceso == 1) {
                      let total_entregado_pintura =
                        lines.total_entregado_pintura != null
                          ? lines.total_entregado_pintura
                          : 0;
                      let cantidad_pintura =
                        parseInt(cantidad_recibida) +
                        parseInt(total_entregado_pintura);
                      lines.total_entregado_pintura = cantidad_pintura;
                      lines.estado_pintura = estado;
                    } else {
                      let total_entregado_almacen =
                        lines.total_entregado_almacen != null
                          ? lines.total_entregado_almacen
                          : 0;
                      let cantidad_almacen =
                        parseInt(cantidad_recibida) +
                        parseInt(total_entregado_almacen);
                      lines.total_entregado_almacen = cantidad_almacen;
                      lines.estado_almacen = estado;
                    }
                  }
                }
              },
            ]);
          }
        });
    },
    CalcularTotal(campo) {
      let total = 0;

      this.control_pintura_lines.forEach((item) => {
        const valor = item[campo];

        // Verifica si el valor existe y si es una cadena, de lo contrario, conviértelo
        const valorNumerico = parseFloat(
          typeof valor == "string" ? valor.replace(",", ".") : valor
        );
        // Suma si el valor es un número válido
        if (!isNaN(valorNumerico)) {
          total += valorNumerico;
        }
      });
      return this.formatear_numeros(total);
    },
    CalcularM2TotalMostrar(cantidad, m2_unidad, id_control_pintura_line) {
      console.log(cantidad);
      let total = 0;
      if (cantidad != "" && m2_unidad != "") {
        let valor = m2_unidad;
        const valorNumerico = parseFloat(
          typeof valor == "string" ? valor.replace(",", ".") : valor
        );

        total = parseFloat(cantidad) * parseFloat(valorNumerico);
        // let lines = this.control_pintura_lines.find(item => item.id == id_control_pintura_line);
        // if (lines) {
        //     lines.m2_total = total;
        //     console.log('llego');
        // }
        console.log("llego2");
      }
      return this.formatear_numeros(total);
    },
  },

  created() {
    $("#layout-wrapper").css("display", "");
    $("#cargando-skala").css("display", "none");
  },
  mounted() {
    this.ObtenerRolUsuario();
    this.ListarControlPinturaAgrupado();
    this.ListarControlPinturaDetallado();
    this.CambiarVista("agrupado");
    this.ListarOrdenesProduccionControlPintura();
    this.ListarObrasControlPintura();
  },
});
