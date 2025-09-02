let vue_formulario_calidad = new Vue({
    el: "#app",
    data: {
        registro: {
            descripcion: "",
            estado: "",
            id: "",
        },
        btnMostrar: "",
        formulario_calidad: [],
    },
    methods: {
        Nuevo() {
            this.LimpiarCampos();
            $("#modal_formulario_calidad").modal("show");
            $("#sel_estado").val("1").trigger("change");
            this.btnMostrar = "Nuevo";
        },
        LimpiarCampos() {
            this.registro.descripcion = "";
            this.registro.estado = "";
            this.registro.id = "";
        },
        ListarFormularioCalidad() {
            if ($.fn.dataTable.isDataTable("#tabla_formulario_calidad")) {
                let table = $("#tabla_formulario_calidad").DataTable();
                table.destroy();
            }
            this.formulario_calidad = [];
            vue_global.ajax_peticion(
                "ListarFormularioCalidad",
                { modulo: "formulario-calidad" },
                [
                    (respuesta) => {
                        this.formulario_calidad = respuesta.formulario_calidad;
                        this.formulario_calidadold =
                            respuesta.formulario_calidad;
                        this.IniciarTabla("tabla_formulario_calidad");
                    },
                ]
            );
        },
        BuscarFormularioCalidad() {
            let dato = $("#txt_busqueda_formulario_calidad")
                .val()
                .toLowerCase();
            if (dato == "") {
                this.formulario_calidad = this.formulario_calidadold;
                this.IniciarTabla("tabla_formulario_calidad");
                return false;
            }
            if (this.formulario_calidadold.length == 0) {
                this.formulario_calidadold = this.formulario_calidad;
            }
            let personas = this.formulario_calidadold;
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
            this.formulario_calidad = personasFiltradas;
            this.IniciarTabla("tabla_formulario_calidad");
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        GuardarFormularioCalidad() {
            let estado = $("#sel_estado").val();
            if (this.registro.descripcion == "") {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Debe ingresar una descripción.",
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
                    title: "!Alerta¡",
                    text: "¿Está seguro que desea guardar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Sí, guardar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            descripcion: this.registro.descripcion,
                            estado: estado,
                        };
                        vue_global.ajax_peticion(
                            "GuardarFormularioCalidad",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        $("#modal_formulario_calidad").modal(
                                            "hide"
                                        );
                                        this.ListarFormularioCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ActualizarFormularioCalidad() {
            let estado = $("#sel_estado").val();
            if (this.registro.descripcion == "") {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Debe ingresar una descripción.",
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
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Sí, actualizar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            descripcion: this.registro.descripcion,
                            estado: estado,
                            id: this.registro.id,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarFormularioCalidad",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        $("#modal_formulario_calidad").modal(
                                            "hide"
                                        );
                                        this.ListarFormularioCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarFormularioCalidad(id, tipo) {
            this.btnMostrar = tipo;
            this.LimpiarCampos();
            let registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarFormularioCalidad", registro, [
                (respuesta) => {
                    this.registro.descripcion =
                        respuesta.formulario_calidad.descripcion;
                    this.registro.estado = respuesta.formulario_calidad.estado;
                    this.registro.id = respuesta.formulario_calidad.id;
                    $("#sel_estado")
                        .val(respuesta.formulario_calidad.estado)
                        .trigger("change");
                    $("#modal_formulario_calidad").modal("show");
                },
            ]);
        },
        EliminarFormularioCalidad(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta¡",
                    text: "¿Está seguro que desea eliminar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Sí, eliminar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion(
                            "EliminarFormularioCalidad",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarFormularioCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        this.ListarFormularioCalidad();
        $("#sel_estado").select2({
            dropdownParent: $("#modal_formulario_calidad"),
        });
    },
});
