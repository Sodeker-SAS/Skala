var vue_vehiculo = new Vue({
  el: "#app",
  data: {
    vehiculos: [],
    vehiculos_old: [],
    tipos_vehiculos: [],
    registro: {
      id: "",
      descripcion: "",
      marca: "",
      modelo: "",
      id_tipo_vehiculo: "",
    },
    botonMostrar: "",
    botonMostraVehiculos: "",
    tipoUser: "",
  },
  methods: {
    // vaciarCampos() {
    //   this.registro.id = "";
    //   this.registro.descripcion = "";
    //   this.registro.marca = "";
    //   this.registro.modelo = ""; 
    //   this.registro.id_tipo_vehiculo = "";
    //   $("#sel_tipo_vehiculo").val(0).trigger("change");
    //   $(".accion").prop("disabled", false);
    // },
    Listar() {
      $("#table_vehiculos").css("visibility", "hidden");
      this.vehiculos = [];
      //Buscar si la libreria datatable se encuentra activa, de ser asi, destruirla
      if ($.fn.dataTable.isDataTable("#table_vehiculos")) {
        var table = $("#table_vehiculos").DataTable();
        table.destroy();
      }
      //Este es el metodo para llamar las rutas.
      vue_global.ajax_peticion("ListarVehiculos", null, [
        (respuesta) => {
          this.vehiculos = respuesta.listavehiculos;
          this.tipoUser = respuesta.tipoUser;
          $("#table_vehiculos").css("visibility", "visible");
          this.$nextTick(() => {
            // setTimeout(() => {
            // }, 500);
            $("#table_vehiculos").DataTable({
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
              setTimeout(() => {
                  $("#layout-wrapper").css("display", "");
                  $("#cargando-skala").css("display", "none");
              }, 1000);
          });
        },
      ]);
    },
    filtrarArray(dato) {
      var arrayItems = this.vehiculos_old;
      if (dato == "start") {
          this.vehiculos = this.vehiculos_old;
      } else {
          const result = arrayItems.filter((word) => word.estado == dato);
          this.vehiculos = result;
      }
      this.iniciarTabla("table_tipos_vehiculos");
  },
  busquedaTable() {
      var dato = $("#txt_busqueda_datatable").val().toLowerCase();
      if (dato == "") {
          this.vehiculos = this.vehiculos_old;
          this.iniciarTabla("table_tipos_vehiculos");
          return false;
      }
      if (this.vehiculos_old.length == 0) {
          this.vehiculos_old = this.vehiculos;
      }
      var personas = this.vehiculos_old;
      console.log(personas);
      var personasFiltradas = $.grep(personas, function (persona) {
          for (var propiedad in persona) {
              if (persona[propiedad] != null) {
                  console.log(persona[propiedad]);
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
      this.vehiculos = personasFiltradas;
      this.iniciarTabla("table_tipos_vehiculos");
  },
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
    Nuevo() {
      // this.vaciarCampos();
      // $("#exampleModal").modal("show");
      // $("#btn_crear").css("display", "block");
      // this.botonMostrar = "Nuevo";
      this.$refs.modalVehiculoComponent.Nuevo();
    },
    Crear() {
      this.$refs.modalVehiculoComponent.Crear();
      // var descripcion = $("#txt_placa").val();
      // if (descripcion == "") {
      //   Swal.fire({
      //     icon: "warning",
      //     title: "Alerta",
      //     text: "Por favor ingrese una placa",
      //     timer: 1500,
      //   });
      //   return false;
      // }
      // let id_tipo_vehiculo = $("#sel_tipo_vehiculo").val();
      // if (id_tipo_vehiculo == 0) {
      //   Swal.fire({
      //     icon: "warning",
      //     title: "Alerta",
      //     text: "Por favor seleccione tipo vehículo",
      //     timer: 1000,
      //   });
      //   return false;
      // }
      // this.registro.id_tipo_vehiculo = id_tipo_vehiculo;
      // vue_global.ajax_peticion("GuardarVehiculo", this.registro, [
      //   (respuesta) => {
      //     console.log(respuesta);
      //     //si la respuesta es positiva, oculte "hiden" el modal
      //     if (respuesta.Tipo == "success") {
      //       $("#exampleModal").modal("hide");
      //       this.Listar();
      //     } else if (respuesta.Tipo == "warning") {
      //       Swal.fire({
      //         icon: respuesta.Tipo,
      //         title: respuesta.Titulo,
      //         text: respuesta.Respuesta,
      //         timer: 1500,
      //       });
      //     }
      //   },
      // ]);
    },
    Eliminar(id) {
      this.$refs.modalVehiculoComponent.Eliminar(id);
      // this.registro.id = id;
      // const swalWithBootstrapButtons = Swal.mixin({
      //   customClass: {
      //     confirmButton: "btn btn-success",
      //     cancelButton: "btn btn-danger",
      //   },
      //   buttonsStyling: false,
      // });
      // swalWithBootstrapButtons
      //   .fire({
      //     title: "¿Está seguro que desea eliminar este registro?",
      //     text: "El registro se eliminara permanentemente",
      //     icon: "warning",
      //     showCancelButton: true,
      //     showCloseButton: true,
      //     confirmButtonText: "SI, eliminar!",
      //     cancelButtonText: "No, cancelar!",
      //     reverseButtons: true,
      //   })
      //   .then((result) => {
      //     if (result.isConfirmed) {
      //       vue_global.ajax_peticion("EliminarVehiculo", this.registro, [
      //         (respuesta) => {
      //           Swal.fire({
      //             icon: respuesta.Tipo,
      //             title: respuesta.Titulo,
      //             text: respuesta.Respuesta,
      //             timer: 1500,
      //           });
      //           if (respuesta.Tipo == "success") {
      //             this.Listar();
      //           }
      //         },
      //       ]);
      //     }
      //   });
    },
    Mostrar(id, accion) {
      this.$refs.modalVehiculoComponent.Mostrar(id,accion);
      // $("#btn_crear").css("display", "none");
      // var self = this;
      // this.botonMostrar = accion;
      // this.registro.id = id;
      // vue_global.ajax_peticion("MostrarVehiculo", this.registro, [
      //   (respuesta) => {
      //     $("#exampleModal").modal("show");
      //     this.registro.id = respuesta.vehiculos.id;
      //     this.registro.descripcion = respuesta.vehiculos.descripcion;
      //     this.registro.marca = respuesta.vehiculos.marca;
      //     this.registro.modelo = respuesta.vehiculos.modelo;
      //     $("#sel_tipo_vehiculo").val(respuesta.vehiculos.id_tipo_vehiculo).trigger("change");
      //     switch (accion) {
      //       case "editar":
      //         $(".accion").prop("disabled", false);
      //         $("#btn_actualizar").show();
      //         break;
      //       case "ver":
      //         $(".accion").prop("disabled", true);
      //         $("#btn_actualizar").hide();
      //         break;
      //     }
      //   },
      // ]);
    },
    Actualizar() {
      this.$refs.modalVehiculoComponent.Actualizar();
      // const swalWithBootstrapButtons = Swal.mixin({
      //   customClass: {
      //     confirmButton: "btn btn-success",
      //     cancelButton: "btn btn-danger",
      //   },
      //   buttonsStyling: false,
      // });
      // swalWithBootstrapButtons
      //   .fire({
      //     title: "¿Está seguro que desea actualizar este registro?",
      //     text: "El registro se tomara los cambios",
      //     icon: "warning",
      //     showCancelButton: true,
      //     showCloseButton: true,
      //     confirmButtonText: "SI, actualizar!",
      //     cancelButtonText: "No, cancelar!",
      //     reverseButtons: true,
      //   })
      //   .then((result) => {
      //     if (result.isConfirmed) {
      //       var descripcion = $("#txt_placa").val();
      //       if (descripcion == "") {
      //         Swal.fire({
      //           icon: "warning",
      //           title: "Alerta",
      //           text: "Por favor ingrese una placa",
      //           timer: 1500,
      //         });
      //         return false;
      //       }
      //       let id_tipo_vehiculo = $("#sel_tipo_vehiculo").val();
      //       this.registro.id_tipo_vehiculo = id_tipo_vehiculo;
      //       if (id_tipo_vehiculo == 0) {
      //         Swal.fire({
      //           icon: "warning",
      //           title: "Alerta",
      //           text: "Por favor seleccione tipo vehículo",
      //           timer: 1000,
      //         });
      //         return false;
      //       }
      //       vue_global.ajax_peticion("ActualizarVehiculo", this.registro, [
      //         (respuesta) => {
      //           Swal.fire({
      //             icon: respuesta.Tipo,
      //             title: respuesta.Titulo,
      //             text: respuesta.Respuesta,
      //             timer: 1500,
      //           });
      //           if (respuesta.Tipo == "success") {
      //             $("#exampleModal").modal("hide");
      //             this.Listar();
      //           }
      //         },
      //       ]);
      //     }
      //   });
    },
    ListarTiposVehiculos() {
      // this.tipos_vehiculos = [];
      // vue_global.ajax_peticion("ListarTiposVehiculos", null, [
      //   (respuesta) => {
      //       this.tipos_vehiculos = respuesta.lista_tipos_vehiculos;
      //   },
      // ]);
    },
  },
  mounted() {
    this.Listar();
    // this.ListarTiposVehiculos();
    $(".select2").select2({
      dropdownParent: $("#exampleModal"),
  });
  },
});
