var vm = new Vue({
  el: "#app",
  data: {
    banderaAjustarCantidadDisponible:0,
    fechas:"",
    idLine:"",
    esModoEdicion: 0,
    remisionesLines: [],
    remisiones: [],
    remisionesold: [],
    contratos: [],
    transportadoras: [],
    ciudades: [],
    conductores: [],
    vehiculos: [],
    tipos_vehiculos: [],
    ordenesProduccion: [],
    autoCompleteJSContratosInstance: null,
    autoCompleteJSTransportadorasInstance: null,
    autoCompleteJSCiudadesInstance: null,
    autoCompleteJSConductorInstance: null,
    autoCompleteJSVehiculosInstance: null,
    registro: {
      id: "",
      codigo: "",
      id_contrato: "",
      id_transportadora: "",
      fecha: "",
      ciudad: "",
			direccion:"",
      id_conductor: "",
      id_placa: "",
      sello_seguridad: "",
      observaciones: "",
      valor: "",
      estado: false,
    },
    registroTransportadora: {
      descripcion: "",
    },
    registroConductor: {
      nombre: "",
      apellido: "",
      identificacion: "",
    },
    registroVehiculo: {
      descripcion: "",
      id_tipo_vehiculo: "",
      marca: "",
      modelo: "",
      es_propio: "",
    },
    valorSeleccionadoContratos: "",
    valorSeleccionadoTransportadora: "",
    valorSeleccionadoCiudad: "",
    valorSeleccionadoVehiculo: "",
    valorSeleccionadoConductor: "",
    botonMostrar: "",
    registroFechas: {},
  },
  methods: {
    vaciarCampos() {
      this.remisionesLines = [];
      this.registro.id = "";
      this.registro.codigo = "";
      this.registro.id_contrato = "";
      this.registro.id_transportadora = "";
      this.registro.fecha = "";
      this.registro.ciudad = "";
      this.registro.id_conductor = "";
      this.registro.id_placa = "";
      this.registro.sello_seguridad = "";
      this.registro.observaciones = "";
      this.registro.valor = "";
      this.registro.estado = "";
      this.registroTransportadora.descripcion = "";
      $("#autoCompleteContratos").val("").trigger("change");
      $("#autoCompleteTransportadoras").val("").trigger("change");
      $("#fechaResponsable").val("").trigger("change");
      $("#autoCompleteCiudades").val("").trigger("change");
      $("#autoCompleteConductor").val("").trigger("change");
      $("#autoCompleteVehiculo").val("").trigger("change");
      $("#txt_direccion").val("").trigger("change");
      $("#txt_ciudad").val("").trigger("change");
      this.botonMostrar = 0;
    },

		// CREAR UN ID PARA LA REMISION //
    CrearId() {
      vue_global.ajax_peticion("CrearRemision", this.registro, [
        (respuesta) => {
          this.registro.id = respuesta.remisiones.id;
        },
      ]);
    },

		// ELIMINA LAS REMISIONES VACIAS AL CANCELAR //
    EliminarVacio() {
      let id = this.registro.id;
      vue_global.ajax_peticion("EliminarVacio", id, [
        (respuesta) => {
					if (respuesta.Tipo == "success") {
						$(".botones").css("display", "");
						$("#pagina_crear_remision").css("display", "none");
						$("#pagina_principal").css("display", "");
						this.Listar();
						this.vaciarCampos();
					}
					if (respuesta.Tipo == "warning") {
						$(".botones").css("display", "");
						$("#pagina_crear_remision").css("display", "none");
						$("#pagina_principal").css("display", "");
						this.Listar();
						this.vaciarCampos();
						
					}
				},
      ]);
    },

		// CREAR REMISION //
		Crear() {
      if (this.registro.estado == true) {
        this.registro.estado = 1;
      }else{
        this.registro.estado = 2;
      }
      if (this.registro.codigo == "" || this.registro.codigo == null || this.registro.codigo == undefined ) {
        Toastify({
          text: "porfavor ingresa el codigó de la remision",
          duration: 3000,
          gravity: "top", // `top` or `bottom`
          position: "right", // `left`, `center` or `right`
          backgroundColor: "#ff5f6d",
          stopOnFocus: true // Prevents dismissing of toast on hover
        }).showToast();
        return false; // Rompe el bucle y detiene la ejecución de la función
    }

    for (let i = 0; i < this.remisionesLines.length; i++) {
      const line = this.remisionesLines[i];
      if (line.cantidad > line.cantidadDisponible) {
        Toastify({
          text: "Una de las cantidades seleccionadas sobrepasa la cantidad disponible",
          duration: 3000,
          gravity: "top", // `top` or `bottom`
          position: "right", // `left`, `center` or `right`
          backgroundColor: "#ff5f6d",
          stopOnFocus: true // Prevents dismissing of toast on hover
        }).showToast();
        return false; // Rompe el bucle y detiene la ejecución de la función
      }
      if (this.remisionesLines[i].cantidadDisponible <0) {
          Toastify({
            text: "no hay cantidad disponible para la orden de producción seleccionada",
            duration: 3000,
            gravity: "top", // `top` or `bottom`
            position: "right", // `left`, `center` or `right`
            backgroundColor: "#ff5f6d",
            stopOnFocus: true // Prevents dismissing of toast on hover
          }).showToast();
          return false; // Rompe el bucle y detiene la ejecución de la función
      }
    }

		let valorFormateado = this.registro.valor.replace(/[^\d.]/g, '');
		this.registro.valor = valorFormateado;
		this.registro.id_contrato = this.valorSeleccionadoContratos.id;
		this.registro.id_transportadora = this.valorSeleccionadoTransportadora.id;
		this.registro.fecha = $("#fechaResponsable").val();
		  // this.registro.ciudad = this.valorSeleccionadoCiudad.id;
		this.registro.id_conductor = this.valorSeleccionadoConductor.id;
		this.registro.id_placa = this.valorSeleccionadoVehiculo.id;
    if (this.registro.id_contrato == "" || this.registro.id_contrato == null || this.registro.id_contrato == undefined ) {
      console.log(this.registro);
      Toastify({
        text: "porfavor ingresa el contrato",
        duration: 3000,
        gravity: "top", // `top` or `bottom`
        position: "right", // `left`, `center` or `right`
        backgroundColor: "#ff5f6d",
        stopOnFocus: true // Prevents dismissing of toast on hover
      }).showToast();
      return false; // Rompe el bucle y detiene la ejecución de la función
  }
    if (this.registro.fecha == "" || this.registro.fecha == null || this.registro.fecha == undefined ) {
      Toastify({
        text: "porfavor ingresa la fecha de salida",
        duration: 3000,
        gravity: "top", // `top` or `bottom`
        position: "right", // `left`, `center` or `right`
        backgroundColor: "#ff5f6d",
        stopOnFocus: true // Prevents dismissing of toast on hover
      }).showToast();
      return false; // Rompe el bucle y detiene la ejecución de la función
  }
    if (this.registro.id_transportadora == "" || this.registro.id_transportadora == null || this.registro.id_transportadora == undefined ) {
      Toastify({
        text: "porfavor ingresa la transportadora",
        duration: 3000,
        gravity: "top", // `top` or `bottom`
        position: "right", // `left`, `center` or `right`
        backgroundColor: "#ff5f6d",
        stopOnFocus: true // Prevents dismissing of toast on hover
      }).showToast();
      return false; // Rompe el bucle y detiene la ejecución de la función
  }
    if (this.registro.id_conductor == "" || this.registro.id_conductor == null || this.registro.id_conductor == undefined ) {
      Toastify({
        text: "porfavor ingresa el conductor",
        duration: 3000,
        gravity: "top", // `top` or `bottom`
        position: "right", // `left`, `center` or `right`
        backgroundColor: "#ff5f6d",
        stopOnFocus: true // Prevents dismissing of toast on hover
      }).showToast();
      return false; // Rompe el bucle y detiene la ejecución de la función
  }
    if (this.registro.id_placa == "" || this.registro.id_placa == null || this.registro.id_placa == undefined ) {
      Toastify({
        text: "porfavor ingresa la placa del vehiculo",
        duration: 3000,
        gravity: "top", // `top` or `bottom`
        position: "right", // `left`, `center` or `right`
        backgroundColor: "#ff5f6d",
        stopOnFocus: true // Prevents dismissing of toast on hover
      }).showToast();
      return false; // Rompe el bucle y detiene la ejecución de la función
  }
		let registros = {
		  id: this.registro.id,
		  codigo: this.registro.codigo,
		  id_contrato: this.registro.id_contrato,
		  id_transportadora: this.registro.id_transportadora,
		  fecha: this.registro.fecha,
		  ciudad: this.registro.ciudad,
		  direccion: this.registro.direccion,
		  id_conductor: this.registro.id_conductor,
		  id_placa: this.registro.id_placa,
		  sello_seguridad: this.registro.sello_seguridad,
		  observaciones: this.registro.observaciones,
		  valor: this.registro.valor,
      estado: this.registro.estado,
		  lines: this.remisionesLines,
		}
    console.log(registros);
    return false;
		  vue_global.ajax_peticion("CrearRemisionConDatos", registros, [
		    (respuesta) => {
		      Swal.fire({
		        icon: respuesta.Tipo,
		        title: respuesta.Titulo,
		        text: respuesta.Respuesta,
		        timer: 1500,
		      });
		      if (respuesta.Tipo == "success") {
            this.cambiarVistaPrincipal();
		        this.vaciarCampos();
		        $(".botones").css("display", "");
		        $("#pagina_crear_remision").css("display", "none");
		        $("#pagina_principal").css("display", "");
		        this.Listar();
		      }
		    },
		  ]);
		},

		// LISTAR REMISIONES //
    // Listar() {
    //   this.remisiones = [];
    //   this.remisionesold = [];
    //   if ($.fn.dataTable.isDataTable("#table_remisiones")) {
    //     var table = $("#table_remisiones").DataTable();
    //     table.destroy();
    //   }
    //   vue_global.ajax_peticion("ListarRemisiones", null, [
    //     (respuesta) => {
    //       this.remisiones = respuesta.remisiones;
    //       this.remisionesold = respuesta.remisiones;
    //       this.tipos_vehiculos = respuesta.tipos_vehiculos;
    //       this.$nextTick(() => {
    //         $("#table_remisiones").dataTable({
    //           searching: false,
    //           destroy: true,
    //           bLengthChange: false,
    //           bInfo: false,
    //           bFilter: true,
    //           language: {
    //             decimal: "",
    //             emptyTable: "No hay información",
    //             info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
    //             infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
    //             infoFiltered: "(Filtrado de _MAX_ total entradas)",
    //             infoPostFix: "",
    //             thousands: ",",
    //             lengthMenu: "Mostrar _MENU_ Entradas",
    //             loadingRecords: "Cargando...",
    //             processing: "Procesando...",
    //             search: "Buscar:",
    //             zeroRecords: "Sin resultados encontrados",
    //             paginate: {
    //               first: "Primero",
    //               last: "Ultimo",
    //               next: "Siguiente",
    //               previous: "Anterior",
    //             },
    //           },
    //         });
    //       });
    //       setTimeout(() => {
    //         $("#layout-wrapper").css("display", "");
    //         $("#cargando-skala").css("display", "none");
    //       }, 1000);
    //     },
    //   ]);
    // },
    Listar(){
      console.log('Está entrando...');
      
      this.remisiones = [];
      this.remisionesold = [];
      if ($.fn.dataTable.isDataTable("#table_remisiones")) {
          let table = $("#table_remisiones").DataTable();
          table.destroy();
      }
      let fechas = this.ConvertirFechaFiltro(this.fechas);
      registro = {
        "fechaInicio": fechas.fechaInicio,
        "fechaFin": fechas.fechaFin == '' ? fechas.fechaInicio: fechas.fechaFin,
      };
      this.remisiones = [];
          vue_global.ajax_peticion("ListarRemisiones", registro, [    //url, parametros(id), respuesta
              (respuesta)=>{
                this.remisiones = respuesta.remisiones;
                this.remisionesold = respuesta.remisiones;
                this.tipos_vehiculos = respuesta.tipos_vehiculos;
                this.IniciarTabla('table_contratos');
                // this.$nextTick(() => {
                //   vue_global.ajax_datatable_peticion("table_contratos");
                // });
                setTimeout(() => {
                  $("#layout-wrapper").css("display", "");
                  $("#cargando-skala").css("display", "none");
                }, 1000);
              }
          ] )
    },

    IniciarTabla(idtabla) {
      vue_global.ajax_datatable_peticion(idtabla);
    },

    ConvertirFechaFiltro(fechaRango) {
      if (!fechaRango) {
          return {
              fechaInicio: "",
              fechaFin: ""
          };
      } else {
          let fechas = fechaRango.split(' to ');
      let rangoFechas = {
          fechaInicio: "",
          fechaFin: ""
      };
      fechas.forEach((fecha, index) => {
          let meses = {
              Ene: '01', Feb: '02', Mar: '03', Abr: '04', May: '05', Jun: '06',
              Jul: '07', Ago: '08', Sep: '09', Oct: '10', Nov: '11', Dic: '12'
          };
          let partes = fecha.split(' ');
          let dia = partes[0].padStart(2, '0');
          let mes = meses[partes[1].replace(',', '')];
          let año = partes[2];
          if (index == 0) {
              rangoFechas.fechaInicio = `${año}-${mes}-${dia}`;
          } else {
              rangoFechas.fechaFin = `${año}-${mes}-${dia}`;
          }
      });
      return rangoFechas;
      }
  },

		// LISTAR LINES REMISIONES //
    ListarLines() {
      this.remisiones = [];
      if ($.fn.dataTable.isDataTable("#table_remisiones_lines")) {
        var table = $("#table_remisiones_lines").DataTable();
        table.destroy();
      }
      this.$nextTick(() => {
        $("#table_remisiones_lines").dataTable({
          searching: false,
          destroy: true,
          // bPaginate: false,
          bLengthChange: false,
          bInfo: false,
          bFilter: true,
          language: {
            decimal: "",
            emptyTable: "No hay información",
            info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
            infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
            infoFiltered: "(Filtrado de _MAX_ total entradas)",
            infoPostFix: "",
            thousands: ",",
            lengthMenu: "Mostrar _MENU_ Entradas",
            loadingRecords: "Cargando...",
            processing: "Procesando...",
            search: "Buscar:",
            zeroRecords: "Sin resultados encontrados",
            paginate: {
              first: "Primero",
              last: "Ultimo",
              next: "Siguiente",
              previous: "Anterior",
            },
          },
        });
      });
    },

		// MOSTRAR UNA REMISION //
    Mostrar(id, accion) {
      $("#pagina_crear_remision").css("display", "");
      $("#pagina_principal").css("display", "none");
      this.botonMostrar = accion;
      this.registro.id = id;
      vue_global.ajax_peticion("MostrarRemision", this.registro.id, [
        (respuesta) => {
          this.registro.id_contrato = respuesta.remisiones[0].id_contrato;
          this.remisionesLines = respuesta.remisiones_lines
          this.registro.codigo = respuesta.remisiones[0].codigo;
          $("#autoCompleteContratos").val(respuesta.remisiones[0].contrato).trigger("change");
          $("#autoCompleteTransportadoras").val(respuesta.remisiones[0].transportadora).trigger("change");
					$("#fechaResponsable").val(respuesta.remisiones[0].fecha).trigger("change");
					$("#txt_direccion").val(respuesta.remisiones[0].direccion).trigger("change");
					$("#txt_ciudad").val(respuesta.remisiones[0].ciudad).trigger("change");
          $("#autoCompleteCiudades").val(`${respuesta.remisiones[0].departamento} - ${respuesta.remisiones[0].ciudad}`).trigger("change");
          $("#autoCompleteConductor").val(respuesta.remisiones[0].identificacionConductor).trigger("change");
          $("#autoCompleteVehiculo").val(respuesta.remisiones[0].placa).trigger("change");
          let sello = respuesta.remisiones[0].sello_seguridad;
          this.registro.sello_seguridad = sello;
          let valor = respuesta.remisiones[0].valor;
          let valorFormateado = new Intl.NumberFormat('es-CO', {
            style: 'currency',
            currency: 'COP',
            minimumFractionDigits: 0
          }).format(valor);
          this.registro.valor = valorFormateado;
          let observaciones = respuesta.remisiones[0].observaciones;
          this.registro.observaciones = observaciones;
          switch (accion) {
            case "editar":
              this.filtrarOrdenesProduccion(this.registro.id_contrato);
              let estado = respuesta.remisiones[0].estado;
              if (estado == 1) {
                this.registro.estado = true;
              }else{
                this.registro.estado = false;
              }
							var cleave = new Cleave('#valorRemision', {
								numeral: true,
								numeralThousandsGroupStyle: 'thousand',
								prefix: '$',
								noImmediatePrefix: false,
							});
							$("#pagina_crear_remision").css("display", "");
							$("#pagina_principal").css("display", "none");
							// this.$nextTick(() => {
							// 	flatpickr(".selector", {
							// 		altInput: true,
							// 		altFormat: "F j, Y",
							// 		dateFormat: "Y-m-d",
							// 		locale: "es",
							// 		onReady: (selectedDates, dateStr, instance) => {
							// 			instance.altInput.classList.add("custom-flatpickr-input");
							// 		}
							// 	});
							// });
              this.esModoEdicion = 1;
              this.ListarContratosOpciones();
              this.ListarTransportadorasOpciones();
              this.ListarCiudadesOpciones();
              this.ListarConductoresOpciones();
              this.ListarVehiculosOpciones();
              this.banderaAjustarCantidadDisponible=1;
              setTimeout(() => {
                this.remisionesLines.forEach((item, index) => {
                  $("#select2_" + index).select2();
                  $("#select2_" + index).val(item.id_orden_produccion).trigger("change");
                  const selectedValue = $("#select2_" + index).val();
                  this.guardarOrdenProduccion(index, selectedValue)

                //   $("#select2_" + index).on('change', (e) => {
                //     // Obtener el valor seleccionado
                //     console.log("entra");
                //   }
                // );
                }
              );
              }, 400)
              this.botonMostrar = 0;
              $(".inputs").css({
                "background-color": "",
                "opacity": ""
            });
              $(".accion").prop("disabled", false);
              $(".botones").css("display", "");
              $(".botonesLines").css("display", "");
              break;
            case "ver":
                $(".inputs").css({
                "background-color": "#eff2f7",
                "opacity": "1"
            });
							// this.$nextTick(() => {
							// 	flatpickr(".selector", {
							// 		altInput: true,
							// 		altFormat: "F j, Y",
							// 		dateFormat: "Y-m-d",
							// 		locale: "es",
							// 		onReady: (selectedDates, dateStr, instance) => {
							// 			instance.altInput.classList.add("custom-flatpickr-input");
							// 		}
							// 	});
							// });
							var cleave = new Cleave('#valorRemision', {
								numeral: true,
								numeralThousandsGroupStyle: 'thousand',
								prefix: '$',
								noImmediatePrefix: false,
							});
              this.esModoEdicion = 0;
              this.botonMostrar = 1;
              $(".accion").prop("disabled", true);
              $(".botones").css("display", "none");
              $(".botonesLines").css("display", "none");
              break;
          }
        },
      ]);
    },

		// ELIMINAR UNA REMISION //
    Eliminar(id) {
      this.registro.id = id;
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons
        .fire({
          title: "Alerta",
          text: "¿Está seguro que desea eliminar este registro?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, eliminar",
          cancelButtonText: "No, cancelar",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            vue_global.ajax_peticion("EliminarRemision", this.registro, [
              (respuesta) => {
                Swal.fire({
                  icon: respuesta.Tipo,
                  title: respuesta.Titulo,
                  text: respuesta.Respuesta,
                });
                if (respuesta.Tipo == "success") {
                  this.Listar();
                }
              },
            ]);
          }
        });
    },

		// ACTUALIZAR UNA REMISION //
    Actualizar() {
			
      let valorFormateado = this.registro.valor.replace(/[^\d.]/g, '');
      this.registro.valor = valorFormateado;
      if (this.valorSeleccionadoContratos.id !== undefined) {
        this.registro.id_contrato = this.valorSeleccionadoContratos.id;
      }
      this.registro.id_transportadora = this.valorSeleccionadoTransportadora.id;
      this.registro.fecha = $("#fechaResponsable").val();
      this.registro.ciudad = this.valorSeleccionadoCiudad.id;
      this.registro.id_conductor = this.valorSeleccionadoConductor.id;
      this.registro.id_placa = this.valorSeleccionadoVehiculo.id;
      if (this.registro.estado == true) {
        this.registro.estado = 1;
      }else{
        this.registro.estado = 2;
      }
      let registros = {
        id: this.registro.id,
        codigo: this.registro.codigo,
        id_contrato: this.registro.id_contrato,
        id_transportadora: this.registro.id_transportadora,
        fecha: this.registro.fecha,
        ciudad: this.registro.ciudad,
        id_conductor: this.registro.id_conductor,
        id_placa: this.registro.id_placa,
        sello_seguridad: this.registro.sello_seguridad,
        observaciones: this.registro.observaciones,
        valor: this.registro.valor,
        estado: this.registro.estado,
        lines: this.remisionesLines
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
          title: "Alerta",
          text: "¿Está seguro que desea actualizar este registro?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, actualizar",
          cancelButtonText: "No, cancelar",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            vue_global.ajax_peticion("ActualizarRemision", registros, [
              (respuesta) => {
                Swal.fire({
                  icon: respuesta.Tipo,
                  title: respuesta.Titulo,
                  text: respuesta.Respuesta,
									timer: 1500,
                });
                if (respuesta.Tipo == "success") {
									this.cambiarVistaPrincipal();
                  this.Listar();
                  this.CerrarModal();
                }
              },
            ]);
          }
        });
    },

		// FILTRAR DATOS EN EL INPUT BUSCADOR //
    filtrarArray(dato) {
      var arrayItems = this.remisionesold;
      if (dato == "start") {
        this.remisiones = this.remisionesold;
      } else {
        const result = arrayItems.filter((word) => word.estado == dato);
        this.remisiones = result;
      }
      this.iniciarTabla("table_remisiones");
    },

    Filtrar(dato) {
      this.contratos = [];
      if (dato == "CREADO") {
          this.contratos = this.contratosold.filter((objeto) => {
              return (
                  objeto.estado == "CREADO" &&
                  objeto.ok_contratacion != 1 &&
                  objeto.ok_juridica != 1
              );
          });
      } else if (dato == "ANULADO") {
          this.contratos = this.contratosold.filter(
              (objeto) => objeto.estado == "ANULADO"
          );
      } else if (dato == "PENDIENTE") {
          this.contratos = this.contratosold.filter((objeto) => {
              return (
                  objeto.ok_contratacion == 1 &&
                  objeto.ok_juridica != 1 &&
                  objeto.estado != "ANULADO"
              );
          });
      } else if (dato == "APROBADO") {
          this.contratos = this.contratosold.filter(
              (objeto) => objeto.estado == "RADICADO"
          );
      } else if (dato == "VERIFICADO") {
          this.contratos = this.contratosold.filter((objeto) => {
              return (
                  objeto.ok_contratacion == 1 &&
                  objeto.ok_juridica == 1 &&
                  objeto.estado == "CREADO"
              );
          });
      } else if (dato == "FINALIZADO") {
          this.contratos = this.contratosold.filter(
              (objeto) => objeto.estado == "FINALIZADO"
          );
      } else {
          this.contratos = this.contratosold;
      }
      vue_global.ajax_datatable_peticion("table_contratos");
  },

    FiltrarXEstado(id_estado) {
      this.id_estado = id_estado;
      this.remisiones = [];
      const estadoTitulos = {
          12: "TCL",
          // 13: "Extracción",
          13: "Despacho",
          // 14: "Alimentación",
          14: "Producción",
          15: "Indirecto",
      };
      this.tituloProceso = procesoTitulos[this.id_estado] || "";
      if (id_estado == 'todos' || id_estado == 0) {
          this.produccion = this.produccionold;
          this.produccionProceso = this.produccionold;
      }
      else {
              this.remisiones = this.produccionold.filter(produccion => produccion.id_estado == id_estado);
              this.produccionProceso = this.produccion;
      }
      this.IniciarTabla('table_produccion');
    },

		// DATOS EN EL INPUT BUSCADOR //
    busquedaTable() {
      var dato = $("#txt_busqueda_datatable").val().toLowerCase();
      if (dato == "") {
        this.remisiones = this.remisionesold;
        this.iniciarTabla("table_remisiones");
        return false;
      }
      if (this.remisionesold.length == 0) {
        this.remisionesold = this.remisiones;
      }
      var personas = this.remisionesold;
      var personasFiltradas = $.grep(personas, function(persona) {
        for (var propiedad in persona) {
          if (persona[propiedad] != null) {
            if (
              persona[propiedad]
              .toString()
              .toLowerCase()
              .indexOf(dato) !== -1
            ) {
              return true;
            }
          }
        }
        return false;
      });
      this.remisiones = personasFiltradas;
      this.iniciarTabla("table_remisiones");
    },

		// INICIALIZAR LAS TABLAS //
    iniciarTabla(idtabla) {
      if ($.fn.dataTable.isDataTable("#" + idtabla)) {
        var table = $("#" + idtabla).DataTable();
        table.destroy();
      }
      this.$nextTick(() => {
        $("#" + idtabla).dataTable({
          searching: false,
          destroy: true,
          // bPaginate: false,
          bLengthChange: false,
          bInfo: false,
          bFilter: true,
          // lengthChange: false,
          language: {
            decimal: "",
            emptyTable: "No hay información",
            info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
            infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
            infoFiltered: "(Filtrado de _MAX_ total entradas)",
            infoPostFix: "",
            thousands: ",",
            lengthMenu: "Mostrar _MENU_ Entradas",
            loadingRecords: "Cargando...",
            processing: "Procesando...",
            search: "Buscar:",
            zeroRecords: "Sin resultados encontrados",
            paginate: {
              first: "Primero",
              last: "Ultimo",
              next: "Siguiente",
              previous: "Anterior",
            },
          },
        });
      });
    },

		// CAMBIAR AL FORMULARIO DE CREACION //
    cambiarVistaCrear() {
      this.registro.estado = true;
      $(".inputs").css({
        "background-color": "",
        "opacity": ""
      });
			$(".accion").prop("disabled", false);
      $(".botones").css("display", "");
      $(".botonesLines").css("display", "");
      this.CrearId();
      this.ListarContratosOpciones();
      this.ListarTransportadorasOpciones();
      this.ListarCiudadesOpciones();
      this.ListarConductoresOpciones();
      this.ListarVehiculosOpciones();
      var cleave = new Cleave('#valorRemision', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand',
        prefix: '$',
        noImmediatePrefix: false,
      });
      $("#pagina_crear_remision").css("display", "");
      $("#pagina_principal").css("display", "none");
      // this.$nextTick(() => {
      //   flatpickr(".selector", {
      //     altInput: true,
      //     altFormat: "F j, Y",
      //     dateFormat: "Y-m-d",
      //     locale: "es",
      //     onReady: (selectedDates, dateStr, instance) => {
      //       instance.altInput.classList.add("custom-flatpickr-input");
      //     }
      //   });
      // });
    },

		// CAMBIAR A LA VISTA PRINCIPAL AL CANCELAR //
    cambiarVistaPrincipal() {
      this.esModoEdicion = 0;
      this.EliminarVacio();
    },

		// AGREGAR UN NUEVO LINE A LA REMISION //
    NuevoItem() {
      this.remisionesLines.push({
        orden_produccion: "",
        descripcion: "",
        cantidad: 0,
        observacion: "",
      });
      this.$nextTick(() => {
        let id = this.remisionesLines.length - 1;
        const newSelect = this.$refs['select2_' + (this.remisionesLines.length - 1)];
        $(newSelect).select2();
        $(newSelect).on('change', (e) => {
          const selectedValue = $(newSelect).val();
          this.guardarOrdenProduccion(id, selectedValue)

        });
      });
    },

    guardarOrdenProduccion(id, valor) {
      // Aseguramos que la propiedad cantidadDisponible sea reactiva
      if (!this.remisionesLines[id].hasOwnProperty('cantidadDisponible')) {
        this.$set(this.remisionesLines[id], 'cantidadDisponible', 0);
      }
      if (!this.remisionesLines[id].hasOwnProperty('cantidadDisponibleOriginal')) {
        this.$set(this.remisionesLines[id], 'cantidadDisponibleOriginal', 0);
      }
    
      this.remisionesLines[id].descripcion = "";
      if (this.banderaAjustarCantidadDisponible == 0) {
        this.remisionesLines[id].cantidad = "";
      }
      this.remisionesLines[id].orden_produccion = valor;
    
      if (Array.isArray(this.ordenesProduccion)) {
        vue_global.ajax_peticion("obtenerCantidadDisponible", valor, [
          (respuesta) => {
            let objetoEncontrado = this.ordenesProduccion.find(item => item.id == valor);
            this.remisionesLines[id].descripcion = objetoEncontrado.descripcion;
    
            let cantidad = respuesta.cantidad_total;
            let disponible = objetoEncontrado.cantidad_estructuras; 
            let cantidadDisponible = disponible - cantidad;
            if (cantidadDisponible < 0) {
              cantidadDisponible = 0;
            }
            // console.log(disponible);
            console.log(objetoEncontrado);
    
            // Actualizamos los valores reactivos
            this.remisionesLines[id].cantidadDisponibleOriginal = cantidadDisponible;
            // console.log(cantidadDisponible);
            
            this.remisionesLines[id].cantidadDisponible = cantidadDisponible;
            if (this.banderaAjustarCantidadDisponible == 0) {
              this.remisionesLines[id].cantidad = cantidadDisponible;
            }
    
            // Configuramos el watcher
            this.$watch(
              () => this.remisionesLines[id].cantidad,
              (nuevaCantidad) => {
                let cantidadDisponibleOriginal = this.remisionesLines[id].cantidadDisponibleOriginal;
                let cantidad_disponible = cantidadDisponibleOriginal - nuevaCantidad;
    
                if (cantidad_disponible < 0) {
                  cantidad_disponible = 0;
                }
    
                this.remisionesLines[id].cantidadDisponible = cantidad_disponible;
    
                if (nuevaCantidad > cantidadDisponibleOriginal) {
                  Toastify({
                    text: "La cantidad ingresada supera la cantidad disponible.",
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#ff5f6d",
                    stopOnFocus: true,
                  }).showToast();
                }
              }
            );
          },
        ]);
      } else {
        console.error("ordenesProduccion no es un array");
      }
    },
    

    CambiarEstado(id) {
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons
      .fire({
        title: "Alerta",
        text: "¿Está seguro que desea cambiar el estado de esta remisión?",
        icon: "warning",
        showCancelButton: true,
        showCloseButton: true,
        confirmButtonText: "Sí, cambiar",
        cancelButtonText: "No, cancelar",
        reverseButtons: true,
      })
      .then((result) => {
        if (result.isConfirmed) {
          vue_global.ajax_peticion("CambiarEstado", id, [
            (respuesta) => {
              Swal.fire({
                icon: respuesta.Tipo,
                title: respuesta.Titulo,
                text: respuesta.Respuesta,
                timer:1500
              });
              if (respuesta.Tipo == "success") {
                this.Listar();
              }
            },
          ]);
        }
      });
    },


    // INICIALIZAR SELECT2 EN LOS LINES //
    inicializarSelect2() {
      $(".select2").each(function() {
        if ($(this).hasClass("select2-hidden-accessible")) {
          $(this).select2("destroy");
        }
      });
      $(".select2").select2().on("change", (e) => {
        const index = $(e.target).closest(".remision-row").index();
        const selectedValue = $(e.target).val(); 
        this.remisionesLines[index].orden_produccion = selectedValue;
      });
    },

    // CONFIRMACION DE ELIMINACION DE LINE //
    ConfirmarEliminar(index) {
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons
        .fire({
          title: "Alerta",
          text: "¿Está seguro que desea eliminar este registro?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, eliminar",
          cancelButtonText: "No, cancelar",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            this.EliminarItem(index);
            swalWithBootstrapButtons.fire(
              "Eliminado!",
              "El registro ha sido eliminado.",
              "success"
            );
          }
        });
    },

    // ELIMINAR LINE //
    EliminarItem(index) {
      this.remisionesLines.splice(index, 1); 
    },

    // LISTAR LOS DATOS DEL AUTOCOMPLETE DE CONTRATOS //
    ListarContratosOpciones() {
      this.contratos = [];
      vue_global.ajax_peticion("ListarContratos", null, [
        (respuesta) => {
          this.contratos = respuesta.contratos;
          this.$nextTick(() => {
            var Temporal = this.contratos.map(
              (cliente) => `${cliente.consecutivo} - ${cliente.nombre_obra}`
            );
            this.InicializarContratosAutocompletar(Temporal);
          });
        }
      ]);
    },

    // LISTAR LOS DATOS DEL AUTOCOMPLETE DE TRANSPORTADORAS //
    ListarTransportadorasOpciones() {
      this.transportadoras = [];
      vue_global.ajax_peticion("ListarTransportadoras", null, [
        (respuesta) => {
          this.transportadoras = respuesta.transportadoras;
          this.$nextTick(() => {
            var Temporal2 = this.transportadoras.map(
              (cliente) => cliente.descripcion
            );
            this.InicializarTransportadorasAutocompletar(Temporal2);
          });
        }
      ]);
    },

    // LISTAR LOS DATOS DEL AUTOCOMPLETE DE CIUDADES //
    ListarCiudadesOpciones() {
      this.ciudades = [];
      vue_global.ajax_peticion("ListarCiudades", null, [
        (respuesta) => {
          this.ciudades = respuesta.ciudades;
          this.$nextTick(() => {
            var Temporal3 = this.ciudades.map(
              (cliente) => `${cliente.nombre_depto} - ${cliente.nombre_ciudad}`
            );
            // this.InicializarCiudadesAutocompletar(Temporal3);
          });
        }
      ]);
    },

    // LISTAR LOS DATOS DEL AUTOCOMPLETE DE CONDUCTORES //
    ListarConductoresOpciones() {
      this.conductores = [];
      vue_global.ajax_peticion("ListarConductores", null, [
        (respuesta) => {
          this.conductores = respuesta.conductores;
          this.$nextTick(() => {
            var Temporal4 = this.conductores.map(
              (cliente) => `${cliente.nombre} ${cliente.apellido} - ${cliente.identificacion}`
            );
            this.InicializarConductoresAutocompletar(Temporal4);
          });
        }
      ]);
    },

    // LISTAR LOS DATOS DEL AUTOCOMPLETE DE VEHICULOS //
    ListarVehiculosOpciones() {
      this.vehiculos = [];
      vue_global.ajax_peticion("ListarVehiculos", null, [
        (respuesta) => {
          this.vehiculos = respuesta.listavehiculos;
          this.$nextTick(() => {
            var Temporal5 = this.vehiculos.map(
              (cliente) => cliente.descripcion
            );
            this.InicializarVehiculosAutocompletar(Temporal5);
          });
        }
      ]);
    },

    // INICIALIZA EL AUTOCOMPLETE DE CONTRATOS//
		InicializarContratosAutocompletar(Temporal) {
			this.autoCompleteJSContratosInstance = new autoComplete({
				placeHolder: "Ingrese contrato",
				data: {
					src: Temporal,
					cache: false,
				},
				resultItem: {
					highlight: true
				},
				selector: "#autoCompleteContratos",
				events: {
					input: {
						selection: (event) => {
							const selection = event.detail.selection.value;
							const [codigo, nombre] = selection.split(' - '); // Divide en código y nombre
							this.autoCompleteJSContratosInstance.input.value = `${codigo} - ${nombre}`;
							const selectedOption = this.contratos.find(option => option.consecutivo === codigo);
							if (selectedOption) {
								this.valorSeleccionadoContratos = selectedOption;
								this.obtenerCiudadDireccion(this.valorSeleccionadoContratos.id);
								this.filtrarOrdenesProduccion(this.valorSeleccionadoContratos.id);
							}
						}
					},
				},
			});
		},

    // INICIALIZA EL AUTOCOMPLETE DE TRANSPORTADORAS //
    InicializarTransportadorasAutocompletar(Temporal2) {
      this.autoCompleteJSTransportadorasInstance = new autoComplete({
        placeHolder: "Busca aqui las transportadoras...",
        data: {
          src: Temporal2,
          cache: false,
        },
        resultItem: {
          highlight: true
        },
        selector: "#autoCompleteTransportadoras",
        events: {
          input: {
            selection: (event) => {
              const selection = event.detail.selection.value;
              this.autoCompleteJSTransportadorasInstance.input.value = selection;
              const selectedOption = this.transportadoras.find(option => option.descripcion === selection);
              if (selectedOption) {
                this.valorSeleccionadoTransportadora = selectedOption;
              }
            }
          },
        },
      });
    },

    // INICIALIZA EL AUTOCOMPLETE DE CONDUCTORES //
		InicializarConductoresAutocompletar(Temporal4) {
			this.autoCompleteJSConductorInstance = new autoComplete({
				placeHolder: "Ingrese conductor",
				data: {
					src: Temporal4,
					cache: false,
				},
				resultItem: {
					highlight: true
				},
				selector: "#autoCompleteConductor",
				events: {
					input: {
						selection: (event) => {
							const selection = event.detail.selection.value;
							const [nombreCompleto, identificacion] = selection.split(' - ').map(value => value.trim()); // Divide y limpia los valores
							this.autoCompleteJSConductorInstance.input.value = `${identificacion} - ${nombreCompleto}`; // Asigna solo la identificación al input
							
							const selectedOption = this.conductores.find(option => String(option.identificacion) === identificacion);
							if (selectedOption) {
								this.valorSeleccionadoConductor = selectedOption;
							}
						}
					},
				},
			});
		},

    // INICIALIZA EL AUTOCOMPLETE DE VEHICULOS //
    InicializarVehiculosAutocompletar(Temporal5) {
      this.autoCompleteJSVehiculosInstance = new autoComplete({
        placeHolder: "Ingrese Placa",
        data: {
          src: Temporal5,
          cache: false,
        },
        resultItem: {
          highlight: true
        },
        selector: "#autoCompleteVehiculo",
        events: {
          input: {
            selection: (event) => {
              const selection = event.detail.selection.value;
              this.autoCompleteJSVehiculosInstance.input.value = selection;
              const selectedOption = this.vehiculos.find(option => option.descripcion === selection);
              if (selectedOption) {
                this.valorSeleccionadoVehiculo = selectedOption;
              }
            }
          },
        },
      });
    },

    // ABRE MODAL PARA AGREGAR NUEVA TRANSPORTADORA //
    AgregarTransportadora() {
      $("#exampleModalTransportadora").modal("show");
    },

    // AGREGA UNA NUEVA TRANSPORTADORA //
    CrearTransportadoraDesdeRemision() {
      vue_global.ajax_peticion("GuardarTransportadora", this.registroTransportadora, [
        (respuesta) => {
          Swal.fire({
            icon: respuesta.Tipo,
            title: respuesta.Titulo,
            text: respuesta.Respuesta,
            timer: 1500,
          });
          if (respuesta.Tipo == "success") {
						this.registroTransportadora.descripcion = "";
            this.CerrarModalTransportadora();
            if (this.autoCompleteJSTransportadorasInstance) {
              this.autoCompleteJSTransportadorasInstance.unInit();
              this.autoCompleteJSTransportadorasInstance = null;
            }
            this.$nextTick(() => {
              this.ListarTransportadorasOpciones();
            });
          }
        },
      ]);
    },

    // AGREGA UN NUEVO CONDUCTOR //
    CrearConductorDesdeRemision() {
      vue_global.ajax_peticion("GuardarConductor", this.registroConductor, [
        (respuesta) => {
          Swal.fire({
            icon: respuesta.Tipo,
            title: respuesta.Titulo,
            text: respuesta.Respuesta,
            timer: 1500,
          });
          if (respuesta.Tipo == "success") {
            this.CerrarModalConductor();
						this.registroConductor.identificacion = "";
						this.registroConductor.nombre = "";
						this.registroConductor.apellido = "";
            if (this.autoCompleteJSConductorInstance) {
              this.autoCompleteJSConductorInstance.unInit();
              this.autoCompleteJSConductorInstance = null;
            }
            this.$nextTick(() => {
              this.ListarConductoresOpciones();
            });
          }
        },
      ]);
    },

    // AGREGA UN NUEVO VEHICULO //
    CrearVehiculoDesdeRemision() {
      let tipo_vehiculo = $("#sel_tipo_vehiculo_cv_").val();
      this.registroVehiculo.id_tipo_vehiculo = tipo_vehiculo;
      vue_global.ajax_peticion("GuardarVehiculo", this.registroVehiculo, [
        (respuesta) => {
          Swal.fire({
            icon: respuesta.Tipo,
            title: respuesta.Titulo,
            text: respuesta.Respuesta,
            timer: 1500,
          });
          if (respuesta.Tipo == "success") {
            this.CerrarModalVehiculo();
						this.registroVehiculo.placa = "";
						this.registroVehiculo.marca = "";
						this.registroVehiculo.modelo = "";
						$("#sel_tipo_vehiculo_cv_").val("").trigger("change");
            if (this.autoCompleteJSVehiculosInstance) {
              this.autoCompleteJSVehiculosInstance.unInit();
              this.autoCompleteJSVehiculosInstance = null;
            }
            this.$nextTick(() => {
              this.ListarVehiculosOpciones();
            });
          }
        },
      ]);
    },

    // CIERRA EL MODAL DE TRANSPORTADORA //
    CerrarModalTransportadora() {
      $("#exampleModalTransportadora").modal("hide");
    },

    // ABRE MODAL PARA AGREGAR NUEVO CONDUCTOR //
    AgregarConductor() {
      $("#exampleModalConductor").modal("show");
    },

    // CIERRA EL MODAL DE CONDUCTOR //
    CerrarModalConductor() {
      $("#exampleModalConductor").modal("hide");
    },

    // ABRE MODAL PARA AGREGAR NUEVO VEHICULO //
    AgregarVehiculo() {
      $("#exampleModalVehiculo").modal("show");
    },

    // CIERRA EL MODAL DE VEHICULO //
    CerrarModalVehiculo() {
      $("#exampleModalVehiculo").modal("hide");
    },

    // FORMATEA LA FECHA //
		formatDate(fecha) {
			const meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
			const [year, month, day] = fecha.split("-");
			return `${meses[parseInt(month, 10) - 1]} ${parseInt(day, 10)}, ${year}`;
		},

    // FILTRA LAS ORDENES PRODUCCION POR CONTRATO //
    filtrarOrdenesProduccion(id) {
      vue_global.ajax_peticion("filtrarOrdenesProduccion", id, [
        (respuesta) => {
          this.ordenesProduccion = respuesta.ordenes;
        }
      ]);
    },

    // TRAE LA CIUDAD Y DIRECCION DE LA OBRA //
		obtenerCiudadDireccion(id) {
      vue_global.ajax_peticion("obtenerCiudadDireccion", id, [
        (respuesta) => {
          console.log(respuesta);
					let direccion =respuesta.ordenes[0].direccion;
          let municipio = respuesta.ordenes[0].municipio;
          let departamento = respuesta.ordenes[0].departamento;
					this.registro.direccion = direccion;
					$("#txt_direccion").val(direccion).trigger("change");
          let ciudadDepartamento = `${municipio}, ${departamento}`;
          console.log(ciudadDepartamento);
					this.registro.ciudad = ciudadDepartamento;
					$("#txt_ciudad").val(ciudadDepartamento).trigger("change");
        }
      ]);
    },

    FiltrarRadicadosPorFecha() {
      this.rangoFechas = [];
      $("#txt_busqueda_datatable").val("");
      
      this.rangoFechas = this.ConvertirFecha(this.fechas);
      if (this.rangoFechas.fechaInicio == "") {
          Swal.fire({
              icon: "warning",
              title: "Alerta",
              text: "Por favor seleccione rango de fecha",
          });
          return false;
      }
      if (this.rangoFechas.fechaFin == "") {
          this.rangoFechas.fechaFin = this.rangoFechas.fechaInicio;
      }
      console.log(this.rangoFechas);
      
      console.log(this.remisionesold); 
      console.log(this.remisiones);
      
      this.remisiones = this.remisionesold.filter(item => item.fecha >= this.rangoFechas.fechaInicio && item.fecha <= this.rangoFechas.fechaFin);
      
      vue_global.ajax_datatable_peticion("table_remisiones");
    },

    ConvertirFecha(fechaRango) {
    if (!fechaRango) {
        return { fechaInicio: "", fechaFin: "" };
    }

    let fechas = fechaRango.split(' to ');
    let rangoFechas = {
        fechaInicio: fechas[0] || "",
        fechaFin: fechas[1] || ""
    };

    return rangoFechas;
    },

    descargarPDF(id) {
      let fechaActual = new Date();
      let fechaFormateada = `${fechaActual.getFullYear()}-${(fechaActual.getMonth() + 1)
        .toString()
        .padStart(2, "0")}-${fechaActual.getDate().toString().padStart(2, "0")}`;
    
      vue_global.ajax_peticion("obtenerDatosPdf", id, [
        (respuesta) => {
          if (respuesta.Tipo == "success") {
            this.info = respuesta.remision;
            this.info_lines = respuesta.lines;
            console.log(this.info);
            console.log(this.info_lines);

            // ENCABEZADO DE LA OBRA 
            let obra = this.info[0].nombreObra;
            let codigo = this.info[0].codigo;
            let codigoObra = this.info[0].consecutivo;
            let direccion = this.info[0].direccion;
            let transportadora = this.info[0].nombreTransportadora;
            let observacion = this.info[0].observaciones;
            let valor = this.info[0].valor;
            let valorFormateado = valor.toLocaleString('es-CO', { style: 'decimal', minimumFractionDigits: 2, maximumFractionDigits: 2 });
            console.log(valorFormateado);
            let fecha = this.info[0].fecha;
            let ciudad = `${this.info[0].municipio}, ${this.info[0].departamento}`;
            let conductor = `${this.info[0].nombreConductor}  ${this.info[0].apellidoConductor}`.toUpperCase();
            let placa = this.info[0].placa;
            let sello = this.info[0].sello_seguridad.toString();
    
            const itemsPorPagina = 21; // Máximo de filas por página
            const totalPaginas = Math.ceil(this.info_lines.length / itemsPorPagina);
    
            let contenidoHTML = "";
    
            // Generar tablas paginadas
            for (let pagina = 0; pagina < totalPaginas; pagina++) {
              const inicio = pagina * itemsPorPagina;
              const fin = inicio + itemsPorPagina;
    
              const itemsPagina = this.info_lines.slice(inicio, fin);
    
              contenidoHTML += `
                <div style="font-family: Arial, sans-serif; line-height: 1.4; ">
                  <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px;">
                    <div style="text-align: left;">
                      <p style="margin: 0;">Remisión de despacho: #${codigo}</p>
                    </div>
                    <div style="text-align: center; flex-grow: 1;">
                      <p style="margin: 0; text-align: center;">Página ${pagina + 1} de ${totalPaginas}</p>
                    </div>
                    <div style="text-align: right;">
                      <p style="margin: 0;">Fecha de generación: ${fechaFormateada}</p>
                    </div>
                  </div>
                  <div style="padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                    <!-- Columna 1: Logo -->
                    <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px">
                      <img src="https://skala.sodeker.com/build/images/ventanar_logo_2.png" alt="Logo" style="width: 150px; height: auto;">
                    </div>
                    <!-- Columna 2: Remisión -->
                    <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
                      <p style="margin: 0; font-size: 12px">REMISIÓN DE DESPACHO</p>
                      <p style="margin: 0; font-weight: bold;">${codigo}</p>
                    </div>
                    <!-- Columna 3: Campos (Obra, Versión, Fecha) -->
                    <div style="flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-end;">
                      <p style="margin: 0; font-size: 9px;">
                        <strong>CODIGO:</strong> F-DES-003
                      </p>
                      <p style="margin: 0; font-size: 9px;">
                        <strong>VERSIÓN:</strong> 05
                      </p>
                      <p style="margin: 0; font-size: 9px;">
                        <strong>FECHA:</strong> 15-11-2022
                      </p>
                    </div>
                  </div>
                  <div style="display: flex;">
                    <!-- Columna 1: Campos -->
                    <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                      <div style="padding:10px;">
                        <p style="margin: 0; font-size: 9px; ">
                          <strong>OBRA:</strong> ${obra}
                        </p>
                        <p style="margin: 0; font-size: 9px; ">
                          <strong>CODIGO OBRA:</strong> ${codigoObra}
                        </p>
                        <p style="margin: 0; font-size: 9px; ">
                          <strong>DIRECCION:</strong> ${direccion}
                        </p>
                        <p style="margin: 0; font-size: 9px; ">
                          <strong>TRANSPORTADORA:</strong> ${transportadora}
                        </p>
                      </div>
                    </div>
                    <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
                      <div style="padding:10px;">
                        <p style="margin: 0; font-size: 9px;">
                          <strong>FECHA:</strong> ${fecha}
                        </p>
                        <p style="margin: 0; font-size: 9px; ">
                          <strong>CIUDAD:</strong> ${ciudad}
                        </p>
                        <p style="margin: 0; font-size: 9px;">
                          <strong>CONDUCTOR:</strong> ${conductor}
                        </p>
                        <p style="margin: 0; font-size: 9px;">
                          <strong>PLACA VEHICULO:</strong> ${placa}
                        </p>
                      </div>
                    </div>
                  </div>
                  <div style="display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                    <div style="text-align: center; width: 50%;">
                      <p style="margin: 0; font-size: 9px; border-right: 1px solid black">
                        <strong>SELLO SEGURIDAD:</strong>
                      </p>
                    </div>
                    <div style="text-align: center;  width: 50%;">
                      <p style="margin: 0; font-size: 9px;">${sello}</p>
                    </div>
                  </div>
                  <div style="page-break-after: always;">
                    <table style="width: 100%; text-align: center;">
                      <thead>
                        <tr style="text-align: center; background-color: #ffffff">
                          <th style="font-size: 9px; border-right: 1px solid black; border-left: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px;">OP</th>
                          <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px;  word-wrap: break-word;">DESCRIPCIÓN</th>
                          <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">CANT.</th>
                          <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">OBSERVACIÓN</th>
                        </tr>
                      </thead>
                      <tbody> ${itemsPagina .map((line, index) => ` <tr style="background-color: ${
                        (inicio + index) % 2 === 0 ? " #f2f2f2" : "#ffffff" };">
                          <td style="font-size: 9px; border-bottom: 1px solid black; border-left: 1px solid black; border-right: 1px solid black; padding: 3px;">${line.ordenes}</td>
                          <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; max-width: 200px; word-wrap: break-word;">${line.descripcion}</td>
                          <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${line.cantidad}</td>
                          <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; max-width: 200px; word-wrap: break-word;">${line.observacion}</td>
                        </tr>`) .join("")} ${Array.from( { length: itemsPorPagina - itemsPagina.length }, (_, index) => ` <tr style="background-color: ${
                        (inicio + itemsPagina.length + index) % 2 === 0
                          ? " #f2f2f2" : "#ffffff" };">
                          <td style="font-size: 9px; border-bottom: 1px solid black; border-left: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                          <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                          <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                          <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                        </tr>`) .join("")} </tbody>
                    </table>`;
                    if(pagina === totalPaginas -1) {
                      contenidoHTML += `
                      <div style="padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-top: 5px; border: 1px solid black;">
                      <!--  2: Remisión -->
                      <div style="width: 20%; text-align:start; justify-content: start; padding:30px 30px 30px 0 ; border-right: 1px solid black;">
                        <p style="margin: 0; font-size: 9px; padding-left:0px;">
                          <strong> OBSERVACIONES: </strong>
                        </p>
                      </div>
                      <div style="font-size: 9px;flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-end;">${observacion}</div>
                    </div>
                    <div style="padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-top: 5px; border: 1px solid black;">
                      <!--  2: Remisión -->
                      <div style="width: 40%; text-align: center; justify-content: center; padding:5px; border-right: 1px solid black;">
                        <p style="margin: 0; font-size: 9px">
                          <strong> ESTA MERCANCIA SE VALORA EN: </strong>
                        </p>
                      </div>
                      <div style="flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-start;font-size: 10px">$${valorFormateado} </div>
                    </div>
                    <div style="padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-top: 20px; ">
                      <!--  2: Remisión -->
                      <div style="width: 40%; text-align: center; justify-content: center; margin-top:40px; border-top:1px solid black;">
                        <p style="margin: 0; font-size: 9px">
                          <strong> DESPACHADO POR: </strong>
                        </p>
                      </div>
                      <div style="width: 40%; text-align: center; justify-content: center; margin-top:40px; border-top:1px solid black;">
                        <p style="margin: 0; font-size: 9px">
                          <strong> TRANSPORTADO POR: </strong>
                        </p>
                      </div>
                      <div style="width: 40%; text-align: center; justify-content: center; margin-top:40px; border-top:1px solid black;">
                        <p style="margin: 0; font-size: 9px">
                          <strong> RECIBIDO: </strong>
                        </p>
                      </div>
                    </div>
                    <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
                      <div style="text-align: left;">
                        <p style="margin: 0;">Documento generado automáticamente</p>
                      </div>
                      <div style="text-align: right;">
                        <p style="margin: 0;">Skala - Sodeker SAS</p>
                      </div>
                    </div>`;
                    }
                contenidoHTML += `</div>`;
            }
    
            // Generar el PDF desde HTML
            const opciones = {
              margin: [15, 20, 10, 20], // Márgenes
              filename: `remision_${this.info[0].nombreObra}_${fechaFormateada}.pdf`,
              image: { type: "jpeg", quality: 0.98 },
              html2canvas: { scale: 2 },
              jsPDF: { unit: "mm", format: "a4", orientation: "portrait" },
            };
            html2pdf().set(opciones).from(contenidoHTML).save();
          }
        },
      ]);
    },
    ObtenerFechaMounted() {
      let now = new Date();
      // Obtener el primer y último día del mes actual
      let firstDayOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
      let lastDayOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0);
      // Función personalizada para formatear la fecha
      function formatDate(date) {
          const day = date.getDate().toString().padStart(2, '0'); // Asegura que el día siempre sea de 2 dígitos
          const monthNames = ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];
          const month = monthNames[date.getMonth()]; // Obtiene el nombre del mes abreviado
          const year = date.getFullYear();
          return `${day} ${month} ${year}`;
      }
      // Formatear el primer y último día del mes usando la función personalizada
      let formattedFirstDay = formatDate(firstDayOfMonth);
      let formattedLastDay = formatDate(lastDayOfMonth);
      // Devolver el rango de fechas
      return `${formattedFirstDay} to ${formattedLastDay}`;
  },
  },

  mounted() {
  //   flatpickr("#text_rango_fechas", {
  //     mode: "range",
  //     dateFormat: "Y-m-d",
      
  //     onChange: (selectedDates, dateStr) => {
  //         this.fechas = dateStr;
  //     },
  // });
  this.fechas = this.ObtenerFechaMounted();
    $(".select2TipoVehiculo").select2({
      dropdownParent: $("#exampleModalVehiculo"),
    });
    this.remisiones = [];
    vue_global.ajax_peticion("ListarRemisiones", null, [
      (respuesta) => {
        this.EliminarVacio();
        this.remisiones = respuesta.remisiones;
        $("#table_remisiones").css("visibility", "visible");
        this.$nextTick(() => {
          $("#table_remisiones").dataTable({
            searching: false,
            destroy: true,
            bLengthChange: false,
            bInfo: false,
            bFilter: true,
            language: {
              decimal: "",
              emptyTable: "No hay información",
              info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
              infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
              infoFiltered: "(Filtrado de _MAX_ total entradas)",
              infoPostFix: "",
              thousands: ",",
              lengthMenu: "Mostrar _MENU_ Entradas",
              loadingRecords: "Cargando...",
              processing: "Procesando...",
              search: "Buscar:",
              zeroRecords: "Sin resultados encontrados",
              paginate: {
                first: "Primero",
                last: "Ultimo",
                next: "Siguiente",
                previous: "Anterior",
              },
            },
          });
        });
      },
    ]);
  },
});