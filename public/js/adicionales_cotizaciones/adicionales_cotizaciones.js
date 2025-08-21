var vue_adicionales_cotizaciones = new Vue({
    el: "#app",
    data: {
        registro: {
            id: "",
            descripcion: "",
            estado: true,
        },
        adicionales_cotizaciones: [],
        adicionales_cotizacionesold: [],
        unidades: [],
        btnMostrar: "",
    },
    methods: {
        LimpiarFormulario() {
            this.registro = {
                id: "",
                descripcion: "",
                estado: true,
            };
            $("#txt_precio_adicional").val("");
            $("#sel_unidad_adicional").val(0).trigger("change");
        },
        Nuevo() {
            this.btnMostrar = "nuevo";
            this.LimpiarFormulario();
            $("#modal_adicional").modal("show");
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        Listar() {
            this.adicionales_cotizaciones = [];
            this.adicionales_cotizacionesold = [];
            this.unidades = [];
            if ($.fn.dataTable.isDataTable("#tabla_adicionales")) {
                let table = $("#tabla_adicionales").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarAdicionalesCotizaciones", null, [
                (respuesta) => {
                    this.adicionales_cotizaciones =
                        respuesta.adicionales_cotizaciones;
                    this.adicionales_cotizacionesold =
                        respuesta.adicionales_cotizaciones;
                    this.unidades = respuesta.unidades;
                    this.IniciarTabla("tabla_adicionales");
                },
            ]);
        },
        GuardarAdicional() {
            let id_unidad = $("#sel_unidad_adicional").val();
            let precio = $("#txt_precio_adicional").val();
            if (this.registro.descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Descripción",
                });
                return false;
            }
            if (precio == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Precio",
                });
                return false;
            }
            if (!id_unidad || id_unidad == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Unidad",
                });
                return false;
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
                    title: "¡Alerta!",
                    text: "¿Está seguro que desea guardar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let precio_formateado = precio
                            .toString()
                            .replace(/\./g, "")
                            .replace(/,/g, ".");
                        let registro = {
                            descripcion: this.registro.descripcion,
                            precio: precio_formateado,
                            estado: this.registro.estado,
                            id_unidad: id_unidad,
                        };
                        vue_global.ajax_peticion(
                            "GuardarAdicionalCotizacion",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.tipo,
                                        title: respuesta.titulo,
                                        text: respuesta.mensaje,
                                        timer: 1500,
                                    });
                                    if (respuesta.tipo == "success") {
                                        $("#modal_adicional").modal("hide"); //Cerrar modal
                                        this.LimpiarFormulario();
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarAdicional(id, tipo) {
            this.registro.id = id;
            let registro = {
                id: id,
            };
            this.btnMostrar = tipo;
            vue_global.ajax_peticion("MostrarAdicionalCotizacion", registro, [
                (respuesta) => {
                    this.registro = respuesta.adicional_cotizacion;
                    this.registro.estado =
                        this.registro.estado == 1 ? true : false;
                    $("#txt_precio_adicional").val(
                        this.FormatearNumeroMostrar(this.registro.precio)
                    );
                    $("#sel_unidad_adicional")
                        .val(this.registro.id_unidad)
                        .trigger("change");
                    $("#modal_adicional").modal("show");
                },
            ]);
        },
        ActualizarAdicional() {
            let id_unidad = $("#sel_unidad_adicional").val();
            let precio = $("#txt_precio_adicional").val();
            if (this.registro.descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Descripción",
                });
                return false;
            }
            if (precio == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Precio",
                });
                return false;
            }
            if (!id_unidad || id_unidad == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Unidad",
                });
                return false;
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
                    title: "¡Alerta!",
                    text: "¿Está seguro que desea actualizar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let precio_formateado = precio
                            .toString()
                            .replace(/\./g, "")
                            .replace(/,/g, ".");
                        let registro = {
                            id: this.registro.id,
                            descripcion: this.registro.descripcion,
                            precio: precio_formateado,
                            estado: this.registro.estado,
                            id_unidad: id_unidad,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarAdicionalCotizacion",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.tipo,
                                        title: respuesta.titulo,
                                        text: respuesta.mensaje,
                                        timer: 1500,
                                    });
                                    if (respuesta.tipo == "success") {
                                        $("#modal_adicional").modal("hide"); //Cerrar modal
                                        this.LimpiarFormulario();
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        EliminarAdicional(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: "¿Está seguro que desea eliminar este registro?",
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
                            id: id,
                        };
                        vue_global.ajax_peticion(
                            "EliminarAdicionalCotizacion",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.tipo,
                                        title: respuesta.titulo,
                                        text: respuesta.mensaje,
                                        timer: 1500,
                                    });
                                    if (respuesta.tipo == "success") {
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        BuscarAdicional() {
            let dato = $("#txt_busqueda_adicional").val().toLowerCase();
            if (dato == "") {
                this.adicionales_cotizaciones =
                    this.adicionales_cotizacionesold;
                this.IniciarTabla("tabla_adicionales");
                return false;
            }
            if (this.adicionales_cotizacionesold.length == 0) {
                this.adicionales_cotizacionesold =
                    this.adicionales_cotizaciones;
            }
            let personas = this.adicionales_cotizacionesold;
            let personasFiltradas = $.grep(personas, function (persona) {
                for (let propiedad in persona) {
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
            this.adicionales_cotizaciones = personasFiltradas;
            this.IniciarTabla("tabla_adicionales");
        },
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
        },
        CambiarEstadoAdicional(id, estado) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            let mensaje =
                estado == 0
                    ? "¿Está seguro que desea inactivar este registro?"
                    : "¿Está seguro que desea activar este registro?";
            let textoBoton = estado == 0 ? "Sí, inactivar!" : "Sí, Activar!";
            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: mensaje,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: textoBoton,
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: id,
                            estado: estado,
                        };
                        vue_global.ajax_peticion(
                            "CambiarEstadoAdicionalCotizacion",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.tipo,
                                        title: respuesta.titulo,
                                        text: respuesta.mensaje,
                                        timer: 1500,
                                    });
                                    if (respuesta.tipo == "success") {
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
    },

    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        $(".select").select2({
            dropdownParent: $("#modal_adicional"),
        });
        this.Listar();
        vue_global.numeralFormatting("#txt_precio_adicional");
    },
});
