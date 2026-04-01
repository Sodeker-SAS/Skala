var vue_personal = new Vue({
    el: "#app",
    data: {
        personalTodos: [],
        personal: [],
        personalold: [],
        filtroEstado: "todos",
        filtroEstadoLabel: "Todos",
    },
    methods: {
        Nuevo() {
            this.$refs.compModalPersonal.Nuevo();
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        filtrarPorEstado(list) {
            if (this.filtroEstado === "todos") {
                return list.slice();
            }
            if (this.filtroEstado === "1") {
                return list.filter(function (p) {
                    return Number(p.estado) === 1;
                });
            }
            return list.filter(function (p) {
                return Number(p.estado) === 0;
            });
        },
        filtrarPorTexto(personas, dato) {
            return $.grep(personas, function (persona) {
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
        },
        aplicarFiltrosPersonal() {
            let base = this.filtrarPorEstado(this.personalTodos);
            this.personalold = base;
            let dato = ($("#txt_busqueda_personal").val() || "").toLowerCase();
            if (dato === "") {
                this.personal = base;
            } else {
                this.personal = this.filtrarPorTexto(base, dato);
            }
            this.IniciarTabla("tabla_personal");
        },
        setFiltroEstado(valor, etiqueta) {
            this.filtroEstado = valor;
            this.filtroEstadoLabel = etiqueta;
            this.aplicarFiltrosPersonal();
        },
        ListarPersonal() {
            if ($.fn.dataTable.isDataTable("#tabla_personal")) {
                let table = $("#tabla_personal").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarPersonal", null, [
                (respuesta) => {
                    if (this.$refs.busquedaPersonalRef) {
                        this.$refs.busquedaPersonalRef.value = "";
                    }
                    $("#txt_busqueda_personal").val("");
                    this.personalTodos = respuesta.personal || [];
                    this.aplicarFiltrosPersonal();
                },
            ]);
        },
        MostrarPersonal(id, tipo) {
            this.$refs.compModalPersonal.MostrarPersonal(id, tipo);
        },
        EliminarPersonal(id) {
            this.$refs.compModalPersonal.EliminarPersonal(id);
        },
        BuscarPersonal() {
            let dato = $("#txt_busqueda_personal").val().toLowerCase();
            let base = this.filtrarPorEstado(this.personalTodos);
            this.personalold = base;
            if (dato == "") {
                this.personal = base;
                this.IniciarTabla("tabla_personal");
                return false;
            }
            let personasFiltradas = this.filtrarPorTexto(base, dato);
            this.personal = personasFiltradas;
            this.IniciarTabla("tabla_personal");
        },
        ImportarPersonal() {
            const inputFile = document.getElementById("file_archivo");
            if (!inputFile.files.length) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar un archivo antes de subir.",
                });
                return;
            }
            vue_global.ajax_archivo_peticion(
                "ImportarPersonal",
                "file_archivo",
                null,
                [
                    (respuesta) => {
                        if (respuesta.errores) {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                html: respuesta.errores,
                            });
                        } else {
                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                                timer: 1500,
                                willClose: () => {
                                    if (respuesta.Tipo == "success") {
                                        $("#ModalImportacion").modal("hide");
                                    }
                                },
                            });
                        }
                        this.GuardarPersonalImport();
                    },
                ]
            );
            $("#file_archivo").val("");
        },
        GuardarPersonalImport() {
            vue_global.ajax_peticion("GuardarPersonalImport", null, [
                (respuesta) => {
                    if (respuesta.tipo == "success") {
                        this.ListarPersonal();
                    }
                },
            ]);
        },
        LimpiarDrop() {
            $(".dropify-clear").click();
            $("#file_archivo").val("");
        },
    },
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.ListarPersonal();
    },
});
