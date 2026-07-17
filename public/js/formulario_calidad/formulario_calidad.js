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
        formularioCalidadTodos: [],
        formularioCalidadOld: [],
        sistemas: [],
        filtroSistema: "todos",
        filtroSistemaLabel: "Todos",
    },
    methods: {
        Nuevo() {
            this.LimpiarCampos();
            $("#modal_formulario_calidad").modal("show");
            $("#sel_estado").val("1").trigger("change");
            $("#sel_sistemas").val(null).trigger("change");
            this.btnMostrar = "Nuevo";
        },
        LimpiarCampos() {
            this.registro.descripcion = "";
            this.registro.estado = "";
            this.registro.id = "";
        },
        parseIdsSistemas(ids) {
            if (ids == null || ids === "") {
                return [];
            }
            if (typeof ids === "string") {
                try {
                    ids = JSON.parse(ids || "[]");
                } catch (e) {
                    return [];
                }
            }
            if (!Array.isArray(ids)) {
                return [];
            }
            return ids
                .map(function (id) {
                    return String(id);
                })
                .filter(function (id) {
                    return id !== "" && id !== "null" && id !== "undefined";
                });
        },
        nombresSistemas(item) {
            let ids = this.parseIdsSistemas(
                item ? item.ids_sistemas_produccion : null
            );
            if (ids.length === 0) {
                return "SIN DEFINIR";
            }
            let mapa = {};
            (this.sistemas || []).forEach(function (sistema) {
                mapa[String(sistema.id)] = sistema.descripcion;
            });
            let nombres = ids
                .map(function (id) {
                    return mapa[id] || null;
                })
                .filter(Boolean);
            return nombres.length ? nombres.join(", ") : "SIN DEFINIR";
        },
        filtrarPorSistema(list) {
            if (this.filtroSistema === "todos") {
                return list.slice();
            }
            let self = this;
            if (this.filtroSistema === "sin_definir") {
                return list.filter(function (item) {
                    return self.parseIdsSistemas(item.ids_sistemas_produccion)
                        .length === 0;
                });
            }
            let idFiltro = String(this.filtroSistema);
            return list.filter(function (item) {
                return self
                    .parseIdsSistemas(item.ids_sistemas_produccion)
                    .indexOf(idFiltro) !== -1;
            });
        },
        filtrarPorTexto(lista, dato) {
            let self = this;
            return $.grep(lista, function (item) {
                for (let propiedad in item) {
                    if (item[propiedad] != null) {
                        if (
                            item[propiedad]
                                .toString()
                                .toLowerCase()
                                .indexOf(dato) !== -1
                        ) {
                            return true;
                        }
                    }
                }
                let nombres = self.nombresSistemas(item).toLowerCase();
                return nombres.indexOf(dato) !== -1;
            });
        },
        aplicarFiltrosFormularioCalidad() {
            let base = this.filtrarPorSistema(this.formularioCalidadTodos);
            this.formularioCalidadOld = base;
            let dato = (
                $("#txt_busqueda_formulario_calidad").val() || ""
            ).toLowerCase();
            if (dato === "") {
                this.formulario_calidad = base;
            } else {
                this.formulario_calidad = this.filtrarPorTexto(base, dato);
            }
            this.IniciarTabla("tabla_formulario_calidad");
        },
        setFiltroSistema(valor, etiqueta) {
            this.filtroSistema = valor;
            this.filtroSistemaLabel = etiqueta;
            this.aplicarFiltrosFormularioCalidad();
        },
        ListarFormularioCalidad() {
            if ($.fn.dataTable.isDataTable("#tabla_formulario_calidad")) {
                let table = $("#tabla_formulario_calidad").DataTable();
                table.destroy();
            }
            this.formulario_calidad = [];
            this.formularioCalidadTodos = [];
            this.formularioCalidadOld = [];
            vue_global.ajax_peticion(
                "ListarFormularioCalidad",
                { modulo: "formulario-calidad" },
                [
                    (respuesta) => {
                        this.formularioCalidadTodos =
                            respuesta.formulario_calidad || [];
                        this.sistemas = respuesta.sistemas || [];
                        this.$nextTick(() => {
                            if (
                                $("#sel_sistemas").hasClass(
                                    "select2-hidden-accessible"
                                )
                            ) {
                                $("#sel_sistemas").select2("destroy");
                            }
                            $("#sel_sistemas").select2({
                                dropdownParent: $("#modal_formulario_calidad"),
                                placeholder: "Seleccione sistema",
                                width: "100%",
                            });
                        });
                        this.aplicarFiltrosFormularioCalidad();
                    },
                ]
            );
        },
        BuscarFormularioCalidad() {
            this.aplicarFiltrosFormularioCalidad();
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
                            ids_sistemas_produccion:
                                $("#sel_sistemas").val() || [],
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
                            ids_sistemas_produccion:
                                $("#sel_sistemas").val() || [],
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
                    let ids = this.parseIdsSistemas(
                        respuesta.formulario_calidad.ids_sistemas_produccion
                    );
                    $("#sel_sistemas").val(ids).trigger("change");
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
